@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'ক্লিনিক্যাল সতর্কতা' : 'Clinical Alerts')

@push('styles')
    <style>
        /* ========================================
           CLINICAL ALERTS PAGE
        ======================================== */

        .alerts-page {
            color: #23384d;
            font-size: 14px;
        }

        /* Page heading */

        .alerts-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .alerts-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px;
        }

        .alerts-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #176da3;
            margin-bottom: 8px;
        }

        /* Patient identity banner */

        .alerts-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #ffffff;
            margin-bottom: 24px;
        }

        .alerts-avatar {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .15);
            border-radius: 14px;
            font-size: 28px;
            font-weight: 700;
        }

        .alerts-banner h2 {
            color: #ffffff;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .alerts-patient-code {
            font-size: 12px;
            color: #c5dce9;
            line-height: 1.8;
        }

        .alerts-visit {
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 9px;
            padding: 12px 18px;
        }

        .alerts-visit small {
            display: block;
            color: #c5dce9;
            font-size: 11px;
            margin-bottom: 5px;
        }

        /* Alert statistics */

        .alerts-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
        }

        .alerts-stat-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 10px;
            font-size: 22px;
        }

        .alerts-stat-icon.red {
            background: #fceaea;
            color: #ac3838;
        }

        .alerts-stat-icon.green {
            background: #e7f4ed;
            color: #246d46;
        }

        .alerts-stat-icon.gray {
            background: #edf1f5;
            color: #64748b;
        }

        .alerts-stat-label {
            color: #607387;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .alerts-stat-value {
            color: #0f2a43;
            font-size: 29px;
            font-weight: 700;
            line-height: 1.2;
            margin: 0;
        }

        /* Main content cards */

        .alerts-card {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
            margin-bottom: 24px;
            scroll-margin-top: 100px;
        }

        .alerts-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid #e0e9ef;
        }

        .alerts-card-icon {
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

        .alerts-card-icon.red {
            background: #fceaea;
            color: #ac3838;
        }

        .alerts-card-header h2 {
            color: #0f2a43;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .alerts-card-body {
            padding: 25px;
        }

        /* Information notice */

        .alerts-notice {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 18px;
            background: #fff8e9;
            border: 1px solid #efdfb8;
            border-left: 4px solid #b8770d;
            border-radius: 9px;
            margin-bottom: 24px;
            color: #77551b;
            font-size: 12px;
            line-height: 1.8;
        }

        .alerts-notice i {
            font-size: 22px;
        }

        /* Navigation */

        .alerts-navigation {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .alerts-navigation a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            background: #eef4f9;
            color: #315d7d;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .alerts-navigation a:hover {
            background: #eaf3fb;
            color: #176da3;
        }

        /* Form fields */

        .alerts-page .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 9px;
        }

        .alerts-page .form-control {
            min-height: 46px;
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 13px;
            color: #23384d;
        }

        .alerts-page .form-control:focus {
            border-color: #176da3;
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
        }

        .alerts-page .form-control.is-invalid {
            border-color: #c54848;
        }

        .alerts-page textarea.form-control {
            min-height: 110px;
            resize: vertical;
            line-height: 1.8;
        }

        .alerts-page .form-text {
            font-size: 11px;
            line-height: 1.7;
            color: #607387;
        }

        .alerts-page .invalid-feedback {
            font-size: 12px;
        }

        /* Buttons */

        .alerts-page .btn {
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .alerts-page .btn-sm {
            padding: 8px 13px;
            font-size: 12px;
        }

        .alerts-create {
            background: #b83e3e;
            border: 1px solid #b83e3e;
            color: #ffffff;
        }

        .alerts-create:hover {
            background: #992f2f;
            border-color: #992f2f;
            color: #ffffff;
        }

        .alerts-resolve {
            background: #24774b;
            border: 1px solid #24774b;
            color: #ffffff;
        }

        .alerts-resolve:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: #ffffff;
        }

        .alerts-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: #f8fafc;
            border-top: 1px solid #e0e9ef;
            border-radius: 0 0 14px 14px;
            padding: 22px 25px;
        }

        /* Alert status indicators */

        .alerts-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .alerts-status-open {
            background: #fceaea;
            color: #ac3838;
        }

        .alerts-status-resolved {
            background: #e7f4ed;
            color: #246d46;
        }

        .alerts-status-unknown {
            background: #edf1f5;
            color: #64748b;
        }

        .alerts-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* Individual recorded alerts */

        .alerts-record {
            background: #ffffff;
            border: 1px solid #e0e9ef;
            border-left: 4px solid #94a3b8;
            border-radius: 11px;
            padding: 22px;
            margin-bottom: 20px;
        }

        .alerts-record:last-child {
            margin-bottom: 0;
        }

        .alerts-record.open {
            border-left-color: #c54848;
        }

        .alerts-record.resolved {
            border-left-color: #24774b;
        }

        .alerts-record-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .alerts-record-header h3 {
            color: #0f2a43;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .alerts-message {
            background: #f8fafc;
            border: 1px solid #e0e9ef;
            border-radius: 9px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .alerts-message-label {
            color: #607387;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .alerts-message-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            color: #23384d;
            font-size: 13px;
            line-height: 1.8;
        }

        /* Resolution form */

        .alerts-resolution-panel {
            background: #f8fafc;
            border: 1px solid #e0e9ef;
            border-radius: 10px;
            padding: 20px;
        }

        .alerts-resolution-panel h4 {
            color: #0f2a43;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        /* Resolved alert details */

        .alerts-resolved-panel {
            background: #edf7f0;
            border: 1px solid #d4e9db;
            border-radius: 10px;
            padding: 20px;
        }

        .alerts-resolved-panel h4 {
            color: #246d46;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .alerts-count {
            background: #eaf3fb;
            color: #176da3;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        /* Empty state */

        .alerts-empty {
            text-align: center;
            padding: 45px 20px;
            color: #607387;
        }

        .alerts-empty-icon {
            display: grid;
            place-items: center;
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            background: #edf3f8;
            color: #8ca7bd;
            border-radius: 50%;
            font-size: 32px;
        }

        .alerts-empty h3 {
            color: #0f2a43;
            font-size: 17px;
            font-weight: 700;
        }

        /* Responsive design */

        @media (max-width: 767px) {

            .alerts-header h1 {
                font-size: 24px;
            }

            .alerts-banner,
            .alerts-card-header,
            .alerts-card-body,
            .alerts-record,
            .alerts-form-footer {
                padding: 18px;
            }

            .alerts-visit {
                width: 100%;
            }

        }
    </style>
@endpush

@section('content')

    @php

        $alertBn = app()->getLocale() === 'bn';
        $canManageAlerts = auth()->user()?->can(
            'manage-clinical-alerts'
        ) ?? false;

        $alertLabels = [
            'Clinical Alerts' => 'ক্লিনিক্যাল সতর্কতা',
            'Baseline' => 'প্রাথমিক ভিজিট',
            '3 Months' => '৩ মাস',
            '6 Months' => '৬ মাস',
            '12 Months' => '১২ মাস',

            'Recorded Alerts' => 'নথিভুক্ত সতর্কতা',
            'Open Alerts' => 'অমীমাংসিত সতর্কতা',
            'Resolved Alerts' => 'সমাধানকৃত সতর্কতা',
            'Unknown Status' => 'অজানা অবস্থা',

            'CLINICAL WORKSPACE / ALERT MANAGEMENT' =>
                'ক্লিনিক্যাল কার্যক্ষেত্র / সতর্কতা ব্যবস্থাপনা',

            'Record, review and resolve patient-related clinical alerts.' =>
                'রোগী সম্পর্কিত ক্লিনিক্যাল সতর্কতা নথিভুক্ত, পর্যালোচনা ও সমাধান করুন।',

            'Back to Patient Profile' =>
                'রোগীর প্রোফাইলে ফিরে যান',

            'Study Code' => 'গবেষণা কোড',
            'Patient ID' => 'রোগীর আইডি',
            'Study Visit' => 'গবেষণা ভিজিট',

            'Clinical alert sections' =>
                'ক্লিনিক্যাল সতর্কতার বিভাগসমূহ',

            'Create Clinical Alert' =>
                'ক্লিনিক্যাল সতর্কতা তৈরি করুন',

            'Open Clinical Alerts' =>
                'অমীমাংসিত ক্লিনিক্যাল সতর্কতা',

            'Review the recorded information and document the appropriate resolution after clinical review.' =>
                'নথিভুক্ত তথ্য পর্যালোচনা করুন এবং ক্লিনিক্যাল পর্যালোচনার পর যথাযথ সমাধান নথিভুক্ত করুন।',

            'Please correct the following errors:' =>
                'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',

            'Document a clinical concern that requires review.' =>
                'পর্যালোচনা প্রয়োজন এমন ক্লিনিক্যাল উদ্বেগ নথিভুক্ত করুন।',

            'Alert Category' => 'সতর্কতার ধরন',

            'Enter clinical alert category' =>
                'ক্লিনিক্যাল সতর্কতার ধরন লিখুন',

            'Enter a brief category describing the recorded concern.' =>
                'নথিভুক্ত উদ্বেগের সংক্ষিপ্ত ধরন লিখুন।',

            'Alert Details' => 'সতর্কতার বিস্তারিত',

            'Describe the clinical concern and relevant findings' =>
                'ক্লিনিক্যাল উদ্বেগ ও প্রাসঙ্গিক পর্যবেক্ষণ বর্ণনা করুন',

            'Record the relevant clinical findings and reason for creating the alert.' =>
                'প্রাসঙ্গিক ক্লিনিক্যাল পর্যবেক্ষণ ও সতর্কতা তৈরির কারণ নথিভুক্ত করুন।',

            'Required fields' => 'আবশ্যিক তথ্য',
            'Clear Form' => 'ফর্ম পরিষ্কার করুন',

            'Save Clinical Alert' =>
                'ক্লিনিক্যাল সতর্কতা সংরক্ষণ করুন',

            'Recorded Clinical Alerts' =>
                'নথিভুক্ত ক্লিনিক্যাল সতর্কতা',

            'Review alert details and resolution history.' =>
                'সতর্কতার বিস্তারিত ও সমাধানের ইতিহাস পর্যালোচনা করুন।',

            'Alerts' => 'সতর্কতা',
            'Open' => 'অমীমাংসিত',
            'Resolved' => 'সমাধানকৃত',
            'Status not recorded' => 'অবস্থা নথিভুক্ত নয়',
            'Uncategorized' => 'শ্রেণিবদ্ধ নয়',
            'Created by:' => 'তৈরি করেছেন:',
            'Unavailable' => 'অনুপলব্ধ',
            'Not recorded' => 'নথিভুক্ত নয়',

            'Clinical Alert Details' =>
                'ক্লিনিক্যাল সতর্কতার বিস্তারিত',

            'Resolve Clinical Alert' =>
                'ক্লিনিক্যাল সতর্কতার সমাধান করুন',

            'Document the review and action taken before marking this alert as resolved.' =>
                'সতর্কতাটি সমাধানকৃত হিসেবে চিহ্নিত করার আগে পর্যালোচনা ও গৃহীত ব্যবস্থা নথিভুক্ত করুন।',

            'Mark this alert as resolved?' =>
                'এই সতর্কতাটি সমাধানকৃত হিসেবে চিহ্নিত করবেন?',

            'Resolution Notes' => 'সমাধানের নোট',

            'Document the clinical review and action taken' =>
                'ক্লিনিক্যাল পর্যালোচনা ও গৃহীত ব্যবস্থা নথিভুক্ত করুন',

            'Resolution notes are required.' =>
                'সমাধানের নোট আবশ্যক।',

            'Mark Resolved' =>
                'সমাধানকৃত হিসেবে চিহ্নিত করুন',

            'Alert Resolution Record' =>
                'সতর্কতা সমাধানের রেকর্ড',

            'Resolved By' => 'সমাধান করেছেন',
            'Resolution Date' => 'সমাধানের তারিখ',

            'No resolution notes recorded.' =>
                'কোনো সমাধানের নোট নথিভুক্ত নেই।',

            'No Clinical Alerts Recorded' =>
                'কোনো ক্লিনিক্যাল সতর্কতা নথিভুক্ত নেই',

            'No clinical alerts have been recorded for this study visit.' =>
                'এই গবেষণা ভিজিটের কোনো ক্লিনিক্যাল সতর্কতা নথিভুক্ত করা হয়নি।',

            'This does not confirm the absence of clinical concerns.' =>
                'এর অর্থ এই নয় যে কোনো ক্লিনিক্যাল উদ্বেগ নেই।',

            'Create First Alert' =>
                'প্রথম সতর্কতা তৈরি করুন',

            'Confidential clinical information — authorized access only.' =>
                'গোপনীয় ক্লিনিক্যাল তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
        ];

        $trAlert = static fn(string $label): string =>
            $alertBn ? ($alertLabels[$label] ?? $label) : $label;

        $timePoints = [
            'baseline' => $trAlert('Baseline'),
            'month_3' => $trAlert('3 Months'),
            'month_6' => $trAlert('6 Months'),
            'month_12' => $trAlert('12 Months'),
        ];

        $alertCollection = collect($alerts);

        $openCount = $alertCollection
            ->where('status', 'open')
            ->count();

        $resolvedCount = $alertCollection
            ->where('status', 'resolved')
            ->count();

        $unknownCount = $alertCollection
            ->filter(
                fn($alert) =>
                    !in_array($alert->status, ['open', 'resolved'], true)
            )->count();

        $statistics = [

            [
                'label' => $trAlert('Recorded Alerts'),
                'value' => $alertCollection->count(),
                'icon' => 'bell',
                'color' => 'blue',
            ],

            [
                'label' => $trAlert('Open Alerts'),
                'value' => $openCount,
                'icon' => 'exclamation-triangle',
                'color' => 'red',
            ],

            [
                'label' => $trAlert('Resolved Alerts'),
                'value' => $resolvedCount,
                'icon' => 'check-circle',
                'color' => 'green',
            ],

            [
                'label' => $trAlert('Unknown Status'),
                'value' => $unknownCount,
                'icon' => 'question-circle',
                'color' => 'gray',
            ],

        ];

    @endphp

    <div class="alerts-page">

        {{-- Page heading --}}

        <header class="alerts-header">

            <div>

                <p class="alerts-eyebrow">

                    {{ $trAlert('CLINICAL WORKSPACE / ALERT MANAGEMENT') }}

                </p>

                <h1>{{ $trAlert('Clinical Alerts') }}</h1>

                <p class="text-secondary mb-0">

                    {{ $trAlert('Record, review and resolve patient-related clinical alerts.') }}

                </p>

            </div>

            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                {{ $trAlert('Back to Patient Profile') }}

            </a>

        </header>

        {{-- Patient identity and study visit --}}

        <section class="alerts-banner">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3">

                    <div class="alerts-avatar">

                        {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                    </div>

                    <div>

                        <h2>{{ $patient->full_name }}</h2>

                        <div class="alerts-patient-code">

                            {{ $trAlert('Study Code') }}: {{ $patient->study_code }}

                        </div>

                        <div class="alerts-patient-code">

                            {{ $trAlert('Patient ID') }}: #{{ $patient->patient_id }}

                        </div>

                    </div>

                </div>

                <div class="alerts-visit">

                    <small>

                        <i class="bi bi-calendar-event me-1"></i>

                        {{ $trAlert('Study Visit') }}

                    </small>

                    <strong>

                        {{ $timePoints[$studyVisit->time_point]
        ?? $studyVisit->time_point }}

                    </strong>

                </div>

            </div>

        </section>

        {{-- Alert statistics --}}

        <div class="row g-3 mb-4">

            @foreach ($statistics as $stat)

                <div class="col-sm-6 col-xl-3">

                    <section class="alerts-stat">

                        <div class="alerts-stat-icon {{ $stat['color'] }}">

                            <i class="bi bi-{{ $stat['icon'] }}"></i>

                        </div>

                        <div>

                            <p class="alerts-stat-label">

                                {{ $stat['label'] }}

                            </p>

                            <p class="alerts-stat-value">

                                {{ $stat['value'] }}

                            </p>

                        </div>

                    </section>

                </div>

            @endforeach

        </div>

        {{-- Internal navigation --}}

        <nav class="alerts-navigation" aria-label="{{ $trAlert('Clinical alert sections') }}">

            <div class="d-flex flex-wrap gap-2">

                @if ($canManageAlerts)

                    <a href="#create-alert">

                        <i class="bi bi-plus-circle"></i>

                        {{ $trAlert('Create Clinical Alert') }}

                    </a>

                @endif

                <a href="#recorded-alerts">

                    <i class="bi bi-bell"></i>

                    {{ $trAlert('Recorded Alerts') }}

                </a>

            </div>

        </nav>

        {{-- Open alert notification --}}

        @if ($openCount > 0)

            <div class="alerts-notice">

                <i class="bi bi-exclamation-triangle"></i>

                <div>

                    <strong>{{ $trAlert('Open Clinical Alerts') }}</strong>

                    <p class="mb-0 mt-1">

                        @if ($alertBn)
                            প্রদর্শিত ভিজিট রেকর্ডে {{ $openCount }}টি অমীমাংসিত ক্লিনিক্যাল সতর্কতা রয়েছে।
                        @else
                            There are {{ $openCount }} open
                            clinical {{ $openCount === 1 ? 'alert' : 'alerts' }}
                            in the displayed visit records.
                        @endif

                        {{ $trAlert('Review the recorded information and document the appropriate resolution after clinical review.') }}

                    </p>

                </div>

            </div>

        @endif

        {{-- Validation errors --}}

        @if ($errors->any())

            <div class="alert alert-danger mb-4" role="alert">

                <strong>{{ $trAlert('Please correct the following errors:') }}</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Create clinical alert form --}}
        @if ($canManageAlerts)

        <section class="alerts-card" id="create-alert">

            <header class="alerts-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="alerts-card-icon red">

                        <i class="bi bi-bell"></i>

                    </div>

                    <div>

                        <h2>{{ $trAlert('Create Clinical Alert') }}</h2>

                        <p class="small text-secondary mb-0">

                            {{ $trAlert('Document a clinical concern that requires review.') }}

                        </p>

                    </div>

                </div>

            </header>

            <form method="POST" action="{{ route('patients.visits.alerts.store', [$patient, $studyVisit]) }}">

                @csrf

                <div class="alerts-card-body">

                    <div class="row g-4">

                        {{-- Alert category --}}

                        <div class="col-md-6">

                            <label for="alert_type" class="form-label">

                                {{ $trAlert('Alert Category') }}

                                <span class="text-danger">*</span>

                            </label>

                            <input id="alert_type" name="alert_type" type="text" maxlength="100"
                                class="form-control @error('alert_type') is-invalid @enderror"
                                value="{{ old('alert_type') }}"
                                placeholder="{{ $trAlert('Enter clinical alert category') }}" required>

                            @error('alert_type')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="form-text">

                                {{ $trAlert('Enter a brief category describing the recorded concern.') }}

                            </div>

                        </div>

                        {{-- Alert details --}}

                        <div class="col-12">

                            <label for="message" class="form-label">

                                {{ $trAlert('Alert Details') }}

                                <span class="text-danger">*</span>

                            </label>

                            <textarea id="message" name="message" rows="4" maxlength="10000"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="{{ $trAlert('Describe the clinical concern and relevant findings') }}"
                                required>{{ old('message') }}</textarea>

                            @error('message')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="form-text">

                                {{ $trAlert('Record the relevant clinical findings and reason for creating the alert.') }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Form action buttons --}}

                <div class="alerts-form-footer">

                    <span class="small text-secondary">

                        <span class="text-danger">*</span>

                        {{ $trAlert('Required fields') }}

                    </span>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('patients.visits.alerts.index', [$patient, $studyVisit]) }}"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>

                            {{ $trAlert('Clear Form') }}

                        </a>

                        <button type="submit" class="btn alerts-create">

                            <i class="bi bi-bell me-1"></i>

                            {{ $trAlert('Save Clinical Alert') }}

                        </button>

                    </div>

                </div>

            </form>

        </section>
        @else

    <div class="alert alert-info mb-4">

        <i class="bi bi-lock me-1"></i>

        {{ $alertBn
            ? 'আপনি শুধুমাত্র ক্লিনিক্যাল সতর্কতার তথ্য দেখতে পারবেন।'
            : 'You have read-only access to clinical alerts.' }}

    </div>

