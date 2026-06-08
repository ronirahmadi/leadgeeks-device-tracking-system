<?php

namespace App\Livewire\Reports;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Reports')]
class ReportIndex extends Component
{
    public function render(): View
    {
        return view('livewire.reports.report-index', [
            'breadcrumbs' => [['label' => 'Reports']],
        ]);
    }
}
