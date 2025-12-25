/**
 * Mobile Navigation Component
 * Handles mobile menu interactions, touch gestures, and responsive behavior
 */

class MobileNavigation {
    constructor() {
        this.isOpen = false;
        this.touchStartX = 0;
        this.touchStartY = 0;
        this.swipeThreshold = 50;
        this.init();
    }

    init() {
        this.bindEvents();
        this.setupSwipeGestures();
        this.setupKeyboardNavigation();
        this.setupFocusManagement();
    }

    bindEvents() {
        // Mobile menu toggle
        const menuButton = document.querySelector('.mobile-menu-button');
        const closeButton = document.querySelector('.mobile-nav-close');
        const overlay = document.getElementById('mobile-overlay');
        const nav = document.getElementById('mobile-navigation');

        if (menuButton) {
            menuButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMenu();
            });
        }

        if (closeButton) {
            closeButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.closeMenu();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                this.closeMenu();
            });
        }

        // Close menu when clicking nav links
        if (nav) {
            const navLinks = nav.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    this.closeMenu();
                });
            });
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && this.isOpen) {
                this.closeMenu();
            }
        });

        // Handle orientation change
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                if (this.isOpen) {
                    this.adjustMenuHeight();
                }
            }, 100);
        });
    }

    setupSwipeGestures() {
        const nav = document.querySelector('.mobile-nav');
        if (!nav) return;

        nav.addEventListener('touchstart', (e) => {
            this.touchStartX = e.touches[0].clientX;
            this.touchStartY = e.touches[0].clientY;
        }, { passive: true });

        nav.addEventListener('touchmove', (e) => {
            if (!this.isOpen) return;

            const touchX = e.touches[0].clientX;
            const touchY = e.touches[0].clientY;
            const deltaX = touchX - this.touchStartX;
            const deltaY = Math.abs(touchY - this.touchStartY);

            // Only handle horizontal swipes
            if (deltaY > 50) return;

            // Swipe left to close
            if (deltaX < -this.swipeThreshold) {
                this.closeMenu();
            }
        }, { passive: true });
    }

    setupKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) {
                this.closeMenu();
            }
        });

        // Trap focus within mobile menu when open
        const nav = document.querySelector('.mobile-nav');
        if (nav) {
            nav.addEventListener('keydown', (e) => {
                if (!this.isOpen) return;

                if (e.key === 'Tab') {
                    this.trapFocus(e, nav);
                }
            });
        }
    }

    setupFocusManagement() {
        // Store the element that triggered the menu
        const menuButton = document.querySelector('.mobile-menu-button');
        if (menuButton) {
            menuButton.addEventListener('click', () => {
                this.lastFocusedElement = document.activeElement;
            });
        }
    }

    toggleMenu() {
        if (this.isOpen) {
            this.closeMenu();
        } else {
            this.openMenu();
        }
    }

    openMenu() {
        const nav = document.getElementById('mobile-navigation');
        const overlay = document.getElementById('mobile-overlay');
        const menuButton = document.querySelector('.mobile-menu-button');
        const body = document.body;

        if (!nav || !overlay) return;

        this.isOpen = true;

        // Show overlay
        overlay.classList.remove('hidden');
        
        // Animate menu in
        setTimeout(() => {
            nav.style.transform = 'translateX(0)';
        }, 10);

        // Update button state
        if (menuButton) {
            menuButton.setAttribute('aria-expanded', 'true');
        }

        // Prevent body scroll
        body.style.overflow = 'hidden';

        // Focus management
        setTimeout(() => {
            const firstFocusable = nav.querySelector('button, a, input');
            if (firstFocusable) {
                firstFocusable.focus();
            }
        }, 300);

        // Announce to screen readers
        this.announceToScreenReader('Menu opened');
    }

    closeMenu() {
        const nav = document.getElementById('mobile-navigation');
        const overlay = document.getElementById('mobile-overlay');
        const menuButton = document.querySelector('.mobile-menu-button');
        const body = document.body;

        if (!nav || !overlay) return;

        this.isOpen = false;

        // Animate menu out
        nav.style.transform = 'translateX(100%)';
        
        // Hide overlay after animation
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 300);

        // Update button state
        if (menuButton) {
            menuButton.setAttribute('aria-expanded', 'false');
        }

        // Restore body scroll
        body.style.overflow = '';

        // Restore focus
        if (this.lastFocusedElement) {
            this.lastFocusedElement.focus();
        }

        // Announce to screen readers
        this.announceToScreenReader('Menu closed');
    }

    adjustMenuHeight() {
        const nav = document.querySelector('.mobile-nav');
        if (nav) {
            nav.style.height = `${window.innerHeight}px`;
        }
    }

    trapFocus(e, container) {
        const focusableElements = container.querySelectorAll(
            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        const firstFocusable = focusableElements[0];
        const lastFocusable = focusableElements[focusableElements.length - 1];

        if (e.shiftKey) {
            if (document.activeElement === firstFocusable) {
                e.preventDefault();
                lastFocusable.focus();
            }
        } else {
            if (document.activeElement === lastFocusable) {
                e.preventDefault();
                firstFocusable.focus();
            }
        }
    }

    announceToScreenReader(message) {
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = message;
        
        document.body.appendChild(announcement);
        
        setTimeout(() => {
            document.body.removeChild(announcement);
        }, 1000);
    }
}

