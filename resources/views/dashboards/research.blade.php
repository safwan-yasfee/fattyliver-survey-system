@extends('layouts.dashboard')

@section('title', __('ui.research_dashboard'))

@section('dashboard-title', __('ui.research_dashboard'))

@section('dashboard-content')
@can('view-patient-records')

<link rel="stylesheet"
      href="{{ asset('css/research-dashboard.css') }}">

@php
    $eligibilityData = collect($eligibility ?? []);

    $eligibleCount = (int) $eligibilityData->get('Eligible', 0);

    $reviewedCount = $eligibilityData->sum();

    $eligiblePercentage = $reviewedCount > 0
        ? round(($eligibleCount / $reviewedCount) * 100)
        : 0;

    $consentPercentage = $patientCount > 0
        && $consentedCount !== null
        ? round(($consentedCount / $patientCount) * 100)
        : 0;

    /*
    |--------------------------------------------------------------------------
    | Eligibility Translation
    |--------------------------------------------------------------------------
    */

    $eligibilityLabels = [
        'eligible' => __('dashboard.eligible'),
        'pending review' => __('dashboard.pending_review'),
        'pending' => __('dashboard.pending_review'),
        'not eligible' => __('dashboard.not_eligible'),
        'not yet reviewed' => __('dashboard.unreviewed'),
    ];

    $translateEligibility = static function ($label)
        use ($eligibilityLabels) {

        return $eligibilityLabels[
            strtolower(trim((string) $label))
        ] ?? $label;
    };

    /*
    |--------------------------------------------------------------------------
    | Visit Time Point Translation
    |--------------------------------------------------------------------------
    */

    $timePointLabels = [
        'baseline' => __('ui.baseline'),
        'month_3' => __('ui.month_3'),
        'month_6' => __('ui.month_6'),
        'month_12' => __('ui.month_12'),
        '3 months' => __('ui.month_3'),
        '6 months' => __('ui.month_6'),
        '12 months' => __('ui.month_12'),
        '3 month' => __('ui.month_3'),
        '6 month' => __('ui.month_6'),
        '12 month' => __('ui.month_12'),
    ];

    $translateTimePoint = static function ($label)
        use ($timePointLabels) {

        return $timePointLabels[
            strtolower(trim((string) $label))
        ] ?? $label;
    };

    /*
    |--------------------------------------------------------------------------
    | Research Statistics
    |--------------------------------------------------------------------------
    */

    $metrics = [
        [
            'title' => __('dashboard.registered_patients'),
            'value' => $patientCount,
            'icon' => 'bi-people',
            'color' => 'blue',
            'description' => __('dashboard.participants'),
        ],

        [
            'title' => __('dashboard.eligible_patients'),
            'value' => $eligibility === null
                ? null
                : $eligibleCount,
            'icon' => 'bi-person-check',
            'color' => 'green',
            'description' => __('dashboard.approved_eligibility'),
        ],

        [
            'title' => __('dashboard.consented_patients'),
            'value' => $consentedCount,
            'icon' => 'bi-clipboard-check',
            'color' => 'teal',
            'description' => __('dashboard.recorded_consent'),
        ],

        [
            'title' => __('dashboard.all_visits'),
            'value' => $allVisitsCompleted,
            'icon' => 'bi-calendar-check',
            'color' => 'purple',
            'description' => __('dashboard.four_points'),
        ],
    ];

@endphp


<div class="rd-dashboard">

    {{-- =====================================
         RESEARCH BANNER
    ====================================== --}}

    <section class="rd-banner mb-4">

        <div class="rd-banner-content">

            <span class="rd-eyebrow">

                <i class="bi bi-bar-chart-line"
                   aria-hidden="true"></i>

                {{ __('dashboard.research_intelligence') }}

            </span>

            <h2>

                {{ __('dashboard.study_overview') }}

            </h2>

            <p>

                {{ __('dashboard.research_intro') }}

            </p>


            {{-- Research Action Buttons --}}

            <div class="rd-actions">

               @can('export-study-records')

    <a href="{{ route('dashboard.research.export') }}"
       class="rd-button rd-button-primary">

        <i class="bi bi-download"
           aria-hidden="true"></i>

        {{ __('dashboard.export_summary') }}

    </a>

