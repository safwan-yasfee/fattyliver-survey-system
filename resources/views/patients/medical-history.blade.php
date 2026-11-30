
@extends('layouts.patients')

@section('title', 'Medical History')

@push('styles')
<style>

    /* Medical History Page */

    .medical-page {
        color: #23384d;
        font-size: 14px;
    }

    .medical-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .medical-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .medical-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .medical-patient-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        border-radius: 14px;
        padding: 25px;
        color: white;
        margin-bottom: 24px;
    }

    .medical-avatar {
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        border-radius: 14px;
        background: rgba(255,255,255,.15);
        font-size: 26px;
        font-weight: 700;
    }

    .medical-patient-banner h2 {
        color: white;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .medical-patient-code {
        font-size: 12px;
        color: #c5dce9;
    }

    /* Information notice */

    .medical-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 18px;
        border: 1px solid #d6e5f1;
        border-left: 4px solid #176da3;
        background: #eef6fc;
        border-radius: 9px;
        margin-bottom: 24px;
        font-size: 13px;
        line-height: 1.7;
    }

    .medical-notice i {
        font-size: 22px;
        color: #176da3;
    }

    /* Section navigation */

    .medical-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .medical-navigation h2 {
        font-size: 15px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 18px;
    }

    .medical-navigation a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        margin-bottom: 6px;
        text-decoration: none;
        color: #526579;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;
    }

    .medical-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    .medical-navigation a i {
        color: #176da3;
        font-size: 17px;
    }

    /* Medical form cards */

    .medical-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        overflow: hidden;
        scroll-margin-top: 100px;
    }

    .medical-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 21px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .medical-card-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 21px;
    }

    .medical-card-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 4px;
    }

    .medical-card-body {
        padding: 25px;
    }

    /* Input fields */

    .medical-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .medical-page .form-control,
    .medical-page .form-select {
        min-height: 45px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        color: #23384d;
        font-size: 13px;
        padding: 10px 13px;
    }

    .medical-page .form-control:focus,
    .medical-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .medical-page .form-select {
        padding-right: 35px;
    }

    .medical-page textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .medical-page .is-invalid {
        border-color: #c54848;
    }

    .medical-page .invalid-feedback {
        font-size: 12px;
    }

    .medical-page [hidden] {
        display: none !important;
    }

    /* Yes, No and Unknown indicators */

    .medical-page .medical-boolean.answer-yes {
        background-color: #edf7f0;
        border-color: #a8ceb7;
        color: #246d46;
    }

    .medical-page .medical-boolean.answer-no {
        background-color: #eef4fa;
        border-color: #bfd2e3;
        color: #315d7d;
    }

    .medical-page .medical-boolean.answer-unknown {
        background-color: #f8fafc;
        color: #607387;
    }

    /* Save footer */

    .medical-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
    }

    .medical-page .btn {
        border-radius: 8px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .medical-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: white;
    }

    .medical-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: white;
    }

    .medical-privacy {
        background: #edf7f3;
        color: #246d46;
        border: 1px solid #d4e9de;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
        font-size: 12px;
        line-height: 1.7;
    }

    @media (min-width: 1200px) {
        .medical-sidebar {
            position: sticky;
            top: 90px;
        }
    }

    @media (max-width: 767px) {

        .medical-header h1 {
            font-size: 24px;
        }

        .medical-card-body,
        .medical-card-header,
        .medical-patient-banner {
            padding: 18px;
        }

        .medical-footer {
            padding: 16px;
        }

    }

</style>
@endpush

@section('content')

