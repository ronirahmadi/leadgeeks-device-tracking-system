<?php

namespace App\Livewire\DeviceStatuses;

use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Device Statuses')]
class DeviceStatusIndex extends Component
{
    public function render(LookupCacheService $lookup): View
    {
        return view('livewire.device-statuses.device-status-index', [
            'statuses' => $lookup->activeDeviceStatuses(),
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Device Statuses']],
        ]);
    }
}
