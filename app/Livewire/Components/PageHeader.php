<?php

namespace App\Livewire\Components;

use Livewire\Component;

class PageHeader extends Component
{
    public string $title;

    public ?string $description = null;

    public function render()
    {
        return view('livewire.components.page-header');
    }
}
