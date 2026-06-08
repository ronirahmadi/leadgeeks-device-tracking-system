<?php

namespace App\Repositories\Contracts;

use App\DTOs\DeviceFilterDTO;
use App\Models\Device;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

interface DeviceRepositoryInterface extends RepositoryInterface
{
    public function paginateFiltered(DeviceFilterDTO $filters, User $user): LengthAwarePaginator;

    public function filteredQuery(DeviceFilterDTO $filters, User $user): Builder;

    public function findWithRelations(int|string $id): ?Device;

    public function createDevice(array $attributes): Device;

    public function updateDevice(Device $device, array $attributes): Device;
}
