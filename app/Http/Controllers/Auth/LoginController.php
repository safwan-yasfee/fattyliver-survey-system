<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Support\StudyAudit;

class LoginController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid credentials or inactive account.',
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user()->load('role');

        if (
            !$user->isActive() || !$user->role ||
            !in_array(
                $user->role->name,
                ['Admin', 'Doctor', 'Assistant'],
                true
            )
        ) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Account access is not authorized.',
                ]);
        }

        // Record successful login
        StudyAudit::login($user->id);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();

        try {
            // Record logout activity
            if ($userId !== null) {
                StudyAudit::logout($userId);
            }
        } finally {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }
}