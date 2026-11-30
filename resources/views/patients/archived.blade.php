
@extends('layouts.patients')

@section('title', 'Archived Patients')

@push('styles')
<style>

    /* ========================================
       ARCHIVED PATIENTS PAGE
    ======================================== */

    .archive-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .archive-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 26px;
    }

    .archive-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .archive-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Statistic cards */

    .archive-stat {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
    }

    .archive-stat-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        flex-shrink: 0;
        background: #fff3da;
        color: #b8770d;
        font-size: 26px;
    }

    .archive-stat-icon.blue {
        background: #eaf3fb;
        color: #176da3;
    }

    .archive-stat-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 5px;
    }

    .archive-stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #0f2a43;
        line-height: 1.2;
        margin: 0;
    }

    /* Information banner */

    .archive-notice {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #efdfb8;
        border-left: 4px solid #b8770d;
        border-radius: 10px;
        background: #fff8e9;
        color: #77551b;
    }

    .archive-notice i {
        font-size: 24px;
    }

    .archive-notice h2 {
        font-size: 14px;
        font-weight: 700;
        color: #77551b;
        margin-bottom: 6px;
    }

    .archive-notice p {
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    /* Main table card */

    .archive-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        overflow: hidden;
    }

    .archive-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .archive-card-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .archive-card-body {
        padding: 24px;
    }

    .archive-table {
        font-size: 13px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .archive-table thead th {
        background: #f3f7fa;
        color: #607387;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
        padding: 14px;
    }

    .archive-table tbody td {
        padding: 16px 14px;
        border-color: #e7edf3;
        vertical-align: middle;
    }

    .archive-avatar {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #edf1f5;
        color: #607387;
        font-size: 15px;
        font-weight: 700;
    }

    .archive-code {
        color: #176da3;
        font-size: 11px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* Archived status */

    .archive-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        background: #fff3da;
        color: #83570a;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* Action buttons */

    .archive-page .btn {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .archive-restore-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 13px !important;
        background: #e7f4ed;
        color: #246d46;
        border: 1px solid #c8e4d4;
        font-size: 12px !important;
        white-space: nowrap;
    }

    .archive-restore-btn:hover {
        background: #24774b;
        color: #ffffff;
        border-color: #24774b;
    }

    /* Empty state */

    .archive-empty {
        text-align: center;
        padding: 55px 20px;
        color: #607387;
    }

    .archive-empty-icon {
        display: grid;
        place-items: center;
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        background: #edf3f8;
        color: #8ca7bd;
        border-radius: 50%;
        font-size: 34px;
    }

    .archive-empty h3 {
        font-size: 18px;
        font-weight: 700;
        color: #0f2a43;
    }

    .archive-empty p {
        font-size: 13px;
        margin-bottom: 20px;
    }

    /* Pagination */

    .archive-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 22px;
        margin-top: 15px;
        border-top: 1px solid #e0e9ef;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .archive-header h1 {
            font-size: 24px;
        }

        .archive-stat,
        .archive-card-header,
        .archive-card-body {
            padding: 16px;
        }

        .archive-stat-value {
            font-size: 27px;
        }

    }

</style>
@endpush

@section('content')

