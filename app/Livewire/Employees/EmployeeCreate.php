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
#[Title('Create Employee')]
class EmployeeCreate extends Component
{
    use WithFileUploads;

    public EmployeeForm $form;

    public $profile_photo;

    public function mount(): void
    {
        Gate::authorize('create', User::class);
        $this->form->role = UserRole::Employee->value;
    }

    public function save(EmployeeService $service): void
    {
        Gate::authorize('create', User::class);
        $this->validate(
            collect($this->form->rules())
                ->mapWithKeys(fn ($rule, $key) => ["form.{$key}" => $rule])
                ->merge(['profile_photo' => 'nullable|image|max:2048'])
                ->all(),
        );

        $data = $this->form->toArray();
        if ($this->profile_photo) {
            $data['profile_photo'] = $this->profile_photo->store('profile-photos', 'public');
        }

        $employee = $service->create($data, auth()->user());
        $employee->syncRoles([$this->form->role]);

        session()->flash('status', 'Employee created.');
        $this->redirect(route('employees.show', $employee), navigate: true);
    }

    public function render(LookupCacheService $lookup): View
    {
        return view('livewire.employees.employee-form', [
            'departments' => $lookup->activeDepartments(),
            'roles' => UserRole::cases(),
            'heading' => 'Create Employee',
            'breadcrumbs' => [['label' => 'People'], ['label' => 'Employees', 'url' => route('employees.index')], ['label' => 'Create']],
        ]);
    }
}
