@props([
    'title' => null,
    'icon' => null,
])

<section {{ $attributes->class(['su-card']) }}>
    @if ($title)
        <div class="su-card-heading">
            <h2>
                @if ($icon)
                    <i class="bi bi-{{ $icon }} me-2"
                       aria-hidden="true"></i>
                @endif

                {{ $title }}
            </h2>
        </div>
    @endif

    {{ $slot }}
</section>