@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'ওষুধ সেবনে নিয়মানুবর্তিতা'
    : 'Medication Adherence')

@push('styles')
<style>
.adherence-page{color:#23384d;font-size:14px}
.adherence-header{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:24px}
.adherence-header h1{font-size:30px;font-weight:700;color:#0f2a43;margin-bottom:6px}
.adherence-eyebrow{font-size:11px;font-weight:700;letter-spacing:1.4px;color:#176da3;margin-bottom:8px}
.adherence-banner{background:linear-gradient(120deg,#0f2a43,#205879);padding:26px;border-radius:14px;color:#fff;margin-bottom:24px}
.adherence-avatar{display:grid;place-items:center;width:65px;height:65px;flex-shrink:0;border-radius:14px;background:rgba(255,255,255,.15);font-size:28px;font-weight:700}
.adherence-banner h2{color:#fff;font-size:23px;font-weight:700;margin-bottom:6px}
.adherence-patient-code{font-size:12px;color:#c5dce9;line-height:1.8}
.adherence-visit{padding:12px 18px;border:1px solid rgba(255,255,255,.25);border-radius:9px;background:rgba(255,255,255,.15)}
.adherence-visit small{display:block;font-size:11px;color:#c5dce9;margin-bottom:5px}
.adherence-medication{background:#fff;border:1px solid #e0e9ef;border-radius:14px;padding:24px;margin-bottom:24px;box-shadow:0 4px 20px rgba(15,42,67,.05)}
.adherence-medication-icon{display:grid;place-items:center;width:55px;height:55px;flex-shrink:0;background:#eaf3fb;color:#176da3;border-radius:12px;font-size:26px}
.adherence-medication h2{font-size:20px;font-weight:700;color:#0f2a43;margin-bottom:5px}
.adherence-detail-label{font-size:12px;color:#607387;margin-bottom:6px}
.adherence-detail-value{font-size:15px;font-weight:600;color:#23384d;overflow-wrap:anywhere}
.adherence-card{background:#fff;border:1px solid #e0e9ef;border-radius:14px;margin-bottom:24px;box-shadow:0 4px 20px rgba(15,42,67,.05);scroll-margin-top:100px}
.adherence-card-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;padding:22px 24px;border-bottom:1px solid #e0e9ef}
.adherence-card-icon{display:grid;place-items:center;width:46px;height:46px;flex-shrink:0;background:#eaf3fb;color:#176da3;border-radius:11px;font-size:22px}
.adherence-card-header h2{font-size:17px;font-weight:700;color:#0f2a43;margin-bottom:5px}
.adherence-card-body{padding:25px}
.adherence-result{background:#f8fafc;border:1px solid #e0e9ef;border-radius:11px;padding:22px;height:100%}
.adherence-result-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:9px;color:#176da3;background:#eaf3fb;font-size:20px;margin-bottom:14px}
.adherence-result-label{font-size:12px;color:#607387;font-weight:500;margin-bottom:8px}
.adherence-result-value{color:#0f2a43;font-size:23px;font-weight:700;overflow-wrap:anywhere;margin-bottom:0}
.adherence-percentage{font-size:34px;color:#176da3;font-weight:700;margin-bottom:0}
.adherence-progress{height:10px;border-radius:20px;background:#e0e9ef;overflow:hidden;margin-top:18px}
.adherence-progress-bar{height:100%;background:#176da3;border-radius:20px}
.adherence-progress-labels{display:flex;justify-content:space-between;color:#607387;font-size:10px;margin-top:6px}
.adherence-readonly{background:#edf3f8;color:#526579;padding:7px 12px;border-radius:20px;font-size:11px;font-weight:600}
.adherence-notice{display:flex;align-items:flex-start;gap:12px;padding:18px;background:#eef6fc;border:1px solid #d6e5f1;border-left:4px solid #176da3;border-radius:9px;margin-bottom:24px;font-size:12px;line-height:1.8}
.adherence-notice i{color:#176da3;font-size:22px}
.adherence-section-title{color:#176da3;font-size:16px;font-weight:700;border-bottom:1px solid #e0e9ef;padding-bottom:14px;margin-bottom:20px}
.adherence-page .form-label{font-size:13px;font-weight:600;color:#334155;margin-bottom:9px}
.adherence-page .form-control,.adherence-page .form-select{min-height:46px;border:1px solid #d4dfe8;border-radius:8px;padding:11px 14px;font-size:13px;color:#23384d}
.adherence-page .form-select{padding-right:35px}
.adherence-page .form-control:focus,.adherence-page .form-select:focus{border-color:#176da3;box-shadow:0 0 0 3px rgba(23,109,163,.10)}
.adherence-page .is-invalid{border-color:#c54848}
.adherence-page textarea.form-control{min-height:100px;resize:vertical}
.adherence-page .form-text{font-size:11px;color:#607387;line-height:1.7;margin-top:7px}
.adherence-page .invalid-feedback{font-size:12px}
.adherence-page [hidden]{display:none!important}
.adherence-count-panel{background:#f8fafc;border:1px solid #e0e9ef;border-radius:11px;padding:22px;margin-bottom:26px}
.adherence-count-field{background:#fff;border:1px solid #e0e9ef;border-radius:9px;padding:18px;height:100%}
.adherence-count-field i{color:#176da3;font-size:21px;margin-bottom:10px}
.adherence-page .btn{padding:11px 18px;font-size:13px;font-weight:600;border-radius:8px}
.adherence-save{background:#24774b;border:1px solid #24774b;color:#fff}
.adherence-save:hover{background:#1d603d;border-color:#1d603d;color:#fff}
.adherence-footer{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;padding:22px 25px;background:#f8fafc;border-top:1px solid #e0e9ef;border-radius:0 0 14px 14px}
.adherence-guide{background:#fff;border:1px solid #e0e9ef;border-radius:12px;padding:22px;margin-bottom:20px;box-shadow:0 4px 18px rgba(15,42,67,.05)}
.adherence-guide h2{font-size:16px;font-weight:700;color:#0f2a43;margin-bottom:18px}
.adherence-guide-item{display:flex;align-items:flex-start;gap:10px;color:#607387;font-size:12px;line-height:1.8;margin-bottom:16px}
.adherence-guide-item:last-child{margin-bottom:0}
.adherence-guide-item i{color:#176da3;font-size:17px}
.adherence-warning{background:#fff8e9;border:1px solid #efdfb8;color:#77551b;border-radius:11px;padding:20px}
.adherence-warning h2{font-size:14px;font-weight:700;color:#77551b}
.adherence-warning p{font-size:12px;line-height:1.8;margin-bottom:0}
html[lang="bn"] .adherence-eyebrow{letter-spacing:.3px}
html[lang="bn"] .adherence-page .form-label{line-height:1.8}
@media(max-width:767px){
    .adherence-header h1{font-size:24px}
    .adherence-banner,.adherence-medication,.adherence-card-header,
    .adherence-card-body,.adherence-footer{padding:18px}
    .adherence-visit{width:100%}
    .adherence-percentage{font-size:29px}
}
</style>
@endpush

@section('content')
@php
    $adherenceBn = app()->getLocale() === 'bn';
    $canEditAdherence = $studyVisit->visited_at === null &&
    (auth()->user()?->can('record-adherence') ?? false);

    $adherenceLabels = [
        'CLINICAL WORKSPACE / MEDICATION ADHERENCE' => 'ক্লিনিক্যাল কার্যক্ষেত্র / ওষুধ সেবনে নিয়মানুবর্তিতা',
        'Medication Adherence Assessment' => 'ওষুধ সেবনে নিয়মানুবর্তিতার মূল্যায়ন',
        'Record medication use and review saved adherence assessments.' => 'ওষুধ সেবনের তথ্য নথিভুক্ত ও সংরক্ষিত মূল্যায়ন পর্যালোচনা করুন।',
        'Patient Profile' => 'রোগীর প্রোফাইল',
        'Treatment List' => 'চিকিৎসার তালিকা',
        'Study Code' => 'গবেষণা কোড',
        'Patient ID' => 'রোগীর আইডি',
        'Study Visit' => 'গবেষণা ভিজিট',
        'Selected Medication' => 'নির্বাচিত ওষুধ',
        'Prescribed Dose' => 'নির্ধারিত ডোজ',
        'Frequency' => 'সেবনের ঘনত্ব',
        'Not recorded' => 'নথিভুক্ত নয়',
        'Saved Adherence Assessment' => 'সংরক্ষিত নিয়মানুবর্তিতার মূল্যায়ন',
        'Calculated results from the existing saved assessment.' => 'সংরক্ষিত মূল্যায়ন থেকে গণনাকৃত ফলাফল।',
        'Auto-calculated' => 'স্বয়ংক্রিয়ভাবে গণনাকৃত',
        'Adherence Percentage' => 'নিয়মানুবর্তিতার শতকরা হার',
        'Not calculated' => 'গণনা করা হয়নি',
        'Saved adherence percentage' => 'সংরক্ষিত নিয়মানুবর্তিতার শতকরা হার',
        'Review the tablet-count discrepancy.' => 'ট্যাবলেট গণনার অসংগতি পর্যালোচনা করুন।',
        'Adherence Category' => 'নিয়মানুবর্তিতার শ্রেণি',
        'Category from the saved assessment.' => 'সংরক্ষিত মূল্যায়ন অনুযায়ী শ্রেণি।',
        'Tablet Count Basis' => 'ট্যাবলেট গণনার ভিত্তি',
        'Expected / Taken' => 'প্রত্যাশিত / সেবনকৃত',
        'Prescribed / Returned' => 'নির্ধারিত / ফেরত দেওয়া',
        'Method used for the saved tablet counts.' => 'সংরক্ষিত ট্যাবলেট গণনার পদ্ধতি।',
        'Saved assessment date:' => 'সংরক্ষিত মূল্যায়নের তারিখ:',
        'Adherence Recording Instructions' => 'নিয়মানুবর্তিতার তথ্য নথিভুক্ত করার নির্দেশনা',
        'Enter tablet counts for the same assessment period. Leave both counts blank when unavailable. Review supply or tablet-count discrepancies before saving. Calculated results are updated after saving the assessment.' =>
            'একই মূল্যায়ন সময়কালের ট্যাবলেট সংখ্যা লিখুন। তথ্য না থাকলে উভয় ঘর খালি রাখুন। সংরক্ষণের আগে সরবরাহ বা ট্যাবলেট গণনার অসংগতি পর্যালোচনা করুন। মূল্যায়ন সংরক্ষণের পর গণনাকৃত ফলাফল হালনাগাদ হবে।',
        'Please correct the following errors:' => 'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',
        'Adherence Assessment' => 'নিয়মানুবর্তিতার মূল্যায়ন',
        'Record medication adherence information.' => 'ওষুধ সেবনে নিয়মানুবর্তিতার তথ্য নথিভুক্ত করুন।',
        'Assessment Information' => 'মূল্যায়নের তথ্য',
        'Assessment Date' => 'মূল্যায়নের তারিখ',
        'Tablet Count Information' => 'ট্যাবলেট গণনার তথ্য',
        'Tablets Prescribed' => 'নির্ধারিত ট্যাবলেট সংখ্যা',
        'Tablets Returned' => 'ফেরত দেওয়া ট্যাবলেট সংখ্যা',
        'Tablets Expected' => 'প্রত্যাশিত ট্যাবলেট সংখ্যা',
        'Tablets Taken' => 'সেবনকৃত ট্যাবলেট সংখ্যা',
        'Enter tablet count' => 'ট্যাবলেট সংখ্যা লিখুন',
        'Enter counts from the same assessment period. Leave both counts blank when unavailable.' =>
            'একই মূল্যায়ন সময়কালের সংখ্যা লিখুন। তথ্য না থাকলে উভয় ঘর খালি রাখুন।',
        'Medication Adherence Details' => 'ওষুধ সেবনে নিয়মানুবর্তিতার বিস্তারিত',
        'Missed Doses Since Last Visit' => 'গত ভিজিটের পর বাদ পড়া ডোজ',
        'Enter recorded count' => 'নথিভুক্ত সংখ্যা লিখুন',
        'Assessment Method' => 'মূল্যায়ন পদ্ধতি',
        'Pill count' => 'ট্যাবলেট গণনা',
        'Self-report' => 'রোগীর নিজস্ব বিবরণ',
        'Medication diary' => 'ওষুধ সেবনের ডায়েরি',
        'Reason for Missed Doses' => 'ডোজ বাদ পড়ার কারণ',
        'Forgotten' => 'ভুলে যাওয়া',
        'Adverse effects' => 'পার্শ্বপ্রতিক্রিয়া',
        'Other' => 'অন্যান্য',
        'Statin Therapy' => 'স্ট্যাটিন চিকিৎসা',
        'Yes' => 'হ্যাঁ',
        'No' => 'না',
        'Unknown / Not recorded' => 'অজানা / নথিভুক্ত নয়',
        'Additional Assessment Information' => 'মূল্যায়নের অতিরিক্ত তথ্য',
        'Missed-dose Details' => 'বাদ পড়া ডোজের বিস্তারিত',
        'Concomitant Medications' => 'একই সময়ে সেবনকৃত অন্যান্য ওষুধ',
        'Assessment Period and Notes' => 'মূল্যায়নের সময়কাল ও নোট',
        'Enter relevant recorded details' => 'প্রাসঙ্গিক নথিভুক্ত তথ্য লিখুন',
        'Required fields' => 'আবশ্যিক তথ্য',
        'Cancel' => 'বাতিল করুন',
        'Save Adherence' => 'নিয়মানুবর্তিতার তথ্য সংরক্ষণ করুন',
        'Assessment Guide' => 'মূল্যায়নের নির্দেশিকা',
        'Select the correct assessment date.' => 'সঠিক মূল্যায়নের তারিখ নির্বাচন করুন।',
        'Select the appropriate tablet count basis.' => 'উপযুক্ত ট্যাবলেট গণনার ভিত্তি নির্বাচন করুন।',
        'Verify recorded tablet counts against the available assessment information.' => 'উপলব্ধ মূল্যায়নের তথ্যের সঙ্গে নথিভুক্ত ট্যাবলেট সংখ্যা যাচাই করুন।',
        'Document missed doses and relevant reasons when available.' => 'তথ্য থাকলে বাদ পড়া ডোজ ও প্রাসঙ্গিক কারণ নথিভুক্ত করুন।',
        'Maintain patient confidentiality.' => 'রোগীর তথ্যের গোপনীয়তা বজায় রাখুন।',
        'Important' => 'গুরুত্বপূর্ণ',
        'Missing information must not be treated as zero. Review discrepancies and the calculated adherence category before making clinical decisions.' =>
            'অনুপলব্ধ তথ্যকে শূন্য হিসেবে গণ্য করবেন না। ক্লিনিক্যাল সিদ্ধান্ত নেওয়ার আগে অসংগতি ও গণনাকৃত নিয়মানুবর্তিতার শ্রেণি পর্যালোচনা করুন।',
        'Confidential medication information — authorized access only.' => 'গোপনীয় ওষুধের তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
    ];

    $trAdherence = static fn(string $label): string =>
        $adherenceBn ? ($adherenceLabels[$label] ?? $label) : $label;

    $timePoints = [
        'baseline' => __('ui.baseline'),
        'month_3' => __('ui.month_3'),
        'month_6' => __('ui.month_6'),
        'month_12' => __('ui.month_12'),
    ];

    $selectedBasis = $canEditAdherence
    ? old('count_basis', $countBasis)
    : $countBasis;

    $countFields = [
        'prescribed_returned' => [
            'tablets_prescribed' => ['Tablets Prescribed', 1],
            'tablets_returned' => ['Tablets Returned', 0],
        ],
        'expected_taken' => [
            'tablets_expected' => ['Tablets Expected', 1],
            'tablets_taken' => ['Tablets Taken', 0],
        ],
    ];

    $selectFields = [
        'assessment_method' => [
            'label' => 'Assessment Method',
            'options' => [
                'pill_count' => 'Pill count',
                'self_report' => 'Self-report',
                'medication_diary' => 'Medication diary',
            ],
        ],
        'missed_dose_reason' => [
            'label' => 'Reason for Missed Doses',
            'options' => [
                'forgotten' => 'Forgotten',
                'adverse_effects' => 'Adverse effects',
                'other' => 'Other',
            ],
        ],
        'statin_therapy' => [
            'label' => 'Statin Therapy',
            'options' => ['1' => 'Yes', '0' => 'No'],
        ],
    ];

    $textFields = [
        'missed_dose_reason_details' => 'Missed-dose Details',
        'concomitant_medications' => 'Concomitant Medications',
        'notes' => 'Assessment Period and Notes',
    ];

    $savedPercentage = $savedResult['percentage'];

    $validProgress = $savedPercentage !== null
        && is_numeric($savedPercentage)
        && (float) $savedPercentage >= 0
        && (float) $savedPercentage <= 100;
@endphp

<div class="adherence-page">

    <header class="adherence-header">
        <div>
            <p class="adherence-eyebrow">
                {{ $trAdherence('CLINICAL WORKSPACE / MEDICATION ADHERENCE') }}
            </p>
            <h1>{{ $trAdherence('Medication Adherence Assessment') }}</h1>
            <p class="text-secondary mb-0">
                {{ $trAdherence('Record medication use and review saved adherence assessments.') }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-person-vcard me-1"></i>
                {{ $trAdherence('Patient Profile') }}
            </a>
            <a href="{{ route('patients.visits.treatments.index', [$patient, $studyVisit]) }}"
               class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ $trAdherence('Treatment List') }}
            </a>
        </div>
    </header>

    <section class="adherence-banner">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="adherence-avatar">
                    {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                </div>
                <div>
                    <h2>{{ $patient->full_name }}</h2>
                    <div class="adherence-patient-code">
                        {{ $trAdherence('Study Code') }}: {{ $patient->study_code }}
                    </div>
                    <div class="adherence-patient-code">
                        {{ $trAdherence('Patient ID') }}: #{{ $patient->patient_id }}
                    </div>
                </div>
            </div>
            <div class="adherence-visit">
                <small>
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ $trAdherence('Study Visit') }}
                </small>
                <strong>
                    {{ $timePoints[$studyVisit->time_point] ?? $studyVisit->time_point }}
                </strong>
            </div>
        </div>
    </section>

    <section class="adherence-medication">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="adherence-medication-icon">
                        <i class="bi bi-capsule"></i>
                    </div>
                    <div>
                        <div class="adherence-detail-label">
                            {{ $trAdherence('Selected Medication') }}
                        </div>
                        <h2>{{ $medication->medication_name }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="adherence-detail-label">{{ $trAdherence('Prescribed Dose') }}</div>
                <div class="adherence-detail-value">
                    {{ $medication->dose ?? $trAdherence('Not recorded') }}
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="adherence-detail-label">{{ $trAdherence('Frequency') }}</div>
                <div class="adherence-detail-value">
                    {{ $medication->frequency ?? $trAdherence('Not recorded') }}
                </div>
            </div>
        </div>
    </section>

    <section class="adherence-card">
        <header class="adherence-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="adherence-card-icon"><i class="bi bi-bar-chart"></i></div>
                <div>
                    <h2>{{ $trAdherence('Saved Adherence Assessment') }}</h2>
                    <p class="small text-secondary mb-0">
                        {{ $trAdherence('Calculated results from the existing saved assessment.') }}
                    </p>
                </div>
            </div>
            <span class="adherence-readonly">
                <i class="bi bi-lock me-1"></i>
                {{ $trAdherence('Auto-calculated') }}
            </span>
        </header>

        <div class="adherence-card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="adherence-result">
                        <div class="adherence-result-icon"><i class="bi bi-percent"></i></div>
                        <p class="adherence-result-label">{{ $trAdherence('Adherence Percentage') }}</p>
                        <p class="adherence-percentage">
                            @if ($savedPercentage !== null)
                                {{ number_format($savedPercentage, 2) }}%
                            @else
                                <span class="fs-6">{{ $trAdherence('Not calculated') }}</span>
                            @endif
                        </p>

                        @if ($validProgress)
                            <div class="adherence-progress"
                                 role="progressbar"
                                 aria-label="{{ $trAdherence('Saved adherence percentage') }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100"
                                 aria-valuenow="{{ (float) $savedPercentage }}">
                                <div class="adherence-progress-bar"
                                     style="width:{{ (float) $savedPercentage }}%;"></div>
                            </div>
                            <div class="adherence-progress-labels">
                                <span>0%</span><span>100%</span>
                            </div>
                        @elseif ($savedPercentage !== null)
                            <p class="small text-warning-emphasis mt-3 mb-0">
                                {{ $trAdherence('Review the tablet-count discrepancy.') }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="adherence-result">
                        <div class="adherence-result-icon"><i class="bi bi-clipboard2-check"></i></div>
                        <p class="adherence-result-label">{{ $trAdherence('Adherence Category') }}</p>
                        <p class="adherence-result-value">
                            {{ $trAdherence($savedResult['category'] ?? 'Not calculated') }}
                        </p>
                        <p class="small text-secondary mt-3 mb-0">
                            {{ $trAdherence('Category from the saved assessment.') }}
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="adherence-result">
                        <div class="adherence-result-icon"><i class="bi bi-calculator"></i></div>
                        <p class="adherence-result-label">{{ $trAdherence('Tablet Count Basis') }}</p>
                        <p class="adherence-result-value">
                            @if (!$assessment)
                                {{ $trAdherence('Not recorded') }}
                            @elseif ($countBasis === 'expected_taken')
                                {{ $trAdherence('Expected / Taken') }}
                            @else
                                {{ $trAdherence('Prescribed / Returned') }}
                            @endif
                        </p>
                        <p class="small text-secondary mt-3 mb-0">
                            {{ $trAdherence('Method used for the saved tablet counts.') }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($assessment?->assessment_date)
                <div class="small text-secondary mt-4">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ $trAdherence('Saved assessment date:') }}
                    {{ $assessment->assessment_date->copy()->locale(app()->getLocale())->translatedFormat('d M Y') }}
                </div>
            @endif
        </div>
    </section>

    <div class="adherence-notice">
        <i class="bi bi-info-circle"></i>
        <div>
            <strong>{{ $trAdherence('Adherence Recording Instructions') }}</strong>
            <p class="mb-0 mt-1">
                {{ $trAdherence('Enter tablet counts for the same assessment period. Leave both counts blank when unavailable. Review supply or tablet-count discrepancies before saving. Calculated results are updated after saving the assessment.') }}
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <strong>{{ $trAdherence('Please correct the following errors:') }}</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-xl-9">
            <section class="adherence-card">
                <header class="adherence-card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="adherence-card-icon"><i class="bi bi-clipboard2-pulse"></i></div>
                        <div>
                            <h2>{{ $trAdherence('Adherence Assessment') }}</h2>
                            <p class="small text-secondary mb-0">
                                {{ $trAdherence('Record medication adherence information.') }}
                            </p>
                        </div>
                    </div>
                </header>

                <form id="adherence-form" method="POST"
                      action="{{ route('patients.visits.treatments.adherence.update', [$patient, $studyVisit, $medication]) }}">
                    @csrf
                    @method('PUT')
                    @if (!$canEditAdherence)

    <div class="alert alert-info mx-3 mt-3">

        <i class="bi bi-lock me-1"></i>

        @if ($studyVisit->visited_at)

            {{ $adherenceBn
                ? 'এই ভিজিট সম্পন্ন হয়েছে। তথ্য পরিবর্তন করা যাবে না।'
                : 'This visit is completed. Adherence records are locked.' }}

        @else

            {{ $adherenceBn
                ? 'আপনি শুধুমাত্র তথ্য দেখতে পারবেন।'
                : 'You have read-only access to adherence records.' }}

        @endif

    </div>

@endif

                    <div class="adherence-card-body">
                        <h3 class="adherence-section-title">
                            <i class="bi bi-calendar2-check me-2"></i>
                            {{ $trAdherence('Assessment Information') }}
                        </h3>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="assessment_date" class="form-label">
                                    {{ $trAdherence('Assessment Date') }}
                                    <span class="text-danger">*</span>
                                </label>
                               <input id="assessment_date" name="assessment_date"
    @disabled(!$canEditAdherence)
                                    type="date" max="{{ today()->toDateString() }}"
                                    class="form-control @error('assessment_date') is-invalid @enderror"
                                    value="{{ old('assessment_date', $assessment?->assessment_date?->format('Y-m-d')) }}"
                                    required>
                                @error('assessment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="count_basis" class="form-label">
                                    {{ $trAdherence('Tablet Count Basis') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="count_basis" name="count_basis"
    @disabled(!$canEditAdherence)
                                    class="form-select @error('count_basis') is-invalid @enderror" required>
                                    <option value="prescribed_returned" @selected($selectedBasis === 'prescribed_returned')>
                                        {{ $trAdherence('Prescribed / Returned') }}
                                    </option>
                                    <option value="expected_taken" @selected($selectedBasis === 'expected_taken')>
                                        {{ $trAdherence('Expected / Taken') }}
                                    </option>
                                </select>
                                @error('count_basis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <h3 class="adherence-section-title">
                            <i class="bi bi-capsule me-2"></i>
                            {{ $trAdherence('Tablet Count Information') }}
                        </h3>

                        <div class="adherence-count-panel">
                            <div class="row g-3">
                                @foreach ($countFields as $basis => $fields)
                                    @foreach ($fields as $name => [$label, $minimum])
                                        <div class="col-md-6"
                                             data-count-basis="{{ $basis }}"
                                             @if ($selectedBasis !== $basis) hidden @endif>
                                            <div class="adherence-count-field">
                                                <i class="bi bi-capsule d-block"></i>
                                                <label for="{{ $name }}" class="form-label">
                                                    {{ $trAdherence($label) }}
                                                </label>
                                                <input id="{{ $name }}" name="{{ $name }}"
                                                    type="number" min="{{ $minimum }}"
                                                    max="4294967295" step="1"
                                                    class="form-control @error($name) is-invalid @enderror"
                                                    value="{{ old($name, $assessment?->{$name}) }}"
                                                    placeholder="{{ $trAdherence('Enter tablet count') }}"
                                                   @disabled(!$canEditAdherence || $selectedBasis !== $basis)>
                                                @error($name)
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                            <div class="form-text mt-3">
                                {{ $trAdherence('Enter counts from the same assessment period. Leave both counts blank when unavailable.') }}
                            </div>
                        </div>

                        <h3 class="adherence-section-title">
                            <i class="bi bi-list-check me-2"></i>
                            {{ $trAdherence('Medication Adherence Details') }}
                        </h3>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="missed_doses" class="form-label">
                                    {{ $trAdherence('Missed Doses Since Last Visit') }}
                                </label>
                                <input id="missed_doses" name="missed_doses"
    @disabled(!$canEditAdherence)
                                    type="number" min="0" max="4294967295" step="1"
                                    class="form-control @error('missed_doses') is-invalid @enderror"
                                    value="{{ old('missed_doses', $assessment?->missed_doses) }}"
                                    placeholder="{{ $trAdherence('Enter recorded count') }}">
                                @error('missed_doses')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @foreach ($selectFields as $name => $settings)
                                @php
                                    $value = old($name, $assessment?->{$name});
                                    if (is_bool($value)) {
                                        $value = $value ? '1' : '0';
                                    }
                                    $value = is_scalar($value) ? (string) $value : '';
                                @endphp
                                <div class="col-md-6">
                                    <label for="{{ $name }}" class="form-label">
                                        {{ $trAdherence($settings['label']) }}
                                    </label>
                                   <select id="{{ $name }}" name="{{ $name }}"
    @disabled(!$canEditAdherence)
                                        class="form-select @error($name) is-invalid @enderror">
                                        <option value="" @selected($value === '')>
                                            {{ $trAdherence('Unknown / Not recorded') }}
                                        </option>
                                        @foreach ($settings['options'] as $code => $label)
                                            <option value="{{ $code }}" @selected($value === (string) $code)>
                                                {{ $trAdherence($label) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error($name)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <h3 class="adherence-section-title">
                            <i class="bi bi-journal-medical me-2"></i>
                            {{ $trAdherence('Additional Assessment Information') }}
                        </h3>

                        <div class="row g-4">
                            @foreach ($textFields as $name => $label)
                                <div class="col-12">
                                    <label for="{{ $name }}" class="form-label">
                                        {{ $trAdherence($label) }}
                                    </label>
                                   <textarea id="{{ $name }}" name="{{ $name }}"
    @disabled(!$canEditAdherence)
                                        rows="3" maxlength="10000"
                                        class="form-control @error($name) is-invalid @enderror"
                                        placeholder="{{ $trAdherence('Enter relevant recorded details') }}"
                                    >{{ old($name, $assessment?->{$name}) }}</textarea>
                                    @error($name)
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="adherence-footer">
                        <span class="small text-secondary">
                            <span class="text-danger">*</span>
                            {{ $trAdherence('Required fields') }}
                        </span>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('patients.visits.treatments.index', [$patient, $studyVisit]) }}"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                {{ $trAdherence('Cancel') }}
                            </a>
                            @if ($canEditAdherence)

    <button type="submit" class="btn adherence-save">
        <i class="bi bi-check-circle me-1"></i>
        {{ $trAdherence('Save Adherence') }}
    </button>

@endif
                        </div>
                    </div>
                </form>
            </section>
        </div>

        <div class="col-12 col-xl-3">
            <aside class="adherence-guide">
                <h2>
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $trAdherence('Assessment Guide') }}
                </h2>

                @foreach ([
                    ['calendar2-week', 'Select the correct assessment date.'],
                    ['calculator', 'Select the appropriate tablet count basis.'],
                    ['clipboard2-check', 'Verify recorded tablet counts against the available assessment information.'],
                    ['journal-text', 'Document missed doses and relevant reasons when available.'],
                    ['shield-lock', 'Maintain patient confidentiality.'],
                ] as [$icon, $instruction])
                    <div class="adherence-guide-item">
                        <i class="bi bi-{{ $icon }}"></i>
                        <span>{{ $trAdherence($instruction) }}</span>
                    </div>
                @endforeach
            </aside>

            <aside class="adherence-warning">
                <h2>
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    {{ $trAdherence('Important') }}
                </h2>
                <p>
                    {{ $trAdherence('Missing information must not be treated as zero. Review discrepancies and the calculated adherence category before making clinical decisions.') }}
                </p>
            </aside>
        </div>
    </div>

    <div class="small text-secondary text-center py-3">
        <i class="bi bi-shield-lock me-1"></i>
        {{ $trAdherence('Confidential medication information — authorized access only.') }}
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('adherence-form');
    const basis = document.getElementById('count_basis');

    if (!form || !basis) return;

    const syncCounts = () => {
        form.querySelectorAll('[data-count-basis]').forEach(container => {
            const active = container.dataset.countBasis === basis.value;
            container.hidden = !active;
            container.querySelectorAll('input').forEach(input => {
                input.disabled = !active || @json(!$canEditAdherence);
            });
        });
    };

    basis.addEventListener('change', syncCounts);
    syncCounts();
})();
</script>
@endpush