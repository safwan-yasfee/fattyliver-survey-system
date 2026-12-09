@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'চিকিৎসা ও ওষুধ'
: 'Treatment & Medication')

@push('styles')
    <style>
        .treatment-page {
            color: #23384d;
            font-size: 14px
        }

        .treatment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px
        }

        .treatment-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px
        }

        .treatment-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #176da3;
            margin-bottom: 8px
        }

        .treatment-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #fff;
            margin-bottom: 24px
        }

        .treatment-avatar {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 14px;
            background: rgba(255, 255, 255, .15);
            font-size: 28px;
            font-weight: 700
        }

        .treatment-banner h2 {
            color: #fff;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px
        }

        .treatment-patient-code {
            color: #c5dce9;
            font-size: 12px;
            line-height: 1.8
        }

        .treatment-visit {
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 9px;
            padding: 12px 18px
        }

        .treatment-visit small {
            display: block;
            color: #c5dce9;
            font-size: 11px;
            margin-bottom: 5px
        }

        .treatment-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05)
        }

        .treatment-stat-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 10px;
            font-size: 22px
        }

        .treatment-stat-icon.green {
            background: #e7f4ed;
            color: #246d46
        }

        .treatment-stat-icon.amber {
            background: #fff3da;
            color: #83570a
        }

        .treatment-stat-icon.gray {
            background: #edf1f5;
            color: #64748b
        }

        .treatment-stat-label {
            font-size: 12px;
            color: #607387;
            margin-bottom: 5px
        }

        .treatment-stat-value {
            font-size: 28px;
            color: #0f2a43;
            font-weight: 700;
            line-height: 1.2;
            margin: 0
        }

        .treatment-card {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
            scroll-margin-top: 100px
        }

        .treatment-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid #e0e9ef
        }

        .treatment-card-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 11px;
            font-size: 22px
        }

        .treatment-card-header h2 {
            font-size: 17px;
            color: #0f2a43;
            font-weight: 700;
            margin-bottom: 5px
        }

        .treatment-card-body {
            padding: 25px
        }

        .treatment-section-title {
            font-size: 16px;
            font-weight: 700;
            color: #176da3;
            border-bottom: 1px solid #e0e9ef;
            padding-bottom: 14px;
            margin-bottom: 20px
        }

        .treatment-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #eef6fc;
            border: 1px solid #d6e5f1;
            border-left: 4px solid #176da3;
            border-radius: 9px;
            padding: 18px;
            margin-bottom: 24px;
            font-size: 12px;
            line-height: 1.8
        }

        .treatment-notice i {
            font-size: 22px;
            color: #176da3
        }

        .treatment-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 9px
        }

        .treatment-page .form-control,
        .treatment-page .form-select {
            min-height: 46px;
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            padding: 11px 14px;
            color: #23384d;
            font-size: 13px
        }

        .treatment-page .form-select {
            padding-right: 35px
        }

        .treatment-page .form-control:focus,
        .treatment-page .form-select:focus {
            border-color: #176da3;
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10)
        }

        .treatment-page .is-invalid {
            border-color: #c54848
        }

        .treatment-page textarea.form-control {
            min-height: 105px;
            resize: vertical
        }

        .treatment-page .form-text {
            font-size: 11px;
            color: #607387;
            line-height: 1.7;
            margin-top: 7px
        }

        .treatment-page .invalid-feedback {
            font-size: 12px
        }

        .treatment-dose-panel {
            background: #f8fafc;
            border: 1px solid #e0e9ef;
            border-radius: 11px;
            padding: 20px;
            margin-bottom: 26px
        }

        .treatment-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap
        }

        .treatment-active {
            background: #e7f4ed;
            color: #246d46
        }

        .treatment-paused {
            background: #fff3da;
            color: #83570a
        }

        .treatment-completed {
            background: #eaf3fb;
            color: #176da3
        }

        .treatment-stopped {
            background: #fceaea;
            color: #ac3838
        }

        .treatment-unknown {
            background: #edf1f5;
            color: #64748b
        }

        .treatment-count {
            display: inline-block;
            background: #eaf3fb;
            color: #176da3;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600
        }

        .treatment-navigation {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px
        }

        .treatment-navigation a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 7px;
            background: #eef4f9;
            text-decoration: none;
            color: #315d7d;
            font-size: 12px;
            font-weight: 600
        }

        .treatment-navigation a:hover {
            background: #eaf3fb;
            color: #176da3
        }

        .treatment-page .btn {
            border-radius: 8px;
            padding: 11px 17px;
            font-size: 13px;
            font-weight: 600
        }

        .treatment-page .btn-sm {
            padding: 7px 11px;
            font-size: 11px
        }

        .treatment-save {
            background: #24774b;
            border: 1px solid #24774b;
            color: #fff
        }

        .treatment-save:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: #fff
        }

        .treatment-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-top: 1px solid #e0e9ef;
            background: #f8fafc;
            border-radius: 0 0 14px 14px
        }

        .treatment-table {
            font-size: 13px;
            margin-bottom: 0;
            vertical-align: middle
        }

        .treatment-table thead th {
            background: #f3f7fa;
            color: #607387;
            font-size: 12px;
            font-weight: 650;
            white-space: nowrap;
            padding: 14px
        }

        .treatment-table tbody td {
            padding: 16px 14px;
            border-color: #e7edf3;
            vertical-align: middle
        }

        .medication-icon {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 9px;
            font-size: 18px
        }

        .medication-name {
            font-size: 13px;
            font-weight: 700;
            color: #0f2a43;
            overflow-wrap: anywhere
        }

        .medication-notes {
            color: #607387;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 6px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            min-width: 120px
        }

        .medication-dose {
            color: #176da3;
            font-weight: 700
        }

        .treatment-empty {
            padding: 45px 20px;
            text-align: center;
            color: #607387
        }

        .treatment-empty-icon {
            display: grid;
            place-items: center;
            width: 70px;
            height: 70px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #edf3f8;
            color: #8ca7bd;
            font-size: 32px
        }

        .treatment-empty h3 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43
        }

        html[lang="bn"] .treatment-eyebrow {
            letter-spacing: .3px
        }

        html[lang="bn"] .treatment-page .form-label {
            line-height: 1.8
        }

        @media(max-width:767px) {
            .treatment-header h1 {
                font-size: 24px
            }

            .treatment-banner,
            .treatment-card-header,
            .treatment-card-body,
            .treatment-footer {
                padding: 18px
            }

            .treatment-visit {
                width: 100%
            }
        }
    </style>
