
@extends('layouts.patients')
@section('title', 'Liver Score Panel')

@section('content')

@php
    $scoreNames = [
        'fib4' => 'Fibrosis-4 Index',
        'apri' => 'AST to Platelet Ratio Index',
        'nfs' => 'NAFLD Fibrosis Score',
        'fast' => 'FibroScan-AST Score',
    ];

    $precision = [
        'fib4' => 2,
        'apri' => 2,
        'nfs' => 3,
        'fast' => 5,
    ];
@endphp

<div class="modern-page">

    {{-- Page Header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">CLINICAL WORKSPACE / LIVER SCORES</p>
            <h1 class="page-title">Liver Score Panel</h1>
            <p class="text-secondary mb-0">
                Visit-wise liver fibrosis score monitoring.
            </p>
        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Patient Profile
        </a>
    </header>

    {{-- Patient Banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 text-white fw-bold">
                {{ $patient->full_name }}
            </h2>

            <p class="text-white-50 mb-0">
                Study Code: {{ $patient->study_code }}
                · {{ $patient->sex ?? 'Not recorded' }}
            </p>
        </div>

        <span class="badge bg-light text-dark">
            <i class="bi bi-lock me-1"></i> Read Only
        </span>
    </div>

    {{-- Visit Tabs --}}
    <section class="modern-card mb-4">
        <h2 class="section-title">Select Study Visit</h2>

        <ul class="nav nav-pills nav-fill gap-2 mb-4"
            role="tablist">

            @foreach ($rows as $index => $row)
                <li class="nav-item" role="presentation">
                    <button
                        class="nav-link border {{ $index === 0 ? 'active' : '' }}"
                        id="score-tab-{{ $index }}"
                        data-bs-toggle="pill"
                        data-bs-target="#score-panel-{{ $index }}"
                        type="button"
                        role="tab"
                        aria-controls="score-panel-{{ $index }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}">

                        {{ $row['label'] }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">

            @foreach ($rows as $index => $row)

                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}"
                     id="score-panel-{{ $index }}"
                     role="tabpanel"
                     aria-labelledby="score-tab-{{ $index }}">

                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">

                        <h3 class="h6 fw-bold">
                            {{ $row['label'] }} Assessment
                        </h3>

                        <small class="text-secondary">
                            {{ $row['visit']?->assessment_date?->format('d M Y')
                                ?? 'Assessment date not recorded' }}
                        </small>
                    </div>

                    {{-- Score Cards --}}
                    <div class="row g-3">

                        @foreach ($row['scores'] as $key => $score)

                            <div class="col-sm-6 col-xl-3">
                                <div class="border rounded-4 p-3 h-100">

                                    <div class="d-flex justify-content-between">
                                        <h3 class="h6 fw-bold">
                                            {{ $score['label'] }}
                                        </h3>

                                        <i class="bi bi-lock text-secondary"></i>
                                    </div>

                                    <p class="small text-secondary">
                                        {{ $scoreNames[$key] }}
                                    </p>

                                    <div class="display-6 fw-bold text-primary mb-3">
                                        {{ $score['value'] !== null
                                            ? number_format($score['value'], $precision[$key])
                                            : '—' }}
                                    </div>

                                    @if ($score['value'] !== null)
                                        <span class="badge text-bg-primary">
                                            {{ $key === 'fast' ? 'Recorded' : 'Calculated' }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            Unavailable
                                        </span>
                                    @endif

                                    @if ($key === 'fast' && $score['value'] !== null)
                                        <div class="progress mt-3"
                                             style="height: 8px;">
                                            <div class="progress-bar"
                                                 style="width: {{ max(0, min(100, $score['value'] * 100)) }}%">
                                            </div>
                                        </div>
                                    @endif

                                    <p class="small text-secondary mt-3 mb-2">
                                        {{ $score['message'] }}
                                    </p>

                                    <small class="text-secondary">
                                        Date: {{ $score['date'] ?? 'Not recorded' }}
                                    </small>

                                    <hr>

                                    <small class="text-secondary">
                                        <i class="bi bi-lock me-1"></i>

                                        {{ $key === 'fast'
                                            ? 'Externally recorded'
                                            : 'Auto-calculated' }}
                                    </small>

                                </div>
                            </div>

                        @endforeach

                    </div>

                </div>

            @endforeach

        </div>
    </section>

    {{-- Trend Charts --}}
    <section class="modern-card mb-4">

        <h2 class="section-title">Liver Score Trends</h2>

        <p class="text-secondary small">
            Compare available scores across the four study visits.
        </p>

        <div class="row g-3">

            @foreach (['fib4', 'apri', 'nfs', 'fast'] as $key)

                <div class="col-md-6">
                    <div class="border rounded-4 p-3">

                        <h3 class="h6 fw-bold mb-3">
                            {{ strtoupper($key === 'fib4' ? 'FIB-4' : $key) }} Trend
                        </h3>

                        @if (count(array_filter($series[$key], fn ($value) => $value !== null)))

                            <div style="height: 230px;">
                                <canvas id="chart-{{ $key }}"></canvas>
                            </div>

                        @else

                            <div class="text-center text-secondary py-5">
                                <i class="bi bi-graph-up fs-2 d-block mb-2"></i>
                                No score values available.
                            </div>

                        @endif

                    </div>
                </div>

            @endforeach

        </div>
    </section>

    {{-- Score Comparison Table --}}
    <section class="modern-card mb-4">

        <h2 class="section-title">Visit-wise Score Comparison</h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Study Visit</th>
                        <th>FIB-4</th>
                        <th>APRI</th>
                        <th>NFS</th>
                        <th>FAST</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($rows as $row)
                        <tr>
                            <th>{{ $row['label'] }}</th>

                            @foreach ($row['scores'] as $key => $score)
                                <td>
                                    {{ $score['value'] !== null
                                        ? number_format($score['value'], $precision[$key])
                                        : '—' }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

        <small class="text-secondary">
            Missing values are not treated as zero.
        </small>

    </section>

    <div class="alert alert-light border">
        <i class="bi bi-info-circle me-1"></i>
        These scores support clinical assessment.
        Clinical risk interpretation requires clinician review.
    </div>

</div>
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const series = {{ \Illuminate\Support\Js::from($series) }};

    const colors = {
        fib4: '#176da3',
        apri: '#0d9488',
        nfs: '#7c3aed',
        fast: '#d97706'
    };

    if (typeof Chart === 'undefined') return;

    Object.keys(colors).forEach(key => {

        const canvas = document.getElementById('chart-' + key);

        if (!canvas) return;

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: series.labels,
                datasets: [{
                    label: key.toUpperCase(),
                    data: series[key],
                    borderColor: colors[key],
                    backgroundColor: colors[key],
                    borderWidth: 2,
                    pointRadius: 5,
                    tension: 0,
                    spanGaps: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false
                    }
                }
            }
        });

    });

});
</script>

@endpush
