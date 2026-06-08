<?php

namespace App\Policies;

use App\Models\Device;
use App\Models\User;

class DevicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('devices.view');
    }

    public function view(User $user, Device $device): bool
    {
        if (! $user->can('devices.view')) {
            return false;
        }

        if ($user->canManageAssets()) {
            return true;
        }

        return $device->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('devices.create');
    }

    public function update(User $user, Device $device): bool
    {
        return $user->can('devices.update');
    }

    public function delete(User $user, Device $device): bool
    {
        return $user->can('devices.delete');
    }

    public function restore(User $user, Device $device): bool
    {
        return $user->can('devices.restore');
    }

    public function forceDelete(User $user, Device $device): bool
    {
        return $user->can('devices.delete');
    }

    public function export(User $user): bool
    {
        return $user->can('devices.export');
    }

    public function bulk(User $user): bool
    {
        return $user->can('devices.bulk');
    }

    public function assign(User $user, Device $device): bool
    {
        return $user->can('assignments.manage');
    }

    public function unassign(User $user, Device $device): bool
    {
        return $user->can('assignments.manage');
    }
}