/**
 * Mobile Touch Optimization
 * Improves touch interactions and prevents common mobile issues
 */
class MobileTouchOptimization {
    constructor() {
        this.init();
    }

    init() {
        this.preventZoomOnInputFocus();
        this.optimizeTouchTargets();
        this.handleTouchFeedback();
        this.preventScrollBounce();
    }

    preventZoomOnInputFocus() {
        // Prevent zoom on input focus for iOS
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.style.fontSize === '' || parseFloat(input.style.fontSize) < 16) {
                input.style.fontSize = '16px';
            }
        });
    }

    optimizeTouchTargets() {
        // Ensure minimum touch target size
        const touchElements = document.querySelectorAll('button, a, input, select, textarea');
        touchElements.forEach(element => {
            const rect = element.getBoundingClientRect();
            if (rect.height < 44 || rect.width < 44) {
                element.style.minHeight = '44px';
                element.style.minWidth = '44px';
                element.style.display = 'inline-flex';
                element.style.alignItems = 'center';
                element.style.justifyContent = 'center';
            }
        });
    }

    handleTouchFeedback() {
        // Add touch feedback for better UX
        const touchElements = document.querySelectorAll('.mobile-button, .mobile-link, .mobile-nav-item');
        
        touchElements.forEach(element => {
            element.addEventListener('touchstart', () => {
                element.classList.add('is-pressed');
            }, { passive: true });

            element.addEventListener('touchend', () => {
                setTimeout(() => {
                    element.classList.remove('is-pressed');
                }, 150);
            }, { passive: true });

            element.addEventListener('touchcancel', () => {
                element.classList.remove('is-pressed');
            }, { passive: true });
        });
    }

    preventScrollBounce() {
        // Prevent overscroll bounce on iOS
        document.addEventListener('touchmove', (e) => {
            const target = e.target;
            const scrollable = target.closest('.mobile-nav, .scrollable');
            
            if (!scrollable) {
                e.preventDefault();
            }
        }, { passive: false });
    }
}

/**
 * Mobile Performance Monitor
 * Monitors and optimizes performance on mobile devices
 */
class MobilePerformanceMonitor {
    constructor() {
        this.init();
    }

    init() {
        this.optimizeImages();
        this.lazyLoadContent();
        this.monitorViewportChanges();
        this.optimizeAnimations();
    }

