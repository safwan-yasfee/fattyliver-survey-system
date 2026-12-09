@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'ক্লিনিক্যাল সংশোধন'
    : 'Clinical Record Revisions')

@section('content')
@can('view-patient-records')

@if (
    (
        auth()->user()?->can('manage-patient-records')
        && auth()->user()?->can('approve-visit-revisions')
    )
    || auth()->user()?->can('write-doctor-suggestion')
)

@php
    $isBn = app()->getLocale() === 'bn';

    $t = static fn ($en, $bn) =>
        $isBn ? $bn : $en;

    $completed = $studyVisit->visited_at !== null;

    $fieldLabels = [

        'weight_kg' => $t(
            'Weight (kg)', 'ওজন (কেজি)'
        ),

        'height_cm' => $t(
            'Height (cm)', 'উচ্চতা (সেমি)'
        ),

        'waist_cm' => $t(
            'Waist circumference (cm)', 'কোমরের পরিধি (সেমি)'
        ),

        'systolic_bp' => $t(
            'Systolic blood pressure', 'সিস্টোলিক রক্তচাপ'
        ),

        'diastolic_bp' => $t(
            'Diastolic blood pressure', 'ডায়াস্টোলিক রক্তচাপ'
        ),

        'heart_rate' => $t(
            'Heart rate', 'হৃদস্পন্দন'
        ),

    ];

    $timePoints = [

        'baseline' => $t('Baseline', 'প্রাথমিক'),

        'month_3' => $t('3 Month', '৩ মাস'),

        'month_6' => $t('6 Month', '৬ মাস'),

        'month_12' => $t('12 Month', '১২ মাস'),

    ];

    $statuses = [

        'pending' => $t('Pending', 'অপেক্ষমাণ'),

        'approved' => $t('Approved', 'অনুমোদিত'),

        'rejected' => $t('Rejected', 'প্রত্যাখ্যাত'),

        'applied' => $t('Applied', 'প্রয়োগ করা হয়েছে'),

    ];
@endphp

