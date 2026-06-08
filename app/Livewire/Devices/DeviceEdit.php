<?php

namespace App\Livewire\Devices;

use App\Livewire\Forms\DeviceForm;
use App\Models\Device;
use App\Models\DeviceStatus;
use App\Models\DeviceType;
use App\Models\User;
use App\Services\DeviceService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Edit Device')]
class DeviceEdit extends Component
{
    public Device $device;

    public DeviceForm $form;

    public function mount(Device $device): void
    {
        Gate::authorize('update', $device);

        $this->device = $device;
        $this->form->setDevice($device);
    }

    public function save(): void
    {
        Gate::authorize('update', $this->device);

        $this->form->validate();

        app(DeviceService::class)->update(
            $this->device,
            $this->form->toArray(),
            auth()->user(),
        );

        session()->flash('status', 'Device updated successfully.');

        $this->redirect(route('devices.show', $this->device), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.devices.device-form', [
            'device' => $this->device,
            'deviceTypes' => DeviceType::query()->active()->ordered()->get(),
            'statuses' => DeviceStatus::query()->active()->ordered()->get(),
            'users' => User::query()->orderBy('name')->get(),
            'heading' => 'Edit Device',
            'submitLabel' => 'Update Device',
        ]);
    }
}
