<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_revisions', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Clinical visit relationship
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('visit_id');

            $table->foreign('visit_id')
                ->references('visit_id')
                ->on('visits')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Record being corrected
            |--------------------------------------------------------------------------
            */

            $table->string('subject_type', 80);

            $table->string('subject_id', 80);

            $table->json('changed_fields');

            /*
            |--------------------------------------------------------------------------
            | Sensitive revision information
            |--------------------------------------------------------------------------
            |
            | These fields will contain encrypted values.
            |
            */

            $table->longText('previous_values');

            $table->longText('corrected_values');

            $table->longText('correction_reason');

            /*
            |--------------------------------------------------------------------------
            | Request and approval information
            |--------------------------------------------------------------------------
            */

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('applied_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Revision workflow
            |--------------------------------------------------------------------------
            */

            $table->string('status', 20)
                ->default('pending');

            $table->timestamp('approved_at')
                ->nullable();

            $table->timestamp('applied_at')
                ->nullable();

            $table->longText('rejection_reason')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Query performance indexes
            |--------------------------------------------------------------------------
            */

            $table->index([
                'visit_id',
                'created_at',
            ]);

            $table->index([
                'status',
                'created_at',
            ]);

            $table->index([
                'subject_type',
                'subject_id',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_revisions');
    }
};