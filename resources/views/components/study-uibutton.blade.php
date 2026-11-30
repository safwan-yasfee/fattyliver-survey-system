@props([
    'href' => null,
    'tone' => 'view',
    'icon' => 'arrow-right',
    'type' => 'button',
])

@if ($href)
    <a href="{{ $href }}"
       {{ $attributes->class(['btn', 'su-btn-' . $tone]) }}>
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}"
            {{ $attributes->class(['btn', 'su-btn-' . $tone]) }}>
        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
        {{ $slot }}
    </button>
@endif