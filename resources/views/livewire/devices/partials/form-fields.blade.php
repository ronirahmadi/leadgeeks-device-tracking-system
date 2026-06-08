<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="asset_code" value="Asset Code" />
        <x-text-input wire:model="form.asset_code" id="asset_code" class="block mt-1 w-full" type="text" />
        <x-input-error :messages="$errors->get('form.asset_code')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="serial_number" value="Serial Number" />
        <x-text-input wire:model="form.serial_number" id="serial_number" class="block mt-1 w-full" type="text" />
        <x-input-error :messages="$errors->get('form.serial_number')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="device_name" value="Device Name" />
        <x-text-input wire:model="form.device_name" id="device_name" class="block mt-1 w-full" type="text" />
        <x-input-error :messages="$errors->get('form.device_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="device_type_id" value="Device Type" />
        <select wire:model="form.device_type_id" id="device_type_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Select type</option>
            @foreach ($deviceTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('form.device_type_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status_id" value="Status" />
        <select wire:model="form.status_id" id="status_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Select status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->id }}">{{ $status->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('form.status_id')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="assigned_user_id" value="Assigned Employee" />
        <select wire:model="form.assigned_user_id" id="assigned_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Unassigned</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}">{{ $user->display_name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('form.assigned_user_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="purchase_date" value="Purchase Date" />
        <x-text-input wire:model="form.purchase_date" id="purchase_date" class="block mt-1 w-full" type="date" />
        <x-input-error :messages="$errors->get('form.purchase_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="warranty_expiry" value="Warranty Expiry" />
        <x-text-input wire:model="form.warranty_expiry" id="warranty_expiry" class="block mt-1 w-full" type="date" />
        <x-input-error :messages="$errors->get('form.warranty_expiry')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="last_checked_date" value="Last Checked Date" />
        <x-text-input wire:model="form.last_checked_date" id="last_checked_date" class="block mt-1 w-full" type="date" />
        <x-input-error :messages="$errors->get('form.last_checked_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="location" value="Location" />
        <x-text-input wire:model="form.location" id="location" class="block mt-1 w-full" type="text" />
        <x-input-error :messages="$errors->get('form.location')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="notes" value="Notes" />
        <textarea wire:model="form.notes" id="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
        <x-input-error :messages="$errors->get('form.notes')" class="mt-2" />
    </div>
</div>
