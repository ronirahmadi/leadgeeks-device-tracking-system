<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $device_id
 * @property int|null $performed_by_user_id
 * @property string $action
 * @property int|null $previous_status_id
 * @property int|null $new_status_id
 * @property int|null $previous_assigned_user_id
 * @property int|null $new_assigned_user_id
 * @property string|null $previous_location
 * @property string|null $new_location
 * @property string|null $field
 * @property string|null $old_value
 * @property string|null $new_value
 * @property string|null $notes
 * @property array|null $metadata
 * @property-read string $action_label
 * @property-read string $summary
 * @property-read string|null $display_old_value
 * @property-read string|null $display_new_value
 */
class DeviceHistory extends Model
{
    use HasFactory, SoftDeletes;

    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    public const ACTION_ASSIGNED = 'assigned';

    public const ACTION_UNASSIGNED = 'unassigned';

    public const ACTION_STATUS_CHANGED = 'status_changed';

    public const ACTION_NOTES_CHANGED = 'notes_changed';

    public const ACTION_LOCATION_CHANGED = 'location_changed';

    public const ACTION_CHECKED = 'checked';

    public const ACTION_DELETED = 'deleted';

    public const ACTION_RESTORED = 'restored';

    /** @var array<string, string> */
    public const ACTION_LABELS = [
        self::ACTION_CREATED => 'Device Created',
        self::ACTION_UPDATED => 'Device Updated',
        self::ACTION_ASSIGNED => 'Device Assigned',
        self::ACTION_UNASSIGNED => 'Device Unassigned',
        self::ACTION_STATUS_CHANGED => 'Status Changed',
        self::ACTION_NOTES_CHANGED => 'Notes Changed',
        self::ACTION_LOCATION_CHANGED => 'Location Changed',
        self::ACTION_CHECKED => 'Device Checked',
        self::ACTION_DELETED => 'Device Deleted',
        self::ACTION_RESTORED => 'Device Restored',
    ];

    protected $fillable = [
        'device_id',
        'performed_by_user_id',
        'action',
        'field',
        'old_value',
        'new_value',
        'previous_status_id',
        'new_status_id',
        'previous_assigned_user_id',
        'new_assigned_user_id',
        'previous_location',
        'new_location',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by_user_id');
    }

    public function previousStatus(): BelongsTo
    {
        return $this->belongsTo(DeviceStatus::class, 'previous_status_id');
    }

    public function newStatus(): BelongsTo
    {
        return $this->belongsTo(DeviceStatus::class, 'new_status_id');
    }

    public function previousAssignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'previous_assigned_user_id');
    }

    public function newAssignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'new_assigned_user_id');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeForDevice(Builder $query, int $deviceId): void
    {
        $query->where('device_id', $deviceId);
    }

    public function scopeByAction(Builder $query, string $action): void
    {
        $query->where('action', $action);
    }

    public function scopeRecent(Builder $query, int $days = 30): void
    {
        $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopePerformedByUser(Builder $query, int $userId): void
    {
        $query->where('performed_by_user_id', $userId);
    }

    public function scopeAccessibleBy(Builder $query, User $user): void
    {
        if ($user->isAdmin()) {
            return;
        }

        $query->whereHas('device', function (Builder $deviceQuery) use ($user) {
            $deviceQuery->where('assigned_user_id', $user->id);
        });
    }

    // -------------------------------------------------------------------------
    // Accessors & Mutators
    // -------------------------------------------------------------------------

    protected function actionLabel(): Attribute
    {
        return Attribute::make(
            get: fn (): string => self::ACTION_LABELS[$this->action] ?? ucfirst(str_replace('_', ' ', $this->action)),
        );
    }

    protected function summary(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                return match ($this->action) {
                    self::ACTION_STATUS_CHANGED => $this->formatStatusChangeSummary(),
                    self::ACTION_ASSIGNED, self::ACTION_UNASSIGNED => $this->formatAssignmentSummary(),
                    self::ACTION_NOTES_CHANGED => $this->formatNotesChangeSummary(),
                    self::ACTION_LOCATION_CHANGED => $this->formatLocationChangeSummary(),
                    self::ACTION_UPDATED => $this->formatFieldUpdateSummary(),
                    self::ACTION_CREATED => $this->notes ?? 'Device registered in asset inventory',
                    self::ACTION_DELETED => $this->notes ?? 'Device removed from inventory',
                    default => $this->notes ?? $this->action_label,
                };
            },
        );
    }

    protected function action(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => strtolower(trim($value)),
        );
    }

    protected function notes(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function previousLocation(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function newLocation(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function displayOldValue(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->resolveDisplayValue('old'),
        );
    }

    protected function displayNewValue(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->resolveDisplayValue('new'),
        );
    }

    private function resolveDisplayValue(string $side): ?string
    {
        if ($this->old_value !== null || $this->new_value !== null) {
            return $side === 'old' ? $this->old_value : $this->new_value;
        }

        return match ($this->action) {
            self::ACTION_STATUS_CHANGED => $side === 'old'
                ? ($this->previousStatus?->name ?? 'N/A')
                : ($this->newStatus?->name ?? 'N/A'),
            self::ACTION_ASSIGNED, self::ACTION_UNASSIGNED => $side === 'old'
                ? ($this->previousAssignedUser?->display_name ?? 'Unassigned')
                : ($this->newAssignedUser?->display_name ?? 'Unassigned'),
            self::ACTION_LOCATION_CHANGED => $side === 'old'
                ? ($this->previous_location ?? 'N/A')
                : ($this->new_location ?? 'N/A'),
            default => null,
        };
    }

    private function formatStatusChangeSummary(): string
    {
        $from = $this->previousStatus?->name ?? 'N/A';
        $to = $this->newStatus?->name ?? 'N/A';

        return "Status changed from {$from} to {$to}";
    }

    private function formatAssignmentSummary(): string
    {
        $from = $this->previousAssignedUser?->name ?? 'Unassigned';
        $to = $this->newAssignedUser?->name ?? 'Unassigned';

        return "Assignment changed from {$from} to {$to}";
    }

    private function formatLocationChangeSummary(): string
    {
        $from = $this->display_old_value ?? 'N/A';
        $to = $this->display_new_value ?? 'N/A';

        return "Location changed from {$from} to {$to}";
    }

    private function formatNotesChangeSummary(): string
    {
        $from = $this->display_old_value ?? '(empty)';
        $to = $this->display_new_value ?? '(empty)';

        return "Notes updated";
    }

    private function formatFieldUpdateSummary(): string
    {
        $label = $this->field ? ucfirst(str_replace('_', ' ', $this->field)) : 'Field';

        return "{$label} updated";
    }
}
