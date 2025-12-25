# Component Library Documentation

This document provides comprehensive documentation for the consistent component library implemented for the UI improvements.

## Overview

The component library provides a set of reusable, consistent UI components that follow the design system tokens and ensure visual consistency across the entire application.

## Components

### Cards

#### Basic Card
```blade
<x-card>
    <x-card.header>
        <h3>Card Title</h3>
    </x-card.header>
    <x-card.body>
        <p>Card content goes here.</p>
    </x-card.body>
    <x-card.footer>
        <x-button variant="primary">Action</x-button>
    </x-card.footer>
</x-card>
```

#### Card Variants
- `variant="default"` - Standard card with subtle shadow
- `variant="elevated"` - Card with more prominent shadow
- `variant="flat"` - Card with border instead of shadow

#### Article Card
```blade
<x-article-card :article="$article" type="card" />
```

**Props:**
- `article` (required) - Article model instance
- `type` - card, featured, compact
- `class` - Additional CSS classes

### Buttons

#### Basic Button
```blade
<x-button variant="primary" size="md">
    Click Me
</x-button>
```

**Variants:**
- `primary` - Primary brand button
- `secondary` - Secondary brand button  
- `outline` - Outlined button
- `ghost` - Transparent button
- `danger` - Destructive action button
- `success` - Success action button

**Sizes:**
- `xs` - Extra small
- `sm` - Small
- `md` - Medium (default)
- `lg` - Large
- `xl` - Extra large

**Props:**
- `variant` - Button style variant
- `size` - Button size
- `type` - HTML button type (button, submit, reset)
- `href` - If provided, renders as link
- `disabled` - Disable button
- `loading` - Show loading spinner
- `icon` - SVG path for icon
- `iconOnly` - Icon-only button

#### Button with Icon
```blade
<x-button variant="primary" icon="<path d='...'/>">
    Save Changes
</x-button>
```

### Form Components

#### Input Field
```blade
<x-form.input 
    name="email"
    type="email"
    label="Email Address"
    placeholder="Enter your email"
    required
    :error="$errors->first('email')"
    help="We'll never share your email"
/>
```

#### Textarea
```blade
<x-form.textarea 
    name="message"
    label="Message"
    rows="4"
    placeholder="Enter your message"
    required
/>
```

#### Select Dropdown
```blade
<x-form.select 
    name="category"
    label="Category"
    :options="$categories"
    placeholder="Select a category"
    required
/>
```

### Badges

```blade
<x-badge variant="primary" size="md">
    New
</x-badge>

<x-badge variant="category">
    Technology
</x-badge>

<x-badge variant="featured">
    <x-slot name="icon">
        <svg>...</svg>
    </x-slot>
    Featured
</x-badge>
```

**Variants:**
- `primary`, `secondary`, `success`, `warning`, `error`, `neutral`
- `category` - For article categories
- `featured` - For featured content

**Sizes:**
- `sm` - Small
- `md` - Medium (default)
- `lg` - Large

### Modals

```blade
<x-modal name="example-modal" size="md" title="Modal Title" closeable>
    <p>Modal content goes here.</p>
    
    <x-slot name="footer">
        <x-button variant="outline" x-on:click="$dispatch('close-modal', 'example-modal')">
            Cancel
        </x-button>
        <x-button variant="primary">
            Save
        </x-button>
    </x-slot>
</x-modal>
```

**Props:**
- `name` (required) - Unique modal identifier
- `size` - sm, md, lg, xl
- `title` - Modal title
- `closeable` - Show close button
- `show` - Initial visibility state

**Usage:**
- Open: `$dispatch('open-modal', 'modal-name')`
- Close: `$dispatch('close-modal', 'modal-name')`

### Dropdowns

```blade
<x-dropdown align="left" width="200px">
    <x-slot name="trigger">
        <x-button variant="outline">
            Options
        </x-button>
    </x-slot>
    
    <x-dropdown.item href="/profile">
        Profile
    </x-dropdown.item>
    
    <x-dropdown.divider />
    
    <x-dropdown.item danger>
        Delete
    </x-dropdown.item>
</x-dropdown>
```

### Loading Components

#### Loading Spinner
```blade
<x-loading-spinner size="md" />
```

#### Loading Skeleton
```blade
<x-loading-skeleton type="text" />
<x-loading-skeleton type="title" />
<x-loading-skeleton type="image" />
<x-loading-skeleton type="circle" width="40px" height="40px" />
```

