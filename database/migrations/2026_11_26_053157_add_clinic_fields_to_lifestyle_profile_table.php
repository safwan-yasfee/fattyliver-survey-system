<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lifestyle_profile', function (Blueprint $table) {
            // Physical activity
            $table->string('activity_level', 20)->nullable();
            $table->string('activity_type', 255)->nullable();
            $table->unsignedTinyInteger('activity_days_per_week')->nullable();

            // Diet
            $table->string('dietary_pattern', 30)->nullable();
            $table->text('dietary_pattern_details')->nullable();
            $table->unsignedSmallInteger('sugary_beverages_per_week')->nullable();
            $table->unsignedSmallInteger('fast_food_times_per_week')->nullable();

            // Smoking and tobacco
            $table->string('smoking_status', 20)->nullable();
            $table->boolean('uses_smokeless_tobacco')->nullable();
            $table->text('tobacco_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lifestyle_profile', function (Blueprint $table) {
            $table->dropColumn([
                'activity_level',
                'activity_type',
                'activity_days_per_week',
                'dietary_pattern',
                'dietary_pattern_details',
                'sugary_beverages_per_week',
                'fast_food_times_per_week',
                'smoking_status',
                'uses_smokeless_tobacco',
                'tobacco_details',
            ]);
        });
    }
};