<?php

namespace App\Support;

use App\Models\Patient;
use App\Services\VisitCalculations;

class StudyUiData
{
    public const POINTS = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    public static function scoreRows(Patient $patient): array
    {
        $visits = $patient->visits()
            ->with([
                'vitals',
                'labResults.labTest',
                'recordedFibrosisScore',
            ])
            ->get()
            ->keyBy('time_point');

        $rows = [];

        foreach (self::POINTS as $point => $label) {
            $visit = $visits->get($point);

            $calc = $visit
                ? VisitCalculations::forVisit($patient, $visit)
                : [];

            $fast = $visit?->recordedFibrosisScore;

            $rows[] = [
                'point' => $point,
                'label' => $label,
                'visit' => $visit,
                'calc' => $calc,

                'scores' => [
                    'fib4' => self::score(
                        'FIB-4',
                        $calc['fib4'] ?? null,
                        $calc['fib4_message'] ?? 'No visit data available.',
                        $calc['fib4_date'] ?? null
                    ),

                    'apri' => self::score(
                        'APRI',
                        $calc['apri'] ?? null,
                        $calc['apri_message'] ?? 'No visit data available.',
                        $calc['apri_date'] ?? null
                    ),

                    'nfs' => self::score(
                        'NFS',
                        $calc['nfs'] ?? null,
                        $calc['nfs_message'] ?? 'No visit data available.',
                        $calc['nfs_date'] ?? null
                    ),

                    'fast' => self::score(
                        'FAST',
                        in_array($point, ['baseline', 'month_12'], true)
                            ? $fast?->fast_score
                            : null,
                        in_array($point, ['baseline', 'month_12'], true)
                            ? 'Externally calculated and recorded score.'
                            : 'Not scheduled for this time point.',
                        in_array($point, ['baseline', 'month_12'], true)
                            ? $fast?->fast_assessment_date?->format('Y-m-d')
                            : null
                    ),
                ],
            ];
        }

        return $rows;
    }

    private static function score(
        string $label,
        mixed $value,
        string $message,
        ?string $date
    ): array {
        return [
            'label' => $label,
            'value' => is_numeric($value) ? (float) $value : null,
            'message' => $message,
            'date' => $date,
        ];
    }

    public static function chartSeries(array $rows): array
    {
        $series = [
            'labels' => array_column($rows, 'label'),
        ];

        foreach (['fib4', 'apri', 'nfs', 'fast'] as $key) {
            $series[$key] = array_map(
                fn ($row) => $row['scores'][$key]['value'],
                $rows
            );
        }

        return $series;
    }
}