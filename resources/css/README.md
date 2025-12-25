# Design System Foundation

This directory contains the design system foundation for the news portal website. The design system provides consistent colors, spacing, typography, and components across the entire application.

## File Structure

```
resources/css/
├── app.css              # Main CSS file that imports everything
├── design-system.css    # Core design tokens and CSS custom properties
├── utilities.css        # Utility classes for consistent spacing and layout
└── README.md           # This documentation file
```

## Design Tokens

### Color System

The design system uses a comprehensive color palette with semantic naming:

#### Primary Colors (Navy Blue)
- `--ds-color-primary-50` to `--ds-color-primary-950`
- Used for primary actions, links, and brand elements

#### Secondary Colors (Orange)
- `--ds-color-secondary-50` to `--ds-color-secondary-950`
- Used for accents, highlights, and secondary actions

#### Neutral Colors
- `--ds-color-neutral-50` to `--ds-color-neutral-950`
- Used for text, backgrounds, and borders

#### Semantic Colors
- Success: `--ds-color-success-*`
- Warning: `--ds-color-warning-*`
- Error: `--ds-color-error-*`
- Info: `--ds-color-info-*`

### Spacing System

Consistent spacing scale based on rem units:
- `--ds-space-0` (0) to `--ds-space-96` (24rem/384px)
- Base unit: 0.25rem (4px)
- Common values: 1, 2, 3, 4, 6, 8, 12, 16, 20, 24

### Typography System

#### Font Families
- `--ds-font-sans`: Inter, Figtree, system fonts
- `--ds-font-serif`: Merriweather, Georgia
- `--ds-font-mono`: JetBrains Mono, monospace fonts

#### Font Sizes
- `--ds-text-xs` (12px) to `--ds-text-9xl` (128px)
- Optimized line heights for each size

#### Font Weights
- `--ds-font-thin` (100) to `--ds-font-black` (900)

### Layout System

#### Border Radius
- `--ds-radius-none` to `--ds-radius-3xl`
- `--ds-radius-full` for circular elements

#### Box Shadows
- `--ds-shadow-sm` to `--ds-shadow-2xl`
- Custom shadows: `--ds-shadow-soft`, `--ds-shadow-medium`, `--ds-shadow-large`

#### Responsive Breakpoints
- `--ds-breakpoint-xs`: 475px
- `--ds-breakpoint-sm`: 640px
- `--ds-breakpoint-md`: 768px
- `--ds-breakpoint-lg`: 1024px
- `--ds-breakpoint-xl`: 1280px
- `--ds-breakpoint-2xl`: 1536px

## TailwindCSS Configuration

The `tailwind.config.js` file has been enhanced with:

### Custom Colors
All design system colors are available as Tailwind classes:
```html
<div class="bg-primary-500 text-white">Primary button</div>
<div class="bg-secondary-100 text-secondary-800">Secondary badge</div>
```

### Custom Spacing
Extended spacing scale:
```html
<div class="p-18 m-88">Custom spacing</div>
```

### Custom Typography
Responsive font sizes with optimal line heights:
```html
<h1 class="text-responsive-2xl">Responsive heading</h1>
```

### Container System
Enhanced container with custom max-widths:
```html
<div class="container mx-auto">Centered container</div>
<div class="container-fluid">Fluid container with consistent padding</div>
```

## Utility Classes

### Spacing Utilities
```html
<!-- Consistent vertical spacing -->
<div class="space-y-section">Large section spacing</div>
<div class="space-y-content">Content spacing</div>
<div class="space-y-tight">Tight spacing</div>

<!-- Horizontal spacing -->
<div class="space-x-normal">Normal horizontal spacing</div>
```

### Typography Utilities
```html
<!-- Responsive typography -->
<p class="text-responsive-base">Responsive body text</p>
<h2 class="text-responsive-xl">Responsive heading</h2>

<!-- Text wrapping -->
<h1 class="text-balance">Balanced headline</h1>
<p class="text-pretty">Pretty paragraph text</p>

<!-- Reading width -->
<article class="prose-normal">Optimal reading width</article>
```

