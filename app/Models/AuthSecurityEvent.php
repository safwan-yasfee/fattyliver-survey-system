<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthSecurityEvent extends Model
{
    protected $table = 'auth_security_events';

    public $timestamps = false;

    public const LOGIN_FAILED = 'login_failed';

    public const LOGIN_BLOCKED = 'login_blocked';

    public const RATE_LIMIT_REACHED = 'rate_limit_reached';

    public const UNAUTHORIZED_ROLE = 'unauthorized_role';

    public const TEMPORARY_PASSWORD_EXPIRED = 'temporary_password_expired';
    public const PASSWORD_RESET_SUCCEEDED = 'password_reset_succeeded';

    public const PASSWORD_RESET_FAILED = 'password_reset_failed';

    public const PASSWORD_RESET_DELIVERY_FAILED = 'password_reset_delivery_failed';

    protected $fillable = [
        'event_type',
        'email_fingerprint',
        'ip_fingerprint',
        'retry_after_seconds',
        'created_at',
    ];

    protected $hidden = [
        'email_fingerprint',
        'ip_fingerprint',
    ];

    protected function casts(): array
    {
        return [
            'retry_after_seconds' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}