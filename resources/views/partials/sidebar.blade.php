
@php
    $viewer = auth()->user();
    $isBn = app()->getLocale() === 'bn';

    $roleName = strtolower(
        trim((string) $viewer?->role?->name)
    );

    $roleLabel = match ($roleName) {
        'admin' => __('ui.admin'),
        'doctor' => __('ui.doctor'),
        'assistant' => __('ui.assistant'),
        'surveyor' => $isBn ? 'জরিপকারী' : 'Surveyor',
        default => __('ui.clinical_team'),
    };

    $canViewPatients = $viewer?->can(
        'view-patient-records'
    ) ?? false;

    $canSurvey = ($viewer?->can(
        'view-survey-dashboard'
    ) ?? false) && ($viewer?->can(
        'view-assigned-patients'
    ) ?? false);

    $isSurveyor = $viewer?->hasRole('Surveyor') ?? false;

    $brandUrl = $canViewPatients
        ? route('dashboard')
        : ($canSurvey && $isSurveyor
            ? route('surveyor.dashboard')
            : url()->current());

    $canRegister = ($viewer?->can('create-patients') ?? false)
        && ($isSurveyor ? $canSurvey : $canViewPatients);

    $canManageSurveyors = ($viewer?->hasRole('Admin') ?? false)
        && $viewer->can('manage-users')
        && $viewer->can('view-patient-records')
        && $viewer->can('manage-patient-records');

    $groups = [
        [
            'label' => __('ui.user_management'),
            'icon' => 'bi-person-gear',
            'items' => [
                [
                    'label' => $isBn ? 'ব্যবহারকারী অ্যাকাউন্ট' : 'User Accounts',
                    'route' => 'admin.users.index',
                    'pattern' => 'admin.users.*',
                    'icon' => 'bi-people',
                    'permission' => 'manage-users',
                ],
                [
                    'label' => $isBn ? 'তত্ত্বাবধায়ক নিয়োগ' : 'Supervisor Assignment',
                    'route' => 'admin.supervisor-assignments.index',
                    'pattern' => 'admin.supervisor-assignments.*',
                    'icon' => 'bi-diagram-3',
                    'permission' => 'assign-supervisors',
                ],
            ],
        ],
        [
            'label' => $isBn ? 'অনুমতি ব্যবস্থাপনা' : 'Permission Management',
            'icon' => 'bi-shield-lock',
            'items' => [
                [
                    'label' => $isBn ? 'ভূমিকা ও অনুমতি' : 'Roles & Permissions',
                    'route' => 'admin.roles-permissions.index',
                    'pattern' => 'admin.roles-permissions.*',
                    'icon' => 'bi-shield-check',
                    'permission' => 'manage-permissions',
                ],
                [
                    'label' => $isBn ? 'ব্যক্তিগত প্রবেশাধিকার' : 'Individual User Access',
                    'route' => 'admin.user-access.index',
                    'pattern' => 'admin.user-access.*',
                    'icon' => 'bi-person-lock',
                    'permission' => 'manage-user-access',
                ],
            ],
        ],
        [
            'label' => __('ui.audit_logs'),
            'icon' => 'bi-clipboard-check',
            'items' => [
                [
                    'label' => $isBn ? 'সিস্টেম কার্যক্রম' : 'System Activity',
                    'route' => 'study-ui.admin.audit',
                    'pattern' => 'study-ui.admin.audit',
                    'icon' => 'bi-shield-check',
                    'permission' => 'view-audit-logs',
                ],
                [
                    'label' => $isBn ? 'অনুমতির ইতিহাস' : 'Permission History',
                    'route' => 'admin.permission-audit-logs.index',
                    'pattern' => 'admin.permission-audit-logs.*',
                    'icon' => 'bi-clock-history',
                    'permission' => 'view-permission-audit-logs',
                ],
            ],
        ],
    ];
@endphp

