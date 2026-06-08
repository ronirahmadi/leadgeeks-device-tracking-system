<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Settings')]
class SettingsIndex extends Component
{
    public function render(): View
    {
        return view('livewire.admin.settings-index', [
            'breadcrumbs' => [['label' => 'Administration'], ['label' => 'Settings']],
        ]);
    }
}
