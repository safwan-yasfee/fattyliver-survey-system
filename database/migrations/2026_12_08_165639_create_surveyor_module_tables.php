<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surveyor_patient_assignments', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('patient_id');

            $table->foreign('patient_id')
                ->references('patient_id')
                ->on('patients')
                ->restrictOnDelete();

            $table->foreignId('surveyor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('assigned_at');

            $table->timestamp('revoked_at')
                ->nullable();

            $table->unique('patient_id');

            $table->index('surveyor_id');

            $table->timestamps();
        });

        Schema::create('survey_submissions', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('patient_id');

            $table->foreign('patient_id')
                ->references('patient_id')
                ->on('patients')
                ->restrictOnDelete();

            $table->foreignId('surveyor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('survey_date');

            $table->longText('physical_activity')
                ->nullable();

            $table->longText('dietary_habits')
                ->nullable();

            $table->longText('smoking_history')
                ->nullable();

            $table->longText('remarks')
                ->nullable();

            $table->timestamp('submitted_at');

            $table->timestamps();

            $table->index([
                'surveyor_id',
                'patient_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_submissions');

        Schema::dropIfExists('surveyor_patient_assignments');
    }
};