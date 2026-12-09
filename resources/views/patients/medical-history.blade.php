@extends('layouts.patients')

@section('title', __('clinical_history.Medical History'))

@push('styles')
    <style>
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
            background: rgba(255, 255, 255, .15);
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

        .medical-navigation {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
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

        .medical-card {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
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
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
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
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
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

        html[lang="bn"] .medical-eyebrow {
            letter-spacing: .3px;
        }

        html[lang="bn"] .medical-page .form-label,
        html[lang="bn"] .medical-navigation a {
            line-height: 1.8;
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

        /*
        |--------------------------------------------------------------------------
        | Translation helper
        |--------------------------------------------------------------------------
        */

        $t = static function (string $label): string {

            $key = 'clinical_history.' . $label;

            $translated = __($key);

            return $translated === $key
                ? $label
                : $translated;
        };

        /*
        |--------------------------------------------------------------------------
        | Medical History Sections
        |--------------------------------------------------------------------------
        */

        $sections = [

            /*
            |--------------------------------------------------------------------------
            | 1. MASH and Liver Biopsy
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | 2. Associated Conditions
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | 3. Family History
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | 4. Alcohol History
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | 5. Medication and Weight-loss History
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | 6. Additional History Notes
            |--------------------------------------------------------------------------
            */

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
        $canEditHistory = auth()->user()
                ?->can('edit-medical-history') ?? false;

    @endphp

    <div class="medical-page">

        {{-- Page Heading --}}

        <header class="medical-header">

            <div>

                <p class="medical-eyebrow">

                    {{ $t('CLINICAL WORKSPACE / PATIENT RECORD') }}

                </p>

                <h1>

                    {{ $t('Medical History') }}

                </h1>

                <p class="text-secondary mb-0">

                    {{ $t("Review and record the patient's medical background.") }}

                </p>

            </div>

            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                {{ $t('Back to Patient Profile') }}

            </a>

        </header>


        {{-- Patient Information Banner --}}

        <section class="medical-patient-banner">

            <div class="d-flex align-items-center gap-3">

                <div class="medical-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="medical-patient-code">

                        {{ $t('Study Code') }}:
                        {{ $patient->study_code }}

                    </div>

                    <div class="medical-patient-code mt-1">

                        {{ $t('Patient ID') }}:
                        #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

        </section>


        {{-- Medical Instructions --}}

        <div class="medical-notice">

            <i class="bi bi-info-circle"></i>

            <div>

                <strong>

                    {{ $t('Medical History Instructions') }}

                </strong>

                <div>

                    {{ $t('Select Unknown / Not recorded when information is unavailable. Choosing No clears its related detailed fields when saved.') }}

                </div>

            </div>

        </div>


        {{-- Validation Errors --}}

        @if ($errors->any())

            <div class="alert alert-danger mb-4" role="alert">

                <strong>

                    {{ $t('Please correct the following errors:') }}

                </strong>

                <ul class="mt-2 mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row g-4">

            {{-- Medical Navigation Sidebar --}}

            <div class="col-12 col-xl-3">

                <aside class="medical-sidebar">

                    <nav class="medical-navigation" aria-label="{{ $t('Medical history sections') }}">

                        <h2>

                            <i class="bi bi-list-ul me-1"></i>

                            {{ $t('Medical Sections') }}

                        </h2>

                        @foreach ($sections as $section)

                            <a href="#history-section-{{ $loop->index }}">

                                <i class="bi bi-{{ $section['icon'] }}"></i>

                                <span>

                                    {{ $t($section['title']) }}

                                </span>

                            </a>

                        @endforeach

                        @if ($canEditHistory)

                            <a href="#medical-save-section">

                                <i class="bi bi-check-circle"></i>

                                {{ $t('Save Medical History') }}

                            </a>

                        @endif

                    </nav>


                    {{-- Confidentiality Notice --}}

                    <div class="medical-privacy">

                        <strong>

                            <i class="bi bi-shield-lock me-1"></i>

                            {{ $t('Confidential Record') }}

                        </strong>

                        <p class="mt-2 mb-0">

                            {{ $t('Record verified medical information only. Do not assume missing clinical details.') }}

                        </p>

                    </div>

                </aside>

            </div>


            {{-- Main Medical History Form --}}

            <div class="col-12 col-xl-9">

                <form id="medical-history-form" method="POST"
                    action="{{ route('patients.medical-history.update', $patient) }}">

                    @csrf

                    @method('PUT')
                    @if (!$canEditHistory)

                                <div class="alert alert-info mb-4">

                                    <i class="bi bi-lock me-1"></i>

                                    {{ app()->getLocale() === 'bn'
                        ? 'আপনি শুধুমাত্র মেডিকেল ইতিহাস দেখতে পারবেন।'
                        : 'You have read-only access to this medical history.' }}

                                </div>

                    @endif

                    <fieldset @disabled(!$canEditHistory)>


                    @foreach ($sections as $section)

                        <section class="medical-card" id="history-section-{{ $loop->index }}"
                            aria-labelledby="history-title-{{ $loop->index }}">

                            {{-- Section Heading --}}

                            <header class="medical-card-header">

                                <span class="medical-card-icon">

                                    <i class="bi bi-{{ $section['icon'] }}"></i>

                                </span>

                                <div>

                                    <h2 id="history-title-{{ $loop->index }}">

                                        {{ $loop->iteration }}.

                                        {{ $t($section['title']) }}

                                    </h2>

                                    <p class="small text-secondary mb-0">

                                        {{ $t($section['description']) }}

                                    </p>

                                </div>

                            </header>


                            {{-- Section Fields --}}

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

                                        <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}"
                                            @if(isset($field['depends'])) data-depends-on="{{ $field['depends'] }}" @endif>

                                            <label for="{{ $name }}" class="form-label">

                                                {{ $t($field['label']) }}

                                            </label>


                                            {{-- Boolean Dropdown --}}

                                            @if ($type === 'boolean')

                                                <select id="{{ $name }}" name="{{ $name }}"
                                                    class="form-select medical-boolean @error($name) is-invalid @enderror">

                                                    <option value="" @selected($value === '')>

                                                        {{ $t('Unknown / Not recorded') }}

                                                    </option>

                                                    <option value="1" @selected($value === '1')>

                                                        {{ $t('Yes') }}

                                                    </option>

                                                    <option value="0" @selected($value === '0')>

                                                        {{ $t('No') }}

                                                    </option>

                                                </select>


                                                {{-- Date Input --}}

                                            @elseif ($type === 'date')

                                                <input id="{{ $name }}" name="{{ $name }}" type="date"
                                                    class="form-control @error($name) is-invalid @enderror"
                                                    max="{{ today()->toDateString() }}" value="{{ $value }}">


                                                {{-- Number Input --}}

                                            @elseif ($type === 'number')

                                                <input id="{{ $name }}" name="{{ $name }}" type="number"
                                                    class="form-control @error($name) is-invalid @enderror" min="0"
                                                    max="{{ $field['max'] }}" step="{{ $field['step'] }}" value="{{ $value }}"
                                                    placeholder="{{ $t('Enter recorded value') }}">


                                                {{-- Weight-loss Intervention --}}

                                            @elseif ($type === 'intervention')

                                                <select id="{{ $name }}" name="{{ $name }}"
                                                    class="form-select @error($name) is-invalid @enderror">

                                                    <option value="" @selected($value === '')>

                                                        {{ $t('Unknown / Not recorded') }}

                                                    </option>

                                                    @foreach (['Lifestyle', 'Medications', 'Surgery', 'None'] as $option)

                                                        <option value="{{ $option }}" @selected($value === $option)>

                                                            {{ $t($option) }}

                                                        </option>

                                                    @endforeach

                                                </select>


                                                {{-- Medical Notes --}}

                                            @else

                                                <textarea id="{{ $name }}" name="{{ $name }}"
                                                    class="form-control @error($name) is-invalid @enderror" rows="3" maxlength="10000"
                                                    placeholder="{{ $t('Enter relevant details if available') }}">{{ $value }}</textarea>

                                            @endif


                                            {{-- Field Validation Error --}}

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

                    </fieldset>


                    {{-- Save and Cancel Buttons --}}

                    <div class="medical-footer" id="medical-save-section">

                        <div class="small text-secondary">

                            <i class="bi bi-clock-history me-1"></i>

                            @if ($history?->updated_at)

                                                {{ $t('Last saved:') }}

                                                {{ $history->updated_at
                                ->copy()
                                ->locale(app()->getLocale())
                                ->translatedFormat('d M Y, h:i A') }}

                            @else

                                {{ $t('No medical history saved yet.') }}

                            @endif

                        </div>


                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                                <i class="bi bi-x-circle me-1"></i>

                                {{ $t('Cancel') }}

                            </a>

                           @if ($canEditHistory)

    <button
        type="submit"
        class="btn medical-save"
    >

        <i class="bi bi-check-circle me-1"></i>

        {{ $t('Save Medical History') }}

    </button>

@endif
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection


{{-- =========================================
MEDICAL HISTORY JAVASCRIPT
========================================= --}}

@push('scripts')

    <script>

        (() => {

            const form = document.getElementById(
                'medical-history-form'
            );

            if (!form) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Conditional Medical Fields
            |--------------------------------------------------------------------------
            */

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

                       input.disabled = answeredNo || @json(!$canEditHistory);

                    });

                });

            }


            /*
            |--------------------------------------------------------------------------
            | Boolean Dropdown Colors
            |--------------------------------------------------------------------------
            */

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

                        select.classList.add(
                            'answer-yes'
                        );

                    } else if (select.value === '0') {

                        select.classList.add(
                            'answer-no'
                        );

                    } else {

                        select.classList.add(
                            'answer-unknown'
                        );

                    }

                });

            }


            /*
            |--------------------------------------------------------------------------
            | Form Event Listener
            |--------------------------------------------------------------------------
            */

            form.addEventListener('change', () => {

                updateDependentFields();

                updateBooleanStyles();

            });


            /*
            |--------------------------------------------------------------------------
            | Initial Form State
            |--------------------------------------------------------------------------
            */

            updateDependentFields();

            updateBooleanStyles();

        })();

    </script>

@endpush