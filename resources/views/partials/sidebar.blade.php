@php
    $patientActive = request()->routeIs('patients.*')
        && !request()->routeIs(
            'patients.create',
            'patients.archived'
        );

    $researchListActive = request()->routeIs(
        'dashboard.research.patients*'
    );

    $auditActive = request()->routeIs(
        'study-ui.admin.audit'
    );

    $monitoringActive = request()->routeIs(
        'dashboard.study-monitoring'
    );

    $viewer = auth()->user();

    $isBn = app()->getLocale() === 'bn';

    $roleName = strtolower(
        trim((string) $viewer?->role?->name)
    );

   $roleLabel = match ($roleName) {
    'admin' => __('ui.admin'),
    'doctor' => __('ui.doctor'),
    'assistant' => __('ui.assistant'),
    'surveyor' => $isBn
        ? 'জরিপকারী'
        : 'Surveyor',
    default => __('ui.clinical_team'),
};
@endphp

<aside class="ehr-sidebar offcanvas-lg offcanvas-start"
       tabindex="-1"
       id="appSidebar"
       aria-labelledby="sidebarTitle">

    {{-- Mobile navigation header --}}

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

        <a href="{{ route('dashboard') }}"
           class="sidebar-brand">

            <span class="brand-symbol">

                <i class="bi bi-heart-pulse"
                   aria-hidden="true"></i>

            </span>

            <span>

                <strong>
                    {{ __('ui.brand_name') }}
                </strong>

                <small>
                    {{ __('ui.brand_subtitle') }}
                </small>

            </span>

        </a>

        <nav aria-label="{{ __('ui.main_navigation') }}">

            {{-- Workspaces --}}
            @canall([
    'view-survey-dashboard',
    'view-assigned-patients'
])

    <a href="{{ route('surveyor.dashboard') }}"
       class="sidebar-link">

        <i class="bi bi-clipboard-data"
           aria-hidden="true"></i>

        <span>
            Survey Workspace
        </span>

    </a>

@endcanall

            @can('view-patient-records')

                <p class="sidebar-caption">
                    {{ __('ui.workspaces') }}
                </p>

                {{-- Clinical Dashboard --}}

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"

                   @if(request()->routeIs('dashboard'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-grid"
                       aria-hidden="true"></i>

                    <span>
                        {{ __('ui.clinical_dashboard') }}
                    </span>

                </a>

                {{-- Research Data Completeness --}}

<a href="{{ route('dashboard.research.completeness') }}"

   class="sidebar-link {{ request()->routeIs('dashboard.research.completeness')
       ? 'active'
       : '' }}"

   @if (request()->routeIs('dashboard.research.completeness'))
       aria-current="page"
   @endif>

    <i class="bi bi-clipboard-data"
       aria-hidden="true"></i>

    <span>

        {{ app()->getLocale() === 'bn'
            ? 'গবেষণার তথ্যের পূর্ণতা'
            : 'Research Completeness' }}

    </span>

</a>

{{-- Research Analytics --}}

<a href="{{ route('dashboard.research.analytics') }}"

   class="sidebar-link {{ request()->routeIs('dashboard.research.analytics')
       ? 'active'
       : '' }}"

   @if (request()->routeIs('dashboard.research.analytics'))
       aria-current="page"
   @endif>

    <i class="bi bi-bar-chart-line"
       aria-hidden="true"></i>

    <span>

        {{ app()->getLocale() === 'bn'
            ? 'গবেষণা বিশ্লেষণ'
            : 'Research Analytics' }}

    </span>

</a>
{{-- Historical Data Import --}}

@if(
    auth()->user()?->can('manage-patient-records') &&
    auth()->user()?->can('import-historical-data')
)
    <a href="{{ route('dashboard.research.import') }}"

       class="sidebar-link {{ request()->routeIs('dashboard.research.import*')
           ? 'active'
           : '' }}"

       @if (request()->routeIs('dashboard.research.import*'))
           aria-current="page"
       @endif>

        <i class="bi bi-cloud-arrow-up"
           aria-hidden="true"></i>

        <span>

            {{ app()->getLocale() === 'bn'
                ? 'পুরোনো তথ্য আমদানি'
                : 'Historical Data Import' }}

        </span>

    </a>

