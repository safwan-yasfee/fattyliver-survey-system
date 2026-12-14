@extends('layouts.auth')

@section('title', __('ui.login'))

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
            background: linear-gradient(145deg, #102b46, #18566c);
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

                <i class="bi bi-heart-pulse" aria-hidden="true"></i>

            </div>

            <h3>
                {{ __('ui.brand_name') }}
                {{ __('ui.brand_subtitle') }}
            </h3>

            <span class="login-eyebrow">
                {{ __('ui.clinical_study_workspace') }}
            </span>

            <h1>
                {{ __('ui.better_records') }}
                <br>
                {{ __('ui.better_care') }}
            </h1>

            <p>
                {{ __('ui.brand_description') }}
            </p>

            <p>
                {{ __('ui.secure_description') }}
            </p>

        </section>

        {{-- Right login section --}}

        <section class="login-form-panel">

            <div class="login-form-card">

                {{-- Language switcher --}}

                <div class="d-flex justify-content-end mb-4">

                    @include('partials.language-switcher')

                </div>

                <h2>
                    {{ __('ui.welcome_back') }}
                </h2>

                <p class="login-description">
                    {{ __('ui.login_description') }}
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

                        <label for="login-email" class="login-label">

                            {{ __('ui.email') }}

                        </label>

                        <input type="email" id="login-email" name="email" class="login-input" value="{{ old('email') }}"
                            placeholder="{{ __('ui.enter_email') }}" autocomplete="username" required autofocus>

                    </div>

                    <div class="login-field">

                        <label for="login-password" class="login-label">

                            {{ __('ui.password') }}

                        </label>

                        <input type="password" id="login-password" name="password" class="login-input"
                            placeholder="{{ __('ui.enter_password') }}" autocomplete="current-password" required>

                    </div>
                    <a href="{{ route('password.request') }}" class="login-forgot mb-3">

                        {{ app()->getLocale() === 'bn'
        ? 'পাসওয়ার্ড ভুলে গেছেন?'
        : 'Forgot Password?' }}

                    </a>

                    <button type="submit" class="login-submit">

                        <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>

                        {{ __('ui.login') }}

                    </button>

                </form>

                <div class="login-footer">

                    <i class="bi bi-shield-lock" aria-hidden="true"></i>

                    {{ __('ui.authorized_only') }}

                    <div>
                        {{ __('ui.contact_admin') }}
                    </div>

                    <div class="mt-3">

                        &copy; {{ date('Y') }}

                        {{ __('ui.brand_name') }}
                        {{ __('ui.brand_subtitle') }}

                    </div>
                    <div class="login-footer">

                        <i class="bi bi-shield-lock" aria-hidden="true"></i>

                        {{ __('ui.authorized_only') }}

                        <div>
                            {{ __('ui.contact_admin') }}
                        </div>

                        {{-- NEW: Public Legal Links --}}

                        <div class="mt-3">

                            <a href="{{ route('privacy-policy') }}" class="text-decoration-none">
                                Privacy Policy
                            </a>

                            <span class="mx-2">|</span>

                            <a href="{{ route('terms-of-service') }}" class="text-decoration-none">
                                Terms of Service
                            </a>

                        </div>

                        {{-- Existing Copyright Section --}}

                        <div class="mt-3">

                            &copy; {{ date('Y') }}

                            {{ __('ui.brand_name') }}
                            {{ __('ui.brand_subtitle') }}

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

@endsection