### Utility Components

#### Avatar
```blade
<x-avatar size="md" src="/path/to/image.jpg" alt="User Name" />

<!-- Or with initials -->
<x-avatar size="md">
    JD
</x-avatar>
```

#### Alert
```blade
<x-alert type="success" title="Success!" dismissible>
    Your changes have been saved successfully.
</x-alert>
```

**Types:**
- `info` - Informational message
- `success` - Success message
- `warning` - Warning message
- `error` - Error message

## CSS Classes

### Card Classes
- `.card` - Base card component
- `.card--elevated` - Elevated variant
- `.card--flat` - Flat variant
- `.card__header` - Card header section
- `.card__body` - Card body section
- `.card__footer` - Card footer section

### Button Classes
- `.btn` - Base button
- `.btn--primary`, `.btn--secondary`, etc. - Button variants
- `.btn--xs`, `.btn--sm`, `.btn--md`, `.btn--lg`, `.btn--xl` - Button sizes
- `.btn--icon-only` - Icon-only button
- `.btn__icon` - Button icon

### Form Classes
- `.form-group` - Form field container
- `.form-label` - Form field label
- `.form-input` - Text input field
- `.form-textarea` - Textarea field
- `.form-select` - Select dropdown
- `.form-checkbox`, `.form-radio` - Checkbox and radio inputs
- `.form-error` - Error message
- `.form-help` - Help text

### Badge Classes
- `.badge` - Base badge
- `.badge--primary`, `.badge--secondary`, etc. - Badge variants
- `.badge--sm`, `.badge--lg` - Badge sizes
- `.badge__icon` - Badge icon

### Loading Classes
- `.loading-spinner` - Spinner component
- `.loading-spinner--sm`, `.loading-spinner--lg` - Spinner sizes
- `.skeleton` - Skeleton loading
- `.skeleton--text`, `.skeleton--title`, `.skeleton--image`, `.skeleton--circle` - Skeleton types

## Design System Integration

All components use design system tokens from `design-system.css`:

- **Colors**: `--ds-color-*` variables
- **Spacing**: `--ds-space-*` variables  
- **Typography**: `--ds-text-*`, `--ds-font-*` variables
- **Borders**: `--ds-radius-*` variables
- **Shadows**: `--ds-shadow-*` variables
- **Transitions**: `--ds-transition-*` variables

## Accessibility Features

- Proper ARIA labels and roles
- Keyboard navigation support
- Focus management
- Screen reader compatibility
- Color contrast compliance
- Semantic HTML structure

## Responsive Design

All components are mobile-first and responsive:
- Flexible layouts
- Touch-friendly targets (44px minimum)
- Responsive typography
- Adaptive spacing
- Mobile-optimized interactions

## Usage Guidelines

1. **Consistency**: Always use components instead of custom styling
2. **Accessibility**: Ensure proper labels and ARIA attributes
3. **Performance**: Use loading states for async operations
4. **Mobile**: Test on mobile devices
5. **Design System**: Follow design token conventions

## Examples

### Article List with Cards
```blade
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($articles as $article)
        <x-article-card :article="$article" />
    @endforeach
</div>
```

### Form with Validation
```blade
<form method="POST" action="/contact">
    @csrf
    
    <x-form.input 
        name="name"
        label="Full Name"
        required
        :error="$errors->first('name')"
    />
    
    <x-form.input 
        name="email"
        type="email"
        label="Email Address"
        required
        :error="$errors->first('email')"
    />
    
    <x-form.textarea 
        name="message"
        label="Message"
        rows="5"
        required
        :error="$errors->first('message')"
    />
    
    <div class="flex justify-end gap-3">
        <x-button variant="outline" type="button">
            Cancel
        </x-button>
        <x-button variant="primary" type="submit">
            Send Message
        </x-button>
    </div>
</form>
```

### Loading States
```blade
<div x-data="{ loading: false }">
    <x-button 
        variant="primary" 
        x-bind:loading="loading"
        x-on:click="loading = true"
    >
        Save Changes
    </x-button>
    
    <div x-show="loading" class="mt-4">
        <x-loading-skeleton type="text" />
        <x-loading-skeleton type="text" />
        <x-loading-skeleton type="text" />
    </div>
</div>
```

This component library ensures consistent, accessible, and maintainable UI components across the entire application.