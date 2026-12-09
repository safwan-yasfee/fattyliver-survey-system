@php
    $viewer = auth()->user();

    $isBn = app()->getLocale() === 'bn';

    $navText = static fn ($en, $bn) =>
        $isBn ? $bn : $en;

    $searchValue = request()->routeIs('patients.index')
        && is_string(request('search'))
        ? request('search')
        : '';

    $initial = \Illuminate\Support\Str::upper(
        \Illuminate\Support\Str::substr(
            $viewer?->name ?? 'U',
            0,
            1
        )
    );

    $roleName = strtolower(
        trim((string) $viewer?->role?->name)
    );

    $roleLabel = match ($roleName) {
        'admin' => __('ui.admin'),
        'doctor' => __('ui.doctor'),
        'assistant' => __('ui.assistant'),
        default => __('ui.clinical_team'),
    };

    $canMonitor = $viewer
        && $viewer->can('view-patient-records');

    $overdueCount = 0;
    $upcomingCount = 0;
    $attentionCount = 0;

    $monitoringDate =
        \App\Services\StudyMonitoringData::today();

    if ($canMonitor) {

        $notificationCounts =
            \App\Services\StudyMonitoringData::notificationCounts();

        $attentionCount =
            $notificationCounts['total'];

        $overdueCount =
            $notificationCounts['overdue'];

        $upcomingCount =
            $notificationCounts['upcoming'];

    }

    $existingAlertCount = isset($openAlertCount)
        ? (int) $openAlertCount
        : null;
@endphp