@endif





                {{-- Research Dashboard --}}

                <a href="{{ route('dashboard.research') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research') ? 'active' : '' }}"

                   @if(request()->routeIs('dashboard.research'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-bar-chart"
                       aria-hidden="true"></i>

                    <span>
                        {{ __('ui.research_dashboard') }}
                    </span>

                </a>

                {{-- Smart Follow-up and Study Monitoring --}}

                <a href="{{ route('dashboard.study-monitoring') }}"
                   class="sidebar-link {{ $monitoringActive ? 'active' : '' }}"

                   @if($monitoringActive)
                       aria-current="page"
                   @endif>

                    <i class="bi bi-calendar2-check"
                       aria-hidden="true"></i>

                    <span>
                        {{ $isBn
                            ? 'গবেষণা পর্যবেক্ষণ'
                            : 'Study Monitoring' }}
                    </span>

                </a>
                {{-- Notification History --}}

<a href="{{ route('dashboard.reminder-history') }}"
   class="sidebar-link {{ request()->routeIs('dashboard.reminder-history') ? 'active' : '' }}"

   @if (request()->routeIs('dashboard.reminder-history'))
       aria-current="page"
   @endif>

    <i class="bi bi-bell"
       aria-hidden="true"></i>

    <span>

        {{ app()->getLocale() === 'bn'
            ? 'বিজ্ঞপ্তির ইতিহাস'
            : 'Notification History' }}

    </span>

</a>

                {{-- Patient Records --}}

                <p class="sidebar-caption">
                    {{ __('ui.patient_records') }}
                </p>

                {{-- Patient List --}}

                <a href="{{ route('patients.index') }}"
                   class="sidebar-link {{ $patientActive ? 'active' : '' }}"

                   @if($patientActive)
                       aria-current="page"
                   @endif>

                    <i class="bi bi-people"
                       aria-hidden="true"></i>

                    <span>
                        {{ __('ui.patient_list') }}
                    </span>

                </a>

            @endcan

{{-- Dynamic Patient Registration --}}

@can('create-patients')

    @if($viewer?->hasRole('Surveyor'))

        @canall([
            'view-survey-dashboard',
            'view-assigned-patients'
        ])

            <a href="{{ route('surveyor.register') }}"
               class="sidebar-link">

                <i class="bi bi-person-plus"
                   aria-hidden="true"></i>

                <span>
                    {{ __('ui.add_patient') }}
                </span>

            </a>

        @endcanall

    @else

        @can('view-patient-records')

            <a href="{{ route('patients.create') }}"
               class="sidebar-link {{ request()->routeIs('patients.create') ? 'active' : '' }}">

                <i class="bi bi-person-plus"
                   aria-hidden="true"></i>

                <span>
                    {{ __('ui.add_patient') }}
                </span>

            </a>

        @endcan

    @endif

@endcan

            {{-- Archived Patients --}}

            @can('archive-patients')

                <a href="{{ route('patients.archived') }}"
                   class="sidebar-link {{ request()->routeIs('patients.archived') ? 'active' : '' }}"

                   @if(request()->routeIs('patients.archived'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-archive"
                       aria-hidden="true"></i>

                    <span>
                        {{ __('ui.archived_patients') }}
                    </span>

                </a>

            @endcan

            {{-- Research Section --}}

            @can('view-patient-records')

                <p class="sidebar-caption">
                    {{ __('ui.research') }}
                </p>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="sidebar-link {{ $researchListActive ? 'active' : '' }}"

                   @if($researchListActive)
                       aria-current="page"
                   @endif>

                    <i class="bi bi-collection"
                       aria-hidden="true"></i>

                    <span>
                        {{ __('ui.research_patient_list') }}
                    </span>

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
    @if(
    $viewer?->hasRole('Admin') &&
    $viewer->can('manage-users') &&
    $viewer->can('view-patient-records') &&
    $viewer->can('manage-patient-records')
)

    <a href="{{ route('admin.surveyor.assignments') }}"
       class="sidebar-link {{ request()->routeIs(
           'admin.surveyor.*'
       ) ? 'active' : '' }}">

        <i class="bi bi-person-check"
           aria-hidden="true"></i>

        <span>

            {{ $isBn
                ? 'জরিপকারী নিয়োগ'
                : 'Surveyor Management' }}

        </span>

    </a>

@endif

    {{-- User Management --}}

    @can('manage-users')

        <a href="{{ route('admin.users.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.users.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-person-gear"
               aria-hidden="true"></i>

            <span>
                {{ __('ui.user_management') }}
            </span>

        </a>

    @endcan


    {{-- Roles & Permissions --}}

    @can('manage-permissions')

        <a href="{{ route('admin.roles-permissions.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.roles-permissions.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.roles-permissions.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-shield-lock"
               aria-hidden="true"></i>

            <span>
                {{ $isBn
                    ? 'ভূমিকা ও অনুমতি'
                    : 'Roles & Permissions' }}
            </span>

        </a>

    @endcan


    {{-- User Access Control --}}

    @can('manage-user-access')

        <a href="{{ route('admin.user-access.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.user-access.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.user-access.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-person-lock"
               aria-hidden="true"></i>

            <span>
                {{ $isBn
                    ? 'ব্যবহারকারীর প্রবেশাধিকার'
                    : 'User Access Control' }}
            </span>

        </a>

    @endcan


    {{-- Supervisor Assignment --}}

    @can('assign-supervisors')

        <a href="{{ route('admin.supervisor-assignments.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.supervisor-assignments.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.supervisor-assignments.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-diagram-3"
               aria-hidden="true"></i>

            <span>
                {{ $isBn
                    ? 'তত্ত্বাবধায়ক নিয়োগ'
                    : 'Supervisor Assignment' }}
            </span>

        </a>

    @endcan


    {{-- Consent Versions --}}

    @can('manage-users')

        <a href="{{ route('admin.consent-versions.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.consent-versions.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.consent-versions.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-file-earmark-text"
               aria-hidden="true"></i>

            <span>
                {{ __('ui.consent_versions') }}
            </span>

        </a>

    @endcan


    {{-- Permission Audit Logs --}}

    @can('view-permission-audit-logs')

        <a href="{{ route('admin.permission-audit-logs.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.permission-audit-logs.*') ? 'active' : '' }}"

           @if(request()->routeIs('admin.permission-audit-logs.*'))
               aria-current="page"
           @endif>

            <i class="bi bi-clipboard-check"
               aria-hidden="true"></i>

            <span>
                {{ $isBn
                    ? 'অনুমতি পরিবর্তনের ইতিহাস'
                    : 'Permission Audit Logs' }}
            </span>

        </a>

    @endcan


    {{-- Existing System Audit Logs --}}

    @can('view-audit-logs')

        <a href="{{ route('study-ui.admin.audit') }}"
           class="sidebar-link {{ $auditActive ? 'active' : '' }}"

           @if($auditActive)
               aria-current="page"
           @endif>

            <i class="bi bi-shield-check"
               aria-hidden="true"></i>

            <span>
                {{ __('ui.audit_logs') }}
            </span>

        </a>

    @endcan

@endcanany

        </nav>

        {{-- Staff Information --}}

        <div class="sidebar-bottom">

            <i class="bi bi-shield-lock"
               aria-hidden="true"></i>

            <div>

                <strong>
                    {{ __('ui.staff_workspace') }}
                </strong>

                <small>
                    {{ $roleLabel }}
                </small>

            </div>

        </div>

    </div>

</aside>