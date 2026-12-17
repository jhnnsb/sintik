@props(['active'])

@php
$classes = ($active ?? false)
        ? 'inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium '
        .'bg-white/25 text-white ring-1 ring-white/40'
        : 'inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium '
        .'text-white/85 hover:bg-white/15 hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
