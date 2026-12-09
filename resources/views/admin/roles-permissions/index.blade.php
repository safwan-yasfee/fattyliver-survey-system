@extends('layouts.patients')

@section('title', 'Roles & Permissions')

@push('styles')
<style>
    .rbac-page {
        --rbac-primary: #18566c;
        --rbac-border: #e2e8f0;
    }

    .rbac-hero {
        background: linear-gradient(135deg, #102b46, #18566c);
        color: #fff;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .rbac-stat {
        background: #fff;
        border: 1px solid var(--rbac-border);
        border-radius: 14px;
        padding: 22px;
        height: 100%;
    }

    .rbac-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eaf3fb;
        color: var(--rbac-primary);
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .rbac-stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #102b46;
    }

    .rbac-panel {
        background: #fff;
        border: 1px solid var(--rbac-border);
        border-radius: 16px;
        overflow: hidden;
    }

    .rbac-panel-header {
        padding: 22px;
        border-bottom: 1px solid var(--rbac-border);
    }

    .rbac-role-tabs {
        padding: 16px 22px;
        background: #f8fafc;
        border-bottom: 1px solid var(--rbac-border);
    }

    .rbac-role-tabs .nav-link {
        color: #475569;
        border-radius: 9px;
        font-weight: 600;
        padding: 12px 20px;
    }

    .rbac-role-tabs .nav-link.active {
        background: var(--rbac-primary);
        color: #fff;
    }

    .rbac-role-summary {
        background: #f3f7fa;
        border-radius: 12px;
        padding: 20px;
    }

    .rbac-module {
        border: 1px solid var(--rbac-border);
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .rbac-module-heading {
        background: #f1f5f9;
        padding: 14px 18px;
        font-weight: 700;
        color: #334155;
    }

    .rbac-permission-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 18px;
        border-bottom: 1px solid #edf2f7;
    }

    .rbac-permission-row:last-child {
        border-bottom: 0;
    }

    .rbac-permission-name {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
    }

    .rbac-permission-code {
        font-size: 12px;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .rbac-permission-row .form-check-input {
        width: 2.5rem;
        height: 1.3rem;
        cursor: pointer;
    }

    .rbac-actions {
        padding: 20px;
        background: #f8fafc;
        border-top: 1px solid var(--rbac-border);
    }
</style>
@endpush

@section('content')

<div class="rbac-page">

    {{-- Page heading --}}

    <div class="rbac-hero">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>

                <div class="small text-white-50 mb-2">
                    ADMINISTRATION / ACCESS CONTROL
                </div>

                <h1 class="h2 fw-bold mb-2">
                    <i class="bi bi-shield-lock me-2"></i>
                    Roles & Permissions
                </h1>

                <p class="mb-0 text-white-50">
                    Manage role-based access and system permissions.
                </p>

            </div>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-light">

                <i class="bi bi-people me-1"></i>
                User Management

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

        <div class="col-md-6 col-xl-3">

            <div class="rbac-stat">

                <div class="rbac-icon mb-3">
                    <i class="bi bi-people"></i>
                </div>

                <div class="text-secondary small">
                    Total Roles
                </div>

                <div class="rbac-stat-number">
                    {{ $roles->count() }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="rbac-stat">

                <div class="rbac-icon mb-3">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div class="text-secondary small">
                    System Permissions
                </div>

                <div class="rbac-stat-number">
                    {{ $permissions->count() }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="rbac-stat">

                <div class="rbac-icon mb-3">
                    <i class="bi bi-lock"></i>
                </div>

                <div class="text-secondary small">
                    Protected Permissions
                </div>

                <div class="rbac-stat-number">
                    {{ $permissions->where('is_protected', true)->count() }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="rbac-stat">

                <div class="rbac-icon mb-3">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div class="text-secondary small">
                    Total Staff Accounts
                </div>

                <div class="rbac-stat-number">
                    {{ $roles->sum('users_count') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Main permission panel --}}

    <div class="rbac-panel">

        <div class="rbac-panel-header">

            <h2 class="h5 fw-bold mb-1">
                Role Permission Configuration
            </h2>

            <p class="text-secondary small mb-0">
                Select a role to review or configure its permissions.
            </p>

        </div>

        {{-- Role tabs --}}

        <div class="rbac-role-tabs">

            <ul class="nav nav-pills flex-wrap gap-2"
                role="tablist">

                @foreach($roles as $role)

                    <li class="nav-item"
                        role="presentation">

                        <button
                            class="nav-link {{ $loop->first ? 'active' : '' }}"
                            id="role-tab-{{ $role->id }}"
                            data-bs-toggle="pill"
                            data-bs-target="#role-{{ $role->id }}"
                            type="button"
                            role="tab"
                            aria-controls="role-{{ $role->id }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">

                            <i class="bi bi-person-badge me-1"></i>

                            {{ $role->name }}

                            <span class="badge bg-light text-dark ms-1">
                                {{ $role->users_count }}
                            </span>

                        </button>

                    </li>

                @endforeach

            </ul>

        </div>

        {{-- Role tab content --}}

        <div class="tab-content">

            @foreach($roles as $role)

                @php

                    $assignedIds = $role->permissions
                        ->pluck('id')
                        ->all();

                    $lockedRole = !in_array(
                        $role->name,
                        ['Doctor', 'Assistant'],
                        true
                    );

                    $editablePermissions = [
                        'view-patient-records',
                        'create-patients',
                        'manage-patient-records',
                        'archive-patients',
                    ];

                @endphp

                <div
                    class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                    id="role-{{ $role->id }}"
                    role="tabpanel"
                    aria-labelledby="role-tab-{{ $role->id }}">

                    <form method="POST"
                          action="{{ route('admin.roles-permissions.update', $role) }}">

                        @csrf
                        @method('PATCH')

                        <div class="p-4">

                            <div class="rbac-role-summary mb-4">

                                <div class="d-flex flex-wrap
                                            justify-content-between
                                            align-items-center gap-3">

                                    <div>

                                        <h3 class="h5 fw-bold mb-1">
                                            {{ $role->name }}
                                        </h3>

                                        <div class="text-secondary small">

                                            {{ $role->users_count }}
                                            staff accounts

                                            &bull;

                                            {{ count($assignedIds) }}
                                            assigned permissions

                                        </div>

                                    </div>

                                    @if($lockedRole)

                                        <span class="badge text-bg-secondary">

                                            <i class="bi bi-lock me-1"></i>
                                            Read Only

                                        </span>

                                    @else

                                        <span class="badge text-bg-success">

                                            <i class="bi bi-pencil me-1"></i>
                                            Configurable

                                        </span>

                                    @endif

                                </div>

                            </div>

                            @if($lockedRole)

                                <div class="alert alert-info small">

                                    <i class="bi bi-info-circle me-1"></i>

                                    @if($role->name === 'Admin')

                                        Administrator permissions
                                        are protected.

                                    @else

                                        This role is temporarily
                                        restricted from modification.

                                    @endif

                                </div>

                            @endif

                            {{-- Permission groups --}}

                            @foreach($permissions->groupBy('module') as $module => $items)

                                <div class="rbac-module">

                                    <div class="rbac-module-heading">

                                        <i class="bi bi-folder2-open me-2"></i>

                                        {{ $module }} Permissions

                                        <span class="badge bg-secondary float-end">

                                            {{ $items->count() }}

                                        </span>

                                    </div>

                                    @foreach($items as $permission)

                                        @php

                                            $checked = in_array(
                                                $permission->id,
                                                $assignedIds
                                            );

                                            $disabled = $lockedRole
                                                || $permission->is_protected
                                                || !in_array(
                                                    $permission->name,
                                                    $editablePermissions,
                                                    true
                                                );

                                        @endphp

                                        <div class="rbac-permission-row">

                                            <div>

                                                <label
                                                    class="rbac-permission-name"
                                                    for="permission-{{ $role->id }}-{{ $permission->id }}">

                                                    {{ $permission->display_name }}

                                                </label>

                                                @if($permission->is_protected)

                                                    <i class="bi bi-lock-fill
                                                              text-secondary
                                                              ms-1"></i>

                                                @endif

                                                <div class="rbac-permission-code">

                                                    {{ $permission->name }}

                                                </div>

                                            </div>

                                            <div class="d-flex
                                                        align-items-center
                                                        gap-3">

                                                <span class="badge {{ $checked ? 'text-bg-success' : 'text-bg-light' }}">

                                                    {{ $checked ? 'Granted' : 'Denied' }}

                                                </span>

                                                <div class="form-check form-switch mb-0">

                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        role="switch"
                                                        name="permissions[]"
                                                        id="permission-{{ $role->id }}-{{ $permission->id }}"
                                                        value="{{ $permission->id }}"
                                                        @checked($checked)
                                                        @disabled($disabled)>

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @endforeach

                        </div>

                        @unless($lockedRole)

                            <div class="rbac-actions">

                                <div class="d-flex flex-wrap
                                            justify-content-between
                                            align-items-center gap-3">

                                    <div class="small text-secondary">

                                        <i class="bi bi-shield-check me-1"></i>

                                        Permission changes will be
                                        recorded in the audit logs.

                                    </div>

                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.roles-permissions.index') }}"
                                           class="btn btn-outline-secondary">

                                            Reset

                                        </a>

                                        <button type="submit"
                                                class="btn btn-primary">

                                            <i class="bi bi-check2-circle me-1"></i>

                                            Save Permissions

                                        </button>

                                    </div>

                                </div>

                            </div>

                        @endunless

                    </form>

                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection