<?php

namespace App\Livewire\ReleaseNotes;

use App\Models\ReleaseNote;
use App\Services\ReleaseNoteService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('Release Notes')]
class ReleaseNoteIndex extends Component
{
    public function render(ReleaseNoteService $service): View
    {
        Gate::authorize('viewAny', ReleaseNote::class);

        return view('livewire.release-notes.release-note-index', [
            'notes' => $service->published(),
            'canManage' => auth()->user()->can('release_notes.manage'),
            'breadcrumbs' => [['label' => 'System'], ['label' => 'Release Notes']],
        ]);
    }
}
