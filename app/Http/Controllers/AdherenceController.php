<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdherenceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Medication Adherence
    |--------------------------------------------------------------------------
    */

    public function edit(
        Patient $patient,
        int $visit,
        int $treatment
    ): View {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $medication = $studyVisit->treatments()
            ->with('adherence')
            ->findOrFail($treatment);

        $assessment = $medication->adherence;

        // Support older records without count_basis.

        $countBasis = $assessment?->count_basis
            ?? (
                $assessment?->tablets_expected !== null
                    ? 'expected_taken'
                    : 'prescribed_returned'
            );

        $first = $countBasis === 'expected_taken'
            ? $assessment?->tablets_expected
            : $assessment?->tablets_prescribed;

        $second = $countBasis === 'expected_taken'
            ? $assessment?->tablets_taken
            : $assessment?->tablets_returned;

        $savedResult = $this->calculate(
            $first,
            $second,
            $countBasis
        );

        return view('patients.adherence', compact(
            'patient',
            'studyVisit',
            'medication',
            'assessment',
            'countBasis',
            'savedResult'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Medication Adherence
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Patient $patient,
        int $visit,
        int $treatment
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Clinical Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');
        Gate::authorize('record-adherence');

        /*
        |--------------------------------------------------------------------------
        | Verify Patient, Visit and Treatment Relationship
        |--------------------------------------------------------------------------
        */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $medication = $studyVisit->treatments()
            ->findOrFail($treatment);

        /*
        |--------------------------------------------------------------------------
        | Validate Adherence Data
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'assessment_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'count_basis' => [
                'required',
                Rule::in([
                    'prescribed_returned',
                    'expected_taken',
                ]),
            ],

            'tablets_prescribed' => [
                'exclude_unless:count_basis,prescribed_returned',
                'nullable',
                'required_with:tablets_returned',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'tablets_returned' => [
                'exclude_unless:count_basis,prescribed_returned',
                'nullable',
                'required_with:tablets_prescribed',
                'integer',
                'min:0',
                'max:4294967295',
                'lte:tablets_prescribed',
            ],

            'tablets_expected' => [
                'exclude_unless:count_basis,expected_taken',
                'nullable',
                'required_with:tablets_taken',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'tablets_taken' => [
                'exclude_unless:count_basis,expected_taken',
                'nullable',
                'required_with:tablets_expected',
                'integer',
                'min:0',
                'max:4294967295',
                'lte:tablets_expected',
            ],

            'missed_doses' => [
                'nullable',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'assessment_method' => [
                'nullable',
                Rule::in([
                    'pill_count',
                    'self_report',
                    'medication_diary',
                ]),
            ],

            'missed_dose_reason' => [
                'exclude_if:missed_doses,0',
                'nullable',
                Rule::in([
                    'forgotten',
                    'adverse_effects',
                    'other',
                ]),
            ],

            'missed_dose_reason_details' => [
                'exclude_if:missed_doses,0',
                'nullable',
                'required_if:missed_dose_reason,other',
                'string',
                'max:10000',
            ],

            'statin_therapy' => [
                'nullable',
                'boolean',
            ],

            'concomitant_medications' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:10000',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Determine Calculation Method
        |--------------------------------------------------------------------------
        */

        $basis = $data['count_basis'];

        unset($data['count_basis']);

        $firstField = $basis === 'expected_taken'
            ? 'tablets_expected'
            : 'tablets_prescribed';

        $secondField = $basis === 'expected_taken'
            ? 'tablets_taken'
            : 'tablets_returned';

        // Blank counts clear the selected calculation.

        $data[$firstField] =
            $data[$firstField] ?? null;

        $data[$secondField] =
            $data[$secondField] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Calculate Adherence Percentage
        |--------------------------------------------------------------------------
        */

        $result = $this->calculate(
            $data[$firstField],
            $data[$secondField],
            $basis
        );

        /*
        |--------------------------------------------------------------------------
        | Clear Unnecessary Missed Dose Information
        |--------------------------------------------------------------------------
        */

        if (
            isset($data['missed_doses']) &&
            (int) $data['missed_doses'] === 0
        ) {

            $data['missed_dose_reason'] = null;

            $data['missed_dose_reason_details'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Save Medication Adherence
        |--------------------------------------------------------------------------
        */

        $assessment = $medication->adherence()
            ->firstOrNew([]);

        $assessment->fill($data);

        $assessment->count_basis = $basis;

        $assessment->adherence_percentage =
            $result['percentage'];

        $assessment->save();

        /*
        |--------------------------------------------------------------------------
        | Return Success Response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'patients.visits.treatments.adherence.edit',
                [
                    $patient,
                    $studyVisit,
                    $medication,
                ]
            )
            ->with(
                'success',
                __('clinical_messages.adherence_saved')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Adherence Calculation
    |--------------------------------------------------------------------------
    */

    private function calculate(
        mixed $first,
        mixed $second,
        string $basis
    ): array {

        if (
            !is_numeric($first) ||
            !is_numeric($second) ||
            (float) $first <= 0 ||
            (float) $second < 0 ||
            (float) $second > (float) $first
        ) {

            return [
                'percentage' => null,
                'category' => null,
            ];
        }

        /*
         * Determine the number of tablets consumed.
         */

        $consumed = $basis === 'prescribed_returned'
            ? (float) $first - (float) $second
            : (float) $second;

        /*
         * Calculate medication adherence.
         */

        $percentage =
            ($consumed / (float) $first) * 100;

        /*
         * Classify before rounding.
         */

        $category = match (true) {

            $percentage >= 90 => '≥90%',

            $percentage >= 75 => '75% to <90%',

            default => '<75%',

        };

        return [

            'percentage' => round($percentage, 2),

            'category' => $category,

        ];
    }
}