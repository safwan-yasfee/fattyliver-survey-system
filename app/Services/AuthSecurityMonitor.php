<?php

namespace App\Services;

use App\Models\AuthSecurityEvent;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class AuthSecurityMonitor
{
    private const DUPLICATE_WINDOW = 60;

    private const MAX_EVENTS_PER_MINUTE = 300;

    /*
    |--------------------------------------------------------------------------
    | Record Failed Login
    |--------------------------------------------------------------------------
    */

    public function failed(
        string $email,
        string $ip
    ): void {

        $this->record(
            AuthSecurityEvent::LOGIN_FAILED,
            $email,
            $ip
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Record Blocked Login
    |--------------------------------------------------------------------------
    */

    public function blocked(
        string $email,
        string $ip,
        int $retryAfter
    ): void {

        $this->record(
            AuthSecurityEvent::LOGIN_BLOCKED,
            $email,
            $ip,
            $retryAfter,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Record Rate Limit Reached
    |--------------------------------------------------------------------------
    */

    public function rateLimitReached(
        string $email,
        string $ip,
        int $retryAfter
    ): void {

        $this->record(
            AuthSecurityEvent::RATE_LIMIT_REACHED,
            $email,
            $ip,
            $retryAfter,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Record Unauthorized Role
    |--------------------------------------------------------------------------
    */

    public function unauthorizedRole(
        string $email,
        string $ip
    ): void {

        $this->record(
            AuthSecurityEvent::UNAUTHORIZED_ROLE,
            $email,
            $ip,
            null,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Record Expired Temporary Password
    |--------------------------------------------------------------------------
    */

    public function expiredTemporaryPassword(
        string $email,
        string $ip
    ): void {

        $this->record(
            AuthSecurityEvent::TEMPORARY_PASSWORD_EXPIRED,
            $email,
            $ip,
            null,
            true
        );
    }

    /*
|--------------------------------------------------------------------------
| Failed OTP Verification
|--------------------------------------------------------------------------
*/

    public function otpFailed(
        string $email,
        string $ip
    ): void {

        $this->record(
            'otp_failed',
            $email,
            $ip
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Blocked OTP Verification
    |--------------------------------------------------------------------------
    */

    public function otpBlocked(
        string $email,
        string $ip,
        int $retryAfter
    ): void {

        $this->record(
            'otp_blocked',
            $email,
            $ip,
            $retryAfter,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Delivery Failure
    |--------------------------------------------------------------------------
    */

    public function otpDeliveryFailed(
        string $email,
        string $ip
    ): void {

        $this->record(
            'otp_delivery_failed',
            $email,
            $ip,
            null,
            true
        );
    }

    public function passwordResetSucceeded(
        string $email,
        string $ip
    ): void {
        $this->record(
            AuthSecurityEvent::PASSWORD_RESET_SUCCEEDED,
            $email,
            $ip
        );
    }

    public function passwordResetFailed(
        string $email,
        string $ip
    ): void {
        $this->record(
            AuthSecurityEvent::PASSWORD_RESET_FAILED,
            $email,
            $ip,
            null,
            true
        );
    }

    public function passwordResetDeliveryFailed(
        string $email,
        string $ip
    ): void {
        $this->record(
            AuthSecurityEvent::PASSWORD_RESET_DELIVERY_FAILED,
            $email,
            $ip,
            null,
            true
        );
    }
    /*
    |--------------------------------------------------------------------------
    | Store Security Event
    |--------------------------------------------------------------------------
    */

    private function record(
        string $eventType,
        string $email,
        string $ip,
        ?int $retryAfter = null,
        bool $deduplicate = false
    ): void {

        try {

            $emailFingerprint = $this->emailFingerprint(
                $email
            );

            $ipFingerprint = $this->ipFingerprint(
                $ip
            );

            /*
             * Suppress repeated identical security events.
             */

            if ($deduplicate) {

                $duplicateKey = 'auth:security:duplicate:' .
                    hash(
                        'sha256',
                        $eventType . '|' .
                        $emailFingerprint . '|' .
                        $ipFingerprint
                    );

                if (
                    !Cache::add(
                        $duplicateKey,
                        true,
                        self::DUPLICATE_WINDOW
                    )
                ) {

                    return;
                }
            }

            /*
             * Limit excessive security database writes.
             */

            $budgetKey = 'auth:security:budget:' .
                now()->format('YmdHi');

            Cache::add($budgetKey, 0, 120);

            $eventCount = Cache::increment($budgetKey);

            if ($eventCount === false) {

                throw new \RuntimeException(
                    'Security event counter unavailable.'
                );
            }

            if ($eventCount > self::MAX_EVENTS_PER_MINUTE) {

                if (
                    $eventCount ===
                    self::MAX_EVENTS_PER_MINUTE + 1
                ) {

                    Log::warning(
                        'Authentication security event limit reached.'
                    );
                }

                return;
            }

            /*
             * Never store passwords, OTP codes,
             * session tokens or raw login identifiers.
             */

            AuthSecurityEvent::create([

                'event_type' => $eventType,

                'email_fingerprint' => $emailFingerprint,

                'ip_fingerprint' => $ipFingerprint,

                'retry_after_seconds' =>
                    $retryAfter === null
                    ? null
                    : max(0, $retryAfter),

                'created_at' => now(),

            ]);

        } catch (Throwable $exception) {

            /*
             * Monitoring failure must not disable
             * authentication protection.
             */

            try {

                Log::warning(
                    'Authentication security monitoring unavailable.',
                    [
                        'event_type' => $eventType,
                        'exception_type' => get_class($exception),
                    ]
                );

            } catch (Throwable) {

                // Preserve the authentication decision.
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Protected Email Fingerprint
    |--------------------------------------------------------------------------
    */

    public function emailFingerprint(
        string $email
    ): string {

        return hash_hmac(
            'sha256',
            'email|' . Str::lower(trim($email)),
            $this->secret()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Protected IP Fingerprint
    |--------------------------------------------------------------------------
    */

    public function ipFingerprint(
        string $ip
    ): string {

        return hash_hmac(
            'sha256',
            'ip|' . trim($ip),
            $this->secret()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Application Secret
    |--------------------------------------------------------------------------
    */

    private function secret(): string
    {
        $secret = (string) config('app.key');

        if ($secret === '') {

            throw new \RuntimeException(
                'Application encryption key unavailable.'
            );
        }

        return $secret;
    }
}