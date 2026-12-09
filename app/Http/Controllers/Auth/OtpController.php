<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthSecurityMonitor;
use App\Models\LoginOtp;
use App\Models\User;
use App\Services\LoginOtpService;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OtpController extends Controller
{
    private const PENDING_LIFETIME = 900;

    /*
    |--------------------------------------------------------------------------
    | Show OTP Verification Page
    |--------------------------------------------------------------------------
    */

    public function show(Request $request): Response|RedirectResponse
    {
        $pending = $this->pendingLogin($request);

        if (!$pending) {
            return $this->restartLogin($request);
        }

        $otp = LoginOtp::query()
            ->where('user_id', $pending['user_id'])
            ->where('challenge_id', $pending['challenge_id'])
            ->first();

        if (
            !$otp ||
            $otp->isConsumed() ||
            $otp->isRevoked() ||
            $otp->hasReachedAttemptLimit()
        ) {
            return $this->restartLogin($request);
        }

        return response()
            ->view('auth.otp-verification', [
                'expiresAt' => $otp->expires_at,
                'canResend' => $otp->canResend(),
                'remainingAttempts' => max(
                    0,
                    LoginOtp::MAX_ATTEMPTS - $otp->attempts
                ),
                'isExpired' => $otp->isExpired(),
            ])
            ->header('Cache-Control', 'no-store, private')
            ->header('Pragma', 'no-cache')
            ->header('Referrer-Policy', 'no-referrer');
    }

    /*
    |--------------------------------------------------------------------------
    | Verify OTP
    |--------------------------------------------------------------------------
    */

    public function verify(
        Request $request,
        LoginOtpService $service,
        AuthSecurityMonitor $monitor
    ): RedirectResponse {

        $pending = $this->pendingLogin($request);

        if (!$pending) {
            return $this->restartLogin($request);
        }

        $validated = $request->validate([
            'otp' => [
                'required',
                'string',
                'regex:/\A[0-9]{6}\z/',
            ],
        ]);

        $userId = $pending['user_id'];

        $challengeId = $pending['challenge_id'];

        $ip = (string) $request->ip();

        $locale = app()->getLocale();

        $account = User::query()->find($userId);

        if (!$account) {
            return $this->restartLogin($request);
        }

        $email = $account->email;

        // 1. Check account-wide OTP restrictions.

        if ($service->isAccountBlocked($userId)) {

            $monitor->otpBlocked(
                $email,
                $ip,
                $service->accountRetryAfter($userId)
            );

            throw ValidationException::withMessages([
                'otp' => $locale === 'bn'
                    ? 'অনেকবার ভুল কোড দেওয়া হয়েছে। কিছুক্ষণ পর আবার চেষ্টা করুন।'
                    : 'Too many verification attempts. Please try again later.',
            ]);
        }

        // 2. Verify account and OTP atomically.

        $user = DB::transaction(function () use ($service, $userId, $challengeId, $validated) {

            $account = User::query()
                ->lockForUpdate()
                ->find($userId);

            if (
                !$account ||
                !$account->isActive() ||
                $account->requiresPasswordSetup() ||
                !in_array(
                    $account->role?->name,
                    ['Admin', 'Doctor', 'Assistant', 'Surveyor'],
                    true
                )
            ) {
                return null;
            }

            if (
                !$service->verify(
                    $userId,
                    $challengeId,
                    $validated['otp']
                )
            ) {
                return null;
            }

            // Record the first successful email verification.
            if ($account->email_verified_at === null) {
                $account->email_verified_at = now();
            }

            // Record successful login.
            $account->last_login_at = now();

            $account->save();

            StudyAudit::login($account->id);
            return $account;
        });

        // 3. Record unsuccessful OTP verification.

        if (!$user) {

            $monitor->otpFailed(
                $email,
                $ip
            );

            if ($service->isAccountBlocked($userId)) {

                $monitor->otpBlocked(
                    $email,
                    $ip,
                    $service->accountRetryAfter($userId)
                );
            }

            throw ValidationException::withMessages([
                'otp' => $locale === 'bn'
                    ? 'যাচাইকরণ কোডটি ভুল অথবা মেয়াদোত্তীর্ণ।'
                    : 'Invalid or expired verification code.',
            ]);
        }

        // 4. Remove pending authentication session.

        $request->session()->invalidate();

        // 5. Create fully authenticated session.

        Auth::guard('web')->login($user, false);

        $request->session()->regenerate();

        $request->session()->regenerateToken();

        $request->session()->put(
            'locale',
            $locale
        );

        $request->session()->put(
            'auth_password_fingerprint',
            hash('sha256', $user->getAuthPassword())
        );

        $request->session()->put(
            'otp_verified_user_id',
            (int) $user->id
        );

        $request->session()->put(
            'otp_verified_at',
            now()->timestamp
        );

        return redirect()->route(
            $user->hasRole('Surveyor')
            ? 'surveyor.dashboard'
            : 'dashboard'
        );
    }
    /*
    |--------------------------------------------------------------------------
    | Resend OTP
    |--------------------------------------------------------------------------
    */

    public function resend(
        Request $request,
        LoginOtpService $service
    ): RedirectResponse {

        $pending = $this->pendingLogin($request);

        if (!$pending) {
            return $this->restartLogin($request);
        }

        $otp = $service->resend(
            $pending['user_id'],
            $pending['challenge_id']
        );

        $pending['challenge_id'] = $otp->challenge_id;

        $request->session()->put(
            'pending_login',
            $pending
        );

        return redirect()
            ->route('otp.show')
            ->with(
                'status',
                app()->getLocale() === 'bn'
                ? 'নতুন যাচাইকরণ কোড পাঠানো হয়েছে।'
                : 'A new verification code has been sent.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel OTP Verification
    |--------------------------------------------------------------------------
    */

    public function cancel(
        Request $request,
        LoginOtpService $service
    ): RedirectResponse {

        $pending = $this->pendingLogin($request);

        try {

            if ($pending) {

                $service->revoke(
                    $pending['user_id'],
                    $pending['challenge_id']
                );
            }

        } finally {

            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Pending Login Session
    |--------------------------------------------------------------------------
    */

    private function pendingLogin(Request $request): ?array
    {
        // OTP endpoints are for users who have not
        // completed full authentication.

        if (Auth::guard('web')->check()) {
            return null;
        }

        $pending = $request->session()->get('pending_login');

        if (
            !is_array($pending) ||
            !isset(
            $pending['user_id'],
            $pending['challenge_id'],
            $pending['started_at']
        )
        ) {
            return null;
        }

        if (
            !is_int($pending['user_id']) ||
            $pending['user_id'] <= 0 ||
            !is_string($pending['challenge_id']) ||
            !preg_match(
                '/\A[a-f0-9]{64}\z/',
                $pending['challenge_id']
            ) ||
            !is_int($pending['started_at'])
        ) {
            return null;
        }

        $age = now()->timestamp - $pending['started_at'];

        if ($age < 0 || $age >= self::PENDING_LIFETIME) {
            return null;
        }

        return $pending;
    }

    /*
    |--------------------------------------------------------------------------
    | Restart Authentication
    |--------------------------------------------------------------------------
    */

    private function restartLogin(
        Request $request
    ): RedirectResponse {

        $request->session()->forget('pending_login');

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => app()->getLocale() === 'bn'
                    ? 'অনুগ্রহ করে পুনরায় সাইন ইন করুন।'
                    : 'Please sign in again.',
            ]);
    }
}