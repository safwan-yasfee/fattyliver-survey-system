
@extends('layouts.patients')

@section('title', 'Diet & Exercise Counselling')

@push('styles')
<style>

    /* ========================================
       DIET & EXERCISE COUNSELLING PAGE
    ======================================== */

    .counselling-page {
        color: #23384d;
        font-size: 14px;
    }

    .counselling-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .counselling-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .counselling-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .counselling-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        padding: 26px;
        border-radius: 14px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .counselling-avatar {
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

    .counselling-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .counselling-patient-code {
        color: #c5dce9;
        font-size: 12px;
        line-height: 1.8;
    }

    .counselling-visit {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;
        padding: 12px 18px;
    }

    .counselling-visit small {
        display: block;
        color: #c5dce9;
        font-size: 11px;
        margin-bottom: 5px;
    }

    /* Summary cards */

    .counselling-summary {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .counselling-summary-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 10px;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .counselling-summary-icon.green {
        background: #e7f4ed;
        color: #246d46;
    }

    .counselling-summary-icon.purple {
        background: #f0ebfa;
        color: #7154a5;
    }

    .counselling-summary-label {
        color: #607387;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .counselling-summary-value {
        color: #0f2a43;
        font-size: 17px;
        font-weight: 700;
        overflow-wrap: anywhere;
        margin-bottom: 0;
    }

    /* Main content cards */

    .counselling-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        overflow: hidden;
        scroll-margin-top: 100px;
    }

    .counselling-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .counselling-card-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 11px;
        font-size: 22px;
    }

    .counselling-card-icon.green {
        background: #e7f4ed;
        color: #246d46;
    }

    .counselling-card-icon.teal {
        background: #e3f4f1;
        color: #168477;
    }

    .counselling-card-icon.purple {
        background: #f0ebfa;
        color: #7154a5;
    }

    .counselling-card-icon.amber {
        background: #fff3da;
        color: #83570a;
    }

    .counselling-card-header h2 {
        color: #0f2a43;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .counselling-card-body {
        padding: 25px;
    }

    /* Instructions */

    .counselling-notice {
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

    .counselling-notice i {
        color: #176da3;
        font-size: 22px;
    }

    /* Section navigation */

    .counselling-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .counselling-navigation h2 {
        color: #0f2a43;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .counselling-navigation a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        color: #526579;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        border-radius: 8px;
        margin-bottom: 5px;
    }

    .counselling-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    .counselling-navigation a i {
        color: #176da3;
        font-size: 17px;
    }

    /* Form fields */

    .counselling-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .counselling-page .form-control,
    .counselling-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        color: #23384d;
        font-size: 13px;
    }

    .counselling-page .form-select {
        padding-right: 35px;
    }

    .counselling-page .form-control:focus,
    .counselling-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .counselling-page .is-invalid {
        border-color: #c54848;
    }

    .counselling-page textarea.form-control {
        min-height: 150px;
        resize: vertical;
        line-height: 1.8;
    }

    .counselling-page .form-text {
        color: #607387;
        font-size: 11px;
        line-height: 1.8;
        margin-top: 8px;
    }

    .counselling-page .invalid-feedback {
        font-size: 12px;
    }

    /* Diet template selector */

    .counselling-template {
        background: #f0f8f4;
        border: 1px solid #d4e9de;
        border-radius: 11px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .counselling-template h3 {
        color: #246d46;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .counselling-template-description {
        color: #526579;
        font-size: 12px;
        line-height: 1.8;
    }

    .counselling-template-status {
        color: #246d46;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 12px;
    }

    .counselling-text-count {
        color: #607387;
        font-size: 11px;
        text-align: right;
        margin-top: 6px;
    }

    /* Action buttons */

    .counselling-page .btn {
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .counselling-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .counselling-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .counselling-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
        scroll-margin-top: 100px;
    }

    /* Sidebar information */

    .counselling-guide {
        background: #edf7f3;
        color: #246d46;
        border: 1px solid #d4e9de;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        font-size: 12px;
        line-height: 1.8;
    }

    .counselling-guide h2 {
        color: #246d46;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .counselling-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
    }

    .counselling-guide-item:last-child {
        margin-bottom: 0;
    }

    .counselling-warning {
        background: #fff8e9;
        border: 1px solid #efdfb8;
        border-radius: 11px;
        padding: 20px;
        color: #77551b;
        font-size: 12px;
        line-height: 1.8;
        margin-top: 20px;
    }

    .counselling-warning h2 {
        color: #77551b;
        font-size: 14px;
        font-weight: 700;
    }

    /* Responsive design */

    @media (min-width: 1200px) {

        .counselling-sidebar {
            position: sticky;
            top: 90px;
        }

    }

    @media (max-width: 767px) {

        .counselling-header h1 {
            font-size: 24px;
        }

        .counselling-banner,
        .counselling-card-header,
        .counselling-card-body,
        .counselling-footer,
        .counselling-template {
            padding: 18px;
        }

        .counselling-visit {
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

    $fields = [

        'diet_advice' => [

            'label' => 'Dietary Advice Provided',

            'heading' => 'Dietary Counselling',

            'help' => 'Record the dietary advice given during this visit.',

            'icon' => 'basket2',

            'color' => 'green',

            'placeholder' => 'Enter the dietary advice provided by the clinician.',

        ],

        'exercise_advice' => [

            'label' => 'Exercise Advice Provided',

            'heading' => 'Exercise Counselling',

            'help' => 'Record the activity advice given during this visit.',

            'icon' => 'bicycle',

            'color' => 'teal',

            'placeholder' => 'Enter the exercise advice discussed with the patient.',

        ],

        'goals' => [

            'label' => 'Agreed Goals',

            'heading' => 'Patient Goals',

            'help' => 'Record the goals discussed with the patient.',

            'icon' => 'bullseye',

            'color' => 'purple',

            'placeholder' => 'Enter the goals agreed with the patient.',

        ],

        'notes' => [

            'label' => 'Additional Notes',

            'heading' => 'Additional Counselling Notes',

            'help' => 'Record relevant concerns, barriers or other details.',

            'icon' => 'journal-text',

            'color' => 'amber',

            'placeholder' => 'Enter relevant observations and counselling notes.',

        ],

    ];

    $savedDietCategory = $plan?->diet_category;

    $savedDietLabel = $savedDietCategory !== null
        && $savedDietCategory !== ''
        ? ($dietTemplates[$savedDietCategory]['label']
            ?? $savedDietCategory)
        : ($plan ? 'Custom advice / No template' : 'Not recorded');

@endphp

<div class="counselling-page">

    {{-- Page heading --}}

    <header class="counselling-header">

        <div>

            <p class="counselling-eyebrow">

                CLINICAL WORKSPACE / LIFESTYLE COUNSELLING

            </p>

            <h1>Diet &amp; Exercise Counselling</h1>

            <p class="text-secondary mb-0">

                Record dietary advice, physical activity guidance
                and agreed patient goals.

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            Back to Patient Profile

        </a>

    </header>

    {{-- Patient identity banner --}}

    <section class="counselling-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="counselling-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="counselling-patient-code">

                        Study Code: {{ $patient->study_code }}

                    </div>

                    <div class="counselling-patient-code">

                        Patient ID: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="counselling-visit">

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

    {{-- Saved counselling summary --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <section class="counselling-summary">

                <div class="counselling-summary-icon">

                    <i class="bi bi-calendar2-check"></i>

                </div>

                <p class="counselling-summary-label">

                    Saved Counselling Date

                </p>

                <p class="counselling-summary-value">

                    {{ $plan?->counselling_date?->format('d M Y')
                        ?? 'Not recorded' }}

                </p>

            </section>

        </div>

        <div class="col-md-4">

            <section class="counselling-summary">

                <div class="counselling-summary-icon green">

                    <i class="bi bi-basket2"></i>

                </div>

                <p class="counselling-summary-label">

                    Saved Diet Category

                </p>

                <p class="counselling-summary-value">

                    {{ $savedDietLabel }}

                </p>

            </section>

        </div>

        <div class="col-md-4">

            <section class="counselling-summary">

                <div class="counselling-summary-icon purple">

                    <i class="bi bi-person-check"></i>

                </div>

                <p class="counselling-summary-label">

                    Originally Recorded By

                </p>

                <p class="counselling-summary-value">

                    {{ $plan
                        ? ($plan->recordedBy?->name ?? 'Unavailable')
                        : 'Not recorded' }}

                </p>

            </section>

        </div>

    </div>

    {{-- Instructions --}}

    <div class="counselling-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>Counselling Recording Instructions</strong>

            <p class="mb-0 mt-1">

                Record the advice provided by staff and the goals
                discussed with the patient.

                Review and personalize any selected diet template
                before saving the counselling record.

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

    <div class="row g-4">

        {{-- Counselling navigation --}}

        <div class="col-12 col-xl-3">

            <aside class="counselling-sidebar">

                <nav class="counselling-navigation"
                     aria-label="Counselling sections">

                    <h2>

                        <i class="bi bi-list-ul me-1"></i>

                        Counselling Sections

                    </h2>

                    <a href="#counselling-information">

                        <i class="bi bi-calendar-event"></i>

                        Counselling Information

                    </a>

                    @foreach ($fields as $field => $settings)

                        <a href="#counselling-{{ $field }}">

                            <i class="bi bi-{{ $settings['icon'] }}"></i>

                            {{ $settings['heading'] }}

                        </a>

                    @endforeach

                    <a href="#counselling-save">

                        <i class="bi bi-check-circle"></i>

                        Save Counselling

                    </a>

                </nav>

                <div class="counselling-guide">

                    <h2>

                        <i class="bi bi-clipboard2-check me-1"></i>

                        Counselling Guide

                    </h2>

                    <div class="counselling-guide-item">

                        <i class="bi bi-check-circle"></i>

                        <span>

                            Select the counselling date.

                        </span>

                    </div>

                    <div class="counselling-guide-item">

                        <i class="bi bi-check-circle"></i>

                        <span>

                            Review the doctor-selected diet category.

                        </span>

                    </div>

                    <div class="counselling-guide-item">

                        <i class="bi bi-check-circle"></i>

                        <span>

                            Record the advice provided to the patient.

                        </span>

                    </div>

                    <div class="counselling-guide-item">

                        <i class="bi bi-check-circle"></i>

                        <span>

                            Document agreed goals and relevant concerns.

                        </span>

                    </div>

                </div>

                <div class="counselling-warning">

                    <h2>

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        Clinical Review

                    </h2>

                    <p class="mb-0">

                        Diet templates are recording aids.

                        Review their suitability for the patient
                        before saving or providing advice.

                    </p>

                </div>

            </aside>

        </div>

        {{-- Main counselling form --}}

        <div class="col-12 col-xl-9">

            <form
                id="counselling-form"
                method="POST"
                action="{{ route('patients.visits.counselling.update', [$patient, $studyVisit]) }}"
            >

                @csrf
                @method('PUT')

                {{-- Counselling information --}}

                <section class="counselling-card"
                         id="counselling-information">

                    <header class="counselling-card-header">

                        <div class="counselling-card-icon">

                            <i class="bi bi-calendar2-check"></i>

                        </div>

                        <div>

                            <h2>1. Counselling Information</h2>

                            <p class="small text-secondary mb-0">

                                Record the assessment date
                                and selected diet template.

                            </p>

                        </div>

                    </header>

                    <div class="counselling-card-body">

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <label for="counselling_date"
                                       class="form-label">

                                    Counselling Date

                                    <span class="text-danger">*</span>

                                </label>

                                <input
                                    id="counselling_date"
                                    name="counselling_date"
                                    type="date"
                                    max="{{ now()->toDateString() }}"
                                    class="form-control @error('counselling_date') is-invalid @enderror"
                                    value="{{ old(
                                        'counselling_date',
                                        $plan?->counselling_date?->format('Y-m-d')
                                    ) }}"
                                    required
                                >

                                @error('counselling_date')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>

                        </div>

                        {{-- Doctor-selected diet template --}}

                        <div class="counselling-template mb-0">

                            <h3>

                                <i class="bi bi-basket2 me-2"></i>

                                Doctor-selected Diet Template

                            </h3>

                            <p class="counselling-template-description">

                                Select an available meal plan
                                or enter custom dietary advice.

                            </p>

                            <label for="diet_category"
                                   class="form-label">

                                Diet Category

                            </label>

                            <select
                                id="diet_category"
                                name="diet_category"
                                class="form-select @error('diet_category') is-invalid @enderror"
                                aria-describedby="diet-category-help"
                            >

                                <option value="">

                                    No template selected / Custom advice

                                </option>

                                @foreach ($dietTemplates as $code => $template)

                                    <option
                                        value="{{ $code }}"
                                        @selected(
                                            (string) old(
                                                'diet_category',
                                                $plan?->diet_category
                                            ) === (string) $code
                                        )
                                    >

                                        {{ $template['label'] }}

                                    </option>

                                @endforeach

                            </select>

                            @error('diet_category')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div
                                id="diet-category-help"
                                class="form-text"
                            >

                                Selecting a category loads its meal plan
                                into Dietary Advice.

                                Existing advice requires confirmation
                                before replacement.

                                Review and edit the advice before saving.

                            </div>

                            <button
                                id="load-diet-template"
                                type="button"
                                class="btn btn-outline-success mt-3"
                            >

                                <i class="bi bi-download me-1"></i>

                                Load Selected Template

                            </button>

                            <p
                                id="diet-template-status"
                                class="counselling-template-status mb-0"
                                role="status"
                                aria-live="polite"
                            ></p>

                        </div>

                    </div>

                </section>

                {{-- Counselling sections --}}

                @foreach ($fields as $field => $settings)

                    <section
                        class="counselling-card"
                        id="counselling-{{ $field }}"
                    >

                        <header class="counselling-card-header">

                            <div class="counselling-card-icon {{ $settings['color'] }}">

                                <i class="bi bi-{{ $settings['icon'] }}"></i>

                            </div>

                            <div>

                                <h2>

                                    {{ $loop->iteration + 1 }}.

                                    {{ $settings['heading'] }}

                                </h2>

                                <p class="small text-secondary mb-0">

                                    {{ $settings['help'] }}

                                </p>

                            </div>

                        </header>

                        <div class="counselling-card-body">

                            <label for="{{ $field }}"
                                   class="form-label">

                                {{ $settings['label'] }}

                            </label>

                            <textarea
                                id="{{ $field }}"
                                name="{{ $field }}"
                                rows="{{ $field === 'diet_advice' ? 8 : 4 }}"
                                maxlength="10000"
                                class="form-control counselling-textarea @error($field) is-invalid @enderror"
                                placeholder="{{ $settings['placeholder'] }}"
                                aria-describedby="{{ $field }}_help"
                            >{{ old($field, $plan?->{$field}) }}</textarea>

                            @error($field)

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="d-flex justify-content-between
                                        align-items-start gap-3">

                                <div
                                    id="{{ $field }}_help"
                                    class="form-text"
                                >

                                    {{ $settings['help'] }}

                                </div>

                                <div
                                    class="counselling-text-count"
                                    id="{{ $field }}_count"
                                >

                                    0 / 10000

                                </div>

                            </div>

                        </div>

                    </section>

                @endforeach

                {{-- Save and cancel buttons --}}

                <div class="counselling-footer"
                     id="counselling-save">

                    <div class="small text-secondary">

                        <i class="bi bi-clock-history me-1"></i>

                        @if ($plan?->updated_at)

                            Last saved:

                            {{ $plan->updated_at->format('d M Y, H:i A') }}

                        @else

                            No counselling record saved yet.

                        @endif

                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('patients.show', $patient) }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-x-circle me-1"></i>

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="btn counselling-save"
                        >

                            <i class="bi bi-check-circle me-1"></i>

                            Save Counselling

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Confidentiality notice --}}

    <div class="small text-secondary text-center py-4">

        <i class="bi bi-shield-lock me-1"></i>

        Confidential counselling information — authorized access only.

    </div>