<style>
    .ehr-sidebar .sidebar-group {
        margin-bottom: 5px;
    }

    .ehr-sidebar .sidebar-group summary {
        cursor: pointer;
        list-style: none;
        user-select: none;
    }

    .ehr-sidebar .sidebar-group summary::-webkit-details-marker {
        display: none;
    }

    .ehr-sidebar .sidebar-group .group-chevron {
        margin-left: auto;
        font-size: 12px;
        transition: transform .2s ease;
    }

    .ehr-sidebar .sidebar-group[open] .group-chevron {
        transform: rotate(180deg);
    }

    .ehr-sidebar .sidebar-submenu {
        margin: 4px 8px 8px 22px;
        padding-left: 8px;
        border-left: 1px solid rgba(255, 255, 255, .15);
    }

    .ehr-sidebar .sidebar-submenu .sidebar-link {
        font-size: .88rem;
        padding: 10px 12px;
        margin-bottom: 3px;
    }

    .ehr-sidebar .sidebar-submenu .sidebar-link i {
        font-size: .95rem;
    }
</style>

<aside class="ehr-sidebar offcanvas-lg offcanvas-start"
       tabindex="-1"
       id="appSidebar"
       aria-labelledby="sidebarTitle">

    <div class="offcanvas-header">

        <h2 class="offcanvas-title h6 mb-0"
            id="sidebarTitle">
            {{ __('ui.navigation') }}
        </h2>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                data-bs-target="#appSidebar"
                aria-label="{{ __('ui.close_navigation') }}">
        </button>

    </div>

    <div class="offcanvas-body">

        {{-- Brand --}}

        <a href="{{ $brandUrl }}"
           class="sidebar-brand">

            <span class="brand-symbol">
                <i class="bi bi-heart-pulse"
                   aria-hidden="true"></i>
            </span>

            <span>
                <strong>{{ __('ui.brand_name') }}</strong>
                <small>{{ __('ui.brand_subtitle') }}</small>
            </span>

        </a>

        <nav aria-label="{{ __('ui.main_navigation') }}">

            {{-- Workspaces --}}

            @if($canViewPatients || ($canSurvey && $isSurveyor))

                <p class="sidebar-caption">
                    {{ __('ui.workspaces') }}
                </p>

            @endif

            @if($canSurvey && $isSurveyor)

                <a href="{{ route('surveyor.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('surveyor.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-data"
                       aria-hidden="true"></i>

                    <span>
                        {{ $isBn ? 'জরিপ কর্মক্ষেত্র' : 'Survey Workspace' }}
                    </span>

                </a>

            @endif

            @can('view-patient-records')

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-grid"></i>
                    <span>{{ __('ui.clinical_dashboard') }}</span>

                </a>

                <a href="{{ route('dashboard.research.completeness') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research.completeness') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-data"></i>
                    <span>
                        {{ $isBn ? 'গবেষণার তথ্যের পূর্ণতা' : 'Research Completeness' }}
                    </span>

                </a>

                <a href="{{ route('dashboard.research.analytics') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research.analytics') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart-line"></i>
                    <span>
                        {{ $isBn ? 'গবেষণা বিশ্লেষণ' : 'Research Analytics' }}
                    </span>

                </a>

                @can('manage-patient-records')
                    @can('import-historical-data')

                        <a href="{{ route('dashboard.research.import') }}"
                           class="sidebar-link {{ request()->routeIs('dashboard.research.import*') ? 'active' : '' }}">

                            <i class="bi bi-cloud-arrow-up"></i>
                            <span>
                                {{ $isBn ? 'পুরোনো তথ্য আমদানি' : 'Historical Data Import' }}
                            </span>

                        </a>

                    @endcan
                @endcan

                <a href="{{ route('dashboard.research') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart"></i>
                    <span>{{ __('ui.research_dashboard') }}</span>

                </a>

                <a href="{{ route('dashboard.study-monitoring') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.study-monitoring') ? 'active' : '' }}">

                    <i class="bi bi-calendar2-check"></i>
                    <span>
                        {{ $isBn ? 'গবেষণা পর্যবেক্ষণ' : 'Study Monitoring' }}
                    </span>

                </a>

                <a href="{{ route('dashboard.reminder-history') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.reminder-history') ? 'active' : '' }}">

                    <i class="bi bi-bell"></i>
                    <span>
                        {{ $isBn ? 'বিজ্ঞপ্তির ইতিহাস' : 'Notification History' }}
                    </span>

                </a>

            @endcan

            {{-- Patient Records --}}

            @if($canViewPatients || $canRegister || $viewer?->can('archive-patients'))

                <p class="sidebar-caption">
                    {{ __('ui.patient_records') }}
                </p>

            @endif

            @can('view-patient-records')

                <a href="{{ route('patients.index') }}"
                   class="sidebar-link {{
                       request()->routeIs('patients.*')
                       && !request()->routeIs('patients.create', 'patients.archived')
                       ? 'active' : ''
                   }}">

                    <i class="bi bi-people"></i>
                    <span>{{ __('ui.patient_list') }}</span>

                </a>

            @endcan

            @if($canRegister)

                <a href="{{ $isSurveyor
                        ? route('surveyor.register')
                        : route('patients.create') }}"
                   class="sidebar-link {{
                       request()->routeIs('patients.create', 'surveyor.register')
                       ? 'active' : ''
                   }}">

                    <i class="bi bi-person-plus"></i>
                    <span>{{ __('ui.add_patient') }}</span>

                </a>

            @endif

            @can('archive-patients')

                <a href="{{ route('patients.archived') }}"
                   class="sidebar-link {{ request()->routeIs('patients.archived') ? 'active' : '' }}">

                    <i class="bi bi-archive"></i>
                    <span>{{ __('ui.archived_patients') }}</span>

                </a>

            @endcan

            {{-- Research Section --}}

            @can('view-patient-records')

                <p class="sidebar-caption">
                    {{ __('ui.research') }}
                </p>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research.patients*') ? 'active' : '' }}">

                    <i class="bi bi-collection"></i>
                    <span>{{ __('ui.research_patient_list') }}</span>

                </a>

            @endcan

            {{-- Administration --}}

            @canany([
                'manage-users',
                'manage-permissions',
                'manage-user-access',
                'assign-supervisors',
                'view-permission-audit-logs',
                'view-audit-logs'
            ])

                <p class="sidebar-caption">
                    {{ __('ui.administration') }}
                </p>

                {{-- Surveyor Management --}}

                @if($canManageSurveyors)

                    <a href="{{ route('admin.surveyor.assignments') }}"
                       class="sidebar-link {{ request()->routeIs('admin.surveyor.*') ? 'active' : '' }}">

                        <i class="bi bi-person-check"></i>
                        <span>
                            {{ $isBn ? 'জরিপকারী ব্যবস্থাপনা' : 'Surveyor Management' }}
                        </span>

                    </a>

                @endif

                {{-- Grouped Administration Menus --}}

                @foreach($groups as $group)

                    @php
                        $visibleItems = collect($group['items'])
                            ->filter(
                                fn ($item) => $viewer?->can(
                                    $item['permission']
                                )
                            );

                        $groupActive = $visibleItems->contains(
                            fn ($item) => request()->routeIs(
                                $item['pattern']
                            )
                        );
                    @endphp

                    @if($visibleItems->isNotEmpty())

                        <details class="sidebar-group"
                                 @if($groupActive) open @endif>

                            <summary class="sidebar-link {{ $groupActive ? 'active' : '' }}">

                                <i class="bi {{ $group['icon'] }}"
                                   aria-hidden="true"></i>

                                <span>{{ $group['label'] }}</span>

                                <i class="bi bi-chevron-down group-chevron"
                                   aria-hidden="true"></i>

                            </summary>

                            <div class="sidebar-submenu">

                                @foreach($visibleItems as $item)

                                    <a href="{{ route($item['route']) }}"
                                       class="sidebar-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}"
                                       @if(request()->routeIs($item['pattern']))
                                           aria-current="page"
                                       @endif>

                                        <i class="bi {{ $item['icon'] }}"
                                           aria-hidden="true"></i>

                                        <span>{{ $item['label'] }}</span>

                                    </a>

                                @endforeach

                            </div>

                        </details>

                    @endif

                @endforeach

                {{-- Consent Versions --}}

                @can('manage-users')

                    <a href="{{ route('admin.consent-versions.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.consent-versions.*') ? 'active' : '' }}">

                        <i class="bi bi-file-earmark-text"></i>
                        <span>{{ __('ui.consent_versions') }}</span>

                    </a>

                @endcan

            @endcanany

        </nav>

        {{-- Staff Information --}}

        <div class="sidebar-bottom">

            <i class="bi bi-shield-lock"
               aria-hidden="true"></i>

            <div>
                <strong>{{ __('ui.staff_workspace') }}</strong>
                <small>{{ $roleLabel }}</small>
            </div>

        </div>

    </div>

</aside>
