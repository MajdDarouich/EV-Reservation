<?php

namespace Tests\Feature;

use App\Models\Charger;
use App\Models\Station;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SupportTicketAndFavoritesTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_and_reply_to_their_ticket(): void
    {
        $user = $this->createUser('customer@example.test');
        $station = $this->createStation('Central Station');

        $ticketResponse = $this->actingAs($user, 'api')
            ->postJson('/api/support-tickets', [
                'category' => 'charger_problem',
                'description' => 'The charger screen is blank.',
                'station_name' => $station->name,
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'Open')
            ->assertJsonPath('data.station.name', 'Central Station');

        $ticketId = $ticketResponse->json('data.id');
        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticketId,
            'user_id' => $user->id,
            'station_id' => $station->id,
        ]);

        $this->postJson("/api/support-tickets/{$ticketId}/replies", [
            'body' => 'I can provide a photo if needed.',
        ])->assertCreated()
            ->assertJsonPath('data.body', 'I can provide a photo if needed.');
    }

    public function test_ticket_creation_rejects_an_ambiguous_station_name(): void
    {
        $user = $this->createUser('ambiguous-ticket@example.test');
        $this->createStation('Shared Station', 'North');
        $this->createStation('Shared Station', 'South');

        $this->actingAs($user, 'api')
            ->postJson('/api/support-tickets', [
                'category' => 'charger_problem',
                'description' => 'The charger screen is blank.',
                'station_name' => 'Shared Station',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['station_name']);
    }

    public function test_user_can_favorite_a_station_and_charger_by_names(): void
    {
        $user = $this->createUser('favorites@example.test');
        $station = $this->createStation('North Station');
        $charger = Charger::create([
            'station_id' => $station->id,
            'code' => 'N-1',
            'manufacturer' => 'EVCo',
            'model' => 'FastCharge 200',
            'current_type' => 'DC',
            'power_kw' => 200,
            'serial_number' => 'SERIAL-200-1',
            'firmware_version' => '1.0',
            'status' => 'Available',
        ]);

        $this->actingAs($user, 'api')
            ->postJson('/api/favorites/stations', ['station_name' => 'North Station'])
            ->assertOk()
            ->assertJsonPath('station_name', 'North Station');

        $this->postJson('/api/favorites/chargers', [
            'station_name' => 'North Station',
            'charger_name' => 'SERIAL-200-1',
        ])->assertOk()
            ->assertJsonPath('charger_name', 'SERIAL-200-1');

        $this->assertDatabaseHas('favorite_stations', [
            'user_id' => $user->id,
            'station_id' => $station->id,
        ]);
        $this->assertDatabaseHas('favorite_chargers', [
            'user_id' => $user->id,
            'charger_id' => $charger->id,
        ]);

        $this->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonPath('stations.0.name', 'North Station')
            ->assertJsonPath('chargers.0.charger_name', 'SERIAL-200-1');
    }

    public function test_duplicate_station_names_cannot_resolve_a_favorite(): void
    {
        $user = $this->createUser('ambiguous@example.test');
        $this->createStation('Shared Name', 'North');
        $this->createStation('Shared Name', 'South');

        $this->actingAs($user, 'api')
            ->postJson('/api/favorites/stations', ['station_name' => 'Shared Name'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['station_name']);
    }

    public function test_user_cannot_access_another_users_ticket(): void
    {
        $owner = $this->createUser('owner@example.test');
        $otherUser = $this->createUser('other@example.test');
        $ticket = SupportTicket::create([
            'user_id' => $owner->id,
            'category' => 'other',
            'description' => 'Private support request.',
        ]);

        $this->actingAs($otherUser, 'api')
            ->getJson("/api/support-tickets/{$ticket->id}")
            ->assertNotFound();
    }

    public function test_station_manager_can_only_view_tickets_for_their_assigned_station(): void
    {
        $station = $this->createStation('Assigned Station');
        $otherStation = $this->createStation('Other Station');
        $manager = User::create([
            'full_name' => 'Station Manager',
            'email' => 'manager@example.test',
            'password' => 'password',
            'station_id' => $station->id,
        ]);
        $role = Role::create(['name' => 'station manager', 'guard_name' => 'web']);
        $role->givePermissionTo(Permission::create(['name' => 'tickets.view', 'guard_name' => 'web']));
        $manager->assignRole($role);

        $visibleTicket = SupportTicket::create([
            'user_id' => $this->createUser('visible@example.test')->id,
            'station_id' => $station->id,
            'category' => 'other',
            'description' => 'Visible ticket.',
        ]);
        $hiddenTicket = SupportTicket::create([
            'user_id' => $this->createUser('hidden@example.test')->id,
            'station_id' => $otherStation->id,
            'category' => 'other',
            'description' => 'Hidden ticket.',
        ]);

        $this->actingAs($manager)
            ->get(route('support-tickets.index'))
            ->assertOk()
            ->assertSee('#'.$visibleTicket->id)
            ->assertDontSee('#'.$hiddenTicket->id);

        $this->get(route('support-tickets.show', $visibleTicket))
            ->assertOk()
            ->assertSee('Visible ticket.');

        $this->get(route('support-tickets.show', $hiddenTicket))->assertForbidden();
        $this->patch(route('support-tickets.status', $visibleTicket), ['status' => 'Resolved'])
            ->assertForbidden();
    }

    public function test_support_staff_can_update_ticket_status_and_assign_ticket(): void
    {
        $supportRole = Role::create(['name' => 'support staff', 'guard_name' => 'web']);
        $supportRole->givePermissionTo(Permission::create(['name' => 'tickets.update', 'guard_name' => 'web']));
        $supportRole->givePermissionTo(Permission::create(['name' => 'tickets.view', 'guard_name' => 'web']));
        $staff = $this->createUser('staff@example.test');
        $staff->assignRole($supportRole);
        $assignee = $this->createUser('assignee@example.test');
        $assignee->assignRole($supportRole);
        $ticket = SupportTicket::create([
            'user_id' => $this->createUser('ticket-owner@example.test')->id,
            'category' => 'other',
            'description' => 'Please check this issue.',
        ]);

        $this->actingAs($staff)
            ->patch(route('support-tickets.status', $ticket), ['status' => 'In Progress'])
            ->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'status' => 'In Progress']);

        $this->patch(route('support-tickets.assign', $ticket), ['assigned_to' => $assignee->id])
            ->assertRedirect();
        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id, 'assigned_to' => $assignee->id]);
    }

    private function createUser(string $email): User
    {
        return User::create([
            'full_name' => 'Test User',
            'email' => $email,
            'password' => 'password',
        ]);
    }

    private function createStation(string $name, string $city = 'City'): Station
    {
        return Station::create([
            'name' => $name,
            'address' => '1 Main Street',
            'city' => $city,
            'country' => 'Country',
            'latitude' => 0,
            'longitude' => 0,
            'contact_info' => 'contact@example.test',
        ]);
    }
}
