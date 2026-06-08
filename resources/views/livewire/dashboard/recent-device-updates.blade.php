<div class="rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
        <div>
            <h2 class="text-base font-semibold text-gray-900">Recent Device Updates</h2>
            <p class="mt-0.5 text-sm text-gray-500">Recently modified devices</p>
        </div>
        <a href="{{ route('devices.index') }}" wire:navigate class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            View all
        </a>
    </div>

    @if ($devices->isEmpty())
        <div class="px-5 py-8 text-center text-sm text-gray-500">
            No devices found.
        </div>
    @else
        <ul class="divide-y divide-gray-100">
            @foreach ($devices as $device)
                <li wire:key="device-update-{{ $device->id }}">
                    <a
                        href="{{ route('devices.show', $device) }}"
                        wire:navigate
                        class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $device->device_name }}</p>
                            <p class="text-xs text-gray-500">{{ $device->asset_code }} · {{ $device->deviceType?->name ?? '—' }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            @if ($device->status)
                                <livewire:components.status-badge
                                    :name="$device->status->name"
                                    :color="$device->status->badge_color"
                                    :key="'dash-status-'.$device->id"
                                />
                            @endif
                            <p class="mt-1 text-xs text-gray-400">{{ $device->updated_at->diffForHumans() }}</p>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
