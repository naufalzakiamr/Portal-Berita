/**
 * Dark Mode Implementation
 * Handles system preference detection, manual toggle, and persistence
 */

class DarkModeManager {
    constructor() {
        this.storageKey = 'theme-preference';
        this.darkClass = 'dark';
        this.loadingClass = 'dark-loading';
        
        // Initialize theme on page load
        this.init();
        
        // Bind event listeners
        this.bindEvents();
    }

    /**
     * Initialize dark mode based on stored preference or system preference
     */
    init() {
        // Add loading class to prevent flash of unstyled content
        document.documentElement.classList.add(this.loadingClass);
        
        const storedTheme = this.getStoredTheme();
        const systemPrefersDark = this.getSystemPreference();
        
        // Determine initial theme
        const shouldUseDark = storedTheme === 'dark' || 
                             (storedTheme === null && systemPrefersDark);
        
        // Apply theme immediately
        this.setTheme(shouldUseDark ? 'dark' : 'light', false);
        
        // Remove loading class after a brief delay
        setTimeout(() => {
            document.documentElement.classList.remove(this.loadingClass);
        }, 50);
        
        // Update toggle button state
        this.updateToggleButton();
        
        console.log('Dark mode initialized:', shouldUseDark ? 'dark' : 'light');
    }

    /**
     * Get stored theme preference from localStorage
     */
    getStoredTheme() {
        try {
            return localStorage.getItem(this.storageKey);
        } catch (error) {
            console.warn('Unable to access localStorage for theme preference:', error);
            return null;
        }
    }

    /**
     * Store theme preference in localStorage
     */
    setStoredTheme(theme) {
        try {
            localStorage.setItem(this.storageKey, theme);
        } catch (error) {
            console.warn('Unable to store theme preference:', error);
        }
    }

    /**
     * Get system color scheme preference
     */
    getSystemPreference() {
        return window.matchMedia && 
               window.matchMedia('(prefers-color-scheme: dark)').matches;
    }

    /**
     * Check if dark mode is currently active
     */
    isDarkMode() {
        return document.documentElement.classList.contains(this.darkClass);
    }

    /**
     * Set theme (light or dark)
     */
    setTheme(theme, store = true) {
        const isDark = theme === 'dark';
        
        if (isDark) {
            document.documentElement.classList.add(this.darkClass);
        } else {
            document.documentElement.classList.remove(this.darkClass);
        }
        
        // Store preference
        if (store) {
            this.setStoredTheme(theme);
        }
        
        // Update meta theme-color for mobile browsers
        this.updateMetaThemeColor(isDark);
        
        // Dispatch custom event for other components
        this.dispatchThemeChangeEvent(theme);
        
        // Update toggle button
        this.updateToggleButton();
    }

    /**
     * Toggle between light and dark themes
     */
    toggleTheme() {
        const currentTheme = this.isDarkMode() ? 'dark' : 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        this.setTheme(newTheme);
        
        // Provide haptic feedback on supported devices
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
        
        console.log('Theme toggled to:', newTheme);
    }

    /**
     * Update meta theme-color for mobile browsers
     */
    updateMetaThemeColor(isDark) {
        let metaThemeColor = document.querySelector('meta[name="theme-color"]');
        
        if (!metaThemeColor) {
            metaThemeColor = document.createElement('meta');
            metaThemeColor.name = 'theme-color';
            document.head.appendChild(metaThemeColor);
        }
        
        // Set appropriate theme color
        metaThemeColor.content = isDark ? '#111827' : '#ffffff';
    }

    /**
     * Dispatch custom theme change event
     */
    dispatchThemeChangeEvent(theme) {
        const event = new CustomEvent('themechange', {
            detail: { theme, isDark: theme === 'dark' }
        });
        document.dispatchEvent(event);
    }

    /**
     * Update toggle button state and tooltip
     */
    updateToggleButton() {
        const toggleButton = document.getElementById('theme-toggle');
        const tooltipText = document.getElementById('tooltip-text');
        
        if (toggleButton) {
            const isDark = this.isDarkMode();
            const newLabel = isDark ? 'Switch to light mode' : 'Switch to dark mode';
            const newTitle = isDark ? 'Switch to light mode' : 'Switch to dark mode';
            
            toggleButton.setAttribute('aria-label', newLabel);
            toggleButton.setAttribute('title', newTitle);
            
            if (tooltipText) {
                tooltipText.textContent = newLabel;
            }
        }
    }

    /**
     * Bind event listeners
     */
    bindEvents() {
        // Toggle button click
        document.addEventListener('click', (e) => {
            if (e.target.closest('#theme-toggle')) {
                e.preventDefault();
                this.toggleTheme();
            }
        });

        // Keyboard support for toggle button
        document.addEventListener('keydown', (e) => {
            const toggleButton = e.target.closest('#theme-toggle');
            if (toggleButton && (e.key === 'Enter' || e.key === ' ')) {
                e.preventDefault();
                this.toggleTheme();
            }
        });

        // Listen for system theme changes
        if (window.matchMedia) {
            const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            
            // Modern browsers
            if (mediaQuery.addEventListener) {
                mediaQuery.addEventListener('change', (e) => {
                    // Only auto-switch if user hasn't set a manual preference
                    if (this.getStoredTheme() === null) {
                        this.setTheme(e.matches ? 'dark' : 'light', false);
                    }
                });
            } 
            // Older browsers
            else if (mediaQuery.addListener) {
                mediaQuery.addListener((e) => {
                    if (this.getStoredTheme() === null) {
                        this.setTheme(e.matches ? 'dark' : 'light', false);
                    }
                });
            }
        }

        // Handle page visibility changes (for better performance)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.updateToggleButton();
            }
        });
    }

    /**
     * Reset theme to system preference
     */
    resetToSystemPreference() {
        // Clear stored preference
        try {
            localStorage.removeItem(this.storageKey);
        } catch (error) {
            console.warn('Unable to clear theme preference:', error);
        }
        
        // Apply system preference
        const systemPrefersDark = this.getSystemPreference();
        this.setTheme(systemPrefersDark ? 'dark' : 'light', false);
        
        console.log('Theme reset to system preference:', systemPrefersDark ? 'dark' : 'light');
    }

    /**
     * Get current theme info
     */
    getThemeInfo() {
        return {
            current: this.isDarkMode() ? 'dark' : 'light',
            stored: this.getStoredTheme(),
            system: this.getSystemPreference() ? 'dark' : 'light',
            isSystemDefault: this.getStoredTheme() === null
        };
    }
}

// Initialize dark mode when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.darkModeManager = new DarkModeManager();
    });
} else {
    window.darkModeManager = new DarkModeManager();
}

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DarkModeManager;
}

// Add utility functions to window for console debugging
window.toggleTheme = () => window.darkModeManager?.toggleTheme();
window.resetTheme = () => window.darkModeManager?.resetToSystemPreference();
window.getThemeInfo = () => window.darkModeManager?.getThemeInfo();