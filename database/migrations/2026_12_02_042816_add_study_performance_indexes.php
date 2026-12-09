<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Patient filtering
        |--------------------------------------------------------------------------
        */

        Schema::table('patients', function (Blueprint $table) {

            $table->index(
                'deleted_at',
                'idx_patients_deleted_at'
            );

        });

        /*
        |--------------------------------------------------------------------------
        | Visit scheduling and dashboard statistics
        |--------------------------------------------------------------------------
        */

        Schema::table('visits', function (Blueprint $table) {

            $table->index(
                ['visited_at', 'due_date'],
                'idx_visits_completion_due'
            );

            $table->index(
                'assessment_date',
                'idx_visits_assessment_date'
            );

        });

        /*
        |--------------------------------------------------------------------------
        | Audit history
        |--------------------------------------------------------------------------
        */

        Schema::table('study_audit_logs', function (Blueprint $table) {

            $table->index(
                ['created_at', 'id'],
                'idx_study_audit_chronological'
            );

        });

        /*
        |--------------------------------------------------------------------------
        | Clinical alert filtering
        |--------------------------------------------------------------------------
        */

        Schema::table('clinical_alerts', function (Blueprint $table) {

            $table->index(
                'status',
                'idx_clinical_alerts_status'
            );

        });
    }

    public function down(): void
    {
        Schema::table('clinical_alerts', function (Blueprint $table) {

            $table->dropIndex(
                'idx_clinical_alerts_status'
            );

        });

        Schema::table('study_audit_logs', function (Blueprint $table) {

            $table->dropIndex(
                'idx_study_audit_chronological'
            );

        });

        Schema::table('visits', function (Blueprint $table) {

            $table->dropIndex(
                'idx_visits_completion_due'
            );

            $table->dropIndex(
                'idx_visits_assessment_date'
            );

        });

        Schema::table('patients', function (Blueprint $table) {

            $table->dropIndex(
                'idx_patients_deleted_at'
            );

        });
    }
};