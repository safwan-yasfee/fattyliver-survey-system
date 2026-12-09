@extends('layouts.app')

@section('title', 'Survey Management')

@push('styles')
<style>
    .survey-workspace { --survey-teal:#14656a; --survey-muted:#64748b; min-width:0; }
    .survey-workspace .module-card { background:#fff; }
    .survey-workspace .metric { font-size:34px; font-weight:700; color:#104c50; }
    .survey-workspace textarea { min-height:110px; }
    .survey-workspace .survey-text { white-space:pre-wrap; overflow-wrap:anywhere; }
    .survey-workspace .survey-hero { position:relative; overflow:hidden; background:linear-gradient(120deg,#123849,#177b79); color:white; padding:32px; border-radius:22px; margin-bottom:24px; box-shadow:0 14px 32px #164c5620; }
    .survey-workspace .survey-hero:after { content:''; position:absolute; right:-45px; top:-90px; width:280px; height:280px; border:36px solid #ffffff12; border-radius:50%; pointer-events:none; }
    .survey-workspace .survey-hero h1 { font-weight:750; font-size:clamp(1.5rem,3vw,2.2rem); }
    .survey-workspace .survey-hero p { color:#d3f0ef; margin:0; }
    .survey-workspace .survey-tabs { display:flex; flex-wrap:wrap; gap:8px; padding:6px; background:white; border:1px solid #e2e8f0; border-radius:14px; width:fit-content; }
    .survey-workspace .survey-tabs a { padding:10px 16px; border-radius:9px; color:#506579; text-decoration:none; font-weight:600; }
    .survey-workspace .survey-tabs a.active { background:#e0f2ef; color:#125d60; }
    .survey-workspace .survey-tabs i { margin-right:6px; }
    .survey-workspace .module-card { border-radius:18px; border:1px solid #e2e8f0; box-shadow:0 8px 26px #1e293b08; padding:24px; }
    .survey-workspace .stat-card { background:white; border:1px solid #e2e8f0; border-radius:16px; padding:20px; height:100%; transition:transform .18s,box-shadow .18s; }
    .survey-workspace .stat-card:hover { transform:translateY(-3px); box-shadow:0 12px 24px #1e293b12; }
    .survey-workspace .stat-icon { display:inline-grid; place-items:center; width:44px; height:44px; border-radius:12px; background:#e1f2ef; color:var(--survey-teal); font-size:1.25rem; }
    .survey-workspace .stat-number { font-size:2rem; font-weight:750; line-height:1.3; margin-top:12px; }
    .survey-workspace .stat-label { color:var(--survey-muted); font-size:.86rem; }
    .survey-workspace .table { --bs-table-hover-bg:#f0f8f7; }
    .survey-workspace .table th { background:#eff5f8; font-size:.78rem; text-transform:uppercase; letter-spacing:.035em; padding:14px 12px; }
    .survey-workspace .table td { padding:15px 12px; }
    .survey-workspace .study-code { display:inline-block; max-width:190px; overflow-wrap:anywhere; font-family:monospace; font-size:.82rem; color:#426171; }
    .survey-workspace .btn { border-radius:9px; font-weight:600; }
    .survey-workspace .btn-primary { background:#14656a; border-color:#14656a; }
    .survey-workspace .btn-primary:hover { background:#104c50; border-color:#104c50; }
    .survey-workspace .form-control,.survey-workspace .form-select { border-radius:10px; border-color:#d5e0e9; }
    .survey-workspace .form-control:focus,.survey-workspace .form-select:focus { border-color:#3f9b98; box-shadow:0 0 0 .2rem #14656a20; }
    .survey-workspace .alert { border-radius:12px; }
    .survey-workspace .badge { border-radius:30px; padding:.5em .8em; }
    .survey-workspace .survey-text { background:#f5f8fa; padding:12px; border-radius:10px; }
    .survey-workspace .pagination { flex-wrap:wrap; }
    @media(max-width:991.98px) { .survey-workspace .survey-hero { padding:22px; } .survey-workspace .module-card { padding:16px; } }
    @media(prefers-reduced-motion:reduce) { .survey-workspace *, .survey-workspace *::before, .survey-workspace *::after { transition:none!important; } }
</style>
@endpush

@section('content')
<div class="survey-workspace">
        @php
            $pageTitle = match ($mode) {
                'admin' => 'Patient Assignments', 'review' => 'Submitted Surveys',
                'surveyor' => 'Surveyor Dashboard', 'registration' => 'Register New Patient',
                'form' => 'Collect Survey Information', default => 'Survey Workspace',
            };
        @endphp
        <section class="survey-hero">
            <div class="small text-uppercase mb-2" style="letter-spacing:.12em"><i class="bi bi-clipboard2-pulse me-2"></i> Survey Management Workspace</div>
            <h1>{{ $pageTitle }}</h1>
            <p>Clinical research · Patient coordination · Secure survey management</p>
        </section>
        

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        @if(in_array($mode, ['admin', 'review'], true))
            <nav class="survey-tabs mb-4" aria-label="Survey management">
                <a href="{{ route('admin.surveyor.assignments') }}" class="{{ $mode === 'admin' ? 'active' : '' }}"><i class="bi bi-person-check"></i> Patient Assignments</a>
                <a href="{{ route('admin.surveyor.submissions') }}" class="{{ $mode === 'review' ? 'active' : '' }}"><i class="bi bi-clipboard-data"></i> Survey Submissions</a>
            </nav>
        @endif

        {{-- Admin assignment page --}}

        @if($mode === 'admin')
            @php
                $pageAssigned = $patients->filter(fn ($p) => $assignments->has($p->patient_id))->count();
                $pageCount = $patients->count();
                $progress = $pageCount ? round($pageAssigned * 100 / $pageCount) : 0;
            @endphp
            <div class="row g-3 mb-4">
                @foreach([
                    ['Total patients', $patients->total(), 'bi-people'],
                    ['Assigned on this page', $pageAssigned, 'bi-person-check'],
                    ['Unassigned on this page', $pageCount - $pageAssigned, 'bi-person-dash'],
                    ['Active surveyors', $surveyors->count(), 'bi-clipboard-data'],
                ] as [$label,$value,$icon])
                    <div class="col-6 col-xl-3"><div class="stat-card">
                        <span class="stat-icon"><i class="bi {{ $icon }}"></i></span>
                        <div class="stat-number">{{ $value }}</div><div class="stat-label">{{ $label }}</div>
                    </div></div>
                @endforeach
            </div>
            <div class="module-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2"><strong>Assignment progress (current page)</strong><strong>{{ $progress }}%</strong></div>
                <div class="progress" role="progressbar" aria-label="Assignment progress" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width:{{ $progress }}%;background:#14656a"></div></div>
            </div>


            <div class="module-card">

                <h3>Surveyor Patient Assignments</h3>

                <p class="text-secondary">

                    Assign or reassign patients to active Surveyors.

                </p>

                @if($surveyors->isEmpty())

                    <div class="alert alert-warning">

                        No active Surveyor accounts are available.
                        Approve a Surveyor account and complete
                        its password setup first.
                        @can('manage-users')
                            <a class="alert-link ms-2" href="{{ route('admin.users.index') }}">Manage user accounts <i class="bi bi-arrow-right"></i></a>
                        @endcan

                    </div>

                @endif

                <div class="row g-2 mb-3">
                    <div class="col-md-8"><label class="visually-hidden" for="assignmentSearch">Search current page</label><div class="input-group"><span class="input-group-text bg-white"><i class="bi bi-search"></i></span><input class="form-control" id="assignmentSearch" type="search" placeholder="Search current page by patient ID, name or study code"></div></div>
                    <div class="col-md-4"><label class="visually-hidden" for="assignmentFilter">Assignment status</label><select id="assignmentFilter" class="form-select"><option value="all">All statuses</option><option value="assigned">Assigned</option><option value="unassigned">Unassigned</option></select></div>
                </div>
                <div class="table-responsive">

                    <table class="table table-hover align-middle" id="assignmentTable">

                        <thead>

                            <tr>

                                <th>Patient ID</th>

                                <th>Study Code</th>

                                <th>Patient Name</th>

                                <th>Current Surveyor</th>

                                <th>Assign Surveyor</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($patients as $patient)

                                                @php
                                                    $assignment =
                                                        $assignments->get(
                                                            $patient->patient_id
                                                        );
                                                @endphp

                                                <tr data-assignment="{{ $assignment ? 'assigned' : 'unassigned' }}">

                                                    <td>
                                                        {{ $patient->formatted_patient_id }}
                                                    </td>

                                                    <td>
                                                        <span class="study-code">{{ $patient->study_code }}</span>
                                                    </td>

                                                    <td>
                                                        {{ $patient->full_name }}
                                                    </td>

                                                    <td>

                                                        @if($assignment)

                                                            <span class="badge bg-success">

                                                                {{ $assignment->surveyor_name }}

                                                            </span>

                                                        @else

                                                            <span class="badge bg-secondary">

                                                                Unassigned

                                                            </span>

                                                        @endif

                                                    </td>

                                                    <td>

                                                        <form method="POST" action="{{ route(
                                    'admin.surveyor.assign',
                                    $patient->patient_id
                                ) }}" class="d-flex gap-2">

                                                            @csrf

                                                            <select name="surveyor_id" class="form-select form-select-sm" required @disabled($surveyors->isEmpty())>

                                                                <option value="">
                                                                    Select Surveyor
                                                                </option>

                                                                @foreach($surveyors as $surveyor)

                                                                    <option value="{{ $surveyor->id }}" @selected(
                                                                        $assignment &&
                                                                        $assignment->surveyor_id == $surveyor->id
                                                                    )>

                                                                        {{ $surveyor->name }}

                                                                    </option>

                                                                @endforeach

                                                            </select>

                                                            <button class="btn btn-primary btn-sm" @disabled($surveyors->isEmpty())>

                                                                Save

                                                            </button>

                                                        </form>

                                                        @if($assignment)

                                                                                <form method="POST" action="{{ route(
                                                                'admin.surveyor.revoke',
                                                                $patient->patient_id
                                                            ) }}" class="mt-2" data-revoke-assignment>

                                                                                    @csrf
                                                                                    @method('DELETE')

                                                                                    <button class="btn btn-outline-danger btn-sm">

                                                                                        Remove Assignment

                                                                                    </button>

                                                                                </form>

                                                        @endif

                                                    </td>

                                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center text-secondary">

                                        No patients available.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <p id="assignmentEmpty" class="text-secondary text-center d-none" role="status">No matching patients on this page.</p>
                {{ $patients->links() }}

            </div>

            {{-- Surveyor dashboard --}}

        @elseif($mode === 'surveyor')

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3 mb-4">

                <div>

                    <h3 class="mb-1">Surveyor Dashboard</h3>

                    <p class="text-secondary mb-0">
                        Manage assigned patients and collect survey information.
                    </p>

                </div>

                @can('create-patients')

                    <a href="{{ route('surveyor.register') }}" class="btn btn-primary">

                        + Register Patient

                    </a>

                @endcan

            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <div class="module-card">

                        <div class="text-secondary">
                            Assigned Patients
                        </div>

                        <div class="metric">
                            {{ $patients->total() }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="module-card">

                        <div class="text-secondary">
                            Total Surveys Submitted
                        </div>

                        <div class="metric">
                            {{ $submissions }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="module-card">

                <h5 class="mb-3">My Assigned Patients</h5>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>Patient ID</th>

                                <th>Study Code</th>

                                <th>Assigned Date</th>

                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($patients as $patient)

                                <tr>

                                    <td>
                                        {{ $patient->formatted_patient_id }}
                                    </td>

                                    <td>
                                        <span class="study-code">{{ $patient->study_code }}</span>
                                    </td>

                                    <td>
                                        {{ $patient->assigned_at }}
                                    </td>

                                    <td>

                                        @can('collect-survey-data')

                                                                <a href="{{ route(
                                                'surveyor.show',
                                                $patient->patient_id
                                            ) }}" class="btn btn-primary btn-sm">

                                                                    Collect Survey

                                                                </a>

                                        @endcan

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="text-center text-secondary">

                                        No patients assigned yet.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{ $patients->links() }}

            </div>
            {{-- Delegated patient registration --}}

        @elseif($mode === 'registration')

            <a href="{{ route('surveyor.dashboard') }}" class="btn btn-outline-secondary mb-4">

                Back to Dashboard

            </a>

            <div class="module-card">

                <h3 class="mb-2">Register New Patient</h3>

                <p class="text-secondary mb-4">
                    Enter patient information for registration.
                    The study code will be generated automatically.
                </p>

                <div class="alert alert-info">

                    Patient registration does not automatically
                    assign the patient to your account.

                    An administrator must complete the assignment.

                </div>

                <form method="POST" action="{{ route('surveyor.register.store') }}">

                    @csrf

                    <div class="row g-3">

                        {{-- Full Name --}}

                        <div class="col-md-6">

                            <label for="full_name" class="form-label">

                                Full Name *

                            </label>

                            <input type="text" id="full_name" name="full_name" class="form-control" maxlength="255"
                                value="{{ old('full_name') }}" required>

                        </div>

                        {{-- Date of Birth --}}

                        <div class="col-md-6">

                            <label for="date_of_birth" class="form-label">

                                Date of Birth

                            </label>

                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                                max="{{ now()->toDateString() }}" value="{{ old('date_of_birth') }}">

                        </div>

                        {{-- Sex --}}

                        <div class="col-md-6">

                            <label for="sex" class="form-label">

                                Sex

                            </label>

                            <select id="sex" name="sex" class="form-select">

                                <option value="">Select Sex</option>

                                @foreach(['Male', 'Female', 'Other'] as $sex)

                                    <option value="{{ $sex }}" @selected(old('sex') === $sex)>

                                        {{ $sex }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Mobile Number --}}

                        <div class="col-md-6">

                            <label for="phone" class="form-label">

                                Mobile Number

                            </label>

                            <input type="tel" id="phone" name="phone" class="form-control" maxlength="14"
                                placeholder="01XXXXXXXXX" value="{{ old('phone') }}">

                        </div>

                        {{-- Occupation --}}

                        <div class="col-md-6">

                            <label for="occupation" class="form-label">

                                Occupation

                            </label>

                            <input type="text" id="occupation" name="occupation" class="form-control" maxlength="150"
                                value="{{ old('occupation') }}">

                        </div>

                        {{-- Education Level --}}

                        <div class="col-md-6">

                            <label for="education_level" class="form-label">

                                Education Level

                            </label>

                            <input type="text" id="education_level" name="education_level" class="form-control"
                                maxlength="100" value="{{ old('education_level') }}">

                        </div>

                        {{-- Email --}}

                        <div class="col-md-6">

                            <label for="email" class="form-label">

                                Email Address

                            </label>

                            <input type="email" id="email" name="email" class="form-control" maxlength="255"
                                value="{{ old('email') }}">

                        </div>

                        {{-- Residence Type --}}

                        <div class="col-md-6">

                            <label for="residence_type" class="form-label">

                                Residence Type

                            </label>

                            <select id="residence_type" name="residence_type" class="form-select">

                                <option value="">
                                    Select Residence
                                </option>

                                @foreach(['Urban', 'Rural'] as $residence)

                                    <option value="{{ $residence }}" @selected(old('residence_type') === $residence)>

                                        {{ $residence }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- Address --}}

                        <div class="col-12">

                            <label for="address" class="form-label">

                                Address

                            </label>

                            <textarea id="address" name="address" class="form-control" maxlength="2000"
                                rows="3">{{ old('address') }}</textarea>

                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-primary">

                            Register Patient

                        </button>

                        <a href="{{ route('surveyor.dashboard') }}" class="btn btn-outline-secondary">

                            Cancel

                        </a>

                    </div>

                </form>

            </div>

            {{-- Survey collection form --}}

        @elseif($mode === 'form')

            <a href="{{ route('surveyor.dashboard') }}" class="btn btn-outline-secondary mb-3">

                Back to Dashboard

            </a>

            <div class="module-card">

                <h3>Collect Survey Information</h3>

                <p class="text-secondary">

                    Study Code: {{ $patient->study_code }}

                </p>

                @if(!$canCollect)

                    <div class="alert alert-warning">

                        Survey collection is unavailable because
                        active patient consent has not been recorded.

                    </div>

                @else

                        <form method="POST" action="{{ route(
                        'surveyor.store',
                        $patient->patient_id
                    ) }}">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Survey Date
                                </label>

                                <input type="date" name="survey_date" class="form-control" value="{{ old(
                        'survey_date',
                        now()->toDateString()
                    ) }}" max="{{ now()->toDateString() }}" required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Physical Activity
                                </label>

                                <textarea name="physical_activity" class="form-control" maxlength="2000"
                                    required>{{ old('physical_activity') }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Dietary Habits
                                </label>

                                <textarea name="dietary_habits" class="form-control" maxlength="2000"
                                    required>{{ old('dietary_habits') }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Smoking History
                                </label>

                                <textarea name="smoking_history" class="form-control"
                                    maxlength="2000">{{ old('smoking_history') }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Additional Remarks
                                </label>

                                <textarea name="remarks" class="form-control" maxlength="2000">{{ old('remarks') }}</textarea>

                            </div>

                            @can('submit-survey-data')

                                <button class="btn btn-primary">

                                    Submit Survey

                                </button>

                            @endcan

                        </form>

                @endif

            </div>

            {{-- Administrator submission review --}}

        @elseif($mode === 'review')

            <div class="module-card">

                <h3>Submitted Surveys</h3>

                <p class="text-secondary">

                    Review information collected by Surveyors.

                </p>

                @forelse($submissions as $submission)

                    <div class="border rounded-3 p-3 mb-3">

                        <div class="d-flex flex-wrap
                                                        justify-content-between">

                            <strong>
                                {{ $submission->study_code }}
                            </strong>

                            <span class="badge bg-success">
                                Submitted
                            </span>

                        </div>

                        <p class="text-secondary small mt-2">

                            Surveyor: {{ $submission->surveyor_name }}

                            | Date: {{ $submission->survey_date }}

                        </p>

                        <strong>Physical Activity</strong>

                        <p class="survey-text">
                            {{ $submission->physical_activity }}
                        </p>

                        <strong>Dietary Habits</strong>

                        <p class="survey-text">
                            {{ $submission->dietary_habits }}
                        </p>

                        <strong>Smoking History</strong>

                        <p class="survey-text">
                            {{ $submission->smoking_history ?? 'Not recorded' }}
                        </p>

                        <strong>Remarks</strong>

                        <p class="survey-text mb-0">
                            {{ $submission->remarks ?? 'Not recorded' }}
                        </p>

                    </div>

                @empty

                    <div class="alert alert-info">

                        No surveys have been submitted.

                    </div>

                @endforelse

                {{ $submissions->links() }}

            </div>

        @endif

    
</div>
@endsection

@push('scripts')
<script>
        (() => {
            const search = document.getElementById('assignmentSearch');
            const filter = document.getElementById('assignmentFilter');
            const rows = [...document.querySelectorAll('#assignmentTable tbody tr[data-assignment]')];
            function refresh() {
                if (!search || !filter) return;
                const term = search.value.trim().toLocaleLowerCase();
                let visible = 0;
                rows.forEach(row => {
                    const text = [...row.cells].slice(0,3).map(cell => cell.textContent).join(' ').toLocaleLowerCase();
                    const match = text.includes(term) && (filter.value === 'all' || row.dataset.assignment === filter.value);
                    row.classList.toggle('d-none', !match);
                    if (match) visible++;
                });
                document.getElementById('assignmentEmpty')?.classList.toggle('d-none', visible !== 0 || rows.length === 0);
            }
            search?.addEventListener('input', refresh);
            filter?.addEventListener('change', refresh);
            document.querySelectorAll('form[data-revoke-assignment]').forEach(form => form.addEventListener('submit', event => {
                if (!window.confirm('Remove this patient assignment?')) event.preventDefault();
            }));
        })();
    </script>
@endpush
