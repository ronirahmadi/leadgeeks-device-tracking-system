<div>
    <x-admin.page-header title="Manage Release Notes">
        <x-slot name="actions">
            <a href="{{ route('release-notes.index') }}" wire:navigate><x-secondary-button type="button">View Public</x-secondary-button></a>
        </x-slot>
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <x-admin.card title="{{ $editingId ? 'Edit Release' : 'New Release' }}" class="mb-6">
        <form wire:submit="save" class="space-y-4">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label value="Version" />
                    <x-text-input wire:model="version" placeholder="1.2.0" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('version')" class="mt-1" />
                </div>
                <div>
                    <x-input-label value="Release Date" />
                    <x-text-input wire:model="release_date" type="date" class="mt-1 block w-full" />
                </div>
            </div>
            <div>
                <x-input-label value="Title" />
                <x-text-input wire:model="title" class="mt-1 block w-full" />
            </div>
            <x-admin.rich-editor wire-model="content" label="Content" />
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="is_published" class="rounded border-slate-300">
                Published
            </label>
            <div class="flex gap-2">
                <x-primary-button type="submit">{{ $editingId ? 'Update' : 'Create' }}</x-primary-button>
                @if ($editingId)
                    <x-secondary-button type="button" wire:click="resetForm">Cancel</x-secondary-button>
                @endif
            </div>
        </form>
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Version</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Title</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Date</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
            <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Actions</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($notes as $note)
                <tr wire:key="rn-manage-{{ $note->id }}">
                    <td class="px-4 py-3 font-mono text-sm">{{ $note->version }}</td>
                    <td class="px-4 py-3">{{ $note->title }}</td>
                    <td class="px-4 py-3 text-sm">{{ $note->release_date->format('M d, Y') }}</td>
                    <td class="px-4 py-3">
                        <x-admin.status-badge :color="$note->is_published ? 'success' : 'warning'" :label="$note->is_published ? 'Published' : 'Draft'" />
                    </td>
                    <td class="px-4 py-3 text-right text-sm space-x-2">
                        <button type="button" wire:click="edit({{ $note->id }})" class="text-primary-600">Edit</button>
                        <button type="button" wire:click="togglePublish({{ $note->id }})" class="text-amber-600">Toggle</button>
                        <button type="button" wire:click="delete({{ $note->id }})" wire:confirm="Delete?" class="text-red-600">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $notes->links() }}</div>
</div>
