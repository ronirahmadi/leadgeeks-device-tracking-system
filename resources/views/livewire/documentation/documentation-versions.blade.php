<div>
    <x-admin.page-header title="Version History" :description="$documentation->title" />

    <x-admin.card title="Versions" class="mb-6">
        <x-admin.table>
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Version</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Created</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Author</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($documentation->versions as $version)
                    <tr wire:key="ver-{{ $version->id }}">
                        <td class="px-4 py-3 font-medium">v{{ $version->version }}</td>
                        <td class="px-4 py-3 text-sm">{{ $version->created_at?->format('M d, Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm">{{ $version->creator?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-sm space-x-2">
                            <button type="button" wire:click="$set('compareVersionA', {{ $version->id }})" class="text-primary-600">Compare A</button>
                            <button type="button" wire:click="$set('compareVersionB', {{ $version->id }})" class="text-primary-600">Compare B</button>
                            <button type="button" wire:click="restore({{ $version->id }})" wire:confirm="Restore this version?" class="text-green-600">Restore</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-admin.table>
    </x-admin.card>

    @if ($versionA || $versionB)
        <div class="grid gap-6 lg:grid-cols-2">
            <x-admin.card :title="'Version '.($versionA?->version ?? '—')">
                <article class="prose-docs max-h-96 overflow-y-auto text-sm">{!! $versionA?->content ?? '<p class="text-slate-500">Select version A</p>' !!}</article>
            </x-admin.card>
            <x-admin.card :title="'Version '.($versionB?->version ?? '—')">
                <article class="prose-docs max-h-96 overflow-y-auto text-sm">{!! $versionB?->content ?? '<p class="text-slate-500">Select version B</p>' !!}</article>
            </x-admin.card>
        </div>
    @endif
</div>
