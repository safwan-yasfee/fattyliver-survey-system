@extends('layouts.app')

@section('title', $patient->full_name)

@section('content')

    @php
        $isBn = app()->getLocale() === 'bn';

        $trClinical = static fn(
            string $english,
            string $bangla
        ): string => $isBn ? $bangla : $english;

        $notRecorded = $trClinical(
            'Not recorded',
            'নথিভুক্ত নয়'
        );

        /*
        |--------------------------------------------------------------------------
        | Patient information translations
        |--------------------------------------------------------------------------
        */

        $genderLabels = [
            'male' => $trClinical('Male', 'পুরুষ'),
            'female' => $trClinical('Female', 'নারী'),
            'other' => $trClinical('Other', 'অন্যান্য'),
        ];

        $genderKey = strtolower(
            trim((string) $patient->sex)
        );

        $genderLabel = $genderLabels[$genderKey]
            ?? ($patient->sex ?: $notRecorded);

        $riskLabels = [
            'normal' => $trClinical('Normal', 'স্বাভাবিক'),
            'moderate' => $trClinical('Moderate', 'মাঝারি'),
            'high' => $trClinical('High', 'উচ্চ'),
        ];

        $riskKey = strtolower(
            trim((string) ($summary['risk'] ?? ''))
        );

        /*
        |--------------------------------------------------------------------------
        | Visit timeline translations
        |--------------------------------------------------------------------------
        */

        $visitLabels = [
            'Baseline' => $trClinical(
                'Baseline',
                'প্রাথমিক ভিজিট'
            ),

            '3 Months' => $trClinical(
                '3 Months',
                '৩ মাস'
            ),

            '6 Months' => $trClinical(
                '6 Months',
                '৬ মাস'
            ),

            '12 Months' => $trClinical(
                '12 Months',
                '১২ মাস'
            ),

            '3 Month' => $trClinical(
                '3 Month',
                '৩ মাস'
            ),

            '6 Month' => $trClinical(
                '6 Month',
                '৬ মাস'
            ),

            '12 Month' => $trClinical(
                '12 Month',
                '১২ মাস'
            ),
        ];

        $statusLabels = [
            'Completed' => $trClinical(
                'Completed',
                'সম্পন্ন'
            ),

            'Due' => $trClinical(
                'Due',
                'নির্ধারিত সময় হয়েছে'
            ),

            'Missed' => $trClinical(
                'Missed',
                'অনুপস্থিত'
            ),

            'Upcoming' => $trClinical(
                'Upcoming',
                'আসন্ন'
            ),

            'Unscheduled' => $trClinical(
                'Unscheduled',
                'নির্ধারিত নয়'
            ),

            'Pending' => $trClinical(
                'Pending',
                'অপেক্ষমাণ'
            ),

            'Overdue' => $trClinical(
                'Overdue',
                'সময় অতিক্রান্ত'
            ),

            'Scheduled' => $trClinical(
                'Scheduled',
                'নির্ধারিত'
            ),

            'Not scheduled' => $trClinical(
                'Not scheduled',
                'নির্ধারিত নয়'
            ),
        ];

    @endphp

    <style>
        html[lang="bn"] .page-heading,
        html[lang="bn"] .ehr-card,
        html[lang="bn"] .patient-summary {

            font-family:
                "Nirmala UI",
                "Noto Sans Bengali",
                sans-serif;

            line-height: 1.7;
        }
    </style>


    {{-- Page Heading --}}

    <div class="page-heading">

        <div>

            <p class="eyebrow">

                {{ $trClinical(
        'Patient record',
        'রোগীর রেকর্ড'
    ) }}

                — {{ $patient->study_code }}

            </p>

            <h1>{{ $patient->full_name }}</h1>

            <p class="page-description">

                {{ $summary['age'] !== null

        ? $summary['age'] . ' ' .
        $trClinical('years', 'বছর')

        : $trClinical(
            'Age not recorded',
            'বয়স নথিভুক্ত নয়'
        ) }}

                · {{ $genderLabel }}

                · {{ $trClinical(
        'Last attendance',
        'সর্বশেষ উপস্থিতি'
    ) }}:

                {{ $summary['last_visit']
            ?->format('d M Y')
        ?? $notRecorded }}

            </p>

        </div>


        {{-- Navigation Actions --}}

        <div class="d-flex flex-wrap gap-2 no-print">

            <a href="{{ route('interface.clinical') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-2"></i>

                {{ $trClinical(
        'Patient Directory',
        'রোগীর তালিকা'
    ) }}

            </a>

            <a href="{{ route(
        'patients.show',
        $patient->patient_id
    ) }}" class="btn btn-primary">

                {{ $trClinical(
        'Full Clinical Record',
        'সম্পূর্ণ ক্লিনিক্যাল রেকর্ড'
    ) }}

            </a>

            <button type="button" class="btn btn-outline-primary" onclick="window.print()">

                <i class="bi bi-printer me-2"></i>

                {{ $trClinical(
        'Print',
        'প্রিন্ট করুন'
    ) }}

            </button>

        </div>

    </div>


    {{-- Patient Summary --}}

    <section class="ehr-card patient-summary mb-4">

        {{-- BMI --}}

        <div class="summary-item">

            <span class="summary-label">BMI</span>

            <strong>

                {{ $summary['bmi'] ?? $notRecorded }}

                @if ($summary['bmi'] !== null)

                    <small>kg/m²</small>

                @endif

            </strong>

        </div>


        {{-- Fibrosis Stage --}}

        <div class="summary-item">

            <span class="summary-label">

                {{ $trClinical(
        'Latest Fibrosis Stage',
        'সর্বশেষ ফাইব্রোসিস পর্যায়'
    ) }}

            </span>

            <strong>

                {{ $summary['stage'] ?? $notRecorded }}

            </strong>

        </div>


        {{-- ALT --}}

        <div class="summary-item">

            <span class="summary-label">

                {{ $trClinical(
        'Latest Visit ALT',
        'সর্বশেষ ভিজিটের ALT'
    ) }}

            </span>

            <strong>

                {{ $summary['latest_alt'] ?? $notRecorded }}

                @if ($summary['latest_alt'] !== null)

                    <small>U/L</small>

                @endif

            </strong>

        </div>


        {{-- Recorded Risk --}}

        <div class="summary-item">

            <span class="summary-label">

                {{ $trClinical(
        'Recorded Risk',
        'নথিভুক্ত ঝুঁকি'
    ) }}

            </span>

            @if (array_key_exists($riskKey, $riskLabels))

                <span class="risk-badge risk-{{ $riskKey }}">

                    {{ $riskLabels[$riskKey] }}

                </span>

            @elseif ($summary['risk'])

                <span class="badge bg-secondary">

                    {{ $summary['risk'] }}

                </span>

            @else

                <span class="badge bg-secondary">

                    {{ $notRecorded }}

                </span>

            @endif

        </div>

    </section>


    {{-- Visit Timeline --}}

    <section class="ehr-card mb-4" id="attendance">

        <div class="card-heading">

            <div>

                <h2>

                    {{ $trClinical(
        'Visit Timeline',
        'ভিজিটের সময়রেখা'
    ) }}

                </h2>

                <p>

                    {{ $trClinical(
        'Patient follow-up and attendance',
        'রোগীর ফলো-আপ এবং উপস্থিতি'
    ) }}

                </p>

            </div>

        </div>


        <div class="row g-3 p-3">

            @foreach ($timeline as $visit)

                @php

                    $tone = match ($visit['status']) {

                        'Completed' => 'success',

                        'Due' => 'warning',

                        'Missed' => 'danger',

                        'Upcoming' => 'primary',

                        'Overdue' => 'danger',

                        default => 'secondary',

                    };

                @endphp

                <div class="col-sm-6 col-lg-3">

                    <div class="border rounded-3 p-3 h-100">

                        <h6>

                            {{ $visitLabels[$visit['label']]
                ?? $visit['label'] }}

                        </h6>


                        <span class="badge bg-{{ $tone }}">

                            {{ $statusLabels[$visit['status']]
                ?? $visit['status'] }}

                        </span>


                        <p class="text-secondary small mt-2">

                            {{ $visit['status'] === 'Completed'

                ? $trClinical(
                    'Attendance:',
                    'উপস্থিতির তারিখ:'
                )

                : $trClinical(
                    'Scheduled:',
                    'নির্ধারিত তারিখ:'
                ) }}

                            {{ $visit['date']?->format('d M Y')
                ?? $notRecorded }}

                        </p>


                        @if ($visit['id'])

                                    <a class="btn btn-sm btn-outline-primary" href="{{ route(
                                'patients.visits.labs.edit',
                                [
                                    $patient->patient_id,
                                    $visit['id']
                                ]
                            ) }}">

                                        {{ $trClinical(
                                'Open Lab Records',
                                'ল্যাব রেকর্ড খুলুন'
                            ) }}

                                    </a>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    </section>


    <div class="row g-4">


        {{-- Laboratory Results --}}

        <div class="col-xl-7">

            <section class="ehr-card" id="laboratory">

                <div class="card-heading">

                    <div>

                        <h2>

                            {{ $trClinical(
        'Laboratory Results',
        'ল্যাবরেটরি পরীক্ষার ফলাফল'
    ) }}

                        </h2>

                        <p>

                            {{ $trClinical(
        'Latest attended visit',
        'সর্বশেষ উপস্থিত ভিজিট'
    ) }}

                            · {{ $labs->count() }}

                            {{ $trClinical(
        'recorded tests',
        'টি নথিভুক্ত পরীক্ষা'
    ) }}

                        </p>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table ehr-table align-middle">

                        <thead>

                            <tr>

                                <th>

                                    {{ $trClinical(
        'Test',
        'পরীক্ষা'
    ) }}

                                </th>

                                <th>

                                    {{ $trClinical(
        'Result',
        'ফলাফল'
    ) }}

                                </th>

                                <th>

                                    {{ $trClinical(
        'Upper Limit',
        'ঊর্ধ্বসীমা'
    ) }}

                                </th>

                                <th>

                                    {{ $trClinical(
        'Test Date',
        'পরীক্ষার তারিখ'
    ) }}

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($labs as $lab)

                                                <tr>

                                                    <td>

                                                        {{ $lab['name'] }}

                                                    </td>

                                                    <td>

                                                        {{ $lab['result']
                                ?? $notRecorded }}

                                                        <small>

                                                            {{ $lab['unit'] }}

                                                        </small>

                                                    </td>

                                                    <td>

                                                        {{ $lab['upper_limit']
                                ?? $notRecorded }}

                                                    </td>

                                                    <td>

                                                        {{ $lab['tested_at']
                                    ?->format('d M Y')
                                ?? $notRecorded }}

                                                    </td>

                                                </tr>

                            @empty

                                                    <tr>

                                                        <td colspan="4" class="text-center py-5">

                                                            {{ $trClinical(
                                    'No laboratory results available for the latest attended visit.',
                                    'সর্বশেষ উপস্থিত ভিজিটের কোনো ল্যাবরেটরি পরীক্ষার ফলাফল উপলব্ধ নয়।'
                                ) }}

                                                        </td>

                                                    </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="table-footer">

                    {{ $trClinical(
        'Recorded laboratory values. Missing reference limits are not treated as normal.',
        'নথিভুক্ত ল্যাবরেটরি পরীক্ষার মান। রেফারেন্স সীমা অনুপস্থিত থাকলে ফলাফলকে স্বাভাবিক হিসেবে গণ্য করা হয় না।'
    ) }}

                </div>

            </section>

        </div>


        {{-- Clinical Charts and Scores --}}

        <div class="col-xl-5">

            @if ($showClinicalCharts)


                    {{-- ALT and AST Chart --}}

                    <section class="ehr-card mb-4">

                        <div class="card-heading">

                            <div>

                                <h2>

                                    {{ $trClinical(
                    'ALT & AST Trend',
                    'ALT ও AST-এর পরিবর্তন'
                ) }}

                                </h2>

                                <p>

                                    {{ $trClinical(
                    'Recorded values across four visits',
                    'চারটি ভিজিটের নথিভুক্ত মান'
                ) }}

                                </p>

                            </div>

                        </div>


                        @if (
                                    collect($chartData['alt'])
                                        ->whereNotNull()
                                        ->isNotEmpty()

                                    ||

                                    collect($chartData['ast'])
                                        ->whereNotNull()
                                        ->isNotEmpty()
                                )

                                <div class="chart-container">

                                    <canvas id="enzymeChart" aria-label="{{ $trClinical(
                                'ALT and AST trend',
                                'ALT ও AST-এর পরিবর্তনের চার্ট'
                            ) }}">

                                    </canvas>

                                </div>

                        @else

                                <p class="text-secondary p-4">

                                    {{ $trClinical(
                                'No recorded ALT or AST trend data available.',
                                'ALT অথবা AST-এর পরিবর্তনের কোনো নথিভুক্ত তথ্য উপলব্ধ নয়।'
                            ) }}

                                </p>

                        @endif

                    </section>


                    {{-- Liver Score Navigation --}}

                    <section class="ehr-card fib4-card mb-4">

                        <div class="card-heading">

                            <div>

                                <h2>

                                    {{ $trClinical(
                    'Liver Scores',
                    'লিভার স্কোর'
                ) }}

                                </h2>

                                <p>FIB-4, APRI, NFS & FAST</p>

                            </div>

                        </div>


                        <div class="p-3">

                            <p class="text-secondary">

                                {{ $trClinical(
                    'Review available calculated and externally recorded liver scores across the study visits.',
                    'স্টাডি ভিজিটগুলোর উপলব্ধ গণনাকৃত ও বাহ্যিকভাবে নথিভুক্ত লিভার স্কোর পর্যালোচনা করুন।'
                ) }}

                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route(
                    'study-ui.scores',
                    $patient
                ) }}" class="btn btn-primary">

                                    <i class="bi bi-graph-up me-1"></i>

                                    {{ $trClinical(
                    'Open Liver Scores',
                    'লিভার স্কোর খুলুন'
                ) }}

                                </a>


                                <a href="{{ route(
                    'patients.show',
                    $patient->patient_id
                ) }}" class="btn btn-outline-primary">

                                    {{ $trClinical(
                    'Open Full Clinical Record',
                    'সম্পূর্ণ ক্লিনিক্যাল রেকর্ড খুলুন'
                ) }}

                                </a>

                            </div>

                        </div>

                    </section>

            @endif

        </div>

    </div>
    @if ($showClinicalCharts && $progressComparison)

        @include('patients.partials.progress-comparison', [
            'progressComparison' => $progressComparison
        ])

    @endif

