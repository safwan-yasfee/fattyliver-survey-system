@extends('layouts.patients')

@section('title', 'Clinical Dashboard')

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
            'baseline' => 'Baseline',
            'month_3' => '3 Months',
            'month_6' => '6 Months',
            'month_12' => '12 Months',
        ];

        $roleTitles = [
            'admin' => 'Administration & clinical overview',
            'doctor' => 'Clinical review workspace',
            'assistant' => 'Patient registration & data entry',
        ];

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
        <header class="dash-page-heading">
            <div>
                <p class="dash-eyebrow">
                    {{ $roleTitles[$role] ?? 'Clinical workspace' }}
                </p>

                <h1>Clinical Dashboard</h1>

                <p class="text-secondary mb-0">
                    Welcome back, {{ auth()->user()->name }}.
                    Here is your study overview.
                </p>
            </div>

            <div class="dash-page-actions no-print">
                @if ($canExport)
                    <a href="{{ route('dashboard.research.patients.export-detailed') }}"
                       class="btn dash-btn dash-btn--export">
                        <i class="bi bi-download" aria-hidden="true"></i>
                        Export Data
                    </a>
                @endif

                @if ($canPrint)
                    <button type="button"
                            id="print-dashboard"
                            class="btn dash-btn dash-btn--export">
                        <i class="bi bi-printer" aria-hidden="true"></i>
                        Print Dashboard
                    </button>
                @endif

                @if ($canAdd)
                    <a href="{{ route('patients.create') }}"
                       class="btn dash-btn dash-btn--save">
                        <i class="bi bi-person-plus" aria-hidden="true"></i>
                        Add New Patient
                    </a>
                @endif
            </div>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <x-ui.stat-card
                    label="Total Patients"
                    :value="$metrics['patients']"
                    icon="people"
                    hint="Active patient records"
                    tone="teal"
                />
            </div>

            <div class="col-sm-6 col-xl-3">
                <x-ui.stat-card
                    label="Visits This Month"
                    :value="$metrics['visits_this_month']"
                    icon="calendar2-check"
                    :hint="now()->format('F Y') . ' · assessment dates'"
                    tone="blue"
                />
            </div>

            <div class="col-sm-6 col-xl-3">
                <x-ui.stat-card
                    label="High-Risk Patients"
                    :value="$metrics['high_risk']"
                    icon="shield-exclamation"
                    :hint="$metrics['high_risk'] === null
                        ? 'Risk assessment not available'
                        : 'Recorded high-risk classification'"
                    tone="red"
                />
            </div>

            <div class="col-sm-6 col-xl-3">
                <x-ui.stat-card
                    label="Pending Follow-ups"
                    :value="$metrics['pending_followups']"
                    icon="clock-history"
                    hint="Due today or overdue · incomplete visits"
                    tone="amber"
                />
            </div>
        </div>

        @if ($role === 'admin')
            <section class="dash-role-banner mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="dash-role-icon">
                        <i class="bi bi-person-gear" aria-hidden="true"></i>
                    </span>

                    <div>
                        <h2 class="h6 mb-1">Team Administration</h2>

                        <p class="small mb-0 text-secondary">
                            {{ $staffSummary['active'] }} active accounts
                            · {{ $staffSummary['awaiting_approval'] }}
                            awaiting approval
                        </p>
                    </div>
                </div>

                <a href="{{ route('admin.users.index') }}"
                   class="btn dash-btn dash-btn--view no-print">
                    <i class="bi bi-people" aria-hidden="true"></i>
                    Manage Users
                </a>
            </section>
        @elseif ($role === 'doctor')
            <section class="dash-role-banner mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="dash-role-icon">
                        <i class="bi bi-clipboard2-pulse" aria-hidden="true"></i>
                    </span>

                    <div>
                        <h2 class="h6 mb-1">Clinical Review</h2>
                        <p class="small mb-0 text-secondary">
                            Review study records, laboratory trends and score comparisons.
                        </p>
                    </div>
                </div>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="btn dash-btn dash-btn--view no-print">
                    <i class="bi bi-journal-medical" aria-hidden="true"></i>
                    Review Records
                </a>
            </section>
        @else
            <section class="dash-role-banner mb-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="dash-role-icon">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    </span>

                    <div>
                        <h2 class="h6 mb-1">Data Entry Workspace</h2>
                        <p class="small mb-0 text-secondary">
                            Register patients and update their study records.
                        </p>
                    </div>
                </div>

                <a href="{{ route('patients.index') }}"
                   class="btn dash-btn dash-btn--view no-print">
                    <i class="bi bi-folder2-open" aria-hidden="true"></i>
                    Open Patient List
                </a>
            </section>
        @endif

        @if ($showClinicalCharts)
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <section class="dash-card h-100">
                        <header class="dash-card-heading">
                            <div>
                                <h2>Fibrosis Stage</h2>
                                <p>Most recently added imaging report per patient</p>
                            </div>

                            <i class="bi bi-pie-chart" aria-hidden="true"></i>
                        </header>

                        @if (array_sum($charts['fibrosis']['values']) > 0)
                            <div class="dash-chart">
                                <canvas id="fibrosis-chart"
                                        role="img"
                                        aria-label="Patient distribution across fibrosis stages F0 to F4"></canvas>
                            </div>

                            <details class="dash-chart-details">
                                <summary>View chart values</summary>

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
                                <i class="bi bi-pie-chart" aria-hidden="true"></i>
                                <p>No F0–F4 assessments recorded.</p>
                            </div>
                        @endif
                    </section>
                </div>

                <div class="col-lg-7">
                    <section class="dash-card h-100">
                        <header class="dash-card-heading">
                            <div>
                                <h2>Average ALT &amp; AST</h2>
                                <p>Cohort averages by study visit · U/L</p>
                            </div>

                            <i class="bi bi-graph-up" aria-hidden="true"></i>
                        </header>

                        @if (
                            array_sum($charts['enzymes']['ALT']['counts']) +
                            array_sum($charts['enzymes']['AST']['counts']) > 0
                        )
                            <div class="dash-chart">
                                <canvas id="enzyme-chart"
                                        role="img"
                                        aria-label="Average ALT and AST at baseline, three, six and twelve months"></canvas>
                            </div>

                            <details class="dash-chart-details">
                                <summary>View chart values</summary>

                                <div class="table-responsive mt-2">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Visit</th>
                                                <th>ALT</th>
                                                <th>AST</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($charts['enzymes']['labels'] as $index => $label)
                                                <tr>
                                                    <td>{{ $label }}</td>
                                                    <td>{{ $charts['enzymes']['ALT']['values'][$index] ?? 'Not recorded' }}</td>
                                                    <td>{{ $charts['enzymes']['AST']['values'][$index] ?? 'Not recorded' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </details>
                        @else
                            <div class="dash-empty">
                                <i class="bi bi-graph-up" aria-hidden="true"></i>
                                <p>No eligible ALT/AST results recorded.</p>
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        @endif

        <div class="row g-4 mb-4">
            <div class="col-lg-7">
                <section class="dash-card h-100">
                    <header class="dash-card-heading">
                        <div>
                            <h2>Patients by Age Group</h2>
                            <p>Age today · all active patient records</p>
                        </div>

                        <i class="bi bi-bar-chart" aria-hidden="true"></i>
                    </header>

                    @if ($metrics['patients'] > 0)
                        <div class="dash-chart dash-chart--short">
                            <canvas id="age-chart"
                                    role="img"
                                    aria-label="Patient count by age group"></canvas>
                        </div>

                        <details class="dash-chart-details">
                            <summary>View chart values</summary>
                            <ul class="mb-0 mt-2">
                                @foreach ($charts['ages']['labels'] as $index => $label)
                                    <li>{{ $label }}: {{ $charts['ages']['values'][$index] }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @else
                        <div class="dash-empty">
                            <p>No patient records yet.</p>
                        </div>
                    @endif
                </section>
            </div>

            <div class="col-lg-5">
                <section class="dash-card h-100">
                    <header class="dash-card-heading">
                        <div>
                            <h2>Patients by Gender</h2>
                            <p>Recorded patient demographics</p>
                        </div>

                        <i class="bi bi-people" aria-hidden="true"></i>
                    </header>

                    @if ($metrics['patients'] > 0)
                        <div class="dash-chart dash-chart--short">
                            <canvas id="gender-chart"
                                    role="img"
                                    aria-label="Patient count by gender"></canvas>
                        </div>

                        <details class="dash-chart-details">
                            <summary>View chart values</summary>
                            <ul class="mb-0 mt-2">
                                @foreach ($charts['genders']['labels'] as $index => $label)
                                    <li>{{ $label }}: {{ $charts['genders']['values'][$index] }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @else
                        <div class="dash-empty">
                            <p>No patient records yet.</p>
                        </div>
                    @endif
                </section>
            </div>
        </div>

        <section class="dash-card mb-4">
            <header class="dash-card-heading dash-card-heading--wrap">
                <div>
                    <h2>Recent Patients</h2>
                    <p>{{ $recentPatients->total() }} matching active records</p>
                </div>

                <form method="GET"
                      action="{{ route('dashboard') }}"
                      class="dash-table-search no-print"
                      role="search">
                    <input type="hidden" name="patient_sort" value="{{ $sort }}">
                    <input type="hidden" name="patient_direction" value="{{ $direction }}">

                    <label for="dashboard-patient-search" class="visually-hidden">
                        Search patients by code, name or phone
                    </label>

                    <input id="dashboard-patient-search"
                           name="patient_search"
                           type="search"
                           class="form-control"
                           maxlength="255"
                           value="{{ $search }}"
                           placeholder="Code, name or phone">

                    <button type="submit"
                            class="btn dash-btn dash-btn--view">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        Search
                    </button>

                    @if ($search !== '')
                        <a href="{{ route('dashboard') }}"
                           class="btn dash-btn dash-btn--back">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Reset
                        </a>
                    @endif
                </form>
            </header>

            <div class="dash-table-scroll">
                <table class="table table-striped table-hover dash-table">
                    <thead>
                        <tr>
                            <th scope="col"
                                aria-sort="{{ $sort === 'patient_id'
                                    ? ($direction === 'asc' ? 'ascending' : 'descending')
                                    : 'none' }}">
                                <a href="{{ $sortUrl('patient_id') }}">
                                    Patient ID
                                    <i class="bi bi-arrow-down-up" aria-hidden="true"></i>
                                </a>
                            </th>

                            <th scope="col"
                                aria-sort="{{ $sort === 'full_name'
                                    ? ($direction === 'asc' ? 'ascending' : 'descending')
                                    : 'none' }}">
                                <a href="{{ $sortUrl('full_name') }}">
                                    Name
                                    <i class="bi bi-arrow-down-up" aria-hidden="true"></i>
                                </a>
                            </th>

                            <th scope="col">Age</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Last Assessment</th>

                            <th scope="col"
                                aria-sort="{{ $sort === 'created_at'
                                    ? ($direction === 'asc' ? 'ascending' : 'descending')
                                    : 'none' }}">
                                <a href="{{ $sortUrl('created_at') }}">
                                    Registered
                                    <i class="bi bi-arrow-down-up" aria-hidden="true"></i>
                                </a>
                            </th>

                            <th scope="col" class="no-print">Actions</th>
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

                                <td>{{ $age ?? '—' }}</td>
                                <td>{{ $patient->sex ?? 'Not recorded' }}</td>

                                <td>
                                    {{ $patient->last_visit_date
                                        ? \Carbon\Carbon::parse($patient->last_visit_date)->format('d M Y')
                                        : 'Not recorded' }}
                                </td>

                                <td>
                                    {{ $patient->created_at?->format('d M Y') }}
                                </td>

                                <td class="no-print">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('patients.show', $patient) }}"
                                           class="btn dash-btn dash-btn--view dash-btn--small">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                            View
                                        </a>

                                        @if ($canEdit)
                                            <a href="{{ route('patients.edit', $patient) }}"
                                               class="btn dash-btn dash-btn--view dash-btn--small">
                                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="dash-empty">
                                        <i class="bi bi-people" aria-hidden="true"></i>
                                        <p>No matching patient records.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($recentPatients->hasPages())
                <div class="dash-pagination no-print">
                    {{ $recentPatients->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>

        <section class="dash-card">
            <header class="dash-card-heading">
                <div>
                    <h2>Follow-ups Needing Attention</h2>
                    <p>Earliest five incomplete visits due today or overdue</p>
                </div>

                <i class="bi bi-calendar2-week" aria-hidden="true"></i>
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
                                · {{ $timePoints[$visit->time_point] ?? $visit->time_point }}
                                · Due {{ $visit->due_date?->format('d M Y') }}
                            </p>
                        </div>

                        <a href="{{ route('patients.show', $visit->patient) }}"
                           class="btn dash-btn dash-btn--view dash-btn--small no-print">
                            <i class="bi bi-folder2-open" aria-hidden="true"></i>
                            Open Patient
                        </a>
                    </article>
                @empty
                    <div class="dash-empty">
                        <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                        <p>No pending visits due today or overdue.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection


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

    const charts = {{ \Illuminate\Support\Js::from($charts) }};

    const palette = {
        blue: '#698BAA',
        teal: '#75A9A5',
        navy: '#315D88',
        amber: '#D5A657',
        red: '#C96D6D',
        gray: '#CBD5E1',
        grid: '#EDF1F5'
    };

    Chart.defaults.font.family = 'Inter, Arial, sans-serif';
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#607387';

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

    /* ======================================
       1. PATIENT AGE DISTRIBUTION
    ====================================== */

    if (charts.ages) {

        drawChart('age-chart', {

            type: 'bar',

            data: {
                labels: charts.ages.labels,

                datasets: [{
                    label: 'Patients',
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

    /* ======================================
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

    /* ======================================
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

    /* ======================================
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
