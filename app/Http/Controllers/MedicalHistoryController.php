<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicalHistoryController extends Controller
{
    public function edit(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        $history = $patient->medicalHistory;

        return view('patients.medical-history', compact(
            'patient',
            'history'
        ));
    }

    public function update(
        Request $request,
        Patient $patient
    ): RedirectResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('edit-medical-history');

        $rules = [
            'mash_diagnosis_date' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'mash_duration_months' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],

            'liver_biopsy_date' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'diabetes_duration_months' => [
                'nullable',
                'integer',
                'min:0',
                'max:65535',
            ],

            'alcohol_grams_per_day' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:999999.99',
            ],

            'alcohol_duration_years' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:999.99',
            ],

            'weight_loss_intervention' => [
                'nullable',
                'string',
                Rule::in([
                    'Lifestyle',
                    'Medications',
                    'Surgery',
                    'None',
                ]),
            ],
        ];

        // Empty means Unknown; 0 means No; 1 means Yes.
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
            'previous_nash_diagnosis',
        ];

        foreach ($booleanFields as $field) {
            $rules[$field] = [
                'nullable',
                'boolean',
            ];
        }

        // Preserve support for existing history notes.
        $textFields = [
            'diseases',
            'alcohol_history',
            'drug_history',
            'biopsy_history',
            'notes',
            'family_liver_disease_details',
            'hepatotoxic_drug_details',
            'steatosis_drug_details',
        ];

        foreach ($textFields as $field) {
            $rules[$field] = [
                'nullable',
                'string',
                'max:10000',
            ];
        }

        $conditionalFields = [
            'previous_liver_biopsy' => [
                'liver_biopsy_date',
            ],
            'has_type_2_diabetes' => [
                'diabetes_duration_months',
            ],
            'has_family_history_liver_disease' => [
                'family_liver_disease_details',
            ],
            'alcohol_intake' => [
                'alcohol_grams_per_day',
                'alcohol_duration_years',
            ],
            'uses_hepatotoxic_drugs' => [
                'hepatotoxic_drug_details',
            ],
            'uses_steatosis_affecting_drugs' => [
                'steatosis_drug_details',
            ],
        ];

        // Ignore dependent inputs when their answer is explicitly No.
        foreach ($conditionalFields as $answer => $fields) {
            foreach ($fields as $field) {
                array_unshift(
                    $rules[$field],
                    'exclude_if:' . $answer . ',0'
                );
            }
        }

        $data = $request->validate($rules, [], [
            'mash_diagnosis_date' => __('patient_messages.mash_diagnosis_date'),
            'mash_duration_months' => __('patient_messages.mash_duration'),
            'liver_biopsy_date' => __('patient_messages.biopsy_date'),
            'diabetes_duration_months' => __('patient_messages.diabetes_duration'),
            'alcohol_grams_per_day' => __('patient_messages.alcohol_amount'),
            'alcohol_duration_years' => __('patient_messages.alcohol_duration'),
        ]);

        // Clear previously saved dependent values when changed to No.
        // Unknown answers remain null and are not treated as No.
        foreach ($conditionalFields as $answer => $fields) {
            if (
                array_key_exists($answer, $data) &&
                in_array($data[$answer], [false, 0, '0'], true)
            ) {
                foreach ($fields as $field) {
                    $data[$field] = null;
                }
            }
        }

        // Patient ID comes from the route-bound patient relationship.
        $patient->medicalHistory()->updateOrCreate([], $data);

        return redirect()
            ->route('patients.medical-history.edit', $patient)
            ->with(
                'success',
                __('patient_messages.medical_history_saved')
            );
    }
}
