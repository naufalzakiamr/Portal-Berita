@props([
    'src' => '',
    'alt' => '',
    'class' => '',
    'aspectRatio' => '16-9',
    'sizes' => '100vw',
    'lazy' => true,
    'skeleton' => true,
    'quality' => 85,
    'widths' => [320, 640, 768, 1024, 1280, 1920]
])

@php
    // Generate different sized image URLs
    $extension = pathinfo($src, PATHINFO_EXTENSION);
    $basePath = str_replace('.' . $extension, '', $src);
    
    // Generate srcset for different formats
    $webpSrcset = collect($widths)->map(function($width) use ($basePath) {
        return "{$basePath}-{$width}w.webp {$width}w";
    })->join(', ');
    
    $fallbackSrcset = collect($widths)->map(function($width) use ($basePath, $extension) {
        return "{$basePath}-{$width}w.{$extension} {$width}w";
    })->join(', ');
    
    // CSS classes
    $imageClasses = collect([
        'responsive-image__img',
        'image-cover',
        $lazy ? 'lazy' : '',
        $class
    ])->filter()->join(' ');
    
    $containerClasses = collect([
        'responsive-image',
        "image-aspect-{$aspectRatio}"
    ])->join(' ');
@endphp

<div class="{{ $containerClasses }}">
    @if($skeleton && $lazy)
        <div class="image-skeleton" style="display: block;"></div>
    @endif
    
    <picture>
        {{-- AVIF format (future-proofing) --}}
        <source 
            data-srcset="{{ str_replace('.webp', '.avif', $webpSrcset) }}" 
            sizes="{{ $sizes }}" 
            type="image/avif"
        >
        
        {{-- WebP format --}}
        <source 
            data-srcset="{{ $webpSrcset }}" 
            sizes="{{ $sizes }}" 
            type="image/webp"
        >
        
        {{-- Fallback format --}}
        <source 
            data-srcset="{{ $fallbackSrcset }}" 
            sizes="{{ $sizes }}"
        >
        
        {{-- Main image element --}}
        <img 
            @if($lazy)
                data-src="{{ $src }}"
                data-srcset="{{ $fallbackSrcset }}"
                loading="lazy"
            @else
                src="{{ $src }}"
                srcset="{{ $fallbackSrcset }}"
            @endif
            alt="{{ $alt }}"
            class="{{ $imageClasses }}"
            sizes="{{ $sizes }}"
            @if($lazy)
                style="opacity: 0;"
            @endif
        >
    </picture>
</div>