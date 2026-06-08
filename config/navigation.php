<?php

use App\Enums\SystemPermission;

return [
    [
        'label' => 'Dashboard',
        'icon' => 'home',
        'route' => 'dashboard',
        'permission' => SystemPermission::ViewDashboard->value,
    ],
    [
        'label' => 'Assets',
        'icon' => 'cube',
        'children' => [
            ['label' => 'Devices', 'route' => 'devices.index', 'permission' => SystemPermission::ViewDevices->value],
            ['label' => 'Device Types', 'route' => 'device-types.index', 'permission' => SystemPermission::ViewDeviceTypes->value],
            ['label' => 'Device Statuses', 'route' => 'device-statuses.index', 'permission' => SystemPermission::ViewDeviceStatuses->value],
            ['label' => 'Assignments', 'route' => 'assignments.index', 'permission' => SystemPermission::ViewAssignments->value],
            ['label' => 'Maintenance', 'route' => 'maintenance.index', 'permission' => SystemPermission::ViewMaintenance->value],
        ],
    ],
    [
        'label' => 'People',
        'icon' => 'users',
        'children' => [
            ['label' => 'Employees', 'route' => 'employees.index', 'permission' => SystemPermission::ViewEmployees->value],
            ['label' => 'Departments', 'route' => 'departments.index', 'permission' => SystemPermission::ViewDepartments->value],
        ],
    ],
    [
        'label' => 'Reports',
        'icon' => 'chart',
        'children' => [
            ['label' => 'Activity Logs', 'route' => 'activity-logs.index', 'permission' => SystemPermission::ViewActivityLogs->value],
            ['label' => 'Device History', 'route' => 'device-histories.index', 'permission' => SystemPermission::ViewDeviceHistory->value],
            ['label' => 'Exports', 'route' => 'reports.index', 'permission' => SystemPermission::ViewReports->value],
        ],
    ],
    [
        'label' => 'System',
        'icon' => 'book',
        'children' => [
            ['label' => 'Documentation', 'route' => 'documentation.index', 'permission' => SystemPermission::ViewDocumentation->value],
            ['label' => 'FAQ', 'route' => 'faq.index', 'permission' => SystemPermission::ViewDocumentation->value],
            ['label' => 'Release Notes', 'route' => 'release-notes.index', 'permission' => SystemPermission::ViewDocumentation->value],
        ],
    ],
    [
        'label' => 'Administration',
        'icon' => 'cog',
        'children' => [
            ['label' => 'Roles', 'route' => 'admin.roles.index', 'permission' => SystemPermission::ViewRoles->value],
            ['label' => 'Settings', 'route' => 'admin.settings.index', 'permission' => SystemPermission::ViewSettings->value],
        ],
    ],
];
