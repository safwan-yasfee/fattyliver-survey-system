<?php

namespace App\Http\Middleware;

use App\Models\Patient;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ProtectCompletedVisit
{
    /*
    |--------------------------------------------------------------------------
    | Protected Clinical Modification Routes
    |--------------------------------------------------------------------------
    */

    private const PROTECTED_ROUTES = [

        'patients.visits.vitals.update',

        'patients.visits.assessment.update',

        'patients.visits.labs.update',

        'patients.visits.elastography.update',

        'patients.visits.fast.update',

        'patients.visits.safety.update',

        'patients.visits.reschedule.update',

        'patients.visits.treatments.store',

        'patients.visits.treatments.update',

        'patients.visits.treatments.adherence.update',

        'patients.visits.counselling.update',

        'patients.visits.follow-up.update',

        'patients.visits.adverse-events.update',

    ];

    /*
    |--------------------------------------------------------------------------
    | Serialized Routes
    |--------------------------------------------------------------------------
    */

    private const SERIALIZED_ROUTES = [

        'patients.visits.complete',

    ];

    /*
    |--------------------------------------------------------------------------
    | Clinical Route Permission Mapping
    |--------------------------------------------------------------------------
    */

    private const ROUTE_PERMISSIONS = [

        'patients.visits.vitals.update'
            => 'record-visit-data',

        'patients.visits.assessment.update'
            => 'record-visit-data',

        'patients.visits.labs.update'
            => 'manage-lab-results',

        'patients.visits.elastography.update'
            => 'manage-imaging-results',

        'patients.visits.fast.update'
            => 'manage-fibrosis-scores',

        'patients.visits.safety.update'
            => 'manage-safety-assessments',

        'patients.visits.reschedule.update'
            => 'reschedule-visits',

        'patients.visits.treatments.store'
            => 'manage-treatment',

        'patients.visits.treatments.update'
            => 'manage-treatment',

        'patients.visits.treatments.adherence.update'
            => 'record-adherence',

        'patients.visits.counselling.update'
            => 'manage-counselling',

        'patients.visits.follow-up.update'
            => 'manage-follow-ups',

        'patients.visits.adverse-events.update'
            => 'record-adverse-events',

        'patients.visits.complete'
            => 'complete-visits',

    ];

    /*
    |--------------------------------------------------------------------------
    | Handle Incoming Request
    |--------------------------------------------------------------------------
    */

    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $routeName = $request->route()?->getName();

        $protected = in_array(
            $routeName,
            self::PROTECTED_ROUTES,
            true
        );

        $serialized = in_array(
            $routeName,
            self::SERIALIZED_ROUTES,
            true
        );

        /*
         * Unrelated routes remain unchanged.
         */

        if (!$protected && !$serialized) {

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | Authentication Check
        |--------------------------------------------------------------------------
        */

        if (!$request->user()) {

            return redirect()->route('login');
        }

        /*
        |--------------------------------------------------------------------------
        | Clinical Permission Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');

        $requiredPermission =
            self::ROUTE_PERMISSIONS[$routeName] ?? null;

        abort_unless(
            $requiredPermission !== null,
            403,
            'Clinical route permission is not configured.'
        );

        Gate::authorize($requiredPermission);

        /*
        |--------------------------------------------------------------------------
        | Resolve Patient and Visit Identifiers
        |--------------------------------------------------------------------------
        */

        $patientParameter = $request->route('patient');

        $visitParameter = $request->route('visit');

        $patientId = $patientParameter instanceof Patient
            ? $patientParameter->getKey()
            : $patientParameter;

        $visitId = $visitParameter instanceof Visit
            ? $visitParameter->getKey()
            : $visitParameter;

        abort_unless(

            is_scalar($patientId)

            && is_scalar($visitId)

            && ctype_digit((string) $patientId)

            && ctype_digit((string) $visitId),

            404
        );

        /*
        |--------------------------------------------------------------------------
        | Lock Records During Clinical Modification
        |--------------------------------------------------------------------------
        */

        return DB::transaction(function () use (

            $request,

            $next,

            $patientId,

            $visitId,

            $protected

        ) {

            /*
             * Ensure the patient remains active.
             */

            $patient = Patient::query()

                ->whereKey($patientId)

                ->lockForUpdate()

                ->firstOrFail();

            /*
             * Verify that the visit belongs to the patient.
             */

            $visit = $patient->visits()

                ->whereKey($visitId)

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | Completed Visit Protection
            |--------------------------------------------------------------------------
            */

            if (
                $protected
                && $visit->visited_at !== null
            ) {

                $message = app()->getLocale() === 'bn'

                    ? 'এই ভিজিট সম্পন্ন হয়েছে। সম্পন্ন ক্লিনিক্যাল রেকর্ড পরিবর্তন করা যাবে না। অনুমোদিত সংশোধন প্রক্রিয়া অনুসরণ করুন।'

                    : 'This visit has been completed. Completed clinical records cannot be modified. Please follow the authorized correction process.';

                if ($request->expectsJson()) {

                    return response()->json([

                        'message' => $message,

                    ], 409);
                }

                return redirect()

                    ->route(
                        'patients.show',
                        $patient
                    )

                    ->withErrors([

                        'visit_locked' => $message,

                    ]);
            }

            /*
             * Execute the existing controller while
             * database row locks remain active.
             */

            return $next($request);

        });
    }
}