<?php

namespace App\Livewire\Documentation;

use App\Enums\DocumentationStatus;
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
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.livewire')]
#[Title('Manage Documentation')]
class DocumentationManageIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public ?int $categoryId = null;

    #[Url]
    public string $status = '';

    #[Url]
    public ?int $roleId = null;

    public function mount(): void
    {
        Gate::authorize('create', Documentation::class);
    }

    public function publish(int $id, DocumentationService $service): void
    {
        $doc = Documentation::query()->findOrFail($id);
        Gate::authorize('publish', $doc);
        $service->publish($doc, auth()->user());
        session()->flash('status', 'Article published.');
    }

    public function unpublish(int $id, DocumentationService $service): void
    {
        $doc = Documentation::query()->findOrFail($id);
        Gate::authorize('publish', $doc);
        $service->unpublish($doc, auth()->user());
        session()->flash('status', 'Article unpublished.');
    }

    public function delete(int $id, DocumentationService $service): void
    {
        $doc = Documentation::query()->findOrFail($id);
        Gate::authorize('delete', $doc);
        $service->delete($doc);
        session()->flash('status', 'Article deleted.');
    }

    public function render(
        DocumentationService $service,
        DocumentationCategoryService $categories,
    ): View {
        return view('livewire.documentation.documentation-manage-index', [
            'articles' => $service->paginateForAdmin(
                $this->search ?: null,
                $this->categoryId,
                $this->status ?: null,
                $this->roleId,
            ),
            'categories' => $categories->allOrdered(),
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(),
            'statuses' => DocumentationStatus::cases(),
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Documentation', 'url' => route('documentation.index')],
                ['label' => 'Manage'],
            ],
        ]);
    }
}
