/**
 * Performance Monitoring and Core Web Vitals
 * Monitors and reports performance metrics for optimization
 */

class PerformanceMonitor {
    constructor() {
        this.metrics = {};
        this.observers = [];
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupMonitoring());
        } else {
            this.setupMonitoring();
        }
    }

    setupMonitoring() {
        this.measureNavigationTiming();
        this.measureCoreWebVitals();
        this.setupResourceObserver();
        this.setupLongTaskObserver();
        this.measureCustomMetrics();
        
        // Report metrics after page load
        window.addEventListener('load', () => {
            setTimeout(() => this.reportMetrics(), 1000);
        });
    }

    measureNavigationTiming() {
        if ('performance' in window && 'getEntriesByType' in performance) {
            const navigation = performance.getEntriesByType('navigation')[0];
            if (navigation) {
                this.metrics.navigationTiming = {
                    domContentLoaded: navigation.domContentLoadedEventEnd - navigation.domContentLoadedEventStart,
                    loadComplete: navigation.loadEventEnd - navigation.loadEventStart,
                    domInteractive: navigation.domInteractive - navigation.fetchStart,
                    firstByte: navigation.responseStart - navigation.requestStart,
                    dnsLookup: navigation.domainLookupEnd - navigation.domainLookupStart,
                    tcpConnect: navigation.connectEnd - navigation.connectStart,
                    serverResponse: navigation.responseEnd - navigation.responseStart,
                    domProcessing: navigation.domComplete - navigation.domLoading,
                    totalLoadTime: navigation.loadEventEnd - navigation.fetchStart
                };
            }
        }
    }

    measureCoreWebVitals() {
        // Largest Contentful Paint (LCP)
        this.measureLCP();
        
        // First Input Delay (FID)
        this.measureFID();
        
        // Cumulative Layout Shift (CLS)
        this.measureCLS();
        
        // First Contentful Paint (FCP)
        this.measureFCP();
        
        // Time to First Byte (TTFB)
        this.measureTTFB();
    }

    measureLCP() {
        if ('PerformanceObserver' in window) {
            try {
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    const lastEntry = entries[entries.length - 1];
                    this.metrics.lcp = Math.round(lastEntry.startTime);
                    this.logMetric('LCP', this.metrics.lcp, 'ms');
                });
                observer.observe({ entryTypes: ['largest-contentful-paint'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('LCP measurement not supported:', e);
            }
        }
    }

    measureFID() {
        if ('PerformanceObserver' in window) {
            try {
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        this.metrics.fid = Math.round(entry.processingStart - entry.startTime);
                        this.logMetric('FID', this.metrics.fid, 'ms');
                    });
                });
                observer.observe({ entryTypes: ['first-input'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('FID measurement not supported:', e);
            }
        }
    }

    measureCLS() {
        if ('PerformanceObserver' in window) {
            try {
                let clsValue = 0;
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        if (!entry.hadRecentInput) {
                            clsValue += entry.value;
                        }
                    });
                    this.metrics.cls = Math.round(clsValue * 1000) / 1000;
                    this.logMetric('CLS', this.metrics.cls, '');
                });
                observer.observe({ entryTypes: ['layout-shift'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('CLS measurement not supported:', e);
            }
        }
    }

    measureFCP() {
        if ('PerformanceObserver' in window) {
            try {
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        if (entry.name === 'first-contentful-paint') {
                            this.metrics.fcp = Math.round(entry.startTime);
                            this.logMetric('FCP', this.metrics.fcp, 'ms');
                        }
                    });
                });
                observer.observe({ entryTypes: ['paint'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('FCP measurement not supported:', e);
            }
        }
    }

    measureTTFB() {
        if ('performance' in window && 'getEntriesByType' in performance) {
            const navigation = performance.getEntriesByType('navigation')[0];
            if (navigation) {
                this.metrics.ttfb = Math.round(navigation.responseStart - navigation.requestStart);
                this.logMetric('TTFB', this.metrics.ttfb, 'ms');
            }
        }
    }

    setupResourceObserver() {
        if ('PerformanceObserver' in window) {
            try {
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        this.analyzeResourceTiming(entry);
                    });
                });
                observer.observe({ entryTypes: ['resource'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('Resource timing not supported:', e);
            }
        }
    }

    setupLongTaskObserver() {
        if ('PerformanceObserver' in window) {
            try {
                const observer = new PerformanceObserver((list) => {
                    const entries = list.getEntries();
                    entries.forEach((entry) => {
                        if (entry.duration > 50) {
                            this.logMetric('Long Task', Math.round(entry.duration), 'ms');
                            if (!this.metrics.longTasks) this.metrics.longTasks = [];
                            this.metrics.longTasks.push({
                                duration: Math.round(entry.duration),
                                startTime: Math.round(entry.startTime)
                            });
                        }
                    });
                });
                observer.observe({ entryTypes: ['longtask'] });
                this.observers.push(observer);
            } catch (e) {
                console.warn('Long task monitoring not supported:', e);
            }
        }
    }

    analyzeResourceTiming(entry) {
        const resourceType = this.getResourceType(entry.name);
        const loadTime = entry.responseEnd - entry.startTime;
        
        if (!this.metrics.resources) this.metrics.resources = {};
        if (!this.metrics.resources[resourceType]) this.metrics.resources[resourceType] = [];
        
        this.metrics.resources[resourceType].push({
            name: entry.name.split('/').pop(),
            loadTime: Math.round(loadTime),
            size: entry.transferSize || 0,
            cached: entry.transferSize === 0 && entry.decodedBodySize > 0
        });

        // Log slow resources
        if (loadTime > 1000) {
            console.warn(`Slow ${resourceType} resource:`, entry.name, `${Math.round(loadTime)}ms`);
        }
    }

    getResourceType(url) {
        if (url.includes('.css')) return 'css';
        if (url.includes('.js')) return 'javascript';
        if (url.match(/\.(jpg|jpeg|png|gif|webp|svg)$/i)) return 'image';
        if (url.match(/\.(woff|woff2|ttf|eot)$/i)) return 'font';
        return 'other';
    }

    measureCustomMetrics() {
        // Measure time to interactive (custom implementation)
        this.measureTimeToInteractive();
        
        // Measure font loading performance
        this.measureFontLoading();
        
        // Measure image loading performance
        this.measureImageLoading();
    }

    measureTimeToInteractive() {
        // Simple TTI approximation
        window.addEventListener('load', () => {
            const navigation = performance.getEntriesByType('navigation')[0];
            if (navigation) {
                this.metrics.tti = Math.round(navigation.domInteractive - navigation.fetchStart);
                this.logMetric('TTI (approx)', this.metrics.tti, 'ms');
            }
        });
    }

    measureFontLoading() {
        if ('fonts' in document) {
            const startTime = performance.now();
            document.fonts.ready.then(() => {
                const fontLoadTime = Math.round(performance.now() - startTime);
                this.metrics.fontLoadTime = fontLoadTime;
                this.logMetric('Font Load Time', fontLoadTime, 'ms');
            });
        }
    }

    measureImageLoading() {
        const images = document.querySelectorAll('img');
        let loadedImages = 0;
        const totalImages = images.length;
        const startTime = performance.now();

        if (totalImages === 0) return;

        images.forEach((img) => {
            if (img.complete) {
                loadedImages++;
            } else {
                img.addEventListener('load', () => {
                    loadedImages++;
                    if (loadedImages === totalImages) {
                        const imageLoadTime = Math.round(performance.now() - startTime);
                        this.metrics.imageLoadTime = imageLoadTime;
                        this.logMetric('All Images Load Time', imageLoadTime, 'ms');
                    }
                });
            }
        });

        if (loadedImages === totalImages) {
            this.metrics.imageLoadTime = 0;
            this.logMetric('All Images Load Time', 0, 'ms (cached)');
        }
    }

    logMetric(name, value, unit) {
        const color = this.getMetricColor(name, value);
        console.log(
            `%c📊 ${name}: ${value}${unit}`,
            `color: ${color}; font-weight: bold;`
        );
    }

    getMetricColor(name, value) {
        // Color coding based on performance thresholds
        if (name === 'LCP') {
            return value <= 2500 ? '#22c55e' : value <= 4000 ? '#f59e0b' : '#ef4444';
        }
        if (name === 'FID') {
            return value <= 100 ? '#22c55e' : value <= 300 ? '#f59e0b' : '#ef4444';
        }
        if (name === 'CLS') {
            return value <= 0.1 ? '#22c55e' : value <= 0.25 ? '#f59e0b' : '#ef4444';
        }
        if (name === 'FCP') {
            return value <= 1800 ? '#22c55e' : value <= 3000 ? '#f59e0b' : '#ef4444';
        }
        if (name === 'TTFB') {
            return value <= 800 ? '#22c55e' : value <= 1800 ? '#f59e0b' : '#ef4444';
        }
        return '#3b82f6';
    }

    reportMetrics() {
        console.group('🚀 Performance Report');
        console.log('Core Web Vitals:', {
            LCP: this.metrics.lcp ? `${this.metrics.lcp}ms` : 'Not measured',
            FID: this.metrics.fid ? `${this.metrics.fid}ms` : 'Not measured',
            CLS: this.metrics.cls ? this.metrics.cls : 'Not measured',
            FCP: this.metrics.fcp ? `${this.metrics.fcp}ms` : 'Not measured',
            TTFB: this.metrics.ttfb ? `${this.metrics.ttfb}ms` : 'Not measured'
        });
        
        if (this.metrics.navigationTiming) {
            console.log('Navigation Timing:', this.metrics.navigationTiming);
        }
        
        if (this.metrics.resources) {
            console.log('Resource Loading:', this.metrics.resources);
        }
        
        if (this.metrics.longTasks && this.metrics.longTasks.length > 0) {
            console.warn('Long Tasks Detected:', this.metrics.longTasks);
        }
        
        console.groupEnd();

        // Send metrics to analytics (if configured)
        this.sendToAnalytics();
    }

    sendToAnalytics() {
        // This would typically send to your analytics service
        // For now, we'll just store in localStorage for debugging
        try {
            const performanceData = {
                timestamp: new Date().toISOString(),
                url: window.location.href,
                userAgent: navigator.userAgent,
                metrics: this.metrics
            };
            
            localStorage.setItem('performance_metrics', JSON.stringify(performanceData));
            
            // You could also send to your backend API here
            // fetch('/api/performance-metrics', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify(performanceData)
            // });
        } catch (e) {
            console.warn('Could not store performance metrics:', e);
        }
    }

    // Public method to get current metrics
    getMetrics() {
        return this.metrics;
    }

    // Clean up observers
    disconnect() {
        this.observers.forEach(observer => observer.disconnect());
        this.observers = [];
    }
}

// Initialize performance monitoring
const performanceMonitor = new PerformanceMonitor();

// Make it globally available for debugging
window.performanceMonitor = performanceMonitor;

// Export for module usage
export default PerformanceMonitor;