
@extends('layouts.patients')
@section('title', 'User Management')

@section('content')
<div class="modern-page">

    {{-- Page header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">ADMIN WORKSPACE / ACCOUNT MANAGEMENT</p>
            <h1 class="page-title mb-1">User Management</h1>
            <p class="text-secondary mb-0">Manage staff accounts, roles and permissions.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
    </header>

    {{-- Summary banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 fw-bold text-white">Staff Account Management</h2>
            <p class="mb-0 text-white-50">Invite, approve and manage authorized staff.</p>
        </div>
        <div>
            <div class="small text-white-50">Matching Accounts</div>
            <div class="fs-2 fw-bold">{{ $users->total() }}</div>
        </div>
    </div>

    @if (session('warning'))
        <div class="alert alert-warning" role="alert">{{ session('warning') }}</div>
    @endif

    {{-- Invite user --}}
    <section class="modern-card">
        <h2 class="section-title">
            <i class="bi bi-person-plus me-1"></i> Invite New User
        </h2>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="name" class="form-label">Full Name</label>
                    <input id="name" name="name" type="text" class="form-control"
                           value="{{ old('name') }}" maxlength="255" autocomplete="name" required>
                </div>
                <div class="col-md-4">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" name="email" type="email" class="form-control"
                           value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                </div>
                <div class="col-md-2">
                    <label for="role_id" class="form-label">Role</label>
                    <select id="role_id" name="role_id" class="form-select" required>
                        <option value="">Select role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                @selected((string) old('role_id') === (string) $role->id)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Send Invitation</button>
                </div>
            </div>
        </form>
    </section>

    {{-- Search and filters --}}
    <section class="modern-card">
        <h2 class="section-title">
            <i class="bi bi-search me-1"></i> Search & Filter
        </h2>

        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="search" class="form-label">Search Accounts</label>
                    <input id="search" name="search" type="search" class="form-control"
                           value="{{ $search }}" maxlength="255" placeholder="Name or email">
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Account Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach ([
                            'all' => 'All Accounts',
                            'awaiting_password' => 'Awaiting Password',
                            'pending_approval' => 'Pending Approval',
                            'active' => 'Active',
                            'suspended' => 'Suspended'
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Apply</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>
    </section>

    {{-- User accounts --}}
    <section class="modern-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <h2 class="section-title mb-0">Registered Accounts</h2>
            <span class="badge text-bg-light">{{ $users->total() }} matching accounts</span>
        </div>

        <form id="bulk-approval-form" method="POST"
              action="{{ route('admin.users.approve-selected') }}"
              class="d-flex align-items-center flex-wrap gap-3 mb-4"
              onsubmit="return confirm('Approve the selected accounts with their currently assigned roles?');">
            @csrf
            <button type="submit" class="btn btn-success">Approve Selected</button>
            <span class="small text-secondary">
                Only accounts ready for approval can be selected on this page.
            </span>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>
                            <input id="select-all" type="checkbox" class="form-check-input"
                                   aria-label="Select all eligible accounts">
                        </th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Password Setup</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($users as $account)
                    @php
                        $isStaff = in_array($account->role?->name, ['Doctor', 'Assistant'], true);
                        $isPending = $account->status === 'pending' && !$account->is_active;
                        $canApprove = $isStaff && $isPending && $account->password_set_at !== null;
                        $isActive = $account->status === 'active' && $account->is_active;
                    @endphp
                    <tr>
                        <td>
                            @if ($canApprove)
                                <input type="checkbox" name="user_ids[]" value="{{ $account->id }}"
                                       form="bulk-approval-form" class="form-check-input account-checkbox"
                                       aria-label="Select {{ $account->name }} for approval">
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="modern-avatar">
                                    {{ mb_strtoupper(mb_substr($account->name, 0, 1)) }}
                                </div>
                                <strong>{{ $account->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $account->email }}</td>
                        <td><span class="badge text-bg-light">{{ $account->role?->name ?? 'Unassigned' }}</span></td>
                        <td>
                            @if ($account->password_set_at)
                                <span class="badge text-bg-success">Completed</span>
                            @elseif ($isPending)
                                <span class="badge text-bg-warning">Awaiting Password</span>
                            @else
                                <span class="text-secondary">Not recorded</span>
                            @endif
                        </td>
                        <td>
                            @if ($isPending)
                                @if ($account->password_set_at)
                                    <span class="badge text-bg-info">Pending Approval</span>
                                @else
                                    <span class="badge text-bg-warning">Awaiting Password</span>
                                @endif
                            @elseif ($isActive)
                                <span class="badge text-bg-success">Active</span>
                            @elseif ($account->status === 'suspended')
                                <span class="badge text-bg-danger">Suspended</span>
                            @else
                                <span class="badge text-bg-secondary">Review Required</span>
                            @endif
                        </td>
                        <td>
                            @if (!$isStaff)
                                <span class="small text-secondary">Managed separately</span>

                            @elseif ($canApprove)
                                <form method="POST" action="{{ route('admin.users.approve', $account) }}"
                                      onsubmit="return confirm('Approve this account with the selected role?');">
                                    @csrf
                                    @method('PATCH')
                                    <div class="d-flex gap-2">
                                        <select name="role_id" class="form-select form-select-sm"
                                                aria-label="Role for {{ $account->name }}" required>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    @selected((int) $account->role_id === (int) $role->id)>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-success btn-sm">Approve</button>
                                    </div>
                                </form>

                            @elseif ($isPending)
                                <form method="POST" action="{{ route('admin.users.invite', $account) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm">Resend Invitation</button>
                                </form>

                            @elseif ($isActive)
                                <form method="POST" action="{{ route('admin.users.suspend', $account) }}"
                                      onsubmit="return confirm('Suspend this account?');">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-outline-danger btn-sm">Suspend</button>
                                </form>

                            @elseif ($account->status === 'suspended')
                                <form method="POST" action="{{ route('admin.users.reactivate', $account) }}"
                                      onsubmit="return confirm('Reactivate this account?');">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-outline-success btn-sm">Reactivate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-5">
                            No accounts match your search and filter.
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
        const selectAll = document.getElementById('select-all');
        const accounts = [...document.querySelectorAll('.account-checkbox')];

        if (!selectAll) return;

        function updateSelection() {
            const selected = accounts.filter(box => box.checked).length;
            selectAll.disabled = accounts.length === 0;
            selectAll.checked = accounts.length > 0 && selected === accounts.length;
            selectAll.indeterminate = selected > 0 && selected < accounts.length;
        }

        selectAll.addEventListener('change', () => {
            accounts.forEach(box => box.checked = selectAll.checked);
            updateSelection();
        });

        accounts.forEach(box => box.addEventListener('change', updateSelection));
        updateSelection();
    })();
</script>
@endpush
