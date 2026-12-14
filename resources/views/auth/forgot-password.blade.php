@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')

<link rel="stylesheet"
      href="{{ asset('css/password-recovery.css') }}">

<div class="recovery-page">

    <div class="recovery-card">

        <div class="recovery-icon">
            <i class="bi bi-shield-lock"
               aria-hidden="true"></i>
        </div>

        <div class="recovery-brand">
            Fatty Liver Research System
        </div>

        <h1 class="recovery-title">
            Forgot Password?
        </h1>

        <p class="recovery-description">
            Enter your registered email address
            to securely recover access to your
            account.
        </p>

        {{-- Success Message --}}

        @if(session('status'))

            <div class="alert alert-success"
                 role="status">

                <i class="bi bi-check-circle me-2"
                   aria-hidden="true"></i>

                {{ session('status') }}

            </div>

        @endif

        {{-- Validation Errors --}}

        @if($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <form method="POST"
              action="{{ route('password.email') }}">

            @csrf

            <div class="mb-4">

                <label for="email"
                       class="form-label">

                    Registered Email Address

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-envelope"
                           aria-hidden="true"></i>

                    </span>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        maxlength="255"
                        autocomplete="email"
                        required
                        autofocus
                    >

                </div>

            </div>

            <button type="submit"
                    class="btn recovery-button">

                <i class="bi bi-send me-2"
                   aria-hidden="true"></i>

                Send Reset Link

            </button>

        </form>

        <div class="recovery-security">

            <i class="bi bi-shield-check"
               aria-hidden="true"></i>

            <div>
                For your security, the password
                reset link expires after
                {{ config('auth.passwords.users.expire', 30) }}
                minutes.
            </div>

        </div>

        <a href="{{ route('login') }}"
           class="recovery-back">

            <i class="bi bi-arrow-left me-2"
               aria-hidden="true"></i>

            Back to Sign In

        </a>

        <div class="recovery-footer">

            <i class="bi bi-lock me-1"
               aria-hidden="true"></i>

            Secure access &bull;
            Authorized personnel only

        </div>

    </div>

</div>

@endsection