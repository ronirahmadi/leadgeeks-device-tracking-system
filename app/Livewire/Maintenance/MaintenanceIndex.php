<?php

namespace App\Livewire\Maintenance;

use App\Enums\MaintenanceStatus;
use App\Models\DeviceMaintenance;
use App\Services\DeviceMaintenanceService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Maintenance')]
class MaintenanceIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $status = '';

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $ticketId, string $newStatus, DeviceMaintenanceService $service): void
    {
        $ticket = DeviceMaintenance::query()->findOrFail($ticketId);
        Gate::authorize('update', $ticket);

        $status = MaintenanceStatus::from($newStatus);

        if (! in_array($status, $ticket->maintenance_status->allowedTransitions(), true)) {
            return;
        }

        $service->updateStatus($ticket, $status, auth()->user());
        session()->flash('status', 'Ticket status updated.');
    }

    public function render(DeviceMaintenanceService $service): View
    {
        return view('livewire.maintenance.maintenance-index', [
            'tickets' => $service->paginate(15, $this->status ?: null),
            'openCount' => $service->openCount(),
            'statuses' => MaintenanceStatus::cases(),
            'canManage' => auth()->user()->can('maintenance.manage'),
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Maintenance']],
        ]);
    }
}
