<?php

namespace App\Services;

use App\Repositories\Contracts\DeviceTypeRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeviceTypeService
{
    public function __construct(
        private readonly DeviceTypeRepositoryInterface $repository,
    ) {}

    public function list(?int $perPage = null): Collection|LengthAwarePaginator
    {
        return $this->repository->listActive($perPage);
    }
}
