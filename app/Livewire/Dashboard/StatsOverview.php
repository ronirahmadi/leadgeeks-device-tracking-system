<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class StatsOverview extends Component
{
    /** @var array{total: int, assigned: int, unassigned: int, in_repair: int} */
    public array $stats = [];

    public function render()
    {
        return view('livewire.dashboard.stats-overview');
    }
}
