@props([
    'src' => '',
    'alt' => '',
    'class' => '',
    'type' => 'card', // card, hero, thumbnail, featured
    'lazy' => true
])

@php
    // Define aspect ratios and sizes for different image types
    $imageConfig = [
        'card' => [
            'aspectRatio' => '16-9',
            'sizes' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw',
            'widths' => [320, 640, 768, 1024]
        ],
        'hero' => [
            'aspectRatio' => '16-9',
            'sizes' => '100vw',
            'widths' => [640, 768, 1024, 1280, 1920]
        ],
        'thumbnail' => [
            'aspectRatio' => '4-3',
            'sizes' => '150px',
            'widths' => [150, 300]
        ],
        'featured' => [
            'aspectRatio' => '3-2',
            'sizes' => '(max-width: 768px) 100vw, 75vw',
            'widths' => [640, 768, 1024, 1280]
        ]
    ];
    
    $config = $imageConfig[$type] ?? $imageConfig['card'];
    
    // Generate image URLs for different sizes
    $extension = pathinfo($src, PATHINFO_EXTENSION);
    $basePath = str_replace('.' . $extension, '', $src);
    
    // Generate srcsets
    $webpSrcset = collect($config['widths'])->map(function($width) use ($basePath) {
        return "{$basePath}-{$width}w.webp {$width}w";
    })->join(', ');
    
    $fallbackSrcset = collect($config['widths'])->map(function($width) use ($basePath, $extension) {
        return "{$basePath}-{$width}w.{$extension} {$width}w";
    })->join(', ');
    
    // CSS classes based on type
    $typeClasses = [
        'card' => 'article-card__image',
        'hero' => 'hero-image',
        'thumbnail' => 'thumbnail-image',
        'featured' => 'featured-image'
    ];
    
    $containerClass = $typeClasses[$type] ?? $typeClasses['card'];
    
    $imageClasses = collect([
        $containerClass . '__img',
        'image-cover',
        $lazy ? 'lazy' : '',
        $class
    ])->filter()->join(' ');
@endphp

<div class="{{ $containerClass }} image-aspect-{{ $config['aspectRatio'] }}">
    @if($lazy)
        <div class="image-skeleton"></div>
    @endif
    
    <picture>
        {{-- WebP format --}}
        <source 
            @if($lazy)
                data-srcset="{{ $webpSrcset }}"
            @else
                srcset="{{ $webpSrcset }}"
            @endif
            sizes="{{ $config['sizes'] }}" 
            type="image/webp"
        >
        
        {{-- Fallback format --}}
        <img 
            @if($lazy)
                data-src="{{ $src }}"
                data-srcset="{{ $fallbackSrcset }}"
                loading="lazy"
            @else
                src="{{ $src }}"
                srcset="{{ $fallbackSrcset }}"
            @endif
            alt="{{ $alt ?: 'Article image' }}"
            class="{{ $imageClasses }}"
            sizes="{{ $config['sizes'] }}"
            @if(empty($alt))
                role="presentation"
            @endif
        >
    </picture>
</div>