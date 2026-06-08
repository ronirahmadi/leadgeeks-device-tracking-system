<div>
    <x-admin.page-header title="Reports & Exports" description="Generate asset management reports and exports." />
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-admin.card title="Warranty Report" subtitle="Expiring and expired warranties">
            <a href="{{ route('reports.warranty') }}" wire:navigate class="text-sm font-medium text-primary-600">View report →</a>
        </x-admin.card>
        <x-admin.card title="Device Export" subtitle="CSV with current filters">
            <a href="{{ route('devices.export') }}" class="text-sm font-medium text-primary-600">Download CSV →</a>
        </x-admin.card>
        @can('reports.export')
            <x-admin.card title="Assignment Export" subtitle="Filter by assigned date range">
                <form action="{{ route('reports.assignments.export') }}" method="GET" class="mt-2 space-y-2">
                    <x-text-input name="from" type="date" placeholder="From" class="w-full text-sm" />
                    <x-text-input name="to" type="date" placeholder="To" class="w-full text-sm" />
                    <x-secondary-button type="submit">Export CSV</x-secondary-button>
                </form>
            </x-admin.card>
            <x-admin.card title="Maintenance Export" subtitle="Filter by repair date range">
                <form action="{{ route('reports.maintenance.export') }}" method="GET" class="mt-2 space-y-2">
                    <x-text-input name="from" type="date" class="w-full text-sm" />
                    <x-text-input name="to" type="date" class="w-full text-sm" />
                    <x-secondary-button type="submit">Export CSV</x-secondary-button>
                </form>
            </x-admin.card>
        @endcan
    </div>
</div>
