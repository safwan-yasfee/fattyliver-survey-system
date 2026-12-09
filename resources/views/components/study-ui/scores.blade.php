@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'লিভার স্কোর প্যানেল'
    : 'Liver Score Panel')

@section('content')

@php

    $isBn = app()->getLocale() === 'bn';

    $trScore = static fn (
        string $english,
        string $bangla
    ): string => $isBn ? $bangla : $english;


    /*
    |--------------------------------------------------------------------------
    | Score names
    |--------------------------------------------------------------------------
    */

    $scoreNames = [

        'fib4' => $trScore(
            'Fibrosis-4 Index',
            'ফাইব্রোসিস-৪ সূচক'
        ),

        'apri' => $trScore(
            'AST to Platelet Ratio Index',
            'AST ও প্লেটলেট অনুপাত সূচক'
        ),

        'nfs' => $trScore(
            'NAFLD Fibrosis Score',
            'NAFLD ফাইব্রোসিস স্কোর'
        ),

        'fast' => $trScore(
            'FibroScan-AST Score',
            'ফাইব্রোস্ক্যান-AST স্কোর'
        ),

    ];


    /*
    |--------------------------------------------------------------------------
    | Preserve existing score precision
    |--------------------------------------------------------------------------
    */

    $precision = [

        'fib4' => 2,

        'apri' => 2,

        'nfs' => 3,

        'fast' => 5,

    ];


    /*
    |--------------------------------------------------------------------------
    | Study visit translations
    |--------------------------------------------------------------------------
    */

    $visitLabels = [

        'baseline' => $trScore(
            'Baseline',
            'প্রাথমিক ভিজিট'
        ),

        'month_3' => $trScore(
            '3 Months',
            '৩ মাস'
        ),

        'month_6' => $trScore(
            '6 Months',
            '৬ মাস'
        ),

        'month_12' => $trScore(
            '12 Months',
            '১২ মাস'
        ),

    ];


    $visitLabel = static fn (array $row): string =>
        $isBn
            ? ($visitLabels[$row['point']] ?? $row['label'])
            : $row['label'];


    /*
    |--------------------------------------------------------------------------
    | Patient sex display
    |--------------------------------------------------------------------------
    */

    $sexLabel = match (
        strtolower(trim((string) $patient->sex))
    ) {

        'male' => $trScore(
            'Male',
            'পুরুষ'
        ),

        'female' => $trScore(
            'Female',
            'নারী'
        ),

        'other' => $trScore(
            'Other',
            'অন্যান্য'
        ),

        default => $patient->sex
            ?: $trScore(
                'Not recorded',
                'নথিভুক্ত নয়'
            ),

    };

@endphp

