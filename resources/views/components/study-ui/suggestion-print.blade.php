@can('view-patient-records')
@can('export-study-records')

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ app()->getLocale() === 'bn' ? 'চিকিৎসকের পরামর্শ' : 'Doctor Advice' }} - {{ $patient->study_code }}</title>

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
    $advicePrintBn = app()->getLocale() === 'bn';

    $advicePrintLabels = [
        'Baseline' => 'প্রাথমিক ভিজিট',
        '3 Months' => '৩ মাস',
        '6 Months' => '৬ মাস',
        '12 Months' => '১২ মাস',

        'Print / Save as PDF' =>
            'প্রিন্ট করুন / PDF হিসেবে সংরক্ষণ করুন',

        'Back' => 'ফিরে যান',

        'Fatty Liver Research & Management' =>
            'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা',

        'Clinical Study Workspace' =>
            'ক্লিনিক্যাল গবেষণা কার্যক্ষেত্র',

        'DOCTOR ADVICE' =>
            'চিকিৎসকের পরামর্শ',

        'Patient Information' => 'রোগীর তথ্য',
        'Patient Name' => 'রোগীর নাম',
        'Study Code' => 'গবেষণা কোড',
        'Date of Birth' => 'জন্মতারিখ',
        'Sex' => 'লিঙ্গ',
        'Male' => 'পুরুষ',
        'Female' => 'নারী',
        'Other' => 'অন্যান্য',
        'Visit' => 'ভিজিট',
        'Assessment Date' => 'মূল্যায়নের তারিখ',
        'Not recorded' => 'নথিভুক্ত নয়',

        'Clinical Advice & Recommendations' =>
            'ক্লিনিক্যাল পরামর্শ ও সুপারিশ',

        'Doctor Information' => 'চিকিৎসকের তথ্য',

        'Recorded By' => 'নথিভুক্ত করেছেন',

        'Author unavailable' =>
            'পরামর্শ প্রদানকারীর তথ্য অনুপলব্ধ',

        'Recorded Date' => 'নথিভুক্ত করার তারিখ',

        'Advice Reference' => 'পরামর্শের রেফারেন্স',

        "Doctor's Signature" => 'চিকিৎসকের স্বাক্ষর',

        'Confidential Clinical Document' =>
            'গোপনীয় ক্লিনিক্যাল নথি',

        'Generated from Fatty Liver Research & Patient Management System' =>
            'ফ্যাটি লিভার গবেষণা ও রোগী ব্যবস্থাপনা সিস্টেম থেকে তৈরি',

        'Printed' => 'প্রিন্ট করার সময়',
    ];

    $trAdvicePrint = static fn(string $label): string =>
        $advicePrintBn
            ? ($advicePrintLabels[$label] ?? $label)
            : $label;

    $timePoints = [
        'baseline' => $trAdvicePrint('Baseline'),
        'month_3' => $trAdvicePrint('3 Months'),
        'month_6' => $trAdvicePrint('6 Months'),
        'month_12' => $trAdvicePrint('12 Months'),
    ];
@endphp

<div class="text-center py-3 no-print">
    <button onclick="window.print()" class="btn btn-primary px-4">
        {{ $trAdvicePrint("Print / Save as PDF") }}
    </button>

    <a href="{{ route('study-ui.suggestion', [$patient, $studyVisit]) }}"
       class="btn btn-outline-secondary">
        {{ $trAdvicePrint("Back") }}
    </a>
</div>

<main class="paper">

    {{-- Report Header --}}
    <header class="report-header text-center mb-4">
        <h4 class="fw-bold mb-2">
            {{ $trAdvicePrint("Fatty Liver Research & Management") }}
        </h4>

        <p class="text-secondary mb-2">
            {{ $trAdvicePrint("Clinical Study Workspace") }}
        </p>

        <h2 class="fw-bold text-primary mb-0">
            {{ $trAdvicePrint("DOCTOR ADVICE") }}
        </h2>
    </header>

    {{-- Patient Information --}}
    <section class="mb-4">
        <h3 class="section-heading">{{ $trAdvicePrint("Patient Information") }}</h3>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>{{ $trAdvicePrint("Patient Name") }}</th>
                    <td>{{ $patient->full_name }}</td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Study Code") }}</th>
                    <td>{{ $patient->study_code }}</td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Date of Birth") }}</th>
                    <td>
                        {{ $patient->date_of_birth?->format('d M Y')
                            ?? $trAdvicePrint('Not recorded') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Sex") }}</th>
                    <td>{{ $trAdvicePrint($patient->sex ?? 'Not recorded') }}</td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Visit") }}</th>
                    <td>
                        {{ $timePoints[$studyVisit->time_point]
                            ?? $studyVisit->time_point }}
                    </td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Assessment Date") }}</th>
                    <td>
                        {{ $studyVisit->assessment_date?->format('d M Y')
                            ?? $trAdvicePrint('Not recorded') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </section>

    {{-- Doctor Advice --}}
    <section class="mb-4">
        <h3 class="section-heading">
            {{ $trAdvicePrint("Clinical Advice & Recommendations") }}
        </h3>

        <div class="advice border rounded">{{ $record->suggestion }}</div>
    </section>

    {{-- Doctor Information --}}
    <section class="mb-4">
        <h3 class="section-heading">{{ $trAdvicePrint("Doctor Information") }}</h3>

        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>{{ $trAdvicePrint("Recorded By") }}</th>
                    <td>{{ $record->author_name ?? $trAdvicePrint('Author unavailable') }}</td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Recorded Date") }}</th>
                    <td>
                        {{ $record->created_at
                            ? \Illuminate\Support\Carbon::parse($record->created_at)->format('d M Y, h:i A')
                            : $trAdvicePrint('Not recorded') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ $trAdvicePrint("Advice Reference") }}</th>
                    <td>ADV-{{ $record->id }}</td>
                </tr>
            </tbody>
        </table>

        <div class="signature">
            {{ $trAdvicePrint("Doctor's Signature") }}
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-top pt-3 mt-5 text-center">
        <small class="text-secondary">
            {{ $trAdvicePrint("Confidential Clinical Document") }}
        </small>

        <p class="small text-secondary mb-1">
            {{ $trAdvicePrint("Generated from Fatty Liver Research & Patient Management System") }}
        </p>

        <small class="text-secondary">
            {{ $trAdvicePrint('Printed') }}: {{ now()->format('d M Y, h:i A') }}
        </small>
    </footer>

</main>

</body>
</html>
@endcan
@endcan
