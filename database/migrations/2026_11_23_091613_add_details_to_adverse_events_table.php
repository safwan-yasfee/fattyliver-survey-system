<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adverse_events', function (Blueprint $table) {
            $table->text('treatment')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('adverse_events', function (Blueprint $table) {
            $table->dropForeign(['recorded_by']);

            $table->dropColumn([
                'treatment',
                'notes',
                'recorded_by',
            ]);
        });
    }
};