<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_otps', function (Blueprint $table) {

            $table->id();

            // Associated user account.
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Unique authentication challenge.
            $table->char('challenge_id', 64)
                ->unique();

            // Hashed OTP, never plain text.
            $table->char('otp_hash', 64);

            // Bind verification to current credentials.
            $table->char('password_fingerprint', 64);

            // Failed verification attempts.
            $table->unsignedTinyInteger('attempts')
                ->default(0);

            // OTP validity and resend control.
            $table->timestamp('expires_at');

            $table->timestamp('last_sent_at');

            // Successful verification timestamp.
            $table->timestamp('consumed_at')
                ->nullable();

            // Invalidated or replaced OTP.
            $table->timestamp('revoked_at')
                ->nullable();

            $table->timestamps();

            // Security and performance indexes.
            $table->index(
                ['user_id', 'expires_at'],
                'login_otps_user_expiry_idx'
            );

            $table->index(
                'expires_at',
                'login_otps_expiry_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_otps');
    }
};