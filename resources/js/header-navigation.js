/**
 * Enhanced Header and Navigation System
 * Implements improved search UX, mobile animations, accessibility, and breadcrumbs
 */

class EnhancedHeaderNavigation {
    constructor() {
        this.isSearchFocused = false;
        this.searchSuggestions = [];
        this.searchTimeout = null;
        this.isScrolled = false;
        this.lastScrollY = 0;
        this.init();
    }

    init() {
        this.setupScrollEffects();
        this.setupEnhancedSearch();
        this.setupCategoryDropdown();
        this.setupMobileNavigation();
        this.setupKeyboardNavigation();
        this.setupAccessibility();
        this.setupBreadcrumbs();
    }

    setupScrollEffects() {
        const header = document.querySelector('.header-enhanced');
        if (!header) return;

        let ticking = false;

        const updateHeader = () => {
            const scrollY = window.scrollY;
            
            if (scrollY > 50 && !this.isScrolled) {
                this.isScrolled = true;
                header.classList.add('scrolled');
            } else if (scrollY <= 50 && this.isScrolled) {
                this.isScrolled = false;
                header.classList.remove('scrolled');
            }

            this.lastScrollY = scrollY;
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }, { passive: true });
    }

    setupEnhancedSearch() {
        const searchInput = document.querySelector('.search-input');
        const searchForm = document.querySelector('.search-form');
        const suggestionsContainer = this.createSuggestionsContainer();

        if (!searchInput || !searchForm) return;

        // Insert suggestions container
        searchForm.appendChild(suggestionsContainer);

        // Enhanced search input handling
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }

            if (query.length >= 2) {
                this.searchTimeout = setTimeout(() => {
                    this.fetchSearchSuggestions(query);
                }, 300);
            } else {
                this.hideSuggestions();
            }
        });

        // Focus and blur handling
        searchInput.addEventListener('focus', () => {
            this.isSearchFocused = true;
            searchInput.parentElement.classList.add('focused');
        });

        searchInput.addEventListener('blur', (e) => {
            // Delay hiding suggestions to allow clicking
            setTimeout(() => {
                this.isSearchFocused = false;
                searchInput.parentElement.classList.remove('focused');
                this.hideSuggestions();
            }, 200);
        });

        // Keyboard navigation for suggestions
        searchInput.addEventListener('keydown', (e) => {
            this.handleSearchKeydown(e);
        });

        // Mobile search handling
        this.setupMobileSearch();
    }

    createSuggestionsContainer() {
        const container = document.createElement('div');
        container.className = 'search-suggestions';
        container.setAttribute('role', 'listbox');
        container.setAttribute('aria-label', 'Search suggestions');
        return container;
    }

    async fetchSearchSuggestions(query) {
        try {
            // Simulate API call - replace with actual endpoint
            const suggestions = await this.getSearchSuggestions(query);
            this.displaySuggestions(suggestions);
        } catch (error) {
            console.error('Error fetching search suggestions:', error);
        }
    }

    async getSearchSuggestions(query) {
        // Mock suggestions - replace with actual API call
        const mockSuggestions = [
            { type: 'article', text: `${query} terbaru`, icon: 'document' },
            { type: 'category', text: `Kategori: ${query}`, icon: 'folder' },
            { type: 'tag', text: `Tag: ${query}`, icon: 'tag' },
            { type: 'author', text: `Penulis: ${query}`, icon: 'user' }
        ];

        return new Promise(resolve => {
            setTimeout(() => resolve(mockSuggestions), 100);
        });
    }

    displaySuggestions(suggestions) {
        const container = document.querySelector('.search-suggestions');
        if (!container) return;

        container.innerHTML = '';

        suggestions.forEach((suggestion, index) => {
            const item = document.createElement('div');
            item.className = 'search-suggestion-item';
            item.setAttribute('role', 'option');
            item.setAttribute('data-index', index);
            
            item.innerHTML = `
                <svg class="search-suggestion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    ${this.getSuggestionIcon(suggestion.type)}
                </svg>
                <span class="search-suggestion-text">${suggestion.text}</span>
            `;

            item.addEventListener('click', () => {
                this.selectSuggestion(suggestion);
            });

            container.appendChild(item);
        });

        this.showSuggestions();
    }

    getSuggestionIcon(type) {
        const icons = {
            article: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>',
            category: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>',
            tag: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>',
            user: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>'
        };
        return icons[type] || icons.article;
    }

    showSuggestions() {
        const container = document.querySelector('.search-suggestions');
        if (container) {
            container.classList.add('show');
        }
    }

    hideSuggestions() {
        const container = document.querySelector('.search-suggestions');
        if (container) {
            container.classList.remove('show');
        }
    }

    selectSuggestion(suggestion) {
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.value = suggestion.text;
            searchInput.form.submit();
        }
    }

    handleSearchKeydown(e) {
        const suggestions = document.querySelectorAll('.search-suggestion-item');
        const currentActive = document.querySelector('.search-suggestion-item.active');
        let activeIndex = currentActive ? parseInt(currentActive.dataset.index) : -1;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                activeIndex = Math.min(activeIndex + 1, suggestions.length - 1);
                this.setActiveSuggestion(activeIndex);
                break;
            case 'ArrowUp':
                e.preventDefault();
                activeIndex = Math.max(activeIndex - 1, -1);
                this.setActiveSuggestion(activeIndex);
                break;
            case 'Enter':
                if (currentActive) {
                    e.preventDefault();
                    currentActive.click();
                }
                break;
            case 'Escape':
                this.hideSuggestions();
                e.target.blur();
                break;
        }
    }

    setActiveSuggestion(index) {
        const suggestions = document.querySelectorAll('.search-suggestion-item');
        suggestions.forEach((item, i) => {
            if (i === index) {
                item.classList.add('active');
                item.setAttribute('aria-selected', 'true');
            } else {
                item.classList.remove('active');
                item.setAttribute('aria-selected', 'false');
            }
        });
    }

    setupMobileSearch() {
        const mobileSearchInput = document.querySelector('.mobile-search-input');
        if (!mobileSearchInput) return;

        mobileSearchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                // Add mobile search suggestions if needed
                this.handleMobileSearchInput(query);
            }
        });
    }

    handleMobileSearchInput(query) {
        // Implement mobile-specific search handling
        console.log('Mobile search:', query);
    }

    setupCategoryDropdown() {
        const dropdown = document.querySelector('.category-dropdown');
        if (!dropdown) return;

        const button = dropdown.querySelector('.category-button');
        const menu = dropdown.querySelector('.category-dropdown-menu');

        if (!button || !menu) return;

        button.addEventListener('click', (e) => {
            e.preventDefault();
            this.toggleCategoryDropdown(dropdown);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                this.closeCategoryDropdown(dropdown);
            }
        });

        // Keyboard navigation
        button.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.toggleCategoryDropdown(dropdown);
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.openCategoryDropdown(dropdown);
                const firstItem = menu.querySelector('.category-dropdown-item');
                if (firstItem) firstItem.focus();
            }
        });

        // Menu item keyboard navigation
        const menuItems = menu.querySelectorAll('.category-dropdown-item');
        menuItems.forEach((item, index) => {
            item.addEventListener('keydown', (e) => {
                switch (e.key) {
                    case 'ArrowDown':
                        e.preventDefault();
                        const nextItem = menuItems[index + 1];
                        if (nextItem) nextItem.focus();
                        break;
                    case 'ArrowUp':
                        e.preventDefault();
                        const prevItem = menuItems[index - 1];
                        if (prevItem) {
                            prevItem.focus();
                        } else {
                            button.focus();
                        }
                        break;
                    case 'Escape':
                        this.closeCategoryDropdown(dropdown);
                        button.focus();
                        break;
                }
            });
        });
    }

    toggleCategoryDropdown(dropdown) {
        if (dropdown.classList.contains('open')) {
            this.closeCategoryDropdown(dropdown);
        } else {
            this.openCategoryDropdown(dropdown);
        }
    }

    openCategoryDropdown(dropdown) {
        dropdown.classList.add('open');
        const button = dropdown.querySelector('.category-button');
        if (button) {
            button.setAttribute('aria-expanded', 'true');
        }
    }

    closeCategoryDropdown(dropdown) {
        dropdown.classList.remove('open');
        const button = dropdown.querySelector('.category-button');
        if (button) {
            button.setAttribute('aria-expanded', 'false');
        }
    }

    setupMobileNavigation() {
        const menuButton = document.querySelector('.mobile-menu-button');
        const closeButton = document.querySelector('.mobile-nav-close');
        const overlay = document.querySelector('.mobile-nav-overlay');
        const nav = document.querySelector('.mobile-nav');

        if (!menuButton || !nav) return;

        menuButton.addEventListener('click', (e) => {
            e.preventDefault();
            this.openMobileNav();
        });

        if (closeButton) {
            closeButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.closeMobileNav();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                this.closeMobileNav();
            });
        }

        // Close on nav link click
        const navLinks = nav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                this.closeMobileNav();
            });
        });

        // Handle swipe gestures
        this.setupMobileNavSwipe(nav);
    }

    openMobileNav() {
        const nav = document.querySelector('.mobile-nav');
        const overlay = document.querySelector('.mobile-nav-overlay');
        const menuButton = document.querySelector('.mobile-menu-button');

        if (nav) nav.classList.add('show');
        if (overlay) overlay.classList.add('show');
        if (menuButton) menuButton.setAttribute('aria-expanded', 'true');

        // Prevent body scroll
        document.body.style.overflow = 'hidden';

        // Focus management
        setTimeout(() => {
            const firstFocusable = nav.querySelector('button, a, input');
            if (firstFocusable) firstFocusable.focus();
        }, 300);

        this.announceToScreenReader('Menu opened');
    }

    closeMobileNav() {
        const nav = document.querySelector('.mobile-nav');
        const overlay = document.querySelector('.mobile-nav-overlay');
        const menuButton = document.querySelector('.mobile-menu-button');

        if (nav) nav.classList.remove('show');
        if (overlay) overlay.classList.remove('show');
        if (menuButton) menuButton.setAttribute('aria-expanded', 'false');

        // Restore body scroll
        document.body.style.overflow = '';

        // Restore focus
        if (menuButton) menuButton.focus();

        this.announceToScreenReader('Menu closed');
    }

    setupMobileNavSwipe(nav) {
        let startX = 0;
        let startY = 0;

        nav.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true });

        nav.addEventListener('touchmove', (e) => {
            const currentX = e.touches[0].clientX;
            const currentY = e.touches[0].clientY;
            const deltaX = currentX - startX;
            const deltaY = Math.abs(currentY - startY);

            // Only handle horizontal swipes
            if (deltaY > 50) return;

            // Swipe right to close
            if (deltaX > 50) {
                this.closeMobileNav();
            }
        }, { passive: true });
    }

    setupKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            // Global keyboard shortcuts
            switch (e.key) {
                case 'Escape':
                    // Close any open dropdowns or mobile nav
                    this.closeCategoryDropdown(document.querySelector('.category-dropdown'));
                    this.closeMobileNav();
                    this.hideSuggestions();
                    break;
                case '/':
                    // Focus search (like GitHub)
                    if (!e.target.matches('input, textarea')) {
                        e.preventDefault();
                        const searchInput = document.querySelector('.search-input');
                        if (searchInput) searchInput.focus();
                    }
                    break;
            }
        });

        // Tab trap for mobile navigation
        const nav = document.querySelector('.mobile-nav');
        if (nav) {
            nav.addEventListener('keydown', (e) => {
                if (e.key === 'Tab' && nav.classList.contains('show')) {
                    this.trapFocus(e, nav);
                }
            });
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

    setupAccessibility() {
        // Enhance focus indicators
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-navigation');
            }
        });

        document.addEventListener('mousedown', () => {
            document.body.classList.remove('keyboard-navigation');
        });

        // Announce dynamic content changes
        this.setupAriaLiveRegions();
    }

    setupAriaLiveRegions() {
        // Create aria-live region for announcements
        const liveRegion = document.createElement('div');
        liveRegion.setAttribute('aria-live', 'polite');
        liveRegion.setAttribute('aria-atomic', 'true');
        liveRegion.className = 'sr-only';
        liveRegion.id = 'aria-live-region';
        document.body.appendChild(liveRegion);
    }

    announceToScreenReader(message) {
        const liveRegion = document.getElementById('aria-live-region');
        if (liveRegion) {
            liveRegion.textContent = message;
            setTimeout(() => {
                liveRegion.textContent = '';
            }, 1000);
        }
    }

    setupBreadcrumbs() {
        // Enhanced breadcrumb functionality
        const breadcrumbs = document.querySelectorAll('.breadcrumb-nav');
        breadcrumbs.forEach(breadcrumb => {
            this.enhanceBreadcrumb(breadcrumb);
        });
    }

    enhanceBreadcrumb(breadcrumb) {
        // Add structured data for breadcrumbs
        const items = breadcrumb.querySelectorAll('.breadcrumb-item');
        const structuredData = {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": []
        };

        items.forEach((item, index) => {
            const link = item.querySelector('a');
            if (link) {
                structuredData.itemListElement.push({
                    "@type": "ListItem",
                    "position": index + 1,
                    "name": link.textContent.trim(),
                    "item": link.href
                });
            }
        });

        // Add structured data to page
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.textContent = JSON.stringify(structuredData);
        document.head.appendChild(script);
    }
}

