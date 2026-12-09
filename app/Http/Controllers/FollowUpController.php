<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Follow-up Records
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request,
        Patient $patient,
        int $visit
    ): View {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $entries = $studyVisit->followUps()
            ->with('recordedBy')
            ->orderByDesc('follow_up_date')
            ->orderByDesc('id')
            ->get();

        $entry = $request->has('entry')
            ? $studyVisit->followUps()
                ->findOrFail($request->integer('entry'))
            : null;

        return view('patients.follow-up', compact(
            'patient',
            'studyVisit',
            'entries',
            'entry'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Create Follow-up Record
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-follow-ups');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $entry = $studyVisit->followUps()
            ->make($this->validateEntry($request));

        // Record the authenticated user.

        $entry->recorded_by = $request->user()->id;

        $entry->save();

        return redirect()
            ->route('patients.visits.follow-up.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.followup_saved')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Follow-up Record
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Patient $patient,
        int $visit,
        int $entry
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-follow-ups');

        /*
         * Verify patient, visit and follow-up relationships.
         */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $record = $studyVisit->followUps()
            ->findOrFail($entry);

        $record->update(
            $this->validateEntry($request)
        );

        return redirect()
            ->route('patients.visits.follow-up.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.followup_updated')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Follow-up Validation
    |--------------------------------------------------------------------------
    */

    private function validateEntry(
        Request $request
    ): array {

        return $request->validate([

            'follow_up_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'progress_notes' => [
                'required',
                'string',
                'max:10000',
            ],

            'assessment' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'plan' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'next_follow_up_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:follow_up_date',
            ],

        ]);
    }
}