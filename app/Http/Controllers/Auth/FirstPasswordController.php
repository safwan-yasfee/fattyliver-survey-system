<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LoginOtp;
use Illuminate\Support\Facades\Password as PasswordBroker;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FirstPasswordController extends Controller
{
    public function show(
        Request $request
    ): \Symfony\Component\HttpFoundation\Response {
        $user = $request->user();

        if (!$user || !$user->isActive()) {
            abort(403);
        }

        if (!$user->requiresPasswordSetup()) {
            return redirect()->route('dashboard');
        }

        if (!$user->hasValidTemporaryPassword()) {
            return $this->expired($request);
        }

        return response()
            ->view('auth.first-password', [
                'user' => $user,
            ])
            ->header('Cache-Control', 'no-store');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
                'max:255',
            ],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                'max:72',

                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $userId = $request->user()->id;

        DB::transaction(function () use ($userId, $validated) {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($userId);

            abort_unless($user->isActive(), 403);

            abort_unless(
                $user->hasValidTemporaryPassword(),
                403,
                __('account_messages.temporary_password_changed')
            );

            if (
                !Hash::check(
                    $validated['current_password'],
                    $user->password
                )
            ) {
                throw ValidationException::withMessages([
                    'current_password' =>
                        __('account_messages.incorrect_temporary_password'),
                ]);
            }

            $user->password = Hash::make(
                $validated['password']
            );

            $user->password_set_at = now();
            $user->temporary_password_expires_at = null;
            $user->remember_token = null;

            $user->save();

            // Invalidate existing password reset tokens.

            PasswordBroker::deleteToken($user);

            // Revoke outstanding login OTP challenges.

            LoginOtp::query()
                ->where('user_id', $user->getKey())
                ->whereNull('consumed_at')
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                ]);

            // Revoke existing database-backed sessions.

            if (config('session.driver') === 'database') {

                DB::connection(config('session.connection'))
                    ->table(config('session.table', 'sessions'))
                    ->where('user_id', $user->getKey())
                    ->delete();
            }

            // Record password setup activity.

            StudyAudit::record(
                'password_setup',
                $user
            );
        });

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'status',
                __('account_messages.password_created')
            );
    }

    private function expired(
        Request $request
    ): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' =>
                    __('account_messages.temporary_password_expired'),
            ]);
    }
}