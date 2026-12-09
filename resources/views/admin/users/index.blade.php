@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'ব্যবহারকারী ব্যবস্থাপনা' : 'User Management')

@push('styles')
    <style>
        .account-management .credential-panel {
            background: #effaf5;
            border: 1px solid #b9e5ce;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .account-management .credential-value {
            background: #fff;
            border: 1px solid #c9dfd3;
            border-radius: 8px;
            padding: 12px 16px;
            font-family: monospace;
            font-size: 16px;
            overflow-wrap: anywhere;
            user-select: all;
        }

        .account-management .table th {
            background: #f3f7fa;
            color: #526579;
            font-size: 12px;
            white-space: nowrap;
            padding: 15px;
        }

        .account-management .table td {
            padding: 15px;
            font-size: 13px;
        }

        .account-management .btn-sm {
            border-radius: 7px;
            font-size: 12px;
        }

        .account-management .form-control,
        .account-management .form-select {
            min-height: 44px;
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')
    @php
        $accountBn = app()->getLocale() === 'bn';

        $accountLabels = [
            'User Management' => 'ব্যবহারকারী ব্যবস্থাপনা',

            'ADMIN WORKSPACE / ACCOUNT MANAGEMENT' =>
                'অ্যাডমিন কার্যক্ষেত্র / অ্যাকাউন্ট ব্যবস্থাপনা',

            'Create, approve and manage authorized staff accounts.' =>
                'অনুমোদিত কর্মীদের অ্যাকাউন্ট তৈরি, অনুমোদন ও ব্যবস্থাপনা করুন।',

            'Dashboard' => 'ড্যাশবোর্ড',

            'Staff Account Management' =>
                'কর্মীদের অ্যাকাউন্ট ব্যবস্থাপনা',

            'Secure account creation, approval and activation.' =>
                'নিরাপদ অ্যাকাউন্ট তৈরি, অনুমোদন ও সক্রিয়করণ।',

            'Matching Accounts' => 'মিলে যাওয়া অ্যাকাউন্ট',

            'Temporary Credentials Generated' =>
                'অস্থায়ী লগইন তথ্য তৈরি হয়েছে',

            'Copy these credentials and provide them privately to the authorized user.' =>
                'এই লগইন তথ্য কপি করে অনুমোদিত ব্যবহারকারীকে ব্যক্তিগতভাবে প্রদান করুন।',

            'The password will not be displayed again.' =>
                'পাসওয়ার্ডটি পুনরায় প্রদর্শিত হবে না।',

            'Email Address' => 'ইমেইল ঠিকানা',

            'Temporary Password' => 'অস্থায়ী পাসওয়ার্ড',

            'Copy Credentials' => 'লগইন তথ্য কপি করুন',

            'Hide Credentials' => 'লগইন তথ্য লুকান',

            'Temporary passwords expire 24 hours after approval.' =>
                'অনুমোদনের ২৪ ঘণ্টা পর অস্থায়ী পাসওয়ার্ডের মেয়াদ শেষ হয়।',

            'The user must create a permanent password during first login.' =>
                'প্রথমবার লগইনের সময় ব্যবহারকারীকে স্থায়ী পাসওয়ার্ড নির্ধারণ করতে হবে।',

            'Create New Account' => 'নতুন অ্যাকাউন্ট তৈরি করুন',

            'A temporary password will be generated automatically.' =>
                'স্বয়ংক্রিয়ভাবে একটি অস্থায়ী পাসওয়ার্ড তৈরি হবে।',

            'No invitation email is required.' =>
                'আমন্ত্রণমূলক ইমেইলের প্রয়োজন নেই।',

            'Full Name' => 'পূর্ণ নাম',

            'Assign Role' => 'ভূমিকা নির্ধারণ করুন',

            'Select Role' => 'ভূমিকা নির্বাচন করুন',

            'Admin' => 'অ্যাডমিন',

            'Doctor' => 'চিকিৎসক',

            'Assistant' => 'সহকারী',

            'Create Account' => 'অ্যাকাউন্ট তৈরি করুন',

            'Search & Filter' => 'অনুসন্ধান ও ফিল্টার',

            'Search Accounts' => 'অ্যাকাউন্ট অনুসন্ধান করুন',

            'Search by name or email' =>
                'নাম অথবা ইমেইল দিয়ে অনুসন্ধান করুন',

            'Account Status' => 'অ্যাকাউন্টের অবস্থা',

            'All Accounts' => 'সকল অ্যাকাউন্ট',

            'Pending Approval' => 'অনুমোদনের অপেক্ষায়',

            'Awaiting Password' => 'পাসওয়ার্ড নির্ধারণের অপেক্ষায়',

            'Active' => 'সক্রিয়',

            'Suspended' => 'স্থগিত',

            'Apply' => 'প্রয়োগ করুন',

            'Reset' => 'রিসেট করুন',

            'Registered Accounts' => 'নিবন্ধিত অ্যাকাউন্টসমূহ',

            'Accounts' => 'অ্যাকাউন্ট',

            'Approve Selected' =>
                'নির্বাচিত অ্যাকাউন্ট অনুমোদন করুন',

            'Select pending accounts for approval.' =>
                'অনুমোদনের জন্য অপেক্ষমাণ অ্যাকাউন্ট নির্বাচন করুন।',

            'Select pending accounts' =>
                'অপেক্ষমাণ অ্যাকাউন্ট নির্বাচন করুন',

            'Select' => 'নির্বাচন করুন',

            'Name' => 'নাম',

            'Email' => 'ইমেইল',

            'Role' => 'ভূমিকা',

            'Password Setup' => 'পাসওয়ার্ড নির্ধারণ',

            'Actions' => 'কার্যক্রম',

            'Your account' => 'আপনার অ্যাকাউন্ট',

            'Unassigned' => 'নির্ধারিত নয়',

            'Completed' => 'সম্পন্ন',

            'Temporary Password Expired' =>
                'অস্থায়ী পাসওয়ার্ডের মেয়াদ শেষ',

            'Not Completed' => 'অসম্পন্ন',

            'Review Required' => 'পর্যালোচনা প্রয়োজন',

            'Approve' => 'অনুমোদন করুন',

            'Generate Password' => 'পাসওয়ার্ড তৈরি করুন',

            'Reset Password' => 'পাসওয়ার্ড রিসেট করুন',

            'Suspend' => 'স্থগিত করুন',

            'Reactivate' => 'পুনরায় সক্রিয় করুন',

            'Current Admin' => 'বর্তমান অ্যাডমিন',

            'Protected Admin' => 'সুরক্ষিত অ্যাডমিন',

            'No accounts match your search.' =>
                'আপনার অনুসন্ধানের সঙ্গে কোনো অ্যাকাউন্ট মেলেনি।',

            'Approve selected accounts?' =>
                'নির্বাচিত অ্যাকাউন্টগুলো অনুমোদন করবেন?',

            'Approve this account?' =>
                'এই অ্যাকাউন্টটি অনুমোদন করবেন?',

            'Generate a new temporary password? The previous password will become invalid.' =>
                'নতুন অস্থায়ী পাসওয়ার্ড তৈরি করবেন? পূর্ববর্তী পাসওয়ার্ডটি অকার্যকর হয়ে যাবে।',

            'Reset this password? The current password will become invalid.' =>
                'পাসওয়ার্ড রিসেট করবেন? বর্তমান পাসওয়ার্ডটি অকার্যকর হয়ে যাবে।',

            'Suspend this account?' =>
                'এই অ্যাকাউন্টটি স্থগিত করবেন?',

            'Credentials copied successfully.' =>
                'লগইন তথ্য সফলভাবে কপি হয়েছে।',

            'Copy failed. Please copy the credentials manually.' =>
                'কপি করা যায়নি। অনুগ্রহ করে নিজে লগইন তথ্য কপি করুন।',
        ];

        $trAccount = static fn(string $label): string =>
            $accountBn
                ? ($accountLabels[$label] ?? $label)
                : $label;
    @endphp


    <div class="modern-page account-management">

        {{-- Page Header --}}

        <header class="d-flex justify-content-between
                       align-items-center flex-wrap gap-3 mb-4">

            <div>
                <p class="page-eyebrow mb-2">
                    {{ $trAccount('ADMIN WORKSPACE / ACCOUNT MANAGEMENT') }}
                </p>

                <h1 class="page-title mb-1">
                    {{ $trAccount('User Management') }}
                </h1>

                <p class="text-secondary mb-0">
                    {{ $trAccount('Create, approve and manage authorized staff accounts.') }}
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                {{ $trAccount('Dashboard') }}

            </a>

        </header>

        {{-- Summary Banner --}}

        <div class="modern-banner mb-4 d-flex
                    justify-content-between align-items-center
                    flex-wrap gap-3">

            <div>

                <h2 class="h4 fw-bold text-white">
                    {{ $trAccount('Staff Account Management') }}
                </h2>

                <p class="mb-0 text-white-50">
                    {{ $trAccount('Secure account creation, approval and activation.') }}
                </p>

            </div>

            <div>

                <div class="small text-white-50">
                    {{ $trAccount('Matching Accounts') }}
                </div>

                <div class="fs-2 fw-bold">
                    {{ $users->total() }}
                </div>

            </div>

        </div>

        {{-- Validation Errors --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if (session('warning'))

            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>

        @endif

        {{-- Temporary Password Display --}}

        @if (session()->has('temporary_credentials'))

            @php
                $credentials = session()->pull(
                    'temporary_credentials'
                );
            @endphp

            <section class="credential-panel" id="credential-panel">

                <h2 class="h5 fw-bold text-success">

                    <i class="bi bi-shield-check me-2"></i>
                    {{ $trAccount('Temporary Credentials Generated') }}

                </h2>

                <p class="text-secondary small">

                    {{ $trAccount('Copy these credentials and provide them privately to the authorized user.') }}
                    {{ $trAccount('The password will not be displayed again.') }}

                </p>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            {{ $trAccount('Email Address') }}
                        </label>

                        <div class="credential-value" id="temporary-email">

                            {{ $credentials['email'] }}

                        </div>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            {{ $trAccount('Temporary Password') }}
                        </label>

                        <div class="credential-value" id="temporary-password">

                            {{ $credentials['password'] }}

                        </div>

                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">

                    <button type="button" id="copy-credentials" class="btn btn-success">

                        <i class="bi bi-copy me-1"></i>
                        {{ $trAccount('Copy Credentials') }}

                    </button>

                    <button type="button" id="hide-credentials" class="btn btn-outline-secondary">

                        {{ $trAccount('Hide Credentials') }}

                    </button>

                </div>

                <p id="copy-message" class="small mt-2 mb-0" role="status">
                </p>

                <p class="small text-secondary mt-3 mb-0">

                    {{ $trAccount('Temporary passwords expire 24 hours after approval.') }} {{ $trAccount('The user must create a permanent password during first login.') }}

                </p>

            </section>

        @endif

        {{-- Create Account --}}

        <section class="modern-card">

            <h2 class="section-title">

                <i class="bi bi-person-plus me-2"></i>
                {{ $trAccount('Create New Account') }}

            </h2>

            <p class="text-secondary small">

                {{ $trAccount('A temporary password will be generated automatically.') }} {{ $trAccount('No invitation email is required.') }}

            </p>

            <form method="POST" action="{{ route('admin.users.store') }}">

                @csrf

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">

                        <label for="name" class="form-label">
                            {{ $trAccount('Full Name') }}
                        </label>

                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                            maxlength="255" autocomplete="name" required>

                    </div>

                    <div class="col-md-4">

                        <label for="email" class="form-label">
                            {{ $trAccount('Email Address') }}
                        </label>

                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                            maxlength="255" autocomplete="email" required>

                    </div>

                    <div class="col-md-2">

                        <label for="role_id" class="form-label">
                            {{ $trAccount('Assign Role') }}
                        </label>

                        <select id="role_id" name="role_id" class="form-select" required>

                            <option value="">
                                {{ $trAccount('Select Role') }}
                            </option>

                            @foreach ($roles as $role)

                                <option value="{{ $role->id }}" @selected(
                                    (string) old('role_id')
                                    === (string) $role->id
                                )>

                                    {{ $trAccount($role->name) }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary w-100">

                            {{ $trAccount('Create Account') }}

                        </button>

                    </div>

                </div>

            </form>

        </section>

        {{-- Search and Filter --}}

        <section class="modern-card">

            <h2 class="section-title">

                <i class="bi bi-search me-2"></i>
                {{ $trAccount('Search & Filter') }}

            </h2>

            <form method="GET" action="{{ route('admin.users.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">

                        <label for="search" class="form-label">
                            {{ $trAccount('Search Accounts') }}
                        </label>

                        <input type="search" id="search" name="search" class="form-control" value="{{ $search }}"
                            maxlength="255" placeholder="{{ $trAccount('Search by name or email') }}">

                    </div>

                    <div class="col-md-4">

                        <label for="status" class="form-label">
                            {{ $trAccount('Account Status') }}
                        </label>

                        <select id="status" name="status" class="form-select">

                            @foreach ([
                                    'all' => 'All Accounts',
                                    'pending_approval' => 'Pending Approval',
                                    'awaiting_password' => 'Awaiting Password',
                                    'active' => 'Active',
                                    'suspended' => 'Suspended',
                                ] as $value => $label)

                                <option value="{{ $value }}" @selected($status === $value)>

                                    {{ $trAccount($label) }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button type="submit" class="btn btn-primary">

                            {{ $trAccount('Apply') }}

                        </button>

                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">

                            {{ $trAccount('Reset') }}

                        </a>

                    </div>

                </div>

            </form>

        </section>

        {{-- Registered Accounts --}}

        <section class="modern-card">

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-3">

                <h2 class="section-title mb-0">
                    {{ $trAccount('Registered Accounts') }}
                </h2>

                <span class="badge text-bg-light">

                    {{ $users->total() }} {{ $trAccount('Accounts') }}

                </span>

            </div>

            {{-- Bulk Approval --}}

            <form id="bulk-approval-form" method="POST" action="{{ route('admin.users.approve-selected') }}" class="d-flex align-items-center
                         flex-wrap gap-3 mb-4" data-confirm-message="{{ $trAccount('Approve selected accounts?') }}" onsubmit="return confirm(this.dataset.confirmMessage);">

                @csrf

                <button type="submit" id="bulk-approve-button" class="btn btn-success" disabled>

                    <i class="bi bi-check2-all me-1"></i>
                    {{ $trAccount('Approve Selected') }}

                </button>

                <span class="small text-secondary">

                    {{ $trAccount('Select pending accounts for approval.') }}

                </span>

            </form>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>
                                <input type="checkbox" id="select-all" class="form-check-input"
                                    aria-label="{{ $trAccount('Select pending accounts') }}">
                            </th>

                            <th>{{ $trAccount('Name') }}</th>
                            <th>{{ $trAccount('Email') }}</th>
                            <th>{{ $trAccount('Role') }}</th>
                            <th>{{ $trAccount('Password Setup') }}</th>
                            <th>{{ $trAccount('Account Status') }}</th>
                            <th>{{ $trAccount('Actions') }}</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($users as $account)

                                            @php
                                                $allowedRole = in_array(
                                                    $account->role?->name,
                                                    ['Admin', 'Doctor', 'Assistant'],
                                                    true
                                                );

                                                $isAdmin = $account->hasRole('Admin');

                                                $isPending =
                                                    $account->status === 'pending'
                                                    && !$account->is_active;

                                                $isActive = $account->isActive();

                                                $needsPassword =
                                                    $account->requiresPasswordSetup();

                                                $canApprove =
                                                    $allowedRole && $isPending;

                                                $isOwnAccount =
                                                    $account->id === auth()->id();
                                            @endphp

                                            <tr>

                                                <td>

                                                    @if ($canApprove)

                                                        <input type="checkbox" name="user_ids[]" value="{{ $account->id }}"
                                                            form="bulk-approval-form" class="form-check-input account-checkbox"
                                                            aria-label="{{ $trAccount('Select') }} {{ $account->name }}">

                                                    @endif

                                                </td>

                                                <td>

                                                    <div class="d-flex
                                                                    align-items-center gap-2">

                                                        <div class="modern-avatar">

                                                            {{ mb_strtoupper(
                                mb_substr(
                                    $account->name,
                                    0,
                                    1
                                )
                            ) }}

                                                        </div>

                                                        <div>

                                                            <strong>
                                                                {{ $account->name }}
                                                            </strong>

                                                            @if ($isOwnAccount)

                                                                <div class="small text-secondary">
                                                                    {{ $trAccount('Your account') }}
                                                                </div>

                                                            @endif

                                                        </div>

                                                    </div>

                                                </td>

                                                <td>{{ $account->email }}</td>

                                                <td>

                                                    <span class="badge
                                                            {{ $isAdmin
                                ? 'text-bg-primary'
                                : 'text-bg-light' }}">

                                                        {{ $trAccount($account->role?->name ?? 'Unassigned') }}

                                                    </span>

                                                </td>

                                                {{-- Password Setup Status --}}

                                                <td>

                                                    @if (!$needsPassword)

                                                        <span class="badge text-bg-success">
                                                            {{ $trAccount('Completed') }}
                                                        </span>

                                                    @elseif (
                                                            $isActive &&
                                                            !$account->hasValidTemporaryPassword()
                                                        )

                                                        <span class="badge text-bg-danger">
                                                            {{ $trAccount('Temporary Password Expired') }}
                                                        </span>

                                                    @else

                                                        <span class="badge text-bg-warning">
                                                            {{ $trAccount('Not Completed') }}
                                                        </span>

                                                    @endif

                                                </td>

                                                {{-- Account Status --}}

                                                <td>

                                                    @if ($isPending)

                                                        <span class="badge text-bg-warning">
                                                            {{ $trAccount('Pending Approval') }}
                                                        </span>

                                                    @elseif ($isActive && $needsPassword)

                                                        <span class="badge text-bg-info">
                                                            {{ $trAccount('Awaiting Password') }}
                                                        </span>

                                                    @elseif ($isActive)

                                                        <span class="badge text-bg-success">
                                                            {{ $trAccount('Active') }}
                                                        </span>

                                                    @elseif ($account->status === 'suspended')

                                                        <span class="badge text-bg-danger">
                                                            {{ $trAccount('Suspended') }}
                                                        </span>

                                                    @else

                                                        <span class="badge text-bg-secondary">
                                                            {{ $trAccount('Review Required') }}
                                                        </span>

                                                    @endif

                                                </td>

                                                {{-- Account Actions --}}

                                                <td>

                                                    <div class="d-flex flex-wrap gap-2">

                                                        @if ($canApprove)

                                                                                    <form method="POST" action="{{ route(
                                                                'admin.users.approve',
                                                                $account
                                                            ) }}" data-confirm-message="{{ $trAccount('Approve this account?') }}" onsubmit="return confirm(this.dataset.confirmMessage);">

                                                                                        @csrf
                                                                                        @method('PATCH')

                                                                                        <button type="submit" class="btn btn-success btn-sm">

                                                                                            {{ $trAccount('Approve') }}

                                                                                        </button>

                                                                                    </form>

                                                        @endif

                                                        @if (
                                                                                        $allowedRole &&
                                                                                        $needsPassword &&
                                                                                        ($isPending || $isActive)
                                                                                    )

                                                                                    <form method="POST" action="{{ route(
                                                                'admin.users.temporary-password',
                                                                $account
                                                            ) }}"
                                                                                        data-confirm-message="{{ $trAccount('Generate a new temporary password? The previous password will become invalid.') }}" onsubmit="return confirm(this.dataset.confirmMessage);">

                                                                                        @csrf

                                                                                        <button type="submit" class="btn btn-outline-primary btn-sm">

                                                                                            {{ $trAccount('Generate Password') }}

                                                                                        </button>

                                                                                    </form>

                                                        @endif
                                                        @if (
                                                                                        $allowedRole &&
                                                                                        $isActive &&
                                                                                        !$needsPassword &&
                                                                                        !$isAdmin &&
                                                                                        !$isOwnAccount
                                                                                    )

                                                                                    <form method="POST" action="{{ route(
                                                                'admin.users.temporary-password',
                                                                $account
                                                            ) }}" data-confirm-message="{{ $trAccount('Reset this password? The current password will become invalid.') }}" onsubmit="return confirm(this.dataset.confirmMessage);">

                                                                                        @csrf

                                                                                        <button type="submit" class="btn btn-outline-warning btn-sm">

                                                                                            <i class="bi bi-key me-1"></i>
                                                                                            {{ $trAccount('Reset Password') }}

                                                                                        </button>

                                                                                    </form>

                                                        @endif



                                                        @if (
                                                                                        $isActive &&
                                                                                        !$isAdmin &&
                                                                                        !$isOwnAccount
                                                                                    )

                                                                                    <form method="POST" action="{{ route(
                                                                'admin.users.suspend',
                                                                $account
                                                            ) }}" data-confirm-message="{{ $trAccount('Suspend this account?') }}" onsubmit="return confirm(this.dataset.confirmMessage);">

                                                                                        @csrf
                                                                                        @method('PATCH')

                                                                                        <button type="submit" class="btn btn-outline-danger btn-sm">

                                                                                            {{ $trAccount('Suspend') }}

                                                                                        </button>

                                                                                    </form>

                                                        @endif

                                                        @if (
                                                                                        !$isAdmin &&
                                                                                        $account->status === 'suspended'
                                                                                    )

                                                                                    <form method="POST" action="{{ route(
                                                                'admin.users.reactivate',
                                                                $account
                                                            ) }}">

                                                                                        @csrf
                                                                                        @method('PATCH')

                                                                                        <button type="submit" class="btn btn-outline-success btn-sm">

                                                                                            {{ $trAccount('Reactivate') }}

                                                                                        </button>

                                                                                    </form>

                                                        @endif

                                                        @if ($isOwnAccount)

                                                            <span class="small text-secondary">
                                                                {{ $trAccount('Current Admin') }}
                                                            </span>

                                                        @elseif (
                                                                $isAdmin &&
                                                                $isActive &&
                                                                !$needsPassword
                                                            )

                                                            <span class="small text-secondary">
                                                                {{ $trAccount('Protected Admin') }}
                                                            </span>

                                                        @endif

                                                    </div>

                                                </td>

                                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center text-secondary py-5">

                                    {{ $trAccount('No accounts match your search.') }}

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($users->hasPages())

                <div class="mt-3">

                    {{ $users->links('pagination::bootstrap-5') }}

                </div>

            @endif

        </section>

    </div>

