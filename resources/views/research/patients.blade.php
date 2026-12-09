@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'গবেষণার রোগীর তালিকা'
    : 'Research Patient List')

@section('content')
@can('view-patient-records')

@php

    $isResearchBn = app()->getLocale() === 'bn';

    $researchLabels = [

        'RESEARCH WORKSPACE / PATIENT RECORDS' =>
            'গবেষণা কর্মক্ষেত্র / রোগীর রেকর্ড',

        'Research Patient List' =>
            'গবেষণার রোগীর তালিকা',

        'Monitor study eligibility, consent and visit completion.' =>
            'গবেষণার যোগ্যতা, সম্মতি এবং ভিজিট সম্পন্নের অবস্থা পর্যবেক্ষণ করুন।',

        'Research Dashboard' =>
            'গবেষণা ড্যাশবোর্ড',

        'Research Patient Registry' =>
            'গবেষণার রোগী নিবন্ধন তালিকা',

        'Review active patient records and research participation.' =>
            'সক্রিয় রোগীর রেকর্ড এবং গবেষণায় অংশগ্রহণ পর্যালোচনা করুন।',

        'Matching Patients' =>
            'অনুসন্ধানে পাওয়া রোগী',

        'Eligible on This Page' =>
            'এই পেজে যোগ্য রোগী',

        'Signed Consent on This Page' =>
            'এই পেজে স্বাক্ষরিত সম্মতি',

        'Research Filters' =>
            'গবেষণার ফিল্টার',

        'Patient Code' =>
            'রোগীর কোড',

        'Search by study code' =>
            'গবেষণা কোড দিয়ে অনুসন্ধান করুন',

        'Eligibility Status' =>
            'যোগ্যতার অবস্থা',

        'Consent Status' =>
            'সম্মতির অবস্থা',

        'All' =>
            'সবগুলো',

        'Eligible' =>
            'যোগ্য',

        'Pending Review' =>
            'পর্যালোচনার অপেক্ষায়',

        'Not Eligible' =>
            'যোগ্য নয়',

        'Not Reviewed' =>
            'পর্যালোচনা করা হয়নি',

        'Unknown Status' =>
            'অজানা অবস্থা',

        'Signed — Not Withdrawn' =>
            'স্বাক্ষরিত — প্রত্যাহার করা হয়নি',

        'Withdrawn' =>
            'প্রত্যাহার করা হয়েছে',

        'No Signed Consent' =>
            'স্বাক্ষরিত সম্মতি নেই',

        'Apply Filters' =>
            'ফিল্টার প্রয়োগ করুন',

        'Reset Filters' =>
            'ফিল্টার রিসেট করুন',

        'Research Patient Records' =>
            'গবেষণার রোগীর রেকর্ড',

        'Export Filtered CSV' =>
            'ফিল্টারকৃত CSV এক্সপোর্ট',

        'Detailed Visit CSV' =>
            'ভিজিটের বিস্তারিত CSV',

        "Eligibility and consent reflect each patient's latest record." =>
            'যোগ্যতা এবং সম্মতির অবস্থা প্রতিটি রোগীর সর্বশেষ রেকর্ড অনুযায়ী প্রদর্শিত হয়।',

        'Handle exported research data according to the approved study protocol.' =>
            'অনুমোদিত গবেষণা প্রটোকল অনুযায়ী এক্সপোর্ট করা গবেষণার তথ্য ব্যবহার করুন।',

        'Study Code' =>
            'গবেষণা কোড',

        'Eligibility' =>
            'যোগ্যতা',

        'Consent' =>
            'সম্মতি',

        'Consent Version' =>
            'সম্মতিপত্রের সংস্করণ',

        'Completed Visits' =>
            'সম্পন্ন ভিজিট',

        'Actions' =>
            'কার্যক্রম',

        'Visit completion' =>
            'ভিজিট সম্পন্নের অগ্রগতি',

        'Score Comparison' =>
            'স্কোর তুলনা',

        'No patients match the selected filters.' =>
            'নির্বাচিত ফিল্টার অনুযায়ী কোনো রোগী পাওয়া যায়নি।',

        'Research patient pages' =>
            'গবেষণার রোগীর তালিকার পেজসমূহ',

        'Confidential research information — authorized access only.' =>
            'গোপনীয় গবেষণা তথ্য — শুধুমাত্র অনুমোদিত ব্যক্তিদের জন্য।',

    ];

    $trResearch = static function (string $text) use (
        $isResearchBn,
        $researchLabels
    ): string {

        return $isResearchBn
            ? ($researchLabels[$text] ?? $text)
            : $text;

    };


    /*
    |--------------------------------------------------------------------------
    | Eligibility Display Labels
    |--------------------------------------------------------------------------
    */

    $eligibilityLabels = [

        'eligible' => $trResearch('Eligible'),

        'pending' => $trResearch('Pending Review'),

        'not_eligible' => $trResearch('Not Eligible'),

    ];

    $eligibilityColors = [

        'eligible' => 'success',

        'pending' => 'warning',

        'not_eligible' => 'danger',

    ];


    /*
    |--------------------------------------------------------------------------
    | Original Export Filters
    |--------------------------------------------------------------------------
    */

    $exportFilters = [

        'search' => $search,

        'eligibility' => $eligibility,

        'consent' => $consent,

    ];

