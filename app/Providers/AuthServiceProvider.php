<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\DeviceHistory;
use App\Models\DeviceMaintenance;
use App\Models\User;
use App\Policies\DashboardPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\DeviceAssignmentPolicy;
use App\Policies\DeviceHistoryPolicy;
use App\Policies\DeviceMaintenancePolicy;
use App\Policies\DevicePolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            if ($user->isSuperAdmin()) {
                return true;
            }

            return null;
        });

        Gate::policy(Device::class, DevicePolicy::class);
        Gate::policy(DeviceHistory::class, DeviceHistoryPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(DeviceAssignment::class, DeviceAssignmentPolicy::class);
        Gate::policy(DeviceMaintenance::class, DeviceMaintenancePolicy::class);

        Gate::define('viewDashboard', [DashboardPolicy::class, 'view']);
        Gate::define('viewAdminDashboardMetrics', [DashboardPolicy::class, 'viewAdminMetrics']);
        Gate::define('viewEmployeeDashboardMetrics', [DashboardPolicy::class, 'viewEmployeeMetrics']);

        Gate::define('manageDevices', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageDeviceHistories', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageUsers', fn (User $user): bool => $user->isAdmin());
        Gate::define('manageLookups', fn (User $user): bool => $user->isAdmin());

        Gate::define('admin', fn (User $user): bool => $user->isAdmin());
        Gate::define('employee', fn (User $user): bool => $user->isEmployee());
    }
}
