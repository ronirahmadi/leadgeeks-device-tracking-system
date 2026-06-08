<?php

namespace App\Enums;

enum SystemPermission: string
{
    case ViewDashboard = 'dashboard.view';
    case ViewDevices = 'devices.view';
    case CreateDevices = 'devices.create';
    case UpdateDevices = 'devices.update';
    case DeleteDevices = 'devices.delete';
    case RestoreDevices = 'devices.restore';
    case ExportDevices = 'devices.export';
    case BulkDevices = 'devices.bulk';
    case ViewDeviceTypes = 'device-types.view';
    case ManageDeviceTypes = 'device-types.manage';
    case ViewDeviceStatuses = 'device-statuses.view';
    case ManageDeviceStatuses = 'device-statuses.manage';
    case ViewAssignments = 'assignments.view';
    case ManageAssignments = 'assignments.manage';
    case ViewMaintenance = 'maintenance.view';
    case ManageMaintenance = 'maintenance.manage';
    case ViewEmployees = 'employees.view';
    case ManageEmployees = 'employees.manage';
    case ViewDepartments = 'departments.view';
    case ManageDepartments = 'departments.manage';
    case ViewActivityLogs = 'activity-logs.view';
    case ViewDeviceHistory = 'device-history.view';
    case ViewReports = 'reports.view';
    case ExportReports = 'reports.export';
    case ViewRoles = 'roles.view';
    case ManageRoles = 'roles.manage';
    case ViewSettings = 'settings.view';
    case ManageSettings = 'settings.manage';
    case ViewDocumentation = 'documentation.view';
    case CreateDocumentation = 'documentation.create';
    case EditDocumentation = 'documentation.edit';
    case DeleteDocumentation = 'documentation.delete';
    case PublishDocumentation = 'documentation.publish';
    case ManageFaq = 'faq.manage';
    case ManageReleaseNotes = 'release_notes.manage';

    /** @return list<string> */
    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }
}
