<?php

namespace App\Models;

use App\Enums\DocumentationStatus;
use Database\Factories\DocumentationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class Documentation extends Model
{
    /** @use HasFactory<DocumentationFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'status',
        'sort_order',
        'created_by',
        'updated_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => DocumentationStatus::class,
            'sort_order' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Documentation $doc) {
            if (blank($doc->slug)) {
                $doc->slug = Str::slug($doc->title);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentationCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'documentation_role', 'documentation_id', 'role_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentationVersion::class)->orderByDesc('version');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', DocumentationStatus::Published);
    }

    public function scopeVisibleToUser(Builder $query, User $user): void
    {
        $roleIds = $user->roles()->pluck('id');

        $query->where(function (Builder $visibility) use ($roleIds) {
            $visibility->whereDoesntHave('roles')
                ->orWhereHas('roles', fn (Builder $q) => $q->whereIn('roles.id', $roleIds));
        });
    }

    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $term = trim($term);

        $query->where(function (Builder $search) use ($term) {
            $search->where('title', 'like', "%{$term}%")
                ->orWhere('excerpt', 'like', "%{$term}%")
                ->orWhere('content', 'like', "%{$term}%")
                ->orWhereHas('category', fn (Builder $q) => $q->where('name', 'like', "%{$term}%"));
        });
    }

    public function readingTimeMinutes(): int
    {
        $words = str_word_count(strip_tags($this->content));

        return max(1, (int) ceil($words / 200));
    }

    /** @return list<array{id: string, label: string}> */
    public function tableOfContents(): array
    {
        $items = [];

        if (preg_match_all('/<h2[^>]*id="([^"]+)"[^>]*>(.*?)<\/h2>/s', $this->content, $headings, PREG_OFFSET_CAPTURE)) {
            foreach ($headings[1] as $index => [$id, $position]) {
                $items[] = [
                    'position' => $position,
                    'id' => $id,
                    'label' => html_entity_decode(trim(strip_tags($headings[2][$index][0]))),
                ];
            }
        }

        if (preg_match_all('/<aside[^>]*id="([^"]+)"[^>]*class="[^"]*doc-callout[^"]*"[^>]*>\s*<h3[^>]*>(.*?)<\/h3>/s', $this->content, $callouts, PREG_OFFSET_CAPTURE)) {
            foreach ($callouts[1] as $index => [$id, $position]) {
                $items[] = [
                    'position' => $position,
                    'id' => $id,
                    'label' => html_entity_decode(trim(strip_tags($callouts[2][$index][0]))),
                ];
            }
        }

        usort($items, fn (array $a, array $b) => $a['position'] <=> $b['position']);

        return array_map(
            fn (array $item) => ['id' => $item['id'], 'label' => $item['label']],
            $items,
        );
    }

    /** @return list<string> */
    public function roleLabels(): array
    {
        if ($this->roles->isEmpty()) {
            return ['All Roles'];
        }

        return $this->roles
            ->map(fn (Role $role) => str($role->name)->headline()->toString())
            ->sort()
            ->values()
            ->all();
    }
}
