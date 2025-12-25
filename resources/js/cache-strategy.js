/**
 * Efficient Caching Strategies
 * Implements browser caching, service worker, and resource optimization
 */

class CacheStrategy {
    constructor() {
        this.cacheName = 'portal-berita-v1';
        this.staticCacheName = 'portal-berita-static-v1';
        this.dynamicCacheName = 'portal-berita-dynamic-v1';
        this.maxDynamicCacheSize = 50;
        this.init();
    }

    init() {
        this.setupServiceWorker();
        this.setupResourceHints();
        this.setupLocalStorage();
        this.setupSessionStorage();
    }

    setupServiceWorker() {
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                this.registerServiceWorker();
            });
        }
    }

    async registerServiceWorker() {
        try {
            // Create service worker content dynamically
            const swContent = this.generateServiceWorkerContent();
            const blob = new Blob([swContent], { type: 'application/javascript' });
            const swUrl = URL.createObjectURL(blob);
            
            const registration = await navigator.serviceWorker.register(swUrl);
            console.log('✅ Service Worker registered:', registration);
            
            // Clean up blob URL
            URL.revokeObjectURL(swUrl);
            
            // Handle updates
            registration.addEventListener('updatefound', () => {
                const newWorker = registration.installing;
                newWorker.addEventListener('statechange', () => {
                    if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        this.showUpdateNotification();
                    }
                });
            });
        } catch (error) {
            console.warn('Service Worker registration failed:', error);
        }
    }

    generateServiceWorkerContent() {
        return `
            const STATIC_CACHE = '${this.staticCacheName}';
            const DYNAMIC_CACHE = '${this.dynamicCacheName}';
            const MAX_DYNAMIC_CACHE_SIZE = ${this.maxDynamicCacheSize};

            // Static assets to cache
            const STATIC_ASSETS = [
                '/',
                '/css/app.css',
                '/js/app.js',
                '/js/image-optimization.js',
                '/js/mobile-navigation.js',
                '/js/performance-monitoring.js',
                '/favicon.ico'
            ];

            // Install event - cache static assets
            self.addEventListener('install', (event) => {
                event.waitUntil(
                    caches.open(STATIC_CACHE)
                        .then(cache => cache.addAll(STATIC_ASSETS))
                        .then(() => self.skipWaiting())
                );
            });

            // Activate event - clean up old caches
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

            // Fetch event - serve from cache with network fallback
            self.addEventListener('fetch', (event) => {
                const { request } = event;
                const url = new URL(request.url);

                // Skip non-GET requests
                if (request.method !== 'GET') return;

                // Skip external requests
                if (url.origin !== location.origin) return;

                // Handle different types of requests
                if (STATIC_ASSETS.includes(url.pathname)) {
                    // Static assets - cache first
                    event.respondWith(cacheFirst(request, STATIC_CACHE));
                } else if (url.pathname.startsWith('/api/')) {
                    // API requests - network first
                    event.respondWith(networkFirst(request, DYNAMIC_CACHE));
                } else if (url.pathname.match(/\\.(jpg|jpeg|png|gif|webp|svg)$/i)) {
                    // Images - cache first with network fallback
                    event.respondWith(cacheFirst(request, DYNAMIC_CACHE));
                } else {
                    // HTML pages - network first with cache fallback
                    event.respondWith(networkFirst(request, DYNAMIC_CACHE));
                }
            });

            // Cache first strategy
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
                    console.warn('Cache first failed:', error);
                    return new Response('Offline', { status: 503 });
                }
            }

            // Network first strategy
            async function networkFirst(request, cacheName) {
                try {
                    const networkResponse = await fetch(request);
                    if (networkResponse.ok) {
                        const cache = await caches.open(cacheName);
                        cache.put(request, networkResponse.clone());
                        limitCacheSize(cacheName, MAX_DYNAMIC_CACHE_SIZE);
                    }
                    return networkResponse;
                } catch (error) {
                    const cache = await caches.open(cacheName);
                    const cachedResponse = await cache.match(request);
                    return cachedResponse || new Response('Offline', { status: 503 });
                }
            }

            // Limit cache size
            async function limitCacheSize(cacheName, maxSize) {
                const cache = await caches.open(cacheName);
                const keys = await cache.keys();
                if (keys.length > maxSize) {
                    await cache.delete(keys[0]);
                    limitCacheSize(cacheName, maxSize);
                }
            }
        `;
    }

    setupResourceHints() {
        // Add DNS prefetch for external domains
        this.addResourceHint('dns-prefetch', 'https://fonts.bunny.net');
        this.addResourceHint('dns-prefetch', 'https://fonts.gstatic.com');
        
        // Preconnect to critical domains
        this.addResourceHint('preconnect', 'https://fonts.bunny.net', true);
        
        // Preload critical resources
        this.preloadCriticalResources();
    }

    addResourceHint(rel, href, crossorigin = false) {
        const link = document.createElement('link');
        link.rel = rel;
        link.href = href;
        if (crossorigin) link.crossOrigin = 'anonymous';
        document.head.appendChild(link);
    }

    preloadCriticalResources() {
        // Preload critical CSS
        const criticalCSS = document.querySelector('link[href*="app.css"]');
        if (criticalCSS) {
            const preloadLink = document.createElement('link');
            preloadLink.rel = 'preload';
            preloadLink.as = 'style';
            preloadLink.href = criticalCSS.href;
            document.head.insertBefore(preloadLink, criticalCSS);
        }

        // Preload critical JavaScript
        const criticalJS = document.querySelector('script[src*="app.js"]');
        if (criticalJS) {
            const preloadLink = document.createElement('link');
            preloadLink.rel = 'preload';
            preloadLink.as = 'script';
            preloadLink.href = criticalJS.src;
            document.head.appendChild(preloadLink);
        }

        // Preload hero image if exists
        const heroImage = document.querySelector('.hero img, .featured-image img');
        if (heroImage && heroImage.src) {
            const preloadLink = document.createElement('link');
            preloadLink.rel = 'preload';
            preloadLink.as = 'image';
            preloadLink.href = heroImage.src;
            document.head.appendChild(preloadLink);
        }
    }

    setupLocalStorage() {
        // Cache frequently accessed data in localStorage
        this.cacheCategories();
        this.cacheUserPreferences();
        this.cleanupExpiredCache();
    }

    setupSessionStorage() {
        // Cache session-specific data
        this.cacheSearchHistory();
        this.cacheScrollPosition();
    }

    cacheCategories() {
        const cacheKey = 'categories_cache';
        const cacheExpiry = 'categories_cache_expiry';
        const expiryTime = 24 * 60 * 60 * 1000; // 24 hours

        try {
            const cached = localStorage.getItem(cacheKey);
            const expiry = localStorage.getItem(cacheExpiry);
            
            if (!cached || !expiry || Date.now() > parseInt(expiry)) {
                // Fetch fresh categories data
                this.fetchAndCacheCategories(cacheKey, cacheExpiry, expiryTime);
            }
        } catch (error) {
            console.warn('LocalStorage not available:', error);
        }
    }

    async fetchAndCacheCategories(cacheKey, cacheExpiry, expiryTime) {
        try {
            // This would typically fetch from your API
            const categories = document.querySelectorAll('[data-category]');
            const categoryData = Array.from(categories).map(cat => ({
                name: cat.textContent.trim(),
                slug: cat.dataset.category,
                count: cat.dataset.count || 0
            }));

            localStorage.setItem(cacheKey, JSON.stringify(categoryData));
            localStorage.setItem(cacheExpiry, (Date.now() + expiryTime).toString());
        } catch (error) {
            console.warn('Failed to cache categories:', error);
        }
    }

    cacheUserPreferences() {
        // Cache theme preference
        const theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        localStorage.setItem('theme_preference', theme);

        // Cache font size preference
        const fontSize = getComputedStyle(document.documentElement).fontSize;
        localStorage.setItem('font_size_preference', fontSize);
    }

    cacheSearchHistory() {
        const searchInput = document.querySelector('input[name="q"]');
        if (searchInput && searchInput.value) {
            try {
                let searchHistory = JSON.parse(sessionStorage.getItem('search_history') || '[]');
                const query = searchInput.value.trim();
                
                if (query && !searchHistory.includes(query)) {
                    searchHistory.unshift(query);
                    searchHistory = searchHistory.slice(0, 10); // Keep only last 10 searches
                    sessionStorage.setItem('search_history', JSON.stringify(searchHistory));
                }
            } catch (error) {
                console.warn('Failed to cache search history:', error);
            }
        }
    }

    cacheScrollPosition() {
        // Save scroll position for back navigation
        window.addEventListener('beforeunload', () => {
            try {
                sessionStorage.setItem('scroll_position', window.scrollY.toString());
            } catch (error) {
                console.warn('Failed to cache scroll position:', error);
            }
        });

        // Restore scroll position
        window.addEventListener('load', () => {
            try {
                const scrollPosition = sessionStorage.getItem('scroll_position');
                if (scrollPosition) {
                    window.scrollTo(0, parseInt(scrollPosition));
                    sessionStorage.removeItem('scroll_position');
                }
            } catch (error) {
                console.warn('Failed to restore scroll position:', error);
            }
        });
    }

    cleanupExpiredCache() {
        try {
            const keys = Object.keys(localStorage);
            keys.forEach(key => {
                if (key.endsWith('_cache_expiry')) {
                    const expiry = localStorage.getItem(key);
                    if (expiry && Date.now() > parseInt(expiry)) {
                        const cacheKey = key.replace('_expiry', '');
                        localStorage.removeItem(key);
                        localStorage.removeItem(cacheKey);
                    }
                }
            });
        } catch (error) {
            console.warn('Failed to cleanup expired cache:', error);
        }
    }

    showUpdateNotification() {
        // Show a subtle notification about available updates
        const notification = document.createElement('div');
        notification.innerHTML = `
            <div style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: #3b82f6;
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                font-size: 14px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s ease;
            " onclick="window.location.reload()">
                🔄 Update tersedia - Klik untuk refresh
            </div>
        `;
        document.body.appendChild(notification);

        // Auto-hide after 10 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 10000);
    }

    // Public methods for manual cache management
    clearCache() {
        if ('caches' in window) {
            caches.keys().then(cacheNames => {
                cacheNames.forEach(cacheName => {
                    caches.delete(cacheName);
                });
            });
        }
        
        try {
            localStorage.clear();
            sessionStorage.clear();
        } catch (error) {
            console.warn('Failed to clear storage:', error);
        }
        
        console.log('🧹 Cache cleared');
    }

    getCacheInfo() {
        return {
            serviceWorkerSupported: 'serviceWorker' in navigator,
            localStorageSupported: 'localStorage' in window,
            sessionStorageSupported: 'sessionStorage' in window,
            cacheAPISupported: 'caches' in window
        };
    }
}

// Initialize caching strategy
const cacheStrategy = new CacheStrategy();

// Make it globally available for debugging
window.cacheStrategy = cacheStrategy;

// Export for module usage
export default CacheStrategy;