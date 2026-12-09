@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'শারীরিক পরিমাপ ও গুরুত্বপূর্ণ শারীরিক সূচক'
: 'Anthropometric & Vitals')

@push('styles')
    <style>
        .vitals-page {
            color: #23384d;
            font-size: 14px;
        }

        /* Page heading */

        .vitals-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .vitals-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px;
        }

        .vitals-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #176da3;
            margin-bottom: 8px;
        }

        /* Patient identity banner */

        .vitals-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #ffffff;
            margin-bottom: 24px;
        }

        .vitals-avatar {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            background: rgba(255, 255, 255, .15);
            font-size: 28px;
            font-weight: 700;
        }

        .vitals-banner h2 {
            font-size: 23px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .vitals-patient-code {
            color: #c5dce9;
            font-size: 12px;
            line-height: 1.8;
        }

        .vitals-timepoint {
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #ffffff;
            border-radius: 8px;
            padding: 12px 18px;
        }

        .vitals-timepoint small {
            display: block;
            color: #c5dce9;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .vitals-timepoint strong {
            font-size: 16px;
        }

        /* Common content cards */

        .vitals-card,
        .vitals-page .card {
            background: #ffffff;
            border: 1px solid #e0e9ef !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
            margin-bottom: 24px;
        }

        .vitals-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid #e0e9ef;
        }

        .vitals-card-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 11px;
            font-size: 23px;
        }

        .vitals-card-icon.green {
            background: #e7f4ed;
            color: #246d46;
        }

        .vitals-card-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 5px;
        }

        .vitals-card-body {
            padding: 25px;
        }

        /* Section navigation */

        .vitals-navigation {
            background: #ffffff;
            padding: 18px;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .vitals-navigation a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: #f3f7fa;
            border-radius: 7px;
            color: #315d7d;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .vitals-navigation a:hover {
            background: #eaf3fb;
            color: #176da3;
        }

        .vitals-anchor {
            scroll-margin-top: 100px;
        }

        /* Input fields */

        .vitals-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 9px;
        }

        .vitals-page .form-control,
        .vitals-page .form-select {
            min-height: 46px;
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 13px;
            color: #23384d;
        }

        .vitals-page .form-control:focus,
        .vitals-page .form-select:focus {
            border-color: #176da3;
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
        }

        .vitals-page .form-control.is-invalid {
            border-color: #c54848;
        }

        .vitals-page .input-group-text {
            background: #f3f7fa;
            border-color: #d4dfe8;
            color: #607387;
            font-size: 12px;
            font-weight: 600;
            min-width: 55px;
            justify-content: center;
        }

        .vitals-measurement {
            padding: 18px;
            border: 1px solid #e0e9ef;
            border-radius: 10px;
            background: #f8fafc;
            height: 100%;
        }

        .vitals-measurement-icon {
            color: #176da3;
            font-size: 21px;
            margin-bottom: 12px;
        }

        .vitals-section-title {
            color: #176da3;
            font-size: 16px;
            font-weight: 700;
            padding-bottom: 14px;
            border-bottom: 1px solid #e0e9ef;
            margin-bottom: 20px;
        }

        /* Existing clinical calculations */

        .vitals-calculations .border.rounded-3 {
            background: #f8fafc;
            border-color: #dce6ef !important;
            border-radius: 12px !important;
            padding: 20px !important;
        }

        .vitals-calculations .fs-4 {
            color: #176da3;
            font-size: 25px !important;
        }

        .vitals-calculations .table {
            font-size: 13px;
        }

        .vitals-calculations .table thead th {
            background: #f3f7fa;
            color: #607387;
            font-weight: 600;
            white-space: nowrap;
        }

        .vitals-page .form-text {
            font-size: 11px;
            color: #607387;
        }

        /* Data recording notice */

        .vitals-notice {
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

        .vitals-notice i {
            color: #176da3;
            font-size: 22px;
        }

        /* Visit completion status */

        .vitals-completed {
            padding: 20px;
            background: #edf7f0;
            border: 1px solid #d4e9db;
            border-radius: 10px;
            color: #246d46;
        }

        .vitals-completed i {
            font-size: 25px;
        }

        .vitals-pending {
            background: #fff8e9;
            border: 1px solid #efdfb8;
            border-radius: 10px;
            padding: 20px;
            color: #77551b;
            margin-bottom: 20px;
        }

        .vitals-pending li {
            margin-bottom: 6px;
        }

        .vitals-ready {
            background: #edf7f0;
            border: 1px solid #d4e9db;
            border-radius: 10px;
            padding: 18px;
            color: #246d46;
            margin-bottom: 20px;
        }

        /* Buttons */

        .vitals-page .btn {
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .vitals-save {
            background: #24774b;
            border: 1px solid #24774b;
            color: #ffffff;
        }

        .vitals-save:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: #ffffff;
        }

        .vitals-footer {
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

        /* Bangla typography */

        html[lang="bn"] .vitals-eyebrow {
            letter-spacing: .3px;
        }

        html[lang="bn"] .vitals-page .form-label,
        html[lang="bn"] .vitals-navigation a,
        html[lang="bn"] .vitals-card-header h2 {
            line-height: 1.8;
        }

        /* Responsive design */

        @media (max-width: 767px) {

            .vitals-header h1 {
                font-size: 24px;
            }

            .vitals-card-header,
            .vitals-card-body,
            .vitals-banner,
            .vitals-footer {
                padding: 18px;
            }

            .vitals-timepoint {
                width: 100%;
            }

        }
    </style>
@endpush


@section('content')

    @php

        /*
        |--------------------------------------------------------------------------
        | Bangla Translation Dictionary
        |--------------------------------------------------------------------------
        */

        $isBangla = app()->getLocale() === 'bn';

        $bnLabels = [

            'Anthropometric & Vitals' =>
                'শারীরিক পরিমাপ ও গুরুত্বপূর্ণ শারীরিক সূচক',

            'CLINICAL WORKSPACE / VISIT ASSESSMENT' =>
                'ক্লিনিক্যাল কার্যক্ষেত্র / ভিজিট মূল্যায়ন',

            'Record body measurements and clinical vital signs.' =>
                'শরীরের পরিমাপ ও গুরুত্বপূর্ণ শারীরিক সূচক নথিভুক্ত করুন।',

            'Back to Patient Profile' =>
                'রোগীর প্রোফাইলে ফিরে যান',

            'Study Code' =>
                'গবেষণা কোড',

            'Patient ID' =>
                'রোগীর আইডি',

            'Study Visit' =>
                'গবেষণা ভিজিট',

            'Visit assessment sections' =>
                'ভিজিট মূল্যায়নের বিভাগসমূহ',

            'Visit Assessment' =>
                'ভিজিট মূল্যায়ন',

            'Calculated Results' =>
                'গণনাকৃত ফলাফল',

            'Record Vitals' =>
                'শারীরিক সূচক নথিভুক্ত করুন',

            'Visit Status' =>
                'ভিজিটের অবস্থা',

            'Please correct the following errors:' =>
                'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',

            'Measurement Recording Instructions' =>
                'পরিমাপ নথিভুক্ত করার নির্দেশনা',

            "Enter the patient's recorded measurements using the displayed units. Leave unavailable measurements blank. Calculated results are updated after saving." =>
                'প্রদর্শিত একক অনুযায়ী রোগীর নথিভুক্ত পরিমাপ লিখুন। অনুপলব্ধ পরিমাপ খালি রাখুন। সংরক্ষণের পর গণনাকৃত ফলাফল হালনাগাদ হবে।',

            'Record Patient Measurements' =>
                'রোগীর শারীরিক পরিমাপ নথিভুক্ত করুন',

            'Anthropometric measurements and vital signs for the selected study visit.' =>
                'নির্বাচিত গবেষণা ভিজিটের শারীরিক পরিমাপ ও গুরুত্বপূর্ণ শারীরিক সূচক।',

            'Anthropometric Measurements' =>
                'শারীরিক পরিমাপ',

            'Body Weight' =>
                'শরীরের ওজন',

            'Height' =>
                'উচ্চতা',

            'Waist Circumference' =>
                'কোমরের পরিধি',

            'Vital Signs' =>
                'গুরুত্বপূর্ণ শারীরিক সূচক',

            'Systolic Blood Pressure' =>
                'সিস্টোলিক রক্তচাপ',

            'Diastolic Blood Pressure' =>
                'ডায়াস্টোলিক রক্তচাপ',

            'Heart Rate' =>
                'হৃদস্পন্দনের হার',

            'Enter value' =>
                'পরিমাপের মান লিখুন',

            'Save measurements to update calculated results.' =>
                'গণনাকৃত ফলাফল হালনাগাদ করতে পরিমাপ সংরক্ষণ করুন।',

            'Cancel' =>
                'বাতিল করুন',

            'Save Vitals' =>
                'শারীরিক সূচক সংরক্ষণ করুন',

            'Visit Status & Completion' =>
                'ভিজিটের অবস্থা ও সম্পন্নকরণ',

            'Review the required documentation before completing the visit.' =>
                'ভিজিট সম্পন্ন করার আগে প্রয়োজনীয় নথিপত্র পর্যালোচনা করুন।',

            'Visit Completed' =>
                'ভিজিট সম্পন্ন হয়েছে',

            'Completed on' =>
                'সম্পন্ন হওয়ার তারিখ',

            'Documentation Required' =>
                'প্রয়োজনীয় তথ্য নথিভুক্ত করা বাকি',

            'Complete the following before closing this visit:' =>
                'এই ভিজিট সম্পন্ন করার আগে নিচের বিষয়গুলো পূরণ করুন:',

            'Ready for Review' =>
                'পর্যালোচনার জন্য প্রস্তুত',

            'The required documentation is saved. Review the visit before marking it complete.' =>
                'প্রয়োজনীয় তথ্য সংরক্ষিত হয়েছে। সম্পন্ন হিসেবে চিহ্নিত করার আগে ভিজিটটি পর্যালোচনা করুন।',

            'Open Safety Assessment' =>
                'নিরাপত্তা মূল্যায়ন খুলুন',

            'Mark this study visit as complete?' =>
                'এই গবেষণা ভিজিটটি সম্পন্ন হিসেবে চিহ্নিত করবেন?',

            'Mark Visit Complete' =>
                'ভিজিট সম্পন্ন হিসেবে চিহ্নিত করুন',

            'Confidential clinical information — authorized access only.' =>
                'গোপনীয় ক্লিনিক্যাল তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',

        ];


        /*
        |--------------------------------------------------------------------------
        | Translation Helper
        |--------------------------------------------------------------------------
        */

        $trVitals = static function (string $label) use ($isBangla, $bnLabels): string {

            return $isBangla
                ? ($bnLabels[$label] ?? $label)
                : $label;

        };


        /*
        |--------------------------------------------------------------------------
        | Study Time Points
        |--------------------------------------------------------------------------
        */

        $timePoints = [

            'baseline' => __('ui.baseline'),

            'month_3' => __('ui.month_3'),

            'month_6' => __('ui.month_6'),

            'month_12' => __('ui.month_12'),

        ];


        /*
        |--------------------------------------------------------------------------
        | Anthropometric and Vital Measurement Fields
        |--------------------------------------------------------------------------
        */

        $measurementGroups = [

            'Anthropometric Measurements' => [

                'weight_kg' => [

                    'label' => 'Body Weight',

                    'step' => '0.01',

                    'unit' => 'kg',

                    'icon' => 'speedometer2',

                ],

                'height_cm' => [

                    'label' => 'Height',

                    'step' => '0.01',

                    'unit' => 'cm',

                    'icon' => 'rulers',

                ],

                'waist_cm' => [

                    'label' => 'Waist Circumference',

                    'step' => '0.01',

                    'unit' => 'cm',

                    'icon' => 'rulers',

                ],

            ],


            'Vital Signs' => [

                'systolic_bp' => [

                    'label' => 'Systolic Blood Pressure',

                    'step' => '1',

                    'unit' => 'mmHg',

                    'icon' => 'heart-pulse',

                ],

                'diastolic_bp' => [

                    'label' => 'Diastolic Blood Pressure',

                    'step' => '1',

                    'unit' => 'mmHg',

                    'icon' => 'activity',

                ],

                'heart_rate' => [

                    'label' => 'Heart Rate',

                    'step' => '1',

                    'unit' => 'bpm',

                    'icon' => 'heart',

                ],

            ],

        ];
        $viewer = auth()->user();

        $isVisitCompleted = $studyVisit->visited_at !== null;

        $canEditVitals = !$isVisitCompleted &&
            ($viewer?->can('record-visit-data') ?? false);

        $canCompleteVisit = !$isVisitCompleted &&
            ($viewer?->can('complete-visits') ?? false);

    @endphp


    <div class="vitals-page">

        {{-- =====================================
        PAGE HEADING
        ====================================== --}}

        <header class="vitals-header">

            <div>

                <p class="vitals-eyebrow">

                    {{ $trVitals('CLINICAL WORKSPACE / VISIT ASSESSMENT') }}

                </p>

                <h1>

                    {{ $trVitals('Anthropometric & Vitals') }}

                </h1>

                <p class="text-secondary mb-0">

                    {{ $trVitals('Record body measurements and clinical vital signs.') }}

                </p>

            </div>

            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>

                {{ $trVitals('Back to Patient Profile') }}

            </a>

        </header>


        {{-- =====================================
        PATIENT IDENTITY AND VISIT BANNER
        ====================================== --}}

        <section class="vitals-banner">

            <div class="d-flex justify-content-between
                                align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="vitals-avatar">

                        {{ mb_strtoupper(
        mb_substr($patient->full_name, 0, 1)
    ) }}

                    </div>

                    <div>

                        <h2>

                            {{ $patient->full_name }}

                        </h2>

                        <div class="vitals-patient-code">

                            {{ $trVitals('Study Code') }}:

                            {{ $patient->study_code }}

                        </div>

                        <div class="vitals-patient-code">

                            {{ $trVitals('Patient ID') }}:

                            #{{ $patient->patient_id }}

                        </div>

                    </div>

                </div>


                {{-- Selected Study Visit --}}

                <div class="vitals-timepoint">

                    <small>

                        <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>

                        {{ $trVitals('Study Visit') }}

                    </small>

                    <strong>

                        {{ $timePoints[$studyVisit->time_point]
        ?? $studyVisit->time_point }}

                    </strong>

                </div>

            </div>

        </section>


        {{-- =====================================
        INTERNAL NAVIGATION
        ====================================== --}}

        <nav class="vitals-navigation" aria-label="{{ $trVitals('Visit assessment sections') }}">

            <div class="d-flex flex-wrap gap-2">

                <a href="#visit-assessment">

                    <i class="bi bi-clipboard2-check" aria-hidden="true"></i>

                    {{ $trVitals('Visit Assessment') }}

                </a>

                <a href="#calculated-results">

                    <i class="bi bi-calculator" aria-hidden="true"></i>

                    {{ $trVitals('Calculated Results') }}

                </a>

                <a href="#record-vitals">

                    <i class="bi bi-heart-pulse" aria-hidden="true"></i>

                    {{ $trVitals('Record Vitals') }}

                </a>

                <a href="#visit-status">

                    <i class="bi bi-calendar2-check" aria-hidden="true"></i>

                    {{ $trVitals('Visit Status') }}

                </a>

            </div>

        </nav>


        {{-- =====================================
        VALIDATION ERRORS
        ====================================== --}}

        @if ($errors->any())

            <div class="alert alert-danger mb-4" role="alert">

                <strong>

                    {{ $trVitals('Please correct the following errors:') }}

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


        {{-- =====================================
        EXISTING VISIT ASSESSMENT COMPONENT
        ====================================== --}}

        <div id="visit-assessment" class="vitals-anchor">

            @include('patients.partials.visit-assessment')

        </div>


        {{-- =====================================
        EXISTING CLINICAL CALCULATIONS
        ====================================== --}}

        <div id="calculated-results" class="vitals-calculations vitals-anchor">

            @include('patients.partials.calculations', [

                'calculations' => $calculations,

            ])

        </div>


        {{-- =====================================
        MEASUREMENT RECORDING INSTRUCTIONS
        ====================================== --}}

        <div class="vitals-notice">

            <i class="bi bi-info-circle" aria-hidden="true"></i>

            <div>

                <strong>

                    {{ $trVitals('Measurement Recording Instructions') }}

                </strong>

                <p class="mb-0 mt-1">

                    {{ $trVitals("Enter the patient's recorded measurements using the displayed units. Leave unavailable measurements blank. Calculated results are updated after saving.") }}

                </p>

            </div>

        </div>


        {{-- =====================================
        MAIN VITALS FORM
        ====================================== --}}

        <section class="vitals-card vitals-anchor" id="record-vitals">

            <header class="vitals-card-header">

                <div class="vitals-card-icon">

                    <i class="bi bi-heart-pulse" aria-hidden="true"></i>

                </div>

                <div>

                    <h2>

                        {{ $trVitals('Record Patient Measurements') }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        {{ $trVitals('Anthropometric measurements and vital signs for the selected study visit.') }}

                    </p>

                </div>

            </header>


            <form method="POST" action="{{ route('patients.visits.vitals.update', [$patient, $studyVisit]) }}">

                @csrf

                @method('PUT')
                @if (!$canEditVitals)

                    <div class="alert alert-info mx-3 mt-3">

                        <i class="bi bi-lock me-1"></i>

                        @if ($isVisitCompleted)

                                {{ app()->getLocale() === 'bn'
                            ? 'এই ভিজিট সম্পন্ন হয়েছে। তথ্য পরিবর্তন করা যাবে না।'
                            : 'This visit is completed. Measurements are locked.' }}

                        @else

                                {{ app()->getLocale() === 'bn'
                            ? 'আপনি শুধুমাত্র তথ্য দেখতে পারবেন।'
                            : 'You have read-only access to these measurements.' }}

                        @endif

                    </div>

                @endif


                <div class="vitals-card-body">

                    @foreach ($measurementGroups as $heading => $fields)

                        <div class="mb-4">

                            {{-- Section Heading --}}

                            <h3 class="vitals-section-title">

                                <i class="bi bi-clipboard2-pulse me-2" aria-hidden="true"></i>

                                {{ $trVitals($heading) }}

                            </h3>


                            {{-- Measurement Fields --}}

                            <div class="row g-3">

                                @foreach ($fields as $field => $settings)

                                                <div class="col-md-6 col-xl-4">

                                                    <div class="vitals-measurement">

                                                        <div class="vitals-measurement-icon">

                                                            <i class="bi bi-{{ $settings['icon'] }}" aria-hidden="true"></i>

                                                        </div>


                                                        {{-- Field Label --}}

                                                        <label for="{{ $field }}" class="form-label">

                                                            {{ $trVitals($settings['label']) }}

                                                        </label>


                                                        {{-- Numeric Input --}}

                                                        <div class="input-group">

                                                            <input id="{{ $field }}" name="{{ $field }}" type="number"
                                                                step="{{ $settings['step'] }}"
                                                                class="form-control @error($field) is-invalid @enderror" value="{{ $canEditVitals
                                    ? old($field, $vitals?->{$field})
                                    : $vitals?->{$field} }}" @disabled(!$canEditVitals) placeholder="{{ $trVitals('Enter value') }}"
                                                                aria-describedby="{{ $field }}-unit">


                                                            {{-- Measurement Unit --}}

                                                            <span class="input-group-text" id="{{ $field }}-unit">

                                                                {{ $settings['unit'] }}

                                                            </span>


                                                            {{-- Field Validation --}}

                                                            @error($field)

                                                                <div class="invalid-feedback">

                                                                    {{ $message }}

                                                                </div>

                                                            @enderror

                                                        </div>

                                                    </div>

                                                </div>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- =================================
                SAVE AND CANCEL BUTTONS
                ================================== --}}

                <div class="vitals-footer">

                    <span class="small text-secondary">

                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>

                        {{ $trVitals('Save measurements to update calculated results.') }}

                    </span>


                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i>

                            {{ $trVitals('Cancel') }}

                        </a>


                        @if ($canEditVitals)

   

    <button type="submit" class="btn vitals-save">

        <i class="bi bi-check-circle me-1" aria-hidden="true"></i>

        {{ $trVitals('Save Vitals') }}

    </button>

