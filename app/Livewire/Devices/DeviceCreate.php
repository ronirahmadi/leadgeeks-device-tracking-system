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
#[Title('Create Device')]
class DeviceCreate extends Component
{
    public DeviceForm $form;

    public function mount(): void
    {
        Gate::authorize('create', Device::class);

        $defaultStatus = DeviceStatus::query()->bySlug('available')->first();
        if ($defaultStatus) {
            $this->form->status_id = $defaultStatus->id;
        }
    }

    public function save(): void
    {
        Gate::authorize('create', Device::class);

        $this->form->validate();

        $device = app(DeviceService::class)->create(
            $this->form->toArray(),
            auth()->user(),
        );

        session()->flash('status', 'Device created successfully.');

        $this->redirect(route('devices.show', $device), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.devices.device-form', [
            'device' => null,
            'deviceTypes' => DeviceType::query()->active()->ordered()->get(),
            'statuses' => DeviceStatus::query()->active()->ordered()->get(),
            'users' => User::query()->orderBy('name')->get(),
            'heading' => 'Create Device',
            'submitLabel' => 'Create Device',
        ]);
    }
}