@endsection

@push('scripts')
    <script>
        (() => {

            // Bulk account approval

            const selectAll = document.getElementById('select-all');

            const accounts = [
                ...document.querySelectorAll('.account-checkbox')
            ];

            const approveButton = document.getElementById(
                'bulk-approve-button'
            );

            function updateSelection() {

                const selected = accounts.filter(
                    box => box.checked
                ).length;

                if (selectAll) {

                    selectAll.disabled = accounts.length === 0;

                    selectAll.checked =
                        accounts.length > 0 &&
                        selected === accounts.length;

                    selectAll.indeterminate =
                        selected > 0 &&
                        selected < accounts.length;
                }

                if (approveButton) {
                    approveButton.disabled = selected === 0;
                }
            }

            selectAll?.addEventListener('change', () => {

                accounts.forEach(box => {
                    box.checked = selectAll.checked;
                });

                updateSelection();
            });

            accounts.forEach(box => {
                box.addEventListener('change', updateSelection);
            });

            updateSelection();

            // Copy temporary credentials

            const copyButton = document.getElementById(
                'copy-credentials'
            );

            copyButton?.addEventListener('click', async () => {

                const email = document.getElementById(
                    'temporary-email'
                ).textContent.trim();

                const password = document.getElementById(
                    'temporary-password'
                ).textContent.trim();

                const message = document.getElementById(
                    'copy-message'
                );

                try {

                    await navigator.clipboard.writeText(
                        `Email: ${email}\nTemporary Password: ${password}`
                    );

                    message.textContent =
                        {{ Illuminate\Support\Js::from($trAccount('Credentials copied successfully.')) }};

                } catch (error) {

                    message.textContent =
                        {{ Illuminate\Support\Js::from($trAccount('Copy failed. Please copy the credentials manually.')) }};
                }
            });

            // Hide temporary credentials

            document.getElementById('hide-credentials')
                ?.addEventListener('click', () => {

                    document.getElementById(
                        'credential-panel'
                    )?.remove();
                });

            // Prevent credentials from being restored
            // through browser back/forward cache.

            window.addEventListener('pagehide', () => {

                document.getElementById(
                    'credential-panel'
                )?.remove();
            });

        })();
    </script>
@endpush