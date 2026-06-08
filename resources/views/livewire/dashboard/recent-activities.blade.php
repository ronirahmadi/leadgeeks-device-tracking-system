<div class="rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-100 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Recent Activities</h2>
        <p class="mt-0.5 text-sm text-gray-500">Latest device audit events</p>
    </div>

    @if ($activities->isEmpty())
        <div class="px-5 py-8 text-center text-sm text-gray-500">
            No recent activity.
        </div>
    @else
        <ul class="divide-y divide-gray-100">
            @foreach ($activities as $activity)
                <li class="px-5 py-3.5" wire:key="activity-{{ $activity->id }}">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">{{ $activity->action_label }}</p>
                            <p class="mt-0.5 text-sm text-gray-600 truncate">{{ $activity->summary }}</p>
                            @if ($activity->device)
                                <a
                                    href="{{ route('devices.show', $activity->device) }}"
                                    wire:navigate
                                    class="mt-1 inline-block text-xs font-medium text-indigo-600 hover:text-indigo-800"
                                >
                                    {{ $activity->device->asset_code }}
                                </a>
                            @endif
                        </div>
                        <div class="shrink-0 text-xs text-gray-400 sm:text-right">
                            <time datetime="{{ $activity->created_at->toIso8601String() }}">
                                {{ $activity->created_at->diffForHumans() }}
                            </time>
                            @if ($activity->performedBy)
                                <p class="mt-0.5">{{ $activity->performedBy->name }}</p>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
