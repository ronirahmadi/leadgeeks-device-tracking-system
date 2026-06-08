<?php

namespace App\Livewire\Profile;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Profile')]
class ProfileIndex extends Component
{
    public function render(): View
    {
        $user = auth()->user();

        return view('livewire.profile.profile-index', [
            'user' => $user,
            'breadcrumbs' => [['label' => 'Profile']],
        ]);
    }
}
