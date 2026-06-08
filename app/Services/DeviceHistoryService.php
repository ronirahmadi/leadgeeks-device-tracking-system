<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceHistory;
use App\Models\DeviceStatus;
use App\Models\DeviceType;
use App\Models\User;
use App\Repositories\Contracts\DeviceHistoryRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class DeviceHistoryService
{
    /** @var array<string, string> */
    private const FIELD_LABELS = [
        'asset_code' => 'Asset Code',
        'serial_number' => 'Serial Number',
        'device_name' => 'Device Name',
        'device_type_id' => 'Device Type',
        'location' => 'Location',
        'purchase_date' => 'Purchase Date',
        'warranty_expiry' => 'Warranty Expiry',
        'last_checked_date' => 'Last Checked Date',
        'notes' => 'Notes',
    ];

    public function __construct(
        private readonly DeviceHistoryRepositoryInterface $repository,
    ) {}

    public function timelineForDevice(Device $device, User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->accessibleTimeline($device->id, $user, $perPage);
    }

    public function recordCreated(Device $device, ?User $performedBy): DeviceHistory
    {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_CREATED,
            'new_status_id' => $device->status_id,
            'new_assigned_user_id' => $device->assigned_user_id,
            'new_location' => $device->location,
            'new_value' => $device->display_label,
            'notes' => 'Device registered in asset inventory',
        ]);
    }

    public function recordDeleted(Device $device, ?User $performedBy): DeviceHistory
    {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_DELETED,
            'previous_status_id' => $device->status_id,
            'previous_assigned_user_id' => $device->assigned_user_id,
            'previous_location' => $device->location,
            'old_value' => $device->display_label,
            'notes' => 'Device removed from inventory',
        ]);
    }

    public function recordAssigned(
        Device $device,
        ?User $performedBy,
        ?int $previousUserId,
        ?int $newUserId,
    ): DeviceHistory {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_ASSIGNED,
            'previous_assigned_user_id' => $previousUserId,
            'new_assigned_user_id' => $newUserId,
            'old_value' => $this->formatUserValue($previousUserId),
            'new_value' => $this->formatUserValue($newUserId),
            'field' => 'assigned_user_id',
        ]);
    }

    public function recordUnassigned(
        Device $device,
        ?User $performedBy,
        ?int $previousUserId,
    ): DeviceHistory {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_UNASSIGNED,
            'previous_assigned_user_id' => $previousUserId,
            'new_assigned_user_id' => null,
            'old_value' => $this->formatUserValue($previousUserId),
            'new_value' => 'Unassigned',
            'field' => 'assigned_user_id',
        ]);
    }

    public function recordStatusChanged(
        Device $device,
        ?User $performedBy,
        ?int $previousStatusId,
        ?int $newStatusId,
    ): DeviceHistory {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_STATUS_CHANGED,
            'previous_status_id' => $previousStatusId,
            'new_status_id' => $newStatusId,
            'old_value' => $this->formatStatusValue($previousStatusId),
            'new_value' => $this->formatStatusValue($newStatusId),
            'field' => 'status_id',
        ]);
    }

    public function recordNotesChanged(
        Device $device,
        ?User $performedBy,
        ?string $oldNotes,
        ?string $newNotes,
    ): DeviceHistory {
        return $this->repository->createRecord([
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_NOTES_CHANGED,
            'field' => 'notes',
            'old_value' => $oldNotes ?? '(empty)',
            'new_value' => $newNotes ?? '(empty)',
        ]);
    }

    public function recordFieldUpdated(
        Device $device,
        ?User $performedBy,
        string $field,
        mixed $oldValue,
        mixed $newValue,
    ): DeviceHistory {
        $attributes = [
            'device_id' => $device->id,
            'performed_by_user_id' => $performedBy?->id,
            'action' => DeviceHistory::ACTION_UPDATED,
            'field' => $field,
            'old_value' => $this->formatFieldValue($field, $oldValue),
            'new_value' => $this->formatFieldValue($field, $newValue),
        ];

        if ($field === 'location') {
            $attributes['previous_location'] = $oldValue;
            $attributes['new_location'] = $newValue;
        }

        return $this->repository->createRecord($attributes);
    }

    public function formatFieldValue(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return match ($field) {
            'device_type_id' => DeviceType::query()->find($value)?->name ?? (string) $value,
            'status_id' => $this->formatStatusValue(is_numeric($value) ? (int) $value : null),
            'assigned_user_id' => $this->formatUserValue(is_numeric($value) ? (int) $value : null),
            'purchase_date', 'warranty_expiry', 'last_checked_date' => $this->formatDateValue($value),
            default => (string) $value,
        };
    }

    public function fieldLabel(string $field): string
    {
        return self::FIELD_LABELS[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    private function formatUserValue(?int $userId): string
    {
        if ($userId === null) {
            return 'Unassigned';
        }

        return User::query()->find($userId)?->display_name ?? "User #{$userId}";
    }

    private function formatStatusValue(?int $statusId): string
    {
        if ($statusId === null) {
            return 'N/A';
        }

        return DeviceStatus::query()->find($statusId)?->name ?? "Status #{$statusId}";
    }

    private function formatDateValue(mixed $value): string
    {
        if ($value instanceof Carbon) {
            return $value->format('M d, Y');
        }

        try {
            return Carbon::parse($value)->format('M d, Y');
        } catch (\Throwable) {
            return (string) $value;
        }
    }
}
