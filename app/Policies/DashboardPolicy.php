<?php

namespace App\Policies;

use App\Models\User;

class DashboardPolicy
{
    public function view(User $user): bool
    {
        return $user->can('dashboard.view');
    }

    public function viewAdminMetrics(User $user): bool
    {
        return $user->canManageAssets();
    }

    public function viewEmployeeMetrics(User $user): bool
    {
        return $user->isEmployee();
    }
}
