<div>
    <x-admin.page-header :title="$heading" />
    <x-admin.card>
        <form wire:submit="save" class="grid gap-4 max-w-2xl sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label value="Profile Photo" />
                @if (! empty($existingPhoto))
                    <img src="{{ asset('storage/'.$existingPhoto) }}" alt="" class="mb-2 h-16 w-16 rounded-full object-cover">
                @endif
                <input type="file" wire:model="profile_photo" accept="image/*" class="mt-1 block w-full text-sm" />
                <x-input-error :messages="$errors->get('profile_photo')" class="mt-1" />
            </div>
            <div>
                <x-input-label value="Employee ID" />
                <x-text-input wire:model="form.employee_id" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label value="Full Name" />
                <x-text-input wire:model="form.name" class="mt-1 block w-full" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label value="Email" />
                <x-text-input wire:model="form.email" type="email" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label value="Department" />
                <select wire:model="form.department_id" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    <option value="">Select department</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label value="Position" />
                <x-text-input wire:model="form.position" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label value="Phone" />
                <x-text-input wire:model="form.phone" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label value="Role" />
                <select wire:model="form.role" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}">{{ $role->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label value="Employment Status" />
                <select wire:model="form.employment_status" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="on_leave">On Leave</option>
                    <option value="terminated">Terminated</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <x-input-label value="{{ isset($user) ? 'New Password (optional)' : 'Password' }}" />
                <x-text-input wire:model="form.password" type="password" class="mt-1 block w-full" />
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <x-primary-button type="submit">Save</x-primary-button>
                <a href="{{ route('employees.index') }}" wire:navigate><x-secondary-button type="button">Cancel</x-secondary-button></a>
            </div>
        </form>
    </x-admin.card>
</div>
