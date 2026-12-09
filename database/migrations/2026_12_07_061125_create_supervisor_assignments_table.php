<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supervisor_assignments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('assistant_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('supervisor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('assigned_at');

            $table->text('remarks')->nullable();

            $table->unique('assistant_id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supervisor_assignments');
    }
};