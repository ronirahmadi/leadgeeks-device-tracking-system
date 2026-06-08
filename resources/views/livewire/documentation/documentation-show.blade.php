<div>
    <x-admin.page-header :title="$documentation->title" :description="$documentation->excerpt">
        <x-slot name="actions">
            <a href="{{ route('documentation.index') }}" wire:navigate><x-secondary-button type="button">Back</x-secondary-button></a>
            @can('update', $documentation)
                <a href="{{ route('documentation.manage.edit', $documentation) }}" wire:navigate><x-primary-button type="button">Edit</x-primary-button></a>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <div class="mb-6 flex flex-wrap items-center gap-2">
        @if ($documentation->category)
            <span class="inline-flex items-center rounded-full bg-primary-50 px-3 py-1 text-xs font-medium text-primary-700">{{ $documentation->category->name }}</span>
        @endif
        @foreach ($documentation->roleLabels() as $roleLabel)
            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $roleLabel }}</span>
        @endforeach
    </div>

    <div class="mb-6 flex flex-wrap gap-4 text-sm text-slate-500">
        <span>By {{ $documentation->updater?->name ?? $documentation->creator?->name ?? 'System' }}</span>
        <span>Last updated {{ $documentation->updated_at->format('M d, Y') }}</span>
        <span>{{ $documentation->readingTimeMinutes() }} min read</span>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        @if (count($tableOfContents) > 0)
            <aside class="lg:col-span-3">
                <x-admin.card title="On this page">
                    <nav class="space-y-0.5">
                        @foreach ($tableOfContents as $item)
                            <a href="#{{ $item['id'] }}" class="block rounded-lg border-l-2 border-transparent px-3 py-2 text-sm text-slate-600 hover:border-primary-300 hover:bg-slate-50 hover:text-primary-700">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>
                </x-admin.card>
            </aside>
        @endif

        <div class="{{ count($tableOfContents) > 0 ? 'lg:col-span-9' : 'lg:col-span-12' }}">
            <x-admin.card>
                <article class="prose-docs max-w-none text-slate-800 leading-relaxed">
                    {!! $documentation->content !!}
                </article>
            </x-admin.card>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div>
            @if ($previous)
                <a href="{{ route('documentation.show', $previous->slug) }}" wire:navigate class="block rounded-xl border border-slate-200 bg-white p-4 hover:border-primary-200 transition">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Previous</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900 hover:text-primary-600">{{ $previous->title }}</p>
                </a>
            @endif
        </div>
        <div>
            @if ($next)
                <a href="{{ route('documentation.show', $next->slug) }}" wire:navigate class="block rounded-xl border border-slate-200 bg-white p-4 text-right hover:border-primary-200 transition sm:ml-auto">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Next</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900 hover:text-primary-600">{{ $next->title }}</p>
                </a>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <x-admin.card title="Related Articles" class="mt-6">
            <div class="space-y-3">
                @foreach ($related as $item)
                    <a href="{{ route('documentation.show', $item->slug) }}" wire:navigate class="block text-sm font-medium text-primary-600 hover:text-primary-700">
                        {{ $item->title }}
                    </a>
                @endforeach
            </div>
        </x-admin.card>
    @endif
</div>
