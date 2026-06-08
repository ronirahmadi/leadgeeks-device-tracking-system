<div>
    <x-admin.page-header :title="$heading" />
    <x-admin.card>
        <form wire:submit="save" class="space-y-4 max-w-xl">
            <div>
                <x-input-label for="name" value="Name" />
                <x-text-input wire:model="form.name" id="name" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('form.name')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="description" value="Description" />
                <textarea wire:model="form.description" id="description" rows="3" class="mt-1 block w-full rounded-lg border-slate-200 shadow-sm"></textarea>
            </div>
            <div>
                <x-input-label for="manager_id" value="Manager" />
                <select wire:model="form.manager_id" id="manager_id" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    <option value="">None</option>
                    @foreach ($managers as $manager)
                        <option value="{{ $manager->id }}">{{ $manager->name }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300" /> Active
            </label>
            <div class="flex gap-2">
                <x-primary-button type="submit">Save</x-primary-button>
                <a href="{{ route('departments.index') }}" wire:navigate><x-secondary-button type="button">Cancel</x-secondary-button></a>
            </div>
        </form>
    </x-admin.card>
</div>
