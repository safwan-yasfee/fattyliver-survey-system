<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_security_events', function (Blueprint $table) {

            $table->id();

            // Authentication event category.
            $table->string('event_type', 40);

            // Privacy-preserving identifiers.
            $table->char('email_fingerprint', 64);

            $table->char('ip_fingerprint', 64);

            // Optional restriction duration.
            $table->unsignedInteger('retry_after_seconds')
                ->nullable();

            // Event timestamp.
            $table->timestamp('created_at')
                ->useCurrent();

            // Security monitoring indexes.
            $table->index(
                ['event_type', 'created_at'],
                'ase_type_time_idx'
            );

            $table->index(
                ['email_fingerprint', 'created_at'],
                'ase_email_time_idx'
            );

            $table->index(
                ['ip_fingerprint', 'created_at'],
                'ase_ip_time_idx'
            );

            $table->index(
                'created_at',
                'ase_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_security_events');
    }
};