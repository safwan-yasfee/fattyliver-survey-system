<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_safety_assessments', function (Blueprint $table) {
            $table->id();

            // One questionnaire assessment per visit.
            $table->unsignedBigInteger('visit_id')->unique();

            $table->foreign('visit_id')
                ->references('visit_id')
                ->on('visits')
                ->restrictOnDelete();

            $table->date('assessment_date');

            // Symptoms: null = not assessed; false = absent; true = present.
            $table->boolean('fatigue')->nullable();
            $table->boolean('headache')->nullable();
            $table->boolean('nausea')->nullable();
            $table->boolean('diarrhea')->nullable();
            $table->boolean('abdominal_pain')->nullable();
            $table->boolean('other_adverse_effects')->nullable();
            $table->text('other_effect_details')->nullable();

            // Separate safety questions from the PDF.
            $table->boolean('any_severe_adverse_effect')->nullable();
            $table->boolean('hospitalization_due_to_adverse_effect')->nullable();
            $table->boolean('dose_reduction_required')->nullable();
            $table->boolean('temporary_drug_interruption')->nullable();
            $table->boolean('permanent_drug_discontinuation')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_safety_assessments');
    }
};