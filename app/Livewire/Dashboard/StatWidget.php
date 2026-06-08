<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class StatWidget extends Component
{
    public string $label;

    public int $value;

    public string $accent = 'indigo';

    public ?string $href = null;

    public function render()
    {
        return view('livewire.dashboard.stat-widget');
    }
}