@endcan

                <a href="{{ route('dashboard.research.patients') }}"
                   class="rd-button rd-button-light">

                    <i class="bi bi-people"
                       aria-hidden="true"></i>

                    {{ __('ui.research_patient_list') }}

                </a>

                @can('manage-users')

                    <a href="{{ route('admin.consent-versions.index') }}"
                       class="rd-button rd-button-outline">

                        <i class="bi bi-file-earmark-text"
                           aria-hidden="true"></i>

                        {{ __('ui.consent_versions') }}

                    </a>

                @endcan

            </div>

        </div>

        <div class="rd-banner-icon">

            <i class="bi bi-clipboard-data"
               aria-hidden="true"></i>

        </div>

    </section>


    {{-- =====================================
         RESEARCH KPI CARDS
    ====================================== --}}

    <div class="row g-3 mb-4">

        @foreach ($metrics as $metric)

            <div class="col-sm-6 col-xl-3">

                <section class="rd-metric-card h-100">

                    <div class="rd-metric-header">

                        <span>

                            {{ $metric['title'] }}

                        </span>

                        <div class="rd-icon rd-{{ $metric['color'] }}">

                            <i class="bi {{ $metric['icon'] }}"
                               aria-hidden="true"></i>

                        </div>

                    </div>

                    <div class="rd-metric-value">

                        {{ $metric['value'] ?? '—' }}

                    </div>

                    <p class="rd-metric-description">

                        {{ $metric['value'] === null
                            ? __('dashboard.awaiting_setup')
                            : $metric['description'] }}

                    </p>

                </section>

            </div>

        @endforeach

    </div>


    {{-- =====================================
         RESEARCH ANALYTICS
    ====================================== --}}

    <div class="row g-4 mb-4">

        {{-- =================================
             ELIGIBILITY DISTRIBUTION
        ================================== --}}

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>

                            {{ __('dashboard.eligibility_distribution') }}

                        </h3>

                        <p>

                            {{ __('dashboard.screening_outcomes') }}

                        </p>

                    </div>

                    <div class="rd-icon rd-green">

                        <i class="bi bi-pie-chart"
                           aria-hidden="true"></i>

                    </div>

                </div>


                @if ($eligibility === null)

                    <div class="rd-empty">

                        {{ __('dashboard.eligibility_setup') }}

                    </div>

                @else

                    <div class="rd-ring-wrapper">

                        <div class="rd-ring"
                             style="--ring-value: {{ min(100, max(0, $eligiblePercentage)) }}%;">

                            <div class="rd-ring-inner">

                                <strong>

                                    {{ $reviewedCount > 0
                                        ? $eligiblePercentage . '%'
                                        : '—' }}

                                </strong>

                                <span>

                                    {{ __('dashboard.eligible') }}

                                </span>

                            </div>

                        </div>

                    </div>

                    <p class="text-center text-secondary small">

                        {{ __('dashboard.reviewed_pct') }}

                    </p>


                    {{-- Eligibility Legend --}}

                    @foreach ($eligibility as $label => $count)

                        @php

                            $statusColor = match(
                                strtolower(trim((string) $label))
                            ) {
                                'eligible' => 'green',

                                'pending review',
                                'pending' => 'orange',

                                'not eligible' => 'red',

                                default => 'blue',
                            };

                        @endphp

                        <div class="rd-legend-row">

                            <div class="d-flex align-items-center gap-2">

                                <span class="rd-dot rd-dot-{{ $statusColor }}">

                                </span>

                                <span>

                                    {{ $translateEligibility($label) }}

                                </span>

                            </div>

                            <strong>

                                {{ $count }}

                            </strong>

                        </div>

                    @endforeach


                    {{-- Unreviewed Patients --}}

                    <div class="rd-legend-row">

                        <span>

                            {{ __('dashboard.unreviewed') }}

                        </span>

                        <strong>

                            {{ $unreviewedCount }}

                        </strong>

                    </div>

                @endif

            </section>

        </div>


        {{-- =================================
             STUDY VISIT PROGRESS
        ================================== --}}

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>

                            {{ __('dashboard.visit_progress') }}

                        </h3>

                        <p>

                            {{ __('dashboard.progress_hint') }}

                        </p>

                    </div>

                    <div class="rd-icon rd-purple">

                        <i class="bi bi-calendar2-week"
                           aria-hidden="true"></i>

                    </div>

                </div>


                @forelse ($visitProgress as $row)

                    <div class="rd-visit-progress">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-2">

                            <strong>

                                {{ $translateTimePoint($row['label']) }}

                            </strong>

                            <span class="rd-percentage">

                                {{ $row['percentage'] }}%

                            </span>

                        </div>


                        {{-- Progress Bar --}}

                        <div class="rd-progress"

                             role="progressbar"

                             aria-label="{{ __('dashboard.completion_label', [
                                 'visit' => $translateTimePoint($row['label'])
                             ]) }}"

                             aria-valuenow="{{ $row['percentage'] }}"

                             aria-valuemin="0"

                             aria-valuemax="100">

                            <div class="rd-progress-fill"

                                 style="width: {{ min(100, max(0, $row['percentage'])) }}%;">

                            </div>

                        </div>


                        {{-- Progress Details --}}

                        <div class="d-flex justify-content-between
                                    mt-2 rd-progress-caption">

                            <span>

                                {{ __('dashboard.completed_count', [
                                    'count' => $row['completed']
                                ]) }}

                            </span>

                            <span>

                                {{ __('dashboard.overdue_count', [
                                    'count' => $row['overdue']
                                ]) }}

                            </span>

                        </div>

                    </div>

                @empty

                    <div class="rd-empty">

                        {{ __('dashboard.no_visit_info') }}

                    </div>

                @endforelse

            </section>

        </div>

    </div>


    {{-- =====================================
         CONSENT AND SAFETY MONITORING
    ====================================== --}}

    <div class="row g-4 mb-4">


        {{-- =================================
             CONSENT COVERAGE
        ================================== --}}

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>

                            {{ __('dashboard.consent_coverage') }}

                        </h3>

                        <p>

                            {{ __('dashboard.consent_hint') }}

                        </p>

                    </div>

                    <div class="rd-icon rd-teal">

                        <i class="bi bi-file-earmark-check"
                           aria-hidden="true"></i>

                    </div>

                </div>


                @if ($consentedCount === null)

                    <div class="rd-empty">

                        {{ __('dashboard.consent_setup') }}

                    </div>

                @else

                    <div class="rd-consent-value">

                        {{ $patientCount > 0
                            ? $consentPercentage . '%'
                            : '—' }}

                    </div>


                    {{-- Consent Progress Bar --}}

                    <div class="rd-progress"

                         role="progressbar"

                         aria-label="{{ __('dashboard.consent_coverage') }}"

                         aria-valuenow="{{ $consentPercentage }}"

                         aria-valuemin="0"

                         aria-valuemax="100">

                        <div class="rd-progress-fill"

                             style="width: {{ min(100, max(0, $consentPercentage)) }}%;">

                        </div>

                    </div>


                    {{-- Consent Summary --}}

                    <p class="rd-progress-caption mt-3 mb-0">

                        {{ __('dashboard.consent_count', [
                            'count' => $consentedCount,
                            'total' => $patientCount
                        ]) }}

                    </p>

                @endif

            </section>

        </div>


        {{-- =================================
             SAFETY MONITORING
        ================================== --}}

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>

                            {{ __('dashboard.safety_monitoring') }}

                        </h3>

                        <p>

                            {{ __('dashboard.serious_events') }}

                        </p>

                    </div>

                    <div class="rd-icon rd-orange">

                        <i class="bi bi-shield-exclamation"
                           aria-hidden="true"></i>

                    </div>

                </div>


                <div class="rd-consent-value">

                    {{ $seriousEventCount ?? '—' }}

                </div>


                @if ($seriousEventCount === null)

                    <p class="text-secondary mb-0">

                        {{ __('dashboard.awaiting_setup') }}

                    </p>

                @elseif ($seriousEventCount > 0)

                    <span class="rd-status rd-status-warning">

                        <i class="bi bi-exclamation-triangle"
                           aria-hidden="true"></i>

                        {{ __('dashboard.serious_review') }}

                    </span>

                @else

                    <span class="rd-status rd-status-neutral">

                        <i class="bi bi-info-circle"
                           aria-hidden="true"></i>

                        {{ __('dashboard.no_serious') }}

                    </span>

                @endif

            </section>

        </div>

    </div>


    {{-- =====================================
         DETAILED STUDY VISIT TABLE
    ====================================== --}}

    <section class="rd-panel">

        <div class="rd-panel-header">

            <div>

                <h3>

                    {{ __('dashboard.visit_completion') }}

                </h3>

                <p>

                    {{ __('dashboard.completion_hint') }}

                </p>

            </div>

            <div class="rd-icon rd-blue">

                <i class="bi bi-table"
                   aria-hidden="true"></i>

            </div>

        </div>


        <div class="table-responsive">

            <table class="table rd-table align-middle mb-0">

                <thead>

                    <tr>

                        <th scope="col">

                            {{ __('dashboard.time_point') }}

                        </th>

                        <th scope="col">

                            {{ __('dashboard.visit_records') }}

                        </th>

                        <th scope="col">

                            {{ __('ui.completed') }}

                        </th>

                        <th scope="col">

                            {{ __('dashboard.overdue') }}

                        </th>

                        <th scope="col">

                            {{ __('dashboard.completion_rate') }}

                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($visitProgress as $row)

                        <tr>

                            {{-- Time Point --}}

                            <td>

                                <div class="rd-timepoint">

                                    <i class="bi bi-calendar3"
                                       aria-hidden="true"></i>

                                    {{ $translateTimePoint($row['label']) }}

                                </div>

                            </td>


                            {{-- Visit Records --}}

                            <td>

                                {{ $row['records'] }}

                            </td>


                            {{-- Completed Visits --}}

                            <td>

                                <span class="rd-status rd-status-success">

                                    {{ $row['completed'] }}

                                </span>

                            </td>


                            {{-- Overdue Visits --}}

                            <td>

                                <span class="rd-status rd-status-warning">

                                    {{ $row['overdue'] }}

                                </span>

                            </td>


                            {{-- Completion Rate --}}

                            <td style="min-width: 160px">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="rd-progress flex-grow-1"

                                         role="progressbar"

                                         aria-label="{{ __('dashboard.completion_label', [
                                             'visit' => $translateTimePoint($row['label'])
                                         ]) }}"

                                         aria-valuenow="{{ $row['percentage'] }}"

                                         aria-valuemin="0"

                                         aria-valuemax="100">

                                        <div class="rd-progress-fill"

                                             style="width: {{ min(100, max(0, $row['percentage'])) }}%;">

                                        </div>

                                    </div>

                                    <strong>

                                        {{ $row['percentage'] }}%

                                    </strong>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-secondary py-4">

                                {{ __('dashboard.no_visits') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>
@endcan
@endsection