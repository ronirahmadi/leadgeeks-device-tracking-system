<?php

namespace App\Livewire\Forms;

use App\Enums\EmploymentStatus;
use App\Enums\UserRole;
use Illuminate\Validation\Rule;
use Livewire\Form;

class EmployeeForm extends Form
{
    public ?string $employee_id = null;

    public string $name = '';

    public string $email = '';

    public ?int $department_id = null;

    public ?string $department = null;

    public ?string $position = null;

    public ?string $phone = null;

    public string $role = 'employee';

    public string $employment_status = 'active';

    public ?string $password = null;

    public function rules(?int $userId = null): array
    {
        return [
            'employee_id' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_id')->ignore($userId)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            'employment_status' => ['required', Rule::in(array_column(EmploymentStatus::cases(), 'value'))],
            'password' => [$userId ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'employee_id' => $this->employee_id,
            'name' => $this->name,
            'email' => $this->email,
            'department_id' => $this->department_id,
            'position' => $this->position,
            'phone' => $this->phone,
            'role' => UserRole::from($this->role),
            'employment_status' => EmploymentStatus::from($this->employment_status),
            'password' => $this->password,
        ], fn ($v) => $v !== null && $v !== '');
    }
}
