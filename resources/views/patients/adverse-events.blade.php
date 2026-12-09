@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'প্রতিকূল ঘটনা ও নিরাপত্তা মূল্যায়ন'
    : 'Adverse Events & Safety Assessment')

@push('styles')
<style>

    /* ========================================
       ADVERSE EVENTS & SAFETY ASSESSMENT
    ======================================== */

    .safety-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .safety-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .safety-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .safety-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .safety-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        padding: 26px;
        border-radius: 14px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .safety-avatar {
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

    .safety-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .safety-patient-code {
        color: #c5dce9;
        font-size: 12px;
        line-height: 1.8;
    }

    .safety-visit {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;
        padding: 12px 18px;
    }

    .safety-visit small {
        display: block;
        color: #c5dce9;
        font-size: 11px;
        margin-bottom: 5px;
    }

    /* Statistic cards */

    .safety-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .safety-stat-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 22px;
    }

    .safety-stat-icon.red {
        background: #fceaea;
        color: #ac3838;
    }

    .safety-stat-icon.teal {
        background: #e3f4f1;
        color: #168477;
    }

    .safety-stat-icon.amber {
        background: #fff3da;
        color: #83570a;
    }

    .safety-stat-label {
        color: #607387;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .safety-stat-value {
        color: #0f2a43;
        font-size: 29px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0;
    }

    /* Common content cards */

    .safety-card,
    .safety-page .card {
        background: #ffffff;
        border: 1px solid #e0e9ef !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
    }

    .safety-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .safety-card-icon {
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

    .safety-card-icon.red {
        background: #fceaea;
        color: #ac3838;
    }

    .safety-card-header h2 {
        color: #0f2a43;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .safety-card-body {
        padding: 25px;
    }

    /* Navigation */

    .safety-navigation {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .safety-navigation a {
        display: flex;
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

    .safety-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    .safety-anchor {
        scroll-margin-top: 100px;
    }

    /* Information notice */

    .safety-notice {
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

    .safety-notice i {
        font-size: 22px;
    }

    /* Form sections */

    .safety-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #176da3;
        border-bottom: 1px solid #e0e9ef;
        padding-bottom: 14px;
        margin-bottom: 20px;
    }

    .safety-page .form-label {
        font-size: 13px;
        color: #334155;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .safety-page .form-control,
    .safety-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        color: #23384d;
    }

    .safety-page .form-select {
        padding-right: 35px;
    }

    .safety-page .form-control:focus,
    .safety-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .safety-page textarea.form-control {
        min-height: 105px;
        resize: vertical;
    }

    .safety-page .is-invalid {
        border-color: #c54848;
    }

    .safety-page .invalid-feedback {
        font-size: 12px;
    }

    .safety-page .form-text {
        color: #607387;
        font-size: 11px;
        line-height: 1.7;
    }

    /* Event information panel */

    .safety-event-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        padding: 20px;
        margin-bottom: 25px;
    }

    /* Form action buttons */

    .safety-page .btn {
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .safety-page .btn-sm {
        padding: 7px 12px;
        font-size: 11px;
    }

    .safety-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .safety-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .safety-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 22px 25px;
        background: #f8fafc;
        border-top: 1px solid #e0e9ef;
        border-radius: 0 0 14px 14px;
    }

    /* Serious event indicators */

    .safety-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .safety-status-serious {
        background: #fceaea;
        color: #ac3838;
    }

    .safety-status-nonserious {
        background: #e3f4f1;
        color: #12695f;
    }

    .safety-status-unknown {
        background: #fff3da;
        color: #83570a;
    }

    /* Recorded event cards */

    .safety-record {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-left: 4px solid #94a3b8;
        border-radius: 11px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .safety-record:last-child {
        margin-bottom: 0;
    }

    .safety-record.serious {
        border-left-color: #c54848;
    }

    .safety-record.nonserious {
        border-left-color: #168477;
    }

    .safety-record.unknown {
        border-left-color: #b8770d;
    }

    .safety-record-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .safety-record-header h3 {
        font-size: 16px;
        color: #0f2a43;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .safety-description {
        padding: 17px;
        border: 1px solid #e0e9ef;
        border-radius: 8px;
        background: #f8fafc;
        margin-bottom: 18px;
    }

    .safety-detail-label {
        font-size: 12px;
        font-weight: 600;
        color: #607387;
        margin-bottom: 7px;
    }

    .safety-detail-value {
        color: #23384d;
        font-size: 13px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        line-height: 1.7;
    }

    .safety-record-detail {
        border-bottom: 1px solid #edf1f5;
        padding: 12px 0;
        height: 100%;
    }

    /* Empty state */

    .safety-empty {
        padding: 45px 20px;
        text-align: center;
        color: #607387;
    }

    .safety-empty-icon {
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        background: #edf3f8;
        border-radius: 50%;
        color: #8ca7bd;
        font-size: 33px;
    }

    .safety-empty h3 {
        color: #0f2a43;
        font-size: 17px;
        font-weight: 700;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .safety-header h1 {
            font-size: 24px;
        }

        .safety-banner,
        .safety-card-header,
        .safety-card-body,
        .safety-record,
        .safety-footer {
            padding: 18px;
        }

        .safety-visit {
            width: 100%;
        }

    }

html[lang="bn"] .safety-eyebrow {
    letter-spacing: .3px;
}

html[lang="bn"] .safety-page .form-label {
    line-height: 1.8;
}
</style>
@endpush

@section('content')
@php
    $eventBn = app()->getLocale() === 'bn';
    $canRecordEvent = auth()->user()?->can(
    'record-adverse-events'
) ?? false;

$canEditEvent = $canRecordEvent
    && $studyVisit->visited_at === null;

$canUseEventForm = $event
    ? $canEditEvent
    : $canRecordEvent;

    $eventLabels = [
        'CLINICAL WORKSPACE / PATIENT SAFETY' => 'ক্লিনিক্যাল কার্যক্ষেত্র / রোগীর নিরাপত্তা',
        'Adverse Events & Safety Assessment' => 'প্রতিকূল ঘটনা ও নিরাপত্তা মূল্যায়ন',
        'Record adverse events and review patient safety information.' => 'প্রতিকূল ঘটনা নথিভুক্ত ও রোগীর নিরাপত্তার তথ্য পর্যালোচনা করুন।',
        'Back to Patient Profile' => 'রোগীর প্রোফাইলে ফিরে যান',
        'Study Code' => 'গবেষণা কোড',
        'Patient ID' => 'রোগীর আইডি',
        'Study Visit' => 'গবেষণা ভিজিট',
        'Recorded Events' => 'নথিভুক্ত ঘটনা',
        'Serious Events' => 'গুরুতর ঘটনা',
        'Non-serious Events' => 'অগুরুতর ঘটনা',
        'Not Assessed / Unknown' => 'মূল্যায়ন করা হয়নি / অজানা',
        'Patient safety sections' => 'রোগীর নিরাপত্তা বিভাগসমূহ',
        'Safety Assessment' => 'নিরাপত্তা মূল্যায়ন',
        'Record Adverse Event' => 'প্রতিকূল ঘটনা নথিভুক্ত করুন',
        'Please correct the following errors:' => 'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',
        'Important Safety Recording Instructions' => 'নিরাপত্তার তথ্য নথিভুক্ত করার গুরুত্বপূর্ণ নির্দেশনা',
        "Record the reported event details and the clinician's assessment. Leave unavailable information blank. Do not classify an unassessed event as non-serious. Serious events require appropriate clinical review and reporting according to the study protocol." =>
            'রিপোর্টে উল্লেখিত ঘটনার বিস্তারিত ও চিকিৎসকের মূল্যায়ন নথিভুক্ত করুন। অনুপলব্ধ তথ্য খালি রাখুন। মূল্যায়ন না করা ঘটনাকে অগুরুতর হিসেবে শ্রেণিবদ্ধ করবেন না। গুরুতর ঘটনার জন্য গবেষণা প্রোটোকল অনুযায়ী যথাযথ ক্লিনিক্যাল পর্যালোচনা ও রিপোর্টিং প্রয়োজন।',
        'Edit Adverse Event' => 'প্রতিকূল ঘটনা সম্পাদনা করুন',
        'Record New Adverse Event' => 'নতুন প্রতিকূল ঘটনা নথিভুক্ত করুন',
        'Document adverse event findings for the selected study visit.' => 'নির্বাচিত গবেষণা ভিজিটের প্রতিকূল ঘটনার তথ্য নথিভুক্ত করুন।',
        'Editing Event' => 'ঘটনার তথ্য সম্পাদনা চলছে',
        'Event Information' => 'ঘটনার তথ্য',
        'Event Date' => 'ঘটনার তারিখ',
        'Reported Severity' => 'রিপোর্টে উল্লেখিত তীব্রতা',
        'Enter reported severity' => 'রিপোর্টে উল্লেখিত তীব্রতা লিখুন',
        'Assessed as Serious?' => 'গুরুতর হিসেবে মূল্যায়িত হয়েছে?',
        'Not assessed / Unknown' => 'মূল্যায়ন করা হয়নি / অজানা',
        'Yes' => 'হ্যাঁ',
        'No' => 'না',
        "Record severity and seriousness separately, according to the clinician's assessment." =>
            'চিকিৎসকের মূল্যায়ন অনুযায়ী ঘটনার তীব্রতা ও গুরুতরতার তথ্য আলাদাভাবে নথিভুক্ত করুন।',
        'Adverse Event Details' => 'প্রতিকূল ঘটনার বিস্তারিত',
        'Event Description' => 'ঘটনার বিবরণ',
        'Action Taken / Treatment' => 'গৃহীত ব্যবস্থা / চিকিৎসা',
        'Outcome' => 'পরিণতি',
        'Additional Notes' => 'অতিরিক্ত নোট',
        'Required fields' => 'আবশ্যিক তথ্য',
        'Cancel Edit' => 'সম্পাদনা বাতিল করুন',
        'Clear Form' => 'ফর্ম পরিষ্কার করুন',
        'Save Changes' => 'পরিবর্তন সংরক্ষণ করুন',
        'Save Adverse Event' => 'প্রতিকূল ঘটনা সংরক্ষণ করুন',
        'Recorded Adverse Events' => 'নথিভুক্ত প্রতিকূল ঘটনা',
        'Review the recorded adverse event history for this study visit.' =>
            'এই গবেষণা ভিজিটের নথিভুক্ত প্রতিকূল ঘটনার ইতিহাস পর্যালোচনা করুন।',
        'Events' => 'ঘটনা',
        'Event on' => 'ঘটনার তারিখ:',
        'Not recorded' => 'নথিভুক্ত নয়',
        'Recorded by' => 'নথিভুক্ত করেছেন',
        'Unavailable' => 'অনুপলব্ধ',
        'Serious' => 'গুরুতর',
        'Non-serious' => 'অগুরুতর',
        'Edit' => 'সম্পাদনা',
        'Edit Event' => 'ঘটনা সম্পাদনা করুন',
        'No Adverse Events Recorded' => 'কোনো প্রতিকূল ঘটনা নথিভুক্ত নেই',
        'No adverse events have been recorded for this study visit. This does not confirm that no events occurred.' =>
            'এই গবেষণা ভিজিটে কোনো প্রতিকূল ঘটনা নথিভুক্ত করা হয়নি। এর অর্থ এই নয় যে কোনো ঘটনা ঘটেনি।',
        'Confidential patient safety information — authorized access only.' =>
            'রোগীর নিরাপত্তার গোপনীয় তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
    ];

    $trEvent = static fn(string $label): string =>
        $eventBn ? ($eventLabels[$label] ?? $label) : $label;

    $timePoints = [
        'baseline' => __('ui.baseline'),
        'month_3' => __('ui.month_3'),
        'month_6' => __('ui.month_6'),
        'month_12' => __('ui.month_12'),
    ];

    $seriousValue = old(
        'is_serious',
        $event?->is_serious === null
            ? ''
            : ($event->is_serious ? '1' : '0')
    );

    $textFields = [
        'description' => 'Event Description',
        'treatment' => 'Action Taken / Treatment',
        'outcome' => 'Outcome',
        'notes' => 'Additional Notes',
    ];

    $eventCollection = collect($events);

    $seriousCount = $eventCollection->filter(fn($record) =>
        $record->is_serious !== null && (bool) $record->is_serious
    )->count();

    $nonSeriousCount = $eventCollection->filter(fn($record) =>
        $record->is_serious !== null && !(bool) $record->is_serious
    )->count();

    $unknownCount = $eventCollection->filter(fn($record) =>
        $record->is_serious === null
    )->count();

    $statistics = [
        [
            'label' => 'Recorded Events',
            'value' => $eventCollection->count(),
            'icon' => 'clipboard2-pulse',
            'color' => 'blue',
        ],
        [
            'label' => 'Serious Events',
            'value' => $seriousCount,
            'icon' => 'exclamation-triangle',
            'color' => 'red',
        ],
        [
            'label' => 'Non-serious Events',
            'value' => $nonSeriousCount,
            'icon' => 'clipboard2-check',
            'color' => 'teal',
        ],
        [
            'label' => 'Not Assessed / Unknown',
            'value' => $unknownCount,
            'icon' => 'question-circle',
            'color' => 'amber',
        ],
    ];
@endphp

<div class="safety-page">

    <header class="safety-header">
        <div>
            <p class="safety-eyebrow">
                {{ $trEvent('CLINICAL WORKSPACE / PATIENT SAFETY') }}
            </p>
            <h1>{{ $trEvent('Adverse Events & Safety Assessment') }}</h1>
            <p class="text-secondary mb-0">
                {{ $trEvent('Record adverse events and review patient safety information.') }}
            </p>
        </div>
        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $trEvent('Back to Patient Profile') }}
        </a>
    </header>

    <section class="safety-banner">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="safety-avatar">
                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h2>{{ $patient->full_name }}</h2>
                    <div class="safety-patient-code">
                        {{ $trEvent('Study Code') }}: {{ $patient->study_code }}
                    </div>
                    <div class="safety-patient-code">
                        {{ $trEvent('Patient ID') }}: #{{ $patient->patient_id }}
                    </div>
                </div>
            </div>

            <div class="safety-visit">
                <small>
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ $trEvent('Study Visit') }}
                </small>
                <strong>
                    {{ $timePoints[$studyVisit->time_point] ?? $studyVisit->time_point }}
                </strong>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        @foreach ($statistics as $stat)
            <div class="col-sm-6 col-xl-3">
                <section class="safety-stat">
                    <div class="safety-stat-icon {{ $stat['color'] }}">
                        <i class="bi bi-{{ $stat['icon'] }}"></i>
                    </div>
                    <div>
                        <p class="safety-stat-label">{{ $trEvent($stat['label']) }}</p>
                        <p class="safety-stat-value">{{ $stat['value'] }}</p>
                    </div>
                </section>
            </div>
        @endforeach
    </div>

    <nav class="safety-navigation"
         aria-label="{{ $trEvent('Patient safety sections') }}">
        <div class="d-flex flex-wrap gap-2">
            <a href="#safety-assessment">
                <i class="bi bi-shield-check"></i>
                {{ $trEvent('Safety Assessment') }}
            </a>
           @if ($canUseEventForm)

    <a href="#record-adverse-event">
        <i class="bi bi-plus-circle"></i>
        {{ $trEvent('Record Adverse Event') }}
    </a>

