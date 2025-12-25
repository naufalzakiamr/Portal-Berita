# Design Document

## Overview

Perbaikan tampilan website portal berita akan mengimplementasikan sistem desain yang komprehensif dengan fokus pada user experience, performa, dan aksesibilitas. Desain ini akan mempertahankan identitas visual yang sudah ada sambil meningkatkan konsistensi, responsivitas, dan performa loading. Sistem akan menggunakan pendekatan mobile-first design dengan progressive enhancement.

## Architecture

### High-Level Design System Architecture

```mermaid
graph TB
    A[Design System] --> B[Layout System]
    A --> C[Typography System]
    A --> D[Color System]
    A --> E[Component Library]
    
    B --> F[Grid System]
    B --> G[Spacing System]
    B --> H[Responsive Breakpoints]
    
    C --> I[Font Loading]
    C --> J[Text Hierarchy]
    C --> K[Reading Experience]
    
    D --> L[Color Palette]
    D --> M[Contrast Ratios]
    D --> N[Dark Mode Support]
    
    E --> O[Reusable Components]
    E --> P[Interactive States]
    E --> Q[Animation System]
```

### Technology Stack Enhancement

- **CSS Framework**: TailwindCSS dengan custom configuration
- **Image Optimization**: WebP/AVIF dengan fallback, lazy loading
- **Font Loading**: Font-display swap, preload critical fonts
- **Animation**: CSS transforms dan transitions, minimal JavaScript
- **Accessibility**: ARIA labels, semantic HTML, keyboard navigation
- **Performance**: Critical CSS inlining, asset optimization

## Components and Interfaces

### 1. Layout System Improvements

#### Grid System Enhancement
```css
/* Custom grid system untuk konsistensi */
.container-fluid {
  max-width: 1440px;
  margin: 0 auto;
  padding: 0 1rem;
}

@media (min-width: 640px) {
  .container-fluid { padding: 0 1.5rem; }
}

@media (min-width: 1024px) {
  .container-fluid { padding: 0 2rem; }
}
```

#### Spacing System
```css
/* Consistent spacing scale */
:root {
  --space-xs: 0.25rem;    /* 4px */
  --space-sm: 0.5rem;     /* 8px */
  --space-md: 1rem;       /* 16px */
  --space-lg: 1.5rem;     /* 24px */
  --space-xl: 2rem;       /* 32px */
  --space-2xl: 3rem;      /* 48px */
  --space-3xl: 4rem;      /* 64px */
}
```

#### Responsive Breakpoints
```css
/* Mobile-first breakpoints */
:root {
  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;
  --breakpoint-xl: 1280px;
  --breakpoint-2xl: 1536px;
}
```

### 2. Typography System

#### Font Loading Strategy
```html
<!-- Preload critical fonts -->
<link rel="preload" href="/fonts/inter-var.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/inter-bold.woff2" as="font" type="font/woff2" crossorigin>
```

#### Typography Scale
```css
:root {
  /* Font sizes dengan optimal line heights */
  --text-xs: 0.75rem;     /* 12px */
  --text-sm: 0.875rem;    /* 14px */
  --text-base: 1rem;      /* 16px */
  --text-lg: 1.125rem;    /* 18px */
  --text-xl: 1.25rem;     /* 20px */
  --text-2xl: 1.5rem;     /* 24px */
  --text-3xl: 1.875rem;   /* 30px */
  --text-4xl: 2.25rem;    /* 36px */
  --text-5xl: 3rem;       /* 48px */
  
  /* Line heights */
  --leading-tight: 1.25;
  --leading-normal: 1.5;
  --leading-relaxed: 1.625;
}
```

#### Reading Experience Optimization
```css
/* Optimal reading width */
.prose {
  max-width: 65ch;
  line-height: var(--leading-relaxed);
}

/* Improved paragraph spacing */
.prose p + p {
  margin-top: var(--space-lg);
}
```

### 3. Color System Enhancement

#### Enhanced Color Palette
```css
:root {
  /* Primary colors - Navy Blue */
  --color-primary-50: #eff6ff;
  --color-primary-100: #dbeafe;
  --color-primary-200: #bfdbfe;
  --color-primary-500: #3b82f6;
  --color-primary-600: #2563eb;
  --color-primary-700: #1d4ed8;
  --color-primary-900: #1e3a8a;
  
  /* Secondary colors - Orange */
  --color-secondary-50: #fff7ed;
  --color-secondary-100: #ffedd5;
  --color-secondary-200: #fed7aa;
  --color-secondary-500: #f97316;
  --color-secondary-600: #ea580c;
  --color-secondary-700: #c2410c;
  
  /* Neutral colors */
  --color-gray-50: #f9fafb;
  --color-gray-100: #f3f4f6;
  --color-gray-200: #e5e7eb;
  --color-gray-300: #d1d5db;
  --color-gray-400: #9ca3af;
  --color-gray-500: #6b7280;
  --color-gray-600: #4b5563;
  --color-gray-700: #374151;
  --color-gray-800: #1f2937;
  --color-gray-900: #111827;
}
```

