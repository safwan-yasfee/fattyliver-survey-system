@extends('layouts.patients')

@section('title', __('clinical_history.Lifestyle & Diet'))

@push('styles')
    <style>
        /* Lifestyle & Diet Page */

        .lifestyle-page {
            color: #23384d;
            font-size: 14px;
        }

        .lifestyle-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .lifestyle-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px;
        }

        .lifestyle-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #176da3;
            margin-bottom: 8px;
        }

        /* Patient Banner */

        .lifestyle-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #ffffff;
            margin-bottom: 24px;
        }

        .lifestyle-avatar {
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

        .lifestyle-banner h2 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .lifestyle-patient-code {
            font-size: 12px;
            color: #c5dce9;
        }

        /* Information Notice */

        .lifestyle-notice {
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

        .lifestyle-notice i {
            color: #176da3;
            font-size: 22px;
        }

        /* Navigation */

        .lifestyle-nav {
            padding: 20px;
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
        }

        .lifestyle-nav h2 {
            font-size: 15px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 18px;
        }

        .lifestyle-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            color: #526579;
        }

        .lifestyle-nav a:hover {
            background: #eaf3fb;
            color: #176da3;
        }

        .lifestyle-nav a i {
            font-size: 17px;
            color: #176da3;
        }

        /* Main Cards */

        .lifestyle-card {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
            margin-bottom: 24px;
            overflow: hidden;
            scroll-margin-top: 100px;
        }

        .lifestyle-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid #e0e9ef;
        }

        .lifestyle-card-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 11px;
            background: #eaf3fb;
            color: #176da3;
            font-size: 22px;
        }

        .lifestyle-card-icon.green {
            background: #e7f4ed;
            color: #246d46;
        }

        .lifestyle-card-icon.amber {
            background: #fff3da;
            color: #83570a;
        }

        .lifestyle-card-icon.purple {
            background: #f0ebfa;
            color: #7154a5;
        }

        .lifestyle-card-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 5px;
        }

        .lifestyle-card-body {
            padding: 25px;
        }

        /* Form Fields */

        .lifestyle-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .lifestyle-page .form-control,
        .lifestyle-page .form-select {
            min-height: 45px;
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 13px;
            color: #23384d;
        }

        .lifestyle-page .form-select {
            padding-right: 35px;
        }

        .lifestyle-page .form-control:focus,
        .lifestyle-page .form-select:focus {
            border-color: #176da3;
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
        }

        .lifestyle-page textarea.form-control {
            min-height: 95px;
            resize: vertical;
        }

        .lifestyle-page .form-text {
            color: #607387;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 7px;
        }

        .lifestyle-page .is-invalid {
            border-color: #c54848;
        }

        .lifestyle-page .invalid-feedback {
            font-size: 12px;
        }

        .lifestyle-page [hidden] {
            display: none !important;
        }

        /* Save Section */

        .lifestyle-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
            scroll-margin-top: 100px;
        }

        .lifestyle-page .btn {
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .lifestyle-save {
            background: #24774b;
            color: white;
            border: 1px solid #24774b;
        }

        .lifestyle-save:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: white;
        }

        /* Sidebar Information */

        .lifestyle-guide {
            padding: 20px;
            background: #edf7f3;
            border: 1px solid #d4e9de;
            border-radius: 12px;
            margin-top: 20px;
            color: #246d46;
            font-size: 12px;
            line-height: 1.8;
        }

        .lifestyle-guide h2 {
            font-size: 14px;
            color: #246d46;
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* Bangla Typography */

        html[lang="bn"] .lifestyle-eyebrow {
            letter-spacing: .3px;
        }

        html[lang="bn"] .lifestyle-page .form-label,
        html[lang="bn"] .lifestyle-nav a,
        html[lang="bn"] .lifestyle-card-header h2 {
            line-height: 1.8;
        }

        html[lang="bn"] .lifestyle-page .form-text {
            line-height: 1.8;
        }

        /* Responsive Design */

        @media (min-width: 1200px) {

            .lifestyle-sidebar {
                position: sticky;
                top: 90px;
            }

        }

        @media (max-width: 767px) {

            .lifestyle-header h1 {
                font-size: 24px;
            }

            .lifestyle-card-header,
            .lifestyle-card-body,
            .lifestyle-banner,
            .lifestyle-footer {
                padding: 18px;
            }

        }
    </style>
@endpush


@section('content')

    @php

        /*
        |--------------------------------------------------------------------------
        | Translation Helper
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
        | Lifestyle Assessment Sections
        |--------------------------------------------------------------------------
        */

        $sections = [

            /*
            |--------------------------------------------------------------------------
            | 1. Physical Activity
            |--------------------------------------------------------------------------
            */

            'Physical Activity' => [

                [
                    'name' => 'activity_level',
                    'label' => 'Activity Level',
                    'type' => 'select',

                    'options' => [
                        'Sedentary',
                        'Mild',
                        'Moderate',
                        'Vigorous',
                    ],
                ],

                [
                    'name' => 'activity_type',
                    'label' => 'Type of Activity',
                    'type' => 'text',
                    'help' => 'For example: walking, cycling or swimming.',
                ],

                [
                    'name' => 'activity_days_per_week',
                    'label' => 'Activity Days per Week',
                    'type' => 'number',
                    'max' => 7,
                ],

            ],


            /*
            |--------------------------------------------------------------------------
            | 2. Dietary Habits
            |--------------------------------------------------------------------------
            */

            'Dietary Habits' => [

                [
                    'name' => 'dietary_pattern',
                    'label' => 'Dietary Pattern',
                    'type' => 'select',

                    'options' => [
                        'High-fat',
                        'High-carbohydrate',
                        'Balanced',
                        'Other',
                    ],
                ],

                [
                    'name' => 'dietary_pattern_details',
                    'label' => 'Dietary Pattern Details',
                    'type' => 'textarea',
                    'help' => 'Required when Other is selected.',
                ],

                [
                    'name' => 'sugary_beverages_per_week',
                    'label' => 'Sugary Beverage Servings per Week',
                    'type' => 'number',
                    'max' => 65535,
                ],

                [
                    'name' => 'fast_food_times_per_week',
                    'label' => 'Fast-food Occasions per Week',
                    'type' => 'number',
                    'max' => 65535,
                ],

            ],


            /*
            |--------------------------------------------------------------------------
            | 3. Smoking and Tobacco
            |--------------------------------------------------------------------------
            */

            'Smoking & Tobacco' => [

                [
                    'name' => 'smoking_status',
                    'label' => 'Smoking Status',
                    'type' => 'select',

                    'options' => [
                        'Never',
                        'Former',
                        'Current',
                    ],
                ],

                [
                    'name' => 'uses_smokeless_tobacco',
                    'label' => 'Uses Smokeless / Chewing Tobacco?',
                    'type' => 'boolean',
                ],

                [
                    'name' => 'tobacco_details',
                    'label' => 'Tobacco Details',
                    'type' => 'textarea',
                    'depends' => 'uses_smokeless_tobacco',
                    'help' => 'Record the type and frequency, if known.',
                ],

            ],


            /*
            |--------------------------------------------------------------------------
            | 4. Additional History Notes
            |--------------------------------------------------------------------------
            */

            'Additional History Notes' => [

                [
                    'name' => 'physical_activity',
                    'label' => 'Physical Activity Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'dietary_habits',
                    'label' => 'Dietary History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'smoking_history',
                    'label' => 'Smoking History Notes',
                    'type' => 'textarea',
                ],

                [
                    'name' => 'notes',
                    'label' => 'Other Notes',
                    'type' => 'textarea',
                ],

            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | Section Design Configuration
        |--------------------------------------------------------------------------
        */

        $sectionDesign = [

            'Physical Activity' => [

                'icon' => 'bicycle',

                'color' => 'blue',

                'description' =>
                    'Record activity level, exercise type and weekly frequency.',

            ],

            'Dietary Habits' => [

                'icon' => 'basket2',

                'color' => 'green',

                'description' =>
                    'Record dietary patterns and food consumption habits.',

            ],

            'Smoking & Tobacco' => [

                'icon' => 'clipboard2-pulse',

                'color' => 'amber',

                'description' =>
                    'Record smoking status and tobacco consumption.',

            ],

            'Additional History Notes' => [

                'icon' => 'journal-text',

                'color' => 'purple',

                'description' =>
                    'Record additional observations and lifestyle information.',

            ],

        ];
        $canEditLifestyle = auth()->user()
                ?->can('edit-lifestyle-profile') ?? false;

    @endphp


    <div class="lifestyle-page">

        {{-- =====================================
        PAGE HEADING
        ====================================== --}}

        <header class="lifestyle-header">

            <div>

                <p class="lifestyle-eyebrow">

                    {{ $t('CLINICAL WORKSPACE / LIFESTYLE ASSESSMENT') }}

                </p>

                <h1>

                    {{ $t('Lifestyle & Diet') }}

                </h1>

                <p class="text-secondary mb-0">

                    {{ $t("Review and record the patient's lifestyle and dietary habits.") }}

                </p>

            </div>


            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>

                {{ $t('Back to Patient Profile') }}

            </a>

        </header>


        {{-- =====================================
        PATIENT IDENTITY BANNER
        ====================================== --}}

        <section class="lifestyle-banner">

            <div class="d-flex align-items-center gap-3">

                <div class="lifestyle-avatar">

                    {{ mb_strtoupper(
        mb_substr($patient->full_name, 0, 1)
    ) }}

                </div>

                <div>

                    <h2>

                        {{ $patient->full_name }}

                    </h2>

                    <div class="lifestyle-patient-code">

                        {{ $t('Study Code') }}:

                        {{ $patient->study_code }}

                    </div>

                    <div class="lifestyle-patient-code mt-1">

                        {{ $t('Patient ID') }}:

                        #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================
        DATA ENTRY INSTRUCTIONS
        ====================================== --}}

        <div class="lifestyle-notice">

            <i class="bi bi-info-circle" aria-hidden="true"></i>

            <div>

                <strong>

                    {{ $t('Lifestyle Assessment Instructions') }}

                </strong>

                <p class="mb-0 mt-1">

                    {{ $t('Leave unavailable information blank or select Unknown. Enter 0 only when none is reported. Selecting No for smokeless tobacco clears its details when saved.') }}

                </p>

            </div>

        </div>


        {{-- =====================================
        VALIDATION ERRORS
        ====================================== --}}

        @if ($errors->any())

            <div class="alert alert-danger mb-4" role="alert">

                <strong>

                    {{ $t('Please correct the following errors:') }}

                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>

                            {{ $error }}

                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row g-4">


            {{-- =================================
            SECTION NAVIGATION
            ================================== --}}

            <div class="col-12 col-xl-3">

                <aside class="lifestyle-sidebar">

                    <nav class="lifestyle-nav" aria-label="{{ $t('Lifestyle assessment sections') }}">

                        <h2>

                            <i class="bi bi-list-ul me-1" aria-hidden="true"></i>

                            {{ $t('Lifestyle Sections') }}

                        </h2>


                        @foreach ($sections as $heading => $fields)

                            <a href="#lifestyle-section-{{ $loop->index }}">

                                <i class="bi bi-{{ $sectionDesign[$heading]['icon'] }}" aria-hidden="true"></i>

                                <span>

                                    {{ $t($heading) }}

                                </span>

                            </a>

                        @endforeach


                        @if ($canEditLifestyle)

                            <a href="#lifestyle-save-section">

                                <i class="bi bi-check-circle" aria-hidden="true"></i>

                                {{ $t('Save Assessment') }}

                            </a>

                        @endif

                    </nav>


                    {{-- Recording Guide --}}

                    <div class="lifestyle-guide">

                        <h2>

                            <i class="bi bi-clipboard2-check me-1" aria-hidden="true"></i>

                            {{ $t('Recording Guide') }}

                        </h2>

                        <p>

                            {{ $t('Record information as reported by the patient.') }}

                        </p>

                        <p>

                            {{ $t('Distinguish unavailable information from a confirmed zero or negative response.') }}

                        </p>

                        <p class="mb-0">

                            {{ $t('Review all recorded information before saving.') }}

                        </p>

                    </div>

                </aside>

            </div>


            {{-- =================================
            MAIN LIFESTYLE ASSESSMENT FORM
            ================================== --}}

            <div class="col-12 col-xl-9">

                <form id="lifestyle-form" method="POST" action="{{ route('patients.lifestyle.update', $patient) }}">

                    @csrf

                    @method('PUT')
                    @if (!$canEditLifestyle)

                        <div class="alert alert-info mb-4">

                            <i class="bi bi-lock me-1"></i>

                            You have read-only access to this lifestyle assessment.

                        </div>

                    @endif

                    <fieldset @disabled(!$canEditLifestyle)>


                    @foreach ($sections as $heading => $fields)

                                    <section class="lifestyle-card" id="lifestyle-section-{{ $loop->index }}"
                                        aria-labelledby="lifestyle-title-{{ $loop->index }}">


                                        {{-- Section Heading --}}

                                        <header class="lifestyle-card-header">

                                            <span class="lifestyle-card-icon {{ $sectionDesign[$heading]['color'] }}">

                                                <i class="bi bi-{{ $sectionDesign[$heading]['icon'] }}" aria-hidden="true"></i>

                                            </span>

                                            <div>

                                                <h2 id="lifestyle-title-{{ $loop->index }}">

                                                    {{ $loop->iteration }}.

                                                    {{ $t($heading) }}

                                                </h2>

                                                <p class="small text-secondary mb-0">

                                                    {{ $t(
                            $sectionDesign[$heading]['description']
                        ) }}

                                                </p>

                                            </div>

                                        </header>


                                        {{-- Section Form Fields --}}

                                        <div class="lifestyle-card-body">

                                            <div class="row g-4">

                                                @foreach ($fields as $field)

                                                                    @php

                                                                        $name = $field['name'];

                                                                        $type = $field['type'];

                                                                        $value = old(
                                                                            $name,
                                                                            $lifestyle?->{$name}
                                                                        );

                                                                        if (is_bool($value)) {

                                                                            $value = $value ? '1' : '0';

                                                                        }

                                                                        $value = is_scalar($value)

                                                                            ? (string) $value

                                                                            : '';

                                                                    @endphp


                                                                    <div class="{{ $type === 'textarea'
                                                    ? 'col-12'
                                                    : 'col-md-6' }}" @if (isset($field['depends']))
                                                    data-depends-on="{{ $field['depends'] }}" @endif>


                                                                        {{-- Field Label --}}

                                                                        <label for="{{ $name }}" class="form-label">

                                                                            {{ $t($field['label']) }}

                                                                        </label>


                                                                        {{-- =================================
                                                                        SELECT DROPDOWN
                                                                        ================================== --}}

                                                                        @if ($type === 'select')

                                                                            <select id="{{ $name }}" name="{{ $name }}"
                                                                                class="form-select @error($name) is-invalid @enderror" @if (isset($field['help']))
                                                                                aria-describedby="{{ $name }}-help" @endif>

                                                                                <option value="" @selected($value === '')>

                                                                                    {{ $t('Unknown / Not recorded') }}

                                                                                </option>


                                                                                @foreach ($field['options'] as $option)

                                                                                    <option value="{{ $option }}" @selected($value === $option)>

                                                                                        {{ $t($option) }}

                                                                                    </option>

                                                                                @endforeach

                                                                            </select>


                                                                            {{-- =================================
                                                                            YES / NO DROPDOWN
                                                                            ================================== --}}

                                                                        @elseif ($type === 'boolean')

                                                                            <select id="{{ $name }}" name="{{ $name }}"
                                                                                class="form-select @error($name) is-invalid @enderror">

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


                                                                            {{-- =================================
                                                                            TEXTAREA INPUT
                                                                            ================================== --}}

                                                                        @elseif ($type === 'textarea')

                                                                            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" maxlength="10000"
                                                                                class="form-control @error($name) is-invalid @enderror"
                                                                                placeholder="{{ $t('Enter details if available') }}" @if (isset($field['help']))
                                                                                aria-describedby="{{ $name }}-help" @endif>{{ $value }}</textarea>


                                                                            {{-- =================================
                                                                            NUMBER INPUT
                                                                            ================================== --}}

                                                                        @elseif ($type === 'number')

                                                                            <input id="{{ $name }}" name="{{ $name }}" type="number" min="0"
                                                                                max="{{ $field['max'] }}" step="1"
                                                                                class="form-control @error($name) is-invalid @enderror" value="{{ $value }}"
                                                                                placeholder="{{ $t('Enter recorded value') }}">


                                                                            {{-- =================================
                                                                            TEXT INPUT
                                                                            ================================== --}}

                                                                        @else

                                                                            <input id="{{ $name }}" name="{{ $name }}" type="text" maxlength="255"
                                                                                class="form-control @error($name) is-invalid @enderror" value="{{ $value }}"
                                                                                placeholder="{{ $t('Enter activity details') }}" @if (isset($field['help']))
                                                                                aria-describedby="{{ $name }}-help" @endif>

                                                                        @endif


                                                                        {{-- =================================
                                                                        VALIDATION MESSAGE
                                                                        ================================== --}}

                                                                        @error($name)

                                                                            <div class="invalid-feedback">

                                                                                {{ $message }}

                                                                            </div>

                                                                        @enderror


                                                                        {{-- =================================
                                                                        ADDITIONAL HELP
                                                                        ================================== --}}

                                                                        @if (isset($field['help']))

                                                                            <div id="{{ $name }}-help" class="form-text">

                                                                                {{ $t($field['help']) }}

                                                                            </div>

                                                                        @endif

                                                                    </div>

                                                @endforeach

                                            </div>

                                        </div>

                                    </section>

                    @endforeach
                    </fieldset>


                    {{-- =================================
                    SAVE AND CANCEL BUTTONS
                    ================================== --}}

                    <div class="lifestyle-footer" id="lifestyle-save-section">


                        {{-- Last Saved Information --}}

                        <div class="small text-secondary">

                            <i class="bi bi-clock-history me-1" aria-hidden="true"></i>


                            @if ($lifestyle?->updated_at)

                                                {{ $t('Last saved:') }}

                                                {{ $lifestyle->updated_at
                                ->copy()
                                ->locale(app()->getLocale())
                                ->translatedFormat('d M Y H:i') }}

                            @else

                                {{ $t('No lifestyle assessment saved yet.') }}

                            @endif

                        </div>


                        {{-- Action Buttons --}}

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                                <i class="bi bi-x-circle me-1" aria-hidden="true"></i>

                                {{ $t('Cancel') }}

                            </a>


                           @if ($canEditLifestyle)

    <button
        type="submit"
        class="btn lifestyle-save"
    >

        <i class="bi bi-check-circle me-1"
           aria-hidden="true"></i>

        {{ $t('Save Lifestyle & Diet') }}

    </button>

