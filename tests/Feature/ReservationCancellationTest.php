<?php

namespace Tests\Feature;

use App\Models\ChargingSession;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_cancel_their_confirmed_reservation(): void
    {
        $user = $this->createUser('owner@example.test');
        $reservation = $this->createReservation($user);

        $this->actingAs($user, 'api')
            ->postJson("/api/reservations/{$reservation->id}/cancel")
            ->assertOk()
            ->assertJsonPath('reservation.status', 'Cancelled')
            ->assertJsonPath('message', 'Reservation cancelled successfully.');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Cancelled',
            'cancelled_by' => (string) $user->id,
            'cancellation_reason' => null,
        ]);
    }

    public function test_user_cannot_cancel_another_users_reservation(): void
    {
        $user = $this->createUser('caller@example.test');
        $owner = $this->createUser('owner@example.test');
        $reservation = $this->createReservation($owner);

        $this->actingAs($user, 'api')
            ->postJson("/api/reservations/{$reservation->id}/cancel")
            ->assertNotFound();

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => 'Confirmed',
        ]);
    }

    public function test_user_cannot_cancel_a_reservation_after_charging_started(): void
    {
        $user = $this->createUser('owner@example.test');
        $reservation = $this->createReservation($user);
        ChargingSession::create([
            'reservation_id' => $reservation->id,
            'actual_start_time' => now()->format('H:i:s'),
            'start_SOC' => '20',
            'current_SOC' => '20',
            'target_SOC' => '80',
            'energy_delivered_kWh' => 0,
            'actual_power_kW' => 50,
        ]);

        $this->actingAs($user, 'api')
            ->postJson("/api/reservations/{$reservation->id}/cancel")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reservation']);
    }

    private function createUser(string $email): User
    {
        return User::create([
            'full_name' => 'Test User',
            'email' => $email,
            'password' => 'password',
        ]);
    }

    private function createReservation(User $user): Reservation
    {
        return Reservation::create([
            'user_id' => $user->id,
            'date' => now()->addDay()->toDateString(),
            'start_time' => '12:00:00',
            'arrival_deadline' => '12:10:00',
            'current_SOC_at_booking' => '20',
            'target_SOC' => '80',
            'energy_required_kWh' => 30,
            'estimated_duration_minutes' => 60,
            'estimated_end_time' => '13:00:00',
            'cancellation_deadline' => now()->addHour(),
        ]);
    }
}
