<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StationPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_station_view_permission_does_not_allow_creating_a_station(): void
    {
        $user = $this->staffUserWithPermission('stations.view');

        $this->actingAs($user)
            ->post(route('stations.store'), [])
            ->assertForbidden();
    }

    public function test_dashboard_redirects_to_a_page_the_custom_role_can_view(): void
    {
        $user = $this->staffUserWithPermission('stations.view');

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('stations.index'));
    }

    public function test_station_create_permission_reaches_station_validation(): void
    {
        $user = $this->staffUserWithPermission('stations.create');

        $this->actingAs($user)
            ->post(route('stations.store'), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    private function staffUserWithPermission(string $permissionName): User
    {
        $role = Role::create([
            'name' => 'station attendant',
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo(Permission::create([
            'name' => $permissionName,
            'guard_name' => 'web',
        ]));

        $user = User::create([
            'full_name' => 'Test Staff',
            'email' => 'staff@example.test',
            'password' => 'password',
        ]);
        $user->assignRole($role);

        return $user;
    }
}
