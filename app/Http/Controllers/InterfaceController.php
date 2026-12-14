<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Services\ClinicalCalculator;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Services\PatientProgressComparison;

class InterfaceController extends Controller
{
    private const TIME_POINTS = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    public function clinical(Request $request): View
    {
        Gate::authorize('view-patient-records');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'risk' => [
                'nullable',
                Rule::in(['normal', 'moderate', 'high']),
            ],
            'appointments' => [
                'nullable',
                Rule::in(['today']),
            ],
        ]);

        $q = trim($filters['q'] ?? '');
        $risk = $filters['risk'] ?? '';
        $appointments = $filters['appointments'] ?? '';

        $riskAvailable = Schema::hasColumn(
            'patients',
            'risk_level'
        );

        $pendingToday = function ($query) {
            $query
                ->whereDate('due_date', today())
                ->whereNull('visited_at')
                ->where(function ($query) {
                    $query->whereNull('attendance_status')
                        ->orWhere('attendance_status', '!=', 'missed');
                });
        };

        $query = Patient::query()
            ->with('visits.elastographyResult');

        if ($q !== '') {
            $query->where(function ($query) use ($q) {
                $query->where('full_name', 'like', "%{$q}%")
                    ->orWhere('study_code', 'like', "%{$q}%");
            });
        }

        if ($risk !== '') {
            if ($riskAvailable) {
                $query->where('risk_level', $risk);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($appointments === 'today') {
            $query->whereHas('visits', $pendingToday);
        }

        $patients = $query
            ->orderByDesc('patient_id')
            ->paginate(15)
            ->withQueryString()
            ->through(function (Patient $patient) {

                $latest = $this->latestAttended($patient->visits);

                return [
                    'id' => $patient->patient_id,
                    'study_code' => $patient->study_code,
                    'name' => $patient->full_name,
                    'age' => $this->age($patient),
                    'gender' => $patient->sex,
                    'stage' => $this->latestStage($patient->visits),
                    'risk' => $this->risk($patient),
                    'last_visit' => $latest?->visited_at,
                ];
            });

        $activeVisits = Visit::query()->whereIn(
            'patient_id',
            Patient::query()->select('patient_id')
        );

        $stats = [
            'patients' => Patient::count(),

            'visits_this_month' => (clone $activeVisits)
                ->whereBetween('assessment_date', [
                    today()->startOfMonth()->toDateString(),
                    today()->endOfMonth()->toDateString(),
                ])
                ->count(),

            'high' => $riskAvailable
                ? Patient::where('risk_level', 'high')->count()
                : null,

            'today' => (clone $activeVisits)
                ->where($pendingToday)
                ->count(),
        ];

        return view('clinical.index', compact(
            'patients',
            'stats',
            'q',
            'risk',
            'appointments',
            'riskAvailable'
        ));
    }

    public function patient(
        Request $request,
        Patient $patient
    ): View {

        Gate::authorize('view-patient-records');

        $patient->load([
            'visits.vitals',
            'visits.labResults.labTest',
            'visits.elastographyResult',
        ]);

        $visits = $patient->visits;
        $latest = $this->latestAttended($visits);

        $weight = $latest?->vitals?->weight_kg;
        $height = $latest?->vitals?->height_cm;

        $bmi = null;

        if (
            is_numeric($weight) &&
            is_numeric($height) &&
            $weight > 0 &&
            $height > 0
        ) {
            $bmi = round(
                $weight / (($height / 100) ** 2),
                1
            );
        }

        $labs = ($latest?->labResults ?? collect())
            ->map(function ($lab) {
                return [
                    'name' => $lab->labTest?->name
                        ?? 'Unknown test',

                    'result' => $lab->result_value
                        ?? $lab->result_text,

                    'unit' => $lab->unit,

                    'upper_limit' => $lab->reference_upper_limit,

                    'tested_at' => $lab->tested_at,
                ];
            });

        $chartData = [
            'labels' => array_values(self::TIME_POINTS),
            'alt' => [],
            'ast' => [],
        ];

        $timeline = collect();

        foreach (self::TIME_POINTS as $key => $label) {

            $pointVisits = $visits->where('time_point', $key);

            $visit = $this->latestAttended($pointVisits)
                ?? $pointVisits->sortByDesc('visit_id')->first();

            $chartData['alt'][] = $visit?->visited_at
                ? $this->enzyme($visit, 'ALT')
                : null;

            $chartData['ast'][] = $visit?->visited_at
                ? $this->enzyme($visit, 'AST')
                : null;

            $status = match (true) {
                $visit === null => 'Not scheduled',

                strtolower((string) $visit->attendance_status)
                === 'missed' => 'Missed',

                $visit->visited_at !== null => 'Completed',

                $visit->due_date === null => 'Not recorded',

                $visit->due_date->lte(today()) => 'Due',

                default => 'Upcoming',
            };

            $timeline->push([
                'id' => $visit?->visit_id,
                'label' => $label,
                'date' => $visit?->visited_at ?? $visit?->due_date,
                'status' => $status,
            ]);
        }

        $summary = [
            'age' => $this->age($patient),
            'bmi' => $bmi,
            'stage' => $this->latestStage($visits),
            'risk' => $this->risk($patient),
            'latest_alt' => $latest
                ? $this->enzyme($latest, 'ALT')
                : null,
            'last_visit' => $latest?->visited_at,
        ];

        $showClinicalCharts = in_array(
            strtolower(trim(
                (string) $request->user()->role?->name
            )),
            ['admin', 'doctor'],
            true
        );
        $progressComparison = $showClinicalCharts
            ? PatientProgressComparison::build($visits)
            : null;

        return view('clinical.show', compact(
            'patient',
            'summary',
            'labs',
            'chartData',
            'timeline',
            'showClinicalCharts',
            'progressComparison'
        ));
    }

    private function age(Patient $patient): ?int
    {
        return ClinicalCalculator::age(
            $patient->date_of_birth?->format('Y-m-d'),
            today()->toDateString()
        );
    }

    private function latestAttended(Collection $visits): ?Visit
    {
        return $visits
            ->filter(fn($visit) => $visit->visited_at !== null)
            ->sortByDesc(
                fn($visit) => $visit->visited_at->getTimestamp()
            )
            ->first();
    }

    private function risk(Patient $patient): ?string
    {
        $risk = strtolower(trim(
            (string) ($patient->getAttributes()['risk_level'] ?? '')
        ));

        return in_array(
            $risk,
            ['normal', 'moderate', 'high'],
            true
        ) ? $risk : null;
    }

    private function latestStage(Collection $visits): ?string
    {
        $attended = $visits
            ->filter(fn($visit) => $visit->visited_at !== null)
            ->sortByDesc(
                fn($visit) => $visit->visited_at->getTimestamp()
            );

        foreach ($attended as $visit) {

            $stage = strtoupper(trim(
                (string) $visit->elastographyResult?->fibrosis_stage
            ));

            if (in_array($stage, ['F0', 'F1', 'F2', 'F3', 'F4'], true)) {
                return $stage;
            }
        }

        return null;
    }

    private function enzyme(Visit $visit, string $code): ?float
    {
        $result = $visit->labResults
            ->filter(function ($lab) use ($code) {
                return strtoupper(
                    (string) $lab->labTest?->test_code
                ) === $code
                    && is_numeric($lab->result_value)
                    && $lab->result_value > 0
                    && $lab->tested_at !== null
                    && in_array(
                        strtolower(trim((string) $lab->unit)),
                        ['u/l', 'iu/l'],
                        true
                    );
            })
            ->sortByDesc('tested_at')
            ->first();

        return $result
            ? (float) $result->result_value
            : null;
    }

    public function research(): RedirectResponse
    {
        Gate::authorize('view-patient-records');

        return redirect()
            ->route('dashboard.research');
    }

    public function csv(
        Request $request
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        return redirect()->route(
            'dashboard.research.patients.export-detailed',
            $request->only([
                'search',
                'eligibility',
                'consent',
            ])
        );
    }

    public function pdf()
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        abort(
            503,
            'New research report integration is pending.'
        );
    }
}