@endphp


<div class="modern-page">

    {{-- Page header --}}

    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <p class="page-eyebrow mb-2">

                {{ $trResearch('RESEARCH WORKSPACE / PATIENT RECORDS') }}

            </p>

            <h1 class="page-title mb-1">

                {{ $trResearch('Research Patient List') }}

            </h1>

            <p class="text-secondary mb-0">

                {{ $trResearch('Monitor study eligibility, consent and visit completion.') }}

            </p>

        </div>

        <a href="{{ route('dashboard.research') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            {{ $trResearch('Research Dashboard') }}

        </a>

    </header>


    {{-- Research banner --}}

    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3"
         style="background: linear-gradient(120deg, #104c50, #168477);">

        <div>

            <h2 class="h4 fw-bold text-white">

                <i class="bi bi-clipboard2-data me-2"></i>

                {{ $trResearch('Research Patient Registry') }}

            </h2>

            <p class="text-white-50 mb-0">

                {{ $trResearch('Review active patient records and research participation.') }}

            </p>

        </div>

        <div>

            <div class="small text-white-50">

                {{ $trResearch('Matching Patients') }}

            </div>

            <div class="fs-2 fw-bold">

                {{ $patients->total() }}

            </div>

        </div>

    </div>


    {{-- Summary cards --}}

    <div class="row g-3 mb-4">

        @foreach ([

            [
                'Matching Patients',
                $patients->total(),
                'people',
                'primary'
            ],

            [
                'Eligible on This Page',
                $patients->filter(
                    fn ($p) =>
                        $p->latestEligibilityReview?->status === 'eligible'
                )->count(),
                'person-check',
                'success'
            ],

            [
                'Signed Consent on This Page',
                $patients->filter(
                    fn ($p) =>
                        $p->latestConsent?->signed_at &&
                        !$p->latestConsent?->withdrawn_at
                )->count(),
                'file-earmark-check',
                'success'
            ],

        ] as [$label, $value, $icon, $color])

            <div class="col-md-4">

                <div class="modern-card mb-0 h-100 d-flex align-items-center gap-3">

                    <div class="modern-avatar">

                        <i class="bi bi-{{ $icon }} text-{{ $color }} fs-5"></i>

                    </div>

                    <div>

                        <div class="small text-secondary">

                            {{ $trResearch($label) }}

                        </div>

                        <div class="fs-3 fw-bold">

                            {{ $value }}

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- Search and filters --}}

    <section class="modern-card">

        <h2 class="section-title">

            <i class="bi bi-funnel me-2"></i>

            {{ $trResearch('Research Filters') }}

        </h2>

        <form method="GET"
              action="{{ route('dashboard.research.patients') }}">

            <div class="row g-3">

                {{-- Patient code search --}}

                <div class="col-md-4">

                    <label for="search"
                           class="form-label">

                        {{ $trResearch('Patient Code') }}

                    </label>

                    <input id="search"
                           name="search"
                           type="search"
                           class="form-control"
                           maxlength="30"
                           value="{{ $search }}"
                           placeholder="{{ $trResearch('Search by study code') }}">

                </div>


                {{-- Eligibility filter --}}

                <div class="col-md-4">

                    <label for="eligibility"
                           class="form-label">

                        {{ $trResearch('Eligibility Status') }}

                    </label>

                    <select id="eligibility"
                            name="eligibility"
                            class="form-select">

                        <option value="all"
                            @selected($eligibility === 'all')>

                            {{ $trResearch('All') }}

                        </option>

                        <option value="unreviewed"
                            @selected($eligibility === 'unreviewed')>

                            {{ $trResearch('Not Reviewed') }}

                        </option>

                        @foreach ($eligibilityLabels as $value => $label)

                            <option value="{{ $value }}"
                                @selected($eligibility === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Consent filter --}}

                <div class="col-md-4">

                    <label for="consent"
                           class="form-label">

                        {{ $trResearch('Consent Status') }}

                    </label>

                    <select id="consent"
                            name="consent"
                            class="form-select">

                        @foreach ([

                            'all' => 'All',

                            'signed' => 'Signed — Not Withdrawn',

                            'withdrawn' => 'Withdrawn',

                            'not_recorded' => 'No Signed Consent',

                        ] as $value => $label)

                            <option value="{{ $value }}"
                                @selected($consent === $value)>

                                {{ $trResearch($label) }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- Filter buttons --}}

            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>

                    {{ $trResearch('Apply Filters') }}

                </button>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="btn btn-outline-secondary">

                    {{ $trResearch('Reset Filters') }}

                </a>

            </div>

        </form>

    </section>


    {{-- Patient records --}}

    <section class="modern-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <h2 class="section-title mb-0">

                {{ $trResearch('Research Patient Records') }}

            </h2>

            <div class="d-flex flex-wrap gap-2">

               @can('export-study-records')

    <a href="{{ route(
        'dashboard.research.patients.export',
        $exportFilters
    ) }}"
       class="btn btn-success">

        <i class="bi bi-download me-1"></i>

        {{ $trResearch('Export Filtered CSV') }}

    </a>

    <a href="{{ route(
        'dashboard.research.patients.export-detailed',
        $exportFilters
    ) }}"
       class="btn btn-outline-primary">

        <i class="bi bi-file-earmark-spreadsheet me-1"></i>

        {{ $trResearch('Detailed Visit CSV') }}

    </a>

