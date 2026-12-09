
@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'ফলো-আপ নোট' : 'Follow-up Notes')

@push('styles')
<style>

    /* ========================================
       FOLLOW-UP NOTES PAGE
    ======================================== */

    .followup-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .followup-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .followup-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .followup-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient identity banner */

    .followup-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        padding: 26px;
        border-radius: 14px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .followup-avatar {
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

    .followup-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .followup-patient-code {
        font-size: 12px;
        color: #c5dce9;
        line-height: 1.8;
    }

    .followup-visit {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 9px;
        padding: 12px 18px;
    }

    .followup-visit small {
        display: block;
        color: #c5dce9;
        font-size: 11px;
        margin-bottom: 5px;
    }

    /* Summary cards */

    .followup-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 22px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .followup-stat-icon {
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

    .followup-stat-icon.green {
        background: #e7f4ed;
        color: #246d46;
    }

    .followup-stat-icon.amber {
        background: #fff3da;
        color: #83570a;
    }

    .followup-stat-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 6px;
    }

    .followup-stat-value {
        font-size: 22px;
        color: #0f2a43;
        font-weight: 700;
        margin-bottom: 0;
    }

    /* Main content cards */

    .followup-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        scroll-margin-top: 100px;
    }

    .followup-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .followup-card-icon {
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

    .followup-card-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .followup-card-body {
        padding: 25px;
    }

    /* Internal navigation */

    .followup-navigation {
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        margin-bottom: 24px;
    }

    .followup-navigation a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 7px;
        background: #eef4f9;
        color: #315d7d;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .followup-navigation a:hover {
        background: #eaf3fb;
        color: #176da3;
    }

    /* Instructions */

    .followup-notice {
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
        line-height: 1.8;
    }

    .followup-notice i {
        font-size: 22px;
        color: #176da3;
    }

    /* Form fields */

    .followup-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .followup-page .form-control {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        color: #23384d;
        font-size: 13px;
    }

    .followup-page .form-control:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .followup-page .form-control.is-invalid {
        border-color: #c54848;
    }

    .followup-page textarea.form-control {
        min-height: 125px;
        resize: vertical;
        line-height: 1.8;
    }

    .followup-page .form-text {
        color: #607387;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 7px;
    }

    .followup-page .invalid-feedback {
        font-size: 12px;
    }

    /* Date section */

    .followup-date-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        padding: 22px;
        margin-bottom: 26px;
    }

    .followup-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #176da3;
        padding-bottom: 14px;
        border-bottom: 1px solid #e0e9ef;
        margin-bottom: 20px;
    }

    /* Notes fields */

    .followup-note-field {
        padding: 20px;
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .followup-note-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .followup-note-heading i {
        color: #176da3;
        font-size: 20px;
    }

    .followup-note-heading label {
        margin-bottom: 0 !important;
    }

    .followup-character-count {
        font-size: 11px;
        color: #607387;
        text-align: right;
        margin-top: 6px;
    }

    /* Action buttons */

    .followup-page .btn {
        padding: 11px 17px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .followup-page .btn-sm {
        padding: 7px 12px;
        font-size: 11px;
    }

    .followup-save {
        background: #24774b;
        border: 1px solid #24774b;
        color: #ffffff;
    }

    .followup-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .followup-footer {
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

    /* Follow-up history timeline */

    .followup-timeline {
        position: relative;
        padding-left: 30px;
        border-left: 2px solid #d6e5f1;
        margin-left: 10px;
    }

    .followup-record {
        position: relative;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 24px;
    }

    .followup-record::before {
        content: '';
        position: absolute;
        left: -39px;
        top: 25px;
        width: 16px;
        height: 16px;
        border: 4px solid #ffffff;
        border-radius: 50%;
        background: #176da3;
        box-shadow: 0 0 0 2px #b9d3e6;
    }

    .followup-record:last-child {
        margin-bottom: 0;
    }

    .followup-record-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 17px;
        border-bottom: 1px solid #e0e9ef;
        margin-bottom: 20px;
    }

    .followup-record-header h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .followup-record-note {
        background: #f8fafc;
        border: 1px solid #edf1f5;
        border-radius: 8px;
        padding: 17px;
        margin-bottom: 15px;
    }

    .followup-record-note h4 {
        color: #176da3;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .followup-record-text {
        font-size: 13px;
        line-height: 1.8;
        color: #334155;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    /* Planned follow-up date */

    .followup-next-date {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px;
        background: #eef6fc;
        border: 1px solid #d6e5f1;
        border-radius: 9px;
    }

    .followup-next-date i {
        font-size: 23px;
        color: #176da3;
    }

    .followup-next-date strong {
        color: #0f2a43;
        font-size: 14px;
    }

    .followup-count {
        display: inline-block;
        background: #eaf3fb;
        color: #176da3;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Empty history */

    .followup-empty {
        padding: 45px 20px;
        color: #607387;
        text-align: center;
    }

    .followup-empty-icon {
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        background: #edf3f8;
        color: #8ca7bd;
        border-radius: 50%;
        font-size: 33px;
    }

    .followup-empty h3 {
        font-size: 17px;
        color: #0f2a43;
        font-weight: 700;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .followup-header h1 {
            font-size: 24px;
        }

        .followup-banner,
        .followup-card-header,
        .followup-card-body,
        .followup-footer,
        .followup-record,
        .followup-date-panel,
        .followup-note-field {
            padding: 18px;
        }

        .followup-visit {
            width: 100%;
        }

        .followup-timeline {
            padding-left: 20px;
            margin-left: 5px;
        }

        .followup-record::before {
            left: -29px;
        }

    }

</style>
@endpush

@section('content')

@php

    $followupBn = app()->getLocale() === 'bn';

    $followupLabels = [
        'Follow-up Notes' => 'ফলো-আপ নোট',
        'Baseline' => 'প্রাথমিক ভিজিট',
        '3 Months' => '৩ মাস',
        '6 Months' => '৬ মাস',
        '12 Months' => '১২ মাস',

        'Progress Notes' => 'অগ্রগতির নোট',
        'Assessment' => 'মূল্যায়ন',
        'Follow-up Plan' => 'ফলো-আপ পরিকল্পনা',

        "Record the patient's reported progress and clinical observations." =>
            'রোগীর উল্লেখিত অগ্রগতি ও ক্লিনিক্যাল পর্যবেক্ষণ নথিভুক্ত করুন।',

        'Document the clinical assessment provided during the follow-up.' =>
            'ফলো-আপের সময় প্রদত্ত ক্লিনিক্যাল মূল্যায়ন নথিভুক্ত করুন।',

        'Record the agreed follow-up plan and further actions.' =>
            'সম্মত ফলো-আপ পরিকল্পনা ও পরবর্তী কার্যক্রম নথিভুক্ত করুন।',

        'CLINICAL WORKSPACE / FOLLOW-UP MANAGEMENT' =>
            'ক্লিনিক্যাল কার্যক্ষেত্র / ফলো-আপ ব্যবস্থাপনা',

        'Document patient progress, clinical assessments and follow-up plans.' =>
            'রোগীর অগ্রগতি, ক্লিনিক্যাল মূল্যায়ন ও ফলো-আপ পরিকল্পনা নথিভুক্ত করুন।',

        'Back to Patient Profile' => 'রোগীর প্রোফাইলে ফিরে যান',
        'Study Code' => 'গবেষণা কোড',
        'Patient ID' => 'রোগীর আইডি',
        'Study Visit' => 'গবেষণা ভিজিট',

        'Recorded Follow-ups' => 'নথিভুক্ত ফলো-আপ',
        'Latest Recorded Follow-up' => 'সর্বশেষ নথিভুক্ত ফলো-আপ',
        'Planned Date From Latest Note' => 'সর্বশেষ নোট অনুযায়ী পরিকল্পিত তারিখ',

        'Not recorded' => 'নথিভুক্ত নয়',
        'Follow-up sections' => 'ফলো-আপ বিভাগসমূহ',
        'Edit Follow-up Note' => 'ফলো-আপ নোট সম্পাদনা করুন',
        'Add Follow-up Note' => 'ফলো-আপ নোট যুক্ত করুন',
        'Add New Follow-up Note' => 'নতুন ফলো-আপ নোট যুক্ত করুন',

        'Follow-up History' => 'ফলো-আপের ইতিহাস',

        'Follow-up Recording Instructions' =>
            'ফলো-আপ নথিভুক্ত করার নির্দেশনা',

        "Record the patient's progress and the clinician's assessment and follow-up plan." =>
            'রোগীর অগ্রগতি, চিকিৎসকের মূল্যায়ন ও ফলো-আপ পরিকল্পনা নথিভুক্ত করুন।',

        'The next follow-up date records a planned date only. It does not automatically schedule a study visit.' =>
            'পরবর্তী ফলো-আপের তারিখ শুধু পরিকল্পিত তারিখ হিসেবে নথিভুক্ত হয়। এটি স্বয়ংক্রিয়ভাবে গবেষণা ভিজিট নির্ধারণ করে না।',

        'Please correct the following errors:' =>
            'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',

        'Record clinical progress for this study visit.' =>
            'এই গবেষণা ভিজিটের ক্লিনিক্যাল অগ্রগতি নথিভুক্ত করুন।',

        'Editing Note' => 'নোট সম্পাদনা চলছে',
        'Follow-up Information' => 'ফলো-আপের তথ্য',
        'Follow-up Date' => 'ফলো-আপের তারিখ',
        'Next Follow-up Date' => 'পরবর্তী ফলো-আপের তারিখ',

        'Enter the actual follow-up date.' =>
            'প্রকৃত ফলো-আপের তারিখ লিখুন।',

        'Records a planned date; does not schedule a study visit.' =>
            'পরিকল্পিত তারিখ নথিভুক্ত করে; গবেষণা ভিজিট নির্ধারণ করে না।',

        'Clinical Notes & Assessment' => 'ক্লিনিক্যাল নোট ও মূল্যায়ন',

        'Required fields' => 'আবশ্যিক তথ্য',
        'Cancel Edit' => 'সম্পাদনা বাতিল করুন',
        'Clear Form' => 'ফর্ম পরিষ্কার করুন',
        'Save Changes' => 'পরিবর্তন সংরক্ষণ করুন',
        'Save Follow-up Note' => 'ফলো-আপ নোট সংরক্ষণ করুন',

        'Review previously recorded clinical notes for this study visit.' =>
            'এই গবেষণা ভিজিটের পূর্বে নথিভুক্ত ক্লিনিক্যাল নোট পর্যালোচনা করুন।',

        'Records' => 'রেকর্ড',
        'Date not recorded' => 'তারিখ নথিভুক্ত নয়',
        'Recorded by:' => 'নথিভুক্ত করেছেন:',
        'Unavailable' => 'অনুপলব্ধ',
        'Edit Note' => 'নোট সম্পাদনা করুন',

        'Planned Next Follow-up' =>
            'পরিকল্পিত পরবর্তী ফলো-আপ',

        'Planned date only — not a scheduled study visit.' =>
            'শুধু পরিকল্পিত তারিখ — নির্ধারিত গবেষণা ভিজিট নয়।',

        'No Follow-up Notes Recorded' =>
            'কোনো ফলো-আপ নোট নথিভুক্ত নেই',

        'No clinical follow-up notes have been recorded for this study visit.' =>
            'এই গবেষণা ভিজিটের কোনো ক্লিনিক্যাল ফলো-আপ নোট নথিভুক্ত করা হয়নি।',

        'Add First Follow-up Note' =>
            'প্রথম ফলো-আপ নোট যুক্ত করুন',

        'Confidential clinical information — authorized access only.' =>
            'গোপনীয় ক্লিনিক্যাল তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
    ];

    $trFollowup = static fn(string $label): string =>
        $followupBn
            ? ($followupLabels[$label] ?? $label)
            : $label;

    $timePoints = [
        'baseline' => $trFollowup('Baseline'),
        'month_3' => $trFollowup('3 Months'),
        'month_6' => $trFollowup('6 Months'),
        'month_12' => $trFollowup('12 Months'),
    ];

    $fields = [

        'progress_notes' => [
            'label' => $trFollowup('Progress Notes'),
            'icon' => 'journal-medical',
           'help' => $trFollowup("Record the patient's reported progress and clinical observations."),
        ],

        'assessment' => [
            'label' => $trFollowup('Assessment'),
            'icon' => 'clipboard2-pulse',
            'help' => $trFollowup('Document the clinical assessment provided during the follow-up.'),
        ],

        'plan' => [
            'label' => $trFollowup('Follow-up Plan'),
            'icon' => 'clipboard2-check',
            'help' => $trFollowup('Record the agreed follow-up plan and further actions.'),
        ],

    ];

    $entryCollection = collect($entries);

    $latestEntry = $entryCollection
        ->filter(fn ($record) => $record->follow_up_date !== null)
        ->sortByDesc('follow_up_date')
        ->first();
        $canRecordFollowup = auth()->user()?->can(
    'manage-follow-ups'
) ?? false;

$canEditFollowup = $canRecordFollowup
    && $studyVisit->visited_at === null;

$canUseFollowupForm = $entry
    ? $canEditFollowup
    : $canRecordFollowup;

@endphp

<div class="followup-page">

    {{-- Page heading --}}

    <header class="followup-header">

        <div>

            <p class="followup-eyebrow">

                {{ $trFollowup('CLINICAL WORKSPACE / FOLLOW-UP MANAGEMENT') }}

            </p>

            <h1>{{ $trFollowup('Follow-up Notes') }}</h1>

            <p class="text-secondary mb-0">

                {{ $trFollowup("Document patient progress, clinical assessments and follow-up plans.") }}

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            {{ $trFollowup('Back to Patient Profile') }}

        </a>

    </header>

    {{-- Patient identity and study visit --}}

    <section class="followup-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="followup-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="followup-patient-code">

                        {{ $trFollowup('Study Code') }}: {{ $patient->study_code }}

                    </div>

                    <div class="followup-patient-code">

                        {{ $trFollowup('Patient ID') }}: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="followup-visit">

                <small>

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $trFollowup('Study Visit') }}

                </small>

                <strong>

                    {{ $timePoints[$studyVisit->time_point]
                        ?? $studyVisit->time_point }}

                </strong>

            </div>

        </div>

    </section>

    {{-- Follow-up summary cards --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <section class="followup-stat">

                <div class="followup-stat-icon">

                    <i class="bi bi-journal-medical"></i>

                </div>

                <div>

                    <p class="followup-stat-label">

                        {{ $trFollowup('Recorded Follow-ups') }}

                    </p>

                    <p class="followup-stat-value">

                        {{ $entryCollection->count() }}

                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-4">

            <section class="followup-stat">

                <div class="followup-stat-icon green">

                    <i class="bi bi-calendar2-check"></i>

                </div>

                <div>

                    <p class="followup-stat-label">

                        {{ $trFollowup('Latest Recorded Follow-up') }}

                    </p>

                    <p class="followup-stat-value">

                        {{ $latestEntry?->follow_up_date?->format('d M Y')
                            ?? $trFollowup('Not recorded') }}

                    </p>

                </div>

            </section>

        </div>

        <div class="col-md-4">

            <section class="followup-stat">

                <div class="followup-stat-icon amber">

                    <i class="bi bi-calendar-event"></i>

                </div>

                <div>

                    <p class="followup-stat-label">

                        {{ $trFollowup('Planned Date From Latest Note') }}

                    </p>

                    <p class="followup-stat-value">

                        {{ $latestEntry?->next_follow_up_date?->format('d M Y')
                            ?? $trFollowup('Not recorded') }}

                    </p>

                </div>

            </section>

        </div>

    </div>

    {{-- Internal navigation --}}

   <nav class="followup-navigation"
     aria-label="{{ $trFollowup('Follow-up sections') }}">

    <div class="d-flex flex-wrap gap-2">

        @if ($canUseFollowupForm)

            <a href="#followup-form-section">

                <i class="bi bi-pencil-square"></i>

                {{ $entry
                    ? $trFollowup('Edit Follow-up Note')
                    : $trFollowup('Add Follow-up Note') }}

            </a>

        @endif

        <a href="#followup-history">

            <i class="bi bi-clock-history"></i>

            {{ $trFollowup('Follow-up History') }}

        </a>

    </div>

</nav>

    {{-- Instructions --}}

    <div class="followup-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>{{ $trFollowup('Follow-up Recording Instructions') }}</strong>

            <p class="mb-0 mt-1">

                {{ $trFollowup("Record the patient's progress and the clinician's assessment and follow-up plan.") }}

                {{ $trFollowup("The next follow-up date records a planned date only. It does not automatically schedule a study visit.") }}

            </p>

        </div>

    </div>

    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <strong>{{ $trFollowup('Please correct the following errors:') }}</strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Main follow-up form --}}
    @if ($canUseFollowupForm)

    <section class="followup-card"
             id="followup-form-section">

        <header class="followup-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="followup-card-icon">

                    <i class="bi bi-journal-plus"></i>

                </div>

                <div>

                    <h2>

                        {{ $entry
                            ? $trFollowup('Edit Follow-up Note')
                            : $trFollowup('Add New Follow-up Note') }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        {{ $trFollowup('Record clinical progress for this study visit.') }}

                    </p>

                </div>

            </div>

            @if ($entry)

                <span class="followup-count">

                    <i class="bi bi-pencil-square me-1"></i>

                    {{ $trFollowup('Editing Note') }}

                </span>

            @endif

        </header>

        <form
            id="followup-form"
            method="POST"
            action="{{ $entry
                ? route('patients.visits.follow-up.update', [
                    $patient, $studyVisit, $entry
                ])
                : route('patients.visits.follow-up.store', [
                    $patient, $studyVisit
                ]) }}"
        >

            @csrf

            @if ($entry)
                @method('PUT')
            @endif

            <div class="followup-card-body">

                {{-- Follow-up dates --}}

                <h3 class="followup-section-title">

                    <i class="bi bi-calendar2-week me-2"></i>

                    {{ $trFollowup('Follow-up Information') }}

                </h3>

                <div class="followup-date-panel">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label for="follow_up_date"
                                   class="form-label">

                                {{ $trFollowup('Follow-up Date') }}

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                id="follow_up_date"
                                name="follow_up_date"
                                type="date"
                                max="{{ now()->toDateString() }}"
                                class="form-control @error('follow_up_date') is-invalid @enderror"
                                value="{{ old(
                                    'follow_up_date',
                                    $entry?->follow_up_date?->format('Y-m-d')
                                ) }}"
                                required
                            >

                            @error('follow_up_date')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="form-text">

                                {{ $trFollowup('Enter the actual follow-up date.') }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label for="next_follow_up_date"
                                   class="form-label">

                                {{ $trFollowup('Next Follow-up Date') }}

                            </label>

                            <input
                                id="next_follow_up_date"
                                name="next_follow_up_date"
                                type="date"
                                class="form-control @error('next_follow_up_date') is-invalid @enderror"
                                value="{{ old(
                                    'next_follow_up_date',
                                    $entry?->next_follow_up_date?->format('Y-m-d')
                                ) }}"
                                aria-describedby="next-followup-help"
                            >

                            @error('next_follow_up_date')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div id="next-followup-help"
                                 class="form-text">

                                {{ $trFollowup("Records a planned date; does not schedule a study visit.") }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Clinical follow-up notes --}}

                <h3 class="followup-section-title">

                    <i class="bi bi-journal-medical me-2"></i>

                    {{ $trFollowup('Clinical Notes & Assessment') }}

                </h3>

                @foreach ($fields as $field => $settings)

                    <div class="followup-note-field">

                        <div class="followup-note-heading">

                            <i class="bi bi-{{ $settings['icon'] }}"></i>

                            <label for="{{ $field }}"
                                   class="form-label">

                                {{ $settings['label'] }}

                                @if ($field === 'progress_notes')

                                    <span class="text-danger">*</span>

                                @endif

                            </label>

                        </div>

                        <textarea
                            id="{{ $field }}"
                            name="{{ $field }}"
                            rows="4"
                            maxlength="10000"
                            class="form-control followup-textarea @error($field) is-invalid @enderror"
                            placeholder="{{ $followupBn ? $settings['label'] . ' লিখুন' : 'Enter ' . strtolower($settings['label']) }}"
                            aria-describedby="{{ $field }}-help"
                            @required($field === 'progress_notes')
                        >{{ old($field, $entry?->{$field}) }}</textarea>

                        @error($field)

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                        <div class="d-flex justify-content-between
                                    align-items-start gap-3">

                            <div id="{{ $field }}-help"
                                 class="form-text">

                                {{ $settings['help'] }}

                            </div>

                            <div id="{{ $field }}-count"
                                 class="followup-character-count">

                                0 / 10000

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Save and cancel buttons --}}

            <div class="followup-footer">

                <span class="small text-secondary">

                    <span class="text-danger">*</span>

                    {{ $trFollowup('Required fields') }}

                </span>

                <div class="d-flex flex-wrap gap-2">

                    <a
                        href="{{ route('patients.visits.follow-up.index', [$patient, $studyVisit]) }}"
                        class="btn btn-outline-secondary"
                    >

                        <i class="bi bi-arrow-counterclockwise me-1"></i>

                        {{ $entry
                            ? $trFollowup('Cancel Edit')
                            : $trFollowup('Clear Form') }}

                    </a>

                    <button
                        type="submit"
                        class="btn followup-save"
                    >

                        <i class="bi bi-check-circle me-1"></i>

                        {{ $entry
                            ? $trFollowup('Save Changes')
                            : $trFollowup('Save Follow-up Note') }}

                    </button>

                </div>

            </div>

        </form>

    </section>
    @else

    <div class="alert alert-info mb-4">

        <i class="bi bi-lock me-1"></i>

        @if (!$canRecordFollowup)

            {{ $followupBn
                ? 'আপনি শুধুমাত্র ফলো-আপের তথ্য দেখতে পারবেন।'
                : 'You have read-only access to follow-up records.' }}

        @else

            {{ $followupBn
                ? 'সম্পন্ন ভিজিটের পূর্ববর্তী ফলো-আপ পরিবর্তন করা যাবে না।'
                : 'Existing follow-up notes in completed visits cannot be edited.' }}

            <div class="mt-3">

                <a href="{{ route(
                    'patients.visits.follow-up.index',
                    [$patient, $studyVisit]
                ) }}#followup-form-section"
                   class="btn btn-outline-primary">

                    <i class="bi bi-plus-circle me-1"></i>

                    {{ $trFollowup('Add New Follow-up Note') }}

                </a>

            </div>

        @endif

    </div>

