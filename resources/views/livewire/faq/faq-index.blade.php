<div>
    <x-admin.page-header title="Frequently Asked Questions" description="Quick answers to common questions about the system.">
        @if ($canManage)
            <x-slot name="actions">
                <a href="{{ route('faq.manage.index') }}" wire:navigate><x-primary-button type="button">Manage FAQ</x-primary-button></a>
            </x-slot>
        @endif
    </x-admin.page-header>

    <x-admin.card class="mb-6">
        <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search FAQ..." class="max-w-md w-full" />
    </x-admin.card>

    <div class="space-y-3">
        @forelse ($faqs as $faq)
            <x-admin.card wire:key="faq-{{ $faq->id }}">
                <details class="group">
                    <summary class="cursor-pointer list-none font-medium text-slate-900 marker:content-none">
                        <span class="flex items-center justify-between gap-3">
                            {{ $faq->question }}
                            <span class="text-slate-400 group-open:rotate-180 transition">▼</span>
                        </span>
                    </summary>
                    <div class="prose-docs mt-4 border-t border-slate-100 pt-4 text-sm text-slate-700">
                        {!! $faq->answer !!}
                    </div>
                </details>
            </x-admin.card>
        @empty
            <x-admin.empty-state title="No FAQ entries found" />
        @endforelse
    </div>
</div>
