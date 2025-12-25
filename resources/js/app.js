import './bootstrap';
import './font-optimization';
import './cache-strategy';
import './animations';
import './dark-mode';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Initialize performance optimizations after Alpine starts
document.addEventListener('DOMContentLoaded', () => {
    // Add loading class for smooth transitions
    document.documentElement.classList.add('fonts-loading');
    
    // Remove loading class after fonts are ready or timeout
    const fontTimeout = setTimeout(() => {
        document.documentElement.classList.remove('fonts-loading');
    }, 3000);
    
    if ('fonts' in document) {
        document.fonts.ready.then(() => {
            clearTimeout(fontTimeout);
            document.documentElement.classList.remove('fonts-loading');
        });
    }
    
    // Initialize lazy loading for images below the fold
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
    
    // Preload next page on hover (for better perceived performance)
    const links = document.querySelectorAll('a[href^="/"]');
    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            const href = link.getAttribute('href');
            if (href && !document.querySelector(`link[href="${href}"]`)) {
                const preloadLink = document.createElement('link');
                preloadLink.rel = 'prefetch';
                preloadLink.href = href;
                document.head.appendChild(preloadLink);
            }
        }, { once: true });
    });
});
