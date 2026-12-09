@extends('layouts.patients')

@section('title', 'Manage User Access')

@push('styles')
    <style>
        .uae-page {
            --uae-primary: #18566c;
            --uae-border: #e2e8f0;
        }

        .uae-hero {
            background: linear-gradient(135deg, #102b46, #18566c);
            color: #fff;
            border-radius: 18px;
            padding: 30px;
            margin-bottom: 24px;
        }

        .uae-panel {
            background: #fff;
            border: 1px solid var(--uae-border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .uae-avatar {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #eaf3fb;
            color: #18566c;
            font-size: 26px;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .uae-stat {
            background: #fff;
            border: 1px solid var(--uae-border);
            border-radius: 14px;
            padding: 22px;
            height: 100%;
        }

        .uae-number {
            font-size: 28px;
            font-weight: 700;
            color: #102b46;
        }

        .uae-module-heading {
            background: #f1f5f9;
            color: #334155;
            font-weight: 700;
            padding: 16px 20px;
            border-bottom: 1px solid var(--uae-border);
        }

        .uae-permission {
            padding: 20px;
            border-bottom: 1px solid #edf2f7;
        }

        .uae-permission:last-child {
            border-bottom: 0;
        }

        .uae-permission:hover {
            background: #f8fafc;
        }

        .uae-code {
            font-size: 12px;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .uae-page .form-select {
            min-height: 40px;
            border-radius: 8px;
        }

        .uae-page .btn {
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')



    <div class="uae-page">

        {{-- Page heading --}}

        <div class="uae-hero">

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3">

                <div>

                    <div class="small text-white-50 mb-2">
                        ADMINISTRATION / USER ACCESS
                    </div>

                    <h1 class="h2 fw-bold mb-2">

                        <i class="bi bi-person-lock me-2"></i>

                        Manage User Access

                    </h1>

                    <p class="text-white-50 mb-0">

                        Configure individual permission overrides
                        for this staff account.

                    </p>

                </div>

                <a href="{{ route('admin.user-access.index') }}" class="btn btn-light">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back to User List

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

        {{-- User profile --}}

        <div class="uae-panel p-4">

            <div class="d-flex flex-wrap
                        align-items-center gap-3">

                <div class="uae-avatar">

                    {{ mb_strtoupper(
        mb_substr($user->name, 0, 1)
    ) }}

                </div>

                <div class="flex-grow-1">

                    <h2 class="h4 fw-bold mb-1">

                        {{ $user->name }}

                    </h2>

                    <div class="text-secondary">

                        {{ $user->email }}

                    </div>

                    <div class="small text-secondary mt-1">

                        Staff ID:

                        #{{ str_pad(
        (string) $user->id,
        4,
        '0',
        STR_PAD_LEFT
    ) }}

                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2">

                    <span class="badge text-bg-primary">

                        {{ $user->role?->name ?? 'Unknown' }}

                    </span>

                    <span class="badge {{ $user->isActive()
        ? 'text-bg-success'
        : 'text-bg-secondary' }}">

                        {{ $user->isActive()
        ? 'Active'
        : ucfirst($user->status ?? 'Inactive') }}

                    </span>

                </div>

            </div>

        </div>

        {{-- Permission statistics --}}

        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-3">

                <div class="uae-stat">

                    <div class="text-secondary small mb-2">

                        <i class="bi bi-shield-check me-1"></i>

                        Total Permissions

                    </div>

                    <div class="uae-number">

                        {{ $permissions->count() }}

                    </div>

                </div>

            </div>

            <div class="col-sm-6 col-xl-3">

                <div class="uae-stat">

                    <div class="text-secondary small mb-2">

                        <i class="bi bi-check-circle me-1"></i>

                        Effective Permissions

                    </div>

                    <div class="uae-number text-success">

                        {{ count($effectivePermissions) }}

                    </div>

                </div>

            </div>

            <div class="col-sm-6 col-xl-3">

                <div class="uae-stat">

                    <div class="text-secondary small mb-2">

                        <i class="bi bi-sliders me-1"></i>

                        Individual Overrides

                    </div>

                    <div class="uae-number">

                        {{ $overrides->count() }}

                    </div>

                </div>

            </div>

            <div class="col-sm-6 col-xl-3">

                <div class="uae-stat">

                    <div class="text-secondary small mb-2">

                        <i class="bi bi-x-circle me-1"></i>

                        Effective Denials

                    </div>

                    <div class="uae-number text-danger">

                        {{ $permissions->count()
        - count($effectivePermissions) }}

                    </div>

                </div>

            </div>

        </div>

        {{-- Permission instructions --}}

        <div class="uae-panel p-4">

            <h2 class="h5 fw-bold mb-3">

                <i class="bi bi-info-circle me-1"></i>

                Permission Settings

            </h2>

            <div class="row g-3">

                <div class="col-md-4">

                    <div class="border rounded-3 p-3 h-100">

                        <strong class="text-secondary">

                            <i class="bi bi-arrow-repeat me-1"></i>

                            Inherit

                        </strong>

                        <p class="small text-secondary mt-2 mb-0">

                            Follow the default permissions
                            assigned to the user's role.

                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-3 p-3 h-100">

                        <strong class="text-success">

                            <i class="bi bi-check-circle me-1"></i>

                            Grant

                        </strong>

                        <p class="small text-secondary mt-2 mb-0">

                            Allow this user to access an editable
                            permission individually.

                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-3 p-3 h-100">

                        <strong class="text-danger">

                            <i class="bi bi-x-circle me-1"></i>

                            Deny

                        </strong>

                        <p class="small text-secondary mt-2 mb-0">

                            Block this user's individual access
                            even when their role allows it.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- Permission modules --}}

        @foreach($permissions->groupBy('module') as $module => $items)

            <div class="uae-panel">

                <div class="uae-module-heading">

                    <i class="bi bi-folder2-open me-2"></i>

                    {{ $module }} Permissions

                    <span class="badge text-bg-secondary float-end">

                        {{ $items->count() }}

                    </span>

                </div>

                @foreach($items as $permission)

                    @php

                        $roleAllows = in_array(
                            $permission->id,
                            $rolePermissionIds
                        );

                        $override = $overrides->get(
                            $permission->id
                        );

                        $currentAccess = $override === null
                            ? 'inherit'
                            : ($override->allowed ? 'grant' : 'deny');

                        $effective = in_array(
                            $permission->name,
                            $effectivePermissions,
                            true
                        );

                        $locked = !$permissionService->canConfigure(
                            $user->role?->name ?? '',
                            $permission
                        );

                    @endphp

                    <div class="uae-permission">

                        <div class="row g-3 align-items-center">

                            {{-- Permission information --}}

                            <div class="col-lg-4">

                                <div class="fw-semibold">

                                    {{ $permission->display_name }}

                                    @if($locked)

                                        <i class="bi bi-lock-fill
                                                              text-secondary ms-1"></i>

                                    @endif

                                </div>

                                <div class="uae-code mt-1">

                                    {{ $permission->name }}

                                </div>

                                @if($permission->description)

                                    <div class="small text-secondary mt-1">

                                        {{ $permission->description }}

                                    </div>

                                @endif

                            </div>

                            {{-- Default role access --}}

                            <div class="col-6 col-lg-2">

                                <div class="small text-secondary mb-1">

                                    Role Default

                                </div>

                                <span class="badge {{ $roleAllows
                        ? 'text-bg-success'
                        : 'text-bg-secondary' }}">

                                    {{ $roleAllows
                        ? 'Granted'
                        : 'Denied' }}

                                </span>

                            </div>

                            {{-- Effective permission --}}

                            <div class="col-6 col-lg-2">

                                <div class="small text-secondary mb-1">

                                    Effective Access

                                </div>

                                <span class="badge {{ $effective
                        ? 'text-bg-success'
                        : 'text-bg-danger' }}">

                                    {{ $effective
                        ? 'Allowed'
                        : 'Denied' }}

                                </span>

                            </div>

                            {{-- Individual permission form --}}

                            <div class="col-lg-4">

                                @if($locked)

                                        <div class="d-flex
                                                                justify-content-lg-end
                                                                align-items-center gap-2">

                                            <i class="bi bi-lock
                                                                  text-secondary"></i>

                                            <span class="small text-secondary">

                                              Restricted for this role

                                            </span>

                                        </div>

                                @else

                                            <form method="POST" action="{{ route(
                                        'admin.user-access.update',
                                        $user
                                    ) }}">

                                                @csrf

                                                @method('PATCH')

                                                <input type="hidden" name="permission_id" value="{{ $permission->id }}">

                                                <label class="small text-secondary mb-1" for="access-{{ $permission->id }}">

                                                    Individual Access

                                                </label>

                                                <div class="d-flex gap-2">

                                                    <select id="access-{{ $permission->id }}" name="access" class="form-select">

                                                        <option value="inherit" @selected($currentAccess === 'inherit')>

                                                            Inherit

                                                        </option>

                                                        <option value="grant" @selected($currentAccess === 'grant')>

                                                            Grant

                                                        </option>

                                                        <option value="deny" @selected($currentAccess === 'deny')>

                                                            Deny

                                                        </option>

                                                    </select>

                                                    <button type="submit" class="btn btn-primary">

                                                        Save

                                                    </button>

                                                </div>

                                            </form>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @endforeach

        {{-- Footer information --}}

        <div class="alert alert-light border">

            <i class="bi bi-shield-check me-2"></i>

            Permission changes are recorded in the
            Permission Audit Logs.

            Protected permissions cannot be modified
            through this interface.

        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">

            <a href="{{ route('admin.user-access.index') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>

                Back to User List

            </a>

            @can('view-permission-audit-logs')

                    <a href="{{ route(
                    'admin.permission-audit-logs.index',
                    ['user_id' => $user->id]
                ) }}" class="btn btn-outline-primary">

                        <i class="bi bi-clock-history me-1"></i>

                        View Permission History

                    </a>

            @endcan

        </div>

    </div>

@endsection