    optimizeImages() {
        // Optimize images for mobile viewports
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            if (!img.loading) {
                img.loading = 'lazy';
            }
            
            // Add mobile-specific srcset if not present
            if (!img.srcset && img.src) {
                const src = img.src;
                const extension = src.split('.').pop();
                const baseName = src.replace(`.${extension}`, '');
                
                // Generate responsive srcset
                img.srcset = `
                    ${baseName}-320.${extension} 320w,
                    ${baseName}-640.${extension} 640w,
                    ${baseName}-1024.${extension} 1024w
                `;
                img.sizes = '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw';
            }
        });
    }

    lazyLoadContent() {
        // Implement intersection observer for lazy loading
        if ('IntersectionObserver' in window) {
            const lazyElements = document.querySelectorAll('.lazy-load');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const element = entry.target;
                        element.classList.add('is-loaded');
                        observer.unobserve(element);
                    }
                });
            }, {
                rootMargin: '50px'
            });

            lazyElements.forEach(element => {
                observer.observe(element);
            });
        }
    }

    monitorViewportChanges() {
        // Monitor viewport changes for responsive adjustments
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                this.handleViewportChange();
            }, 250);
        });

        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.handleViewportChange();
            }, 100);
        });
    }

    handleViewportChange() {
        // Recalculate layouts and optimize for new viewport
        const event = new CustomEvent('mobileViewportChange', {
            detail: {
                width: window.innerWidth,
                height: window.innerHeight,
                orientation: screen.orientation?.angle || 0
            }
        });
        document.dispatchEvent(event);
    }

    optimizeAnimations() {
        // Reduce animations on low-end devices
        const isLowEndDevice = navigator.hardwareConcurrency <= 2 || 
                              navigator.deviceMemory <= 2;
        
        if (isLowEndDevice) {
            document.documentElement.classList.add('reduce-animations');
        }

        // Respect user's motion preferences
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('reduce-motion');
        }
    }
}

/**
 * Mobile Accessibility Enhancements
 * Improves accessibility for mobile users
 */
class MobileAccessibility {
    constructor() {
        this.init();
    }

    init() {
        this.enhanceFocusManagement();
        this.improveScreenReaderSupport();
        this.addTouchAccessibility();
        this.handleHighContrastMode();
    }

    enhanceFocusManagement() {
        // Improve focus visibility on mobile
        document.addEventListener('focusin', (e) => {
            const target = e.target;
            if (target.matches('input, textarea, select, button, a')) {
                target.classList.add('has-focus');
            }
        });

        document.addEventListener('focusout', (e) => {
            const target = e.target;
            target.classList.remove('has-focus');
        });
    }

    improveScreenReaderSupport() {
        // Add screen reader announcements for dynamic content
        const observer = new MutationObserver((mutations) => {
            mutations.forEach(mutation => {
                if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === Node.ELEMENT_NODE) {
                            this.announceNewContent(node);
                        }
                    });
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    announceNewContent(element) {
        // Announce new content to screen readers
        if (element.hasAttribute('data-announce')) {
            const message = element.getAttribute('data-announce');
            this.announceToScreenReader(message);
        }
    }

    addTouchAccessibility() {
        // Add touch accessibility features
        const touchElements = document.querySelectorAll('[role="button"], button, a');
        touchElements.forEach(element => {
            // Add touch feedback
            element.addEventListener('touchstart', () => {
                element.setAttribute('aria-pressed', 'true');
            }, { passive: true });

            element.addEventListener('touchend', () => {
                setTimeout(() => {
                    element.removeAttribute('aria-pressed');
                }, 100);
            }, { passive: true });
        });
    }

    handleHighContrastMode() {
        // Detect and handle high contrast mode
        if (window.matchMedia('(prefers-contrast: high)').matches) {
            document.documentElement.classList.add('high-contrast');
        }

        // Listen for changes
        window.matchMedia('(prefers-contrast: high)').addEventListener('change', (e) => {
            if (e.matches) {
                document.documentElement.classList.add('high-contrast');
            } else {
                document.documentElement.classList.remove('high-contrast');
            }
        });
    }

    announceToScreenReader(message) {
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = message;
        
        document.body.appendChild(announcement);
        
        setTimeout(() => {
            if (document.body.contains(announcement)) {
                document.body.removeChild(announcement);
            }
        }, 1000);
    }
}

// Initialize mobile components when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new MobileNavigation();
    new MobileTouchOptimization();
    new MobilePerformanceMonitor();
    new MobileAccessibility();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        MobileNavigation,
        MobileTouchOptimization,
        MobilePerformanceMonitor,
        MobileAccessibility
    };
}