@props([
    'type' => 'text', // text, title, image, circle
    'width' => null,
    'height' => null,
    'class' => ''
])

@php
    $skeletonClasses = collect([
        'skeleton',
        "skeleton--{$type}",
        $class
    ])->filter()->join(' ');
    
    $style = collect([
        $width ? "width: {$width}" : '',
        $height ? "height: {$height}" : ''
    ])->filter()->join('; ');
@endphp

<div 
    {{ $attributes->merge(['class' => $skeletonClasses]) }}
    @if($style) style="{{ $style }}" @endif
    role="status" 
    aria-label="Loading content"
>
    <span class="sr-only">Loading...</span>
</div>