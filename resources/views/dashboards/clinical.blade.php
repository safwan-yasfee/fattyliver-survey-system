@extends('layouts.patients')

@section('title', __('ui.clinical_dashboard'))

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/clinical.css') }}?v=2">
@endpush

@section('content')

    @php
        $canAdd = auth()->user()->can('create-patients');

        $canEdit = auth()->user()->can('manage-patient-records');

        $canExport = auth()->user()->can('export-research-data');

        $canPrint = auth()->user()->can('print-patient-records');

        $timePoints = [
            'baseline' => __('ui.baseline'),
            'month_3' => __('ui.month_3'),
            'month_6' => __('ui.month_6'),
            'month_12' => __('ui.month_12'),
        ];

        $roleTitles = [
            'admin' => __('dashboard.admin_overview'),
            'doctor' => __('dashboard.clinical_review_workspace'),
            'assistant' => __('dashboard.data_entry_role'),
        ];

        $genderLabels = [
            'male' => __('ui.male'),
            'female' => __('ui.female'),
            'other' => __('ui.other'),
            'not recorded' => __('dashboard.not_recorded'),
            'not specified' => __('dashboard.not_recorded'),
        ];

        $ageLabels = [
            'Under 18' => __('dashboard.under18'),
            '18–29' => __('dashboard.age18'),
            '18-29' => __('dashboard.age18'),
            '30–39' => __('dashboard.age30'),
            '30-39' => __('dashboard.age30'),
            '40–49' => __('dashboard.age40'),
            '40-49' => __('dashboard.age40'),
            '50–59' => __('dashboard.age50'),
            '50-59' => __('dashboard.age50'),
            '60+' => __('dashboard.age60'),
            'Not recorded' => __('dashboard.not_recorded'),
        ];

        $visitLabels = [
            'Baseline' => __('ui.baseline'),
            '3 Months' => __('ui.month_3'),
            '6 Months' => __('ui.month_6'),
            '12 Months' => __('ui.month_12'),
            '3 Month' => __('ui.month_3'),
            '6 Month' => __('ui.month_6'),
            '12 Month' => __('ui.month_12'),
        ];

        $translateGender = static function ($value)
            use ($genderLabels) {

            if ($value === null || trim((string) $value) === '') {
                return __('dashboard.not_recorded');
            }

            return $genderLabels[
                strtolower(trim((string) $value))
            ] ?? $value;
        };

        $localizedCharts = $charts;

        $localizedCharts['ages']['labels'] = array_map(
            fn ($label) => $ageLabels[$label] ?? $label,
            $charts['ages']['labels'] ?? []
        );

        $localizedCharts['genders']['labels'] = array_map(
            $translateGender,
            $charts['genders']['labels'] ?? []
        );

        $localizedCharts['enzymes']['labels'] = array_map(
            fn ($label) => $visitLabels[$label]
                ?? $timePoints[$label]
                ?? $label,
            $charts['enzymes']['labels'] ?? []
        );

        $formatDate = static function ($date) {

            if (!$date) {
                return __('dashboard.not_recorded');
            }

            return \Carbon\Carbon::parse($date)
                ->locale(app()->getLocale())
                ->translatedFormat('d M Y');
        };

        $sortUrl = function (string $field) use (
            $search,
            $sort,
            $direction
        ): string {

            return route('dashboard', [
                'patient_search' => $search,
                'patient_sort' => $field,
                'patient_direction' =>
                    $sort === $field && $direction === 'asc'
                        ? 'desc'
                        : 'asc',
            ]);
        };

    @endphp

    <div class="clinical-dashboard">

        {{-- =====================================
             DASHBOARD HEADER
        ====================================== --}}

        <header class="dash-page-heading">

            <div>

                <p class="dash-eyebrow">
                    {{ $roleTitles[$role] ?? __('ui.clinical_workspace') }}
                </p>

                <h1>
                    {{ __('ui.clinical_dashboard') }}
                </h1>

                <p class="text-secondary mb-0">

                    {{ __('ui.welcome_user', [
                        'name' => auth()->user()->name
                    ]) }}

                    {{ __('dashboard.study_overview_intro') }}

                </p>

            </div>

            <div class="dash-page-actions no-print">

                @if ($canExport)

                    <a href="{{ route('dashboard.research.patients.export-detailed') }}"
                       class="btn dash-btn dash-btn--export">

                        <i class="bi bi-download"
                           aria-hidden="true"></i>

                        {{ __('dashboard.export_data') }}

                    </a>

                @endif

                @if ($canPrint)

                    <button type="button"
                            id="print-dashboard"
                            class="btn dash-btn dash-btn--export">

                        <i class="bi bi-printer"
                           aria-hidden="true"></i>

                        {{ __('dashboard.print_dashboard') }}

                    </button>

                @endif

                @if ($canAdd)

                    <a href="{{ route('patients.create') }}"
                       class="btn dash-btn dash-btn--save">

                        <i class="bi bi-person-plus"
                           aria-hidden="true"></i>

                        {{ __('dashboard.add_new_patient') }}

                    </a>

                @endif

            </div>

        </header>


        {{-- =====================================
             STATISTICS CARDS
        ====================================== --}}

        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-3">

                <x-ui.stat-card
                    :label="__('ui.total_patients')"
                    :value="$metrics['patients']"
                    icon="people"
                    :hint="__('dashboard.active_records')"
                    tone="teal"
                />

            </div>

            <div class="col-sm-6 col-xl-3">

                <x-ui.stat-card
                    :label="__('ui.monthly_visits')"
                    :value="$metrics['visits_this_month']"
                    icon="calendar2-check"
                    :hint="now()
                        ->locale(app()->getLocale())
                        ->translatedFormat('F Y')
                        . ' · '
                        . __('dashboard.assessment_dates')"
                    tone="blue"
                />

            </div>

            <div class="col-sm-6 col-xl-3">

                <x-ui.stat-card
                    :label="__('ui.high_risk_patients')"
                    :value="$metrics['high_risk']"
                    icon="shield-exclamation"
                    :hint="$metrics['high_risk'] === null
                        ? __('dashboard.risk_unavailable')
                        : __('dashboard.high_risk_recorded')"
                    tone="red"
                />

            </div>

            <div class="col-sm-6 col-xl-3">

                <x-ui.stat-card
                    :label="__('ui.pending_followups')"
                    :value="$metrics['pending_followups']"
                    icon="clock-history"
                    :hint="__('dashboard.pending_hint')"
                    tone="amber"
                />

            </div>

        </div>


        {{-- =====================================
             ROLE-BASED WORKSPACE
        ====================================== --}}

        @if ($role === 'admin')

            <section class="dash-role-banner mb-4">

                <div class="d-flex align-items-center gap-3">

                    <span class="dash-role-icon">

                        <i class="bi bi-person-gear"
                           aria-hidden="true"></i>

                    </span>

                    <div>

                        <h2 class="h6 mb-1">
                            {{ __('dashboard.team_admin') }}
                        </h2>

                        <p class="small mb-0 text-secondary">

                            {{ __('dashboard.staff_summary', [
                                'active' => $staffSummary['active'],
                                'pending' => $staffSummary['awaiting_approval'],
                            ]) }}

                        </p>

                    </div>

                </div>

                <a href="{{ route('admin.users.index') }}"
                   class="btn dash-btn dash-btn--view no-print">

                    <i class="bi bi-people"
                       aria-hidden="true"></i>

                    {{ __('dashboard.manage_users') }}

                </a>

            </section>

        @elseif ($role === 'doctor')

            <section class="dash-role-banner mb-4">

                <div class="d-flex align-items-center gap-3">

                    <span class="dash-role-icon">

                        <i class="bi bi-clipboard2-pulse"
                           aria-hidden="true"></i>

                    </span>

                    <div>

                        <h2 class="h6 mb-1">
                            {{ __('dashboard.clinical_review') }}
                        </h2>

                        <p class="small mb-0 text-secondary">

                            {{ __('dashboard.clinical_review_hint') }}

                        </p>

                    </div>

                </div>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="btn dash-btn dash-btn--view no-print">

                    <i class="bi bi-journal-medical"
                       aria-hidden="true"></i>

                    {{ __('dashboard.review_records') }}

                </a>

            </section>

        @else

            <section class="dash-role-banner mb-4">

                <div class="d-flex align-items-center gap-3">

                    <span class="dash-role-icon">

                        <i class="bi bi-pencil-square"
                           aria-hidden="true"></i>

                    </span>

                    <div>

                        <h2 class="h6 mb-1">
                            {{ __('dashboard.data_entry') }}
                        </h2>

                        <p class="small mb-0 text-secondary">

                            {{ __('dashboard.data_entry_hint') }}

                        </p>

                    </div>

                </div>

                <a href="{{ route('patients.index') }}"
                   class="btn dash-btn dash-btn--view no-print">

                    <i class="bi bi-folder2-open"
                       aria-hidden="true"></i>

                    {{ __('dashboard.open_patient_list') }}

                </a>

            </section>

        @endif


        {{-- =====================================
             CLINICAL CHARTS
        ====================================== --}}

        @if ($showClinicalCharts)

            <div class="row g-4 mb-4">

                {{-- FIBROSIS STAGE --}}

                <div class="col-lg-5">

                    <section class="dash-card h-100">

                        <header class="dash-card-heading">

                            <div>

                                <h2>
                                    {{ __('dashboard.fibrosis_stage') }}
                                </h2>

                                <p>
                                    {{ __('dashboard.fibrosis_hint') }}
                                </p>

                            </div>

                            <i class="bi bi-pie-chart"
                               aria-hidden="true"></i>

                        </header>

                        @if (array_sum($charts['fibrosis']['values']) > 0)

                            <div class="dash-chart">

                                <canvas id="fibrosis-chart"
                                        role="img"
                                        aria-label="{{ __('dashboard.fibrosis_aria') }}">
                                </canvas>

                            </div>

                            <details class="dash-chart-details">

                                <summary>
                                    {{ __('dashboard.chart_values') }}
                                </summary>

                                <ul class="mb-0 mt-2">

                                    @foreach ($charts['fibrosis']['labels'] as $index => $label)

                                        <li>

                                            {{ $label }}:
                                            {{ $charts['fibrosis']['values'][$index] }}

                                        </li>

                                    @endforeach

                                </ul>

                            </details>

                        @else

                            <div class="dash-empty">

                                <i class="bi bi-pie-chart"
                                   aria-hidden="true"></i>

                                <p>
                                    {{ __('dashboard.no_fibrosis') }}
                                </p>

                            </div>

                        @endif

                    </section>

                </div>


                {{-- ALT & AST CHART --}}

                <div class="col-lg-7">

                    <section class="dash-card h-100">

                        <header class="dash-card-heading">

                            <div>

                                <h2>
                                    {{ __('dashboard.average_enzymes') }}
                                </h2>

                                <p>
                                    {{ __('dashboard.enzyme_hint') }}
                                </p>

                            </div>

                            <i class="bi bi-graph-up"
                               aria-hidden="true"></i>

                        </header>

                        @if (
                            array_sum($charts['enzymes']['ALT']['counts']) +
                            array_sum($charts['enzymes']['AST']['counts']) > 0
                        )

                            <div class="dash-chart">

                                <canvas id="enzyme-chart"
                                        role="img"
                                        aria-label="{{ __('dashboard.enzyme_aria') }}">
                                </canvas>

                            </div>

                            <details class="dash-chart-details">

                                <summary>
                                    {{ __('dashboard.chart_values') }}
                                </summary>

                                <div class="table-responsive mt-2">

                                    <table class="table table-sm">

                                        <thead>

                                            <tr>

                                                <th>
                                                    {{ __('dashboard.visit') }}
                                                </th>

                                                <th>ALT</th>

                                                <th>AST</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($localizedCharts['enzymes']['labels'] as $index => $label)

                                                <tr>

                                                    <td>
                                                        {{ $label }}
                                                    </td>

                                                    <td>
                                                        {{ $charts['enzymes']['ALT']['values'][$index]
                                                            ?? __('dashboard.not_recorded') }}
                                                    </td>

                                                    <td>
                                                        {{ $charts['enzymes']['AST']['values'][$index]
                                                            ?? __('dashboard.not_recorded') }}
                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </details>

                        @else

                            <div class="dash-empty">

                                <i class="bi bi-graph-up"
                                   aria-hidden="true"></i>

                                <p>
                                    {{ __('dashboard.no_enzymes') }}
                                </p>

                            </div>

                        @endif

                    </section>

                </div>

            </div>

        @endif


        {{-- =====================================
             PATIENT DEMOGRAPHICS
        ====================================== --}}

        <div class="row g-4 mb-4">

            {{-- AGE DISTRIBUTION --}}

            <div class="col-lg-7">

                <section class="dash-card h-100">

                    <header class="dash-card-heading">

                        <div>

                            <h2>
                                {{ __('dashboard.age_group') }}
                            </h2>

                            <p>
                                {{ __('dashboard.age_hint') }}
                            </p>

                        </div>

                        <i class="bi bi-bar-chart"
                           aria-hidden="true"></i>

                    </header>

                    @if ($metrics['patients'] > 0)

                        <div class="dash-chart dash-chart--short">

                            <canvas id="age-chart"
                                    role="img"
                                    aria-label="{{ __('dashboard.age_aria') }}">
                            </canvas>

                        </div>

                        <details class="dash-chart-details">

                            <summary>
                                {{ __('dashboard.chart_values') }}
                            </summary>

                            <ul class="mb-0 mt-2">

                                @foreach ($localizedCharts['ages']['labels'] as $index => $label)

                                    <li>

                                        {{ $label }}:
                                        {{ $charts['ages']['values'][$index] }}

                                    </li>

                                @endforeach

                            </ul>

                        </details>

                    @else

                        <div class="dash-empty">

                            <p>
                                {{ __('dashboard.no_patients') }}
                            </p>

                        </div>

                    @endif

                </section>

            </div>


            {{-- GENDER DISTRIBUTION --}}

            <div class="col-lg-5">

                <section class="dash-card h-100">

                    <header class="dash-card-heading">

                        <div>

                            <h2>
                                {{ __('dashboard.gender_group') }}
                            </h2>

                            <p>
                                {{ __('dashboard.gender_hint') }}
                            </p>

                        </div>

                        <i class="bi bi-people"
                           aria-hidden="true"></i>

                    </header>

                    @if ($metrics['patients'] > 0)

                        <div class="dash-chart dash-chart--short">

                            <canvas id="gender-chart"
                                    role="img"
                                    aria-label="{{ __('dashboard.gender_aria') }}">
                            </canvas>

                        </div>

                        <details class="dash-chart-details">

                            <summary>
                                {{ __('dashboard.chart_values') }}
                            </summary>

                            <ul class="mb-0 mt-2">

                                @foreach ($localizedCharts['genders']['labels'] as $index => $label)

                                    <li>

                                        {{ $label }}:
                                        {{ $charts['genders']['values'][$index] }}

                                    </li>

                                @endforeach

                            </ul>

                        </details>

                    @else

                        <div class="dash-empty">

                            <p>
                                {{ __('dashboard.no_patients') }}
                            </p>

                        </div>

                    @endif

                </section>

            </div>

        </div>


        {{-- =====================================
             RECENT PATIENTS
        ====================================== --}}

        <section class="dash-card mb-4">

            <header class="dash-card-heading dash-card-heading--wrap">

                <div>

                    <h2>
                        {{ __('dashboard.recent_patients') }}
                    </h2>

                    <p>

                        {{ __('dashboard.matching_records', [
                            'count' => $recentPatients->total()
                        ]) }}

                    </p>

                </div>


                {{-- PATIENT SEARCH --}}

                <form method="GET"
                      action="{{ route('dashboard') }}"
                      class="dash-table-search no-print"
                      role="search">

                    <input type="hidden"
                           name="patient_sort"
                           value="{{ $sort }}">

                    <input type="hidden"
                           name="patient_direction"
                           value="{{ $direction }}">

                    <label for="dashboard-patient-search"
                           class="visually-hidden">

                        {{ __('ui.search_patients') }}

                    </label>

                    <input id="dashboard-patient-search"
                           name="patient_search"
                           type="search"
                           class="form-control"
                           maxlength="255"
                           value="{{ $search }}"
                           placeholder="{{ __('dashboard.code_name_phone') }}">

                    <button type="submit"
                            class="btn dash-btn dash-btn--view">

                        <i class="bi bi-search"
                           aria-hidden="true"></i>

                        {{ __('ui.search') }}

                    </button>

                    @if ($search !== '')

                        <a href="{{ route('dashboard') }}"
                           class="btn dash-btn dash-btn--back">

                            <i class="bi bi-arrow-counterclockwise"
                               aria-hidden="true"></i>

                            {{ __('dashboard.reset') }}

                        </a>

                    @endif

                </form>

            </header>


            {{-- PATIENT TABLE --}}

            <div class="dash-table-scroll">

                <table class="table table-striped table-hover dash-table">

                    <thead>

                        <tr>

                            <th scope="col"
                                aria-sort="{{ $sort === 'patient_id'
                                    ? ($direction === 'asc'
                                        ? 'ascending'
                                        : 'descending')
                                    : 'none' }}">

                                <a href="{{ $sortUrl('patient_id') }}">

                                    {{ __('dashboard.patient_id') }}

                                    <i class="bi bi-arrow-down-up"
                                       aria-hidden="true"></i>

                                </a>

                            </th>

                            <th scope="col"
                                aria-sort="{{ $sort === 'full_name'
                                    ? ($direction === 'asc'
                                        ? 'ascending'
                                        : 'descending')
                                    : 'none' }}">

                                <a href="{{ $sortUrl('full_name') }}">

                                    {{ __('dashboard.name') }}

                                    <i class="bi bi-arrow-down-up"
                                       aria-hidden="true"></i>

                                </a>

                            </th>

                            <th scope="col">
                                {{ __('dashboard.age') }}
                            </th>

                            <th scope="col">
                                {{ __('dashboard.gender') }}
                            </th>

                            <th scope="col">
                                {{ __('dashboard.last_assessment') }}
                            </th>

                            <th scope="col"
                                aria-sort="{{ $sort === 'created_at'
                                    ? ($direction === 'asc'
                                        ? 'ascending'
                                        : 'descending')
                                    : 'none' }}">

                                <a href="{{ $sortUrl('created_at') }}">

                                    {{ __('dashboard.registered') }}

                                    <i class="bi bi-arrow-down-up"
                                       aria-hidden="true"></i>

                                </a>

                            </th>

                            <th scope="col" class="no-print">
                                {{ __('ui.actions') }}
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($recentPatients as $patient)

                            @php

                                $age = \App\Services\ClinicalCalculator::age(
                                    $patient->date_of_birth?->format('Y-m-d'),
                                    today()->toDateString()
                                );

                            @endphp

                            <tr>

                                <td>

                                    <a href="{{ route('patients.show', $patient) }}"
                                       class="dash-patient-code">

                                        {{ $patient->study_code }}

                                    </a>

                                </td>

                                <td class="fw-semibold">

                                    {{ $patient->full_name }}

                                </td>

                                <td>

                                    {{ $age ?? '—' }}

                                </td>

                                <td>

                                    {{ $translateGender($patient->sex) }}

                                </td>

                                <td>

                                    {{ $formatDate($patient->last_visit_date) }}

                                </td>

                                <td>

                                    {{ $formatDate($patient->created_at) }}

                                </td>

                                <td class="no-print">

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('patients.show', $patient) }}"
                                           class="btn dash-btn dash-btn--view dash-btn--small">

                                            <i class="bi bi-eye"
                                               aria-hidden="true"></i>

                                            {{ __('ui.view') }}

                                        </a>

                                        @if ($canEdit)

                                            <a href="{{ route('patients.edit', $patient) }}"
                                               class="btn dash-btn dash-btn--view dash-btn--small">

                                                <i class="bi bi-pencil-square"
                                                   aria-hidden="true"></i>

                                                {{ __('ui.edit') }}

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="dash-empty">

                                        <i class="bi bi-people"
                                           aria-hidden="true"></i>

                                        <p>
                                            {{ __('dashboard.no_matching') }}
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            @if ($recentPatients->hasPages())

                <div class="dash-pagination no-print">

                    {{ $recentPatients->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </section>


        {{-- =====================================
             FOLLOW-UP REMINDERS
        ====================================== --}}

        <section class="dash-card">

            <header class="dash-card-heading">

                <div>

                    <h2>
                        {{ __('dashboard.attention') }}
                    </h2>

                    <p>
                        {{ __('dashboard.attention_hint') }}
                    </p>

                </div>

                <i class="bi bi-calendar2-week"
                   aria-hidden="true"></i>

            </header>

            <div class="dash-followup-list">

                @forelse ($attentionVisits as $visit)

                    <article class="dash-followup">

                        <div>

                            <h3 class="h6 mb-1">

                                {{ $visit->patient->full_name }}

                            </h3>

                            <p class="small text-secondary mb-0">

                                {{ $visit->patient->study_code }}

                                ·

                                {{ $timePoints[$visit->time_point]
                                    ?? $visit->time_point }}

                                ·

                                {{ __('dashboard.due_on', [
                                    'date' => $formatDate($visit->due_date)
                                ]) }}

                            </p>

                        </div>

                        <a href="{{ route('patients.show', $visit->patient) }}"
                           class="btn dash-btn dash-btn--view dash-btn--small no-print">

                            <i class="bi bi-folder2-open"
                               aria-hidden="true"></i>

                            {{ __('dashboard.open_patient') }}

                        </a>

                    </article>

                @empty

                    <div class="dash-empty">

                        <i class="bi bi-calendar2-check"
                           aria-hidden="true"></i>

                        <p>

                            {{ __('dashboard.no_pending') }}

                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </div>

@endsection


{{-- =========================================
     CHART.JS AND DASHBOARD JAVASCRIPT
========================================= --}}

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const printButton = document.getElementById(
        'print-dashboard'
    );

    if (printButton) {

        printButton.addEventListener('click', function () {

            window.print();

        });

    }

    if (typeof Chart === 'undefined') {

        console.warn('Chart.js could not be loaded.');

        return;

    }


    /* =====================================
       LOCALIZED DATA
    ====================================== */

    const charts = {{ \Illuminate\Support\Js::from($localizedCharts) }};

    const currentLocale = {{ \Illuminate\Support\Js::from(app()->getLocale()) }};

    const patientLabel = {{ \Illuminate\Support\Js::from(__('ui.patients')) }};


    /* =====================================
       COLOR PALETTE
    ====================================== */

    const palette = {

        blue: '#698BAA',

        teal: '#75A9A5',

        navy: '#315D88',

        amber: '#D5A657',

        red: '#C96D6D',

        gray: '#CBD5E1',

        grid: '#EDF1F5'

    };


    /* =====================================
       CHART DEFAULT SETTINGS
    ====================================== */

    Chart.defaults.font.family = currentLocale === 'bn'

        ? 'Hind Siliguri, Nirmala UI, Arial, sans-serif'

        : 'Inter, Arial, sans-serif';

    Chart.defaults.font.size = 11;

    Chart.defaults.color = '#607387';

    Chart.defaults.locale = currentLocale === 'bn'

        ? 'bn-BD'

        : 'en-US';


    const baseOptions = {

        responsive: true,

        maintainAspectRatio: false,

        animation: false,

        plugins: {

            legend: {

                position: 'bottom',

                labels: {

                    usePointStyle: true,

                    padding: 16

                }

            }

        }

    };


    /* =====================================
       DRAW CHART FUNCTION
    ====================================== */

    function drawChart(id, config) {

        const canvas = document.getElementById(id);

        if (!canvas) {

            return;

        }

        const existing = Chart.getChart(canvas);

        if (existing) {

            existing.destroy();

        }

        new Chart(canvas, config);

    }


    /* =====================================
       1. PATIENT AGE DISTRIBUTION
    ====================================== */

    if (charts.ages) {

        drawChart('age-chart', {

            type: 'bar',

            data: {

                labels: charts.ages.labels,

                datasets: [{

                    label: patientLabel,

                    data: charts.ages.values,

                    backgroundColor: palette.blue,

                    borderRadius: 5,

                    maxBarThickness: 42

                }]

            },

            options: {

                ...baseOptions,

                plugins: {

                    legend: {

                        display: false

                    }

                },

                scales: {

                    x: {

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {

                            precision: 0

                        },

                        grid: {

                            color: palette.grid

                        }

                    }

                }

            }

        });

    }


    /* =====================================
       2. PATIENT GENDER DISTRIBUTION
    ====================================== */

    if (charts.genders) {

        drawChart('gender-chart', {

            type: 'doughnut',

            data: {

                labels: charts.genders.labels,

                datasets: [{

                    data: charts.genders.values,

                    backgroundColor: [

                        palette.blue,

                        palette.teal,

                        palette.amber,

                        palette.gray

                    ],

                    borderColor: '#ffffff',

                    borderWidth: 3,

                    hoverOffset: 5

                }]

            },

            options: {

                ...baseOptions,

                cutout: '68%'

            }

        });

    }


    /* =====================================
       3. FIBROSIS STAGE DISTRIBUTION
    ====================================== */

    if (charts.fibrosis) {

        drawChart('fibrosis-chart', {

            type: 'doughnut',

            data: {

                labels: charts.fibrosis.labels,

                datasets: [{

                    data: charts.fibrosis.values,

                    backgroundColor: [

                        '#75A9A5',

                        '#698BAA',

                        '#D5A657',

                        '#DA8B62',

                        '#C96D6D'

                    ],

                    borderColor: '#ffffff',

                    borderWidth: 3

                }]

            },

            options: {

                ...baseOptions,

                cutout: '65%'

            }

        });

    }


    /* =====================================
       4. AVERAGE ALT AND AST
    ====================================== */

    if (charts.enzymes) {

        drawChart('enzyme-chart', {

            type: 'line',

            data: {

                labels: charts.enzymes.labels,

                datasets: [

                    {

                        label: 'ALT',

                        data: charts.enzymes.ALT.values,

                        borderColor: palette.blue,

                        backgroundColor: palette.blue,

                        borderWidth: 2.5,

                        pointRadius: 4,

                        pointHoverRadius: 6,

                        tension: .25,

                        fill: false,

                        spanGaps: false

                    },

                    {

                        label: 'AST',

                        data: charts.enzymes.AST.values,

                        borderColor: palette.teal,

                        backgroundColor: palette.teal,

                        borderWidth: 2.5,

                        pointRadius: 4,

                        pointHoverRadius: 6,

                        tension: .25,

                        fill: false,

                        spanGaps: false

                    }

                ]

            },

            options: {

                ...baseOptions,

                scales: {

                    x: {

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        beginAtZero: true,

                        title: {

                            display: true,

                            text: 'U/L'

                        },

                        grid: {

                            color: palette.grid

                        }

                    }

                }

            }

        });

    }

});

</script>

@endpush