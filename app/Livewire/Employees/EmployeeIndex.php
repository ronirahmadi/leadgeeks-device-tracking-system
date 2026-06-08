<?php

namespace App\Livewire\Employees;

use App\Services\EmployeeService;
use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Employees')]
class EmployeeIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $departmentId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(EmployeeService $service, LookupCacheService $lookup): View
    {
        return view('livewire.employees.employee-index', [
            'employees' => $service->paginate($this->search ?: null, $this->departmentId),
            'departments' => $lookup->activeDepartments(),
            'breadcrumbs' => [['label' => 'People'], ['label' => 'Employees']],
        ]);
    }
}
