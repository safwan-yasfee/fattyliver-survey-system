<?php

namespace App\Http\Controllers;
use App\Support\StudyAudit;
use App\Models\Patient;
use App\Services\ResearchVisitExport;
use App\Services\VisitCalculations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResearchPatientController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('view-patient-records');

        $filters = $this->validatedFilters($request);



        $patients = $this->filteredPatients($filters)
            ->orderByDesc('patient_id')
            ->paginate(15)
            ->withQueryString();

        return view('research.patients', [
            'patients' => $patients,
            'search' => $filters['search'],
            'eligibility' => $filters['eligibility'],
            'consent' => $filters['consent'],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        $filters = $this->validatedFilters($request);
        StudyAudit::activity(
            'export_research_csv',
            'ResearchPatient'
        );

        return response()->streamDownload(
            function () use ($filters): void {
                $output = fopen('php://output', 'w');

                if ($output === false) {
                    throw new \RuntimeException(
                        'Unable to open the CSV output stream.'
                    );
                }

                try {
                    fputcsv($output, [
                        'study_code',
                        'eligibility_status',
                        'consent_status',
                        'consent_version',
                        'completed_visits',
                    ], ',', '"', '');

                    // Export every matching patient, across all pages.
                    $patients = $this->filteredPatients($filters)
                        ->lazyById(500, 'patient_id');

                    foreach ($patients as $patient) {
                        $review = $patient->latestEligibilityReview;
                        $latestConsent = $patient->latestConsent;

                        $eligibilityStatus = $review
                            ? ($review->status ?? 'unknown')
                            : 'unreviewed';

                        if (!$latestConsent || !$latestConsent->signed_at) {
                            $consentStatus = 'not_recorded';
                        } elseif ($latestConsent->withdrawn_at) {
                            $consentStatus = 'withdrawn';
                        } else {
                            $consentStatus = 'signed';
                        }

                        $versionCode = (string) (
                            $latestConsent?->consentVersion?->version_code
                            ?? ''
                        );

                        fputcsv($output, [
                            $this->csvSafe((string) $patient->study_code),
                            $this->csvSafe($eligibilityStatus),
                            $this->csvSafe($consentStatus),
                            $this->csvSafe($versionCode),
                            (int) $patient->completed_visits_count,
                        ], ',', '"', '');
                    }
                } finally {
                    fclose($output);
                }
            },
            'research-patients.csv',
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]
        );
    }


    public function scores(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        $visits = $patient->visits()
            ->whereIn('time_point', ['baseline', 'month_12'])
            ->with([
                'vitals',
                'labResults.labTest',
                'recordedFibrosisScore',
            ])
            ->get()
            ->keyBy('time_point');

        $baselineVisit = $visits->get('baseline');
        $month12Visit = $visits->get('month_12');

        $baseline = $baselineVisit
            ? VisitCalculations::forVisit($patient, $baselineVisit)
            : [];

        $month12 = $month12Visit
            ? VisitCalculations::forVisit($patient, $month12Visit)
            : [];

        $rows = [];

        foreach ([
            'fib4' => ['FIB-4', 2],
            'apri' => ['APRI', 2],
            'nfs' => ['NFS', 3],
        ] as $key => [$label, $precision]) {
            $rows[] = [
                'label' => $label,
                'precision' => $precision,
                'baseline' => $baseline[$key] ?? null,
                'month12' => $month12[$key] ?? null,
                'baseline_date' => $baseline[$key . '_date'] ?? null,
                'month12_date' => $month12[$key . '_date'] ?? null,
                'baseline_note' => $baseline[$key . '_message']
                    ?? 'Baseline visit not scheduled.',
                'month12_note' => $month12[$key . '_message']
                    ?? '12-month visit not scheduled.',
                'method' => 'Calculated',
            ];
        }

        $baselineFast = $baselineVisit?->recordedFibrosisScore;
        $month12Fast = $month12Visit?->recordedFibrosisScore;

        $rows[] = [
            'label' => 'FAST',
            'precision' => 5,
            'baseline' => $baselineFast?->fast_score,
            'month12' => $month12Fast?->fast_score,
            'baseline_date' =>
                $baselineFast?->fast_assessment_date?->format('Y-m-d'),
            'month12_date' =>
                $month12Fast?->fast_assessment_date?->format('Y-m-d'),
            'baseline_note' => $baselineFast?->fast_source
                ?? 'No externally reported score recorded.',
            'month12_note' => $month12Fast?->fast_source
                ?? 'No externally reported score recorded.',
            'method' => 'Externally reported',
        ];

        $rows = collect($rows)->map(function (array $row): array {
            $row['difference'] = null;
            $row['comparison_note'] = 'Both scores are required.';

            $before = $row['baseline'];
            $after = $row['month12'];

            if (
                is_numeric($before) &&
                is_numeric($after) &&
                is_finite((float) $before) &&
                is_finite((float) $after)
            ) {
                if (
                    !$row['baseline_date'] ||
                    !$row['month12_date']
                ) {
                    $row['comparison_note'] =
                        'Both score dates are required.';
                } elseif ($row['month12_date'] < $row['baseline_date']) {
                    $row['comparison_note'] =
                        'Review dates: follow-up precedes baseline.';
                } else {
                    $row['difference'] = round(
                        (float) $after - (float) $before,
                        $row['precision']
                    );

                    $row['comparison_note'] = '';
                }
            }

            return $row;
        });

        return view('research.score-comparison', compact(
            'patient',
            'baselineVisit',
            'month12Visit',
            'rows'
        ));
    }

    public function exportDetailed(
        Request $request
    ): StreamedResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        $filters = $this->validatedFilters($request);
        $exportedAt = now()->toIso8601String();

        StudyAudit::activity(
            'export_research_detailed_csv',
            'ResearchVisit'
        );

        return response()->streamDownload(
            function () use ($filters, $exportedAt): void {
                $output = fopen('php://output', 'w');

                if ($output === false) {
                    throw new \RuntimeException(
                        'Unable to open the CSV output stream.'
                    );
                }

                try {
                    // Helps spreadsheet applications recognize UTF-8.
                    fwrite($output, "\xEF\xBB\xBF");

                    $columns = ResearchVisitExport::columns();

                    fputcsv($output, $columns, ',', '"', '');

                    $patients = $this->filteredPatients($filters)
                        ->with([
                            'medicalHistory',
                            'lifestyleProfile',

                            'visits' => function ($query): void {
                                $query->whereIn('time_point', [
                                    'baseline',
                                    'month_3',
                                    'month_6',
                                    'month_12',
                                ])->orderBy('visit_id');
                            },

                            'visits.vitals',
                            'visits.labResults.labTest',
                            'visits.elastographyResult',
                            'visits.recordedFibrosisScore',
                            'visits.safetyAssessment',
                            'visits.adverseEvents',
                            'visits.dietPlan',
                            'visits.treatments.adherence',
                        ])
                        ->lazyById(100, 'patient_id');

                    foreach ($patients as $patient) {
                        foreach ($patient->visits as $visit) {
                            $row = ResearchVisitExport::row(
                                $patient,
                                $visit,
                                $exportedAt
                            );

                            $cells = [];

                            foreach ($columns as $column) {
                                $value = $row[$column] ?? null;

                                // Keep real numeric values numeric,
                                // including negative NFS values and zero.
                                $cells[] = is_string($value)
                                    ? $this->csvSafe($value)
                                    : $value;
                            }

                            fputcsv($output, $cells, ',', '"', '');
                        }
                    }
                } finally {
                    fclose($output);
                }
            },
            'research-visit-details.csv',
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    private function validatedFilters(Request $request): array
    {
        $data = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:30',
            ],
            'eligibility' => [
                'nullable',
                Rule::in([
                    'all',
                    'eligible',
                    'pending',
                    'not_eligible',
                    'unreviewed',
                ]),
            ],
            'consent' => [
                'nullable',
                Rule::in([
                    'all',
                    'signed',
                    'withdrawn',
                    'not_recorded',
                ]),
            ],
        ]);

        return [
            'search' => trim($data['search'] ?? ''),
            'eligibility' => $data['eligibility'] ?? 'all',
            'consent' => $data['consent'] ?? 'all',
        ];
    }

    private function filteredPatients(array $filters): Builder
    {
        $query = Patient::query()
            ->with([
                'latestEligibilityReview',
                'latestConsent.consentVersion',
            ])
            ->withCount([
                'visits as completed_visits_count' => function (Builder $query): void {
                    $query->whereIn('time_point', [
                        'baseline',
                        'month_3',
                        'month_6',
                        'month_12',
                    ])->whereNotNull('visited_at');
                },
            ]);

        // Patient's SoftDeletes trait excludes archived records.
        if ($filters['search'] !== '') {
            $query->where(
                'study_code',
                'like',
                '%' . $filters['search'] . '%'
            );
        }

        if ($filters['eligibility'] === 'unreviewed') {
            $query->whereDoesntHave('eligibilityReviews');
        } elseif ($filters['eligibility'] !== 'all') {
            $query->whereHas(
                'latestEligibilityReview',
                function (Builder $query) use ($filters): void {
                    $query->where(
                        'status',
                        $filters['eligibility']
                    );
                }
            );
        }

        if ($filters['consent'] === 'signed') {
            $query->whereHas(
                'latestConsent',
                function (Builder $query): void {
                    $query->whereNotNull('signed_at')
                        ->whereNull('withdrawn_at');
                }
            );
        } elseif ($filters['consent'] === 'withdrawn') {
            $query->whereHas(
                'latestConsent',
                function (Builder $query): void {
                    $query->whereNotNull('signed_at')
                        ->whereNotNull('withdrawn_at');
                }
            );
        } elseif ($filters['consent'] === 'not_recorded') {
            $query->whereDoesntHave(
                'latestConsent',
                function (Builder $query): void {
                    $query->whereNotNull('signed_at');
                }
            );
        }

        return $query;
    }

    private function csvSafe(string $value): string
    {
        // Check for spreadsheet formulas, including leading
        // whitespace, control characters or UTF-8 BOMs.
        $candidate = str_replace("\xEF\xBB\xBF", '', $value);

        if (preg_match('/^[\x00-\x20\x7F]*[=+\-@]/', $candidate) === 1) {
            return "'" . $value;
        }

        return $value;
    }
}