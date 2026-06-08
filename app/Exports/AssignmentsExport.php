<?php

namespace App\Exports;

use App\Models\DeviceAssignment;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssignmentsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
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
        return ['Device', 'Assignee', 'Assigned By', 'Assigned Date', 'Returned Date', 'Status', 'Notes'];
    }

    public function map($row): array
    {
        /** @var DeviceAssignment $row */
        return [
            $row->device?->display_label,
            $row->assignee?->display_name,
            $row->assigner?->name,
            $row->assigned_date?->format('Y-m-d'),
            $row->returned_date?->format('Y-m-d'),
            $row->status?->label(),
            $row->assignment_notes,
        ];
    }
}
