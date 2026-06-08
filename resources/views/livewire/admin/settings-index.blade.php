<div>
    <x-admin.page-header title="System Settings" description="Application configuration and preferences." />
    <x-admin.card title="Cache & Performance">
        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div><dt class="text-slate-500">Dashboard cache TTL</dt><dd class="font-medium">{{ config('dashboard.cache_ttl') }} seconds</dd></div>
            <div><dt class="text-slate-500">Lookup cache TTL</dt><dd class="font-medium">{{ config('dashboard.lookup_cache_ttl') }} seconds</dd></div>
        </dl>
    </x-admin.card>
</div>
