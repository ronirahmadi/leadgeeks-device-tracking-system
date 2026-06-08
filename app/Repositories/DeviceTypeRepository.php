<?php

namespace App\Repositories;

use App\Models\DeviceType;
use App\Repositories\Contracts\DeviceTypeRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeviceTypeRepository extends BaseRepository implements DeviceTypeRepositoryInterface
{
    public function __construct(DeviceType $model)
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
