@props([
    'variant' => 'primary', // primary, secondary, outline, ghost, danger, success
    'size' => 'md', // xs, sm, md, lg, xl
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'loading' => false,
    'icon' => null,
    'iconOnly' => false,
    'class' => ''
])

@php
    $buttonClasses = collect([
        'btn',
        "btn--{$variant}",
        "btn--{$size}",
        $iconOnly ? 'btn--icon-only' : '',
        'btn--ripple',
        'gpu-accelerated',
        $class
    ])->filter()->join(' ');
    
    $tag = $href ? 'a' : 'button';
    $attributes = $attributes->merge([
        'class' => $buttonClasses,
        'disabled' => $disabled && !$href ? true : false,
    ]);
    
    if ($href) {
        $attributes = $attributes->merge(['href' => $href]);
    } else {
        $attributes = $attributes->merge(['type' => $type]);
    }
@endphp

<{{ $tag }} {{ $attributes }}>
    @if($loading)
        <div class="loading-spinner loading-spinner--sm"></div>
    @elseif($icon)
        <svg class="btn__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            {!! $icon !!}
        </svg>
    @endif
    
    @unless($iconOnly || $loading)
        {{ $slot }}
    @endunless
</{{ $tag }}>