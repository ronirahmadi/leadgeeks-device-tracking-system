<?php

namespace App\Livewire\Faq;

use App\Enums\FaqStatus;
use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.livewire')]
#[Title('Manage FAQ')]
class FaqManageIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    public string $question = '';

    public string $answer = '';

    public string $faqStatus = 'draft';

    public ?int $editingId = null;

    public function mount(): void
    {
        Gate::authorize('manage', Faq::class);
    }

    public function edit(int $id): void
    {
        $faq = Faq::query()->findOrFail($id);
        Gate::authorize('update', $faq);
        $this->editingId = $faq->id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->faqStatus = $faq->status->value;
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'question', 'answer', 'faqStatus']);
        $this->faqStatus = 'draft';
    }

    public function save(FaqService $service): void
    {
        Gate::authorize('manage', Faq::class);

        $this->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'faqStatus' => 'required|in:draft,published',
        ]);

        $data = [
            'question' => $this->question,
            'answer' => $this->answer,
            'status' => $this->faqStatus,
        ];

        if ($this->editingId) {
            $faq = Faq::query()->findOrFail($this->editingId);
            $service->update($faq, $data, auth()->user());
            session()->flash('status', 'FAQ updated.');
        } else {
            $data['sort_order'] = (int) Faq::query()->max('sort_order') + 1;
            $service->create($data, auth()->user());
            session()->flash('status', 'FAQ created.');
        }

        $this->resetForm();
    }

    public function delete(int $id, FaqService $service): void
    {
        $faq = Faq::query()->findOrFail($id);
        Gate::authorize('delete', $faq);
        $service->delete($faq);
        session()->flash('status', 'FAQ deleted.');
    }

    public function moveUp(int $id, FaqService $service): void
    {
        $ordered = Faq::query()->ordered()->pluck('id')->all();
        $index = array_search($id, $ordered, true);
        if ($index > 0) {
            [$ordered[$index - 1], $ordered[$index]] = [$ordered[$index], $ordered[$index - 1]];
            $service->reorder($ordered);
        }
    }

    public function moveDown(int $id, FaqService $service): void
    {
        $ordered = Faq::query()->ordered()->pluck('id')->all();
        $index = array_search($id, $ordered, true);
        if ($index !== false && $index < count($ordered) - 1) {
            [$ordered[$index + 1], $ordered[$index]] = [$ordered[$index], $ordered[$index + 1]];
            $service->reorder($ordered);
        }
    }

    public function render(FaqService $service): View
    {
        return view('livewire.faq.faq-manage-index', [
            'faqs' => $service->paginateAdmin($this->search ?: null, $this->status ?: null),
            'statuses' => FaqStatus::cases(),
            'breadcrumbs' => [
                ['label' => 'System'],
                ['label' => 'FAQ', 'url' => route('faq.index')],
                ['label' => 'Manage'],
            ],
        ]);
    }
}