@endif

    {{-- Recorded follow-up history --}}

    <section class="followup-card"
             id="followup-history">

        <header class="followup-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="followup-card-icon">

                    <i class="bi bi-clock-history"></i>

                </div>

                <div>

                    <h2>{{ $trFollowup('Recorded Follow-ups') }}</h2>

                    <p class="small text-secondary mb-0">

                        {{ $trFollowup("Review previously recorded clinical notes for this study visit.") }}

                    </p>

                </div>

            </div>

            <span class="followup-count">

                {{ $entryCollection->count() }} {{ $trFollowup('Records') }}

            </span>

        </header>

        <div class="followup-card-body">

            @if ($entryCollection->isNotEmpty())

                <div class="followup-timeline">

                    @foreach ($entryCollection->sortByDesc('follow_up_date') as $record)

                        <article class="followup-record">

                            {{-- Follow-up record heading --}}

                            <header class="followup-record-header">

                                <div>

                                    <h3>

                                        <i class="bi bi-calendar2-check me-1"></i>

                                        {{ $record->follow_up_date?->format('d M Y')
                                            ?? $trFollowup('Date not recorded') }}

                                    </h3>

                                    <p class="small text-secondary mb-0">

                                        <i class="bi bi-person me-1"></i>

                                        {{ $trFollowup('Recorded by:') }}

                                        {{ $record->recordedBy?->name
                                            ?? $trFollowup('Unavailable') }}

                                    </p>

                                </div>

                               @if ($canEditFollowup)

    <a href="{{ route(
        'patients.visits.follow-up.index',
        [
            'patient' => $patient,
            'visit' => $studyVisit->getKey(),
            'entry' => $record->id,
        ]
    ) }}#followup-form-section"
       class="btn btn-sm btn-outline-primary">

        <i class="bi bi-pencil-square me-1"></i>

        {{ $trFollowup('Edit Note') }}

    </a>

