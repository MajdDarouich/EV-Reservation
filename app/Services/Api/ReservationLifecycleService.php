<?php

namespace App\Services\Api;

use App\Enums\ChargingStatus;
use App\Enums\ReservationStatus;
use App\Models\ChargingSession;
use App\Models\ChargingSessionPayment;
use App\Models\Reservation;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationLifecycleService
{
    public function __construct(protected NotificationService $notifications) {}

    public function cancelByUser(int $reservationId): Reservation
    {
        /** @var User $user */
        $user = Auth::user();

        return DB::transaction(function () use ($reservationId, $user): Reservation {
            $reservation = $user->reservations()
                ->whereKey($reservationId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->status !== ReservationStatus::CONFIRMED) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only confirmed reservations can be cancelled.',
                ]);
            }

            if ($reservation->chargingSession()->exists()) {
                throw ValidationException::withMessages([
                    'reservation' => 'A reservation with an active charging session cannot be cancelled.',
                ]);
            }

            $isLate = now()->greaterThan(Carbon::parse($reservation->cancellation_deadline));
            $reservation->forceFill([
                'status' => ReservationStatus::CANCELLED,
                'cancelled_by' => (string) $user->id,
                'cancellation_reason' => $isLate ? 'LateCancellation' : null,
                'cancelled_at' => now(),
            ])->save();

            if ($isLate) {
                $user->increment('no_show_count');
            }

            $reservation = $reservation->refresh();
            $this->notifications->notifyMobileUser(
                $user,
                'ReservationCancelled',
                'Reservation cancelled',
                'Your reservation has been cancelled.',
                ['reservation_id' => $reservation->id],
            );

            return $reservation;
        });
    }

    public function cancelByStaff(int $reservationId): Reservation
    {
        return DB::transaction(function () use ($reservationId): Reservation {
            $reservation = Reservation::query()
                ->lockForUpdate()
                ->with('user')
                ->findOrFail($reservationId);

            if ($reservation->status !== ReservationStatus::CONFIRMED) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only confirmed reservations can be cancelled.',
                ]);
            }

            if ($reservation->chargingSession()->exists()) {
                throw ValidationException::withMessages([
                    'reservation' => 'A reservation cannot be cancelled after charging has started.',
                ]);
            }

            $reservation->forceFill([
                'status' => ReservationStatus::CANCELLED,
                'cancelled_by' => 'station_staff',
                'cancellation_reason' => 'CancelledByStation',
                'cancelled_at' => now(),
            ])->save();

            $this->notifications->notifyMobileUser(
                $reservation->user,
                'ReservationCancelled',
                'Reservation cancelled',
                'Your reservation was cancelled by station staff.',
                ['reservation_id' => $reservation->id],
            );

            return $reservation->refresh();
        });
    }

    public function startCharging(int $reservationId): ChargingSession
    {
        return DB::transaction(function () use ($reservationId): ChargingSession {
            $reservation = Reservation::query()
                ->with(['vehicle', 'user', 'connector.charger'])
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== ReservationStatus::CONFIRMED) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only confirmed reservations can start charging.',
                ]);
            }

            $now = now();
            $deadline = Carbon::parse($reservation->date.' '.$reservation->arrival_deadline);
            if ($now->greaterThan($deadline)) {
                $this->cancelForLateArrival($reservation);

                throw ValidationException::withMessages([
                    'reservation' => 'The arrival deadline has passed. The reservation was cancelled as LateArrival.',
                ]);
            }

            if ($reservation->chargingSession()->exists()) {
                throw ValidationException::withMessages([
                    'reservation' => 'Charging has already started for this reservation.',
                ]);
            }

            $vehicle = $reservation->vehicle;
            $charger = $reservation->connector?->charger;
            $power = min(
                (float) $charger?->power_kw,
                strtoupper((string) $charger?->current_type) === 'AC'
                    ? (float) $vehicle?->ac_max_kw
                    : (float) $vehicle?->dc_max_kw
            );

            if (! $vehicle || ! $charger || $power <= 0) {
                throw ValidationException::withMessages([
                    'reservation' => 'The reservation is missing valid vehicle or charger data.',
                ]);
            }

            $session = ChargingSession::create([
                'reservation_id' => $reservation->id,
                'actual_start_time' => $now->format('H:i:s'),
                'start_SOC' => $reservation->current_SOC_at_booking,
                'current_SOC' => $reservation->current_SOC_at_booking,
                'target_SOC' => $reservation->target_SOC,
                'energy_delivered_kWh' => 0,
                'actual_power_kW' => $power,
                'charging_status' => ChargingStatus::IN_PROGRESS,
                'estimated_end_time' => $reservation->estimated_end_time,
                'estimated_duration_minutes' => $reservation->estimated_duration_minutes,
            ]);

            $reservation->forceFill(['arrival_confirmed_at' => $now])->save();
            $reservation->user()->update(['no_show_count' => 0]);

            $this->notifications->notifyMobileUser(
                $reservation->user,
                'ChargingStarted',
                'Charging started',
                'Charging has started for your reservation.',
                ['reservation_id' => $reservation->id, 'charging_session_id' => $session->id],
            );

            return $session->refresh();
        });
    }

    public function stopCharging(
        int $reservationId,
        ?string $reason = null,
        string $stoppedBy = 'station_staff'
    ): ChargingSession {
        return DB::transaction(function () use ($reservationId, $reason, $stoppedBy): ChargingSession {
            $reservation = Reservation::query()
                ->with(['user', 'connector.charger'])
                ->lockForUpdate()
                ->findOrFail($reservationId);
            $session = $reservation->chargingSession()->lockForUpdate()->first();

            if (! $session || $session->charging_status !== ChargingStatus::IN_PROGRESS) {
                throw ValidationException::withMessages([
                    'reservation' => 'This reservation does not have an active charging session.',
                ]);
            }

            $endedAt = now();
            $reason = $session->target_reached_at
                ? 'TargetReached'
                : ($reason ?? 'StoppedByStaff');
            $session->forceFill([
                'actual_end_time' => $endedAt->format('H:i:s'),
                'charging_status' => ChargingStatus::COMPLETED,
                'cancellation_reason' => $reason,
                'cancelled_by' => $stoppedBy,
                'overstay_started_at' => $endedAt,
            ])->save();
            $reservation->forceFill(['status' => ReservationStatus::COMPLETED])->save();

            $this->notifications->notifyMobileUser(
                $reservation->user,
                'ChargingCompleted',
                'Charging completed',
                'Your charging session has been completed.',
                ['reservation_id' => $reservation->id, 'charging_session_id' => $session->id],
            );

            return $session->refresh();
        });
    }

    /**
     * @return array{
     *     session: ChargingSession,
     *     payment: ChargingSessionPayment|null,
     *     paid: bool,
     *     already_paid: bool,
     *     amount_due_cents: int,
     *     wallet_balance_cents: int|null
     * }
     */
    public function markCarLeft(
        int $reservationId,
        string $paymentMethod,
        string $leftBy = 'station_staff',
        ?int $recordedBy = null
    ): array {
        if (! in_array($paymentMethod, ['wallet', 'cash'], true)) {
            throw ValidationException::withMessages([
                'payment_method' => 'Choose either wallet or cash payment.',
            ]);
        }

        return DB::transaction(function () use ($reservationId, $paymentMethod, $leftBy, $recordedBy): array {
            $reservation = Reservation::query()
                ->with(['user', 'connector.charger'])
                ->lockForUpdate()
                ->findOrFail($reservationId);
            $session = $reservation->chargingSession()->lockForUpdate()->first();

            if (! $session || $session->charging_status !== ChargingStatus::COMPLETED) {
                throw ValidationException::withMessages([
                    'reservation' => 'The charging session must be stopped before the car can be marked as left.',
                ]);
            }

            if (! $session->car_left_at) {
                $leftAt = now();
                $overstayFee = $this->overstayFee($session, $reservation, $leftAt);
                $session->forceFill([
                    'car_left_at' => $leftAt,
                    'car_left_by' => $leftBy,
                    'overstay_fee' => $overstayFee,
                    'final_cost' => (float) $session->energy_cost + $overstayFee,
                ])->save();
            }

            $amountDueCents = max(0, (int) round((float) $session->final_cost * 100));
            $existingPayment = $session->payment()->lockForUpdate()->first();
            if ($existingPayment) {
                return [
                    'session' => $session->refresh(),
                    'payment' => $existingPayment,
                    'paid' => true,
                    'already_paid' => true,
                    'amount_due_cents' => $amountDueCents,
                    'wallet_balance_cents' => $paymentMethod === 'wallet'
                        ? (int) $reservation->user()->value('wallet_balance_cents')
                        : null,
                ];
            }

            $walletBalanceCents = null;
            if ($paymentMethod === 'wallet') {
                $user = User::query()->lockForUpdate()->findOrFail($reservation->user_id);
                $walletBalanceCents = (int) $user->wallet_balance_cents;
                if ($walletBalanceCents < $amountDueCents) {
                    return [
                        'session' => $session->refresh(),
                        'payment' => null,
                        'paid' => false,
                        'already_paid' => false,
                        'amount_due_cents' => $amountDueCents,
                        'wallet_balance_cents' => $walletBalanceCents,
                    ];
                }

                $user->decrement('wallet_balance_cents', $amountDueCents);
            }

            $payment = $session->payment()->create([
                'user_id' => $reservation->user_id,
                'amount_cents' => $amountDueCents,
                'payment_method' => $paymentMethod,
                'recorded_by' => $recordedBy,
                'paid_at' => now(),
            ]);

            $this->notifications->notifyMobileUser(
                $reservation->user,
                'PaymentSuccessful',
                'Payment successful',
                'Your charging-session payment was recorded successfully.',
                [
                    'reservation_id' => $reservation->id,
                    'charging_session_id' => $session->id,
                    'amount_cents' => $amountDueCents,
                    'payment_method' => $paymentMethod,
                ],
            );

            return [
                'session' => $session->refresh(),
                'payment' => $payment,
                'paid' => true,
                'already_paid' => false,
                'amount_due_cents' => $amountDueCents,
                'wallet_balance_cents' => $paymentMethod === 'wallet'
                    ? $walletBalanceCents - $amountDueCents
                    : null,
            ];
        });
    }

    public function updateOverstayFees(): int
    {
        $updated = 0;

        ChargingSession::query()
            ->where('charging_status', ChargingStatus::COMPLETED)
            ->whereNotNull('overstay_started_at')
            ->whereNull('car_left_at')
            ->with('reservation.connector.charger.station')
            ->chunkById(100, function ($sessions) use (&$updated): void {
                foreach ($sessions as $session) {
                    $reservation = $session->reservation;
                    if (! $reservation) {
                        continue;
                    }

                    $overstayFee = $this->overstayFee($session, $reservation, now());
                    $session->forceFill([
                        'overstay_fee' => $overstayFee,
                        'final_cost' => (float) $session->energy_cost + $overstayFee,
                    ])->save();
                    $updated++;
                }
            });

        return $updated;
    }

    public function processNoShows(): int
    {
        $count = 0;
        Reservation::query()
            ->where('status', ReservationStatus::CONFIRMED)
            ->whereNull('arrival_confirmed_at')
            ->whereDoesntHave('chargingSession')
            ->chunkById(100, function ($reservations) use (&$count): void {
                foreach ($reservations as $reservation) {
                    $deadline = Carbon::parse($reservation->date.' '.$reservation->arrival_deadline);
                    if (now()->lessThanOrEqualTo($deadline)) {
                        continue;
                    }

                    DB::transaction(function () use ($reservation, &$count): void {
                        $locked = Reservation::query()->lockForUpdate()->find($reservation->id);
                        if (! $locked || $locked->status !== ReservationStatus::CONFIRMED
                            || $locked->arrival_confirmed_at || $locked->chargingSession()->exists()) {
                            return;
                        }

                        $locked->forceFill([
                            'status' => ReservationStatus::NO_SHOW,
                            'cancellation_reason' => 'NoShow',
                        ])->save();
                        $locked->user()->increment('no_show_count');
                        $count++;
                    });
                }
            });

        return $count;
    }

    private function cancelForLateArrival(Reservation $reservation): void
    {
        $reservation->forceFill([
            'status' => ReservationStatus::CANCELLED,
            'cancellation_reason' => 'LateArrival',
            'cancelled_at' => now(),
        ])->save();
        $reservation->user()->increment('no_show_count');
    }

    private function overstayFee(ChargingSession $session, Reservation $reservation, Carbon $endedAt): float
    {
        if (! $session->overstay_started_at || $endedAt->lessThanOrEqualTo($session->overstay_started_at)) {
            return 0;
        }

        $charger = $reservation->connector?->charger;
        $station = $charger?->station;
        $gracePeriod = (int) ($station?->default_grace_period_minutes ?? 0);
        $interval = (int) ($charger?->default_overstay_interval_minutes ?? 0);
        $amount = (float) ($charger?->default_overstay_fee_amount ?? 0);
        if ($interval <= 0 || $amount <= 0) {
            return 0;
        }

        $minutes = max(0, $session->overstay_started_at->addMinutes($gracePeriod)->diffInMinutes($endedAt, false));

        return ceil($minutes / $interval) * $amount;
    }
}
