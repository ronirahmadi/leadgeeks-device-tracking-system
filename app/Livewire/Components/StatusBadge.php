<?php

namespace App\Livewire\Components;

use Livewire\Component;

class StatusBadge extends Component
{
    public string $name;

    public string $color = '#6b7280';

    public function render()
    {
        return view('livewire.components.status-badge');
    }
}