@endsection


@push('scripts')

    @if ($showClinicalCharts)

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
        </script>

        <script>

            (() => {

                const canvas = document.getElementById(
                    'enzymeChart'
                );

                if (!canvas || typeof Chart === 'undefined') {

                    return;

                }

                const data = {{ \Illuminate\Support\Js::from($chartData) }};

                const isBn = {{ \Illuminate\Support\Js::from($isBn) }};

                const visitLabels = {

                    'Baseline': 'প্রাথমিক',

                    '3 Months': '৩ মাস',

                    '6 Months': '৬ মাস',

                    '12 Months': '১২ মাস',

                    '3 Month': '৩ মাস',

                    '6 Month': '৬ মাস',

                    '12 Month': '১২ মাস'

                };

                const labels = isBn

                    ? data.labels.map(
                        label => visitLabels[label] ?? label
                    )

                    : data.labels;


                if (isBn) {

                    Chart.defaults.font.family =

                        '"Nirmala UI", "Noto Sans Bengali", sans-serif';

                }


                new Chart(canvas, {

                    type: 'line',

                    data: {

                        labels: labels,

                        datasets: [

                            {

                                label: 'ALT',

                                data: data.alt,

                                borderColor: '#698BAA',

                                backgroundColor: '#698BAA',

                                borderWidth: 2,

                                pointRadius: 4,

                                tension: 0.25,

                                spanGaps: false

                            },

                            {

                                label: 'AST',

                                data: data.ast,

                                borderColor: '#75A9A5',

                                backgroundColor: '#75A9A5',

                                borderWidth: 2,

                                pointRadius: 4,

                                tension: 0.25,

                                spanGaps: false

                            }

                        ]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {

                            legend: {

                                position: 'bottom'

                            }

                        },

                        scales: {

                            y: {

                                beginAtZero: false

                            }

                        }

                    }

                });

            })();

        </script>

    @endif

@endpush