<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\Visit;

class ResearchVisitExport
{
    private const LABS = [
        'ALT',
        'AST',
        'ALP',
        'TOTAL_BILIRUBIN',
        'ALBUMIN',
        'PLATELET_COUNT',
        'FPG',
        'HBA1C',
        'TOTAL_CHOLESTEROL',
        'LDL',
        'HDL',
        'TRIGLYCERIDES',
        'CREATININE',
        'TSH',
        'FREE_T4',
        'HBSAG',
        'ANTI_HCV',
    ];

    private const MEDICAL_BOOLEANS = [
        'previous_nash_diagnosis',
        'previous_liver_biopsy',
        'has_hypertension',
        'has_dyslipidemia',
        'has_type_2_diabetes',
        'has_cardiovascular_disease',
        'has_chronic_kidney_disease',
        'has_thyroid_disorder',
        'has_family_history_liver_disease',
        'alcohol_intake',
        'uses_hepatotoxic_drugs',
        'uses_steatosis_affecting_drugs',
    ];

    private const MEDICAL_NUMBERS = [
        'mash_duration_months',
        'diabetes_duration_months',
        'alcohol_grams_per_day',
        'alcohol_duration_years',
    ];

    private const VITALS = [
        'weight_kg',
        'height_cm',
        'waist_cm',
        'systolic_bp',
        'diastolic_bp',
        'heart_rate',
    ];

    private const SAFETY = [
        'fatigue',
        'headache',
        'nausea',
        'diarrhea',
        'abdominal_pain',
        'other_adverse_effects',
        'any_severe_adverse_effect',
        'hospitalization_due_to_adverse_effect',
        'dose_reduction_required',
        'temporary_drug_interruption',
        'permanent_drug_discontinuation',
    ];

    public static function columns(): array
    {
        $columns = [
            'exported_at',
            'study_code',
            'time_point',
            'due_date',
            'assessment_date',
            'completed_at',
            'age_at_assessment',
            'sex_code',
            'occupation_code',
            'occupation_mapping_status',
            'education_code',
            'education_mapping_status',
            'residence_code',
            'eligibility_status',
            'consent_status',
            'consent_version',
            'mash_diagnosis_date',
            'liver_biopsy_date',
        ];

        $columns = array_merge(
            $columns,
            self::MEDICAL_BOOLEANS,
            self::MEDICAL_NUMBERS,
            [
                'weight_loss_intervention_code',
                'activity_level_code',
                'activity_days_per_week',
                'dietary_pattern_code',
                'sugary_beverages_per_week',
                'fast_food_times_per_week',
                'smoking_status_code',
                'uses_smokeless_tobacco',
                'has_ifg_or_diabetes',
            ],
            self::VITALS,
            ['bmi']
        );

        foreach (self::LABS as $code) {
            $prefix = strtolower($code);

            foreach ([
                'value',
                'qualitative',
                'qualitative_mapping_status',
                'unit',
                'tested_at',
                'upper_reference_limit',
            ] as $suffix) {
                $columns[] = $prefix . '_' . $suffix;
            }
        }

        return array_merge($columns, [
            'imaging_assessment_date',
            'lsm_kpa',
            'lisa_db_m',
            'cap_db_m',
            'fibrosis_stage_code',
            'steatosis_grade_code',
            'fib4',
            'fib4_test_date',
            'apri',
            'apri_test_date',
            'nfs',
            'nfs_test_date',
            'fast_score',
            'fast_assessment_date',
            'fast_method',
            'safety_assessment_date',
        ], self::SAFETY, [
            'adverse_event_count',
            'serious_adverse_event_count',
            'counselling_date',
            'diet_category',
            'adherence_assessments_json',
        ]);
    }

