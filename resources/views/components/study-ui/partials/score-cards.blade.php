<div class="row g-3">
    @foreach ($row['scores'] as $key => $score)
        <div class="col-md-4">
            <section class="su-score h-100">
                <div class="d-flex justify-content-between">
                    <h2 class="h6">{{ $score['label'] }}</h2>

                    <i class="bi bi-lock" aria-label="Read only"></i>
                </div>

                <p class="su-score-value">
                    {{ $score['value'] !== null
                        ? number_format($score['value'], $key === 'nfs' ? 3 : 2)
                        : '—' }}
                </p>

                <x-study-ui.badge :tone="$score['tone']">
                    {{ $score['risk'] }}
                </x-study-ui.badge>

                @if ($score['percent'] !== null)
                    <div class="progress su-score-meter"
                         role="progressbar"
                         aria-label="{{ $score['label'] }} display scale"
                         aria-valuenow="{{ round($score['percent']) }}"
                         aria-valuemin="0"
                         aria-valuemax="100">

                        <div class="progress-bar bg-{{ $score['tone'] }}"
                             style="width: {{ $score['percent'] }}%">
                        </div>
                    </div>
                @else
                    <div class="su-unscaled-meter"
                         aria-hidden="true"></div>
                @endif

                <p class="small mb-2 mt-3">
                    {{ $score['meaning'] }}
                </p>

                @if ($score['message'])
                    <p class="su-helper mb-2">
                        {{ $score['message'] }}
                    </p>
                @endif

                <small class="text-secondary">
                    <i class="bi bi-lock"></i>
                    Auto-calculated · read-only
                </small>
            </section>
        </div>
    @endforeach
</div>