@php

    $sections = [

        [
            'title' => 'MASH and Liver Biopsy',
            'icon' => 'clipboard2-pulse',
            'description' => 'Diagnosis information and previous liver biopsy.',
            'fields' => [

                [
                    'name' => 'mash_diagnosis_date',
                    'label' => 'MASH Diagnosis Date',
                    'type' => 'date',
                ],

                [
                    'name' => 'previous_nash_diagnosis',
                    'label' => 'Previous Diagnosis of NASH',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'mash_duration_months',
                    'label' => 'Reported MASH Duration — Months',
                    'type' => 'number',
                    'step' => '1',
                    'max' => '65535',
                ],

                [
                    'name' => 'previous_liver_biopsy',
                    'label' => 'Previous Liver Biopsy',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'liver_biopsy_date',
                    'label' => 'Liver Biopsy Date',
                    'type' => 'date',
                    'depends' => 'previous_liver_biopsy',
                ],

            ],
        ],

        [
            'title' => 'Associated Conditions',
            'icon' => 'heart-pulse',
            'description' => 'Existing diseases and associated medical conditions.',
            'fields' => [

                [
                    'name' => 'has_hypertension',
                    'label' => 'Hypertension',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'has_dyslipidemia',
                    'label' => 'Dyslipidemia',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'has_type_2_diabetes',
                    'label' => 'Type 2 Diabetes Mellitus',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'diabetes_duration_months',
                    'label' => 'Reported Diabetes Duration — Months',
                    'type' => 'number',
                    'step' => '1',
                    'max' => '65535',
                    'depends' => 'has_type_2_diabetes',
                ],

                [
                    'name' => 'has_cardiovascular_disease',
                    'label' => 'Cardiovascular Disease',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'has_chronic_kidney_disease',
                    'label' => 'Chronic Kidney Disease',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'has_thyroid_disorder',
                    'label' => 'Thyroid Disorder',
                    'type' => 'boolean',
                ],

            ],
        ],

        [
            'title' => 'Family History',
            'icon' => 'people',
            'description' => 'Relevant family history of liver disease.',
            'fields' => [

                [
                    'name' => 'has_family_history_liver_disease',
                    'label' => 'Family History of Liver Disease',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'family_liver_disease_details',
                    'label' => 'Family Liver Disease Details',
                    'type' => 'textarea',
                    'depends' => 'has_family_history_liver_disease',
                ],

            ],
        ],

        [
            'title' => 'Alcohol History',
            'icon' => 'clipboard-data',
            'description' => 'Reported alcohol consumption and duration.',
            'fields' => [

                [
                    'name' => 'alcohol_intake',
                    'label' => 'Alcohol Intake',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'alcohol_grams_per_day',
                    'label' => 'Alcohol Amount — Grams per Day',
                    'type' => 'number',
                    'step' => '0.01',
                    'max' => '999999.99',
                    'depends' => 'alcohol_intake',
                ],

                [
                    'name' => 'alcohol_duration_years',
                    'label' => 'Alcohol Duration — Years',
                    'type' => 'number',
                    'step' => '0.01',
                    'max' => '999.99',
                    'depends' => 'alcohol_intake',
                ],

            ],
        ],

        [
            'title' => 'Medication and Weight-loss History',
            'icon' => 'capsule',
            'description' => 'Previous medication use and weight-loss interventions.',
            'fields' => [

                [
                    'name' => 'uses_hepatotoxic_drugs',
                    'label' => 'Hepatotoxic Drug Use',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'hepatotoxic_drug_details',
                    'label' => 'Specify Hepatotoxic Drugs',
                    'type' => 'textarea',
                    'depends' => 'uses_hepatotoxic_drugs',
                ],

                [
                    'name' => 'uses_steatosis_affecting_drugs',
                    'label' => 'Use of Drugs Affecting Hepatic Steatosis',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'steatosis_drug_details',
                    'label' => 'Specify Drugs Affecting Hepatic Steatosis',
                    'type' => 'textarea',
                    'depends' => 'uses_steatosis_affecting_drugs',
                ],

                [
                    'name' => 'weight_loss_intervention',
                    'label' => 'Weight-loss Intervention',
                    'type' => 'intervention',
                ],

            ],
        ],

        [
            'title' => 'Additional History Notes',
            'icon' => 'journal-medical',
            'description' => 'Additional medical observations and historical notes.',
            'fields' => [

                [
                    'name' => 'diseases',
                    'label' => 'Disease History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'alcohol_history',
                    'label' => 'Alcohol History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'drug_history',
                    'label' => 'Medication History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'biopsy_history',
                    'label' => 'Biopsy History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'notes',
                    'label' => 'Other Notes',
                    'type' => 'textarea',
                ],

            ],
        ],

    ];

@endphp

