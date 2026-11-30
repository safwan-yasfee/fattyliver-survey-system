
@extends('layouts.patients')
@section('title', 'Research Patient List')

@section('content')

@php
    $eligibilityLabels = [
        'eligible' => 'Eligible',
        'pending' => 'Pending Review',
        'not_eligible' => 'Not Eligible',
    ];

    $eligibilityColors = [
        'eligible' => 'success',
        'pending' => 'warning',
        'not_eligible' => 'danger',
    ];

    $exportFilters = [
        'search' => $search,
        'eligibility' => $eligibility,
        'consent' => $consent,
    ];
@endphp

<div class="modern-page">

    {{-- Page header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">RESEARCH WORKSPACE / PATIENT RECORDS</p>
            <h1 class="page-title mb-1">Research Patient List</h1>
            <p class="text-secondary mb-0">
                Monitor study eligibility, consent and visit completion.
            </p>
        </div>

        <a href="{{ route('dashboard.research') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Research Dashboard
        </a>
    </header>

    {{-- Research banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3"
         style="background: linear-gradient(120deg, #104c50, #168477);">
        <div>
            <h2 class="h4 fw-bold text-white">
                <i class="bi bi-clipboard2-data me-2"></i>
                Research Patient Registry
            </h2>
            <p class="text-white-50 mb-0">
                Review active patient records and research participation.
            </p>
        </div>
        <div>
            <div class="small text-white-50">Matching Patients</div>
            <div class="fs-2 fw-bold">{{ $patients->total() }}</div>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['Matching Patients', $patients->total(), 'people', 'primary'],
            ['Eligible on This Page', $patients->filter(fn ($p) => $p->latestEligibilityReview?->status === 'eligible')->count(), 'person-check', 'success'],
            ['Signed Consent on This Page', $patients->filter(fn ($p) => $p->latestConsent?->signed_at && !$p->latestConsent?->withdrawn_at)->count(), 'file-earmark-check', 'success'],
        ] as [$label, $value, $icon, $color])
            <div class="col-md-4">
                <div class="modern-card mb-0 h-100 d-flex align-items-center gap-3">
                    <div class="modern-avatar">
                        <i class="bi bi-{{ $icon }} text-{{ $color }} fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-secondary">{{ $label }}</div>
                        <div class="fs-3 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Search and filters --}}
    <section class="modern-card">
        <h2 class="section-title">
            <i class="bi bi-funnel me-2"></i> Research Filters
        </h2>

        <form method="GET" action="{{ route('dashboard.research.patients') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Patient Code</label>
                    <input id="search" name="search" type="search"
                           class="form-control" maxlength="30"
                           value="{{ $search }}" placeholder="Search by study code">
                </div>

                <div class="col-md-4">
                    <label for="eligibility" class="form-label">Eligibility Status</label>
                    <select id="eligibility" name="eligibility" class="form-select">
                        <option value="all" @selected($eligibility === 'all')>All</option>
                        <option value="unreviewed" @selected($eligibility === 'unreviewed')>
                            Not Reviewed
                        </option>
                        @foreach ($eligibilityLabels as $value => $label)
                            <option value="{{ $value }}" @selected($eligibility === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="consent" class="form-label">Consent Status</label>
                    <select id="consent" name="consent" class="form-select">
                        @foreach ([
                            'all' => 'All',
                            'signed' => 'Signed — Not Withdrawn',
                            'withdrawn' => 'Withdrawn',
                            'not_recorded' => 'No Signed Consent'
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected($consent === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Apply Filters
                </button>
                <a href="{{ route('dashboard.research.patients') }}"
                   class="btn btn-outline-secondary">
                    Reset Filters
                </a>
            </div>
        </form>
    </section>

    {{-- Patient records --}}
    <section class="modern-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <h2 class="section-title mb-0">Research Patient Records</h2>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('dashboard.research.patients.export', $exportFilters) }}"
                   class="btn btn-success">
                    <i class="bi bi-download me-1"></i> Export Filtered CSV
                </a>

                <a href="{{ route('dashboard.research.patients.export-detailed', $exportFilters) }}"
                   class="btn btn-outline-primary">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Detailed Visit CSV
                </a>
            </div>
        </div>

        <div class="alert alert-info small">
            Eligibility and consent reflect each patient's latest record.
            Handle exported research data according to the approved study protocol.
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Study Code</th>
                        <th scope="col">Eligibility</th>
                        <th scope="col">Consent</th>
                        <th scope="col">Consent Version</th>
                        <th scope="col">Completed Visits</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($patients as $patient)
                    @php
                        $review = $patient->latestEligibilityReview;
                        $latestConsent = $patient->latestConsent;
                        $completed = (int) $patient->completed_visits_count;
                        $progress = max(0, min(100, ($completed / 4) * 100));
                    @endphp

                    <tr>
                        <th scope="row">
                            <div class="d-flex align-items-center gap-2">
                                <div class="modern-avatar">
                                    <i class="bi bi-person-vcard"></i>
                                </div>
                                <a href="{{ route('patients.show', $patient) }}"
                                   class="fw-bold text-decoration-none">
                                    {{ $patient->study_code }}
                                </a>
                            </div>
                        </th>

                        <td>
                            @if ($review)
                                <span class="badge text-bg-{{ $eligibilityColors[$review->status] ?? 'secondary' }}">
                                    {{ $eligibilityLabels[$review->status] ?? 'Unknown Status' }}
                                </span>
                            @else
                                <span class="badge text-bg-secondary">Not Reviewed</span>
                            @endif
                        </td>

                        <td>
                            @if (!$latestConsent || !$latestConsent->signed_at)
                                <span class="badge text-bg-secondary">No Signed Consent</span>
                            @elseif ($latestConsent->withdrawn_at)
                                <span class="badge text-bg-danger">Withdrawn</span>
                            @else
                                <span class="badge text-bg-success">Signed — Not Withdrawn</span>
                            @endif
                        </td>

                        <td>
                            {{ $latestConsent?->consentVersion?->version_code ?? '—' }}
                        </td>

                        <td style="min-width: 135px;">
                            <div class="d-flex justify-content-between small mb-2">
                                <span class="fw-semibold">{{ $completed }} / 4</span>
                                <span class="text-secondary">{{ $progress }}%</span>
                            </div>

                            <div class="progress" style="height: 7px;"
                                 role="progressbar" aria-label="Visit completion"
                                 aria-valuenow="{{ $progress }}"
                                 aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-success"
                                     style="width: {{ $progress }}%;">
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('patients.eligibility.edit', $patient) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Eligibility
                                </a>

                                <a href="{{ route('patients.consents.index', $patient) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Consent
                                </a>

                                <a href="{{ route('dashboard.research.patients.scores', $patient) }}"
                                   class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-bar-chart me-1"></i> Score Comparison
                                </a>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-5">
                            <i class="bi bi-search fs-2 d-block mb-3"></i>
                            No patients match the selected filters.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($patients->hasPages())
            <nav class="mt-3" aria-label="Research patient pages">
                {{ $patients->links('pagination::bootstrap-5') }}
            </nav>
        @endif

    </section>

    <p class="small text-secondary text-center">
        <i class="bi bi-shield-lock me-1"></i>
        Confidential research information — authorized access only.
    </p>

</div>
@endsection
