@can('view-patient-records')
@php
    $worklistBn = app()->getLocale() === 'bn';

    $wt = static fn ($en, $bn) =>
        $worklistBn ? $bn : $en;

    $reviewOptions = [

        'missing_baseline' => $wt(
            'Missing Baseline Visits',

            'বেসলাইন ভিজিট অনুপস্থিত'
        ),

        'duplicate_visits' => $wt(
            'Duplicate Visit Groups',
            'একই সময়কালের একাধিক ভিজিট'
        ),

        'missing_due_dates' => $wt(
            'Missing Original Due Dates',
            'মূল নির্ধারিত তারিখ অনুপস্থিত'
        ),

        'missing_assessment' => $wt(
            'Missing Assessment Dates',
            'মূল্যায়নের তারিখ অনুপস্থিত'
        ),

        'missing_vitals' => $wt(
            'Missing Vitals Records',
            'শারীরিক পরিমাপের রেকর্ড অনুপস্থিত'
        ),

        'missing_safety' => $wt(
            'Missing Safety Records',
            'নিরাপত্তা মূল্যায়ন অনুপস্থিত'
        ),

    ];

    $reviewTimePoints = [

        'baseline' => $wt(
            'Baseline',
            'বেসলাইন'
        ),

        'month_3' => $wt(
            '3 Months',
            '৩ মাস'
        ),

        'month_6' => $wt(
            '6 Months',
            '৬ মাস'
        ),

        'month_12' => $wt(
            '12 Months',
            '১২ মাস'
        ),

    ];

    $completedOnly = in_array(
        $issue,
        [
            'missing_assessment',
            'missing_vitals',
            'missing_safety',
        ],
        true
    );

    $notAssessed =
        $completedOnly
        && $summary['completed_visits'] === 0;

@endphp