</div>

@endsection

@push('scripts')

<script>

    (() => {

        const templates = {{ Illuminate\Support\Js::from($dietTemplates) }};

        const category = document.getElementById('diet_category');

        const advice = document.getElementById('diet_advice');

        const loadButton = document.getElementById('load-diet-template');

        const status = document.getElementById('diet-template-status');

        /* Character counters */

        document.querySelectorAll('.counselling-textarea')
            .forEach(textarea => {

                const counter = document.getElementById(
                    textarea.id + '_count'
                );

                if (!counter) {
                    return;
                }

                const updateCounter = () => {

                    counter.textContent =
                        textarea.value.length + ' / 10000';

                };

                textarea.addEventListener(
                    'input',
                    updateCounter
                );

                updateCounter();

            });

        /* Preserve existing diet template functionality */

        if (!category || !advice || !loadButton || !status) {
            return;
        }

        let previousCategory = category.value;

        const loadTemplate = () => {

            const template = templates[category.value];

            if (!template) {

                previousCategory = category.value;

                status.textContent =
                    'Custom advice selected. Existing advice has been retained.';

                return;

            }

            const suggestedAdvice = template.diet_advice;

            if (advice.value === suggestedAdvice) {

                previousCategory = category.value;

                status.textContent =
                    'The selected template is already loaded.';

                return;

            }

            if (
                advice.value.trim() !== '' &&
                !window.confirm(
                    'Replace the current dietary advice with this template? ' +
                    'Your changes will be saved only when you click Save Counselling.'
                )
            ) {

                category.value = previousCategory;

                status.textContent =
                    'Replacement cancelled. Your current advice has been retained.';

                return;

            }

            advice.value = suggestedAdvice;

            advice.dispatchEvent(
                new Event('input', { bubbles: true })
            );

            previousCategory = category.value;

            status.textContent =
                'Diet plan loaded. Review the advice before saving.';

        };

        category.addEventListener(
            'change',
            loadTemplate
        );

        loadButton.addEventListener(
            'click',
            loadTemplate
        );

        // Do not replace saved advice when the page initially opens.

    })();

</script>

@endpush