/**
 * Search Enhancement Class
 * Provides advanced search functionality
 */
class SearchEnhancement {
    constructor() {
        this.searchHistory = this.loadSearchHistory();
        this.init();
    }

    init() {
        this.setupSearchHistory();
        this.setupSearchFilters();
        this.setupSearchAnalytics();
    }

    setupSearchHistory() {
        const searchForms = document.querySelectorAll('form[action*="search"]');
        searchForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const query = form.querySelector('input[name="q"]')?.value?.trim();
                if (query) {
                    this.addToSearchHistory(query);
                }
            });
        });
    }

    addToSearchHistory(query) {
        if (!this.searchHistory.includes(query)) {
            this.searchHistory.unshift(query);
            this.searchHistory = this.searchHistory.slice(0, 10); // Keep last 10 searches
            this.saveSearchHistory();
        }
    }

    loadSearchHistory() {
        try {
            return JSON.parse(localStorage.getItem('searchHistory') || '[]');
        } catch {
            return [];
        }
    }

    saveSearchHistory() {
        try {
            localStorage.setItem('searchHistory', JSON.stringify(this.searchHistory));
        } catch {
            // Handle storage errors silently
        }
    }

    setupSearchFilters() {
        // Enhanced search filtering functionality
        const filterButtons = document.querySelectorAll('.search-filter');
        filterButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.handleFilterClick(e);
            });
        });
    }

    handleFilterClick(e) {
        const button = e.target;
        const filter = button.dataset.filter;
        const isActive = button.classList.contains('active');

        if (isActive) {
            button.classList.remove('active');
            this.removeFilter(filter);
        } else {
            button.classList.add('active');
            this.addFilter(filter);
        }
    }

    addFilter(filter) {
        // Add filter to current search
        const url = new URL(window.location);
        const currentFilters = url.searchParams.get('filters')?.split(',') || [];
        if (!currentFilters.includes(filter)) {
            currentFilters.push(filter);
            url.searchParams.set('filters', currentFilters.join(','));
            window.history.pushState({}, '', url);
        }
    }

    removeFilter(filter) {
        // Remove filter from current search
        const url = new URL(window.location);
        const currentFilters = url.searchParams.get('filters')?.split(',') || [];
        const updatedFilters = currentFilters.filter(f => f !== filter);
        
        if (updatedFilters.length > 0) {
            url.searchParams.set('filters', updatedFilters.join(','));
        } else {
            url.searchParams.delete('filters');
        }
        
        window.history.pushState({}, '', url);
    }

    setupSearchAnalytics() {
        // Track search interactions for analytics
        document.addEventListener('search-performed', (e) => {
            this.trackSearchEvent(e.detail);
        });
    }

    trackSearchEvent(data) {
        // Send search analytics data
        if (typeof gtag !== 'undefined') {
            gtag('event', 'search', {
                search_term: data.query,
                search_results: data.results_count
            });
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new EnhancedHeaderNavigation();
    new SearchEnhancement();
});

// Handle resize events
window.addEventListener('resize', () => {
    // Close mobile nav on resize to desktop
    if (window.innerWidth >= 768) {
        const nav = document.querySelector('.mobile-nav');
        const overlay = document.querySelector('.mobile-nav-overlay');
        if (nav?.classList.contains('show')) {
            nav.classList.remove('show');
            overlay?.classList.remove('show');
            document.body.style.overflow = '';
        }
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        EnhancedHeaderNavigation,
        SearchEnhancement
    };
}