<?php

namespace App\Livewire\Documentation;

use App\Models\Documentation;
use App\Services\DocumentationCategoryService;
use App\Services\DocumentationService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Documentation')]
class DocumentationCenter extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $category = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function render(
        DocumentationService $docs,
        DocumentationCategoryService $categories,
    ): View {
        Gate::authorize('viewAny', Documentation::class);

        $user = auth()->user();
        $searchTerm = trim($this->search);

        return view('livewire.documentation.documentation-center', [
            'articles' => $searchTerm === ''
                ? $docs->paginateForReader($user, null, $this->category)
                : null,
            'searchResults' => $searchTerm !== ''
                ? $docs->searchGrouped($user, $searchTerm)
                : null,
            'categories' => $categories->activeOrderedForUser($user),
            'canManage' => $user->can('documentation.create'),
            'breadcrumbs' => [['label' => 'System'], ['label' => 'Documentation']],
        ]);
    }
}