#### Dark Mode Support
```css
@media (prefers-color-scheme: dark) {
  :root {
    --color-bg-primary: var(--color-gray-900);
    --color-bg-secondary: var(--color-gray-800);
    --color-text-primary: var(--color-gray-100);
    --color-text-secondary: var(--color-gray-300);
  }
}

/* Dark mode toggle class */
.dark {
  --color-bg-primary: var(--color-gray-900);
  --color-bg-secondary: var(--color-gray-800);
  --color-text-primary: var(--color-gray-100);
  --color-text-secondary: var(--color-gray-300);
}
```

### 4. Component Library Enhancements

#### Card Component Redesign
```html
<!-- Enhanced article card -->
<article class="article-card group">
  <div class="article-card__image">
    <img src="..." alt="..." loading="lazy" class="article-card__img">
    <div class="article-card__overlay">
      <span class="badge badge--featured">Featured</span>
    </div>
  </div>
  <div class="article-card__content">
    <div class="article-card__meta">
      <span class="badge badge--category">{{ category }}</span>
      <time class="article-card__date">{{ date }}</time>
    </div>
    <h3 class="article-card__title">
      <a href="..." class="article-card__link">{{ title }}</a>
    </h3>
    <p class="article-card__excerpt">{{ excerpt }}</p>
    <div class="article-card__footer">
      <div class="author">
        <div class="author__avatar">{{ initial }}</div>
        <span class="author__name">{{ author }}</span>
      </div>
      <div class="article-card__stats">
        <span class="stat">{{ views }} views</span>
      </div>
    </div>
  </div>
</article>
```

#### Button System
```css
/* Button base styles */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: var(--space-sm) var(--space-lg);
  border-radius: 0.5rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
  cursor: pointer;
  border: none;
}

/* Button variants */
.btn--primary {
  background: linear-gradient(135deg, var(--color-primary-600), var(--color-primary-700));
  color: white;
}

.btn--primary:hover {
  background: linear-gradient(135deg, var(--color-primary-700), var(--color-primary-800));
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn--secondary {
  background: linear-gradient(135deg, var(--color-secondary-500), var(--color-secondary-600));
  color: white;
}
```

### 5. Image Optimization System

#### Responsive Images Implementation
```html
<!-- Responsive image with WebP support -->
<picture class="responsive-image">
  <source 
    srcset="image-320.webp 320w, image-640.webp 640w, image-1024.webp 1024w"
    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
    type="image/webp">
  <img 
    src="image-640.jpg"
    srcset="image-320.jpg 320w, image-640.jpg 640w, image-1024.jpg 1024w"
    sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
    alt="..."
    loading="lazy"
    class="responsive-image__img">
</picture>
```

#### Lazy Loading with Intersection Observer
```javascript
// Enhanced lazy loading
const imageObserver = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const img = entry.target;
      img.src = img.dataset.src;
      img.classList.remove('lazy');
      observer.unobserve(img);
    }
  });
});

document.querySelectorAll('img[data-src]').forEach(img => {
  imageObserver.observe(img);
});
```

### 6. Performance Optimization

#### Critical CSS Strategy
```html
<!-- Inline critical CSS -->
<style>
  /* Critical above-the-fold styles */
  .header { /* styles */ }
  .hero { /* styles */ }
  .nav { /* styles */ }
</style>

<!-- Async load non-critical CSS -->
<link rel="preload" href="/css/app.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
```

#### Asset Optimization
```javascript
// Vite configuration for optimization
export default {
  build: {
    rollupOptions: {
      output: {
        manualChunks: {
          vendor: ['alpine.js'],
          utils: ['lodash']
        }
      }
    }
  },
  css: {
    postcss: {
      plugins: [
        require('tailwindcss'),
        require('autoprefixer'),
        require('cssnano')
      ]
    }
  }
}
```

## User Interface Design Improvements

### 1. Header Enhancement

#### Improved Navigation Structure
```html
<header class="header" role="banner">
  <div class="header__top">
    <!-- Date, time, live indicator -->
  </div>
  <div class="header__main">
    <div class="header__brand">
      <!-- Logo with improved accessibility -->
    </div>
    <div class="header__search">
      <!-- Enhanced search with autocomplete -->
    </div>
    <div class="header__actions">
      <!-- User actions, dark mode toggle -->
    </div>
  </div>
  <nav class="header__nav" role="navigation" aria-label="Main navigation">
    <!-- Improved navigation with better mobile UX -->
  </nav>
</header>
```

#### Mobile Navigation Improvements
```css
/* Enhanced mobile menu */
.mobile-menu {
  position: fixed;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100vh;
  background: var(--color-bg-primary);
  transition: left 0.3s ease;
  z-index: 1000;
}

.mobile-menu.is-open {
  left: 0;
}

.mobile-menu__overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}
```

### 2. Homepage Layout Optimization

#### Hero Section Enhancement
```html
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__content">
    <div class="hero__media">
      <!-- Optimized featured image -->
    </div>
    <div class="hero__text">
      <div class="hero__meta">
        <!-- Category, date, author -->
      </div>
      <h1 id="hero-title" class="hero__title">
        <!-- Article title -->
      </h1>
      <p class="hero__excerpt">
        <!-- Article excerpt -->
      </p>
      <div class="hero__actions">
        <!-- CTA button -->
      </div>
    </div>
  </div>
</section>
```

