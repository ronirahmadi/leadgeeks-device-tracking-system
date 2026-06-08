<?php

namespace App\Livewire\Departments;

use App\Livewire\Forms\DepartmentForm;
use App\Models\Department;
use App\Models\User;
use App\Services\DepartmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Edit Department')]
class DepartmentEdit extends Component
{
    public DepartmentForm $form;

    public Department $department;

    public function mount(Department $department): void
    {
        Gate::authorize('update', $department);
        $this->department = $department;
        $this->form->fill($department->only(['name', 'description', 'manager_id', 'is_active']));
    }

    public function save(DepartmentService $service): void
    {
        Gate::authorize('update', $this->department);
        $this->form->validate();
        $service->update($this->department, $this->form->toArray());
        session()->flash('status', 'Department updated.');
        $this->redirect(route('departments.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.departments.department-form', [
            'managers' => User::query()->orderBy('name')->get(['id', 'name']),
            'heading' => 'Edit Department',
            'breadcrumbs' => [['label' => 'People'], ['label' => 'Departments', 'url' => route('departments.index')], ['label' => $this->department->name]],
        ]);
    }
}
