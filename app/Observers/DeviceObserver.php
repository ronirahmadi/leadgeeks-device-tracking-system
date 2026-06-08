<?php

namespace App\Observers;

use App\Events\DeviceAssigned;
use App\Events\DeviceCreated;
use App\Events\DeviceDeleted;
use App\Events\DeviceFieldUpdated;
use App\Events\DeviceNotesChanged;
use App\Events\DeviceStatusChanged;
use App\Events\DeviceUnassigned;
use App\Models\Device;
use App\Support\DashboardCache;
use App\Support\DeviceHistoryContext;

class DeviceObserver
{
    /** @var list<string> */
    private const TRACKED_FIELDS = [
        'asset_code',
        'serial_number',
        'device_name',
        'device_type_id',
        'location',
        'purchase_date',
        'warranty_expiry',
        'last_checked_date',
    ];

    public function created(Device $device): void
    {
        DashboardCache::bump();

        if (! DeviceHistoryContext::isRecordingEnabled()) {
            return;
        }

        event(new DeviceCreated($device, DeviceHistoryContext::getPerformer()));
    }

    public function updated(Device $device): void
    {
        DashboardCache::bump();

        if (! DeviceHistoryContext::isRecordingEnabled()) {
            return;
        }

        $performedBy = DeviceHistoryContext::getPerformer();
        $changes = collect($device->getChanges())->except(['updated_at']);
        $original = $device->getOriginal();

        if ($changes->has('assigned_user_id')) {
            $previousUserId = $original['assigned_user_id'] ?? null;
            $newUserId = $device->assigned_user_id;

            if ($newUserId && ! $previousUserId) {
                event(new DeviceAssigned($device, $performedBy, $previousUserId, $newUserId));
            } elseif (! $newUserId && $previousUserId) {
                event(new DeviceUnassigned($device, $performedBy, $previousUserId));
            } elseif ($newUserId && $previousUserId && (int) $newUserId !== (int) $previousUserId) {
                event(new DeviceAssigned($device, $performedBy, $previousUserId, $newUserId));
            }
        }

        if ($changes->has('status_id')) {
            event(new DeviceStatusChanged(
                $device,
                $performedBy,
                $original['status_id'] ?? null,
                $device->status_id,
            ));
        }

        if ($changes->has('notes')) {
            event(new DeviceNotesChanged(
                $device,
                $performedBy,
                $original['notes'] ?? null,
                $device->notes,
            ));
        }

        foreach (self::TRACKED_FIELDS as $field) {
            if (! $changes->has($field)) {
                continue;
            }

            event(new DeviceFieldUpdated(
                $device,
                $performedBy,
                $field,
                $original[$field] ?? null,
                $device->getAttribute($field),
            ));
        }
    }

    public function deleting(Device $device): void
    {
        DashboardCache::bump();

        if (! DeviceHistoryContext::isRecordingEnabled()) {
            return;
        }

        event(new DeviceDeleted($device, DeviceHistoryContext::getPerformer()));
    }
}
