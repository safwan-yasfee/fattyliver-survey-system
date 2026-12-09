<?php

namespace App\Http\Controllers;

use App\Services\StudyMonitoringData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class StudyReminderController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');

        $validated = $request->validate([
            'from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $from = $validated['from'] ?? null;

        $to = $validated['to'] ?? null;

        if ($from && $to && $from > $to) {

            throw \Illuminate\Validation\ValidationException::withMessages([
                'to' => app()->getLocale() === 'bn'
                    ? 'শেষ তারিখ শুরুর তারিখের আগে হতে পারবে না।'
                    : 'The end date must not be before the start date.',
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Reminder history
        |--------------------------------------------------------------------------
        */

        $query = DB::table('study_reminders');

        if ($from) {

            $query->where(
                'reminder_date',
                '>=',
                $from
            );

        }

        if ($to) {

            $query->where(
                'reminder_date',
                '<=',
                $to
            );

        }

        $reminders = $query
            ->orderByDesc('reminder_date')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Current live appointment counts
        |--------------------------------------------------------------------------
        */

        $liveCounts =
            StudyMonitoringData::notificationCounts();

        $today = StudyMonitoringData::today();

        /*
        |--------------------------------------------------------------------------
        | Latest saved reminder
        |--------------------------------------------------------------------------
        */

        $latestReminder = DB::table('study_reminders')
            ->orderByDesc('reminder_date')
            ->first();

        $generatedToday = DB::table('study_reminders')
            ->where(
                'reminder_date',
                $today->toDateString()
            )
            ->exists();

        return response()
            ->view(
                'dashboards.reminder-history',
                compact(
                    'reminders',
                    'liveCounts',
                    'latestReminder',
                    'generatedToday',
                    'today',
                    'from',
                    'to'
                )
            )
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }
}