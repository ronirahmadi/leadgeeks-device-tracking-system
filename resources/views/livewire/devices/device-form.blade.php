<div>
    <livewire:components.page-header :title="$heading" description="Fill in the device information below.">
        <x-slot name="actions">
            <a href="{{ $device ? route('devices.show', $device) : route('devices.index') }}" wire:navigate>
                <x-secondary-button type="button">Cancel</x-secondary-button>
            </a>
        </x-slot>
    </livewire:components.page-header>

    <form wire:submit="save" class="rounded-lg bg-white p-6 shadow-sm border border-gray-200">
        @include('livewire.devices.partials.form-fields')

        <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ $device ? route('devices.show', $device) : route('devices.index') }}" wire:navigate>
                <x-secondary-button type="button">Cancel</x-secondary-button>
            </a>
            <x-primary-button type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">{{ $submitLabel }}</span>
                <span wire:loading wire:target="save">Saving...</span>
            </x-primary-button>
        </div>
    </form>
</div>
