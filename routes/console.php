<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Automated Study Follow-up Reminders
|--------------------------------------------------------------------------
*/

\Illuminate\Support\Facades\Schedule::command('study:reminders')
    ->dailyAt('08:00')
    ->timezone('Asia/Dhaka')
    ->withoutOverlapping(10);

    /*
|--------------------------------------------------------------------------
| Automated Encrypted Database Backup
|--------------------------------------------------------------------------
|
| The backup key is stored outside the Laravel project.
| Scheduling is enabled through an external environment variable.
|
*/

$backupKeyFile = getenv('STUDY_BACKUP_KEY_FILE');

if (
    is_string($backupKeyFile)
    && $backupKeyFile !== ''
) {

    \Illuminate\Support\Facades\Schedule::command(

        'study:backup',

        [
            '--key-file' => $backupKeyFile,
        ]

    )

        ->dailyAt('02:00')

        ->timezone('Asia/Dhaka')

        ->withoutOverlapping(60)

        ->name('study-database-backup');

}
