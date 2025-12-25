/**
 * Image Optimization System
 * Handles lazy loading, WebP detection, and responsive images
 */

class ImageOptimization {
    constructor() {
        this.init();
    }

    init() {
        this.detectWebPSupport();
        this.setupLazyLoading();
        this.setupImageErrorHandling();
        this.setupProgressiveLoading();
    }

    /**
     * Detect WebP support and add class to html element
     */
    detectWebPSupport() {
        const webP = new Image();
        webP.onload = webP.onerror = () => {
            document.documentElement.classList.add(webP.height === 2 ? 'webp' : 'no-webp');
        };
        webP.src = 'data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA';
    }

    /**
     * Setup Intersection Observer for lazy loading
     */
    setupLazyLoading() {
        // Check if Intersection Observer is supported
        if (!('IntersectionObserver' in window)) {
            // Fallback: load all images immediately
            this.loadAllImages();
            return;
        }

        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    this.loadImage(img);
                    observer.unobserve(img);
                }
            });
        }, {
            // Start loading when image is 50px away from viewport
            rootMargin: '50px 0px',
            threshold: 0.01
        });

        // Observe all lazy images
        document.querySelectorAll('img[data-src], picture[data-src]').forEach(img => {
            imageObserver.observe(img);
        });

        // Also observe images with loading="lazy" attribute
        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            if (!img.complete) {
                imageObserver.observe(img);
            }
        });
    }

    /**
     * Load individual image
     */
    loadImage(img) {
        // Handle picture element
        if (img.tagName === 'PICTURE') {
            const sources = img.querySelectorAll('source[data-srcset]');
            const imgElement = img.querySelector('img');
            
            sources.forEach(source => {
                source.srcset = source.dataset.srcset;
                source.removeAttribute('data-srcset');
            });
            
            if (imgElement && imgElement.dataset.src) {
                imgElement.src = imgElement.dataset.src;
                imgElement.removeAttribute('data-src');
            }
            
            return;
        }

        // Handle regular img element
        if (img.dataset.srcset) {
            img.srcset = img.dataset.srcset;
            img.removeAttribute('data-srcset');
        }
        
        if (img.dataset.src) {
            // Show skeleton while loading
            this.showSkeleton(img);
            
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            
            img.onload = () => {
                this.hideSkeleton(img);
                img.classList.remove('lazy');
                img.classList.add('lazy-loaded');
            };
            
            img.onerror = () => {
                this.hideSkeleton(img);
                this.handleImageError(img);
            };
        }
    }

    /**
     * Show skeleton loading placeholder
     */
    showSkeleton(img) {
        const skeleton = img.parentElement.querySelector('.image-skeleton');
        if (skeleton) {
            skeleton.style.display = 'block';
        }
    }

    /**
     * Hide skeleton loading placeholder
     */
    hideSkeleton(img) {
        const skeleton = img.parentElement.querySelector('.image-skeleton');
        if (skeleton) {
            skeleton.style.display = 'none';
        }
    }

    /**
     * Fallback for browsers without Intersection Observer
     */
    loadAllImages() {
        document.querySelectorAll('img[data-src]').forEach(img => {
            this.loadImage(img);
        });
    }

    /**
     * Setup error handling for failed image loads
     */
    setupImageErrorHandling() {
        document.addEventListener('error', (e) => {
            if (e.target.tagName === 'IMG') {
                this.handleImageError(e.target);
            }
        }, true);
    }

    /**
     * Handle image loading errors
     */
    handleImageError(img) {
        // Don't handle if already handled
        if (img.classList.contains('image-error-handled')) {
            return;
        }

        img.classList.add('image-error-handled');
        
        // Try to load fallback image if available
        const fallbackSrc = img.dataset.fallback;
        if (fallbackSrc && img.src !== fallbackSrc) {
            img.src = fallbackSrc;
            return;
        }

        // Create error placeholder
        const errorDiv = document.createElement('div');
        errorDiv.className = 'image-error';
        errorDiv.style.width = img.offsetWidth + 'px';
        errorDiv.style.height = img.offsetHeight + 'px';
        errorDiv.innerHTML = `
            <div class="text-center">
                <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p class="text-sm text-gray-500">Image not available</p>
            </div>
        `;

        // Replace image with error placeholder
        img.parentNode.replaceChild(errorDiv, img);
    }

    /**
     * Setup progressive loading (blur-up technique)
     */
    setupProgressiveLoading() {
        document.querySelectorAll('.image-blur-up').forEach(img => {
            if (img.complete && img.naturalHeight !== 0) {
                img.classList.add('loaded');
            } else {
                img.addEventListener('load', () => {
                    img.classList.add('loaded');
                });
            }
        });
    }

    /**
     * Generate responsive image srcset
     */
    static generateSrcSet(basePath, sizes = [320, 640, 768, 1024, 1280, 1920]) {
        return sizes.map(size => {
            const extension = basePath.split('.').pop();
            const pathWithoutExt = basePath.replace(`.${extension}`, '');
            return `${pathWithoutExt}-${size}w.${extension} ${size}w`;
        }).join(', ');
    }

    /**
     * Generate WebP srcset with fallback
     */
    static generateWebPSrcSet(basePath, sizes = [320, 640, 768, 1024, 1280, 1920]) {
        const extension = basePath.split('.').pop();
        const pathWithoutExt = basePath.replace(`.${extension}`, '');
        
        return {
            webp: sizes.map(size => `${pathWithoutExt}-${size}w.webp ${size}w`).join(', '),
            fallback: sizes.map(size => `${pathWithoutExt}-${size}w.${extension} ${size}w`).join(', ')
        };
    }

    /**
     * Create responsive picture element
     */
    static createResponsivePicture(src, alt, className = '', sizes = '100vw') {
        const srcSets = ImageOptimization.generateWebPSrcSet(src);
        
        return `
            <picture class="responsive-image ${className}">
                <source srcset="${srcSets.webp}" sizes="${sizes}" type="image/webp">
                <source srcset="${srcSets.fallback}" sizes="${sizes}">
                <img 
                    src="${src}" 
                    alt="${alt}" 
                    class="responsive-image__img lazy" 
                    loading="lazy"
                    data-src="${src}"
                    data-srcset="${srcSets.fallback}"
                >
            </picture>
        `;
    }

    /**
     * Preload critical images
     */
    static preloadCriticalImages(images) {
        images.forEach(({ src, type = 'image/jpeg' }) => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = src;
            link.type = type;
            document.head.appendChild(link);
        });
    }

    /**
     * Compress image quality based on connection
     */
    static getOptimalQuality() {
        if ('connection' in navigator) {
            const connection = navigator.connection;
            
            // Slow connections get lower quality
            if (connection.effectiveType === 'slow-2g' || connection.effectiveType === '2g') {
                return 60;
            } else if (connection.effectiveType === '3g') {
                return 75;
            }
        }
        
        // Default quality for fast connections
        return 85;
    }

    /**
     * Get optimal image format based on browser support
     */
    static getOptimalFormat(originalFormat) {
        // Check for AVIF support
        if (ImageOptimization.supportsAVIF()) {
            return 'avif';
        }
        
        // Check for WebP support
        if (document.documentElement.classList.contains('webp')) {
            return 'webp';
        }
        
        // Fallback to original format
        return originalFormat;
    }

    /**
     * Check AVIF support
     */
    static supportsAVIF() {
        return new Promise((resolve) => {
            const avif = new Image();
            avif.onload = avif.onerror = () => {
                resolve(avif.height === 2);
            };
            avif.src = 'data:image/avif;base64,AAAAIGZ0eXBhdmlmAAAAAGF2aWZtaWYxbWlhZk1BMUIAAADybWV0YQAAAAAAAAAoaGRscgAAAAAAAAAAcGljdAAAAAAAAAAAAAAAAGxpYmF2aWYAAAAADnBpdG0AAAAAAAEAAAAeaWxvYwAAAABEAAABAAEAAAABAAABGgAAAB0AAAAoaWluZgAAAAAAAQAAABppbmZlAgAAAAABAABhdjAxQ29sb3IAAAAAamlwcnAAAABLaXBjbwAAABRpc3BlAAAAAAAAAAIAAAACAAAAEHBpeGkAAAAAAwgICAAAAAxhdjFDgQ0MAAAAABNjb2xybmNseAACAAIAAYAAAAAXaXBtYQAAAAAAAAABAAEEAQKDBAAAACVtZGF0EgAKCBgABogQEAwgMg8f8D///8WfhwB8+ErK42A=';
        });
    }
}

// Initialize when DOM is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new ImageOptimization();
    });
} else {
    new ImageOptimization();
}

// Export for use in other modules
window.ImageOptimization = ImageOptimization;