@props([
    'href' => null,
    'active' => false,
    'danger' => false,
    'class' => ''
])

@php
    $itemClasses = collect([
        'dropdown__item',
        $active ? 'dropdown__item--active' : '',
        $danger ? 'dropdown__item--danger' : '',
        $class
    ])->filter()->join(' ');
    
    $tag = $href ? 'a' : 'button';
    $attributes = $attributes->merge(['class' => $itemClasses]);
    
    if ($href) {
        $attributes = $attributes->merge(['href' => $href]);
    } else {
        $attributes = $attributes->merge(['type' => 'button']);
    }
@endphp

<{{ $tag }} {{ $attributes }} role="menuitem">
    {{ $slot }}
</{{ $tag }}>