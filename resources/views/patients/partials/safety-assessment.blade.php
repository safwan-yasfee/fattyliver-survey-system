@php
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
        <h2 class="h5 mb-2">Visit Safety Assessment</h2>

        <p class="text-secondary">
            Record each finding for this visit.
            Leave unassessed findings as Not assessed.
            Record individual event details separately below.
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

        <form method="POST"
              action="{{ route('patients.visits.safety.update', [$patient, $studyVisit]) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="safety_assessment_date" class="form-label">
                    Assessment Date
                </label>

                <input id="safety_assessment_date"
                       name="safety[assessment_date]"
                       type="date"
                       class="form-control"
                       max="{{ today()->toDateString() }}"
                       value="{{ old(
                           'safety.assessment_date',
                           $safetyAssessment?->assessment_date?->format('Y-m-d')
                       ) }}"
                       required>
            </div>

            @foreach ($safetySections as $heading => $fields)
                <fieldset class="mb-4">
                    <legend class="h6 border-bottom pb-2">
                        {{ $heading }}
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
                                <label for="safety_{{ $field }}"
                                       class="form-label">
                                    {{ $label }}
                                </label>

                                <select id="safety_{{ $field }}"
                                        name="safety[{{ $field }}]"
                                        class="form-select">
                                    <option value=""
                                            @selected($value === '')>
                                        Not assessed / Unknown
                                    </option>

                                    <option value="0"
                                            @selected($value === '0')>
                                        {{ $heading === 'Symptoms'
                                            ? 'Absent'
                                            : 'No' }}
                                    </option>

                                    <option value="1"
                                            @selected($value === '1')>
                                        {{ $heading === 'Symptoms'
                                            ? 'Present'
                                            : 'Yes' }}
                                    </option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="mb-4">
                <label for="safety_other_effect_details"
                       class="form-label">
                    Other Adverse-effect Details
                </label>

                <textarea id="safety_other_effect_details"
                          name="safety[other_effect_details]"
                          rows="3"
                          maxlength="10000"
                          class="form-control"
                          aria-describedby="safety-other-help">{{ old('safety.other_effect_details', $safetyAssessment?->other_effect_details) }}</textarea>

                <div id="safety-other-help" class="form-text">
                    Required when Other Adverse Effects is Present.
                    Selecting Absent clears these details when saved.
                </div>
            </div>

            <div class="mb-4">
                <label for="safety_notes" class="form-label">
                    Safety Assessment Notes
                </label>

                <textarea id="safety_notes"
                          name="safety[notes]"
                          rows="3"
                          maxlength="10000"
                          class="form-control">{{ old('safety.notes', $safetyAssessment?->notes) }}</textarea>
            </div>

            @if ($safetyAssessment)
                <p class="small text-secondary">
                    Recorded by:
                    {{ $safetyAssessment->recordedBy?->name ?? 'Unavailable' }}
                    <br>
                    Last updated:
                    {{ $safetyAssessment->updated_at?->format('d M Y H:i') }}
                    by
                    {{ $safetyAssessment->updatedBy?->name ?? 'Unavailable' }}
                </p>
            @endif

            <button type="submit" class="btn btn-primary">
                Save Safety Assessment
            </button>
        </form>
    </div>
</section>