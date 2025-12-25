@props([
    'name' => '',
    'label' => '',
    'placeholder' => '',
    'value' => '',
    'rows' => 4,
    'required' => false,
    'disabled' => false,
    'error' => null,
    'help' => '',
    'class' => ''
])

@php
    $textareaId = $name ?: 'textarea_' . uniqid();
    $textareaClasses = collect([
        'form-textarea',
        $error ? 'form-input--error' : '',
        $class
    ])->filter()->join(' ');
@endphp

<div class="form-group">
    @if($label)
        <label for="{{ $textareaId }}" class="form-label {{ $required ? 'form-label--required' : '' }}">
            {{ $label }}
        </label>
    @endif
    
    <textarea 
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => $textareaClasses]) }}
    >{{ old($name, $value) }}</textarea>
    
    @if($error)
        <span class="form-error">{{ $error }}</span>
    @elseif($help)
        <span class="form-help">{{ $help }}</span>
    @endif
</div>