<?php

namespace App\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface DeviceStatusRepositoryInterface extends RepositoryInterface
{
    public function listActive(?int $perPage = null): Collection|LengthAwarePaginator;
}
