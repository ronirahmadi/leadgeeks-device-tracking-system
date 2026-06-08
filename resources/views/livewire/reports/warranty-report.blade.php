<div>
    <x-admin.page-header title="Warranty Report" description="Monitor warranty expiration across the asset inventory." />
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <x-admin.card title="Expiring in 30 days"><p class="text-3xl font-bold text-amber-600">{{ $summary['within_30'] }}</p></x-admin.card>
        <x-admin.card title="Expiring in 60 days"><p class="text-3xl font-bold text-orange-600">{{ $summary['within_60'] }}</p></x-admin.card>
        <x-admin.card title="Expired"><p class="text-3xl font-bold text-red-600">{{ $summary['expired'] }}</p></x-admin.card>
    </div>
    <x-admin.card title="Expiring within 30 days">
        <x-admin.table>
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Asset</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Type</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Warranty Expiry</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($expiring30 as $device)
                    <tr><td class="px-4 py-3"><a href="{{ route('devices.show', $device) }}" wire:navigate class="text-primary-600">{{ $device->display_label }}</a></td>
                    <td class="px-4 py-3">{{ $device->deviceType?->name }}</td>
                    <td class="px-4 py-3">{{ $device->warranty_expiry?->format('M d, Y') }}</td></tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">No devices expiring in 30 days.</td></tr>
                @endforelse
            </tbody>
        </x-admin.table>
    </x-admin.card>
</div>
