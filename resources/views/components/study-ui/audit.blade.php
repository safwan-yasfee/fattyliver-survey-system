
@extends('layouts.patients')
@section('title', app()->getLocale() === 'bn' ? 'অডিট লগ' : 'Audit Log')

@section('content')

@php
    $auditBn = app()->getLocale() === 'bn';

    $auditLabels = [
        'Audit Log' => 'অডিট লগ',
        'Total Activities' => 'মোট কার্যক্রম',
        "Today's Activities" => 'আজকের কার্যক্রম',
        'Created Records' => 'তৈরি করা রেকর্ড',
        'Updated Records' => 'হালনাগাদ করা রেকর্ড',

        'ADMINISTRATION / ACTIVITY MONITORING' =>
            'প্রশাসন / কার্যক্রম পর্যবেক্ষণ',

        'Monitor staff activities and recorded system changes.' =>
            'কর্মীদের কার্যক্রম এবং সিস্টেমের নথিভুক্ত পরিবর্তন পর্যবেক্ষণ করুন।',

        'Dashboard' => 'ড্যাশবোর্ড',

        'System Activity Monitoring' =>
            'সিস্টেমের কার্যক্রম পর্যবেক্ষণ',

        'Review recorded activities and maintain accountability.' =>
            'নথিভুক্ত কার্যক্রম পর্যালোচনা করুন এবং জবাবদিহিতা বজায় রাখুন।',

        'Admin Only · Read Only' =>
            'শুধু অ্যাডমিন · শুধুমাত্র দেখার জন্য',

        'Filter Activities' =>
            'কার্যক্রম ফিল্টার করুন',

        'Search and filter audit records by user, action or date.' =>
            'ব্যবহারকারী, কার্যক্রম অথবা তারিখ অনুযায়ী অডিট রেকর্ড অনুসন্ধান ও ফিল্টার করুন।',

        'Search Records' => 'রেকর্ড অনুসন্ধান করুন',

        'User, action or record ID' =>
            'ব্যবহারকারী, কার্যক্রম অথবা রেকর্ড আইডি',

        'User' => 'ব্যবহারকারী',
        'All Users' => 'সকল ব্যবহারকারী',
        'Action' => 'কার্যক্রম',
        'All Actions' => 'সকল কার্যক্রম',
        'From Date' => 'শুরুর তারিখ',
        'To Date' => 'শেষের তারিখ',
        'Apply Filters' => 'ফিল্টার প্রয়োগ করুন',
        'Reset' => 'রিসেট করুন',
        'Activity History' => 'কার্যক্রমের ইতিহাস',

        'Recorded system activities, newest first.' =>
            'সিস্টেমের নথিভুক্ত কার্যক্রম, সর্বশেষ কার্যক্রম প্রথমে।',

        'Records' => 'রেকর্ড',
        'Log ID' => 'লগ আইডি',
        'Date & Time' => 'তারিখ ও সময়',
        'Record Type' => 'রেকর্ডের ধরন',
        'Record ID' => 'রেকর্ড আইডি',
        'Changed Fields' => 'পরিবর্তিত তথ্যের ক্ষেত্র',

        'System / Former Staff' =>
            'সিস্টেম / সাবেক কর্মী',

        'User unavailable' =>
            'ব্যবহারকারী অনুপলব্ধ',

        'Create' => 'তৈরি',
        'Update' => 'হালনাগাদ',
        'Delete' => 'মুছে ফেলা',
        'Archive' => 'আর্কাইভ',
        'Restore' => 'পুনরুদ্ধার',
        'Login' => 'লগইন',
        'Logout' => 'লগআউট',
        'Export Pdf' => 'PDF রপ্তানি',
        'Export Excel' => 'Excel রপ্তানি',
        'Approve' => 'অনুমোদন',
        'Suspend' => 'স্থগিত',
        'Reactivate' => 'পুনরায় সক্রিয়করণ',

        'No Activity Records Found' =>
            'কোনো কার্যক্রমের রেকর্ড পাওয়া যায়নি',

        'No audit activities match the selected filters.' =>
            'নির্বাচিত ফিল্টারের সঙ্গে কোনো অডিট কার্যক্রম মেলেনি।',

        'Showing' => 'প্রদর্শিত হচ্ছে',
        'to' => 'থেকে',
        'of' => 'মোট',
        'records' => 'রেকর্ড',

        'Audit records are read-only through this interface.' =>
            'এই ইন্টারফেসে অডিট রেকর্ড শুধুমাত্র দেখা যাবে।',

        'Changed field names are displayed without exposing previous or updated clinical values.' =>
            'পূর্ববর্তী অথবা হালনাগাদ করা ক্লিনিক্যাল তথ্যের মান প্রকাশ না করে শুধু পরিবর্তিত ক্ষেত্রগুলোর নাম প্রদর্শন করা হয়।',
    ];

    $trAudit = static fn(string $label): string =>
        $auditBn
            ? ($auditLabels[$label] ?? $label)
            : $label;

    $summaryCards = [
        [
            'label' => 'Total Activities',
            'value' => $statistics['total'],
            'icon' => 'activity',
            'color' => 'primary',
        ],
        [
            'label' => "Today's Activities",
            'value' => $statistics['today'],
            'icon' => 'calendar-event',
            'color' => 'info',
        ],
        [
            'label' => 'Created Records',
            'value' => $statistics['creates'],
            'icon' => 'plus-circle',
            'color' => 'success',
        ],
        [
            'label' => 'Updated Records',
            'value' => $statistics['updates'],
            'icon' => 'pencil-square',
            'color' => 'warning',
        ],
    ];
