<?php

namespace App\Livewire\Dashboard;

use App\Services\DocumentationService;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DocumentationOverview extends Component
{
    public function render(DocumentationService $service): View
    {
        $stats = auth()->user()?->can('documentation.edit')
            ? $service->overviewStats()
            : [];

        return view('livewire.dashboard.documentation-overview', [
            'stats' => $stats,
        ]);
    }
}
