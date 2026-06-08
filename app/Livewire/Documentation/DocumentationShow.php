<?php

namespace App\Livewire\Documentation;

use App\Models\Documentation;
use App\Services\DocumentationService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
class DocumentationShow extends Component
{
    public Documentation $documentation;

    public function mount(string $slug, DocumentationService $service): void
    {
        $doc = $service->findPublishedForUser($slug, auth()->user());

        if ($doc === null) {
            $draft = $service->findBySlug($slug);
            if ($draft && auth()->user()?->can('view', $draft)) {
                $doc = $draft;
            }
        }

        abort_if($doc === null, 404);

        Gate::authorize('view', $doc);

        $this->documentation = $doc;
    }

    public function getTitle(): string
    {
        return $this->documentation->title;
    }

    public function render(DocumentationService $service): View
    {
        $user = auth()->user();
        $adjacent = $service->adjacentInCategory($this->documentation, $user);

        return view('livewire.documentation.documentation-show', [
            'related' => $service->related($this->documentation, $user),
            'previous' => $adjacent['previous'],
            'next' => $adjacent['next'],
            'tableOfContents' => $this->documentation->tableOfContents(),
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Documentation', 'url' => route('documentation.index')],
                ['label' => $this->documentation->title],
            ],
        ]);
    }
}
