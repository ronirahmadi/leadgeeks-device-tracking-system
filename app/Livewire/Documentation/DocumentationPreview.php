<?php

namespace App\Livewire\Documentation;

use App\Models\Documentation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
class DocumentationPreview extends Component
{
    public Documentation $documentation;

    public function mount(Documentation $documentation): void
    {
        Gate::authorize('view', $documentation);
        $this->documentation = $documentation->load(['category', 'creator', 'updater', 'roles']);
    }

    public function getTitle(): string
    {
        return 'Preview: '.$this->documentation->title;
    }

    public function render(): View
    {
        return view('livewire.documentation.documentation-preview', [
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Manage', 'url' => route('documentation.manage.index')],
                ['label' => 'Preview'],
            ],
        ]);
    }
}
