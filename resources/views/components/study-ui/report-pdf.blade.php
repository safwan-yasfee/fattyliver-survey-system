
@can('view-patient-records')
@can('export-study-records')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Patient Report</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #23384d;
            line-height: 1.5;
        }

        .header {
            border-bottom: 3px solid #176da3;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #0f2a43;
            font-size: 22px;
            margin: 0;
        }

        .subtitle {
            color: #64748b;
            font-size: 11px;
        }

        .section {
            margin-bottom: 20px;
        }

        h2 {
            color: #0f2a43;
            font-size: 13px;
            border-bottom: 1px solid #dce6ef;
            padding-bottom: 7px;
            page-break-after: avoid;
        }

        h3 {
            font-size: 11px;
            page-break-after: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #dce6ef;
            padding: 7px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        th {
            background: #eaf3fb;
            color: #0f2a43;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .muted {
            color: #64748b;
            font-size: 9px;
        }

        .advice {
            white-space: pre-wrap;
            word-wrap: break-word;
            margin-bottom: 15px;
        }

        .footer {
            border-top: 2px solid #176da3;
            padding-top: 15px;
            margin-top: 25px;
        }

        .signature {
            border-top: 1px solid #334155;
            padding-top: 8px;
            margin-top: 35px;
            text-align: center;
        }
    </style>
</head>

<body>

@php
    $precision = [
        'fib4' => 2,
        'apri' => 2,
        'nfs' => 3,
        'fast' => 5,
    ];

    $age = \App\Services\ClinicalCalculator::age(
        $patient->date_of_birth?->format('Y-m-d'),
        $generatedAt->format('Y-m-d')
    );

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

    $profileFields = [
        'Patient ID' => $patient->patient_id,
        'Study Code' => $patient->study_code,
        'Full Name' => $patient->full_name,
        'Date of Birth' => $patient->date_of_birth?->format('d M Y'),
        'Age at Report Date' => $age !== null ? $age . ' years' : null,
        'Sex' => $patient->sex,
        'Phone' => $patient->phone,
        'Email' => $patient->email,
        'Occupation' => $patient->occupation,
        'Education' => $patient->education_level,
        'Residence' => $patient->residence_type,
        'Address' => $patient->address,
    ];
@endphp

{{-- Report Header --}}
<div class="header">

    <h1>Fatty Liver Research</h1>

    <div class="subtitle">
        Patient Management System
    </div>

    <h3>Clinical Patient Report</h3>

    <div>
        Generated: {{ $generatedAt->format('d M Y, h:i A') }}
    </div>

</div>

{{-- 01. Patient Information --}}
<div class="section">

    <h2>01. Patient Information</h2>

    <table>
        <tbody>
            @foreach ($profileFields as $label => $value)
                <tr>
                    <th style="width:35%;">{{ $label }}</th>
                    <td>{{ $value ?? 'Not recorded' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

{{-- 02. Study Visits --}}
<div class="section">

    <h2>02. Study Visit Summary</h2>

    <table>
        <thead>
            <tr>
                <th>Visit</th>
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

{{-- 03. Vitals --}}
<div class="section">

    <h2>03. Anthropometric & Vital Measurements</h2>

    <table>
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

{{-- 04. Liver Scores --}}
<div class="section">

    <h2>04. Liver Fibrosis Score Comparison</h2>

    <table>
        <thead>
            <tr>
                <th>Visit</th>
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

                            @if ($key === 'fast' &&
                                !in_array(
                                    $row['point'],
                                    ['baseline', 'month_12'],
                                    true
                                ))

                                N/A

                            @elseif ($score['value'] !== null)

                                <strong>
                                    {{ number_format(
                                        $score['value'],
                                        $precision[$key]
                                    ) }}
                                </strong>

                                <div class="muted">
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

    <p class="muted">
        FIB-4, APRI and NFS are calculated scores.
        FAST is externally calculated and recorded.
        Clinical interpretation requires clinician review.
    </p>

</div>

{{-- 05. Laboratory Results --}}
<div class="section">

    <h2>05. Laboratory Results</h2>

    @foreach ($rows as $row)

        <h3>{{ $row['label'] }}</h3>

        @if ($row['visit'] &&
             $row['visit']->labResults->isNotEmpty())

            <table>
                <thead>
                    <tr>
                        <th>Test</th>
                        <th>Result</th>
                        <th>Unit</th>
                        <th>Upper Limit</th>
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

                            <td>
                                {{ $lab->reference_upper_limit ?? '—' }}
                            </td>

                            <td>
                                {{ $lab->tested_at?->format('d M Y') ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <p class="muted">No laboratory results recorded.</p>

        @endif

    @endforeach

</div>

{{-- 06. Clinical Record Availability --}}
<div class="section">

    <h2>06. Clinical Record Availability</h2>

    <table>
        <tbody>
            <tr>
                <th>Medical History</th>
                <td>
                    {{ $patient->medicalHistory ? 'Recorded' : 'Not recorded' }}
                </td>
            </tr>

            <tr>
                <th>Lifestyle & Diet</th>
                <td>
                    {{ $patient->lifestyleProfile ? 'Recorded' : 'Not recorded' }}
                </td>
            </tr>

            <tr>
                <th>Consent</th>
                <td>
                    {{ $patient->latestConsent ? 'Record exists' : 'Not recorded' }}
                </td>
            </tr>

            <tr>
                <th>Eligibility</th>
                <td>
                    {{ $patient->latestEligibilityReview ? 'Review exists' : 'Not recorded' }}
                </td>
            </tr>
        </tbody>
    </table>

    <p class="muted">
        Record availability does not establish valid consent
        or eligibility approval.
    </p>

</div>

{{-- 07. Treatment Summary --}}
<div class="section">

    <h2>07. Treatment & Follow-up Summary</h2>

    <table>
        <thead>
            <tr>
                <th>Visit</th>
                <th>Treatments</th>
                <th>Follow-ups</th>
                <th>Diet Plan</th>
                <th>Adverse Events</th>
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

    <p class="muted">
        Counts represent saved records, not clinical outcomes.
    </p>

</div>

{{-- 08. Doctor Suggestions --}}
<div class="section">

    <h2>08. Doctor Suggestions</h2>

    @forelse ($suggestions as $record)

        <h3>
            {{ $timePoints[$record->time_point]
                ?? $record->time_point }}
        </h3>

        <strong>
            {{ $record->author_name ?? 'Author unavailable' }}
        </strong>

        <p class="muted">
            Reference: ADV-{{ $record->id }}

            |
            {{ $record->created_at
                ? \Illuminate\Support\Carbon::parse(
                    $record->created_at
                )->format('d M Y, h:i A')
                : 'Date unavailable' }}
        </p>

        <div class="advice">{{ $record->suggestion }}</div>

    @empty

        <p class="muted">No doctor suggestions recorded.</p>

    @endforelse

</div>

{{-- Report Footer --}}
<div class="footer">

    <p class="muted">
        A dash (—) represents missing or unavailable data.
        N/A represents a score not scheduled for the visit.
        Missing data must not be interpreted as zero.
    </p>

    <p>
        <strong>Generated By:</strong> {{ $generatedBy }}
    </p>

    <p>
        <strong>Report Date:</strong>
        {{ $generatedAt->format('d M Y') }}
    </p>

    <div class="signature">
        Authorized Signature
    </div>

    <p class="muted" style="text-align:center;">
        CONFIDENTIAL MEDICAL RECORD — AUTHORIZED USE ONLY
    </p>

</div>

</body>
</html>
@endcan
@endcan
