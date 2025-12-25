@props([
    'type' => 'text',
    'name' => '',
    'label' => '',
    'placeholder' => '',
    'value' => '',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'help' => '',
    'class' => ''
])

@php
    $inputId = $name ?: 'input_' . uniqid();
    $inputClasses = collect([
        'form-input',
        $error ? 'form-input--error' : '',
        $class
    ])->filter()->join(' ');
@endphp

<div class="form-group">
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $required ? 'form-label--required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    <input 
        type="{{ $type }}"
        id="{{ $inputId }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => $inputClasses]) }}
    >
    
    @if($error)
        <span class="form-error">{{ $error }}</span>
    @elseif($help)
        <span class="form-help">{{ $help }}</span>
    @endif
</div>