<div class="medical-page">

    {{-- Page heading --}}

    <header class="medical-header">

        <div>

            <p class="medical-eyebrow">
                CLINICAL WORKSPACE / PATIENT RECORD
            </p>

            <h1>Medical History</h1>

            <p class="text-secondary mb-0">
                Review and record the patient's medical background.
            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Patient Profile

        </a>

    </header>

    {{-- Patient information banner --}}

    <section class="medical-patient-banner">

        <div class="d-flex align-items-center gap-3">

            <div class="medical-avatar">

                {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

            </div>

            <div>

                <h2>{{ $patient->full_name }}</h2>

                <div class="medical-patient-code">

                    Study Code: {{ $patient->study_code }}

                </div>

                <div class="medical-patient-code mt-1">

                    Patient ID: #{{ $patient->patient_id }}

                </div>

            </div>

        </div>

    </section>

    {{-- Important information --}}

    <div class="medical-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>Medical History Instructions</strong>

            <div>

                Select <strong>Unknown / Not recorded</strong>
                when information is unavailable.

                Choosing <strong>No</strong> clears its related
                detailed fields when saved.

            </div>

        </div>

    </div>

    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <strong>Please correct the following errors:</strong>

            <ul class="mt-2 mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4">

        {{-- Section navigation sidebar --}}

        <div class="col-12 col-xl-3">

            <aside class="medical-sidebar">

                <nav class="medical-navigation"
                     aria-label="Medical history sections">

                    <h2>

                        <i class="bi bi-list-ul me-1"></i>
                        Medical Sections

                    </h2>

                    @foreach ($sections as $section)

                        <a href="#history-section-{{ $loop->index }}">

                            <i class="bi bi-{{ $section['icon'] }}"></i>

                            <span>{{ $section['title'] }}</span>

                        </a>

                    @endforeach

                    <a href="#medical-save-section">

                        <i class="bi bi-check-circle"></i>

                        Save Medical History

                    </a>

                </nav>

                <div class="medical-privacy">

                    <strong>

                        <i class="bi bi-shield-lock me-1"></i>
                        Confidential Record

                    </strong>

                    <p class="mt-2 mb-0">

                        Record verified medical information only.
                        Do not assume missing clinical details.

                    </p>

                </div>

            </aside>

        </div>

        {{-- Main medical history form --}}

        <div class="col-12 col-xl-9">

            <form
                id="medical-history-form"
                method="POST"
                action="{{ route('patients.medical-history.update', $patient) }}"
            >

                @csrf
                @method('PUT')

                @foreach ($sections as $section)

                    <section
                        class="medical-card"
                        id="history-section-{{ $loop->index }}"
                        aria-labelledby="history-title-{{ $loop->index }}"
                    >

                        {{-- Section heading --}}

                        <header class="medical-card-header">

                            <span class="medical-card-icon">

                                <i class="bi bi-{{ $section['icon'] }}"></i>

                            </span>

                            <div>

                                <h2 id="history-title-{{ $loop->index }}">

                                    {{ $loop->iteration }}.
                                    {{ $section['title'] }}

                                </h2>

                                <p class="small text-secondary mb-0">

                                    {{ $section['description'] }}

                                </p>

                            </div>

                        </header>

                        {{-- Section form fields --}}

                        <div class="medical-card-body">

                            <div class="row g-4">

                                @foreach ($section['fields'] as $field)

                                    @php

                                        $name = $field['name'];
                                        $type = $field['type'];

                                        $savedValue = $history?->{$name};

                                        if ($type === 'date' && $savedValue) {
                                            $savedValue = $savedValue->format('Y-m-d');
                                        }

                                        $value = old($name, $savedValue);

                                        if (is_bool($value)) {
                                            $value = $value ? '1' : '0';
                                        }

                                        if (!is_scalar($value)) {
                                            $value = '';
                                        }

                                        $value = (string) $value;

                                    @endphp

                                    <div
                                        class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}"
                                        @if(isset($field['depends']))
                                            data-depends-on="{{ $field['depends'] }}"
                                        @endif
                                    >

                                        <label for="{{ $name }}"
                                               class="form-label">

                                            {{ $field['label'] }}

                                        </label>

                                        {{-- Boolean dropdown --}}

                                        @if ($type === 'boolean')

                                            <select
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                class="form-select medical-boolean @error($name) is-invalid @enderror"
                                            >

                                                <option value=""
                                                    @selected($value === '')>

                                                    Unknown / Not recorded

                                                </option>

                                                <option value="1"
                                                    @selected($value === '1')>

                                                    Yes

                                                </option>

                                                <option value="0"
                                                    @selected($value === '0')>

                                                    No

                                                </option>

                                            </select>

                                        {{-- Date input --}}

                                        @elseif ($type === 'date')

                                            <input
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                type="date"
                                                class="form-control @error($name) is-invalid @enderror"
                                                max="{{ today()->toDateString() }}"
                                                value="{{ $value }}"
                                            >

                                        {{-- Numeric input --}}

                                        @elseif ($type === 'number')

                                            <input
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                type="number"
                                                class="form-control @error($name) is-invalid @enderror"
                                                min="0"
                                                max="{{ $field['max'] }}"
                                                step="{{ $field['step'] }}"
                                                value="{{ $value }}"
                                                placeholder="Enter recorded value"
                                            >

                                        {{-- Intervention dropdown --}}

                                        @elseif ($type === 'intervention')

                                            <select
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                class="form-select @error($name) is-invalid @enderror"
                                            >

                                                <option value=""
                                                    @selected($value === '')>

                                                    Unknown / Not recorded

                                                </option>

                                                @foreach (['Lifestyle', 'Medications', 'Surgery', 'None'] as $option)

                                                    <option
                                                        value="{{ $option }}"
                                                        @selected($value === $option)
                                                    >

                                                        {{ $option }}

                                                    </option>

                                                @endforeach

                                            </select>

                                        {{-- Medical notes --}}

                                        @else

                                            <textarea
                                                id="{{ $name }}"
                                                name="{{ $name }}"
                                                class="form-control @error($name) is-invalid @enderror"
                                                rows="3"
                                                maxlength="10000"
                                                placeholder="Enter relevant details if available"
                                            >{{ $value }}</textarea>

                                        @endif

                                        {{-- Field validation --}}

                                        @error($name)

                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>

                                        @enderror

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </section>

                @endforeach

                {{-- Form action buttons --}}

                <div class="medical-footer"
                     id="medical-save-section">

                    <div class="small text-secondary">

                        <i class="bi bi-clock-history me-1"></i>

                        @if ($history?->updated_at)

                            Last saved:

                            {{ $history->updated_at->format('d M Y, h:i A') }}

                        @else

                            No medical history saved yet.

                        @endif

                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('patients.show', $patient) }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-x-circle me-1"></i>

                            Cancel

                        </a>

                        <button type="submit"
                                class="btn medical-save">

                            <i class="bi bi-check-circle me-1"></i>

                            Save Medical History

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

    (() => {

        const form = document.getElementById(
            'medical-history-form'
        );

        if (!form) {
            return;
        }

        // Preserve existing conditional field behavior.

        function updateDependentFields() {

            form.querySelectorAll(
                '[data-depends-on]'
            ).forEach(container => {

                const parent = document.getElementById(
                    container.dataset.dependsOn
                );

                const answeredNo = parent &&
                    parent.value === '0';

                container.hidden = answeredNo;

                container.querySelectorAll(
                    'input, select, textarea'
                ).forEach(input => {

                    input.disabled = answeredNo;

                });

            });

        }

        // Apply visual status to dropdowns.

        function updateBooleanStyles() {

            form.querySelectorAll(
                '.medical-boolean'
            ).forEach(select => {

                select.classList.remove(
                    'answer-yes',
                    'answer-no',
                    'answer-unknown'
                );

                if (select.value === '1') {

                    select.classList.add('answer-yes');

                } else if (select.value === '0') {

                    select.classList.add('answer-no');

                } else {

                    select.classList.add('answer-unknown');

                }

            });

        }

        form.addEventListener('change', () => {

            updateDependentFields();
            updateBooleanStyles();

        });

        updateDependentFields();
        updateBooleanStyles();

    })();

</script>

@endpush
