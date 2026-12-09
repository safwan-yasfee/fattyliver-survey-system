@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'গবেষণা বিশ্লেষণ'
    : 'Research Analytics')

@section('content')
@can('view-patient-records')

@php
    $isBn = app()->getLocale() === 'bn';

    $t = static fn ($en, $bn) =>
        $isBn ? $bn : $en;

    $overview = $analytics['overview'];

    $progress = $analytics['time_point_progress'];

    $followUp = $analytics['follow_up_coverage'];

    $percentage = static fn ($value) =>
        $value === null
            ? 'N/A'
            : number_format($value, 1) . '%';

    $sexOptions = [
        'all' => $t('All Patients', 'সব রোগী'),
        'Male' => $t('Male', 'পুরুষ'),
        'Female' => $t('Female', 'নারী'),
        'Other' => $t('Other', 'অন্যান্য'),
    ];

    $residenceOptions = [
        'all' => $t('All Residences', 'সব আবাসস্থল'),
        'Urban' => $t('Urban', 'শহর'),
        'Rural' => $t('Rural', 'গ্রাম'),
    ];

    $categoryLabels = [
        'Male' => $t('Male', 'পুরুষ'),
        'Female' => $t('Female', 'নারী'),
        'Other' => $t('Other', 'অন্যান্য'),
        'Urban' => $t('Urban', 'শহর'),
        'Rural' => $t('Rural', 'গ্রাম'),
        'Not recorded' => $t(
            'Not recorded',
            'রেকর্ড নেই'
        ),
        'Unrecognized' => $t(
            'Unrecognized',
            'অস্বীকৃত মান'
        ),
        'Under 18' => $t(
            'Under 18',
            '১৮ বছরের নিচে'
        ),
        '18-29' => $t('18-29', '১৮–২৯'),
        '30-39' => $t('30-39', '৩০–৩৯'),
        '40-49' => $t('40-49', '৪০–৪৯'),
        '50-59' => $t('50-59', '৫০–৫৯'),
        '60+' => $t('60+', '৬০+'),
        'Not available' => $t(
            'Not available',
            'তথ্য নেই'
        ),
    ];

    $timePointLabels = [
        'baseline' => $t('Baseline', 'বেসলাইন'),
        'month_3' => $t('3 Months', '৩ মাস'),
        'month_6' => $t('6 Months', '৬ মাস'),
        'month_12' => $t('12 Months', '১২ মাস'),
    ];

    $overviewCards = [
        [
            'label' => $t(
                'Active Patients',
                'সক্রিয় রোগী'
            ),
            'value' => $overview['patients'],
            'icon' => 'people',
            'color' => 'primary',
        ],
        [
            'label' => $t(
                'Visit Records',
                'ভিজিট রেকর্ড'
            ),
            'value' => $overview['visit_records'],
            'icon' => 'calendar3',
            'color' => 'info',
        ],
        [
            'label' => $t(
                'Completed Visits',
                'সম্পন্ন ভিজিট'
            ),
            'value' => $overview[
                'completed_visit_records'
            ],
            'icon' => 'check-circle',
            'color' => 'success',
        ],
        [
            'label' => $t(
                'Pending Visits',
                'অসম্পন্ন ভিজিট'
            ),
            'value' => $overview[
                'pending_visit_records'
            ],
            'icon' => 'clock',
            'color' => 'warning',
        ],
        [
            'label' => $t(
                'Fully Completed Patients',
                'সব ভিজিট সম্পন্ন করা রোগী'
            ),
            'value' => $overview['fully_completed'],
            'icon' => 'person-check',
            'color' => 'success',
        ],
        [
            'label' => $t(
                'Full Study Completion',
                'গবেষণা সম্পন্নের হার'
            ),
            'value' => $percentage(
                $overview['fully_completed_percentage']
            ),
            'icon' => 'graph-up',
            'color' => 'primary',
        ],
    ];

    $distributionCards = [
        [
            'title' => $t(
                'Sex Distribution',
                'লিঙ্গভিত্তিক বণ্টন'
            ),
            'icon' => 'people',
            'color' => 'primary',
            'data' => $analytics['sex_distribution'],
        ],
        [
            'title' => $t(
                'Age Distribution',
                'বয়সভিত্তিক বণ্টন'
            ),
            'icon' => 'bar-chart',
            'color' => 'success',
            'data' => $analytics['age_distribution'],
        ],
        [
            'title' => $t(
                'Residence Distribution',
                'আবাসস্থলভিত্তিক বণ্টন'
            ),
            'icon' => 'geo-alt',
            'color' => 'info',
            'data' => $analytics['residence_distribution'],
        ],
    ];
