<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $user = Auth::guard('web')->user();

        /*
        |--------------------------------------------------------------------------
        | Allow Guest Requests
        |--------------------------------------------------------------------------
        */

        if (!$user) {

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Active Account
        |--------------------------------------------------------------------------
        */

        if (!$user->isActive()) {

            return $this->denyAccess(
                $request,
                __('account_messages.inactive_account')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Authorized Role
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $user->role?->name,
                ['Admin', 'Doctor', 'Assistant', 'Surveyor'],
                true
            )
        ) {

            return $this->denyAccess(
                $request,
                __('account_messages.unauthorized_account')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Password Fingerprint
        |--------------------------------------------------------------------------
        */

        $sessionFingerprint = $request->session()->get(
            'auth_password_fingerprint'
        );

        $currentFingerprint = hash(
            'sha256',
            $user->getAuthPassword()
        );

        if (
            !is_string($sessionFingerprint) ||

            !hash_equals(
                $currentFingerprint,
                $sessionFingerprint
            )
        ) {

            return $this->denyAccess(
                $request,
                __('account_messages.session_expired')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Always Permit Logout
        |--------------------------------------------------------------------------
        */

        if ($request->routeIs('logout')) {

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | First-Time Password Setup Protection
        |--------------------------------------------------------------------------
        */

        $fingerprint = $request->session()->get(
            'first_password_fingerprint'
        );

        if (
            $fingerprint !== null &&

            (
                !is_string($fingerprint) ||

                !hash_equals(
                    $currentFingerprint,
                    $fingerprint
                )
            )
        ) {

            return $this->denyAccess(
                $request,
                __('account_messages.credentials_changed')
            );
        }

        if ($user->requiresPasswordSetup()) {

            if (
                !$user->hasValidTemporaryPassword() ||
                !$fingerprint
            ) {

                return $this->denyAccess(
                    $request,
                    __('account_messages.invalid_temporary_password')
                );
            }

            // Restricted password-setup session.

            if (
                $request->routeIs(
                    'first-password.show',
                    'first-password.store',
                    'language.switch'
                )
            ) {

                return $next($request);
            }

            if ($request->expectsJson()) {

                return response()->json([
                    'message' =>
                        __('account_messages.complete_password_setup'),
                ], 403);
            }

            return redirect()->route(
                'first-password.show'
            );
        }

        // Previously verified non-Admin accounts
        // do not require OTP for every login.

        if (!$user->requiresLoginOtp()) {
            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | Mandatory Email OTP Verification
        |--------------------------------------------------------------------------
        */

        $verifiedUserId = $request->session()->get(
            'otp_verified_user_id'
        );

        $verifiedAt = $request->session()->get(
            'otp_verified_at'
        );

        if (
            !is_int($verifiedUserId) ||

            $verifiedUserId !== (int) $user->id ||

            !is_int($verifiedAt) ||

            $verifiedAt <= 0 ||

            $verifiedAt > now()->timestamp
        ) {

            return $this->denyAccess(

                $request,

                app()->getLocale() === 'bn'

                ? 'ইমেইল যাচাইকরণ প্রয়োজন। অনুগ্রহ করে পুনরায় সাইন ইন করুন।'

                : 'Email verification is required. Please sign in again.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Allow Authorized Request
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }

    /*
    |--------------------------------------------------------------------------
    | Deny Access and Invalidate Session
    |--------------------------------------------------------------------------
    */

    private function denyAccess(
        Request $request,
        string $message
    ): Response {

        $locale = app()->getLocale();

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if (in_array($locale, ['en', 'bn'], true)) {

            $request->session()->put(
                'locale',
                $locale
            );
        }

        if ($request->expectsJson()) {

            return response()->json([
                'message' => $message,
            ], 403);
        }

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => $message,
            ]);
    }
}