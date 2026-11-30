<?php

namespace App\Http\Controllers;
use App\Services\VisitCalculations;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Response;

class PatientHistoryController extends Controller
{
    public function show(Request $request, Patient $patient): Response
    {
        Gate::authorize('view-patient-records');

        $patientId = $patient->getKey();

        $profile = $this->displayRecord(
            $patient->getAttributes()
        );

        $patientSections = [];

        foreach ([
            'Medical History' => 'medical_history',
            'Lifestyle & Dietary Habits' => 'lifestyle_profile',
            'Eligibility Reviews' => 'eligibility_reviews',
            'Consent History' => 'consents',
        ] as $title => $table) {
            $patientSections[] = [
                'title' => $title,
                'records' => $this->records(
                    $table,
                    'patient_id',
                    $patientId
                ),
            ];
        }

        $visits = $patient->visits()
            ->with([
                'investigator',
                'vitals',
                'labResults.labTest',
            ])
            ->orderBy('due_date')
            ->orderBy('visit_id')
            ->get();
        $visitHistory = $visits->map(function ($visit) use ($patient): array {
            $visitId = $visit->getKey();

            $calculations = VisitCalculations::forVisit(
                $patient,
                $visit
            );

            $assessmentDate = $visit->assessment_date?->format('d M Y');

            $sections = [
                [
                    'title' => 'Assessment Details',
                    'records' => collect([
                        [
                            'Assessment Date' => $assessmentDate
                                ?? 'Not recorded',

                            'Investigator' => $visit->investigator?->name
                                ?? 'Not recorded',

                            'Age at Assessment' => $calculations['age'] !== null
                                ? $calculations['age'] . ' years'
                                : 'Not calculated',

                            'Impaired Fasting Glucose or Diabetes' =>
                                $visit->has_ifg_or_diabetes === null
                                ? 'Not assessed'
                                : ($visit->has_ifg_or_diabetes ? 'Yes' : 'No'),
                        ],
                    ]),
                ],
                [
                    'title' => 'Calculated Measurements & Scores',
                    'records' => collect([
                        [
                            'BMI (kg/m²)' => $calculations['bmi'] !== null
                                ? number_format($calculations['bmi'], 2)
                                : 'Not calculated',

                            'FIB-4' => $calculations['fib4'] !== null
                                ? number_format($calculations['fib4'], 2)
                                : 'Not calculated',

                            'FIB-4 Age Reference Date' => $assessmentDate
                                ?? 'Not recorded',

                            'FIB-4 Laboratory Test Date' =>
                                $calculations['fib4_date'] ?? 'Not available',

                            'APRI' => $calculations['apri'] !== null
                                ? number_format($calculations['apri'], 2)
                                : 'Not calculated',

                            'APRI Laboratory Test Date' =>
                                $calculations['apri_date'] ?? 'Not available',

                            'APRI Calculation Note' =>
                                $calculations['apri_message'],

                            'Calculation Note' => $calculations['fib4_message'],


                            'NAFLD Fibrosis Score' => $calculations['nfs'] !== null
                                ? number_format($calculations['nfs'], 3)
                                : 'Not calculated',

                            'NFS Laboratory Test Date' =>
                                $calculations['nfs_date'] ?? 'Not available',

                            'NFS Calculation Note' =>
                                $calculations['nfs_message'],
                        ],
                    ]),
                ],
            ];

            $treatments = $this->rawRecords(
                'treatments',
                'visit_id',
                $visitId
            );

            $medications = $treatments?->map(function ($treatment): array {
                return [
                    'details' => $this->displayRecord(
                        (array) $treatment
                    ),
                    'adherence' => $this->records(
                        'adherence',
                        'treatment_id',
                        $treatment->id
                    ),
                ];
            });

            return [
                'visit' => $visit,
                'sections' => $sections,
                'medications' => $medications,
            ];
        });

        return response()->view('patients.history', [
            'patient' => $patient,
            'profile' => $profile,
            'patientSections' => $patientSections,
            'visitHistory' => $visitHistory,
            'generatedAt' => now(),
            'generatedBy' => $request->user()->name,
        ])->header('Cache-Control', 'private, no-store');
    }

