<?php

namespace App\Repositories;

use App\Models\DeviceHistory;
use App\Models\User;
use App\Repositories\Contracts\DeviceHistoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeviceHistoryRepository extends BaseRepository implements DeviceHistoryRepositoryInterface
{
    /** @var list<string> */
    private const TIMELINE_RELATIONS = [
        'performedBy',
        'previousStatus',
        'newStatus',
        'previousAssignedUser',
        'newAssignedUser',
    ];

    public function __construct(DeviceHistory $model)
    {
        parent::__construct($model);
    }

    public function forDeviceTimeline(int $deviceId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->timelineQuery($deviceId)->paginate($perPage);
    }

    public function recentForDevice(int $deviceId, int $limit = 10): Collection
    {
        return $this->timelineQuery($deviceId)->limit($limit)->get();
    }

    public function createRecord(array $attributes): DeviceHistory
    {
        return $this->model->newQuery()->create($attributes);
    }

    public function accessibleTimeline(int $deviceId, User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $this->timelineQuery($deviceId)
            ->accessibleBy($user)
            ->paginate($perPage);
    }

    private function timelineQuery(int $deviceId)
    {
        return $this->model->newQuery()
            ->with(self::TIMELINE_RELATIONS)
            ->forDevice($deviceId)
            ->latest();
    }
}
