
@extends('layouts.patients')

@section('title', 'Full Patient History')

@push('styles')
<style>

    /* ========================================
       FULL PATIENT HISTORY
    ======================================== */

    .patient-history {
        color: #23384d;
        font-size: 14px;
    }

    /* Page header */

    .history-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .history-page-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .history-eyebrow {
        color: #176da3;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .history-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        color: white;
        padding: 26px;
        border-radius: 14px;
        margin-bottom: 24px;
    }

    .history-avatar {
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        background: rgba(255,255,255,.15);
        border-radius: 14px;
        font-size: 28px;
        font-weight: 700;
    }

    .history-banner h2 {
        font-size: 23px;
        font-weight: 700;
        color: white;
        margin-bottom: 6px;
    }

    .history-banner-details {
        font-size: 12px;
        color: #c5dce9;
        line-height: 1.8;
    }

    /* Report information */

    .history-report-meta {
        background: #eef6fc;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 9px;
        padding: 17px 20px;
        margin-bottom: 24px;
        font-size: 12px;
        color: #526579;
    }

    /* Statistics */

    .history-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.04);
    }

    .history-stat-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 10px;
        font-size: 22px;
    }

    .history-stat-icon.green {
        background: #e7f4ed;
        color: #246d46;
    }

    .history-stat-icon.amber {
        background: #fff3da;
        color: #83570a;
    }

    .history-stat-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 5px;
    }

    .history-stat-value {
        font-size: 27px;
        color: #0f2a43;
        font-weight: 700;
        margin: 0;
        line-height: 1.2;
    }

    /* Navigation sidebar */

    .history-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 4px 18px rgba(15,42,67,.04);
    }

    .history-navigation h2 {
        font-size: 15px;
        color: #0f2a43;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .history-navigation a {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 11px 10px;
        color: #526579;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        margin-bottom: 5px;
    }

    .history-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    .history-navigation a i {
        color: #176da3;
        font-size: 16px;
    }

    /* Report cards */

    .history-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 13px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        scroll-margin-top: 100px;
    }

    .history-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 19px 22px;
        border-bottom: 1px solid #e0e9ef;
    }

    .history-card-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 19px;
    }

    .history-card-header h2,
    .history-card-header h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 0;
    }

    .history-card-body {
        padding: 23px;
    }

    /* Existing record partial */

    .history-value {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .patient-history dl dt {
        font-size: 12px;
        font-weight: 600;
        color: #607387;
        margin-bottom: 8px;
    }

    .patient-history dl dd {
        font-size: 13px;
        color: #23384d;
        overflow-wrap: anywhere;
        margin-bottom: 14px;
    }

    /* Study visit table */

    .history-table {
        font-size: 13px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .history-table thead th {
        background: #f3f7fa;
        color: #607387;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
        padding: 14px;
    }

    .history-table tbody td {
        padding: 14px;
        border-color: #e7edf3;
        vertical-align: middle;
    }

    /* Visit status badges */

    .history-status {
        display: inline-block;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 20px;
    }

    .history-completed {
        background: #e7f4ed;
        color: #246d46;
    }

    .history-scheduled {
        background: #eaf3fb;
        color: #176da3;
    }

    .history-unscheduled {
        background: #edf1f5;
        color: #64748b;
    }

    /* Individual visit heading */

    .history-visit {
        margin-bottom: 32px;
        scroll-margin-top: 100px;
    }

    .history-visit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        background: #eaf3fb;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .history-visit-header h2 {
        font-size: 20px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 7px;
    }

    /* Medication cards */

    .history-medication {
        padding: 18px;
        border: 1px solid #e0e9ef;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 18px;
    }

    .history-medication:last-child {
        margin-bottom: 0;
    }

    .history-medication h4,
    .history-medication h5 {
        font-size: 14px;
        font-weight: 700;
        color: #176da3;
        margin-bottom: 15px;
    }

    .history-empty {
        padding: 24px;
        text-align: center;
        background: #f8fafc;
        border: 1px dashed #d4dfe8;
        border-radius: 8px;
        color: #607387;
        font-size: 13px;
    }

    /* Action buttons */

    .patient-history .btn {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .history-confidential {
        background: #edf7f3;
        border: 1px solid #d4e9de;
        color: #246d46;
        padding: 19px;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.8;
    }

    /* Responsive layout */

    @media (min-width: 1200px) {
        .history-sidebar {
            position: sticky;
            top: 90px;
        }
    }

    @media (max-width: 767px) {

        .history-page-header h1 {
            font-size: 24px;
        }

        .history-card-header,
        .history-card-body,
        .history-banner {
            padding: 16px;
        }

        .history-stat-value {
            font-size: 24px;
        }

    }

    /* A4 print formatting */

    @media print {

        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: white !important;
            color: black !important;
            font-size: 10pt !important;
        }

        .ehr-sidebar,
        .ehr-topbar,
        .ehr-footer,
        .page-breadcrumb,
        .history-controls,
        .history-sidebar-column,
        .history-stats {
            display: none !important;
        }

        .ehr-shell {
            margin: 0 !important;
            width: 100% !important;
        }

        .ehr-main {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        .patient-history {
            width: 100% !important;
            font-size: 10pt !important;
        }

        .history-report-content {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }

        .history-banner {
            background: white !important;
            color: black !important;
            border: 1px solid #cccccc;
            border-radius: 0;
        }

        .history-banner h2,
        .history-banner-details {
            color: black !important;
        }

        .history-avatar {
            display: none !important;
        }

        .history-card,
        .patient-history .card {
            box-shadow: none !important;
            border: 1px solid #cccccc !important;
            border-radius: 0 !important;
        }

        .history-card-body,
        .patient-history .card-body {
            padding: 12px !important;
        }

        .patient-history .table-responsive {
            overflow: visible !important;
        }

        .history-visit {
            break-before: page;
        }

        .patient-history h2,
        .patient-history h3,
        .patient-history h4 {
            break-after: avoid;
        }

        .patient-history thead {
            display: table-header-group;
        }

        .patient-history tr {
            break-inside: avoid;
        }

        .history-visit-header {
            background: white !important;
            border-radius: 0 !important;
        }

    }

</style>
@endpush

@section('content')

@php

    $timePoints = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    $recordedTimePoints = $visitHistory
        ->pluck('visit.time_point')
        ->all();

    $completedVisits = collect($visitHistory)
        ->filter(fn ($entry) =>
            $entry['visit']->visited_at !== null
        )->count();

    $scheduledVisits = collect($visitHistory)
        ->filter(fn ($entry) =>
            $entry['visit']->visited_at === null
        )->count();

@endphp

<article class="patient-history">

    {{-- Page heading --}}

    <header class="history-page-header">

        <div>

            <p class="history-eyebrow">
                CLINICAL WORKSPACE / PATIENT HISTORY
            </p>

            <h1>Full Patient History</h1>

            <p class="text-secondary mb-0">
                Review patient records and longitudinal clinical information.
            </p>

        </div>

        <div class="d-flex flex-wrap gap-2 history-controls">

            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Patient Profile

            </a>

            <button
                id="print-patient-history"
                type="button"
                class="btn btn-primary"
            >

                <i class="bi bi-printer me-1"></i>
                Print / Save as PDF

            </button>

        </div>

    </header>

    {{-- Patient identity --}}

    <section class="history-banner">

        <div class="d-flex align-items-center gap-3">

            <div class="history-avatar">

                {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

            </div>

            <div>

                <h2>{{ $patient->full_name }}</h2>

                <div class="history-banner-details">

                    Study Code: {{ $patient->study_code }}

                    <br>

                    Patient ID: #{{ $patient->patient_id }}

                </div>

            </div>

        </div>

    </section>

    {{-- Report generation details --}}

    <div class="history-report-meta">

        <i class="bi bi-file-earmark-text me-2"></i>

        <strong>Report Generated:</strong>

        {{ $generatedAt->format('d M Y H:i') }}

        <span class="mx-2">|</span>

        <strong>Generated By:</strong>

        {{ $generatedBy }}

    </div>

    {{-- Study statistics --}}

    <div class="row g-3 mb-4 history-stats">

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon">

                    <i class="bi bi-calendar2-week"></i>

                </div>

                <div>

                    <p class="history-stat-label">
                        Recorded Visits
                    </p>

                    <p class="history-stat-value">
                        {{ count($recordedTimePoints) }}
                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon green">

                    <i class="bi bi-calendar2-check"></i>

                </div>

                <div>

                    <p class="history-stat-label">
                        Completed Visits
                    </p>

                    <p class="history-stat-value">
                        {{ $completedVisits }}
                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon amber">

                    <i class="bi bi-calendar-event"></i>

                </div>

                <div>

                    <p class="history-stat-label">
                        Scheduled Visits
                    </p>

                    <p class="history-stat-value">
                        {{ $scheduledVisits }}
                    </p>

                </div>

            </section>

        </div>

    </div>

    <div class="row g-4">

        {{-- Report navigation --}}

        <div class="col-12 col-xl-3 history-sidebar-column">

            <aside class="history-sidebar">

                <nav class="history-navigation"
                     aria-label="Patient history sections">

                    <h2>

                        <i class="bi bi-list-ul me-1"></i>
                        Report Sections

                    </h2>

                    <a href="#history-profile">

                        <i class="bi bi-person-vcard"></i>

                        Patient Profile

                    </a>

                    @foreach ($patientSections as $section)

                        <a href="#patient-history-section-{{ $loop->index }}">

                            <i class="bi bi-file-earmark-medical"></i>

                            <span>{{ $section['title'] }}</span>

                        </a>

                    @endforeach

                    <a href="#history-visit-summary">

                        <i class="bi bi-calendar2-week"></i>

                        Study Visit Summary

                    </a>

                    @foreach ($visitHistory as $entry)

                        @php($visit = $entry['visit'])

                        <a href="#history-visit-{{ $visit->visit_id }}">

                            <i class="bi bi-folder2-open"></i>

                            {{ $timePoints[$visit->time_point]
                                ?? $visit->time_point }}

                        </a>

                    @endforeach

                </nav>

            </aside>

        </div>

        {{-- Main report content --}}

        <div class="col-12 col-xl-9 history-report-content">

            {{-- Patient profile --}}

            <section class="history-card"
                     id="history-profile">

                <header class="history-card-header">

                    <span class="history-card-icon">

                        <i class="bi bi-person-vcard"></i>

                    </span>

                    <h2>Patient Profile</h2>

                </header>

                <div class="history-card-body">

                    @include('patients.partials.history-records', [
                        'records' => collect([$profile]),
                    ])

                </div>

            </section>

            {{-- Patient-level history sections --}}

            @foreach ($patientSections as $section)

                <section
                    class="history-card"
                    id="patient-history-section-{{ $loop->index }}"
                >

                    <header class="history-card-header">

                        <span class="history-card-icon">

                            <i class="bi bi-clipboard2-pulse"></i>

                        </span>

                        <h2>{{ $section['title'] }}</h2>

                    </header>

                    <div class="history-card-body">

                        @include('patients.partials.history-records', [
                            'records' => $section['records'],
                        ])

                    </div>

                </section>

            @endforeach

            {{-- Study visit summary --}}

            <section class="history-card"
                     id="history-visit-summary">

                <header class="history-card-header">

                    <span class="history-card-icon">

                        <i class="bi bi-calendar2-week"></i>

                    </span>

                    <h2>Study Visit Summary</h2>

                </header>

                <div class="history-card-body">

                    <div class="table-responsive">

                        <table class="table table-hover history-table">

                            <thead>

                                <tr>
                                    <th scope="col">Time Point</th>
                                    <th scope="col">Due Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Completed On</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($visitHistory as $entry)

                                    @php($visit = $entry['visit'])

                                    <tr>

                                        <td class="fw-semibold">

                                            <a href="#history-visit-{{ $visit->visit_id }}"
                                               class="text-decoration-none">

                                                {{ $timePoints[$visit->time_point]
                                                    ?? $visit->time_point }}

                                            </a>

                                        </td>

                                        <td>

                                            {{ $visit->due_date?->format('d M Y') ?? '—' }}

                                        </td>

                                        <td>

                                            @if ($visit->visited_at)

                                                <span class="history-status history-completed">

                                                    Completed

                                                </span>

                                            @else

                                                <span class="history-status history-scheduled">

                                                    Scheduled

                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            {{ $visit->visited_at?->format('d M Y H:i') ?? '—' }}

                                        </td>

                                    </tr>

                                @endforeach

                                @foreach ($timePoints as $key => $label)

                                    @if (!in_array($key, $recordedTimePoints, true))

                                        <tr>

                                            <td class="fw-semibold">

                                                {{ $label }}

                                            </td>

                                            <td>—</td>

                                            <td>

                                                <span class="history-status history-unscheduled">

                                                    Unscheduled

                                                </span>

                                            </td>

                                            <td>—</td>

                                        </tr>

                                    @endif

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

            {{-- Individual study visit records --}}

            @foreach ($visitHistory as $entry)

                @php($visit = $entry['visit'])

                <section
                    class="history-visit"
                    id="history-visit-{{ $visit->visit_id }}"
                >

                    <header class="history-visit-header">

                        <div>

                            <h2>

                                <i class="bi bi-folder2-open me-2"></i>

                                {{ $timePoints[$visit->time_point]
                                    ?? $visit->time_point }}

                                — Visit Records

                            </h2>

                            <p class="small text-secondary mb-0">

                                Due Date:

                                {{ $visit->due_date?->format('d M Y') ?? 'Not recorded' }}

                                · Visit ID: {{ $visit->visit_id }}

                            </p>

                        </div>

                        @if ($visit->visited_at)

                            <span class="history-status history-completed">

                                <i class="bi bi-check-circle me-1"></i>
                                Completed

                            </span>

                        @else

                            <span class="history-status history-scheduled">

                                <i class="bi bi-calendar-event me-1"></i>
                                Scheduled

                            </span>

                        @endif

                    </header>

                    {{-- Clinical visit sections --}}

                    @foreach ($entry['sections'] as $section)

                        <section class="history-card">

                            <header class="history-card-header">

                                <span class="history-card-icon">

                                    <i class="bi bi-journal-medical"></i>

                                </span>

                                <h3>{{ $section['title'] }}</h3>

                            </header>

                            <div class="history-card-body">

                                @include('patients.partials.history-records', [
                                    'records' => $section['records'],
                                ])

                            </div>

                        </section>

                    @endforeach

                    {{-- Treatment and adherence --}}

                    <section class="history-card">

                        <header class="history-card-header">

                            <span class="history-card-icon">

                                <i class="bi bi-capsule"></i>

                            </span>

                            <h3>Treatment & Medication Adherence</h3>

                        </header>

                        <div class="history-card-body">

                            @if ($entry['medications'] === null)

                                <div class="history-empty">

                                    <i class="bi bi-info-circle me-1"></i>

                                    Treatment records are not available.

                                </div>

                            @elseif ($entry['medications']->isEmpty())

                                <div class="history-empty">

                                    <i class="bi bi-clipboard me-1"></i>

                                    No treatment records entered.

                                </div>

                            @else

                                @foreach ($entry['medications'] as $medication)

                                    <article class="history-medication">

                                        <h4>

                                            <i class="bi bi-capsule me-1"></i>

                                            Treatment {{ $loop->iteration }}

                                        </h4>

                                        @include('patients.partials.history-records', [
                                            'records' => collect([
                                                $medication['details'],
                                            ]),
                                        ])

                                        <hr>

                                        <h5>

                                            <i class="bi bi-clipboard2-check me-1"></i>

                                            Adherence Assessment

                                        </h5>

                                        @include('patients.partials.history-records', [
                                            'records' => $medication['adherence'],
                                        ])

                                    </article>

                                @endforeach

                            @endif

                        </div>

                    </section>

                </section>

            @endforeach

            {{-- Confidentiality notice --}}

            <div class="history-confidential">

                <strong>

                    <i class="bi bi-shield-lock me-1"></i>

                    Confidential Medical Record

                </strong>

                <p class="mb-0 mt-2">

                    Confidential — for authorized medical use only.

                    Not recorded does not mean absent or normal.

                </p>

            </div>

        </div>

    </div>

</article>

@endsection

@push('scripts')
<script>

    document.getElementById('print-patient-history')
        ?.addEventListener('click', () => window.print());

</script>
@endpush