@endif
            <a href="#recorded-adverse-events">
                <i class="bi bi-list-check"></i>
                {{ $trEvent('Recorded Events') }}
            </a>
        </div>
    </nav>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <strong>{{ $trEvent('Please correct the following errors:') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="safety-assessment" class="safety-anchor">
        @include('patients.partials.safety-assessment')
    </div>

    <div class="safety-notice">
        <i class="bi bi-exclamation-triangle"></i>
        <div>
            <strong>{{ $trEvent('Important Safety Recording Instructions') }}</strong>
            <p class="mb-0 mt-1">
                {{ $trEvent("Record the reported event details and the clinician's assessment. Leave unavailable information blank. Do not classify an unassessed event as non-serious. Serious events require appropriate clinical review and reporting according to the study protocol.") }}
            </p>
        </div>
    </div>
    @if ($canUseEventForm)

    <section class="safety-card safety-anchor" id="record-adverse-event">
        <header class="safety-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="safety-card-icon red">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
                <div>
                    <h2>
                        {{ $trEvent($event
                            ? 'Edit Adverse Event'
                            : 'Record New Adverse Event') }}
                    </h2>
                    <p class="small text-secondary mb-0">
                        {{ $trEvent('Document adverse event findings for the selected study visit.') }}
                    </p>
                </div>
            </div>

            @if ($event)
                <span class="badge text-bg-light">
                    <i class="bi bi-pencil-square me-1"></i>
                    {{ $trEvent('Editing Event') }}
                </span>
            @endif
        </header>

        <form method="POST"
              action="{{ $event
                  ? route('patients.visits.adverse-events.update', [
                      $patient, $studyVisit, $event
                  ])
                  : route('patients.visits.adverse-events.store', [
                      $patient, $studyVisit
                  ]) }}">
            @csrf

            @if ($event)
                @method('PUT')
            @endif

            <div class="safety-card-body">

                <h3 class="safety-section-title">
                    <i class="bi bi-calendar-event me-2"></i>
                    {{ $trEvent('Event Information') }}
                </h3>

                <div class="safety-event-panel">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label for="event_date" class="form-label">
                                {{ $trEvent('Event Date') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input id="event_date"
                                name="event_date"
                                type="date"
                                max="{{ now()->toDateString() }}"
                                class="form-control @error('event_date') is-invalid @enderror"
                                value="{{ old('event_date', $event?->event_date?->format('Y-m-d')) }}"
                                required>
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="severity" class="form-label">
                                {{ $trEvent('Reported Severity') }}
                            </label>
                            <input id="severity"
                                name="severity"
                                type="text"
                                maxlength="30"
                                class="form-control @error('severity') is-invalid @enderror"
                                value="{{ old('severity', $event?->severity) }}"
                                placeholder="{{ $trEvent('Enter reported severity') }}">
                            @error('severity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="is_serious" class="form-label">
                                {{ $trEvent('Assessed as Serious?') }}
                            </label>
                            <select id="is_serious"
                                name="is_serious"
                                class="form-select @error('is_serious') is-invalid @enderror">

                                <option value=""
                                    @selected($seriousValue === null || $seriousValue === '')>
                                    {{ $trEvent('Not assessed / Unknown') }}
                                </option>

                                <option value="1"
                                    @selected((string) $seriousValue === '1')>
                                    {{ $trEvent('Yes') }}
                                </option>

                                <option value="0"
                                    @selected((string) $seriousValue === '0')>
                                    {{ $trEvent('No') }}
                                </option>

                            </select>
                            @error('is_serious')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-text mt-3">
                        {{ $trEvent("Record severity and seriousness separately, according to the clinician's assessment.") }}
                    </div>
                </div>

                <h3 class="safety-section-title">
                    <i class="bi bi-journal-medical me-2"></i>
                    {{ $trEvent('Adverse Event Details') }}
                </h3>

                <div class="row g-4">
                    @foreach ($textFields as $field => $label)
                        <div class="{{ in_array($field, ['treatment', 'outcome'], true)
                            ? 'col-md-6' : 'col-12' }}">

                            <label for="{{ $field }}" class="form-label">
                                {{ $trEvent($label) }}
                                @if ($field === 'description')
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            <textarea id="{{ $field }}"
                                name="{{ $field }}"
                                rows="{{ $field === 'description' ? 4 : 3 }}"
                                maxlength="10000"
                                class="form-control @error($field) is-invalid @enderror"
                                placeholder="{{ $eventBn
                                    ? $trEvent($label) . ' লিখুন'
                                    : 'Enter ' . strtolower($label) }}"
                                @required($field === 'description')
                            >{{ old($field, $event?->{$field}) }}</textarea>

                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="safety-footer">
                <span class="small text-secondary">
                    <span class="text-danger">*</span>
                    {{ $trEvent('Required fields') }}
                </span>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('patients.visits.adverse-events.index', [$patient, $studyVisit]) }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        {{ $trEvent($event ? 'Cancel Edit' : 'Clear Form') }}
                    </a>

                    <button type="submit" class="btn safety-save">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ $trEvent($event ? 'Save Changes' : 'Save Adverse Event') }}
                    </button>
                </div>
            </div>
        </form>
    </section>
    @else

    <div class="alert alert-info mb-4">

        <i class="bi bi-lock me-1"></i>

        @if (!$canRecordEvent)

            {{ $eventBn
                ? 'আপনি শুধুমাত্র প্রতিকূল ঘটনার তথ্য দেখতে পারবেন।'
                : 'You have read-only access to adverse event records.' }}

        @else

            {{ $eventBn
                ? 'সম্পন্ন ভিজিটের পূর্ববর্তী ঘটনার তথ্য পরিবর্তন করা যাবে না।'
                : 'Existing adverse events in completed visits cannot be edited.' }}

            <div class="mt-3">

                <a href="{{ route(
                    'patients.visits.adverse-events.index',
                    [$patient, $studyVisit]
                ) }}#record-adverse-event"
                   class="btn btn-outline-primary">

                    <i class="bi bi-plus-circle me-1"></i>

                    {{ $trEvent('Record New Adverse Event') }}

                </a>

            </div>

        @endif

    </div>

