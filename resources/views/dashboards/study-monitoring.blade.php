@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'গবেষণা পর্যবেক্ষণ'
: 'Study Monitoring')

@section('content')

    @php
        $isBn = app()->getLocale() === 'bn';

        $t = static fn($en, $bn) => $isBn ? $bn : $en;

        $scheduleCards = [
            [
                'overdue',
                'Overdue Visits',
                'বকেয়া ভিজিট',
                'exclamation-circle',
                'danger',
                'overdue'
            ],
            [
                'due_today',
                'Due Today',
                'আজকের ভিজিট',
                'calendar-check',
                'warning',
                'today'
            ],
            [
                'due_tomorrow',
                'Due Tomorrow',
                'আগামীকালের ভিজিট',
                'calendar-plus',
                'primary',
                'tomorrow'
            ],
            [
                'due_2_to_7',
                'Due in 2–7 Days',
                '২–৭ দিনের মধ্যে ভিজিট',
                'calendar-week',
                'info',
                'week'
            ],
            [
                'due_8_to_30',
                'Due in 8–30 Days',
                '৮–৩০ দিনের মধ্যে ভিজিট',
                'calendar-month',
                'success',
                'month'
            ],
        ];

        $qualityItems = [
            [
                'missing_baseline',
                'Patients without baseline visits',
                'বেসলাইন ভিজিট নেই এমন রোগী'
            ],
            [
                'duplicate_visits',
                'Duplicate patient/time-point groups',
                'একই রোগীর পুনরাবৃত্ত ভিজিট গ্রুপ'
            ],
            [
                'missing_due_dates',
                'Pending visits without due dates',
                'নির্ধারিত তারিখ ছাড়া অসম্পন্ন ভিজিট'
            ],
            [
                'missing_assessment',
                'Completed visits without assessment dates',
                'মূল্যায়নের তারিখ ছাড়া সম্পন্ন ভিজিট'
            ],
            [
                'missing_vitals',
                'Completed visits without vitals records',
                'শারীরিক পরিমাপের রেকর্ড ছাড়া সম্পন্ন ভিজিট'
            ],
            [
                'missing_safety',
                'Completed visits without safety records',
                'নিরাপত্তা রেকর্ড ছাড়া সম্পন্ন ভিজিট'
            ],
        ];

        

        $filterOptions = [
            'attention' => $t(
                'Overdue and next 30 days',
                'বকেয়া ও আগামী ৩০ দিনের ভিজিট'
            ),

            'upcoming' => $t(
    'Upcoming within 30 days',
    'আগামী ৩০ দিনের আসন্ন ভিজিট'
),
            'overdue' => $t('Overdue', 'বকেয়া'),
            'today' => $t('Today', 'আজ'),
            'tomorrow' => $t('Tomorrow', 'আগামীকাল'),
            'week' => $t('Next 2–7 days', 'আগামী ২–৭ দিন'),
            'month' => $t('Next 8–30 days', 'আগামী ৮–৩০ দিন'),
            'all' => $t('All scheduled pending visits', 'সব নির্ধারিত অসম্পন্ন ভিজিট'),
        ];

        $visitLabels = [
            'baseline' => $t('Baseline', 'বেসলাইন'),
            'month_3' => $t('3 Months', '৩ মাস'),
            'month_6' => $t('6 Months', '৬ মাস'),
            'month_12' => $t('12 Months', '১২ মাস'),
        ];
    @endphp

    <style>
        .monitoring-banner {
            padding: 28px;
            border-radius: 20px;
            background: linear-gradient(125deg, #104c50, #168477);
            color: white;
            margin-bottom: 24px;
        }

        .monitoring-banner h1 {
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .monitoring-card {
            background: var(--bs-body-bg, #ffffff);
            border: 1px solid var(--bs-border-color, #e2e8f0);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(15, 76, 80, .04);
        }

        .monitoring-stat {
            font-size: 30px;
            font-weight: 750;
            margin: 8px 0 4px;
        }

        .monitoring-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(22, 132, 119, .10);
            font-size: 20px;
        }

        .monitoring-link {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .monitoring-section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .quality-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 0;
            border-bottom: 1px solid var(--bs-border-color, #e2e8f0);
        }

        .quality-row:last-child {
            border-bottom: 0;
        }

        .monitoring-table th {
            white-space: nowrap;
        }

        html[lang="bn"] .monitoring-card {
            line-height: 1.8;
        }

        @media (max-width: 576px) {
            .monitoring-banner {
                padding: 20px;
            }

            .monitoring-card {
                padding: 16px;
            }
        }
    </style>

    <div class="modern-page">

        {{-- Page header --}}

        <header class="monitoring-banner">

            <div class="d-flex justify-content-between
                                    align-items-start flex-wrap gap-3">

                <div>
                    <p class="small text-white-50 mb-2">
                        {{ $t(
        'CLINICAL WORKSPACE / STUDY MONITORING',
        'ক্লিনিক্যাল কর্মক্ষেত্র / গবেষণা পর্যবেক্ষণ'
    ) }}
                    </p>

                    <h1>
                        {{ $t(
        'Smart Follow-up & Data Quality',
        'স্মার্ট ফলো-আপ ও তথ্যের গুণগত মান'
    ) }}
                    </h1>

                    <p class="text-white-50 mb-0">
                        {{ $t(
        'Monitor visit deadlines and incomplete study records.',
        'ভিজিটের সময়সীমা এবং অসম্পূর্ণ গবেষণা রেকর্ড পর্যবেক্ষণ করুন।'
    ) }}
                    </p>
                </div>

                <a href="{{ route('dashboard') }}" class="btn btn-light">

                    <i class="bi bi-arrow-left me-1"></i>

                    {{ $t('Dashboard', 'ড্যাশবোর্ড') }}

                </a>

            </div>

            <div class="small mt-3">
                <i class="bi bi-calendar3 me-1"></i>

                {{ $t('Report date', 'রিপোর্টের তারিখ') }}:

                {{ $today->format('d M Y') }}

                (Asia/Dhaka)
            </div>

        </header>

        {{-- Follow-up Calendar Navigation --}}

        <div class="d-flex flex-wrap gap-2 mb-4">

            <a href="{{ route('dashboard.follow-up-calendar') }}" class="btn btn-primary">

                <i class="bi bi-calendar3 me-2"></i>

                {{ app()->getLocale() === 'bn'
        ? 'ফলো-আপ ক্যালেন্ডার খুলুন'
        : 'Open Follow-up Calendar' }}

            </a>

        </div>


        {{-- Study overview --}}

        <div class="row g-3 mb-4">

            @foreach ([
                    ['active_patients', 'Active Patients', 'সক্রিয় রোগী', 'people'],
                    ['total_visits', 'Total Visits', 'মোট ভিজিট', 'clipboard2-pulse'],
                    ['completed_visits', 'Completed Visits', 'সম্পন্ন ভিজিট', 'check-circle'],
                ] as [$key, $en, $bn, $icon])

                <div class="col-md-4">

                    <div class="monitoring-card">

                        <div class="d-flex align-items-center gap-3">

                            <div class="monitoring-icon text-success">
                                <i class="bi bi-{{ $icon }}"></i>
                            </div>

                            <div>
                                <div class="small text-secondary">
                                    {{ $t($en, $bn) }}
                                </div>

                                <div class="monitoring-stat">
                                    {{ $summary[$key] }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- Follow-up cards --}}

        <h2 class="monitoring-section-title mb-3">
            {{ $t('Follow-up Overview', 'ফলো-আপের সারসংক্ষেপ') }}
        </h2>

        <div class="row row-cols-1 row-cols-sm-2
                                row-cols-lg-3 row-cols-xl-5 g-3 mb-4">

            @foreach ($scheduleCards as [$key, $en, $bn, $icon, $color, $filterValue])

                    <div class="col">

                        <div class="monitoring-card">

                            <div class="monitoring-icon text-{{ $color }}">
                                <i class="bi bi-{{ $icon }}"></i>
                            </div>

                            <div class="monitoring-stat text-{{ $color }}">
                                {{ $summary[$key] }}
                            </div>

                            <div class="small text-secondary mb-3">
                                {{ $t($en, $bn) }}
                            </div>

                            <a class="monitoring-link" href="{{ route(
                    'dashboard.study-monitoring',
                    ['filter' => $filterValue]
                ) }}#worklist">

                                {{ $t('View visits', 'ভিজিট দেখুন') }}

                                <i class="bi bi-arrow-right ms-1"></i>

                            </a>

                        </div>

                    </div>

            @endforeach

        </div>

        <div class="row g-3 mb-4">

    <div class="col-md-6">

        <div class="monitoring-card">

            <div class="monitoring-icon text-warning">

                <i class="bi bi-clipboard-data"></i>

            </div>

            <div class="monitoring-stat text-warning">

                {{ $summary['study_overdue'] }}

            </div>

            <div class="fw-semibold">

                {{ $t(
                    'Past Original Study Due Date',
                    'গবেষণার মূল নির্ধারিত তারিখ অতিক্রান্ত'
                ) }}

            </div>

            <p class="small text-secondary mb-0">

                {{ $t(
                    'Pending visits beyond their original research deadline.',
                    'গবেষণার মূল সময়সীমা অতিক্রম করা অসম্পন্ন ভিজিট।'
                ) }}

            </p>

        </div>

    </div>

    <div class="col-md-6">

        <div class="monitoring-card">

            <div class="monitoring-icon text-info">

                <i class="bi bi-calendar-event"></i>

            </div>

            <div class="monitoring-stat text-info">

                {{ $summary['rescheduled_pending'] }}

            </div>

            <div class="fw-semibold">

                {{ $t(
                    'Rescheduled Pending Visits',
                    'সময়সূচি পরিবর্তিত অসম্পন্ন ভিজিট'
                ) }}

            </div>

            <p class="small text-secondary mb-0">

                {{ $t(
                    'Visits with recorded appointment changes.',
                    'অ্যাপয়েন্টমেন্ট পরিবর্তনের ইতিহাস রয়েছে এমন ভিজিট।'
                ) }}

            </p>

        </div>

    </div>

