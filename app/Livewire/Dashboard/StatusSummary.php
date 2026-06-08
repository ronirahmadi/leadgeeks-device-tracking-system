<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Collection;
use Livewire\Component;

class StatusSummary extends Component
{
    public Collection $statuses;

    public int $totalDevices = 0;

    public function render()
    {
        return view('livewire.dashboard.status-summary');
    }
}
