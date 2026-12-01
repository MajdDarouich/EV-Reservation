<?php

namespace Tests\Feature;

use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    public function test_payment_intent_api_requires_user_authentication(): void
    {
        $this->postJson('/api/stripe/payment-intent', ['amount' => 10])
            ->assertUnauthorized();
    }

    public function test_wallet_check_route_requires_user_authentication(): void
    {
        $this->getJson('/api/wallet')
            ->assertUnauthorized();
    }

    public function test_payment_status_route_only_accepts_local_numeric_ids(): void
    {
        $this->getJson('/api/stripe/payments/pi_test_123')
            ->assertNotFound();
    }

    public function test_webhook_rejects_an_invalid_signature_without_login(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_test']);

        $this->call(
            'POST',
            '/api/stripe/webhook',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_STRIPE_SIGNATURE' => 't=0,v1=invalid',
            ],
            '{}'
        )->assertBadRequest();
    }
}
