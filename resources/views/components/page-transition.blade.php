@props([
    'type' => 'fade', // fade, slide, scale
    'duration' => 'normal', // fast, normal, slow
    'class' => ''
])

@php
    $transitionClasses = collect([
        'page-transition',
        "page-transition--{$type}",
        "animate-duration-{$duration}",
        'animate-fadeInUp',
        $class
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $transitionClasses]) }}>
    {{ $slot }}
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to child elements
    const container = document.querySelector('.page-transition');
    if (container) {
        const children = container.querySelectorAll('.article-card, .card, .btn, .badge');
        children.forEach((child, index) => {
            child.style.animationDelay = `${index * 50}ms`;
            child.classList.add('animate-fadeInUp');
        });
    }
});
</script>
@endpush