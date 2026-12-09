<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthSecurityMonitor;
use App\Services\LoginAttemptLimiter;
use App\Services\LoginOtpService;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Secure Login with Email OTP
    |--------------------------------------------------------------------------
    */

    public function login(
        Request $request,
        LoginAttemptLimiter $limiter,
        AuthSecurityMonitor $monitor,
        LoginOtpService $otpService
    ): RedirectResponse {

        // 1. Validate credentials.

        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        // 2. Normalize email and IP.

        $email = Str::lower(
            trim($credentials['email'])
        );

        $ip = (string) $request->ip();

        $credentials['email'] = $email;

        // 3. Check login restrictions.

        if ($limiter->isBlocked($email, $ip)) {

            $monitor->blocked(
                $email,
                $ip,
                $limiter->retryAfter($email, $ip)
            );

            throw ValidationException::withMessages([
                'email' =>
                    __('account_messages.too_many_attempts'),
            ]);
        }

        // 4. Require an active account.

        $credentials['is_active'] = true;

        $credentials['status'] = 'active';

        $guard = Auth::guard('web');

        // 5. Verify password without persistent login.

        if (!$guard->once($credentials)) {

            $limiter->recordFailure(
                $email,
                $ip
            );

            $monitor->failed(
                $email,
                $ip
            );

            if ($limiter->isBlocked($email, $ip)) {

                $monitor->rateLimitReached(
                    $email,
                    $ip,
                    $limiter->retryAfter($email, $ip)
                );
            }

            throw ValidationException::withMessages([
                'email' =>
                    __('account_messages.invalid_credentials'),
            ]);
        }

        $user = $guard->user();

        // Remove request-only authentication immediately.

        $guard->forgetUser();

        $user->load('role');

        // 6. Verify authorized account role.

        if (
            !$user->isActive() ||
            !in_array(
                $user->role?->name,
                [
                    'Admin',
                    'Doctor',
                    'Assistant',
                    'Surveyor',
                ],
                true
            )
        ) {

            $this->clearSession($request);

            $limiter->recordFailure(
                $email,
                $ip
            );

            $monitor->unauthorizedRole(
                $email,
                $ip
            );

            if ($limiter->isBlocked($email, $ip)) {

                $monitor->rateLimitReached(
                    $email,
                    $ip,
                    $limiter->retryAfter($email, $ip)
                );
            }

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' =>
                        __('account_messages.unauthorized_account'),
                ]);
        }

        // Preserve language preference.

        $locale = app()->getLocale();

        /*
        |--------------------------------------------------------------------------
        | First-Time Password Setup
        |--------------------------------------------------------------------------
        */

        if ($user->requiresPasswordSetup()) {

            if (!$user->hasValidTemporaryPassword()) {

                $this->clearSession($request);

                $limiter->recordFailure(
                    $email,
                    $ip
                );

                $monitor->expiredTemporaryPassword(
                    $email,
                    $ip
                );

                if ($limiter->isBlocked($email, $ip)) {

                    $monitor->rateLimitReached(
                        $email,
                        $ip,
                        $limiter->retryAfter($email, $ip)
                    );
                }

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' =>
                            __('account_messages.temporary_password_expired'),
                    ]);
            }

            // Create a restricted password-setup session.

            $request->session()->invalidate();

            $guard->login($user, false);

            $request->session()->regenerate();

            $request->session()->regenerateToken();

            $request->session()->put(
                'locale',
                $locale
            );

            $fingerprint = hash(
                'sha256',
                $user->getAuthPassword()
            );

            $request->session()->put(
                'auth_password_fingerprint',
                $fingerprint
            );

            $request->session()->put(
                'first_password_fingerprint',
                $fingerprint
            );

            $limiter->clearSuccessfulLogin(
                $email,
                $ip
            );

            StudyAudit::record(
                'temporary_login',
                $user
            );

            return redirect()->route(
                'first-password.show'
            );
        }

        // Allow previously verified users to sign in
// without requesting another email OTP.

        if (!$user->requiresLoginOtp()) {

            $request->session()->invalidate();

            $guard->login($user, false);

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

            $limiter->clearSuccessfulLogin(
                $email,
                $ip
            );

            $user->last_login_at = now();

            $user->save();

            StudyAudit::login($user->id);

            return redirect()->route(
                $user->hasRole('Surveyor')
                ? 'surveyor.dashboard'
                : 'dashboard'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Start Pending OTP Authentication
        |--------------------------------------------------------------------------
        */

        // Remove all previous session authentication data.

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $request->session()->put(
            'locale',
            $locale
        );

        $startedAt = now()->timestamp;

        // Generate, store and deliver OTP.

        try {

            $otp = $otpService->issue($user);

        } catch (ValidationException $exception) {

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => $locale === 'bn'
                        ? 'যাচাইকরণ কোড পাঠানো যায়নি। কিছুক্ষণ পর আবার চেষ্টা করুন।'
                        : 'Unable to send verification code. Please try again later.',
                ]);
        }

        // Store pending challenge in the server-side session.

        $request->session()->put(
            'pending_login',
            [
                'user_id' => (int) $user->id,

                'challenge_id' => $otp->challenge_id,

                'started_at' => $startedAt,
            ]
        );

        // Password verification succeeded.

        $limiter->clearSuccessfulLogin(
            $email,
            $ip
        );

        /*
         * Do not create an authenticated session here.
         *
         * Do not update last_login_at here.
         *
         * Do not record a successful login here.
         *
         * OtpController completes those operations
         * only after successful OTP verification.
         */

        return redirect()->route('otp.show');
    }

    /*
    |--------------------------------------------------------------------------
    | Secure Logout
    |--------------------------------------------------------------------------
    */

    public function logout(
        Request $request
    ): RedirectResponse {

        $userId = Auth::id();

        try {

            if ($userId !== null) {

                StudyAudit::logout($userId);
            }

        } finally {

            $this->clearSession($request);
        }

        return redirect()->route('login');
    }

    /*
    |--------------------------------------------------------------------------
    | Clear Authentication Session
    |--------------------------------------------------------------------------
    */

    private function clearSession(
        Request $request
    ): void {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }
}