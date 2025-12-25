@props([
    'variant' => 'default', // default, elevated, flat
    'class' => ''
])

@php
    $cardClasses = collect([
        'card',
        $variant === 'elevated' ? 'card--elevated' : '',
        $variant === 'flat' ? 'card--flat' : '',
        $class
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $cardClasses]) }}>
    {{ $slot }}
</div>