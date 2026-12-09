@can('view-patient-records')
@can('export-study-records')

<!DOCTYPE html>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'bn' ? 'bn' : 'en' }}">

@php
    $isBn = app()->getLocale() === 'bn';

    $trDocument = static fn (
        string $english,
        string $bangla
    ): string => $isBn ? $bangla : $english;

    $documentDate = $generatedAt
        ->copy()
        ->timezone('Asia/Dhaka');
@endphp

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="referrer" content="no-referrer">

    <title>
        {{ $trDocument(
            'Patient Report',
            'রোগীর প্রতিবেদন'
        ) }}
        - {{ $patient->study_code }}
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        /*
        |--------------------------------------------------------------------------
        | Report typography
        |--------------------------------------------------------------------------
        */

        body {
            background: #edf2f7;
            color: #23384d;

            font-family:
                Arial,
                "Nirmala UI",
                "Noto Sans Bengali",
                sans-serif;

            font-size: 12px;
            line-height: 1.6;
        }

        html[lang="bn"] body {

            font-family:
                "Nirmala UI",
                "Noto Sans Bengali",
                "SolaimanLipi",
                "Kalpurush",
                sans-serif;

            font-size: 13px;
            line-height: 1.8;
        }

        html[lang="bn"] button,
        html[lang="bn"] a,
        html[lang="bn"] table,
        html[lang="bn"] svg text {

            font-family:
                "Nirmala UI",
                "Noto Sans Bengali",
                sans-serif;
        }

        /*
        |--------------------------------------------------------------------------
        | Report toolbar
        |--------------------------------------------------------------------------
        */

        .report-toolbar {
            max-width: 210mm;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .report-toolbar .btn {
            border-radius: 8px;
            padding: 8px 15px;
            font-weight: 600;
        }

        .report-print-notice {
            max-width: 210mm;
            margin: 0 auto 15px;
            padding: 12px 16px;
            background: #eaf5ff;
            border: 1px solid #c8def0;
            border-radius: 10px;
            color: #17517e;
            font-size: 12px;
        }

        /*
        |--------------------------------------------------------------------------
        | A4 report document
        |--------------------------------------------------------------------------
        */

        .report-paper {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto 30px;
            background: #ffffff;
            padding: 12mm;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }

        .report-header {
            border-bottom: 3px solid #176da3;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .report-logo {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: #176da3;
            color: white;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .report-heading {
            color: #0f2a43;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .report-subtitle {
            font-size: 12px;
            color: #607387;
            margin-bottom: 5px;
        }

        /*
        |--------------------------------------------------------------------------
        | Report sections and tables
        |--------------------------------------------------------------------------
        */

        .report-section {
            margin-bottom: 24px;
        }

        .report-section h2 {
            color: #0f2a43;
            font-size: 15px;
            font-weight: 700;
            border-bottom: 1px solid #dce6ef;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background-color: #eaf3fb;
            color: #0f2a43;
            font-size: 11px;
            font-weight: 600;
        }

        .report-table td {
            font-size: 11px;
            vertical-align: middle;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #dce6ef;
            padding: 8px;
            overflow-wrap: anywhere;
        }

        html[lang="bn"] .report-table th,
        html[lang="bn"] .report-table td {
            font-size: 12px;
            line-height: 1.7;
        }

        .report-chart-column {
            margin-bottom: 10px;
        }

        /*
        |--------------------------------------------------------------------------
        | Report footer
        |--------------------------------------------------------------------------
        */

        .report-footer {
            border-top: 2px solid #176da3;
            margin-top: 30px;
            padding-top: 20px;
        }

        .signature-line {
            border-top: 1px solid #334155;
            padding-top: 8px;
            margin-top: 45px;
            text-align: center;
        }

        .confidential-note {
            color: #64748b;
            font-size: 10px;
            text-align: center;
            margin-top: 25px;
        }

        html[lang="bn"] .confidential-note {
            font-size: 11px;
        }

        /*
        |--------------------------------------------------------------------------
        | Print configuration
        |--------------------------------------------------------------------------
        */

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {

            body {
                background: white;
                font-size: 10pt;
                margin: 0;
            }

            html[lang="bn"] body {
                font-size: 10pt;
                line-height: 1.7;
            }

            .no-print {
                display: none !important;
            }

            .report-paper {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .report-header,
            .report-footer,
            .report-chart-column {

                break-inside: avoid;
                page-break-inside: avoid;

            }

            h2, h3 {
                break-after: avoid;
                page-break-after: avoid;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .table-responsive {
                overflow: visible !important;
            }

            .report-chart-column {
                width: 50% !important;
                flex: 0 0 auto;
            }

            svg {
                max-width: 100%;
                height: auto;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        @media screen and (max-width: 768px) {

            .report-paper {
                padding: 20px;
            }

            .report-toolbar {
                padding: 0 15px;
            }

            .report-print-notice {
                margin-left: 15px;
                margin-right: 15px;
            }

            .report-heading {
                font-size: 18px;
            }
        }

    </style>
</head>

<body>

    {{-- Print Toolbar --}}

    <div class="report-toolbar no-print">

        <a href="{{ route('study-ui.report', $patient) }}"
           class="btn btn-outline-secondary btn-sm">

            {{ $trDocument(
                'Back to Patient Report',
                'রোগীর প্রতিবেদনে ফিরে যান'
            ) }}

        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary btn-sm">

            {{ $trDocument(
                'Print / Save as PDF',
                'প্রিন্ট / পিডিএফ সংরক্ষণ'
            ) }}

        </button>

    </div>


    {{-- Browser printing guidance --}}

    <div class="report-print-notice no-print">

        <strong>

            {{ $trDocument(
                'PDF and Printing Instructions:',
                'পিডিএফ ও প্রিন্টের নির্দেশনা:'
            ) }}

        </strong>

        {{ $trDocument(
            'Select Print / Save as PDF, choose A4 paper and Save as PDF. Disable browser headers and footers for a clean report.',
            'প্রিন্ট / পিডিএফ সংরক্ষণ বাটনে ক্লিক করুন। A4 কাগজ নির্বাচন করুন এবং Save as PDF ব্যবহার করুন। পরিষ্কার প্রতিবেদন পেতে ব্রাউজারের হেডার ও ফুটার বন্ধ রাখুন।'
        ) }}

    </div>


    {{-- A4 Report Document --}}

    <main class="report-paper">

        {{-- Report Header --}}

        <header class="report-header">

            <div class="d-flex align-items-center gap-3">

                <div class="report-logo">

                    <svg width="36"
                         height="36"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M12 21s-8-4.5-9.5-10
                                 C1 5 8 2 12 7
                                 C16 2 23 5 21.5 11
                                 C20 16.5 12 21 12 21z"/>

                        <path d="M3 12h5l2-4 3 8 2-4h6"/>

                    </svg>

                </div>

                <div>

                    <h1 class="report-heading">

                        {{ $trDocument(
                            'Fatty Liver Research',
                            'ফ্যাটি লিভার গবেষণা'
                        ) }}

                    </h1>

                    <p class="report-subtitle">

                        {{ $trDocument(
                            'Patient Management System',
                            'রোগী ব্যবস্থাপনা সিস্টেম'
                        ) }}

                    </p>

                    <strong>

                        {{ $trDocument(
                            'Clinical Patient Report',
                            'রোগীর ক্লিনিক্যাল প্রতিবেদন'
                        ) }}

                    </strong>

                </div>

            </div>


            <div class="row g-2 mt-3">

                <div class="col-6">

                    <span class="text-secondary">

                        {{ $trDocument(
                            'Patient ID:',
                            'রোগীর আইডি:'
                        ) }}

                    </span>

                    <strong>
                        {{ $patient->patient_id }}
                    </strong>

                </div>


                <div class="col-6 text-end">

                    <span class="text-secondary">

                        {{ $trDocument(
                            'Study Code:',
                            'স্টাডি কোড:'
                        ) }}

                    </span>

                    <strong>
                        {{ $patient->study_code }}
                    </strong>

                </div>


                <div class="col-12">

                    <span class="text-secondary">

                        {{ $trDocument(
                            'Generated:',
                            'প্রতিবেদন তৈরির সময়:'
                        ) }}

                    </span>

                    {{ $documentDate->format('d M Y, h:i A') }}

                    (UTC+6)

                </div>

            </div>

        </header>


        {{-- Reusable Report Body --}}

        @include('components.study-ui.partials.report-body')


        {{-- Report Footer --}}

        <footer class="report-footer">

            <div class="row g-4">

                <div class="col-6">

                    <p class="text-secondary mb-1">

                        {{ $trDocument(
                            'Generated By',
                            'প্রতিবেদন প্রস্তুতকারী'
                        ) }}

                    </p>

                    <strong>
                        {{ $generatedBy }}
                    </strong>

                    <p class="small text-secondary mt-2">

                        {{ $documentDate->format('d M Y') }}

                    </p>

                </div>


                <div class="col-6">

                    <div class="signature-line">

                        {{ $trDocument(
                            'Authorized Signature',
                            'অনুমোদিত স্বাক্ষর'
                        ) }}

                    </div>

                </div>

            </div>


            <p class="confidential-note">

                {{ $trDocument(
                    'CONFIDENTIAL MEDICAL RECORD',
                    'গোপনীয় চিকিৎসা নথি'
                ) }}

            </p>

            <p class="confidential-note mt-1">

                {{ $trDocument(
                    'For authorized clinical and research use only. Unauthorized disclosure is prohibited.',
                    'শুধুমাত্র অনুমোদিত চিকিৎসা ও গবেষণার কাজে ব্যবহারের জন্য। অননুমোদিত প্রকাশ নিষিদ্ধ।'
                ) }}

            </p>

        </footer>

    </main>

</body>

</html>
@endcan
@endcan