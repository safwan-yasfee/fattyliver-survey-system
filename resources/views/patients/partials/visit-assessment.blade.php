@php
    $assessmentBn = app()->getLocale() === 'bn';
    $canEditAssessment = $studyVisit->visited_at === null &&
        (auth()->user()?->can('record-visit-data') ?? false);

    $glycemicStatus = old(
        'assessment.has_ifg_or_diabetes',
        $studyVisit->has_ifg_or_diabetes
    );

    if (is_bool($glycemicStatus)) {
        $glycemicStatus = $glycemicStatus ? '1' : '0';
    }

    $glycemicStatus = is_scalar($glycemicStatus)
        ? (string) $glycemicStatus
        : '';

    $assessmentRoles = [
        'Admin' => __('ui.admin'),
        'Doctor' => __('ui.doctor'),
        'Assistant' => __('ui.assistant'),
    ];
@endphp

<section class="card mb-4">
    <div class="card-body p-4">
        <h2 class="h5 mb-3">
            {{ $assessmentBn
    ? 'ভিজিট মূল্যায়নের বিস্তারিত'
    : 'Visit Assessment Details' }}
        </h2>

        @if ($errors->getBag('assessment')->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->getBag('assessment')->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.visits.assessment.update', [$patient, $studyVisit]) }}">
            @csrf
            @method('PUT')
            @if (!$canEditAssessment)

                    <div class="alert alert-info mb-3">
                        <i class="bi bi-lock me-1"></i>

                        {{ $assessmentBn
                ? 'এই মূল্যায়নের তথ্য শুধুমাত্র দেখা যাবে।'
                : 'This visit assessment is read-only.' }}
                    </div>

            @endif

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="visit_assessment_date" class="form-label">
                        {{ $assessmentBn
    ? 'মূল্যায়ন / সাক্ষাৎকারের তারিখ'
    : 'Assessment / Interview Date' }}
                    </label>

                    <input id="visit_assessment_date" @disabled(!$canEditAssessment) name="assessment[assessment_date]"
                        type="date" class="form-control" max="{{ today()->toDateString() }}" value="{{ old(
    'assessment.assessment_date',
    $studyVisit->assessment_date?->format('Y-m-d')
) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="visit_investigator_id" class="form-label">
                        {{ $assessmentBn ? 'গবেষক' : 'Investigator' }}
                    </label>

                    <select id="visit_investigator_id" @disabled(!$canEditAssessment) name="assessment[investigator_id]"
                        class="form-select" required>

                        <option value="">
                            {{ $assessmentBn
    ? 'গবেষক নির্বাচন করুন'
    : 'Select investigator' }}
                        </option>

                        @foreach ($investigators as $investigator)
                            <option value="{{ $investigator->id }}" @selected(
                                (string) old(
                                    'assessment.investigator_id',
                                    $studyVisit->investigator_id
                                ) === (string) $investigator->id
                            )>

                                {{ $investigator->name }}

                                @if ($investigator->role)
                                                    — {{ $assessmentRoles[$investigator->role->name]
                                    ?? $investigator->role->name }}
                                @endif

                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="has_ifg_or_diabetes" class="form-label">
                        {{ $assessmentBn
    ? 'খালি পেটে রক্তে গ্লুকোজের অস্বাভাবিকতা বা ডায়াবেটিস'
    : 'Impaired Fasting Glucose or Diabetes' }}
                    </label>

                    <select id="has_ifg_or_diabetes" @disabled(!$canEditAssessment)
                        name="assessment[has_ifg_or_diabetes]" class="form-select"
                        aria-describedby="glycemic-status-help">

                        <option value="" @selected($glycemicStatus === '')>
                            {{ $assessmentBn
    ? 'মূল্যায়ন করা হয়নি / অজানা'
    : 'Not assessed / Unknown' }}
                        </option>

                        <option value="1" @selected($glycemicStatus === '1')>
                            {{ $assessmentBn ? 'হ্যাঁ' : 'Yes' }}
                        </option>

                        <option value="0" @selected($glycemicStatus === '0')>
                            {{ $assessmentBn ? 'না' : 'No' }}
                        </option>
                    </select>

                    <div id="glycemic-status-help" class="form-text">
                        {{ $assessmentBn
    ? 'এই ভিজিটের জন্য চিকিৎসকের মূল্যায়ন নথিভুক্ত করুন।'
    : 'Record the clinician’s assessment for this visit.' }}
                    </div>
                </div>

            </div>

            @if ($investigators->isEmpty())
                    <p class="text-danger small mt-3">
                        {{ $assessmentBn
                ? 'কোনো যোগ্য গবেষক পাওয়া যাচ্ছে না। অনুমোদিত কর্মীর অ্যাকাউন্ট সক্রিয় করতে অ্যাডমিনকে বলুন।'
                : 'No eligible investigator is available. Ask the Admin to activate an authorized staff account.' }}
                    </p>
            @endif
            @if ($canEditAssessment)

    <button type="submit"
        class="btn btn-primary mt-4"
        @disabled($investigators->isEmpty())>
    </button>
    @endif

            <button type="submit" class="btn btn-primary mt-4" @disabled($investigators->isEmpty())>

                <i class="bi bi-check-circle me-1"></i>

                {{ $assessmentBn
    ? 'মূল্যায়নের বিস্তারিত সংরক্ষণ করুন'
    : 'Save Assessment Details' }}

            </button>
        </form>
    </div>
</section>