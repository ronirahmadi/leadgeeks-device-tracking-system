<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\EmploymentStatus;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string|null $employee_id
 * @property string $name
 * @property string $email
 * @property string|null $department
 * @property string|null $position
 * @property string|null $phone
 * @property UserRole $role
 * @property-read string $display_name
 * @property-read string|null $formatted_phone
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, LogsActivity, Notifiable, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'name',
        'email',
        'department',
        'department_id',
        'position',
        'phone',
        'role',
        'employment_status',
        'profile_photo',
        'password',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'role' => UserRole::class,
            'employment_status' => EmploymentStatus::class,
            'password' => 'hashed',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogIfAttributesChangedOnly(['remember_token', 'updated_at'])
            ->dontSubmitEmptyLogs();
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin || $this->hasRole('super-admin');
    }

    public function isAdmin(): bool
    {
        return $this->role?->isAdmin() || $this->hasAnyRole(['super-admin', 'admin']);
    }

    public function isITStaff(): bool
    {
        return $this->role === UserRole::ITStaff || $this->hasRole('it-staff');
    }

    public function isEmployee(): bool
    {
        return $this->role === UserRole::Employee || $this->hasRole('employee');
    }

    public function canManageAssets(): bool
    {
        return $this->role?->canManageAssets()
            || $this->hasAnyRole(['super-admin', 'admin', 'it-staff']);
    }

    public function hasUserRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyUserRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function departmentRelation(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function managedDepartment(): HasOne
    {
        return $this->hasOne(Department::class, 'manager_id');
    }

    public function deviceAssignments(): HasMany
    {
        return $this->hasMany(DeviceAssignment::class, 'assigned_to');
    }

    public function assignedDevices(): HasMany
    {
        return $this->hasMany(Device::class, 'assigned_user_id');
    }

    public function reportedMaintenances(): HasMany
    {
        return $this->hasMany(DeviceMaintenance::class, 'reported_by');
    }

    public function technicianMaintenances(): HasMany
    {
        return $this->hasMany(DeviceMaintenance::class, 'assigned_technician');
    }

    public function performedHistories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class, 'performed_by_user_id');
    }

    public function previousAssignmentHistories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class, 'previous_assigned_user_id');
    }

    public function newAssignmentHistories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class, 'new_assigned_user_id');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeByDepartment(Builder $query, string $department): void
    {
        $query->where('department', $department);
    }

    public function scopeByEmployeeId(Builder $query, string $employeeId): void
    {
        $query->where('employee_id', strtoupper(trim($employeeId)));
    }

    public function scopeWithAssignedDevices(Builder $query): void
    {
        $query->whereHas('assignedDevices');
    }

    public function scopeSearch(Builder $query, string $term): void
    {
        $term = trim($term);

        $query->where(function (Builder $searchQuery) use ($term) {
            $searchQuery
                ->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('employee_id', 'like', "%{$term}%")
                ->orWhere('department', 'like', "%{$term}%")
                ->orWhere('position', 'like', "%{$term}%");
        });
    }

    // -------------------------------------------------------------------------
    // Accessors & Mutators
    // -------------------------------------------------------------------------

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->employee_id
                ? "{$this->name} ({$this->employee_id})"
                : $this->name,
        );
    }

    protected function formattedPhone(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if ($this->phone === null || $this->phone === '') {
                    return null;
                }

                return preg_replace('/\s+/', ' ', trim($this->phone)) ?: null;
            },
        );
    }

    protected function employeeId(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null
                ? strtoupper(trim($value))
                : null,
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => trim($value),
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => strtolower(trim($value)),
        );
    }

    protected function department(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function position(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $value !== null ? trim($value) : null,
        );
    }
}
