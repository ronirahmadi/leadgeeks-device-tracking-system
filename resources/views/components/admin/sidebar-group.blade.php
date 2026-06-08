@props(['label', 'active' => false])

<div x-data="{ open: {{ $active ? 'true' : 'false' }} }" class="pt-2">
    <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-200">
        <span>{{ $label }}</span>
        <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div x-show="open" x-transition class="mt-1 space-y-0.5">
        {{ $slot }}
    </div>
</div>
