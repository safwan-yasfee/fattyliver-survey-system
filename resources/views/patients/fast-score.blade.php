@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'FAST স্কোর' : 'FAST Score')

@push('styles')
    <style>
        .fast-page {
            color: #23384d;
            font-size: 14px;
        }

        .fast-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .fast-header h1 {
            font-size: 30px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 6px;
        }

        .fast-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            color: #176da3;
            margin-bottom: 8px;
        }

        .fast-banner {
            background: linear-gradient(120deg, #0f2a43, #205879);
            padding: 26px;
            border-radius: 14px;
            color: #fff;
            margin-bottom: 24px;
        }

        .fast-avatar {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .15);
            border-radius: 14px;
            font-size: 28px;
            font-weight: 700;
        }

        .fast-banner h2 {
            color: #fff;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .fast-patient-code {
            font-size: 12px;
            color: #c5dce9;
            line-height: 1.8;
        }

        .fast-visit {
            padding: 12px 18px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 9px;
            background: rgba(255, 255, 255, .15);
        }

        .fast-visit small {
            display: block;
            color: #c5dce9;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .fast-card {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 14px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 42, 67, .05);
        }

        .fast-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding: 22px 24px;
            border-bottom: 1px solid #e0e9ef;
        }

        .fast-card-icon {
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

        .fast-card-header h2 {
            font-size: 17px;
            font-weight: 700;
            color: #0f2a43;
            margin-bottom: 5px;
        }

        .fast-card-body {
            padding: 25px;
        }

        .fast-score-display {
            text-align: center;
            background: #f8fafc;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 28px 20px;
            height: 100%;
        }

        .fast-score-label {
            font-size: 13px;
            font-weight: 600;
            color: #607387;
            margin-bottom: 12px;
        }

        .fast-score-value {
            color: #176da3;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
            margin-bottom: 8px;
        }

        .fast-score-range {
            font-size: 12px;
            color: #607387;
        }

        .fast-progress {
            height: 12px;
            background: #e0e9ef;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 24px;
        }

        .fast-progress-bar {
            height: 100%;
            background: #176da3;
            border-radius: 20px;
        }

        .fast-range-labels {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #607387;
            margin-top: 8px;
        }

        .fast-recorded-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            background: #eaf3fb;
            color: #176da3;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .fast-detail {
            padding: 14px 0;
            border-bottom: 1px solid #e7edf3;
        }

        .fast-detail:last-child {
            border-bottom: 0;
        }

        .fast-detail-label {
            color: #607387;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .fast-detail-value {
            color: #23384d;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .fast-notice {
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

        .fast-notice i {
            font-size: 23px;
            color: #176da3;
        }

        .fast-page .form-label {
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .fast-page .form-control {
            min-height: 46px;
            border: 1px solid #d4dfe8;
            border-radius: 8px;
            padding: 11px 14px;
            color: #23384d;
            font-size: 13px;
        }

        .fast-page .form-control:focus {
            border-color: #176da3;
            box-shadow: 0 0 0 3px rgba(23, 109, 163, .10);
        }

        .fast-page .form-control.is-invalid {
            border-color: #c54848;
        }

        .fast-page textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .fast-page .form-text {
            font-size: 11px;
            color: #607387;
            line-height: 1.7;
            margin-top: 7px;
        }

        .fast-page .invalid-feedback {
            font-size: 12px;
        }

        .fast-score-input {
            background: #f8fafc;
            padding: 20px;
            border: 1px solid #e0e9ef;
            border-radius: 10px;
            height: 100%;
        }

        .fast-page .btn {
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .fast-save {
            background: #24774b;
            border: 1px solid #24774b;
            color: #fff;
        }

        .fast-save:hover {
            background: #1d603d;
            border-color: #1d603d;
            color: #fff;
        }

        .fast-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            background: #f8fafc;
            border-top: 1px solid #e0e9ef;
            border-radius: 0 0 14px 14px;
        }

        .fast-guide {
            background: #fff;
            border: 1px solid #e0e9ef;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 4px 18px rgba(15, 42, 67, .05);
        }

        .fast-guide h2 {
            color: #0f2a43;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .fast-guide-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12px;
            color: #607387;
            line-height: 1.8;
            margin-bottom: 16px;
        }

        .fast-guide-item:last-child {
            margin-bottom: 0;
        }

        .fast-guide-item i {
            font-size: 17px;
            color: #176da3;
        }

        .fast-warning {
            background: #fff8e9;
            border: 1px solid #efdfb8;
            border-radius: 12px;
            padding: 20px;
            color: #77551b;
        }

        .fast-warning h2 {
            font-size: 15px;
            font-weight: 700;
            color: #77551b;
        }

        .fast-warning p {
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        html[lang="bn"] .fast-eyebrow {
            letter-spacing: .3px;
        }

        html[lang="bn"] .fast-page .form-label {
            line-height: 1.8;
        }

        @media(max-width:767px) {
            .fast-header h1 {
                font-size: 24px;
            }

            .fast-banner,
            .fast-card-header,
            .fast-card-body,
            .fast-footer {
                padding: 18px;
            }

            .fast-score-value {
                font-size: 34px;
            }

            .fast-visit {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $isBn = app()->getLocale() === 'bn';
        $canEditFast = $studyVisit->visited_at === null
            && in_array(
                $studyVisit->time_point,
                ['baseline', 'month_12'],
                true
            )
            && (auth()->user()?->can('manage-fibrosis-scores') ?? false);

        $fastLabels = [
            'CLINICAL WORKSPACE / LIVER SCORE ASSESSMENT' =>
                'ক্লিনিক্যাল কার্যক্ষেত্র / লিভার স্কোর মূল্যায়ন',
            'FAST Score Assessment' => 'FAST স্কোর মূল্যায়ন',
            'Record and review externally calculated or reported FAST scores.' =>
                'বাহ্যিকভাবে গণনাকৃত বা রিপোর্টে উল্লেখিত FAST স্কোর নথিভুক্ত ও পর্যালোচনা করুন।',
            'Back to Patient Profile' => 'রোগীর প্রোফাইলে ফিরে যান',
            'Study Code' => 'গবেষণা কোড',
            'Patient ID' => 'রোগীর আইডি',
            'Study Visit' => 'গবেষণা ভিজিট',
            'Saved FAST Score' => 'সংরক্ষিত FAST স্কোর',
            'Previously recorded assessment information.' => 'পূর্বে নথিভুক্ত মূল্যায়নের তথ্য।',
            'Reported Score' => 'রিপোর্টে উল্লেখিত স্কোর',
            'Not Recorded' => 'নথিভুক্ত নয়',
            'Not recorded' => 'নথিভুক্ত নয়',
            'FAST Score' => 'FAST স্কোর',
            'Score range: 0 to 1' => 'স্কোরের সীমা: ০ থেকে ১',
            'Saved FAST score position' => 'সংরক্ষিত FAST স্কোরের অবস্থান',
            'The stored value is outside the expected score range. Review the original report.' =>
                'সংরক্ষিত মানটি প্রত্যাশিত স্কোর সীমার বাইরে। মূল রিপোর্ট পর্যালোচনা করুন।',
            'Read-only saved result' => 'সংরক্ষিত ফলাফল — শুধু দেখার জন্য',
            'Assessment Date' => 'মূল্যায়নের তারিখ',
            'Score Source / Report Reference' => 'স্কোরের উৎস / রিপোর্ট রেফারেন্স',
            'Recorded By' => 'নথিভুক্ত করেছেন',
            'Unavailable' => 'অনুপলব্ধ',
            'Last Updated' => 'সর্বশেষ হালনাগাদ',
            'By' => 'হালনাগাদ করেছেন',
            'FAST Score Recording Instructions' => 'FAST স্কোর নথিভুক্ত করার নির্দেশনা',
            'Enter the externally calculated or reported FAST score and its report reference. This page records the supplied score. It does not automatically calculate a FAST score or determine a clinical diagnosis.' =>
                'বাহ্যিকভাবে গণনাকৃত বা রিপোর্টে উল্লেখিত FAST স্কোর ও রিপোর্টের রেফারেন্স লিখুন। এই পৃষ্ঠায় প্রদত্ত স্কোর নথিভুক্ত হয়। এটি স্বয়ংক্রিয়ভাবে FAST স্কোর গণনা বা রোগ নির্ণয় করে না।',
            'Please correct the following errors:' => 'অনুগ্রহ করে নিচের ত্রুটিগুলো সংশোধন করুন:',
            'Update FAST Score' => 'FAST স্কোর হালনাগাদ করুন',
            'Record FAST Score' => 'FAST স্কোর নথিভুক্ত করুন',
            'Enter the reported assessment findings.' => 'রিপোর্টে উল্লেখিত মূল্যায়নের ফলাফল লিখুন।',
            'Enter reported score' => 'রিপোর্টে উল্লেখিত স্কোর লিখুন',
            'Enter a reported score from 0 to 1, with up to five decimal places.' =>
                '০ থেকে ১ পর্যন্ত রিপোর্টে উল্লেখিত স্কোর লিখুন, সর্বোচ্চ পাঁচ দশমিক ঘরসহ।',
            'Score Assessment Date' => 'স্কোর মূল্যায়নের তারিখ',
            'Enter the date documented in the assessment report.' =>
                'মূল্যায়ন রিপোর্টে নথিভুক্ত তারিখ লিখুন।',
            'Enter report source or reference' => 'রিপোর্টের উৎস বা রেফারেন্স লিখুন',
            'Record the original score source for future verification.' =>
                'ভবিষ্যতে যাচাইয়ের জন্য স্কোরের মূল উৎস নথিভুক্ত করুন।',
            'Assessment Notes' => 'মূল্যায়নের নোট',
            'Enter relevant assessment notes' => 'প্রাসঙ্গিক মূল্যায়নের নোট লিখুন',
            'Required fields' => 'আবশ্যিক তথ্য',
            'Cancel' => 'বাতিল করুন',
            'Save FAST Score' => 'FAST স্কোর সংরক্ষণ করুন',
            'Assessment Guide' => 'মূল্যায়নের নির্দেশিকা',
            'FAST score recording is available for baseline and 12-month assessments in the existing study workflow.' =>
                'বিদ্যমান গবেষণা কার্যপ্রবাহে প্রাথমিক ও ১২ মাসের মূল্যায়নের জন্য FAST স্কোর নথিভুক্ত করা যায়।',
            'Verify the score against its original report before saving.' =>
                'সংরক্ষণের আগে মূল রিপোর্টের সঙ্গে স্কোর যাচাই করুন।',
            'Record the assessment date and report reference.' =>
                'মূল্যায়নের তারিখ ও রিপোর্টের রেফারেন্স নথিভুক্ত করুন।',
            'Maintain confidentiality of all patient information.' =>
                'রোগীর সব তথ্যের গোপনীয়তা বজায় রাখুন।',
            'Clinical Interpretation' => 'ক্লিনিক্যাল ব্যাখ্যা',
            'FAST score interpretation requires appropriate clinical review. The score bar represents numerical position only, not a clinical risk classification.' =>
                'FAST স্কোরের ব্যাখ্যার জন্য যথাযথ ক্লিনিক্যাল পর্যালোচনা প্রয়োজন। স্কোর বার শুধু সংখ্যাগত অবস্থান নির্দেশ করে, ক্লিনিক্যাল ঝুঁকির শ্রেণিবিন্যাস নয়।',
            'Confidential clinical information — authorized access only.' =>
                'গোপনীয় ক্লিনিক্যাল তথ্য — শুধু অনুমোদিত প্রবেশাধিকার।',
        ];

        $trFast = static fn(string $text): string =>
            $isBn ? ($fastLabels[$text] ?? $text) : $text;

        $timePoints = [
            'baseline' => __('ui.baseline'),
            'month_3' => __('ui.month_3'),
            'month_6' => __('ui.month_6'),
            'month_12' => __('ui.month_12'),
        ];

        $savedScore = $scoreRecord?->fast_score;

        $scoreInRange = $savedScore !== null
            && is_numeric($savedScore)
            && (float) $savedScore >= 0
            && (float) $savedScore <= 1;

        $scorePosition = $scoreInRange
            ? (float) $savedScore * 100
            : null;
    @endphp

    <div class="fast-page">
        <header class="fast-header">
            <div>
                <p class="fast-eyebrow">
                    {{ $trFast('CLINICAL WORKSPACE / LIVER SCORE ASSESSMENT') }}
                </p>
                <h1>{{ $trFast('FAST Score Assessment') }}</h1>
                <p class="text-secondary mb-0">
                    {{ $trFast('Record and review externally calculated or reported FAST scores.') }}
                </p>
            </div>
            <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                {{ $trFast('Back to Patient Profile') }}
            </a>
        </header>

        <section class="fast-banner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="fast-avatar">
                        {{ mb_strtoupper(mb_substr($patient->full_name, 0, 1)) }}
                    </div>
                    <div>
                        <h2>{{ $patient->full_name }}</h2>
                        <div class="fast-patient-code">
                            {{ $trFast('Study Code') }}: {{ $patient->study_code }}
                        </div>
                        <div class="fast-patient-code">
                            {{ $trFast('Patient ID') }}: #{{ $patient->patient_id }}
                        </div>
                    </div>
                </div>
                <div class="fast-visit">
                    <small>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $trFast('Study Visit') }}
                    </small>
                    <strong>
                        {{ $timePoints[$studyVisit->time_point] ?? $studyVisit->time_point }}
                    </strong>
                </div>
            </div>
        </section>

        <section class="fast-card">
            <header class="fast-card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="fast-card-icon"><i class="bi bi-speedometer2"></i></div>
                    <div>
                        <h2>{{ $trFast('Saved FAST Score') }}</h2>
                        <p class="small text-secondary mb-0">
                            {{ $trFast('Previously recorded assessment information.') }}
                        </p>
                    </div>
                </div>
                <span class="fast-recorded-badge">
                    <i class="bi bi-file-earmark-medical"></i>
                    {{ $trFast($savedScore !== null ? 'Reported Score' : 'Not Recorded') }}
                </span>
            </header>

            <div class="fast-card-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="fast-score-display">
                            <p class="fast-score-label">{{ $trFast('FAST Score') }}</p>
                            <div class="fast-score-value">
                                @if ($savedScore !== null)
                                    {{ number_format((float) $savedScore, 5) }}
                                @else
                                    <span class="fs-5">{{ $trFast('Not recorded') }}</span>
                                @endif
                            </div>
                            <div class="fast-score-range">
                                {{ $trFast('Score range: 0 to 1') }}
                            </div>

                            @if ($scoreInRange)
                                <div class="fast-progress" role="progressbar"
                                    aria-label="{{ $trFast('Saved FAST score position') }}" aria-valuemin="0" aria-valuemax="1"
                                    aria-valuenow="{{ (float) $savedScore }}">
                                    <div class="fast-progress-bar" style="width:{{ $scorePosition }}%;"></div>
                                </div>
                                <div class="fast-range-labels">
                                    <span>0.00</span>
                                    <span>0.50</span>
                                    <span>1.00</span>
                                </div>
                            @elseif ($savedScore !== null)
                                <div class="alert alert-warning small mt-3 mb-0">
                                    {{ $trFast('The stored value is outside the expected score range. Review the original report.') }}
                                </div>
                            @endif

                            <p class="small text-secondary mt-3 mb-0">
                                <i class="bi bi-lock me-1"></i>
                                {{ $trFast('Read-only saved result') }}
                            </p>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="fast-detail">
                            <div class="fast-detail-label">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $trFast('Assessment Date') }}
                            </div>
                            <div class="fast-detail-value">
                                {{ $scoreRecord?->fast_assessment_date?->copy()->locale(app()->getLocale())->translatedFormat('d M Y')
        ?? $trFast('Not recorded') }}
                            </div>
                        </div>

                        <div class="fast-detail">
                            <div class="fast-detail-label">
                                <i class="bi bi-file-earmark-text me-1"></i>
                                {{ $trFast('Score Source / Report Reference') }}
                            </div>
                            <div class="fast-detail-value">
                                {{ $scoreRecord?->fast_source ?? $trFast('Not recorded') }}
                            </div>
                        </div>

                        <div class="fast-detail">
                            <div class="fast-detail-label">
                                <i class="bi bi-person me-1"></i>
                                {{ $trFast('Recorded By') }}
                            </div>
                            <div class="fast-detail-value">
                                {{ $scoreRecord
        ? ($scoreRecord->recordedBy?->name ?? $trFast('Unavailable'))
        : $trFast('Not recorded') }}
                            </div>
                        </div>

                        <div class="fast-detail">
                            <div class="fast-detail-label">
                                <i class="bi bi-clock-history me-1"></i>
                                {{ $trFast('Last Updated') }}
                            </div>
                            <div class="fast-detail-value">
                                {{ $scoreRecord?->updated_at?->copy()->locale(app()->getLocale())->translatedFormat('d M Y H:i')
        ?? $trFast('Not recorded') }}
                            </div>
                            @if ($scoreRecord)
                                <div class="small text-secondary mt-1">
                                    {{ $trFast('By') }}
                                    {{ $scoreRecord->updatedBy?->name ?? $trFast('Unavailable') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="fast-notice">
            <i class="bi bi-info-circle"></i>
            <div>
                <strong>{{ $trFast('FAST Score Recording Instructions') }}</strong>
                <p class="mb-0 mt-1">
                    {{ $trFast('Enter the externally calculated or reported FAST score and its report reference. This page records the supplied score. It does not automatically calculate a FAST score or determine a clinical diagnosis.') }}
                </p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4" role="alert">
                <strong>{{ $trFast('Please correct the following errors:') }}</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-xl-9">
                <section class="fast-card">
                    <header class="fast-card-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fast-card-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <h2>
                                    {{ $trFast($scoreRecord ? 'Update FAST Score' : 'Record FAST Score') }}
                                </h2>
                                <p class="small text-secondary mb-0">
                                    {{ $trFast('Enter the reported assessment findings.') }}
                                </p>
                            </div>
                        </div>
                    </header>

                    <form method="POST" action="{{ route('patients.visits.fast.update', [$patient, $studyVisit]) }}">
                        @csrf
                        @method('PUT')
                        @if (!$canEditFast)

                                        <div class="alert alert-info mx-3 mt-3">

                                            <i class="bi bi-lock me-1"></i>

                                            {{ $isBn
                            ? 'FAST স্কোর শুধুমাত্র দেখা যাবে।'
                            : 'This FAST score assessment is read-only.' }}

                                        </div>

                        @endif

                        <div class="fast-card-body">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="fast-score-input">
                                        <label for="fast_score" class="form-label">
                                            {{ $trFast('FAST Score') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input id="fast_score" name="fast_score" @disabled(!$canEditFast) type="number"
                                            min="0" max="1" step="0.00001"
                                            class="form-control @error('fast_score') is-invalid @enderror"
                                            value="{{ old('fast_score', $scoreRecord?->fast_score) }}"
                                            placeholder="{{ $trFast('Enter reported score') }}"
                                            aria-describedby="fast-score-help" required>

                                        @error('fast_score')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <div id="fast-score-help" class="form-text">
                                            {{ $trFast('Enter a reported score from 0 to 1, with up to five decimal places.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="fast-score-input">
                                        <label for="fast_assessment_date" class="form-label">
                                            {{ $trFast('Score Assessment Date') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input id="fast_assessment_date" @disabled(!$canEditFast)
                                            name="fast_assessment_date" type="date" max="{{ today()->toDateString() }}"
                                            class="form-control @error('fast_assessment_date') is-invalid @enderror"
                                            value="{{ old('fast_assessment_date', $scoreRecord?->fast_assessment_date?->format('Y-m-d')) }}"
                                            required>

                                        @error('fast_assessment_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <div class="form-text">
                                            {{ $trFast('Enter the date documented in the assessment report.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="fast_source" class="form-label">
                                        {{ $trFast('Score Source / Report Reference') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input id="fast_source" name="fast_source" @disabled(!$canEditFast) type="text"
                                        maxlength="255" class="form-control @error('fast_source') is-invalid @enderror"
                                        value="{{ old('fast_source', $scoreRecord?->fast_source) }}"
                                        placeholder="{{ $trFast('Enter report source or reference') }}" required>

                                    @error('fast_source')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="form-text">
                                        {{ $trFast('Record the original score source for future verification.') }}
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="fast_notes" class="form-label">
                                        {{ $trFast('Assessment Notes') }}
                                    </label>
                                    <textarea id="fast_notes" name="fast_notes" @disabled(!$canEditFast) rows="4"
                                        maxlength="10000" class="form-control @error('fast_notes') is-invalid @enderror"
                                        placeholder="{{ $trFast('Enter relevant assessment notes') }}">{{ old('fast_notes', $scoreRecord?->fast_notes) }}</textarea>

                                    @error('fast_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="fast-footer">
                            <span class="small text-secondary">
                                <span class="text-danger">*</span>
                                {{ $trFast('Required fields') }}
                            </span>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>
                                    {{ $trFast('Cancel') }}
                                </a>
                                @if ($canEditFast)

                                    <button type="submit" class="btn fast-save">
                                        <i class="bi bi-check-circle me-1"></i>
                                        {{ $trFast('Save FAST Score') }}
                                    </button>

                                @endif
                            </div>
                        </div>
                    </form>
                </section>
            </div>

            <div class="col-12 col-xl-3">
                <aside class="fast-guide">
                    <h2>
                        <i class="bi bi-info-circle me-1"></i>
                        {{ $trFast('Assessment Guide') }}
                    </h2>

                    @foreach ([
                            ['calendar2-week', 'FAST score recording is available for baseline and 12-month assessments in the existing study workflow.'],
                            ['check-circle', 'Verify the score against its original report before saving.'],
                            ['file-earmark-text', 'Record the assessment date and report reference.'],
                            ['shield-lock', 'Maintain confidentiality of all patient information.']
                        ] as [$icon, $instruction])
                        <div class="fast-guide-item">
                            <i class="bi bi-{{ $icon }}"></i>
                            <span>{{ $trFast($instruction) }}</span>
                        </div>
                    @endforeach
                </aside>

                <aside class="fast-warning">
                    <h2>
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        {{ $trFast('Clinical Interpretation') }}
                    </h2>
                    <p>
                        {{ $trFast('FAST score interpretation requires appropriate clinical review. The score bar represents numerical position only, not a clinical risk classification.') }}
                    </p>
                </aside>
            </div>
        </div>

        <div class="small text-secondary text-center py-3">
            <i class="bi bi-shield-lock me-1"></i>
            {{ $trFast('Confidential clinical information — authorized access only.') }}
        </div>
    </div>
@endsection