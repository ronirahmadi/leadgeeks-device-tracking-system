<?php

namespace App\Livewire\ReleaseNotes;

use App\Models\ReleaseNote;
use App\Services\ReleaseNoteService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Manage Release Notes')]
class ReleaseNoteManageIndex extends Component
{
    use WithPagination;

    public string $version = '';

    public string $title = '';

    public string $content = '';

    public string $release_date = '';

    public bool $is_published = false;

    public ?int $editingId = null;

    public function mount(): void
    {
        Gate::authorize('manage', ReleaseNote::class);
        $this->release_date = now()->toDateString();
    }

    public function edit(int $id): void
    {
        $note = ReleaseNote::query()->findOrFail($id);
        $this->editingId = $note->id;
        $this->version = $note->version;
        $this->title = $note->title;
        $this->content = $note->content;
        $this->release_date = $note->release_date->toDateString();
        $this->is_published = $note->is_published;
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'version', 'title', 'content', 'is_published']);
        $this->release_date = now()->toDateString();
    }

    public function save(ReleaseNoteService $service): void
    {
        Gate::authorize('manage', ReleaseNote::class);

        $rules = [
            'version' => 'required|string|max:32',
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'release_date' => 'required|date',
            'is_published' => 'boolean',
        ];

        if ($this->editingId) {
            $rules['version'] .= '|unique:release_notes,version,'.$this->editingId;
        } else {
            $rules['version'] .= '|unique:release_notes,version';
        }

        $this->validate($rules);

        $data = [
            'version' => $this->version,
            'title' => $this->title,
            'content' => $this->content,
            'release_date' => $this->release_date,
            'is_published' => $this->is_published,
        ];

        if ($this->editingId) {
            $note = ReleaseNote::query()->findOrFail($this->editingId);
            $service->update($note, $data, auth()->user());
            session()->flash('status', 'Release note updated.');
        } else {
            $service->create($data, auth()->user());
            session()->flash('status', 'Release note created.');
        }

        $this->resetForm();
    }

    public function delete(int $id, ReleaseNoteService $service): void
    {
        $note = ReleaseNote::query()->findOrFail($id);
        Gate::authorize('delete', $note);
        $service->delete($note);
        session()->flash('status', 'Release note deleted.');
    }

    public function togglePublish(int $id, ReleaseNoteService $service): void
    {
        $note = ReleaseNote::query()->findOrFail($id);
        Gate::authorize('update', $note);

        if ($note->is_published) {
            $service->unpublish($note, auth()->user());
        } else {
            $service->publish($note, auth()->user());
        }
    }

    public function render(ReleaseNoteService $service): View
    {
        return view('livewire.release-notes.release-note-manage-index', [
            'notes' => $service->paginateAdmin(),
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'Release Notes', 'url' => route('release-notes.index')],
                ['label' => 'Manage'],
            ],
        ]);
    }
}
