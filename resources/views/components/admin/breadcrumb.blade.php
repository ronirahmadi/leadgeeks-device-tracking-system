@props(['items' => []])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => '']) }}>
    <ol class="flex flex-wrap items-center gap-1 text-sm text-slate-500">
        <li><a href="{{ route('dashboard') }}" wire:navigate class="hover:text-primary-600">Home</a></li>
        @foreach ($items as $item)
            <li class="flex items-center gap-1">
                <span class="text-slate-300">/</span>
                @if (! empty($item['url']) && ! ($loop->last && ! isset($item['force_link'])))
                    <a href="{{ $item['url'] }}" wire:navigate class="hover:text-primary-600">{{ $item['label'] }}</a>
                @else
                    <span class="font-medium text-slate-800">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
