<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginOtp extends Model
{
    protected $table = 'login_otps';

    public const MAX_ATTEMPTS = 5;

    public const EXPIRY_MINUTES = 5;

    public const RESEND_SECONDS = 60;

    protected $fillable = [
        'user_id',
        'challenge_id',
        'otp_hash',
        'password_fingerprint',
        'attempts',
        'expires_at',
        'last_sent_at',
        'consumed_at',
        'revoked_at',
    ];

    protected $hidden = [
        'challenge_id',
        'otp_hash',
        'password_fingerprint',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'attempts' => 'integer',
            'expires_at' => 'datetime',
            'last_sent_at' => 'datetime',
            'consumed_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | User Relationship
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Expiration
    |--------------------------------------------------------------------------
    */

    public function isExpired(): bool
    {
        return $this->expires_at === null
            || $this->expires_at->lessThanOrEqualTo(now());
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Consumption Status
    |--------------------------------------------------------------------------
    */

    public function isConsumed(): bool
    {
        return $this->consumed_at !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Revocation Status
    |--------------------------------------------------------------------------
    */

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | Maximum Verification Attempts
    |--------------------------------------------------------------------------
    */

    public function hasReachedAttemptLimit(): bool
    {
        return (int) $this->attempts >= self::MAX_ATTEMPTS;
    }

    /*
    |--------------------------------------------------------------------------
    | Check OTP Availability
    |--------------------------------------------------------------------------
    */

    public function isUsable(): bool
    {
        return !$this->isExpired()
            && !$this->isConsumed()
            && !$this->isRevoked()
            && !$this->hasReachedAttemptLimit();
    }

    /*
    |--------------------------------------------------------------------------
    | Check Resend Cooldown
    |--------------------------------------------------------------------------
    */

    public function canResend(): bool
    {
        return !$this->isConsumed()
            && !$this->isRevoked()
            && !$this->hasReachedAttemptLimit()
            && $this->last_sent_at !== null
            && $this->last_sent_at
                ->copy()
                ->addSeconds(self::RESEND_SECONDS)
                ->lessThanOrEqualTo(now());
    }
}