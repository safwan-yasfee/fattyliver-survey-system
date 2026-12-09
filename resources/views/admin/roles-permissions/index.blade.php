@extends('layouts.patients')

@section('title', 'Master Role Permissions')

@push('styles')
<style>
    .mp-hero {
        background: linear-gradient(135deg, #102b46, #18566c);
        color: #ffffff;
        border-radius: 18px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .mp-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
    }

    .mp-stat-number {
        color: #18566c;
        font-size: 28px;
        font-weight: 700;
    }

    .mp-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
    }

    .mp-table {
        min-width: 850px;
        margin-bottom: 0;
    }

    .mp-table th,
    .mp-table td {
        padding: 14px 16px;
        vertical-align: middle;
        border-color: #e2e8f0;
    }

    .mp-table thead th {
        background: #102b46;
        color: #ffffff;
        text-align: center;
        white-space: nowrap;
    }

    .mp-table thead th:first-child {
        text-align: left;
    }

    .mp-module th {
        background: #eaf2f7;
        color: #18566c;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .mp-permission-name {
        min-width: 270px;
        font-weight: 600;
        color: #1e293b;
    }

    .mp-permission-code {
        font-size: 11px;
        color: #64748b;
        font-weight: 400;
        margin-top: 4px;
        overflow-wrap: anywhere;
    }

    .mp-cell {
        text-align: center;
        min-width: 125px;
    }

    .mp-cell .form-check-input {
        width: 21px;
        height: 21px;
        margin: 0;
        cursor: pointer;
        border-color: #94a3b8;
    }

    .mp-cell .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }

    .mp-cell .form-check-input:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .mp-locked {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-top: 5px;
    }

    .mp-table tbody tr:hover {
        background: #f8fafc;
    }

    .mp-table tfoot th,
    .mp-table tfoot td {
        background: #f1f5f9;
    }

    .mp-actions {
        padding: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .mp-panel .table-responsive {
        max-height: 75vh;
        overflow: auto;
    }

    .mp-table thead {
        position: sticky;
        top: 0;
        z-index: 3;
    }

    .mp-table tfoot {
        position: sticky;
        bottom: 0;
        z-index: 3;
    }
</style>
@endpush

@section('content')

<div class="container-fluid py-3">

    {{-- Page heading --}}

    <div class="mp-hero">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>

                <div class="small text-white-50 mb-2">
                    ADMINISTRATION / MASTER ACCESS CONTROL
                </div>

                <h1 class="h2 fw-bold mb-2">

                    <i class="bi bi-shield-lock me-2"></i>

                    Master Role Permissions

                </h1>

                <p class="mb-0 text-white-50">
                    Configure access permissions for every staff role.
                </p>

            </div>

            <a href="{{ route('admin.user-access.index') }}"
               class="btn btn-light">

                <i class="bi bi-person-gear me-1"></i>

                Individual User Access

            </a>

        </div>

    </div>

    {{-- Success message --}}

    @if(session('success'))

        <div class="alert alert-success" role="status">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- Validation errors --}}

    @if($errors->any())

        <div class="alert alert-danger" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    {{-- Summary cards --}}

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="mp-stat">

                <div class="text-secondary small mb-2">
                    Total Roles
                </div>

                <div class="mp-stat-number">
                    {{ $roles->count() }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="mp-stat">

                <div class="text-secondary small mb-2">
                    System Permissions
                </div>

                <div class="mp-stat-number">
                    {{ $permissions->count() }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="mp-stat">

                <div class="text-secondary small mb-2">
                    Staff Accounts
                </div>

                <div class="mp-stat-number">
                    {{ $roles->sum('users_count') }}
                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="mp-stat">

                <div class="text-secondary small mb-2">
                    Granted Role Permissions
                </div>

                <div class="mp-stat-number">
                    {{ $roles->sum(
                        fn ($role) => $role->permissions->count()
                    ) }}
                </div>

            </div>

        </div>

    </div>

    {{-- Instructions --}}

    <div class="alert alert-info">

        <strong>
            <i class="bi bi-info-circle me-1"></i>
            Permission Management Instructions
        </strong>

        <div class="small mt-2">

            Checked boxes represent granted role permissions.
            Unchecked boxes represent denied role permissions.
            Locked permissions cannot be modified.

        </div>

        <div class="small mt-2">

            Edit and save one role column at a time.
            Changes affect all users of that role unless an
            individual override exists.

        </div>

    </div>

    {{-- Separate form for each role --}}

    @foreach($roles as $role)

        <form id="role-form-{{ $role->id }}"
              method="POST"
              action="{{ route(
                  'admin.roles-permissions.update',
                  $role
              ) }}">

            @csrf

            @method('PATCH')

        </form>

    @endforeach

    {{-- Master permission matrix --}}

    <div class="mp-panel">

        <div class="p-4 border-bottom">

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3">

                <div>

                    <h2 class="h5 fw-bold mb-1">
                        Master Permission Matrix
                    </h2>

                    <div class="small text-secondary">

                        {{ $permissions->count() }} permissions

                        across

                        {{ $roles->count() }} roles

                    </div>

                </div>

                <a href="{{ route(
                        'admin.roles-permissions.index'
                    ) }}"
                   class="btn btn-outline-secondary btn-sm">

                    <i class="bi bi-arrow-counterclockwise me-1"></i>

                    Reset Unsaved Changes

                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered
                          table-hover mp-table">

                {{-- Role columns --}}

                <thead>

                    <tr>

                        <th scope="col">
                            Section / Permission
                        </th>

                        @foreach($roles as $role)

                            <th scope="col">

                                {{ $role->name }}

                                <div class="small fw-normal
                                            text-white-50 mt-1">

                                    {{ $role->users_count }} Users

                                </div>

                            </th>

                        @endforeach

                    </tr>

                </thead>

                {{-- Permission rows --}}

                <tbody>

                    @foreach(
                        $permissions->groupBy('module')
                        as $module => $items
                    )

                        <tr class="mp-module">

                            <th colspan="{{ $roles->count() + 1 }}">

                                <i class="bi bi-folder2-open me-2"></i>

                                {{ $module }} Permissions

                            </th>

                        </tr>

                        @foreach($items as $permission)

                            <tr>

                                <th scope="row"
                                    class="mp-permission-name">

                                    {{ $permission->display_name }}

                                    <div class="mp-permission-code">

                                        {{ $permission->name }}

                                    </div>

                                </th>

                                @foreach($roles as $role)

                                    @php

                                        $editable =
                                            $permissionService
                                                ->canConfigure(
                                                    $role->name,
                                                    $permission
                                                );

                                        $checked =
                                            $permissionService
                                                ->roleMayUse(
                                                    $role->name,
                                                    $permission
                                                )
                                            && (
                                                $role->permissions
                                                    ->contains(
                                                        'id',
                                                        $permission->id
                                                    )
                                                || (
                                                    $role->name === 'Admin'
                                                    && $permissionService
                                                        ->isAdminCore(
                                                            $permission->name
                                                        )
                                                )
                                            );

                                    @endphp

                                    <td class="mp-cell">

                                        <input
                                            type="checkbox"

                                            class="form-check-input"

                                            name="permissions[]"

                                            value="{{ $permission->id }}"

                                            id="permission-{{ $role->id }}-{{ $permission->id }}"

                                            form="role-form-{{ $role->id }}"

                                            aria-label="{{ $role->name }}: {{ $permission->display_name }}"

                                            @checked($checked)

                                            @disabled(!$editable)
                                        >

                                        @unless($editable)

                                            <span class="mp-locked">

                                                <i class="bi bi-lock-fill"></i>

                                                Locked

                                            </span>

                                        @endunless

                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    @endforeach

                </tbody>

                {{-- Save buttons --}}

                <tfoot>

                    <tr>

                        <th scope="row">
                            Save Role Changes
                        </th>

                        @foreach($roles as $role)

                            <td class="mp-cell">

                                <button
                                    type="submit"

                                    form="role-form-{{ $role->id }}"

                                    class="btn btn-primary btn-sm">

                                    <i class="bi bi-check2-circle me-1"></i>

                                    Save {{ $role->name }}

                                </button>

                            </td>

                        @endforeach

                    </tr>

                </tfoot>

            </table>

        </div>

        {{-- Audit notice --}}

        <div class="mp-actions">

            <div class="small text-secondary">

                <i class="bi bi-shield-check me-1"></i>

                All saved permission changes are recorded
                in the Permission Audit Logs.

                Individual user overrides take priority
                over eligible role defaults.

            </div>

        </div>

    </div>

</div>

@endsection