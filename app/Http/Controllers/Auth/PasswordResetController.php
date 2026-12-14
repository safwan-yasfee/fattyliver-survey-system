<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Throwable;
use App\Models\User;
use App\Models\LoginOtp;
use App\Services\AuthSecurityMonitor;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Forgot Password Form
    |--------------------------------------------------------------------------
    */

    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /*
    |--------------------------------------------------------------------------
    | Eligible Account Credentials
    |--------------------------------------------------------------------------
    */

    private function eligibleCredentials(string $email): array
    {
        return [
            'email' => $email,
            'is_active' => true,
            'status' => 'active',

            function ($query) {
                $query->whereNotNull('approved_at')
                    ->whereNotNull('password_set_at')
                    ->whereNotNull('role_id');
            },
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Send Password Reset Link
    |--------------------------------------------------------------------------
    */
    public function sendResetLink(
        Request $request
    ): RedirectResponse {

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
            ],
        ]);

        $delivery = DB::transaction(function () use ($validated) {

            $account = User::query()
                ->where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            $delivery = null;

            $credentials = array_merge(
                $this->eligibleCredentials($validated['email']),
                ['id' => $account?->getKey()]
            );

            Password::broker()->sendResetLink(
                $credentials,

                function (User $user, string $token) use (&$delivery) {

                    $delivery = [
                        'user' => $user,
                        'token' => $token,
                    ];

                    return Password::ResetLinkSent;
                }
            );

            return $delivery;
        });

        // Send email after the database transaction completes.

        if ($delivery !== null) {

            try {

                $delivery['user']->sendPasswordResetNotification(
                    $delivery['token']
                );

                event(
                    new PasswordResetLinkSent($delivery['user'])
                );

            } catch (Throwable $exception) {

                app(AuthSecurityMonitor::class)
                    ->passwordResetDeliveryFailed(
                        $validated['email'],
                        (string) $request->ip()
                    );
            }
        }

        return back()->with(
            'status',
            'If your account is eligible, a password reset link will be sent to your registered email address.'
        );
    }
    /*
    |--------------------------------------------------------------------------
    | Reset Password Form
    |--------------------------------------------------------------------------
    */

    public function showResetForm(
        Request $request,
        string $token
    ): View {

        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(
        Request $request
    ): RedirectResponse {

        $validated = $request->validate([

            'token' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
            ],
        ]);

        $status = DB::transaction(function () use ($validated, $request) {

            // Lock the account before the broker validates the token.

            $lockedUser = User::query()
                ->where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            $credentials = array_merge(

                $this->eligibleCredentials(
                    $validated['email']
                ),

                ['id' => $lockedUser?->getKey()],

                $request->only(
                    'password',
                    'password_confirmation',
                    'token'
                )
            );

            return Password::broker()->reset(

                $credentials,

                function (User $user, string $password): void {

                    if (
                        !$user->isActive()
                        || $user->approved_at === null
                        || $user->requiresPasswordSetup()
                        || $user->role === null
                    ) {
                        throw ValidationException::withMessages([
                            'email' => 'This reset link is invalid or expired.',
                        ]);
                    }

                    // Update the password.

                    $user->forceFill([
                        'password' => Hash::make($password),
                        'password_set_at' => now(),
                        'temporary_password_expires_at' => null,
                    ]);

                    $user->setRememberToken(
                        Str::random(60)
                    );

                    $user->save();

                    // Revoke pending OTP challenges.

                    LoginOtp::query()
                        ->where('user_id', $user->getKey())
                        ->whereNull('consumed_at')
                        ->whereNull('revoked_at')
                        ->update([
                            'revoked_at' => now(),
                        ]);

                    // Revoke database-backed sessions.

                    if (config('session.driver') === 'database') {

                        DB::connection(config('session.connection'))
                            ->table(
                                config('session.table', 'sessions')
                            )
                            ->where('user_id', $user->getKey())
                            ->delete();
                    }

                    event(new PasswordReset($user));

                    // Laravel consumes the token automatically
                    // before the outer transaction completes.
                }
            );
        });

        if ($status === Password::PasswordReset) {

            app(AuthSecurityMonitor::class)
                ->passwordResetSucceeded(
                    $validated['email'],
                    (string) $request->ip()
                );

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Password reset successfully. Sign in with your new password.'
                );
        }

        app(AuthSecurityMonitor::class)
            ->passwordResetFailed(
                $validated['email'],
                (string) $request->ip()
            );

        return back()
            ->withErrors([
                'email' => 'This reset link is invalid or expired. Request a new link.',
            ])
            ->withInput(
                $request->only('email')
            );
    }
}