<style>
    .quality-worklist {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
    }

    .quality-worklist-title {
        color: #104c50;
        font-weight: 700;
        font-size: 19px;
    }

    .quality-filter-card {
        display: block;
        padding: 15px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: #334155;
        text-decoration: none;
        height: 100%;
        transition: .18s ease;
    }

    .quality-filter-card:hover {
        background: #f4faf9;
        border-color: #168477;
        color: #104c50;
    }

    .quality-filter-card.selected {
        background: #edf8f6;
        border: 2px solid #168477;
    }

    .quality-filter-label {
        font-size: 12px;
        font-weight: 600;
    }

    .quality-filter-value {
        font-size: 26px;
        font-weight: 700;
        margin-top: 6px;
    }

    .quality-worklist-table th {
        font-size: 12px;
        color: #475569;
        white-space: nowrap;
    }

    .quality-worklist-table td {
        padding: 16px 10px;
        vertical-align: middle;
        font-size: 13px;
    }

    .quality-worklist-empty {
        padding: 40px 15px;
        text-align: center;
        color: #64748b;
    }

    .quality-worklist .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    @media (max-width: 576px) {
        .quality-worklist {
            padding: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .quality-filter-card {
            transition: none;
        }
    }
</style>

<section class="quality-worklist"
         id="quality-worklist">

    {{-- Worklist heading --}}

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h2 class="quality-worklist-title mb-2">

                <i class="bi bi-clipboard2-data me-2"></i>

                {{ $wt(
                    'Data Quality Review Worklist',
                    'তথ্যের গুণমান পর্যালোচনা তালিকা'
                ) }}

            </h2>

            <p class="small text-secondary mb-0">

                {{ $wt(
                    'Identify records requiring review and open the relevant patient workspace.',
                    'পর্যালোচনার প্রয়োজন এমন রেকর্ড চিহ্নিত করুন এবং সংশ্লিষ্ট রোগীর কর্মক্ষেত্র খুলুন।'
                ) }}

            </p>

        </div>

        <span class="badge text-bg-primary">

            {{ $reviewRecords->total() }}

            {{ $wt(
                'Review Items',
                'পর্যালোচনার বিষয়'
            ) }}

        </span>

    </div>


    {{-- Review category cards --}}

    <div class="row g-3 mb-4">

        @foreach ($reviewOptions as $key => $label)

            @php
                $itemCount = (int) $quality[$key];

                $itemNotAssessed =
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

            <div class="col-sm-6 col-xl-4">

                <a href="{{ route(
                    'dashboard.research.completeness',
                    ['issue' => $key]
                ) }}#quality-worklist"

                   class="quality-filter-card
                          {{ $issue === $key
                              ? 'selected'
                              : '' }}"

                   @if ($issue === $key)
                       aria-current="true"
                   @endif>

                    <div class="quality-filter-label">

                        {{ $label }}

                    </div>

                    <div class="quality-filter-value
                        {{ $itemNotAssessed
                            ? 'text-secondary'
                            : (
                                $itemCount > 0
                                    ? 'text-warning'
                                    : 'text-success'
                            ) }}">

                        {{ $itemNotAssessed
                            ? 'N/A'
                            : $itemCount }}

                    </div>

                    <small class="text-primary">

                        {{ $wt(
                            'View Records',
                            'রেকর্ড দেখুন'
                        ) }}

                        <i class="bi bi-arrow-right ms-1"></i>

                    </small>

                </a>

            </div>

        @endforeach

    </div>


    {{-- Review category filter --}}

    <form method="GET"

          action="{{ route(
              'dashboard.research.completeness'
          ) }}#quality-worklist"

          class="bg-light rounded-3 p-3 mb-4">

        <div class="row g-3 align-items-end">

            <div class="col-md-8">

                <label for="issue"
                       class="form-label">

                    {{ $wt(
                        'Review Category',
                        'পর্যালোচনার বিভাগ'
                    ) }}

                </label>

                <select name="issue"
                        id="issue"
                        class="form-select">

                    @foreach ($reviewOptions as $key => $label)

                        <option value="{{ $key }}"
                                @selected($issue === $key)>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-4">

                <button type="submit"
                        class="btn btn-primary w-100">

                    <i class="bi bi-funnel me-1"></i>

                    {{ $wt(
                        'Apply Filter',
                        'ফিল্টার প্রয়োগ করুন'
                    ) }}

                </button>

            </div>

        </div>

    </form>


    {{-- Selected review category --}}

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-3">

        <h3 class="h6 fw-bold mb-0">

            {{ $reviewOptions[$issue] }}

        </h3>

        @if ($notAssessed)

            <span class="badge text-bg-secondary">

                N/A

            </span>

        @endif

    </div>


    {{-- No completed visits notice --}}

    @if ($notAssessed)

        <div class="alert alert-info small">

            <i class="bi bi-info-circle me-1"></i>

            {{ $wt(
                'There are no completed visits available for this quality assessment.',
                'এই তথ্যের গুণমান মূল্যায়নের জন্য কোনো সম্পন্ন ভিজিট নেই।'
            ) }}

        </div>

    @endif


    {{-- Review records --}}

    <div class="table-responsive">

        <table class="table table-hover
                      quality-worklist-table
                      align-middle">

            <thead class="table-light">

                <tr>

                    <th scope="col">

                        {{ $wt(
                            'Study Code',
                            'গবেষণা কোড'
                        ) }}

                    </th>

                    <th scope="col">

                        {{ $wt(
                            'Time Point',
                            'ভিজিটের সময়কাল'
                        ) }}

                    </th>

                    <th scope="col">

                        {{ $wt(
                            'Visit ID',
                            'ভিজিট আইডি'
                        ) }}

                    </th>

                    <th scope="col">

                        {{ $wt(
                            'Original Due Date',
                            'মূল নির্ধারিত তারিখ'
                        ) }}

                    </th>

                    <th scope="col">

                        {{ $wt(
                            'Review Issue',
                            'পর্যালোচনার বিষয়'
                        ) }}

                    </th>

                    <th scope="col">

                        {{ $wt(
                            'Actions',
                            'কার্যক্রম'
                        ) }}

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse ($reviewRecords as $record)

                    <tr>

                        <th scope="row">

                            {{ $record->study_code }}

                        </th>

                        <td>

                            {{ $reviewTimePoints[
                                $record->time_point
                            ] ?? $record->time_point }}

                        </td>

                        <td>

                            {{ $record->visit_id ?? '—' }}

                        </td>

                        <td>

                            {{ $record->due_date
                                ? \Carbon\CarbonImmutable::parse(
                                    $record->due_date,
                                    'Asia/Dhaka'
                                )->format('d M Y')
                                : '—' }}

                        </td>

                        <td>

                            <span class="badge text-bg-warning">

                                {{ $reviewOptions[$issue] }}

                            </span>

                            @if ($record->record_count !== null)

                                <div class="small text-secondary mt-1">

                                    {{ $record->record_count }}

                                    {{ $wt(
                                        'visit records',
                                        'ভিজিট রেকর্ড'
                                    ) }}

                                </div>

                            @endif

                        </td>

                        <td>

                            <div class="d-flex flex-wrap gap-2">

                                {{-- Open patient profile --}}

                                <a href="{{ route(
                                    'patients.show',
                                    $record->patient_id
                                ) }}"

                                   class="btn btn-sm btn-outline-primary">

                                    <i class="bi bi-person me-1"></i>

                                    {{ $wt(
                                        'Patient',
                                        'রোগী'
                                    ) }}

                                </a>


                                {{-- Missing baseline --}}

                                @if ($issue === 'missing_baseline')

                                    <a href="{{ route(
                                        'patients.show',
                                        $record->patient_id
                                    ) }}#schedule-visit"

                                       class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-calendar-plus me-1"></i>

                                        {{ $wt(
                                            'Review Schedule',
                                            'সময়সূচি পর্যালোচনা'
                                        ) }}

                                    </a>

                                @endif


                                {{-- Missing assessment / vitals --}}

                                @if (
                                    $record->visit_id
                                    && in_array(
                                        $issue,
                                        [
                                            'missing_assessment',
                                            'missing_vitals',
                                            'missing_safety',
                                        ],
                                        true
                                    )
                                )

                                    <a href="{{ route(
                                        'patients.visits.vitals.edit',
                                        [
                                            $record->patient_id,
                                            $record->visit_id,
                                        ]
                                    ) }}"

                                       class="btn btn-sm btn-outline-success">

                                        <i class="bi bi-clipboard2-pulse me-1"></i>

                                        {{ $wt(
                                            'Review Assessment',
                                            'মূল্যায়ন পর্যালোচনা'
                                        ) }}

                                    </a>

                                @endif


                                {{-- Missing original due date --}}

                                @if (
                                    $issue === 'missing_due_dates'
                                    && $record->visit_id
                                )

                                    <a href="{{ route(
                                        'patients.visits.reschedule.edit',
                                        [
                                            $record->patient_id,
                                            $record->visit_id,
                                        ]
                                    ) }}"

                                       class="btn btn-sm btn-outline-warning">

                                        <i class="bi bi-calendar-event me-1"></i>

                                        {{ $wt(
                                            'Review Appointment',
                                            'অ্যাপয়েন্টমেন্ট পর্যালোচনা'
                                        ) }}

                                    </a>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6">

                            <div class="quality-worklist-empty">

                                @if ($notAssessed)

                                    <i class="bi bi-dash-circle
                                              fs-2 d-block mb-3"></i>

                                    {{ $wt(
                                        'No completed records available for assessment.',
                                        'মূল্যায়নের জন্য কোনো সম্পন্ন রেকর্ড নেই।'
                                    ) }}

                                @else

                                    <i class="bi bi-check2-circle
                                              text-success
                                              fs-2 d-block mb-3"></i>

                                    {{ $wt(
                                        'No records found for this review category.',
                                        'এই পর্যালোচনা বিভাগে কোনো রেকর্ড পাওয়া যায়নি।'
                                    ) }}

                                @endif

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}

    @if ($reviewRecords->hasPages())

        <div class="mt-3">

            {{ $reviewRecords
                ->fragment('quality-worklist')
                ->links('pagination::bootstrap-5') }}

        </div>

    @endif


    {{-- Research data protection notice --}}

    <div class="alert alert-info small mt-4 mb-0">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $wt(
            'This worklist identifies records for manual review. It does not automatically change, delete or complete clinical records.',
            'এই তালিকা ম্যানুয়াল পর্যালোচনার জন্য রেকর্ড চিহ্নিত করে। এটি স্বয়ংক্রিয়ভাবে ক্লিনিক্যাল রেকর্ড পরিবর্তন, মুছে ফেলা বা সম্পন্ন করে না।'
        ) }}

    </div>

    @if ($issue === 'missing_due_dates')

        <div class="alert alert-warning small mt-3 mb-0">

            {{ $wt(
                'Rescheduling changes the operational appointment date only. Missing original research due dates require separate authorized correction.',
                'অ্যাপয়েন্টমেন্ট পরিবর্তন শুধু বর্তমান অ্যাপয়েন্টমেন্টের তারিখ পরিবর্তন করে। গবেষণার মূল নির্ধারিত তারিখ সংশোধনের জন্য আলাদা অনুমোদন প্রয়োজন।'
            ) }}

        </div>

    @endif

</section>
@endcan