@endif

    <section class="safety-card safety-anchor" id="recorded-adverse-events">
        <header class="safety-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="safety-card-icon">
                    <i class="bi bi-clipboard2-data"></i>
                </div>
                <div>
                    <h2>{{ $trEvent('Recorded Adverse Events') }}</h2>
                    <p class="small text-secondary mb-0">
                        {{ $trEvent('Review the recorded adverse event history for this study visit.') }}
                    </p>
                </div>
            </div>

            <span class="badge rounded-pill text-bg-light">
                {{ $eventCollection->count() }} {{ $trEvent('Events') }}
            </span>
        </header>

        <div class="safety-card-body">
            @forelse ($events as $record)
                @php
                    $statusClass = $record->is_serious === null
                        ? 'unknown'
                        : ($record->is_serious ? 'serious' : 'nonserious');

                    $statusLabel = $record->is_serious === null
                        ? 'Not assessed / Unknown'
                        : ($record->is_serious ? 'Serious' : 'Non-serious');

                    $seriousLabel = $record->is_serious === null
                        ? 'Not assessed / Unknown'
                        : ($record->is_serious ? 'Yes' : 'No');
                @endphp

                <article class="safety-record {{ $statusClass }}">
                    <header class="safety-record-header">
                        <div>
                            <h3>
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $trEvent('Event on') }}
                                {{ $record->event_date?->copy()->locale(app()->getLocale())->translatedFormat('d M Y')
                                    ?? $trEvent('Not recorded') }}
                            </h3>

                            <p class="small text-secondary mb-2">
                                <i class="bi bi-person me-1"></i>
                                {{ $trEvent('Recorded by') }}
                                {{ $record->recordedBy?->name ?? $trEvent('Unavailable') }}
                            </p>

                            <span class="safety-status safety-status-{{ $statusClass }}">
                                {{ $trEvent($statusLabel) }}
                            </span>
                        </div>

                       @if ($canEditEvent)

    <a href="{{ route(
        'patients.visits.adverse-events.index',
        [
            'patient' => $patient,
            'visit' => $studyVisit->getKey(),
            'event' => $record->id,
        ]
    ) }}#record-adverse-event"
       class="btn btn-sm btn-outline-primary">

        <i class="bi bi-pencil-square me-1"></i>

        {{ $trEvent('Edit Event') }}

    </a>

