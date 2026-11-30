@extends('layouts.dashboard')

@section('title', 'Research Dashboard')
@section('dashboard-title', 'Research Dashboard')

@section('dashboard-content')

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

    $metrics = [
        [
            'title' => 'Registered Patients',
            'value' => $patientCount,
            'icon' => 'bi-people',
            'color' => 'blue',
            'description' => 'Total study participants',
        ],
        [
            'title' => 'Eligible Patients',
            'value' => $eligibility === null ? null : $eligibleCount,
            'icon' => 'bi-person-check',
            'color' => 'green',
            'description' => 'Approved eligibility',
        ],
        [
            'title' => 'Consented Patients',
            'value' => $consentedCount,
            'icon' => 'bi-clipboard-check',
            'color' => 'teal',
            'description' => 'Recorded patient consent',
        ],
        [
            'title' => 'Completed All Visits',
            'value' => $allVisitsCompleted,
            'icon' => 'bi-calendar-check',
            'color' => 'purple',
            'description' => 'Four time points completed',
        ],
    ];
@endphp

<div class="rd-dashboard">

    {{-- Research banner --}}
    <section class="rd-banner mb-4">

        <div class="rd-banner-content">

            <span class="rd-eyebrow">
                <i class="bi bi-bar-chart-line"></i>
                RESEARCH INTELLIGENCE
            </span>

            <h2>Study Overview</h2>

            <p>
                Monitor patient recruitment, eligibility,
                consent and longitudinal study progress.
            </p>

            <div class="rd-actions">

                <a href="{{ route('dashboard.research.export') }}"
                   class="rd-button rd-button-primary">

                    <i class="bi bi-download"></i>
                    Export Visit Summary CSV

                </a>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="rd-button rd-button-light">

                    <i class="bi bi-people"></i>
                    Research Patient List

                </a>

                @can('manage-users')

                    <a href="{{ route('admin.consent-versions.index') }}"
                       class="rd-button rd-button-outline">

                        <i class="bi bi-file-earmark-text"></i>
                        Consent Versions

                    </a>

                @endcan

            </div>

        </div>

        <div class="rd-banner-icon">
            <i class="bi bi-clipboard-data"></i>
        </div>

    </section>

    {{-- KPI cards --}}
    <div class="row g-3 mb-4">

        @foreach ($metrics as $metric)

            <div class="col-sm-6 col-xl-3">

                <section class="rd-metric-card h-100">

                    <div class="rd-metric-header">

                        <span>{{ $metric['title'] }}</span>

                        <div class="rd-icon rd-{{ $metric['color'] }}">
                            <i class="bi {{ $metric['icon'] }}"></i>
                        </div>

                    </div>

                    <div class="rd-metric-value">
                        {{ $metric['value'] ?? '—' }}
                    </div>

                    <p class="rd-metric-description">
                        {{ $metric['value'] === null
                            ? 'Section awaiting setup'
                            : $metric['description'] }}
                    </p>

                </section>

            </div>

        @endforeach

    </div>

    {{-- Research analytics --}}
    <div class="row g-4 mb-4">

        {{-- Eligibility distribution --}}
        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>
                        <h3>Eligibility Distribution</h3>
                        <p>Patient screening outcomes</p>
                    </div>

                    <div class="rd-icon rd-green">
                        <i class="bi bi-pie-chart"></i>
                    </div>

                </div>

                @if ($eligibility === null)

                    <div class="rd-empty">
                        Eligibility totals await section setup.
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

                                <span>Eligible</span>

                            </div>

                        </div>

                    </div>

                    <p class="text-center text-secondary small">
                        Percentage of reviewed patients
                    </p>

                    @foreach ($eligibility as $label => $count)

                        @php
                            $statusColor = match(strtolower($label)) {
                                'eligible' => 'green',
                                'pending review', 'pending' => 'orange',
                                'not eligible' => 'red',
                                default => 'blue',
                            };
                        @endphp

                        <div class="rd-legend-row">

                            <div class="d-flex align-items-center gap-2">

                                <span class="rd-dot rd-dot-{{ $statusColor }}">
                                </span>

                                <span>{{ $label }}</span>

                            </div>

                            <strong>{{ $count }}</strong>

                        </div>

                    @endforeach

                    <div class="rd-legend-row">

                        <span>Not Yet Reviewed</span>

                        <strong>{{ $unreviewedCount }}</strong>

                    </div>

                @endif

            </section>

        </div>

        {{-- Study visit progress --}}
        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>Study Visit Progress</h3>

                        <p>Completion by follow-up time point</p>

                    </div>

                    <div class="rd-icon rd-purple">
                        <i class="bi bi-calendar2-week"></i>
                    </div>

                </div>

                @forelse ($visitProgress as $row)

                    <div class="rd-visit-progress">

                        <div class="d-flex justify-content-between
                                    align-items-center mb-2">

                            <strong>{{ $row['label'] }}</strong>

                            <span class="rd-percentage">
                                {{ $row['percentage'] }}%
                            </span>

                        </div>

                        <div class="rd-progress"
                             role="progressbar"
                             aria-label="{{ $row['label'] }} completion"
                             aria-valuenow="{{ $row['percentage'] }}"
                             aria-valuemin="0"
                             aria-valuemax="100">

                            <div class="rd-progress-fill"
                                 style="width: {{ min(100, max(0, $row['percentage'])) }}%;">
                            </div>

                        </div>

                        <div class="d-flex justify-content-between
                                    mt-2 rd-progress-caption">

                            <span>
                                {{ $row['completed'] }}
                                completed
                            </span>

                            <span>
                                {{ $row['overdue'] }}
                                overdue
                            </span>

                        </div>

                    </div>

                @empty

                    <div class="rd-empty">
                        No study visit information available.
                    </div>

                @endforelse

            </section>

        </div>

    </div>

    {{-- Consent and safety monitoring --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>Consent Coverage</h3>

                        <p>Consent among registered patients</p>

                    </div>

                    <div class="rd-icon rd-teal">
                        <i class="bi bi-file-earmark-check"></i>
                    </div>

                </div>

                @if ($consentedCount === null)

                    <div class="rd-empty">
                        Consent section awaiting setup.
                    </div>

                @else

                    <div class="rd-consent-value">
                        {{ $patientCount > 0
                            ? $consentPercentage . '%'
                            : '—' }}
                    </div>

                    <div class="rd-progress"
                         role="progressbar"
                         aria-label="Consent coverage"
                         aria-valuenow="{{ $consentPercentage }}"
                         aria-valuemin="0"
                         aria-valuemax="100">

                        <div class="rd-progress-fill"
                             style="width: {{ min(100, max(0, $consentPercentage)) }}%;">
                        </div>

                    </div>

                    <p class="rd-progress-caption mt-3 mb-0">

                        {{ $consentedCount }} of
                        {{ $patientCount }} patients consented

                    </p>

                @endif

            </section>

        </div>

        <div class="col-lg-6">

            <section class="rd-panel h-100">

                <div class="rd-panel-header">

                    <div>

                        <h3>Safety Monitoring</h3>

                        <p>Recorded serious adverse events</p>

                    </div>

                    <div class="rd-icon rd-orange">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>

                </div>

                <div class="rd-consent-value">
                    {{ $seriousEventCount ?? '—' }}
                </div>

                @if ($seriousEventCount === null)

                    <p class="text-secondary mb-0">
                        Section awaiting setup
                    </p>

                @elseif ($seriousEventCount > 0)

                    <span class="rd-status rd-status-warning">

                        <i class="bi bi-exclamation-triangle"></i>
                        Recorded serious events require review

                    </span>

                @else

                    <span class="rd-status rd-status-neutral">

                        <i class="bi bi-info-circle"></i>
                        No serious events recorded

                    </span>

                @endif

            </section>

        </div>

    </div>

    {{-- Detailed study visit table --}}
    <section class="rd-panel">

        <div class="rd-panel-header">

            <div>

                <h3>Study Visit Completion</h3>

                <p>
                    Completion percentages use all
                    registered patients.
                </p>

            </div>

            <div class="rd-icon rd-blue">
                <i class="bi bi-table"></i>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table rd-table align-middle mb-0">

                <thead>

                    <tr>
                        <th>Time Point</th>
                        <th>Visit Records</th>
                        <th>Completed</th>
                        <th>Overdue</th>
                        <th>Completion Rate</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($visitProgress as $row)

                        <tr>

                            <td>

                                <div class="rd-timepoint">

                                    <i class="bi bi-calendar3"></i>

                                    {{ $row['label'] }}

                                </div>

                            </td>

                            <td>{{ $row['records'] }}</td>

                            <td>

                                <span class="rd-status rd-status-success">
                                    {{ $row['completed'] }}
                                </span>

                            </td>

                            <td>

                                <span class="rd-status rd-status-warning">
                                    {{ $row['overdue'] }}
                                </span>

                            </td>

                            <td style="min-width: 160px">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="rd-progress flex-grow-1"
                                         role="progressbar"
                                         aria-label="{{ $row['label'] }} completion"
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

                                No visit records available.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection