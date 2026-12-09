<?php

namespace App\Console\Commands;

use App\Services\StudyMonitoringData;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateStudyReminders extends Command
{
    protected $signature = 'study:reminders
        {--preview : Display reminder counts without saving}';

    protected $description =
        'Generate a daily internal study follow-up reminder summary';

    public function handle(): int
    {
        $today = StudyMonitoringData::today();

        $reminderDate = $today->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Retrieve current appointment counts
        |--------------------------------------------------------------------------
        */

        $counts = StudyMonitoringData::notificationCounts();

        $overdue = (int) $counts['overdue'];

        $upcoming = (int) $counts['upcoming'];

        $total = (int) $counts['total'];

        /*
        |--------------------------------------------------------------------------
        | Display reminder summary
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            'FATTY LIVER RESEARCH & MANAGEMENT SYSTEM'
        );

        $this->info('DAILY STUDY REMINDER');

        $this->line(
            'Reminder date: ' . $reminderDate
        );

        $this->line(
            'Timezone: Asia/Dhaka'
        );

        $this->newLine();

        $this->table(

            ['Reminder category', 'Total'],

            [
                ['Overdue appointments', $overdue],

                ['Upcoming within 30 days', $upcoming],

                ['Total requiring attention', $total],
            ]

        );

        /*
        |--------------------------------------------------------------------------
        | Read-only preview
        |--------------------------------------------------------------------------
        */

        if ($this->option('preview')) {

            $this->info(
                'Preview completed. No reminder records created.'
            );

            return self::SUCCESS;

        }

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate daily reminders
        |--------------------------------------------------------------------------
        */

        $existingReminder = DB::table('study_reminders')
            ->where('reminder_date', $reminderDate)
            ->first();

        if ($existingReminder) {

            $this->warn(
                'A reminder summary already exists for this date.'
            );

            $this->line(
                'The original daily reminder has been preserved.'
            );

            return self::SUCCESS;

        }

        /*
        |--------------------------------------------------------------------------
        | Store the daily reminder snapshot
        |--------------------------------------------------------------------------
        */

        $inserted = DB::table('study_reminders')
            ->insertOrIgnore([

                'reminder_date' => $reminderDate,

                'overdue_count' => $overdue,

                'upcoming_count' => $upcoming,

                'total_count' => $total,

                'generated_at' =>
                    CarbonImmutable::now('UTC')
                        ->toDateTimeString(),

            ]);

        if ($inserted === 0) {

            $exists = DB::table('study_reminders')
                ->where('reminder_date', $reminderDate)
                ->exists();

            if (!$exists) {

                $this->error(
                    'Unable to save the daily reminder.'
                );

                return self::FAILURE;

            }

            $this->warn(
                'A daily reminder has already been generated.'
            );

            return self::SUCCESS;

        }

        /*
        |--------------------------------------------------------------------------
        | Completion message
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            'Daily reminder summary saved successfully.'
        );

        if ($total > 0) {

            $this->warn(
                $total . ' appointment(s) require staff attention.'
            );

        } else {

            $this->info(
                'No overdue or upcoming appointments within 30 days.'
            );

        }

        $this->line(
            'No patient records changed.'
        );

        $this->line(
            'No external messages sent.'
        );

        return self::SUCCESS;
    }
}