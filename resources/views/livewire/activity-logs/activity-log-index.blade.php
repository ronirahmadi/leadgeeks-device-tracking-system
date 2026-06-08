<div>
    <x-admin.page-header title="Activity Logs" description="Enterprise audit trail for all system changes." />
    <x-admin.table>
        <thead class="bg-slate-50"><tr>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">When</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">User</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Action</th>
            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Subject</th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                <tr wire:key="log-{{ $log->id }}" class="hover:bg-slate-50 text-sm">
                    <td class="px-4 py-3 text-slate-500">{{ $log->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $log->causer?->name ?? 'System' }}</td>
                    <td class="px-4 py-3"><x-admin.status-badge color="info" :label="$log->event ?? $log->description" /></td>
                    <td class="px-4 py-3 text-slate-600">{{ class_basename($log->subject_type ?? '') }} #{{ $log->subject_id }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-0"><x-admin.empty-state title="No activity logged yet" /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
