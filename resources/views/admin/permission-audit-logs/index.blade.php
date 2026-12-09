@extends('layouts.patients')

@section('title', 'Permission Audit Logs')

@push('styles')
<style>
    .pal-hero {
        background: linear-gradient(135deg, #102b46, #18566c);
        color: #fff;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .pal-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
    }

    .pal-icon {
        width: 44px;
        height: 44px;
        background: #eaf3fb;
        color: #18566c;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .pal-number {
        font-size: 28px;
        font-weight: 700;
        color: #102b46;
    }

    .pal-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .pal-panel-header {
        padding: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pal-table th {
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        padding: 16px;
        white-space: nowrap;
    }

    .pal-table td {
        padding: 16px;
        vertical-align: middle;
        font-size: 13px;
    }

    .pal-table tbody tr:hover {
        background: #f8fafc;
    }

    .pal-empty {
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }

    .pal-empty i {
        font-size: 48px;
        color: #94a3b8;
    }

    .pal-json {
        background: #f1f5f9;
        border-radius: 8px;
        padding: 15px;
        font-size: 12px;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .pal-page .form-control,
    .pal-page .form-select {
        min-height: 42px;
        border-radius: 8px;
    }

    .pal-page .btn {
        border-radius: 8px;
    }
</style>
@endpush

@section('content')

<div class="pal-page">

    {{-- Page Heading --}}

    <div class="pal-hero">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>

                <div class="small text-white-50 mb-2">
                    ADMINISTRATION / SECURITY MONITORING
                </div>

                <h1 class="h2 fw-bold mb-2">

                    <i class="bi bi-clipboard-check me-2"></i>

                    Permission Audit Logs

                </h1>

                <p class="text-white-50 mb-0">

                    Monitor permission changes and
                    administrative activities.

                </p>

            </div>

            <a href="{{ route('admin.permission-audit-logs.index') }}"
               class="btn btn-light">

                <i class="bi bi-arrow-clockwise me-1"></i>

                Refresh Logs

            </a>

        </div>

    </div>

    {{-- Validation Messages --}}

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    {{-- Statistics --}}

    @php

        $cards = [

            [
                'label' => 'Total Activities',
                'value' => $statistics['total'],
                'icon' => 'bi-activity',
                'color' => '',
            ],

            [
                'label' => "Today's Activities",
                'value' => $statistics['today'],
                'icon' => 'bi-calendar-check',
                'color' => '',
            ],

            [
                'label' => 'Permissions Granted',
                'value' => $statistics['granted'],
                'icon' => 'bi-shield-check',
                'color' => 'text-success',
            ],

            [
                'label' => 'Revocations & Denials',
                'value' => $statistics['revoked'],
                'icon' => 'bi-shield-x',
                'color' => 'text-danger',
            ],

            [
                'label' => 'Supervisor Changes',
                'value' => $statistics['supervisor_changes'],
                'icon' => 'bi-diagram-3',
                'color' => '',
            ],

        ];

    @endphp

    <div class="row g-3 mb-4">

        @foreach($cards as $card)

            <div class="col-sm-6 col-lg">

                <div class="pal-card">

                    <div class="pal-icon mb-3">

                        <i class="bi {{ $card['icon'] }}"></i>

                    </div>

                    <div class="small text-secondary">

                        {{ $card['label'] }}

                    </div>

                    <div class="pal-number {{ $card['color'] }}">

                        {{ $card['value'] }}

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Filter Panel --}}

    <div class="pal-panel">

        <div class="pal-panel-header">

            <h2 class="h5 fw-bold mb-1">

                <i class="bi bi-funnel me-1"></i>

                Filter Audit Logs

            </h2>

            <p class="small text-secondary mb-0">

                Search administrative activities
                using the available filters.

            </p>

        </div>

        <form method="GET"
              action="{{ route('admin.permission-audit-logs.index') }}"
              class="p-4">

            <div class="row g-3">

                {{-- Action --}}

                <div class="col-md-6 col-xl-4">

                    <label for="action" class="form-label">
                        Action
                    </label>

                    <select name="action"
                            id="action"
                            class="form-select">

                        <option value="">
                            All Actions
                        </option>

                        @foreach($actions as $action)

                            <option value="{{ $action }}"
                                @selected(
                                    ($filters['action'] ?? '') === $action
                                )>

                                {{ ucwords(
                                    str_replace('_', ' ', $action)
                                ) }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Target Role --}}

                <div class="col-md-6 col-xl-4">

                    <label for="role_id" class="form-label">
                        Target Role
                    </label>

                    <select name="role_id"
                            id="role_id"
                            class="form-select">

                        <option value="">
                            All Roles
                        </option>

                        @foreach($roles as $role)

                            <option value="{{ $role->id }}"
                                @selected(
                                    ($filters['role_id'] ?? '') == $role->id
                                )>

                                {{ $role->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Target User --}}

                <div class="col-md-6 col-xl-4">

                    <label for="user_id" class="form-label">
                        Target User
                    </label>

                    <select name="user_id"
                            id="user_id"
                            class="form-select">

                        <option value="">
                            All Users
                        </option>

                        @foreach($users as $user)

                            <option value="{{ $user->id }}"
                                @selected(
                                    ($filters['user_id'] ?? '') == $user->id
                                )>

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Permission --}}

                <div class="col-md-6 col-xl-4">

                    <label for="permission_id" class="form-label">
                        Permission
                    </label>

                    <select name="permission_id"
                            id="permission_id"
                            class="form-select">

                        <option value="">
                            All Permissions
                        </option>

                        @foreach($permissions as $permission)

                            <option value="{{ $permission->id }}"
                                @selected(
                                    ($filters['permission_id'] ?? '')
                                    == $permission->id
                                )>

                                {{ $permission->display_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Date From --}}

                <div class="col-md-6 col-xl-4">

                    <label for="date_from" class="form-label">
                        From Date
                    </label>

                    <input type="date"
                           name="date_from"
                           id="date_from"
                           class="form-control"
                           value="{{ $filters['date_from'] ?? '' }}">

                </div>

                {{-- Date To --}}

                <div class="col-md-6 col-xl-4">

                    <label for="date_to" class="form-label">
                        To Date
                    </label>

                    <input type="date"
                           name="date_to"
                           id="date_to"
                           class="form-control"
                           value="{{ $filters['date_to'] ?? '' }}">

                </div>

            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-search me-1"></i>

                    Apply Filters

                </button>

                <a href="{{ route('admin.permission-audit-logs.index') }}"
                   class="btn btn-outline-secondary">

                    <i class="bi bi-arrow-counterclockwise me-1"></i>

                    Reset Filters

                </a>

            </div>

        </form>

    </div>

    {{-- Audit History --}}

    <div class="pal-panel">

        <div class="pal-panel-header">

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-2">

                <div>

                    <h2 class="h5 fw-bold mb-1">

                        Administrative Activity History

                    </h2>

                    <p class="small text-secondary mb-0">

                        Review recorded administrative changes.

                    </p>

                </div>

                <span class="badge text-bg-light border">

                    {{ $logs->total() }} matching records

                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table pal-table mb-0">

                <thead>

                    <tr>

                        <th>Log ID</th>

                        <th>Date & Time</th>

                        <th>Performed By</th>

                        <th>Action</th>

                        <th>Target</th>

                        <th>Permission</th>

                        <th>Details</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($logs as $log)

                        @php

                            $actionColor = match ($log->action) {

                                'role_permission_granted',
                                'user_permission_granted'
                                    => 'text-bg-success',

                                'role_permission_revoked',
                                'user_permission_denied'
                                    => 'text-bg-danger',

                                'user_permission_inherited'
                                    => 'text-bg-info',

                                'supervisor_assigned',
                                'supervisor_changed'
                                    => 'text-bg-primary',

                                'supervisor_removed'
                                    => 'text-bg-warning',

                                default => 'text-bg-secondary',
                            };

                        @endphp

                        <tr>

                            <td>

                                #{{ $log->id }}

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    {{ $log->created_at?->format('d M Y') }}

                                </div>

                                <div class="small text-secondary">

                                    {{ $log->created_at?->format('h:i A') }}

                                </div>

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    {{ $log->performedBy?->name
                                        ?? 'Unavailable Account' }}

                                </div>

                                <div class="small text-secondary">

                                    {{ $log->performedBy?->role?->name
                                        ?? 'Unknown Role' }}

                                </div>

                            </td>

                            <td>

                                <span class="badge {{ $actionColor }}">

                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $log->action
                                        )
                                    ) }}

                                </span>

                            </td>

                            <td>

                                @if($log->targetUser)

                                    <div class="fw-semibold">

                                        {{ $log->targetUser->name }}

                                    </div>

                                @endif

                                <div class="small text-secondary">

                                    {{ $log->targetRole?->name
                                        ?? '—' }}

                                </div>

                            </td>

                            <td>

                                {{ $log->permission?->display_name
                                    ?? '—' }}

                            </td>

                            <td>

                                <button type="button"
                                        class="btn btn-outline-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#auditLog{{ $log->id }}">

                                    <i class="bi bi-eye me-1"></i>

                                    View

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7">

                                <div class="pal-empty">

                                    <i class="bi bi-clipboard-data"></i>

                                    <h4 class="mt-3">

                                        No Audit Records Found

                                    </h4>

                                    <p class="small mb-0">

                                        Recorded administrative activities
                                        matching your filters will appear here.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($logs->hasPages())

            <div class="p-3 border-top">

                {{ $logs->links('pagination::bootstrap-5') }}

            </div>

        @endif

    </div>

    {{-- Audit Details Modals --}}

    @foreach($logs as $log)

        <div class="modal fade"
             id="auditLog{{ $log->id }}"
             tabindex="-1"
             aria-labelledby="auditTitle{{ $log->id }}"
             aria-hidden="true">

            <div class="modal-dialog modal-lg
                        modal-dialog-scrollable">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title"
                            id="auditTitle{{ $log->id }}">

                            Audit Log #{{ $log->id }}

                        </h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close">

                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <div class="small text-secondary">
                                    Action
                                </div>

                                <div class="fw-semibold">

                                    {{ ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $log->action
                                        )
                                    ) }}

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="small text-secondary">
                                    IP Address
                                </div>

                                <div class="fw-semibold">

                                    {{ $log->ip_address ?? 'Unavailable' }}

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="small text-secondary">
                                    Performed By
                                </div>

                                {{ $log->performedBy?->name
                                    ?? 'Unavailable Account' }}

                            </div>

                            <div class="col-md-6">

                                <div class="small text-secondary">
                                    Timestamp
                                </div>

                                {{ $log->created_at?->format(
                                    'd M Y, h:i:s A'
                                ) }}

                            </div>

                        </div>

                        <h6 class="fw-bold">

                            Previous Values

                        </h6>

                        <pre class="pal-json">{{ json_encode(
                            $log->old_values,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_UNICODE
                        ) }}</pre>

                        <h6 class="fw-bold">

                            New Values

                        </h6>

                        <pre class="pal-json">{{ json_encode(
                            $log->new_values,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_UNICODE
                        ) }}</pre>

                        @if($log->remarks)

                            <h6 class="fw-bold">

                                Remarks

                            </h6>

                            <p>{{ $log->remarks }}</p>

                        @endif

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                            Close

                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

    {{-- Security Notice --}}

    <div class="alert alert-light border">

        <i class="bi bi-shield-lock me-2"></i>

        This audit interface is read-only.
        Audit records cannot be edited or deleted
        through this page.

    </div>

</div>

@endsection