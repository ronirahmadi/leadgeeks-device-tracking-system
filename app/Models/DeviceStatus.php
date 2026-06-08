<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $color
 * @property string|null $description
 * @property bool $is_active
 * @property int $sort_order
 */
class DeviceStatus extends Model
{
    use HasFactory, SoftDeletes;

    public const SLUG_AVAILABLE = 'available';

    public const SLUG_ASSIGNED = 'assigned';

    public const SLUG_IN_REPAIR = 'in-repair';

    public const SLUG_RETIRED = 'retired';

    public const SLUG_LOST = 'lost';

    public const SLUG_RESERVED = 'reserved';

    /** @var list<string> */
    public const TERMINAL_SLUGS = [
        self::SLUG_RETIRED,
        self::SLUG_LOST,
    ];

    protected $fillable = [
        'name',
        'slug',
        'color',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class, 'status_id');
    }

    public function previousHistories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class, 'previous_status_id');
    }

    public function newHistories(): HasMany
    {
        return $this->hasMany(DeviceHistory::class, 'new_status_id');
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeBySlug(Builder $query, string $slug): void
    {
        $query->where('slug', $slug);
    }

    // -------------------------------------------------------------------------
    // Accessors & Mutators
    // -------------------------------------------------------------------------

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->name,
        );
    }

    protected function badgeColor(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->color ?? '#6b7280',
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => trim($value),
        );
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): string => $value
                ? Str::slug($value)
                : Str::slug($this->attributes['name'] ?? ''),
        );
    }
}
