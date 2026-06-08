<?php

namespace App\Services;

use App\Enums\AssignmentStatus;
use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\User;
use App\Support\DeviceHistoryContext;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DeviceAssignmentService
{
    public function paginate(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return DeviceAssignment::query()
            ->with(['device.deviceType', 'assignee', 'assigner'])
            ->when($search, fn ($q) => $q->whereHas('device', fn ($d) => $d->search($search)))
            ->latest('assigned_date')
            ->paginate($perPage);
    }

    public function assign(Device $device, User $assignee, User $performedBy, ?string $notes = null): DeviceAssignment
    {
        return DB::transaction(function () use ($device, $assignee, $performedBy, $notes) {
            if ($device->assigned_user_id) {
                $this->returnDevice($device, $performedBy, 'Auto-returned before new assignment');
            }

            $assignment = DeviceAssignment::query()->create([
                'device_id' => $device->id,
                'assigned_to' => $assignee->id,
                'assigned_by' => $performedBy->id,
                'assigned_date' => now()->toDateString(),
                'assignment_notes' => $notes,
                'status' => AssignmentStatus::Assigned,
            ]);

            DeviceHistoryContext::runAs($performedBy, function () use ($device, $assignee) {
                $device->update(['assigned_user_id' => $assignee->id]);
            });

            return $assignment->load(['device', 'assignee', 'assigner']);
        });
    }

    public function returnDevice(Device $device, User $performedBy, ?string $notes = null): ?DeviceAssignment
    {
        $active = $device->currentAssignment;
        if (! $active) {
            return null;
        }

        return DB::transaction(function () use ($device, $active, $performedBy, $notes) {
            $active->update([
                'status' => AssignmentStatus::Returned,
                'returned_date' => now()->toDateString(),
                'assignment_notes' => trim(($active->assignment_notes ?? '')."\n".($notes ?? 'Device returned')),
            ]);

            DeviceHistoryContext::runAs($performedBy, function () use ($device) {
                $device->update(['assigned_user_id' => null]);
            });

            return $active->fresh();
        });
    }

    public function transfer(Device $device, User $newAssignee, User $performedBy, ?string $notes = null): DeviceAssignment
    {
        return DB::transaction(function () use ($device, $newAssignee, $performedBy, $notes) {
            $previous = $device->currentAssignment;
            if ($previous) {
                $previous->update([
                    'status' => AssignmentStatus::Transferred,
                    'returned_date' => now()->toDateString(),
                    'transferred_to' => $newAssignee->id,
                ]);
            }

            $assignment = DeviceAssignment::query()->create([
                'device_id' => $device->id,
                'assigned_to' => $newAssignee->id,
                'assigned_by' => $performedBy->id,
                'assigned_date' => now()->toDateString(),
                'assignment_notes' => $notes,
                'status' => AssignmentStatus::Assigned,
            ]);

            DeviceHistoryContext::runAs($performedBy, function () use ($device, $newAssignee) {
                $device->update(['assigned_user_id' => $newAssignee->id]);
            });

            return $assignment->load(['device', 'assignee', 'assigner']);
        });
    }
}
