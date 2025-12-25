@props([
    'variant' => 'neutral', // primary, secondary, success, warning, error, neutral, category, featured
    'size' => 'md', // sm, md, lg
    'class' => ''
])

@php
    $badgeClasses = collect([
        'badge',
        "badge--{$variant}",
        $size !== 'md' ? "badge--{$size}" : '',
        'hover-scale',
        'gpu-accelerated',
        $class
    ])->filter()->join(' ');
@endphp

<span {{ $attributes->merge(['class' => $badgeClasses]) }}>
    @isset($icon)
        {{ $icon }}
    @endisset
    {{ $slot }}
</span>