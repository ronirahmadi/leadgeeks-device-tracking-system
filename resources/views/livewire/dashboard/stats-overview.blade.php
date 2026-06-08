<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Total Devices', $stats['total'] ?? 0, 'indigo', route('devices.index')],
        ['Assigned', $stats['assigned'] ?? 0, 'blue', route('devices.index', ['assigned' => 'yes'])],
        ['Unassigned', $stats['unassigned'] ?? 0, 'gray', route('devices.index', ['assigned' => 'no'])],
        ['In Repair', $stats['in_repair'] ?? 0, 'amber', route('maintenance.index')],
        ['Retired', $stats['retired'] ?? 0, 'gray', route('devices.index')],
        ['Maintenance Active', $stats['maintenance_in_progress'] ?? 0, 'amber', route('maintenance.index')],
        ['Warranty Expiring', $stats['warranty_expiring'] ?? 0, 'amber', route('reports.warranty')],
        ['Warranty Expired', $stats['warranty_expired'] ?? 0, 'red', route('reports.warranty')],
    ] as [$label, $value, $accent, $href])
        <livewire:dashboard.stat-widget :label="$label" :value="$value" :accent="$accent" :href="$href" :key="'stat-'.str_replace(' ', '-', strtolower($label))" />
    @endforeach
</div>
