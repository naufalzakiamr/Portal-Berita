/**
 * Font Loading Optimization
 * Implements efficient font loading strategies with fallbacks
 */

class FontOptimization {
    constructor() {
        this.fonts = [
            {
                family: 'Inter',
                weights: [400, 500, 600, 700],
                display: 'swap',
                preload: true
            },
            {
                family: 'Merriweather',
                weights: [300, 400, 700],
                display: 'swap',
                preload: false
            }
        ];
        this.init();
    }

    init() {
        this.setupFontDisplay();
        this.preloadCriticalFonts();
        this.setupFontLoadingEvents();
        this.implementFontFallbacks();
    }

    setupFontDisplay() {
        // Add font-display: swap to all font faces
        const style = document.createElement('style');
        style.textContent = `
            @font-face {
                font-family: 'Inter';
                font-display: swap;
            }
            @font-face {
                font-family: 'Merriweather';
                font-display: swap;
            }
        `;
        document.head.appendChild(style);
    }

    preloadCriticalFonts() {
        // Preload only the most critical font weights
        const criticalFonts = [
            'https://fonts.bunny.net/inter/files/inter-latin-400-normal.woff2',
            'https://fonts.bunny.net/inter/files/inter-latin-600-normal.woff2',
            'https://fonts.bunny.net/inter/files/inter-latin-700-normal.woff2'
        ];

        criticalFonts.forEach(fontUrl => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'font';
            link.type = 'font/woff2';
            link.crossOrigin = 'anonymous';
            link.href = fontUrl;
            document.head.appendChild(link);
        });
    }

    setupFontLoadingEvents() {
        if ('fonts' in document) {
            // Monitor font loading
            document.fonts.addEventListener('loadingdone', (event) => {
                console.log('✅ Fonts loaded:', event.fontfaces.length);
                this.onFontsLoaded();
            });

            document.fonts.addEventListener('loadingerror', (event) => {
                console.warn('❌ Font loading error:', event);
                this.onFontError();
            });

            // Set a timeout for font loading
            const fontTimeout = setTimeout(() => {
                if (document.fonts.status !== 'loaded') {
                    console.warn('⏰ Font loading timeout - using fallbacks');
                    this.useFallbackFonts();
                }
            }, 3000); // 3 second timeout

            document.fonts.ready.then(() => {
                clearTimeout(fontTimeout);
                console.log('🎉 All fonts ready');
            });
        }
    }

    onFontsLoaded() {
        // Add class to indicate fonts are loaded
        document.documentElement.classList.add('fonts-loaded');
        
        // Trigger reflow to apply font changes
        document.body.style.fontFamily = document.body.style.fontFamily;
        
        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('fontsLoaded'));
    }

    onFontError() {
        // Handle font loading errors gracefully
        document.documentElement.classList.add('fonts-error');
        this.useFallbackFonts();
    }

    useFallbackFonts() {
        // Apply system font fallbacks
        const fallbackStyle = document.createElement('style');
        fallbackStyle.textContent = `
            body, .font-sans {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif !important;
            }
            .prose, .font-serif {
                font-family: Georgia, 'Times New Roman', Times, serif !important;
            }
        `;
        document.head.appendChild(fallbackStyle);
        
        document.documentElement.classList.add('fonts-fallback');
    }

    implementFontFallbacks() {
        // CSS for progressive font loading
        const progressiveStyle = document.createElement('style');
        progressiveStyle.textContent = `
            /* Initial state - system fonts */
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
            
            .prose {
                font-family: Georgia, 'Times New Roman', Times, serif;
            }
            
            /* After fonts load */
            .fonts-loaded body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
            
            .fonts-loaded .prose {
                font-family: 'Merriweather', Georgia, 'Times New Roman', Times, serif;
            }
            
            /* Smooth transition */
            body, .prose {
                transition: font-family 0.1s ease-out;
            }
            
            /* Prevent layout shift */
            .fonts-loading {
                visibility: hidden;
            }
            
            .fonts-loaded .fonts-loading,
            .fonts-error .fonts-loading,
            .fonts-fallback .fonts-loading {
                visibility: visible;
            }
        `;
        document.head.appendChild(progressiveStyle);
    }

    // Method to load additional font weights on demand
    loadFontWeight(family, weight) {
        if ('fonts' in document) {
            const font = new FontFace(family, `url(https://fonts.bunny.net/${family.toLowerCase()}/files/${family.toLowerCase()}-latin-${weight}-normal.woff2)`, {
                weight: weight.toString(),
                display: 'swap'
            });

            font.load().then((loadedFont) => {
                document.fonts.add(loadedFont);
                console.log(`✅ Loaded ${family} ${weight}`);
            }).catch((error) => {
                console.warn(`❌ Failed to load ${family} ${weight}:`, error);
            });
        }
    }

    // Method to optimize font loading based on content
    optimizeForContent() {
        // Check if we're on an article page
        const isArticlePage = document.querySelector('.prose, .article-content');
        
        if (isArticlePage) {
            // Preload Merriweather for article content
            this.loadFontWeight('Merriweather', 400);
            this.loadFontWeight('Merriweather', 700);
        }

        // Check for headings that might need bold fonts
        const hasBoldHeadings = document.querySelector('h1, h2, h3');
        if (hasBoldHeadings) {
            this.loadFontWeight('Inter', 700);
            this.loadFontWeight('Inter', 800);
        }
    }

    // Method to get font loading performance metrics
    getFontMetrics() {
        if ('fonts' in document) {
            return {
                status: document.fonts.status,
                size: document.fonts.size,
                ready: document.fonts.ready
            };
        }
        return null;
    }
}

// Initialize font optimization
const fontOptimization = new FontOptimization();

// Optimize fonts based on page content after DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    fontOptimization.optimizeForContent();
});

// Make it globally available for debugging
window.fontOptimization = fontOptimization;

// Export for module usage
export default FontOptimization;