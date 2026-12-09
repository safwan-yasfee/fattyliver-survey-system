
@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'যোগ্যতা পর্যালোচনা' : 'Eligibility Review')

@push('styles')
<style>

    /* ========================================
       PATIENT ELIGIBILITY REVIEW PAGE
    ======================================== */

    .eligibility-page {
        color: #23384d;
        font-size: 14px;
    }

    /* Page heading */

    .eligibility-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .eligibility-header h1 {
        font-size: 30px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 6px;
    }

    .eligibility-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        color: #176da3;
        margin-bottom: 8px;
    }

    /* Patient information banner */

    .eligibility-banner {
        background: linear-gradient(120deg, #0f2a43, #205879);
        padding: 26px;
        border-radius: 14px;
        color: #ffffff;
        margin-bottom: 24px;
    }

    .eligibility-avatar {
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

    .eligibility-banner h2 {
        color: #ffffff;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .eligibility-patient-code {
        color: #c5dce9;
        font-size: 12px;
        line-height: 1.8;
    }

    .eligibility-study-label {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        padding: 12px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Main content cards */

    .eligibility-card {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(15,42,67,.05);
        margin-bottom: 24px;
        scroll-margin-top: 100px;
    }

    .eligibility-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid #e0e9ef;
    }

    .eligibility-card-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #eaf3fb;
        color: #176da3;
        font-size: 22px;
    }

    .eligibility-card-header h2 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 5px;
    }

    .eligibility-card-body {
        padding: 25px;
    }

    /* Eligibility status indicators */

    .eligibility-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border-radius: 20px;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    .eligibility-status-success {
        background: #e7f4ed;
        color: #246d46;
    }

    .eligibility-status-warning {
        background: #fff3da;
        color: #83570a;
    }

    .eligibility-status-danger {
        background: #fceaea;
        color: #ac3838;
    }

    .eligibility-status-secondary {
        background: #edf1f5;
        color: #64748b;
    }

    /* Current eligibility panel */

    .eligibility-current {
        padding: 25px;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        background: #f8fafc;
        height: 100%;
        text-align: center;
    }

    .eligibility-current-icon {
        display: grid;
        place-items: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 17px;
        border-radius: 50%;
        font-size: 30px;
    }

    .eligibility-current-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 12px;
    }

    .eligibility-current-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f2a43;
        margin-bottom: 12px;
    }

    .eligibility-detail {
        border-bottom: 1px solid #e7edf3;
        padding: 14px 0;
    }

    .eligibility-detail:last-child {
        border-bottom: 0;
    }

    .eligibility-detail-label {
        font-size: 12px;
        color: #607387;
        margin-bottom: 6px;
    }

    .eligibility-detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #23384d;
        overflow-wrap: anywhere;
    }

    .eligibility-notes {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        line-height: 1.8;
        color: #334155;
        font-size: 13px;
    }

    /* Information notice */

    .eligibility-notice {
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

    .eligibility-notice i {
        color: #176da3;
        font-size: 22px;
    }

    /* Form fields */

    .eligibility-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 9px;
    }

    .eligibility-page .form-control,
    .eligibility-page .form-select {
        min-height: 46px;
        border: 1px solid #d4dfe8;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        color: #23384d;
    }

    .eligibility-page .form-select {
        padding-right: 35px;
    }

    .eligibility-page .form-control:focus,
    .eligibility-page .form-select:focus {
        border-color: #176da3;
        box-shadow: 0 0 0 3px rgba(23,109,163,.10);
    }

    .eligibility-page .is-invalid {
        border-color: #c54848;
    }

    .eligibility-page textarea.form-control {
        min-height: 150px;
        line-height: 1.8;
        resize: vertical;
    }

    .eligibility-page .form-text {
        font-size: 11px;
        color: #607387;
        line-height: 1.7;
        margin-top: 8px;
    }

    /* Decision selection */

    .eligibility-decision-panel {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        padding: 22px;
        margin-bottom: 25px;
    }

    .eligibility-decision-preview {
        border: 1px solid #e0e9ef;
        border-radius: 8px;
        padding: 15px;
        margin-top: 16px;
        background: #ffffff;
    }

    .eligibility-character-count {
        font-size: 11px;
        color: #607387;
        text-align: right;
        margin-top: 7px;
    }

    /* Action buttons */

    .eligibility-page .btn {
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .eligibility-save {
        background: #24774b;
        color: #ffffff;
        border: 1px solid #24774b;
    }

    .eligibility-save:hover {
        background: #1d603d;
        border-color: #1d603d;
        color: #ffffff;
    }

    .eligibility-footer {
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

    /* Review history timeline */

    .eligibility-timeline {
        border-left: 2px solid #d6e5f1;
        margin-left: 9px;
        padding-left: 30px;
    }

    .eligibility-record {
        position: relative;
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 11px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .eligibility-record::before {
        content: '';
        position: absolute;
        top: 25px;
        left: -39px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        background: #176da3;
        box-shadow: 0 0 0 2px #b9d3e6;
    }

    .eligibility-record:last-child {
        margin-bottom: 0;
    }

    .eligibility-record-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }

    .eligibility-record-notes {
        background: #f8fafc;
        border: 1px solid #e0e9ef;
        border-radius: 8px;
        padding: 17px;
        margin-top: 16px;
    }

    .eligibility-count {
        display: inline-block;
        background: #eaf3fb;
        color: #176da3;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Sidebar */

    .eligibility-guide {
        background: #ffffff;
        border: 1px solid #e0e9ef;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 18px rgba(15,42,67,.05);
    }

    .eligibility-guide h2 {
        color: #0f2a43;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .eligibility-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        color: #607387;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    .eligibility-guide-item:last-child {
        margin-bottom: 0;
    }

    .eligibility-guide-item i {
        color: #176da3;
        font-size: 17px;
    }

    .eligibility-warning {
        background: #fff8e9;
        border: 1px solid #efdfb8;
        border-radius: 11px;
        padding: 20px;
        color: #77551b;
    }

    .eligibility-warning h2 {
        color: #77551b;
        font-size: 14px;
        font-weight: 700;
    }

    .eligibility-warning p {
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* Empty state */

    .eligibility-empty {
        text-align: center;
        padding: 40px 20px;
        color: #607387;
    }

    .eligibility-empty-icon {
        display: grid;
        place-items: center;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #edf3f8;
        color: #8ca7bd;
        font-size: 32px;
        margin: 0 auto 17px;
    }

    .eligibility-empty h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f2a43;
    }

    /* Pagination */

    .eligibility-page .pagination {
        flex-wrap: wrap;
        gap: 4px;
    }

    .eligibility-page .page-link {
        border-radius: 6px;
        font-size: 12px;
        color: #176da3;
    }

    .eligibility-page .page-item.active .page-link {
        background: #176da3;
        border-color: #176da3;
        color: #ffffff;
    }

    /* Responsive design */

    @media (max-width: 767px) {

        .eligibility-header h1 {
            font-size: 24px;
        }

        .eligibility-banner,
        .eligibility-card-header,
        .eligibility-card-body,
        .eligibility-footer,
        .eligibility-record,
        .eligibility-decision-panel {
            padding: 18px;
        }

        .eligibility-study-label {
            width: 100%;
        }

        .eligibility-timeline {
            padding-left: 20px;
            margin-left: 5px;
        }

        .eligibility-record::before {
            left: -29px;
        }

    }

</style>
@endpush

@section('content')

@php

    $eligibilityBn = app()->getLocale() === 'bn';

    $eligibilityLabels = [
        'Eligibility Review' =>
            'গবেষণায় অংশগ্রহণের যোগ্যতা পর্যালোচনা',

        'Eligible' => 'যোগ্য',
        'Pending Review' => 'পর্যালোচনাধীন',
        'Not Eligible' => 'অযোগ্য',
        'Unknown Status' => 'অজানা অবস্থা',
        'Not Reviewed' => 'পর্যালোচনা করা হয়নি',

        'CLINICAL WORKSPACE / STUDY ELIGIBILITY' =>
            'ক্লিনিক্যাল কার্যক্ষেত্র / গবেষণায় অংশগ্রহণের যোগ্যতা',

        'Patient Eligibility Review' =>
            'রোগীর যোগ্যতা পর্যালোচনা',

        'Review and document patient eligibility for participation in the research study.' =>
            'গবেষণায় অংশগ্রহণের জন্য রোগীর যোগ্যতা পর্যালোচনা ও নথিভুক্ত করুন।',

        'Back to Patient Profile' =>
            'রোগীর প্রোফাইলে ফিরে যান',

        'Study Code' => 'গবেষণা কোড',

        'Patient ID' => 'রোগীর আইডি',

        'Research Eligibility Assessment' =>
            'গবেষণায় অংশগ্রহণের যোগ্যতা মূল্যায়ন',

        'Current Eligibility Status' =>
            'বর্তমান যোগ্যতার অবস্থা',

        'Latest recorded eligibility review.' =>
            'সর্বশেষ নথিভুক্ত যোগ্যতা পর্যালোচনা।',

        'Current Research Eligibility' =>
            'গবেষণায় অংশগ্রহণের বর্তমান যোগ্যতা',

        'Based on the latest saved review.' =>
            'সর্বশেষ সংরক্ষিত পর্যালোচনার ভিত্তিতে।',

        'No eligibility review has been recorded.' =>
            'কোনো যোগ্যতা পর্যালোচনা নথিভুক্ত করা হয়নি।',

        'Reviewed By' => 'পর্যালোচনা করেছেন',

        'Reviewer unavailable' =>
            'পর্যালোচনাকারী অনুপলব্ধ',

        'Not recorded' => 'নথিভুক্ত নয়',

        'Review Date & Time' =>
            'পর্যালোচনার তারিখ ও সময়',

        'Latest Review Notes' =>
            'সর্বশেষ পর্যালোচনার নোট',

        'No review notes recorded.' =>
            'কোনো পর্যালোচনার নোট নথিভুক্ত নেই।',

        'Eligibility Review Instructions' =>
            'যোগ্যতা পর্যালোচনার নির্দেশনা',

        'Record eligibility decisions using the approved study criteria.' =>
            'অনুমোদিত গবেষণার মানদণ্ড অনুযায়ী যোগ্যতার সিদ্ধান্ত নথিভুক্ত করুন।',

        'Each saved review creates a new entry in the review history.' =>
            'প্রতিটি সংরক্ষিত পর্যালোচনা পর্যালোচনার ইতিহাসে একটি নতুন রেকর্ড তৈরি করে।',

        'Eligibility decisions are recorded by authorized reviewers and are not automatically determined by this page.' =>
            'অনুমোদিত পর্যালোচনাকারীরা যোগ্যতার সিদ্ধান্ত নথিভুক্ত করেন। এই পৃষ্ঠা স্বয়ংক্রিয়ভাবে যোগ্যতা নির্ধারণ করে না।',

        'Please correct the following errors:' =>
            'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',

        'Record New Eligibility Review' =>
            'নতুন যোগ্যতা পর্যালোচনা নথিভুক্ত করুন',

        'Document an authorized study eligibility decision.' =>
            'অনুমোদিত গবেষণা যোগ্যতার সিদ্ধান্ত নথিভুক্ত করুন।',

        'Eligibility Decision' =>
            'যোগ্যতার সিদ্ধান্ত',

        'Selected Decision — Not Yet Saved' =>
            'নির্বাচিত সিদ্ধান্ত — এখনো সংরক্ষিত হয়নি',

        'Review Notes' =>
            'পর্যালোচনার নোট',

        'Document the review findings and reason for the eligibility decision' =>
            'পর্যালোচনার ফলাফল ও যোগ্যতার সিদ্ধান্তের কারণ নথিভুক্ত করুন',

        'An explanation is required for Not Eligible.' =>
            'অযোগ্য নির্বাচন করলে ব্যাখ্যা প্রদান করা আবশ্যক।',

        'Previous reviews will remain in the history.' =>
            'পূর্ববর্তী পর্যালোচনাগুলো ইতিহাসে সংরক্ষিত থাকবে।',

        'Cancel' => 'বাতিল করুন',

        'Save Eligibility Review' =>
            'যোগ্যতা পর্যালোচনা সংরক্ষণ করুন',

        'Decision Guide' =>
            'সিদ্ধান্ত গ্রহণের নির্দেশিকা',

        'Record when the authorized reviewer determines that the approved study criteria are met.' =>
            'অনুমোদিত পর্যালোচনাকারী গবেষণার নির্ধারিত মানদণ্ড পূরণ হয়েছে বলে সিদ্ধান্ত দিলে নথিভুক্ত করুন।',

        'Record when the eligibility assessment remains incomplete.' =>
            'যোগ্যতা মূল্যায়ন অসম্পূর্ণ থাকলে নথিভুক্ত করুন।',

        'Record the review decision and provide an explanation.' =>
            'পর্যালোচনার সিদ্ধান্ত নথিভুক্ত করুন এবং ব্যাখ্যা প্রদান করুন।',

        'Important' => 'গুরুত্বপূর্ণ',

        'Eligibility must be assessed against the approved research protocol.' =>
            'অনুমোদিত গবেষণা প্রোটোকল অনুযায়ী যোগ্যতা মূল্যায়ন করতে হবে।',

        'An eligibility decision is not a substitute for documented patient consent.' =>
            'যোগ্যতার সিদ্ধান্ত রোগীর নথিভুক্ত সম্মতিপত্রের বিকল্প নয়।',

        'You can view existing eligibility records, but your account is not authorized to submit eligibility reviews.' =>
            'আপনি বিদ্যমান যোগ্যতার রেকর্ড দেখতে পারবেন, তবে আপনার অ্যাকাউন্ট যোগ্যতা পর্যালোচনা জমা দেওয়ার জন্য অনুমোদিত নয়।',

        'Eligibility Review History' =>
            'যোগ্যতা পর্যালোচনার ইতিহাস',

        'Review previously recorded eligibility decisions.' =>
            'পূর্বে নথিভুক্ত যোগ্যতার সিদ্ধান্তগুলো পর্যালোচনা করুন।',

        'Reviews on This Page' =>
            'এই পৃষ্ঠায় পর্যালোচনা',

        'Date not recorded' =>
            'তারিখ নথিভুক্ত নয়',

        'Reviewer' =>
            'পর্যালোচনাকারী',

        'No notes recorded.' =>
            'কোনো নোট নথিভুক্ত নেই।',

        'No Eligibility Reviews Recorded' =>
            'কোনো যোগ্যতা পর্যালোচনা নথিভুক্ত নেই',

        'No eligibility decisions have been recorded for this patient.' =>
            'এই রোগীর কোনো যোগ্যতার সিদ্ধান্ত নথিভুক্ত করা হয়নি।',

        'Record First Review' =>
            'প্রথম পর্যালোচনা নথিভুক্ত করুন',

        'Confidential research information — authorized access only.' =>
            'গোপনীয় গবেষণার তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
    ];

    $trEligibility = static fn(string $label): string =>
        $eligibilityBn
            ? ($eligibilityLabels[$label] ?? $label)
            : $label;

    $statusLabels = [
        'eligible' => $trEligibility('Eligible'),
        'pending' => $trEligibility('Pending Review'),
        'not_eligible' => $trEligibility('Not Eligible'),
    ];

    $statusColors = [
        'eligible' => 'success',
        'pending' => 'warning',
        'not_eligible' => 'danger',
    ];

    $statusIcons = [
        'eligible' => 'check-circle',
        'pending' => 'hourglass-split',
        'not_eligible' => 'x-circle',
    ];

    $currentStatus = $latestReview?->status;

    $currentLabel = $latestReview
        ? ($statusLabels[$currentStatus] ?? $trEligibility('Unknown Status'))
        : $trEligibility('Not Reviewed');

    $currentColor = $statusColors[$currentStatus]
        ?? 'secondary';

    $currentIcon = $statusIcons[$currentStatus]
        ?? 'question-circle';

@endphp
@can('view-patient-records')

<div class="eligibility-page">

    {{-- Page heading --}}

    <header class="eligibility-header">

        <div>

            <p class="eligibility-eyebrow">
                {{ $trEligibility('CLINICAL WORKSPACE / STUDY ELIGIBILITY') }}
            </p>

            <h1>{{ $trEligibility('Patient Eligibility Review') }}</h1>

            <p class="text-secondary mb-0">

                {{ $trEligibility('Review and document patient eligibility for participation in the research study.') }}

            </p>

        </div>

        <a href="{{ route('patients.show', $patient) }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            {{ $trEligibility('Back to Patient Profile') }}

        </a>

    </header>

    {{-- Patient information banner --}}

    <section class="eligibility-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="eligibility-avatar">

                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}

                </div>

                <div>

                    <h2>{{ $patient->full_name }}</h2>

                    <div class="eligibility-patient-code">

                        {{ $trEligibility('Study Code') }}: {{ $patient->study_code }}

                    </div>

                    <div class="eligibility-patient-code">

                        {{ $trEligibility('Patient ID') }}: #{{ $patient->patient_id }}

                    </div>

                </div>

            </div>

            <div class="eligibility-study-label">

                <i class="bi bi-clipboard2-check me-1"></i>

                {{ $trEligibility('Research Eligibility Assessment') }}

            </div>

        </div>

    </section>

    {{-- Current eligibility --}}

    <section class="eligibility-card">

        <header class="eligibility-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="eligibility-card-icon">

                    <i class="bi bi-person-check"></i>

                </div>

                <div>

                    <h2>{{ $trEligibility('Current Eligibility Status') }}</h2>

                    <p class="small text-secondary mb-0">

                        {{ $trEligibility('Latest recorded eligibility review.') }}

                    </p>

                </div>

            </div>

        </header>

        <div class="eligibility-card-body">

            <div class="row g-4">

                {{-- Current decision card --}}

                <div class="col-md-5">

                    <div class="eligibility-current">

                        <div class="eligibility-current-icon eligibility-status-{{ $currentColor }}">

                            <i class="bi bi-{{ $currentIcon }}"></i>

                        </div>

                        <p class="eligibility-current-label">

                            {{ $trEligibility('Current Research Eligibility') }}

                        </p>

                        <h3 class="eligibility-current-title">

                            {{ $currentLabel }}

                        </h3>

                        <span class="eligibility-status eligibility-status-{{ $currentColor }}">

                            <i class="bi bi-{{ $currentIcon }}"></i>

                            {{ $currentLabel }}

                        </span>

                        <p class="small text-secondary mt-3 mb-0">

                            {{ $latestReview
                                ? $trEligibility('Based on the latest saved review.')
                                : $trEligibility('No eligibility review has been recorded.') }}

                        </p>

                    </div>

                </div>

                {{-- Reviewer information --}}

                <div class="col-md-7">

                    <div class="eligibility-detail">

                        <div class="eligibility-detail-label">

                            <i class="bi bi-person me-1"></i>

                            {{ $trEligibility('Reviewed By') }}

                        </div>

                        <div class="eligibility-detail-value">

                            {{ $latestReview
                                ? ($latestReview->reviewer?->name
                                    ?? $trEligibility('Reviewer unavailable'))
                                : $trEligibility('Not recorded') }}

                        </div>

                    </div>

                    <div class="eligibility-detail">

                        <div class="eligibility-detail-label">

                            <i class="bi bi-calendar-event me-1"></i>

                            {{ $trEligibility('Review Date & Time') }}

                        </div>

                        <div class="eligibility-detail-value">

                            {{ $latestReview?->reviewed_at?->format('d M Y, h:i A')
                                ?? $trEligibility('Not recorded') }}

                        </div>

                    </div>

                    <div class="eligibility-detail">

                        <div class="eligibility-detail-label">

                            <i class="bi bi-journal-text me-1"></i>

                            {{ $trEligibility('Latest Review Notes') }}

                        </div>

                        <div class="eligibility-notes">{{ $latestReview?->notes ?: $trEligibility('No review notes recorded.') }}</div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- Review instructions --}}

    <div class="eligibility-notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <strong>{{ $trEligibility('Eligibility Review Instructions') }}</strong>

            <p class="mb-0 mt-1">

                {{ $trEligibility('Record eligibility decisions using the approved study criteria.') }}

                {{ $trEligibility('Each saved review creates a new entry in the review history.') }}

                {{ $trEligibility('Eligibility decisions are recorded by authorized reviewers and are not automatically determined by this page.') }}

            </p>

        </div>

    </div>

    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="alert alert-danger mb-4" role="alert">

            <strong>{{ $trEligibility('Please correct the following errors:') }}</strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Preserve original authorization gate --}}

    @can('review-patient-eligibility')

        <div class="row g-4">

            {{-- New eligibility review form --}}

            <div class="col-12 col-xl-9">

                <section class="eligibility-card"
                         id="new-eligibility-review">

                    <header class="eligibility-card-header">

                        <div class="d-flex align-items-center gap-3">

                            <div class="eligibility-card-icon">

                                <i class="bi bi-pencil-square"></i>

                            </div>

                            <div>

                                <h2>{{ $trEligibility('Record New Eligibility Review') }}</h2>

                                <p class="small text-secondary mb-0">

                                    {{ $trEligibility('Document an authorized study eligibility decision.') }}

                                </p>

                            </div>

                        </div>

                    </header>

                    <form
                        id="eligibility-form"
                        method="POST"
                        action="{{ route('patients.eligibility.store', $patient) }}"
                    >

                        @csrf

                        <div class="eligibility-card-body">

                            {{-- Eligibility decision --}}

                            <div class="eligibility-decision-panel">

                                <label for="status"
                                       class="form-label">

                                    {{ $trEligibility('Eligibility Decision') }}

                                    <span class="text-danger">*</span>

                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required
                                >

                                    @foreach ($statusLabels as $value => $label)

                                        <option
                                            value="{{ $value }}"
                                            @selected(old('status', 'pending') === $value)
                                        >

                                            {{ $label }}

                                        </option>

                                    @endforeach

                                </select>

                                @error('status')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                                {{-- Dynamic decision preview --}}

                                <div class="eligibility-decision-preview">

                                    <div class="small text-secondary mb-2">

                                        {{ $trEligibility('Selected Decision — Not Yet Saved') }}

                                    </div>

                                    <span
                                        id="eligibility-preview"
                                        class="eligibility-status eligibility-status-warning"
                                        role="status"
                                        aria-live="polite"
                                    >

                                        {{ $trEligibility('Pending Review') }}

                                    </span>

                                </div>

                            </div>

                            {{-- Review notes --}}

                            <div>

                                <label for="notes"
                                       class="form-label">

                                    {{ $trEligibility('Review Notes') }}

                                    <span
                                        id="eligibility-notes-required"
                                        class="text-danger"
                                        hidden
                                    >*</span>

                                </label>

                                <textarea
                                    id="notes"
                                    name="notes"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    rows="5"
                                    maxlength="10000"
                                    aria-describedby="notes-help"
                                    placeholder="{{ $trEligibility('Document the review findings and reason for the eligibility decision') }}"
                                >{{ old('notes') }}</textarea>

                                @error('notes')

                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>

                                @enderror

                                <div
                                    id="notes-help"
                                    class="form-text"
                                >

                                    {{ $trEligibility('An explanation is required for Not Eligible.') }}

                                </div>

                                <div
                                    id="eligibility-notes-count"
                                    class="eligibility-character-count"
                                >

                                    0 / 10000

                                </div>

                            </div>

                        </div>

                        {{-- Save and cancel buttons --}}

                        <div class="eligibility-footer">

                            <span class="small text-secondary">

                                <i class="bi bi-clock-history me-1"></i>

                                {{ $trEligibility('Previous reviews will remain in the history.') }}

                            </span>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route('patients.show', $patient) }}"
                                   class="btn btn-outline-secondary">

                                    <i class="bi bi-x-circle me-1"></i>

                                    {{ $trEligibility('Cancel') }}

                                </a>

                                <button
                                    type="submit"
                                    class="btn eligibility-save"
                                >

                                    <i class="bi bi-check-circle me-1"></i>

                                    {{ $trEligibility('Save Eligibility Review') }}

                                </button>

                            </div>

                        </div>

                    </form>

                </section>

            </div>

            {{-- Review guide sidebar --}}

            <div class="col-12 col-xl-3">

                <aside class="eligibility-guide">

                    <h2>{{ $trEligibility('Decision Guide') }}</h2>

                    <div class="eligibility-guide-item">

                        <i class="bi bi-check-circle text-success"></i>

                        <div>

                            <strong>{{ $trEligibility('Eligible') }}</strong>

                            <div>

                                {{ $trEligibility('Record when the authorized reviewer determines that the approved study criteria are met.') }}

                            </div>

                        </div>

                    </div>

                    <div class="eligibility-guide-item">

                        <i class="bi bi-hourglass-split text-warning"></i>

                        <div>

                            <strong>{{ $trEligibility('Pending Review') }}</strong>

                            <div>

                                {{ $trEligibility('Record when the eligibility assessment remains incomplete.') }}

                            </div>

                        </div>

                    </div>

                    <div class="eligibility-guide-item">

                        <i class="bi bi-x-circle text-danger"></i>

                        <div>

                            <strong>{{ $trEligibility('Not Eligible') }}</strong>

                            <div>

                                {{ $trEligibility('Record the review decision and provide an explanation.') }}

                            </div>

                        </div>

                    </div>

                </aside>

                <aside class="eligibility-warning">

                    <h2>

                        <i class="bi bi-exclamation-triangle me-1"></i>

                        {{ $trEligibility('Important') }}

                    </h2>

                    <p>

                        {{ $trEligibility('Eligibility must be assessed against the approved research protocol.') }}

                        {{ $trEligibility('An eligibility decision is not a substitute for documented patient consent.') }}

                    </p>

                </aside>

            </div>

        </div>

    @else

        <div class="alert alert-secondary mb-4">

            <i class="bi bi-lock me-1"></i>

            {{ $trEligibility('You can view existing eligibility records, but your account is not authorized to submit eligibility reviews.') }}

        </div>

    @endcan

    {{-- Eligibility review history --}}

    <section class="eligibility-card"
             id="eligibility-history">

        <header class="eligibility-card-header">

            <div class="d-flex align-items-center gap-3">

                <div class="eligibility-card-icon">

                    <i class="bi bi-clock-history"></i>

                </div>

                <div>

                    <h2>{{ $trEligibility('Eligibility Review History') }}</h2>

                    <p class="small text-secondary mb-0">

                        {{ $trEligibility('Review previously recorded eligibility decisions.') }}

                    </p>

                </div>

            </div>

            <span class="eligibility-count">

                {{ $reviews->count() }} {{ $trEligibility('Reviews on This Page') }}

            </span>

        </header>

        <div class="eligibility-card-body">

            @if ($reviews->isNotEmpty())

                <div class="eligibility-timeline">

                    @foreach ($reviews as $review)

                        <article class="eligibility-record">

                            {{-- Review status and date --}}

                            <header class="eligibility-record-header">

                                <span class="eligibility-status eligibility-status-{{ $statusColors[$review->status] ?? 'secondary' }}">

                                    <i class="bi bi-{{ $statusIcons[$review->status] ?? 'question-circle' }}"></i>

                                    {{ $statusLabels[$review->status]
                                        ?? $trEligibility('Unknown Status') }}

                                </span>

                                <span class="small text-secondary">

                                    <i class="bi bi-calendar-event me-1"></i>

                                    {{ $review->reviewed_at?->format('d M Y, h:i A')
                                        ?? $trEligibility('Date not recorded') }}

                                </span>

                            </header>

                            {{-- Reviewer information --}}

                            <div class="eligibility-detail-label">

                                <i class="bi bi-person me-1"></i>

                                {{ $trEligibility('Reviewer') }}

                            </div>

                            <div class="eligibility-detail-value">

                                {{ $review->reviewer?->name
                                    ?? $trEligibility('Reviewer unavailable') }}

                            </div>

                            {{-- Saved review notes --}}

                            <div class="eligibility-record-notes">

                                <div class="eligibility-detail-label">

                                    <i class="bi bi-journal-text me-1"></i>

                                    {{ $trEligibility('Review Notes') }}

                                </div>

                                <div class="eligibility-notes">{{ $review->notes ?: $trEligibility('No notes recorded.') }}</div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="eligibility-empty">

                    <div class="eligibility-empty-icon">

                        <i class="bi bi-clipboard2-check"></i>

                    </div>

                    <h3>{{ $trEligibility('No Eligibility Reviews Recorded') }}</h3>

                    <p>

                        {{ $trEligibility('No eligibility decisions have been recorded for this patient.') }}

                    </p>

                    @can('review-patient-eligibility')

                        <a
                            href="#new-eligibility-review"
                            class="btn btn-outline-primary"
                        >

                            <i class="bi bi-plus-circle me-1"></i>

                            {{ $trEligibility('Record First Review') }}

                        </a>

                    @endcan

                </div>

            @endif

            {{-- Preserve original pagination --}}

            @if ($reviews->hasPages())

                <div class="mt-4">

                    {{ $reviews->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </div>

    </section>

    {{-- Confidentiality notice --}}

    <div class="small text-secondary text-center py-3">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $trEligibility('Confidential research information — authorized access only.') }}

    </div>

