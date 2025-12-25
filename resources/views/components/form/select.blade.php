@props([
    'name' => '',
    'label' => '',
    'options' => [],
    'value' => '',
    'placeholder' => 'Select an option',
    'required' => false,
    'disabled' => false,
    'error' => null,
    'help' => '',
    'class' => ''
])

@php
    $selectId = $name ?: 'select_' . uniqid();
    $selectClasses = collect([
        'form-select',
        $error ? 'form-input--error' : '',
        $class
    ])->filter()->join(' ');
@endphp

<div class="form-group">
    @if($label)
        <label for="{{ $selectId }}" class="form-label {{ $required ? 'form-label--required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    <select 
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => $selectClasses]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        
        @foreach($options as $optionValue => $optionLabel)
            <option 
                value="{{ $optionValue }}" 
                {{ old($name, $value) == $optionValue ? 'selected' : '' }}
            >
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
    
    @if($error)
        <span class="form-error">{{ $error }}</span>
    @elseif($help)
        <span class="form-help">{{ $help }}</span>
    @endif
</div>