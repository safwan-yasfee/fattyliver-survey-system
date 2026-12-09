<?php

namespace App\Http\Controllers;

use App\Services\StudyMonitoringData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StudyMonitoringController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');

        $validated = $request->validate([
            'filter' => [
                'nullable',

                Rule::in([
                    'attention',
                    'overdue',
                    'today',
                    'tomorrow',
                    'week',
                    'month',
                    'upcoming',
                    'all',
                ]),
            ],
        ]);

        $filter = $validated['filter']
            ?? 'attention';

        $summary = StudyMonitoringData::summary();

        $worklist = StudyMonitoringData::worklist(
            $filter
        )
            ->paginate(15)
            ->withQueryString();

        $today = StudyMonitoringData::today();

        return response()
            ->view(
                'dashboards.study-monitoring',
                compact(
                    'summary',
                    'worklist',
                    'today',
                    'filter'
                )
            )
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }
}