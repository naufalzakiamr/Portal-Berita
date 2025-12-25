/**
 * Performance Monitoring for Contrast and Accessibility
 * Monitors Core Web Vitals and accessibility metrics
 */

class PerformanceContrastMonitor {
    constructor() {
        this.metrics = {
            contrastChecks: 0,
            accessibilityScore: 0,
            renderTime: 0,
            fontLoadTime: 0,
            criticalCSSTime: 0
        };
        
        this.init();
    }

    init() {
        // Monitor when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.onDOMReady());
        } else {
            this.onDOMReady();
        }

        // Monitor font loading
        this.monitorFontLoading();
        
        // Monitor Core Web Vitals
        this.monitorCoreWebVitals();
        
        // Monitor accessibility metrics
        this.monitorAccessibilityMetrics();
    }

    onDOMReady() {
        const domReadyTime = performance.now();
        this.metrics.renderTime = domReadyTime;
        
        // Add loaded class to prevent FOUC
        document.documentElement.classList.add('loaded');
        
        // Run initial contrast check
        this.runContrastCheck();
        
        console.log(`🎨 DOM ready in ${domReadyTime.toFixed(2)}ms`);
    }

    monitorFontLoading() {
        if ('fonts' in document) {
            const fontLoadStart = performance.now();
            
            document.fonts.ready.then(() => {
                const fontLoadTime = performance.now() - fontLoadStart;
                this.metrics.fontLoadTime = fontLoadTime;
                
                console.log(`🔤 Fonts loaded in ${fontLoadTime.toFixed(2)}ms`);
                
                // Re-run contrast check after fonts load
                setTimeout(() => this.runContrastCheck(), 100);
            });
        }
    }

    monitorCoreWebVitals() {
        // Monitor Largest Contentful Paint (LCP)
        if ('PerformanceObserver' in window) {
            try {
                const lcpObserver = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    const lastEntry = entries[entries.length - 1];
                    
                    console.log(`📊 LCP: ${lastEntry.startTime.toFixed(2)}ms`);
                    
                    // Good LCP is under 2.5s
                    if (lastEntry.startTime > 2500) {
                        console.warn('⚠️ LCP is slower than recommended (2.5s)');
                    }
                });
                
                lcpObserver.observe({ entryTypes: ['largest-contentful-paint'] });
            } catch (e) {
                console.log('LCP monitoring not supported');
            }

            // Monitor First Input Delay (FID)
            try {
                const fidObserver = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        console.log(`⚡ FID: ${entry.processingStart - entry.startTime}ms`);
                        
                        // Good FID is under 100ms
                        if (entry.processingStart - entry.startTime > 100) {
                            console.warn('⚠️ FID is slower than recommended (100ms)');
                        }
                    });
                });
                
                fidObserver.observe({ entryTypes: ['first-input'] });
            } catch (e) {
                console.log('FID monitoring not supported');
            }

            // Monitor Cumulative Layout Shift (CLS)
            try {
                let clsValue = 0;
                const clsObserver = new PerformanceObserver((list) => {
                    for (const entry of list.getEntries()) {
                        if (!entry.hadRecentInput) {
                            clsValue += entry.value;
                        }
                    }
                    
                    console.log(`📐 CLS: ${clsValue.toFixed(4)}`);
                    
                    // Good CLS is under 0.1
                    if (clsValue > 0.1) {
                        console.warn('⚠️ CLS is higher than recommended (0.1)');
                    }
                });
                
                clsObserver.observe({ entryTypes: ['layout-shift'] });
            } catch (e) {
                console.log('CLS monitoring not supported');
            }
        }
    }

    monitorAccessibilityMetrics() {
        // Check for accessibility features
        const a11yFeatures = {
            skipLinks: document.querySelectorAll('.skip-link, .sr-only').length,
            altTexts: document.querySelectorAll('img[alt]').length,
            totalImages: document.querySelectorAll('img').length,
            ariaLabels: document.querySelectorAll('[aria-label], [aria-labelledby]').length,
            headingStructure: this.checkHeadingStructure(),
            focusableElements: document.querySelectorAll('a, button, input, select, textarea, [tabindex]').length
        };

        console.group('♿ Accessibility Metrics');
        console.log(`Skip links: ${a11yFeatures.skipLinks}`);
        console.log(`Images with alt text: ${a11yFeatures.altTexts}/${a11yFeatures.totalImages}`);
        console.log(`ARIA labels: ${a11yFeatures.ariaLabels}`);
        console.log(`Heading structure: ${a11yFeatures.headingStructure ? '✅ Good' : '❌ Issues found'}`);
        console.log(`Focusable elements: ${a11yFeatures.focusableElements}`);
        console.groupEnd();

        // Calculate accessibility score
        let score = 0;
        if (a11yFeatures.skipLinks > 0) score += 20;
        if (a11yFeatures.altTexts === a11yFeatures.totalImages && a11yFeatures.totalImages > 0) score += 20;
        if (a11yFeatures.ariaLabels > 0) score += 20;
        if (a11yFeatures.headingStructure) score += 20;
        if (a11yFeatures.focusableElements > 0) score += 20;

        this.metrics.accessibilityScore = score;
        console.log(`♿ Accessibility Score: ${score}/100`);
    }

    checkHeadingStructure() {
        const headings = Array.from(document.querySelectorAll('h1, h2, h3, h4, h5, h6'));
        let previousLevel = 0;
        let isValid = true;

        headings.forEach(heading => {
            const currentLevel = parseInt(heading.tagName.charAt(1));
            
            if (currentLevel > previousLevel + 1) {
                isValid = false;
                console.warn(`⚠️ Heading structure issue: ${heading.tagName} follows h${previousLevel}`);
            }
            
            previousLevel = currentLevel;
        });

        return isValid;
    }

    runContrastCheck() {
        if (window.contrastTester) {
            const report = window.contrastTester.generateReport();
            this.metrics.contrastChecks++;
            
            console.group('🎨 Contrast Check Results');
            console.log(`Pass rate: ${report.passRate}%`);
            console.log(`Failing elements: ${report.failing}`);
            console.groupEnd();

            // Log performance impact
            if (report.failing > 0) {
                console.warn(`⚠️ ${report.failing} elements have insufficient contrast`);
            }
        }
    }

    measureCriticalCSS() {
        const criticalStart = performance.now();
        
        // Measure time to first paint with critical CSS
        if ('PerformanceObserver' in window) {
            try {
                const paintObserver = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        if (entry.name === 'first-contentful-paint') {
                            this.metrics.criticalCSSTime = entry.startTime;
                            console.log(`🎨 First Contentful Paint: ${entry.startTime.toFixed(2)}ms`);
                        }
                    });
                });
                
                paintObserver.observe({ entryTypes: ['paint'] });
            } catch (e) {
                console.log('Paint timing not supported');
            }
        }
    }

    generatePerformanceReport() {
        const report = {
            timestamp: new Date().toISOString(),
            metrics: this.metrics,
            userAgent: navigator.userAgent,
            viewport: {
                width: window.innerWidth,
                height: window.innerHeight
            },
            colorScheme: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light',
            reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            highContrast: window.matchMedia('(prefers-contrast: high)').matches
        };

        return report;
    }

    logPerformanceReport() {
        const report = this.generatePerformanceReport();
        
        console.group('📊 Performance & Accessibility Report');
        console.log('Metrics:', report.metrics);
        console.log('User Preferences:', {
            colorScheme: report.colorScheme,
            reducedMotion: report.reducedMotion,
            highContrast: report.highContrast
        });
        console.log('Viewport:', report.viewport);
        console.groupEnd();

        return report;
    }

    // Send metrics to analytics (if needed)
    sendMetrics() {
        const report = this.generatePerformanceReport();
        
        // Example: Send to Google Analytics or other analytics service
        if (typeof gtag !== 'undefined') {
            gtag('event', 'performance_metrics', {
                custom_map: {
                    accessibility_score: report.metrics.accessibilityScore,
                    contrast_checks: report.metrics.contrastChecks,
                    render_time: report.metrics.renderTime
                }
            });
        }

        // Example: Send to custom analytics endpoint
        if (window.fetch) {
            fetch('/api/performance-metrics', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(report)
            }).catch(err => {
                console.log('Failed to send performance metrics:', err);
            });
        }
    }
}

// Initialize performance monitoring
const performanceMonitor = new PerformanceContrastMonitor();

// Make available globally for debugging
window.performanceMonitor = performanceMonitor;
window.getPerformanceReport = () => performanceMonitor.logPerformanceReport();

// Auto-send metrics after page load (optional)
window.addEventListener('load', () => {
    setTimeout(() => {
        if (process.env.NODE_ENV === 'production') {
            performanceMonitor.sendMetrics();
        }
    }, 5000); // Wait 5 seconds after load
});

export default PerformanceContrastMonitor;