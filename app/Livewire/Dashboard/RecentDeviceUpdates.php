<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Collection;
use Livewire\Component;

class RecentDeviceUpdates extends Component
{
    public Collection $devices;

    public function render()
    {
        return view('livewire.dashboard.recent-device-updates');
    }
}
