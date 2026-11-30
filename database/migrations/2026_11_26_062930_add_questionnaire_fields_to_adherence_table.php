<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adherence', function (Blueprint $table) {
            $table->unsignedInteger('tablets_prescribed')->nullable();

            $table->unsignedInteger('missed_doses')->nullable();
            $table->string('assessment_method', 30)->nullable();

            $table->string('missed_dose_reason', 30)->nullable();
            $table->text('missed_dose_reason_details')->nullable();

            $table->boolean('statin_therapy')->nullable();
            $table->text('concomitant_medications')->nullable();

            $table->string('count_basis', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('adherence', function (Blueprint $table) {
            $table->dropColumn([
                'tablets_prescribed',
                'missed_doses',
                'assessment_method',
                'missed_dose_reason',
                'missed_dose_reason_details',
                'statin_therapy',
                'concomitant_medications',
                'count_basis',
            ]);
        });
    }
};