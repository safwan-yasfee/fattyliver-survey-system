<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_reminders', function (Blueprint $table) {

            $table->id();

            $table->date('reminder_date')
                ->unique();

            $table->unsignedInteger('overdue_count')
                ->default(0);

            $table->unsignedInteger('upcoming_count')
                ->default(0);

            $table->unsignedInteger('total_count')
                ->default(0);

            $table->dateTime('generated_at');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_reminders');
    }
};