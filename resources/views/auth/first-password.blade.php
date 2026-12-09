@extends('layouts.auth')

@section('title', app()->getLocale() === 'bn'
    ? 'আপনার পাসওয়ার্ড নির্ধারণ করুন'
    : 'Set Your Password')

@section('content')

<style>
    .setup-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(
            135deg,
            #102b46,
            #18566c
        );
        padding: 25px;
    }

    .setup-card {
        width: 100%;
        max-width: 480px;
        background: white;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,.15);
    }

    .setup-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 20px;
        border-radius: 18px;
        background: #eaf3fb;
        color: #176da3;
        display: grid;
        place-items: center;
        font-size: 28px;
    }

    .setup-card .form-control {
        min-height: 46px;
        border-radius: 9px;
    }

    .setup-card .btn {
        min-height: 46px;
        border-radius: 9px;
        font-weight: 600;
    }
</style>

@php
    $passwordBn = app()->getLocale() === 'bn';

    $passwordLabels = [
        'Set Your Password' =>
            'আপনার পাসওয়ার্ড নির্ধারণ করুন',

        'Complete your first-time account activation.' =>
            'প্রথমবারের মতো আপনার অ্যাকাউন্ট সক্রিয়করণ সম্পন্ন করুন।',

        'Account' => 'অ্যাকাউন্ট',

        'Admin' => 'অ্যাডমিন',

        'Doctor' => 'চিকিৎসক',

        'Assistant' => 'সহকারী',

        'Temporary Password' =>
            'অস্থায়ী পাসওয়ার্ড',

        'New Password' =>
            'নতুন পাসওয়ার্ড',

        'Confirm Password' =>
            'পাসওয়ার্ড নিশ্চিত করুন',

        'Use at least 12 characters with uppercase, lowercase, numbers and symbols.' =>
            'বড় হাতের ও ছোট হাতের ইংরেজি অক্ষর, সংখ্যা এবং বিশেষ চিহ্নসহ অন্তত ১২ অক্ষরের পাসওয়ার্ড ব্যবহার করুন।',

        'Set Password & Activate' =>
            'পাসওয়ার্ড নির্ধারণ ও অ্যাকাউন্ট সক্রিয় করুন',

        'Sign Out' =>
            'সাইন আউট করুন',

        'Fatty Liver Research & Management System' =>
            'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা সিস্টেম',
    ];

    $trPassword = static fn(string $label): string =>
        $passwordBn
            ? ($passwordLabels[$label] ?? $label)
            : $label;
@endphp

<div class="setup-page">

    <section class="setup-card">

        <div class="setup-icon">
            <i class="bi bi-shield-lock"></i>
        </div>

        <h1 class="h3 fw-bold text-center">
            {{ $trPassword('Set Your Password') }}
        </h1>

        <p class="text-secondary text-center mb-4">
            {{ $trPassword('Complete your first-time account activation.') }}
        </p>

        @if ($errors->any())

            <div class="alert alert-danger">

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        <div class="bg-light rounded-3 p-3 mb-4">

            <div class="small text-secondary">
                {{ $trPassword('Account') }}
            </div>

            <strong>{{ $user->name }}</strong>

            <div>{{ $user->email }}</div>

            <span class="badge text-bg-primary mt-2">
                {{ $trPassword($user->role?->name ?? '') }}
            </span>

        </div>

        <form method="POST"
              action="{{ route('first-password.store') }}">

            @csrf

            <div class="mb-3">

                <label for="current_password"
                       class="form-label fw-semibold">
                    {{ $trPassword('Temporary Password') }}
                </label>

                <input type="password"
                       id="current_password"
                       name="current_password"
                       class="form-control"
                       autocomplete="current-password"
                       required>

            </div>

            <div class="mb-3">

                <label for="password"
                       class="form-label fw-semibold">
                    {{ $trPassword('New Password') }}
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       autocomplete="new-password"
                       minlength="8"
                       required>

            </div>

            <div class="mb-3">

                <label for="password_confirmation"
                       class="form-label fw-semibold">
                    {{ $trPassword('Confirm Password') }}
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       autocomplete="new-password"
                       minlength="12"
                       required>

            </div>

            <div class="small text-secondary mb-4">
                {{ $trPassword('Use at least 8 characters with uppercase, lowercase, numbers and symbols.') }}
            </div>

            <button type="submit"
                    class="btn btn-primary w-100">

                {{ $trPassword('Set Password & Activate') }}

            </button>

        </form>

        <form method="POST"
              action="{{ route('logout') }}"
              class="mt-3">

            @csrf

            <button type="submit"
                    class="btn btn-outline-secondary w-100">
                {{ $trPassword('Sign Out') }}
            </button>

        </form>

        <p class="small text-secondary
                  text-center mt-4 mb-0">

            {{ $trPassword('Fatty Liver Research & Management System') }}

        </p>

    </section>

</div>

@endsection