@props([
    'size' => 'md', // sm, md, lg
    'class' => ''
])

@php
    $spinnerClasses = collect([
        'loading-spinner',
        $size !== 'md' ? "loading-spinner--{$size}" : '',
        $class
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $spinnerClasses]) }} role="status" aria-label="Loading">
    <span class="sr-only">Loading...</span>
</div>