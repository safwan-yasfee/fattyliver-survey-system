@extends('layouts.patients')

@section('title', 'Patient Profile')

@push('styles')
    <style>
        .profile-page {
            color: #23384d;
            font-size: 14px;
        }

        .profile-page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .profile-page-heading h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
        }

        .profile-eyebrow {
            font-size: 11px;
            letter-spacing: 1.4px;
            font-weight: 700;
            color: #176da3;
            margin-bottom: 8px;
        }

        .profile-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 30px;
            border-radius: 14px;
            color: white;
            margin-bottom: 24px;
        }

        .profile-avatar {
            width: 76px;
            height: 76px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 18px;
            font-size: 32px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .profile-name {
            color: white;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .profile-code {
            font-size: 12px;
            color: #c5dce9;
            overflow-wrap: anywhere;
        }

        .profile-active {
            background: #e7f4ed;
            color: #246d46;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .profile-summary-card,
        .profile-card {
            background: white;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
        }

        .profile-summary-card {
            padding: 20px;
            height: 100%;
        }

        .profile-card {
            padding: 24px;
            margin-bottom: 24px;
        }

        .profile-summary-icon,
        .profile-module-icon {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #eaf3fb;
            color: #176da3;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .profile-summary-label,
        .profile-field-label {
            color: #607387;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .profile-summary-value {
            color: #0f2a43;
            font-size: 19px;
            font-weight: 700;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .profile-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 8px;
        }

        .profile-card-title i {
            color: #176da3;
        }

        .profile-card-description {
            color: #607387;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .profile-field {
            padding: 14px 0;
            border-bottom: 1px solid #edf1f5;
            height: 100%;
        }

        .profile-field-value {
            font-size: 13px;
            font-weight: 500;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .profile-module {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 20px;
            border: 1px solid #dce6ef;
            border-radius: 11px;
            background: white;
            text-decoration: none;
            transition: .18s ease;
        }

        .profile-module:hover {
            border-color: #176da3;
            background: #f7fbfe;
            box-shadow: 0 5px 15px rgba(15, 42, 67, .06);
            text-decoration: none;
        }

        .profile-module-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 7px;
        }

        .profile-module-description {
            font-size: 11px;
            color: #607387;
            line-height: 1.6;
            flex-grow: 1;
            margin-bottom: 15px;
        }

        .profile-module-link {
            color: #176da3;
            font-size: 12px;
            font-weight: 600;
        }

        .profile-visit {
            height: 100%;
            padding: 20px;
            border: 1px solid #e0e9ef;
            border-top: 4px solid #94a3b8;
            border-radius: 12px;
            background: white;
        }

        .profile-visit.completed {
            border-top-color: #2c8d58;
        }

        .profile-visit.scheduled {
            border-top-color: #176da3;
        }

        .profile-visit.overdue {
            border-top-color: #b8770d;
        }

        .profile-visit.missed {
            border-top-color: #c54848;
        }

        .profile-visit h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
            margin: 12px 0;
        }

        .profile-visit-date {
            font-size: 11px;
            color: #607387;
            margin-bottom: 8px;
        }

        .profile-visit-icon {
            color: #176da3;
            font-size: 23px;
        }

        .profile-visit-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .visit-status-completed {
            background: #e7f4ed;
            color: #246d46;
        }

        .visit-status-scheduled {
            background: #eaf3fb;
            color: #176da3;
        }

        .visit-status-overdue {
            background: #fff3da;
            color: #83570a;
        }

        .visit-status-missed {
            background: #fceaea;
            color: #ac3838;
        }

        .visit-status-unscheduled {
            background: #edf1f5;
            color: #64748b;
        }

        .profile-visit-action {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid #e0e9ef;
            border-radius: 8px;
            text-decoration: none;
            color: #23384d;
            font-size: 12px;
            font-weight: 600;
            height: 100%;
        }

        .profile-visit-action:hover {
            background: #eaf3fb;
            border-color: #cbdfee;
            color: #176da3;
        }

        .profile-visit-action i {
            color: #176da3;
            font-size: 18px;
        }

        .profile-visit-action .action-arrow {
            margin-left: auto;
            font-size: 12px;
            color: #94a3b8;
        }

        .profile-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .profile-page .form-control,
        .profile-page .form-select {
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            min-height: 44px;
            font-size: 13px;
        }

        .profile-page .btn {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .profile-empty {
            background: #f8fafc;
            border: 1px dashed #d4dfe8;
            padding: 20px;
            border-radius: 9px;
            color: #607387;
            text-align: center;
        }

        .profile-visit-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e0e9ef;
        }

        @media (max-width: 767px) {
            .profile-page-heading h1 {
                font-size: 24px;
            }

            .profile-banner,
            .profile-card {
                padding: 18px;
            }

            .profile-avatar {
                width: 55px;
                height: 55px;
                font-size: 23px;
            }

            .profile-banner .profile-name {
                font-size: 20px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .profile-module {
                transition: none;
            }
        }

        @media print {
            .profile-page .no-print {
                display: none !important;
            }

            .profile-card,
            .profile-summary-card {
                box-shadow: none;
                break-inside: avoid;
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

        $availableTimePoints = collect($timePoints)
            ->reject(fn ($label, $key) => $visits->has($key));

        $currentAge = \App\Services\ClinicalCalculator::age(
            $patient->date_of_birth?->format('Y-m-d'),
            today()->toDateString()
        );

       $viewer = auth()->user();

$canView = $viewer?->can('view-patient-records') ?? false;

$canEdit = $viewer?->can('manage-patient-records') ?? false;

$canSchedule = $viewer?->can('schedule-visits') ?? false;

        $profileFields = [
            'Patient ID' => $patient->patient_id,
            'Full Name' => $patient->full_name,
            'Study Code' => $patient->study_code,
            'Date of Birth' => $patient->date_of_birth?->format('d M Y'),
            'Age Today' => $currentAge !== null
                ? $currentAge . ' years'
                : null,
            'Sex' => $patient->sex,
            'Phone' => $patient->phone,
            'Residence' => $patient->residence_type,
            'Occupation' => $patient->occupation,
            'Education Level' => $patient->education_level,
            'Email' => $patient->email,
            'Address' => $patient->address,
            'Registered On' => $patient->created_at?->format('d M Y'),
        ];

        /*
        |--------------------------------------------------------------------------
        | Patient-level record modules
        |--------------------------------------------------------------------------
        */

        $patientLinks = [

            'patients.medical-history.edit' => [
                'label' => 'Medical History',
                'icon' => 'clipboard2-pulse',
                'description' =>
                    'Medical conditions and clinical background.',
            ],

            'patients.history' => [
                'label' => 'Full Patient History',
                'icon' => 'clock-history',
                'description' =>
                    'Review previous records and assessments.',
            ],

            'patients.lifestyle.edit' => [
                'label' => 'Lifestyle & Diet',
                'icon' => 'heart-pulse',
                'description' =>
                    'Lifestyle habits, dietary information and activity.',
            ],

            'patients.eligibility.edit' => [
                'label' => 'Eligibility Review',
                'icon' => 'clipboard2-check',
                'description' =>
                    'Review study inclusion and exclusion criteria.',
            ],

            'patients.consents.index' => [
                'label' => 'Patient Consent',
                'icon' => 'file-earmark-check',
                'description' =>
                    'Manage consent documents and status.',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Individual visit modules
        |--------------------------------------------------------------------------
        */

        $visitLinks = [

            'patients.visits.vitals.edit' => [
                'label' => 'Vitals & Measurements',
                'icon' => 'heart-pulse',
            ],

            'patients.visits.elastography.edit' => [
                'label' => 'Imaging / Elastography',
                'icon' => 'activity',
            ],

            'patients.visits.labs.edit' => [
                'label' => 'Lab Results',
                'icon' => 'clipboard2-data',
            ],

            'patients.visits.follow-up.index' => [
                'label' => 'Follow-up Notes',
                'icon' => 'calendar2-check',
            ],

            'patients.visits.alerts.index' => [
                'label' => 'Clinical Alerts',
                'icon' => 'exclamation-triangle',
            ],

            'patients.visits.treatments.index' => [
                'label' => 'Treatment & Medication',
                'icon' => 'capsule',
            ],

            'patients.visits.counselling.edit' => [
                'label' => 'Diet & Exercise Plan',
                'icon' => 'bicycle',
            ],

            'patients.visits.adverse-events.index' => [
                'label' => 'Adverse Events',
                'icon' => 'shield-exclamation',
            ],

            'study-ui.suggestion' => [
                'label' => 'Doctor Suggestion',
                'icon' => 'chat-square-text',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Original research visit status
        |--------------------------------------------------------------------------
        */

        $visitStatus = function ($visit) {

            if (!$visit) {

                return [
                    'label' => 'Unscheduled',
                    'class' => 'unscheduled',
                ];

            }

            if ($visit->visited_at) {

                return [
                    'label' => 'Completed',
                    'class' => 'completed',
                ];

            }

            if (
                strtolower(
                    (string) $visit->attendance_status
                ) === 'missed'
            ) {

                return [
                    'label' => 'Missed',
                    'class' => 'missed',
                ];

            }

            if (
                $visit->due_date &&
                $visit->due_date->lt(today())
            ) {

                return [
                    'label' => 'Overdue',
                    'class' => 'overdue',
                ];

            }

            return [
                'label' => 'Scheduled',
                'class' => 'scheduled',
            ];

        };

        $completedVisits = collect($timePoints)
            ->filter(
                fn ($label, $key) =>
                    $visits->get($key)?->visited_at !== null
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Patient summary cards
        |--------------------------------------------------------------------------
        */

        $summaryCards = [

            [
                'label' => 'Patient Age',

                'value' => $currentAge !== null
                    ? $currentAge . ' years'
                    : 'Not recorded',

                'icon' => 'person-vcard',
            ],

            [
                'label' => 'Sex',

                'value' => $patient->sex
                    ?? 'Not recorded',

                'icon' => 'person',
            ],

            [
                'label' => 'Completed Visits',

                'value' => $completedVisits . ' / 4',

                'icon' => 'calendar2-check',
            ],

            [
                'label' => 'Mobile Number',

                'value' => $patient->phone
                    ?? 'Not recorded',

                'icon' => 'telephone',
            ],

        ];

    @endphp


    <div class="profile-page">

        {{-- Page Heading --}}

        <header class="profile-page-heading">

            <div>

                <p class="profile-eyebrow">

                    CLINICAL WORKSPACE / PATIENT RECORD

                </p>

                <h1>Patient Profile</h1>

                <p class="text-secondary mb-0">

                    Review and manage patient information and study visits.

                </p>

            </div>

            <div class="d-flex flex-wrap gap-2 no-print">

                @if ($canEdit)

                    <a href="{{ route('patients.edit', $patient) }}"
                       class="btn btn-primary">

                        <i class="bi bi-pencil-square me-1"></i>

                        Edit Patient

                    </a>

                @endif

                <a href="{{ route('patients.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>

                    Patient List

                </a>

            </div>

        </header>


        {{-- Patient Identity Banner --}}

        <section class="profile-banner">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="profile-avatar">

                        {{ mb_strtoupper(
                            mb_substr($patient->full_name, 0, 1)
                        ) }}

                    </div>

                    <div>

                        <h2 class="profile-name">

                            {{ $patient->full_name }}

                        </h2>

                        <div class="profile-code">

                            Study Code: {{ $patient->study_code }}

                        </div>

                        <div class="profile-code mt-1">

                            Patient ID: #{{ $patient->patient_id }}

                        </div>

                    </div>

                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">

                    <span class="profile-active">

                        <i class="bi bi-check-circle me-1"></i>

                        Active Patient

                    </span>

                    @can('view-patient-records')

                        <a href="{{ route('study-ui.scores', $patient) }}"
                           class="btn btn-light no-print">

                            <i class="bi bi-activity me-1"></i>

                            Liver Score Panel

                        </a>

                        <a href="{{ route('study-ui.report', $patient) }}"
                           class="btn btn-light no-print">

                            <i class="bi bi-file-earmark-medical me-1"></i>

                            Patient Report

                        </a>

                    @endcan

                </div>

            </div>

        </section>


        {{-- Patient Summary Cards --}}

        <div class="row g-3 mb-4">

            @foreach ($summaryCards as $summary)

                <div class="col-sm-6 col-xl-3">

                    <section class="profile-summary-card">

                        <div class="profile-summary-icon">

                            <i class="bi bi-{{ $summary['icon'] }}"></i>

                        </div>

                        <p class="profile-summary-label">

                            {{ $summary['label'] }}

                        </p>

                        <p class="profile-summary-value">

                            {{ $summary['value'] }}

                        </p>

                    </section>

                </div>

            @endforeach

        </div>


        {{-- Patient Information --}}

        <section class="profile-card">

            <h2 class="profile-card-title">

                <i class="bi bi-person-vcard"></i>

                Patient Information

            </h2>

            <p class="profile-card-description">

                Registered demographic and contact information.

            </p>

            <div class="row g-3">

                @foreach ($profileFields as $label => $value)

                    <div class="{{ $label === 'Address'
                        ? 'col-12'
                        : 'col-sm-6 col-xl-4' }}">

                        <div class="profile-field">

                            <div class="profile-field-label">

                                {{ $label }}

                            </div>

                            <div class="profile-field-value">{{ $value !== null && $value !== '' ? $value : 'Not recorded' }}</div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>


        {{-- Patient Record Sections --}}

        <section class="profile-card no-print">

            <h2 class="profile-card-title">

                <i class="bi bi-grid"></i>

                Patient Record Sections

            </h2>

            <p class="profile-card-description">

                Select a section to open and manage its information.

            </p>

            <div class="row g-3">

               @foreach ($patientLinks as $routeName => $module)

    @continue(!$canView)

                    <div class="col-md-6 col-xl-4">

                        <a href="{{ route($routeName, $patient) }}"
                           class="profile-module">

                            <span class="profile-module-icon">

                                <i class="bi bi-{{ $module['icon'] }}"></i>

                            </span>

                            <span class="profile-module-title">

                                {{ $module['label'] }}

                            </span>

                            <span class="profile-module-description">

                                {{ $module['description'] }}

                            </span>

                            <span class="profile-module-link">

                                Open Section

                                <i class="bi bi-arrow-right ms-1"></i>

                            </span>

                        </a>

                    </div>

                @endforeach

            </div>

        </section>


        {{-- Study Visit Timeline --}}

        <section class="profile-card">

            <h2 class="profile-card-title">

                <i class="bi bi-calendar2-week"></i>

                Study Visit Timeline

            </h2>

            <p class="profile-card-description">

                Monitor baseline and follow-up visit progress.

            </p>

            <div class="row g-3">

                @foreach ($timePoints as $key => $label)

                    @php

                        $studyVisit = $visits->get($key);

                        $status = $visitStatus($studyVisit);

                    @endphp

                    <div class="col-sm-6 col-xl-3">

                        <article class="profile-visit {{ $status['class'] }}">

                            <div class="d-flex justify-content-between
                                        align-items-center flex-wrap gap-2">

                                <i class="bi bi-calendar-event profile-visit-icon"></i>

                                <span class="profile-visit-status visit-status-{{ $status['class'] }}">

                                    {{ $status['label'] }}

                                </span>

                            </div>

                            <h3>{{ $label }}</h3>

                            <p class="profile-visit-date">

                                Due Date:

                                {{ $studyVisit?->due_date?->format('d M Y')
                                    ?? 'Not scheduled' }}

                            </p>

                            <p class="profile-visit-date">

                                Completed:

                                {{ $studyVisit?->visited_at?->format('d M Y')
                                    ?? '—' }}

                            </p>

                            @if ($studyVisit)

                                <a href="#visit-{{ $key }}"
                                   class="btn btn-outline-primary w-100 mt-2 no-print">

                                    Open Visit

                                    <i class="bi bi-arrow-down ms-1"></i>

                                </a>

                           @elseif ($canSchedule)

    <a href="#schedule-visit"
       class="btn btn-outline-secondary w-100 mt-2 no-print">

        Schedule Visit

    </a>

@endif

                        </article>

                    </div>

                @endforeach

            </div>

        </section>


       {{-- Schedule New Visit --}}

@if ($canSchedule)

<section class="profile-card no-print"
         id="schedule-visit">

            <h2 class="profile-card-title">

                <i class="bi bi-calendar2-plus"></i>

                Schedule New Visit

            </h2>

            <p class="profile-card-description">

                Assign an available study time point and due date.

            </p>

            @if ($availableTimePoints->isEmpty())

                <div class="profile-empty">

                    <i class="bi bi-check-circle me-1"></i>

                    All four study visits have already been scheduled.

                </div>

            @else

                <form method="POST"
                      action="{{ route('patients.visits.store', $patient) }}">

                    @csrf

                    <div class="row g-3 align-items-end">

                        {{-- Study time point --}}

                        <div class="col-md-5">

                            <label for="time_point"
                                   class="form-label">

                                Study Time Point

                            </label>

                            <select id="time_point"
                                    name="time_point"
                                    class="form-select @error('time_point') is-invalid @enderror"
                                    required>

                                <option value="">

                                    Select time point

                                </option>

                                @foreach ($availableTimePoints as $key => $label)

                                    <option value="{{ $key }}"
                                            @selected(old('time_point') === $key)>

                                        {{ $label }}

                                    </option>

                                @endforeach

                            </select>

                            @error('time_point')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        {{-- Due date --}}

                        <div class="col-md-4">

                            <label for="due_date"
                                   class="form-label">

                                Due Date

                            </label>

                            <input id="due_date"
                                   name="due_date"
                                   type="date"
                                   class="form-control @error('due_date') is-invalid @enderror"
                                   value="{{ old('due_date') }}"
                                   required>

                            @error('due_date')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        {{-- Schedule visit button --}}

                        <div class="col-md-3">

                            <button type="submit"
                                    class="btn btn-primary w-100">

                                <i class="bi bi-calendar-plus me-1"></i>

                                Schedule Visit

                            </button>

                        </div>

                    </div>

                </form>

            @endif

        </section>

        @endif


        {{-- Individual Visit Records --}}

        @foreach ($timePoints as $key => $label)

            @php

                $studyVisit = $visits->get($key);

                $status = $visitStatus($studyVisit);

            @endphp

            @if ($studyVisit)

                <section class="profile-card no-print"
                         id="visit-{{ $key }}">

                    {{-- Visit heading --}}

                    <header class="profile-visit-heading">

                        <div>

                            <h2 class="profile-card-title mb-1">

                                <i class="bi bi-folder2-open"></i>

                                {{ $label }} — Clinical Records

                            </h2>

                            <p class="small text-secondary mb-0">

                                Due:

                                {{ $studyVisit->due_date?->format('d M Y')
                                    ?? 'Not recorded' }}

                                · Visit ID: {{ $studyVisit->visit_id }}

                            </p>

                        </div>

                        <span class="profile-visit-status visit-status-{{ $status['class'] }}">

                            {{ $status['label'] }}

                        </span>

                    </header>


                    {{-- Appointment Management --}}
                    {{-- Correct placement inside the individual visit loop --}}

                    @include('patients.partials.appointment-summary', [
                        'patient' => $patient,
                        'studyVisit' => $studyVisit,
                        'appointmentChanges' => $appointmentChanges,
                    ])


                    {{-- Existing clinical record modules --}}

                    <div class="row g-3">

                       @foreach ($visitLinks as $routeName => $module)

    @continue(!$canView)

                            <div class="col-md-6 col-xl-4">

                                <a href="{{ route(
                                    $routeName,
                                    [$patient, $studyVisit]
                                ) }}"
                                   class="profile-visit-action">

                                    <i class="bi bi-{{ $module['icon'] }}"></i>

                                    <span>

                                        {{ $module['label'] }}

                                    </span>

                                    <i class="bi bi-chevron-right action-arrow"></i>

                                </a>

                            </div>

                        @endforeach


                        {{-- FAST Score: Baseline and Month 12 --}}

                        @if (
                            in_array(
                                $studyVisit->time_point,
                                ['baseline', 'month_12'],
                                true
                            )
                        )

                            <div class="col-md-6 col-xl-4">

                                <a href="{{ route(
                                    'patients.visits.fast.edit',
                                    [$patient, $studyVisit]
                                ) }}"
                                   class="profile-visit-action">

                                    <i class="bi bi-calculator"></i>

                                    <span>FAST Score</span>

                                    <i class="bi bi-chevron-right action-arrow"></i>

                                </a>

                            </div>

                        @endif

                    </div>

                </section>

            @endif

        @endforeach


        {{-- Confidentiality Notice --}}

        <div class="small text-secondary text-center py-3">

            <i class="bi bi-shield-lock me-1"></i>

            Confidential patient information — authorized clinical
            and research use only.

        </div>

    </div>

@endsection