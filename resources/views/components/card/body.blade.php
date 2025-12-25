@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'card__body ' . $class]) }}>
    {{ $slot }}
</div>