@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'বিজ্ঞপ্তির ইতিহাস'
    : 'Notification History')

@section('content')

@php
    $isBn = app()->getLocale() === 'bn';

    $t = static fn ($en, $bn) =>
        $isBn ? $bn : $en;

    $liveCards = [

        [
            'label' => $t(
                'Overdue Appointments',
                'বকেয়া অ্যাপয়েন্টমেন্ট'
            ),

            'value' => $liveCounts['overdue'],

            'icon' => 'exclamation-circle',

            'color' => 'danger',

            'filter' => 'overdue',
        ],

        [
            'label' => $t(
                'Upcoming Within 30 Days',
                'আগামী ৩০ দিনের অ্যাপয়েন্টমেন্ট'
            ),

            'value' => $liveCounts['upcoming'],

            'icon' => 'calendar-event',

            'color' => 'primary',

            'filter' => 'upcoming',
        ],

        [
            'label' => $t(
                'Appointments Requiring Attention',
                'পর্যালোচনার প্রয়োজন এমন অ্যাপয়েন্টমেন্ট'
            ),

            'value' => $liveCounts['total'],

            'icon' => 'bell',

            'color' => 'warning',

            'filter' => 'attention',
        ],

    ];
@endphp

<style>
    .reminder-banner {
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

    .reminder-banner h1 {
        font-size: clamp(24px, 4vw, 34px);
        font-weight: 700;
    }

    .reminder-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
        margin-bottom: 24px;
    }

    .reminder-stat-card {
        display: block;
        height: 100%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        text-decoration: none;
        color: #23384d;
        transition: .2s ease;
    }

    .reminder-stat-card:hover {
        border-color: #168477;
        box-shadow: 0 5px 18px rgba(15, 76, 80, .08);
        color: #104c50;
    }

    .reminder-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .reminder-value {
        font-size: 32px;
        font-weight: 750;
        margin: 8px 0;
    }

    .reminder-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .reminder-section-title {
        color: #104c50;
        font-size: 18px;
        font-weight: 700;
    }

    .reminder-description {
        font-size: 13px;
        color: #64748b;
    }

    .reminder-table th {
        font-size: 12px;
        color: #475569;
        white-space: nowrap;
    }

    .reminder-table td {
        padding-top: 16px;
        padding-bottom: 16px;
        font-size: 13px;
    }

    .reminder-empty {
        padding: 45px 15px;
        text-align: center;
        color: #64748b;
    }

    .reminder-page .form-label {
        font-weight: 600;
        font-size: 13px;
        color: #334155;
    }

    html[lang="bn"] .reminder-page {
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .reminder-banner,
        .reminder-card {
            padding: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .reminder-stat-card {
            transition: none;
        }
    }
</style>

<div class="modern-page reminder-page">

    {{-- Page header --}}

    <header class="reminder-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <p class="small text-white-50 mb-2">

                    {{ $t(
                        'CLINICAL WORKSPACE / NOTIFICATIONS',
                        'ক্লিনিক্যাল কর্মক্ষেত্র / বিজ্ঞপ্তি'
                    ) }}

                </p>

                <h1 class="mb-2">

                    <i class="bi bi-bell me-2"></i>

                    {{ $t(
                        'Notification History',
                        'বিজ্ঞপ্তির ইতিহাস'
                    ) }}

                </h1>

                <p class="text-white-50 mb-0">

                    {{ $t(
                        'Review daily follow-up reminders and current appointment notifications.',
                        'দৈনিক ফলো-আপ অনুস্মারক এবং বর্তমান অ্যাপয়েন্টমেন্টের বিজ্ঞপ্তি পর্যালোচনা করুন।'
                    ) }}

                </p>

            </div>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('dashboard.study-monitoring') }}"
                   class="btn btn-light">

                    <i class="bi bi-calendar2-check me-1"></i>

                    {{ $t(
                        'Study Monitoring',
                        'গবেষণা পর্যবেক্ষণ'
                    ) }}

                </a>

                <a href="{{ route('dashboard.follow-up-calendar') }}"
                   class="btn btn-outline-light">

                    <i class="bi bi-calendar3 me-1"></i>

                    {{ $t(
                        'Calendar',
                        'ক্যালেন্ডার'
                    ) }}

                </a>

            </div>

        </div>

    </header>


    {{-- Current live notifications --}}

    <div class="mb-3">

        <h2 class="reminder-section-title mb-1">

            {{ $t(
                'Current Live Notifications',
                'বর্তমান বিজ্ঞপ্তি'
            ) }}

        </h2>

        <p class="reminder-description mb-0">

            {{ $t(
                'These counts reflect the latest appointment records.',
                'এই সংখ্যা সর্বশেষ অ্যাপয়েন্টমেন্টের তথ্য প্রতিফলিত করে।'
            ) }}

        </p>

    </div>

    <div class="row g-3 mb-4">

        @foreach ($liveCards as $card)

            <div class="col-md-4">

                <a href="{{ route(
                    'dashboard.study-monitoring',
                    ['filter' => $card['filter']]
                ) }}#worklist"
                   class="reminder-stat-card">

                    <div class="reminder-icon
                                bg-{{ $card['color'] }}-subtle
                                text-{{ $card['color'] }}">

                        <i class="bi bi-{{ $card['icon'] }}"></i>

                    </div>

                    <div class="reminder-label">

                        {{ $card['label'] }}

                    </div>

                    <div class="reminder-value text-{{ $card['color'] }}">

                        {{ $card['value'] }}

                    </div>

                    <div class="small text-primary">

                        {{ $t(
                            'Open Live Worklist',
                            'বর্তমান তালিকা খুলুন'
                        ) }}

                        <i class="bi bi-arrow-right ms-1"></i>

                    </div>

                </a>

            </div>

        @endforeach

    </div>


    {{-- Daily reminder generation information --}}

    <section class="reminder-card">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <div>

                <h2 class="reminder-section-title mb-1">

                    <i class="bi bi-clock-history me-2"></i>

                    {{ $t(
                        'Daily Reminder Information',
                        'দৈনিক অনুস্মারকের তথ্য'
                    ) }}

                </h2>

                <p class="reminder-description mb-0">

                    {{ $t(
                        'Scheduled generation and latest saved summary.',
                        'নির্ধারিত সময়ে অনুস্মারক তৈরি এবং সর্বশেষ সংরক্ষিত সারসংক্ষেপ।'
                    ) }}

                </p>

            </div>

            @if ($generatedToday)

                <span class="badge text-bg-success">

                    <i class="bi bi-check-circle me-1"></i>

                    {{ $t(
                        'Generated Today',
                        'আজ তৈরি হয়েছে'
                    ) }}

                </span>

            @else

                <span class="badge text-bg-warning">

                    {{ $t(
                        'Not Generated Today',
                        'আজ তৈরি হয়নি'
                    ) }}

                </span>

            @endif

        </div>

        <div class="row g-3">

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="small text-secondary mb-2">

                        {{ $t(
                            'Scheduled Time',
                            'নির্ধারিত সময়'
                        ) }}

                    </div>

                    <div class="fw-bold">

                        {{ $t(
                            'Daily at 8:00 AM',
                            'প্রতিদিন সকাল ৮টা'
                        ) }}

                    </div>

                    <small class="text-secondary">

                        Asia/Dhaka

                    </small>

                </div>

            </div>

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="small text-secondary mb-2">

                        {{ $t(
                            'Latest Reminder Date',
                            'সর্বশেষ অনুস্মারকের তারিখ'
                        ) }}

                    </div>

                    <div class="fw-bold">

                        {{ $latestReminder
                            ? \Carbon\CarbonImmutable::parse(
                                $latestReminder->reminder_date,
                                'Asia/Dhaka'
                            )->locale($isBn ? 'bn' : 'en')
                             ->translatedFormat('d F Y')
                            : '—' }}

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="bg-light rounded-3 p-3 h-100">

                    <div class="small text-secondary mb-2">

                        {{ $t(
                            'Last Generated At',
                            'সর্বশেষ তৈরির সময়'
                        ) }}

                    </div>

                    <div class="fw-bold">

                        {{ $latestReminder
                            ? \Carbon\CarbonImmutable::parse(
                                $latestReminder->generated_at,
                                'UTC'
                            )->setTimezone('Asia/Dhaka')
                             ->locale($isBn ? 'bn' : 'en')
                             ->translatedFormat('d M Y, h:i A')
                            : '—' }}

                    </div>

                </div>

            </div>

        </div>

        <div class="alert alert-info small mt-3 mb-0">

            <i class="bi bi-info-circle me-1"></i>

            {{ $t(
                'Automatic generation requires an active Laravel scheduler. This page does not verify whether the scheduler process is currently running.',
                'স্বয়ংক্রিয়ভাবে অনুস্মারক তৈরির জন্য Laravel scheduler সক্রিয় থাকতে হবে। এই পেজ scheduler বর্তমানে চালু আছে কি না তা যাচাই করে না।'
            ) }}

        </div>

    </section>


    {{-- Historical notification records --}}

    <section class="reminder-card">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-3">

            <div>

                <h2 class="reminder-section-title mb-1">

                    {{ $t(
                        'Saved Reminder History',
                        'সংরক্ষিত অনুস্মারকের ইতিহাস'
                    ) }}

                </h2>

                <p class="reminder-description mb-0">

                    {{ $t(
                        'Historical daily snapshots are preserved and may differ from current live counts.',
                        'দৈনিক সংরক্ষিত তথ্য অপরিবর্তিত থাকে এবং বর্তমান সংখ্যার সঙ্গে পার্থক্য থাকতে পারে।'
                    ) }}

                </p>

            </div>

            <span class="badge text-bg-secondary">

                {{ $reminders->total() }}

                {{ $t('Records', 'রেকর্ড') }}

            </span>

        </div>


        {{-- Date filters --}}

        <form method="GET"
              action="{{ route('dashboard.reminder-history') }}"
              class="bg-light rounded-3 p-3 mb-4">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label for="from"
                           class="form-label">

                        {{ $t(
                            'From Date',
                            'শুরুর তারিখ'
                        ) }}

                    </label>

                    <input type="date"
                           id="from"
                           name="from"
                           value="{{ $from }}"
                           class="form-control @error('from') is-invalid @enderror">

                    @error('from')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="col-md-4">

                    <label for="to"
                           class="form-label">

                        {{ $t(
                            'To Date',
                            'শেষ তারিখ'
                        ) }}

                    </label>

                    <input type="date"
                           id="to"
                           name="to"
                           value="{{ $to }}"
                           class="form-control @error('to') is-invalid @enderror">

                    @error('to')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="col-md-4">

                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary flex-grow-1">

                            <i class="bi bi-funnel me-1"></i>

                            {{ $t('Filter', 'ফিল্টার') }}

                        </button>

                        <a href="{{ route('dashboard.reminder-history') }}"
                           class="btn btn-outline-secondary">

                            {{ $t('Reset', 'রিসেট') }}

                        </a>

                    </div>

                </div>

            </div>

        </form>


        {{-- Reminder history table --}}

        <div class="table-responsive">

            <table class="table table-hover align-middle reminder-table">

                <thead class="table-light">

                    <tr>

                        <th scope="col">

                            {{ $t(
                                'Reminder Date',
                                'অনুস্মারকের তারিখ'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Overdue',
                                'বকেয়া'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Upcoming',
                                'আসন্ন'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Total',
                                'মোট'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Generated At',
                                'তৈরির সময়'
                            ) }}

                        </th>

                        <th scope="col">

                            {{ $t(
                                'Saved Status',
                                'সংরক্ষিত অবস্থা'
                            ) }}

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($reminders as $reminder)

                        <tr>

                            <th scope="row">

                                {{ \Carbon\CarbonImmutable::parse(
                                    $reminder->reminder_date,
                                    'Asia/Dhaka'
                                )->locale($isBn ? 'bn' : 'en')
                                 ->translatedFormat('d M Y') }}

                            </th>

                            <td>

                                <span class="fw-semibold text-danger">

                                    {{ $reminder->overdue_count }}

                                </span>

                            </td>

                            <td>

                                <span class="fw-semibold text-primary">

                                    {{ $reminder->upcoming_count }}

                                </span>

                            </td>

                            <td>

                                <strong>

                                    {{ $reminder->total_count }}

                                </strong>

                            </td>

                            <td>

                                {{ \Carbon\CarbonImmutable::parse(
                                    $reminder->generated_at,
                                    'UTC'
                                )->setTimezone('Asia/Dhaka')
                                 ->locale($isBn ? 'bn' : 'en')
                                 ->translatedFormat('d M Y, h:i A') }}

                            </td>

                            <td>

                                @if ($reminder->total_count > 0)

                                    <span class="badge text-bg-warning">

                                        {{ $t(
                                            'Attention Required',
                                            'পর্যালোচনা প্রয়োজন'
                                        ) }}

                                    </span>

                                @else

                                    <span class="badge text-bg-success">

                                        {{ $t(
                                            'No Pending Reminders',
                                            'কোনো অনুস্মারক নেই'
                                        ) }}

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="reminder-empty">

                                    <i class="bi bi-bell-slash
                                              fs-2 d-block mb-3"></i>

                                    {{ $t(
                                        'No reminder records found for the selected dates.',
                                        'নির্বাচিত তারিখের জন্য কোনো অনুস্মারকের রেকর্ড পাওয়া যায়নি।'
                                    ) }}

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        @if ($reminders->hasPages())

            <div class="mt-3">

                {{ $reminders->links('pagination::bootstrap-5') }}

            </div>

        @endif

    </section>


    {{-- Confidentiality notice --}}

    <div class="alert alert-info small">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $t(
            'Daily reminder records contain aggregate appointment counts only. No patient names, contact information or medical records are stored in this history. These summaries do not indicate external message delivery.',
            'দৈনিক অনুস্মারকের রেকর্ডে কেবল অ্যাপয়েন্টমেন্টের মোট সংখ্যা সংরক্ষিত হয়। রোগীর নাম, যোগাযোগের তথ্য বা চিকিৎসার রেকর্ড এখানে সংরক্ষিত হয় না। এই সারসংক্ষেপ বাহ্যিক বার্তা প্রেরণের প্রমাণ নয়।'
        ) }}

    </div>

</div>

@endsection