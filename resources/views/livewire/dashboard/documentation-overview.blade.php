<div>
    @if (! empty($stats))
        <x-admin.card title="Documentation Overview">
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="rounded-lg bg-slate-50 p-3 text-center">
                    <p class="text-2xl font-bold text-slate-900">{{ $stats['total'] ?? 0 }}</p>
                    <p class="text-xs text-slate-500">Total</p>
                </div>
                <div class="rounded-lg bg-green-50 p-3 text-center">
                    <p class="text-2xl font-bold text-green-700">{{ $stats['published'] ?? 0 }}</p>
                    <p class="text-xs text-slate-500">Published</p>
                </div>
                <div class="rounded-lg bg-amber-50 p-3 text-center">
                    <p class="text-2xl font-bold text-amber-700">{{ $stats['draft'] ?? 0 }}</p>
                    <p class="text-xs text-slate-500">Drafts</p>
                </div>
            </div>
            <p class="mb-2 text-xs font-semibold uppercase text-slate-500">Recent Updates</p>
            @forelse (($stats['recent'] ?? collect()) as $article)
                <div class="border-b border-slate-100 py-2 text-sm last:border-0">
                    <a href="{{ route('documentation.manage.edit', $article) }}" wire:navigate class="font-medium text-primary-600">{{ $article->title }}</a>
                    <p class="text-xs text-slate-400">{{ $article->updated_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No articles yet.</p>
            @endforelse
            <a href="{{ route('documentation.manage.index') }}" wire:navigate class="mt-3 inline-block text-sm font-medium text-primary-600">Manage documentation →</a>
        </x-admin.card>
    @endif
</div>
