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
#[Title('Edit Article')]
class DocumentationEdit extends Component
{
    public DocumentationForm $form;

    public Documentation $documentation;

    public function mount(Documentation $documentation): void
    {
        Gate::authorize('update', $documentation);
        $this->documentation = $documentation->load('roles');
        $this->form->fill([
            'category_id' => $documentation->category_id,
            'title' => $documentation->title,
            'excerpt' => $documentation->excerpt,
            'content' => $documentation->content,
            'status' => $documentation->status->value,
            'role_ids' => $documentation->roles->pluck('id')->all(),
        ]);
    }

    public function save(DocumentationService $service): void
    {
        Gate::authorize('update', $this->documentation);
        $this->form->validate();

        $service->update($this->documentation, $this->form->toArray(), auth()->user());

        session()->flash('status', 'Article updated.');
        $this->redirect(route('documentation.manage.index'), navigate: true);
    }

    public function render(DocumentationCategoryService $categories): View
    {
        return view('livewire.documentation.documentation-form', [
            'categories' => $categories->allOrdered(),
            'roles' => Role::query()->where('guard_name', 'web')->orderBy('name')->get(),
            'heading' => 'Edit Article',
            'documentation' => $this->documentation,
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Documentation', 'url' => route('documentation.index')],
                ['label' => 'Manage', 'url' => route('documentation.manage.index')],
                ['label' => $this->documentation->title],
            ],
        ]);
    }
}
