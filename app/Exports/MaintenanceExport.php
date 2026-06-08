<?php

namespace App\Exports;

use App\Models\DeviceMaintenance;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaintenanceExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(
        private readonly Builder $query,
    ) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['Device', 'Issue', 'Status', 'Reporter', 'Technician', 'Cost', 'Repair Date', 'Completion Date'];
    }

    public function map($row): array
    {
        /** @var DeviceMaintenance $row */
        return [
            $row->device?->asset_code,
            $row->issue_description,
            $row->maintenance_status?->label(),
            $row->reporter?->name,
            $row->technician?->name,
            $row->cost,
            $row->repair_date?->format('Y-m-d'),
            $row->completion_date?->format('Y-m-d'),
        ];
    }
}
