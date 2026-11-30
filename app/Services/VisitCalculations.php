<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Visit;

class VisitCalculations
{
    public static function forVisit(
        Patient $patient,
        Visit $visit
    ): array {
        $visit->loadMissing([
            'vitals',
            'labResults.labTest',
        ]);

        $vitals = $visit->vitals;

        $referenceDate = $visit->assessment_date?->format('Y-m-d');

        $dateSource = $referenceDate !== null
            ? 'Assessment date'
            : 'Assessment date not recorded';

        $age = ClinicalCalculator::age(
            $patient->date_of_birth?->format('Y-m-d'),
            $referenceDate
        );

        $bmi = ClinicalCalculator::bmi(
            $vitals?->weight_kg,
            $vitals?->height_cm
        );

        $baseline = $patient->visits()
            ->where('time_point', 'baseline')
            ->with('vitals')
            ->first();

        $baselineVitals = $baseline?->vitals;

        $baselineBmi = ClinicalCalculator::bmi(
            $baselineVitals?->weight_kg,
            $baselineVitals?->height_cm
        );

        $changes = [];

        if ($visit->time_point !== 'baseline') {
            $measurements = [
                'weight_kg' => ['Weight', 'kg'],
                'waist_cm' => ['Waist', 'cm'],
                'systolic_bp' => ['Systolic BP', 'mmHg'],
                'diastolic_bp' => ['Diastolic BP', 'mmHg'],
                'heart_rate' => ['Heart rate', 'bpm'],
            ];

            foreach ($measurements as $field => [$label, $unit]) {
                $changes[] = [
                    'label' => $label,
                    'unit' => $unit,
                    'baseline' => $baselineVitals?->{$field},
                    'current' => $vitals?->{$field},

                    ...ClinicalCalculator::changeFromBaseline(
                        $baselineVitals?->{$field},
                        $vitals?->{$field}
                    ),
                ];
            }

            $changes[] = [
                'label' => 'BMI',
                'unit' => 'kg/m²',
                'baseline' => $baselineBmi,
                'current' => $bmi,

                ...ClinicalCalculator::changeFromBaseline(
                    $baselineBmi,
                    $bmi
                ),
            ];
        }

        $fib4 = self::fib4(
            $patient,
            $visit,
            $referenceDate
        );

        $apri = self::apri($visit);

        $nfs = self::nfs(
            $visit,
            $age,
            $bmi
        );

        return [
            'age' => $age,
            'reference_date' => $referenceDate,
            'date_source' => $dateSource,
            'bmi' => $bmi,
            'changes' => $changes,

            'fib4' => $fib4['value'],
            'fib4_date' => $fib4['date'],
            'fib4_message' => $fib4['message'],

            'apri' => $apri['value'],
            'apri_date' => $apri['date'],
            'apri_message' => $apri['message'],

            'nfs' => $nfs['value'],
            'nfs_date' => $nfs['date'],
            'nfs_message' => $nfs['message'],
        ];
    }

    private static function fib4(
        Patient $patient,
        Visit $visit,
        ?string $assessmentDate
    ): array {
        if ($assessmentDate === null) {
            return self::unavailable(
                'Record the visit assessment date before calculating FIB-4.'
            );
        }

        $results = self::resultsByCode($visit);

        $ast = $results->get('AST');
        $alt = $results->get('ALT');
        $platelets = $results->get('PLATELET_COUNT');

        if (!$ast || !$alt || !$platelets) {
            return self::unavailable(
                'Save AST, ALT and platelet count for this visit.'
            );
        }

        if (
            !self::enzymeUnit($ast->unit) ||
            !self::enzymeUnit($alt->unit) ||
            !self::plateletUnit($platelets->unit)
        ) {
            return self::unavailable(
                'Check units: AST and ALT must be U/L or IU/L; platelets must be x10^9/L or x10^3/uL.'
            );
        }

        $dates = [
            $ast->tested_at?->format('Y-m-d'),
            $alt->tested_at?->format('Y-m-d'),
            $platelets->tested_at?->format('Y-m-d'),
        ];

        if (
            in_array(null, $dates, true) ||
            count(array_unique($dates)) !== 1
        ) {
            return self::unavailable(
                'FIB-4 requires AST, ALT and platelet count to have the same test date.'
            );
        }

        $age = ClinicalCalculator::age(
            $patient->date_of_birth?->format('Y-m-d'),
            $assessmentDate
        );

        $value = ClinicalCalculator::fib4(
            $age,
            $ast->result_value,
            $alt->result_value,
            $platelets->result_value
        );

        if ($value === null) {
            return self::unavailable(
                'A valid adult age and positive numeric AST, ALT and platelet values are required.'
            );
        }

        return [
            'value' => $value,
            'date' => $dates[0],
            'message' =>
                'Calculated score; clinical interpretation is recorded separately.',
        ];
    }

