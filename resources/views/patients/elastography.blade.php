
@extends('layouts.patients')

@section('title', 'Imaging / Elastography')

@push('styles')
<style>

    /* ========================================
       IMAGING & ELASTOGRAPHY PAGE
    ======================================== */

    .imaging-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .imaging-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .imaging-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .imaging-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .imaging-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        padding: 26px;
        border-radius: 14px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .imaging-avatar {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        background: rgba(255,255,255,.15);
        font-size: 28px;
        font-weight: 700;
    }

    .imaging-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .imaging-patient-code {
        font-size: 12px;
        color: #c5dce9;
        line-height: 1.8;
    }

    .imaging-visit {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        padding: 12px 18px;
        border-radius: 9px;
    }

    .imaging-visit small {
        display: block;
        font-size: 11px;
        color: #c5dce9;
        margin-bottom: 5px;
    }

    /* Summary measurement cards */

    .imaging-summary {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .imaging-summary-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 10px;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .imaging-summary-icon.teal {
        background: #e3f4f1;
        color: #168477;
    }

    .imaging-summary-icon.purple {
        background: #f0ebfa;
        color: #7154a5;
    }

    .imaging-summary-label {
        color: #607387;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .imaging-summary-value {
        font-size: 26px;
        color: #0f2a43;
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .imaging-summary-unit {
        font-size: 12px;
        color: #607387;
        font-weight: 500;
    }

    /* Information notice */

    .imaging-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 18px;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        border-radius: 9px;
        background: #eef6fc;
        margin-bottom: 24px;
        font-size: 12px;
        line-height: 1.8;
    }

    .imaging-notice i {
        color: #176da3;
        font-size: 22px;
    }

    /* Content cards */

    .imaging-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        scroll-margin-top: 100px;
    }

    .imaging-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .imaging-card-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 11px;
        font-size: 22px;
    }

    .imaging-card-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .imaging-card-body {
        padding: 25px;
    }

    .imaging-section-title {
        color: #176da3;
        font-size: 16px;
        font-weight: 700;
        border-bottom: 1px solid #e0e9ef;
        padding-bottom: 14px;
        margin-bottom: 20px;
    }

    /* Form fields */

    .imaging-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .imaging-page .form-control,
    .imaging-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        color: #23384d;
        font-size: 13px;
    }

    .imaging-page .form-select {
        padding-right: 35px;
    }

    .imaging-page .form-control:focus,
    .imaging-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .imaging-page .is-invalid {
        border-color: #c54848;
    }

    .imaging-page .input-group-text {
        background: #edf3f8;
        border-color: #d4dfe8;
        color: #607387;
        font-size: 12px;
        font-weight: 600;
    }

    .imaging-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .imaging-measurement {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
    }

    .imaging-measurement-icon {
        font-size: 23px;
        color: #176da3;
        margin-bottom: 12px;
    }

    .imaging-page .form-text {
        font-size: 11px;
        line-height: 1.7;
        color: #607387;
    }

    /* Fibrosis and steatosis panels */

    .imaging-grade-card {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        padding: 20px;
        height: 100%;
    }

    .imaging-grade-card h3 {
        color: #0f2a43;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .imaging-grade-options {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .imaging-grade-options span {
        background: #eaf3fb;
        color: #176da3;
        border: 1px solid #d6e5f1;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Internal navigation */

    .imaging-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        padding: 16px;
        border-radius: 12px;
        margin-bottom: 24px;
    }

    .imaging-navigation a {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #eef4f9;
        padding: 10px 14px;
        border-radius: 7px;
        color: #315d7d;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .imaging-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    /* Save buttons */

    .imaging-page .btn {
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .imaging-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .imaging-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .imaging-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px 25px;
        border-top: 1px solid #e0e9ef;
        background: #f8fafc;
        border-radius: 0 0 14px 14px;
    }

    /* Comparison dates */

    .imaging-date-card {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 10px;
        padding: 18px;
        height: 100%;
    }

    .imaging-date-card small {
        display: block;
        color: #607387;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .imaging-date-card strong {
        font-size: 16px;
        color: #0f2a43;
    }

    /* Comparison table */

    .imaging-table {
        font-size: 13px;
        vertical-align: middle;
        margin-bottom: 0;
    }

    .imaging-table thead th {
        background: #f3f7fa;
        color: #607387;
        font-weight: 650;
        white-space: nowrap;
        padding: 14px;
    }

    .imaging-table tbody td,
    .imaging-table tbody th {
        padding: 15px 14px;
        border-color: #e7edf3;
        vertical-align: middle;
    }

    .imaging-change {
        display: inline-block;
        padding: 6px 10px;
        background: #edf3f8;
        color: #315d7d;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .imaging-comparison-note {
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 9px;
        color: #607387;
        font-size: 12px;
        line-height: 1.8;
        margin-top: 20px;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .imaging-header h1 {
            font-size: 24px;
        }

        .imaging-banner,
        .imaging-card-header,
        .imaging-card-body,
        .imaging-footer {
            padding: 18px;
        }

        .imaging-visit {
            width: 100%;
        }

        .imaging-summary-value {
            font-size: 23px;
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

    $measurements = [

        'lsm_kpa' => [
            'label' => 'Liver Stiffness Measurement',
            'short' => 'LSM',
            'unit' => 'kPa',
            'icon' => 'activity',
            'color' => 'blue',
        ],

        'lisa_db_m' => [
            'label' => 'LiSA Measurement',
            'short' => 'LiSA',
            'unit' => 'dB/m',
            'icon' => 'soundwave',
            'color' => 'teal',
        ],

        'cap_db_m' => [
            'label' => 'CAP Measurement',
            'short' => 'CAP',
            'unit' => 'dB/m',
            'icon' => 'bar-chart',
            'color' => 'purple',
        ],

    ];

    $grades = [

        'fibrosis_stage' => [
            'label' => 'Reported Fibrosis Stage',
            'options' => ['F0', 'F1', 'F2', 'F3', 'F4'],
        ],

        'steatosis_grade' => [
            'label' => 'Reported Steatosis Grade',
            'options' => ['S0', 'S1', 'S2', 'S3'],
        ],

    ];

@endphp

<div class="imaging-page">

    {{-- Page heading --}}

    <header class="imaging-header">

        <div>

            <p class="imaging-eyebrow">
                CLINICAL WORKSPACE / IMAGING ASSESSMENT
            </p>

            <h1>Imaging / Elastography</h1>

            <p class="text-secondary mb-0">

                Record liver imaging findings and compare
                longitudinal measurements.

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Patient Profile

        </a>

    </header>

    {{-- Patient identity and visit --}}

    <section class="imaging-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="imaging-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="imaging-patient-code">

                        Study Code: {{ $patient->study_code }}

                    </div>

                    <div class="imaging-patient-code">

                        Patient ID: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="imaging-visit">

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

    {{-- Saved imaging measurement summaries --}}

    <div class="row g-3 mb-4">

        @foreach ($measurements as $field => $settings)

            <div class="col-md-4">

                <section class="imaging-summary">

                    <div class="imaging-summary-icon {{ $settings['color'] }}">

                        <i class="bi bi-{{ $settings['icon'] }}"></i>

                    </div>

                    <p class="imaging-summary-label">

                        {{ $settings['label'] }}
                        ({{ $settings['short'] }})

                    </p>

                    <p class="imaging-summary-value">

                        @if ($result?->{$field} !== null)

                            {{ number_format((float) $result->{$field}, 2) }}

                            <span class="imaging-summary-unit">

                                {{ $settings['unit'] }}

                            </span>

                        @else

                            <span class="fs-6">

                                Not recorded

                            </span>

                        @endif

                    </p>

                    <div class="small text-secondary mt-2">

                        {{ $result?->assessment_date?->format('d M Y')
                            ?? 'No assessment date recorded' }}

                    </div>

                </section>

            </div>

        @endforeach

    </div>

    {{-- Internal navigation --}}

    <nav class="imaging-navigation"
         aria-label="Imaging assessment sections">

        <div class="d-flex flex-wrap gap-2">

            <a href="#imaging-report">

                <i class="bi bi-clipboard2-data"></i>

                Elastography Report

            </a>

            <a href="#imaging-grades">

                <i class="bi bi-list-check"></i>

                Fibrosis &amp; Steatosis

            </a>

            <a href="#imaging-comparison">

                <i class="bi bi-graph-up"></i>

                Baseline Comparison

            </a>

        </div>

    </nav>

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

    {{-- Imaging instructions --}}

    <div class="imaging-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>Imaging Recording Instructions</strong>

            <p class="mb-0 mt-1">

                Enter the findings from the original imaging report.

                Record LiSA and CAP only in their corresponding
                fields. Leave unavailable measurements blank.

                Select fibrosis stages and steatosis grades
                as reported by the clinician or imaging report.

            </p>

        </div>

    </div>

    {{-- Elastography form --}}

    <section class="imaging-card"
             id="imaging-report">

        <header class="imaging-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="imaging-card-icon">

                    <i class="bi bi-clipboard2-pulse"></i>

                </div>

                <div>

                    <h2>Elastography Report</h2>

                    <p class="small text-secondary mb-0">

                        Record imaging measurements and reported stages.

                    </p>

                </div>

            </div>

        </header>

        <form
            method="POST"
            action="{{ route('patients.visits.elastography.update', [$patient, $studyVisit]) }}"
        >

            @csrf
            @method('PUT')

            <div class="imaging-card-body">

                {{-- Assessment date --}}

                <h3 class="imaging-section-title">

                    <i class="bi bi-calendar-event me-2"></i>

                    Assessment Information

                </h3>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="assessment_date"
                               class="form-label">

                            Imaging Assessment Date

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            id="assessment_date"
                            name="assessment_date"
                            type="date"
                            class="form-control @error('assessment_date') is-invalid @enderror"
                            value="{{ old('assessment_date', $result?->assessment_date?->format('Y-m-d')) }}"
                            max="{{ today()->toDateString() }}"
                            required
                        >

                        @error('assessment_date')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                {{-- Imaging measurements --}}

                <h3 class="imaging-section-title">

                    <i class="bi bi-activity me-2"></i>

                    Liver Imaging Measurements

                </h3>

                <div class="row g-3 mb-4">

                    @foreach ($measurements as $field => $settings)

                        <div class="col-md-6 col-xl-4">

                            <div class="imaging-measurement">

                                <div class="imaging-measurement-icon">

                                    <i class="bi bi-{{ $settings['icon'] }}"></i>

                                </div>

                                <label for="{{ $field }}"
                                       class="form-label">

                                    {{ $settings['label'] }}

                                </label>

                                <div class="input-group">

                                    <input
                                        id="{{ $field }}"
                                        name="{{ $field }}"
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        max="999999.99"
                                        class="form-control @error($field) is-invalid @enderror"
                                        value="{{ old($field, $result?->{$field}) }}"
                                        placeholder="Enter value"
                                        aria-describedby="{{ $field }}-unit"
                                    >

                                    <span
                                        class="input-group-text"
                                        id="{{ $field }}-unit"
                                    >

                                        {{ $settings['unit'] }}

                                    </span>

                                    @error($field)

                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                                <div class="form-text">

                                    Record the reported
                                    {{ $settings['short'] }} value.

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- Fibrosis and steatosis grades --}}

                <div id="imaging-grades"
                     style="scroll-margin-top: 100px;">

                    <h3 class="imaging-section-title">

                        <i class="bi bi-list-check me-2"></i>

                        Fibrosis &amp; Steatosis Classification

                    </h3>

                    <div class="row g-3 mb-4">

                        @foreach ($grades as $field => $settings)

                            @php

                                $saved = $result?->{$field};

                                $selected = old($field, $saved);

                            @endphp

                            <div class="col-md-6">

                                <div class="imaging-grade-card">

                                    <h3>

                                        {{ $settings['label'] }}

                                    </h3>

                                    <div class="imaging-grade-options"
                                         aria-hidden="true">

                                        @foreach ($settings['options'] as $option)

                                            <span>{{ $option }}</span>

                                        @endforeach

                                    </div>

                                    <label for="{{ $field }}"
                                           class="form-label">

                                        Select reported classification

                                    </label>

                                    <select
                                        id="{{ $field }}"
                                        name="{{ $field }}"
                                        class="form-select @error($field) is-invalid @enderror"
                                    >

                                        <option
                                            value=""
                                            @selected($selected === null || $selected === '')
                                        >

                                            Not recorded

                                        </option>

                                        {{-- Preserve previously recorded values --}}

                                        @if (
                                            $saved !== null &&
                                            $saved !== '' &&
                                            ! in_array(
                                                $saved,
                                                $settings['options'],
                                                true
                                            )
                                        )

                                            <option
                                                value="{{ $saved }}"
                                                @selected($selected === $saved)
                                            >

                                                {{ $saved }}
                                                — previously recorded

                                            </option>

                                        @endif

                                        @foreach ($settings['options'] as $option)

                                            <option
                                                value="{{ $option }}"
                                                @selected($selected === $option)
                                            >

                                                {{ $option }}

                                            </option>

                                        @endforeach

                                    </select>

                                    @error($field)

                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                    <div class="form-text">

                                        Select the classification documented
                                        in the imaging report.

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

                {{-- Imaging notes --}}

                <h3 class="imaging-section-title">

                    <i class="bi bi-journal-text me-2"></i>

                    Additional Report Notes

                </h3>

                <label for="notes"
                       class="form-label">

                    Report Notes

                </label>

                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    maxlength="10000"
                    class="form-control @error('notes') is-invalid @enderror"
                    placeholder="Enter relevant imaging report observations"
                >{{ old('notes', $result?->notes) }}</textarea>

                @error('notes')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            {{-- Form actions --}}

            <div class="imaging-footer">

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

                    <button type="submit"
                            class="btn imaging-save">

                        <i class="bi bi-check-circle me-1"></i>

                        Save Elastography Results

                    </button>

                </div>

            </div>

        </form>

    </section>

    {{-- Baseline and 12-month comparison --}}

    <section class="imaging-card"
             id="imaging-comparison">

        <header class="imaging-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="imaging-card-icon">

                    <i class="bi bi-graph-up"></i>

                </div>

                <div>

                    <h2>Baseline–12 Months Comparison</h2>

                    <p class="small text-secondary mb-0">

                        Review recorded changes between study assessments.

                    </p>

                </div>

            </div>

        </header>

        <div class="imaging-card-body">

            {{-- Comparison assessment dates --}}

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="imaging-date-card">

                        <small>

                            <i class="bi bi-calendar-event me-1"></i>

                            Baseline Assessment

                        </small>

                        <strong>

                            {{ $baseline?->assessment_date?->format('d M Y')
                                ?? 'Not recorded' }}

                        </strong>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="imaging-date-card">

                        <small>

                            <i class="bi bi-calendar2-check me-1"></i>

                            12-Month Assessment

                        </small>

                        <strong>

                            {{ $month12?->assessment_date?->format('d M Y')
                                ?? 'Not recorded' }}

                        </strong>

                    </div>

                </div>

            </div>

            {{-- Comparison table --}}

            <div class="table-responsive">

                <table class="table table-hover imaging-table">

                    <thead>

                        <tr>

                            <th scope="col">Measurement</th>

                            <th scope="col">Baseline</th>

                            <th scope="col">12 Months</th>

                            <th scope="col">Change</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($comparison as $row)

                            <tr>

                                <th scope="row">

                                    {{ $row['label'] }}

                                </th>

                                <td>

                                    {{ $row['baseline'] ?? 'Not recorded' }}

                                </td>

                                <td>

                                    {{ $row['month12'] ?? 'Not recorded' }}

                                </td>

                                <td>

                                    <span class="imaging-change">

                                        {{ $row['change'] }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center text-secondary py-4">

                                    No comparison data available.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Interpretation instructions --}}

            <div class="imaging-comparison-note">

                <strong>

                    <i class="bi bi-info-circle me-1"></i>

                    Comparison Notes

                </strong>

                <p class="mb-0 mt-2">

                    Numeric change = 12-month value minus baseline value.

                    Stage and grade changes describe their recorded order.

                    Clinical interpretation requires review.

                </p>

            </div>

        </div>

    </section>

    {{-- Confidentiality notice --}}

    <div class="small text-secondary text-center py-3">

        <i class="bi bi-shield-lock me-1"></i>

        Confidential imaging information — authorized access only.

    </div>

</div>

@endsection
