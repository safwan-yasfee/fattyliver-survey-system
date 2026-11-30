<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fibrosis_scores', function (Blueprint $table) {
            $table->decimal('fast_score', 6, 5)->nullable();
            $table->date('fast_assessment_date')->nullable();
            $table->string('fast_source', 255)->nullable();
            $table->text('fast_notes')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('fibrosis_scores', function (Blueprint $table) {
            $table->dropForeign(['recorded_by']);
            $table->dropForeign(['updated_by']);

            $table->dropColumn([
                'fast_score',
                'fast_assessment_date',
                'fast_source',
                'fast_notes',
                'recorded_by',
                'updated_by',
            ]);
        });
    }
};