<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ResearchAnalyticsData
{
    private const TIME_POINTS = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    private const SEX_FILTERS = [
        'all',
        'Male',
        'Female',
        'Other',
    ];

    private const RESIDENCE_FILTERS = [
        'all',
        'Urban',
        'Rural',
    ];

    /*
    |--------------------------------------------------------------------------
    | Filtered active patient cohort
    |--------------------------------------------------------------------------
    */

    private static function cohort(
        array $filters = []
    ): Builder {

        $sex = $filters['sex'] ?? 'all';

        $residence = $filters['residence'] ?? 'all';

        if (!in_array($sex, self::SEX_FILTERS, true)) {

            throw new InvalidArgumentException(
                'Invalid sex filter.'
            );

        }

        if (!in_array(
            $residence,
            self::RESIDENCE_FILTERS,
            true
        )) {

            throw new InvalidArgumentException(
                'Invalid residence filter.'
            );

        }

        $query = DB::table('patients as p')

            ->whereNull('p.deleted_at');

        if ($sex !== 'all') {

            $query->where('p.sex', $sex);

        }

        if ($residence !== 'all') {

            $query->where(
                'p.residence_type',
                $residence
            );

        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Cohort visit records
    |--------------------------------------------------------------------------
    */

    private static function visits(
        array $filters = []
    ): Builder {

        $patients = self::cohort($filters)

            ->select('p.patient_id');

        return DB::table('visits as v')

            ->whereIn(
                'v.patient_id',
                $patients
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Percentage helper
    |--------------------------------------------------------------------------
    */

    private static function percentage(
        int $numerator,
        int $denominator
    ): ?float {

        if ($denominator === 0) {

            return null;

        }

        return round(
            ($numerator / $denominator) * 100,
            1
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Cohort overview
    |--------------------------------------------------------------------------
    */

    public static function overview(
        array $filters = []
    ): array {

        $patientCount = self::cohort($filters)
            ->count();

        $visits = self::visits($filters);

        $completed = (clone $visits)
            ->whereNotNull('v.visited_at');

        $baselineCompleted = (clone $completed)

            ->where('v.time_point', 'baseline')

            ->distinct()

            ->count('v.patient_id');

        $month12Completed = (clone $completed)

            ->where('v.time_point', 'month_12')

            ->distinct()

            ->count('v.patient_id');

        $allCompletedQuery = (clone $completed)

            ->whereIn(
                'v.time_point',
                array_keys(self::TIME_POINTS)
            )

            ->select('v.patient_id')

            ->groupBy('v.patient_id')

            ->havingRaw(
                'COUNT(DISTINCT v.time_point) = 4'
            );

        $fullyCompleted = DB::query()

            ->fromSub(
                $allCompletedQuery,
                'fully_completed'
            )

            ->count();

        return [

            'patients' => $patientCount,

            'visit_records' =>
                (clone $visits)->count(),

            'completed_visit_records' =>
                (clone $completed)->count(),

            'pending_visit_records' =>
                (clone $visits)
                    ->whereNull('v.visited_at')
                    ->count(),

            'baseline_completed' =>
                $baselineCompleted,

            'month12_completed' =>
                $month12Completed,

            'fully_completed' =>
                $fullyCompleted,

            'fully_completed_percentage' =>
                self::percentage(
                    $fullyCompleted,
                    $patientCount
                ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Sex distribution
    |--------------------------------------------------------------------------
    */

    public static function sexDistribution(
        array $filters = []
    ): array {

        $distribution = [

            'Male' => 0,

            'Female' => 0,

            'Other' => 0,

            'Not recorded' => 0,

            'Unrecognized' => 0,

        ];

        $records = self::cohort($filters)

            ->select('p.sex')

            ->selectRaw('COUNT(*) AS total')

            ->groupBy('p.sex')

            ->get();

        foreach ($records as $record) {

            $value = trim(
                (string) $record->sex
            );

            $category = match ($value) {

                'Male' => 'Male',

                'Female' => 'Female',

                'Other' => 'Other',

                '' => 'Not recorded',

                default => 'Unrecognized',

            };

            $distribution[$category] +=
                (int) $record->total;

        }

        return $distribution;
    }

    /*
    |--------------------------------------------------------------------------
    | Residence distribution
    |--------------------------------------------------------------------------
    */

    public static function residenceDistribution(
        array $filters = []
    ): array {

        $distribution = [

            'Urban' => 0,

            'Rural' => 0,

            'Not recorded' => 0,

            'Unrecognized' => 0,

        ];

        $records = self::cohort($filters)

            ->select('p.residence_type')

            ->selectRaw('COUNT(*) AS total')

            ->groupBy('p.residence_type')

            ->get();

        foreach ($records as $record) {

            $value = trim(
                (string) $record->residence_type
            );

            $category = match ($value) {

                'Urban' => 'Urban',

                'Rural' => 'Rural',

                '' => 'Not recorded',

                default => 'Unrecognized',

            };

            $distribution[$category] +=
                (int) $record->total;

        }

        return $distribution;
    }

    /*
    |--------------------------------------------------------------------------
    | Age distribution
    |--------------------------------------------------------------------------
    */

    public static function ageDistribution(
        array $filters = []
    ): array {

        $distribution = [

            'Under 18' => 0,

            '18-29' => 0,

            '30-39' => 0,

            '40-49' => 0,

            '50-59' => 0,

            '60+' => 0,

            'Not available' => 0,

        ];

        $today =
            StudyMonitoringData::today()
                ->toDateString();

        $patients = self::cohort($filters)

            ->select([
                'p.patient_id',
                'p.date_of_birth',
            ])

            ->lazyById(
                500,
                'p.patient_id',
                'patient_id'
            );

        foreach ($patients as $patient) {

            $age = ClinicalCalculator::age(

                $patient->date_of_birth
                    ? (string) $patient->date_of_birth
                    : null,

                $today

            );

            $category = match (true) {

                $age === null =>
                    'Not available',

                $age < 0 =>
                    'Not available',

                $age < 18 =>
                    'Under 18',

                $age < 30 =>
                    '18-29',

                $age < 40 =>
                    '30-39',

                $age < 50 =>
                    '40-49',

                $age < 60 =>
                    '50-59',

                default =>
                    '60+',

            };

            $distribution[$category]++;

        }

        return $distribution;
    }

    /*
    |--------------------------------------------------------------------------
    | Study time-point analytics
    |--------------------------------------------------------------------------
    */

    public static function timePointProgress(
        array $filters = []
    ): array {

        $patients = self::cohort($filters)
            ->count();

        $visits = self::visits($filters);

        $progress = [];

        foreach (self::TIME_POINTS as $key => $label) {

            $query = (clone $visits)

                ->where('v.time_point', $key);

            $scheduled = (clone $query)

                ->distinct()

                ->count('v.patient_id');

            $completed = (clone $query)

                ->whereNotNull('v.visited_at')

                ->distinct()

                ->count('v.patient_id');

            $progress[$key] = [

                'label' => $label,

                'expected' => $patients,

                'scheduled' => $scheduled,

                'completed' => $completed,

                'pending' =>
                    max(0, $scheduled - $completed),

                'unscheduled' =>
                    max(0, $patients - $scheduled),

                'completion_percentage' =>
                    self::percentage(
                        $completed,
                        $patients
                    ),

            ];

        }

        return $progress;
    }

    /*
    |--------------------------------------------------------------------------
    | Baseline-to-month-12 follow-up coverage
    |--------------------------------------------------------------------------
    */

    public static function followUpCoverage(
        array $filters = []
    ): array {

        $visits = self::visits($filters);

        $baselinePatients = (clone $visits)

            ->where('v.time_point', 'baseline')

            ->whereNotNull('v.visited_at')

            ->select('v.patient_id')

            ->distinct();

        $baselineCount = DB::query()

            ->fromSub(
                $baselinePatients,
                'baseline_patients'
            )

            ->count();

        $month12FollowUp = (clone $visits)

            ->where('v.time_point', 'month_12')

            ->whereNotNull('v.visited_at')

            ->whereIn(
                'v.patient_id',
                $baselinePatients
            )

            ->distinct()

            ->count('v.patient_id');

        return [

            'baseline_completed' =>
                $baselineCount,

            'baseline_and_month12_completed' =>
                $month12FollowUp,

            'without_completed_month12' =>
                max(
                    0,
                    $baselineCount - $month12FollowUp
                ),

            'follow_up_percentage' =>
                self::percentage(
                    $month12FollowUp,
                    $baselineCount
                ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Complete analytics dataset
    |--------------------------------------------------------------------------
    */

    public static function build(
        array $filters = []
    ): array {

        return [

            'overview' =>
                self::overview($filters),

            'sex_distribution' =>
                self::sexDistribution($filters),

            'residence_distribution' =>
                self::residenceDistribution($filters),

            'age_distribution' =>
                self::ageDistribution($filters),

            'time_point_progress' =>
                self::timePointProgress($filters),

            'follow_up_coverage' =>
                self::followUpCoverage($filters),

            'reference_date' =>
                StudyMonitoringData::today()
                    ->toDateString(),

        ];
    }
}