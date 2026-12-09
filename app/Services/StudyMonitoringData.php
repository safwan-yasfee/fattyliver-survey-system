<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;

class StudyMonitoringData
{
    public const APPOINTMENT_DATE =
        'COALESCE(r.appointment_date, v.due_date)';

    public static function today(): CarbonImmutable
    {
        return CarbonImmutable::today('Asia/Dhaka');
    }

    private static function activePatients(): Builder
    {
        return DB::table('patients')
            ->whereNull('deleted_at');
    }

    private static function activeVisits(): Builder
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

    private static function pendingVisits(): Builder
    {
        // Find only the latest appointment change
        // for each visit.

        $latestReschedules = DB::table('visit_reschedules')
            ->select('visit_id')
            ->selectRaw('MAX(id) AS latest_id')
            ->groupBy('visit_id');

        return self::activeVisits()
            ->leftJoinSub(
                $latestReschedules,
                'latest_reschedule',
                function ($join) {
                    $join->on(
                        'v.visit_id',
                        '=',
                        'latest_reschedule.visit_id'
                    );
                }
            )
            ->leftJoin(
                'visit_reschedules as r',
                'r.id',
                '=',
                'latest_reschedule.latest_id'
            )
            ->whereNull('v.visited_at')
            ->whereRaw(
                self::APPOINTMENT_DATE . ' IS NOT NULL'
            );
    }

    public static function summary(): array
    {
        $today = self::today();

        $dateColumn = DB::raw(self::APPOINTMENT_DATE);

        $pending = self::pendingVisits();

        $completed = self::activeVisits()
            ->whereNotNull('v.visited_at');

        $duplicateGroups = self::activeVisits()
            ->select('v.patient_id', 'v.time_point')
            ->groupBy('v.patient_id', 'v.time_point')
            ->havingRaw('COUNT(*) > 1');

        return [

            'active_patients' =>
                self::activePatients()->count(),

            'total_visits' =>
                self::activeVisits()->count(),

            'completed_visits' =>
                (clone $completed)->count(),

            // Operational appointment monitoring.

            'overdue' =>
                (clone $pending)
                    ->where(
                        $dateColumn,
                        '<',
                        $today->toDateString()
                    )
                    ->count(),

            'due_today' =>
                (clone $pending)
                    ->where(
                        $dateColumn,
                        $today->toDateString()
                    )
                    ->count(),

            'due_tomorrow' =>
                (clone $pending)
                    ->where(
                        $dateColumn,
                        $today->addDay()->toDateString()
                    )
                    ->count(),

            'due_2_to_7' =>
                (clone $pending)
                    ->whereBetween($dateColumn, [
                        $today->addDays(2)->toDateString(),
                        $today->addDays(7)->toDateString(),
                    ])
                    ->count(),

            'due_8_to_30' =>
                (clone $pending)
                    ->whereBetween($dateColumn, [
                        $today->addDays(8)->toDateString(),
                        $today->addDays(30)->toDateString(),
                    ])
                    ->count(),

            // Preserve original research deadline monitoring.

            'study_overdue' =>
                self::activeVisits()
                    ->whereNull('v.visited_at')
                    ->whereNotNull('v.due_date')
                    ->where(
                        'v.due_date',
                        '<',
                        $today->toDateString()
                    )
                    ->count(),

            'rescheduled_pending' =>
                (clone $pending)
                    ->whereNotNull('r.id')
                    ->count(),

            // Data quality monitoring.

            'missing_baseline' =>
                self::activePatients()
                    ->whereNotExists(function ($query) {
                        $query->selectRaw('1')
                            ->from('visits')
                            ->whereColumn(
                                'visits.patient_id',
                                'patients.patient_id'
                            )
                            ->where('time_point', 'baseline');
                    })
                    ->count(),

            'duplicate_visits' =>
                DB::query()
                    ->fromSub(
                        $duplicateGroups,
                        'duplicate_visits'
                    )
                    ->count(),

            'missing_due_dates' =>
                self::activeVisits()
                    ->whereNull('v.visited_at')
                    ->whereNull('v.due_date')
                    ->count(),

            'missing_assessment' =>
                (clone $completed)
                    ->whereNull('v.assessment_date')
                    ->count(),

            'missing_vitals' =>
                (clone $completed)
                    ->whereNotExists(function ($query) {
                        $query->selectRaw('1')
                            ->from('visit_vitals')
                            ->whereColumn(
                                'visit_vitals.visit_id',
                                'v.visit_id'
                            );
                    })
                    ->count(),

            'missing_safety' =>
                (clone $completed)
                    ->whereNotExists(function ($query) {
                        $query->selectRaw('1')
                            ->from('visit_safety_assessments')
                            ->whereColumn(
                                'visit_safety_assessments.visit_id',
                                'v.visit_id'
                            );
                    })
                    ->count(),

        ];
    }

    public static function worklist(
        string $filter = 'attention'
    ): Builder {
        $today = self::today();

        $query = self::pendingVisits();

        $dateColumn = DB::raw(self::APPOINTMENT_DATE);

        switch ($filter) {

            case 'overdue':

                $query->where(
                    $dateColumn,
                    '<',
                    $today->toDateString()
                );

                break;

            case 'today':

                $query->where(
                    $dateColumn,
                    $today->toDateString()
                );

                break;

            case 'tomorrow':

                $query->where(
                    $dateColumn,
                    $today->addDay()->toDateString()
                );

                break;

            case 'week':

                $query->whereBetween($dateColumn, [
                    $today->addDays(2)->toDateString(),
                    $today->addDays(7)->toDateString(),
                ]);

                break;

            case 'month':

                $query->whereBetween($dateColumn, [
                    $today->addDays(8)->toDateString(),
                    $today->addDays(30)->toDateString(),
                ]);

                break;

            case 'upcoming':

                $query->whereBetween($dateColumn, [
                    $today->toDateString(),
                    $today->addDays(30)->toDateString(),
                ]);

                break;

            case 'all':

                break;

            default:

                $query->where(
                    $dateColumn,
                    '<=',
                    $today->addDays(30)->toDateString()
                );

                break;
        }

        return $query
            ->select([
                'v.visit_id',
                'v.patient_id',
                'v.time_point',
                'v.due_date',
                'p.study_code',
                'r.id as reschedule_id',
            ])
            ->selectRaw(
                self::APPOINTMENT_DATE .
                ' AS appointment_date'
            )
            ->orderByRaw(self::APPOINTMENT_DATE)
            ->orderBy('v.visit_id');
    }

    public static function notificationCounts(): array
    {
        $today = self::today()->toDateString();

        $counts = self::worklist('attention')
            ->reorder()
            ->select([])
            ->selectRaw(
                'COUNT(*) AS total,
                 COALESCE(SUM(
                    CASE WHEN ' .
                    self::APPOINTMENT_DATE .
                    ' < ? THEN 1 ELSE 0 END
                 ), 0) AS overdue',
                [$today]
            )
            ->first();

        $total = (int) ($counts->total ?? 0);

        $overdue = (int) ($counts->overdue ?? 0);

        return [
            'total' => $total,
            'overdue' => $overdue,
            'upcoming' => max(0, $total - $overdue),
        ];
    }
}