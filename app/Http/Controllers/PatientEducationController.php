<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Support\StudyAudit;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class PatientEducationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Patient Education and Counselling
    |--------------------------------------------------------------------------
    */

    public function show(
        Patient $patient,
        int $visit
    ): Response {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->with('dietPlan.recordedBy')
            ->findOrFail($visit);

        $plan = $studyVisit->dietPlan;

        /*
         * Retrieve the existing configured dietary templates.
         * Do not generate automatic calorie prescriptions.
         */

        $dietTemplates = config(
            'diet_plans.templates',
            []
        );

        $dietSource = config(
            'diet_plans.source'
        );

        $selectedTemplate = null;

        if (
            $plan
            && $plan->diet_category !== null
            && array_key_exists(
                $plan->diet_category,
                $dietTemplates
            )
        ) {
            $selectedTemplate =
                $dietTemplates[$plan->diet_category];
        }

        /*
         * Record access without storing confidential
         * clinical advice in the general audit log.
         */

        StudyAudit::activity(
            'education_viewed',
            'Visit',
            (string) $studyVisit->getKey(),
            []
        );

        /*
         * Return the protected patient education page.
         */

        return response()
            ->view('patients.education', [

                'patient' => $patient,

                'studyVisit' => $studyVisit,

                'plan' => $plan,

                'selectedTemplate' => $selectedTemplate,

                'dietSource' => $dietSource,

                'generatedAt' => now('Asia/Dhaka'),

                'generatedBy' => auth()->user()->name,

            ])
            ->header(
                'Cache-Control',
                'private, no-store'
            )
            ->header(
                'Referrer-Policy',
                'no-referrer'
            )
            ->header(
                'X-Content-Type-Options',
                'nosniff'
            );
    }
}