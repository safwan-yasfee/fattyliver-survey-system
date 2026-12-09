@php
    $appointmentBn = app()->getLocale() === 'bn';

    $appointmentText = static fn ($en, $bn) =>
        $appointmentBn ? $bn : $en;

    $latestChange = $appointmentChanges->get(
        $studyVisit->getKey()
    );

    $originalDate = $studyVisit->due_date;

    $appointmentDate = $latestChange
        ? \Carbon\CarbonImmutable::parse(
            $latestChange->appointment_date,
            'Asia/Dhaka'
        )->startOfDay()
        : (
            $originalDate
                ? \Carbon\CarbonImmutable::parse(
                    $originalDate->format('Y-m-d'),
                    'Asia/Dhaka'
                )->startOfDay()
                : null
        );

    $appointmentToday =
        \App\Services\StudyMonitoringData::today();

    $appointmentCompleted =
        $studyVisit->visited_at !== null;

    $appointmentStatus = match (true) {

        $appointmentCompleted => [
            'label' => $appointmentText(
                'Completed',
                'সম্পন্ন'
            ),
            'color' => 'success',
        ],

        $appointmentDate === null => [
            'label' => $appointmentText(
                'Not Scheduled',
                'নির্ধারিত নয়'
            ),
            'color' => 'secondary',
        ],

        $appointmentDate->lessThan($appointmentToday) => [
            'label' => $appointmentText(
                'Overdue Appointment',
                'বকেয়া অ্যাপয়েন্টমেন্ট'
            ),
            'color' => 'danger',
        ],

        $appointmentDate->isSameDay($appointmentToday) => [
            'label' => $appointmentText(
                'Due Today',
                'আজ নির্ধারিত'
            ),
            'color' => 'warning',
        ],

        default => [
            'label' => $appointmentText(
                'Upcoming Appointment',
                'আসন্ন অ্যাপয়েন্টমেন্ট'
            ),
            'color' => 'primary',
        ],

    };
@endphp

<style>
    .appointment-summary {
        background: #f4faf9;
        border: 1px solid #d5e9e6;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 22px;
    }

    .appointment-summary-title {
        color: #104c50;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .appointment-date-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 15px;
        height: 100%;
    }

    .appointment-date-label {
        font-size: 12px;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 7px;
    }

    .appointment-date-value {
        color: #104c50;
        font-size: 18px;
        font-weight: 700;
    }

    .appointment-summary-note {
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    html[lang="bn"] .appointment-summary {
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .appointment-summary {
            padding: 14px;
        }

        .appointment-date-value {
            font-size: 16px;
        }
    }
</style>

<section class="appointment-summary no-print">

    {{-- Appointment heading --}}

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-3">

        <h3 class="appointment-summary-title mb-0">

            <i class="bi bi-calendar2-check me-2"></i>

            {{ $appointmentText(
                'Appointment Management',
                'অ্যাপয়েন্টমেন্ট ব্যবস্থাপনা'
            ) }}

        </h3>

        <span class="badge text-bg-{{ $appointmentStatus['color'] }}">

            {{ $appointmentStatus['label'] }}

        </span>

    </div>


    {{-- Appointment dates --}}

    <div class="row g-3 mb-3">

        <div class="col-md-4">

            <div class="appointment-date-card">

                <div class="appointment-date-label">

                    <i class="bi bi-clipboard-data me-1"></i>

                    {{ $appointmentText(
                        'Original Study Due Date',
                        'গবেষণার মূল নির্ধারিত তারিখ'
                    ) }}

                </div>

                <div class="appointment-date-value">

                    {{ $originalDate?->format('d M Y')
                        ?? '—' }}

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="appointment-date-card">

                <div class="appointment-date-label">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $appointmentText(
                        'Current Appointment Date',
                        'বর্তমান অ্যাপয়েন্টমেন্টের তারিখ'
                    ) }}

                </div>

                <div class="appointment-date-value">

                    {{ $appointmentDate?->format('d M Y')
                        ?? '—' }}

                </div>

                @if ($latestChange)

                    <span class="badge text-bg-info mt-2">

                        {{ $appointmentText(
                            'Rescheduled',
                            'সময়সূচি পরিবর্তিত'
                        ) }}

                    </span>

                @endif

            </div>

        </div>

        <div class="col-md-4">

            <div class="appointment-date-card">

                <div class="appointment-date-label">

                    <i class="bi bi-check2-circle me-1"></i>

                    {{ $appointmentText(
                        'Completed On',
                        'সম্পন্নের তারিখ'
                    ) }}

                </div>

                <div class="appointment-date-value">

                    {{ $studyVisit->visited_at?->format('d M Y')
                        ?? '—' }}

                </div>

            </div>

        </div>

    </div>


    {{-- Appointment management actions --}}

    @can('view-patient-records')

        <div class="d-flex flex-wrap gap-2">

            @if (
    !$appointmentCompleted &&
    auth()->user()?->can('reschedule-visits')
)

                <a href="{{ route(
                    'patients.visits.reschedule.edit',
                    [$patient, $studyVisit]
                ) }}"
                   class="btn btn-sm btn-outline-warning">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $appointmentText(
                        'Reschedule Appointment',
                        'অ্যাপয়েন্টমেন্ট পরিবর্তন'
                    ) }}

                </a>

            @endif

            @if ($latestChange || $appointmentCompleted)

                <a href="{{ route(
                    'patients.visits.reschedule.edit',
                    [$patient, $studyVisit]
                ) }}"
                   class="btn btn-sm btn-outline-secondary">

                    <i class="bi bi-clock-history me-1"></i>

                    {{ $appointmentText(
                        'View Appointment History',
                        'অ্যাপয়েন্টমেন্টের ইতিহাস দেখুন'
                    ) }}

                </a>

            @endif

            @if ($appointmentDate && !$appointmentCompleted)

                <a href="{{ route(
                    'dashboard.follow-up-calendar',
                    [
                        'month' => $appointmentDate->format('Y-m'),
                        'day' => $appointmentDate->toDateString(),
                    ]
                ) }}#day-visits"
                   class="btn btn-sm btn-outline-primary">

                    <i class="bi bi-calendar3 me-1"></i>

                    {{ $appointmentText(
                        'View in Calendar',
                        'ক্যালেন্ডারে দেখুন'
                    ) }}

                </a>

            @endif

        </div>

    @endcan


    {{-- Research schedule protection notice --}}

    @if ($latestChange)

        <p class="appointment-summary-note mt-3 mb-0">

            <i class="bi bi-shield-check me-1"></i>

            {{ $appointmentText(
                'Appointment changes do not modify the original research due date.',
                'অ্যাপয়েন্টমেন্ট পরিবর্তন গবেষণার মূল নির্ধারিত তারিখ পরিবর্তন করে না।'
            ) }}

        </p>

    @endif

    @if ($appointmentCompleted)

        <p class="appointment-summary-note mt-3 mb-0">

            <i class="bi bi-lock me-1"></i>

            {{ $appointmentText(
                'Completed visits cannot be rescheduled.',
                'সম্পন্ন ভিজিটের সময়সূচি পরিবর্তন করা যাবে না।'
            ) }}

        </p>

    @endif

</section>