    public static function row(
        Patient $patient,
        Visit $visit,
        string $exportedAt
    ): array {
        $row = array_fill_keys(self::columns(), null);

        $history = $patient->medicalHistory;
        $lifestyle = $patient->lifestyleProfile;
        $vitals = $visit->vitals;
        $imaging = $visit->elastographyResult;
        $safety = $visit->safetyAssessment;
        $fast = $visit->recordedFibrosisScore;
        $plan = $visit->dietPlan;
        $consent = $patient->latestConsent;

        $calculations = VisitCalculations::forVisit($patient, $visit);

        $occupation = self::code($patient->occupation, [
            'service' => 1,
            'business' => 2,
            'housewife' => 3,
            'student' => 4,
            'unemployed' => 5,
            'other' => 6,
        ]);

        $education = self::code($patient->education_level, [
            'no formal education' => 0,
            'primary' => 1,
            'secondary' => 2,
            'higher secondary' => 3,
            'graduate' => 4,
            'postgraduate' => 5,
        ]);

        $consentStatus = match (true) {
            ! $consent || ! $consent->signed_at => 'not_recorded',
            $consent->withdrawn_at !== null => 'withdrawn',
            default => 'signed',
        };

        $row = array_replace($row, [
            'exported_at' => $exportedAt,
            'study_code' => $patient->study_code,
            'time_point' => $visit->time_point,
            'due_date' => $visit->due_date?->format('Y-m-d'),
            'assessment_date' =>
                $visit->assessment_date?->format('Y-m-d'),
            'completed_at' =>
                $visit->visited_at?->format('Y-m-d H:i:s'),
            'age_at_assessment' => $calculations['age'],
            'sex_code' => self::code($patient->sex, [
                'male' => 1,
                'female' => 2,
            ]),
            'occupation_code' => $occupation,
            'occupation_mapping_status' => self::mappingStatus(
                $patient->occupation,
                $occupation
            ),
            'education_code' => $education,
            'education_mapping_status' => self::mappingStatus(
                $patient->education_level,
                $education
            ),
            'residence_code' => self::code($patient->residence_type, [
                'urban' => 1,
                'rural' => 2,
            ]),
            'eligibility_status' =>
                $patient->latestEligibilityReview?->status ?? 'unreviewed',
            'consent_status' => $consentStatus,
            'consent_version' =>
                $consent?->consentVersion?->version_code,
            'mash_diagnosis_date' =>
                $history?->mash_diagnosis_date?->format('Y-m-d'),
            'liver_biopsy_date' =>
                $history?->liver_biopsy_date?->format('Y-m-d'),
        ]);

        foreach (self::MEDICAL_BOOLEANS as $field) {
            $row[$field] = self::boolean($history?->{$field});
        }

        foreach (self::MEDICAL_NUMBERS as $field) {
            $row[$field] = self::number($history?->{$field});
        }

        $row['weight_loss_intervention_code'] = self::code(
            $history?->weight_loss_intervention,
            [
                'lifestyle' => 1,
                'medications' => 2,
                'surgery' => 3,
                'none' => 4,
            ]
        );

        $row['activity_level_code'] = self::code(
            $lifestyle?->activity_level,
            [
                'sedentary' => 0,
                'mild' => 1,
                'moderate' => 2,
                'vigorous' => 3,
            ]
        );

        $row['dietary_pattern_code'] = self::code(
            $lifestyle?->dietary_pattern,
            [
                'high-fat' => 1,
                'high-carbohydrate' => 2,
                'balanced' => 3,
                'other' => 4,
            ]
        );

        $row['smoking_status_code'] = self::code(
            $lifestyle?->smoking_status,
            [
                'never' => 0,
                'former' => 1,
                'current' => 2,
            ]
        );

        foreach ([
            'activity_days_per_week',
            'sugary_beverages_per_week',
            'fast_food_times_per_week',
        ] as $field) {
            $row[$field] = self::number($lifestyle?->{$field});
        }

        $row['uses_smokeless_tobacco'] = self::boolean(
            $lifestyle?->uses_smokeless_tobacco
        );

        $row['has_ifg_or_diabetes'] = self::boolean(
            $visit->has_ifg_or_diabetes
        );

        foreach (self::VITALS as $field) {
            $row[$field] = self::number($vitals?->{$field});
        }

        $row['bmi'] = $calculations['bmi'];

        $labs = $visit->labResults->keyBy(
            fn ($result) => strtoupper(
                trim((string) $result->labTest?->test_code)
            )
        );

        foreach (self::LABS as $code) {
            $result = $labs->get($code);
            $prefix = strtolower($code);

            $qualitative = self::qualitative($result?->result_text);

            $row[$prefix . '_value'] =
                self::number($result?->result_value);

            $row[$prefix . '_qualitative'] = $qualitative;

            $row[$prefix . '_qualitative_mapping_status'] =
                self::mappingStatus(
                    $result?->result_text,
                    $qualitative
                );

            $row[$prefix . '_unit'] = $result?->unit;

            $row[$prefix . '_tested_at'] =
                $result?->tested_at?->format('Y-m-d');

            $row[$prefix . '_upper_reference_limit'] =
                self::number($result?->reference_upper_limit);
        }

        $row['imaging_assessment_date'] =
            $imaging?->assessment_date?->format('Y-m-d');

        foreach (['lsm_kpa', 'lisa_db_m', 'cap_db_m'] as $field) {
            $row[$field] = self::number($imaging?->{$field});
        }

        $row['fibrosis_stage_code'] = self::code(
            $imaging?->fibrosis_stage,
            ['f0' => 0, 'f1' => 1, 'f2' => 2, 'f3' => 3, 'f4' => 4]
        );

        $row['steatosis_grade_code'] = self::code(
            $imaging?->steatosis_grade,
            ['s0' => 0, 's1' => 1, 's2' => 2, 's3' => 3]
        );

        foreach (['fib4', 'apri', 'nfs'] as $score) {
            $row[$score] = $calculations[$score] ?? null;
            $row[$score . '_test_date'] =
                $calculations[$score . '_date'] ?? null;
        }

        $row['fast_score'] = self::number($fast?->fast_score);
        $row['fast_assessment_date'] =
            $fast?->fast_assessment_date?->format('Y-m-d');
        $row['fast_method'] = $fast?->fast_score !== null
            ? 'externally_reported'
            : null;

        $row['safety_assessment_date'] =
            $safety?->assessment_date?->format('Y-m-d');

        foreach (self::SAFETY as $field) {
            $row[$field] = self::boolean($safety?->{$field});
        }

        // Zero means no event records, not necessarily no symptoms.
        $row['adverse_event_count'] = $visit->adverseEvents->count();

        $row['serious_adverse_event_count'] = $visit->adverseEvents
            ->filter(fn ($event) => $event->is_serious === true)
            ->count();

        $row['counselling_date'] =
            $plan?->counselling_date?->format('Y-m-d');

        $row['diet_category'] = in_array(
            (string) $plan?->diet_category,
            ['1200', '1500', '1800', '2100'],
            true
        ) ? $plan->diet_category : null;

        // Preserve multiple treatment assessments within one visit row.
        // Free-text medication notes are deliberately excluded.
        $adherence = $visit->treatments
            ->filter(fn ($treatment) => $treatment->adherence !== null)
            ->values()
            ->map(function ($treatment, $index): array {
                $assessment = $treatment->adherence;

                $basis = $assessment->count_basis
                    ?? (
                        $assessment->tablets_expected !== null
                            ? 'expected_taken'
                            : null
                    );

                return [
                    'treatment_sequence' => $index + 1,
                    'assessment_date' =>
                        $assessment->assessment_date?->format('Y-m-d'),
                    'count_basis' => $basis,
                    'tablets_prescribed' =>
                        self::number($assessment->tablets_prescribed),
                    'tablets_returned' =>
                        self::number($assessment->tablets_returned),
                    'tablets_expected' =>
                        self::number($assessment->tablets_expected),
                    'tablets_taken' =>
                        self::number($assessment->tablets_taken),
                    'adherence_percentage' =>
                        self::number($assessment->adherence_percentage),
                    'missed_doses' =>
                        self::number($assessment->missed_doses),
                    'assessment_method_code' => self::code(
                        $assessment->assessment_method,
                        [
                            'pill_count' => 1,
                            'self_report' => 2,
                            'medication_diary' => 3,
                        ]
                    ),
                    'missed_dose_reason_code' => self::code(
                        $assessment->missed_dose_reason,
                        [
                            'forgotten' => 1,
                            'adverse_effects' => 2,
                            'other' => 3,
                        ]
                    ),
                    'statin_therapy' =>
                        self::boolean($assessment->statin_therapy),
                ];
            });

        $row['adherence_assessments_json'] = $adherence->isEmpty()
            ? null
            : json_encode(
                $adherence->all(),
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
            );

        return $row;
    }

    private static function code(
        mixed $value,
        array $mapping
    ): ?int {
        $key = strtolower(trim((string) $value));

        return array_key_exists($key, $mapping)
            ? $mapping[$key]
            : null;
    }

    private static function mappingStatus(
        mixed $original,
        mixed $mapped
    ): string {
        if ($original === null || trim((string) $original) === '') {
            return 'missing';
        }

        return $mapped !== null ? 'mapped' : 'unmapped';
    }

    private static function boolean(mixed $value): ?int
    {
        return match (true) {
            in_array($value, [true, 1, '1'], true) => 1,
            in_array($value, [false, 0, '0'], true) => 0,
            default => null,
        };
    }

    private static function number(mixed $value): ?float
    {
        if (! is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        return is_finite($number) ? $number : null;
    }

    private static function qualitative(mixed $value): ?string
    {
        $value = strtolower(trim((string) $value));

        // Export recognized result labels, never arbitrary clinical text.
        return in_array($value, [
            'positive',
            'negative',
            'reactive',
            'non-reactive',
            'nonreactive',
            'equivocal',
            'indeterminate',
        ], true) ? $value : null;
    }
}