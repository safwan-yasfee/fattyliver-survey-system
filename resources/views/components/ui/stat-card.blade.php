@props([
    'label',
    'value' => null,
    'icon',
    'hint' => '',
    'tone' => 'teal',
])

<article class="dash-stat dash-stat--{{ $tone }}">
    <div class="dash-stat-heading">
        <span>{{ $label }}</span>

        <span class="dash-stat-icon">
            <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
        </span>
    </div>

    <p class="dash-stat-value">
        {{ $value !== null ? number_format($value) : '—' }}
    </p>

    <p class="dash-stat-hint">{{ $hint }}</p>
</article>