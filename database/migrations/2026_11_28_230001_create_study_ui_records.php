<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_suggestions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('visit_id');

            $table->foreign('visit_id')
                ->references('visit_id')
                ->on('visits')
                ->restrictOnDelete();

            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('suggestion');
            $table->timestamps();

            $table->index(['visit_id', 'created_at']);
        });

        Schema::create('study_audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 20);
            $table->string('subject_type', 80);
            $table->string('subject_id', 80)->nullable();
            $table->json('field_names')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['action', 'created_at']);
        });

        Schema::table('visits', function (Blueprint $table) {
            // "Missed" is explicitly recorded, never inferred from due_date.
            $table->string('attendance_status', 20)->nullable();
        });

        Schema::table('consent_versions', function (Blueprint $table) {
            $table->longText('body_en')->nullable();
            $table->longText('body_bn')->nullable();
        });

        Schema::table('consents', function (Blueprint $table) {
            $table->string('signer_name')->nullable();
            $table->date('signature_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('consents', function (Blueprint $table) {
            $table->dropColumn(['signer_name', 'signature_date']);
        });

        Schema::table('consent_versions', function (Blueprint $table) {
            $table->dropColumn(['body_en', 'body_bn']);
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->dropColumn('attendance_status');
        });

        Schema::dropIfExists('study_audit_logs');
        Schema::dropIfExists('study_suggestions');
    }
};