@endif
                    </header>

                    <div class="safety-description">

                        <div class="safety-detail-label">
                            {{ $trEvent('Event Description') }}
                        </div>

                        <div class="safety-detail-value">{{ $record->description }}</div>

                    </div>

                    <div class="row g-3">
                        @foreach ([
                            ['Reported Severity', $record->severity, 'col-md-6'],
                            ['Assessed as Serious?', $trEvent($seriousLabel), 'col-md-6'],
                            ['Action Taken / Treatment', $record->treatment, 'col-md-6'],
                            ['Outcome', $record->outcome, 'col-md-6'],
                            ['Additional Notes', $record->notes, 'col-12'],
                        ] as [$label, $value, $column])

                            <div class="{{ $column }}">
                                <div class="safety-record-detail">
                                    <div class="safety-detail-label">
                                        {{ $trEvent($label) }}
                                    </div>
                                    <div class="safety-detail-value">{{ $value ?? $trEvent('Not recorded') }}</div>
                                </div>
                            </div>

                        @endforeach
                    </div>
                </article>

            @empty
                <div class="safety-empty">
                    <div class="safety-empty-icon">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>

                    <h3>{{ $trEvent('No Adverse Events Recorded') }}</h3>

                    <p>
                        {{ $trEvent('No adverse events have been recorded for this study visit. This does not confirm that no events occurred.') }}
                    </p>

                   @if ($canUseEventForm)

    <a href="#record-adverse-event"
       class="btn btn-outline-primary">

        <i class="bi bi-plus-circle me-1"></i>

        {{ $trEvent('Record Adverse Event') }}

    </a>

@endif
                </div>
            @endforelse
        </div>
    </section>

    <div class="small text-secondary text-center py-3">
        <i class="bi bi-shield-lock me-1"></i>
        {{ $trEvent('Confidential patient safety information — authorized access only.') }}
    </div>
</div>
@endsection