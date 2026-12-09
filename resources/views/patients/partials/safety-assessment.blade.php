@php
    $safetyBn = app()->getLocale() === 'bn';
    $canEditSafety = $studyVisit->visited_at === null &&
        (auth()->user()?->can('manage-safety-assessments') ?? false);

    $safetyLabels = [
        'Symptoms' => 'উপসর্গসমূহ',
        'Fatigue' => 'ক্লান্তি',
        'Headache' => 'মাথাব্যথা',
        'Nausea' => 'বমি বমি ভাব',
        'Diarrhoea' => 'ডায়রিয়া',
        'Abdominal Pain' => 'পেটে ব্যথা',
        'Other Adverse Effects' => 'অন্যান্য পার্শ্বপ্রতিক্রিয়া',
        'Safety Monitoring' => 'নিরাপত্তা পর্যবেক্ষণ',
        'Any Severe Adverse Effect' => 'কোনো তীব্র পার্শ্বপ্রতিক্রিয়া',
        'Hospitalization Due to Adverse Effect' => 'পার্শ্বপ্রতিক্রিয়ার কারণে হাসপাতালে ভর্তি',
        'Dose Reduction Required' => 'ওষুধের ডোজ কমানো প্রয়োজন',
        'Temporary Drug Interruption' => 'সাময়িকভাবে ওষুধ সেবন বন্ধ',
        'Permanent Drug Discontinuation' => 'স্থায়ীভাবে ওষুধ সেবন বন্ধ',
        'Visit Safety Assessment' => 'ভিজিটের নিরাপত্তা মূল্যায়ন',
        'Assessment Date' => 'মূল্যায়নের তারিখ',
        'Not assessed / Unknown' => 'মূল্যায়ন করা হয়নি / অজানা',
        'Absent' => 'অনুপস্থিত',
        'Present' => 'উপস্থিত',
        'Yes' => 'হ্যাঁ',
        'No' => 'না',
        'Other Adverse-effect Details' => 'অন্যান্য পার্শ্বপ্রতিক্রিয়ার বিস্তারিত',
        'Safety Assessment Notes' => 'নিরাপত্তা মূল্যায়নের নোট',
        'Recorded by:' => 'নথিভুক্ত করেছেন:',
        'Last updated:' => 'সর্বশেষ হালনাগাদ:',
        'Unavailable' => 'অনুপলব্ধ',
        'by' => 'হালনাগাদ করেছেন',
        'Save Safety Assessment' => 'নিরাপত্তা মূল্যায়ন সংরক্ষণ করুন',
        'Record each finding for this visit. Leave unassessed findings as Not assessed. Record individual event details separately below.' =>
            'এই ভিজিটের প্রতিটি পর্যবেক্ষণ নথিভুক্ত করুন। মূল্যায়ন না করা তথ্যের জন্য মূল্যায়ন করা হয়নি নির্বাচন করুন। প্রতিটি ঘটনার বিস্তারিত নিচে আলাদাভাবে নথিভুক্ত করুন।',
        'Required when Other Adverse Effects is Present. Selecting Absent clears these details when saved.' =>
            'অন্যান্য পার্শ্বপ্রতিক্রিয়া উপস্থিত থাকলে এই তথ্য আবশ্যক। অনুপস্থিত নির্বাচন করলে সংরক্ষণের সময় সংশ্লিষ্ট বিস্তারিত তথ্য মুছে যাবে।',
    ];

    $trSafety = static fn(string $label): string =>
        $safetyBn ? ($safetyLabels[$label] ?? $label) : $label;

    $safetySections = [
        'Symptoms' => [
            'fatigue' => 'Fatigue',
            'headache' => 'Headache',
            'nausea' => 'Nausea',
            'diarrhea' => 'Diarrhoea',
            'abdominal_pain' => 'Abdominal Pain',
            'other_adverse_effects' => 'Other Adverse Effects',
        ],
        'Safety Monitoring' => [
            'any_severe_adverse_effect' => 'Any Severe Adverse Effect',
            'hospitalization_due_to_adverse_effect' =>
                'Hospitalization Due to Adverse Effect',
            'dose_reduction_required' => 'Dose Reduction Required',
            'temporary_drug_interruption' => 'Temporary Drug Interruption',
            'permanent_drug_discontinuation' =>
                'Permanent Drug Discontinuation',
        ],
    ];

    $safetyErrors = $errors->getBag('safety');
@endphp