</div>

@endcan

@endsection

@push('scripts')

<script>

    (() => {

        const form = document.getElementById(
            'eligibility-form'
        );

        const status = document.getElementById('status');

        const notes = document.getElementById('notes');

        const preview = document.getElementById(
            'eligibility-preview'
        );

        const requiredMarker = document.getElementById(
            'eligibility-notes-required'
        );

        const counter = document.getElementById(
            'eligibility-notes-count'
        );

        if (
            !form || !status || !notes ||
            !preview || !requiredMarker || !counter
        ) {
            return;
        }

        const decisions = {

            eligible: {
                label: {{ Illuminate\Support\Js::from($trEligibility('Eligible')) }},
                color: 'success'
            },

            pending: {
                label: {{ Illuminate\Support\Js::from($trEligibility('Pending Review')) }},
                color: 'warning'
            },

            not_eligible: {
                label: {{ Illuminate\Support\Js::from($trEligibility('Not Eligible')) }},
                color: 'danger'
            }

        };

        /* Dynamic decision preview */

        const updateDecision = () => {

            const decision = decisions[status.value];

            if (!decision) {
                return;
            }

            preview.className =
                'eligibility-status eligibility-status-' +
                decision.color;

            preview.textContent = decision.label;

            const needsExplanation =
                status.value === 'not_eligible';

            notes.required = needsExplanation;

            requiredMarker.hidden = !needsExplanation;

        };

        /* Character counter */

        const updateCounter = () => {

            counter.textContent =
                notes.value.length + ' / 10000';

        };

        status.addEventListener(
            'change',
            updateDecision
        );

        notes.addEventListener(
            'input',
            updateCounter
        );

        /* Confirmation before saving */

        form.addEventListener('submit', event => {

            if (
                status.value === 'not_eligible' &&
                notes.value.trim() === ''
            ) {

                event.preventDefault();

                notes.focus();

                alert(
                    'Please provide an explanation for the Not Eligible decision.'
                );

                return;

            }

            if (!window.confirm(
                'Save this eligibility decision as a new review record?'
            )) {

                event.preventDefault();

            }

        });

        updateDecision();

        updateCounter();

    })();

</script>

@endpush