@endphp

<style>
    .analytics-page {
        color: #23384d;
        font-size: 14px;
    }

    .analytics-banner {
        background: linear-gradient(
            125deg,
            #104c50,
            #168477
        );
        padding: 28px;
        border-radius: 20px;
        color: white;
        margin-bottom: 24px;
    }

    .analytics-banner h1 {
        font-size: clamp(24px, 4vw, 34px);
        font-weight: 700;
    }

    .analytics-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
    }

    .analytics-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
    }

    .analytics-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        font-size: 22px;
        margin-bottom: 14px;
    }

    .analytics-value {
        font-size: 30px;
        font-weight: 750;
        color: #104c50;
        margin-top: 8px;
    }

    .analytics-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .analytics-title {
        font-size: 18px;
        color: #104c50;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .analytics-description {
        font-size: 13px;
        color: #64748b;
    }

    .analytics-distribution {
        padding: 12px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .analytics-distribution:last-child {
        border-bottom: 0;
    }

    .analytics-progress {
        height: 9px;
        border-radius: 10px;
        background: #e9eef2;
        overflow: hidden;
    }

    .analytics-table th {
        font-size: 12px;
        color: #475569;
        white-space: nowrap;
    }

    .analytics-table td {
        font-size: 13px;
        padding: 15px 10px;
        vertical-align: middle;
    }

    .analytics-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .analytics-empty {
        text-align: center;
        padding: 30px;
        color: #64748b;
    }

    html[lang="bn"] .analytics-page {
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .analytics-banner,
        .analytics-card {
            padding: 16px;
        }

        .analytics-value {
            font-size: 25px;
        }
    }
</style>

<div class="modern-page analytics-page">

    {{-- Page header --}}

    <header class="analytics-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <p class="small text-white-50 mb-2">

                    {{ $t(
                        'RESEARCH WORKSPACE / ANALYTICS',
                        'গবেষণা কর্মক্ষেত্র / বিশ্লেষণ'
                    ) }}

                </p>

                <h1 class="mb-2">

                    <i class="bi bi-bar-chart-line me-2"></i>

                    {{ $t(
                        'Research Analytics',
                        'গবেষণা বিশ্লেষণ'
                    ) }}

                </h1>

                <p class="text-white-50 mb-2">

                    {{ $t(
                        'Explore cohort characteristics and study progress.',
                        'গবেষণার রোগীদের বৈশিষ্ট্য ও অগ্রগতি বিশ্লেষণ করুন।'
                    ) }}

                </p>

                <small>

                    <i class="bi bi-calendar3 me-1"></i>

                    {{ \Carbon\CarbonImmutable::parse(
                        $analytics['reference_date'],
                        'Asia/Dhaka'
                    )->locale($isBn ? 'bn' : 'en')
                     ->translatedFormat('d F Y') }}

                </small>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('dashboard.research') }}"
                   class="btn btn-light">

                    <i class="bi bi-arrow-left me-1"></i>

                    {{ $t(
                        'Research Dashboard',
                        'গবেষণা ড্যাশবোর্ড'
                    ) }}

                </a>

                <a href="{{ route(
                    'dashboard.research.completeness'
                ) }}"
                   class="btn btn-outline-light">

                    <i class="bi bi-clipboard-data me-1"></i>

                    {{ $t(
                        'Data Completeness',
                        'তথ্যের পূর্ণতা'
                    ) }}

                </a>

            </div>

        </div>

    </header>


    {{-- Cohort filters --}}

    <section class="analytics-card">

        <h2 class="analytics-title">

            <i class="bi bi-funnel me-2"></i>

            {{ $t(
                'Cohort Filters',
                'গবেষণা দলের ফিল্টার'
            ) }}

        </h2>

        <p class="analytics-description">

            {{ $t(
                'Filter all analytics by patient sex and residence.',
                'রোগীর লিঙ্গ ও আবাসস্থল অনুযায়ী বিশ্লেষণ ফিল্টার করুন।'
            ) }}

        </p>

        <form method="GET"
              action="{{ route(
                  'dashboard.research.analytics'
              ) }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label for="sex"
                           class="form-label">

                        {{ $t('Sex', 'লিঙ্গ') }}

                    </label>

                    <select name="sex"
                            id="sex"
                            class="form-select">

                        @foreach ($sexOptions as $key => $label)

                            <option value="{{ $key }}"
                                @selected($filters['sex'] === $key)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="residence"
                           class="form-label">

                        {{ $t(
                            'Residence',
                            'আবাসস্থল'
                        ) }}

                    </label>

                    <select name="residence"
                            id="residence"
                            class="form-select">

                        @foreach ($residenceOptions as $key => $label)

                            <option value="{{ $key }}"
                                @selected(
                                    $filters['residence'] === $key
                                )>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">

                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary flex-grow-1">

                            <i class="bi bi-funnel me-1"></i>

                            {{ $t(
                                'Apply Filters',
                                'ফিল্টার প্রয়োগ করুন'
                            ) }}

                        </button>

                        <a href="{{ route(
                            'dashboard.research.analytics'
                        ) }}"
                           class="btn btn-outline-secondary">

                            {{ $t('Reset', 'রিসেট') }}

                        </a>

                    </div>

                </div>

            </div>

        </form>

        <div class="small text-secondary mt-3">

            {{ $t(
                'Matching patients',
                'ফিল্টারের সঙ্গে মিলেছে'
            ) }}:

            <strong>{{ $overview['patients'] }}</strong>

        </div>

    </section>


    {{-- Empty cohort notice --}}

    @if ($overview['patients'] === 0)

        <div class="alert alert-info">

            <i class="bi bi-info-circle me-1"></i>

            {{ $t(
                'No patients match the selected filters. Percentage-based results are unavailable.',
                'নির্বাচিত ফিল্টারের সঙ্গে কোনো রোগী মেলেনি। শতাংশভিত্তিক ফলাফল পাওয়া যাচ্ছে না।'
            ) }}

        </div>

    @endif


    {{-- Analytics overview cards --}}

    <div class="row g-3 mb-4">

        @foreach ($overviewCards as $card)

            <div class="col-sm-6 col-xl-4">

                <div class="analytics-stat">

                    <div class="analytics-icon
                                bg-{{ $card['color'] }}-subtle
                                text-{{ $card['color'] }}">

                        <i class="bi bi-{{ $card['icon'] }}"></i>

                    </div>

                    <div class="analytics-label">

                        {{ $card['label'] }}

                    </div>

                    <div class="analytics-value">

                        {{ $card['value'] }}

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- Demographic distribution charts --}}

    <div class="row g-3 mb-4">

        @foreach ($distributionCards as $card)

            @php
                $total = array_sum($card['data']);
            @endphp

            <div class="col-lg-4">

                <section class="analytics-card h-100 mb-0">

                    <h2 class="analytics-title">

                        <i class="bi bi-{{ $card['icon'] }} me-2"></i>

                        {{ $card['title'] }}

                    </h2>

                    <p class="analytics-description">

                        {{ $t(
                            'Total patients',
                            'মোট রোগী'
                        ) }}:

                        {{ $total }}

                    </p>

                    @foreach ($card['data'] as $label => $count)

                        @php
                            $share = $total > 0
                                ? round(($count / $total) * 100, 1)
                                : null;
                        @endphp

                        <div class="analytics-distribution">

                            <div class="d-flex justify-content-between
                                        align-items-center gap-2 mb-2">

                                <span class="fw-semibold">

                                    {{ $categoryLabels[$label]
                                        ?? $label }}

                                </span>

                                <small class="fw-bold">

                                    {{ $count }}

                                    ·

                                    {{ $percentage($share) }}

                                </small>

                            </div>

                            @if ($share !== null)

                                <div class="progress analytics-progress"

                                     role="progressbar"

                                     aria-label="{{ $categoryLabels[$label] ?? $label }}"

                                     aria-valuemin="0"

                                     aria-valuemax="100"

                                     aria-valuenow="{{ $share }}">

                                    <div class="progress-bar
                                                bg-{{ $card['color'] }}"

                                         style="width: {{ $share }}%">

                                    </div>

                                </div>

                            @endif

                        </div>

                    @endforeach

                </section>

            </div>

        @endforeach

    </div>


    {{-- Study time-point progress --}}

    <section class="analytics-card">

        <h2 class="analytics-title">

            <i class="bi bi-calendar2-week me-2"></i>

            {{ $t(
                'Study Time-point Progress',
                'গবেষণা ভিজিটের অগ্রগতি'
            ) }}

        </h2>

        <p class="analytics-description">

            {{ $t(
                'Distinct patient coverage across the four planned study time points.',
                'চারটি পরিকল্পিত গবেষণা ভিজিটে পৃথক রোগীর অগ্রগতি।'
            ) }}

        </p>

        <div class="table-responsive">

            <table class="table table-hover
                          analytics-table align-middle">

                <thead class="table-light">

                    <tr>

                        <th scope="col">
                            {{ $t('Time Point', 'সময়কাল') }}
                        </th>

                        <th scope="col">
                            {{ $t('Expected', 'প্রত্যাশিত') }}
                        </th>

                        <th scope="col">
                            {{ $t('Scheduled', 'নির্ধারিত') }}
                        </th>

                        <th scope="col">
                            {{ $t('Completed', 'সম্পন্ন') }}
                        </th>

                        <th scope="col">
                            {{ $t('Pending', 'অসম্পন্ন') }}
                        </th>

                        <th scope="col">
                            {{ $t('Unscheduled', 'অনির্ধারিত') }}
                        </th>

                        <th scope="col">
                            {{ $t('Completion', 'সম্পন্নের হার') }}
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($progress as $key => $point)

                        <tr>

                            <th scope="row">

                                {{ $timePointLabels[$key]
                                    ?? $point['label'] }}

                            </th>

                            <td>

                                {{ $point['expected'] }}

                            </td>

                            <td class="text-primary fw-semibold">

                                {{ $point['scheduled'] }}

                            </td>

                            <td class="text-success fw-semibold">

                                {{ $point['completed'] }}

                            </td>

                            <td class="text-warning fw-semibold">

                                {{ $point['pending'] }}

                            </td>

                            <td>

                                {{ $point['unscheduled'] }}

                            </td>

                            <td style="min-width: 130px;">

                                <div class="fw-semibold mb-2">

                                    {{ $percentage(
                                        $point['completion_percentage']
                                    ) }}

                                </div>

                                @if (
                                    $point['completion_percentage']
                                    !== null
                                )

                                    <div class="progress analytics-progress"

                                         role="progressbar"

                                         aria-label="{{ $timePointLabels[$key] ?? $point['label'] }}"

                                         aria-valuemin="0"

                                         aria-valuemax="100"

                                         aria-valuenow="{{ $point['completion_percentage'] }}">

                                        <div class="progress-bar bg-success"

                                             style="width: {{ $point['completion_percentage'] }}%">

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


    {{-- Baseline to month-12 follow-up coverage --}}

    <section class="analytics-card">

        <h2 class="analytics-title">

            <i class="bi bi-graph-up-arrow me-2"></i>

            {{ $t(
                'Baseline to Month-12 Follow-up Coverage',
                'বেসলাইন থেকে ১২ মাসের ফলো-আপের হার'
            ) }}

        </h2>

        <p class="analytics-description">

            {{ $t(
                'Month-12 completion among patients who have completed baseline.',
                'বেসলাইন সম্পন্ন করা রোগীদের মধ্যে ১২ মাসের ভিজিট সম্পন্নের হার।'
            ) }}

        </p>

        <div class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="analytics-label">

                        {{ $t(
                            'Baseline Completed',
                            'বেসলাইন সম্পন্ন'
                        ) }}

                    </div>

                    <div class="analytics-value">

                        {{ $followUp['baseline_completed'] }}

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="analytics-label">

                        {{ $t(
                            'Baseline and Month-12 Completed',
                            'বেসলাইন ও ১২ মাস সম্পন্ন'
                        ) }}

                    </div>

                    <div class="analytics-value">

                        {{ $followUp[
                            'baseline_and_month12_completed'
                        ] }}

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="analytics-label">

                        {{ $t(
                            'Without Completed Month-12',
                            '১২ মাসের ভিজিট সম্পন্ন হয়নি'
                        ) }}

                    </div>

                    <div class="analytics-value">

                        {{ $followUp[
                            'without_completed_month12'
                        ] }}

                    </div>

                </div>

            </div>

        </div>

        <div class="d-flex justify-content-between
                    align-items-center mb-2">

            <span class="fw-semibold">

                {{ $t(
                    'Follow-up Coverage',
                    'ফলো-আপের হার'
                ) }}

            </span>

            <strong class="text-success">

                {{ $percentage(
                    $followUp['follow_up_percentage']
                ) }}

            </strong>

        </div>

        @if ($followUp['follow_up_percentage'] !== null)

            <div class="progress analytics-progress"

                 role="progressbar"

                 aria-label="{{ $t('Follow-up coverage', 'ফলো-আপের হার') }}"

                 aria-valuemin="0"

                 aria-valuemax="100"

                 aria-valuenow="{{ $followUp['follow_up_percentage'] }}">

                <div class="progress-bar bg-success"

                     style="width: {{ $followUp['follow_up_percentage'] }}%">

                </div>

            </div>

        @else

            <div class="alert alert-info small mt-3 mb-0">

                {{ $t(
                    'No completed baseline visits are available for this calculation.',
                    'এই গণনার জন্য কোনো সম্পন্ন বেসলাইন ভিজিট নেই।'
                ) }}

            </div>

        @endif

    </section>


    {{-- Research interpretation notes --}}

    <section class="analytics-card">

        <h2 class="analytics-title">

            <i class="bi bi-info-circle me-2"></i>

            {{ $t(
                'Understanding Research Analytics',
                'গবেষণা বিশ্লেষণের ব্যাখ্যা'
            ) }}

        </h2>

        <ul class="small text-secondary ps-3 mb-0">

            <li class="mb-2">

                {{ $t(
                    'Statistics include active patients matching the selected filters.',
                    'নির্বাচিত ফিল্টারের সঙ্গে মিলে যাওয়া সক্রিয় রোগীদের তথ্য অন্তর্ভুক্ত করা হয়েছে।'
                ) }}

            </li>

            <li class="mb-2">

                {{ $t(
                    'Age is calculated on the reference date, not the baseline assessment date.',
                    'বয়স বর্তমান রেফারেন্স তারিখ অনুযায়ী গণনা করা হয়, বেসলাইন মূল্যায়নের তারিখ অনুযায়ী নয়।'
                ) }}

            </li>

            <li class="mb-2">

                {{ $t(
                    'Future visits are included in overall study progress.',
                    'সামগ্রিক গবেষণার অগ্রগতিতে ভবিষ্যতের ভিজিট অন্তর্ভুক্ত রয়েছে।'
                ) }}

            </li>

            <li class="mb-2">

                {{ $t(
                    'Incomplete month-12 follow-up does not indicate patient dropout.',
                    '১২ মাসের অসম্পন্ন ফলো-আপ রোগীর গবেষণা থেকে সরে যাওয়া নির্দেশ করে না।'
                ) }}

            </li>

            <li class="mb-2">

                {{ $t(
                    'N/A indicates that no denominator is available.',
                    'N/A অর্থ গণনার জন্য প্রয়োজনীয় ভিত্তি সংখ্যা নেই।'
                ) }}

            </li>

            <li>

                {{ $t(
                    'These statistics are descriptive and do not establish treatment effectiveness or validated clinical outcomes.',
                    'এই পরিসংখ্যান বর্ণনামূলক এবং চিকিৎসার কার্যকারিতা বা যাচাইকৃত চিকিৎসাগত ফলাফল প্রতিষ্ঠা করে না।'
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