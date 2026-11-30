
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <title>Doctor Advice - {{ $patient->study_code }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #edf2f7;
            color: #0f2a43;
            font-family: Arial, sans-serif;
        }

        .paper {
            width: 100%;
            max-width: 210mm;
            min-height: 297mm;
            background: white;
            margin: 25px auto;
            padding: 16mm;
            box-shadow: 0 4px 20px #00000015;
        }

        .report-header {
            border-bottom: 3px solid #176da3;
            padding-bottom: 20px;
        }

        .section-heading {
            background: #edf4fa;
            padding: 10px;
            font-size: 16px;
            font-weight: 600;
        }

        .advice {
            min-height: 150px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.8;
            padding: 15px;
        }

        .signature {
            border-top: 1px solid #334155;
            width: 200px;
            margin: 60px 0 0 auto;
            padding-top: 8px;
            text-align: center;
        }

        @page {
            size: A4;
            margin: 15mm;
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .paper {
                max-width: none;
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .signature {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

@php
    $timePoints = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];
@endphp

<div class="text-center py-3 no-print">
    <button onclick="window.print()" class="btn btn-primary px-4">
        Print / Save as PDF
    </button>

    <a href="{{ route('study-ui.suggestion', [$patient, $studyVisit]) }}"
       class="btn btn-outline-secondary">
        Back
    </a>
</div>

<main class="paper">

    {{-- Report Header --}}
    <header class="report-header text-center mb-4">
        <h4 class="fw-bold mb-2">
            Fatty Liver Research & Management
        </h4>

        <p class="text-secondary mb-2">
            Clinical Study Workspace
        </p>

        <h2 class="fw-bold text-primary mb-0">
            DOCTOR ADVICE
        </h2>
    </header>

    {{-- Patient Information --}}
    <section class="mb-4">
        <h3 class="section-heading">Patient Information</h3>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Patient Name</th>
                    <td>{{ $patient->full_name }}</td>
                </tr>

                <tr>
                    <th>Study Code</th>
                    <td>{{ $patient->study_code }}</td>
                </tr>

                <tr>
                    <th>Date of Birth</th>
                    <td>
                        {{ $patient->date_of_birth?->format('d M Y')
                            ?? 'Not recorded' }}
                    </td>
                </tr>

                <tr>
                    <th>Sex</th>
                    <td>{{ $patient->sex ?? 'Not recorded' }}</td>
                </tr>

                <tr>
                    <th>Visit</th>
                    <td>
                        {{ $timePoints[$studyVisit->time_point]
                            ?? $studyVisit->time_point }}
                    </td>
                </tr>

                <tr>
                    <th>Assessment Date</th>
                    <td>
                        {{ $studyVisit->assessment_date?->format('d M Y')
                            ?? 'Not recorded' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    {{-- Doctor Advice --}}
    <section class="mb-4">
        <h3 class="section-heading">
            Clinical Advice & Recommendations
        </h3>

        <div class="advice border rounded">{{ $record->suggestion }}</div>
    </section>

    {{-- Doctor Information --}}
    <section class="mb-4">
        <h3 class="section-heading">Doctor Information</h3>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Recorded By</th>
                    <td>{{ $record->author_name ?? 'Author unavailable' }}</td>
                </tr>

                <tr>
                    <th>Recorded Date</th>
                    <td>
                        {{ $record->created_at
                            ? \Illuminate\Support\Carbon::parse($record->created_at)->format('d M Y, h:i A')
                            : 'Not recorded' }}
                    </td>
                </tr>

                <tr>
                    <th>Advice Reference</th>
                    <td>ADV-{{ $record->id }}</td>
                </tr>
            </tbody>
        </table>

        <div class="signature">
            Doctor's Signature
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-top pt-3 mt-5 text-center">
        <small class="text-secondary">
            Confidential Clinical Document
        </small>

        <p class="small text-secondary mb-1">
            Generated from Fatty Liver Research & Patient Management System
        </p>

        <small class="text-secondary">
            Printed: {{ now()->format('d M Y, h:i A') }}
        </small>
    </footer>

</main>

</body>
</html>
