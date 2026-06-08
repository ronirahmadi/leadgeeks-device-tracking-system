<div>
    <x-admin.page-header title="Manage Documentation" description="Create, publish, and assign visibility to knowledge base articles.">
        <x-slot name="actions">
            <a href="{{ route('documentation.index') }}" wire:navigate><x-secondary-button type="button">View Center</x-secondary-button></a>
            <a href="{{ route('documentation.manage.create') }}" wire:navigate><x-primary-button type="button">Create Article</x-primary-button></a>
        </x-slot>
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <x-admin.card class="mb-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="md:col-span-2">
                <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search..." class="w-full" />
            </div>
            <select wire:model.live="categoryId" class="rounded-lg border-slate-200 text-sm">
                <option value="">All categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select wire:model.live="status" class="rounded-lg border-slate-200 text-sm">
                <option value="">All statuses</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s->value }}">{{ $s->label() }}</option>
                @endforeach
            </select>
            <select wire:model.live="roleId" class="rounded-lg border-slate-200 text-sm">
                <option value="">All roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Title</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Category</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Visible Roles</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Updated</th>
            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($articles as $article)
                <tr wire:key="manage-doc-{{ $article->id }}" class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $article->title }}</td>
                    <td class="px-4 py-3 text-sm">{{ $article->category?->name }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge :color="$article->status->color()" :label="$article->status->label()" /></td>
                    <td class="px-4 py-3 text-sm text-slate-600">
                        {{ $article->roles->pluck('name')->join(', ') ?: 'All roles' }}
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $article->updated_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-right text-sm space-x-2">
                        <a href="{{ route('documentation.manage.preview', $article) }}" wire:navigate class="text-slate-600 hover:text-slate-900">Preview</a>
                        <a href="{{ route('documentation.manage.edit', $article) }}" wire:navigate class="text-primary-600">Edit</a>
                        <a href="{{ route('documentation.manage.versions', $article) }}" wire:navigate class="text-slate-600">Versions</a>
                        @can('publish', $article)
                            @if ($article->status->value === 'draft')
                                <button type="button" wire:click="publish({{ $article->id }})" class="text-green-600">Publish</button>
                            @else
                                <button type="button" wire:click="unpublish({{ $article->id }})" class="text-amber-600">Unpublish</button>
                            @endif
                        @endcan
                        @can('delete', $article)
                            <button type="button" wire:click="delete({{ $article->id }})" wire:confirm="Delete this article?" class="text-red-600">Delete</button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-0"><x-admin.empty-state title="No articles yet" /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $articles->links() }}</div>
</div>
