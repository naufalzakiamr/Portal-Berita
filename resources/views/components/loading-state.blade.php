@props([
    'type' => 'spinner', // spinner, skeleton, pulse
    'text' => 'Loading...',
    'size' => 'md', // sm, md, lg
    'class' => ''
])

@php
    $loadingClasses = collect([
        'loading-state',
        "loading-state--{$size}",
        'animate-fadeIn',
        $class
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $loadingClasses]) }} role="status" aria-live="polite">
    @if($type === 'spinner')
        <div class="loading-state__spinner">
            <div class="loading-spinner loading-spinner--{{ $size }}"></div>
        </div>
    @elseif($type === 'pulse')
        <div class="loading-pulse">
            <div class="w-full h-4 bg-gray-200 rounded animate-pulse"></div>
        </div>
    @elseif($type === 'skeleton')
        <div class="space-y-4">
            <div class="skeleton skeleton--title"></div>
            <div class="skeleton skeleton--text"></div>
            <div class="skeleton skeleton--text" style="width: 75%;"></div>
            <div class="skeleton skeleton--image"></div>
        </div>
    @endif
    
    @if($text && $type !== 'skeleton')
        <div class="loading-state__text animate-fadeInUp animate-delay-200">
            {{ $text }}
        </div>
    @endif
    
    <span class="sr-only">{{ $text }}</span>
</div>