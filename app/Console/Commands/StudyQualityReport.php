<?php

namespace App\Console\Commands;

use App\Services\StudyMonitoringData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class StudyQualityReport extends Command
{
    protected $signature = 'study:quality';

    protected $description =
        'Generate a read-only study data quality and follow-up report';

    public function handle(): int
    {
        $today = StudyMonitoringData::today();

        $summary = StudyMonitoringData::summary();

        $this->newLine();

        $this->info(
            'FATTY LIVER RESEARCH & MANAGEMENT SYSTEM'
        );

        $this->line(
            'Report date: ' . $today->toDateString()
        );

        $this->line(
            'Database: ' .
            DB::connection()->getDatabaseName()
        );

        $this->newLine();

        $this->info('STUDY OVERVIEW');

        $this->table(
            ['Metric', 'Total'],
            [
                ['Active patients', $summary['active_patients']],
                ['Total active patient visits', $summary['total_visits']],
                ['Completed visits', $summary['completed_visits']],
            ]
        );

        $this->info('FOLLOW-UP MONITORING');

        $this->table(
            ['Schedule', 'Total'],
            [
                ['Overdue visits', $summary['overdue']],
                ['Due today', $summary['due_today']],
                ['Due tomorrow', $summary['due_tomorrow']],
                ['Due in 2-7 days', $summary['due_2_to_7']],
                ['Due in 8-30 days', $summary['due_8_to_30']],
            ]
        );

        $this->info('DATA QUALITY MONITORING');

        $this->table(
            ['Review item', 'Total'],
            [
                ['Patients without baseline visits', $summary['missing_baseline']],
                ['Duplicate patient/time-point groups', $summary['duplicate_visits']],
                ['Pending visits without due dates', $summary['missing_due_dates']],
                ['Completed visits without assessment dates', $summary['missing_assessment']],
                ['Completed visits without vitals records', $summary['missing_vitals']],
                ['Completed visits without safety records', $summary['missing_safety']],
            ]
        );

        if ($summary['completed_visits'] === 0) {
            $this->comment(
                'No completed visits are available for completed-record quality checks.'
            );
        }

        $this->newLine();

        $this->comment(
            'Review flagged records before making corrections.'
        );

        $this->info(
            'Read-only report completed. No database records changed.'
        );

        return self::SUCCESS;
    }
}