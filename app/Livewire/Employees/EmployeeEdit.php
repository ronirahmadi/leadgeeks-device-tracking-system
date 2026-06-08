<?php

namespace App\Livewire\Employees;

use App\Enums\UserRole;
use App\Livewire\Forms\EmployeeForm;
use App\Models\User;
use App\Services\EmployeeService;
use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.livewire')]
#[Title('Edit Employee')]
class EmployeeEdit extends Component
{
    use WithFileUploads;

    public EmployeeForm $form;

    public User $user;

    public $profile_photo;

    public function mount(User $user): void
    {
        Gate::authorize('update', $user);
        $this->user = $user;
        $this->form->fill([
            'employee_id' => $user->employee_id,
            'name' => $user->name,
            'email' => $user->email,
            'department_id' => $user->department_id,
            'position' => $user->position,
            'phone' => $user->phone,
            'role' => $user->role?->value ?? 'employee',
            'employment_status' => $user->employment_status?->value ?? 'active',
        ]);
    }

    public function save(EmployeeService $service): void
    {
        Gate::authorize('update', $this->user);
        $this->form->validate($this->form->rules($this->user->id));
        $this->validate(['profile_photo' => 'nullable|image|max:2048']);

        $data = $this->form->toArray();
        if ($this->profile_photo) {
            $data['profile_photo'] = $this->profile_photo->store('profile-photos', 'public');
        }

        $service->update($this->user, $data, auth()->user());
        $this->user->syncRoles([$this->form->role]);

        session()->flash('status', 'Employee updated.');
        $this->redirect(route('employees.show', $this->user), navigate: true);
    }

    public function render(LookupCacheService $lookup): View
    {
        return view('livewire.employees.employee-form', [
            'departments' => $lookup->activeDepartments(),
            'roles' => UserRole::cases(),
            'heading' => 'Edit Employee',
            'existingPhoto' => $this->user->profile_photo,
            'breadcrumbs' => [['label' => 'People'], ['label' => 'Employees', 'url' => route('employees.index')], ['label' => $this->user->name]],
        ]);
    }
}
