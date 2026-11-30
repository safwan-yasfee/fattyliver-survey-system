
@php
    $patientActive = request()->routeIs('patients.*')
        && ! request()->routeIs('patients.create', 'patients.archived');

    $researchListActive = request()->routeIs(
        'dashboard.research.patients*'
    );

    $auditActive = request()->routeIs('study-ui.admin.audit');

    $viewer = auth()->user();
@endphp

<aside class="ehr-sidebar offcanvas-lg offcanvas-start"
       tabindex="-1"
       id="appSidebar"
       aria-labelledby="sidebarTitle">

    <div class="offcanvas-header">
        <h2 class="offcanvas-title h6 mb-0" id="sidebarTitle">
            Navigation
        </h2>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                data-bs-target="#appSidebar"
                aria-label="Close navigation"></button>
    </div>

    <div class="offcanvas-body">

        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-symbol">
                <i class="bi bi-heart-pulse" aria-hidden="true"></i>
            </span>

            <span>
                <strong>Fatty Liver</strong>
                <small>Research &amp; Management</small>
            </span>
        </a>

        <nav aria-label="Main navigation">

            {{-- Workspaces --}}
            @can('view-patient-records')

                <p class="sidebar-caption">Workspaces</p>

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   @if (request()->routeIs('dashboard'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-grid" aria-hidden="true"></i>
                    <span>Clinical Dashboard</span>

                </a>

                <a href="{{ route('dashboard.research') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.research') ? 'active' : '' }}"
                   @if (request()->routeIs('dashboard.research'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-bar-chart" aria-hidden="true"></i>
                    <span>Research Dashboard</span>

                </a>

                {{-- Patient Records --}}
                <p class="sidebar-caption">Patient Records</p>

                <a href="{{ route('patients.index') }}"
                   class="sidebar-link {{ $patientActive ? 'active' : '' }}"
                   @if ($patientActive)
                       aria-current="page"
                   @endif>

                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Patient List</span>

                </a>

                <a href="{{ route('patients.create') }}"
                   class="sidebar-link {{ request()->routeIs('patients.create') ? 'active' : '' }}"
                   @if (request()->routeIs('patients.create'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-person-plus" aria-hidden="true"></i>
                    <span>Add Patient</span>

                </a>

            @endcan

            {{-- Archived Patients --}}
            @can('archive-patients')

                <a href="{{ route('patients.archived') }}"
                   class="sidebar-link {{ request()->routeIs('patients.archived') ? 'active' : '' }}"
                   @if (request()->routeIs('patients.archived'))
                       aria-current="page"
                   @endif>

                    <i class="bi bi-archive" aria-hidden="true"></i>
                    <span>Archived Patients</span>

                </a>

            @endcan

            {{-- Research --}}
            @can('view-patient-records')

                <p class="sidebar-caption">Research</p>

                <a href="{{ route('dashboard.research.patients') }}"
                   class="sidebar-link {{ $researchListActive ? 'active' : '' }}"
                   @if ($researchListActive)
                       aria-current="page"
                   @endif>

                    <i class="bi bi-collection" aria-hidden="true"></i>
                    <span>Research Patient List</span>

                </a>

            @endcan

            {{-- Administration --}}
            @canany(['manage-users', 'view-audit-logs'])

                <p class="sidebar-caption">Administration</p>

                @can('manage-users')

                    <a href="{{ route('admin.users.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                       @if (request()->routeIs('admin.users.*'))
                           aria-current="page"
                       @endif>

                        <i class="bi bi-person-gear" aria-hidden="true"></i>
                        <span>User Management</span>

                    </a>

                    <a href="{{ route('admin.consent-versions.index') }}"
                       class="sidebar-link {{ request()->routeIs('admin.consent-versions.*') ? 'active' : '' }}"
                       @if (request()->routeIs('admin.consent-versions.*'))
                           aria-current="page"
                       @endif>

                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                        <span>Consent Versions</span>

                    </a>

                @endcan

                {{-- Audit Log --}}
                @can('view-audit-logs')

                    <a href="{{ route('study-ui.admin.audit') }}"
                       class="sidebar-link {{ $auditActive ? 'active' : '' }}"
                       @if ($auditActive)
                           aria-current="page"
                       @endif>

                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span>Audit Log</span>

                    </a>

                @endcan

            @endcanany

        </nav>

        {{-- Staff Information --}}
        <div class="sidebar-bottom">

            <i class="bi bi-shield-lock" aria-hidden="true"></i>

            <div>
                <strong>Staff Workspace</strong>
                <small>{{ $viewer?->role?->name ?? 'Clinical team' }}</small>
            </div>

        </div>

    </div>

</aside>
