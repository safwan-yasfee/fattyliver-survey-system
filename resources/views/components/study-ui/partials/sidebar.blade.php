<aside class="offcanvas-lg offcanvas-start su-sidebar"
       tabindex="-1"
       id="suSidebar"
       aria-labelledby="suBrand">

    <div class="offcanvas-header">
        <h2 class="h6 text-white" id="suBrand">
            Fatty Liver Research
        </h2>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                data-bs-target="#suSidebar"
                aria-label="Close navigation"></button>
    </div>
<aside class="offcanvas-lg offcanvas-start su-sidebar"
       tabindex="-1"
       id="suSidebar"
       aria-labelledby="suBrand">

    <div class="offcanvas-header">
        <h2 id="suBrand" class="h6 text-white">
            Fatty Liver Research
        </h2>

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="offcanvas"
                data-bs-target="#suSidebar"
                aria-label="Close navigation"></button>
    </div>

    <div class="offcanvas-body d-block">
        <a href="{{ route('dashboard') }}" class="su-brand">
            <span class="su-brand-mark">
                <i class="bi bi-heart-pulse"></i>
            </span>

            <span>
                Fatty Liver
                <small>Research &amp; Management</small>
            </span>
        </a>

        <p class="su-nav-label">WORKSPACE</p>

        <a href="{{ route('dashboard') }}" class="su-nav-link">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="{{ route('patients.index') }}" class="su-nav-link">
            <i class="bi bi-people"></i>
            Patient list
        </a>

        @isset($patient)
            <p class="su-nav-label">
                PATIENT · {{ $patient->study_code }}
            </p>

            @foreach ([
                'visits' => ['calendar3', 'Visit timeline'],
                'scores' => ['speedometer2', 'Liver scores'],
                'consent' => ['file-earmark-check', 'Informed consent'],
            ] as $key => $item)
                <a
                    href="{{ route('study-ui.' . $key, $patient) }}"
                    class="su-nav-link {{ request()->routeIs('study-ui.' . $key) ? 'active' : '' }}">
                    <i class="bi bi-{{ $item[0] }}"></i>
                    {{ $item[1] }}
                </a>
            @endforeach

            @if ($canExport)
                <a href="{{ route('study-ui.report', $patient) }}"
                   class="su-nav-link">
                    <i class="bi bi-printer"></i>
                    Patient report
                </a>
            @endif
        @endisset

        @if ($role === 'admin')
            <p class="su-nav-label">ADMINISTRATION</p>

            <a href="{{ route('study-ui.admin.users') }}"
               class="su-nav-link">
                <i class="bi bi-person-gear"></i>
                User management
            </a>

            <a href="{{ route('study-ui.admin.audit') }}"
               class="su-nav-link">
                <i class="bi bi-clock-history"></i>
                Audit log
            </a>

            <a href="{{ route('study-ui.admin.consent-text') }}"
               class="su-nav-link">
                <i class="bi bi-translate"></i>
                Consent text
            </a>
        @endif

        <div class="su-sidebar-note">
            <i class="bi bi-shield-lock"></i>
            <span>Confidential clinical workspace</span>
        </div>
    </div>
</aside>
    <div class="offcanvas-body d-block">
        <a class="su-brand" href="{{ route('dashboard') }}">
            <span class="su-brand-mark">
                <i class="bi bi-heart-pulse"></i>
            </span>

            <span>
                Fatty Liver
                <small>Research &amp; Management</small>
            </span>
        </a>

        <p class="su-nav-label">WORKSPACE</p>

        <a class="su-nav-link" href="{{ route('dashboard') }}">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a class="su-nav-link" href="{{ route('patients.index') }}">
            <i class="bi bi-people"></i>
            Patient list
        </a>

        @isset($patient)
            <p class="su-nav-label">
                PATIENT · {{ $patient->study_code }}
            </p>

            @foreach ([
                'visits' => ['calendar3', 'Visit timeline'],
                'scores' => ['speedometer2', 'Liver scores'],
                'consent' => ['file-earmark-check', 'Informed consent'],
            ] as $key => $nav)
                <a class="su-nav-link {{ request()->routeIs('study-ui.' . $key) ? 'active' : '' }}"
                   href="{{ route('study-ui.' . $key, $patient) }}">
                    <i class="bi bi-{{ $nav[0] }}"></i>
                    {{ $nav[1] }}
                </a>
            @endforeach

            @if ($canExport)
                <a class="su-nav-link"
                   href="{{ route('study-ui.report', $patient) }}">
                    <i class="bi bi-printer"></i>
                    Patient report
                </a>
            @endif
        @endisset

        @if ($role === 'admin')
            <p class="su-nav-label">ADMINISTRATION</p>

            <a class="su-nav-link"
               href="{{ route('study-ui.admin.users') }}">
                <i class="bi bi-person-gear"></i>
                User management
            </a>

            <a class="su-nav-link"
               href="{{ route('study-ui.admin.audit') }}">
                <i class="bi bi-clock-history"></i>
                Audit log
            </a>

            <a class="su-nav-link"
               href="{{ route('study-ui.admin.consent-text') }}">
                <i class="bi bi-translate"></i>
                Consent text
            </a>
        @endif

        <div class="su-sidebar-note">
            <i class="bi bi-shield-lock"></i>
            <span>Confidential clinical workspace</span>
        </div>
    </div>
</aside>