<?php

namespace App\Services;

use App\Enums\EmploymentStatus;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class EmployeeService
{
    public function paginate(?string $search = null, ?int $departmentId = null, int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->with(['departmentRelation:id,name'])
            ->withCount('assignedDevices')
            ->when($search, fn ($q) => $q->search($search))
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data, User $creator): User
    {
        $data['password'] = Hash::make($data['password'] ?? 'password');
        $data['created_by'] = $creator->id;

        return User::query()->create($data);
    }

    public function update(User $employee, array $data, User $updater): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['updated_by'] = $updater->id;
        $employee->update($data);

        return $employee->fresh(['departmentRelation']);
    }

    public function deactivate(User $employee, User $performer): User
    {
        $employee->update([
            'employment_status' => EmploymentStatus::Inactive,
            'updated_by' => $performer->id,
        ]);

        return $employee;
    }
}
