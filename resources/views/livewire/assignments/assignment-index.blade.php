<div>
    <x-admin.page-header title="Device Assignments" description="Track current and historical device assignments.">
        @if ($canManage)
            <x-slot name="actions">
                <x-secondary-button wire:click="$toggle('showAssignForm')" type="button">Assign Device</x-secondary-button>
                <x-secondary-button wire:click="$toggle('showReturnForm')" type="button">Return Device</x-secondary-button>
            </x-slot>
        @endif
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    @if ($showAssignForm && $canManage)
        <x-admin.card title="Assign Device" class="mb-6">
            <form wire:submit="assignDevice" class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label value="Device" />
                    <select wire:model="assignDeviceId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                        <option value="">Select device</option>
                        @foreach ($devices as $device)
                            <option value="{{ $device->id }}">{{ $device->asset_code }} — {{ $device->device_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('assignDeviceId')" class="mt-1" />
                </div>
                <div>
                    <x-input-label value="Assign to" />
                    <select wire:model="assignUserId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                        <option value="">Select employee</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('assignUserId')" class="mt-1" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label value="Notes (optional)" />
                    <textarea wire:model="assignNotes" rows="2" class="mt-1 block w-full rounded-lg border-slate-200 text-sm"></textarea>
                </div>
                <div class="flex gap-2 md:col-span-2">
                    <x-primary-button type="submit">Assign</x-primary-button>
                    <x-secondary-button wire:click="$set('showAssignForm', false)" type="button">Cancel</x-secondary-button>
                </div>
            </form>
        </x-admin.card>
    @endif

    @if ($showReturnForm && $canManage)
        <x-admin.card title="Return Device" class="mb-6">
            <form wire:submit="returnDevice" class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label value="Assigned device" />
                    <select wire:model="returnDeviceId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm">
                        <option value="">Select device</option>
                        @foreach ($assignedDevices as $device)
                            <option value="{{ $device->id }}">{{ $device->asset_code }} — {{ $device->device_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('returnDeviceId')" class="mt-1" />
                </div>
                <div>
                    <x-input-label value="Return notes (optional)" />
                    <textarea wire:model="returnNotes" rows="2" class="mt-1 block w-full rounded-lg border-slate-200 text-sm"></textarea>
                </div>
                <div class="flex gap-2 md:col-span-2">
                    <x-primary-button type="submit">Return</x-primary-button>
                    <x-secondary-button wire:click="$set('showReturnForm', false)" type="button">Cancel</x-secondary-button>
                </div>
            </form>
        </x-admin.card>
    @endif

    <x-admin.card class="mb-6">
        <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search by device..." class="max-w-md w-full" />
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Device</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Assignee</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Assigned By</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Date</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
            @if ($canManage)
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
            @endif
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($assignments as $row)
                <tr wire:key="asg-{{ $row->id }}" class="hover:bg-slate-50">
                    <td class="px-4 py-3"><a href="{{ route('devices.show', $row->device) }}" wire:navigate class="font-medium text-primary-600">{{ $row->device?->display_label }}</a></td>
                    <td class="px-4 py-3">{{ $row->assignee?->display_name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $row->assigner?->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $row->assigned_date?->format('M d, Y') }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge :color="$row->status->color()" :label="$row->status->label()" /></td>
                    @if ($canManage)
                        <td class="px-4 py-3 text-right">
                            @if ($row->status === \App\Enums\AssignmentStatus::Assigned && $row->device)
                                <button
                                    type="button"
                                    wire:click="returnFromRow({{ $row->device_id }})"
                                    wire:confirm="Return this device from the assignee?"
                                    class="text-sm font-medium text-amber-600 hover:text-amber-700"
                                >Return</button>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canManage ? 6 : 5 }}" class="p-0"><x-admin.empty-state title="No assignments found" /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $assignments->links() }}</div>
</div>
