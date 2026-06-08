<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DepartmentService
{
    public function paginate(?string $search = null, int $perPage = 15): LengthAwarePaginator
    {
        return Department::query()
            ->with(['manager:id,name,employee_id'])
            ->withCount('employees')
            ->when($search, fn ($q) => $q->search($search))
            ->ordered()
            ->paginate($perPage);
    }

    public function create(array $data): Department
    {
        return Department::query()->create($data);
    }

    public function update(Department $department, array $data): Department
    {
        $department->update($data);

        return $department->fresh(['manager']);
    }
}
