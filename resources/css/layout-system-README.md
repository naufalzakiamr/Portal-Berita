# Layout System Improvements

This document outlines the enhanced layout system implemented for the Portal Berita website to improve spacing consistency, responsiveness, and overall user experience.

## Overview

The layout system has been completely refactored to provide:
- **Consistent spacing** using design tokens
- **Better responsiveness** with mobile-first approach
- **Improved alignment** across all components
- **Optimized white space** for better readability
- **Reusable layout components** for maintainability

## Key Improvements

### 1. Enhanced Grid System

#### Responsive Grid Classes
- `.grid-responsive` - Auto-responsive grid (1 → 2 → 3 columns)
- `.articles-grid` - Optimized for article cards
- `.layout-main-sidebar` - Main content with sidebar layout
- `.layout-hero` - Hero section layout
- `.grid-cards` - Auto-fit card grid with minimum widths

#### Usage Example
```html
<div class="articles-grid">
  <article class="card-layout">...</article>
  <article class="card-layout">...</article>
</div>
```

### 2. Container System

#### Enhanced Containers
- `.container-enhanced` - Improved responsive padding
- `.container-article` - Optimized for article content
- `.container-narrow` - For focused content
- `.container-wide` - For wider layouts

#### Responsive Padding
- Mobile (< 475px): 16px
- Small (475px+): 20px  
- Medium (640px+): 24px
- Large (1024px+): 32px
- XL (1280px+): 40px

### 3. Section Spacing

#### Section Classes
- `.section` - Standard section spacing
- `.section-sm` - Smaller section spacing
- `.section-lg` - Larger section spacing

#### Responsive Spacing
- Mobile: 48px → 64px → 80px
- Desktop: 64px → 96px → 128px

### 4. Layout Components

#### Card System
```html
<article class="card-layout">
  <div class="card-header">
    <!-- Image or media -->
  </div>
  <div class="card-body">
    <!-- Main content -->
  </div>
  <div class="card-footer">
    <!-- Meta information -->
  </div>
</article>
```

#### Hero Component
```html
<div class="hero-component">
  <div class="hero-content">
    <div><!-- Image --></div>
    <div class="content-layout">
      <!-- Text content -->
    </div>
  </div>
</div>
```

#### Sidebar Components
```html
<div class="sidebar-component">
  <div class="sidebar-widget">
    <div class="sidebar-widget-header">
      <h3 class="sidebar-widget-title">Title</h3>
    </div>
    <!-- Widget content -->
  </div>
</div>
```

### 5. Meta Information Layout

#### Meta Layout System
```html
<div class="meta-layout">
  <div class="meta-item">
    <span>Author</span>
  </div>
  <div class="meta-separator"></div>
  <div class="meta-item">
    <span>Date</span>
  </div>
</div>
```

### 6. Typography Spacing

#### Prose Spacing
- `.prose-spacing` - Optimized spacing for article content
- Consistent heading margins
- Proper paragraph spacing
- List and blockquote spacing

### 7. Alignment Utilities

#### Flexbox Alignment
- `.items-start`, `.items-center`, `.items-end`
- `.justify-start`, `.justify-center`, `.justify-end`, `.justify-between`

#### Text Alignment
- `.text-align-start`, `.text-align-center`, `.text-align-end`

### 8. Responsive Utilities

#### Show/Hide Classes
- `.show-xs` - Show only on extra small screens
- `.hide-xs` - Hide on extra small screens
- `.show-sm` - Show only on small screens
- `.hide-sm` - Hide on small screens

#### Responsive Spacing
- `.m-responsive`, `.p-responsive` - Responsive margin/padding
- `.gap-responsive` - Responsive gap spacing

## Design Tokens

### Spacing Scale
```css
--ds-space-1: 0.25rem;    /* 4px */
--ds-space-2: 0.5rem;     /* 8px */
--ds-space-3: 0.75rem;    /* 12px */
--ds-space-4: 1rem;       /* 16px */
--ds-space-6: 1.5rem;     /* 24px */
--ds-space-8: 2rem;       /* 32px */
--ds-space-12: 3rem;      /* 48px */
--ds-space-16: 4rem;      /* 64px */
```

### Container Widths
```css
--ds-container-sm: 640px;
--ds-container-md: 768px;
--ds-container-lg: 1024px;
--ds-container-xl: 1280px;
--ds-container-2xl: 1440px;
```

### Breakpoints
```css
--ds-breakpoint-xs: 475px;
--ds-breakpoint-sm: 640px;
--ds-breakpoint-md: 768px;
--ds-breakpoint-lg: 1024px;
--ds-breakpoint-xl: 1280px;
--ds-breakpoint-2xl: 1536px;
```

## Implementation Details

### Header Layout Improvements
- Consistent spacing using `.header-layout`
- Improved navigation with `.nav-layout`
- Better mobile/desktop navigation separation

### Content Layout Enhancements
- Article content uses `.content-layout`
- Sidebar uses `.sidebar-component`
- Cards use `.card-layout` system

### White Space Optimization
- Reading-optimized line heights
- Proper heading hierarchy spacing
- Consistent paragraph and list spacing
- Optimized blockquote spacing

## Browser Support

The layout system uses modern CSS features:
- CSS Grid (IE 11+ with prefixes)
- CSS Custom Properties (IE 11+ with PostCSS)
- Flexbox (IE 11+)
- CSS Transitions (IE 10+)

## Performance Considerations

- CSS is organized in layers for optimal loading
- Design tokens reduce CSS duplication
- Responsive utilities minimize media queries
- Component-based approach improves maintainability

## Migration Guide

### From Old Classes to New Classes

#### Containers
```html
<!-- Old -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

<!-- New -->
<div class="container-enhanced">
```

#### Grids
```html
<!-- Old -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<!-- New -->
<div class="articles-grid">
```

#### Cards
```html
<!-- Old -->
<div class="bg-white rounded-lg shadow-md p-6">

<!-- New -->
<div class="card-layout">
  <div class="card-body">
```

#### Meta Information
```html
<!-- Old -->
<div class="flex items-center space-x-4">

<!-- New -->
<div class="meta-layout">
```

## Testing

The layout system has been tested across:
- Multiple screen sizes (320px - 1920px)
- Different browsers (Chrome, Firefox, Safari, Edge)
- Various content lengths
- Accessibility requirements

## Future Enhancements

Planned improvements include:
- Dark mode layout adjustments
- Print-specific layouts
- Animation system integration
- Advanced grid layouts for complex content