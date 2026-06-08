<?php

namespace App\Repositories;

use App\Models\DeviceStatus;
use App\Repositories\Contracts\DeviceStatusRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeviceStatusRepository extends BaseRepository implements DeviceStatusRepositoryInterface
{
    public function __construct(DeviceStatus $model)
    {
        parent::__construct($model);
    }

    public function listActive(?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = $this->model->newQuery()->active()->ordered();

        if ($perPage) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }
}
