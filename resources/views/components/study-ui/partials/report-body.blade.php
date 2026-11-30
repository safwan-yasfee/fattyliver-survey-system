@php
    $age = \App\Services\ClinicalCalculator::age(
        $patient->date_of_birth?->format('Y-m-d'),
        $generatedAt->format('Y-m-d')
    );

    $patientFields = [
        'Patient ID' => $patient->patient_id,
        'Full Name' => $patient->full_name,
        'Study Code' => $patient->study_code,
        'Age at Report Date' => $age !== null ? $age . ' years' : null,
        'Date of Birth' => $patient->date_of_birth?->format('d M Y'),
        'Sex' => $patient->sex,
        'Phone' => $patient->phone,
        'Occupation' => $patient->occupation,
        'Residence' => $patient->residence_type,
        'Education' => $patient->education_level,
        'Email' => $patient->email,
        'Address' => $patient->address,
    ];

    $precision = [
        'fib4' => 2,
        'apri' => 2,
        'nfs' => 3,
        'fast' => 5,
    ];

    $timePoints = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    $measurements = [
        'weight_kg' => 'Weight (kg)',
        'height_cm' => 'Height (cm)',
        'waist_cm' => 'Waist (cm)',
        'systolic_bp' => 'Systolic BP (mmHg)',
        'diastolic_bp' => 'Diastolic BP (mmHg)',
        'heart_rate' => 'Heart Rate (bpm)',
    ];
@endphp

{{-- 01. Patient Information --}}
<section class="report-section">

    <h2>01. Patient Information</h2>

    <div class="row g-3">
        @foreach ($patientFields as $label => $value)
            <div class="{{ $label === 'Address' ? 'col-12' : 'col-6' }}">
                <small class="text-secondary">{{ $label }}</small>
                <div class="fw-medium" style="overflow-wrap: anywhere;">
                    {{ $value ?? 'Not recorded' }}
                </div>
            </div>
        @endforeach
    </div>

</section>

