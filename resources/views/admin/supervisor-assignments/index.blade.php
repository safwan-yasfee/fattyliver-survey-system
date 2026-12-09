@extends('layouts.patients')

@section('title', 'Supervisor Assignment')

@push('styles')
<style>
    .sa-hero {
        background: linear-gradient(135deg, #102b46, #18566c);
        color: #fff;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 24px;
    }

    .sa-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        height: 100%;
    }

    .sa-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eaf3fb;
        color: #18566c;
        display: grid;
        place-items: center;
        font-size: 22px;
    }

    .sa-number {
        font-size: 28px;
        font-weight: 700;
        color: #102b46;
    }

    .sa-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .sa-panel-header {
        padding: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sa-avatar {
        width: 48px;
        height: 48px;
        background: #eaf3fb;
        color: #18566c;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .sa-assistant {
        padding: 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sa-assistant:last-child {
        border-bottom: 0;
    }

    .sa-current {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        height: 100%;
    }

    .sa-empty {
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }

    .sa-empty i {
        font-size: 48px;
        color: #94a3b8;
    }

    .sa-page .form-select,
    .sa-page .form-control {
        border-radius: 8px;
        min-height: 42px;
    }

    .sa-page .btn {
        border-radius: 8px;
    }
</style>
@endpush

@section('content')

@php
    $assignedCount = $assistants->getCollection()
        ->filter(fn ($assistant) =>
            $assistant->supervisorAssignment !== null
        )->count();

    $unassignedCount = $assistants->count() - $assignedCount;
@endphp

<div class="sa-page">

    {{-- Page heading --}}

    <div class="sa-hero">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>

                <div class="small text-white-50 mb-2">
                    ADMINISTRATION / STAFF SUPERVISION
                </div>

                <h1 class="h2 fw-bold mb-2">

                    <i class="bi bi-diagram-3 me-2"></i>

                    Supervisor Assignment

                </h1>

                <p class="text-white-50 mb-0">
                    Manage reporting relationships between
                    Assistants and their supervisors.
                </p>

            </div>

            @can('manage-users')

                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-light">

                    <i class="bi bi-people me-1"></i>

                    User Management

                </a>

            @endcan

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

    {{-- Statistics --}}

    <div class="row g-3 mb-4">

        <div class="col-sm-6 col-xl-3">

            <div class="sa-card">

                <div class="sa-icon mb-3">
                    <i class="bi bi-people"></i>
                </div>

                <div class="small text-secondary">
                    Total Assistants
                </div>

                <div class="sa-number">
                    {{ $assistants->total() }}
                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="sa-card">

                <div class="sa-icon mb-3">
                    <i class="bi bi-person-check"></i>
                </div>

                <div class="small text-secondary">
                    Assigned on This Page
                </div>

                <div class="sa-number text-success">
                    {{ $assignedCount }}
                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="sa-card">

                <div class="sa-icon mb-3">
                    <i class="bi bi-person-exclamation"></i>
                </div>

                <div class="small text-secondary">
                    Unassigned on This Page
                </div>

                <div class="sa-number">
                    {{ $unassignedCount }}
                </div>

            </div>

        </div>

        <div class="col-sm-6 col-xl-3">

            <div class="sa-card">

                <div class="sa-icon mb-3">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div class="small text-secondary">
                    Eligible Supervisors
                </div>

                <div class="sa-number">
                    {{ $supervisors->count() }}
                </div>

            </div>

        </div>

    </div>

    {{-- Assignment rules --}}

    <div class="alert alert-info mb-4">

        <div class="d-flex gap-3">

            <i class="bi bi-info-circle fs-4"></i>

            <div>

                <strong>Supervisor Assignment Rules</strong>

                <ul class="small mt-2 mb-0">

                    <li>
                        Each Assistant can have one supervisor.
                    </li>

                    <li>
                        Only eligible active Admin or Doctor
                        accounts can become supervisors.
                    </li>

                    <li>
                        A supervisor can manage multiple Assistants.
                    </li>

                    <li>
                        Assignment does not automatically
                        transfer supervisor permissions.
                    </li>

                    <li>
                        Assignment changes are recorded
                        in Permission Audit Logs.
                    </li>

                </ul>

            </div>

        </div>

    </div>

    {{-- Eligible supervisors --}}

    <div class="sa-panel">

        <div class="sa-panel-header">

            <h2 class="h5 fw-bold mb-1">
                Eligible Supervisors
            </h2>

            <p class="small text-secondary mb-0">
                Active Admin and Doctor accounts available
                for assignment.
            </p>

        </div>

        <div class="p-4">

            <div class="row g-3">

                @forelse($supervisors as $supervisor)

                    <div class="col-md-6 col-xl-4">

                        <div class="border rounded-3 p-3 h-100">

                            <div class="d-flex
                                        align-items-center gap-3">

                                <div class="sa-avatar">

                                    {{ mb_strtoupper(
                                        mb_substr(
                                            $supervisor->name,
                                            0,
                                            1
                                        )
                                    ) }}

                                </div>

                                <div>

                                    <div class="fw-semibold">

                                        {{ $supervisor->name }}

                                    </div>

                                    <span class="badge text-bg-primary">

                                        {{ $supervisor->role?->name }}

                                    </span>

                                    <span class="badge text-bg-success">

                                        Active

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <p class="text-secondary mb-0">
                            No eligible supervisors available.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Assistant assignments --}}

    <div class="sa-panel">

        <div class="sa-panel-header">

            <h2 class="h5 fw-bold mb-1">
                Assistant Assignments
            </h2>

            <p class="small text-secondary mb-0">
                Assign or update the supervisor
                for each Assistant.
            </p>

        </div>

        @forelse($assistants as $assistant)

            @php

                $assignment = $assistant->supervisorAssignment;

                $currentSupervisor = $assignment?->supervisor;

                $supervisorEligible = $currentSupervisor
                    && $supervisors->contains(
                        'id',
                        $currentSupervisor->id
                    );

            @endphp

            <div class="sa-assistant">

                {{-- Assistant information --}}

                <div class="d-flex flex-wrap
                            align-items-center gap-3 mb-4">

                    <div class="sa-avatar">

                        {{ mb_strtoupper(
                            mb_substr($assistant->name, 0, 1)
                        ) }}

                    </div>

                    <div class="flex-grow-1">

                        <div class="fw-semibold">

                            {{ $assistant->name }}

                        </div>

                        <div class="small text-secondary">

                            {{ $assistant->email }}

                        </div>

                        <div class="small text-secondary">

                            Staff ID:
                            #{{ str_pad(
                                (string) $assistant->id,
                                4,
                                '0',
                                STR_PAD_LEFT
                            ) }}

                        </div>

                    </div>

                    <span class="badge text-bg-info">
                        Assistant
                    </span>

                    <span class="badge {{ $assistant->isActive()
                        ? 'text-bg-success'
                        : 'text-bg-secondary' }}">

                        {{ $assistant->isActive()
                            ? 'Active'
                            : ucfirst(
                                $assistant->status ?? 'Inactive'
                            ) }}

                    </span>

                </div>

                <div class="row g-4">

                    {{-- Current supervisor --}}

                    <div class="col-lg-5">

                        <div class="sa-current">

                            <div class="small text-secondary mb-2">
                                Current Supervisor
                            </div>

                            @if($currentSupervisor)

                                <div class="fw-bold mb-2">

                                    <i class="bi bi-person-badge me-1"></i>

                                    {{ $currentSupervisor->name }}

                                </div>

                                <span class="badge text-bg-primary">

                                    {{ $currentSupervisor->role?->name }}

                                </span>

                                @if($supervisorEligible)

                                    <span class="badge text-bg-success">
                                        Eligible
                                    </span>

                                @else

                                    <span class="badge text-bg-warning">
                                        Requires Review
                                    </span>

                                @endif

                                <div class="small text-secondary mt-3">

                                    Assigned:

                                    {{ $assignment->assigned_at
                                        ?->format('d M Y, h:i A') }}

                                </div>

                                @if($assignment->remarks)

                                    <div class="small mt-2">

                                        <strong>Remarks:</strong>

                                        {{ $assignment->remarks }}

                                    </div>

                                @endif

                            @else

                                <div class="text-secondary">

                                    <i class="bi bi-person-dash me-1"></i>

                                    Not Assigned

                                </div>

                            @endif

                        </div>

                    </div>

                    {{-- Assignment form --}}

                    <div class="col-lg-7">

                        @if($assistant->isActive()
                            && $supervisors->isNotEmpty())

                            <form method="POST"
                                  action="{{ route(
                                      'admin.supervisor-assignments.update',
                                      $assistant
                                  ) }}">

                                @csrf
                                @method('PATCH')

                                <div class="mb-3">

                                    <label
                                        class="form-label fw-semibold"
                                        for="supervisor-{{ $assistant->id }}">

                                        Select Supervisor

                                    </label>

                                    <select
                                        name="supervisor_id"
                                        id="supervisor-{{ $assistant->id }}"
                                        class="form-select"
                                        required>

                                        <option value="">
                                            Choose a supervisor
                                        </option>

                                        @foreach($supervisors as $supervisor)

                                            <option
                                                value="{{ $supervisor->id }}"
                                                @selected(
                                                    $assignment?->supervisor_id
                                                    == $supervisor->id
                                                )>

                                                {{ $supervisor->name }}

                                                — {{ $supervisor->role?->name }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        class="form-label"
                                        for="remarks-{{ $assistant->id }}">

                                        Remarks (Optional)

                                    </label>

                                    <textarea
                                        name="remarks"
                                        id="remarks-{{ $assistant->id }}"
                                        class="form-control"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Enter assignment responsibilities"
                                    >{{ $assignment?->remarks }}</textarea>

                                </div>

                                <button type="submit"
                                        class="btn btn-primary">

                                    <i class="bi bi-check-circle me-1"></i>

                                    {{ $assignment
                                        ? 'Update Assignment'
                                        : 'Assign Supervisor' }}

                                </button>

                            </form>

                        @else

                            <div class="alert alert-warning">

                                Assignment is unavailable.

                                The Assistant must be active
                                and an eligible supervisor
                                must be available.

                            </div>

                        @endif

                        {{-- Remove assignment --}}

                        @if($assignment)

                            <form method="POST"
                                  class="mt-3"
                                  action="{{ route(
                                      'admin.supervisor-assignments.destroy',
                                      $assistant
                                  ) }}"
                                  onsubmit="return confirm('Remove this supervisor assignment?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-danger">

                                    <i class="bi bi-person-dash me-1"></i>

                                    Remove Assignment

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="sa-empty">

                <i class="bi bi-people"></i>

                <h4 class="mt-3">
                    No Assistant Accounts Found
                </h4>

                <p class="small">

                    Create and activate an Assistant account
                    before assigning a supervisor.

                </p>

                @can('manage-users')

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-primary">

                        <i class="bi bi-person-plus me-1"></i>

                        Manage Staff Accounts

                    </a>

                @endcan

            </div>

        @endforelse

        @if($assistants->hasPages())

            <div class="p-3 border-top">

                {{ $assistants->links(
                    'pagination::bootstrap-5'
                ) }}

            </div>

        @endif

    </div>

</div>

@endsection