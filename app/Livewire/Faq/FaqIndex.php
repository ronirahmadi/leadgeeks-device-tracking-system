<?php

namespace App\Livewire\Faq;

use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.livewire')]
#[Title('FAQ')]
class FaqIndex extends Component
{
    #[Url]
    public string $search = '';

    public function render(FaqService $service): View
    {
        Gate::authorize('viewAny', Faq::class);

        return view('livewire.faq.faq-index', [
            'faqs' => $service->published($this->search ?: null),
            'canManage' => auth()->user()->can('faq.manage'),
            'breadcrumbs' => [['label' => 'System'], ['label' => 'FAQ']],
        ]);
    }
}
