<section class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">APRI Score</h2>

        @if ($calculations['apri'] !== null)
            <p class="fs-3 fw-bold mb-2">
                {{ number_format($calculations['apri'], 2) }}
            </p>

            <p class="small text-secondary mb-1">
                Laboratory test date:
                {{ $calculations['apri_date'] }}
            </p>
        @else
            <p class="fw-semibold mb-2">Not calculated</p>
        @endif

        <p class="text-secondary mb-0">
            {{ $calculations['apri_message'] }}
        </p>
    </div>
</section>