<?php

namespace App\Livewire\Dashboard;

use App\Services\DashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Dashboard')]
class DashboardIndex extends Component
{
    public function mount(): void
    {
        Gate::authorize('viewDashboard');
    }

    public function render(): View
    {
        $dashboard = app(DashboardService::class)->getWebDashboard(auth()->user());

        return view('livewire.dashboard.dashboard-index', [
            'stats' => $dashboard['stats'],
            'recentActivities' => $dashboard['recent_activities'],
            'recentDeviceUpdates' => $dashboard['recent_device_updates'],
            'recentAssignments' => $dashboard['recent_assignments'],
            'recentMaintenance' => $dashboard['recent_maintenance'],
            'statusSummary' => $dashboard['status_summary'],
            'typeDistribution' => $dashboard['type_distribution'],
            'departmentDistribution' => $dashboard['department_distribution'],
            'mostAssignedTypes' => $dashboard['most_assigned_types'],
            'totalDevices' => $dashboard['stats']['total'],
            'isAdmin' => $dashboard['is_admin'],
            'breadcrumbs' => [['label' => 'Dashboard']],
        ]);
    }
}
