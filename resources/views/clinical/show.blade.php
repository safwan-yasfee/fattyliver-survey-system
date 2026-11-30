
@extends('layouts.app')

@section('title', $patient->full_name)

@section('content')

<div class="page-heading">

    <div>

        <p class="eyebrow">
            Patient record — {{ $patient->study_code }}
        </p>

        <h1>{{ $patient->full_name }}</h1>

        <p class="page-description">

            {{ $summary['age'] !== null
                ? $summary['age'].' years'
                : 'Age not recorded' }}

            · {{ $patient->sex ?? 'Not recorded' }}

            · Last attendance:
            {{ $summary['last_visit']?->format('d M Y')
                ?? 'Not recorded' }}

        </p>

    </div>

    <div class="d-flex flex-wrap gap-2 no-print">

        <a href="{{ route('interface.clinical') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Patient Directory
        </a>

        <a href="{{ route('patients.show', $patient->patient_id) }}"
           class="btn btn-primary">
            Full Clinical Record
        </a>

        <button type="button"
                class="btn btn-outline-primary"
                onclick="window.print()">
            <i class="bi bi-printer me-2"></i>
            Print
        </button>

    </div>

</div>

{{-- Patient summary --}}

<section class="ehr-card patient-summary mb-4">

    <div class="summary-item">

        <span class="summary-label">BMI</span>

        <strong>
            {{ $summary['bmi'] ?? 'Not recorded' }}

            @if ($summary['bmi'] !== null)
                <small>kg/m²</small>
            @endif
        </strong>

    </div>

    <div class="summary-item">

        <span class="summary-label">Latest Fibrosis Stage</span>

        <strong>
            {{ $summary['stage'] ?? 'Not recorded' }}
        </strong>

    </div>

    <div class="summary-item">

        <span class="summary-label">Latest Visit ALT</span>

        <strong>
            {{ $summary['latest_alt'] ?? 'Not recorded' }}

            @if ($summary['latest_alt'] !== null)
                <small>U/L</small>
            @endif
        </strong>

    </div>

    <div class="summary-item">

        <span class="summary-label">Recorded Risk</span>

        @if ($summary['risk'])

            <span class="risk-badge risk-{{ $summary['risk'] }}">
                {{ ucfirst($summary['risk']) }}
            </span>

        @else

            <span class="badge bg-secondary">
                Not recorded
            </span>

        @endif

    </div>

</section>

{{-- Visit time points --}}

<section class="ehr-card mb-4" id="attendance">

    <div class="card-heading">
        <div>
            <h2>Visit Timeline</h2>
            <p>Patient follow-up and attendance</p>
        </div>
    </div>

    <div class="row g-3 p-3">

        @foreach ($timeline as $visit)

            @php
                $tone = match ($visit['status']) {
                    'Completed' => 'success',
                    'Due' => 'warning',
                    'Missed' => 'danger',
                    'Upcoming' => 'primary',
                    default => 'secondary',
                };
            @endphp

            <div class="col-sm-6 col-lg-3">

                <div class="border rounded-3 p-3 h-100">

                    <h6>{{ $visit['label'] }}</h6>

                    <span class="badge bg-{{ $tone }}">
                        {{ $visit['status'] }}
                    </span>

                    <p class="text-secondary small mt-2">

                        {{ $visit['status'] === 'Completed'
                            ? 'Attendance:'
                            : 'Scheduled:' }}

                        {{ $visit['date']?->format('d M Y')
                            ?? 'Not recorded' }}

                    </p>

                    @if ($visit['id'])

                        <a class="btn btn-sm btn-outline-primary"
                           href="{{ route('patients.visits.labs.edit', [
                               $patient->patient_id,
                               $visit['id']
                           ]) }}">
                            Open Lab Records
                        </a>

                    @endif

                </div>

            </div>

        @endforeach

    </div>

</section>

<div class="row g-4">

    {{-- Laboratory results --}}

    <div class="col-xl-7">

        <section class="ehr-card" id="laboratory">

            <div class="card-heading">
                <div>
                    <h2>Laboratory Results</h2>
                    <p>
                        Latest attended visit ·
                        {{ $labs->count() }} recorded tests
                    </p>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table ehr-table align-middle">

                    <thead>

                        <tr>
                            <th>Test</th>
                            <th>Result</th>
                            <th>Upper Limit</th>
                            <th>Test Date</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($labs as $lab)

                            <tr>

                                <td>{{ $lab['name'] }}</td>

                                <td>
                                    {{ $lab['result'] ?? 'Not recorded' }}
                                    <small>{{ $lab['unit'] }}</small>
                                </td>

                                <td>
                                    {{ $lab['upper_limit'] ?? 'Not recorded' }}
                                </td>

                                <td>
                                    {{ $lab['tested_at']?->format('d M Y')
                                        ?? 'Not recorded' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    No laboratory results available
                                    for the latest attended visit.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Recorded laboratory values.
                Missing reference limits are not treated as normal.
            </div>

        </section>

    </div>

    {{-- Charts and scores --}}

    <div class="col-xl-5">

        @if ($showClinicalCharts)

            <section class="ehr-card mb-4">

                <div class="card-heading">
                    <div>
                        <h2>ALT &amp; AST Trend</h2>
                        <p>Recorded values across four visits</p>
                    </div>
                </div>

                @if (collect($chartData['alt'])->whereNotNull()->isNotEmpty()
                    || collect($chartData['ast'])->whereNotNull()->isNotEmpty())

                    <div class="chart-container">

                        <canvas id="enzymeChart"
                                aria-label="ALT and AST trend">
                        </canvas>

                    </div>

                @else

                    <p class="text-secondary p-4">
                        No recorded ALT or AST trend data available.
                    </p>

                @endif

            </section>

            <section class="ehr-card fib4-card mb-4">

                <div class="card-heading">
                    <div>
                        <h2>Liver Scores</h2>
                        <p>FIB-4, APRI and NFS</p>
                    </div>
                </div>

                <div class="p-3">

                    <p class="text-secondary">
                        Score display integration is pending verification
                        of the existing calculation service.
                    </p>

                    <a href="{{ route('patients.show', $patient->patient_id) }}"
                       class="btn btn-outline-primary">
                        Open Full Clinical Record
                    </a>

                </div>

            </section>

        @endif

    </div>

</div>

@endsection

@push('scripts')

@if ($showClinicalCharts)

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js">
</script>

<script>

(() => {

    const canvas = document.getElementById('enzymeChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const data = {{ \Illuminate\Support\Js::from($chartData) }};

    new Chart(canvas, {

        type: 'line',

        data: {

            labels: data.labels,

            datasets: [

                {
                    label: 'ALT',
                    data: data.alt,
                    borderColor: '#698BAA',
                    backgroundColor: '#698BAA',
                    borderWidth: 2,
                    pointRadius: 4,
                    tension: 0.25,
                    spanGaps: false
                },

                {
                    label: 'AST',
                    data: data.ast,
                    borderColor: '#75A9A5',
                    backgroundColor: '#75A9A5',
                    borderWidth: 2,
                    pointRadius: 4,
                    tension: 0.25,
                    spanGaps: false
                }

            ]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'U/L'
                    }
                }
            }

        }

    });

})();

</script>

@endif

@endpush
