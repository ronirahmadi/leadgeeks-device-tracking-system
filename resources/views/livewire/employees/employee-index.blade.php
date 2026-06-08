<div>
    <x-admin.page-header title="Employees" description="Manage employee profiles and asset assignments.">
        @can('employees.manage')
            <x-slot name="actions">
                <a href="{{ route('employees.create') }}" wire:navigate><x-primary-button type="button">Add Employee</x-primary-button></a>
            </x-slot>
        @endcan
    </x-admin.page-header>

    <x-admin.card class="mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-text-input wire:model.live.debounce.300ms="search" type="search" placeholder="Search employees..." class="w-full" />
            <select wire:model.live="departmentId" class="rounded-lg border-slate-200 text-sm">
                <option value="">All departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
    </x-admin.card>

    <x-admin.table>
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Employee</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Department</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Position</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Devices</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($employees as $employee)
                <tr wire:key="emp-{{ $employee->id }}" class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-900">{{ $employee->name }}</p>
                        <p class="text-xs text-slate-500">{{ $employee->employee_id }} · {{ $employee->email }}</p>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $employee->departmentRelation?->name ?? $employee->department ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $employee->position ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $employee->assigned_devices_count }}</td>
                    <td class="px-4 py-3">
                        <x-admin.status-badge :color="$employee->employment_status?->color() ?? 'neutral'" :label="$employee->employment_status?->label() ?? 'Active'" />
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('employees.show', $employee) }}" wire:navigate class="text-sm font-medium text-primary-600 hover:text-primary-700">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-0"><x-admin.empty-state title="No employees found" /></td></tr>
            @endforelse
        </tbody>
    </x-admin.table>
    <div class="mt-4">{{ $employees->links() }}</div>
</div>
