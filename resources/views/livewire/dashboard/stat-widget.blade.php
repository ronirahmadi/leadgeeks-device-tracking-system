@php
    $accents = [
        'indigo' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'ring' => 'ring-indigo-100'],
        'blue' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'ring' => 'ring-blue-100'],
        'slate' => ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'ring' => 'ring-slate-100'],
        'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'ring' => 'ring-amber-100'],
        'gray' => ['bg' => 'bg-gray-50', 'text' => 'text-gray-600', 'ring' => 'ring-gray-100'],
    ];
    $style = $accents[$accent] ?? $accents['indigo'];
@endphp

<div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm ring-1 {{ $style['ring'] }}">
    @if ($href)
        <a href="{{ $href }}" wire:navigate class="block group">
    @endif

    <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-semibold tracking-tight text-gray-900 {{ $href ? 'group-hover:text-indigo-600 transition-colors' : '' }}">
        {{ number_format($value) }}
    </p>

    @if ($href)
        </a>
    @endif
</div>
