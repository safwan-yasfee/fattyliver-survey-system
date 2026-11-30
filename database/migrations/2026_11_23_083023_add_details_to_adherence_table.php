<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adherence', function (Blueprint $table) {
            $table->foreignId('treatment_id')
                ->nullable()
                ->unique()
                ->constrained('treatments', 'id')
                ->restrictOnDelete();

            $table->unsignedInteger('tablets_taken')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('adherence', function (Blueprint $table) {
            $table->dropForeign(['treatment_id']);
            $table->dropUnique(['treatment_id']);

            $table->dropColumn([
                'treatment_id',
                'tablets_taken',
            ]);
        });
    }
};