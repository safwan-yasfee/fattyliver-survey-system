<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Support\StudyAudit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Active Patient Query
    |--------------------------------------------------------------------------
    */

    private function patients(): Builder
    {
        $query = Patient::query();

        if (Schema::hasColumn('patients', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Active Patient Visit Query
    |--------------------------------------------------------------------------
    */

    private function visits(): Builder
    {
        return Visit::query()->whereIn(
            'patient_id',
            $this->patients()->select('patient_id')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical Dashboard
    |--------------------------------------------------------------------------
    */

    public function clinical(
        Request $request
    ): View|RedirectResponse {

        Gate::authorize('view-patient-records');

        if ($request->query('workspace') === 'research') {

            return redirect()
                ->route('dashboard.research');
        }

        return view(
            'dashboards.clinical',
            \App\Services\ClinicalDashboardData::build($request)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Research Dashboard
    |--------------------------------------------------------------------------
    */

    public function research(): View
    {
        Gate::authorize('view-patient-records');

        $patientCount = $this->patients()->count();

        $patientIds = $this->patients()
            ->select('patient_id');

        $eligibility = null;

        $unreviewedCount = null;

        /*
        |--------------------------------------------------------------------------
        | Eligibility Statistics
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasColumns('eligibility_reviews', [
                'id',
                'patient_id',
                'status',
            ])
        ) {

            $latestReviewIds = DB::table('eligibility_reviews')
                ->whereNotNull('patient_id')
                ->selectRaw('MAX(id)')
                ->groupBy('patient_id');

            $counts = DB::table('eligibility_reviews')
                ->whereIn('patient_id', clone $patientIds)
                ->whereIn('id', $latestReviewIds)
                ->select('status')
                ->selectRaw('COUNT(*) AS total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $eligibility = [

                'Eligible' =>
                    (int) ($counts['eligible'] ?? 0),

                'Pending Review' =>
                    (int) ($counts['pending'] ?? 0),

                'Not Eligible' =>
                    (int) ($counts['not_eligible'] ?? 0),

            ];

            $reviewedPatientCount =
                (int) $counts->sum();

            $unreviewedCount =
                $patientCount - $reviewedPatientCount;
        }

        /*
        |--------------------------------------------------------------------------
        | Patient Consent Statistics
        |--------------------------------------------------------------------------
        */

        $consentedCount = $this->patients()

            ->whereHas(
                'latestConsent',
                function (Builder $query) {

                    $query->whereNotNull('signed_at')
                        ->whereNull('withdrawn_at');

                }
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | Research Visit Time Points
        |--------------------------------------------------------------------------
        */

        $timePoints = [

            'baseline' => 'Baseline',

            'month_3' => '3 Months',

            'month_6' => '6 Months',

            'month_12' => '12 Months',

        ];

        /*
        |--------------------------------------------------------------------------
        | Optimized Research Visit Progress
        |--------------------------------------------------------------------------
        */

        $visitProgress = [];

        $today = today()->toDateString();

        $visitCounts = $this->visits()

            ->whereIn(
                'time_point',
                array_keys($timePoints)
            )

            ->select('time_point')

            ->selectRaw(
                'COUNT(*) AS records'
            )

            ->selectRaw(
                'COUNT(
                    CASE
                        WHEN visited_at IS NOT NULL
                        THEN 1
                    END
                ) AS completed'
            )

            ->selectRaw(
                'COUNT(
                    CASE
                        WHEN visited_at IS NULL
                        AND due_date IS NOT NULL
                        AND due_date < ?
                        THEN 1
                    END
                ) AS overdue',
                [$today]
            )

            ->groupBy('time_point')

            ->get()

            ->keyBy('time_point');

        /*
        |--------------------------------------------------------------------------
        | Calculate Completion Percentages
        |--------------------------------------------------------------------------
        */

        foreach ($timePoints as $key => $label) {

            $row = $visitCounts->get($key);

            $records = (int) (
                $row?->records ?? 0
            );

            $completed = (int) (
                $row?->completed ?? 0
            );

            $overdue = (int) (
                $row?->overdue ?? 0
            );

            $visitProgress[] = [

                'label' => $label,

                'records' => $records,

                'completed' => $completed,

                'overdue' => $overdue,

                'percentage' => $patientCount > 0

                    ? round(
                        ($completed / $patientCount) * 100,
                        1
                    )

                    : 0,

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Patients Completing All Four Visits
        |--------------------------------------------------------------------------
        */

        $completedPatients = $this->visits()

            ->whereIn(
                'time_point',
                array_keys($timePoints)
            )

            ->whereNotNull('visited_at')

            ->select('patient_id')

            ->groupBy('patient_id')

            ->havingRaw(
                'COUNT(DISTINCT time_point) = 4'
            );

        $allVisitsCompleted = DB::query()

            ->fromSub(
                $completedPatients,
                'completed_patients'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | Serious Adverse Event Statistics
        |--------------------------------------------------------------------------
        */

        $seriousEventCount = null;

        if (
            Schema::hasColumns('adverse_events', [
                'visit_id',
                'is_serious',
            ])
        ) {

            $seriousEventCount = DB::table('adverse_events')

                ->whereIn(
                    'visit_id',
                    $this->visits()->select('visit_id')
                )

                ->where('is_serious', true)

                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | Render Research Dashboard
        |--------------------------------------------------------------------------
        */

        return view('dashboards.research', compact(

            'patientCount',

            'eligibility',

            'unreviewedCount',

            'consentedCount',

            'visitProgress',

            'allVisitsCompleted',

            'seriousEventCount'

        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Export Research Visit Summary
    |--------------------------------------------------------------------------
    */

    public function exportVisits(): StreamedResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Export Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        /*
        |--------------------------------------------------------------------------
        | Record Export Activity
        |--------------------------------------------------------------------------
        */

        StudyAudit::activity(
            'export_research_visit_summary_csv',
            'ResearchVisit'
        );

        /*
        |--------------------------------------------------------------------------
        | Stream CSV File
        |--------------------------------------------------------------------------
        */

        return response()->streamDownload(

            function (): void {

                $output = fopen(
                    'php://output',
                    'w'
                );

                if ($output === false) {

                    throw new \RuntimeException(
                        'Unable to open the CSV output stream.'
                    );
                }

                try {

                    /*
                    |--------------------------------------------------------------------------
                    | CSV Column Headers
                    |--------------------------------------------------------------------------
                    */

                    fputcsv($output, [

                        'study_code',

                        'time_point',

                        'due_date',

                        'completed_at',

                    ], ',', '"', '');

                    /*
                    |--------------------------------------------------------------------------
                    | Retrieve Visits in Batches
                    |--------------------------------------------------------------------------
                    */

                    $visits = $this->visits()

                        ->with('patient')

                        ->lazyById(500, 'visit_id');

                    foreach ($visits as $visit) {

                        if (!$visit->patient) {
                            continue;
                        }

                        $code = (string)
                            $visit->patient->study_code;

                        /*
                        |--------------------------------------------------------------------------
                        | Prevent CSV Formula Injection
                        |--------------------------------------------------------------------------
                        */

                        $candidate = str_replace(
                            "\xEF\xBB\xBF",
                            '',
                            $code
                        );

                        if (
                            preg_match(
                                '/^[\x00-\x20\x7F]*[=+\-@]/',
                                $candidate
                            ) === 1
                        ) {

                            $code = "'" . $code;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Write Visit Record
                        |--------------------------------------------------------------------------
                        */

                        fputcsv($output, [

                            $code,

                            $visit->time_point,

                            $visit->due_date
                                ?->format('Y-m-d'),

                            $visit->visited_at
                                ?->format('Y-m-d H:i:s'),

                        ], ',', '"', '');
                    }

                } finally {

                    fclose($output);
                }

            },

            'research-visit-summary.csv',

            [

                'Content-Type' =>
                    'text/csv; charset=UTF-8',

                'Cache-Control' =>
                    'private, no-store',

                'X-Content-Type-Options' =>
                    'nosniff',

            ]
        );
    }
}