</div>


        {{-- Data quality monitoring --}}

        <section class="monitoring-card mb-4">

            <h2 class="monitoring-section-title mb-2">

                <i class="bi bi-clipboard-check me-2"></i>

                {{ $t(
        'Data Quality Monitoring',
        'তথ্যের গুণগত মান পর্যবেক্ষণ'
    ) }}

            </h2>

            <p class="small text-secondary">

                {{ $t(
        'Review these records before finalizing the study data.',
        'গবেষণার তথ্য চূড়ান্ত করার আগে এই রেকর্ডগুলো পর্যালোচনা করুন।'
    ) }}

            </p>

            @foreach ($qualityItems as [$key, $en, $bn])

                <div class="quality-row">

                    <span>
                        {{ $t($en, $bn) }}
                    </span>

                    <span class="badge rounded-pill
                                                    {{ $summary[$key] > 0
                ? 'text-bg-warning'
                : 'text-bg-success' }}">

                        {{ $summary[$key] }}

                    </span>

                </div>

            @endforeach

            @if ($summary['completed_visits'] === 0)

                    <div class="alert alert-secondary small mt-3 mb-0">

                        {{ $t(
                    'No completed visits are available for completed-record quality checks.',
                    'সম্পন্ন রেকর্ডের গুণগত মান যাচাই করার জন্য এখনো কোনো সম্পন্ন ভিজিট নেই।'
                ) }}

                    </div>

            @endif

        </section>


        {{-- Follow-up worklist --}}

        <section class="monitoring-card mb-4" id="worklist">

            <div class="d-flex justify-content-between
                                    align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h2 class="monitoring-section-title mb-1">

                        <i class="bi bi-calendar2-week me-2"></i>

                        {{ $t(
        'Follow-up Worklist',
        'ফলো-আপ কার্যতালিকা'
    ) }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        {{ $t('Matching visits', 'অনুসন্ধানে পাওয়া ভিজিট') }}:

                        {{ $worklist->total() }}

                    </p>

                </div>

                <form method="GET" action="{{ route('dashboard.study-monitoring') }}" class="d-flex flex-wrap gap-2">

                    <label for="filter" class="visually-hidden">

                        {{ $t('Schedule filter', 'সময়সূচির ফিল্টার') }}

                    </label>

                    <select id="filter" name="filter" class="form-select w-auto">

                        @foreach ($filterOptions as $value => $label)

                            <option value="{{ $value }}" @selected($filter === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-funnel me-1"></i>

                        {{ $t('Filter', 'ফিল্টার') }}

                    </button>

                </form>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle monitoring-table">

                    <thead class="table-light">

                        <tr>

                            <th scope="col">
                                {{ $t('Study Code', 'গবেষণা কোড') }}
                            </th>

                            <th scope="col">
                                {{ $t('Visit', 'ভিজিট') }}
                            </th>

                            <th scope="col">
                                {{ $t(
        'Appointment Date',
        'অ্যাপয়েন্টমেন্টের তারিখ'
    ) }}
                            </th>

                            <th scope="col">
                                {{ $t('Status', 'অবস্থা') }}
                            </th>

                            <th scope="col">
                                {{ $t('Actions', 'কার্যক্রম') }}
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($worklist as $visit)

                                            @php
                                                $dueDate = \Carbon\CarbonImmutable::parse(
                                                    $visit->appointment_date,
                                                    'Asia/Dhaka'
                                                )->startOfDay();

                                                $days = (int) $today->diffInDays(
                                                    $dueDate,
                                                    false
                                                );
                                            @endphp

                                            <tr>

                                                <th scope="row">
                                                    {{ $visit->study_code }}
                                                </th>

                                                <td>
                                                    {{ $visitLabels[$visit->time_point]
                                ?? $visit->time_point }}
                                                </td>

                                                <td>

    {{ $dueDate->format('d M Y') }}

    @if ($visit->reschedule_id !== null)

        <div class="mt-1">

            <span class="badge text-bg-info">

                {{ $t(
                    'Rescheduled',
                    'সময়সূচি পরিবর্তিত'
                ) }}

            </span>

        </div>

        <div class="small text-secondary mt-1">

            {{ $t(
                'Original due date:',
                'মূল নির্ধারিত তারিখ:'
            ) }}

            {{ $visit->due_date ?? '—' }}

        </div>

    @endif

</td>
                                                <td>

                                                    @if ($days < 0)

                                                                            <span class="badge text-bg-danger">

                                                                                {{ $t(
                                                            abs($days) . ' days overdue',
                                                            abs($days) . ' দিন বকেয়া'
                                                        ) }}

                                                                            </span>

                                                    @elseif ($days === 0)

                                                        <span class="badge text-bg-warning">
                                                            {{ $t('Due today', 'আজ নির্ধারিত') }}
                                                        </span>

                                                    @else

                                                                            <span class="badge text-bg-info">

                                                                                {{ $t(
                                                            'Due in ' . $days . ' days',
                                                            $days . ' দিন বাকি'
                                                        ) }}

                                                                            </span>

                                                    @endif

                                                </td>

                                                <td>

                                                    <div class="d-flex flex-wrap gap-2">

                                                        <a href="{{ route(
                                'patients.show',
                                $visit->patient_id
                            ) }}" class="btn btn-sm btn-outline-primary">

                                                            {{ $t('Patient', 'রোগী') }}

                                                        </a>

                                                        <a href="{{ route(
                                'patients.visits.follow-up.index',
                                [
                                    $visit->patient_id,
                                    $visit->visit_id
                                ]
                            ) }}" class="btn btn-sm btn-outline-success">

                                                            {{ $t('Follow-up', 'ফলো-আপ') }}

                                                        </a>

                                                        <a href="{{ route(
    'patients.visits.reschedule.edit',
    [
        $visit->patient_id,
        $visit->visit_id
    ]
) }}"
   class="btn btn-sm btn-outline-warning">

    <i class="bi bi-calendar-event me-1"></i>

    {{ $t(
        'Reschedule',
        'সময়সূচি পরিবর্তন'
    ) }}

</a>

                                                    </div>

                                                </td>

                                            </tr>

                        @empty

                                            <tr>

                                                <td colspan="5" class="text-center text-secondary py-5">

                                                    <i class="bi bi-calendar-check fs-2 d-block mb-3"></i>

                                                    {{ $t(
                                'No visits match the selected filter.',
                                'নির্বাচিত ফিল্টার অনুযায়ী কোনো ভিজিট পাওয়া যায়নি।'
                            ) }}

                                                </td>

                                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($worklist->hasPages())

                <div class="mt-3">

                    {{ $worklist->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </section>


        {{-- Confidentiality notice --}}

        <div class="alert alert-info small">

            <i class="bi bi-shield-check me-1"></i>

            {{ $t(
        'Monitoring indicators identify records that require review. They do not provide a clinical diagnosis or automatically change patient data.',
        'পর্যবেক্ষণ সূচকগুলো পর্যালোচনার প্রয়োজন এমন রেকর্ড নির্দেশ করে। এগুলো রোগ নির্ণয় করে না অথবা স্বয়ংক্রিয়ভাবে রোগীর তথ্য পরিবর্তন করে না।'
    ) }}

        </div>

    </div>

@endsection