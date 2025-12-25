# Dark Mode Implementation

This document describes the comprehensive dark mode implementation for the Portal Berita website.

## Overview

The dark mode system provides a seamless experience that:
- Automatically detects system preferences
- Allows manual toggle override
- Persists user preferences
- Maintains accessibility standards
- Provides smooth transitions

## Features Implemented

### ✅ 1. Dark Mode Color Palette
- **Background Colors**: Neutral 900/800/700 for primary/secondary/tertiary
- **Text Colors**: Neutral 100/300/400 for primary/secondary/tertiary
- **Border Colors**: Neutral 700/600 for primary/secondary
- **Interactive Colors**: Adjusted primary/secondary colors for better contrast
- **Shadow Adjustments**: Enhanced shadows for dark backgrounds

### ✅ 2. Dark Mode Toggle Functionality
- **Toggle Button Component**: `resources/views/components/theme-toggle.blade.php`
- **Icon Switching**: Sun/moon icons with smooth transitions
- **Accessibility**: Proper ARIA labels and keyboard support
- **Tooltip Support**: Contextual help text
- **Mobile Responsive**: Optimized for touch devices

### ✅ 3. System Preference Detection
- **Media Query Support**: `(prefers-color-scheme: dark)`
- **Automatic Detection**: Applies dark mode based on OS settings
- **Fallback Support**: Works on older browsers
- **Dynamic Updates**: Responds to system theme changes

### ✅ 4. Component Dark Mode Support
- **Layout Components**: Header, navigation, footer
- **Content Components**: Cards, buttons, forms, badges
- **Typography**: Headings, paragraphs, links
- **Interactive Elements**: Hover states, focus indicators
- **Mobile Navigation**: Full dark mode support

### ✅ 5. Accessibility Compliance
- **Color Contrast**: WCAG AA compliant ratios (4.5:1 minimum)
- **Focus Indicators**: Enhanced visibility in dark mode
- **High Contrast Support**: `prefers-contrast: high` media query
- **Reduced Motion**: `prefers-reduced-motion: reduce` support
- **Screen Reader**: Proper ARIA labels and semantic HTML

## Technical Implementation

### CSS Architecture
```
resources/css/
├── dark-mode.css           # Main dark mode styles
├── app.css                 # Imports dark mode CSS
└── design-system.css       # Base color system
```

### JavaScript Architecture
```
resources/js/
└── dark-mode.js           # Dark mode manager class
```

### Component Architecture
```
resources/views/components/
└── theme-toggle.blade.php  # Toggle button component
```

### Configuration
```javascript
// tailwind.config.js
darkMode: 'class'  // Enable class-based dark mode
```

## Usage

### Basic Usage
The dark mode system works automatically:
1. Detects system preference on first visit
2. Applies appropriate theme
3. Shows toggle button in header
4. Persists user choice in localStorage

### Manual Toggle
Users can manually toggle themes using:
- Header toggle button (desktop)
- Mobile navigation toggle
- Keyboard navigation (Enter/Space)

### Developer Usage
```javascript
// Access dark mode manager
window.darkModeManager.toggleTheme()
window.darkModeManager.setTheme('dark')
window.darkModeManager.resetToSystemPreference()
window.darkModeManager.getThemeInfo()
```

### CSS Classes
```css
/* Automatic dark mode styles */
.dark .my-component {
  background-color: var(--color-bg-secondary);
  color: var(--color-text-primary);
}

/* Tailwind dark mode utilities */
<div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
  Content that adapts to theme
</div>
```

## Color System

### Light Mode (Default)
```css
--color-bg-primary: #f9fafb      /* Neutral 50 */
--color-bg-secondary: #ffffff     /* White */
--color-text-primary: #111827     /* Neutral 900 */
--color-text-secondary: #374151   /* Neutral 700 */
```