<div class="archive-page">

    {{-- Page heading --}}

    <header class="archive-header">

        <div>

            <p class="archive-eyebrow">
                CLINICAL WORKSPACE / PATIENT ARCHIVE
            </p>

            <h1>Archived Patients</h1>

            <p class="text-secondary mb-0">
                Review and restore previously archived patient records.
            </p>

        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-speedometer2 me-1"></i>
                Dashboard

            </a>

            <a href="{{ route('patients.index') }}"
               class="btn btn-primary">

                <i class="bi bi-arrow-left me-1"></i>
                Active Patients

            </a>

        </div>

    </header>

    {{-- Archive statistics --}}

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">

            <section class="archive-stat">

                <span class="archive-stat-icon">
                    <i class="bi bi-archive"></i>
                </span>

                <div>

                    <p class="archive-stat-label">
                        Total Archived Patients
                    </p>

                    <p class="archive-stat-value">
                        {{ $patients->total() }}
                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-6 col-xl-4">

            <section class="archive-stat">

                <span class="archive-stat-icon blue">
                    <i class="bi bi-file-earmark-medical"></i>
                </span>

                <div>

                    <p class="archive-stat-label">
                        Records on This Page
                    </p>

                    <p class="archive-stat-value">
                        {{ $patients->count() }}
                    </p>

                </div>

            </section>

        </div>

    </div>

    {{-- Archive information --}}

    <section class="archive-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <h2>About Archived Patient Records</h2>

            <p>
                Archived patients are removed from the active
                patient list without permanently deleting their
                records. Authorized users can restore them
                when necessary.
            </p>

        </div>

    </section>

    {{-- Archived patient table --}}

    <section class="archive-card">

        <header class="archive-card-header">

            <div>

                <h2>

                    <i class="bi bi-folder2-open me-2"></i>
                    Archived Patient Directory

                </h2>

                <p class="small text-secondary mb-0">
                    Previously archived patient records.
                </p>

            </div>

            <span class="archive-badge">

                <i class="bi bi-archive"></i>

                {{ $patients->total() }} Archived

            </span>

        </header>

        <div class="archive-card-body">

            <div class="table-responsive">

                <table class="table table-hover archive-table">

                    <thead>

                        <tr>
                            <th scope="col">Patient ID</th>
                            <th scope="col">Patient Name</th>
                            <th scope="col">Study Code</th>
                            <th scope="col">Sex</th>
                            <th scope="col">Archived On</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($patients as $patient)

                            <tr>

                                <td>
                                    #{{ $patient->patient_id }}
                                </td>

                                <td>

                                    <div class="d-flex align-items-center gap-2">

                                        <div class="archive-avatar">

                                            {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                                        </div>

                                        <span class="fw-semibold">
                                            {{ $patient->full_name }}
                                        </span>

                                    </div>

                                </td>

                                <td>

                                    <span class="archive-code">

                                        {{ $patient->study_code }}

                                    </span>

                                </td>

                                <td>

                                    {{ $patient->sex ?? '—' }}

                                </td>

                                <td>

                                    {{ $patient->deleted_at?->format('d M Y') ?? '—' }}

                                    @if ($patient->deleted_at)

                                        <div class="small text-secondary">

                                            {{ $patient->deleted_at->format('h:i A') }}

                                        </div>

                                    @endif

                                </td>

                                <td>

                                    <span class="archive-badge">

                                        <i class="bi bi-archive"></i>
                                        Archived

                                    </span>

                                </td>

                                <td>

                                    @can('archive-patients')

                                        <form
                                            method="POST"
                                            action="{{ route('patients.restore', $patient->patient_id) }}"
                                            onsubmit="return confirm('Restore this patient to the active patient list?');"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn archive-restore-btn"
                                            >

                                                <i class="bi bi-arrow-counterclockwise"></i>

                                                Restore

                                            </button>

                                        </form>

                                    @else

                                        <span class="small text-secondary">

                                            <i class="bi bi-lock me-1"></i>
                                            Restricted

                                        </span>

                                    @endcan

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="archive-empty">

                                        <div class="archive-empty-icon">

                                            <i class="bi bi-archive"></i>

                                        </div>

                                        <h3>No Archived Patients</h3>

                                        <p>
                                            There are currently no archived
                                            patient records.
                                        </p>

                                        <a href="{{ route('patients.index') }}"
                                           class="btn btn-outline-primary">

                                            <i class="bi bi-people me-1"></i>

                                            View Active Patients

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}

            @if ($patients->hasPages())

                <nav class="archive-pagination"
                     aria-label="Archived patient list pages">

                    <span class="small text-secondary">

                        Page {{ $patients->currentPage() }}
                        of {{ $patients->lastPage() }}

                    </span>

                    <div class="d-flex gap-2">

                        @if ($patients->previousPageUrl())

                            <a href="{{ $patients->previousPageUrl() }}"
                               class="btn btn-sm btn-outline-secondary">

                                <i class="bi bi-chevron-left"></i>
                                Previous

                            </a>

                        @endif

                        @if ($patients->nextPageUrl())

                            <a href="{{ $patients->nextPageUrl() }}"
                               class="btn btn-sm btn-outline-secondary">

                                Next
                                <i class="bi bi-chevron-right"></i>

                            </a>

                        @endif

                    </div>

                </nav>

            @endif

        </div>

    </section>

    {{-- Confidentiality notice --}}

    <div class="text-center small text-secondary mt-4">

        <i class="bi bi-shield-lock me-1"></i>

        Confidential patient records — authorized access only.

    </div>

</div>

@endsection
