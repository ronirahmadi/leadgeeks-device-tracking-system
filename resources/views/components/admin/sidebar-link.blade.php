@props(['href' => '#', 'active' => false, 'nested' => false])

<a href="{{ $href }}" wire:navigate
   @class([
       'flex items-center rounded-lg px-3 py-2 text-sm font-medium transition-colors',
       'ml-2' => $nested,
       'bg-white/10 text-white' => $active,
       'text-slate-300 hover:bg-white/5 hover:text-white' => ! $active,
   ])>
    {{ $slot }}
</a>
