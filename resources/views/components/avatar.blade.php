@props([
    'src' => null,
    'alt' => '',
    'size' => 'md', // sm, md, lg
    'class' => ''
])

@php
    $avatarClasses = collect([
        'avatar',
        "avatar--{$size}",
        $class
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $avatarClasses]) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $alt }}" />
    @else
        {{ $slot }}
    @endif
</div>