@endif

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- =====================================
        CONFIDENTIALITY NOTICE
        ====================================== --}}

        <div class="small text-secondary text-center py-4">

            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>

            {{ $t('Confidential patient information — authorized access only.') }}

        </div>

    </div>

@endsection


{{-- =========================================
LIFESTYLE ASSESSMENT JAVASCRIPT
========================================= --}}

@push('scripts')

    <script>

        (() => {

            const form = document.getElementById(
                'lifestyle-form'
            );

            if (!form) {

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | Synchronize Conditional Fields
            |--------------------------------------------------------------------------
            */

            const syncFields = () => {


                /*
                |--------------------------------------------------------------------------
                | Tobacco-dependent Fields
                |--------------------------------------------------------------------------
                */

                form.querySelectorAll('[data-depends-on]')

                    .forEach(container => {

                        const parent = document.getElementById(
                            container.dataset.dependsOn
                        );

                        const hidden = parent?.value === '0';

                        container.hidden = hidden;

                        container.querySelectorAll(
                            'input, select, textarea'
                        ).forEach(input => {

                           input.disabled = hidden || @json(!$canEditLifestyle);

                        });

                    });


                /*
                |--------------------------------------------------------------------------
                | Dietary Pattern Validation
                |--------------------------------------------------------------------------
                */

                const pattern = document.getElementById(
                    'dietary_pattern'
                );

                const details = document.getElementById(
                    'dietary_pattern_details'
                );

                if (pattern && details) {

                    details.required = pattern.value === 'Other';

                }

            };


            /*
            |--------------------------------------------------------------------------
            | Form Change Listener
            |--------------------------------------------------------------------------
            */

            form.addEventListener('change', syncFields);


            /*
            |--------------------------------------------------------------------------
            | Initial Form State
            |--------------------------------------------------------------------------
            */

            syncFields();

        })();

    </script>

@endpush