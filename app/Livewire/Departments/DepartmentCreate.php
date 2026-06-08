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
#[Title('Create Department')]
class DepartmentCreate extends Component
{
    public DepartmentForm $form;

    public function mount(): void
    {
        Gate::authorize('create', Department::class);
    }

    public function save(DepartmentService $service): void
    {
        Gate::authorize('create', Department::class);
        $this->form->validate();
        $service->create($this->form->toArray());
        session()->flash('status', 'Department created.');
        $this->redirect(route('departments.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.departments.department-form', [
            'managers' => User::query()->orderBy('name')->get(['id', 'name']),
            'heading' => 'Create Department',
            'breadcrumbs' => [['label' => 'People'], ['label' => 'Departments', 'url' => route('departments.index')], ['label' => 'Create']],
        ]);
    }
}
