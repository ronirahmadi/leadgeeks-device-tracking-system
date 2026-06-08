<div class="rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Status Summary</h2>
        <p class="mt-0.5 text-sm text-gray-500">Device distribution by status</p>
    </div>

    @if ($statuses->isEmpty())
        <div class="px-5 py-8 text-center text-sm text-gray-500">
            No status data available.
        </div>
    @else
        <div class="px-5 py-4 space-y-4">
            @foreach ($statuses as $status)
                @php
                    $percentage = $totalDevices > 0
                        ? round(($status->devices_count / $totalDevices) * 100)
                        : 0;
                @endphp
                <div wire:key="status-summary-{{ $status->id }}">
                    <div class="flex items-center justify-between text-sm mb-1.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <span
                                class="h-2.5 w-2.5 shrink-0 rounded-full"
                                style="background-color: {{ $status->badge_color }}"
                            ></span>
                            <span class="font-medium text-gray-700 truncate">{{ $status->name }}</span>
                        </div>
                        <span class="shrink-0 text-gray-500 tabular-nums">
                            {{ $status->devices_count }}
                            <span class="text-gray-400">({{ $percentage }}%)</span>
                        </span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                        <div
                            class="h-full rounded-full transition-all duration-300"
                            style="width: {{ $percentage }}%; background-color: {{ $status->badge_color }}"
                        ></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-gray-100 px-5 py-3 text-xs text-gray-500">
            {{ number_format($totalDevices) }} total {{ Str::plural('device', $totalDevices) }}
        </div>
    @endif
</div>
