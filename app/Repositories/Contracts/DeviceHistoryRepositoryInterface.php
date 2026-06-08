<?php

namespace App\Repositories\Contracts;

use App\Models\DeviceHistory;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DeviceHistoryRepositoryInterface extends RepositoryInterface
{
    public function forDeviceTimeline(int $deviceId, int $perPage = 15): LengthAwarePaginator;

    public function recentForDevice(int $deviceId, int $limit = 10): Collection;

    public function createRecord(array $attributes): DeviceHistory;

    public function accessibleTimeline(int $deviceId, User $user, int $perPage = 15): LengthAwarePaginator;
}
