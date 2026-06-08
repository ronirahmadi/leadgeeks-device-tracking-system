<?php

namespace App\Repositories;

use App\DTOs\DeviceFilterDTO;
use App\Models\Device;
use App\Models\User;
use App\Repositories\Contracts\DeviceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class DeviceRepository extends BaseRepository implements DeviceRepositoryInterface
{
    /** @var array<string, string> */
    private const SORTABLE_COLUMNS = [
        'id' => 'devices.id',
        'asset_code' => 'devices.asset_code',
        'device_name' => 'devices.device_name',
        'last_checked_date' => 'devices.last_checked_date',
        'location' => 'devices.location',
        'warranty_expiry' => 'devices.warranty_expiry',
        'device_type' => 'device_types.name',
        'status' => 'device_statuses.name',
        'assigned_user' => 'users.name',
    ];

    /** @var list<string> */
    private const RELATION_SORTS = ['device_type', 'status', 'assigned_user'];

    /** @var list<string> */
    private const EXPORT_RELATIONS = ['deviceType', 'status', 'assignedUser'];

    public function __construct(Device $model)
    {
        parent::__construct($model);
    }

    public function paginateFiltered(DeviceFilterDTO $filters, User $user): LengthAwarePaginator
    {
        return $this->filteredQuery($filters, $user)->paginate($filters->perPage);
    }

    public function filteredQuery(DeviceFilterDTO $filters, User $user): Builder
    {
        $query = $filters->onlyTrashed === true
            ? $this->model->newQuery()->onlyTrashed()
            : $this->model->newQuery();

        $query->with(self::EXPORT_RELATIONS)->accessibleBy($user);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters);

        return $query;
    }

    public function findWithRelations(int|string $id): ?Device
    {
        return $this->model->newQuery()
            ->with(self::EXPORT_RELATIONS)
            ->find($id);
    }

    public function createDevice(array $attributes): Device
    {
        return $this->model->newQuery()->create($attributes);
    }

    public function updateDevice(Device $device, array $attributes): Device
    {
        $device->update($attributes);

        return $device->fresh(self::EXPORT_RELATIONS);
    }

    private function applyFilters(Builder $query, DeviceFilterDTO $filters): void
    {
        if ($filters->search) {
            $query->search($filters->search);
        }

        if ($filters->deviceTypeId) {
            $query->where('devices.device_type_id', $filters->deviceTypeId);
        }

        if ($filters->statusId) {
            $query->where('devices.status_id', $filters->statusId);
        }

        if ($filters->assignedUserId) {
            $query->where('devices.assigned_user_id', $filters->assignedUserId);
        }

        if ($filters->assigned === true) {
            $query->assigned();
        } elseif ($filters->assigned === false) {
            $query->unassigned();
        }

        if ($filters->active === true) {
            $query->active();
        }

        if ($filters->inRepair === true) {
            $query->inRepair();
        }

        if ($filters->warrantyExpiring === true) {
            $query->warrantyExpiring();
        }

        if ($filters->warrantyExpired === true) {
            $query->warrantyExpired();
        }
    }

    private function applySorting(Builder $query, DeviceFilterDTO $filters): void
    {
        $sortBy = self::SORTABLE_COLUMNS[$filters->sortBy] ?? 'devices.id';
        $sortDirection = in_array(strtolower($filters->sortDirection), ['asc', 'desc'], true)
            ? strtolower($filters->sortDirection)
            : 'desc';

        if (in_array($filters->sortBy, self::RELATION_SORTS, true)) {
            match ($filters->sortBy) {
                'device_type' => $query->leftJoin('device_types', 'devices.device_type_id', '=', 'device_types.id')
                    ->select('devices.*'),
                'status' => $query->leftJoin('device_statuses', 'devices.status_id', '=', 'device_statuses.id')
                    ->select('devices.*'),
                'assigned_user' => $query->leftJoin('users', 'devices.assigned_user_id', '=', 'users.id')
                    ->select('devices.*'),
            };
        }

        $query->orderBy($sortBy, $sortDirection);
    }
}
