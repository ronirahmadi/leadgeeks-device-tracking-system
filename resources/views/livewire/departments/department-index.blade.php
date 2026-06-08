<div>
    <x-admin.page-header title="Departments" description="Organizational units and department managers.">
        <x-slot name="actions">
            @can('departments.manage')
                <a href="{{ route('departments.create') }}" wire:navigate><x-primary-button type="button">Add Department</x-primary-button></a>
            @endcan
        </x-slot>
    </x-admin.page-header>

    <x-admin.card class="mb-6">
        <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search departments..." class="w-full max-w-md" />
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Name</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Manager</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Employees</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($departments as $department)
                <tr wire:key="dept-{{ $department->id }}" class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $department->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $department->manager?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $department->employees_count }}</td>
                    <td class="px-4 py-3">
                        <x-admin.status-badge :color="$department->is_active ? 'success' : 'neutral'" :label="$department->is_active ? 'Active' : 'Inactive'" />
                    </td>
                    <td class="px-4 py-3 text-right">
                        @can('departments.manage')
                            <a href="{{ route('departments.edit', $department) }}" wire:navigate class="text-sm font-medium text-primary-600">Edit</a>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-0"><x-admin.empty-state title="No departments found" description="Create departments to organize employees." /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>

    <div class="mt-4">{{ $departments->links() }}</div>
</div>
