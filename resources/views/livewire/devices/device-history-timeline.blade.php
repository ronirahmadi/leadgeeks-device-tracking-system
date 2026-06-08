<div>
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Activity History</h2>

    @if ($histories->isEmpty())
        <p class="text-sm text-gray-500">No activity recorded yet.</p>
    @else
        <div class="flow-root">
            <ul role="list" class="-mb-8">
                @foreach ($histories as $history)
                    @php
                        $dotColor = match ($history->action) {
                            'created' => 'bg-green-500',
                            'deleted' => 'bg-red-500',
                            'assigned' => 'bg-blue-500',
                            'unassigned' => 'bg-orange-500',
                            'status_changed' => 'bg-purple-500',
                            'notes_changed' => 'bg-yellow-500',
                            default => 'bg-gray-400',
                        };
                    @endphp
                    <li wire:key="timeline-{{ $history->id }}">
                        <div class="relative pb-8">
                            @if (! $loop->last)
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            @endif
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full ring-8 ring-white {{ $dotColor }}">
                                        <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $history->action_label }}
                                        </p>
                                        @if ($history->display_old_value !== null || $history->display_new_value !== null)
                                            <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-600">
                                                @if ($history->field && $history->action === 'updated')
                                                    <span class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $history->field)) }}:</span>
                                                @endif
                                                @if ($history->display_old_value !== null)
                                                    <span class="rounded bg-red-50 px-2 py-0.5 text-red-700 line-through decoration-red-300">
                                                        {{ \Illuminate\Support\Str::limit($history->display_old_value, 80) }}
                                                    </span>
                                                @endif
                                                @if ($history->display_old_value !== null && $history->display_new_value !== null)
                                                    <span class="text-gray-400">→</span>
                                                @endif
                                                @if ($history->display_new_value !== null)
                                                    <span class="rounded bg-green-50 px-2 py-0.5 text-green-700">
                                                        {{ \Illuminate\Support\Str::limit($history->display_new_value, 80) }}
                                                    </span>
                                                @endif
                                            </div>
                                        @elseif ($history->summary && ! in_array($history->action, ['created', 'deleted'], true))
                                            <p class="mt-1 text-sm text-gray-600">{{ $history->summary }}</p>
                                        @endif
                                        @if ($history->notes && ! in_array($history->action, ['notes_changed'], true))
                                            <p class="mt-1 text-xs text-gray-500">{{ $history->notes }}</p>
                                        @endif
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        <time datetime="{{ $history->created_at->toIso8601String() }}">
                                            {{ $history->created_at->format('M d, Y H:i') }}
                                        </time>
                                        @if ($history->performedBy)
                                            <p class="mt-0.5 font-medium text-gray-700">
                                                {{ $history->performedBy->display_name }}
                                            </p>
                                        @else
                                            <p class="mt-0.5 text-gray-400">System</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($hasMore)
            <div class="mt-4 text-center">
                <button
                    type="button"
                    wire:click="loadMore"
                    wire:loading.attr="disabled"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-500 disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="loadMore">Load more activity</span>
                    <span wire:loading wire:target="loadMore">Loading...</span>
                </button>
            </div>
        @endif
    @endif
</div>
