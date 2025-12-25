@props([
    'type' => 'info', // info, success, warning, error
    'title' => '',
    'dismissible' => false,
    'class' => ''
])

@php
    $alertClasses = collect([
        'alert',
        "alert--{$type}",
        $class
    ])->filter()->join(' ');
    
    $icons = [
        'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>',
        'error' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
    ];
@endphp

<div {{ $attributes->merge(['class' => $alertClasses]) }} role="alert">
    <svg class="alert__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        {!! $icons[$type] !!}
    </svg>
    
    <div class="alert__content">
        @if($title)
            <div class="alert__title">{{ $title }}</div>
        @endif
        {{ $slot }}
    </div>
    
    @if($dismissible)
        <button type="button" class="btn btn--ghost btn--sm btn--icon-only ml-auto" onclick="this.parentElement.remove()">
            <svg class="btn__icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    @endif
</div>