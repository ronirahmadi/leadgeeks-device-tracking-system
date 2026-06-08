<div>
    <x-admin.page-header title="Device Types" description="Asset categories and classifications." />
    <x-admin.table>
        <thead class="bg-slate-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Slug</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($types as $type)
                <tr><td class="px-4 py-3 font-medium">{{ $type->name }}</td><td class="px-4 py-3 text-slate-500">{{ $type->slug }}</td></tr>
            @endforeach
        </tbody>
    </x-admin.table>
</div>
