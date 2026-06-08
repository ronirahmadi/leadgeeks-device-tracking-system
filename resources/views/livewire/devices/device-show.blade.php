<div>
    <livewire:components.page-header :title="$device->display_label" :description="$device->asset_code">
        <x-slot name="actions">
            <a href="{{ route('devices.index') }}" wire:navigate>
                <x-secondary-button type="button">Back to List</x-secondary-button>
            </a>
            @if ($canManage)
                <a href="{{ route('devices.edit', $device) }}" wire:navigate>
                    <x-primary-button type="button">Edit</x-primary-button>
                </a>
            @endif
            @if ($canDelete)
                <x-danger-button
                    type="button"
                    wire:click="delete"
                    wire:confirm="Are you sure you want to delete this device? This action cannot be undone."
                >
                    Delete
                </x-danger-button>
            @endif
        </x-slot>
    </livewire:components.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Main details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-lg bg-white p-6 shadow-sm border border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Device Information</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Asset Code</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->asset_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Serial Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->serial_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Device Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->device_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->deviceType?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            @if ($device->status)
                                <livewire:components.status-badge
                                    :name="$device->status->name"
                                    :color="$device->status->badge_color"
                                />
                            @else
                                —
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Assigned Employee</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->assignedUser?->display_name ?? 'Unassigned' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Location</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->location ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Checked</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->last_checked_date?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Purchase Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $device->purchase_date?->format('M d, Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Warranty Expiry</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $device->warranty_expiry?->format('M d, Y') ?? '—' }}
                            @if ($device->is_warranty_expired)
                                <span class="ml-2 text-xs text-red-600">(Expired)</span>
                            @elseif ($device->is_warranty_expiring_soon)
                                <span class="ml-2 text-xs text-amber-600">(Expiring soon)</span>
                            @endif
                        </dd>
                    </div>
                    @if ($device->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $device->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- History timeline --}}
            <div class="rounded-lg bg-white p-6 shadow-sm border border-gray-200">
                <livewire:devices.device-history-timeline :device="$device" :key="'history-'.$device->id" />
            </div>
        </div>

        {{-- Sidebar summary --}}
        <div class="space-y-6">
            <div class="rounded-lg bg-white p-6 shadow-sm border border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h2>
                <dl class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-500">Assigned</dt>
                        <dd class="font-medium text-gray-900">{{ $device->is_assigned ? 'Yes' : 'No' }}</dd>
                    </div>
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-500">Warranty Days Left</dt>
                        <dd class="font-medium text-gray-900">{{ $device->warranty_days_remaining ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-500">Created</dt>
                        <dd class="font-medium text-gray-900">{{ $device->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div class="flex justify-between text-sm">
                        <dt class="text-gray-500">Updated</dt>
                        <dd class="font-medium text-gray-900">{{ $device->updated_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
