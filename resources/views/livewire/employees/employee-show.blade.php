<div>
    <x-admin.page-header :title="$user->name" :description="$user->employee_id . ' · ' . $user->email">
        <x-slot name="actions">
            @can('update', $user)
                <a href="{{ route('employees.edit', $user) }}" wire:navigate><x-primary-button type="button">Edit</x-primary-button></a>
                @if ($user->employment_status?->value === 'active')
                    <x-danger-button
                        type="button"
                        wire:click="deactivate"
                        wire:confirm="Deactivate this employee? They will remain in the system but marked inactive."
                    >Deactivate</x-danger-button>
                @endif
            @endcan
        </x-slot>
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <x-admin.card title="Profile" class="lg:col-span-1">
            <div class="mb-4 flex justify-center">
                @if ($user->profile_photo)
                    <img src="{{ asset('storage/'.$user->profile_photo) }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover ring-2 ring-slate-200" />
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-primary-100 text-2xl font-semibold text-primary-700">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">Department</dt><dd class="font-medium">{{ $user->departmentRelation?->name ?? $user->department ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Position</dt><dd class="font-medium">{{ $user->position ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $user->formatted_phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-500">Role</dt><dd class="font-medium">{{ $user->role?->label() }}</dd></div>
                <div><dt class="text-slate-500">Employment</dt><dd><x-admin.status-badge :color="$user->employment_status?->color() ?? 'success'" :label="$user->employment_status?->label() ?? 'Active'" /></dd></div>
            </dl>
        </x-admin.card>

        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Assigned Devices" :subtitle="(string) $user->assignedDevices->count() . ' devices'">
                @forelse ($user->assignedDevices as $device)
                    <div class="flex items-center justify-between border-b border-slate-100 py-3 last:border-0">
                        <div>
                            <a href="{{ route('devices.show', $device) }}" wire:navigate class="font-medium text-primary-600">{{ $device->display_label }}</a>
                            <p class="text-xs text-slate-500">{{ $device->deviceType?->name }} · {{ $device->status?->name }}</p>
                        </div>
                    </div>
                @empty
                    <x-admin.empty-state title="No devices assigned" />
                @endforelse
            </x-admin.card>

            <x-admin.card title="Assignment History">
                @forelse ($user->deviceAssignments->take(10) as $assignment)
                    <div class="border-b border-slate-100 py-3 text-sm last:border-0">
                        <p class="font-medium">{{ $assignment->device?->display_label }}</p>
                        <p class="text-slate-500">{{ $assignment->status->label() }} · {{ $assignment->assigned_date?->format('M d, Y') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No assignment history.</p>
                @endforelse
            </x-admin.card>
        </div>
    </div>
</div>
