<div>
    <x-admin.page-header title="Roles & Permissions" description="Manage access control across the asset management platform." />
    <div class="space-y-4">
        @foreach ($roles as $role)
            <x-admin.card :title="ucwords(str_replace('-', ' ', $role->name))" :subtitle="$role->permissions->count() . ' permissions'">
                <div class="flex flex-wrap gap-2">
                    @foreach ($role->permissions->take(12) as $permission)
                        <x-admin.status-badge color="neutral" :label="$permission->name" />
                    @endforeach
                    @if ($role->permissions->count() > 12)
                        <span class="text-xs text-slate-500">+{{ $role->permissions->count() - 12 }} more</span>
                    @endif
                </div>
            </x-admin.card>
        @endforeach
    </div>
</div>
