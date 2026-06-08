<?php

namespace App\Services;

use App\Models\DocumentationCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class DocumentationCategoryService
{
    /** @return Collection<int, DocumentationCategory> */
    public function activeOrdered(): Collection
    {
        return DocumentationCategory::query()
            ->active()
            ->ordered()
            ->withCount(['documentations' => fn ($q) => $q->published()])
            ->get();
    }

    /** @return Collection<int, DocumentationCategory> */
    public function activeOrderedForUser(User $user): Collection
    {
        return DocumentationCategory::query()
            ->active()
            ->ordered()
            ->withCount([
                'documentations' => fn ($q) => $q->published()->visibleToUser($user),
            ])
            ->get()
            ->filter(fn (DocumentationCategory $category) => $category->documentations_count > 0)
            ->values();
    }

    /** @return Collection<int, DocumentationCategory> */
    public function allOrdered(): Collection
    {
        return DocumentationCategory::query()->ordered()->get();
    }
}
