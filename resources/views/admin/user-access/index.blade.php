@extends('layouts.patients')

@section('title', 'User Access Control')

@push('styles')
<style>

    .uac-page {
        --uac-primary: #18566c;
        --uac-border: #e2e8f0;
    }

    .uac-hero {
        background: linear-gradient(135deg, #102b46, #18566c);
        color: #fff;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .uac-stat {
        background: #fff;
        border: 1px solid var(--uac-border);
        border-radius: 14px;
        padding: 22px;
        height: 100%;
    }

    .uac-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eaf3fb;
        color: var(--uac-primary);
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .uac-number {
        font-size: 28px;
        font-weight: 700;
        color: #102b46;
    }

    .uac-panel {
        background: #fff;
        border: 1px solid var(--uac-border);
        border-radius: 16px;
        overflow: hidden;
    }

    .uac-panel-header {
        padding: 22px;
        border-bottom: 1px solid var(--uac-border);
    }

    .uac-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #eaf3fb;
        color: #18566c;
        display: grid;
        place-items: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .uac-table th {
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        padding: 16px;
        white-space: nowrap;
        text-transform: uppercase;
    }

    .uac-table td {
        padding: 16px;
        vertical-align: middle;
        font-size: 14px;
    }

    .uac-table tbody tr:hover {
        background: #f8fafc;
    }

    .uac-empty {
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }

    .uac-empty i {
        font-size: 48px;
        color: #94a3b8;
    }

    .uac-footer {
        padding: 20px;
        border-top: 1px solid var(--uac-border);
    }

</style>
@endpush

@section('content')

<div class="uac-page">

    {{-- Page heading --}}

    <div class="uac-hero">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>

                <div class="small text-white-50 mb-2">
                    ADMINISTRATION / INDIVIDUAL ACCESS
                </div>

                <h1 class="h2 fw-bold mb-2">

                    <i class="bi bi-person-lock me-2"></i>

                    User Access Control

                </h1>

                <p class="text-white-50 mb-0">
                    Configure individual staff permissions
                    independently of role defaults.
                </p>

            </div>

            <a href="{{ route('admin.roles-permissions.index') }}"
               class="btn btn-light">

                <i class="bi bi-shield-lock me-1"></i>

                Roles & Permissions

            </a>

        </div>

    </div>

    {{-- Feedback messages --}}

    @if(session('success'))

        <div class="alert alert-success">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    {{-- Summary cards --}}

    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="uac-stat">

                <div class="uac-icon mb-3">
                    <i class="bi bi-people"></i>
                </div>

                <div class="small text-secondary">
                    Total Listed Accounts
                </div>

                <div class="uac-number">
                    {{ $users->total() }}
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="uac-stat">

                <div class="uac-icon mb-3">
                    <i class="bi bi-person-check"></i>
                </div>

                <div class="small text-secondary">
                    Active Accounts on This Page
                </div>

                <div class="uac-number">

                    {{ $users->getCollection()
                        ->filter(fn ($user) => $user->isActive())
                        ->count() }}

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="uac-stat">

                <div class="uac-icon mb-3">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div class="small text-secondary">
                    Configurable Accounts on This Page
                </div>

                <div class="uac-number">

                    {{ $users->getCollection()
                        ->filter(fn ($user) => in_array(
                            $user->role?->name,
                            ['Doctor', 'Assistant', 'Surveyor'],
                            true
                        ))->count() }}

                </div>

            </div>

        </div>

    </div>

    {{-- Information panel --}}

    <div class="alert alert-info d-flex gap-3 mb-4">

        <i class="bi bi-info-circle fs-4"></i>

        <div>

            <strong>Individual Permission Management</strong>

            <div class="small mt-1">

                Individual permissions can override default
                role permissions using Inherit, Grant or Deny.

                Protected permissions remain restricted.

            </div>

        </div>

    </div>

    {{-- User access table --}}

    <div class="uac-panel">

        <div class="uac-panel-header">

            <h2 class="h5 fw-bold mb-1">
                Staff Access Directory
            </h2>

            <p class="small text-secondary mb-0">
                Select a staff member to configure individual access.
            </p>

        </div>

        <div class="table-responsive">

            <table class="table uac-table mb-0">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Staff Member</th>

                        <th>Role</th>

                        <th>Account Status</th>

                        <th>Individual Overrides</th>

                        <th>Access Configuration</th>

                        <th class="text-end">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        @php

                            $role = $user->role?->name ?? 'Unknown';

                            $configurable = in_array(
                                $role,
                                ['Doctor', 'Assistant'],
                                true
                            );

                            $roleClass = match ($role) {

                                'Doctor' => 'text-bg-primary',

                                'Assistant' => 'text-bg-info',

                                'Surveyor' => 'text-bg-warning',

                                default => 'text-bg-secondary',
                            };

                        @endphp

                        <tr>

                            {{-- User ID --}}

                            <td class="text-secondary">

                                #{{ str_pad(
                                    (string) $user->id,
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}

                            </td>

                            {{-- User Information --}}

                            <td>

                                <div class="d-flex
                                            align-items-center gap-3">

                                    <div class="uac-avatar">

                                        {{ mb_strtoupper(
                                            mb_substr($user->name, 0, 1)
                                        ) }}

                                    </div>

                                    <div>

                                        <div class="fw-semibold">

                                            {{ $user->name }}

                                        </div>

                                        <div class="small text-secondary">

                                            {{ $user->email }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            {{-- Role --}}

                            <td>

                                <span class="badge {{ $roleClass }}">

                                    {{ $role }}

                                </span>

                            </td>

                            {{-- Account Status --}}

                            <td>

                                @if($user->isActive())

                                    <span class="badge text-bg-success">
                                        Active
                                    </span>

                                @elseif($user->status === 'pending')

                                    <span class="badge text-bg-warning">
                                        Pending
                                    </span>

                                @else

                                    <span class="badge text-bg-secondary">

                                        {{ ucfirst(
                                            $user->status ?? 'Inactive'
                                        ) }}

                                    </span>

                                @endif

                            </td>

                            {{-- Permission Count --}}

                            <td>

                                <span class="fw-semibold">

                                    {{ $user->user_permissions_count }}

                                </span>

                                <div class="small text-secondary">
                                    Custom overrides
                                </div>

                            </td>

                            {{-- Configuration Status --}}

                            <td>

                                @if($configurable)

                                    <span class="text-success">

                                        <i class="bi bi-check-circle me-1"></i>

                                        Configurable

                                    </span>

                                @else

                                    <span class="text-secondary">

                                        <i class="bi bi-lock me-1"></i>

                                        Restricted

                                    </span>

                                @endif

                            </td>

                            {{-- Action --}}

                            <td class="text-end">

                                @if($configurable)

                                    <a href="{{ route(
                                            'admin.user-access.edit',
                                            $user
                                        ) }}"
                                       class="btn btn-primary btn-sm">

                                        <i class="bi bi-sliders me-1"></i>

                                        Manage Access

                                    </a>

                                @else

                                    <button
                                        class="btn btn-outline-secondary btn-sm"
                                        disabled>

                                        <i class="bi bi-lock me-1"></i>

                                        Restricted

                                    </button>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7">

                                <div class="uac-empty">

                                    <i class="bi bi-person-x"></i>

                                    <h5 class="mt-3">
                                        No Staff Accounts Found
                                    </h5>

                                    <p class="small">

                                        Create a Doctor or Assistant
                                        account through User Management.

                                    </p>

                                    @can('manage-users')

                                        <a href="{{ route('admin.users.index') }}"
                                           class="btn btn-primary">

                                            User Management

                                        </a>

                                    @endcan

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        <div class="uac-footer">

            {{ $users->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

@endsection