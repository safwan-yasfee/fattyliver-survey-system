
@extends('layouts.app')

@section('title', 'Clinical Dashboard')

@section('content')

<div class="page-heading">
    <div>
        <p class="eyebrow">Clinical workspace</p>
        <h1>Clinical Dashboard</h1>
        <p class="page-description">
            Patient overview and clinical review priorities.
        </p>
    </div>

    <a href="{{ route('patients.create') }}"
       class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>
        Add Patient
    </a>
</div>

{{-- Dashboard statistics --}}

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <x-stat-card
            label="Total Patients"
            :value="$stats['patients']"
            icon="people"
            tone="primary"
            hint="Active registered patients"
        />
    </div>

    <div class="col-sm-6 col-xl-3">
        <x-stat-card
            label="Monthly Assessments"
            :value="$stats['visits_this_month']"
            icon="heart-pulse"
            tone="teal"
            hint="Assessments recorded this month"
        />
    </div>

    <div class="col-sm-6 col-xl-3">
        <x-stat-card
            label="High Risk"
            :value="$stats['high'] ?? 'Not recorded'"
            icon="exclamation-triangle"
            tone="danger"
            hint="Recorded high-risk patients"
        />
    </div>

    <div class="col-sm-6 col-xl-3">
        <x-stat-card
            label="Pending Today"
            :value="$stats['today']"
            icon="calendar2-check"
            tone="amber"
            hint="Pending visits scheduled today"
        />
    </div>

</div>

{{-- Patient directory --}}

<section class="ehr-card" id="patients">

    <div class="card-heading">
        <div>
            <h2>Patient Directory</h2>
            <p>{{ $patients->total() }} matching records</p>
        </div>
    </div>

    <form method="GET"
          action="{{ route('interface.clinical') }}"
          class="row g-2 p-3">

        <div class="col-md-4">
            <input type="search"
                   name="q"
                   value="{{ $q }}"
                   class="form-control"
                   placeholder="Search name or study code"
                   aria-label="Search patients">
        </div>

        <div class="col-md-3">
            <select name="risk"
                    class="form-select"
                    aria-label="Risk category"
                    @disabled(!$riskAvailable)>

                <option value="">All risk categories</option>

                <option value="normal"
                    @selected($risk === 'normal')>
                    Normal
                </option>

                <option value="moderate"
                    @selected($risk === 'moderate')>
                    Moderate
                </option>

                <option value="high"
                    @selected($risk === 'high')>
                    High
                </option>

            </select>
        </div>

        <div class="col-md-3">
            <select name="appointments"
                    class="form-select"
                    aria-label="Appointments">

                <option value="">All appointments</option>

                <option value="today"
                    @selected($appointments === 'today')>
                    Pending today
                </option>

            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary" type="submit">
                Search
            </button>

            <a href="{{ route('interface.clinical') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="table-responsive">

        <table class="table ehr-table align-middle">

            <thead>
                <tr>
                    <th>Study Code</th>
                    <th>Patient</th>
                    <th>Age / Gender</th>
                    <th>Fibrosis Stage</th>
                    <th>Risk</th>
                    <th>Last Attendance</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

            @forelse ($patients as $patient)

                <tr>

                    <td class="record-code">
                        {{ $patient['study_code'] }}
                    </td>

                    <td>
                        <a class="patient-name"
                           href="{{ route('interface.patient', $patient['id']) }}">
                            {{ $patient['name'] }}
                        </a>
                    </td>

                    <td>
                        {{ $patient['age'] !== null
                            ? $patient['age'].' years'
                            : 'Not recorded' }}

                        <small class="d-block text-secondary">
                            {{ $patient['gender'] ?? 'Not recorded' }}
                        </small>
                    </td>

                    <td>
                        {{ $patient['stage'] ?? 'Not recorded' }}
                    </td>

                    <td>

                        @if ($patient['risk'])

                            <span class="risk-badge risk-{{ $patient['risk'] }}">
                                {{ ucfirst($patient['risk']) }}
                            </span>

                        @else

                            <span class="badge bg-secondary">
                                Not recorded
                            </span>

                        @endif

                    </td>

                    <td>
                        {{ $patient['last_visit']?->format('d M Y')
                            ?? 'Not recorded' }}
                    </td>

                    <td class="text-end">

                        <div class="dropdown">

                            <button type="button"
                                    class="btn btn-sm btn-outline-primary dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                Open
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('interface.patient', $patient['id']) }}">
                                        Patient Overview
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('patients.show', $patient['id']) }}">
                                        Full Clinical Record
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('interface.patient', $patient['id']) }}#laboratory">
                                        Laboratory Results
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="{{ route('interface.patient', $patient['id']) }}#attendance">
                                        Attendance History
                                    </a>
                                </li>

                            </ul>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="empty-state text-center py-5">
                        <i class="bi bi-search"></i>
                        <p>No patients found.</p>

                        <a href="{{ route('interface.clinical') }}">
                            Clear filters
                        </a>
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="table-footer">

        <span>
            {{ $patients->total() }} registered matching records
        </span>

        {{ $patients->links('pagination::bootstrap-5') }}

    </div>

</section>

@endsection
