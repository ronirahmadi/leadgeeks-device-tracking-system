<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Collection;
use Livewire\Component;

class RecentActivities extends Component
{
    public Collection $activities;

    public function render()
    {
        return view('livewire.dashboard.recent-activities');
    }
}