#### Grid System for Articles
```css
/* Responsive article grid */
.articles-grid {
  display: grid;
  gap: var(--space-lg);
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

@media (min-width: 768px) {
  .articles-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (min-width: 1024px) {
  .articles-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}
```

### 3. Article Detail Page Improvements

#### Enhanced Reading Experience
```css
/* Optimized article content */
.article-content {
  max-width: 65ch;
  margin: 0 auto;
  font-size: var(--text-lg);
  line-height: var(--leading-relaxed);
}

.article-content h2,
.article-content h3 {
  margin-top: var(--space-2xl);
  margin-bottom: var(--space-lg);
}

.article-content p {
  margin-bottom: var(--space-lg);
}

.article-content img {
  margin: var(--space-2xl) 0;
  border-radius: 0.5rem;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
```

#### Social Sharing Enhancement
```html
<div class="social-share" role="group" aria-label="Share article">
  <span class="social-share__label">Bagikan:</span>
  <div class="social-share__buttons">
    <button class="social-btn social-btn--facebook" aria-label="Share on Facebook">
      <!-- Facebook icon -->
    </button>
    <button class="social-btn social-btn--twitter" aria-label="Share on Twitter">
      <!-- Twitter icon -->
    </button>
    <button class="social-btn social-btn--whatsapp" aria-label="Share on WhatsApp">
      <!-- WhatsApp icon -->
    </button>
    <button class="social-btn social-btn--copy" aria-label="Copy link">
      <!-- Copy icon -->
    </button>
  </div>
</div>
```

## Accessibility Implementation

### 1. Semantic HTML Structure
```html
<!-- Improved semantic structure -->
<main role="main" aria-labelledby="main-title">
  <article role="article" aria-labelledby="article-title">
    <header class="article-header">
      <h1 id="article-title">{{ title }}</h1>
      <div class="article-meta" aria-label="Article information">
        <!-- Meta information -->
      </div>
    </header>
    <div class="article-content" role="main">
      <!-- Article content -->
    </div>
  </article>
</main>
```

### 2. Keyboard Navigation
```css
/* Enhanced focus styles */
.focus-visible {
  outline: 2px solid var(--color-primary-500);
  outline-offset: 2px;
}

/* Skip to content link */
.skip-link {
  position: absolute;
  top: -40px;
  left: 6px;
  background: var(--color-primary-600);
  color: white;
  padding: 8px;
  text-decoration: none;
  border-radius: 4px;
  z-index: 1000;
}

.skip-link:focus {
  top: 6px;
}
```

### 3. ARIA Implementation
```html
<!-- Enhanced ARIA labels -->
<nav role="navigation" aria-label="Main navigation">
  <ul role="menubar">
    <li role="none">
      <a href="/" role="menuitem" aria-current="page">Home</a>
    </li>
    <li role="none">
      <button role="menuitem" aria-expanded="false" aria-haspopup="true">
        Categories
      </button>
      <ul role="menu" aria-hidden="true">
        <!-- Submenu items -->
      </ul>
    </li>
  </ul>
</nav>
```

## Animation and Interaction Design

### 1. Micro-interactions
```css
/* Smooth hover effects */
.card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

/* Loading animations */
@keyframes skeleton {
  0% { opacity: 1; }
  50% { opacity: 0.4; }
  100% { opacity: 1; }
}

.skeleton {
  animation: skeleton 1.5s ease-in-out infinite;
  background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
  background-size: 200% 100%;
}
```

### 2. Page Transitions
```css
/* Smooth page transitions */
.page-transition {
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.page-transition.is-loaded {
  opacity: 1;
  transform: translateY(0);
}
```

## Testing Strategy

### 1. Performance Testing
- Lighthouse audits untuk Core Web Vitals
- WebPageTest untuk real-world performance
- Bundle analyzer untuk optimasi asset

### 2. Accessibility Testing
- axe-core untuk automated accessibility testing
- Manual keyboard navigation testing
- Screen reader testing dengan NVDA/JAWS

### 3. Cross-browser Testing
- BrowserStack untuk testing di berbagai browser
- Manual testing di Chrome, Firefox, Safari, Edge
- Mobile testing di iOS dan Android

### 4. Visual Regression Testing
- Percy atau Chromatic untuk visual testing
- Screenshot comparison untuk consistency
- Responsive design testing

## Implementation Phases

### Phase 1: Foundation (Week 1-2)
- Setup design system variables
- Implement typography improvements
- Optimize image loading system
- Basic accessibility enhancements

### Phase 2: Layout & Components (Week 3-4)
- Redesign card components
- Improve navigation system
- Enhance mobile responsiveness
- Implement dark mode support

### Phase 3: Performance & Polish (Week 5-6)
- Asset optimization
- Animation implementation
- Advanced accessibility features
- Cross-browser testing and fixes

### Phase 4: Testing & Launch (Week 7-8)
- Comprehensive testing
- Performance optimization
- User acceptance testing
- Production deployment