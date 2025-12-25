@props([
    'align' => 'left', // left, right
    'width' => '200px',
    'class' => ''
])

@php
    $dropdownClasses = collect([
        'dropdown',
        $class
    ])->filter()->join(' ');
    
    $menuClasses = collect([
        'dropdown__menu',
        $align === 'right' ? 'right-0' : 'left-0'
    ])->filter()->join(' ');
@endphp

<div {{ $attributes->merge(['class' => $dropdownClasses]) }} x-data="{ open: false }">
    <div x-on:click="open = !open" class="dropdown__trigger">
        {{ $trigger }}
    </div>
    
    <div 
        x-show="open" 
        x-on:click.away="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="{{ $menuClasses }}"
        style="min-width: {{ $width }}"
        role="menu"
        x-bind:class="{ 'dropdown--open': open }"
    >
        {{ $slot }}
    </div>
</div>