@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')

<link rel="stylesheet"
      href="{{ asset('css/password-recovery.css') }}">

<div class="recovery-page">

    <div class="recovery-card">

        <div class="recovery-icon">

            <i class="bi bi-key"
               aria-hidden="true"></i>

        </div>

        <div class="recovery-brand">
            Fatty Liver Research System
        </div>

        <h1 class="recovery-title">
            Reset Password
        </h1>

        <p class="recovery-description">
            Create a new secure password
            for your account.
        </p>

        @if($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <form method="POST"
              action="{{ route('password.update') }}">

            @csrf

            <input type="hidden"
                   name="token"
                   value="{{ $token }}">

            {{-- Email Address --}}

            <div class="mb-3">

                <label for="email"
                       class="form-label">

                    Email Address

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
                        value="{{ old('email', $email) }}"
                        maxlength="255"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            {{-- New Password --}}

            <div class="mb-3">

                <label for="password"
                       class="form-label">

                    New Password

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-lock"
                           aria-hidden="true"></i>

                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter new password"
                        minlength="12"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <div class="password-hint">

                    Minimum 12 characters.

                </div>

            </div>

            {{-- Confirm Password --}}

            <div class="mb-4">

                <label for="password_confirmation"
                       class="form-label">

                    Confirm New Password

                </label>

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-lock"
                           aria-hidden="true"></i>

                    </span>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm new password"
                        minlength="12"
                        maxlength="72"
                        autocomplete="new-password"
                        required
                    >

                </div>

            </div>

            <button type="submit"
                    class="btn recovery-button">

                <i class="bi bi-check-circle me-2"
                   aria-hidden="true"></i>

                Reset Password

            </button>

        </form>

        <div class="recovery-security">

            <i class="bi bi-shield-check"
               aria-hidden="true"></i>

            <div>
                Choose a strong, unique password
                that you do not use for other
                accounts.
            </div>

        </div>

        <a href="{{ route('password.request') }}"
           class="recovery-back">

            Request a new reset link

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