@endphp

<div class="modern-page">

    {{-- Page Header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <p class="page-eyebrow mb-2">
                {{ $trAudit('ADMINISTRATION / ACTIVITY MONITORING') }}
            </p>

            <h1 class="page-title mb-1">{{ $trAudit('Audit Log') }}</h1>

            <p class="text-secondary mb-0">
                {{ $trAudit('Monitor staff activities and recorded system changes.') }}
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $trAudit('Dashboard') }}
        </a>

    </header>

    {{-- Security Banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2 class="h4 fw-bold text-white">
                <i class="bi bi-shield-check me-2"></i>
                {{ $trAudit('System Activity Monitoring') }}
            </h2>

            <p class="text-white-50 mb-0">
                {{ $trAudit('Review recorded activities and maintain accountability.') }}
            </p>
        </div>

        <span class="badge bg-light text-dark">
            <i class="bi bi-lock me-1"></i>
            {{ $trAudit('Admin Only · Read Only') }}
        </span>

    </div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">

        @foreach ($summaryCards as $card)

            <div class="col-sm-6 col-xl-3">
                <section class="modern-card h-100">

                    <div class="bg-{{ $card['color'] }} bg-opacity-10
                                text-{{ $card['color'] }}
                                rounded-3 d-inline-flex p-3 mb-3">

                        <i class="bi bi-{{ $card['icon'] }} fs-4"></i>

                    </div>

                    <p class="small text-secondary mb-1">
                        {{ $trAudit($card['label']) }}
                    </p>

                    <h2 class="h3 fw-bold mb-0">
                        {{ number_format($card['value']) }}
                    </h2>

                </section>
            </div>

        @endforeach

    </div>

    {{-- Activity Filters --}}
    <section class="modern-card mb-4">

        <h2 class="section-title">
            <i class="bi bi-funnel me-1"></i>
            {{ $trAudit('Filter Activities') }}
        </h2>

        <p class="small text-secondary">
            {{ $trAudit('Search and filter audit records by user, action or date.') }}
        </p>

        <form method="GET"
              action="{{ route('study-ui.admin.audit') }}">

            <div class="row g-3">

                {{-- Search --}}
                <div class="col-lg-4">

                    <label for="search" class="form-label">
                        {{ $trAudit('Search Records') }}
                    </label>

                    <input type="search"
                           id="search"
                           name="search"
                           class="form-control @error('search') is-invalid @enderror"
                           maxlength="100"
                           value="{{ $filters['search'] ?? '' }}"
                           placeholder="{{ $trAudit('User, action or record ID') }}">

                    @error('search')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- User Filter --}}
                <div class="col-md-6 col-lg-4">

                    <label for="user_id" class="form-label">
                        {{ $trAudit('User') }}
                    </label>

                    <select id="user_id"
                            name="user_id"
                            class="form-select @error('user_id') is-invalid @enderror">

                        <option value="">{{ $trAudit('All Users') }}</option>

                        @foreach ($users as $user)

                            <option value="{{ $user->id }}"
                                @selected(
                                    (string) ($filters['user_id'] ?? '') ===
                                    (string) $user->id
                                )>

                                {{ $user->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('user_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Action Filter --}}
                <div class="col-md-6 col-lg-4">

                    <label for="action" class="form-label">
                        {{ $trAudit('Action') }}
                    </label>

                    <select id="action"
                            name="action"
                            class="form-select @error('action') is-invalid @enderror">

                        <option value="">{{ $trAudit('All Actions') }}</option>

                        @foreach ($actions as $action)

                            <option value="{{ $action }}"
                                @selected(
                                    strtolower($filters['action'] ?? '') ===
                                    $action
                                )>

                                {{ $trAudit(ucwords(str_replace('_', ' ', $action))) }}

                            </option>

                        @endforeach

                    </select>

                    @error('action')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Start Date --}}
                <div class="col-md-4">

                    <label for="from" class="form-label">
                        {{ $trAudit('From Date') }}
                    </label>

                    <input type="date"
                           id="from"
                           name="from"
                           class="form-control @error('from') is-invalid @enderror"
                           value="{{ $filters['from'] ?? '' }}">

                    @error('from')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- End Date --}}
                <div class="col-md-4">

                    <label for="to" class="form-label">
                        {{ $trAudit('To Date') }}
                    </label>

                    <input type="date"
                           id="to"
                           name="to"
                           class="form-control @error('to') is-invalid @enderror"
                           value="{{ $filters['to'] ?? '' }}">

                    @error('to')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Filter Buttons --}}
                <div class="col-md-4 d-flex align-items-end gap-2">

                    <button type="submit"
                            class="btn btn-primary flex-grow-1">

                        <i class="bi bi-search me-1"></i>
                        {{ $trAudit('Apply Filters') }}

                    </button>

                    <a href="{{ route('study-ui.admin.audit') }}"
                       class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        {{ $trAudit('Reset') }}

                    </a>

                </div>

            </div>

        </form>

    </section>

    {{-- Audit Activity Table --}}
    <section class="modern-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h2 class="section-title mb-1">
                    <i class="bi bi-clock-history me-1"></i>
                    {{ $trAudit('Activity History') }}
                </h2>

                <p class="small text-secondary mb-0">
                    {{ $trAudit('Recorded system activities, newest first.') }}
                </p>
            </div>

            <span class="badge text-bg-light">
                {{ number_format($logs->total()) }} {{ $trAudit('Records') }}
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>{{ $trAudit('Log ID') }}</th>
                        <th>{{ $trAudit('Date & Time') }}</th>
                        <th>{{ $trAudit('User') }}</th>
                        <th>{{ $trAudit('Action') }}</th>
                        <th>{{ $trAudit('Record Type') }}</th>
                        <th>{{ $trAudit('Record ID') }}</th>
                        <th>{{ $trAudit('Changed Fields') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($logs as $log)

                        @php
                            $action = strtolower($log->action);

                            $badgeColor = match ($action) {
                                'create' => 'success',
                                'update' => 'primary',
                                'delete', 'archive' => 'danger',
                                'restore' => 'info',
                                'login', 'logout' => 'secondary',
                                'export_pdf', 'export_excel' => 'warning',
                                default => 'secondary',
                            };

                            $fields = is_array($log->field_names)
                                ? $log->field_names
                                : [];
                        @endphp

                        <tr>

                            <td class="fw-medium">
                                #{{ $log->id }}
                            </td>

                            <td>
                                <div class="fw-medium">
                                    {{ $log->created_at?->format('d M Y') ?? '—' }}
                                </div>

                                <small class="text-secondary">
                                    {{ $log->created_at?->format('h:i:s A') ?? '' }}
                                </small>
                            </td>

                            <td>

                                <div class="d-flex align-items-center gap-2">

                                    <i class="bi bi-person-circle fs-4 text-secondary"></i>

                                    <div>
                                        <div class="fw-medium">
                                            {{ $log->user?->name ?? $trAudit('System / Former Staff') }}
                                        </div>

                                        <small class="text-secondary">
                                            {{ $log->user_id
                                                ? $trAudit('User') . ' #' . $log->user_id
                                                : $trAudit('User unavailable') }}
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>

                                <span class="badge text-bg-{{ $badgeColor }}">

                                    {{ $trAudit(ucwords(str_replace('_', ' ', $action))) }}

                                </span>

                            </td>

                            <td>
                                {{ $log->subject_type }}
                            </td>

                            <td>
                                {{ $log->subject_id ?? '—' }}
                            </td>

                            <td style="min-width: 180px;">

                                @forelse ($fields as $field)

                                    <span class="badge bg-light text-dark border mb-1">

                                        {{ $field }}

                                    </span>

                                @empty

                                    <span class="text-secondary">—</span>

                                @endforelse

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-clipboard2-data fs-1 text-secondary d-block mb-3"></i>

                                <h3 class="h6 fw-bold">
                                    {{ $trAudit('No Activity Records Found') }}
                                </h3>

                                <p class="small text-secondary mb-0">
                                    {{ $trAudit('No audit activities match the selected filters.') }}
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <small class="text-secondary">
                {{ $trAudit('Showing') }} {{ $logs->firstItem() ?? 0 }}
                {{ $trAudit('to') }} {{ $logs->lastItem() ?? 0 }}
                {{ $trAudit('of') }} {{ $logs->total() }} {{ $trAudit('records') }}
            </small>

            <div>
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </section>

    {{-- Security Notice --}}
    <div class="alert alert-light border small">

        <i class="bi bi-shield-lock me-1"></i>

        {{ $trAudit('Audit records are read-only through this interface.') }}
        {{ $trAudit('Changed field names are displayed without exposing previous or updated clinical values.') }}

    </div>

</div>

@endsection
