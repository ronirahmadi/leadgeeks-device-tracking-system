<?php

namespace App\Exports;

use App\Models\Device;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DevicesExport implements FromQuery, ShouldAutoSize, WithChunkReading, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(
        private readonly Builder $query,
    ) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'Asset Code',
            'Serial Number',
            'Device Name',
            'Type',
            'Status',
            'Assigned Employee',
            'Employee ID',
            'Location',
            'Purchase Date',
            'Warranty Expiry',
            'Last Checked',
            'Notes',
            'Created At',
            'Updated At',
        ];
    }

    /**
     * @param  Device  $device
     * @return list<string|null>
     */
    public function map($device): array
    {
        return [
            $device->asset_code,
            $device->serial_number,
            $device->device_name,
            $device->deviceType?->name,
            $device->status?->name,
            $device->assignedUser?->display_name,
            $device->assignedUser?->employee_id,
            $device->location,
            $device->purchase_date?->format('Y-m-d'),
            $device->warranty_expiry?->format('Y-m-d'),
            $device->last_checked_date?->format('Y-m-d'),
            $device->notes,
            $device->created_at?->format('Y-m-d H:i:s'),
            $device->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
