<?php

namespace App\Livewire\Documentation;

use App\Models\Documentation;
use App\Models\DocumentationVersion;
use App\Services\DocumentationService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Version History')]
class DocumentationVersions extends Component
{
    public Documentation $documentation;

    public ?int $compareVersionA = null;

    public ?int $compareVersionB = null;

    public function mount(Documentation $documentation): void
    {
        Gate::authorize('update', $documentation);
        $this->documentation = $documentation->load('versions.creator');
    }

    public function restore(int $versionId, DocumentationService $service): void
    {
        Gate::authorize('update', $this->documentation);

        $version = DocumentationVersion::query()
            ->where('documentation_id', $this->documentation->id)
            ->findOrFail($versionId);

        $service->restoreVersion($this->documentation, $version, auth()->user());

        session()->flash('status', "Restored version {$version->version}.");
        $this->redirect(route('documentation.manage.edit', $this->documentation), navigate: true);
    }

    public function render(): View
    {
        $versionA = $this->compareVersionA
            ? $this->documentation->versions->firstWhere('id', $this->compareVersionA)
            : null;
        $versionB = $this->compareVersionB
            ? $this->documentation->versions->firstWhere('id', $this->compareVersionB)
            : null;

        return view('livewire.documentation.documentation-versions', [
            'versionA' => $versionA,
            'versionB' => $versionB,
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Manage', 'url' => route('documentation.manage.index')],
                ['label' => $this->documentation->title, 'url' => route('documentation.manage.edit', $this->documentation)],
                ['label' => 'Versions'],
            ],
        ]);
    }
}
