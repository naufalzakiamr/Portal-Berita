@extends('layouts.app')

@section('title', 'Dark Mode Test')

@section('content')
<div class="container-enhanced py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-8 text-center">Dark Mode Test Page</h1>
        
        <!-- Color Palette Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Color Palette Test</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Primary Colors -->
                <div class="card p-6">
                    <h3 class="text-lg font-semibold mb-4">Primary Colors</h3>
                    <div class="space-y-2">
                        <div class="bg-primary-500 text-white p-3 rounded">Primary 500</div>
                        <div class="bg-primary-600 text-white p-3 rounded">Primary 600</div>
                        <div class="bg-primary-700 text-white p-3 rounded">Primary 700</div>
                    </div>
                </div>
                
                <!-- Secondary Colors -->
                <div class="card p-6">
                    <h3 class="text-lg font-semibold mb-4">Secondary Colors</h3>
                    <div class="space-y-2">
                        <div class="bg-secondary-500 text-white p-3 rounded">Secondary 500</div>
                        <div class="bg-secondary-600 text-white p-3 rounded">Secondary 600</div>
                        <div class="bg-secondary-700 text-white p-3 rounded">Secondary 700</div>
                    </div>
                </div>
                
                <!-- Neutral Colors -->
                <div class="card p-6">
                    <h3 class="text-lg font-semibold mb-4">Neutral Colors</h3>
                    <div class="space-y-2">
                        <div class="bg-gray-100 dark:bg-gray-800 p-3 rounded">Background</div>
                        <div class="bg-gray-200 dark:bg-gray-700 p-3 rounded">Secondary</div>
                        <div class="bg-gray-300 dark:bg-gray-600 p-3 rounded">Tertiary</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Typography Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Typography Test</h2>
            <div class="card p-6">
                <h1 class="text-4xl font-bold mb-4">Heading 1 - Large Title</h1>
                <h2 class="text-3xl font-bold mb-4">Heading 2 - Section Title</h2>
                <h3 class="text-2xl font-bold mb-4">Heading 3 - Subsection</h3>
                <h4 class="text-xl font-semibold mb-4">Heading 4 - Minor Heading</h4>
                <p class="text-lg mb-4 text-gray-700 dark:text-gray-300">
                    This is a large paragraph with secondary text color. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                </p>
                <p class="text-base mb-4">
                    This is a regular paragraph with primary text color. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    This is small text with tertiary color, often used for metadata or captions.
                </p>
            </div>
        </section>
        
        <!-- Component Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Component Test</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Buttons -->
                <div class="card p-6">
                    <h3 class="text-lg font-semibold mb-4">Buttons</h3>
                    <div class="space-y-3">
                        <button class="btn btn-primary w-full">Primary Button</button>
                        <button class="btn btn-secondary w-full">Secondary Button</button>
                        <button class="btn btn-outline w-full">Outline Button</button>
                    </div>
                </div>
                
                <!-- Form Elements -->
                <div class="card p-6">
                    <h3 class="text-lg font-semibold mb-4">Form Elements</h3>
                    <div class="space-y-3">
                        <input type="text" class="form-input" placeholder="Text input">
                        <textarea class="form-input" rows="3" placeholder="Textarea"></textarea>
                        <select class="form-input">
                            <option>Select option</option>
                            <option>Option 1</option>
                            <option>Option 2</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Badge Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Badge Test</h2>
            <div class="card p-6">
                <div class="flex flex-wrap gap-3">
                    <span class="badge">Default Badge</span>
                    <span class="badge badge-primary">Primary Badge</span>
                    <span class="badge badge-secondary">Secondary Badge</span>
                </div>
            </div>
        </section>
        
        <!-- Article Card Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Article Card Test</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <article class="card overflow-hidden">
                    <div class="aspect-video bg-gradient-to-br from-blue-500 to-purple-600"></div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="badge badge-primary">Technology</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">2 hours ago</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Sample Article Title</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            This is a sample article excerpt that demonstrates how text appears in dark mode.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500 dark:text-gray-400">By John Doe</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">5 min read</span>
                        </div>
                    </div>
                </article>
                
                <article class="card overflow-hidden">
                    <div class="aspect-video bg-gradient-to-br from-orange-500 to-red-600"></div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="badge badge-secondary">Sports</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">4 hours ago</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Another Sample Article</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Another example of how content looks in both light and dark themes.
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500 dark:text-gray-400">By Jane Smith</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">3 min read</span>
                        </div>
                    </div>
                </article>
            </div>
        </section>
        
        <!-- Theme Toggle Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Theme Toggle Test</h2>
            <div class="card p-6 text-center">
                <p class="mb-4">Click the theme toggle button to test dark mode switching:</p>
                <x-theme-toggle />
                <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                    The toggle should work smoothly and persist your preference.
                </p>
            </div>
        </section>
        
        <!-- Accessibility Test -->
        <section class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Accessibility Test</h2>
            <div class="card p-6">
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold mb-2">Focus Indicators</h3>
                        <div class="space-x-3">
                            <button class="btn btn-primary">Focusable Button</button>
                            <a href="#" class="text-blue-600 dark:text-blue-400 underline">Focusable Link</a>
                            <input type="text" class="form-input inline-block w-48" placeholder="Focusable Input">
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="font-semibold mb-2">Color Contrast</h3>
                        <p class="text-gray-900 dark:text-gray-100">Primary text should have high contrast</p>
                        <p class="text-gray-700 dark:text-gray-300">Secondary text should be readable</p>
                        <p class="text-gray-500 dark:text-gray-400">Tertiary text should meet minimum contrast</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
// Test script to verify dark mode functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dark Mode Test Page Loaded');
    console.log('Current theme:', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    
    // Listen for theme changes
    document.addEventListener('themechange', function(e) {
        console.log('Theme changed to:', e.detail.theme);
    });
});
</script>
@endsection