<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $roles = [
            'support staff',
            'station manager',
            'ev user',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        Role::firstOrCreate(['name' => 'Super Admin'])
            ->givePermissionTo(Permission::all());
        Role::findByName('support staff')
            ->givePermissionTo(Permission::whereIn('name', ['tickets.view', 'tickets.update'])->get());
        Role::findByName('station manager')
            ->givePermissionTo(Permission::where('name', 'tickets.view')->get());
    }
}
