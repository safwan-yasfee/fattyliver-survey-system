<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class VisitSafetyAssessmentController extends Controller
{
    public function update(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {
        Gate::authorize('view-patient-records');

        // Only accept a visit belonging to this patient.
        $studyVisit = $patient->visits()->findOrFail($visit);

        $rules = [
            'safety' => ['required', 'array'],
            'safety.assessment_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'safety.other_effect_details' => [
                'exclude_if:safety.other_adverse_effects,0',
                'nullable',
                'required_if:safety.other_adverse_effects,1',
                'string',
                'max:10000',
            ],
            'safety.notes' => ['nullable', 'string', 'max:10000'],
        ];

        $booleanFields = [
            'fatigue',
            'headache',
            'nausea',
            'diarrhea',
            'abdominal_pain',
            'other_adverse_effects',
            'any_severe_adverse_effect',
            'hospitalization_due_to_adverse_effect',
            'dose_reduction_required',
            'temporary_drug_interruption',
            'permanent_drug_discontinuation',
        ];

        foreach ($booleanFields as $field) {
            $rules['safety.' . $field] = [
                'present',
                'nullable',
                'boolean',
            ];
        }

        $validated = $request->validateWithBag('safety', $rules);
        $data = $validated['safety'];

        if (
            in_array(
                $data['other_adverse_effects'],
                [false, 0, '0'],
                true
            )
        ) {
            $data['other_effect_details'] = null;
        }

        DB::transaction(function () use (
            $patient,
            $studyVisit,
            $request,
            $data
        ): void {
            // Serialize saves for this visit.
            $lockedVisit = $patient->visits()
                ->whereKey($studyVisit->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $assessment = $lockedVisit->safetyAssessment()
                ->firstOrNew([]);

            $assessment->fill($data);

            if (! $assessment->exists) {
                $assessment->recorded_by = $request->user()->id;
            }

            $assessment->updated_by = $request->user()->id;
            $assessment->save();
        });

        return redirect()
            ->route('patients.visits.adverse-events.index', [
                $patient,
                $studyVisit,
            ])
            ->with('success', 'Safety assessment saved successfully.');
    }
}