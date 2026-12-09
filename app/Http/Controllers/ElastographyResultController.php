<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ElastographyResultController extends Controller
{
    public function edit(Patient $patient, int $visit): View
    {
        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->with('elastographyResult')
            ->findOrFail($visit);

        $comparisonVisits = $patient->visits()
            ->whereIn('time_point', ['baseline', 'month_12'])
            ->with('elastographyResult')
            ->get()
            ->keyBy('time_point');

        $baseline = $comparisonVisits->get('baseline')
            ?->elastographyResult;

        $month12 = $comparisonVisits->get('month_12')
            ?->elastographyResult;

        $comparison = [];

        foreach ([
            'lsm_kpa' => 'Liver Stiffness (kPa)',
            'lisa_db_m' => 'LiSA (dB/m)',
            'cap_db_m' => 'CAP (dB/m)',
            'fibrosis_stage' => 'Fibrosis Stage',
            'steatosis_grade' => 'Steatosis Grade',
        ] as $field => $label) {
            $before = $baseline?->{$field};
            $after = $month12?->{$field};

            $comparison[] = [
                'label' => $label,
                'baseline' => $before,
                'month12' => $after,
                'change' => $this->describeChange(
                    $field,
                    $before,
                    $after
                ),
            ];
        }

        return view('patients.elastography', [
            'patient' => $patient,
            'studyVisit' => $studyVisit,
            'result' => $studyVisit->elastographyResult,
            'baseline' => $baseline,
            'month12' => $month12,
            'comparison' => $comparison,
        ]);
    }

    public function update(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-imaging-results');

        $studyVisit = $patient->visits()
            ->with('elastographyResult')
            ->findOrFail($visit);

        $existing = $studyVisit->elastographyResult;

        $fibrosisOptions = ['F0', 'F1', 'F2', 'F3', 'F4'];
        $steatosisOptions = ['S0', 'S1', 'S2', 'S3'];

        // Allow unchanged historical text to be retained.
        // New selections use the standardized options.
        if ($existing?->fibrosis_stage !== null) {
            $fibrosisOptions[] = $existing->fibrosis_stage;
        }

        if ($existing?->steatosis_grade !== null) {
            $steatosisOptions[] = $existing->steatosis_grade;
        }

        $rules = [
            'assessment_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'fibrosis_stage' => [
                'nullable',
                'string',
                'max:30',
                Rule::in($fibrosisOptions),
            ],
            'steatosis_grade' => [
                'nullable',
                'string',
                'max:30',
                Rule::in($steatosisOptions),
            ],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];

        foreach (['lsm_kpa', 'cap_db_m', 'lisa_db_m'] as $field) {
            $rules[$field] = [
                'nullable',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999999.99',
            ];
        }

        $data = $request->validate($rules);

        $studyVisit->elastographyResult()->updateOrCreate([], $data);

        return redirect()
            ->route('patients.visits.elastography.edit', [
                $patient,
                $studyVisit,
            ])
            ->with('success', __('clinical_messages.elastography_saved'));
    }

    private function describeChange(
        string $field,
        mixed $baseline,
        mixed $month12
    ): string {
        if (
            $baseline === null || $baseline === '' ||
            $month12 === null || $month12 === ''
        ) {
            return 'Not available';
        }

        if (
            in_array($field, ['fibrosis_stage', 'steatosis_grade'], true)
        ) {
            $pattern = $field === 'fibrosis_stage'
                ? '/\AF([0-4])\z/'
                : '/\AS([0-3])\z/';

            if (
                ! preg_match($pattern, (string) $baseline, $before) ||
                ! preg_match($pattern, (string) $month12, $after)
            ) {
                return 'Review recorded values';
            }

            return match (true) {
                (int) $after[1] < (int) $before[1] => 'Lower',
                (int) $after[1] > (int) $before[1] => 'Higher',
                default => 'Same',
            };
        }

        if (
            ! is_numeric($baseline) ||
            ! is_numeric($month12) ||
            (float) $baseline <= 0 ||
            (float) $month12 <= 0
        ) {
            return 'Review recorded values';
        }

        $difference = round(
            (float) $month12 - (float) $baseline,
            2
        );

        return ($difference > 0 ? '+' : '')
            . number_format($difference, 2);
    }
}
