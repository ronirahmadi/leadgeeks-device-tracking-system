<div>
    <x-admin.page-header
        title="Dashboard"
        :description="$isAdmin ? 'Enterprise asset management overview' : 'Your assigned devices and activity'"
    />

    <livewire:dashboard.stats-overview :stats="$stats" :key="'stats-overview'" />

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <livewire:dashboard.recent-activities :activities="$recentActivities" :key="'recent-activities'" />
            <livewire:dashboard.recent-device-updates :devices="$recentDeviceUpdates" :key="'recent-device-updates'" />
            @if ($isAdmin)
                <x-admin.card title="Recent Assignments">
                    @forelse ($recentAssignments as $assignment)
                        <div class="flex justify-between border-b border-slate-100 py-3 text-sm last:border-0">
                            <span>{{ $assignment->device?->display_label }} → {{ $assignment->assignee?->name }}</span>
                            <span class="text-slate-500">{{ $assignment->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No recent assignments.</p>
                    @endforelse
                </x-admin.card>
                <x-admin.card title="Recent Maintenance">
                    @forelse ($recentMaintenance as $ticket)
                        <div class="flex justify-between border-b border-slate-100 py-3 text-sm last:border-0">
                            <span>{{ $ticket->device?->asset_code }} — {{ Str::limit($ticket->issue_description, 40) }}</span>
                            <x-admin.status-badge :color="$ticket->maintenance_status->color()" :label="$ticket->maintenance_status->label()" />
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No maintenance tickets.</p>
                    @endforelse
                </x-admin.card>
            @endif
        </div>
        <div class="space-y-6">
            <livewire:dashboard.status-summary :statuses="$statusSummary" :total-devices="$totalDevices" :key="'status-summary'" />
            @if ($isAdmin && count($typeDistribution) > 0)
                <x-admin.card title="Device Types">
                    @foreach ($typeDistribution as $row)
                        <div class="flex justify-between py-2 text-sm"><span>{{ $row['name'] }}</span><span class="font-medium">{{ $row['count'] }}</span></div>
                    @endforeach
                </x-admin.card>
            @endif
            @if ($isAdmin && count($departmentDistribution) > 0)
                <x-admin.card title="By Department">
                    @foreach ($departmentDistribution as $row)
                        <div class="flex justify-between py-2 text-sm"><span>{{ $row['name'] }}</span><span class="font-medium">{{ $row['count'] }}</span></div>
                    @endforeach
                </x-admin.card>
            @endif
            <livewire:dashboard.documentation-overview :key="'documentation-overview'" />
        </div>
    </div>
</div>