@endpush

@section('content')
    @php
        $treatmentBn = app()->getLocale() === 'bn';
        $canEditTreatment = $studyVisit->visited_at === null &&
            (auth()->user()?->can('manage-treatment') ?? false);

        $treatmentLabels = [
            'CLINICAL WORKSPACE / TREATMENT MANAGEMENT' =>
                'ক্লিনিক্যাল কার্যক্ষেত্র / চিকিৎসা ব্যবস্থাপনা',
            'Treatment & Medication' => 'চিকিৎসা ও ওষুধ',
            'Record prescribed medications and monitor treatment information.' =>
                'প্রেসক্রিপশনে উল্লেখিত ওষুধ ও চিকিৎসার তথ্য নথিভুক্ত করুন।',
            'Back to Patient Profile' => 'রোগীর প্রোফাইলে ফিরে যান',
            'Study Code' => 'গবেষণা কোড',
            'Patient ID' => 'রোগীর আইডি',
            'Study Visit' => 'গবেষণা ভিজিট',
            'Recorded Treatments' => 'নথিভুক্ত চিকিৎসা',
            'Active Treatments' => 'চলমান চিকিৎসা',
            'Paused Treatments' => 'স্থগিত চিকিৎসা',
            'Completed Treatments' => 'সম্পন্ন চিকিৎসা',
            'Active' => 'চলমান',
            'Paused' => 'স্থগিত',
            'Completed' => 'সম্পন্ন',
            'Stopped' => 'বন্ধ',
            'Treatment record sections' => 'চিকিৎসা রেকর্ডের বিভাগসমূহ',
            'Edit Treatment' => 'চিকিৎসার তথ্য সম্পাদনা',
            'Add Treatment' => 'চিকিৎসা যুক্ত করুন',
            'Add New Treatment' => 'নতুন চিকিৎসা যুক্ত করুন',
            'Please correct the following errors:' => 'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',
            'Medication Recording Instructions' => 'ওষুধের তথ্য নথিভুক্ত করার নির্দেশনা',
            'Record medication details from the prescription. Include the dose unit when entering the prescribed dose. This form records treatment information; it does not generate prescriptions or recommend medication dosages.' =>
                'প্রেসক্রিপশন থেকে ওষুধের তথ্য নথিভুক্ত করুন। নির্ধারিত ডোজের সঙ্গে একক লিখুন। এই ফর্ম শুধু চিকিৎসার তথ্য নথিভুক্ত করে; এটি প্রেসক্রিপশন তৈরি বা ওষুধের ডোজ সুপারিশ করে না।',
            'Enter the prescribed medication details.' => 'প্রেসক্রিপশনে উল্লেখিত ওষুধের বিস্তারিত লিখুন।',
            'Editing Treatment' => 'চিকিৎসার তথ্য সম্পাদনা চলছে',
            'Medication Information' => 'ওষুধের তথ্য',
            'Medication Name' => 'ওষুধের নাম',
            'Enter prescribed medication name' => 'নির্ধারিত ওষুধের নাম লিখুন',
            'Treatment Status' => 'চিকিৎসার অবস্থা',
            'Select treatment status' => 'চিকিৎসার অবস্থা নির্বাচন করুন',
            'Dosage & Administration' => 'ডোজ ও সেবন পদ্ধতি',
            'Prescribed Dose' => 'নির্ধারিত ডোজ',
            'Frequency' => 'সেবনের ঘনত্ব',
            'Administration Route' => 'ওষুধ প্রয়োগের পদ্ধতি',
            'Enter prescribed dose and unit' => 'নির্ধারিত ডোজ ও একক লিখুন',
            'Enter prescribed frequency' => 'নির্ধারিত সেবনের ঘনত্ব লিখুন',
            'Enter prescribed route' => 'নির্ধারিত প্রয়োগ পদ্ধতি লিখুন',
            'Record the dose, frequency and administration route exactly as prescribed.' =>
                'প্রেসক্রিপশন অনুযায়ী সঠিক ডোজ, সেবনের ঘনত্ব ও প্রয়োগ পদ্ধতি লিখুন।',
            'Treatment Duration' => 'চিকিৎসার সময়কাল',
            'Start Date' => 'শুরুর তারিখ',
            'End Date' => 'শেষের তারিখ',
            'Leave blank if no end date is recorded.' => 'শেষের তারিখ নথিভুক্ত না থাকলে খালি রাখুন।',
            'Additional Treatment Information' => 'চিকিৎসার অতিরিক্ত তথ্য',
            'Treatment Notes' => 'চিকিৎসার নোট',
            'Enter relevant treatment observations' => 'চিকিৎসার প্রাসঙ্গিক পর্যবেক্ষণ লিখুন',
            'Required fields' => 'আবশ্যিক তথ্য',
            'Cancel Edit' => 'সম্পাদনা বাতিল করুন',
            'Clear Form' => 'ফর্ম পরিষ্কার করুন',
            'Save Changes' => 'পরিবর্তন সংরক্ষণ করুন',
            'Save Treatment' => 'চিকিৎসার তথ্য সংরক্ষণ করুন',
            'Review medication records and adherence assessments.' =>
                'ওষুধের রেকর্ড ও সেবনে নিয়মানুবর্তিতার মূল্যায়ন পর্যালোচনা করুন।',
            'Treatments' => 'চিকিৎসার রেকর্ড',
            'Medication' => 'ওষুধ',
            'Dose' => 'ডোজ',
            'Frequency / Route' => 'সেবনের ঘনত্ব / পদ্ধতি',
            'Treatment Dates' => 'চিকিৎসার তারিখ',
            'Status' => 'অবস্থা',
            'Recorded By' => 'নথিভুক্ত করেছেন',
            'Actions' => 'কার্যক্রম',
            'Start:' => 'শুরু:',
            'End:' => 'শেষ:',
            'Not recorded' => 'নথিভুক্ত নয়',
            'Unavailable' => 'অনুপলব্ধ',
            'Edit' => 'সম্পাদনা',
            'Adherence' => 'ওষুধ সেবনে নিয়মানুবর্তিতা',
            'No Treatment Records' => 'কোনো চিকিৎসার রেকর্ড নেই',
            'No treatments have been recorded for this visit.' =>
                'এই ভিজিটে কোনো চিকিৎসার তথ্য নথিভুক্ত করা হয়নি।',
            'Add First Treatment' => 'প্রথম চিকিৎসা যুক্ত করুন',
            'Confidential treatment information — authorized access only.' =>
                'গোপনীয় চিকিৎসার তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
        ];

        $trTreatment = static fn(string $text): string =>
            $treatmentBn ? ($treatmentLabels[$text] ?? $text) : $text;

        $timePoints = [
            'baseline' => __('ui.baseline'),
            'month_3' => __('ui.month_3'),
            'month_6' => __('ui.month_6'),
            'month_12' => __('ui.month_12'),
        ];

        $statuses = [
            'active' => 'Active',
            'paused' => 'Paused',
            'completed' => 'Completed',
            'stopped' => 'Stopped',
        ];

        $textFields = [
            'dose' => [
                'label' => 'Prescribed Dose',
                'placeholder' => 'Enter prescribed dose and unit',
                'icon' => 'capsule',
            ],
            'frequency' => [
                'label' => 'Frequency',
                'placeholder' => 'Enter prescribed frequency',
                'icon' => 'clock',
            ],
            'route' => [
                'label' => 'Administration Route',
                'placeholder' => 'Enter prescribed route',
                'icon' => 'arrow-right-circle',
            ],
        ];

        $treatmentStats = [
            [
                'label' => 'Recorded Treatments',
                'value' => $treatments->count(),
                'icon' => 'capsule',
                'color' => 'blue',
            ],
            [
                'label' => 'Active Treatments',
                'value' => $treatments->where('status', 'active')->count(),
                'icon' => 'activity',
                'color' => 'green',
            ],
            [
                'label' => 'Paused Treatments',
                'value' => $treatments->where('status', 'paused')->count(),
                'icon' => 'pause-circle',
                'color' => 'amber',
            ],
            [
                'label' => 'Completed Treatments',
                'value' => $treatments->where('status', 'completed')->count(),
                'icon' => 'check-circle',
                'color' => 'gray',
            ],
        ];
    @endphp

    <div class="treatment-page">

        <header class="treatment-header">
            <div>
                <p class="treatment-eyebrow">
                    {{ $trTreatment('CLINICAL WORKSPACE / TREATMENT MANAGEMENT') }}
                </p>

                <h1>{{ $trTreatment('Treatment & Medication') }}</h1>

                <p class="text-secondary mb-0">
                    {{ $trTreatment('Record prescribed medications and monitor treatment information.') }}
                </p>
            </div>

            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ $trTreatment('Back to Patient Profile') }}
            </a>
        </header>

        <section class="treatment-banner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3">
                    <div class="treatment-avatar">
                        {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                    </div>

                    <div>
                        <h2>{{ $patient->full_name }}</h2>

                        <div class="treatment-patient-code">
                            {{ $trTreatment('Study Code') }}: {{ $patient->study_code }}
                        </div>

                        <div class="treatment-patient-code">
                            {{ $trTreatment('Patient ID') }}: #{{ $patient->patient_id }}
                        </div>
                    </div>
                </div>

                <div class="treatment-visit">
                    <small>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $trTreatment('Study Visit') }}
                    </small>

                    <strong>
                        {{ $timePoints[$studyVisit->time_point] ?? $studyVisit->time_point }}
                    </strong>
                </div>
            </div>
        </section>

        <div class="row g-3 mb-4">
            @foreach ($treatmentStats as $stat)
                <div class="col-sm-6 col-xl-3">
                    <section class="treatment-stat">
                        <div class="treatment-stat-icon {{ $stat['color'] }}">
                            <i class="bi bi-{{ $stat['icon'] }}"></i>
                        </div>

                        <div>
                            <p class="treatment-stat-label">
                                {{ $trTreatment($stat['label']) }}
                            </p>

                            <p class="treatment-stat-value">{{ $stat['value'] }}</p>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>

