<?php

namespace App\Services;

use App\Exports\AssignmentsExport;
use App\Exports\MaintenanceExport;
use App\Models\DeviceAssignment;
use App\Models\DeviceMaintenance;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportExportService
{
    public function assignments(?string $from = null, ?string $to = null): BinaryFileResponse
    {
        $query = DeviceAssignment::query()
            ->with(['device', 'assignee', 'assigner'])
            ->when($from, fn ($q) => $q->whereDate('assigned_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('assigned_date', '<=', $to))
            ->orderByDesc('assigned_date');

        return Excel::download(
            new AssignmentsExport($query),
            'assignments-'.now()->format('Y-m-d').'.csv',
            ExcelFormat::CSV,
        );
    }

    public function maintenance(?string $from = null, ?string $to = null): BinaryFileResponse
    {
        $query = DeviceMaintenance::query()
            ->with(['device', 'reporter', 'technician'])
            ->when($from, fn ($q) => $q->whereDate('repair_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('repair_date', '<=', $to))
            ->orderByDesc('created_at');

        return Excel::download(
            new MaintenanceExport($query),
            'maintenance-'.now()->format('Y-m-d').'.csv',
            ExcelFormat::CSV,
        );
    }
}