@endif

                            </header>

                            {{-- Saved clinical note sections --}}

                            @foreach ($fields as $field => $settings)

                                <div class="followup-record-note">

                                    <h4>

                                        <i class="bi bi-{{ $settings['icon'] }} me-1"></i>

                                        {{ $settings['label'] }}

                                    </h4>

                                    <div class="followup-record-text">{{ $record->{$field} ?? $trFollowup('Not recorded') }}</div>

                                </div>

                            @endforeach

                            {{-- Planned next follow-up --}}

                            <div class="followup-next-date">

                                <i class="bi bi-calendar-event"></i>

                                <div>

                                    <div class="small text-secondary mb-1">

                                        {{ $trFollowup('Planned Next Follow-up') }}

                                    </div>

                                    <strong>

                                        {{ $record->next_follow_up_date?->format('d M Y')
                                            ?? $trFollowup('Not recorded') }}

                                    </strong>

                                    <div class="small text-secondary mt-1">

                                        {{ $trFollowup('Planned date only — not a scheduled study visit.') }}

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

               <div class="followup-empty">

    <div class="followup-empty-icon">

        <i class="bi bi-journal-medical"></i>

    </div>

    <h3>
        {{ $trFollowup('No Follow-up Notes Recorded') }}
    </h3>

    <p>
        {{ $trFollowup('No clinical follow-up notes have been recorded for this study visit.') }}
    </p>

    @if ($canUseFollowupForm)

        <a href="#followup-form-section"
           class="btn btn-outline-primary">

            <i class="bi bi-plus-circle me-1"></i>

            {{ $trFollowup('Add First Follow-up Note') }}

        </a>

       @endif

</div>

            @endif

        </div>

    </section>

    {{-- Confidentiality notice --}}
    <div class="small text-secondary text-center py-3">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $trFollowup('Confidential clinical information — authorized access only.') }}

    </div>

</div>

@endsection

@push('scripts')

<script>

    (() => {

        const form = document.getElementById('followup-form');

        if (!form) {
            return;
        }

        form.querySelectorAll('.followup-textarea')
            .forEach(textarea => {

                const counter = document.getElementById(
                    textarea.id + '-count'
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

    })();

</script>

@endpush
