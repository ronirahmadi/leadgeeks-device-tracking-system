<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\DeviceAssignmentController;
use App\Http\Controllers\Api\V1\DeviceController;
use App\Http\Controllers\Api\V1\DeviceExportController;
use App\Http\Controllers\Api\V1\DeviceMaintenanceController;
use App\Http\Controllers\Api\V1\DeviceStatusController;
use App\Http\Controllers\Api\V1\DeviceTypeController;
use App\Http\Controllers\Api\V1\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('api.v1.health');

Route::prefix('auth')->name('api.v1.auth.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthController::class, 'me'])->name('me');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.v1.dashboard');

    Route::get('/devices/export', DeviceExportController::class)->name('api.v1.devices.export');
    Route::post('/devices/{device}/restore', [DeviceController::class, 'restore'])->name('api.v1.devices.restore');
    Route::apiResource('devices', DeviceController::class)->names('api.v1.devices');

    Route::get('/device-types', [DeviceTypeController::class, 'index'])->name('api.v1.device-types.index');
    Route::get('/statuses', [DeviceStatusController::class, 'index'])->name('api.v1.statuses.index');

    Route::apiResource('departments', DepartmentController::class)->only(['index', 'store', 'show', 'update'])->names('api.v1.departments');

    Route::get('/assignments', [DeviceAssignmentController::class, 'index'])->name('api.v1.assignments.index');
    Route::post('/assignments', [DeviceAssignmentController::class, 'store'])->name('api.v1.assignments.store');
    Route::post('/devices/{device}/return', [DeviceAssignmentController::class, 'returnDevice'])->name('api.v1.devices.return');

    Route::get('/maintenance', [DeviceMaintenanceController::class, 'index'])->name('api.v1.maintenance.index');
    Route::post('/maintenance', [DeviceMaintenanceController::class, 'store'])->name('api.v1.maintenance.store');
    Route::patch('/maintenance/{maintenance}/status', [DeviceMaintenanceController::class, 'updateStatus'])->name('api.v1.maintenance.update-status');
});
