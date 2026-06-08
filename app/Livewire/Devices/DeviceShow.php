<?php

namespace App\Livewire\Devices;

use App\Models\Device;
use App\Services\DeviceService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Device Details')]
class DeviceShow extends Component
{
    public Device $device;

    public function mount(Device $device): void
    {
        Gate::authorize('view', $device);

        $this->device = $device->load([
            'deviceType',
            'status',
            'assignedUser',
        ]);
    }

    public function delete(): void
    {
        Gate::authorize('delete', $this->device);

        app(DeviceService::class)->delete($this->device, auth()->user());

        session()->flash('status', 'Device deleted successfully.');

        $this->redirect(route('devices.index'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.devices.device-show', [
            'canManage' => auth()->user()->can('update', $this->device),
            'canDelete' => auth()->user()->can('delete', $this->device),
        ]);
    }
}
