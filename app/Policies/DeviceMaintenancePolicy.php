<?php

namespace App\Policies;

use App\Models\DeviceMaintenance;
use App\Models\User;

class DeviceMaintenancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('maintenance.view');
    }

    public function view(User $user, DeviceMaintenance $maintenance): bool
    {
        if (! $user->can('maintenance.view')) {
            return false;
        }

        if ($user->canManageAssets()) {
            return true;
        }

        return $maintenance->device?->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('maintenance.manage');
    }

    public function update(User $user, DeviceMaintenance $maintenance): bool
    {
        return $user->can('maintenance.manage');
    }
}
