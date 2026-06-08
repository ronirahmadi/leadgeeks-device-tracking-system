<?php

namespace App\Livewire\Components;

use Livewire\Component;

class EmptyState extends Component
{
    public string $title = 'No records found';

    public string $message = 'Try adjusting your search or filters.';

    public function render()
    {
        return view('livewire.components.empty-state');
    }
}
