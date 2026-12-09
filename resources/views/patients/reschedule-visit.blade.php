@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'অ্যাপয়েন্টমেন্টের সময়সূচি পরিবর্তন'
: 'Reschedule Appointment')

@section('content')

    @php
        $isBn = app()->getLocale() === 'bn';

        $t = static fn($en, $bn) => $isBn ? $bn : $en;

        $visitLabels = [
            'baseline' => $t('Baseline', 'বেসলাইন'),
            'month_3' => $t('3 Months', '৩ মাস'),
            'month_6' => $t('6 Months', '৬ মাস'),
            'month_12' => $t('12 Months', '১২ মাস'),
        ];
    @endphp

    <style>
        .reschedule-banner {
            background: linear-gradient(125deg, #104c50, #168477);
            padding: 28px;
            border-radius: 20px;
            color: #fff;
            margin-bottom: 24px;
        }

        .reschedule-banner h1 {
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 700;
        }

        .reschedule-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
        }

        .reschedule-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .reschedule-value {
            font-size: 19px;
            font-weight: 700;
            color: #104c50;
        }

        .reschedule-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #e4f3f0;
            color: #168477;
            border-radius: 12px;
            font-size: 22px;
        }

        .reschedule-card .form-label {
            font-weight: 600;
            color: #334155;
        }

        .reschedule-card textarea {
            min-height: 130px;
            resize: vertical;
        }

        .reschedule-history-reason {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            min-width: 180px;
        }

        html[lang="bn"] .reschedule-card {
            line-height: 1.8;
        }

        @media (max-width: 576px) {

            .reschedule-card,
            .reschedule-banner {
                padding: 16px;
            }
        }
    </style>

    <div class="modern-page">

        {{-- Page header --}}

        <header class="reschedule-banner">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3">

                <div>

                    <p class="small text-white-50 mb-2">

                        {{ $t(
        'CLINICAL WORKSPACE / APPOINTMENTS',
        'ক্লিনিক্যাল কর্মক্ষেত্র / অ্যাপয়েন্টমেন্ট'
    ) }}

                    </p>

                    <h1 class="mb-2">

                        <i class="bi bi-calendar-event me-2"></i>

                        {{ $t(
        'Reschedule Appointment',
        'অ্যাপয়েন্টমেন্টের সময়সূচি পরিবর্তন'
    ) }}

                    </h1>

                    <p class="text-white-50 mb-0">

                        {{ $t(
        'Update an appointment while preserving the original study schedule.',
        'গবেষণার মূল সময়সূচি অপরিবর্তিত রেখে অ্যাপয়েন্টমেন্টের তারিখ পরিবর্তন করুন।'
    ) }}

                    </p>

                </div>

                <a href="{{ route('dashboard.study-monitoring') }}" class="btn btn-light">

                    <i class="bi bi-arrow-left me-1"></i>

                    {{ $t(
        'Study Monitoring',
        'গবেষণা পর্যবেক্ষণ'
    ) }}

                </a>

            </div>

        </header>


        {{-- Patient information --}}

        <section class="reschedule-card">

            <div class="d-flex align-items-center gap-3 mb-4">

                <div class="reschedule-icon">

                    <i class="bi bi-person-vcard"></i>

                </div>

                <div>

                    <h2 class="h5 fw-bold mb-1">

                        {{ $patient->study_code }}

                    </h2>

                    <p class="small text-secondary mb-0">

                        {{ $visitLabels[$studyVisit->time_point]
        ?? $studyVisit->time_point }}

                    </p>

                </div>

            </div>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="bg-light rounded-3 p-3 h-100">

                        <div class="reschedule-label">

                            {{ $t(
        'Original Study Due Date',
        'গবেষণার মূল নির্ধারিত তারিখ'
    ) }}

                        </div>

                        <div class="reschedule-value">

                            {{ $studyVisit->due_date?->format('d M Y')
        ?? '—' }}

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="bg-light rounded-3 p-3 h-100">

                        <div class="reschedule-label">

                            {{ $t(
        'Current Appointment',
        'বর্তমান অ্যাপয়েন্টমেন্ট'
    ) }}

                        </div>

                        <div class="reschedule-value">

                            {{ $currentAppointmentDate
        ? \Carbon\Carbon::parse(
            $currentAppointmentDate
        )->format('d M Y')
        : '—' }}

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="bg-light rounded-3 p-3 h-100">

                        <div class="reschedule-label">

                            {{ $t('Visit Status', 'ভিজিটের অবস্থা') }}

                        </div>

                        @if ($studyVisit->visited_at)

                            <span class="badge text-bg-success">

                                {{ $t('Completed', 'সম্পন্ন') }}

                            </span>

                        @else

                            <span class="badge text-bg-warning">

                                {{ $t('Pending', 'অসম্পন্ন') }}

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </section>


        {{-- Rescheduling form --}}

        <section class="reschedule-card">

            <h2 class="h5 fw-bold mb-4">

                <i class="bi bi-calendar-plus me-2"></i>

                {{ $t(
        'New Appointment Details',
        'নতুন অ্যাপয়েন্টমেন্টের বিবরণ'
    ) }}

            </h2>

            @if ($studyVisit->visited_at)

                    <div class="alert alert-warning mb-0">

                        {{ $t(
                    'This visit is completed and cannot be rescheduled.',
                    'এই ভিজিট সম্পন্ন হয়েছে এবং এর সময়সূচি পরিবর্তন করা যাবে না।'
                ) }}

                    </div>

            @elseif (!auth()->user()?->can('reschedule-visits'))

                    <div class="alert alert-info mb-0">

                        <i class="bi bi-lock me-1"></i>

                        {{ $t(
                    'You have read-only access. You do not have permission to reschedule this appointment.',
                    'আপনি শুধুমাত্র তথ্য দেখতে পারবেন। অ্যাপয়েন্টমেন্ট পরিবর্তনের অনুমতি আপনার নেই।'
                ) }}

                    </div>

            @else

                    <form method="POST" action="{{ route(
                    'patients.visits.reschedule.update',
                    [$patient, $studyVisit]
                ) }}">

                        @csrf

                        @method('PATCH')

                        <input type="hidden" name="latest_history_id" value="{{ $latestHistoryId }}">

                        <div class="mb-4">

                            <label for="appointment_date" class="form-label">

                                {{ $t(
                    'New Appointment Date',
                    'নতুন অ্যাপয়েন্টমেন্টের তারিখ'
                ) }}

                                <span class="text-danger">*</span>

                            </label>

                            <input id="appointment_date" name="appointment_date" type="date" class="form-control
                                           @error('appointment_date')
                                               is-invalid
                                           @enderror" min="{{ $today->toDateString() }}" value="{{ old('appointment_date') }}"
                                required>

                            @error('appointment_date')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <div class="mb-4">

                            <label for="reason" class="form-label">

                                {{ $t(
                    'Rescheduling Reason',
                    'সময়সূচি পরিবর্তনের কারণ'
                ) }}

                                <span class="text-danger">*</span>

                            </label>

                            <textarea id="reason" name="reason" class="form-control
                                              @error('reason')
                                                  is-invalid
                                              @enderror" maxlength="2000" rows="5" required placeholder="{{ $t(
                    'Explain why the appointment is being rescheduled.',
                    'অ্যাপয়েন্টমেন্টের সময়সূচি পরিবর্তনের কারণ উল্লেখ করুন।'
                ) }}">{{ old('reason') }}</textarea>

                            @error('reason')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>

                        <div class="alert alert-info small">

                            <i class="bi bi-shield-check me-1"></i>

                            {{ $t(
                    'The original study due date and clinical records will remain unchanged. This appointment change will be recorded in the history and audit log.',
                    'গবেষণার মূল নির্ধারিত তারিখ এবং ক্লিনিক্যাল রেকর্ড অপরিবর্তিত থাকবে। এই পরিবর্তন ইতিহাস এবং অডিট লগে সংরক্ষিত হবে।'
                ) }}

                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-check-circle me-1"></i>

                                {{ $t(
                    'Save New Appointment',
                    'নতুন অ্যাপয়েন্টমেন্ট সংরক্ষণ করুন'
                ) }}

                            </button>

                            <a href="{{ route(
                    'dashboard.study-monitoring'
                ) }}" class="btn btn-outline-secondary">

                                {{ __('ui.cancel') }}

                            </a>

                        </div>

                    </form>

            @endif

        </section>


        {{-- Rescheduling history --}}

        <section class="reschedule-card">

            <h2 class="h5 fw-bold mb-4">

                <i class="bi bi-clock-history me-2"></i>

                {{ $t(
        'Rescheduling History',
        'সময়সূচি পরিবর্তনের ইতিহাস'
    ) }}

            </h2>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                {{ $t('Previous Date', 'আগের তারিখ') }}
                            </th>

                            <th>
                                {{ $t('New Date', 'নতুন তারিখ') }}
                            </th>

                            <th>
                                {{ $t('Reason', 'কারণ') }}
                            </th>

                            <th>
                                {{ $t('Changed By', 'পরিবর্তনকারী') }}
                            </th>

                            <th>
                                {{ $t('Recorded At', 'নথিভুক্তির সময়') }}
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($history as $item)

                                        <tr>

                                            <td>

                                                {{ $item->previous_appointment_date
                            ?? '—' }}

                                            </td>

                                            <td>

                                                <span class="fw-semibold text-success">

                                                    {{ $item->appointment_date }}

                                                </span>

                                            </td>

                                            <td class="reschedule-history-reason">

                                                {{ $item->reason }}

                                            </td>

                                            <td>

                                                {{ $item->changed_by_name
                            ?? $t('Unavailable', 'উপলব্ধ নয়') }}

                                            </td>

                                            <td>

                                                {{ $item->created_at }}

                                            </td>

                                        </tr>

                        @empty

                                            <tr>

                                                <td colspan="5" class="text-center text-secondary py-5">

                                                    <i class="bi bi-clock-history
                                                                  fs-2 d-block mb-3"></i>

                                                    {{ $t(
                                'No appointment changes recorded.',
                                'অ্যাপয়েন্টমেন্টের কোনো পরিবর্তন নথিভুক্ত হয়নি।'
                            ) }}

                                                </td>

                                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($history->hasPages())

                {{ $history->links('pagination::bootstrap-5') }}

            @endif

        </section>

    </div>

@endsection