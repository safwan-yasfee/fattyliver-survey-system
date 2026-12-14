<?php

namespace App\Services;

use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

final class LoginOtpService
{

    private const MAX_ACCOUNT_FAILURES = 10;

    private const ACCOUNT_FAILURE_WINDOW = 900;
    private const MAX_SENDS_PER_HOUR = 5;

    /*
    |--------------------------------------------------------------------------
    | Generate Secure OTP
    |--------------------------------------------------------------------------
    */

    public function generateCode(): string
    {
        return str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Unique Challenge Identifier
    |--------------------------------------------------------------------------
    */

    public function generateChallengeId(): string
    {
        return bin2hex(random_bytes(32));
    }

    /*
    |--------------------------------------------------------------------------
    | Protect OTP Using HMAC-SHA256
    |--------------------------------------------------------------------------
    */

    public function hashCode(
        string $challengeId,
        string $code
    ): string {

        return hash_hmac(
            'sha256',
            'login-otp|' . $challengeId . '|' . $code,
            $this->secret()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Bind Challenge to Current User Credentials
    |--------------------------------------------------------------------------
    */

    public function passwordFingerprint(
        User $user
    ): string {

        return hash_hmac(
            'sha256',
            'otp-credentials|' .
            $user->getKey() . '|' .
            $user->email . '|' .
            $user->getAuthPassword(),

            $this->secret()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create OTP Challenge
    |--------------------------------------------------------------------------
    */

    public function issue(User $user): LoginOtp
    {
        $code = $this->generateCode();

        $challengeId = $this->generateChallengeId();

        $result = DB::transaction(function () use ($user, $code, $challengeId) {

            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($user->getKey());

            $this->ensureEligible($account);

            if (
                !hash_equals(
                    $this->passwordFingerprint($user),
                    $this->passwordFingerprint($account)
                )
            ) {

                throw ValidationException::withMessages([
                    'email' => 'Please sign in again.',
                ]);
            }

            $this->ensureSendAllowed($account);

            // Revoke previous unused challenges.

            LoginOtp::query()
                ->where('user_id', $account->id)
                ->whereNull('consumed_at')
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                ]);

            $otp = LoginOtp::create([
                'user_id' => $account->id,

                'challenge_id' => $challengeId,

                'otp_hash' => $this->hashCode(
                    $challengeId,
                    $code
                ),

                'password_fingerprint' =>
                    $this->passwordFingerprint($account),

                'attempts' => 0,

                'expires_at' => now()->addMinutes(
                    LoginOtp::EXPIRY_MINUTES
                ),

                'last_sent_at' => now(),

                'consumed_at' => null,

                'revoked_at' => null,
            ]);

            return [
                'otp' => $otp,
                'email' => $account->email,
            ];
        });

        $this->deliver(
            $result['otp'],
            $result['email'],
            $code
        );

        return $result['otp'];
    }

    /*
    |--------------------------------------------------------------------------
    | Verify and Consume OTP
    |--------------------------------------------------------------------------
    */

    public function verify(
        int $userId,
        string $challengeId,
        string $code
    ): bool {

        if (
            !preg_match('/\A[0-9]{6}\z/', $code) ||
            !preg_match('/\A[a-f0-9]{64}\z/', $challengeId)
        ) {
            return false;
        }

        return DB::transaction(function () use ($userId, $challengeId, $code) {

            // Serialize verification requests for this account.

            $user = User::query()
                ->lockForUpdate()
                ->find($userId);

            if (!$user || !$this->isEligible($user)) {
                return false;
            }

            // Enforce account-wide verification restrictions.

            if ($this->isAccountBlocked($userId)) {
                return false;
            }

            $otp = LoginOtp::query()
                ->where('user_id', $userId)
                ->where('challenge_id', $challengeId)
                ->lockForUpdate()
                ->first();

            if (!$otp || !$otp->isUsable()) {
                return false;
            }

            // Invalidate challenges after credential changes.

            if (
                !hash_equals(
                    $otp->password_fingerprint,
                    $this->passwordFingerprint($user)
                )
            ) {

                $otp->revoked_at = now();

                $otp->save();

                return false;
            }

            $expectedHash = $this->hashCode(
                $challengeId,
                $code
            );

            // Incorrect verification code.

            if (
                !hash_equals(
                    $otp->otp_hash,
                    $expectedHash
                )
            ) {

                $otp->attempts++;

                $this->recordAccountFailure($userId);

                if (
                    $otp->hasReachedAttemptLimit() ||
                    $this->isAccountBlocked($userId)
                ) {

                    $otp->revoked_at = now();
                }

                $otp->save();

                return false;
            }

            // Consume the correct OTP exactly once.

            $otp->consumed_at = now();

            $otp->save();

            return true;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Resend Verification Code
    |--------------------------------------------------------------------------
    */

    public function resend(
        int $userId,
        string $challengeId
    ): LoginOtp {

        $code = $this->generateCode();

        $newChallengeId = $this->generateChallengeId();

        $result = DB::transaction(function () use ($userId, $challengeId, $newChallengeId, $code) {

            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($userId);

            $this->ensureEligible($user);

            $previous = LoginOtp::query()
                ->where('user_id', $userId)
                ->where('challenge_id', $challengeId)
                ->lockForUpdate()
                ->first();

            if (
                !$previous ||
                !$previous->canResend() ||
                !hash_equals(
                    $previous->password_fingerprint,
                    $this->passwordFingerprint($user)
                )
            ) {

                throw ValidationException::withMessages([
                    'otp' =>
                        'Cannot resend verification code. Please sign in again or wait.',
                ]);
            }

            $this->ensureSendAllowed($user);

            $previous->revoked_at = now();

            $previous->save();

            $otp = LoginOtp::create([
                'user_id' => $userId,

                'challenge_id' => $newChallengeId,

                'otp_hash' => $this->hashCode(
                    $newChallengeId,
                    $code
                ),

                'password_fingerprint' =>
                    $this->passwordFingerprint($user),

                // Preserve previous failed attempts.

                'attempts' => $previous->attempts,

                'expires_at' => now()->addMinutes(
                    LoginOtp::EXPIRY_MINUTES
                ),

                'last_sent_at' => now(),
            ]);

            return [
                'otp' => $otp,
                'email' => $user->email,
            ];
        });

        $this->deliver(
            $result['otp'],
            $result['email'],
            $code
        );

        return $result['otp'];
    }

    /*
    |--------------------------------------------------------------------------
    | Revoke Authentication Challenge
    |--------------------------------------------------------------------------
    */

    public function revoke(
        int $userId,
        string $challengeId
    ): void {

        DB::transaction(function () use ($userId, $challengeId) {

            User::query()
                ->whereKey($userId)
                ->lockForUpdate()
                ->first();

            LoginOtp::query()
                ->where('user_id', $userId)
                ->where('challenge_id', $challengeId)
                ->whereNull('consumed_at')
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | OTP Delivery Limits
    |--------------------------------------------------------------------------
    */

    private function ensureSendAllowed(User $user): void
    {
        if ($this->isAccountBlocked((int) $user->id)) {

            throw ValidationException::withMessages([
                'otp' => app()->getLocale() === 'bn'
                    ? 'অনেকবার ভুল কোড দেওয়া হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।'
                    : 'Too many verification attempts. Please try again later.',
            ]);
        }
        $recentlySent = LoginOtp::query()
            ->where('user_id', $user->id)
            ->where(
                'last_sent_at',
                '>',
                now()->subSeconds(LoginOtp::RESEND_SECONDS)
            )
            ->exists();

        $hourlyCount = LoginOtp::query()
            ->where('user_id', $user->id)
            ->where(
                'last_sent_at',
                '>=',
                now()->subHour()
            )
            ->count();

        if (
            $recentlySent ||
            $hourlyCount >= self::MAX_SENDS_PER_HOUR
        ) {

            throw ValidationException::withMessages([
                'otp' =>
                    'Too many verification requests. Please try again later.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Account Eligibility
    |--------------------------------------------------------------------------
    */

    private function isEligible(User $user): bool
    {
        return $user->isActive()

            && !$user->requiresPasswordSetup()

            && in_array(
                $user->role?->name,
                ['Admin', 'Doctor', 'Assistant', 'Surveyor'],
                true
            );
    }

    private function ensureEligible(User $user): void
    {
        if (!$this->isEligible($user)) {

            throw ValidationException::withMessages([
                'email' =>
                    'Account access is not authorized.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Deliver OTP Email
    |--------------------------------------------------------------------------
    */

    private function deliver(
        LoginOtp $otp,
        string $email,
        string $code
    ): void {

        try {

            // Require an approved email transport.
            // Never send OTP codes through the log mailer.

            $mailer = config('mail.default');

            if (
                !in_array($mailer, ['smtp', 'brevo', 'resend', 'gmail'], true) ||
                config("mail.mailers.{$mailer}.transport") !== $mailer
            ) {
                throw new RuntimeException(
                    'Secure mail transport unavailable.'
                );
            }

            // Send the professional HTML verification email.

            $sent = Mail::mailer($mailer)->send(
                'emails.login-otp',
                [
                    'code' => $code,
                ],
                function ($message) use ($email) {

                    $message
                        ->to($email)
                        ->subject(
                            'Fatty Liver System - Login Verification'
                        );
                }
            );

            if ($sent === null) {

                throw new RuntimeException(
                    'Verification email was not sent.'
                );
            }

        } catch (Throwable $exception) {

            // Invalidate the challenge after delivery failure.

            $this->revoke(
                $otp->user_id,
                $otp->challenge_id
            );

            app(AuthSecurityMonitor::class)->otpDeliveryFailed(
                $email,
                (string) request()->ip()
            );

            // Do not log the actual OTP or email credentials.

            Log::warning('Login verification email delivery failed.', [
                'exception_type' => get_class($exception),

                'failure_reason' => match ($exception->getMessage()) {
                    'Secure mail transport unavailable.' => 'invalid_mail_transport',
                    'Verification email was not sent.' => 'email_not_sent',
                    'Application key unavailable.' => 'missing_app_key',
                    default => 'other_mail_failure',
                },

                'configured_mailer' => config('mail.default'),

                'resend_transport' => config('mail.mailers.resend.transport'),

                'resend_key_configured' => filled(config('services.resend.key')),
            ]);

            throw ValidationException::withMessages([
                'otp' => app()->getLocale() === 'bn'

                    ? 'যাচাইকরণ কোড পাঠানো যায়নি। অনুগ্রহ করে পরে আবার চেষ্টা করুন।'

                    : 'Unable to send verification code. Please try again later.',
            ]);
        }
    }

    public function isAccountBlocked(int $userId): bool
    {
        return RateLimiter::tooManyAttempts(
            $this->accountAttemptKey($userId),
            self::MAX_ACCOUNT_FAILURES
        );
    }

    public function recordAccountFailure(int $userId): void
    {
        RateLimiter::hit(
            $this->accountAttemptKey($userId),
            self::ACCOUNT_FAILURE_WINDOW
        );
    }

    public function accountRetryAfter(int $userId): int
    {
        if (!$this->isAccountBlocked($userId)) {
            return 0;
        }

        return RateLimiter::availableIn(
            $this->accountAttemptKey($userId)
        );
    }

    private function accountAttemptKey(int $userId): string
    {
        return 'auth:otp:account:' . hash_hmac(
            'sha256',
            (string) $userId,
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

            throw new RuntimeException(
                'Application key unavailable.'
            );
        }

        return $secret;
    }
}