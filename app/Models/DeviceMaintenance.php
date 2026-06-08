<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class DeviceMaintenance extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'device_id',
        'issue_description',
        'reported_by',
        'assigned_technician',
        'maintenance_status',
        'cost',
        'repair_date',
        'completion_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_status' => MaintenanceStatus::class,
            'cost' => 'decimal:2',
            'repair_date' => 'date',
            'completion_date' => 'date',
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

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_technician');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('maintenance_status', [
            MaintenanceStatus::Pending,
            MaintenanceStatus::InProgress,
        ]);
    }

    public function scopeForDevice(Builder $query, int $deviceId): void
    {
        $query->where('device_id', $deviceId);
    }
}
