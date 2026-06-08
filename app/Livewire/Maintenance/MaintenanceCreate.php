<?php

namespace App\Livewire\Maintenance;

use App\Livewire\Forms\MaintenanceForm;
use App\Models\Device;
use App\Models\DeviceMaintenance;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\DeviceMaintenanceService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Create Maintenance Ticket')]
class MaintenanceCreate extends Component
{
    public MaintenanceForm $form;

    public function mount(): void
    {
        Gate::authorize('create', DeviceMaintenance::class);
        $this->form->repair_date = now()->toDateString();
    }

    public function save(DeviceMaintenanceService $service): void
    {
        Gate::authorize('create', DeviceMaintenance::class);
        $this->form->validate();

        $device = Device::query()->findOrFail($this->form->device_id);
        $service->create($device, $this->form->toArray(), auth()->user());

        session()->flash('status', 'Maintenance ticket created.');
        $this->redirect(route('maintenance.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.maintenance.maintenance-form', [
            'devices' => Device::query()->orderBy('asset_code')->get(['id', 'asset_code', 'device_name']),
            'technicians' => User::query()
                ->whereIn('role', [UserRole::Admin, UserRole::ITStaff, UserRole::SuperAdmin])
                ->orderBy('name')
                ->get(['id', 'name']),
            'heading' => 'Create Maintenance Ticket',
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Maintenance', 'url' => route('maintenance.index')], ['label' => 'Create']],
        ]);
    }
}
