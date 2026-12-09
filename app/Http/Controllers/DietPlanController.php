<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DietPlanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | View Diet and Exercise Counselling
    |--------------------------------------------------------------------------
    */

    public function edit(
        Patient $patient,
        int $visit
    ): View {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->with('dietPlan.recordedBy')
            ->findOrFail($visit);

        return view('patients.counselling', [

            'patient' => $patient,

            'studyVisit' => $studyVisit,

            'plan' => $studyVisit->dietPlan,

            'dietTemplates' => config(
                'diet_plans.templates',
                []
            ),

            'dietSource' => config(
                'diet_plans.source'
            ),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Create or Update Counselling Plan
    |--------------------------------------------------------------------------
    */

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
        Gate::authorize('manage-counselling');

        /*
        |--------------------------------------------------------------------------
        | Verify Patient and Visit Relationship
        |--------------------------------------------------------------------------
        */

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        /*
        |--------------------------------------------------------------------------
        | Retrieve Configured Diet Categories
        |--------------------------------------------------------------------------
        */

        $categories = array_map(
            'strval',
            array_keys(
                config('diet_plans.templates', [])
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Validate Counselling Data
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'counselling_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'diet_category' => [
                'nullable',
                'string',
                Rule::in($categories),
            ],

            'diet_advice' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'exercise_advice' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'goals' => [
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
        | Save Diet and Exercise Plan
        |--------------------------------------------------------------------------
        */

        $plan = $studyVisit->dietPlan()
            ->firstOrNew([]);

        $plan->fill($data);

        // Assign IDs using verified patient and visit records.

        $plan->patient_id = $patient->getKey();

        $plan->visit_id = $studyVisit->getKey();

        // Preserve the original creator when updating.

        if (!$plan->exists) {

            $plan->recorded_by =
                $request->user()->id;
        }

        $plan->save();

        /*
        |--------------------------------------------------------------------------
        | Return Success Response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('patients.visits.counselling.edit', [
                $patient,
                $studyVisit,
            ])
            ->with(
                'success',
                __('clinical_messages.counselling_saved')
            );
    }
}