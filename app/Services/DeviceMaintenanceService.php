<?php

namespace App\Services;

use App\Enums\MaintenanceStatus;
use App\Models\Device;
use App\Models\DeviceMaintenance;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DeviceMaintenanceService
{
    public function paginate(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        return DeviceMaintenance::query()
            ->with(['device', 'reporter', 'technician'])
            ->when($status, fn ($q) => $q->where('maintenance_status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function create(Device $device, array $data, User $reporter): DeviceMaintenance
    {
        return DeviceMaintenance::query()->create(array_merge($data, [
            'device_id' => $device->id,
            'reported_by' => $reporter->id,
            'maintenance_status' => MaintenanceStatus::Pending,
            'repair_date' => $data['repair_date'] ?? now()->toDateString(),
        ]));
    }

    public function updateStatus(DeviceMaintenance $maintenance, MaintenanceStatus $status, User $user, ?array $extra = []): DeviceMaintenance
    {
        return DB::transaction(function () use ($maintenance, $status, $user, $extra) {
            $attributes = array_merge($extra, ['maintenance_status' => $status]);

            if ($status === MaintenanceStatus::Completed && empty($attributes['completion_date'])) {
                $attributes['completion_date'] = now()->toDateString();
            }

            $maintenance->update($attributes);

            return $maintenance->fresh(['device', 'reporter', 'technician']);
        });
    }

    public function openCount(): int
    {
        return DeviceMaintenance::query()->open()->count();
    }
}
