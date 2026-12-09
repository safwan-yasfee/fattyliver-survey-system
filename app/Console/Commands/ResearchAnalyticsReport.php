<?php

namespace App\Console\Commands;

use App\Services\ResearchAnalyticsData;
use Illuminate\Console\Command;

class ResearchAnalyticsReport extends Command
{
    protected $signature = 'study:analytics
        {--sex=all : Filter by Male, Female or Other}
        {--residence=all : Filter by Urban or Rural}';

    protected $description =
        'Generate aggregate research cohort analytics';

    /*
    |--------------------------------------------------------------------------
    | Percentage formatting
    |--------------------------------------------------------------------------
    */

    private function percentage(
        ?float $value
    ): string {

        return $value === null

            ? 'N/A'

            : number_format(
                $value,
                1
            ) . '%';
    }

    /*
    |--------------------------------------------------------------------------
    | Distribution table
    |--------------------------------------------------------------------------
    */

    private function distributionTable(
        string $heading,
        array $distribution
    ): void {

        $this->newLine();

        $this->info($heading);

        $total = array_sum($distribution);

        $rows = [];

        foreach ($distribution as $label => $count) {

            $percentage = $total > 0

                ? round(
                    ($count / $total) * 100,
                    1
                )

                : null;

            $rows[] = [

                $label,

                $count,

                $this->percentage($percentage),

            ];

        }

        $this->table(

            [
                'Category',
                'Patients',
                'Percentage',
            ],

            $rows

        );

        $this->line(
            'Total patients: ' . $total
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Main command
    |--------------------------------------------------------------------------
    */

    public function handle(): int
    {
        $sex = (string) $this->option('sex');

        $residence = (string) $this->option(
            'residence'
        );

        if (!in_array(
            $sex,
            ['all', 'Male', 'Female', 'Other'],
            true
        )) {

            $this->error(
                'Invalid sex filter. Use all, Male, Female or Other.'
            );

            return self::FAILURE;

        }

        if (!in_array(
            $residence,
            ['all', 'Urban', 'Rural'],
            true
        )) {

            $this->error(
                'Invalid residence filter. Use all, Urban or Rural.'
            );

            return self::FAILURE;

        }

        $filters = [

            'sex' => $sex,

            'residence' => $residence,

        ];

        $analytics =
            ResearchAnalyticsData::build($filters);

        $overview = $analytics['overview'];

        $followUp =
            $analytics['follow_up_coverage'];

        /*
        |--------------------------------------------------------------------------
        | Report heading
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            'FATTY LIVER RESEARCH & MANAGEMENT SYSTEM'
        );

        $this->info(
            'RESEARCH COHORT ANALYTICS'
        );

        $this->line(
            'Reference date: ' .
            $analytics['reference_date']
        );

        $this->line(
            'Sex filter: ' . $sex
        );

        $this->line(
            'Residence filter: ' . $residence
        );

        /*
        |--------------------------------------------------------------------------
        | Cohort overview
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('COHORT OVERVIEW');

        $this->table(

            ['Metric', 'Value'],

            [

                [
                    'Active patients',
                    $overview['patients'],
                ],

                [
                    'Visit records',
                    $overview['visit_records'],
                ],

                [
                    'Completed visit records',
                    $overview['completed_visit_records'],
                ],

                [
                    'Pending visit records',
                    $overview['pending_visit_records'],
                ],

                [
                    'Patients completing all four visits',
                    $overview['fully_completed'],
                ],

                [
                    'Full study completion',
                    $this->percentage(
                        $overview['fully_completed_percentage']
                    ),
                ],

            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Demographic analysis
        |--------------------------------------------------------------------------
        */

        $this->distributionTable(

            'SEX DISTRIBUTION',

            $analytics['sex_distribution']

        );

        $this->distributionTable(

            'AGE DISTRIBUTION',

            $analytics['age_distribution']

        );

        $this->distributionTable(

            'RESIDENCE DISTRIBUTION',

            $analytics['residence_distribution']

        );

        /*
        |--------------------------------------------------------------------------
        | Study visit progress
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('STUDY TIME-POINT PROGRESS');

        $progressRows = [];

        foreach (
            $analytics['time_point_progress']
            as $point
        ) {

            $progressRows[] = [

                $point['label'],

                $point['expected'],

                $point['scheduled'],

                $point['completed'],

                $point['pending'],

                $point['unscheduled'],

                $this->percentage(
                    $point['completion_percentage']
                ),

            ];

        }

        $this->table(

            [
                'Time Point',
                'Expected',
                'Scheduled',
                'Completed',
                'Pending',
                'Unscheduled',
                'Completion',
            ],

            $progressRows

        );

        /*
        |--------------------------------------------------------------------------
        | Baseline-to-month-12 follow-up
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            'BASELINE TO MONTH-12 FOLLOW-UP COVERAGE'
        );

        $this->table(

            ['Metric', 'Value'],

            [

                [
                    'Patients completing baseline',
                    $followUp['baseline_completed'],
                ],

                [
                    'Patients completing baseline and month 12',
                    $followUp[
                        'baseline_and_month12_completed'
                    ],
                ],

                [
                    'Baseline patients without completed month 12',
                    $followUp[
                        'without_completed_month12'
                    ],
                ],

                [
                    'Month-12 follow-up coverage',
                    $this->percentage(
                        $followUp['follow_up_percentage']
                    ),
                ],

            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Interpretation and data protection
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->line(
            'Age is calculated on the report reference date.'
        );

        $this->line(
            'Archived patients are excluded.'
        );

        $this->line(
            'Future visits are included in overall study progress.'
        );

        $this->line(
            'Incomplete month-12 follow-up does not imply patient dropout.'
        );

        $this->line(
            'These are descriptive operational statistics, not validated clinical research outcomes.'
        );

        $this->info(
            'Read-only analytics completed. No database records changed.'
        );

        return self::SUCCESS;
    }
}