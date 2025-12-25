@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'card__footer ' . $class]) }}>
    {{ $slot }}
</div>