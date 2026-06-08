<div>
    <x-admin.page-header title="Maintenance" :description="$openCount . ' open tickets'">
        @can('maintenance.manage')
            <x-slot name="actions">
                <a href="{{ route('maintenance.create') }}" wire:navigate><x-primary-button type="button">Create Ticket</x-primary-button></a>
            </x-slot>
        @endcan
    </x-admin.page-header>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <x-admin.card class="mb-6">
        <x-input-label value="Filter by status" />
        <select wire:model.live="status" class="mt-1 max-w-xs rounded-lg border-slate-200 text-sm">
            <option value="">All statuses</option>
            @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
            @endforeach
        </select>
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Device</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Issue</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Technician</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Cost</th>
            @if ($canManage)
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Actions</th>
            @endif
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tickets as $ticket)
                <tr wire:key="mnt-{{ $ticket->id }}" class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $ticket->device?->asset_code }}</td>
                    <td class="px-4 py-3 text-slate-600 max-w-xs truncate">{{ $ticket->issue_description }}</td>
                    <td class="px-4 py-3">{{ $ticket->technician?->name ?? '—' }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge :color="$ticket->maintenance_status->color()" :label="$ticket->maintenance_status->label()" /></td>
                    <td class="px-4 py-3">{{ $ticket->cost ? number_format($ticket->cost, 0) : '—' }}</td>
                    @if ($canManage)
                        <td class="px-4 py-3 text-right">
                            <div class="flex flex-wrap justify-end gap-2">
                                @foreach ($ticket->maintenance_status->allowedTransitions() as $nextStatus)
                                    <button
                                        type="button"
                                        wire:click="updateStatus({{ $ticket->id }}, '{{ $nextStatus->value }}')"
                                        wire:confirm="Mark this ticket as {{ $nextStatus->label() }}?"
                                        class="text-xs font-medium text-primary-600 hover:text-primary-700"
                                    >{{ $nextStatus->label() }}</button>
                                @endforeach
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canManage ? 6 : 5 }}" class="p-0"><x-admin.empty-state title="No maintenance tickets" /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $tickets->links() }}</div>
</div>
