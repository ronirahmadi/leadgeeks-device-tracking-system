<?php

namespace App\Livewire\Documentation;

use App\Livewire\Forms\DocumentationForm;
use App\Models\Documentation;
use App\Services\DocumentationCategoryService;
use App\Services\DocumentationService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.livewire')]
#[Title('Create Article')]
class DocumentationCreate extends Component
{
    public DocumentationForm $form;

    public function mount(): void
    {
        Gate::authorize('create', Documentation::class);
    }

    public function save(DocumentationService $service): void
    {
        Gate::authorize('create', Documentation::class);
        $this->form->validate();

        $doc = $service->create($this->form->toArray(), auth()->user());

        session()->flash('status', 'Article created.');
        $this->redirect(route('documentation.manage.edit', $doc), navigate: true);
    }

    public function render(DocumentationCategoryService $categories): View
    {
        return view('livewire.documentation.documentation-form', [
            'categories' => $categories->allOrdered(),
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(),
            'heading' => 'Create Article',
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Documentation', 'url' => route('documentation.index')],
                ['label' => 'Manage', 'url' => route('documentation.manage.index')],
                ['label' => 'Create'],
            ],
        ]);
    }
}
