<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property int $id
 * @property string $asset_code
 * @property string $serial_number
 * @property string $device_name
 * @property int $device_type_id
 * @property int|null $assigned_user_id
 * @property int $status_id
 * @property Carbon|null $purchase_date
 * @property Carbon|null $warranty_expiry
 * @property Carbon|null $last_checked_date
 * @property string|null $location
 * @property string|null $notes
 * @property-read bool $is_assigned
 * @property-read bool $is_warranty_expired
 * @property-read bool $is_warranty_expiring_soon
 * @property-read int|null $warranty_days_remaining
 * @property-read string $display_label
 */
class Device extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    public const WARRANTY_EXPIRING_DAYS = 30;

    protected $fillable = [
        'asset_code',
        'serial_number',
        'device_name',
        'device_type_id',
        'assigned_user_id',
        'status_id',
        'purchase_date',
        'warranty_expiry',
        'last_checked_date',
        'location',
        'notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiry' => 'date',
            'last_checked_date' => 'date',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function deviceType(): BelongsTo
    {
        return $this->belongsTo(DeviceType::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(DeviceStatus::class, 'status_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(DeviceAssignment::class)->latest('assigned_date');
    }

    public function currentAssignment(): HasOne
    {
        return $this->hasOne(DeviceAssignment::class)
            ->where('status', \App\Enums\AssignmentStatus::Assigned)
            ->latestOfMany('assigned_date');
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(DeviceMaintenance::class)->latest();
    }

    public function openMaintenances(): HasMany
    {
        return $this->hasMany(DeviceMaintenance::class)->open();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class)->latest();
    }

    public function latestHistory(): HasOne
    {
        return $this->hasOne(DeviceHistory::class)->latestOfMany();
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeActive(Builder $query): void
    {
        $query->whereHas('status', fn (Builder $statusQuery) => $statusQuery
            ->whereNotIn('slug', DeviceStatus::TERMINAL_SLUGS));
    }

    public function scopeAssigned(Builder $query): void
    {
        $query->whereNotNull('assigned_user_id');
    }

    public function scopeUnassigned(Builder $query): void
    {
        $query->whereNull('assigned_user_id');
    }

    public function scopeInRepair(Builder $query): void
    {
        $query->whereHas('status', fn (Builder $statusQuery) => $statusQuery
            ->where('slug', DeviceStatus::SLUG_IN_REPAIR));
    }

    public function scopeByType(Builder $query, int|string $type): void
    {
        if (is_numeric($type)) {
            $query->where('device_type_id', $type);

            return;
        }

        $query->whereHas('deviceType', fn (Builder $typeQuery) => $typeQuery
            ->where('slug', $type));
    }

    public function scopeByStatus(Builder $query, int|string $status): void
    {
        if (is_numeric($status)) {
            $query->where('status_id', $status);

            return;
        }

        $query->whereHas('status', fn (Builder $statusQuery) => $statusQuery
            ->where('slug', $status));
    }

    public function scopeWarrantyExpiring(Builder $query, int $withinDays = self::WARRANTY_EXPIRING_DAYS): void
    {
        $query->whereNotNull('warranty_expiry')
            ->whereBetween('warranty_expiry', [now()->toDateString(), now()->addDays($withinDays)->toDateString()]);
    }

    public function scopeWarrantyExpired(Builder $query): void
    {
        $query->whereNotNull('warranty_expiry')
            ->where('warranty_expiry', '<', now()->toDateString());
    }

    public function scopeSearch(Builder $query, string $term): void
    {
        $term = trim($term);

        $query->where(function (Builder $searchQuery) use ($term) {
            $searchQuery
                ->where('asset_code', 'like', "%{$term}%")
                ->orWhere('serial_number', 'like', "%{$term}%")
                ->orWhere('device_name', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%");
        });
    }

    public function scopeAccessibleBy(Builder $query, User $user): void
    {
        if ($user->isAdmin()) {
            return;
        }

        $query->where('assigned_user_id', $user->id);
    }

    // -------------------------------------------------------------------------
    // Accessors & Mutators
    // -------------------------------------------------------------------------

    protected function isAssigned(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->assigned_user_id !== null,
        );
    }

    protected function isWarrantyExpired(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->warranty_expiry !== null
                && $this->warranty_expiry->isPast(),
        );
    }

    protected function isWarrantyExpiringSoon(): Attribute
    {
        return Attribute::make(
            get: function (): bool {
                if ($this->warranty_expiry === null || $this->is_warranty_expired) {
                    return false;
                }

                return $this->warranty_expiry->between(
                    now()->startOfDay(),
                    now()->addDays(self::WARRANTY_EXPIRING_DAYS)->endOfDay(),
                );
            },
        );
    }

    protected function warrantyDaysRemaining(): Attribute
    {
        return Attribute::make(
            get: function (): ?int {
                if ($this->warranty_expiry === null) {
                    return null;
                }

                return (int) now()->startOfDay()->diffInDays($this->warranty_expiry, false);
            },
        );
    }

    protected function displayLabel(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "{$this->asset_code} — {$this->device_name}",
        );
    }

    protected function assetCode(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => strtoupper(trim($value)),
        );
    }

    protected function serialNumber(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => strtoupper(trim($value)),
        );
    }

    protected function deviceName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => trim($value),
        );
    }

    protected function location(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function notes(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }
}
