@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'গবেষণার তথ্যের পূর্ণতা'
: 'Research Data Completeness')

@section('content')
@can('view-patient-records')

    @php
        $isBn = app()->getLocale() === 'bn';

        $t = static fn($en, $bn) =>
            $isBn ? $bn : $en;

        $formatPercentage = static fn($value) =>
            $value === null
            ? 'N/A'
            : number_format($value, 1) . '%';

        /*
        |--------------------------------------------------------------------------
        | Overview cards
        |--------------------------------------------------------------------------
        */

        $overviewCards = [

            [
                'label' => $t(
                    'Active Patients',
                    'সক্রিয় রোগী'
                ),
                'value' => $summary['active_patients'],
                'icon' => 'people',
                'color' => 'primary',
            ],

            [
                'label' => $t(
                    'Expected Study Time Points',
                    'প্রত্যাশিত গবেষণা ভিজিট'
                ),
                'value' => $summary['expected_visits'],
                'icon' => 'calendar3',
                'color' => 'info',
            ],

            [
                'label' => $t(
                    'Scheduled Time Points',
                    'নির্ধারিত গবেষণা ভিজিট'
                ),
                'value' => $summary['scheduled_time_points'],
                'icon' => 'calendar2-check',
                'color' => 'primary',
            ],

            [
                'label' => $t(
                    'Completed Time Points',
                    'সম্পন্ন গবেষণা ভিজিট'
                ),
                'value' => $summary['completed_time_points'],
                'icon' => 'check-circle',
                'color' => 'success',
            ],

            [
                'label' => $t(
                    'Unscheduled Time Points',
                    'অনির্ধারিত গবেষণা ভিজিট'
                ),
                'value' => $summary['unscheduled_time_points'],
                'icon' => 'calendar-plus',
                'color' => 'secondary',
            ],

            [
                'label' => $t(
                    'Fully Completed Patients',
                    'সব ভিজিট সম্পন্ন করা রোগী'
                ),
                'value' => $summary['fully_completed_patients'],
                'icon' => 'person-check',
                'color' => 'success',
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | Time-point translations
        |--------------------------------------------------------------------------
        */

        $timePointLabels = [
            'baseline' => $t('Baseline', 'বেসলাইন'),
            'month_3' => $t('3 Months', '৩ মাস'),
            'month_6' => $t('6 Months', '৬ মাস'),
            'month_12' => $t('12 Months', '১২ মাস'),
        ];

        /*
        |--------------------------------------------------------------------------
        | Clinical module translations
        |--------------------------------------------------------------------------
        */

        $moduleLabels = [

            'vitals' => $t(
                'Vitals & Measurements',
                'শারীরিক পরিমাপ ও গুরুত্বপূর্ণ সূচক'
            ),

            'laboratory' => $t(
                'Laboratory Results',
                'ল্যাবরেটরি পরীক্ষার ফলাফল'
            ),

            'safety' => $t(
                'Safety Assessment',
                'নিরাপত্তা মূল্যায়ন'
            ),

            'imaging' => $t(
                'Imaging / Elastography',
                'ইমেজিং / ইলাস্টোগ্রাফি'
            ),

            'treatment' => $t(
                'Treatment Records',
                'চিকিৎসার রেকর্ড'
            ),

            'counselling' => $t(
                'Diet & Exercise Plan',
                'খাদ্য ও ব্যায়াম পরিকল্পনা'
            ),

            'follow_up' => $t(
                'Follow-up Notes',
                'ফলো-আপ নোট'
            ),

        ];

        /*
        |--------------------------------------------------------------------------
        | Data quality indicators
        |--------------------------------------------------------------------------
        */

        $qualityItems = [

            'missing_baseline' => [
                'label' => $t(
                    'Patients Without Baseline Visits',
                    'বেসলাইন ভিজিট নেই এমন রোগী'
                ),
                'description' => $t(
                    'Active patients without a baseline visit record.',
                    'বেসলাইন ভিজিটের রেকর্ড নেই এমন সক্রিয় রোগী।'
                ),
            ],

            'duplicate_visits' => [
                'label' => $t(
                    'Duplicate Visit Groups',
                    'একাধিক একই সময়কালের ভিজিট'
                ),
                'description' => $t(
                    'Repeated patient and time-point combinations.',
                    'একই রোগীর একই সময়কালের একাধিক ভিজিট।'
                ),
            ],

            'missing_due_dates' => [
                'label' => $t(
                    'Missing Original Due Dates',
                    'মূল নির্ধারিত তারিখ অনুপস্থিত'
                ),
                'description' => $t(
                    'Pending visits without original study due dates.',
                    'গবেষণার মূল নির্ধারিত তারিখ নেই এমন অসম্পন্ন ভিজিট।'
                ),
            ],

            'missing_assessment' => [
                'label' => $t(
                    'Missing Assessment Dates',
                    'মূল্যায়নের তারিখ অনুপস্থিত'
                ),
                'description' => $t(
                    'Completed visits without assessment dates.',
                    'মূল্যায়নের তারিখ নেই এমন সম্পন্ন ভিজিট।'
                ),
            ],

            'missing_vitals' => [
                'label' => $t(
                    'Missing Vitals Records',
                    'শারীরিক পরিমাপের রেকর্ড অনুপস্থিত'
                ),
                'description' => $t(
                    'Completed visits without vitals records.',
                    'শারীরিক পরিমাপের রেকর্ড নেই এমন সম্পন্ন ভিজিট।'
                ),
            ],

            'missing_safety' => [
                'label' => $t(
                    'Missing Safety Assessments',
                    'নিরাপত্তা মূল্যায়ন অনুপস্থিত'
                ),
                'description' => $t(
                    'Completed visits without safety assessment records.',
                    'নিরাপত্তা মূল্যায়নের রেকর্ড নেই এমন সম্পন্ন ভিজিট।'
                ),
            ],

        ];

    @endphp

    <style>
        .completeness-page {
            color: #23384d;
            font-size: 14px;
        }

        .completeness-banner {
            background: linear-gradient(125deg,
                    #104c50,
                    #168477);
            color: #ffffff;
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .completeness-banner h1 {
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 700;
        }

        .completeness-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
        }

        .completeness-stat {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            height: 100%;
        }

        .completeness-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 14px;
        }

        .completeness-value {
            font-size: 32px;
            font-weight: 750;
            margin: 8px 0;
            color: #104c50;
        }

        .completeness-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .completeness-title {
            font-size: 18px;
            font-weight: 700;
            color: #104c50;
            margin-bottom: 8px;
        }

        .completeness-description {
            color: #64748b;
            font-size: 13px;
        }

        .completeness-progress {
            height: 10px;
            background: #e9eef2;
            border-radius: 10px;
            overflow: hidden;
        }

        .completeness-module {
            padding: 16px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .completeness-module:last-child {
            border-bottom: 0;
        }

        .completeness-quality {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .completeness-quality:last-child {
            border-bottom: 0;
        }

        .completeness-table th {
            color: #475569;
            font-size: 12px;
            white-space: nowrap;
        }

        .completeness-table td {
            padding: 15px 10px;
            font-size: 13px;
            vertical-align: middle;
        }

        html[lang="bn"] .completeness-page {
            line-height: 1.8;
        }

        @media (max-width: 576px) {

            .completeness-card,
            .completeness-banner {
                padding: 16px;
            }

            .completeness-value {
                font-size: 26px;
            }
        }
    </style>

    <div class="modern-page completeness-page">

        {{-- Dashboard header --}}

        <header class="completeness-banner">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <div>

                    <p class="small text-white-50 mb-2">

                        {{ $t(
        'RESEARCH WORKSPACE / DATA QUALITY',
        'গবেষণা কর্মক্ষেত্র / তথ্যের গুণমান'
    ) }}

                    </p>

                    <h1 class="mb-2">

                        <i class="bi bi-clipboard-data me-2"></i>

                        {{ $t(
        'Research Data Completeness',
        'গবেষণার তথ্যের পূর্ণতা'
    ) }}

                    </h1>

                    <p class="text-white-50 mb-2">

                        {{ $t(
        'Monitor study progress and clinical record coverage.',
        'গবেষণার অগ্রগতি এবং ক্লিনিক্যাল রেকর্ড পর্যবেক্ষণ করুন।'
    ) }}

                    </p>

                    <small>

                        <i class="bi bi-calendar3 me-1"></i>

                        {{ $today
        ->locale($isBn ? 'bn' : 'en')
        ->translatedFormat('d F Y') }}

                    </small>

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('dashboard.research') }}" class="btn btn-light">

                        <i class="bi bi-arrow-left me-1"></i>

                        {{ $t(
        'Research Dashboard',
        'গবেষণা ড্যাশবোর্ড'
    ) }}

                    </a>

                    <a href="#quality-worklist" class="btn btn-primary w-100 mt-4">

                        <i class="bi bi-list-check me-1"></i>

                        {{ $t(
        'Open Data Quality Worklist',
        'তথ্য পর্যালোচনা তালিকা খুলুন'
    ) }}

                    </a>

                    <a href="{{ route('dashboard.study-monitoring') }}" class="btn btn-outline-light">

                        {{ $t(
        'Study Monitoring',
        'গবেষণা পর্যবেক্ষণ'
    ) }}

                    </a>

                </div>

            </div>

        </header>


        {{-- Study overview --}}

        <div class="row g-3 mb-4">

            @foreach ($overviewCards as $card)

                <div class="col-sm-6 col-xl-4">

                    <div class="completeness-stat">

                        <div class="completeness-icon
                                        bg-{{ $card['color'] }}-subtle
                                        text-{{ $card['color'] }}">

                            <i class="bi bi-{{ $card['icon'] }}"></i>

                        </div>

                        <div class="completeness-label">

                            {{ $card['label'] }}

                        </div>

                        <div class="completeness-value">

                            {{ number_format($card['value']) }}

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- Overall study progress --}}

        <section class="completeness-card">

            <h2 class="completeness-title">

                <i class="bi bi-graph-up me-2"></i>

                {{ $t(
        'Overall Study Progress',
        'গবেষণার সামগ্রিক অগ্রগতি'
    ) }}

            </h2>

            <p class="completeness-description">

                {{ $t(
        'Coverage across the four planned study time points for active patients.',
        'সক্রিয় রোগীদের চারটি পরিকল্পিত গবেষণা ভিজিটের অগ্রগতি।'
    ) }}

            </p>

            {{-- Scheduling coverage --}}

            <div class="mb-4">

                <div class="d-flex justify-content-between
                            align-items-center mb-2">

                    <span class="fw-semibold">

                        {{ $t(
        'Scheduling Coverage',
        'সময়সূচির পূর্ণতা'
    ) }}

                    </span>

                    <strong class="text-primary">

                        {{ $formatPercentage(
        $summary['scheduling_percentage']
    ) }}

                    </strong>

                </div>

                @if ($summary['scheduling_percentage'] !== null)

                    <div class="progress completeness-progress" role="progressbar" aria-label="Scheduling coverage"
                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $summary['scheduling_percentage'] }}">

                        <div class="progress-bar bg-primary" style="width: {{ $summary['scheduling_percentage'] }}%">
                        </div>

                    </div>

                @endif

                <div class="small text-secondary mt-2">

                    {{ $summary['scheduled_time_points'] }}

                    /

                    {{ $summary['expected_visits'] }}

                    {{ $t(
        'planned time points scheduled',
        'পরিকল্পিত ভিজিট নির্ধারিত'
    ) }}

                </div>

            </div>


            {{-- Completion coverage --}}

            <div>

                <div class="d-flex justify-content-between
                            align-items-center mb-2">

                    <span class="fw-semibold">

                        {{ $t(
        'Study Completion Coverage',
        'গবেষণা সম্পন্নের হার'
    ) }}

                    </span>

                    <strong class="text-success">

                        {{ $formatPercentage(
        $summary['completion_percentage']
    ) }}

                    </strong>

                </div>

                @if ($summary['completion_percentage'] !== null)

                    <div class="progress completeness-progress" role="progressbar" aria-label="Study completion coverage"
                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $summary['completion_percentage'] }}">

                        <div class="progress-bar bg-success" style="width: {{ $summary['completion_percentage'] }}%">
                        </div>

                    </div>

                @endif

                <div class="small text-secondary mt-2">

                    {{ $summary['completed_time_points'] }}

                    /

                    {{ $summary['expected_visits'] }}

                    {{ $t(
        'planned time points completed',
        'পরিকল্পিত ভিজিট সম্পন্ন'
    ) }}

                </div>

            </div>

        </section>


        {{-- Study time-point table --}}

        <section class="completeness-card">

            <h2 class="completeness-title">

                <i class="bi bi-calendar2-week me-2"></i>

                {{ $t(
        'Study Time-point Coverage',
        'গবেষণা ভিজিটের অগ্রগতি'
    ) }}

            </h2>

            <p class="completeness-description">

                {{ $t(
        'Scheduled and completed visits by study time point.',
        'গবেষণার সময়কাল অনুযায়ী নির্ধারিত ও সম্পন্ন ভিজিট।'
    ) }}

            </p>

            <div class="table-responsive">

                <table class="table table-hover
                              completeness-table align-middle">

                    <thead class="table-light">

                        <tr>

                            <th scope="col">

                                {{ $t(
        'Time Point',
        'সময়কাল'
    ) }}

                            </th>

                            <th scope="col">

                                {{ $t(
        'Expected',
        'প্রত্যাশিত'
    ) }}

                            </th>

                            <th scope="col">

                                {{ $t(
        'Scheduled',
        'নির্ধারিত'
    ) }}

                            </th>

                            <th scope="col">

                                {{ $t(
        'Completed',
        'সম্পন্ন'
    ) }}

                            </th>

                            <th scope="col">

                                {{ $t(
        'Unscheduled',
        'অনির্ধারিত'
    ) }}

                            </th>

                            <th scope="col">

                                {{ $t(
        'Completion',
        'সম্পন্নের হার'
    ) }}

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach ($timePoints as $key => $item)

                                            <tr>

                                                <th scope="row">

                                                    {{ $timePointLabels[$key]
                                ?? $item['label'] }}

                                                </th>

                                                <td>

                                                    {{ $item['expected'] }}

                                                </td>

                                                <td class="text-primary fw-semibold">

                                                    {{ $item['scheduled'] }}

                                                </td>

                                                <td class="text-success fw-semibold">

                                                    {{ $item['completed'] }}

                                                </td>

                                                <td class="text-secondary">

                                                    {{ $item['unscheduled'] }}

                                                </td>

                                                <td style="min-width: 130px;">

                                                    <div class="fw-semibold mb-2">

                                                        {{ $formatPercentage(
                                $item['completion_percentage']
                            ) }}

                                                    </div>

                                                    @if ($item['completion_percentage'] !== null)

                                                        <div class="progress completeness-progress" role="progressbar"
                                                            aria-label="Time point completion" aria-valuemin="0" aria-valuemax="100"
                                                            aria-valuenow="{{ $item['completion_percentage'] }}">

                                                            <div class="progress-bar bg-success"
                                                                style="width: {{ $item['completion_percentage'] }}%">
                                                            </div>

                                                        </div>

                                                    @endif

                                                </td>

                                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </section>


        <div class="row g-4">

            {{-- Clinical module coverage --}}

            <div class="col-xl-7">

                <section class="completeness-card">

                    <h2 class="completeness-title">

                        <i class="bi bi-clipboard2-pulse me-2"></i>

                        {{ $t(
        'Clinical Record Coverage',
        'ক্লিনিক্যাল রেকর্ডের পূর্ণতা'
    ) }}

                    </h2>

                    <p class="completeness-description">

                        {{ $t(
        'Record availability across completed visits.',
        'সম্পন্ন ভিজিটের ক্লিনিক্যাল রেকর্ডের উপস্থিতি।'
    ) }}

                    </p>

                    @if ($summary['completed_visits'] === 0)

                                    <div class="alert alert-info small">

                                        <i class="bi bi-info-circle me-1"></i>

                                        {{ $t(
                            'No completed visits are available for coverage assessment.',
                            'তথ্যের পূর্ণতা মূল্যায়নের জন্য কোনো সম্পন্ন ভিজিট নেই।'
                        ) }}

                                    </div>

                    @endif

                    @foreach ($modules as $key => $module)

                                    <div class="completeness-module">

                                        <div class="d-flex justify-content-between
                                                        align-items-center gap-2 mb-2">

                                            <span class="fw-semibold">

                                                {{ $moduleLabels[$key]
                            ?? $module['label'] }}

                                            </span>

                                            <span class="fw-bold text-secondary">

                                                {{ $formatPercentage(
                            $module['percentage']
                        ) }}

                                            </span>

                                        </div>

                                        @if ($module['percentage'] !== null)

                                            <div class="progress completeness-progress" role="progressbar" aria-label="Clinical record coverage"
                                                aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $module['percentage'] }}">

                                                <div class="progress-bar bg-info" style="width: {{ $module['percentage'] }}%">
                                                </div>

                                            </div>

                                        @endif

                                        <div class="d-flex justify-content-between
                                                        flex-wrap gap-2 mt-2">

                                            <small class="text-secondary">

                                                {{ $t(
                            'Recorded',
                            'রেকর্ড রয়েছে'
                        ) }}:

                                                {{ $module['recorded'] }}

                                                /

                                                {{ $module['completed_visits'] }}

                                            </small>

                                            <small class="text-secondary">

                                                {{ $t(
                            'Without Record',
                            'রেকর্ড নেই'
                        ) }}:

                                                {{ $module['without_record'] }}

                                            </small>

                                        </div>

                                    </div>

                    @endforeach

                </section>

            </div>


            {{-- Data quality review --}}

            <div class="col-xl-5">

                <section class="completeness-card">

                    <h2 class="completeness-title">

                        <i class="bi bi-shield-check me-2"></i>

                        {{ $t(
        'Data Quality Review',
        'তথ্যের গুণমান পর্যালোচনা'
    ) }}

                    </h2>

                    <p class="completeness-description">

                        {{ $t(
        'Records that may require further review.',
        'যেসব রেকর্ড আরও পর্যালোচনার প্রয়োজন হতে পারে।'
    ) }}

                    </p>

                    @foreach ($qualityItems as $key => $item)

                        @php
                            $count = (int) ($quality[$key] ?? 0);

                            $notAssessed =
                                $summary['completed_visits'] === 0
                                && in_array(
                                    $key,
                                    [
                                        'missing_assessment',
                                        'missing_vitals',
                                        'missing_safety',
                                    ],
                                    true
                                );
                        @endphp

                        <div class="completeness-quality">

                            <div class="d-flex align-items-start gap-3">

                                @if ($notAssessed)

                                    <i class="bi bi-dash-circle
                                                      text-secondary fs-5"></i>

                                @elseif ($count > 0)

                                    <i class="bi bi-exclamation-circle
                                                      text-warning fs-5"></i>

                                @else

                                    <i class="bi bi-check-circle
                                                      text-success fs-5"></i>

                                @endif

                                <div>

                                    <div class="fw-semibold mb-1">

                                        {{ $item['label'] }}

                                    </div>

                                    <div class="small text-secondary">

                                        {{ $item['description'] }}

                                    </div>

                                </div>

                            </div>

                            @if ($notAssessed)

                                <span class="badge text-bg-secondary">

                                    N/A

                                </span>

                            @else

                                        <span class="badge
                                                    {{ $count > 0
                                ? 'text-bg-warning'
                                : 'text-bg-success' }}">

                                            {{ $count }}

                                        </span>

                            @endif

                        </div>

                    @endforeach

                    <a href="{{ route('dashboard.study-monitoring') }}" class="btn btn-outline-primary w-100 mt-4">

                        <i class="bi bi-clipboard-data me-1"></i>

                        {{ $t(
        'Open Study Monitoring',
        'গবেষণা পর্যবেক্ষণ খুলুন'
    ) }}

                    </a>

                </section>

            </div>

        </div>

        {{-- Data quality review worklist --}}

        @include('research.partials.quality-worklist')


        {{-- Interpretation notes --}}

        <section class="completeness-card">

            <h2 class="completeness-title">

                <i class="bi bi-info-circle me-2"></i>

                {{ $t(
        'Understanding This Dashboard',
        'ড্যাশবোর্ডের তথ্যের ব্যাখ্যা'
    ) }}

            </h2>

            <ul class="small text-secondary mb-0 ps-3">

                <li class="mb-2">

                    {{ $t(
        'Record coverage indicates the presence of records, not clinical validity or medical accuracy.',
        'রেকর্ডের পূর্ণতা তথ্যের উপস্থিতি নির্দেশ করে, চিকিৎসাগত বৈধতা বা নির্ভুলতা নয়।'
    ) }}

                </li>

                <li class="mb-2">

                    {{ $t(
        'Future study time points are included in overall study progress.',
        'সামগ্রিক গবেষণার অগ্রগতিতে ভবিষ্যতের পরিকল্পিত ভিজিট অন্তর্ভুক্ত রয়েছে।'
    ) }}

                </li>

                <li class="mb-2">

                    {{ $t(
        'Some clinical modules may not be applicable to every visit.',
        'কিছু ক্লিনিক্যাল বিভাগ সব ভিজিটের জন্য প্রযোজ্য নাও হতে পারে।'
    ) }}

                </li>

                <li class="mb-2">

                    {{ $t(
        'Archived patients are excluded from these calculations.',
        'আর্কাইভ করা রোগীদের এই গণনায় অন্তর্ভুক্ত করা হয় না।'
    ) }}

                </li>

                <li>

                    {{ $t(
        'N/A means that the required denominator is unavailable.',
        'N/A অর্থ গণনার জন্য প্রয়োজনীয় ভিত্তি সংখ্যা নেই।'
    ) }}

                </li>

            </ul>

        </section>


        {{-- Confidentiality footer --}}

        <div class="small text-secondary text-center py-3">

            <i class="bi bi-shield-lock me-1"></i>

            {{ $t(
        'Confidential research information — authorized access only.',
        'গোপনীয় গবেষণা তথ্য — শুধুমাত্র অনুমোদিত ব্যবহারকারীদের জন্য।'
    ) }}

        </div>

    </div>
@endcan
@endsection