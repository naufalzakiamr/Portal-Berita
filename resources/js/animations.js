/**
 * Animations and Micro-interactions JavaScript
 * Handles smooth animations, loading states, and user feedback
 */

class AnimationManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupIntersectionObserver();
        this.setupRippleEffects();
        this.setupLoadingStates();
        this.setupPageTransitions();
        this.setupScrollAnimations();
        this.setupHoverEffects();
        this.setupModalAnimations();
        this.setupFormAnimations();
    }

    /**
     * Setup Intersection Observer for scroll-triggered animations
     */
    setupIntersectionObserver() {
        if (!('IntersectionObserver' in window)) return;

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements that should animate on scroll
        const animateElements = document.querySelectorAll(
            '.article-card, .card, .btn, .badge, .alert'
        );
        
        animateElements.forEach(el => {
            if (!el.classList.contains('no-scroll-animation')) {
                observer.observe(el);
            }
        });

        // Staggered animations for lists
        const staggerContainers = document.querySelectorAll('.stagger-animation');
        staggerContainers.forEach(container => {
            const children = container.children;
            Array.from(children).forEach((child, index) => {
                child.style.animationDelay = `${index * 100}ms`;
            });
        });
    }

    /**
     * Setup ripple effects for buttons
     */
    setupRippleEffects() {
        const rippleButtons = document.querySelectorAll('.btn--ripple, .btn');
        
        rippleButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.createRipple(e, button);
            });
        });
    }

    createRipple(event, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
            z-index: 1;
        `;

        // Add ripple keyframes if not already added
        if (!document.querySelector('#ripple-keyframes')) {
            const style = document.createElement('style');
            style.id = 'ripple-keyframes';
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(2);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        element.style.position = 'relative';
        element.style.overflow = 'hidden';
        element.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    /**
     * Setup loading states and skeleton screens
     */
    setupLoadingStates() {
        // Auto-show loading states for forms
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                this.showLoadingState(form);
            });
        });

        // Setup skeleton loading for dynamic content
        this.setupSkeletonLoading();
    }

    showLoadingState(element) {
        const submitButton = element.querySelector('button[type="submit"], input[type="submit"]');
        if (submitButton) {
            const originalText = submitButton.textContent;
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <span class="loading-spinner loading-spinner--sm"></span>
                <span class="ml-2">Loading...</span>
            `;

            // Store original text for restoration
            submitButton.dataset.originalText = originalText;
        }
    }

    hideLoadingState(element) {
        const submitButton = element.querySelector('button[type="submit"], input[type="submit"]');
        if (submitButton && submitButton.dataset.originalText) {
            submitButton.disabled = false;
            submitButton.textContent = submitButton.dataset.originalText;
            delete submitButton.dataset.originalText;
        }
    }

    setupSkeletonLoading() {
        // Create skeleton placeholders for images while loading
        const images = document.querySelectorAll('img[data-src]');
        images.forEach(img => {
            const skeleton = document.createElement('div');
            skeleton.className = 'skeleton skeleton--image';
            skeleton.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
            `;

            img.parentElement.style.position = 'relative';
            img.parentElement.appendChild(skeleton);

            img.addEventListener('load', () => {
                skeleton.style.opacity = '0';
                setTimeout(() => skeleton.remove(), 300);
            });
        });
    }

    /**
     * Setup smooth page transitions
     */
    setupPageTransitions() {
        // Add page transition class to body
        document.body.classList.add('page-transition');

        // Handle navigation transitions
        const links = document.querySelectorAll('a[href^="/"]');
        links.forEach(link => {
            link.addEventListener('click', (e) => {
                if (link.target === '_blank') return;
                
                // Add transition out effect
                document.body.style.opacity = '0.8';
                document.body.style.transform = 'translateY(-10px)';
            });
        });

        // Handle back/forward navigation
        window.addEventListener('pageshow', () => {
            document.body.style.opacity = '1';
            document.body.style.transform = 'translateY(0)';
        });
    }

    /**
     * Setup scroll-based animations
     */
    setupScrollAnimations() {
        let ticking = false;

        const updateScrollAnimations = () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;

            // Parallax effect for hero sections
            const heroElements = document.querySelectorAll('.hero, .featured-section');
            heroElements.forEach(hero => {
                hero.style.transform = `translateY(${rate}px)`;
            });

            // Header background opacity based on scroll
            const header = document.querySelector('.header, header');
            if (header) {
                const opacity = Math.min(scrolled / 100, 1);
                header.style.backgroundColor = `rgba(255, 255, 255, ${opacity})`;
                header.style.backdropFilter = scrolled > 50 ? 'blur(10px)' : 'none';
            }

            ticking = false;
        };

        const requestScrollUpdate = () => {
            if (!ticking) {
                requestAnimationFrame(updateScrollAnimations);
                ticking = true;
            }
        };

        window.addEventListener('scroll', requestScrollUpdate, { passive: true });
    }

    /**
     * Setup enhanced hover effects
     */
    setupHoverEffects() {
        // Enhanced card hover effects
        const cards = document.querySelectorAll('.article-card, .card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                this.addHoverGlow(card);
            });

            card.addEventListener('mouseleave', () => {
                this.removeHoverGlow(card);
            });
        });

        // Button hover sound effect (optional)
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', () => {
                button.style.transform = 'translateY(-2px)';
            });

            button.addEventListener('mouseleave', () => {
                button.style.transform = 'translateY(0)';
            });
        });
    }

    addHoverGlow(element) {
        element.style.boxShadow = `
            0 20px 40px -12px rgba(0, 0, 0, 0.15),
            0 8px 16px -8px rgba(0, 0, 0, 0.1),
            0 0 0 1px rgba(59, 130, 246, 0.1)
        `;
    }

    removeHoverGlow(element) {
        element.style.boxShadow = '';
    }

    /**
     * Setup modal animations
     */
    setupModalAnimations() {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.closeModal(modal);
                }
            });
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const openModal = document.querySelector('.modal-overlay:not(.closing)');
                if (openModal) {
                    this.closeModal(openModal);
                }
            }
        });
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.style.display = 'flex';
            modal.classList.remove('closing');
            
            // Trigger animation
            requestAnimationFrame(() => {
                modal.classList.add('animate-fadeIn');
                const modalContent = modal.querySelector('.modal');
                if (modalContent) {
                    modalContent.classList.add('animate-scaleIn');
                }
            });

            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
    }

    closeModal(modal) {
        modal.classList.add('closing');
        const modalContent = modal.querySelector('.modal');
        
        if (modalContent) {
            modalContent.style.animation = 'modalOut 0.3s ease-out forwards';
        }
        
        modal.style.animation = 'modalOverlayOut 0.3s ease-out forwards';

        setTimeout(() => {
            modal.style.display = 'none';
            modal.classList.remove('closing');
            document.body.style.overflow = '';
        }, 300);
    }

    /**
     * Setup form animations
     */
    setupFormAnimations() {
        const inputs = document.querySelectorAll('.form-input, input, textarea, select');
        
        inputs.forEach(input => {
            // Focus animations
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('form-group--focused');
                this.animateLabel(input, 'focus');
            });

            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('form-group--focused');
                this.animateLabel(input, 'blur');
            });

            // Input validation animations
            input.addEventListener('invalid', () => {
                input.classList.add('animate-shake');
                setTimeout(() => input.classList.remove('animate-shake'), 820);
            });
        });
    }

    animateLabel(input, action) {
        const label = input.parentElement.querySelector('label');
        if (label) {
            if (action === 'focus' || input.value) {
                label.style.transform = 'translateY(-20px) scale(0.8)';
                label.style.color = 'var(--ds-color-primary-600)';
            } else {
                label.style.transform = 'translateY(0) scale(1)';
                label.style.color = '';
            }
        }
    }

    /**
     * Utility methods for external use
     */
    showToast(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast toast--${type} animate-fadeInRight`;
        toast.textContent = message;
        
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 9999;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        `;

        // Set background color based on type
        const colors = {
            info: 'var(--ds-color-info-500)',
            success: 'var(--ds-color-success-500)',
            warning: 'var(--ds-color-warning-500)',
            error: 'var(--ds-color-error-500)'
        };
        toast.style.backgroundColor = colors[type] || colors.info;

        document.body.appendChild(toast);

        // Auto remove
        setTimeout(() => {
            toast.classList.add('animate-fadeOut');
            setTimeout(() => toast.remove(), 300);
        }, duration);

        return toast;
    }

    showProgress(element, progress) {
        let progressBar = element.querySelector('.progress-bar');
        
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.className = 'progress-bar';
            progressBar.style.cssText = `
                position: absolute;
                bottom: 0;
                left: 0;
                height: 3px;
                background: linear-gradient(90deg, var(--ds-color-primary-500), var(--ds-color-secondary-500));
                transition: width 0.3s ease;
                border-radius: 0 0 8px 8px;
            `;
            element.style.position = 'relative';
            element.appendChild(progressBar);
        }

        progressBar.style.width = `${Math.max(0, Math.min(100, progress))}%`;

        if (progress >= 100) {
            setTimeout(() => progressBar.remove(), 500);
        }
    }

    // Performance monitoring
    measurePerformance(name, fn) {
        const start = performance.now();
        const result = fn();
        const end = performance.now();
        
        console.log(`Animation ${name} took ${end - start} milliseconds`);
        return result;
    }
}

// Initialize animation manager when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.animationManager = new AnimationManager();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AnimationManager;
}