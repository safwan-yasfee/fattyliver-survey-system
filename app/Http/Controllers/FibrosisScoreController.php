<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FibrosisScoreController extends Controller
{
    public function edit(
        Patient $patient,
        int $visit
    ): View {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->with([
                'recordedFibrosisScore.recordedBy',
                'recordedFibrosisScore.updatedBy',
            ])
            ->findOrFail($visit);

        abort_unless(
            in_array(
                $studyVisit->time_point,
                ['baseline', 'month_12'],
                true
            ),
            404
        );

        return view('patients.fast-score', [
            'patient' => $patient,
            'studyVisit' => $studyVisit,
            'scoreRecord' => $studyVisit->recordedFibrosisScore,
        ]);
    }

    public function update(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Clinical Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-fibrosis-scores');

        /*
        |--------------------------------------------------------------------------
        | Validate Patient and Visit Relationship
        |--------------------------------------------------------------------------
        */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        abort_unless(
            in_array(
                $studyVisit->time_point,
                ['baseline', 'month_12'],
                true
            ),
            404
        );

        /*
        |--------------------------------------------------------------------------
        | Validate FAST Score Data
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'fast_score' => [
                'required',
                'numeric',
                'decimal:0,5',
                'between:0,1',
            ],

            'fast_assessment_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'fast_source' => [
                'required',
                'string',
                'max:255',
            ],

            'fast_notes' => [
                'nullable',
                'string',
                'max:10000',
            ],

        ], [], [

            'fast_score' =>
                __('clinical_messages.fast_score'),

            'fast_assessment_date' =>
                __('clinical_messages.fast_assessment_date'),

            'fast_source' =>
                __('clinical_messages.fast_source'),

            'fast_notes' =>
                __('clinical_messages.fast_notes'),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Save FAST Score
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $patient,
            $studyVisit,
            $request,
            $data
        ): void {

            $lockedVisit = $patient->visits()
                ->whereKey($studyVisit->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $record = $lockedVisit
                ->recordedFibrosisScore()
                ->firstOrNew([]);

            $record->fill($data);

            if (!$record->exists) {

                $record->recorded_by =
                    $request->user()->id;
            }

            $record->updated_by =
                $request->user()->id;

            $record->save();

        });

        /*
        |--------------------------------------------------------------------------
        | Return Success Response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('patients.visits.fast.edit', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.fast_saved')
            );
    }
}