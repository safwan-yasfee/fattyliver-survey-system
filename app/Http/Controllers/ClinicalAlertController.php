<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClinicalAlertController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Clinical Alerts
    |--------------------------------------------------------------------------
    */

    public function index(
        Patient $patient,
        int $visit
    ): View {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $alerts = $studyVisit->clinicalAlerts()
            ->with([
                'recordedBy',
                'resolvedBy',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('patients.clinical-alerts', compact(
            'patient',
            'studyVisit',
            'alerts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Create Clinical Alert
    |--------------------------------------------------------------------------
    */

    public function store(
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
        Gate::authorize('manage-clinical-alerts');

        /*
        |--------------------------------------------------------------------------
        | Verify Patient and Visit Relationship
        |--------------------------------------------------------------------------
        */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        /*
        |--------------------------------------------------------------------------
        | Validate Clinical Alert
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'alert_type' => [
                'required',
                'string',
                'max:100',
            ],

            'message' => [
                'required',
                'string',
                'max:10000',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Create Alert
        |--------------------------------------------------------------------------
        */

        $alert = $studyVisit->clinicalAlerts()
            ->make($data);

        $alert->status = 'open';

        $alert->recorded_by = $request->user()->id;

        $alert->save();

        return redirect()
            ->route('patients.visits.alerts.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.alert_created')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Resolve Clinical Alert
    |--------------------------------------------------------------------------
    */

    public function resolve(
        Request $request,
        Patient $patient,
        int $visit,
        int $alert
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Clinical Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-clinical-alerts');

        /*
        |--------------------------------------------------------------------------
        | Verify Patient, Visit and Alert Relationship
        |--------------------------------------------------------------------------
        */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $record = $studyVisit->clinicalAlerts()
            ->findOrFail($alert);

        /*
        |--------------------------------------------------------------------------
        | Ensure Alert Is Still Open
        |--------------------------------------------------------------------------
        */

        if ($record->status !== 'open') {

            return back()->withErrors([

                'alert' => __(
                    'clinical_messages.open_alert_required'
                ),

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Resolution Notes
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'resolution_notes' => [
                'required',
                'string',
                'max:10000',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Resolve Alert Safely
        |--------------------------------------------------------------------------
        */

        $updated = $studyVisit->clinicalAlerts()
            ->whereKey($record->getKey())
            ->where('status', 'open')
            ->update([

                'status' => 'resolved',

                'resolved_at' => now(),

                'resolved_by' => $request->user()->id,

                'resolution_notes' =>
                    $data['resolution_notes'],

            ]);

        /*
        |--------------------------------------------------------------------------
        | Return Response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('patients.visits.alerts.index', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                $updated
                    ? __('clinical_messages.alert_resolved')
                    : __('clinical_messages.alert_already_changed')
            );
    }
}