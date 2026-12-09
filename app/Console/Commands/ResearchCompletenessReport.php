<?php

namespace App\Console\Commands;

use App\Services\ResearchCompletenessData;
use App\Services\StudyMonitoringData;
use Illuminate\Console\Command;

class ResearchCompletenessReport extends Command
{
    protected $signature = 'study:completeness';

    protected $description =
        'Generate a read-only research data completeness report';

    private function formatPercentage(
        ?float $percentage
    ): string {

        return $percentage === null

            ? 'N/A'

            : number_format(
                $percentage,
                1
            ) . '%';
    }

    public function handle(): int
    {
        $summary =
            ResearchCompletenessData::summary();

        $modules =
            ResearchCompletenessData::moduleCoverage();

        $timePoints =
            ResearchCompletenessData::timePointCoverage();

        $quality =
            ResearchCompletenessData::qualityIndicators();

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
            'RESEARCH DATA COMPLETENESS REPORT'
        );

        $this->line(
            'Report date: ' .
            StudyMonitoringData::today()->toDateString()
        );

        $this->newLine();

        /*
        |--------------------------------------------------------------------------
        | Research study overview
        |--------------------------------------------------------------------------
        */

        $this->info('STUDY OVERVIEW');

        $this->table(

            ['Metric', 'Value'],

            [

                [
                    'Active patients',
                    $summary['active_patients'],
                ],

                [
                    'Expected study time points',
                    $summary['expected_visits'],
                ],

                [
                    'Scheduled visit records',
                    $summary['total_visits'],
                ],

                [
                    'Completed visit records',
                    $summary['completed_visits'],
                ],

                [
                    'Pending visit records',
                    $summary['pending_visits'],
                ],

                [
                    'Unscheduled study time points',
                    $summary['unscheduled_time_points'],
                ],

                [
                    'Patients completing all four visits',
                    $summary['fully_completed_patients'],
                ],

                [
                    'Scheduling coverage',
                    $this->formatPercentage(
                        $summary['scheduling_percentage']
                    ),
                ],

                [
                    'Study completion coverage',
                    $this->formatPercentage(
                        $summary['completion_percentage']
                    ),
                ],

            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Study time-point coverage
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('STUDY TIME-POINT COVERAGE');

        $timePointRows = [];

        foreach ($timePoints as $item) {

            $timePointRows[] = [

                $item['label'],

                $item['expected'],

                $item['scheduled'],

                $item['completed'],

                $item['unscheduled'],

                $this->formatPercentage(
                    $item['completion_percentage']
                ),

            ];

        }

        $this->table(

            [
                'Time Point',
                'Expected',
                'Scheduled',
                'Completed',
                'Unscheduled',
                'Completion',
            ],

            $timePointRows

        );

        /*
        |--------------------------------------------------------------------------
        | Clinical module record coverage
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            'CLINICAL MODULE COVERAGE — COMPLETED VISITS'
        );

        $moduleRows = [];

        foreach ($modules as $module) {

            $moduleRows[] = [

                $module['label'],

                $module['completed_visits'],

                $module['recorded'],

                $module['without_record'],

                $this->formatPercentage(
                    $module['percentage']
                ),

            ];

        }

        $this->table(

            [
                'Module',
                'Completed Visits',
                'Recorded',
                'Without Record',
                'Coverage',
            ],

            $moduleRows

        );

        if ($summary['completed_visits'] === 0) {

            $this->warn(
                'No completed visits are available for module coverage assessment.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Research data quality indicators
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('DATA QUALITY INDICATORS');

        $this->table(

            ['Review Item', 'Count'],

            [

                [
                    'Patients without baseline visits',
                    $quality['missing_baseline'],
                ],

                [
                    'Duplicate patient/time-point groups',
                    $quality['duplicate_visits'],
                ],

                [
                    'Pending visits without original due dates',
                    $quality['missing_due_dates'],
                ],

                [
                    'Completed visits without assessment dates',
                    $quality['missing_assessment'],
                ],

                [
                    'Completed visits without vitals records',
                    $quality['missing_vitals'],
                ],

                [
                    'Completed visits without safety records',
                    $quality['missing_safety'],
                ],

            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Interpretation notes
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->line(
            'Coverage indicates record presence, not clinical validity.'
        );

        $this->line(
            'Some modules may not be applicable to every visit.'
        );

        $this->line(
            'Future study time points are included in study progress.'
        );

        $this->line(
            'N/A indicates that no denominator is available.'
        );

        $this->info(
            'Read-only report completed. No database records changed.'
        );

        return self::SUCCESS;
    }
}