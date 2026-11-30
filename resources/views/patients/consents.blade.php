
@extends('layouts.patients')

@section('title', 'Patient Consent Management')

@push('styles')
<style>

    /* ========================================
       PATIENT CONSENT MANAGEMENT PAGE
    ======================================== */

    .consent-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .consent-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .consent-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .consent-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .consent-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        border-radius: 14px;
        padding: 26px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .consent-avatar {
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        border-radius: 14px;
        background: rgba(255,255,255,.15);
        font-size: 28px;
        font-weight: 700;
    }

    .consent-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .consent-patient-code {
        color: #c5dce9;
        font-size: 12px;
        line-height: 1.8;
    }

    .consent-study-label {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        padding: 12px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Common content cards */

    .consent-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        scroll-margin-top: 100px;
    }

    .consent-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .consent-card-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 22px;
    }

    .consent-card-header h2 {
        font-size: 17px;
        color: #0f2a43;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .consent-card-body {
        padding: 25px;
    }

    /* Consent status indicators */

    .consent-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 20px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    .consent-status-signed {
        background: #e7f4ed;
        color: #246d46;
    }

    .consent-status-withdrawn {
        background: #fceaea;
        color: #ac3838;
    }

    .consent-status-pending {
        background: #fff3da;
        color: #83570a;
    }

    .consent-status-earlier {
        background: #edf1f5;
        color: #64748b;
    }

    /* Current consent panel */

    .consent-current {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        text-align: center;
        padding: 28px 20px;
        height: 100%;
    }

    .consent-current-icon {
        display: grid;
        place-items: center;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin: 0 auto 18px;
        font-size: 31px;
    }

    .consent-current-title {
        font-size: 23px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 12px;
    }

    .consent-detail {
        padding: 14px 0;
        border-bottom: 1px solid #e7edf3;
    }

    .consent-detail:last-child {
        border-bottom: 0;
    }

    .consent-detail-label {
        color: #607387;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .consent-detail-value {
        color: #23384d;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    /* Navigation */

    .consent-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .consent-navigation a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: #eef4f9;
        color: #315d7d;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .consent-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    /* Information notice */

    .consent-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 18px;
        background: #eef6fc;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 9px;
        margin-bottom: 24px;
        font-size: 12px;
        line-height: 1.8;
    }

    .consent-notice i {
        color: #176da3;
        font-size: 22px;
    }

    /* Form fields */

    .consent-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .consent-page .form-control,
    .consent-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        color: #23384d;
    }

    .consent-page .form-select {
        padding-right: 35px;
    }

    .consent-page .form-control:focus,
    .consent-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .consent-page .is-invalid {
        border-color: #c54848;
    }

    .consent-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
        line-height: 1.8;
    }

    .consent-page .form-text {
        color: #607387;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 7px;
    }

    .consent-page .form-check-label {
        font-size: 13px;
        line-height: 1.8;
    }

    .consent-page .form-check-input:checked {
        background-color: #24774b;
        border-color: #24774b;
    }

    /* Confirmation panel */

    .consent-confirmation {
        background: #edf7f3;
        border: 1px solid #d4e9de;
        border-radius: 10px;
        padding: 20px;
        margin-top: 24px;
    }

    .consent-confirmation h3 {
        color: #246d46;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    /* Action buttons */

    .consent-page .btn {
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .consent-page .btn-sm {
        padding: 7px 12px;
        font-size: 11px;
    }

    .consent-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .consent-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .consent-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background: #f8fafc;
        padding: 22px 25px;
        border-top: 1px solid #e0e9ef;
        border-radius: 0 0 14px 14px;
    }

    /* Consent history timeline */

    .consent-timeline {
        position: relative;
        padding-left: 30px;
        border-left: 2px solid #d6e5f1;
        margin-left: 10px;
    }

    .consent-record {
        position: relative;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .consent-record::before {
        content: '';
        position: absolute;
        top: 25px;
        left: -39px;
        width: 16px;
        height: 16px;
        background: #176da3;
        border: 4px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 0 0 2px #b9d3e6;
    }

    .consent-record:last-child {
        margin-bottom: 0;
    }

    .consent-record-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .consent-record-header h3 {
        color: #0f2a43;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 6px;
        overflow-wrap: anywhere;
    }

    .consent-notes {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        color: #334155;
        font-size: 13px;
        line-height: 1.8;
    }

    .consent-notes-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 8px;
        padding: 17px;
        margin-top: 16px;
        margin-bottom: 18px;
    }

    /* Consent documents */

    .consent-documents-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        padding: 20px;
        border-radius: 10px;
        margin-top: 18px;
        margin-bottom: 20px;
    }

    .consent-documents-panel .table {
        font-size: 12px;
    }

    /* Withdrawal form */

    .consent-withdrawal-panel {
        background: #fff7f7;
        border: 1px solid #efd5d5;
        border-radius: 10px;
        padding: 22px;
        margin-top: 20px;
    }

    .consent-withdrawal-panel h4 {
        color: #ac3838;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .consent-withdrawal-description {
        font-size: 12px;
        line-height: 1.8;
        color: #775454;
    }

    /* Recorded withdrawal */

    .consent-withdrawn-panel {
        background: #fff7f7;
        border: 1px solid #efd5d5;
        border-left: 4px solid #c54848;
        padding: 20px;
        border-radius: 10px;
        margin-top: 18px;
    }

    .consent-withdrawn-panel h4 {
        color: #ac3838;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    /* Sidebar */

    .consent-guide {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .consent-guide h2 {
        color: #0f2a43;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .consent-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        color: #607387;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    .consent-guide-item:last-child {
        margin-bottom: 0;
    }

    .consent-guide-item i {
        color: #176da3;
        font-size: 17px;
    }

    .consent-privacy {
        background: #edf7f3;
        border: 1px solid #d4e9de;
        color: #246d46;
        border-radius: 11px;
        padding: 20px;
    }

    .consent-privacy h2 {
        font-size: 14px;
        font-weight: 700;
        color: #246d46;
    }

    .consent-privacy p {
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* Empty state */

    .consent-empty {
        padding: 40px 20px;
        color: #607387;
        text-align: center;
    }

    .consent-empty-icon {
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #edf3f8;
        color: #8ca7bd;
        font-size: 32px;
    }

    .consent-empty h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
    }

    /* Pagination */

    .consent-page .pagination {
        flex-wrap: wrap;
        gap: 4px;
    }

    .consent-page .page-link {
        border-radius: 6px;
        color: #176da3;
        font-size: 12px;
    }

    .consent-page .page-item.active .page-link {
        background: #176da3;
        border-color: #176da3;
        color: #ffffff;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .consent-header h1 {
            font-size: 24px;
        }

        .consent-banner,
        .consent-card-header,
        .consent-card-body,
        .consent-footer,
        .consent-record,
        .consent-withdrawal-panel {
            padding: 18px;
        }

        .consent-study-label {
            width: 100%;
        }

        .consent-timeline {
            padding-left: 20px;
            margin-left: 5px;
        }

        .consent-record::before {
            left: -29px;
        }

    }

</style>
@endpush

@section('content')

@php

    if (!$latestConsent || !$latestConsent->signed_at) {

        $currentStatus = 'pending';

        $currentLabel = 'No Signed Consent';

        $currentIcon = 'hourglass-split';

        $currentDescription = 'No signed consent has been recorded.';

    } elseif ($latestConsent->withdrawn_at) {

        $currentStatus = 'withdrawn';

        $currentLabel = 'Withdrawn';

        $currentIcon = 'x-circle';

        $currentDescription = 'Withdrawal of consent has been recorded.';

    } else {

        $currentStatus = 'signed';

        $currentLabel = 'Signed — Not Withdrawn';

        $currentIcon = 'shield-check';

        $currentDescription = 'The latest consent record is signed and has not been withdrawn.';

    }

@endphp

<div class="consent-page">

    {{-- Page heading --}}

    <header class="consent-header">

        <div>

            <p class="consent-eyebrow">

                CLINICAL WORKSPACE / CONSENT MANAGEMENT

            </p>

            <h1>Patient Consent Management</h1>

            <p class="text-secondary mb-0">

                Record signed consent documents, review consent
                history and document withdrawals.

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Patient Profile

        </a>

    </header>

    {{-- Patient information banner --}}

    <section class="consent-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="consent-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="consent-patient-code">

                        Study Code: {{ $patient->study_code }}

                    </div>

                    <div class="consent-patient-code">

                        Patient ID: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="consent-study-label">

                <i class="bi bi-shield-lock me-1"></i>

                Research Consent Documentation

            </div>

        </div>

    </section>

    {{-- Internal navigation --}}

    <nav class="consent-navigation"
         aria-label="Consent management sections">

        <div class="d-flex flex-wrap gap-2">

            <a href="#current-consent">

                <i class="bi bi-shield-check"></i>

                Current Consent

            </a>

            @can('record-patient-consent')

                <a href="#record-consent">

                    <i class="bi bi-file-earmark-plus"></i>

                    Record Signed Consent

                </a>

            @endcan

            <a href="#consent-history">

                <i class="bi bi-clock-history"></i>

                Consent History

            </a>

        </div>

    </nav>

    {{-- Current consent status --}}

    <section class="consent-card"
             id="current-consent">

        <header class="consent-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="consent-card-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <div>

                    <h2>Current Consent Status</h2>

                    <p class="small text-secondary mb-0">

                        Latest recorded patient consent information.

                    </p>

                </div>

            </div>

        </header>

        <div class="consent-card-body">

            <div class="row g-4">

                {{-- Consent status card --}}

                <div class="col-md-5">

                    <div class="consent-current">

                        <div class="consent-current-icon consent-status-{{ $currentStatus }}">

                            <i class="bi bi-{{ $currentIcon }}"></i>

                        </div>

                        <p class="small text-secondary mb-2">

                            Current Recorded Status

                        </p>

                        <h3 class="consent-current-title">

                            {{ $currentLabel }}

                        </h3>

                        <p class="small text-secondary mb-0">

                            {{ $currentDescription }}

                        </p>

                    </div>

                </div>

                {{-- Latest consent details --}}

                <div class="col-md-7">

                    <div class="consent-detail">

                        <div class="consent-detail-label">

                            <i class="bi bi-file-earmark-text me-1"></i>

                            Consent Version

                        </div>

                        <div class="consent-detail-value">

                            {{ $latestConsent?->consentVersion?->version_code
                                ?? 'Not recorded' }}

                        </div>

                        @if ($latestConsent?->consentVersion?->title)

                            <div class="small text-secondary mt-1">

                                {{ $latestConsent->consentVersion->title }}

                            </div>

                        @endif

                    </div>

                    <div class="consent-detail">

                        <div class="consent-detail-label">

                            <i class="bi bi-calendar-event me-1"></i>

                            Signed Date &amp; Time

                        </div>

                        <div class="consent-detail-value">

                            {{ $latestConsent?->signed_at?->format('d M Y, h:i A')
                                ?? 'Not recorded' }}

                        </div>

                    </div>

                    <div class="consent-detail">

                        <div class="consent-detail-label">

                            <i class="bi bi-person me-1"></i>

                            Recorded By

                        </div>

                        <div class="consent-detail-value">

                            {{ $latestConsent
                                ? ($latestConsent->recordedBy?->name
                                    ?? 'User unavailable')
                                : 'Not recorded' }}

                        </div>

                    </div>

                    @if ($latestConsent?->withdrawn_at)

                        <div class="consent-detail">

                            <div class="consent-detail-label">

                                Withdrawal Date &amp; Time

                            </div>

                            <div class="consent-detail-value text-danger">

                                {{ $latestConsent->withdrawn_at->format('d M Y, h:i A') }}

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>

    {{-- Consent instructions --}}

    <div class="consent-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>Consent Documentation Instructions</strong>

            <p class="mb-0 mt-1">

                Record information from the actual signed consent
                document using the appropriate approved version.

                Recording consent in this system does not replace
                the informed consent process.

                All dates and times use the application timezone:
                {{ config('app.timezone') }}.

            </p>

        </div>

    </div>

    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <strong>Please correct the following errors:</strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Preserve existing consent authorization --}}

    @can('record-patient-consent')

        <div class="row g-4">

            <div class="col-12 col-xl-9">

                <section class="consent-card"
                         id="record-consent">

                    <header class="consent-card-header">

                        <div class="d-flex align-items-center gap-3">

                            <div class="consent-card-icon">

                                <i class="bi bi-file-earmark-plus"></i>

                            </div>

                            <div>

                                <h2>Record Signed Consent</h2>

                                <p class="small text-secondary mb-0">

                                    Enter details from the signed
                                    patient consent document.

                                </p>

                            </div>

                        </div>

                    </header>

                    @if ($versions->isEmpty())

                        <div class="consent-card-body">

                            <div class="alert alert-warning mb-0">

                                <strong>No Active Consent Versions</strong>

                                <p class="mb-0 mt-2">

                                    No active consent versions are available.

                                    Ask Admin to create and activate
                                    an approved consent version.

                                </p>

                            </div>

                        </div>

                    @else

                        <form
                            method="POST"
                            action="{{ route('patients.consents.store', $patient) }}"
                        >

                            @csrf

                            <div class="consent-card-body">

                                <div class="row g-4">

                                    {{-- Consent version --}}

                                    <div class="col-12">

                                        <label for="consent_version_id"
                                               class="form-label">

                                            Consent Version

                                            <span class="text-danger">*</span>

                                        </label>

                                        <select
                                            id="consent_version_id"
                                            name="consent_version_id"
                                            class="form-select @error('consent_version_id') is-invalid @enderror"
                                            required
                                        >

                                            <option value="">

                                                Select approved consent version

                                            </option>

                                            @foreach ($versions as $version)

                                                <option
                                                    value="{{ $version->id }}"
                                                    @selected(
                                                        (string) old('consent_version_id')
                                                        === (string) $version->id
                                                    )
                                                >

                                                    {{ $version->version_code }}

                                                    — {{ $version->title }}

                                                </option>

                                            @endforeach

                                        </select>

                                        @error('consent_version_id')

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                        <div class="form-text">

                                            Select the version used
                                            in the signed document.

                                        </div>

                                    </div>

                                    {{-- Signed date and time --}}

                                    <div class="col-md-8">

                                        <label for="signed_at"
                                               class="form-label">

                                            Signed Date and Time

                                            <span class="text-danger">*</span>

                                        </label>

                                        <input
                                            id="signed_at"
                                            name="signed_at"
                                            type="datetime-local"
                                            class="form-control @error('signed_at') is-invalid @enderror"
                                            value="{{ old('signed_at') }}"
                                            required
                                        >

                                        @error('signed_at')

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                        <div class="form-text">

                                            Timezone:

                                            {{ config('app.timezone') }}

                                        </div>

                                    </div>

                                    {{-- Additional consent notes --}}

                                    <div class="col-12">

                                        <label for="notes"
                                               class="form-label">

                                            Additional Consent Notes

                                        </label>

                                        <textarea
                                            id="notes"
                                            name="notes"
                                            rows="4"
                                            maxlength="10000"
                                            class="form-control @error('notes') is-invalid @enderror"
                                            placeholder="Enter relevant consent documentation notes"
                                        >{{ old('notes') }}</textarea>

                                        @error('notes')

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                    </div>

                                </div>

                                {{-- Required consent confirmation --}}

                                <div class="consent-confirmation">

                                    <h3>

                                        <i class="bi bi-shield-check me-1"></i>

                                        Consent Confirmation

                                    </h3>

                                    <div class="form-check">

                                        <input
                                            id="consent_confirmed"
                                            name="consent_confirmed"
                                            type="checkbox"
                                            class="form-check-input @error('consent_confirmed') is-invalid @enderror"
                                            value="1"
                                            @checked(old('consent_confirmed'))
                                            required
                                        >

                                        <label
                                            for="consent_confirmed"
                                            class="form-check-label"
                                        >

                                            I confirm consent was obtained
                                            and these details match
                                            the signed document.

                                        </label>

                                        @error('consent_confirmed')

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                    </div>

                                </div>

                            </div>

                            {{-- Save buttons --}}

                            <div class="consent-footer">

                                <span class="small text-secondary">

                                    <span class="text-danger">*</span>

                                    Required fields

                                </span>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('patients.show', $patient) }}"
                                       class="btn btn-outline-secondary">

                                        <i class="bi bi-x-circle me-1"></i>

                                        Cancel

                                    </a>

                                    <button
                                        type="submit"
                                        class="btn consent-save"
                                    >

                                        <i class="bi bi-check-circle me-1"></i>

                                        Save Consent

                                    </button>

                                </div>

                            </div>

                        </form>

                    @endif

                </section>

            </div>

            {{-- Consent guide sidebar --}}

            <div class="col-12 col-xl-3">

                <aside class="consent-guide">

                    <h2>

                        <i class="bi bi-clipboard2-check me-1"></i>

                        Recording Guide

                    </h2>

                    <div class="consent-guide-item">

                        <i class="bi bi-file-earmark-text"></i>

                        <span>

                            Verify the signed consent document.

                        </span>

                    </div>

                    <div class="consent-guide-item">

                        <i class="bi bi-list-check"></i>

                        <span>

                            Select the matching approved
                            consent version.

                        </span>

                    </div>

                    <div class="consent-guide-item">

                        <i class="bi bi-calendar-event"></i>

                        <span>

                            Record the actual signing date and time.

                        </span>

                    </div>

                    <div class="consent-guide-item">

                        <i class="bi bi-check-circle"></i>

                        <span>

                            Confirm the recorded information
                            matches the signed document.

                        </span>

                    </div>

                </aside>

                <aside class="consent-privacy">

                    <h2>

                        <i class="bi bi-shield-lock me-1"></i>

                        Patient Privacy

                    </h2>

                    <p>

                        Consent documents contain confidential
                        patient information.

                        Access and handling must follow the approved
                        study protocol and authorization requirements.

                    </p>

                </aside>

            </div>

        </div>

    @else

        <div class="alert alert-secondary mb-4">

            <i class="bi bi-lock me-1"></i>

            Your account can view consent records but is not
            authorized to record or withdraw patient consent.

        </div>

    @endcan

    {{-- Consent history --}}

    <section class="consent-card"
             id="consent-history">

        <header class="consent-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="consent-card-icon">

                    <i class="bi bi-clock-history"></i>

                </div>

                <div>

                    <h2>Consent History</h2>

                    <p class="small text-secondary mb-0">

                        Review recorded consent versions,
                        documents and withdrawal details.

                    </p>

                </div>

            </div>

            <span class="small text-secondary fw-semibold">

                {{ $consents->count() }} Records on This Page

            </span>

        </header>

        <div class="consent-card-body">

            @if ($consents->isNotEmpty())

                <div class="consent-timeline">

                    @foreach ($consents as $record)

                        @php

                            if ($record->withdrawn_at) {

                                $recordStatus = 'withdrawn';

                                $recordLabel = 'Withdrawn';

                            } elseif ($record->signed_at) {

                                if ($record->id === $latestConsent?->id) {

                                    $recordStatus = 'signed';

                                    $recordLabel = 'Current — Not Withdrawn';

                                } else {

                                    $recordStatus = 'earlier';

                                    $recordLabel = 'Earlier Consent Record';

                                }

                            } else {

                                $recordStatus = 'pending';

                                $recordLabel = 'Signed Date Not Recorded';

                            }

                        @endphp

                        <article class="consent-record">

                            {{-- Consent record heading --}}

                            <header class="consent-record-header">

                                <div>

                                    <h3>

                                        <i class="bi bi-file-earmark-text me-1"></i>

                                        {{ $record->consentVersion?->version_code
                                            ?? 'Unknown version' }}

                                    </h3>

                                    <div class="small text-secondary">

                                        {{ $record->consentVersion?->title
                                            ?? 'Title not recorded' }}

                                    </div>

                                </div>

                                <span class="consent-status consent-status-{{ $recordStatus }}">

                                    {{ $recordLabel }}

                                </span>

                            </header>

                            {{-- Consent metadata --}}

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <div class="consent-detail-label">

                                        <i class="bi bi-calendar-event me-1"></i>

                                        Signed Date &amp; Time

                                    </div>

                                    <div class="consent-detail-value">

                                        {{ $record->signed_at?->format('d M Y, h:i A')
                                            ?? 'Not recorded' }}

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="consent-detail-label">

                                        <i class="bi bi-person me-1"></i>

                                        Recorded By

                                    </div>

                                    <div class="consent-detail-value">

                                        {{ $record->recordedBy?->name
                                            ?? 'User unavailable' }}

                                    </div>

                                </div>

                            </div>

                            {{-- Existing consent notes --}}

                            @if ($record->notes)

                                <div class="consent-notes-panel">

                                    <div class="consent-detail-label">

                                        Additional Consent Notes

                                    </div>

                                    <div class="consent-notes">{{ $record->notes }}</div>

                                </div>

                            @endif

                            {{-- Preserve original document functionality --}}

                            <div class="consent-documents-panel">

                                @include('patients.partials.consent-documents')

                            </div>

                            {{-- Recorded withdrawal details --}}

                            @if ($record->withdrawn_at)

                                <div class="consent-withdrawn-panel">

                                    <h4>

                                        <i class="bi bi-x-circle me-1"></i>

                                        Consent Withdrawal Record

                                    </h4>

                                    <div class="row g-3 mb-3">

                                        <div class="col-md-6">

                                            <div class="consent-detail-label">

                                                Withdrawal Date &amp; Time

                                            </div>

                                            <div class="consent-detail-value">

                                                {{ $record->withdrawn_at->format('d M Y, h:i A') }}

                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <div class="consent-detail-label">

                                                Recorded By

                                            </div>

                                            <div class="consent-detail-value">

                                                {{ $record->withdrawnBy?->name
                                                    ?? 'User unavailable' }}

                                            </div>

                                        </div>

                                    </div>

                                    <div class="border-top pt-3">

                                        <div class="consent-detail-label">

                                            Withdrawal Reason

                                        </div>

                                        <div class="consent-notes">{{ $record->withdrawal_reason ?? 'Not recorded' }}</div>

                                    </div>

                                </div>

                            @elseif ($record->signed_at)

                                @if ($record->id === $latestConsent?->id)

                                    {{-- Current consent withdrawal form --}}

                                    @can('record-patient-consent')

                                        <div class="consent-withdrawal-panel">

                                            <h4>

                                                <i class="bi bi-exclamation-triangle me-1"></i>

                                                Record Consent Withdrawal

                                            </h4>

                                            <p class="consent-withdrawal-description">

                                                Use this form to document withdrawal
                                                of the patient's current consent.

                                                Record the actual withdrawal date
                                                and documented reason, following
                                                the approved study protocol.

                                            </p>

                                            <form
                                                method="POST"
                                                action="{{ route('patients.consents.withdraw', [$patient, $record]) }}"
                                                onsubmit="return confirm('Record withdrawal of this patient’s consent?');"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                <div class="row g-3">

                                                    <div class="col-md-8">

                                                        <label
                                                            for="withdrawn_at_{{ $record->id }}"
                                                            class="form-label"
                                                        >

                                                            Withdrawal Date and Time

                                                            <span class="text-danger">*</span>

                                                        </label>

                                                        <input
                                                            id="withdrawn_at_{{ $record->id }}"
                                                            name="withdrawn_at"
                                                            type="datetime-local"
                                                            class="form-control @error('withdrawn_at') is-invalid @enderror"
                                                            value="{{ old('withdrawn_at') }}"
                                                            required
                                                        >

                                                        @error('withdrawn_at')

                                                            <div class="invalid-feedback">

                                                                {{ $message }}

                                                            </div>

                                                        @enderror

                                                        <div class="form-text">

                                                            Timezone:

                                                            {{ config('app.timezone') }}

                                                        </div>

                                                    </div>

                                                    <div class="col-12">

                                                        <label
                                                            for="withdrawal_reason_{{ $record->id }}"
                                                            class="form-label"
                                                        >

                                                            Withdrawal Reason

                                                            <span class="text-danger">*</span>

                                                        </label>

                                                        <textarea
                                                            id="withdrawal_reason_{{ $record->id }}"
                                                            name="withdrawal_reason"
                                                            rows="3"
                                                            maxlength="10000"
                                                            class="form-control @error('withdrawal_reason') is-invalid @enderror"
                                                            placeholder="Enter the documented withdrawal reason"
                                                            required
                                                        >{{ old('withdrawal_reason') }}</textarea>

                                                        @error('withdrawal_reason')

                                                            <div class="invalid-feedback">

                                                                {{ $message }}

                                                            </div>

                                                        @enderror

                                                    </div>

                                                </div>

                                                <div class="mt-4">

                                                    <button
                                                        type="submit"
                                                        class="btn btn-outline-danger"
                                                    >

                                                        <i class="bi bi-x-circle me-1"></i>

                                                        Record Withdrawal

                                                    </button>

                                                </div>

                                            </form>

                                        </div>

                                    @endcan

                                @endif

                            @endif

                        </article>

                    @endforeach

                </div>

            @else

                <div class="consent-empty">

                    <div class="consent-empty-icon">

                        <i class="bi bi-file-earmark-text"></i>

                    </div>

                    <h3>No Consent Records</h3>

                    <p>

                        No patient consent records
                        have been entered yet.

                    </p>

                    @can('record-patient-consent')

                        <a
                            href="#record-consent"
                            class="btn btn-outline-primary"
                        >

                            <i class="bi bi-plus-circle me-1"></i>

                            Record First Consent

                        </a>

                    @endcan

                </div>

            @endif

            {{-- Preserve existing pagination --}}

            @if ($consents->hasPages())

                <div class="mt-4">

                    {{ $consents->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </section>

    {{-- Confidentiality notice --}}

    <div class="small text-secondary text-center py-3">

        <i class="bi bi-shield-lock me-1"></i>

        Confidential consent documentation — authorized access only.

    </div>

</div>

@endsection
