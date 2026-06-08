<?php

namespace App\Services\Authorization;

use App\Models\Device;
use App\Models\DeviceHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class AuthorizationService
{
    public function devicesForUser(User $user): Builder
    {
        $query = Device::query();

        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('assigned_user_id', $user->id);
    }

    public function deviceHistoriesForUser(User $user): Builder
    {
        $query = DeviceHistory::query()->with('device');

        if ($user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('device', function (Builder $deviceQuery) use ($user) {
            $deviceQuery->where('assigned_user_id', $user->id);
        });
    }

    public function canAccessDevice(User $user, Device $device): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $device->assigned_user_id === $user->id;
    }

    public function canAccessDeviceHistory(User $user, DeviceHistory $deviceHistory): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $deviceHistory->device?->assigned_user_id === $user->id;
    }
}
