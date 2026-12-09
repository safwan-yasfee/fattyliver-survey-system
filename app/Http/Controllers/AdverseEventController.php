<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdverseEventController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Adverse Events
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

        $events = $studyVisit->adverseEvents()
            ->with('recordedBy')
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get();

        $event = $request->has('event')
            ? $studyVisit->adverseEvents()
                ->findOrFail($request->integer('event'))
            : null;

        $safetyAssessment = $studyVisit->safetyAssessment()
            ->with(['recordedBy', 'updatedBy'])
            ->first();

        return view('patients.adverse-events', compact(
            'patient',
            'studyVisit',
            'events',
            'event',
            'safetyAssessment'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Record New Adverse Event
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('record-adverse-events');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $event = $studyVisit->adverseEvents()
            ->make($this->validateEvent($request));

        // Record the authenticated user.

        $event->recorded_by = $request->user()->id;

        $event->save();

        return redirect()
            ->route('patients.visits.adverse-events.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.adverse_event_recorded')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Existing Adverse Event
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Patient $patient,
        int $visit,
        int $event
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('record-adverse-events');

        /*
         * Verify patient, visit and adverse event relationships.
         */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $record = $studyVisit->adverseEvents()
            ->findOrFail($event);

        $record->update(
            $this->validateEvent($request)
        );

        return redirect()
            ->route('patients.visits.adverse-events.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.adverse_event_updated')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Adverse Event Validation
    |--------------------------------------------------------------------------
    */

    private function validateEvent(
        Request $request
    ): array {

        return $request->validate([

            'event_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'description' => [
                'required',
                'string',
                'max:10000',
            ],

            'severity' => [
                'nullable',
                'string',
                'max:30',
            ],

            'is_serious' => [
                'nullable',
                'boolean',
            ],

            'treatment' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'outcome' => [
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
    }
}