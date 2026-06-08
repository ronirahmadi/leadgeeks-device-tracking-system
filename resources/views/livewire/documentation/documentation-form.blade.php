<div>
    <x-admin.page-header :title="$heading" />
    <x-admin.card>
        <form wire:submit="save" class="space-y-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label value="Category" />
                    <select wire:model="form.category_id" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                        <option value="">Select category</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('form.category_id')" class="mt-1" />
                </div>
                <div>
                    <x-input-label value="Status" />
                    <select wire:model="form.status" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>
            </div>

            <div>
                <x-input-label value="Title" />
                <x-text-input wire:model="form.title" class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('form.title')" class="mt-1" />
            </div>

            <div>
                <x-input-label value="Excerpt" />
                <textarea wire:model="form.excerpt" rows="2" class="mt-1 block w-full rounded-lg border-slate-200 text-sm"></textarea>
            </div>

            <x-admin.rich-editor wire-model="form.content" label="Content" />

            <div>
                <x-input-label value="Visible to roles (leave empty = all roles with documentation access)" />
                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                    @foreach ($roles as $role)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" wire:model="form.role_ids" value="{{ $role->id }}" class="rounded border-slate-300">
                            {{ $role->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <x-primary-button type="submit">Save Article</x-primary-button>
                <a href="{{ route('documentation.manage.index') }}" wire:navigate><x-secondary-button type="button">Cancel</x-secondary-button></a>
                @isset($documentation)
                    <a href="{{ route('documentation.manage.preview', $documentation) }}" wire:navigate><x-secondary-button type="button">Preview</x-secondary-button></a>
                    <a href="{{ route('documentation.manage.versions', $documentation) }}" wire:navigate><x-secondary-button type="button">Versions</x-secondary-button></a>
                @endisset
            </div>
        </form>
    </x-admin.card>
</div>
