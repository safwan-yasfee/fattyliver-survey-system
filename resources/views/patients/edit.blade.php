
@extends('layouts.patients')

@section('title', 'Edit Patient')

@push('styles')
<style>

    /* Page design */

    .edit-patient-page {
        color: #23384d;
        font-size: 14px;
    }

    .edit-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 26px;
    }

    .edit-page-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .edit-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient summary */

    .edit-patient-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
    }

    .edit-patient-avatar {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 27px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .edit-patient-name {
        font-size: 21px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .edit-patient-code {
        font-size: 12px;
        color: #607387;
        overflow-wrap: anywhere;
    }

    .edit-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e7f4ed;
        color: #246d46;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Main form card */

    .edit-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        overflow: hidden;
    }

    .edit-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 26px;
        border-bottom: 1px solid #e0e9ef;
    }

    .edit-card-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 12px;
        font-size: 22px;
        flex-shrink: 0;
    }

    .edit-card-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .edit-card-body {
        padding: 28px;
    }

    .edit-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #176da3;
        font-size: 16px;
        font-weight: 650;
        padding-bottom: 14px;
        border-bottom: 1px solid #e0e9ef;
        margin-bottom: 22px;
    }

    /* Read-only study code */

    .edit-code-panel {
        padding: 20px;
        background: #eef6fc;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 9px;
        margin-bottom: 28px;
    }

    /* Form inputs */

    .edit-patient-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .edit-patient-page .form-control,
    .edit-patient-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        color: #23384d;
    }

    .edit-patient-page .form-control:focus,
    .edit-patient-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.1);
    }

    .edit-patient-page .form-control[readonly] {
        background: #f3f6f9;
        color: #607387;
    }

    .edit-patient-page textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .edit-patient-page .form-text {
        color: #607387;
        font-size: 11px;
        margin-top: 7px;
    }

    .edit-patient-page .invalid-feedback {
        font-size: 12px;
    }

    .edit-required {
        color: #c54848;
    }

    /* Action buttons */

    .edit-patient-page .btn {
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .edit-save-btn {
        color: white;
        background: #24774b;
        border: 1px solid #24774b;
    }

    .edit-save-btn:hover {
        color: white;
        background: #1d603d;
        border-color: #1d603d;
    }

    .edit-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 22px 28px;
        border-top: 1px solid #e0e9ef;
        background: #f8fafc;
    }

    /* Information sidebar */

    .edit-info-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
    }

    .edit-info-card h2 {
        font-size: 16px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 18px;
    }

    .edit-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        line-height: 1.7;
        color: #607387;
        margin-bottom: 16px;
    }

    .edit-info-item:last-child {
        margin-bottom: 0;
    }

    .edit-info-item i {
        font-size: 17px;
        color: #176da3;
    }

    .edit-warning-card {
        padding: 20px;
        border: 1px solid #efdfb8;
        border-radius: 12px;
        background: #fff8e9;
        color: #77551b;
    }

    .edit-warning-card h2 {
        font-size: 15px;
        font-weight: 700;
        color: #77551b;
    }

    .edit-warning-card p {
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Responsive layout */

    @media (max-width: 767px) {

        .edit-page-header h1 {
            font-size: 24px;
        }

        .edit-card-body {
            padding: 18px;
        }

        .edit-card-header,
        .edit-card-footer,
        .edit-patient-summary {
            padding: 18px;
        }

    }

</style>
@endpush

@section('content')

<div class="edit-patient-page">

    {{-- Page heading --}}

    <header class="edit-page-header">

        <div>

            <p class="edit-eyebrow">
                CLINICAL WORKSPACE / PATIENT MANAGEMENT
            </p>

            <h1>Edit Patient Information</h1>

            <p class="text-secondary mb-0">
                Review and update the patient's existing profile.
            </p>

        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-primary">

                <i class="bi bi-eye me-1"></i>
                View Patient

            </a>

            <a href="{{ route('patients.index') }}"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Patient List

            </a>

        </div>

    </header>

    {{-- Patient summary card --}}

    <section class="edit-patient-summary">

        <div class="d-flex align-items-center gap-3">

            <div class="edit-patient-avatar">

                {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

            </div>

            <div>

                <h2 class="edit-patient-name">
                    {{ $patient->full_name }}
                </h2>

                <div class="edit-patient-code">

                    Patient ID: #{{ $patient->patient_id }}

                </div>

                <div class="edit-patient-code">

                    Study Code: {{ $patient->study_code }}

                </div>

            </div>

        </div>

        <span class="edit-status">

            <i class="bi bi-check-circle"></i>
            Active Patient

        </span>

    </section>

    <div class="row g-4">

        {{-- Main edit form --}}

        <div class="col-12 col-xl-9">

            <section class="edit-card">

                <div class="edit-card-header">

                    <span class="edit-card-icon">
                        <i class="bi bi-pencil-square"></i>
                    </span>

                    <div>

                        <h2>Update Patient Profile</h2>

                        <p class="small text-secondary mb-0">
                            Modify personal and contact information.
                        </p>

                    </div>

                </div>

                <form method="POST"
                      action="{{ route('patients.update', $patient) }}">

                    @csrf
                    @method('PUT')

                    <div class="edit-card-body">

                        {{-- Validation errors --}}

                        @if ($errors->any())

                            <div class="alert alert-danger mb-4"
                                 role="alert">

                                <strong>
                                    Please correct the following errors:
                                </strong>

                                <ul class="mb-0 mt-2">

                                    @foreach ($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                        {{-- Read-only study code --}}

                        <div class="edit-code-panel">

                            <label for="patient_code"
                                   class="form-label">

                                <i class="bi bi-lock me-1"></i>
                                Patient Study Code

                            </label>

                            <input
                                id="patient_code"
                                type="text"
                                class="form-control"
                                value="{{ $patient->study_code }}"
                                readonly
                            >

                            <div class="form-text">
                                The unique study code cannot be
                                changed from this form.
                            </div>

                        </div>

                        {{-- Personal information --}}

                        <h2 class="edit-section-title">

                            <i class="bi bi-person-vcard"></i>
                            Personal Information

                        </h2>

                        <div class="row g-4 mb-4">

                            {{-- Full name --}}

                            <div class="col-md-6">

                                <label for="full_name"
                                       class="form-label">

                                    Full Name
                                    <span class="edit-required">*</span>

                                </label>

                                <input
                                    id="full_name"
                                    name="full_name"
                                    type="text"
                                    class="form-control @error('full_name') is-invalid @enderror"
                                    value="{{ old('full_name', $patient->full_name) }}"
                                    maxlength="255"
                                    required
                                >

                                @error('full_name')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- Date of birth --}}

                            <div class="col-md-6">

                                <label for="date_of_birth"
                                       class="form-label">

                                    Date of Birth

                                </label>

                                <input
                                    id="date_of_birth"
                                    name="date_of_birth"
                                    type="date"
                                    class="form-control @error('date_of_birth') is-invalid @enderror"
                                    value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}"
                                    max="{{ now()->toDateString() }}"
                                >

                                @error('date_of_birth')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- Sex --}}

                            <div class="col-md-6">

                                <label for="sex"
                                       class="form-label">

                                    Sex

                                </label>

                                <select
                                    id="sex"
                                    name="sex"
                                    class="form-select @error('sex') is-invalid @enderror"
                                >

                                    <option value="">Select sex</option>

                                    @foreach (['Male', 'Female', 'Other'] as $sex)

                                        <option
                                            value="{{ $sex }}"
                                            @selected(old('sex', $patient->sex) === $sex)
                                        >
                                            {{ $sex }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('sex')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- Phone number --}}

                            <div class="col-md-6">

                                <label for="phone"
                                       class="form-label">

                                    Mobile Number

                                </label>

                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    maxlength="14"
                                    autocomplete="tel"
                                    value="{{ old('phone', $patient->phone) }}"
                                    placeholder="Enter mobile number"
                                >

                                @error('phone')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                        {{-- Existing additional profile fields --}}

                        <h2 class="edit-section-title">

                            <i class="bi bi-card-list"></i>
                            Additional Information

                        </h2>

                        @include('patients.partials.profile-details', [
                            'patient' => $patient,
                        ])

                    </div>

                    {{-- Save and cancel --}}

                    <div class="edit-card-footer">

                        <span class="small text-secondary">

                            <span class="edit-required">*</span>
                            Required fields

                        </span>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('patients.index') }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-x-circle me-1"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn edit-save-btn">

                                <i class="bi bi-check-circle me-1"></i>
                                Save Changes

                            </button>

                        </div>

                    </div>

                </form>

            </section>

        </div>

        {{-- Right information sidebar --}}

        <div class="col-12 col-xl-3">

            <aside class="edit-info-card">

                <h2>

                    <i class="bi bi-info-circle me-1"></i>
                    Editing Guide

                </h2>

                <div class="edit-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        Verify the patient's identity before
                        changing information.
                    </span>

                </div>

                <div class="edit-info-item">

                    <i class="bi bi-lock"></i>

                    <span>
                        The patient study code is read-only.
                    </span>

                </div>

                <div class="edit-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        Confirm all information before saving changes.
                    </span>

                </div>

                <div class="edit-info-item">

                    <i class="bi bi-journal-medical"></i>

                    <span>
                        Clinical records are managed separately
                        from the patient profile.
                    </span>

                </div>

            </aside>

            <aside class="edit-warning-card">

                <h2>

                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Important

                </h2>

                <p>
                    Patient information is confidential.
                    Only make necessary and verified changes
                    to the existing record.
                </p>

            </aside>

        </div>

    </div>

</div>

@endsection
