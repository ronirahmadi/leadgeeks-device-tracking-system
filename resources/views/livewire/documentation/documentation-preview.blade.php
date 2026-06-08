<div>
    <x-admin.page-header :title="$documentation->title" description="Preview mode — article may be unpublished.">
        <x-slot name="actions">
            <a href="{{ route('documentation.manage.edit', $documentation) }}" wire:navigate><x-primary-button type="button">Edit</x-primary-button></a>
        </x-slot>
    </x-admin.page-header>

    <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        Status: {{ $documentation->status->label() }} · Visible to: {{ $documentation->roles->pluck('name')->join(', ') ?: 'All roles' }}
    </div>

    <x-admin.card>
        <article class="prose-docs max-w-none">{!! $documentation->content !!}</article>
    </x-admin.card>
</div>