<header class="ehr-topbar">

    {{-- Mobile sidebar toggle --}}

    <button class="btn icon-button d-lg-none"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#appSidebar"
            aria-controls="appSidebar"
            aria-label="{{ __('ui.open_navigation') }}">

        <i class="bi bi-list"
           aria-hidden="true"></i>

    </button>


    {{-- Global patient search --}}

    <form class="global-search"
          method="GET"
          action="{{ route('patients.index') }}"
          role="search">

        <i class="bi bi-search"
           aria-hidden="true"></i>

        <label for="global-search"
               class="visually-hidden">

            {{ __('ui.search_patients') }}

        </label>

        <input id="global-search"
               name="search"
               type="search"
               maxlength="255"
               value="{{ $searchValue }}"
               placeholder="{{ __('ui.search_patients') }}">

        <button type="submit"
                class="search-submit">

            {{ __('ui.search') }}

        </button>

    </form>


    {{-- Topbar tools --}}

    <div class="topbar-tools">

        {{-- Language switcher --}}

        @include('partials.language-switcher')


        {{-- Clinic calendar date --}}

        <span class="date-stamp">

            <i class="bi bi-calendar3"
               aria-hidden="true"></i>

            {{ $monitoringDate->format('d M Y') }}

        </span>


        {{-- Notification Center --}}

        @if ($canMonitor)

            <div class="dropdown">

                <button class="btn icon-button notification-button position-relative"
                        id="clinical-alert-menu"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="{{ $navText(
                            'Notifications',
                            'বিজ্ঞপ্তি'
                        ) }}">

                    <i class="bi bi-bell"
                       aria-hidden="true"></i>

                    @if ($attentionCount > 0)

                        <span class="position-absolute top-0 start-100
                                     translate-middle badge rounded-pill bg-danger"
                              style="font-size: 10px;">

                            {{ $attentionCount > 99
                                ? '99+'
                                : $attentionCount }}

                        </span>

                        <span class="visually-hidden">

                            {{ $attentionCount }}

                            {{ $navText(
                                'visits requiring attention',
                                'পর্যালোচনার প্রয়োজন এমন ভিজিট'
                            ) }}

                        </span>

                    @elseif ($existingAlertCount > 0)

                        <span class="notification-dot"
                              aria-hidden="true"></span>

                        <span class="visually-hidden">

                            {{ $existingAlertCount }}

                            {{ __('ui.open_alerts') }}

                        </span>

                    @endif

                </button>


                {{-- Notification dropdown --}}

                <div class="dropdown-menu dropdown-menu-end notification-menu"
                     aria-labelledby="clinical-alert-menu"
                     style="width: 320px; max-width: 90vw;">

                    <div class="px-3 py-3">

                        <div class="d-flex align-items-center
                                    justify-content-between gap-2">

                            <strong>

                                {{ $navText(
                                    'Notification Center',
                                    'বিজ্ঞপ্তি কেন্দ্র'
                                ) }}

                            </strong>

                            <span class="badge text-bg-secondary">

                                {{ $attentionCount }}

                                {{ $navText(
                                    'visits',
                                    'ভিজিট'
                                ) }}

                            </span>

                        </div>

                        <div class="small text-secondary mt-1">

                            {{ $navText(
                                'Study follow-up reminders',
                                'গবেষণার ফলো-আপ অনুস্মারক'
                            ) }}

                        </div>

                    </div>

                    <hr class="dropdown-divider">


                    {{-- Overdue visit notification --}}

                    <a class="dropdown-item py-3"
                       href="{{ route(
                           'dashboard.study-monitoring',
                           ['filter' => 'overdue']
                       ) }}#worklist">

                        <div class="d-flex align-items-center gap-3">

                            <span class="bg-danger-subtle text-danger
                                         rounded-3 p-2">

                                <i class="bi bi-exclamation-circle"
                                   aria-hidden="true"></i>

                            </span>

                            <div class="flex-grow-1">

                                <div class="fw-semibold">

                                    {{ $navText(
                                        'Overdue Visits',
                                        'বকেয়া ভিজিট'
                                    ) }}

                                </div>

                                <small class="text-secondary">

                                    {{ $navText(
                                        'Past scheduled dates',
                                        'নির্ধারিত তারিখ অতিক্রান্ত'
                                    ) }}

                                </small>

                            </div>

                            <span class="badge text-bg-danger">

                                {{ $overdueCount }}

                            </span>

                        </div>

                    </a>


                    {{-- Upcoming visit notification --}}

                    <a class="dropdown-item py-3"
                       href="{{ route(
                           'dashboard.study-monitoring',
                           ['filter' => 'upcoming']
                       ) }}#worklist">

                        <div class="d-flex align-items-center gap-3">

                            <span class="bg-primary-subtle text-primary
                                         rounded-3 p-2">

                                <i class="bi bi-calendar-event"
                                   aria-hidden="true"></i>

                            </span>

                            <div class="flex-grow-1">

                                <div class="fw-semibold">

                                    {{ $navText(
                                        'Upcoming Visits',
                                        'আসন্ন ভিজিট'
                                    ) }}

                                </div>

                                <small class="text-secondary">

                                    {{ $navText(
                                        'Today through next 30 days',
                                        'আজ থেকে আগামী ৩০ দিন'
                                    ) }}

                                </small>

                            </div>

                            <span class="badge text-bg-primary">

                                {{ $upcomingCount }}

                            </span>

                        </div>

                    </a>


                    {{-- Existing clinical alerts --}}

                    @if ($existingAlertCount !== null)

                        <a class="dropdown-item py-3"
                           href="{{ route('dashboard') }}">

                            <div class="d-flex align-items-center gap-3">

                                <span class="bg-warning-subtle text-warning
                                             rounded-3 p-2">

                                    <i class="bi bi-clipboard2-pulse"
                                       aria-hidden="true"></i>

                                </span>

                                <div class="flex-grow-1">

                                    <div class="fw-semibold">

                                        {{ __('ui.clinical_alerts') }}

                                    </div>

                                    <small class="text-secondary">

                                        {{ __('ui.open_alerts') }}

                                    </small>

                                </div>

                                <span class="badge text-bg-warning">

                                    {{ $existingAlertCount }}

                                </span>

                            </div>

                        </a>

                    @endif


                    {{-- Empty follow-up notification state --}}

                    @if ($attentionCount === 0)

                        <div class="px-3 py-3
                                    small text-success">

                            <i class="bi bi-check-circle me-1"
                               aria-hidden="true"></i>

                            {{ $navText(
                                'No overdue or upcoming visits within 30 days.',
                                'আগামী ৩০ দিনের মধ্যে কোনো বকেয়া বা আসন্ন ভিজিট নেই।'
                            ) }}

                        </div>

                    @endif

                    <hr class="dropdown-divider">


                    {{-- Open monitoring dashboard --}}

                    <div class="px-3 py-2">

                        <a class="btn btn-primary btn-sm w-100"
                           href="{{ route(
                               'dashboard.study-monitoring'
                           ) }}">

                            <i class="bi bi-calendar2-check me-1"
                               aria-hidden="true"></i>

                            {{ $navText(
                                'Open Study Monitoring',
                                'গবেষণা পর্যবেক্ষণ খুলুন'
                            ) }}

                        </a>

                        <a class="btn btn-outline-secondary
                                  btn-sm w-100 mt-2"
                           href="{{ route('dashboard') }}">

                            {{ __('ui.open_clinical_dashboard') }}

                        </a>

                    </div>

                </div>

            </div>

        @endif


        {{-- Staff account dropdown --}}

        <div class="dropdown">

            <button class="doctor-menu dropdown-toggle"
                    id="staff-account-menu"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="{{ __('ui.open_account_menu') }}">

                <span class="doctor-avatar"
                      aria-hidden="true">

                    {{ $initial }}

                </span>

                <span class="doctor-summary">

                    <strong>

                        {{ $viewer?->name ?? __('ui.staff') }}

                    </strong>

                    <small>

                        {{ $roleLabel }}

                    </small>

                </span>

            </button>

            <div class="dropdown-menu dropdown-menu-end"
                 aria-labelledby="staff-account-menu">

                <div class="px-3 py-2">

                    <strong class="d-block">

                        {{ $viewer?->name }}

                    </strong>

                    <small class="d-block text-secondary account-email">

                        {{ $viewer?->email }}

                    </small>

                    <small class="d-block text-secondary">

                        {{ $roleLabel }}

                    </small>

                </div>

                <hr class="dropdown-divider">

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button class="dropdown-item"
                            type="submit">

                        <i class="bi bi-box-arrow-right me-2"
                           aria-hidden="true"></i>

                        {{ __('ui.logout') }}

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>