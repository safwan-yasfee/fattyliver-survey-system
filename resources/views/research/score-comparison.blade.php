
@extends('layouts.patients')
@section('title', 'Research Score Comparison')

@section('content')
<div class="modern-page">

    {{-- Page header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">RESEARCH WORKSPACE / SCORE ANALYSIS</p>
            <h1 class="page-title mb-1">Research Score Comparison</h1>
            <p class="text-secondary mb-0">
                Compare baseline and 12-month liver assessment scores.
            </p>
        </div>

        <a href="{{ route('dashboard.research.patients') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Research Patient List
        </a>
    </header>

    {{-- Research patient banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3"
         style="background: linear-gradient(120deg, #104c50, #168477);">

        <div>
            <p class="small text-white-50 mb-1">PATIENT STUDY CODE</p>
            <h2 class="h4 fw-bold text-white">{{ $patient->study_code }}</h2>
            <p class="text-white-50 mb-0">Longitudinal Liver Score Assessment</p>
        </div>

        <span class="badge bg-light text-dark">
            Baseline vs. 12 Months
        </span>
    </div>

    {{-- Assessment dates --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Baseline Assessment', $baselineVisit?->assessment_date],
            ['12-month Assessment', $month12Visit?->assessment_date]
        ] as [$label, $date])

            <div class="col-md-6">
                <div class="modern-card mb-0 h-100 d-flex align-items-center gap-3">
                    <div class="modern-avatar">
                        <i class="bi bi-calendar2-check fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-secondary">{{ $label }}</div>
                        <div class="fs-5 fw-bold">
                            {{ $date?->format('d M Y') ?? 'Not recorded' }}
                        </div>
                    </div>
                </div>
            </div>

        @endforeach
    </div>

    {{-- Individual score cards --}}
    <div class="row g-3 mb-4">
        @foreach ($rows as $row)

            <div class="col-sm-6 col-xl-3">
                <section class="modern-card mb-0 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="section-title mb-0">{{ $row['label'] }}</h2>
                        <div class="modern-avatar">
                            <i class="bi bi-activity"></i>
                        </div>
                    </div>

                    <p class="small text-secondary">{{ $row['method'] }}</p>

                    <div class="row g-2">
                        @foreach ([
                            'baseline' => 'Baseline',
                            'month12' => '12 Months'
                        ] as $key => $label)

                            <div class="col-6">
                                <div class="bg-light rounded-3 p-3 h-100">
                                    <div class="small text-secondary mb-2">{{ $label }}</div>

                                    <div class="fw-bold text-primary">
                                        {{ $row[$key] !== null
                                            ? number_format((float) $row[$key], $row['precision'])
                                            : ($row['label'] === 'FAST' ? 'Not recorded' : 'Not calculated') }}
                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </div>

                    <div class="border-top mt-3 pt-3">
                        <div class="small text-secondary mb-1">Numeric Change</div>

                        <div class="fs-5 fw-bold">
                            @if ($row['difference'] !== null)
                                {{ $row['difference'] > 0 ? '+' : '' }}{{ number_format(
                                    $row['difference'], $row['precision']
                                ) }}
                            @else
                                <span class="small text-secondary">Not available</span>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

        @endforeach
    </div>

    {{-- Comparison table --}}
    <section class="modern-card">

        <h2 class="section-title">
            <i class="bi bi-bar-chart me-2"></i>
            Baseline–12 Months Score Comparison
        </h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Score</th>
                        <th scope="col">Method</th>
                        <th scope="col">Baseline</th>
                        <th scope="col">12 Months</th>
                        <th scope="col">Numeric Change</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <th scope="row">
                                <span class="badge text-bg-light">{{ $row['label'] }}</span>
                            </th>

                            <td>{{ $row['method'] }}</td>

                            @foreach ([
                                'baseline' => 'baseline_date',
                                'month12' => 'month12_date'
                            ] as $key => $dateKey)

                                <td>
                                    @if ($row[$key] !== null)
                                        <strong>
                                            {{ number_format(
                                                (float) $row[$key],
                                                $row['precision']
                                            ) }}
                                        </strong>
                                    @else
                                        <span class="text-secondary">
                                            {{ $row['label'] === 'FAST'
                                                ? 'Not recorded'
                                                : 'Not calculated' }}
                                        </span>
                                    @endif

                                    <div class="small text-secondary mt-1">
                                        {{ $row[$dateKey] ?? 'Date unavailable' }}
                                    </div>
                                </td>

                            @endforeach

                            <td>
                                @if ($row['difference'] !== null)
                                    <span class="fw-semibold">
                                        {{ $row['difference'] > 0 ? '+' : '' }}{{ number_format(
                                            $row['difference'],
                                            $row['precision']
                                        ) }}
                                    </span>
                                @else
                                    <span class="text-secondary">Not available</span>

                                    <div class="small text-secondary">
                                        {{ $row['comparison_note'] }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="alert alert-info small mt-4 mb-0">
            <strong>Comparison Method:</strong>
            Numeric change = 12-month score minus baseline score.

            Dates below individual scores refer to the laboratory
            test date or externally reported FAST assessment date.

            This comparison does not assign a clinical risk category.
        </div>
    </section>

    {{-- Calculation and report details --}}
    <section class="modern-card">
        <h2 class="section-title">
            <i class="bi bi-calculator me-2"></i>
            Calculation &amp; Report Details
        </h2>

        <div class="accordion" id="scoreDetails">
            @foreach ($rows as $row)

                <div class="accordion-item rounded-3 mb-3 overflow-hidden">

                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#score-detail-{{ $loop->index }}"
                                aria-expanded="false"
                                aria-controls="score-detail-{{ $loop->index }}">
                            {{ $row['label'] }} — {{ $row['method'] }}
                        </button>
                    </h3>

                    <div id="score-detail-{{ $loop->index }}"
                         class="accordion-collapse collapse">

                        <div class="accordion-body">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 h-100">
                                        <h4 class="h6 fw-bold">Baseline</h4>
                                        <div class="preserve-text">{{ $row['baseline_note'] }}</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 h-100">
                                        <h4 class="h6 fw-bold">12 Months</h4>
                                        <div class="preserve-text">{{ $row['month12_note'] }}</div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    </section>

    <p class="small text-secondary text-center">
        <i class="bi bi-shield-lock me-1"></i>
        Confidential research information — authorized access only.
    </p>

</div>
@endsection
