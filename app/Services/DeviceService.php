<?php

namespace App\Services;

use App\DTOs\DeviceFilterDTO;
use App\Models\Device;
use App\Models\User;
use App\Repositories\Contracts\DeviceRepositoryInterface;
use App\Support\DeviceHistoryContext;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
class DeviceService
{
    public function __construct(
        private readonly DeviceRepositoryInterface $repository,
        private readonly DeviceAssignmentService $assignmentService,
    ) {}

    public function list(DeviceFilterDTO $filters, User $user): LengthAwarePaginator
    {
        return $this->repository->paginateFiltered($filters, $user);
    }

    public function find(int|string $id): ?Device
    {
        return $this->repository->findWithRelations($id);
    }

    public function create(array $attributes, User $performedBy): Device
    {
        return DeviceHistoryContext::runAs($performedBy, function () use ($attributes, $performedBy) {
            $attributes['created_by'] = $performedBy->id;
            $attributes['updated_by'] = $performedBy->id;
            $device = $this->repository->createDevice($attributes);

            return $device->load(['deviceType', 'status', 'assignedUser']);
        });
    }

    public function update(Device $device, array $attributes, User $performedBy): Device
    {
        return DeviceHistoryContext::runAs($performedBy, function () use ($device, $attributes, $performedBy) {
            $attributes['updated_by'] = $performedBy->id;

            return $this->repository->updateDevice($device, $attributes);
        });
    }

    public function delete(Device $device, User $performedBy): bool
    {
        return DeviceHistoryContext::runAs($performedBy, function () use ($device, $performedBy) {
            $device->update(['deleted_by' => $performedBy->id]);

            return $this->repository->delete($device->id);
        });
    }

    public function restore(int $deviceId, User $performedBy): Device
    {
        $device = Device::withTrashed()->findOrFail($deviceId);

        return DeviceHistoryContext::runAs($performedBy, function () use ($device, $performedBy) {
            $device->update(['deleted_by' => null, 'updated_by' => $performedBy->id]);
            $device->restore();

            return $device->fresh(['deviceType', 'status', 'assignedUser']);
        });
    }

    /** @param  list<int>  $ids */
    public function bulkDelete(array $ids, User $performedBy): int
    {
        $count = 0;

        Device::query()->whereIn('id', $ids)->each(function (Device $device) use ($performedBy, &$count) {
            if ($performedBy->can('delete', $device)) {
                $this->delete($device, $performedBy);
                $count++;
            }
        });

        return $count;
    }

    /** @param  list<int>  $ids */
    public function bulkUpdateStatus(array $ids, int $statusId, User $performedBy): int
    {
        $count = 0;

        Device::query()->whereIn('id', $ids)->each(function (Device $device) use ($statusId, $performedBy, &$count) {
            if ($performedBy->can('update', $device)) {
                $this->update($device, ['status_id' => $statusId], $performedBy);
                $count++;
            }
        });

        return $count;
    }

    /** @param  list<int>  $ids */
    public function bulkAssign(array $ids, int $userId, User $performedBy): int
    {
        $assignee = User::query()->findOrFail($userId);
        $count = 0;

        Device::query()->whereIn('id', $ids)->each(function (Device $device) use ($assignee, $performedBy, &$count) {
            if ($performedBy->can('assign', $device)) {
                $this->assignmentService->assign($device, $assignee, $performedBy, 'Bulk assignment');
                $count++;
            }
        });

        return $count;
    }
}
