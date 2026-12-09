@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'ইমেজিং / ইলাস্টোগ্রাফি'
: 'Imaging / Elastography')

@push('styles')
    <style>
        .imaging-page {
            color: #23384d;
            font-size: 14px;
        }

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

        .imaging-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #fff;
            margin-bottom: 24px;
        }

        .imaging-avatar {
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

        .imaging-banner h2 {
            font-size: 23px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }

        .imaging-patient-code {
            font-size: 12px;
            color: #c5dce9;
            line-height: 1.8;
        }

        .imaging-visit {
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            padding: 12px 18px;
            border-radius: 9px;
        }

        .imaging-visit small {
            display: block;
            font-size: 11px;
            color: #c5dce9;
            margin-bottom: 5px;
        }

        .imaging-summary {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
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

        .imaging-card {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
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
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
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

        .imaging-navigation {
            background: #fff;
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

        .imaging-page .btn {
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .imaging-save {
            background: #24774b;
            border: 1px solid #24774b;
            color: #fff;
        }

        .imaging-save:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: #fff;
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

        html[lang="bn"] .imaging-eyebrow {
            letter-spacing: .3px;
        }

        html[lang="bn"] .imaging-page .form-label {
            line-height: 1.8;
        }

        @media(max-width:767px) {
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
        $isBn = app()->getLocale() === 'bn';
        $canEditImaging = $studyVisit->visited_at === null &&
            (auth()->user()?->can('manage-imaging-results') ?? false);

        $imagingLabels = [
            'Imaging / Elastography' => 'ইমেজিং / ইলাস্টোগ্রাফি',
            'CLINICAL WORKSPACE / IMAGING ASSESSMENT' => 'ক্লিনিক্যাল কার্যক্ষেত্র / ইমেজিং মূল্যায়ন',
            'Record liver imaging findings and compare longitudinal measurements.' =>
                'লিভার ইমেজিংয়ের ফলাফল নথিভুক্ত ও বিভিন্ন সময়ের পরিমাপ তুলনা করুন।',
            'Back to Patient Profile' => 'রোগীর প্রোফাইলে ফিরে যান',
            'Study Code' => 'গবেষণা কোড',
            'Patient ID' => 'রোগীর আইডি',
            'Study Visit' => 'গবেষণা ভিজিট',
            'Liver Stiffness Measurement' => 'লিভারের দৃঢ়তা পরিমাপ',
            'LiSA Measurement' => 'LiSA পরিমাপ',
            'CAP Measurement' => 'CAP পরিমাপ',
            'Not recorded' => 'নথিভুক্ত নয়',
            'No assessment date recorded' => 'মূল্যায়নের তারিখ নথিভুক্ত নেই',
            'Imaging assessment sections' => 'ইমেজিং মূল্যায়নের বিভাগসমূহ',
            'Elastography Report' => 'ইলাস্টোগ্রাফি রিপোর্ট',
            'Fibrosis & Steatosis' => 'ফাইব্রোসিস ও স্টিয়াটোসিস',
            'Baseline Comparison' => 'প্রাথমিক পরিমাপের সঙ্গে তুলনা',
            'Please correct the following errors:' => 'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',
            'Imaging Recording Instructions' => 'ইমেজিং তথ্য নথিভুক্ত করার নির্দেশনা',
            'Enter the findings from the original imaging report. Record LiSA and CAP only in their corresponding fields. Leave unavailable measurements blank. Select fibrosis stages and steatosis grades as reported by the clinician or imaging report.' =>
                'মূল ইমেজিং রিপোর্টের ফলাফল লিখুন। LiSA ও CAP নিজ নিজ নির্ধারিত ঘরে লিখুন। অনুপলব্ধ পরিমাপ খালি রাখুন। চিকিৎসক বা ইমেজিং রিপোর্টে উল্লেখিত ফাইব্রোসিস স্টেজ ও স্টিয়াটোসিস গ্রেড নির্বাচন করুন।',
            'Record imaging measurements and reported stages.' =>
                'ইমেজিং পরিমাপ ও রিপোর্টে উল্লেখিত স্টেজ নথিভুক্ত করুন।',
            'Assessment Information' => 'মূল্যায়নের তথ্য',
            'Imaging Assessment Date' => 'ইমেজিং মূল্যায়নের তারিখ',
            'Liver Imaging Measurements' => 'লিভার ইমেজিং পরিমাপ',
            'Enter value' => 'মান লিখুন',
            'Fibrosis & Steatosis Classification' => 'ফাইব্রোসিস ও স্টিয়াটোসিসের শ্রেণিবিন্যাস',
            'Reported Fibrosis Stage' => 'রিপোর্টে উল্লেখিত ফাইব্রোসিস স্টেজ',
            'Reported Steatosis Grade' => 'রিপোর্টে উল্লেখিত স্টিয়াটোসিস গ্রেড',
            'Select reported classification' => 'রিপোর্টে উল্লেখিত শ্রেণি নির্বাচন করুন',
            'previously recorded' => 'পূর্বে নথিভুক্ত',
            'Select the classification documented in the imaging report.' =>
                'ইমেজিং রিপোর্টে নথিভুক্ত শ্রেণি নির্বাচন করুন।',
            'Additional Report Notes' => 'রিপোর্টের অতিরিক্ত নোট',
            'Report Notes' => 'রিপোর্টের নোট',
            'Enter relevant imaging report observations' => 'ইমেজিং রিপোর্টের প্রাসঙ্গিক পর্যবেক্ষণ লিখুন',
            'Required fields' => 'আবশ্যিক তথ্য',
            'Cancel' => 'বাতিল করুন',
            'Save Elastography Results' => 'ইলাস্টোগ্রাফির ফলাফল সংরক্ষণ করুন',
            'Baseline–12 Months Comparison' => 'প্রাথমিক ও ১২ মাসের পরিমাপের তুলনা',
            'Review recorded changes between study assessments.' => 'গবেষণা মূল্যায়নগুলোর নথিভুক্ত পরিবর্তন পর্যালোচনা করুন।',
            'Baseline Assessment' => 'প্রাথমিক মূল্যায়ন',
            '12-Month Assessment' => '১২ মাসের মূল্যায়ন',
            'Measurement' => 'পরিমাপ',
            'Baseline' => 'প্রাথমিক',
            '12 Months' => '১২ মাস',
            'Change' => 'পরিবর্তন',
            'Fibrosis Stage' => 'ফাইব্রোসিস স্টেজ',
            'Steatosis Grade' => 'স্টিয়াটোসিস গ্রেড',
            'No comparison data available.' => 'তুলনার জন্য কোনো তথ্য নেই।',
            'Comparison Notes' => 'তুলনা সম্পর্কিত নোট',
            'Numeric change = 12-month value minus baseline value. Stage and grade changes describe their recorded order. Clinical interpretation requires review.' =>
                'সংখ্যাগত পরিবর্তন = ১২ মাসের মান থেকে প্রাথমিক মান বিয়োগ। স্টেজ ও গ্রেডের পরিবর্তন তাদের নথিভুক্ত ক্রম নির্দেশ করে। ক্লিনিক্যাল ব্যাখ্যার জন্য পর্যালোচনা প্রয়োজন।',
            'Confidential imaging information — authorized access only.' =>
                'গোপনীয় ইমেজিং তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
        ];

        $trImaging = static fn(string $text): string =>
            $isBn ? ($imagingLabels[$text] ?? $text) : $text;

        $timePoints = [
            'baseline' => __('ui.baseline'),
            'month_3' => __('ui.month_3'),
            'month_6' => __('ui.month_6'),
            'month_12' => __('ui.month_12'),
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
        <header class="imaging-header">
            <div>
                <p class="imaging-eyebrow">
                    {{ $trImaging('CLINICAL WORKSPACE / IMAGING ASSESSMENT') }}
                </p>
                <h1>{{ $trImaging('Imaging / Elastography') }}</h1>
                <p class="text-secondary mb-0">
                    {{ $trImaging('Record liver imaging findings and compare longitudinal measurements.') }}
                </p>
            </div>
            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ $trImaging('Back to Patient Profile') }}
            </a>
        </header>

        <section class="imaging-banner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="imaging-avatar">
                        {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                    </div>
                    <div>
                        <h2>{{ $patient->full_name }}</h2>
                        <div class="imaging-patient-code">
                            {{ $trImaging('Study Code') }}: {{ $patient->study_code }}
                        </div>
                        <div class="imaging-patient-code">
                            {{ $trImaging('Patient ID') }}: #{{ $patient->patient_id }}
                        </div>
                    </div>
                </div>
                <div class="imaging-visit">
                    <small>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $trImaging('Study Visit') }}
                    </small>
                    <strong>
                        {{ $timePoints[$studyVisit->time_point] ?? $studyVisit->time_point }}
                    </strong>
                </div>
            </div>
        </section>

        <div class="row g-3 mb-4">
            @foreach ($measurements as $field => $settings)
                <div class="col-md-4">
                    <section class="imaging-summary">
                        <div class="imaging-summary-icon {{ $settings['color'] }}">
                            <i class="bi bi-{{ $settings['icon'] }}"></i>
                        </div>
                        <p class="imaging-summary-label">
                            {{ $trImaging($settings['label']) }}
                            ({{ $settings['short'] }})
                        </p>
                        <p class="imaging-summary-value">
                            @if ($result?->{$field} !== null)
                                {{ number_format((float) $result->{$field}, 2) }}
                                <span class="imaging-summary-unit">
                                    {{ $settings['unit'] }}
                                </span>
                            @else
                                <span class="fs-6">{{ $trImaging('Not recorded') }}</span>
                            @endif
                        </p>
                        <div class="small text-secondary mt-2">
                            {{ $result?->assessment_date?->copy()->locale(app()->getLocale())->translatedFormat('d M Y')
                ?? $trImaging('No assessment date recorded') }}
                        </div>
                    </section>
                </div>
            @endforeach
        </div>

        <nav class="imaging-navigation" aria-label="{{ $trImaging('Imaging assessment sections') }}">
            <div class="d-flex flex-wrap gap-2">
                <a href="#imaging-report">
                    <i class="bi bi-clipboard2-data"></i>
                    {{ $trImaging('Elastography Report') }}
                </a>
                <a href="#imaging-grades">
                    <i class="bi bi-list-check"></i>
                    {{ $trImaging('Fibrosis & Steatosis') }}
                </a>
                <a href="#imaging-comparison">
                    <i class="bi bi-graph-up"></i>
                    {{ $trImaging('Baseline Comparison') }}
                </a>
            </div>
        </nav>

        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <strong>{{ $trImaging('Please correct the following errors:') }}</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="imaging-notice">
            <i class="bi bi-info-circle"></i>
            <div>
                <strong>{{ $trImaging('Imaging Recording Instructions') }}</strong>
                <p class="mb-0 mt-1">
                    {{ $trImaging('Enter the findings from the original imaging report. Record LiSA and CAP only in their corresponding fields. Leave unavailable measurements blank. Select fibrosis stages and steatosis grades as reported by the clinician or imaging report.') }}
                </p>
            </div>
        </div>

        <section class="imaging-card" id="imaging-report">
            <header class="imaging-card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="imaging-card-icon">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                    <div>
                        <h2>{{ $trImaging('Elastography Report') }}</h2>
                        <p class="small text-secondary mb-0">
                            {{ $trImaging('Record imaging measurements and reported stages.') }}
                        </p>
                    </div>
                </div>
            </header>

            <form method="POST" action="{{ route('patients.visits.elastography.update', [$patient, $studyVisit]) }}">
                @csrf
                @method('PUT')
                @if (!$canEditImaging)

                    <div class="alert alert-info mx-3 mt-3">

                        <i class="bi bi-lock me-1"></i>

                        @if ($studyVisit->visited_at)

                                {{ $isBn
                            ? 'এই ভিজিট সম্পন্ন হয়েছে। তথ্য পরিবর্তন করা যাবে না।'
                            : 'This visit is completed. Imaging results are locked.' }}

                        @else

                                {{ $isBn
                            ? 'আপনি শুধুমাত্র ইমেজিং ফলাফল দেখতে পারবেন।'
                            : 'You have read-only access to imaging results.' }}

                        @endif

                    </div>

                @endif

                <div class="imaging-card-body">
                    <h3 class="imaging-section-title">
                        <i class="bi bi-calendar-event me-2"></i>
                        {{ $trImaging('Assessment Information') }}
                    </h3>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="assessment_date" class="form-label">
                                {{ $trImaging('Imaging Assessment Date') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input id="assessment_date" name="assessment_date" @disabled(!$canEditImaging) type="date"
                                class="form-control @error('assessment_date') is-invalid @enderror"
                                value="{{ old('assessment_date', $result?->assessment_date?->format('Y-m-d')) }}"
                                max="{{ today()->toDateString() }}" required>
                            @error('assessment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h3 class="imaging-section-title">
                        <i class="bi bi-activity me-2"></i>
                        {{ $trImaging('Liver Imaging Measurements') }}
                    </h3>

                    <div class="row g-3 mb-4">
                        @foreach ($measurements as $field => $settings)
                                        <div class="col-md-6 col-xl-4">
                                            <div class="imaging-measurement">
                                                <div class="imaging-measurement-icon">
                                                    <i class="bi bi-{{ $settings['icon'] }}"></i>
                                                </div>
                                                <label for="{{ $field }}" class="form-label">
                                                    {{ $trImaging($settings['label']) }}
                                                </label>
                                                <div class="input-group">
                                                    <input id="{{ $field }}" name="{{ $field }}"
    @disabled(!$canEditImaging)
type="number" step="0.01" min="0.01"
                                                        max="999999.99" class="form-control @error($field) is-invalid @enderror"
                                                        value="{{ old($field, $result?->{$field}) }}"
                                                        placeholder="{{ $trImaging('Enter value') }}" aria-describedby="{{ $field }}-unit">
                                                    <span class="input-group-text" id="{{ $field }}-unit">
                                                        {{ $settings['unit'] }}
                                                    </span>
                                                    @error($field)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="form-text">
                                                    {{ $isBn
                            ? 'রিপোর্টে উল্লেখিত ' . $settings['short'] . ' মান লিখুন।'
                            : 'Record the reported ' . $settings['short'] . ' value.' }}
                                                </div>
                                            </div>
                                        </div>
                        @endforeach
                    </div>

                    <div id="imaging-grades" style="scroll-margin-top:100px;">
                        <h3 class="imaging-section-title">
                            <i class="bi bi-list-check me-2"></i>
                            {{ $trImaging('Fibrosis & Steatosis Classification') }}
                        </h3>

                        <div class="row g-3 mb-4">
                            @foreach ($grades as $field => $settings)
                                @php
                                    $saved = $result?->{$field};
                                    $selected = old($field, $saved);
                                @endphp

                                <div class="col-md-6">
                                    <div class="imaging-grade-card">
                                        <h3>{{ $trImaging($settings['label']) }}</h3>

                                        <div class="imaging-grade-options" aria-hidden="true">
                                            @foreach ($settings['options'] as $option)
                                                <span>{{ $option }}</span>
                                            @endforeach
                                        </div>

                                        <label for="{{ $field }}" class="form-label">
                                            {{ $trImaging('Select reported classification') }}
                                        </label>

                                        <select id="{{ $field }}" name="{{ $field }}"
    @disabled(!$canEditImaging)
                                            class="form-select @error($field) is-invalid @enderror">

                                            <option value="" @selected($selected === null || $selected === '')>
                                                {{ $trImaging('Not recorded') }}
                                            </option>

                                            @if (
                                                    $saved !== null && $saved !== ''
                                                    && !in_array($saved, $settings['options'], true)
                                                )
                                                <option value="{{ $saved }}" @selected($selected === $saved)>
                                                    {{ $saved }} — {{ $trImaging('previously recorded') }}
                                                </option>
                                            @endif

                                            @foreach ($settings['options'] as $option)
                                                <option value="{{ $option }}" @selected($selected === $option)>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error($field)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <div class="form-text">
                                            {{ $trImaging('Select the classification documented in the imaging report.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <h3 class="imaging-section-title">
                        <i class="bi bi-journal-text me-2"></i>
                        {{ $trImaging('Additional Report Notes') }}
                    </h3>

                    <label for="notes" class="form-label">
                        {{ $trImaging('Report Notes') }}
                    </label>
                   <textarea id="notes" name="notes" rows="4" maxlength="10000"
    @disabled(!$canEditImaging)
                        class="form-control @error('notes') is-invalid @enderror"
                        placeholder="{{ $trImaging('Enter relevant imaging report observations') }}">{{ old('notes', $result?->notes) }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="imaging-footer">
                    <span class="small text-secondary">
                        <span class="text-danger">*</span>
                        {{ $trImaging('Required fields') }}
                    </span>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>
                            {{ $trImaging('Cancel') }}
                        </a>
                       @if ($canEditImaging)

    <button type="submit" class="btn imaging-save">
        <i class="bi bi-check-circle me-1"></i>
        {{ $trImaging('Save Elastography Results') }}
    </button>

@endif
                    </div>
                </div>
            </form>
        </section>

        <section class="imaging-card" id="imaging-comparison">
            <header class="imaging-card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="imaging-card-icon"><i class="bi bi-graph-up"></i></div>
                    <div>
                        <h2>{{ $trImaging('Baseline–12 Months Comparison') }}</h2>
                        <p class="small text-secondary mb-0">
                            {{ $trImaging('Review recorded changes between study assessments.') }}
                        </p>
                    </div>
                </div>
            </header>

            <div class="imaging-card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="imaging-date-card">
                            <small>
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $trImaging('Baseline Assessment') }}
                            </small>
                            <strong>
                                {{ $baseline?->assessment_date?->copy()->locale(app()->getLocale())->translatedFormat('d M Y')
        ?? $trImaging('Not recorded') }}
                            </strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="imaging-date-card">
                            <small>
                                <i class="bi bi-calendar2-check me-1"></i>
                                {{ $trImaging('12-Month Assessment') }}
                            </small>
                            <strong>
                                {{ $month12?->assessment_date?->copy()->locale(app()->getLocale())->translatedFormat('d M Y')
        ?? $trImaging('Not recorded') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover imaging-table">
                        <thead>
                            <tr>
                                @foreach (['Measurement', 'Baseline', '12 Months', 'Change'] as $heading)
                                    <th scope="col">{{ $trImaging($heading) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($comparison as $row)
                                <tr>
                                    <th scope="row">{{ $trImaging($row['label']) }}</th>
                                    <td>{{ $row['baseline'] ?? $trImaging('Not recorded') }}</td>
                                    <td>{{ $row['month12'] ?? $trImaging('Not recorded') }}</td>
                                    <td>
                                        <span class="imaging-change">{{ $row['change'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        {{ $trImaging('No comparison data available.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="imaging-comparison-note">
                    <strong>
                        <i class="bi bi-info-circle me-1"></i>
                        {{ $trImaging('Comparison Notes') }}
                    </strong>
                    <p class="mb-0 mt-2">
                        {{ $trImaging('Numeric change = 12-month value minus baseline value. Stage and grade changes describe their recorded order. Clinical interpretation requires review.') }}
                    </p>
                </div>
            </div>
        </section>

        <div class="small text-secondary text-center py-3">
            <i class="bi bi-shield-lock me-1"></i>
            {{ $trImaging('Confidential imaging information — authorized access only.') }}
        </div>
    </div>
@endsection