{{-- 02. Study Visit Summary --}}
<section class="report-section">

    <h2>02. Study Visit Summary</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>Study Visit</th>
                    <th>Due Date</th>
                    <th>Assessment Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rows as $row)
                    @php
                        $visit = $row['visit'];

                        $status = match (true) {
                            !$visit => 'Unscheduled',
                            $visit->visited_at !== null => 'Completed',
                            strtolower((string) $visit->attendance_status) === 'missed' => 'Missed',
                            $visit->due_date?->lt(today()) === true => 'Overdue',
                            default => 'Scheduled',
                        };
                    @endphp

                    <tr>
                        <th>{{ $row['label'] }}</th>
                        <td>
                            {{ $visit?->due_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td>
                            {{ $visit?->assessment_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td>{{ $status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</section>

{{-- 03. Anthropometric and Vital Measurements --}}
<section class="report-section">

    <h2>03. Anthropometric & Vital Measurements</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>Measurement</th>
                    @foreach ($rows as $row)
                        <th>{{ $row['label'] }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @foreach ($measurements as $field => $label)
                    <tr>
                        <th>{{ $label }}</th>

                        @foreach ($rows as $row)
                            <td>
                                {{ $row['visit']?->vitals?->{$field} ?? '—' }}
                            </td>
                        @endforeach
                    </tr>
                @endforeach

                <tr>
                    <th>BMI (kg/m²)</th>

                    @foreach ($rows as $row)
                                    <td>
                                        {{ isset($row['calc']['bmi'])
                        ? number_format($row['calc']['bmi'], 2)
                        : '—' }}
                                    </td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

</section>

{{-- 04. Liver Fibrosis Scores --}}
<section class="report-section">

    <h2>04. Liver Fibrosis Score Comparison</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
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
                                @if (
                                        $key === 'fast' &&
                                        !in_array($row['point'], ['baseline', 'month_12'], true)
                                    )

                                    N/A

                                @elseif ($score['value'] !== null)

                                                <strong>
                                                    {{ number_format(
                                        $score['value'],
                                        $precision[$key]
                                    ) }}
                                                </strong>

                                                <div class="small text-secondary">
                                                    {{ $score['date'] ?? 'Date unavailable' }}
                                                </div>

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

    <p class="small text-secondary mb-0">
        FIB-4, APRI and NFS are automatically calculated from available
        clinical data. FAST is externally calculated and recorded.
        Clinical interpretation requires clinician review.
    </p>

</section>

{{-- 05. Laboratory Results --}}
<section class="report-section">

    <h2>05. Laboratory & Biochemical Results</h2>

    @foreach ($rows as $row)

        <h3 class="h6 fw-bold mt-3">
            {{ $row['label'] }}
        </h3>

        @if ($row['visit'] && $row['visit']->labResults->isNotEmpty())

            <div class="table-responsive">
                <table class="table table-bordered report-table">
                    <thead>
                        <tr>
                            <th>Laboratory Test</th>
                            <th>Result</th>
                            <th>Unit</th>
                            <th>Upper Reference Limit</th>
                            <th>Test Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($row['visit']->labResults as $lab)
                            <tr>
                                <td>
                                    {{ $lab->labTest?->name ?? 'Laboratory Test' }}
                                </td>
                                <td>
                                    {{ $lab->result_value
                            ?? $lab->result_text
                            ?? '—' }}
                                </td>
                                <td>{{ $lab->unit ?? '—' }}</td>
                                <td>{{ $lab->reference_upper_limit ?? '—' }}</td>
                                <td>
                                    {{ $lab->tested_at?->format('d M Y') ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <p class="small text-secondary">
                No laboratory results recorded for this visit.
            </p>

        @endif

    @endforeach

</section>

{{-- 06. Clinical Record Availability --}}
<section class="report-section">

    <h2>06. Clinical Record Availability</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>Clinical Section</th>
                    <th>Record Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Medical History</td>
                    <td>
                        {{ $patient->medicalHistory ? 'Recorded' : 'Not recorded' }}
                    </td>
                </tr>
                <tr>
                    <td>Lifestyle & Diet</td>
                    <td>
                        {{ $patient->lifestyleProfile ? 'Recorded' : 'Not recorded' }}
                    </td>
                </tr>
                <tr>
                    <td>Consent Record</td>
                    <td>
                        {{ $patient->latestConsent ? 'Record exists' : 'Not recorded' }}
                    </td>
                </tr>
                <tr>
                    <td>Eligibility Review</td>
                    <td>
                        {{ $patient->latestEligibilityReview ? 'Review exists' : 'Not recorded' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="small text-secondary">
        Record availability does not indicate approval, eligibility
        or valid consent status.
    </p>

</section>

{{-- 07. Treatment and Follow-up Overview --}}
<section class="report-section">

    <h2>07. Treatment & Follow-up Overview</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>Visit</th>
                    <th>Treatment Records</th>
                    <th>Follow-ups</th>
                    <th>Diet Plan</th>
                    <th>Adverse Event Records</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rows as $row)
                            @php
                                $visit = $row['visit'];
                            @endphp

                            <tr>
                                <th>{{ $row['label'] }}</th>
                                <td>{{ $visit?->treatments?->count() ?? '—' }}</td>
                                <td>{{ $visit?->followUps?->count() ?? '—' }}</td>
                                <td>
                                    {{ !$visit
                    ? '—'
                    : ($visit->dietPlan ? 'Recorded' : 'Not recorded') }}
                                </td>
                                <td>{{ $visit?->adverseEvents?->count() ?? '—' }}</td>
                            </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="small text-secondary">
        Counts indicate saved records, not treatment effectiveness
        or absence of adverse events.
    </p>

</section>

{{-- 08. Doctor Suggestions --}}
<section class="report-section">

    <h2>08. Doctor Suggestions</h2>

    @forelse ($suggestions as $record)

        <article class="border rounded-3 p-3 mb-3">

            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <strong>
                    {{ $record->author_name ?? 'Author unavailable' }}
                </strong>

                <span class="small text-secondary">
                    {{ $timePoints[$record->time_point] ?? $record->time_point }}
                </span>
            </div>

            <div class="small text-secondary mb-3">
                {{ $record->created_at
            ? \Illuminate\Support\Carbon::parse($record->created_at)->format('d M Y, h:i A')
            : 'Date unavailable' }}

                · ADV-{{ $record->id }}
            </div>

            <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $record->suggestion }}</div>

        </article>

    @empty

        <p class="small text-secondary">
            No doctor suggestions recorded.
        </p>

    @endforelse

</section>


{{-- 09. Clinical Trend Charts --}}
@php
    $bmiValues = array_map(
        fn($row) => $row['calc']['bmi'] ?? null,
        $rows
    );

    $labSeries = function ($code) use ($rows) {
        return array_map(function ($row) use ($code) {
            $results = $row['visit']?->labResults;

            if (!$results) {
                return null;
            }

            $matches = $results->filter(
                fn($item) =>
                    strtoupper(trim((string) $item->labTest?->test_code)) === $code
            );

            if ($matches->count() !== 1) {
                return null;
            }

            $lab = $matches->first();

            if (
                !in_array(
                    strtolower(trim((string) $lab->unit)),
                    ['u/l', 'iu/l'],
                    true
                ) ||
                !is_numeric($lab->result_value) ||
                !$lab->tested_at
            ) {
                return null;
            }

            return (float) $lab->result_value;
        }, $rows);
    };

    $charts = [
        [
            'title' => 'FIB-4 Trend',
            'values' => $series['fib4'],
            'unit' => 'Fibrosis-4 Index',
            'color' => '#176da3',
            'precision' => 2,
        ],
        [
            'title' => 'APRI Trend',
            'values' => $series['apri'],
            'unit' => 'APRI Score',
            'color' => '#0d9488',
            'precision' => 2,
        ],
        [
            'title' => 'NFS Trend',
            'values' => $series['nfs'],
            'unit' => 'NAFLD Fibrosis Score',
            'color' => '#7c3aed',
            'precision' => 3,
        ],
        [
            'title' => 'FAST Trend',
            'values' => $series['fast'],
            'unit' => 'Externally recorded score',
            'color' => '#d97706',
            'precision' => 5,
        ],
        [
            'title' => 'BMI Trend',
            'values' => $bmiValues,
            'unit' => 'kg/m²',
            'color' => '#2563eb',
            'precision' => 2,
        ],
        [
            'title' => 'ALT Trend',
            'values' => $labSeries('ALT'),
            'unit' => 'U/L',
            'color' => '#0891b2',
            'precision' => 2,
        ],
        [
            'title' => 'AST Trend',
            'values' => $labSeries('AST'),
            'unit' => 'U/L',
            'color' => '#be185d',
            'precision' => 2,
        ],
    ];
@endphp

<section class="report-section">

    <h2>09. Clinical Trend Charts</h2>

    <div class="row g-3">

        @foreach ($charts as $chart)

            <div class="col-12 col-md-6 report-chart-column">

                @include('components.study-ui.partials.report-chart', [
                    'chartTitle' => $chart['title'],
                    'chartLabels' => ['Baseline', '3M', '6M', '12M'],
                    'values' => $chart['values'],
                    'chartUnit' => $chart['unit'],
                    'chartColor' => $chart['color'],
                    'chartPrecision' => $chart['precision'],
                ])

            </div>

        @endforeach

    </div>

    <p class="small text-secondary mt-3">
        Charts represent recorded study visit values.
        Missing measurements are not treated as zero.
        Trend lines are not connected across missing visits.
        ALT and AST require unambiguous dated results
        with comparable laboratory units.
    </p>

</section>


{{-- Report Notes --}}
<div class="border-top pt-3 small text-secondary">
    <strong>Report Notes:</strong>
    A dash (—) represents unavailable or unrecorded data.
    N/A represents a score not scheduled for that visit.
    Missing values must not be interpreted as zero.
    This report reflects available records at the time of generation.
</div>