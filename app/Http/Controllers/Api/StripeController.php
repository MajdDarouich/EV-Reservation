<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletPayment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\SignatureVerificationException;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeController extends Controller
{
    public function __construct(protected NotificationService $notifications) {}

    public function createPaymentIntent(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.50', 'max:999999.99', 'decimal:0,2'],
        ]);

        $secret = config('services.stripe.secret');
        $publishableKey = config('services.stripe.key');
        if (! $secret || ! $publishableKey) {
            return response()->json(['message' => 'Stripe is not configured.'], 503);
        }

        $amountCents = (int) round((float) $data['amount'] * 100);
        $user = $request->user();
        $payment = $user->walletPayments()->create([
            'amount_cents' => $amountCents,
            'currency' => 'usd',
            'status' => 'pending',
        ]);

        Stripe::setApiKey($secret);

        $intentOptions = [
            'amount' => $amountCents,
            'currency' => $payment->currency,
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never',
            ],
            'metadata' => [
                'payment_id' => (string) $payment->id,
                'user_id' => (string) $user->id,
            ],
        ];
        if ($user->email) {
            $intentOptions['receipt_email'] = $user->email;
        }

        try {
            $intent = PaymentIntent::create($intentOptions, [
                'idempotency_key' => 'wallet-payment-'.$payment->id.'-'.Str::uuid(),
            ]);
        } catch (ApiErrorException $exception) {
            $payment->update(['status' => 'failed']);
            Log::error('Stripe PaymentIntent creation failed.', [
                'payment_id' => $payment->id,
                'exception' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Could not start the Stripe payment.'], 502);
        }

        if (! $intent->client_secret) {
            $payment->update(['status' => 'failed']);

            return response()->json(['message' => 'Stripe did not return a payment client secret.'], 502);
        }

        $payment->update(['stripe_payment_intent_id' => $intent->id]);

        return response()->json([
            'payment_id' => $payment->id,
            'payment_intent_id' => $intent->id,
            'amount_cents' => $amountCents,
            'currency' => $payment->currency,
            'publishable_key' => $publishableKey,
            'client_secret' => $intent->client_secret,
        ], 201);
    }

    public function showPayment(Request $request, int $paymentId)
    {
        $payment = $request->user()->walletPayments()->findOrFail($paymentId);

        return response()->json([
            'payment_id' => $payment->id,
            'payment_intent_id' => $payment->stripe_payment_intent_id,
            'amount_cents' => $payment->amount_cents,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'paid_at' => $payment->paid_at,
        ]);
    }

    public function checkWallet(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user_id' => $user->id,
            'wallet_balance_cents' => $user->wallet_balance_cents,
            'currency' => 'usd',
        ]);
    }

    public function handle(Request $request)
    {
        $webhookSecret = config('services.stripe.webhook_secret');
        if (! $webhookSecret) {
            return response()->json(['error' => 'Stripe webhook is not configured.'], 503);
        }

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature', ''),
                $webhookSecret
            );
        } catch (\UnexpectedValueException|SignatureVerificationException) {
            return response()->json(['error' => 'Invalid Stripe webhook signature or payload.'], 400);
        }

        if (! in_array($event->type, [
            'payment_intent.succeeded',
            'payment_intent.payment_failed',
            'payment_intent.canceled',
        ], true)) {
            return response()->json(['status' => 'ignored']);
        }

        $intent = $event->data->object;
        $paymentId = data_get($intent, 'metadata.payment_id');
        if (! is_string($paymentId) || ! ctype_digit($paymentId)) {
            return response()->json(['error' => 'PaymentIntent has no valid payment reference.'], 400);
        }

        $processed = DB::transaction(function () use ($intent, $paymentId, $event): bool {
            $payment = WalletPayment::query()->lockForUpdate()->find($paymentId);

            if (! $payment
                || ($payment->stripe_payment_intent_id !== null
                    && $payment->stripe_payment_intent_id !== $intent->id)
                || (string) $payment->user_id !== (string) data_get($intent, 'metadata.user_id')
                || (int) $intent->amount !== $payment->amount_cents
                || strtolower((string) $intent->currency) !== $payment->currency) {
                return false;
            }

            if ($event->type === 'payment_intent.succeeded') {
                if ($intent->status !== 'succeeded' || $payment->status === 'paid') {
                    return true;
                }

                $updated = DB::table('users')
                    ->where('id', $payment->user_id)
                    ->increment('wallet_balance_cents', $payment->amount_cents);

                if ($updated !== 1) {
                    throw new \RuntimeException('Could not credit the wallet for a completed Stripe payment.');
                }

                $payment->forceFill([
                    'stripe_payment_intent_id' => $intent->id,
                    'status' => 'paid',
                    'paid_at' => now(),
                ])->save();

                $user = User::query()->findOrFail($payment->user_id);
                $this->notifications->notifyMobileUser(
                    $user,
                    'PaymentSuccessful',
                    'Payment successful',
                    'Your wallet recharge has been added to your balance.',
                    [
                        'payment_id' => $payment->id,
                        'amount_cents' => $payment->amount_cents,
                        'currency' => $payment->currency,
                    ],
                );

                return true;
            }

            if ($payment->status === 'pending') {
                $payment->update([
                    'stripe_payment_intent_id' => $intent->id,
                    'status' => $event->type === 'payment_intent.canceled' ? 'canceled' : 'failed',
                ]);

                if ($event->type === 'payment_intent.payment_failed') {
                    $user = User::query()->findOrFail($payment->user_id);
                    $this->notifications->notifyMobileUser(
                        $user,
                        'PaymentFailed',
                        'Payment failed',
                        'Your wallet recharge could not be completed.',
                        [
                            'payment_id' => $payment->id,
                            'amount_cents' => $payment->amount_cents,
                            'currency' => $payment->currency,
                        ],
                    );
                }
            }

            return true;
        });

        if (! $processed) {
            return response()->json(['error' => 'Stripe payment does not match a pending payment.'], 400);
        }

        return response()->json(['status' => 'ok']);
    }
}
