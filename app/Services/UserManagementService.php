<?php

namespace App\Services;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    public function storeUser(array $data)
    {
        $role = $data['role'];
        unset($data['role']);

        if ($role === 'Super Admin') {
            abort(403, 'Cannot create a Super Admin user.');
        }

        if ($role !== 'station manager') {
            $data['station_id'] = null;
        }

        DB::beginTransaction();

        try {
            $user = User::create($data);
            $user->forceFill(['phone_verified_at' => now()])->save();
            $user->assignRole($role);

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }

        return back()->with('success', 'User created successfully.');
    }

    public function updateUser(int $id, array $data)
    {
        $user = User::findOrFail($id);
        $role = $data['role'] ?? null;
        $status = $data['status'] ?? null;
        $stationIdProvided = array_key_exists('station_id', $data);
        unset($data['role']);

        if ($user->hasRole('Super Admin') && $role !== null && $role !== 'Super Admin') {
            abort(403, 'Cannot change the role of a Super Admin user.');
        }

        if ($role === 'Super Admin' && ! $user->hasRole('Super Admin')) {
            abort(403, 'Cannot assign the Super Admin role.');
        }

        $effectiveRole = $role ?? $user->getRoleNames()->first();
        $effectiveStationId = $stationIdProvided ? $data['station_id'] : $user->station_id;

        if ($effectiveRole === 'station manager' && ! $effectiveStationId) {
            throw ValidationException::withMessages([
                'station_id' => 'A station must be assigned to each station manager.',
            ]);
        }

        if ($role !== null && $role !== 'station manager') {
            $data['station_id'] = null;
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        DB::beginTransaction();

        try {
            $user->update($data);

            if ($status === UserStatus::ACTIVE->value && $user->wasChanged('status')) {
                $user->forceFill(['last_login_at' => now()])->save();
            }

            if ($role !== null) {
                $user->syncRoles($role);
            }

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('Super Admin')) {
            abort(403, 'Cannot delete a Super Admin user.');
        }

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }

        return back()->with('success', 'User deleted successfully.');
    }
}
