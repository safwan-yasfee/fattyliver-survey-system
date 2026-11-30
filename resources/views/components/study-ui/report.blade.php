@extends('layouts.patients')
@section('title', 'Patient Report')

@push('styles')
    <style>
        .report-paper {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 30px;
            max-width: 1100px;
            margin: auto;
        }

        .report-header {
            border-bottom: 3px solid #176da3;
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .report-section {
            margin-bottom: 25px;
        }

        .report-section h2 {
            font-size: 16px;
            font-weight: 700;
            color: #0f2a43;
            border-bottom: 1px solid #e0e9ef;
            padding-bottom: 10px;
        }

        .report-table th {
            background: #eaf3fb;
            color: #0f2a43;
            font-size: 12px;
        }

        .report-table td {
            font-size: 12px;
            vertical-align: middle;
        }

        .report-logo {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: #176da3;
            color: white;
            display: grid;
            place-items: center;
            font-size: 30px;
        }

        @page {
            size: A4;
            margin: 12mm;
        }

        @media print {
            .report-paper {
                border: none;
                padding: 0;
                max-width: none;
            }

            .report-toolbar {
                display: none !important;
            }
        }
    </style>
@endpush

@section('content')

    <div class="modern-page">

        {{-- Page Header --}}
        <header class="report-toolbar d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <p class="page-eyebrow mb-2">
                    CLINICAL WORKSPACE / PATIENT REPORT
                </p>

                <h1 class="page-title">Patient Report</h1>

                <p class="text-secondary mb-0">
                    Comprehensive clinical and study visit report.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Patient Profile
                </a>

                <a href="{{ route('study-ui.scores', $patient) }}" class="btn btn-outline-primary">
                    <i class="bi bi-activity me-1"></i>
                    Liver Scores
                </a>

                <a href="{{ route('study-ui.report.print', $patient) }}" class="btn btn-primary" target="_blank"
                    rel="noopener">
                    <i class="bi bi-printer me-1"></i>
                    Print Report
                </a>

                <a href="{{ route('study-ui.report.pdf', $patient) }}" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Download PDF
                </a>

                <a href="{{ route('study-ui.report.excel', $patient) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>
                    Download Excel
                </a>

            </div>
        </header>

        {{-- Report Summary --}}
        <div class="row g-3 mb-4 report-toolbar">

            @php
                $summary = [
                    [
                        'label' => 'Study Code',
                        'value' => $patient->study_code,
                        'icon' => 'person-vcard',
                    ],
                    [
                        'label' => 'Study Visits',
                        'value' => collect($rows)
                            ->filter(fn($row) => $row['visit'] !== null)
                            ->count() . ' / 4',
                        'icon' => 'calendar2-check',
                    ],
                    [
                        'label' => 'Doctor Suggestions',
                        'value' => $suggestions->count(),
                        'icon' => 'chat-square-text',
                    ],
                    [
                        'label' => 'Report Date',
                        'value' => $generatedAt->format('d M Y'),
                        'icon' => 'file-earmark-medical',
                    ],
                ];
            @endphp

            @foreach ($summary as $item)

                <div class="col-sm-6 col-xl-3">
                    <div class="modern-card h-100">

                        <i class="bi bi-{{ $item['icon'] }} fs-3 text-primary"></i>

                        <p class="small text-secondary mt-2 mb-1">
                            {{ $item['label'] }}
                        </p>

                        <h3 class="h5 fw-bold mb-0">
                            {{ $item['value'] }}
                        </h3>

                    </div>
                </div>

            @endforeach

        </div>

        {{-- Report Paper --}}
        <article class="report-paper" id="patient-report">

            {{-- Report Header --}}
            <header class="report-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="report-logo">
                        <i class="bi bi-heart-pulse"></i>
                    </div>

                    <div>
                        <h2 class="h4 fw-bold mb-1">
                            Fatty Liver Research
                        </h2>

                        <p class="text-secondary small mb-1">
                            Patient Management System
                        </p>

                        <strong>Clinical Patient Report</strong>
                    </div>

                </div>

                <div class="d-flex justify-content-between flex-wrap gap-2 mt-3 small text-secondary">

                    <span>Patient ID: {{ $patient->patient_id }}</span>

                    <span>
                        Generated: {{ $generatedAt->format('d M Y, h:i A') }}
                    </span>

                </div>

            </header>

            {{-- Report Content --}}
            @include('components.study-ui.partials.report-body')

            {{-- Report Footer --}}
            <footer class="border-top pt-4 mt-4">

                <div class="row g-4">

                    <div class="col-6">
                        <p class="small text-secondary mb-1">
                            Generated By
                        </p>

                        <strong>{{ $generatedBy }}</strong>
                    </div>

                    <div class="col-6 text-end">

                        <div class="border-top pt-2 mt-4">
                            Authorized Signature
                        </div>

                    </div>

                </div>

                <p class="small text-secondary text-center mt-4 mb-0">

                    <i class="bi bi-shield-lock me-1"></i>
                    Confidential clinical information.
                    Authorized use only.

                </p>

            </footer>

        </article>

    </div>
@endsection