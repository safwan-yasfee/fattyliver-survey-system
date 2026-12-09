<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClinicalDashboardData
{
    public static function build(Request $request): array
    {
        $filters = $request->validate([
            'patient_search' => ['nullable', 'string', 'max:255'],
            'patient_sort' => [
                'nullable',
                Rule::in(['patient_id', 'full_name', 'created_at']),
            ],
            'patient_direction' => [
                'nullable',
                Rule::in(['asc', 'desc']),
            ],
        ]);

        $search = trim($filters['patient_search'] ?? '');
        $sort = $filters['patient_sort'] ?? 'patient_id';
        $direction = $filters['patient_direction'] ?? 'desc';
        /*
|--------------------------------------------------------------------------
| Reusable dashboard date boundaries
|--------------------------------------------------------------------------
*/

        $dashboardDate = today();

        $todayDate = $dashboardDate->toDateString();

        $monthStart = $dashboardDate
            ->copy()
            ->startOfMonth()
            ->toDateString();

        $nextMonthStart = $dashboardDate
            ->copy()
            ->startOfMonth()
            ->addMonth()
            ->toDateString();

        $role = strtolower(
            trim((string) $request->user()->role?->name)
        );

        $showClinicalCharts = in_array(
            $role,
            ['admin', 'doctor'],
            true
        );

        // Patient's SoftDeletes scope excludes archived patients.
        $patientIds = Patient::query()->select('patient_id');

        $visits = Visit::query()
            ->whereIn('patient_id', clone $patientIds);

        $pendingVisits = (clone $visits)
            ->whereNull('visited_at')
            ->whereNotNull('due_date')
            ->where('due_date', '<=', $todayDate);

        $riskAvailable = Schema::hasColumn('patients', 'risk_level');

        $metrics = [
            'patients' => Patient::count(),

            // Actual assessment dates, not scheduling or data-entry dates.
            'visits_this_month' => (clone $visits)
                ->where(
                    'assessment_date',
                    '>=',
                    $monthStart
                )
                ->where(
                    'assessment_date',
                    '<',
                    $nextMonthStart
                )
                ->count(),

            // Only a recorded "high" classification is counted.
            'high_risk' => $riskAvailable
                ? Patient::where('risk_level', 'high')->count()
                : null,

            'pending_followups' => (clone $pendingVisits)->count(),
        ];

        $attentionVisits = (clone $pendingVisits)
            ->with('patient')
            ->orderBy('due_date')
            ->orderBy('visit_id')
            ->limit(5)
            ->get();

        $recentPatients = Patient::query()
            ->withMax('visits as last_visit_date', 'assessment_date')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('study_code', 'like', '%' . $search . '%')
                        ->orWhere('full_name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->orderBy($sort, $direction)
            ->when(
                $sort !== 'patient_id',
                fn($query) => $query->orderByDesc('patient_id')
            )
            ->paginate(8, ['*'], 'patients_page')
            ->withQueryString();

        $ageGroups = [
            'Under 18' => 0,
            '18–29' => 0,
            '30–39' => 0,
            '40–49' => 0,
            '50–59' => 0,
            '60+' => 0,
            'Not recorded' => 0,
        ];

        $genders = [
            'Male' => 0,
            'Female' => 0,
            'Other' => 0,
            'Not recorded' => 0,
        ];

        foreach (
            Patient::query()
                ->select(['patient_id', 'date_of_birth', 'sex'])
                ->lazyById(1000, 'patient_id') as $patient
        ) {
            $age = ClinicalCalculator::age(
                $patient->date_of_birth?->format('Y-m-d'),
                $todayDate
            );

            $ageGroup = match (true) {
                $age === null => 'Not recorded',
                $age < 18 => 'Under 18',
                $age < 30 => '18–29',
                $age < 40 => '30–39',
                $age < 50 => '40–49',
                $age < 60 => '50–59',
                default => '60+',
            };

            $ageGroups[$ageGroup]++;

            $gender = match (
            strtolower(trim((string) $patient->sex))
            ) {
                'male' => 'Male',
                'female' => 'Female',
                'other' => 'Other',
                default => 'Not recorded',
            };

            $genders[$gender]++;
        }

        $charts = [
            'ages' => [
                'labels' => array_keys($ageGroups),
                'values' => array_values($ageGroups),
            ],
            'genders' => [
                'labels' => array_keys($genders),
                'values' => array_values($genders),
            ],
            'fibrosis' => null,
            'enzymes' => null,
        ];

        if ($showClinicalCharts) {
            /*
             * One most recently ADDED imaging record per active patient.
             * This avoids counting a patient multiple times.
             */
            $latestImagingIds = DB::table('elastography_results as imaging')
                ->join(
                    'visits as imaging_visits',
                    'imaging_visits.visit_id',
                    '=',
                    'imaging.visit_id'
                )
                ->whereIn(
                    'imaging_visits.patient_id',
                    clone $patientIds
                )
                ->selectRaw('MAX(imaging.id)')
                ->groupBy('imaging_visits.patient_id');

            $fibrosisCounts = DB::table('elastography_results')
                ->whereIn('id', $latestImagingIds)
                ->selectRaw('UPPER(TRIM(fibrosis_stage)) AS stage')
                ->selectRaw('COUNT(*) AS total')
                ->groupByRaw('UPPER(TRIM(fibrosis_stage))')
                ->pluck('total', 'stage');

            $stages = ['F0', 'F1', 'F2', 'F3', 'F4'];

            $charts['fibrosis'] = [
                'labels' => $stages,
                'values' => array_map(
                    fn($stage) => (int) ($fibrosisCounts[$stage] ?? 0),
                    $stages
                ),
            ];

            $timePoints = [
                'baseline' => 'Baseline',
                'month_3' => '3 Months',
                'month_6' => '6 Months',
                'month_12' => '12 Months',
            ];

            $averages = DB::table('lab_results as results')
                ->join(
                    'lab_tests as tests',
                    'tests.id',
                    '=',
                    'results.lab_test_id'
                )
                ->join(
                    'visits',
                    'visits.visit_id',
                    '=',
                    'results.visit_id'
                )
                ->whereIn('visits.patient_id', clone $patientIds)
                ->whereIn('visits.time_point', array_keys($timePoints))
                ->whereIn('tests.test_code', ['ALT', 'AST'])
                ->where('results.result_value', '>', 0)
                ->whereNotNull('results.tested_at')
                ->whereRaw(
                    'LOWER(TRIM(results.unit)) IN (?, ?)',
                    ['u/l', 'iu/l']
                )
                ->select('visits.time_point', 'tests.test_code')
                ->selectRaw('AVG(results.result_value) AS average')
                ->selectRaw('COUNT(*) AS sample_count')
                ->groupBy('visits.time_point', 'tests.test_code')
                ->get()
                ->keyBy(
                    fn($row) => $row->time_point
                        . ':'
                        . strtoupper($row->test_code)
                );

            $charts['enzymes'] = [
                'labels' => array_values($timePoints),
            ];

            foreach (['ALT', 'AST'] as $code) {
                $values = [];
                $counts = [];

                foreach (array_keys($timePoints) as $timePoint) {
                    $result = $averages->get($timePoint . ':' . $code);

                    $values[] = $result
                        ? round((float) $result->average, 1)
                        : null;

                    $counts[] = $result
                        ? (int) $result->sample_count
                        : 0;
                }

                $charts['enzymes'][$code] = [
                    'values' => $values,
                    'counts' => $counts,
                ];
            }
        }

        /*
|--------------------------------------------------------------------------
| Optimized staff administration statistics
|--------------------------------------------------------------------------
*/

        $staffSummary = null;

        if ($role === 'admin') {

            $staffCounts = User::query()

                ->selectRaw(
                    'COUNT(
                CASE
                    WHEN status = ?
                    AND is_active = ?
                    THEN 1
                END
            ) AS active_count',
                    ['active', 1]
                )

                ->selectRaw(
                    'COUNT(
                CASE
                    WHEN status = ?
                    AND password_set_at IS NOT NULL
                    THEN 1
                END
            ) AS pending_count',
                    ['pending']
                )

                ->first();

            $staffSummary = [

                'active' => (int) (
                    $staffCounts?->active_count ?? 0
                ),

                'awaiting_approval' => (int) (
                    $staffCounts?->pending_count ?? 0
                ),

            ];
        }
        $openAlertCount = DB::table('clinical_alerts')
            ->where('status', 'open')
            ->whereIn('visit_id', (clone $visits)->select('visit_id'))
            ->count();

        return compact(
            'role',
            'showClinicalCharts',
            'metrics',
            'attentionVisits',
            'recentPatients',
            'charts',
            'staffSummary',
            'openAlertCount',
            'search',
            'sort',
            'direction'
        );
    }
}