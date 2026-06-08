<?php

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.livewire')]
#[Title('Roles & Permissions')]
class RoleIndex extends Component
{
    public function render(): View
    {
        return view('livewire.admin.role-index', [
            'roles' => Role::query()->where('guard_name', 'web')->with('permissions')->get(),
            'breadcrumbs' => [['label' => 'Administration'], ['label' => 'Roles']],
        ]);
    }
}
