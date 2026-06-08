<?php

namespace App\Models;

use App\Enums\AssignmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class DeviceAssignment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'device_id',
        'assigned_to',
        'assigned_by',
        'assigned_date',
        'returned_date',
        'assignment_notes',
        'status',
        'transferred_to',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'returned_date' => 'date',
            'status' => AssignmentStatus::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function transferee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_to');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', AssignmentStatus::Assigned);
    }

    public function scopeForDevice(Builder $query, int $deviceId): void
    {
        $query->where('device_id', $deviceId);
    }

    public function scopeForUser(Builder $query, int $userId): void
    {
        $query->where('assigned_to', $userId);
    }
}
