<?php

namespace App\Services;

use App\Enums\DocumentationStatus;
use App\Models\Documentation;
use App\Models\DocumentationVersion;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentationService
{
    public function paginateForReader(
        User $user,
        ?string $search = null,
        ?int $categoryId = null,
        int $perPage = 12,
    ): LengthAwarePaginator {
        return Documentation::query()
            ->with(['category', 'roles'])
            ->published()
            ->visibleToUser($user)
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->search($search)
            ->when(
                filled($search),
                fn ($q) => $q->latest('updated_at'),
                fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            )
            ->paginate($perPage);
    }

    public function paginateForAdmin(
        ?string $search = null,
        ?int $categoryId = null,
        ?string $status = null,
        ?int $roleId = null,
        int $perPage = 15,
    ): LengthAwarePaginator {
        return Documentation::query()
            ->with(['category', 'roles', 'updater'])
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($roleId, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('roles.id', $roleId)))
            ->search($search)
            ->latest('updated_at')
            ->paginate($perPage);
    }

    public function findPublishedForUser(string $slug, User $user): ?Documentation
    {
        return Documentation::query()
            ->with(['category', 'creator', 'updater', 'roles'])
            ->where('slug', $slug)
            ->published()
            ->visibleToUser($user)
            ->first();
    }

    public function findBySlug(string $slug): ?Documentation
    {
        return Documentation::query()
            ->with(['category', 'roles', 'creator', 'updater'])
            ->where('slug', $slug)
            ->first();
    }

    /** @return Collection<int, Documentation> */
    public function related(Documentation $documentation, User $user, int $limit = 4): Collection
    {
        return Documentation::query()
            ->with('category')
            ->published()
            ->visibleToUser($user)
            ->where('category_id', $documentation->category_id)
            ->where('id', '!=', $documentation->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /** @return array{previous: ?Documentation, next: ?Documentation} */
    public function adjacentInCategory(Documentation $documentation, User $user): array
    {
        $siblings = Documentation::query()
            ->published()
            ->visibleToUser($user)
            ->where('category_id', $documentation->category_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $index = $siblings->search(fn (Documentation $doc) => $doc->id === $documentation->id);

        if ($index === false) {
            return ['previous' => null, 'next' => null];
        }

        return [
            'previous' => $index > 0 ? $siblings[$index - 1] : null,
            'next' => $index < $siblings->count() - 1 ? $siblings[$index + 1] : null,
        ];
    }

    /**
     * @return array{
     *     documentation: \Illuminate\Support\Collection<string, \Illuminate\Database\Eloquent\Collection<int, Documentation>>,
     *     faqs: Collection<int, Faq>
     * }
     */
    public function searchGrouped(User $user, string $term): array
    {
        $term = trim($term);

        $documentation = Documentation::query()
            ->with(['category', 'roles'])
            ->published()
            ->visibleToUser($user)
            ->search($term)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Documentation $doc) => $doc->category?->name ?? 'Documentation');

        $faqs = Faq::query()
            ->published()
            ->search($term)
            ->ordered()
            ->get();

        return [
            'documentation' => $documentation,
            'faqs' => $faqs,
        ];
    }

    public function create(array $data, User $user): Documentation
    {
        return DB::transaction(function () use ($data, $user) {
            $roleIds = $data['role_ids'] ?? [];
            unset($data['role_ids']);

            $data['slug'] = $this->uniqueSlug($data['title']);
            $data['created_by'] = $user->id;
            $data['updated_by'] = $user->id;

            if (($data['status'] ?? null) === DocumentationStatus::Published->value) {
                $data['published_at'] = now();
            }

            $documentation = Documentation::query()->create($data);
            $documentation->roles()->sync($roleIds);

            DocumentationVersion::query()->create([
                'documentation_id' => $documentation->id,
                'version' => 1,
                'content' => $documentation->content,
                'created_by' => $user->id,
                'created_at' => now(),
            ]);

            return $documentation->load(['category', 'roles']);
        });
    }

    public function update(Documentation $documentation, array $data, User $user): Documentation
    {
        return DB::transaction(function () use ($documentation, $data, $user) {
            $roleIds = $data['role_ids'] ?? null;
            unset($data['role_ids']);

            if (isset($data['title']) && $data['title'] !== $documentation->title) {
                $data['slug'] = $this->uniqueSlug($data['title'], $documentation->id);
            }

            $data['updated_by'] = $user->id;

            if (isset($data['content']) && $data['content'] !== $documentation->content) {
                $nextVersion = (int) $documentation->versions()->max('version') + 1;

                DocumentationVersion::query()->create([
                    'documentation_id' => $documentation->id,
                    'version' => $nextVersion,
                    'content' => $documentation->content,
                    'created_by' => $user->id,
                    'created_at' => now(),
                ]);
            }

            $documentation->update($data);

            if ($roleIds !== null) {
                $documentation->roles()->sync($roleIds);
            }

            return $documentation->fresh(['category', 'roles', 'updater']);
        });
    }

    public function publish(Documentation $documentation, User $user): Documentation
    {
        $documentation->update([
            'status' => DocumentationStatus::Published,
            'published_at' => $documentation->published_at ?? now(),
            'updated_by' => $user->id,
        ]);

        return $documentation->fresh();
    }

    public function unpublish(Documentation $documentation, User $user): Documentation
    {
        $documentation->update([
            'status' => DocumentationStatus::Draft,
            'updated_by' => $user->id,
        ]);

        return $documentation->fresh();
    }

    public function delete(Documentation $documentation): void
    {
        $documentation->delete();
    }

    public function restoreVersion(Documentation $documentation, DocumentationVersion $version, User $user): Documentation
    {
        return $this->update($documentation, [
            'content' => $version->content,
            'updated_by' => $user->id,
        ], $user);
    }

    /** @return array{total: int, published: int, draft: int, recent: Collection<int, Documentation>} */
    public function overviewStats(): array
    {
        return [
            'total' => Documentation::query()->count(),
            'published' => Documentation::query()->where('status', DocumentationStatus::Published)->count(),
            'draft' => Documentation::query()->where('status', DocumentationStatus::Draft)->count(),
            'recent' => Documentation::query()
                ->with('category')
                ->latest('updated_at')
                ->limit(5)
                ->get(),
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $counter = 1;

        while (
            Documentation::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
