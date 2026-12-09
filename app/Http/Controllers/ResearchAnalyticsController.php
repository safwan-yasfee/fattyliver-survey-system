<?php

namespace App\Http\Controllers;

use App\Services\ResearchAnalyticsData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ResearchAnalyticsController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');

        $validated = $request->validate([
            'sex' => [
                'nullable',
                Rule::in([
                    'all',
                    'Male',
                    'Female',
                    'Other',
                ]),
            ],

            'residence' => [
                'nullable',
                Rule::in([
                    'all',
                    'Urban',
                    'Rural',
                ]),
            ],
        ]);

        $filters = [
            'sex' => $validated['sex'] ?? 'all',

            'residence' =>
                $validated['residence'] ?? 'all',
        ];

        $analytics =
            ResearchAnalyticsData::build($filters);

        return response()
            ->view(
                'research.analytics',
                compact(
                    'analytics',
                    'filters'
                )
            )
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }
}