<div class="modern-page">


    {{-- Page Header --}}

    <header class="d-flex justify-content-between
                   align-items-center flex-wrap gap-3 mb-4">

        <div>

            <p class="page-eyebrow mb-2">

                {{ $trScore(
                    'CLINICAL WORKSPACE / LIVER SCORES',
                    'ক্লিনিক্যাল কর্মক্ষেত্র / লিভার স্কোর'
                ) }}

            </p>

            <h1 class="page-title">

                {{ $trScore(
                    'Liver Score Panel',
                    'লিভার স্কোর প্যানেল'
                ) }}

            </h1>

            <p class="text-secondary mb-0">

                {{ $trScore(
                    'Visit-wise liver fibrosis score monitoring.',
                    'ভিজিট অনুযায়ী লিভার ফাইব্রোসিস স্কোর পর্যবেক্ষণ।'
                ) }}

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            {{ $trScore(
                'Patient Profile',
                'রোগীর প্রোফাইল'
            ) }}

        </a>

    </header>


    {{-- Patient Banner --}}

    <div class="modern-banner mb-4 d-flex
                justify-content-between align-items-center
                flex-wrap gap-3">

        <div>

            <h2 class="h4 text-white fw-bold">

                {{ $patient->full_name }}

            </h2>

            <p class="text-white-50 mb-0">

                {{ $trScore(
                    'Study Code',
                    'স্টাডি কোড'
                ) }}:

                {{ $patient->study_code }}

                · {{ $sexLabel }}

            </p>

        </div>

        <span class="badge bg-light text-dark">

            <i class="bi bi-lock me-1"></i>

            {{ $trScore(
                'Read Only',
                'শুধুমাত্র দেখার জন্য'
            ) }}

        </span>

    </div>


    {{-- Visit Tabs --}}

    <section class="modern-card mb-4">

        <h2 class="section-title">

            {{ $trScore(
                'Select Study Visit',
                'স্টাডি ভিজিট নির্বাচন করুন'
            ) }}

        </h2>

        <ul class="nav nav-pills nav-fill gap-2 mb-4"
            role="tablist">

            @foreach ($rows as $index => $row)

                <li class="nav-item"
                    role="presentation">

                    <button
                        class="nav-link border
                            {{ $index === 0 ? 'active' : '' }}"

                        id="score-tab-{{ $index }}"

                        data-bs-toggle="pill"

                        data-bs-target="#score-panel-{{ $index }}"

                        type="button"

                        role="tab"

                        aria-controls="score-panel-{{ $index }}"

                        aria-selected="{{ $index === 0
                            ? 'true'
                            : 'false' }}">

                        {{ $visitLabel($row) }}

                    </button>

                </li>

            @endforeach

        </ul>


        <div class="tab-content">

            @foreach ($rows as $index => $row)

                <div class="tab-pane fade
                    {{ $index === 0 ? 'show active' : '' }}"

                    id="score-panel-{{ $index }}"

                    role="tabpanel"

                    aria-labelledby="score-tab-{{ $index }}">


                    <div class="d-flex justify-content-between
                                flex-wrap gap-2 mb-3">

                        <h3 class="h6 fw-bold">

                            {{ $visitLabel($row) }}

                            {{ $trScore(
                                'Assessment',
                                'মূল্যায়ন'
                            ) }}

                        </h3>

                        <small class="text-secondary">

                            {{ $row['visit']?->assessment_date
                                ?->format('d M Y')

                                ?? $trScore(
                                    'Assessment date not recorded',
                                    'মূল্যায়নের তারিখ নথিভুক্ত নয়'
                                ) }}

                        </small>

                    </div>


                    {{-- Score Cards --}}

                    <div class="row g-3">

                        @foreach ($row['scores'] as $key => $score)

                            @php

                                $notScheduled =

                                    $key === 'fast'

                                    && !in_array(

                                        $row['point'],

                                        ['baseline', 'month_12'],

                                        true

                                    );

                            @endphp

                            <div class="col-sm-6 col-xl-3">

                                <div class="border rounded-4 p-3 h-100">

                                    <div class="d-flex
                                                justify-content-between">

                                        <h3 class="h6 fw-bold">

                                            {{ $score['label'] }}

                                        </h3>

                                        <i class="bi bi-lock
                                                  text-secondary"></i>

                                    </div>


                                    <p class="small text-secondary">

                                        {{ $scoreNames[$key] ?? $key }}

                                    </p>


                                    <div class="display-6 fw-bold
                                                text-primary mb-3">

                                        @if ($notScheduled)

                                            <span class="fs-4">N/A</span>

                                        @elseif ($score['value'] !== null)

                                            {{ number_format(
                                                $score['value'],
                                                $precision[$key]
                                            ) }}

                                        @else

                                            —

                                        @endif

                                    </div>


                                    {{-- Score availability --}}

                                    @if ($notScheduled)

                                        <span class="badge text-bg-light border">

                                            {{ $trScore(
                                                'Not scheduled',
                                                'নির্ধারিত নয়'
                                            ) }}

                                        </span>

                                    @elseif ($score['value'] !== null)

                                        <span class="badge text-bg-primary">

                                            {{ $key === 'fast'

                                                ? $trScore(
                                                    'Recorded',
                                                    'নথিভুক্ত'
                                                )

                                                : $trScore(
                                                    'Calculated',
                                                    'গণনা করা হয়েছে'
                                                ) }}

                                        </span>

                                    @else

                                        <span class="badge text-bg-secondary">

                                            {{ $trScore(
                                                'Unavailable',
                                                'তথ্য অনুপলব্ধ'
                                            ) }}

                                        </span>

                                    @endif


                                    {{-- Preserve existing FAST progress --}}

                                    @if (
                                        !$notScheduled
                                        && $key === 'fast'
                                        && $score['value'] !== null
                                    )

                                        <div class="progress mt-3"
                                             style="height: 8px;">

                                            <div class="progress-bar"

                                                 style="width:
                                                 {{ max(
                                                     0,
                                                     min(
                                                         100,
                                                         $score['value'] * 100
                                                     )
                                                 ) }}%">

                                            </div>

                                        </div>

                                    @endif


                                    {{-- Clinical interpretation --}}

                                    <div class="small text-secondary
                                                mt-3 mb-2">

                                        @if ($notScheduled)

                                            {{ $trScore(
                                                'FAST is scheduled at baseline and 12 months.',
                                                'FAST স্কোর প্রাথমিক ও ১২ মাসের ভিজিটের জন্য নির্ধারিত।'
                                            ) }}

                                        @else

                                            {{-- Preserve original clinical message --}}

                                            {{ $score['message'] }}

                                        @endif

                                    </div>


                                    <small class="text-secondary">

                                        {{ $trScore(
                                            'Date',
                                            'তারিখ'
                                        ) }}:

                                        {{ $notScheduled

                                            ? '—'

                                            : ($score['date']

                                                ?? $trScore(
                                                    'Not recorded',
                                                    'নথিভুক্ত নয়'
                                                )
                                            ) }}

                                    </small>

                                    <hr>


                                    <small class="text-secondary">

                                        <i class="bi bi-lock me-1"></i>

                                        {{ $key === 'fast'

                                            ? $trScore(
                                                'Externally recorded',
                                                'বাহ্যিকভাবে গণনা ও নথিভুক্ত'
                                            )

                                            : $trScore(
                                                'Auto-calculated',
                                                'স্বয়ংক্রিয়ভাবে গণনা করা হয়েছে'
                                            ) }}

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

        <h2 class="section-title">

            {{ $trScore(
                'Liver Score Trends',
                'লিভার স্কোরের পরিবর্তন'
            ) }}

        </h2>

        <p class="text-secondary small">

            {{ $trScore(
                'Compare available scores across the four study visits.',
                'চারটি স্টাডি ভিজিটের উপলব্ধ স্কোর তুলনা করুন।'
            ) }}

        </p>


        <div class="row g-3">

            @foreach (['fib4', 'apri', 'nfs', 'fast'] as $key)

                <div class="col-md-6">

                    <div class="border rounded-4 p-3">

                        <h3 class="h6 fw-bold mb-3">

                            {{ strtoupper(
                                $key === 'fib4'
                                    ? 'FIB-4'
                                    : $key
                            ) }}

                            {{ $trScore(
                                'Trend',
                                'পরিবর্তন'
                            ) }}

                        </h3>

                        @if (
                            count(
                                array_filter(
                                    $series[$key],
                                    fn ($value) => $value !== null
                                )
                            )
                        )

                            <div style="height: 230px;">

                                <canvas id="chart-{{ $key }}"></canvas>

                            </div>

                        @else

                            <div class="text-center
                                        text-secondary py-5">

                                <i class="bi bi-graph-up
                                          fs-2 d-block mb-2"></i>

                                {{ $trScore(
                                    'No score values available.',
                                    'কোনো স্কোরের মান উপলব্ধ নয়।'
                                ) }}

                            </div>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    </section>


    {{-- Score Comparison Table --}}

    <section class="modern-card mb-4">

        <h2 class="section-title">

            {{ $trScore(
                'Visit-wise Score Comparison',
                'ভিজিট অনুযায়ী স্কোর তুলনা'
            ) }}

        </h2>


        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>

                            {{ $trScore(
                                'Study Visit',
                                'স্টাডি ভিজিট'
                            ) }}

                        </th>

                        <th>FIB-4</th>

                        <th>APRI</th>

                        <th>NFS</th>

                        <th>FAST</th>

                    </tr>

                </thead>


                <tbody>

                    @foreach ($rows as $row)

                        <tr>

                            <th>

                                {{ $visitLabel($row) }}

                            </th>

                            @foreach ($row['scores'] as $key => $score)

                                <td>

                                    @if (
                                        $key === 'fast'

                                        && !in_array(

                                            $row['point'],

                                            ['baseline', 'month_12'],

                                            true

                                        )
                                    )

                                        N/A

                                    @elseif ($score['value'] !== null)

                                        {{ number_format(
                                            $score['value'],
                                            $precision[$key]
                                        ) }}

                                    @else

                                        —

                                    @endif

                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        <small class="text-secondary">

            {{ $trScore(
                'Missing values are not treated as zero. N/A indicates a score not scheduled for that visit.',
                'অনুপস্থিত মানকে শূন্য হিসেবে গণনা করা হয় না। N/A দ্বারা বোঝায় যে সংশ্লিষ্ট ভিজিটে স্কোরটি নির্ধারিত নয়।'
            ) }}

        </small>

    </section>


    {{-- Clinical Safety Notice --}}

    <div class="alert alert-light border">

        <i class="bi bi-info-circle me-1"></i>

        {{ $trScore(
            'These scores support clinical assessment. Clinical risk interpretation requires clinician review.',
            'এই স্কোরগুলো ক্লিনিক্যাল মূল্যায়নে সহায়তা করে। ক্লিনিক্যাল ঝুঁকি নির্ধারণের জন্য চিকিৎসকের পর্যালোচনা প্রয়োজন।'
        ) }}

    </div>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const series = {{ \Illuminate\Support\Js::from($series) }};

    const isBn = {{ \Illuminate\Support\Js::from($isBn) }};

    const banglaLabels = [

        'প্রাথমিক',

        '৩ মাস',

        '৬ মাস',

        '১২ মাস'

    ];

    const colors = {

        fib4: '#176da3',

        apri: '#0d9488',

        nfs: '#7c3aed',

        fast: '#d97706'

    };

    if (typeof Chart === 'undefined') return;

    if (isBn) {

        Chart.defaults.font.family =

            '"Nirmala UI", "Noto Sans Bengali", sans-serif';

    }

    const chartLabels =

        isBn && series.labels.length === banglaLabels.length

            ? banglaLabels

            : series.labels;


    Object.keys(colors).forEach(key => {

        const canvas = document.getElementById(

            'chart-' + key

        );

        if (!canvas) return;


        new Chart(canvas, {

            type: 'line',

            data: {

                labels: chartLabels,

                datasets: [{

                    label: key === 'fib4'
                        ? 'FIB-4'
                        : key.toUpperCase(),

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