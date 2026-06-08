<?php

namespace App\Livewire\ActivityLogs;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('components.layouts.livewire')]
#[Title('Activity Logs')]
class ActivityLogIndex extends Component
{
    use WithPagination;

    public function render(): View
    {
        return view('livewire.activity-logs.activity-log-index', [
            'logs' => Activity::query()->with('causer')->latest()->paginate(20),
            'breadcrumbs' => [['label' => 'Reports'], ['label' => 'Activity Logs']],
        ]);
    }
}
