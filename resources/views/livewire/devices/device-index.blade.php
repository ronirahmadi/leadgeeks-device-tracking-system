<div>
    <x-admin.page-header title="Devices" description="Manage and track company asset inventory.">
        <x-slot name="actions">
            @can('devices.create')
                <a href="{{ route('devices.create') }}" wire:navigate><x-primary-button>Add Device</x-primary-button></a>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="mb-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6 -m-5 p-5">
            <div class="xl:col-span-2">
                <x-input-label for="search" value="Search" />
                <x-text-input wire:model.live.debounce.300ms="search" id="search" class="mt-1 block w-full" type="search" placeholder="Asset code, name, serial..." />
            </div>
            <div>
                <x-input-label for="deviceTypeId" value="Type" />
                <select wire:model.live="deviceTypeId" id="deviceTypeId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm shadow-sm">
                    <option value="">All types</option>
                    @foreach ($deviceTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="statusId" value="Status" />
                <select wire:model.live="statusId" id="statusId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm shadow-sm">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            @if ($canManage)
                <div>
                    <x-input-label for="assignedUserId" value="Employee" />
                    <select wire:model.live="assignedUserId" id="assignedUserId" class="mt-1 block w-full rounded-lg border-slate-200 text-sm shadow-sm">
                        <option value="">All employees</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <x-input-label for="assigned" value="Assignment" />
                <select wire:model.live="assigned" id="assigned" class="mt-1 block w-full rounded-lg border-slate-200 text-sm shadow-sm">
                    <option value="">All</option>
                    <option value="yes">Assigned</option>
                    <option value="no">Unassigned</option>
                </select>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 -mx-5 px-5">
            <select wire:model.live="perPage" class="rounded-lg border-slate-200 text-sm">
                <option value="10">10 per page</option>
                <option value="15">15 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
            </select>
            <div class="flex flex-wrap items-center gap-2">
                @if ($canRestore)
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" wire:model.live="showTrashed" class="rounded border-slate-300" />
                        Show deleted
                    </label>
                @endif
                <a href="{{ $exportUrl }}"><x-secondary-button type="button">Export CSV</x-secondary-button></a>
                <x-secondary-button wire:click="resetFilters" type="button">Reset</x-secondary-button>
            </div>
        </div>
    </x-admin.card>

    @if ($canBulk && count($selected) > 0)
        <div class="mb-4 flex flex-wrap items-end gap-3 rounded-xl border border-primary-200 bg-primary-50 p-4">
            <p class="text-sm font-medium text-primary-800">{{ count($selected) }} selected</p>
            <div class="flex flex-wrap items-end gap-2">
                <div>
                    <x-input-label value="Update status" />
                    <select wire:model="bulkStatusId" class="mt-1 rounded-lg border-slate-200 text-sm">
                        <option value="">Choose status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-secondary-button wire:click="bulkUpdateStatus" type="button">Apply Status</x-secondary-button>
            </div>
            <div class="flex flex-wrap items-end gap-2">
                <div>
                    <x-input-label value="Assign to" />
                    <select wire:model="bulkAssignUserId" class="mt-1 rounded-lg border-slate-200 text-sm">
                        <option value="">Choose employee</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <x-secondary-button wire:click="bulkAssign" type="button">Assign</x-secondary-button>
            </div>
            <x-danger-button wire:click="bulkDelete" wire:confirm="Delete selected devices?" type="button">Delete Selected</x-danger-button>
        </div>
    @endif

    @if ($devices->isEmpty())
        <x-admin.empty-state title="No devices found" description="Try adjusting your search or filter criteria." />
    @else
        <x-admin.table>
            <thead class="bg-slate-50">
                <tr>
                    @if ($canBulk)
                        <th class="px-4 py-3 w-10"><input type="checkbox" wire:model.live="selectAll" class="rounded border-slate-300" /></th>
                    @endif
                    @foreach (['asset_code' => 'Asset Code', 'device_name' => 'Device', 'device_type' => 'Type', 'assigned_user' => 'Employee', 'status' => 'Status', 'last_checked_date' => 'Last Checked', 'location' => 'Location', 'warranty_expiry' => 'Warranty'] as $key => $label)
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">
                            <button type="button" wire:click="sortBy('{{ $key }}')" class="hover:text-slate-800">
                                {{ $label }}@if ($sortBy === $key) {{ $sortDirection === 'asc' ? ' ↑' : ' ↓' }}@endif
                            </button>
                        </th>
                    @endforeach
                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($devices as $device)
                    <tr wire:key="device-{{ $device->id }}" class="hover:bg-slate-50">
                        @if ($canBulk)
                            <td class="px-4 py-3"><input type="checkbox" wire:model.live="selected" value="{{ $device->id }}" class="rounded border-slate-300" /></td>
                        @endif
                        <td class="px-4 py-3 text-sm font-medium">{{ $device->asset_code }}</td>
                        <td class="px-4 py-3 text-sm">
                            <div class="font-medium text-slate-900">{{ $device->device_name }}</div>
                            <div class="text-xs text-slate-500">{{ $device->serial_number }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $device->deviceType?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $device->assignedUser?->display_name ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if ($device->status)
                                <livewire:components.status-badge :name="$device->status->name" :color="$device->status->badge_color" :key="'st-'.$device->id" />
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $device->last_checked_date?->format('M d, Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $device->location ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $device->warranty_expiry?->format('M d, Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-sm">
                            @if ($showTrashed)
                                @can('restore', $device)
                                    <button type="button" wire:click="restore({{ $device->id }})" wire:confirm="Restore this device?" class="font-medium text-green-600 hover:text-green-700">Restore</button>
                                @endcan
                            @else
                                <a href="{{ route('devices.show', $device) }}" wire:navigate class="font-medium text-primary-600 hover:text-primary-700">View</a>
                                @can('update', $device)
                                    <a href="{{ route('devices.edit', $device) }}" wire:navigate class="ml-2 text-slate-600 hover:text-slate-900">Edit</a>
                                @endcan
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
        <div class="mt-4">{{ $devices->links() }}</div>
    @endif
</div>