@endif

        {{-- Recorded clinical alerts --}}

        <section class="alerts-card" id="recorded-alerts">

            <header class="alerts-card-header">

                <div class="d-flex align-items-center gap-3">

                    <div class="alerts-card-icon">

                        <i class="bi bi-clock-history"></i>

                    </div>

                    <div>

                        <h2>{{ $trAlert('Recorded Clinical Alerts') }}</h2>

                        <p class="small text-secondary mb-0">

                            {{ $trAlert('Review alert details and resolution history.') }}

                        </p>

                    </div>

                </div>

                <span class="alerts-count">

                    {{ $alertCollection->count() }} {{ $trAlert('Alerts') }}

                </span>

            </header>

            <div class="alerts-card-body">

                @forelse ($alerts as $alert)

                        @php

                            $statusClass = match ($alert->status) {
                                'open' => 'open',
                                'resolved' => 'resolved',
                                default => 'unknown',
                            };

                            $statusLabel = match ($alert->status) {
                                'open' => $trAlert('Open'),
                                'resolved' => $trAlert('Resolved'),
                                default => $trAlert('Status not recorded'),
                            };

                        @endphp

                        <article class="alerts-record {{ $statusClass }}">

                            {{-- Alert heading --}}

                            <header class="alerts-record-header">

                                <div>

                                    <h3>

                                        <i class="bi bi-bell me-1"></i>

                                        {{ $alert->alert_type ?? $trAlert('Uncategorized') }}

                                    </h3>

                                    <p class="small text-secondary mb-1">

                                        <i class="bi bi-person me-1"></i>

                                        {{ $trAlert('Created by:') }}

                                        {{ $alert->recordedBy?->name
                    ?? $trAlert('Unavailable') }}

                                    </p>

                                    <p class="small text-secondary mb-0">

                                        <i class="bi bi-clock me-1"></i>

                                        {{ $alert->created_at?->format('d M Y H:i')
                    ?? $trAlert('Not recorded') }}

                                    </p>

                                </div>

                                <span class="alerts-status alerts-status-{{ $statusClass }}">

                                    <span class="alerts-status-dot"></span>

                                    {{ $statusLabel }}

                                </span>

                            </header>

                            {{-- Alert details --}}

                            <div class="alerts-message">

                                <div class="alerts-message-label">

                                    {{ $trAlert('Clinical Alert Details') }}

                                </div>

                                <div class="alerts-message-text">{{ $alert->message }}</div>

                            </div>

                            {{-- Open alert resolution form --}}

                           @if ($alert->status === 'open' && $canManageAlerts)

                                <div class="alerts-resolution-panel">

                                    <h4>

                                        <i class="bi bi-clipboard2-check me-1"></i>

                                        {{ $trAlert('Resolve Clinical Alert') }}

                                    </h4>

                                    <p class="small text-secondary">

                                        {{ $trAlert('Document the review and action taken before marking this alert as resolved.') }}

                                    </p>

                                    <form method="POST"
                                        action="{{ route('patients.visits.alerts.resolve', [$patient, $studyVisit, $alert]) }}"
                                        data-confirm-message="{{ $trAlert('Mark this alert as resolved?') }}"
                                        onsubmit="return confirm(this.dataset.confirmMessage);">

                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-3">

                                            <label for="resolution_{{ $alert->id }}" class="form-label">

                                                {{ $trAlert('Resolution Notes') }}

                                                <span class="text-danger">*</span>

                                            </label>

                                            <textarea id="resolution_{{ $alert->id }}" name="resolution_notes" rows="3"
                                                maxlength="10000" class="form-control"
                                                placeholder="{{ $trAlert('Document the clinical review and action taken') }}"
                                                required></textarea>

                                            <div class="form-text">

                                                {{ $trAlert('Resolution notes are required.') }}

                                            </div>

                                        </div>

                                        <button type="submit" class="btn btn-sm alerts-resolve">

                                            <i class="bi bi-check-circle me-1"></i>

                                            {{ $trAlert('Mark Resolved') }}

                                        </button>

                                    </form>

                                </div>

                                {{-- Previously resolved alert --}}

                            @elseif ($alert->status === 'resolved')

                                    <div class="alerts-resolved-panel">

                                        <h4>

                                            <i class="bi bi-check-circle-fill me-1"></i>

                                            {{ $trAlert('Alert Resolution Record') }}

                                        </h4>

                                        <div class="row g-3 mb-3">

                                            <div class="col-md-6">

                                                <div class="small text-secondary mb-1">

                                                    {{ $trAlert('Resolved By') }}

                                                </div>

                                                <div class="fw-semibold">

                                                    {{ $alert->resolvedBy?->name
                                ?? $trAlert('Unavailable') }}

                                                </div>

                                            </div>

                                            <div class="col-md-6">

                                                <div class="small text-secondary mb-1">

                                                    {{ $trAlert('Resolution Date') }}

                                                </div>

                                                <div class="fw-semibold">

                                                    {{ $alert->resolved_at?->format('d M Y H:i')
                                ?? $trAlert('Not recorded') }}

                                                </div>

                                            </div>

                                        </div>

                                        <div class="border-top pt-3">

                                            <div class="alerts-message-label">

                                                {{ $trAlert('Resolution Notes') }}

                                            </div>

                                            <div class="alerts-message-text">
                                                {{ $alert->resolution_notes ?? $trAlert('No resolution notes recorded.') }}</div>

                                        </div>

                                    </div>

                            @endif

                        </article>

                @empty

                    <div class="alerts-empty">

                        <div class="alerts-empty-icon">

                            <i class="bi bi-bell"></i>

                        </div>

                        <h3>{{ $trAlert('No Clinical Alerts Recorded') }}</h3>

                        <p>

                            {{ $trAlert('No clinical alerts have been recorded for this study visit.') }}

                            {{ $trAlert('This does not confirm the absence of clinical concerns.') }}

                        </p>

@if ($canManageAlerts)

    <a href="#create-alert"
       class="btn btn-outline-primary">

        <i class="bi bi-plus-circle me-1"></i>

        {{ $trAlert('Create First Alert') }}

    </a>

@endif

                    </div>

                @endforelse

            </div>

        </section>

        {{-- Confidentiality notice --}}

        <div class="small text-secondary text-center py-3">

            <i class="bi bi-shield-lock me-1"></i>

            {{ $trAlert('Confidential clinical information — authorized access only.') }}

        </div>

    </div>

@endsection