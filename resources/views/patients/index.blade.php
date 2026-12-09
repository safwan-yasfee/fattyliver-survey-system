@extends('layouts.patients')

@section('title', 'Patient List')

@push('styles')
    <style>
        .patient-directory {
            font-size: 14px;
            color: #23384d;
        }

        .directory-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .directory-heading h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px;
        }

        .directory-eyebrow {
            color: #176da3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .directory-card {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
            padding: 24px;
            margin-bottom: 24px;
        }

        .directory-stat {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .directory-stat-icon {
            display: grid;
            place-items: center;
            width: 58px;
            height: 58px;
            border-radius: 12px;
            background: #eaf3fb;
            color: #176da3;
            font-size: 26px;
            flex-shrink: 0;
        }

        .directory-stat-value {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin: 0;
        }

        .directory-card h2 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
        }

        .patient-directory .form-control,
        .patient-directory .form-select {
            min-height: 44px;
            border-radius: 8px;
            border: 1px solid #d4dfe8;
            font-size: 13px;
        }

        .patient-directory .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        .patient-directory .btn {
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            padding: 10px 15px;
        }

        .patient-directory .btn-sm {
            padding: 7px 10px;
            font-size: 11px;
        }

        .directory-table {
            font-size: 13px;
            vertical-align: middle;
        }

        .directory-table thead th {
            background: #f3f7fa;
            color: #607387;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            padding: 14px;
        }

        .directory-table tbody td {
            padding: 14px;
            border-color: #e7edf3;
        }

        .directory-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #eaf3fb;
            color: #176da3;
            font-weight: 700;
            flex-shrink: 0;
        }

        .directory-code {
            color: #176da3;
            font-size: 11px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .directory-status {
            display: inline-block;
            background: #e7f4ed;
            color: #246d46;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .directory-empty {
            text-align: center;
            padding: 45px 20px;
            color: #607387;
        }

        .directory-empty i {
            font-size: 38px;
            color: #9bb1c3;
        }

        @media (max-width: 767px) {
            .directory-heading h1 {
                font-size: 24px;
            }

            .directory-card {
                padding: 16px;
            }
        }
    </style>
@endpush

@section('content')

    @php
        $viewer = auth()->user();

        $canView = $viewer?->can('view-patient-records') ?? false;
        $canEdit = $viewer?->can('manage-patient-records') ?? false;
        $canArchive = $viewer?->can('archive-patients') ?? false;
        $canAdd = $viewer?->can('create-patients') ?? false;

        $hasFilters = $search !== '' || $sex !== '';
    @endphp

    <div class="patient-directory">

        {{-- Page Heading --}}

        <header class="directory-heading">

            <div>
                <p class="directory-eyebrow">
                    CLINICAL WORKSPACE / PATIENT RECORDS
                </p>

                <h1>Patient Management</h1>

                <p class="text-secondary mb-0">
                    Search, view and manage patient records.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Dashboard

                </a>

                @if ($canArchive)

                    <a href="{{ route('patients.archived') }}" class="btn btn-outline-secondary">

                        <i class="bi bi-archive me-1"></i>
                        Archived Patients

                    </a>

                @endif

                @if ($canAdd)

                    <a href="{{ route('patients.create') }}" class="btn btn-primary">

                        <i class="bi bi-person-plus me-1"></i>
                        Add Patient

                    </a>

                @endif

            </div>

        </header>

        {{-- Patient Statistics --}}

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-4">

                <div class="directory-card mb-0">

                    <div class="directory-stat">

                        <span class="directory-stat-icon">
                            <i class="bi bi-people"></i>
                        </span>

                        <div>

                            <span class="text-secondary">

                                {{ $hasFilters
        ? 'Matching Patients'
        : 'Total Active Patients' }}

                            </span>

                            <p class="directory-stat-value">
                                {{ $patients->total() }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-6 col-xl-4">

                <div class="directory-card mb-0">

                    <div class="directory-stat">

                        <span class="directory-stat-icon">
                            <i class="bi bi-person-lines-fill"></i>
                        </span>

                        <div>

                            <span class="text-secondary">
                                Patients on This Page
                            </span>

                            <p class="directory-stat-value">
                                {{ $patients->count() }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Search and Filter --}}

        <section class="directory-card">

            <h2 class="mb-3">
                <i class="bi bi-funnel me-2"></i>
                Search & Filter
            </h2>

            <form method="GET" action="{{ route('patients.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">

                        <label for="search" class="form-label">
                            Search Patients
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input id="search" name="search" type="search" class="form-control" maxlength="255"
                                value="{{ $search }}" placeholder="Search by code, name or phone">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <label for="sex" class="form-label">
                            Sex
                        </label>

                        <select id="sex" name="sex" class="form-select">

                            <option value="">All</option>

                            @foreach (['Male', 'Female', 'Other'] as $option)

                                <option value="{{ $option }}" @selected($sex === $option)>
                                    {{ $option }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-search me-1"></i>
                                Search

                            </button>

                            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">

                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </section>

        {{-- Patient Directory Table --}}

        <section class="directory-card">

            <div class="d-flex justify-content-between
                                    align-items-center flex-wrap gap-2 mb-3">

                <div>

                    <h2 class="mb-1">Patient Directory</h2>

                    <p class="small text-secondary mb-0">
                        Manage registered patient information.
                    </p>

                </div>

                <span class="directory-status">
                    {{ $patients->total() }} Records
                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover directory-table">

                    <thead>

                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Patient Name</th>
                            <th scope="col">Study Code</th>
                            <th scope="col">Sex</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Registered On</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($patients as $patient)

                            <tr>

                                <td>
                                    {{ $patient->formatted_patient_id }}
                                </td>

                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        <div class="directory-avatar">
                                            {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                                        </div>

                                        <span class="fw-semibold">
                                            {{ $patient->full_name }}
                                        </span>

                                    </div>

                                </td>

                                <td>

                                    @if ($canView)

                                        <a href="{{ route('patients.show', $patient) }}" class="directory-code">

                                            {{ $patient->study_code }}

                                        </a>

                                    @else

                                        <span class="directory-code">
                                            {{ $patient->study_code }}
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $patient->sex ?? '—' }}
                                </td>

                                <td>
                                    {{ $patient->phone ?? '—' }}
                                </td>

                                <td>
                                    {{ $patient->created_at?->format('d M Y') ?? '—' }}
                                </td>

                                <td>

                                    <span class="directory-status">
                                        Active
                                    </span>

                                </td>

                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        {{-- View Button --}}

                                        @if ($canView)

                                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-primary">

                                                <i class="bi bi-eye me-1"></i>
                                                View

                                            </a>

                                        @endif

                                        {{-- Edit Button --}}

                                        @if ($canEdit)

                                            <a href="{{ route('patients.edit', $patient) }}"
                                                class="btn btn-sm btn-outline-secondary">

                                                <i class="bi bi-pencil-square me-1"></i>
                                                Edit

                                            </a>

                                        @endif

                                        {{-- Archive Button --}}

                                        @if ($canArchive)

                                            <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                                                onsubmit="return confirm('Archive this patient? Their records will be preserved.');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">

                                                    <i class="bi bi-archive me-1"></i>
                                                    Archive

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                                        <tr>

                                            <td colspan="8">

                                                <div class="directory-empty">

                                                    <i class="bi bi-people"></i>

                                                    <h3 class="h6 mt-3">
                                                        No Patients Found
                                                    </h3>

                                                    <p>
                                                        {{ $hasFilters
                            ? 'No patient records match your search.'
                            : 'No active patient records available.' }}
                                                    </p>

                                                    <a href="{{ route('patients.index') }}" class="btn btn-outline-primary">

                                                        View All Patients

                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}

            <nav class="d-flex justify-content-between
                                    align-items-center flex-wrap gap-3 mt-4" aria-label="Patient list pages">

                <span class="small text-secondary">

                    Page {{ $patients->currentPage() }}
                    of {{ $patients->lastPage() }}

                </span>

                <div class="d-flex gap-2">

                    @if ($patients->previousPageUrl())

                        <a href="{{ $patients->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary">

                            <i class="bi bi-chevron-left"></i>
                            Previous

                        </a>

                    @endif

                    @if ($patients->nextPageUrl())

                        <a href="{{ $patients->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary">

                            Next
                            <i class="bi bi-chevron-right"></i>

                        </a>

                    @endif

                </div>

            </nav>

        </section>

    </div>

@endsection