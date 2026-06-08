<?php

namespace App\Livewire\Reports;

use App\Services\WarrantyService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Warranty Report')]
class WarrantyReport extends Component
{
    public function render(WarrantyService $warranty): View
    {
        $user = auth()->user();

        return view('livewire.reports.warranty-report', [
            'summary' => $warranty->summary($user),
            'expiring30' => $warranty->expiringWithin($user, 30),
            'expiring60' => $warranty->expiringWithin($user, 60),
            'breadcrumbs' => [['label' => 'Reports', 'url' => route('reports.index')], ['label' => 'Warranty']],
        ]);
    }
}
