@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'ফলো-আপ ক্যালেন্ডার'
    : 'Follow-up Calendar')

@section('content')
@can('view-patient-records')

@php
    $isBn = app()->getLocale() === 'bn';

    $t = static fn ($en, $bn) => $isBn ? $bn : $en;

    $weekdays = [
        $t('Mon', 'সোম'),
        $t('Tue', 'মঙ্গল'),
        $t('Wed', 'বুধ'),
        $t('Thu', 'বৃহঃ'),
        $t('Fri', 'শুক্র'),
        $t('Sat', 'শনি'),
        $t('Sun', 'রবি'),
    ];

    $visitLabels = [
        'baseline' => $t('Baseline', 'বেসলাইন'),
        'month_3' => $t('3 Months', '৩ মাস'),
        'month_6' => $t('6 Months', '৬ মাস'),
        'month_12' => $t('12 Months', '১২ মাস'),
    ];
@endphp

<style>
    .calendar-banner {
        background: linear-gradient(125deg, #104c50, #168477);
        color: #fff;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .calendar-banner h1 {
        font-weight: 700;
        font-size: clamp(24px, 4vw, 34px);
    }

    .calendar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
    }

    .calendar-stat {
        font-size: 32px;
        font-weight: 750;
        margin-top: 8px;
    }

    .calendar-scroll {
        overflow-x: auto;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(85px, 1fr));
        gap: 6px;
        min-width: 650px;
    }

    .calendar-weekday {
        padding: 10px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
    }

    .calendar-day {
        display: block;
        position: relative;
        min-height: 100px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        text-decoration: none;
        color: #172b35;
        transition: background .2s, border-color .2s;
    }

    a.calendar-day:hover {
        background: #edf8f6;
        border-color: #168477;
        color: #104c50;
    }

    .calendar-day.outside-month {
        background: #f8fafc;
        color: #94a3b8;
    }

    .calendar-day.selected-day {
        border: 2px solid #168477;
        background: #edf8f6;
    }

    .calendar-day.today-cell .day-number {
        background: #168477;
        color: white;
    }

    .day-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 700;
    }

    .calendar-event {
        margin-top: 8px;
        padding: 5px 7px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .calendar-event.overdue {
        background: #fee2e2;
        color: #b91c1c;
    }

    .calendar-event.due-today {
        background: #fef3c7;
        color: #92400e;
    }

    .calendar-event.upcoming {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .calendar-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 12px;
        color: #64748b;
    }

    .legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 4px;
    }

    html[lang="bn"] .calendar-card {
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .calendar-banner {
            padding: 20px;
        }

        .calendar-card {
            padding: 15px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .calendar-day {
            transition: none;
        }
    }
</style>

<div class="modern-page">

    {{-- Calendar page header --}}

    <header class="calendar-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <p class="small text-white-50 mb-2">
                    {{ $t(
                        'CLINICAL WORKSPACE / VISIT SCHEDULE',
                        'ক্লিনিক্যাল কর্মক্ষেত্র / ভিজিটের সময়সূচি'
                    ) }}
                </p>

                <h1 class="mb-2">

                    <i class="bi bi-calendar3 me-2"></i>

                    {{ $t(
                        'Follow-up Calendar',
                        'ফলো-আপ ক্যালেন্ডার'
                    ) }}

                </h1>

                <p class="text-white-50 mb-0">

                    {{ $t(
                        'Track scheduled visits and upcoming appointments.',
                        'নির্ধারিত ভিজিট এবং আসন্ন অ্যাপয়েন্টমেন্ট পর্যবেক্ষণ করুন।'
                    ) }}

                </p>

            </div>

            <a href="{{ route('dashboard.study-monitoring') }}"
               class="btn btn-light">

                <i class="bi bi-arrow-left me-1"></i>

                {{ $t(
                    'Study Monitoring',
                    'গবেষণা পর্যবেক্ষণ'
                ) }}

            </a>

        </div>

    </header>


    {{-- Monthly summary --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="calendar-card h-100">

                <div class="text-secondary small">

                    {{ $t(
                        'Pending Visits This Month',
                        'এই মাসের অসম্পন্ন ভিজিট'
                    ) }}

                </div>

                <div class="calendar-stat text-primary">

                    {{ $monthlyTotal }}

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="calendar-card h-100">

                <div class="text-secondary small">

                    {{ $t(
                        'Overdue This Month',
                        'এই মাসের বকেয়া ভিজিট'
                    ) }}

                </div>

                <div class="calendar-stat text-danger">

                    {{ $monthlyOverdue }}

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="calendar-card h-100">

                <div class="text-secondary small">

                    {{ $t(
                        'Today & Upcoming This Month',
                        'এই মাসের আজকের ও আসন্ন ভিজিট'
                    ) }}

                </div>

                <div class="calendar-stat text-success">

                    {{ $monthlyTotal - $monthlyOverdue }}

                </div>

            </div>

        </div>

    </div>


    {{-- Monthly calendar --}}

    <section class="calendar-card mb-4">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <div>

                <h2 class="h5 fw-bold mb-1">

                    {{ $month->locale($isBn ? 'bn' : 'en')
                        ->translatedFormat('F Y') }}

                </h2>

                <div class="small text-secondary">

                    {{ $t(
                        'Select a date to view scheduled visits.',
                        'নির্ধারিত ভিজিট দেখতে একটি তারিখ নির্বাচন করুন।'
                    ) }}

                </div>

            </div>

            <div class="d-flex flex-wrap gap-2">

                {{-- Previous month --}}

                <a href="{{ route(
                    'dashboard.follow-up-calendar',
                    [
                        'month' => $month->subMonth()->format('Y-m')
                    ]
                ) }}"
                   class="btn btn-outline-secondary"
                   aria-label="{{ $t(
                       'Previous month',
                       'আগের মাস'
                   ) }}">

                    <i class="bi bi-chevron-left"></i>

                </a>

                {{-- Current date --}}

                <a href="{{ route('dashboard.follow-up-calendar') }}"
                   class="btn btn-outline-primary">

                    {{ $t('Today', 'আজ') }}

                </a>

                {{-- Next month --}}

                <a href="{{ route(
                    'dashboard.follow-up-calendar',
                    [
                        'month' => $month->addMonth()->format('Y-m')
                    ]
                ) }}"
                   class="btn btn-outline-secondary"
                   aria-label="{{ $t(
                       'Next month',
                       'পরবর্তী মাস'
                   ) }}">

                    <i class="bi bi-chevron-right"></i>

                </a>

            </div>

        </div>


        {{-- Calendar grid --}}

        <div class="calendar-scroll">

            <div class="calendar-grid">

                {{-- Weekday headings --}}

                @foreach ($weekdays as $weekday)

                    <div class="calendar-weekday">

                        {{ $weekday }}

                    </div>

                @endforeach


                {{-- Calendar dates --}}

                @foreach ($calendarDays as $day)

                    @php
                        $date = $day['date'];

                        $dayClass = 'calendar-day';

                        if ($day['is_today']) {
                            $dayClass .= ' today-cell';
                        }

                        if ($day['is_selected']) {
                            $dayClass .= ' selected-day';
                        }
                    @endphp

                    @if (!$day['in_month'])

                        <div class="calendar-day outside-month">

                            <span class="day-number">

                                {{ $date->day }}

                            </span>

                        </div>

                    @else

                        <a href="{{ route(
                            'dashboard.follow-up-calendar',
                            [
                                'month' => $month->format('Y-m'),
                                'day' => $date->toDateString(),
                            ]
                        ) }}#day-visits"

                           class="{{ $dayClass }}"

                           aria-label="{{ $date->toDateString() }}:
                               {{ $day['total'] }}
                               {{ $t(
                                   'pending visits',
                                   'অসম্পন্ন ভিজিট'
                               ) }}"

                           @if ($day['is_selected'])
                               aria-current="date"
                           @endif>

                            <span class="day-number">

                                {{ $date->day }}

                            </span>

                            @if ($day['total'] > 0)

                                @if ($day['is_overdue'])

                                    <div class="calendar-event overdue">

                                        {{ $day['total'] }}

                                        {{ $t(
                                            'Overdue',
                                            'বকেয়া'
                                        ) }}

                                    </div>

                                @elseif ($day['is_today'])

                                    <div class="calendar-event due-today">

                                        {{ $day['total'] }}

                                        {{ $t(
                                            'Due today',
                                            'আজ নির্ধারিত'
                                        ) }}

                                    </div>

                                @else

                                    <div class="calendar-event upcoming">

                                        {{ $day['total'] }}

                                        {{ $t(
                                            'Upcoming',
                                            'আসন্ন'
                                        ) }}

                                    </div>

                                @endif

                            @endif

                        </a>

                    @endif

                @endforeach

            </div>

        </div>


        {{-- Calendar legend --}}

        <div class="calendar-legend mt-4">

            <span>

                <span class="legend-dot bg-danger"></span>

                {{ $t('Overdue', 'বকেয়া') }}

            </span>

            <span>

                <span class="legend-dot bg-warning"></span>

                {{ $t('Due today', 'আজ নির্ধারিত') }}

            </span>

            <span>

                <span class="legend-dot bg-primary"></span>

                {{ $t('Upcoming', 'আসন্ন') }}

            </span>

            <span>

                <span class="legend-dot bg-success"></span>

                {{ $t('Current date', 'বর্তমান তারিখ') }}

            </span>

        </div>

    </section>


    {{-- Selected date appointments --}}

    <section class="calendar-card mb-4"
             id="day-visits">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-3">

            <div>

                <h2 class="h5 fw-bold mb-1">

                    {{ $t(
                        'Scheduled Visits',
                        'নির্ধারিত ভিজিট'
                    ) }}

                </h2>

                <p class="small text-secondary mb-0">

                    {{ $selectedDate
                        ->locale($isBn ? 'bn' : 'en')
                        ->translatedFormat('d F Y') }}

                </p>

            </div>

            <span class="badge text-bg-primary">

                {{ $visits->total() }}

                {{ $t('Visits', 'ভিজিট') }}

            </span>

        </div>


        {{-- Selected date appointment table --}}

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th scope="col">

                            {{ $t(
                                'Study Code',
                                'গবেষণা কোড'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Time Point',
                                'ভিজিটের সময়কাল'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Status',
                                'অবস্থা'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Actions',
                                'কার্যক্রম'
                            ) }}

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($visits as $visit)

                        <tr>

                            {{-- Patient study code --}}

                            <th scope="row">

                                {{ $visit->study_code }}

                            </th>


                            {{-- Visit time point and reschedule history --}}

                            <td>

                                {{ $visitLabels[$visit->time_point]
                                    ?? $visit->time_point }}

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


                            {{-- Appointment status --}}

                            <td>

                                @if ($selectedDate->lessThan($today))

                                    <span class="badge text-bg-danger">

                                        {{ $t(
                                            'Overdue',
                                            'বকেয়া'
                                        ) }}

                                    </span>

                                @elseif ($selectedDate->isSameDay($today))

                                    <span class="badge text-bg-warning">

                                        {{ $t(
                                            'Due Today',
                                            'আজ নির্ধারিত'
                                        ) }}

                                    </span>

                                @else

                                    <span class="badge text-bg-info">

                                        {{ $t(
                                            'Upcoming',
                                            'আসন্ন'
                                        ) }}

                                    </span>

                                @endif

                            </td>


                            {{-- Appointment actions --}}

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    {{-- Patient profile button --}}

                                    <a href="{{ route(
                                        'patients.show',
                                        $visit->patient_id
                                    ) }}"
                                       class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-person me-1"></i>

                                        {{ $t(
                                            'Patient',
                                            'রোগী'
                                        ) }}

                                    </a>


                                    {{-- Follow-up button --}}

                                    <a href="{{ route(
                                        'patients.visits.follow-up.index',
                                        [
                                            $visit->patient_id,
                                            $visit->visit_id,
                                        ]
                                    ) }}"
                                       class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-calendar-check me-1"></i>

                                        {{ $t(
                                            'Follow-up',
                                            'ফলো-আপ'
                                        ) }}

                                    </a>


                                    {{-- Reschedule appointment button --}}

                                    @can('reschedule-visits')

    <a href="{{ route(
        'patients.visits.reschedule.edit',
        [
            $visit->patient_id,
            $visit->visit_id,
        ]
    ) }}"
       class="btn btn-sm btn-outline-warning">

        <i class="bi bi-calendar-event me-1"></i>

        {{ $t(
            'Reschedule',
            'সময়সূচি পরিবর্তন'
        ) }}

    </a>

@endcan

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="text-center text-secondary py-5">

                                <i class="bi bi-calendar-check
                                          fs-2 d-block mb-3"></i>

                                {{ $t(
                                    'No pending visits scheduled for this date.',
                                    'এই তারিখে কোনো অসম্পন্ন ভিজিট নির্ধারিত নেই।'
                                ) }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        @if ($visits->hasPages())

            <div class="mt-3">

                {{ $visits->links('pagination::bootstrap-5') }}

            </div>

        @endif

    </section>


    {{-- Information and appointment policy --}}

    <div class="alert alert-info small">

        <i class="bi bi-info-circle me-1"></i>

        {{ $t(
            'This calendar displays pending scheduled visits for active patients. It does not change appointment dates or automatically contact patients.',
            'এই ক্যালেন্ডারে সক্রিয় রোগীদের নির্ধারিত অসম্পন্ন ভিজিট দেখানো হয়। এটি ভিজিটের তারিখ পরিবর্তন করে না অথবা স্বয়ংক্রিয়ভাবে রোগীর সঙ্গে যোগাযোগ করে না।'
        ) }}

    </div>

</div>
@endcan

@endsection