    private function rawRecords(
        string $table,
        string $foreignKey,
        mixed $value
    ): ?Collection {
        if (
            !Schema::hasTable($table) ||
            !Schema::hasColumn($table, $foreignKey)
        ) {
            return null;
        }

        $query = DB::table($table)->where($foreignKey, $value);

        if (Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        if (Schema::hasColumn($table, 'id')) {
            $query->orderBy('id');
        }

        return $query->get();
    }

    private function records(
        string $table,
        string $foreignKey,
        mixed $value
    ): ?Collection {
        return $this->rawRecords($table, $foreignKey, $value)
                ?->map(
                fn($record) => $this->displayRecord((array) $record)
            );
    }

    private function displayRecord(array $record): array
    {
        $labels = [
            'full_name' => 'Full Name',
            'study_code' => 'Patient Code',
            'date_of_birth' => 'Date of Birth',
            'sex' => 'Sex',
            'phone' => 'Mobile Number',
            'email' => 'Email Address',

            'mash_diagnosis_date' => 'MASH Diagnosis Date',
            'mash_duration_months' => 'MASH Duration (Months)',
            'diabetes_duration_months' => 'Diabetes Duration (Months)',
            'alcohol_grams_per_day' => 'Alcohol (g/day)',
            'alcohol_duration_years' => 'Alcohol Use (Years)',
            'previous_nash_diagnosis' => 'Previous Diagnosis of NASH',

            'weight_kg' => 'Weight (kg)',
            'height_cm' => 'Height (cm)',
            'waist_cm' => 'Waist Circumference (cm)',
            'systolic_bp' => 'Systolic BP (mmHg)',
            'diastolic_bp' => 'Diastolic BP (mmHg)',
            'heart_rate' => 'Heart Rate (beats/min)',

            'lsm_kpa' => 'Liver Stiffness (kPa)',
            'cap_db_m' => 'Recorded CAP (dB/m)',
            'lisa_db_m' => 'LiSA (dB/m)',

            'result_value' => 'Numeric Result',
            'result_text' => 'Text Result',
            'tested_at' => 'Test Date',

            'diet_category' => 'Diet Category',
            'diet_advice' => 'Dietary Advice',
            'exercise_advice' => 'Exercise Advice',

            'adherence_percentage' => 'Adherence (%)',
            'count_basis' => 'Tablet Count Basis',
            'statin_therapy' => 'Statin Therapy',

            'is_serious' => 'Assessed as Serious',
            'any_severe_adverse_effect' => 'Any Severe Adverse Effect',
            'hospitalization_due_to_adverse_effect' =>
                'Hospitalization Due to Adverse Effect',

            'fast_score' => 'FAST Score',
            'fast_assessment_date' => 'FAST Assessment Date',
            'fast_source' => 'FAST Report / Calculation Reference',
            'fast_notes' => 'FAST Notes',
        ];

        $booleanFields = [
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
            'uses_smokeless_tobacco',
            'statin_therapy',
            'is_serious',
            'any_severe_adverse_effect',
            'hospitalization_due_to_adverse_effect',
            'dose_reduction_required',
            'temporary_drug_interruption',
            'permanent_drug_discontinuation',
            'previous_nash_diagnosis',
        ];

        $symptomFields = [
            'fatigue',
            'headache',
            'nausea',
            'diarrhea',
            'abdominal_pain',
            'other_adverse_effects',
        ];

        $staffFields = [
            'recorded_by',
            'updated_by',
            'reviewed_by',
            'withdrawn_by',
            'resolved_by',
        ];

        $hidden = [
            'id',
            'patient_id',
            'visit_id',
            'treatment_id',
            'deleted_at',
        ];

        $output = [];

        foreach ($record as $field => $value) {
            if (in_array($field, $hidden, true)) {
                continue;
            }

            $label = $labels[$field]
                ?? ucwords(str_replace('_', ' ', $field));

            if (in_array($field, $staffFields, true)) {
                $value = $value !== null
                    ? DB::table('users')->where('id', $value)->value('name')
                    : null;
            } elseif ($field === 'lab_test_id') {
                $label = 'Laboratory Test';

                $value = DB::table('lab_tests')
                    ->where('id', $value)
                    ->value('name');
            } elseif ($field === 'consent_version_id') {
                $label = 'Consent Version';

                $value = DB::table('consent_versions')
                    ->where('id', $value)
                    ->value('version_code');
            } elseif (
                in_array($field, $booleanFields, true) &&
                $value !== null
            ) {
                $value = (bool) $value ? 'Yes' : 'No';
            } elseif (
                in_array($field, $symptomFields, true) &&
                $value !== null
            ) {
                $value = (bool) $value ? 'Present' : 'Absent';
            } elseif (
                in_array($field, [
                    'count_basis',
                    'assessment_method',
                    'missed_dose_reason',
                    'status',
                    'time_point',
                ], true) &&
                is_string($value)
            ) {
                $value = ucwords(str_replace('_', ' ', $value));
            }

            // Hide unrelated internal foreign keys.
            if (
                str_ends_with($field, '_id') &&
                !in_array($field, [
                    'lab_test_id',
                    'consent_version_id',
                ], true)
            ) {
                continue;
            }

            $output[$label] = $value === null || $value === ''
                ? 'Not recorded'
                : (string) $value;
        }

        // BMI is derived from measurements on this saved record.
        if (
            isset($record['weight_kg'], $record['height_cm']) &&
            is_numeric($record['weight_kg']) &&
            is_numeric($record['height_cm']) &&
            (float) $record['weight_kg'] > 0 &&
            (float) $record['height_cm'] > 0
        ) {
            $heightMetres = (float) $record['height_cm'] / 100;

            $output['BMI (kg/m²)'] = number_format(
                (float) $record['weight_kg'] / ($heightMetres ** 2),
                2
            );
        }

        return $output;
    }
}