<nav class="treatment-navigation"
     aria-label="{{ $trTreatment('Treatment record sections') }}">

    <div class="d-flex flex-wrap gap-2">

        @if ($canEditTreatment)

            <a href="#treatment-form">
                <i class="bi bi-plus-circle"></i>

                {{ $trTreatment($treatment ? 'Edit Treatment' : 'Add Treatment') }}
            </a>

        @endif

        <a href="#recorded-treatments">

            <i class="bi bi-list-check"></i>

            {{ $trTreatment('Recorded Treatments') }}

        </a>

    </div>

</nav>

        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <strong>
                    {{ $trTreatment('Please correct the following errors:') }}
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($canEditTreatment)

            <div class="treatment-notice">
                <i class="bi bi-info-circle"></i>

                <div>
                    <strong>{{ $trTreatment('Medication Recording Instructions') }}</strong>

                    <p class="mb-0 mt-1">
                        {{ $trTreatment('Record medication details from the prescription. Include the dose unit when entering the prescribed dose. This form records treatment information; it does not generate prescriptions or recommend medication dosages.') }}
                    </p>
                </div>
            </div>

            <section class="treatment-card" id="treatment-form">

                <header class="treatment-card-header">
                    <div class="d-flex align-items-center gap-3">

                        <div class="treatment-card-icon">
                            <i class="bi bi-capsule"></i>
                        </div>

                        <div>
                            <h2>
                                {{ $trTreatment($treatment ? 'Edit Treatment' : 'Add New Treatment') }}
                            </h2>

                            <p class="small text-secondary mb-0">
                                {{ $trTreatment('Enter the prescribed medication details.') }}
                            </p>
                        </div>
                    </div>

                    @if ($treatment)
                        <span class="treatment-count">
                            <i class="bi bi-pencil-square me-1"></i>
                            {{ $trTreatment('Editing Treatment') }}
                        </span>
                    @endif
                </header>

                <form method="POST" action="{{ $treatment
                ? route('patients.visits.treatments.update', [
                    $patient,
                    $studyVisit,
                    $treatment
                ])
                : route('patients.visits.treatments.store', [
                    $patient,
                    $studyVisit
                ]) }}">

                    @csrf

                    @if ($treatment)
                        @method('PUT')
                    @endif

                    <div class="treatment-card-body">

                        <h3 class="treatment-section-title">
                            <i class="bi bi-capsule me-2"></i>
                            {{ $trTreatment('Medication Information') }}
                        </h3>

                        <div class="row g-4 mb-4">

                            <div class="col-md-6">
                                <label for="medication_name" class="form-label">
                                    {{ $trTreatment('Medication Name') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input id="medication_name" name="medication_name" type="text" maxlength="255"
                                    class="form-control @error('medication_name') is-invalid @enderror"
                                    value="{{ old('medication_name', $treatment?->medication_name) }}"
                                    placeholder="{{ $trTreatment('Enter prescribed medication name') }}" required>

                                @error('medication_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    {{ $trTreatment('Treatment Status') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror"
                                    required>

                                    <option value="">
                                        {{ $trTreatment('Select treatment status') }}
                                    </option>

                                    @foreach ($statuses as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $treatment?->status) === $value)>

                                            {{ $trTreatment($label) }}

                                        </option>
                                    @endforeach

                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <h3 class="treatment-section-title">
                            <i class="bi bi-clipboard2-pulse me-2"></i>
                            {{ $trTreatment('Dosage & Administration') }}
                        </h3>

                        <div class="treatment-dose-panel">
                            <div class="row g-3">

                                @foreach ($textFields as $field => $settings)
                                    <div class="col-md-4">

                                        <label for="{{ $field }}" class="form-label">
                                            <i class="bi bi-{{ $settings['icon'] }} me-1"></i>
                                            {{ $trTreatment($settings['label']) }}
                                        </label>

                                        <input id="{{ $field }}" name="{{ $field }}" type="text"
                                            maxlength="{{ $field === 'route' ? 50 : 100 }}"
                                            class="form-control @error($field) is-invalid @enderror"
                                            value="{{ old($field, $treatment?->{$field}) }}"
                                            placeholder="{{ $trTreatment($settings['placeholder']) }}">

                                        @error($field)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach

                            </div>

                            <div class="form-text mt-3">
                                {{ $trTreatment('Record the dose, frequency and administration route exactly as prescribed.') }}
                            </div>
                        </div>

                        <h3 class="treatment-section-title">
                            <i class="bi bi-calendar2-week me-2"></i>
                            {{ $trTreatment('Treatment Duration') }}
                        </h3>

                        <div class="row g-4 mb-4">

                            <div class="col-md-6">
                                <label for="start_date" class="form-label">
                                    {{ $trTreatment('Start Date') }}
                                    <span class="text-danger">*</span>
                                </label>

                                <input id="start_date" name="start_date" type="date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date', $treatment?->start_date?->format('Y-m-d')) }}" required>

                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">

                                <label for="end_date" class="form-label">
                                    {{ $trTreatment('End Date') }}
                                </label>

                                <input id="end_date" name="end_date" type="date"
                                    class="form-control @error('end_date') is-invalid @enderror"
                                    value="{{ old('end_date', $treatment?->end_date?->format('Y-m-d')) }}">

                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="form-text">
                                    {{ $trTreatment('Leave blank if no end date is recorded.') }}
                                </div>

                            </div>
                        </div>

                        <h3 class="treatment-section-title">
                            <i class="bi bi-journal-text me-2"></i>
                            {{ $trTreatment('Additional Treatment Information') }}
                        </h3>

                        <label for="notes" class="form-label">
                            {{ $trTreatment('Treatment Notes') }}
                        </label>

                        <textarea id="notes" name="notes" rows="4" maxlength="10000"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="{{ $trTreatment('Enter relevant treatment observations') }}">{{ old('notes', $treatment?->notes) }}</textarea>

                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="treatment-footer">

                        <span class="small text-secondary">
                            <span class="text-danger">*</span>
                            {{ $trTreatment('Required fields') }}
                        </span>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('patients.visits.treatments.index', [$patient, $studyVisit]) }}"
                                class="btn btn-outline-secondary">

                                <i class="bi bi-arrow-counterclockwise me-1"></i>

                                {{ $trTreatment($treatment ? 'Cancel Edit' : 'Clear Form') }}

                            </a>

                            <button type="submit" class="btn treatment-save">

                                <i class="bi bi-check-circle me-1"></i>

                                {{ $trTreatment($treatment ? 'Save Changes' : 'Save Treatment') }}

                            </button>
                        </div>
                    </div>

                </form>
            </section>
        @else

            <div class="alert alert-info mb-4">

                <i class="bi bi-lock me-1"></i>

                @if ($studyVisit->visited_at)

                    {{ $treatmentBn
                        ? 'এই ভিজিট সম্পন্ন হয়েছে। চিকিৎসার তথ্য পরিবর্তন করা যাবে না।'
                        : 'This visit is completed. Treatment records are locked.' }}

                @else

                    {{ $treatmentBn
                        ? 'আপনি শুধুমাত্র চিকিৎসার তথ্য দেখতে পারবেন।'
                        : 'You have read-only access to treatment records.' }}

                @endif

            </div>

        @endif

        <section class="treatment-card" id="recorded-treatments">

            <header class="treatment-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="treatment-card-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div>
                        <h2>{{ $trTreatment('Recorded Treatments') }}</h2>

                        <p class="small text-secondary mb-0">
                            {{ $trTreatment('Review medication records and adherence assessments.') }}
                        </p>
                    </div>
                </div>

                <span class="treatment-count">
                    {{ $treatments->count() }} {{ $trTreatment('Treatments') }}
                </span>
            </header>

            <div class="treatment-card-body">
                <div class="table-responsive">

                    <table class="table table-hover treatment-table">

                        <thead>
                            <tr>
                                @foreach ([
                                        'Medication',
                                        'Dose',
                                        'Frequency / Route',
                                        'Treatment Dates',
                                        'Status',
                                        'Recorded By',
                                        'Actions'
                                    ] as $heading)

                                    <th scope="col">{{ $trTreatment($heading) }}</th>

                                @endforeach
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($treatments as $record)

                                                    @php
                                                        $statusClass = array_key_exists(
                                                            $record->status ?? '',
                                                            $statuses
                                                        ) ? $record->status : 'unknown';
                                                    @endphp

                                                    <tr>

                                                        <td>
                                                            <div class="d-flex align-items-start gap-2">

                                                                <div class="medication-icon">
                                                                    <i class="bi bi-capsule"></i>
                                                                </div>

                                                                <div>
                                                                    <div class="medication-name">
                                                                        {{ $record->medication_name }}
                                                                    </div>

                                                                    @if ($record->notes)
                                                                        <div class="medication-notes">{{ $record->notes }}</div>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                        </td>

                                                        <td>
                                                            <span class="medication-dose">
                                                                {{ $record->dose ?? '—' }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            {{ $record->frequency ?? '—' }}

                                                            <div class="small text-secondary mt-1">
                                                                {{ $record->route ?? '—' }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div>
                                                                {{ $trTreatment('Start:') }}

                                                                {{ $record->start_date
                                        ?->copy()
                                    ->locale(app()->getLocale())
                                    ->translatedFormat('d M Y') ?? '—' }}
                                                            </div>

                                                            <div class="small text-secondary mt-1">
                                                                {{ $trTreatment('End:') }}

                                                                {{ $record->end_date
                                        ?->copy()
                                    ->locale(app()->getLocale())
                                    ->translatedFormat('d M Y')
                                    ?? $trTreatment('Not recorded') }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <span class="treatment-status treatment-{{ $statusClass }}">
                                                                {{ $trTreatment(
                                    $statuses[$record->status] ?? 'Not recorded'
                                ) }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            {{ $record->recordedBy?->name
                                    ?? $trTreatment('Unavailable') }}
                                                        </td>

                                                        <td>
                                                            <div class="d-flex flex-wrap gap-2">

                                                                @if ($canEditTreatment)

                                                                                                <a href="{{ route('patients.visits.treatments.index', [
                                                                        'patient' => $patient,
                                                                        'visit' => $studyVisit->getKey(),
                                                                        'treatment' => $record->id,
                                                                    ]) }}#treatment-form" class="btn btn-sm btn-outline-primary">

                                                                                                    <i class="bi bi-pencil-square me-1"></i>
                                                                                                    {{ $trTreatment('Edit') }}

                                                                                                </a>

                                                                @endif

                                                                <a href="{{ route('patients.visits.treatments.adherence.edit', [
                                    $patient,
                                    $studyVisit,
                                    $record
                                ]) }}" class="btn btn-sm btn-outline-success">

                                                                    <i class="bi bi-clipboard2-check me-1"></i>
                                                                    {{ $trTreatment('Adherence') }}

                                                                </a>

                                                            </div>
                                                        </td>
                                                    </tr>

                            @empty

                                <tr>
                                    <td colspan="7">

                                        <div class="treatment-empty">

                                            <div class="treatment-empty-icon">
                                                <i class="bi bi-capsule"></i>
                                            </div>

                                            <h3>
                                                {{ $trTreatment('No Treatment Records') }}
                                            </h3>

                                            <p>
                                                {{ $trTreatment('No treatments have been recorded for this visit.') }}
                                            </p>

                                            @if ($canEditTreatment)

    <a href="#treatment-form" class="btn btn-outline-primary">

        <i class="bi bi-plus-circle me-1"></i>

        {{ $trTreatment('Add First Treatment') }}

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

        <div class="small text-secondary text-center py-3">
            <i class="bi bi-shield-lock me-1"></i>
            {{ $trTreatment('Confidential treatment information — authorized access only.') }}
        </div>

    </div>
@endsection