
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Report - {{ $patient->study_code }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #edf2f7;
            color: #23384d;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .report-toolbar {
            max-width: 210mm;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .report-paper {
            width: 100%;
            max-width: 210mm;
            margin: 0 auto 30px;
            background: white;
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

        .report-chart-column {
            margin-bottom: 10px;
        }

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
            }

            h2, h3 {
                break-after: avoid;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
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
            Back to Patient Report
        </a>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary btn-sm">
            Print / Save as PDF
        </button>

    </div>

    {{-- A4 Report Document --}}
    <main class="report-paper">

        {{-- Report Header --}}
        <header class="report-header">

            <div class="d-flex align-items-center gap-3">

                <div class="report-logo">

                    <svg width="36" height="36"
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
                        Fatty Liver Research
                    </h1>

                    <p class="report-subtitle">
                        Patient Management System
                    </p>

                    <strong>Clinical Patient Report</strong>
                </div>

            </div>

            <div class="row g-2 mt-3">

                <div class="col-6">
                    <span class="text-secondary">Patient ID:</span>
                    <strong>{{ $patient->patient_id }}</strong>
                </div>

                <div class="col-6 text-end">
                    <span class="text-secondary">Study Code:</span>
                    <strong>{{ $patient->study_code }}</strong>
                </div>

                <div class="col-12">
                    <span class="text-secondary">Generated:</span>

                    {{ $generatedAt->format('d M Y, h:i A') }}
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
                        Generated By
                    </p>

                    <strong>{{ $generatedBy }}</strong>

                    <p class="small text-secondary mt-2">
                        {{ $generatedAt->format('d M Y') }}
                    </p>

                </div>

                <div class="col-6">

                    <div class="signature-line">
                        Authorized Signature
                    </div>

                </div>

            </div>

            <p class="confidential-note">
                CONFIDENTIAL MEDICAL RECORD
            </p>

            <p class="confidential-note mt-1">
                For authorized clinical and research use only.
                Unauthorized disclosure is prohibited.
            </p>

        </footer>

    </main>

</body>
</html>
