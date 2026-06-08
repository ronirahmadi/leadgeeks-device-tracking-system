<?php

namespace App\Policies;

use App\Models\DeviceHistory;
use App\Models\User;

class DeviceHistoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEmployee();
    }

    public function view(User $user, DeviceHistory $deviceHistory): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isEmployee()
            && $deviceHistory->device?->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, DeviceHistory $deviceHistory): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, DeviceHistory $deviceHistory): bool
    {
        return $user->isAdmin();
    }
}