<section class="card mb-4">
    <div class="card-body p-4">

        <h2 class="h5 mb-2">
            {{ $trSafety('Visit Safety Assessment') }}
        </h2>

        <p class="text-secondary">
            {{ $trSafety('Record each finding for this visit. Leave unassessed findings as Not assessed. Record individual event details separately below.') }}
        </p>

        @if ($safetyErrors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($safetyErrors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.visits.safety.update', [$patient, $studyVisit]) }}">

            @csrf
            @method('PUT')
            @if (!$canEditSafety)

                    <div class="alert alert-info mb-3">

                        <i class="bi bi-lock me-1"></i>

                        {{ $safetyBn
                ? 'এই নিরাপত্তা মূল্যায়নের তথ্য শুধুমাত্র দেখা যাবে।'
                : 'This safety assessment is read-only.' }}

                    </div>

            @endif

            <div class="mb-4">

                <label for="safety_assessment_date" class="form-label">
                    {{ $trSafety('Assessment Date') }}
                </label>

                <input id="safety_assessment_date" @disabled(!$canEditSafety) name="safety[assessment_date]" type="date"
                    class="form-control" max="{{ today()->toDateString() }}" value="{{ old(
    'safety.assessment_date',
    $safetyAssessment?->assessment_date?->format('Y-m-d')
) }}" required>

            </div>

            @foreach ($safetySections as $heading => $fields)

                <fieldset class="mb-4" @disabled(!$canEditSafety)>

                    <legend class="h6 border-bottom pb-2">
                        {{ $trSafety($heading) }}
                    </legend>

                    <div class="row g-3">

                        @foreach ($fields as $field => $label)

                                        @php
                                            $value = old(
                                                'safety.' . $field,
                                                $safetyAssessment?->{$field}
                                            );

                                            if (is_bool($value)) {
                                                $value = $value ? '1' : '0';
                                            }

                                            $value = is_scalar($value)
                                                ? (string) $value
                                                : '';
                                        @endphp

                                        <div class="col-md-6">

                                            <label for="safety_{{ $field }}" class="form-label">

                                                {{ $trSafety($label) }}

                                            </label>

                                            <select id="safety_{{ $field }}" name="safety[{{ $field }}]" class="form-select">

                                                <option value="" @selected($value === '')>

                                                    {{ $trSafety('Not assessed / Unknown') }}

                                                </option>

                                                <option value="0" @selected($value === '0')>

                                                    {{ $trSafety(
                                $heading === 'Symptoms'
                                ? 'Absent'
                                : 'No'
                            ) }}

                                                </option>

                                                <option value="1" @selected($value === '1')>

                                                    {{ $trSafety(
                                $heading === 'Symptoms'
                                ? 'Present'
                                : 'Yes'
                            ) }}

                                                </option>

                                            </select>

                                        </div>

                        @endforeach

                    </div>

                </fieldset>

            @endforeach

            <div class="mb-4">

                <label for="safety_other_effect_details" class="form-label">

                    {{ $trSafety('Other Adverse-effect Details') }}

                </label>

                <textarea id="safety_other_effect_details" @disabled(!$canEditSafety)
                    name="safety[other_effect_details]" rows="3" maxlength="10000" class="form-control"
                    aria-describedby="safety-other-help">{{ old(
    'safety.other_effect_details',
    $safetyAssessment?->other_effect_details
) }}</textarea>

                <div id="safety-other-help" class="form-text">

                    {{ $trSafety('Required when Other Adverse Effects is Present. Selecting Absent clears these details when saved.') }}

                </div>

            </div>

            <div class="mb-4">

                <label for="safety_notes" class="form-label">

                    {{ $trSafety('Safety Assessment Notes') }}

                </label>

                <textarea id="safety_notes" @disabled(!$canEditSafety) name="safety[notes]" rows="3" maxlength="10000"
                    class="form-control">{{ old(
    'safety.notes',
    $safetyAssessment?->notes
) }}</textarea>

            </div>

            @if ($safetyAssessment)

                    <p class="small text-secondary">

                        {{ $trSafety('Recorded by:') }}

                        {{ $safetyAssessment->recordedBy?->name
                ?? $trSafety('Unavailable') }}

                        <br>

                        {{ $trSafety('Last updated:') }}

                        {{ $safetyAssessment->updated_at
                    ?->copy()
                ->locale(app()->getLocale())
                ->translatedFormat('d M Y H:i') }}

                        {{ $trSafety('by') }}

                        {{ $safetyAssessment->updatedBy?->name
                ?? $trSafety('Unavailable') }}

                    </p>

            @endif

            @if ($canEditSafety)

                <button type="submit" class="btn btn-primary">

                    {{ $trSafety('Save Safety Assessment') }}

                </button>

            @endif

        </form>

    </div>
</section>