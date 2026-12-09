<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_reschedules', function (Blueprint $table) {

            $table->id();

            $table->foreignId('visit_id')
                ->constrained('visits', 'visit_id')
                ->restrictOnDelete();

            $table->date('previous_appointment_date')
                ->nullable();

            $table->date('appointment_date');

            $table->text('reason');

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('created_at')
                ->useCurrent();

            $table->index(['visit_id', 'id']);

            $table->index('appointment_date');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_reschedules');
    }
};