    private static function apri(Visit $visit): array
    {
        $results = self::resultsByCode($visit);

        $ast = $results->get('AST');
        $platelets = $results->get('PLATELET_COUNT');

        if (!$ast || !$platelets) {
            return self::unavailable(
                'Save AST and platelet count for this visit.'
            );
        }

        if (
            !self::enzymeUnit($ast->unit) ||
            !self::plateletUnit($platelets->unit)
        ) {
            return self::unavailable(
                'Check units: AST must be U/L or IU/L; platelets must be x10^9/L or x10^3/uL.'
            );
        }

        $astDate = $ast->tested_at?->format('Y-m-d');
        $plateletDate = $platelets->tested_at?->format('Y-m-d');

        if (
            $astDate === null ||
            $plateletDate === null ||
            $astDate !== $plateletDate
        ) {
            return self::unavailable(
                'AST and platelet count must have the same test date.'
            );
        }

        $value = ClinicalCalculator::apri(
            $ast->result_value,
            $ast->reference_upper_limit,
            $platelets->result_value
        );

        if ($value === null) {
            return self::unavailable(
                'Enter positive numeric AST and platelet values, and the AST upper reference limit from the laboratory report.'
            );
        }

        return [
            'value' => $value,
            'date' => $astDate,
            'message' => 'Calculated from the saved laboratory results.',
        ];
    }

    private static function nfs(
        Visit $visit,
        ?int $age,
        ?float $bmi
    ): array {
        if ($age === null || $age < 18) {
            return self::unavailable(
                'A valid adult age at the visit assessment date is required.'
            );
        }

        if ($bmi === null) {
            return self::unavailable(
                'Save weight and height for this visit to calculate BMI.'
            );
        }

        if ($visit->has_ifg_or_diabetes === null) {
            return self::unavailable(
                'Record impaired fasting glucose or diabetes status in Visit Assessment Details.'
            );
        }

        $results = self::resultsByCode($visit);

        $ast = $results->get('AST');
        $alt = $results->get('ALT');
        $platelets = $results->get('PLATELET_COUNT');
        $albumin = $results->get('ALBUMIN');

        if (!$ast || !$alt || !$platelets || !$albumin) {
            return self::unavailable(
                'Save AST, ALT, platelet count and albumin for this visit.'
            );
        }

        $albuminUnit = strtolower(
            preg_replace('/\s+/u', '', (string) $albumin->unit) ?? ''
        );

        if (
            !self::enzymeUnit($ast->unit) ||
            !self::enzymeUnit($alt->unit) ||
            !self::plateletUnit($platelets->unit) ||
            $albuminUnit !== 'g/dl'
        ) {
            return self::unavailable(
                'Check units: AST/ALT must be U/L or IU/L; platelets x10^9/L or x10^3/uL; albumin g/dL.'
            );
        }

        $dates = [
            $ast->tested_at?->format('Y-m-d'),
            $alt->tested_at?->format('Y-m-d'),
            $platelets->tested_at?->format('Y-m-d'),
            $albumin->tested_at?->format('Y-m-d'),
        ];

        // Application consistency check: use one laboratory test date.
        if (
            in_array(null, $dates, true) ||
            count(array_unique($dates)) !== 1
        ) {
            return self::unavailable(
                'AST, ALT, platelet count and albumin must have the same test date.'
            );
        }

        $value = ClinicalCalculator::nfs(
            $age,
            $bmi,
            $visit->has_ifg_or_diabetes,
            $ast->result_value,
            $alt->result_value,
            $platelets->result_value,
            $albumin->result_value
        );

        if ($value === null) {
            return self::unavailable(
                'Check the required numeric measurements and laboratory results.'
            );
        }

        return [
            'value' => $value,
            'date' => $dates[0],
            'message' =>
                'Calculated using this visit’s assessment details, BMI and laboratory results.',
        ];
    }

    private static function resultsByCode(
        Visit $visit
    ): \Illuminate\Support\Collection {
        return $visit->labResults->keyBy(
            fn($result) => strtoupper(
                trim((string) $result->labTest?->test_code)
            )
        );
    }

    private static function unavailable(string $message): array
    {
        return [
            'value' => null,
            'date' => null,
            'message' => $message,
        ];
    }

    private static function enzymeUnit(?string $unit): bool
    {
        return in_array(
            strtolower(trim((string) $unit)),
            ['u/l', 'iu/l'],
            true
        );
    }

    private static function plateletUnit(?string $unit): bool
    {
        $normalized = str_replace(
            [
                "\u{00D7}",
                "\u{00B3}",
                "\u{2079}",
                "\u{00B5}",
                "\u{03BC}",
                "\u{00A0}",
            ],
            ['x', '^3', '^9', 'u', 'u', ''],
            (string) $unit
        );

        $normalized = strtolower(
            preg_replace('/\s+/u', '', $normalized) ?? ''
        );

        return in_array($normalized, [
            'x10^3/ul',
            '10^3/ul',
            'x10^9/l',
            '10^9/l',
        ], true);
    }
}