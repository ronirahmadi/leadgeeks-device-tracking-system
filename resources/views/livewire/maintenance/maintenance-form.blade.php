<div>
    <x-admin.page-header :title="$heading" />
    <x-admin.card>
        <form wire:submit="save" class="space-y-4 max-w-xl">
            <div>
                <x-input-label value="Device" />
                <select wire:model="form.device_id" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    <option value="">Select device</option>
                    @foreach ($devices as $device)
                        <option value="{{ $device->id }}">{{ $device->asset_code }} — {{ $device->device_name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('form.device_id')" class="mt-1" />
            </div>
            <div>
                <x-input-label value="Issue Description" />
                <textarea wire:model="form.issue_description" rows="4" class="mt-1 block w-full rounded-lg border-slate-200 shadow-sm"></textarea>
            </div>
            <div>
                <x-input-label value="Assigned Technician" />
                <select wire:model="form.assigned_technician" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    <option value="">Unassigned</option>
                    @foreach ($technicians as $tech)
                        <option value="{{ $tech->id }}">{{ $tech->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label value="Repair Date" />
                    <x-text-input wire:model="form.repair_date" type="date" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label value="Estimated Cost" />
                    <x-text-input wire:model="form.cost" type="number" step="0.01" class="mt-1 block w-full" />
                </div>
            </div>
            <div>
                <x-input-label value="Notes" />
                <textarea wire:model="form.notes" rows="2" class="mt-1 block w-full rounded-lg border-slate-200 shadow-sm"></textarea>
            </div>
            <div class="flex gap-2">
                <x-primary-button type="submit">Create Ticket</x-primary-button>
                <a href="{{ route('maintenance.index') }}" wire:navigate><x-secondary-button type="button">Cancel</x-secondary-button></a>
            </div>
        </form>
    </x-admin.card>
</div>
