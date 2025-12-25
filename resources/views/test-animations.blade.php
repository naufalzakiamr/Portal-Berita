@extends('layouts.app')

@section('title', 'Animation Test Page')

@section('content')
<div class="container-enhanced py-8">
    <h1 class="text-4xl font-bold mb-8 animate-fadeInUp">Animation Test Page</h1>
    
    <!-- Button Tests -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 animate-fadeInUp animate-delay-100">Button Animations</h2>
        <div class="flex flex-wrap gap-4 stagger-animation">
            <x-button variant="primary" class="btn--ripple">Primary Button</x-button>
            <x-button variant="secondary">Secondary Button</x-button>
            <x-button variant="outline">Outline Button</x-button>
            <x-button variant="ghost">Ghost Button</x-button>
        </div>
    </section>
    
    <!-- Card Tests -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 animate-fadeInUp animate-delay-200">Card Animations</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger-animation">
            @for($i = 1; $i <= 6; $i++)
                <div class="article-card hover-lift gpu-accelerated">
                    <div class="article-card__image">
                        <div class="w-full h-48 bg-gradient-to-br from-blue-200 to-purple-200 flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">Card {{ $i }}</span>
                        </div>
                    </div>
                    <div class="article-card__content p-6">
                        <div class="article-card__meta mb-4">
                            <x-badge variant="primary">Technology</x-badge>
                            <span class="text-sm text-gray-500">Dec {{ $i }}, 2024</span>
                        </div>
                        <h3 class="article-card__title mb-3">
                            <a href="#" class="hover:text-blue-600 transition-colors">
                                Sample Article Title {{ $i }}
                            </a>
                        </h3>
                        <p class="article-card__excerpt mb-4">
                            This is a sample excerpt for testing card animations and hover effects.
                        </p>
                        <div class="article-card__footer">
                            <div class="flex items-center">
                                <x-avatar size="sm">A</x-avatar>
                                <span class="ml-2 text-sm text-gray-600">Author Name</span>
                            </div>
                            <span class="text-sm text-gray-500">{{ rand(100, 999) }} views</span>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </section>
    
    <!-- Loading States -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 animate-fadeInUp animate-delay-300">Loading States</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Spinner Loading</h3>
                <x-loading-state type="spinner" text="Loading content..." />
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Skeleton Loading</h3>
                <x-loading-state type="skeleton" />
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Pulse Loading</h3>
                <x-loading-state type="pulse" text="Processing..." />
            </div>
        </div>
    </section>
    
    <!-- Badge Tests -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 animate-fadeInUp animate-delay-400">Badge Animations</h2>
        <div class="flex flex-wrap gap-3 stagger-animation">
            <x-badge variant="primary">Primary</x-badge>
            <x-badge variant="secondary">Secondary</x-badge>
            <x-badge variant="success">Success</x-badge>
            <x-badge variant="warning">Warning</x-badge>
            <x-badge variant="error">Error</x-badge>
            <x-badge variant="neutral">Neutral</x-badge>
            <x-badge variant="category">Category</x-badge>
            <x-badge variant="featured">Featured</x-badge>
        </div>
    </section>
    
    <!-- Hover Effects -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6 animate-fadeInUp animate-delay-500">Hover Effects</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-lg shadow hover-scale cursor-pointer">
                <h3 class="font-semibold mb-2">Hover Scale</h3>
                <p class="text-sm text-gray-600">Scales on hover</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow hover-lift cursor-pointer">
                <h3 class="font-semibold mb-2">Hover Lift</h3>
                <p class="text-sm text-gray-600">Lifts on hover</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow hover-glow cursor-pointer">
                <h3 class="font-semibold mb-2">Hover Glow</h3>
                <p class="text-sm text-gray-600">Glows on hover</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow cursor-pointer" style="transition: all 0.3s ease;">
                <h3 class="font-semibold mb-2">Custom Hover</h3>
                <p class="text-sm text-gray-600">Custom animation</p>
            </div>
        </div>
    </section>
    
    <!-- Animation Controls -->
    <section class="mb-12">
        <h2 class="text-2xl font-semibold mb-6">Animation Controls</h2>
        <div class="flex flex-wrap gap-4">
            <button onclick="testRipple(this)" class="btn btn--primary btn--ripple">Test Ripple</button>
            <button onclick="testToast()" class="btn btn--secondary">Show Toast</button>
            <button onclick="testProgress()" class="btn btn--outline">Test Progress</button>
            <button onclick="testShake()" class="btn btn--ghost">Test Shake</button>
        </div>
    </section>
</div>

<script>
function testRipple(button) {
    // Ripple effect is handled automatically by the animation manager
    console.log('Ripple effect triggered');
}

function testToast() {
    if (window.animationManager) {
        window.animationManager.showToast('This is a test toast message!', 'success');
    }
}

function testProgress() {
    const button = event.target;
    let progress = 0;
    const interval = setInterval(() => {
        progress += 10;
        if (window.animationManager) {
            window.animationManager.showProgress(button, progress);
        }
        if (progress >= 100) {
            clearInterval(interval);
        }
    }, 200);
}

function testShake() {
    const button = event.target;
    button.classList.add('animate-shake');
    setTimeout(() => {
        button.classList.remove('animate-shake');
    }, 820);
}
</script>
@endsection