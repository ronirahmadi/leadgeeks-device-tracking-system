<?php

namespace App\Livewire\Employees;

use App\Models\User;
use App\Services\EmployeeService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Employee Profile')]
class EmployeeShow extends Component
{
    public User $user;

    public function mount(User $user): void
    {
        Gate::authorize('view', $user);
        $this->user = $user->load(['departmentRelation', 'assignedDevices.deviceType', 'assignedDevices.status', 'deviceAssignments.device']);
    }

    public function deactivate(EmployeeService $service): void
    {
        Gate::authorize('update', $this->user);

        $service->deactivate($this->user, auth()->user());
        $this->user->refresh();

        session()->flash('status', 'Employee deactivated.');
    }

    public function render(): View
    {
        return view('livewire.employees.employee-show', [
            'breadcrumbs' => [
                ['label' => 'People'],
                ['label' => 'Employees', 'url' => route('employees.index')],
                ['label' => $this->user->name],
            ],
        ]);
    }
}
