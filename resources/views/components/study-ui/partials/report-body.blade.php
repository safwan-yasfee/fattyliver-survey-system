@can('view-patient-records')
@php
    $reportBodyBn = app()->getLocale() === 'bn';

    $reportBodyLabels = [

        // Patient information

        '01. Patient Information' =>
            '০১. রোগীর তথ্য',

        'Patient ID' => 'রোগীর আইডি',
        'Full Name' => 'পূর্ণ নাম',
        'Study Code' => 'গবেষণা কোড',
        'Age at Report Date' => 'রিপোর্টের তারিখে বয়স',
        'Date of Birth' => 'জন্মতারিখ',
        'Sex' => 'লিঙ্গ',
        'Male' => 'পুরুষ',
        'Female' => 'নারী',
        'Other' => 'অন্যান্য',
        'Phone' => 'ফোন নম্বর',
        'Occupation' => 'পেশা',
        'Residence' => 'বাসস্থান',
        'Urban' => 'শহর',
        'Rural' => 'গ্রাম',
        'Education' => 'শিক্ষাগত যোগ্যতা',
        'Email' => 'ইমেইল',
        'Address' => 'ঠিকানা',

        'Not recorded' => 'নথিভুক্ত নয়',

        // Study visit summary

        '02. Study Visit Summary' =>
            '০২. গবেষণা ভিজিটের সারসংক্ষেপ',

        'Study Visit' => 'গবেষণা ভিজিট',
        'Visit' => 'ভিজিট',
        'Due Date' => 'নির্ধারিত তারিখ',
        'Assessment Date' => 'মূল্যায়নের তারিখ',
        'Status' => 'অবস্থা',

        'Baseline' => 'প্রাথমিক ভিজিট',
        '3 Months' => '৩ মাস',
        '6 Months' => '৬ মাস',
        '12 Months' => '১২ মাস',

        '3 Month' => '৩ মাস',
        '6 Month' => '৬ মাস',
        '12 Month' => '১২ মাস',

        'Unscheduled' => 'সময় নির্ধারিত নয়',
        'Completed' => 'সম্পন্ন',
        'Missed' => 'অনুপস্থিত',
        'Overdue' => 'সময়সীমা অতিক্রান্ত',
        'Scheduled' => 'নির্ধারিত',

        // Anthropometric and vital measurements

        '03. Anthropometric & Vital Measurements' =>
            '০৩. শারীরিক ও গুরুত্বপূর্ণ স্বাস্থ্য পরিমাপ',

        'Measurement' => 'পরিমাপ',

        'Weight (kg)' => 'ওজন (kg)',
        'Height (cm)' => 'উচ্চতা (cm)',
        'Waist (cm)' => 'কোমরের পরিধি (cm)',

        'Systolic BP (mmHg)' =>
            'সিস্টোলিক রক্তচাপ (mmHg)',

        'Diastolic BP (mmHg)' =>
            'ডায়াস্টোলিক রক্তচাপ (mmHg)',

        'Heart Rate (bpm)' =>
            'হৃদস্পন্দন (bpm)',

        // Liver fibrosis scores

        '04. Liver Fibrosis Score Comparison' =>
            '০৪. লিভার ফাইব্রোসিস স্কোরের তুলনা',

        'Date unavailable' =>
            'তারিখ অনুপলব্ধ',

        'FIB-4, APRI and NFS are automatically calculated from available clinical data.' =>
            'উপলব্ধ ক্লিনিক্যাল তথ্য থেকে FIB-4, APRI এবং NFS স্বয়ংক্রিয়ভাবে গণনা করা হয়।',

        'FAST is externally calculated and recorded.' =>
            'FAST বাহ্যিকভাবে গণনা করে নথিভুক্ত করা হয়।',

        'Clinical interpretation requires clinician review.' =>
            'ক্লিনিক্যাল ব্যাখ্যার জন্য চিকিৎসকের পর্যালোচনা প্রয়োজন।',

        // Laboratory results

        '05. Laboratory & Biochemical Results' =>
            '০৫. ল্যাবরেটরি ও বায়োকেমিক্যাল পরীক্ষার ফলাফল',

        'Laboratory Test' =>
            'ল্যাবরেটরি পরীক্ষা',

        'Result' => 'ফলাফল',
        'Unit' => 'একক',

        'Upper Reference Limit' =>
            'রেফারেন্সের ঊর্ধ্বসীমা',

        'Test Date' => 'পরীক্ষার তারিখ',

        'No laboratory results recorded for this visit.' =>
            'এই ভিজিটের কোনো ল্যাবরেটরি ফলাফল নথিভুক্ত নেই।',

        // Clinical record availability

        '06. Clinical Record Availability' =>
            '০৬. ক্লিনিক্যাল রেকর্ডের প্রাপ্যতা',

        'Clinical Section' =>
            'ক্লিনিক্যাল বিভাগ',

        'Record Status' =>
            'রেকর্ডের অবস্থা',

        'Medical History' =>
            'চিকিৎসার ইতিহাস',

        'Lifestyle & Diet' =>
            'জীবনযাপন ও খাদ্যাভ্যাস',

        'Consent Record' =>
            'সম্মতিপত্রের রেকর্ড',

        'Eligibility Review' =>
            'যোগ্যতা পর্যালোচনা',

        'Recorded' => 'নথিভুক্ত',
        'Record exists' => 'রেকর্ড রয়েছে',
        'Review exists' => 'পর্যালোচনা রয়েছে',

        'Record availability does not indicate approval, eligibility or valid consent status.' =>
            'রেকর্ডের উপস্থিতি অনুমোদন, যোগ্যতা অথবা বৈধ সম্মতির অবস্থা নিশ্চিত করে না।',

        // Treatment and follow-up

        '07. Treatment & Follow-up Overview' =>
            '০৭. চিকিৎসা ও ফলো-আপের সারসংক্ষেপ',

        'Treatment Records' =>
            'চিকিৎসার রেকর্ড',

        'Follow-ups' => 'ফলো-আপ',
        'Diet Plan' => 'খাদ্য পরিকল্পনা',

        'Adverse Event Records' =>
            'প্রতিকূল ঘটনার রেকর্ড',

        'Counts indicate saved records, not treatment effectiveness or absence of adverse events.' =>
            'সংখ্যাগুলো সংরক্ষিত রেকর্ড নির্দেশ করে; চিকিৎসার কার্যকারিতা অথবা প্রতিকূল ঘটনার অনুপস্থিতি নির্দেশ করে না।',

        // Doctor suggestions

        '08. Doctor Suggestions' =>
            '০৮. চিকিৎসকের পরামর্শ',

        'Author unavailable' =>
            'পরামর্শ প্রদানকারীর তথ্য অনুপলব্ধ',

        'No doctor suggestions recorded.' =>
            'চিকিৎসকের কোনো পরামর্শ নথিভুক্ত নেই।',

        // Clinical charts

        '09. Clinical Trend Charts' =>
            '০৯. ক্লিনিক্যাল পরিবর্তনের চার্ট',

        'Charts represent recorded study visit values.' =>
            'চার্টে গবেষণা ভিজিটের নথিভুক্ত মান প্রদর্শিত হয়।',

        'Missing measurements are not treated as zero.' =>
            'অনুপলব্ধ পরিমাপকে শূন্য হিসেবে গণ্য করা হয় না।',

        'Trend lines are not connected across missing visits.' =>
            'তথ্য অনুপলব্ধ থাকা ভিজিটের মধ্য দিয়ে ট্রেন্ড লাইন সংযুক্ত করা হয় না।',

        'ALT and AST require unambiguous dated results with comparable laboratory units.' =>
            'ALT এবং AST-এর জন্য সুস্পষ্ট তারিখসহ তুলনাযোগ্য ল্যাবরেটরি এককের ফলাফল প্রয়োজন।',

        // Report notes

        'Report Notes:' =>
            'রিপোর্টের নোট:',

        'A dash (—) represents unavailable or unrecorded data.' =>
            'ড্যাশ (—) অনুপলব্ধ অথবা নথিভুক্ত না করা তথ্য নির্দেশ করে।',

        'N/A represents a score not scheduled for that visit.' =>
            'N/A সংশ্লিষ্ট ভিজিটের জন্য নির্ধারিত নয় এমন স্কোর নির্দেশ করে।',

        'Missing values must not be interpreted as zero.' =>
            'অনুপলব্ধ মানকে শূন্য হিসেবে ব্যাখ্যা করা যাবে না।',

        'This report reflects available records at the time of generation.' =>
            'এই রিপোর্ট তৈরির সময় উপলব্ধ রেকর্ডগুলো এতে প্রতিফলিত হয়েছে।',
    ];

    $trReportBody = static fn(string $label): string =>
        $reportBodyBn
            ? ($reportBodyLabels[$label] ?? $label)
            : $label;

    $age = \App\Services\ClinicalCalculator::age(
        $patient->date_of_birth?->format('Y-m-d'),
        $generatedAt->format('Y-m-d')
    );

    $patientFields = [
        'Patient ID' => $patient->patient_id,
        'Full Name' => $patient->full_name,
        'Study Code' => $patient->study_code,
        'Age at Report Date' => $age !== null ? $age . ($reportBodyBn ? ' বছর' : ' years') : null,
        'Date of Birth' => $patient->date_of_birth?->format('d M Y'),
        'Sex' => $patient->sex !== null ? $trReportBody($patient->sex) : null,
        'Phone' => $patient->phone,
        'Occupation' => $patient->occupation,
        'Residence' => $patient->residence_type !== null ? $trReportBody($patient->residence_type) : null,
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

    <h2>{{ $trReportBody('01. Patient Information') }}</h2>

    <div class="row g-3">
        @foreach ($patientFields as $label => $value)
            <div class="{{ $label === 'Address' ? 'col-12' : 'col-6' }}">
                <small class="text-secondary">{{ $trReportBody($label) }}</small>
                <div class="fw-medium" style="overflow-wrap: anywhere;">
                    {{ $value ?? $trReportBody('Not recorded') }}
                </div>
            </div>
        @endforeach
    </div>

</section>

{{-- 02. Study Visit Summary --}}
<section class="report-section">

    <h2>{{ $trReportBody('02. Study Visit Summary') }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>{{ $trReportBody('Study Visit') }}</th>
                    <th>{{ $trReportBody('Due Date') }}</th>
                    <th>{{ $trReportBody('Assessment Date') }}</th>
                    <th>{{ $trReportBody('Status') }}</th>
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
                        <th>{{ $trReportBody($row['label']) }}</th>
                        <td>
                            {{ $visit?->due_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td>
                            {{ $visit?->assessment_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td>{{ $trReportBody($status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</section>

{{-- 03. Anthropometric and Vital Measurements --}}
<section class="report-section">

    <h2>{{ $trReportBody('03. Anthropometric & Vital Measurements') }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>{{ $trReportBody('Measurement') }}</th>
                    @foreach ($rows as $row)
                        <th>{{ $trReportBody($row['label']) }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @foreach ($measurements as $field => $label)
                    <tr>
                        <th>{{ $trReportBody($label) }}</th>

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

    <h2>{{ $trReportBody('04. Liver Fibrosis Score Comparison') }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>{{ $trReportBody('Study Visit') }}</th>
                    <th>FIB-4</th>
                    <th>APRI</th>
                    <th>NFS</th>
                    <th>FAST</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <th>{{ $trReportBody($row['label']) }}</th>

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
                                                    {{ $score['date'] ?? $trReportBody('Date unavailable') }}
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
        {{ $trReportBody('FIB-4, APRI and NFS are automatically calculated from available clinical data.') }} {{ $trReportBody('FAST is externally calculated and recorded.') }}
        {{ $trReportBody('Clinical interpretation requires clinician review.') }}
    </p>

</section>

{{-- 05. Laboratory Results --}}
<section class="report-section">

    <h2>{{ $trReportBody('05. Laboratory & Biochemical Results') }}</h2>

    @foreach ($rows as $row)

        <h3 class="h6 fw-bold mt-3">
            {{ $trReportBody($row['label']) }}
        </h3>

        @if ($row['visit'] && $row['visit']->labResults->isNotEmpty())

            <div class="table-responsive">
                <table class="table table-bordered report-table">
                    <thead>
                        <tr>
                            <th>{{ $trReportBody('Laboratory Test') }}</th>
                            <th>{{ $trReportBody('Result') }}</th>
                            <th>{{ $trReportBody('Unit') }}</th>
                            <th>{{ $trReportBody('Upper Reference Limit') }}</th>
                            <th>{{ $trReportBody('Test Date') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($row['visit']->labResults as $lab)
                            <tr>
                                <td>
                                    {{ $lab->labTest?->name ?? $trReportBody('Laboratory Test') }}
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
                {{ $trReportBody('No laboratory results recorded for this visit.') }}
            </p>

        @endif

    @endforeach

</section>

{{-- 06. Clinical Record Availability --}}
<section class="report-section">

    <h2>{{ $trReportBody('06. Clinical Record Availability') }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>{{ $trReportBody('Clinical Section') }}</th>
                    <th>{{ $trReportBody('Record Status') }}</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>{{ $trReportBody('Medical History') }}</td>
                    <td>
                        {{ $patient->medicalHistory ? $trReportBody('Recorded') : $trReportBody('Not recorded') }}
                    </td>
                </tr>
                <tr>
                    <td>{{ $trReportBody('Lifestyle & Diet') }}</td>
                    <td>
                        {{ $patient->lifestyleProfile ? $trReportBody('Recorded') : $trReportBody('Not recorded') }}
                    </td>
                </tr>
                <tr>
                    <td>{{ $trReportBody('Consent Record') }}</td>
                    <td>
                        {{ $patient->latestConsent ? $trReportBody('Record exists') : $trReportBody('Not recorded') }}
                    </td>
                </tr>
                <tr>
                    <td>{{ $trReportBody('Eligibility Review') }}</td>
                    <td>
                        {{ $patient->latestEligibilityReview ? $trReportBody('Review exists') : $trReportBody('Not recorded') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p class="small text-secondary">
        {{ $trReportBody('Record availability does not indicate approval, eligibility or valid consent status.') }}
    </p>

</section>

{{-- 07. Treatment and Follow-up Overview --}}
<section class="report-section">

    <h2>{{ $trReportBody('07. Treatment & Follow-up Overview') }}</h2>

    <div class="table-responsive">
        <table class="table table-bordered report-table">
            <thead>
                <tr>
                    <th>{{ $trReportBody('Visit') }}</th>
                    <th>{{ $trReportBody('Treatment Records') }}</th>
                    <th>{{ $trReportBody('Follow-ups') }}</th>
                    <th>{{ $trReportBody('Diet Plan') }}</th>
                    <th>{{ $trReportBody('Adverse Event Records') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($rows as $row)
                            @php
                                $visit = $row['visit'];
                            @endphp

                            <tr>
                                <th>{{ $trReportBody($row['label']) }}</th>
                                <td>{{ $visit?->treatments?->count() ?? '—' }}</td>
                                <td>{{ $visit?->followUps?->count() ?? '—' }}</td>
                                <td>
                                    {{ !$visit
                    ? '—'
                    : ($visit->dietPlan ? $trReportBody('Recorded') : $trReportBody('Not recorded')) }}
                                </td>
                                <td>{{ $visit?->adverseEvents?->count() ?? '—' }}</td>
                            </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="small text-secondary">
        {{ $trReportBody('Counts indicate saved records, not treatment effectiveness or absence of adverse events.') }}
    </p>

</section>

{{-- 08. Doctor Suggestions --}}
<section class="report-section">

    <h2>{{ $trReportBody('08. Doctor Suggestions') }}</h2>

    @forelse ($suggestions as $record)

        <article class="border rounded-3 p-3 mb-3">

            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <strong>
                    {{ $record->author_name ?? $trReportBody('Author unavailable') }}
                </strong>

                <span class="small text-secondary">
                    {{ $trReportBody($timePoints[$record->time_point] ?? $record->time_point) }}
                </span>
            </div>

            <div class="small text-secondary mb-3">
                {{ $record->created_at
            ? \Illuminate\Support\Carbon::parse($record->created_at)->format('d M Y, h:i A')
            : $trReportBody('Date unavailable') }}

                · ADV-{{ $record->id }}
            </div>

            <div style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $record->suggestion }}</div>

        </article>

    @empty

        <p class="small text-secondary">
            {{ $trReportBody('No doctor suggestions recorded.') }}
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

    <h2>{{ $trReportBody('09. Clinical Trend Charts') }}</h2>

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
        {{ $trReportBody('Charts represent recorded study visit values.') }}
        {{ $trReportBody('Missing measurements are not treated as zero.') }}
        {{ $trReportBody('Trend lines are not connected across missing visits.') }}
        {{ $trReportBody('ALT and AST require unambiguous dated results with comparable laboratory units.') }}
    </p>

</section>


{{-- Report Notes --}}
<div class="border-top pt-3 small text-secondary">
    <strong>{{ $trReportBody('Report Notes:') }}</strong>
    {{ $trReportBody('A dash (—) represents unavailable or unrecorded data.') }}
    {{ $trReportBody('N/A represents a score not scheduled for that visit.') }}
    {{ $trReportBody('Missing values must not be interpreted as zero.') }}
    {{ $trReportBody('This report reflects available records at the time of generation.') }}
</div>
@endcan