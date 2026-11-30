<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medical_history', function (Blueprint $table) {
            // MASH diagnosis and reported duration.
            $table->date('mash_diagnosis_date')->nullable();

            $table->unsignedSmallInteger('mash_duration_months')
                ->nullable();

            // Previous liver biopsy.
            $table->boolean('previous_liver_biopsy')->nullable();
            $table->date('liver_biopsy_date')->nullable();

            // Associated conditions.
            $table->boolean('has_hypertension')->nullable();
            $table->boolean('has_dyslipidemia')->nullable();
            $table->boolean('has_type_2_diabetes')->nullable();

            $table->unsignedSmallInteger('diabetes_duration_months')
                ->nullable();

            $table->boolean('has_cardiovascular_disease')->nullable();
            $table->boolean('has_chronic_kidney_disease')->nullable();
            $table->boolean('has_thyroid_disorder')->nullable();

            // Family history.
            $table->boolean('has_family_history_liver_disease')
                ->nullable();

            $table->text('family_liver_disease_details')->nullable();

            // Alcohol history.
            $table->boolean('alcohol_intake')->nullable();

            $table->decimal('alcohol_grams_per_day', 8, 2)
                ->nullable();

            $table->decimal('alcohol_duration_years', 5, 2)
                ->nullable();

            // Medication history.
            $table->boolean('uses_hepatotoxic_drugs')->nullable();
            $table->text('hepatotoxic_drug_details')->nullable();

            $table->boolean('uses_steatosis_affecting_drugs')
                ->nullable();

            $table->text('steatosis_drug_details')->nullable();

            // Lifestyle / Medications / Surgery / None.
            $table->string('weight_loss_intervention', 30)
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('medical_history', function (Blueprint $table) {
            $table->dropColumn([
                'mash_diagnosis_date',
                'mash_duration_months',
                'previous_liver_biopsy',
                'liver_biopsy_date',
                'has_hypertension',
                'has_dyslipidemia',
                'has_type_2_diabetes',
                'diabetes_duration_months',
                'has_cardiovascular_disease',
                'has_chronic_kidney_disease',
                'has_thyroid_disorder',
                'has_family_history_liver_disease',
                'family_liver_disease_details',
                'alcohol_intake',
                'alcohol_grams_per_day',
                'alcohol_duration_years',
                'uses_hepatotoxic_drugs',
                'hepatotoxic_drug_details',
                'uses_steatosis_affecting_drugs',
                'steatosis_drug_details',
                'weight_loss_intervention',
            ]);
        });
    }
};