@endcan

                <a href="{{ route(
                    'dashboard.research.patients.export-detailed',
                    $exportFilters
                ) }}"
                   class="btn btn-outline-primary">

                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>

                    {{ $trResearch('Detailed Visit CSV') }}

                </a>

            </div>

        </div>


        {{-- Research confidentiality notice --}}

        <div class="alert alert-info small">

            {{ $trResearch("Eligibility and consent reflect each patient's latest record.") }}

            {{ $trResearch('Handle exported research data according to the approved study protocol.') }}

        </div>


        {{-- Research patients table --}}

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th scope="col">

                            {{ $trResearch('Study Code') }}

                        </th>

                        <th scope="col">

                            {{ $trResearch('Eligibility') }}

                        </th>

                        <th scope="col">

                            {{ $trResearch('Consent') }}

                        </th>

                        <th scope="col">

                            {{ $trResearch('Consent Version') }}

                        </th>

                        <th scope="col">

                            {{ $trResearch('Completed Visits') }}

                        </th>

                        <th scope="col">

                            {{ $trResearch('Actions') }}

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($patients as $patient)

                        @php

                            $review = $patient->latestEligibilityReview;

                            $latestConsent = $patient->latestConsent;

                            $completed = (int) $patient->completed_visits_count;

                            $progress = max(
                                0,
                                min(100, ($completed / 4) * 100)
                            );

                        @endphp

                        <tr>

                            {{-- Patient study code --}}

                            <th scope="row">

                                <div class="d-flex align-items-center gap-2">

                                    <div class="modern-avatar">

                                        <i class="bi bi-person-vcard"></i>

                                    </div>

                                    <a href="{{ route('patients.show', $patient) }}"
                                       class="fw-bold text-decoration-none">

                                        {{ $patient->study_code }}

                                    </a>

                                </div>

                            </th>


                            {{-- Eligibility status --}}

                            <td>

                                @if ($review)

                                    <span class="badge text-bg-{{ $eligibilityColors[$review->status] ?? 'secondary' }}">

                                        {{ $eligibilityLabels[$review->status]
                                            ?? $trResearch('Unknown Status') }}

                                    </span>

                                @else

                                    <span class="badge text-bg-secondary">

                                        {{ $trResearch('Not Reviewed') }}

                                    </span>

                                @endif

                            </td>


                            {{-- Consent status --}}

                            <td>

                                @if (!$latestConsent || !$latestConsent->signed_at)

                                    <span class="badge text-bg-secondary">

                                        {{ $trResearch('No Signed Consent') }}

                                    </span>

                                @elseif ($latestConsent->withdrawn_at)

                                    <span class="badge text-bg-danger">

                                        {{ $trResearch('Withdrawn') }}

                                    </span>

                                @else

                                    <span class="badge text-bg-success">

                                        {{ $trResearch('Signed — Not Withdrawn') }}

                                    </span>

                                @endif

                            </td>


                            {{-- Original consent version --}}

                            <td>

                                {{ $latestConsent?->consentVersion?->version_code ?? '—' }}

                            </td>


                            {{-- Visit progress --}}

                            <td style="min-width: 135px;">

                                <div class="d-flex justify-content-between small mb-2">

                                    <span class="fw-semibold">

                                        {{ $completed }} / 4

                                    </span>

                                    <span class="text-secondary">

                                        {{ $progress }}%

                                    </span>

                                </div>

                                <div class="progress"
                                     style="height: 7px;"
                                     role="progressbar"
                                     aria-label="{{ $trResearch('Visit completion') }}"
                                     aria-valuenow="{{ $progress }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">

                                    <div class="progress-bar bg-success"
                                         style="width: {{ $progress }}%;">

                                    </div>

                                </div>

                            </td>


                            {{-- Patient actions --}}

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route(
                                        'patients.eligibility.edit',
                                        $patient
                                    ) }}"
                                       class="btn btn-sm btn-outline-primary">

                                        {{ $trResearch('Eligibility') }}

                                    </a>

                                    <a href="{{ route(
                                        'patients.consents.index',
                                        $patient
                                    ) }}"
                                       class="btn btn-sm btn-outline-secondary">

                                        {{ $trResearch('Consent') }}

                                    </a>

                                    <a href="{{ route(
                                        'dashboard.research.patients.scores',
                                        $patient
                                    ) }}"
                                       class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-bar-chart me-1"></i>

                                        {{ $trResearch('Score Comparison') }}

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-secondary py-5">

                                <i class="bi bi-search fs-2 d-block mb-3"></i>

                                {{ $trResearch('No patients match the selected filters.') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        @if ($patients->hasPages())

            <nav class="mt-3"
                 aria-label="{{ $trResearch('Research patient pages') }}">

                {{ $patients->links('pagination::bootstrap-5') }}

            </nav>

        @endif

    </section>


    {{-- Confidentiality footer --}}

    <p class="small text-secondary text-center">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $trResearch('Confidential research information — authorized access only.') }}

    </p>

</div>
@endcan

@endsection