<div>
    <x-admin.page-header title="Manage FAQ">
        <x-slot name="actions">
            <a href="{{ route('faq.index') }}" wire:navigate><x-secondary-button type="button">View FAQ</x-secondary-button></a>
        </x-slot>
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <x-admin.card title="{{ $editingId ? 'Edit FAQ' : 'Create FAQ' }}" class="mb-6">
        <form wire:submit="save" class="space-y-4">
            <div>
                <x-input-label value="Question" />
                <x-text-input wire:model="question" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('question')" class="mt-1" />
            </div>
            <x-admin.rich-editor wire-model="answer" label="Answer" />
            <div>
                <x-input-label value="Status" />
                <select wire:model="faqStatus" class="mt-1 rounded-lg border-slate-200 text-sm">
                    @foreach ($statuses as $s)
                        <option value="{{ $s->value }}">{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button type="submit">{{ $editingId ? 'Update' : 'Create' }}</x-primary-button>
                @if ($editingId)
                    <x-secondary-button type="button" wire:click="resetForm">Cancel Edit</x-secondary-button>
                @endif
            </div>
        </form>
    </x-admin.card>

    <x-admin.card>
        <x-admin.table>
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Question</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($faqs as $faq)
                    <tr wire:key="faq-manage-{{ $faq->id }}">
                        <td class="px-4 py-3">{{ $faq->question }}</td>
                        <td class="px-4 py-3"><x-admin.status-badge :color="$faq->status->color()" :label="$faq->status->label()" /></td>
                        <td class="px-4 py-3 text-right text-sm space-x-2">
                            <button type="button" wire:click="moveUp({{ $faq->id }})" class="text-slate-600">↑</button>
                            <button type="button" wire:click="moveDown({{ $faq->id }})" class="text-slate-600">↓</button>
                            <button type="button" wire:click="edit({{ $faq->id }})" class="text-primary-600">Edit</button>
                            <button type="button" wire:click="delete({{ $faq->id }})" wire:confirm="Delete FAQ?" class="text-red-600">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
        <div class="mt-4">{{ $faqs->links() }}</div>
    </x-admin.card>
</div>
