<?php

use App\Http\Controllers\Web\DeviceExportController;
use App\Http\Controllers\Web\DeviceHistoryController;
use App\Http\Controllers\Web\ReportExportController;
use App\Livewire\ActivityLogs\ActivityLogIndex;
use App\Livewire\Admin\RoleIndex;
use App\Livewire\Admin\SettingsIndex;
use App\Livewire\Assignments\AssignmentIndex;
use App\Livewire\Dashboard\DashboardIndex;
use App\Livewire\Documentation\DocumentationCenter;
use App\Livewire\Documentation\DocumentationCreate;
use App\Livewire\Documentation\DocumentationEdit;
use App\Livewire\Documentation\DocumentationManageIndex;
use App\Livewire\Documentation\DocumentationPreview;
use App\Livewire\Documentation\DocumentationShow;
use App\Livewire\Documentation\DocumentationVersions;
use App\Livewire\Departments\DepartmentCreate;
use App\Livewire\Departments\DepartmentEdit;
use App\Livewire\Departments\DepartmentIndex;
use App\Livewire\DeviceStatuses\DeviceStatusIndex;
use App\Livewire\DeviceTypes\DeviceTypeIndex;
use App\Livewire\Devices\DeviceCreate;
use App\Livewire\Devices\DeviceEdit;
use App\Livewire\Devices\DeviceIndex;
use App\Livewire\Devices\DeviceShow;
use App\Livewire\Employees\EmployeeCreate;
use App\Livewire\Faq\FaqIndex;
use App\Livewire\Faq\FaqManageIndex;
use App\Livewire\Employees\EmployeeEdit;
use App\Livewire\Employees\EmployeeIndex;
use App\Livewire\Employees\EmployeeShow;
use App\Livewire\Maintenance\MaintenanceCreate;
use App\Livewire\Profile\ProfileIndex;
use App\Livewire\ReleaseNotes\ReleaseNoteIndex;
use App\Livewire\ReleaseNotes\ReleaseNoteManageIndex;
use App\Livewire\Maintenance\MaintenanceIndex;
use App\Livewire\Reports\ReportIndex;
use App\Livewire\Reports\WarrantyReport;
use App\Models\Department;
use App\Models\Device;
use App\Models\DeviceHistory;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardIndex::class)
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::middleware('permission:devices.view')->prefix('devices')->name('devices.')->group(function () {
        Route::get('/', DeviceIndex::class)->name('index');
        Route::get('/export', DeviceExportController::class)->name('export')->middleware('permission:devices.export');
        Route::get('/create', DeviceCreate::class)->name('create')->middleware('permission:devices.create');
        Route::get('/{device}', DeviceShow::class)->name('show')->can('view', 'device');
        Route::get('/{device}/edit', DeviceEdit::class)->name('edit')->can('update', 'device');
    });

    Route::middleware('permission:device-types.view')->get('/device-types', DeviceTypeIndex::class)->name('device-types.index');
    Route::middleware('permission:device-statuses.view')->get('/device-statuses', DeviceStatusIndex::class)->name('device-statuses.index');

    Route::middleware('permission:assignments.view')->get('/assignments', AssignmentIndex::class)->name('assignments.index');
    Route::middleware('permission:maintenance.view')->prefix('maintenance')->name('maintenance.')->group(function () {
        Route::get('/', MaintenanceIndex::class)->name('index');
        Route::get('/create', MaintenanceCreate::class)->name('create')->middleware('permission:maintenance.manage');
    });

    Route::middleware('permission:employees.view')->prefix('employees')->name('employees.')->group(function () {
        Route::get('/', EmployeeIndex::class)->name('index');
        Route::get('/create', EmployeeCreate::class)->name('create')->middleware('permission:employees.manage');
        Route::get('/{user}', EmployeeShow::class)->name('show');
        Route::get('/{user}/edit', EmployeeEdit::class)->name('edit')->middleware('permission:employees.manage');
    });

    Route::middleware('permission:departments.view')->prefix('departments')->name('departments.')->group(function () {
        Route::get('/', DepartmentIndex::class)->name('index');
        Route::get('/create', DepartmentCreate::class)->name('create')->middleware('permission:departments.manage');
        Route::get('/{department}/edit', DepartmentEdit::class)->name('edit')->middleware('permission:departments.manage');
    });

    Route::middleware('permission:activity-logs.view')->get('/activity-logs', ActivityLogIndex::class)->name('activity-logs.index');

    Route::middleware('permission:device-history.view')->prefix('device-histories')->name('device-histories.')->group(function () {
        Route::get('/', [DeviceHistoryController::class, 'index'])->name('index');
        Route::get('/{deviceHistory}', [DeviceHistoryController::class, 'show'])->name('show')->can('view', 'deviceHistory');
    });

    Route::middleware('permission:reports.view')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', ReportIndex::class)->name('index');
        Route::get('/warranty', WarrantyReport::class)->name('warranty');
        Route::get('/assignments/export', [ReportExportController::class, 'assignments'])->name('assignments.export')->middleware('permission:reports.export');
        Route::get('/maintenance/export', [ReportExportController::class, 'maintenance'])->name('maintenance.export')->middleware('permission:reports.export');
    });

    Route::middleware('permission:roles.view')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/roles', RoleIndex::class)->name('roles.index');
        Route::get('/settings', SettingsIndex::class)->name('settings.index')->middleware('permission:settings.view');
    });

    Route::get('profile', ProfileIndex::class)->name('profile');

    Route::middleware('permission:documentation.view')->prefix('system')->name('')->group(function () {
        Route::prefix('documentation')->name('documentation.')->group(function () {
            Route::get('/', DocumentationCenter::class)->name('index');
            Route::get('/articles/{slug}', DocumentationShow::class)->name('show');

            Route::middleware('permission:documentation.create')->prefix('manage')->name('manage.')->group(function () {
                Route::get('/', DocumentationManageIndex::class)->name('index');
                Route::get('/create', DocumentationCreate::class)->name('create');
                Route::get('/{documentation}/edit', DocumentationEdit::class)->name('edit')->can('update', 'documentation');
                Route::get('/{documentation}/preview', DocumentationPreview::class)->name('preview')->can('view', 'documentation');
                Route::get('/{documentation}/versions', DocumentationVersions::class)->name('versions')->can('update', 'documentation');
            });
        });

        Route::prefix('faq')->name('faq.')->group(function () {
            Route::get('/', FaqIndex::class)->name('index');
            Route::get('/manage', FaqManageIndex::class)->name('manage.index')->middleware('permission:faq.manage');
        });

        Route::prefix('release-notes')->name('release-notes.')->group(function () {
            Route::get('/', ReleaseNoteIndex::class)->name('index');
            Route::get('/manage', ReleaseNoteManageIndex::class)->name('manage.index')->middleware('permission:release_notes.manage');
        });
    });
});

require __DIR__.'/auth.php';
