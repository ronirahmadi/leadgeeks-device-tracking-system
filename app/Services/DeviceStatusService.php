<?php

namespace App\Services;

use App\Repositories\Contracts\DeviceStatusRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeviceStatusService
{
    public function __construct(
        private readonly DeviceStatusRepositoryInterface $repository,
    ) {}

    public function list(?int $perPage = null): Collection|LengthAwarePaginator
    {
        return $this->repository->listActive($perPage);
    }
}
