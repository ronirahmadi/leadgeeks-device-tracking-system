<div>
    <x-admin.page-header
        title="Profile"
        :description="$user->email"
    />

    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            @if ($user->profile_photo)
                <img src="{{ asset('storage/'.$user->profile_photo) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover ring-2 ring-slate-200" />
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-primary-100 text-xl font-semibold text-primary-700">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif
            <div>
                <p class="text-lg font-semibold text-slate-900">{{ $user->display_name }}</p>
                <p class="text-sm text-slate-500">{{ $user->role?->label() }} · {{ $user->departmentRelation?->name ?? $user->department ?? '—' }}</p>
            </div>
        </div>

        <x-admin.card title="Profile Information" subtitle="Update your name and email address.">
            <livewire:profile.update-profile-information-form />
        </x-admin.card>

        <x-admin.card title="Update Password" subtitle="Use a strong, unique password for your account.">
            <livewire:profile.update-password-form />
        </x-admin.card>

        <x-admin.card title="Delete Account" subtitle="Permanently remove your account and associated data.">
            <livewire:profile.delete-user-form />
        </x-admin.card>
    </div>
</div>
