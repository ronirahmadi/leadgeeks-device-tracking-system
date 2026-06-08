<div>
    <x-admin.page-header title="Release Notes" description="What's new in the asset management system.">
        @if ($canManage)
            <x-slot name="actions">
                <a href="{{ route('release-notes.manage.index') }}" wire:navigate><x-primary-button type="button">Manage</x-primary-button></a>
            </x-slot>
        @endif
    </x-admin.page-header>

    <div class="space-y-6">
        @forelse ($notes as $note)
            <x-admin.card wire:key="rn-{{ $note->id }}">
                <div class="flex flex-wrap items-center gap-3 mb-3">
                    <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold text-primary-700">v{{ $note->version }}</span>
                    <span class="text-sm text-slate-500">{{ $note->release_date->format('M d, Y') }}</span>
                </div>
                <h3 class="text-lg font-semibold text-slate-900">{{ $note->title }}</h3>
                <article class="prose-docs mt-4 text-sm text-slate-700">{!! $note->content !!}</article>
            </x-admin.card>
        @empty
            <x-admin.empty-state title="No release notes published yet" />
        @endforelse
    </div>
</div>