### Layout Utilities
```html
<!-- Flexbox -->
<div class="flex-center">Centered content</div>
<div class="flex-between">Space between items</div>

<!-- Grid -->
<div class="grid-auto-fit">Auto-fitting grid</div>

<!-- Aspect ratios -->
<div class="aspect-video">16:9 aspect ratio</div>
<div class="aspect-square">Square aspect ratio</div>
```

### Visual Utilities
```html
<!-- Backgrounds -->
<div class="bg-primary">Primary background</div>
<div class="bg-secondary">Secondary background</div>

<!-- Shadows -->
<div class="shadow-soft">Soft shadow</div>
<div class="shadow-medium">Medium shadow</div>

<!-- Borders -->
<div class="border-soft">Soft border</div>
```

### Interaction Utilities
```html
<!-- Focus styles -->
<button class="focus-ring">Accessible focus ring</button>

<!-- Hover effects -->
<div class="hover-lift">Lifts on hover</div>
<div class="hover-scale">Scales on hover</div>
```

## Dark Mode Support

The design system includes comprehensive dark mode support:

### Automatic Detection
```css
@media (prefers-color-scheme: dark) {
  /* Dark mode styles */
}
```

### Manual Toggle
```html
<html class="dark">
  <!-- Dark mode activated -->
</html>
```

### Semantic Tokens
Use semantic color tokens that automatically adapt:
```html
<div class="bg-primary text-primary">
  <!-- Automatically adapts to light/dark mode -->
</div>
```

## Accessibility Features

### Focus Management
- Consistent focus rings with `focus-ring` utility
- Skip links for keyboard navigation
- High contrast mode support

### Screen Reader Support
```html
<span class="sr-only">Screen reader only text</span>
```

### Reduced Motion
Respects `prefers-reduced-motion` setting automatically.

## Usage Examples

### Basic Card Component
```html
<div class="card bg-secondary border-soft shadow-soft p-6 space-y-4">
  <h3 class="text-responsive-lg font-semibold text-primary">Card Title</h3>
  <p class="text-secondary">Card content with proper spacing and typography.</p>
  <button class="btn btn-primary focus-ring">Action Button</button>
</div>
```

### Responsive Layout
```html
<div class="container-fluid">
  <div class="grid-auto-fit space-y-section">
    <article class="prose-normal space-y-content">
      <h1 class="text-responsive-2xl text-balance">Article Title</h1>
      <p class="text-responsive-base text-pretty">Article content...</p>
    </article>
  </div>
</div>
```

### Navigation Component
```html
<nav class="bg-secondary border-soft shadow-sm">
  <div class="container-fluid">
    <div class="flex-between py-4">
      <div class="flex-start space-x-normal">
        <a href="#" class="skip-link">Skip to content</a>
        <h1 class="text-responsive-lg font-bold text-primary">Brand</h1>
      </div>
      <div class="flex-end space-x-tight">
        <button class="btn btn-outline focus-ring">Login</button>
        <button class="btn btn-primary focus-ring">Sign Up</button>
      </div>
    </div>
  </div>
</nav>
```

## Best Practices

1. **Use Semantic Tokens**: Prefer semantic color tokens (`--ds-bg-primary`) over specific colors (`--ds-color-neutral-50`)

2. **Consistent Spacing**: Use the spacing utilities (`space-y-*`, `space-x-*`) for consistent layouts

3. **Responsive Typography**: Use responsive text utilities (`text-responsive-*`) for better mobile experience

4. **Accessibility First**: Always include focus styles and semantic HTML

5. **Performance**: The design system is optimized for minimal CSS output and fast loading

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- CSS custom properties support required
- Graceful degradation for older browsers

## Contributing

When adding new design tokens or utilities:

1. Follow the existing naming conventions
2. Add documentation and examples
3. Test in both light and dark modes
4. Ensure accessibility compliance
5. Update this README with new features