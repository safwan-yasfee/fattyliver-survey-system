<?php

namespace App\Http\Controllers;

use App\Services\ResearchCompletenessData;
use App\Services\StudyMonitoringData;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ResearchCompletenessController extends Controller
{
    private const REVIEW_FILTERS = [
        'missing_baseline',
        'duplicate_visits',
        'missing_due_dates',
        'missing_assessment',
        'missing_vitals',
        'missing_safety',
    ];

    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');

        $validated = $request->validate([
            'issue' => [
                'nullable',
                Rule::in(self::REVIEW_FILTERS),
            ],
        ]);

        $issue = $validated['issue']
            ?? 'missing_baseline';

        /*
        |--------------------------------------------------------------------------
        | Research completeness information
        |--------------------------------------------------------------------------
        */

        $summary =
            ResearchCompletenessData::summary();

        $modules =
            ResearchCompletenessData::moduleCoverage();

        $timePoints =
            ResearchCompletenessData::timePointCoverage();

        $quality =
            ResearchCompletenessData::qualityIndicators();

        $today =
            StudyMonitoringData::today();

        /*
        |--------------------------------------------------------------------------
        | Missing-record review worklist
        |--------------------------------------------------------------------------
        */

        $reviewRecords = $this->reviewQuery($issue)
            ->paginate(15)
            ->withQueryString();

        return response()
            ->view(
                'research.completeness',
                compact(
                    'summary',
                    'modules',
                    'timePoints',
                    'quality',
                    'today',
                    'issue',
                    'reviewRecords'
                )
            )
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Active patient visits
    |--------------------------------------------------------------------------
    */

    private function activeVisits(): Builder
    {
        return DB::table('visits as v')
            ->join(
                'patients as p',
                'v.patient_id',
                '=',
                'p.patient_id'
            )
            ->whereNull('p.deleted_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Review record selection
    |--------------------------------------------------------------------------
    */

    private function reviewQuery(
        string $issue
    ): Builder {

        /*
        |--------------------------------------------------------------------------
        | Patients without baseline records
        |--------------------------------------------------------------------------
        */

        if ($issue === 'missing_baseline') {

            return DB::table('patients as p')

                ->whereNull('p.deleted_at')

                ->whereNotExists(function ($query) {

                    $query->selectRaw('1')

                        ->from('visits as b')

                        ->whereColumn(
                            'b.patient_id',
                            'p.patient_id'
                        )

                        ->where(
                            'b.time_point',
                            'baseline'
                        );

                })

                ->select([
                    'p.patient_id',
                    'p.study_code',
                ])

                ->selectRaw(
                    "NULL AS visit_id,
                     'baseline' AS time_point,
                     NULL AS due_date,
                     NULL AS record_count"
                )

                ->orderBy('p.study_code')

                ->orderBy('p.patient_id');

        }

        /*
        |--------------------------------------------------------------------------
        | Duplicate patient/time-point combinations
        |--------------------------------------------------------------------------
        */

        if ($issue === 'duplicate_visits') {

            return $this->activeVisits()

                ->select([
                    'p.patient_id',
                    'p.study_code',
                    'v.time_point',
                ])

                ->selectRaw(
                    'NULL AS visit_id,
                     NULL AS due_date,
                     COUNT(*) AS record_count'
                )

                ->groupBy(
                    'p.patient_id',
                    'p.study_code',
                    'v.time_point'
                )

                ->havingRaw('COUNT(*) > 1')

                ->orderBy('p.study_code')

                ->orderBy('v.time_point')

                ->orderBy('p.patient_id');

        }

        /*
        |--------------------------------------------------------------------------
        | Visit-level review indicators
        |--------------------------------------------------------------------------
        */

        $query = $this->activeVisits()

            ->select([
                'p.patient_id',
                'p.study_code',
                'v.visit_id',
                'v.time_point',
                'v.due_date',
            ])

            ->selectRaw(
                'NULL AS record_count'
            );

        switch ($issue) {

            case 'missing_due_dates':

                $query

                    ->whereNull('v.visited_at')

                    ->whereNull('v.due_date');

                break;

            case 'missing_assessment':

                $query

                    ->whereNotNull('v.visited_at')

                    ->whereNull('v.assessment_date');

                break;

            case 'missing_vitals':

                $query

                    ->whereNotNull('v.visited_at')

                    ->whereNotExists(function ($subquery) {

                        $subquery->selectRaw('1')

                            ->from('visit_vitals')

                            ->whereColumn(
                                'visit_vitals.visit_id',
                                'v.visit_id'
                            );

                    });

                break;

            case 'missing_safety':

                $query

                    ->whereNotNull('v.visited_at')

                    ->whereNotExists(function ($subquery) {

                        $subquery->selectRaw('1')

                            ->from('visit_safety_assessments')

                            ->whereColumn(
                                'visit_safety_assessments.visit_id',
                                'v.visit_id'
                            );

                    });

                break;

        }

        return $query

            ->orderBy('p.study_code')

            ->orderBy('v.visit_id');
    }
}