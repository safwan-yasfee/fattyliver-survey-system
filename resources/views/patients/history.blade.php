@extends('layouts.patients')

@section('title', __('clinical_history.Full Patient History'))

@push('styles')
<style>

    .patient-history {
        color: #23384d;
        font-size: 14px;
    }

    /* Page Header */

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

    /* Patient Identity Banner */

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

    /* Report Information */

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

    /* Navigation Sidebar */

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

    /* Report Cards */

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

    /* Record Details */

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

    /* Study Visit Table */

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

    /* Visit Status */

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

    /* Individual Visit */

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

    /* Medication Records */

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

    /* Buttons */

    .patient-history .btn {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Confidentiality */

    .history-confidential {
        background: #edf7f3;
        border: 1px solid #d4e9de;
        color: #246d46;
        padding: 19px;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.8;
    }

    /* Bangla Typography */

    html[lang="bn"] .history-eyebrow {
        letter-spacing: .3px;
    }

    html[lang="bn"] .patient-history {
        line-height: 1.8;
    }

    html[lang="bn"] .history-navigation a,
    html[lang="bn"] .history-card-header h2,
    html[lang="bn"] .history-card-header h3 {
        line-height: 1.7;
    }

    /* Responsive Layout */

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

    /* A4 Print Formatting */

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

    /*
    |--------------------------------------------------------------------------
    | Translation Helper
    |--------------------------------------------------------------------------
    */

    $t = static function (string $label): string {

        $key = 'clinical_history.' . $label;

        $translated = __($key);

        return $translated === $key
            ? $label
            : $translated;
    };


    /*
    |--------------------------------------------------------------------------
    | Additional Section Title Translations
    |--------------------------------------------------------------------------
    */

    $sectionLabels = [

        'Medical History' => __('ui.medical_history'),

        'Lifestyle & Diet' => __('ui.lifestyle'),

        'Lifestyle and Diet' => __('ui.lifestyle'),

        'Anthropometric & Vitals' => __('ui.vitals'),

        'Anthropometric and Vitals' => __('ui.vitals'),

        'Vitals' => __('ui.vitals'),

        'Biochemical / Laboratory Results' => __('ui.lab_results'),

        'Laboratory Results' => __('ui.lab_results'),

        'Lab Results' => __('ui.lab_results'),

        'Imaging' => __('ui.imaging'),

        'Medication & Adherence' => __('ui.adherence'),

        'Treatment' => __('ui.treatment'),

        'Adverse Events' => __('ui.adverse_events'),

        'Diet & Exercise Counselling' => __('ui.counselling'),

        'Diet and Exercise Counselling' => __('ui.counselling'),

        'Follow-up Notes' => __('ui.follow_up'),

        'Doctor Suggestions' => __('ui.doctor_suggestion'),

        'Eligibility' => __('ui.eligibility'),

        'Consent' => __('ui.consent'),

    ];


    $translateSection = static function (string $label)
        use ($sectionLabels, $t): string {

        return $sectionLabels[$label] ?? $t($label);
    };


    /*
    |--------------------------------------------------------------------------
    | Localized Date Display
    |--------------------------------------------------------------------------
    */

    $formatDate = static function (
        $date,
        string $format = 'd M Y'
    ): string {

        if (!$date) {

            return '—';

        }

        return \Carbon\Carbon::parse($date)
            ->locale(app()->getLocale())
            ->translatedFormat($format);
    };


    /*
    |--------------------------------------------------------------------------
    | Study Time Points
    |--------------------------------------------------------------------------
    */

    $timePoints = [

        'baseline' => __('ui.baseline'),

        'month_3' => __('ui.month_3'),

        'month_6' => __('ui.month_6'),

        'month_12' => __('ui.month_12'),

    ];


    /*
    |--------------------------------------------------------------------------
    | Visit Statistics
    |--------------------------------------------------------------------------
    */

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

    {{-- =====================================
         PAGE HEADING
    ====================================== --}}

    <header class="history-page-header">

        <div>

            <p class="history-eyebrow">

                {{ $t('CLINICAL WORKSPACE / PATIENT HISTORY') }}

            </p>

            <h1>

                {{ $t('Full Patient History') }}

            </h1>

            <p class="text-secondary mb-0">

                {{ $t('Review patient records and longitudinal clinical information.') }}

            </p>

        </div>


        <div class="d-flex flex-wrap gap-2 history-controls">

            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"
                   aria-hidden="true"></i>

                {{ $t('Patient Profile') }}

            </a>

            <button
                id="print-patient-history"
                type="button"
                class="btn btn-primary"
            >

                <i class="bi bi-printer me-1"
                   aria-hidden="true"></i>

                {{ $t('Print / Save as PDF') }}

            </button>

        </div>

    </header>


    {{-- =====================================
         PATIENT IDENTITY BANNER
    ====================================== --}}

    <section class="history-banner">

        <div class="d-flex align-items-center gap-3">

            <div class="history-avatar">

                {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

            </div>

            <div>

                <h2>

                    {{ $patient->full_name }}

                </h2>

                <div class="history-banner-details">

                    {{ $t('Study Code') }}:

                    {{ $patient->study_code }}

                    <br>

                    {{ $t('Patient ID') }}:

                    #{{ $patient->patient_id }}

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================
         REPORT GENERATION DETAILS
    ====================================== --}}

    <div class="history-report-meta">

        <i class="bi bi-file-earmark-text me-2"
           aria-hidden="true"></i>

        <strong>

            {{ $t('Report Generated:') }}

        </strong>

        {{ $formatDate($generatedAt, 'd M Y H:i') }}

        <span class="mx-2">|</span>

        <strong>

            {{ $t('Generated By:') }}

        </strong>

        {{ $generatedBy }}

    </div>


    {{-- =====================================
         STUDY STATISTICS
    ====================================== --}}

    <div class="row g-3 mb-4 history-stats">


        {{-- Recorded Visits --}}

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon">

                    <i class="bi bi-calendar2-week"
                       aria-hidden="true"></i>

                </div>

                <div>

                    <p class="history-stat-label">

                        {{ $t('Recorded Visits') }}

                    </p>

                    <p class="history-stat-value">

                        {{ count($recordedTimePoints) }}

                    </p>

                </div>

            </section>

        </div>


        {{-- Completed Visits --}}

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon green">

                    <i class="bi bi-calendar2-check"
                       aria-hidden="true"></i>

                </div>

                <div>

                    <p class="history-stat-label">

                        {{ $t('Completed Visits') }}

                    </p>

                    <p class="history-stat-value">

                        {{ $completedVisits }}

                    </p>

                </div>

            </section>

        </div>


        {{-- Scheduled Visits --}}

        <div class="col-md-4">

            <section class="history-stat">

                <div class="history-stat-icon amber">

                    <i class="bi bi-calendar-event"
                       aria-hidden="true"></i>

                </div>

                <div>

                    <p class="history-stat-label">

                        {{ $t('Scheduled Visits') }}

                    </p>

                    <p class="history-stat-value">

                        {{ $scheduledVisits }}

                    </p>

                </div>

            </section>

        </div>

    </div>


    <div class="row g-4">


        {{-- =================================
             REPORT NAVIGATION
        ================================== --}}

        <div class="col-12 col-xl-3 history-sidebar-column">

            <aside class="history-sidebar">

                <nav class="history-navigation"
                     aria-label="{{ $t('Patient history sections') }}">

                    <h2>

                        <i class="bi bi-list-ul me-1"
                           aria-hidden="true"></i>

                        {{ $t('Report Sections') }}

                    </h2>


                    {{-- Patient Profile Link --}}

                    <a href="#history-profile">

                        <i class="bi bi-person-vcard"
                           aria-hidden="true"></i>

                        {{ $t('Patient Profile') }}

                    </a>


                    {{-- Patient Section Links --}}

                    @foreach ($patientSections as $section)

                        <a href="#patient-history-section-{{ $loop->index }}">

                            <i class="bi bi-file-earmark-medical"
                               aria-hidden="true"></i>

                            <span>

                                {{ $translateSection($section['title']) }}

                            </span>

                        </a>

                    @endforeach


                    {{-- Study Visit Summary Link --}}

                    <a href="#history-visit-summary">

                        <i class="bi bi-calendar2-week"
                           aria-hidden="true"></i>

                        {{ $t('Study Visit Summary') }}

                    </a>


                    {{-- Individual Visit Links --}}

                    @foreach ($visitHistory as $entry)

                        @php($visit = $entry['visit'])

                        <a href="#history-visit-{{ $visit->visit_id }}">

                            <i class="bi bi-folder2-open"
                               aria-hidden="true"></i>

                            {{ $timePoints[$visit->time_point]
                                ?? $visit->time_point }}

                        </a>

                    @endforeach

                </nav>

            </aside>

        </div>


        {{-- =================================
             MAIN REPORT CONTENT
        ================================== --}}

        <div class="col-12 col-xl-9 history-report-content">


            {{-- Patient Profile --}}

            <section class="history-card"
                     id="history-profile">

                <header class="history-card-header">

                    <span class="history-card-icon">

                        <i class="bi bi-person-vcard"
                           aria-hidden="true"></i>

                    </span>

                    <h2>

                        {{ $t('Patient Profile') }}

                    </h2>

                </header>

                <div class="history-card-body">

                    @include('patients.partials.history-records', [
                        'records' => collect([$profile]),
                    ])

                </div>

            </section>


            {{-- =================================
                 PATIENT-LEVEL HISTORY SECTIONS
            ================================== --}}

            @foreach ($patientSections as $section)

                <section
                    class="history-card"
                    id="patient-history-section-{{ $loop->index }}"
                >

                    <header class="history-card-header">

                        <span class="history-card-icon">

                            <i class="bi bi-clipboard2-pulse"
                               aria-hidden="true"></i>

                        </span>

                        <h2>

                            {{ $translateSection($section['title']) }}

                        </h2>

                    </header>

                    <div class="history-card-body">

                        @include('patients.partials.history-records', [
                            'records' => $section['records'],
                        ])

                    </div>

                </section>

            @endforeach


            {{-- =================================
                 STUDY VISIT SUMMARY
            ================================== --}}

            <section class="history-card"
                     id="history-visit-summary">

                <header class="history-card-header">

                    <span class="history-card-icon">

                        <i class="bi bi-calendar2-week"
                           aria-hidden="true"></i>

                    </span>

                    <h2>

                        {{ $t('Study Visit Summary') }}

                    </h2>

                </header>

                <div class="history-card-body">

                    <div class="table-responsive">

                        <table class="table table-hover history-table">

                            <thead>

                                <tr>

                                    <th scope="col">

                                        {{ $t('Time Point') }}

                                    </th>

                                    <th scope="col">

                                        {{ $t('Due Date') }}

                                    </th>

                                    <th scope="col">

                                        {{ $t('Status') }}

                                    </th>

                                    <th scope="col">

                                        {{ $t('Completed On') }}

                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                {{-- Recorded Visits --}}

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

                                            {{ $formatDate($visit->due_date) }}

                                        </td>


                                        <td>

                                            @if ($visit->visited_at)

                                                <span class="history-status history-completed">

                                                    {{ $t('Completed') }}

                                                </span>

                                            @else

                                                <span class="history-status history-scheduled">

                                                    {{ $t('Scheduled') }}

                                                </span>

                                            @endif

                                        </td>


                                        <td>

                                            {{ $formatDate(
                                                $visit->visited_at,
                                                'd M Y H:i'
                                            ) }}

                                        </td>

                                    </tr>

                                @endforeach


                                {{-- Unscheduled Time Points --}}

                                @foreach ($timePoints as $key => $label)

                                    @if (!in_array($key, $recordedTimePoints, true))

                                        <tr>

                                            <td class="fw-semibold">

                                                {{ $label }}

                                            </td>

                                            <td>—</td>

                                            <td>

                                                <span class="history-status history-unscheduled">

                                                    {{ $t('Unscheduled') }}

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


            {{-- =================================
                 INDIVIDUAL STUDY VISIT RECORDS
            ================================== --}}

            @foreach ($visitHistory as $entry)

                @php($visit = $entry['visit'])

                <section
                    class="history-visit"
                    id="history-visit-{{ $visit->visit_id }}"
                >


                    {{-- Individual Visit Heading --}}

                    <header class="history-visit-header">

                        <div>

                            <h2>

                                <i class="bi bi-folder2-open me-2"
                                   aria-hidden="true"></i>

                                {{ $timePoints[$visit->time_point]
                                    ?? $visit->time_point }}

                                —

                                {{ $t('Visit Records') }}

                            </h2>

                            <p class="small text-secondary mb-0">

                                {{ $t('Due Date') }}:

                                {{ $visit->due_date
                                    ? $formatDate($visit->due_date)
                                    : $t('Not recorded') }}

                                ·

                                {{ $t('Visit ID') }}:

                                {{ $visit->visit_id }}

                            </p>

                        </div>


                        @if ($visit->visited_at)

                            <span class="history-status history-completed">

                                <i class="bi bi-check-circle me-1"
                                   aria-hidden="true"></i>

                                {{ $t('Completed') }}

                            </span>

                        @else

                            <span class="history-status history-scheduled">

                                <i class="bi bi-calendar-event me-1"
                                   aria-hidden="true"></i>

                                {{ $t('Scheduled') }}

                            </span>

                        @endif

                    </header>


                    {{-- Clinical Visit Sections --}}

                    @foreach ($entry['sections'] as $section)

                        <section class="history-card">

                            <header class="history-card-header">

                                <span class="history-card-icon">

                                    <i class="bi bi-journal-medical"
                                       aria-hidden="true"></i>

                                </span>

                                <h3>

                                    {{ $translateSection($section['title']) }}

                                </h3>

                            </header>

                            <div class="history-card-body">

                                @include('patients.partials.history-records', [
                                    'records' => $section['records'],
                                ])

                            </div>

                        </section>

                    @endforeach


                    {{-- =================================
                         TREATMENT AND MEDICATION ADHERENCE
                    ================================== --}}

                    <section class="history-card">

                        <header class="history-card-header">

                            <span class="history-card-icon">

                                <i class="bi bi-capsule"
                                   aria-hidden="true"></i>

                            </span>

                            <h3>

                                {{ $t('Treatment & Medication Adherence') }}

                            </h3>

                        </header>


                        <div class="history-card-body">


                            {{-- Treatment Module Not Available --}}

                            @if ($entry['medications'] === null)

                                <div class="history-empty">

                                    <i class="bi bi-info-circle me-1"
                                       aria-hidden="true"></i>

                                    {{ $t('Treatment records are not available.') }}

                                </div>


                            {{-- No Treatment Records --}}

                            @elseif ($entry['medications']->isEmpty())

                                <div class="history-empty">

                                    <i class="bi bi-clipboard me-1"
                                       aria-hidden="true"></i>

                                    {{ $t('No treatment records entered.') }}

                                </div>


                            {{-- Existing Medication Records --}}

                            @else

                                @foreach ($entry['medications'] as $medication)

                                    <article class="history-medication">

                                        <h4>

                                            <i class="bi bi-capsule me-1"
                                               aria-hidden="true"></i>

                                            {{ $t('Treatment') }}

                                            {{ $loop->iteration }}

                                        </h4>


                                        @include('patients.partials.history-records', [

                                            'records' => collect([
                                                $medication['details'],
                                            ]),

                                        ])


                                        <hr>


                                        <h5>

                                            <i class="bi bi-clipboard2-check me-1"
                                               aria-hidden="true"></i>

                                            {{ $t('Adherence Assessment') }}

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


            {{-- =================================
                 CONFIDENTIALITY NOTICE
            ================================== --}}

            <div class="history-confidential">

                <strong>

                    <i class="bi bi-shield-lock me-1"
                       aria-hidden="true"></i>

                    {{ $t('Confidential Medical Record') }}

                </strong>

                <p class="mb-0 mt-2">

                    {{ $t('Confidential — for authorized medical use only. Not recorded does not mean absent or normal.') }}

                </p>

            </div>

        </div>

    </div>

</article>

@endsection


{{-- =========================================
     PRINT JAVASCRIPT
========================================= --}}

@push('scripts')

<script>

    document.getElementById('print-patient-history')
        ?.addEventListener('click', () => {

            window.print();

        });

</script>

@endpush