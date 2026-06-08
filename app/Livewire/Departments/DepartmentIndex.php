<?php

namespace App\Livewire\Departments;

use App\Services\DepartmentService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Departments')]
class DepartmentIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(DepartmentService $service): View
    {
        return view('livewire.departments.department-index', [
            'departments' => $service->paginate($this->search ?: null),
            'breadcrumbs' => [
                ['label' => 'People'],
                ['label' => 'Departments'],
            ],
        ]);
    }
}
