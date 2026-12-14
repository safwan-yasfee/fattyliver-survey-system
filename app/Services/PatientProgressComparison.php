<?php

namespace App\Services;

use Illuminate\Support\Collection;

class PatientProgressComparison
{
    private const POINTS = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    public static function build(Collection $visits): array
    {
        $points = array_keys(self::POINTS);

        $rows = [];

        $selected = [];

        foreach ($points as $point) {

            $selected[$point] = $visits
                ->where('time_point', $point)
                ->filter(fn ($visit) =>
                    $visit->visited_at !== null &&
                    strtolower((string) $visit->attendance_status)
                        !== 'missed'
                )
                ->sortByDesc('visited_at')
                ->first();
        }

        $measurements = [
            'weight_kg' => ['Weight', 'kg'],
            'height_cm' => ['Height', 'cm'],
            'waist_cm' => ['Waist circumference', 'cm'],
            'systolic_bp' => ['Systolic BP', 'mmHg'],
            'diastolic_bp' => ['Diastolic BP', 'mmHg'],
            'heart_rate' => ['Heart rate', 'bpm'],
            'bmi' => ['BMI', 'kg/m²'],
        ];

        foreach ($measurements as $field => [$label, $unit]) {

            $row = [
                'key' => $field,
                'label' => $label,
                'category' => 'Vitals',
                'values' => [],
            ];

            foreach ($selected as $point => $visit) {

                $vitals = $visit?->vitals;

                $value = $field === 'bmi'
                    ? ClinicalCalculator::bmi(
                        $vitals?->weight_kg,
                        $vitals?->height_cm
                    )
                    : $vitals?->{$field};

                $row['values'][$point] = [
                    'value' => is_numeric($value)
                        ? (float) $value
                        : null,
                    'unit' => $unit,
                ];
            }

            $rows[$field] = $row;
        }

        /*
        |--------------------------------------------------------------------------
        | Laboratory results
        |--------------------------------------------------------------------------
        */

        foreach ($selected as $point => $visit) {

            if (!$visit) {
                continue;
            }

            $results = $visit->labResults
                ->filter(fn ($result) =>
                    $result->labTest !== null &&
                    $result->tested_at !== null &&
                    (
                        is_numeric($result->result_value) ||
                        filled($result->result_text)
                    )
                )
                ->sortByDesc('tested_at')
                ->unique('lab_test_id');

            foreach ($results as $result) {

                $key = 'lab_' . $result->lab_test_id;

                if (!isset($rows[$key])) {

                    $rows[$key] = [
                        'key' => $key,
                        'code' => strtoupper(
                            trim((string)
                                $result->labTest->test_code)
                        ),
                        'label' => $result->labTest->name,
                        'category' => 'Laboratory',
                        'values' => [],
                    ];
                }

                $rows[$key]['values'][$point] = [
                    'value' => is_numeric($result->result_value)
                        ? (float) $result->result_value
                        : $result->result_text,

                    'unit' => $result->unit,
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Latest completed follow-up
        |--------------------------------------------------------------------------
        */

        $currentPoint = null;

        foreach (array_reverse($points) as $point) {

            if ($point !== 'baseline' && $selected[$point]) {
                $currentPoint = $point;
                break;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate changes from baseline
        |--------------------------------------------------------------------------
        */

        foreach ($rows as &$row) {

            foreach ($points as $point) {

                $row['values'][$point] ??= [
                    'value' => null,
                    'unit' => null,
                ];
            }

            $baseline = $row['values']['baseline'];

            $current = $currentPoint
                ? $row['values'][$currentPoint]
                : ['value' => null, 'unit' => null];

            $row['difference'] = null;
            $row['percentage_change'] = null;

            $sameUnit = self::normalizeUnit($baseline['unit'])
                === self::normalizeUnit($current['unit']);

            if (
                is_numeric($baseline['value']) &&
                is_numeric($current['value']) &&
                filled($baseline['unit']) &&
                filled($current['unit']) &&
                $sameUnit
            ) {

                $row['difference'] = round(
                    $current['value'] - $baseline['value'],
                    2
                );

                if ((float) $baseline['value'] !== 0.0) {

                    $row['percentage_change'] = round(
                        (
                            ($current['value'] - $baseline['value'])
                            / $baseline['value']
                        ) * 100,
                        2
                    );
                }
            }
        }

        unset($row);

        return [
            'labels' => self::POINTS,
            'current_point' => $currentPoint,
            'current_label' => $currentPoint
                ? self::POINTS[$currentPoint]
                : 'No completed follow-up',
            'rows' => array_values($rows),
        ];
    }

    private static function normalizeUnit(?string $unit): string
    {
        $unit = strtolower(
            preg_replace('/\s+/u', '', (string) $unit) ?? ''
        );

        return match ($unit) {
            'iu/l' => 'u/l',
            default => $unit,
        };
    }
}