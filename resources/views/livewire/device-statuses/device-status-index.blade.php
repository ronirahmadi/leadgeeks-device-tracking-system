<div>
    <x-admin.page-header title="Device Statuses" description="Lifecycle statuses for asset inventory." />
    <x-admin.table>
        <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Slug</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Preview</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($statuses as $status)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $status->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $status->slug }}</td>
                    <td class="px-4 py-3"><livewire:components.status-badge :name="$status->name" :color="$status->color ?? 'gray'" wire:key="st-{{ $status->id }}" /></td>
                </tr>
            @endforeach
        </tbody>
    </x-admin.table>
</div>
