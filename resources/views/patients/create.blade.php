
@extends('layouts.patients')

@section('title', 'Add Patient')

@push('styles')
<style>

    .registration-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .registration-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 26px;
    }

    .registration-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .registration-eyebrow {
        color: #176da3;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        margin-bottom: 8px;
    }

    /* Main registration card */

    .registration-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        overflow: hidden;
    }

    .registration-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 26px;
        border-bottom: 1px solid #e0e9ef;
        background: #ffffff;
    }

    .registration-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 24px;
    }

    .registration-card-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 4px;
    }

    .registration-body {
        padding: 28px;
    }

    /* Section headings */

    .registration-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 650;
        color: #176da3;
        padding-bottom: 14px;
        margin-bottom: 22px;
        border-bottom: 1px solid #e0e9ef;
    }

    .registration-section-title i {
        font-size: 18px;
    }

    /* Auto generated patient code */

    .registration-code {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px 20px;
        background: #eef6fc;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 9px;
        margin-bottom: 28px;
    }

    .registration-code i {
        font-size: 25px;
        color: #176da3;
    }

    .registration-code strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
    }

    /* Form fields */

    .registration-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .registration-page .form-control,
    .registration-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        font-size: 13px;
        color: #23384d;
        padding: 11px 14px;
    }

    .registration-page .form-control:focus,
    .registration-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .registration-page .form-control.is-invalid,
    .registration-page .form-select.is-invalid {
        border-color: #c54848;
    }

    .registration-page textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .registration-page .form-control::placeholder {
        color: #94a3b8;
    }

    .registration-page .form-text {
        font-size: 11px;
        color: #607387;
        line-height: 1.6;
        margin-top: 7px;
    }

    .registration-page .invalid-feedback {
        font-size: 12px;
    }

    .required-mark {
        color: #c54848;
    }

    /* Form footer */

    .registration-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 22px 28px;
        border-top: 1px solid #e0e9ef;
        background: #f8fafc;
    }

    .registration-page .btn {
        border-radius: 8px;
        padding: 11px 19px;
        font-size: 13px;
        font-weight: 600;
    }

    .registration-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .registration-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    /* Information sidebar */

    .registration-info {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        padding: 23px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 20px;
    }

    .registration-info h2 {
        font-size: 16px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 16px;
    }

    .registration-info-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 18px;
        color: #607387;
        font-size: 12px;
        line-height: 1.7;
    }

    .registration-info-item:last-child {
        margin-bottom: 0;
    }

    .registration-info-item i {
        font-size: 16px;
        color: #176da3;
    }

    .registration-privacy {
        padding: 20px;
        background: #edf7f3;
        border: 1px solid #d4e9de;
        border-radius: 12px;
        color: #246d46;
    }

    .registration-privacy h2 {
        font-size: 15px;
        font-weight: 700;
        color: #246d46;
    }

    .registration-privacy p {
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    /* Mobile responsiveness */

    @media (max-width: 767px) {

        .registration-header h1 {
            font-size: 24px;
        }

        .registration-body {
            padding: 18px;
        }

        .registration-card-header,
        .registration-footer {
            padding: 18px;
        }

        .registration-footer .btn {
            flex-grow: 1;
        }
    }

</style>
@endpush

@section('content')

<div class="registration-page">

    {{-- Page heading --}}

    <header class="registration-header">

        <div>

            <p class="registration-eyebrow">
                CLINICAL WORKSPACE / PATIENT REGISTRATION
            </p>

            <h1>Register New Patient</h1>

            <p class="text-secondary mb-0">
                Create a new patient record for clinical care
                and research follow-up.
            </p>

        </div>

        <a href="{{ route('patients.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Patient List

        </a>

    </header>

    <div class="row g-4">

        {{-- Main registration form --}}

        <div class="col-12 col-xl-9">

            <section class="registration-card">

                <div class="registration-card-header">

                    <span class="registration-icon">
                        <i class="bi bi-person-plus"></i>
                    </span>

                    <div>

                        <h2>Patient Registration</h2>

                        <p class="small text-secondary mb-0">
                            Enter the patient's profile information.
                        </p>

                    </div>

                </div>

                <form method="POST"
                      action="{{ route('patients.store') }}">

                    @csrf

                    <div class="registration-body">

                        {{-- Validation messages --}}

                        @if ($errors->any())

                            <div class="alert alert-danger mb-4"
                                 role="alert">

                                <strong>
                                    <i class="bi bi-exclamation-circle me-1"></i>
                                    Please correct the following errors:
                                </strong>

                                <ul class="mb-0 mt-2">

                                    @foreach ($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                        {{-- Automatic patient code --}}

                        <div class="registration-code">

                            <i class="bi bi-upc-scan"></i>

                            <div>

                                <strong>Patient Study Code</strong>

                                <span class="small text-secondary">
                                    A unique patient code will be generated
                                    automatically after registration.
                                </span>

                            </div>

                        </div>

                        {{-- Personal information --}}

                        <h2 class="registration-section-title">

                            <i class="bi bi-person-vcard"></i>

                            Personal Information

                        </h2>

                        <div class="row g-4 mb-4">

                            {{-- Full name --}}

                            <div class="col-md-6">

                                <label for="full_name"
                                       class="form-label">

                                    Full Name
                                    <span class="required-mark">*</span>

                                </label>

                                <input
                                    id="full_name"
                                    name="full_name"
                                    type="text"
                                    class="form-control @error('full_name') is-invalid @enderror"
                                    value="{{ old('full_name') }}"
                                    maxlength="255"
                                    placeholder="Enter patient's full name"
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
                                    value="{{ old('date_of_birth') }}"
                                    max="{{ now()->toDateString() }}"
                                >

                                @error('date_of_birth')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                            {{-- Sex dropdown --}}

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

                                    <option value="">
                                        Select sex
                                    </option>

                                    @foreach (['Male', 'Female', 'Other'] as $sex)

                                        <option
                                            value="{{ $sex }}"
                                            @selected(old('sex') === $sex)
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

                            {{-- Mobile number --}}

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
                                    autocomplete="tel"
                                    maxlength="14"
                                    pattern="(01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})"
                                    placeholder="01XXXXXXXXX"
                                    value="{{ old('phone') }}"
                                    aria-describedby="phone-help"
                                >

                                <div id="phone-help"
                                     class="form-text">

                                    Optional. Enter a Bangladesh mobile
                                    number without spaces or hyphens.

                                </div>

                                @error('phone')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                        {{-- Additional patient details --}}

                        <h2 class="registration-section-title">

                            <i class="bi bi-card-list"></i>

                            Additional Information

                        </h2>

                        @include('patients.partials.profile-details', [
                            'patient' => null,
                        ])

                    </div>

                    {{-- Form action buttons --}}

                    <div class="registration-footer">

                        <span class="small text-secondary">

                            <span class="required-mark">*</span>
                            Required fields

                        </span>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('patients.index') }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-x-circle me-1"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn registration-save">

                                <i class="bi bi-check-circle me-1"></i>
                                Save Patient

                            </button>

                        </div>

                    </div>

                </form>

            </section>

        </div>

        {{-- Information sidebar --}}

        <div class="col-12 col-xl-3">

            <aside class="registration-info">

                <h2>

                    <i class="bi bi-info-circle me-1"></i>
                    Registration Guide

                </h2>

                <div class="registration-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        Enter the patient's full name accurately.
                    </span>

                </div>

                <div class="registration-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        Verify the date of birth and mobile number
                        before saving.
                    </span>

                </div>

                <div class="registration-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        The patient study code is generated
                        automatically.
                    </span>

                </div>

                <div class="registration-info-item">

                    <i class="bi bi-check-circle"></i>

                    <span>
                        Clinical information can be recorded
                        after registration.
                    </span>

                </div>

            </aside>

            <aside class="registration-privacy">

                <h2>

                    <i class="bi bi-shield-lock me-1"></i>
                    Patient Privacy

                </h2>

                <p>
                    Patient information is confidential and must
                    only be accessed by authorized personnel for
                    clinical and research purposes.
                </p>

            </aside>

        </div>

    </div>

</div>

@endsection
