<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalHistory extends Model
{
    protected $table = 'medical_history';

    protected $fillable = [
        // Existing history notes.
        'diseases',
        'alcohol_history',
        'drug_history',
        'biopsy_history',
        'notes',
        'previous_nash_diagnosis',

        // MASH.
        'mash_diagnosis_date',
        'mash_duration_months',

        // Liver biopsy.
        'previous_liver_biopsy',
        'liver_biopsy_date',

        // Associated conditions.
        'has_hypertension',
        'has_dyslipidemia',
        'has_type_2_diabetes',
        'diabetes_duration_months',
        'has_cardiovascular_disease',
        'has_chronic_kidney_disease',
        'has_thyroid_disorder',

        // Family history.
        'has_family_history_liver_disease',
        'family_liver_disease_details',

        // Alcohol history.
        'alcohol_intake',
        'alcohol_grams_per_day',
        'alcohol_duration_years',

        // Medication history.
        'uses_hepatotoxic_drugs',
        'hepatotoxic_drug_details',
        'uses_steatosis_affecting_drugs',
        'steatosis_drug_details',

        // Weight-loss intervention.
        'weight_loss_intervention',
    ];

    protected function casts(): array
    {
        return [
            'mash_diagnosis_date' => 'date',
            'liver_biopsy_date' => 'date',

            'mash_duration_months' => 'integer',
            'diabetes_duration_months' => 'integer',
            'previous_nash_diagnosis' => 'boolean',

            'previous_liver_biopsy' => 'boolean',
            'has_hypertension' => 'boolean',
            'has_dyslipidemia' => 'boolean',
            'has_type_2_diabetes' => 'boolean',
            'has_cardiovascular_disease' => 'boolean',
            'has_chronic_kidney_disease' => 'boolean',
            'has_thyroid_disorder' => 'boolean',
            'has_family_history_liver_disease' => 'boolean',
            'alcohol_intake' => 'boolean',
            'uses_hepatotoxic_drugs' => 'boolean',
            'uses_steatosis_affecting_drugs' => 'boolean',

            'alcohol_grams_per_day' => 'decimal:2',
            'alcohol_duration_years' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(
            Patient::class,
            'patient_id',
            'patient_id'
        );
    }
}