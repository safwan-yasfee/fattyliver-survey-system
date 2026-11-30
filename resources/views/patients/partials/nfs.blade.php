<section class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">NAFLD Fibrosis Score</h2>

        @if ($calculations['nfs'] !== null)
            <p class="fs-3 fw-bold mb-2">
                {{ number_format($calculations['nfs'], 3) }}
            </p>

            <p class="small text-secondary mb-1">
                Assessment date: {{ $calculations['reference_date'] }}
            </p>

            <p class="small text-secondary mb-2">
                Laboratory test date: {{ $calculations['nfs_date'] }}
            </p>
        @else
            <p class="fw-semibold mb-2">Not calculated</p>
        @endif

        <p class="text-secondary mb-0">
            {{ $calculations['nfs_message'] }}
        </p>
    </div>
</section>