<style>
    .revision-page {
        color: #23384d;
        font-size: 14px;
    }

    .revision-banner {
        background: linear-gradient(
            125deg,
            #104c50,
            #168477
        );
        color: #ffffff;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .revision-banner h1 {
        font-size: clamp(24px, 4vw, 34px);
        font-weight: 700;
    }

    .revision-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 20px rgba(15,76,80,.05);
    }

    .revision-title {
        font-size: 18px;
        font-weight: 700;
        color: #104c50;
        margin-bottom: 12px;
    }

    .revision-description {
        color: #64748b;
        font-size: 13px;
    }

    .revision-stat {
        height: 100%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }

    .revision-stat-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .revision-stat-value {
        color: #104c50;
        font-size: 23px;
        font-weight: 700;
    }

    .revision-entry {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .revision-value {
        border-radius: 12px;
        padding: 16px;
        height: 100%;
    }

    .revision-old {
        background: #fff7ed;
        border: 1px solid #fed7aa;
    }

    .revision-new {
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
    }

    .revision-reason {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .revision-page .form-label {
        font-weight: 600;
        font-size: 13px;
    }

    html[lang="bn"] .revision-page {
        line-height: 1.8;
    }

    @media (max-width: 576px) {
        .revision-banner,
        .revision-card,
        .revision-entry {
            padding: 16px;
        }
    }
</style>

<div class="modern-page revision-page">

    {{-- Page header --}}

    <header class="revision-banner">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <p class="small text-white-50 mb-2">

                    {{ $t(
                        'CLINICAL WORKSPACE / RECORD PROTECTION',
                        'ক্লিনিক্যাল কর্মক্ষেত্র / রেকর্ড সুরক্ষা'
                    ) }}

                </p>

                <h1 class="mb-2">

                    <i class="bi bi-shield-check me-2"></i>

                    {{ $t(
                        'Clinical Record Revisions',
                        'ক্লিনিক্যাল রেকর্ড সংশোধন'
                    ) }}

                </h1>

                <p class="text-white-50 mb-0">

                    {{ $t(
                        'Controlled corrections with traceable revision history.',
                        'সংশোধনের ইতিহাস সংরক্ষণসহ নিয়ন্ত্রিত সংশোধন।'
                    ) }}

                </p>

            </div>

            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-light">

                <i class="bi bi-arrow-left me-1"></i>

                {{ $t(
                    'Patient Profile',
                    'রোগীর প্রোফাইল'
                ) }}

            </a>

        </div>

    </header>


    {{-- Success message --}}

    @if (session('success'))

        <div class="alert alert-success">

            <i class="bi bi-check-circle me-1"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="alert alert-danger">

            <h2 class="h6 fw-bold">

                {{ $t(
                    'Please review the following issues.',
                    'নিচের সমস্যাগুলো পর্যালোচনা করুন।'
                ) }}

            </h2>

            <ul class="mb-0">

                @foreach ($errors->all() as $message)

                    <li>{{ $message }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Patient and visit summary --}}

    <section class="revision-card">

        <h2 class="revision-title">

            <i class="bi bi-person-vcard me-2"></i>

            {{ $t(
                'Patient & Visit Information',
                'রোগী ও ভিজিটের তথ্য'
            ) }}

        </h2>

        <div class="row g-3">

            <div class="col-md-4">

                <div class="revision-stat">

                    <div class="revision-stat-label">

                        {{ $t(
                            'Study Code',
                            'স্টাডি কোড'
                        ) }}

                    </div>

                    <div class="fw-bold">

                        {{ $patient->study_code }}

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="revision-stat">

                    <div class="revision-stat-label">

                        {{ $t(
                            'Visit Time Point',
                            'ভিজিটের সময়'
                        ) }}

                    </div>

                    <div class="fw-bold">

                        {{ $timePoints[$studyVisit->time_point]
                            ?? $studyVisit->time_point }}

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="revision-stat">

                    <div class="revision-stat-label">

                        {{ $t(
                            'Record Status',
                            'রেকর্ডের অবস্থা'
                        ) }}

                    </div>

                    @if ($completed)

                        <span class="badge text-bg-warning">

                            <i class="bi bi-lock-fill me-1"></i>

                            {{ $t(
                                'Completed / Locked',
                                'সম্পন্ন / লক করা'
                            ) }}

                        </span>

                    @else

                        <span class="badge text-bg-info">

                            {{ $t(
                                'Pending Visit',
                                'অপেক্ষমাণ ভিজিট'
                            ) }}

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </section>


    {{-- Security notice --}}

    <div class="alert alert-info small">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $t(
            'Completed clinical records are protected. Corrections require a documented reason and separate authorization.',
            'সম্পন্ন ক্লিনিক্যাল রেকর্ড সুরক্ষিত। সংশোধনের জন্য নথিভুক্ত কারণ ও পৃথক অনুমোদন প্রয়োজন।'
        ) }}

    </div>


    {{-- Current vital measurements --}}

    <section class="revision-card">

        <h2 class="revision-title">

            <i class="bi bi-heart-pulse me-2"></i>

            {{ $t(
                'Current Vital Measurements',
                'বর্তমান শারীরিক পরিমাপ'
            ) }}

        </h2>

        @if ($studyVisit->vitals)

            <div class="row g-3">

                @foreach ($fields as $field => $label)

                    <div class="col-sm-6 col-lg-4">

                        <div class="revision-stat">

                            <div class="revision-stat-label">

                                {{ $fieldLabels[$field] ?? $label }}

                            </div>

                            <div class="revision-stat-value">

                                {{ $studyVisit->vitals
                                    ->getAttribute($field)
                                    ?? '—' }}

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="alert alert-light border mb-0">

                {{ $t(
                    'No existing vital measurement record is available.',
                    'কোনো বিদ্যমান শারীরিক পরিমাপের রেকর্ড নেই।'
                ) }}

            </div>

        @endif

    </section>


    {{-- Doctor correction request --}}

    @can('write-doctor-suggestion')

        @if ($completed && $studyVisit->vitals)

            <section class="revision-card">

                <h2 class="revision-title">

                    <i class="bi bi-pencil-square me-2"></i>

                    {{ $t(
                        'Request Clinical Correction',
                        'ক্লিনিক্যাল সংশোধনের আবেদন'
                    ) }}

                </h2>

                <p class="revision-description">

                    {{ $t(
                        'Select one measurement and provide the corrected value and reason. The original record will remain unchanged until approval.',
                        'একটি পরিমাপ নির্বাচন করে সংশোধিত মান ও কারণ লিখুন। অনুমোদনের আগে মূল রেকর্ড অপরিবর্তিত থাকবে।'
                    ) }}

                </p>

                <form method="POST"
                      action="{{ route(
                          'patients.visits.revisions.store',
                          [$patient, $studyVisit]
                      ) }}">

                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="field"
                                   class="form-label">

                                {{ $t(
                                    'Clinical Field',
                                    'ক্লিনিক্যাল ক্ষেত্র'
                                ) }}

                            </label>

                            <select name="field"
                                    id="field"
                                    class="form-select"
                                    required>

                                <option value="">

                                    {{ $t(
                                        'Select measurement',
                                        'পরিমাপ নির্বাচন করুন'
                                    ) }}

                                </option>

                                @foreach ($fields as $field => $label)

                                    <option value="{{ $field }}">

                                        {{ $fieldLabels[$field] ?? $label }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label for="corrected_value"
                                   class="form-label">

                                {{ $t(
                                    'Corrected Value',
                                    'সংশোধিত মান'
                                ) }}

                            </label>

                            <input type="number"
                                   name="corrected_value"
                                   id="corrected_value"
                                   class="form-control"
                                   min="0.01"
                                   step="any"
                                   required>

                        </div>

                        <div class="col-12">

                            <label for="correction_reason"
                                   class="form-label">

                                {{ $t(
                                    'Reason for Correction',
                                    'সংশোধনের কারণ'
                                ) }}

                            </label>

                            <textarea name="correction_reason"
                                      id="correction_reason"
                                      class="form-control"
                                      rows="4"
                                      minlength="10"
                                      maxlength="2000"
                                      required></textarea>

                            <small class="text-secondary">

                                {{ $t(
                                    'Document the reason and supporting evidence without unnecessary personal information.',
                                    'অপ্রয়োজনীয় ব্যক্তিগত তথ্য ছাড়া সংশোধনের কারণ ও প্রমাণ লিখুন।'
                                ) }}

                            </small>

                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-primary mt-4">

                        <i class="bi bi-send me-1"></i>

                        {{ $t(
                            'Submit Correction Request',
                            'সংশোধনের আবেদন জমা দিন'
                        ) }}

                    </button>

                </form>

            </section>

        @endif

    @endcan


    {{-- Revision history --}}

    <section class="revision-card">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-2 mb-4">

            <div>

                <h2 class="revision-title mb-1">

                    <i class="bi bi-clock-history me-2"></i>

                    {{ $t(
                        'Clinical Revision History',
                        'ক্লিনিক্যাল সংশোধনের ইতিহাস'
                    ) }}

                </h2>

                <p class="revision-description mb-0">

                    {{ $t(
                        'Review submitted corrections and their processing status.',
                        'জমা দেওয়া সংশোধন ও তার বর্তমান অবস্থা পর্যালোচনা করুন।'
                    ) }}

                </p>

            </div>

            <span class="badge text-bg-light border">

                {{ $revisions->total() }}

                {{ $t('Revisions', 'সংশোধন') }}

            </span>

        </div>


        @forelse ($revisions as $revision)

            @php
                $statusColor = match ($revision->status) {

                    'pending' => 'warning',

                    'approved' => 'info',

                    'applied' => 'success',

                    'rejected' => 'danger',

                    default => 'secondary',

                };

                $previous = $revision->previous_values ?? [];

                $corrected = $revision->corrected_values ?? [];
            @endphp

            <article class="revision-entry">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-3">

                    <div>

                        <h3 class="h6 fw-bold mb-1">

                            {{ $t(
                                'Revision',
                                'সংশোধন'
                            ) }}

                            #{{ $revision->id }}

                        </h3>

                        <small class="text-secondary">

                            {{ $revision->created_at
                                ?->copy()
                                ->timezone('Asia/Dhaka')
                                ->format('d M Y, h:i A') }}

                            (BST)

                        </small>

                    </div>

                    <span class="badge text-bg-{{ $statusColor }}">

                        {{ $statuses[$revision->status]
                            ?? $revision->status }}

                    </span>

                </div>


                {{-- Previous and proposed clinical values --}}

                @foreach ($revision->changed_fields ?? [] as $field)

                    <p class="fw-semibold mb-2">

                        {{ $fieldLabels[$field] ?? $field }}

                    </p>

                    <div class="row g-3 mb-3">

                        <div class="col-md-6">

                            <div class="revision-value revision-old">

                                <small class="text-secondary">

                                    {{ $t(
                                        'Original Value',
                                        'মূল মান'
                                    ) }}

                                </small>

                                <div class="fs-4 fw-bold">

                                    {{ $previous[$field] ?? '—' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="revision-value revision-new">

                                <small class="text-secondary">

                                    {{ $revision->isApplied()

                                        ? $t(
                                            'Applied Value',
                                            'প্রয়োগ করা মান'
                                        )

                                        : $t(
                                            'Proposed Value',
                                            'প্রস্তাবিত মান'
                                        )
                                    }}

                                </small>

                                <div class="fs-4 fw-bold">

                                    {{ $corrected[$field] ?? '—' }}

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach


                {{-- Correction reason --}}

                <h4 class="h6 fw-bold">

                    {{ $t(
                        'Correction Reason',
                        'সংশোধনের কারণ'
                    ) }}

                </h4>

                <div class="revision-reason mb-3">{{ $revision->correction_reason }}</div>


                {{-- Responsible users --}}

                <div class="row g-3 small mb-3">

                    <div class="col-md-4">

                        <span class="text-secondary">

                            {{ $t(
                                'Requested By',
                                'আবেদনকারী'
                            ) }}:

                        </span>

                        <div class="fw-semibold">

                            {{ $revision->requester?->name ?? '—' }}

                        </div>

                    </div>

                    @if ($revision->approved_by)

                        <div class="col-md-4">

                            <span class="text-secondary">

                                {{ $t(
                                    'Approved By',
                                    'অনুমোদনকারী'
                                ) }}:

                            </span>

                            <div class="fw-semibold">

                                {{ $revision->approver?->name ?? '—' }}

                            </div>

                        </div>

                    @endif

                    @if ($revision->applied_by)

                        <div class="col-md-4">

                            <span class="text-secondary">

                                {{ $t(
                                    'Applied By',
                                    'প্রয়োগকারী'
                                ) }}:

                            </span>

                            <div class="fw-semibold">

                                {{ $revision->appliedBy?->name ?? '—' }}

                            </div>

                        </div>

                    @endif

                </div>


                {{-- Applied timestamp --}}

                @if ($revision->applied_at)

                    <div class="alert alert-success small">

                        <i class="bi bi-check-circle me-1"></i>

                        {{ $t(
                            'Applied on',
                            'প্রয়োগের সময়'
                        ) }}:

                        {{ $revision->applied_at
                            ->copy()
                            ->timezone('Asia/Dhaka')
                            ->format('d M Y, h:i A') }}

                        (BST)

                    </div>

                @endif


                {{-- Rejection reason --}}

                @if ($revision->isRejected())

                    <div class="alert alert-danger">

                        <div class="fw-bold mb-1">

                            {{ $t(
                                'Rejection Reason',
                                'প্রত্যাখ্যানের কারণ'
                            ) }}

                        </div>

                        {{ $revision->rejection_reason }}

                    </div>

                @endif


                {{-- Administrator review --}}

                @can('manage-patient-records')
                @can('approve-visit-revisions')

                    @if (
                        $completed
                        && $revision->isPending()
                        && (int) $revision->requested_by
                            !== (int) auth()->id()
                    )

                        <div class="border-top pt-3 mt-3">

                            <h4 class="h6 fw-bold mb-3">

                                {{ $t(
                                    'Administrator Review',
                                    'অ্যাডমিন পর্যালোচনা'
                                ) }}

                            </h4>

                            <div class="row g-3">

                                {{-- Approval --}}

                                <div class="col-lg-6">

                                    <form method="POST"
                                          action="{{ route(
                                              'patients.visits.revisions.approve',
                                              [
                                                  $patient,
                                                  $studyVisit,
                                                  $revision
                                              ]
                                          ) }}">

                                        @csrf
                                        @method('PATCH')

                                        <div class="form-check mb-3">

                                            <input type="checkbox"
                                                   name="confirm_approval"
                                                   value="1"
                                                   id="approve_{{ $revision->id }}"
                                                   class="form-check-input"
                                                   required>

                                            <label class="form-check-label"
                                                   for="approve_{{ $revision->id }}">

                                                {{ $t(
                                                    'I have reviewed the supporting evidence and authorize this correction.',
                                                    'আমি প্রমাণ পর্যালোচনা করেছি এবং এই সংশোধনের অনুমোদন দিচ্ছি।'
                                                ) }}

                                            </label>

                                        </div>

                                        <button type="submit"
                                                class="btn btn-success">

                                            <i class="bi bi-check2-circle me-1"></i>

                                            {{ $t(
                                                'Approve & Apply',
                                                'অনুমোদন ও প্রয়োগ'
                                            ) }}

                                        </button>

                                    </form>

                                </div>


                                {{-- Rejection --}}

                                <div class="col-lg-6">

                                    <form method="POST"
                                          action="{{ route(
                                              'patients.visits.revisions.reject',
                                              [
                                                  $patient,
                                                  $studyVisit,
                                                  $revision
                                              ]
                                          ) }}">

                                        @csrf
                                        @method('PATCH')

                                        <label class="form-label"
                                               for="reject_{{ $revision->id }}">

                                            {{ $t(
                                                'Reason for Rejection',
                                                'প্রত্যাখ্যানের কারণ'
                                            ) }}

                                        </label>

                                        <textarea name="rejection_reason"
                                                  id="reject_{{ $revision->id }}"
                                                  class="form-control mb-3"
                                                  rows="3"
                                                  minlength="10"
                                                  maxlength="2000"
                                                  required></textarea>

                                        <button type="submit"
                                                class="btn btn-outline-danger">

                                            <i class="bi bi-x-circle me-1"></i>

                                            {{ $t(
                                                'Reject Request',
                                                'আবেদন প্রত্যাখ্যান করুন'
                                            ) }}

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endif

                @endcan
                @endcan

            </article>

        @empty

            <div class="text-center py-5">

                <i class="bi bi-clock-history
                          fs-1 text-secondary"></i>

                <h3 class="h6 fw-bold mt-3">

                    {{ $t(
                        'No Revision Records Found',
                        'কোনো সংশোধনের রেকর্ড নেই'
                    ) }}

                </h3>

                <p class="revision-description mb-0">

                    {{ $t(
                        'No correction requests have been recorded for this visit.',
                        'এই ভিজিটের জন্য কোনো সংশোধনের আবেদন নথিভুক্ত হয়নি।'
                    ) }}

                </p>

            </div>

        @endforelse

        <div class="mt-3">

            {{ $revisions->links('pagination::bootstrap-5') }}

        </div>

    </section>


    {{-- Confidentiality notice --}}

    <div class="alert alert-light border small">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $t(
            'Clinical revision history contains confidential medical information. Access is restricted to authorized administrators and doctors.',
            'ক্লিনিক্যাল সংশোধনের ইতিহাসে গোপনীয় চিকিৎসার তথ্য রয়েছে। শুধুমাত্র অনুমোদিত অ্যাডমিন ও ডাক্তার এটি দেখতে পারবেন।'
        ) }}

    </div>

</div>
@endif
@endcan
@endsection