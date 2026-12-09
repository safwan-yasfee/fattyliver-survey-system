<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class ResearchCompletenessData
{
    /*
    |--------------------------------------------------------------------------
    | Clinical record coverage definitions
    |--------------------------------------------------------------------------
    */

    private const MODULES = [

        'vitals' => [
            'table' => 'visit_vitals',
            'label' => 'Vitals & Measurements',
        ],

        'laboratory' => [
            'table' => 'lab_results',
            'label' => 'Laboratory Results',
        ],

        'safety' => [
            'table' => 'visit_safety_assessments',
            'label' => 'Safety Assessment',
        ],

        'imaging' => [
            'table' => 'elastography_results',
            'label' => 'Imaging / Elastography',
        ],

        'treatment' => [
            'table' => 'treatments',
            'label' => 'Treatment Records',
        ],

        'counselling' => [
            'table' => 'diet_plans',
            'label' => 'Diet & Exercise Plan',
        ],

        'follow_up' => [
            'table' => 'follow_up',
            'label' => 'Follow-up Notes',
        ],

    ];

    private const TIME_POINTS = [

        'baseline' => 'Baseline',

        'month_3' => '3 Months',

        'month_6' => '6 Months',

        'month_12' => '12 Months',

    ];

    /*
    |--------------------------------------------------------------------------
    | Active patient records
    |--------------------------------------------------------------------------
    */

    private static function patients(): Builder
    {
        return DB::table('patients')
            ->whereNull('deleted_at');
    }

    private static function visits(): Builder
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

    private static function completedVisits(): Builder
    {
        return self::visits()

            ->whereNotNull('v.visited_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Safe percentage calculation
    |--------------------------------------------------------------------------
    */

    private static function percentage(
        int $recorded,
        int $total
    ): ?float {

        if ($total === 0) {

            return null;

        }

        return round(
            ($recorded / $total) * 100,
            1
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Study overview
    |--------------------------------------------------------------------------
    */

    public static function summary(): array
    {
        $activePatients = self::patients()->count();

        $totalVisits = self::visits()->count();

        $completedVisits = self::completedVisits()->count();

        $expectedVisits = $activePatients
            * count(self::TIME_POINTS);

        /*
        |--------------------------------------------------------------------------
        | Distinct scheduled patient/time-point combinations
        |--------------------------------------------------------------------------
        */

        $scheduledGroups = self::visits()

            ->whereIn(
                'v.time_point',
                array_keys(self::TIME_POINTS)
            )

            ->select(
                'v.patient_id',
                'v.time_point'
            )

            ->distinct();

        $scheduledTimePoints = DB::query()

            ->fromSub(
                $scheduledGroups,
                'scheduled_time_points'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | Distinct completed patient/time-point combinations
        |--------------------------------------------------------------------------
        */

        $completedGroups = self::completedVisits()

            ->whereIn(
                'v.time_point',
                array_keys(self::TIME_POINTS)
            )

            ->select(
                'v.patient_id',
                'v.time_point'
            )

            ->distinct();

        $completedTimePoints = DB::query()

            ->fromSub(
                $completedGroups,
                'completed_time_points'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | Patients completing all four study time points
        |--------------------------------------------------------------------------
        */

        $fullyCompletedQuery = self::completedVisits()

            ->whereIn(
                'v.time_point',
                array_keys(self::TIME_POINTS)
            )

            ->select('v.patient_id')

            ->groupBy('v.patient_id')

            ->havingRaw(
                'COUNT(DISTINCT v.time_point) = 4'
            );

        $fullyCompletedPatients = DB::query()

            ->fromSub(
                $fullyCompletedQuery,
                'completed_patients'
            )

            ->count();

        return [

            'active_patients' => $activePatients,

            'expected_visits' => $expectedVisits,

            'total_visits' => $totalVisits,

            'completed_visits' => $completedVisits,

            'pending_visits' =>
                self::visits()
                    ->whereNull('v.visited_at')
                    ->count(),

            'scheduled_time_points' =>
                $scheduledTimePoints,

            'completed_time_points' =>
                $completedTimePoints,

            'unscheduled_time_points' =>
                max(
                    0,
                    $expectedVisits - $scheduledTimePoints
                ),

            'fully_completed_patients' =>
                $fullyCompletedPatients,

            'scheduling_percentage' =>
                self::percentage(
                    $scheduledTimePoints,
                    $expectedVisits
                ),

            'completion_percentage' =>
                self::percentage(
                    $completedTimePoints,
                    $expectedVisits
                ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical module record coverage
    |--------------------------------------------------------------------------
    */

    public static function moduleCoverage(): array
    {
        $completed = self::completedVisits()->count();

        $coverage = [];

        foreach (self::MODULES as $key => $module) {

            $recorded = self::completedVisits()

                ->whereExists(function ($query) use ($module) {

                    $query->selectRaw('1')

                        ->from($module['table'])

                        ->whereColumn(
                            $module['table'] . '.visit_id',
                            'v.visit_id'
                        );

                })

                ->count();

            $coverage[$key] = [

                'label' => $module['label'],

                'completed_visits' => $completed,

                'recorded' => $recorded,

                'without_record' =>
                    max(0, $completed - $recorded),

                'percentage' =>
                    self::percentage(
                        $recorded,
                        $completed
                    ),

            ];
        }

        return $coverage;
    }

    /*
    |--------------------------------------------------------------------------
    | Research time-point progress
    |--------------------------------------------------------------------------
    */

    public static function timePointCoverage(): array
    {
        $activePatients = self::patients()->count();

        $coverage = [];

        foreach (self::TIME_POINTS as $key => $label) {

            $scheduled = self::visits()

                ->where('v.time_point', $key)

                ->distinct()

                ->count('v.patient_id');

            $completed = self::completedVisits()

                ->where('v.time_point', $key)

                ->distinct()

                ->count('v.patient_id');

            $coverage[$key] = [

                'label' => $label,

                'expected' => $activePatients,

                'scheduled' => $scheduled,

                'completed' => $completed,

                'unscheduled' =>
                    max(
                        0,
                        $activePatients - $scheduled
                    ),

                'completion_percentage' =>
                    self::percentage(
                        $completed,
                        $activePatients
                    ),

            ];
        }

        return $coverage;
    }

    /*
    |--------------------------------------------------------------------------
    | Existing study data quality indicators
    |--------------------------------------------------------------------------
    */

    public static function qualityIndicators(): array
    {
        $summary = StudyMonitoringData::summary();

        return [

            'missing_baseline' =>
                $summary['missing_baseline'],

            'duplicate_visits' =>
                $summary['duplicate_visits'],

            'missing_due_dates' =>
                $summary['missing_due_dates'],

            'missing_assessment' =>
                $summary['missing_assessment'],

            'missing_vitals' =>
                $summary['missing_vitals'],

            'missing_safety' =>
                $summary['missing_safety'],

        ];
    }
}