@props(['tone' => 'secondary'])

<span {{ $attributes->class(['su-badge', 'su-badge-' . $tone]) }}>
    {{ $slot }}
</span>