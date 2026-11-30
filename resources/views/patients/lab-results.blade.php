
@extends('layouts.patients')

@section('title', 'Biochemical & Laboratory Results')

@push('styles')
<style>

    /* ========================================
       LABORATORY RESULTS PAGE
    ======================================== */

    .lab-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .lab-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .lab-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .lab-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .lab-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        border-radius: 14px;
        padding: 26px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .lab-avatar {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: rgba(255,255,255,.15);
        border-radius: 14px;
        font-size: 28px;
        font-weight: 700;
    }

    .lab-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .lab-patient-code {
        font-size: 12px;
        color: #c5dce9;
        line-height: 1.8;
    }

    .lab-visit-badge {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;
        padding: 12px 18px;
    }

    .lab-visit-badge small {
        display: block;
        color: #c5dce9;
        font-size: 11px;
        margin-bottom: 4px;
    }

    /* Statistic cards */

    .lab-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .lab-stat-icon {
        display: grid;
        place-items: center;
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 23px;
    }

    .lab-stat-icon.green {
        background: #e7f4ed;
        color: #246d46;
    }

    .lab-stat-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 5px;
    }

    .lab-stat-value {
        font-size: 29px;
        font-weight: 700;
        color: #0f2a43;
        margin: 0;
        line-height: 1.2;
    }

    /* Common cards */

    .lab-card,
    .lab-page .card {
        background: #ffffff;
        border: 1px solid #e0e9ef !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
    }

    .lab-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .lab-card-icon {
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

    .lab-card-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .lab-card-body {
        padding: 25px;
    }

    /* Existing liver score panels */

    .lab-score-grid .card {
        height: 100%;
        margin-bottom: 0;
        border-top: 4px solid #176da3 !important;
    }

    .lab-score-grid h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
    }

    .lab-score-grid .fs-3 {
        color: #176da3;
        font-size: 30px !important;
    }

    /* Internal navigation */

    .lab-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .lab-navigation a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: #eef4f9;
        border-radius: 7px;
        color: #315d7d;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .lab-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    .lab-anchor {
        scroll-margin-top: 100px;
    }

    /* Laboratory form */

    .lab-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .lab-page .form-control,
    .lab-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        color: #23384d;
    }

    .lab-page .form-select {
        padding-right: 35px;
    }

    .lab-page .form-control:focus,
    .lab-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .lab-page .is-invalid {
        border-color: #c54848;
    }

    .lab-page textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .lab-page .form-text {
        color: #607387;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 7px;
    }

    .lab-required {
        color: #c54848;
    }

    /* Information notice */

    .lab-notice {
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

    .lab-notice i {
        color: #176da3;
        font-size: 22px;
    }

    .lab-reference-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 10px;
        padding: 20px;
    }

    /* Buttons */

    .lab-page .btn {
        border-radius: 8px;
        padding: 11px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .lab-page .btn-sm {
        padding: 7px 12px;
        font-size: 11px;
    }

    .lab-save {
        background: #24774b;
        color: #ffffff;
        border: 1px solid #24774b;
    }

    .lab-save:hover {
        background: #1d603d;
        color: #ffffff;
        border-color: #1d603d;
    }

    .lab-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px 25px;
        border-top: 1px solid #e0e9ef;
        background: #f8fafc;
        border-radius: 0 0 14px 14px;
    }

    /* Laboratory results table */

    .lab-table {
        font-size: 13px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .lab-table thead th {
        background: #f3f7fa;
        color: #607387;
        font-size: 12px;
        font-weight: 650;
        padding: 14px;
        white-space: nowrap;
    }

    .lab-table tbody td {
        border-color: #e7edf3;
        padding: 15px 14px;
        vertical-align: middle;
    }

    .lab-test-name {
        font-weight: 650;
        color: #0f2a43;
    }

    .lab-test-code {
        font-size: 11px;
        color: #607387;
        margin-top: 4px;
    }

    .lab-result-value {
        font-size: 14px;
        font-weight: 700;
        color: #176da3;
    }

    .lab-text-result {
        min-width: 120px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .lab-count-badge {
        display: inline-block;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Empty state */

    .lab-empty {
        padding: 45px 20px;
        text-align: center;
        color: #607387;
    }

    .lab-empty-icon {
        display: grid;
        place-items: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 18px;
        background: #edf3f8;
        border-radius: 50%;
        color: #8ca7bd;
        font-size: 30px;
    }

    .lab-empty h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
    }

    /* Responsive layout */

    @media (max-width: 767px) {

        .lab-header h1 {
            font-size: 24px;
        }

        .lab-banner,
        .lab-card-header,
        .lab-card-body,
        .lab-form-footer {
            padding: 18px;
        }

        .lab-visit-badge {
            width: 100%;
        }

    }

</style>
@endpush

@section('content')

@php

    $timePoints = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

@endphp

<div class="lab-page">

    {{-- Page heading --}}

    <header class="lab-header">

        <div>

            <p class="lab-eyebrow">
                CLINICAL WORKSPACE / BIOCHEMICAL ASSESSMENT
            </p>

            <h1>Biochemical &amp; Laboratory Results</h1>

            <p class="text-secondary mb-0">

                Record laboratory investigations and review saved results.

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Patient Profile

        </a>

    </header>

    {{-- Patient identity and visit --}}

    <section class="lab-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="lab-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="lab-patient-code">

                        Study Code: {{ $patient->study_code }}

                    </div>

                    <div class="lab-patient-code">

                        Patient ID: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="lab-visit-badge">

                <small>

                    <i class="bi bi-calendar-event me-1"></i>

                    Study Visit

                </small>

                <strong>

                    {{ $timePoints[$studyVisit->time_point]
                        ?? $studyVisit->time_point }}

                </strong>

            </div>

        </div>

    </section>

    {{-- Laboratory statistics --}}

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">

            <section class="lab-stat">

                <div class="lab-stat-icon">

                    <i class="bi bi-clipboard2-pulse"></i>

                </div>

                <div>

                    <p class="lab-stat-label">
                        Available Laboratory Tests
                    </p>

                    <p class="lab-stat-value">

                        {{ $tests->count() }}

                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-6 col-xl-4">

            <section class="lab-stat">

                <div class="lab-stat-icon green">

                    <i class="bi bi-file-earmark-check"></i>

                </div>

                <div>

                    <p class="lab-stat-label">
                        Recorded Lab Results
                    </p>

                    <p class="lab-stat-value">

                        {{ $results->count() }}

                    </p>

                </div>

            </section>

        </div>

    </div>

    {{-- Internal navigation --}}

    <nav class="lab-navigation"
         aria-label="Laboratory result sections">

        <div class="d-flex flex-wrap gap-2">

            <a href="#lab-scores">

                <i class="bi bi-calculator"></i>

                Liver Scores

            </a>

            <a href="#lab-entry">

                <i class="bi bi-pencil-square"></i>

                Record Lab Result

            </a>

            <a href="#lab-saved-results">

                <i class="bi bi-table"></i>

                Saved Results

            </a>

        </div>

    </nav>

    {{-- Existing calculated scores --}}

    <div class="lab-anchor mb-4"
         id="lab-scores">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2 mb-3">

            <h2 class="h5 fw-bold mb-0">

                <i class="bi bi-calculator me-1"></i>

                Calculated Liver Scores

            </h2>

            <span class="small text-secondary">

                <i class="bi bi-lock me-1"></i>

                Auto-calculated from saved data

            </span>

        </div>

        <div class="row g-3 lab-score-grid">

            <div class="col-md-6">

                @include('patients.partials.apri')

            </div>

            <div class="col-md-6">

                @include('patients.partials.nfs')

            </div>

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

    {{-- Laboratory recording instructions --}}

    <div class="lab-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>Laboratory Recording Instructions</strong>

            <p class="mb-0 mt-1">

                Enter a numeric result, a text result, or both.
                Use the exact unit and reference limit shown
                on the original laboratory report.

                Do not enter zero for unavailable results.

            </p>

        </div>

    </div>

    {{-- Laboratory result entry form --}}

    <section class="lab-card lab-anchor"
             id="lab-entry">

        <header class="lab-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="lab-card-icon">

                    <i class="bi bi-clipboard2-data"></i>

                </div>

                <div>

                    <h2>

                        {{ $selectedResult
                            ? 'Update Laboratory Result'
                            : 'Record New Laboratory Result' }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        Enter laboratory findings for this study visit.

                    </p>

                </div>

            </div>

            @if ($selectedResult)

                <span class="lab-count-badge">

                    <i class="bi bi-pencil-square me-1"></i>

                    Editing Result

                </span>

            @endif

        </header>

        @if ($tests->isEmpty())

            <div class="lab-card-body">

                <div class="lab-empty">

                    <div class="lab-empty-icon">

                        <i class="bi bi-clipboard"></i>

                    </div>

                    <h3>No Active Laboratory Tests</h3>

                    <p class="mb-0">

                        Add tests to the lab test catalogue
                        before recording laboratory results.

                    </p>

                </div>

            </div>

        @else

            <form
                method="POST"
                action="{{ route('patients.visits.labs.update', [$patient, $studyVisit]) }}"
            >

                @csrf
                @method('PUT')

                <div class="lab-card-body">

                    <div class="row g-4">

                        {{-- Laboratory test dropdown --}}

                        <div class="col-md-6">

                            <label for="lab_test_id"
                                   class="form-label">

                                Laboratory Test
                                <span class="lab-required">*</span>

                            </label>

                            <select
                                id="lab_test_id"
                                name="lab_test_id"
                                class="form-select @error('lab_test_id') is-invalid @enderror"
                                required
                            >

                                <option value="">

                                    Select a laboratory test

                                </option>

                                @foreach ($tests as $test)

                                    <option
                                        value="{{ $test->id }}"
                                        @selected(
                                            (string) old(
                                                'lab_test_id',
                                                $selectedResult?->lab_test_id
                                            ) === (string) $test->id
                                        )
                                    >

                                        {{ $test->name }}
                                        ({{ $test->test_code }})

                                    </option>

                                @endforeach

                            </select>

                            @error('lab_test_id')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Laboratory test date --}}

                        <div class="col-md-6">

                            <label for="tested_at"
                                   class="form-label">

                                Test Date
                                <span class="lab-required">*</span>

                            </label>

                            <input
                                id="tested_at"
                                name="tested_at"
                                type="date"
                                class="form-control @error('tested_at') is-invalid @enderror"
                                max="{{ now()->toDateString() }}"
                                value="{{ old('tested_at', $selectedResult?->tested_at?->format('Y-m-d')) }}"
                                required
                            >

                            @error('tested_at')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Numeric result --}}

                        <div class="col-md-6">

                            <label for="result_value"
                                   class="form-label">

                                Numeric Result

                            </label>

                            <input
                                id="result_value"
                                name="result_value"
                                type="number"
                                step="0.0001"
                                class="form-control @error('result_value') is-invalid @enderror"
                                value="{{ old('result_value', $selectedResult?->result_value) }}"
                                placeholder="Enter laboratory value"
                            >

                            @error('result_value')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Reported unit --}}

                        <div class="col-md-6">

                            <label for="unit"
                                   class="form-label">

                                Reported Unit

                            </label>

                            <input
                                id="unit"
                                name="unit"
                                type="text"
                                maxlength="50"
                                class="form-control @error('unit') is-invalid @enderror"
                                value="{{ old('unit', $selectedResult?->unit) }}"
                                placeholder="Enter unit from lab report"
                            >

                            @error('unit')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Upper reference limit --}}

                        <div class="col-12">

                            <div class="lab-reference-panel">

                                <label for="reference_upper_limit"
                                       class="form-label">

                                    <i class="bi bi-clipboard2-check me-1"></i>

                                    Upper Reference Limit

                                </label>

                                <input
                                    id="reference_upper_limit"
                                    name="reference_upper_limit"
                                    type="number"
                                    step="0.0001"
                                    min="0.0001"
                                    max="9999999999.9999"
                                    class="form-control @error('reference_upper_limit') is-invalid @enderror"
                                    value="{{ old('reference_upper_limit', $selectedResult?->reference_upper_limit) }}"
                                    aria-describedby="reference-upper-limit-help"
                                    placeholder="Enter upper reference limit"
                                >

                                @error('reference_upper_limit')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                                <div id="reference-upper-limit-help"
                                     class="form-text">

                                    Enter the upper reference limit
                                    from the laboratory report using
                                    the same unit as the result.

                                    Required for calculating APRI
                                    from AST.

                                </div>

                            </div>

                        </div>

                        {{-- Text result --}}

                        <div class="col-12">

                            <label for="result_text"
                                   class="form-label">

                                Text Result

                            </label>

                            <textarea
                                id="result_text"
                                name="result_text"
                                rows="2"
                                maxlength="10000"
                                class="form-control @error('result_text') is-invalid @enderror"
                                placeholder="Enter qualitative laboratory findings"
                            >{{ old('result_text', $selectedResult?->result_text) }}</textarea>

                            @error('result_text')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        {{-- Clinical notes --}}

                        <div class="col-12">

                            <label for="notes"
                                   class="form-label">

                                Additional Notes

                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="3"
                                maxlength="10000"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Enter relevant laboratory observations"
                            >{{ old('notes', $selectedResult?->notes) }}</textarea>

                            @error('notes')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                    </div>

                </div>

                {{-- Form action buttons --}}

                <div class="lab-form-footer">

                    <span class="small text-secondary">

                        <span class="lab-required">*</span>

                        Required fields

                    </span>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('patients.visits.labs.edit', [$patient, $studyVisit]) }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>

                            Clear Form

                        </a>

                        <button
                            type="submit"
                            class="btn lab-save"
                        >

                            <i class="bi bi-check-circle me-1"></i>

                            {{ $selectedResult
                                ? 'Update Lab Result'
                                : 'Save Lab Result' }}

                        </button>

                    </div>

                </div>

            </form>

        @endif

    </section>

    {{-- Saved laboratory results --}}

    <section class="lab-card lab-anchor"
             id="lab-saved-results">

        <header class="lab-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="lab-card-icon">

                    <i class="bi bi-table"></i>

                </div>

                <div>

                    <h2>Saved Laboratory Results</h2>

                    <p class="small text-secondary mb-0">

                        Previously recorded results for this visit.

                    </p>

                </div>

            </div>

            <span class="lab-count-badge">

                {{ $results->count() }} Results

            </span>

        </header>

        <div class="lab-card-body">

            <div class="table-responsive">

                <table class="table table-hover lab-table">

                    <thead>

                        <tr>
                            <th scope="col">Lab Test</th>
                            <th scope="col">Numeric Result</th>
                            <th scope="col">Text Result</th>
                            <th scope="col">Unit</th>
                            <th scope="col">Upper Reference Limit</th>
                            <th scope="col">Test Date</th>
                            <th scope="col">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($results as $result)

                            <tr>

                                <td>

                                    <div class="lab-test-name">

                                        {{ $result->labTest?->name
                                            ?? 'Unavailable test' }}

                                    </div>

                                    @if ($result->labTest?->test_code)

                                        <div class="lab-test-code">

                                            {{ $result->labTest->test_code }}

                                        </div>

                                    @endif

                                </td>

                                <td>

                                    <span class="lab-result-value">

                                        {{ $result->result_value ?? '—' }}

                                    </span>

                                </td>

                                <td class="lab-text-result">{{ $result->result_text ?? '—' }}</td>

                                <td>

                                    {{ $result->unit ?? '—' }}

                                </td>

                                <td>

                                    {{ $result->reference_upper_limit ?? '—' }}

                                </td>

                                <td>

                                    {{ $result->tested_at?->format('d M Y') ?? '—' }}

                                </td>

                                <td>

                                    @if ($result->labTest?->is_active)

                                        <a
                                            class="btn btn-sm btn-outline-primary"
                                            href="{{ route('patients.visits.labs.edit', [
                                                'patient' => $patient,
                                                'visit' => $studyVisit->getKey(),
                                                'test' => $result->lab_test_id,
                                            ]) }}#lab-entry"
                                        >

                                            <i class="bi bi-pencil-square me-1"></i>

                                            Edit

                                        </a>

                                    @else

                                        <span class="small text-secondary">

                                            <i class="bi bi-lock me-1"></i>

                                            Inactive Test

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="lab-empty">

                                        <div class="lab-empty-icon">

                                            <i class="bi bi-clipboard2-data"></i>

                                        </div>

                                        <h3>No Laboratory Results</h3>

                                        <p>

                                            No lab results have been
                                            saved for this visit.

                                        </p>

                                        @if ($tests->isNotEmpty())

                                            <a href="#lab-entry"
                                               class="btn btn-outline-primary">

                                                <i class="bi bi-plus-circle me-1"></i>

                                                Record First Result

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

    {{-- Confidentiality notice --}}

    <div class="small text-secondary text-center py-3">

        <i class="bi bi-shield-lock me-1"></i>

        Confidential laboratory information — authorized access only.

    </div>

</div>

@endsection