@endif



                    </div>

                </div>

            </form>

        </section>


        {{-- =====================================
        VISIT STATUS AND COMPLETION
        ====================================== --}}

        <section class="vitals-card vitals-anchor" id="visit-status">

            <header class="vitals-card-header">

                <div class="vitals-card-icon green">

                    <i class="bi bi-calendar2-check" aria-hidden="true"></i>

                </div>

                <div>

                    <h2>

                        {{ $trVitals('Visit Status & Completion') }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        {{ $trVitals('Review the required documentation before completing the visit.') }}

                    </p>

                </div>

            </header>


            <div class="vitals-card-body">


                {{-- =================================
                COMPLETED VISIT
                ================================== --}}

                @if ($studyVisit->visited_at)

                        <div class="vitals-completed">

                            <div class="d-flex align-items-center gap-3">

                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>

                                <div>

                                    <strong>

                                        {{ $trVitals('Visit Completed') }}

                                    </strong>

                                    <p class="small mb-0 mt-1">

                                        {{ $trVitals('Completed on') }}

                                        {{ $studyVisit->visited_at
                    ->copy()
                    ->locale(app()->getLocale())
                    ->translatedFormat('d M Y H:i') }}

                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- =================================
                        INCOMPLETE VISIT
                        ================================== --}}

                @else


                    {{-- Missing Required Documentation --}}

                    @if ($completionIssues !== [])

                        <div class="vitals-pending">

                            <h3 class="h6 fw-bold">

                                <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>

                                {{ $trVitals('Documentation Required') }}

                            </h3>

                            <p class="small">

                                {{ $trVitals('Complete the following before closing this visit:') }}

                            </p>

                            <ul class="mb-0">

                                @foreach ($completionIssues as $issue)

                                    <li>

                                        {{ $trVitals($issue) }}

                                    </li>

                                @endforeach

                            </ul>

                        </div>


                        {{-- Documentation Ready --}}

                    @else

                        <div class="vitals-ready">

                            <strong>

                                <i class="bi bi-check-circle me-1" aria-hidden="true"></i>

                                {{ $trVitals('Ready for Review') }}

                            </strong>

                            <p class="small mb-0 mt-2">

                                {{ $trVitals('The required documentation is saved. Review the visit before marking it complete.') }}

                            </p>

                        </div>

                    @endif


                    {{-- =================================
                    VISIT ACTION BUTTONS
                    ================================== --}}

                    <div class="d-flex flex-wrap gap-2 mb-4">


                        {{-- Safety Assessment --}}

                        <a href="{{ route('patients.visits.adverse-events.index', [$patient, $studyVisit]) }}"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-shield-check me-1" aria-hidden="true"></i>

                            {{ $trVitals('Open Safety Assessment') }}

                        </a>


{{-- Complete Study Visit --}}

@if ($canCompleteVisit)

    <form method="POST"
          action="{{ route('patients.visits.complete', [$patient, $studyVisit]) }}"
          data-confirm-message="{{ $trVitals('Mark this study visit as complete?') }}"
          onsubmit="return confirm(this.dataset.confirmMessage);">

        @csrf
        @method('PATCH')

        <button type="submit"
                class="btn btn-success"
                @disabled($completionIssues !== [])>

            <i class="bi bi-check-circle me-1"
               aria-hidden="true"></i>

            {{ $trVitals('Mark Visit Complete') }}

        </button>

    </form>

@endif

</div>



                    {{-- Existing NFS Calculation --}}

                    @include('patients.partials.nfs')

                @endif

            </div>

        </section>


        {{-- =====================================
        CONFIDENTIALITY NOTICE
        ====================================== --}}

        <div class="small text-secondary text-center py-3">

            <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>

            {{ $trVitals('Confidential clinical information — authorized access only.') }}

        </div>

    </div>

@endsection