<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class OptimizeAssets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'optimize:assets {--production : Build for production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize assets for better performance including CSS, JS, and images';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting asset optimization...');

        // Build assets with Vite
        $this->buildAssets();

        // Generate critical CSS
        $this->generateCriticalCSS();

        // Optimize images
        $this->optimizeImages();

        // Generate service worker
        $this->generateServiceWorker();

        // Clear and warm up caches
        $this->optimizeCaches();

        $this->info('✅ Asset optimization completed!');
        
        return 0;
    }

    protected function buildAssets()
    {
        $this->info('📦 Building assets with Vite...');
        
        $command = $this->option('production') ? 'npm run build' : 'npm run dev';
        
        $result = Process::run($command);
        
        if ($result->successful()) {
            $this->info('✅ Assets built successfully');
        } else {
            $this->error('❌ Asset build failed: ' . $result->errorOutput());
        }
    }

    protected function generateCriticalCSS()
    {
        $this->info('🎨 Generating critical CSS...');
        
        $criticalCssPath = resource_path('css/critical.css');
        $appCssPath = resource_path('css/app.css');
        
        if (File::exists($criticalCssPath)) {
            $this->info('✅ Critical CSS already exists');
        } else {
            $this->warn('⚠️  Critical CSS file not found, please ensure it exists at: ' . $criticalCssPath);
        }
    }

    protected function optimizeImages()
    {
        $this->info('🖼️  Optimizing images...');
        
        // Run the existing image optimization command
        $this->call('images:optimize');
        $this->call('images:generate-responsive');
        
        $this->info('✅ Images optimized');
    }

    protected function generateServiceWorker()
    {
        $this->info('⚙️  Generating service worker...');
        
        $serviceWorkerContent = $this->getServiceWorkerContent();
        $publicPath = public_path('sw.js');
        
        File::put($publicPath, $serviceWorkerContent);
        
        $this->info('✅ Service worker generated at: ' . $publicPath);
    }

    protected function getServiceWorkerContent()
    {
        return <<<'JS'
const CACHE_NAME = 'portal-berita-v1';
const STATIC_CACHE = 'portal-berita-static-v1';
const DYNAMIC_CACHE = 'portal-berita-dynamic-v1';

// Static assets to cache
const STATIC_ASSETS = [
    '/',
    '/build/assets/app.css',
    '/build/assets/app.js',
    '/favicon.ico'
];

// Install event
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => cache.addAll(STATIC_ASSETS))
            .then(() => self.skipWaiting())
    );
});

// Activate event
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== STATIC_CACHE && cacheName !== DYNAMIC_CACHE) {
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch event
self.addEventListener('fetch', (event) => {
    const { request } = event;
    
    if (request.method !== 'GET') return;
    
    const url = new URL(request.url);
    
    if (url.origin !== location.origin) return;
    
    // Handle different request types
    if (STATIC_ASSETS.some(asset => url.pathname.includes(asset))) {
        event.respondWith(cacheFirst(request, STATIC_CACHE));
    } else if (url.pathname.startsWith('/api/')) {
        event.respondWith(networkFirst(request, DYNAMIC_CACHE));
    } else {
        event.respondWith(networkFirst(request, DYNAMIC_CACHE));
    }
});

// Cache strategies
async function cacheFirst(request, cacheName) {
    try {
        const cache = await caches.open(cacheName);
        const cachedResponse = await cache.match(request);
        
        if (cachedResponse) {
            return cachedResponse;
        }
        
        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        return new Response('Offline', { status: 503 });
    }
}

async function networkFirst(request, cacheName) {
    try {
        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        const cache = await caches.open(cacheName);
        const cachedResponse = await cache.match(request);
        return cachedResponse || new Response('Offline', { status: 503 });
    }
}
JS;
    }

    protected function optimizeCaches()
    {
        $this->info('🗄️  Optimizing caches...');
        
        // Clear Laravel caches
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('route:clear');
        $this->call('view:clear');
        
        if ($this->option('production')) {
            // Cache for production
            $this->call('config:cache');
            $this->call('route:cache');
            $this->call('view:cache');
        }
        
        $this->info('✅ Caches optimized');
    }
}
