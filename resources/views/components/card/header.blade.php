@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'card__header ' . $class]) }}>
    {{ $slot }}
</div>