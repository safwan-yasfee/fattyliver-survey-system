
@extends('layouts.auth')

@section('title', 'Sign In')

@push('styles')
<style>
    .login-page {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        font-family: 'Inter', sans-serif;
        background: #f4f7fb;
    }

    .login-brand {
        background: linear-gradient(
            145deg, #102b46, #18566c
        );
        color: white;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-brand-icon {
        font-size: 48px;
        color: #8ddbd5;
        margin-bottom: 20px;
    }

    .login-brand h1 {
        font-size: clamp(30px, 4vw, 48px);
        font-weight: 800;
        line-height: 1.2;
        margin: 25px 0;
    }

    .login-brand p {
        color: #d2e4ed;
        line-height: 1.8;
        max-width: 450px;
    }

    .login-eyebrow {
        color: #8ddbd5;
        letter-spacing: 2px;
        font-size: 12px;
        font-weight: 600;
    }

    .login-form-panel {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px;
    }

    .login-form-card {
        background: white;
        width: 100%;
        max-width: 440px;
        padding: 38px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 12px 40px rgba(16, 43, 70, .08);
    }

    .login-form-card h2 {
        color: #102b46;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .login-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .login-label {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .login-input {
        display: block;
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: white;
        font-size: 14px;
        outline: none;
    }

    .login-input:focus {
        border-color: #24638a;
        box-shadow: 0 0 0 3px rgba(36, 99, 138, .12);
    }

    .login-field {
        margin-bottom: 20px;
    }

    .login-submit {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 9px;
        background: #173e60;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .login-submit:hover {
        background: #102b46;
    }

    .login-forgot {
        display: block;
        text-align: right;
        font-size: 13px;
        margin: 12px 0 22px;
        color: #24638a;
        text-decoration: none;
    }

    .login-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .login-success {
        background: #ecfdf5;
        color: #166534;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .login-footer {
        text-align: center;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 25px;
    }

    @media (max-width: 768px) {
        .login-page {
            grid-template-columns: 1fr;
        }

        .login-brand {
            padding: 35px 25px;
        }

        .login-form-panel {
            padding: 25px 15px;
        }

        .login-form-card {
            padding: 28px;
        }
    }
</style>
@endpush

@section('content')

<main class="login-page">

    {{-- Left branding section --}}

    <section class="login-brand">

        <div class="login-brand-icon">
            <i class="bi bi-heart-pulse"
               aria-hidden="true"></i>
        </div>

        <h3>Fatty Liver Research & Management</h3>

        <span class="login-eyebrow">
            CLINICAL STUDY WORKSPACE
        </span>

        <h1>
            Better records.<br>
            Better care.
        </h1>

        <p>
            A connected workspace for patient records,
            clinical follow-up and research.
        </p>

        <p>
            Secure information management for authorized
            healthcare and research professionals.
        </p>

    </section>

    {{-- Right login section --}}

    <section class="login-form-panel">

        <div class="login-form-card">

            <h2>Welcome back</h2>

            <p class="login-description">
                Sign in to access your clinical workspace.
            </p>

            {{-- Validation errors --}}

            @if ($errors->any())
                <div class="login-error" role="alert">

                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>
            @endif

            {{-- Success message --}}

            @if (session('status'))
                <div class="login-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Login form --}}

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="login-field">

                    <label for="login-email"
                           class="login-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="login-email"
                        name="email"
                        class="login-input"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        autocomplete="username"
                        required
                        autofocus
                    >

                </div>

                <div class="login-field">

                    <label for="login-password"
                           class="login-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        class="login-input"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                @if (Route::has('password.request'))

                    <a href="{{ route('password.request') }}"
                       class="login-forgot">
                        Forgot password?
                    </a>

                @endif

                <button type="submit" class="login-submit">
                    <i class="bi bi-box-arrow-in-right me-2"
                       aria-hidden="true"></i>
                    Sign In
                </button>

            </form>

            <div class="login-footer">

                <i class="bi bi-shield-lock"
                   aria-hidden="true"></i>

                Authorized users only.

                <div>
                    Contact your administrator for account access.
                </div>

                <div class="mt-3">
                    &copy; {{ date('Y') }}
                    Fatty Liver Research & Management
                </div>

            </div>

        </div>

    </section>

</main>

@endsection
