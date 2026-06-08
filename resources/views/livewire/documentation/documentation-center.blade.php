<div>
    <x-admin.page-header title="Documentation Center" description="Guides and knowledge base for using the asset management system.">
        @if ($canManage)
            <x-slot name="actions">
                <a href="{{ route('documentation.manage.index') }}" wire:navigate><x-primary-button type="button">Manage Articles</x-primary-button></a>
            </x-slot>
        @endif
    </x-admin.page-header>

    <div class="grid gap-6 lg:grid-cols-12">
        <aside class="lg:col-span-3">
            <x-admin.card title="Categories">
                <button type="button" wire:click="$set('category', null)" class="mb-2 block w-full rounded-lg px-3 py-2 text-left text-sm {{ $category ? 'text-slate-600 hover:bg-slate-50' : 'bg-primary-50 font-medium text-primary-700' }}">
                    All articles
                </button>
                @foreach ($categories as $cat)
                    <button type="button" wire:click="$set('category', {{ $cat->id }})" class="mb-1 block w-full rounded-lg px-3 py-2 text-left text-sm {{ (int) $category === $cat->id ? 'bg-primary-50 font-medium text-primary-700' : 'text-slate-600 hover:bg-slate-50' }}">
                        {{ $cat->name }}
                        <span class="text-xs text-slate-400">({{ $cat->documentations_count }})</span>
                    </button>
                @endforeach
            </x-admin.card>
        </aside>

        <div class="lg:col-span-9 space-y-4">
            <x-admin.card>
                <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search documentation and FAQ..." class="w-full" />
            </x-admin.card>

            <div wire:loading class="text-sm text-slate-500">Searching...</div>

            @if ($searchResults)
                @php
                    $hasDocResults = $searchResults['documentation']->isNotEmpty();
                    $hasFaqResults = $searchResults['faqs']->isNotEmpty();
                @endphp

                @if (! $hasDocResults && ! $hasFaqResults)
                    <x-admin.empty-state title="No results found" description="Try different keywords or browse categories." />
                @endif

                @foreach ($searchResults['documentation'] as $categoryName => $group)
                    <x-admin.card wire:key="search-cat-{{ Str::slug($categoryName) }}" title="{{ $categoryName }}">
                        <div class="space-y-4">
                            @foreach ($group as $article)
                                <div wire:key="search-doc-{{ $article->id }}" class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                                    <div class="mb-2 flex flex-wrap gap-2">
                                        <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-medium text-primary-700">{{ $categoryName }}</span>
                                        @foreach ($article->roleLabels() as $roleLabel)
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $roleLabel }}</span>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('documentation.show', $article->slug) }}" wire:navigate class="text-lg font-semibold text-slate-900 hover:text-primary-600">
                                        {{ $article->title }}
                                    </a>
                                    <p class="mt-1 text-sm text-slate-600">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 160) }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $article->readingTimeMinutes() }} min read</p>
                                </div>
                            @endforeach
                        </div>
                    </x-admin.card>
                @endforeach

                @if ($hasFaqResults)
                    <x-admin.card title="FAQ">
                        <div class="space-y-4">
                            @foreach ($searchResults['faqs'] as $faq)
                                <div wire:key="search-faq-{{ $faq->id }}" class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                                    <span class="mb-2 inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800">FAQ</span>
                                    <p class="font-semibold text-slate-900">{{ $faq->question }}</p>
                                    <div class="prose-docs mt-2 max-w-none text-sm text-slate-600">{!! Str::limit(strip_tags($faq->answer), 200) !!}</div>
                                    <a href="{{ route('faq.index') }}" wire:navigate class="mt-2 inline-block text-xs font-medium text-primary-600 hover:text-primary-700">View all FAQs →</a>
                                </div>
                            @endforeach
                        </div>
                    </x-admin.card>
                @endif
            @else
                @forelse ($articles as $article)
                    <x-admin.card wire:key="doc-{{ $article->id }}" class="hover:border-primary-200 transition">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="mb-2 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-medium text-primary-700">{{ $article->category?->name }}</span>
                                    @foreach ($article->roleLabels() as $roleLabel)
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $roleLabel }}</span>
                                    @endforeach
                                </div>
                                <a href="{{ route('documentation.show', $article->slug) }}" wire:navigate class="mt-1 block text-lg font-semibold text-slate-900 hover:text-primary-600">
                                    {{ $article->title }}
                                </a>
                                <p class="mt-2 text-sm text-slate-600">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 160) }}</p>
                                <p class="mt-2 text-xs text-slate-400">{{ $article->readingTimeMinutes() }} min read · Updated {{ $article->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </x-admin.card>
                @empty
                    <x-admin.empty-state title="No articles found" description="Try another search or category." />
                @endforelse

                <div>{{ $articles->links() }}</div>
            @endif
        </div>
    </div>
</div>
