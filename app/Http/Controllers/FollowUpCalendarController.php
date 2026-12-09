<?php

namespace App\Http\Controllers;

use App\Services\StudyMonitoringData;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class FollowUpCalendarController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');

        $validated = $request->validate([

            'month' => [
                'nullable',
                'date_format:Y-m',
            ],

            'day' => [
                'nullable',
                'date_format:Y-m-d',
            ],

        ]);

        $today = StudyMonitoringData::today();

        $month = CarbonImmutable::createFromFormat(
            '!Y-m',
            $validated['month']
                ?? $today->format('Y-m'),
            'Asia/Dhaka'
        );

        $monthStart = $month->startOfMonth();

        $monthEnd = $month->endOfMonth();

        $selectedDate = isset($validated['day'])

            ? CarbonImmutable::parse(
                $validated['day'],
                'Asia/Dhaka'
            )->startOfDay()

            : (
                $month->isSameMonth($today)
                    ? $today
                    : $monthStart
            );

        if (!$selectedDate->isSameMonth($month)) {

            $selectedDate = $monthStart;

        }

        $dateExpression =
            StudyMonitoringData::APPOINTMENT_DATE;

        /*
        |--------------------------------------------------------------------------
        | Monthly appointment counts
        |--------------------------------------------------------------------------
        */

        $dailyCounts = StudyMonitoringData::worklist('all')
            ->reorder()
            ->select([])
            ->selectRaw(
                $dateExpression .
                ' AS visit_date, COUNT(*) AS total'
            )
            ->whereBetween(
                DB::raw($dateExpression),
                [
                    $monthStart->toDateString(),
                    $monthEnd->toDateString(),
                ]
            )
            ->groupByRaw($dateExpression)
            ->get()
            ->pluck('total', 'visit_date');

        $monthlyTotal = (int) $dailyCounts->sum();

        $monthlyOverdue = 0;

        foreach ($dailyCounts as $date => $count) {

            if ($date < $today->toDateString()) {

                $monthlyOverdue += (int) $count;

            }
        }

        /*
        |--------------------------------------------------------------------------
        | Calendar grid
        |--------------------------------------------------------------------------
        */

        $gridStart = $monthStart->startOfWeek(
            CarbonInterface::MONDAY
        );

        $calendarDays = [];

        for ($i = 0; $i < 42; $i++) {

            $date = $gridStart->addDays($i);

            $dateKey = $date->toDateString();

            $calendarDays[] = [

                'date' => $date,

                'in_month' =>
                    $date->isSameMonth($month),

                'is_today' =>
                    $date->isSameDay($today),

                'is_selected' =>
                    $date->isSameDay($selectedDate),

                'is_overdue' =>
                    $date->lessThan($today),

                'total' =>
                    (int) ($dailyCounts[$dateKey] ?? 0),

            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Selected appointment date
        |--------------------------------------------------------------------------
        */

        $visits = StudyMonitoringData::worklist('all')
            ->where(
                DB::raw($dateExpression),
                $selectedDate->toDateString()
            )
            ->paginate(15)
            ->withQueryString();

        return response()
            ->view(
                'dashboards.follow-up-calendar',
                [
                    'today' => $today,

                    'month' => $month,

                    'selectedDate' => $selectedDate,

                    'calendarDays' => $calendarDays,

                    'monthlyTotal' => $monthlyTotal,

                    'monthlyOverdue' => $monthlyOverdue,

                    'visits' => $visits,
                ]
            )
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }
}