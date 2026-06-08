<?php

namespace App\Services;

use App\DTOs\DeviceFilterDTO;
use App\Exports\DevicesExport;
use App\Models\User;
use App\Repositories\Contracts\DeviceRepositoryInterface;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DeviceExportService
{
    public function __construct(
        private readonly DeviceRepositoryInterface $deviceRepository,
    ) {}

    public function download(DeviceFilterDTO $filters, User $user): BinaryFileResponse
    {
        $query = $this->deviceRepository->filteredQuery($filters, $user);

        return Excel::download(
            new DevicesExport($query),
            $this->buildFilename($filters),
            ExcelFormat::CSV,
            [
                'Content-Type' => 'text/csv',
            ],
        );
    }

    public function count(DeviceFilterDTO $filters, User $user): int
    {
        return $this->deviceRepository->filteredQuery($filters, $user)->count();
    }

    private function buildFilename(DeviceFilterDTO $filters): string
    {
        $parts = ['devices', now()->format('Y-m-d-His')];

        if ($filters->search) {
            $parts[] = 'search';
        }

        if ($filters->deviceTypeId || $filters->statusId || $filters->assignedUserId || $filters->assigned !== null) {
            $parts[] = 'filtered';
        }

        return implode('-', $parts).'.csv';
    }
}