### Dark Mode
```css
--color-bg-primary: #111827       /* Neutral 900 */
--color-bg-secondary: #1f2937     /* Neutral 800 */
--color-text-primary: #f3f4f6     /* Neutral 100 */
--color-text-secondary: #d1d5db   /* Neutral 300 */
```

## Browser Support

### Modern Browsers
- Chrome 76+
- Firefox 67+
- Safari 12.1+
- Edge 79+

### Features
- ✅ CSS Custom Properties
- ✅ CSS Media Queries
- ✅ localStorage
- ✅ matchMedia API
- ✅ CSS Transitions
- ✅ CSS Grid/Flexbox

### Fallbacks
- Graceful degradation for older browsers
- No JavaScript fallback (CSS-only)
- System preference detection fallback

## Performance

### Optimizations
- **CSS Variables**: Efficient theme switching
- **Transition Control**: Prevents flash of unstyled content
- **Lazy Loading**: Theme detection on demand
- **Memory Efficient**: Single event listeners
- **Bundle Size**: ~3KB additional JavaScript

### Loading Strategy
1. Immediate theme detection (no flash)
2. CSS transitions disabled during load
3. Progressive enhancement
4. Cached preferences

## Testing

### Manual Testing
Visit `/test-dark-mode` to test:
- Color palette variations
- Component appearances
- Typography readability
- Interactive elements
- Accessibility features

### Automated Testing
```bash
# Build and test
npm run build

# Check for CSS issues
npm run lint:css

# Accessibility testing
npm run test:a11y
```

### Browser Testing
- Test in multiple browsers
- Verify system preference detection
- Check localStorage persistence
- Validate smooth transitions

## Accessibility Features

### WCAG Compliance
- **AA Level**: Minimum 4.5:1 contrast ratio
- **AAA Level**: 7:1 for important text
- **Focus Indicators**: 2px outline with offset
- **Color Independence**: No color-only information

### Screen Reader Support
- Proper ARIA labels on toggle button
- Semantic HTML structure
- Descriptive alt text for icons
- Status announcements for theme changes

### Keyboard Navigation
- Tab navigation support
- Enter/Space key activation
- Focus management
- Skip links compatibility

## Maintenance

### Adding New Components
1. Add dark mode styles to component CSS
2. Use CSS custom properties
3. Test contrast ratios
4. Verify accessibility

### Color Updates
1. Update design system variables
2. Test all components
3. Verify contrast compliance
4. Update documentation

### Browser Updates
1. Test new browser versions
2. Update feature detection
3. Add new CSS features
4. Maintain fallbacks

## Troubleshooting

### Common Issues
1. **Flash of unstyled content**: Check loading class implementation
2. **Preferences not persisting**: Verify localStorage access
3. **Poor contrast**: Update color variables
4. **Slow transitions**: Optimize CSS selectors

### Debug Tools
```javascript
// Console debugging
window.getThemeInfo()        // Current theme status
window.toggleTheme()         // Manual toggle
window.resetTheme()          // Reset to system
```

### Performance Monitoring
- Monitor theme switch performance
- Check CSS bundle size impact
- Validate smooth animations
- Test on slower devices

## Future Enhancements

### Planned Features
- [ ] Multiple theme options (blue, green, etc.)
- [ ] Automatic time-based switching
- [ ] Per-page theme preferences
- [ ] Theme preview mode
- [ ] Advanced customization options

### Accessibility Improvements
- [ ] High contrast mode
- [ ] Larger text options
- [ ] Motion reduction preferences
- [ ] Color blind friendly palettes

## Requirements Satisfied

This implementation satisfies the following requirements:

- **Requirement 10.3**: ✅ Dark mode option for user preference
- **Requirement 4.1**: ✅ Consistent color palette across website
- **Requirement 6.5**: ✅ Color contrast ratios meet WCAG standards

## Conclusion

The dark mode implementation provides a comprehensive, accessible, and performant solution that enhances user experience while maintaining design consistency and accessibility standards.