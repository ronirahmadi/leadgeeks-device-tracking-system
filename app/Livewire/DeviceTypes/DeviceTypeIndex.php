<?php

namespace App\Livewire\DeviceTypes;

use App\Services\LookupCacheService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Device Types')]
class DeviceTypeIndex extends Component
{
    public function render(LookupCacheService $lookup): View
    {
        return view('livewire.device-types.device-type-index', [
            'types' => $lookup->activeDeviceTypes(),
            'breadcrumbs' => [['label' => 'Assets'], ['label' => 'Device Types']],
        ]);
    }
}
