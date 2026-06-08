<?php

namespace Database\Seeders;

use App\Enums\SystemPermission;
use App\Enums\SystemRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (SystemPermission::all() as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'sanctum']);
        }

        $matrix = [
            SystemRole::SuperAdmin->value => SystemPermission::all(),
            SystemRole::Admin->value => SystemPermission::all(),
            SystemRole::ITStaff->value => [
                SystemPermission::ViewDashboard->value,
                SystemPermission::ViewDevices->value,
                SystemPermission::CreateDevices->value,
                SystemPermission::UpdateDevices->value,
                SystemPermission::ExportDevices->value,
                SystemPermission::BulkDevices->value,
                SystemPermission::ViewDeviceTypes->value,
                SystemPermission::ViewDeviceStatuses->value,
                SystemPermission::ViewAssignments->value,
                SystemPermission::ManageAssignments->value,
                SystemPermission::ViewMaintenance->value,
                SystemPermission::ManageMaintenance->value,
                SystemPermission::ViewEmployees->value,
                SystemPermission::ViewDepartments->value,
                SystemPermission::ViewActivityLogs->value,
                SystemPermission::ViewDeviceHistory->value,
                SystemPermission::ViewReports->value,
                SystemPermission::ExportReports->value,
                SystemPermission::ViewDocumentation->value,
            ],
            SystemRole::Employee->value => [
                SystemPermission::ViewDashboard->value,
                SystemPermission::ViewDevices->value,
                SystemPermission::ExportDevices->value,
                SystemPermission::ViewAssignments->value,
                SystemPermission::ViewMaintenance->value,
                SystemPermission::ViewDeviceHistory->value,
                SystemPermission::ViewDocumentation->value,
            ],
        ];

        foreach ($matrix as $roleName => $permissions) {
            $role = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);

            $apiRole = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'sanctum']);
            $apiRole->syncPermissions($permissions);
        }
    }
}
