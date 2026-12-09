<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Survey Management | Fatty Liver System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6f9;
            color: #233443;
            font-family: system-ui, sans-serif;
        }

        .topbar {
            background: #104c50;
            color: white;
            padding: 18px 0;
        }

        .module-card {
            background: white;
            border: 1px solid #e4e9ee;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
        }

        .metric {
            font-size: 34px;
            font-weight: 700;
            color: #104c50;
        }

        .btn-primary {
            background: #104c50;
            border-color: #104c50;
        }

        .table th {
            background: #eaf2f3;
            color: #104c50;
            white-space: nowrap;
        }

        .form-label {
            font-weight: 600;
        }

        textarea {
            min-height: 110px;
        }

        .survey-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
    </style>

</head>

<body>

    <header class="topbar">

        <div class="container d-flex flex-wrap
                justify-content-between align-items-center gap-3">

            <div>

                <h5 class="mb-1">
                    Fatty Liver Management System
                </h5>

                <small>
                    Survey Management Workspace
                </small>

            </div>

            <div class="d-flex align-items-center gap-3">

                <span>
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button class="btn btn-outline-light btn-sm">
                        Sign Out
                    </button>

                </form>

            </div>

        </div>

    </header>

    <main class="container py-4">
        {{-- Dynamically authorized workspaces --}}

        <div class="d-flex flex-wrap gap-2 mb-4">

            @can('view-patient-records')

                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">

                    Clinical Dashboard

                </a>

                <a href="{{ route('dashboard.research') }}" class="btn btn-outline-primary">

                    Research Dashboard

                </a>

                <a href="{{ route('patients.index') }}" class="btn btn-outline-primary">

                    Patient List

                </a>

            @endcan

            @can('archive-patients')

                <a href="{{ route('patients.archived') }}" class="btn btn-outline-primary">

                    Archived Patients

                </a>

            @endcan

            @can('assign-supervisors')

                <a href="{{ route('admin.supervisor-assignments.index') }}" class="btn btn-outline-primary">

                    Supervisor Assignment

                </a>

            @endcan

            @can('view-audit-logs')

                <a href="{{ route('study-ui.admin.audit') }}" class="btn btn-outline-primary">

                    System Audit Logs

                </a>

            @endcan

            @can('view-permission-audit-logs')

                <a href="{{ route('admin.permission-audit-logs.index') }}" class="btn btn-outline-primary">

                    Permission Audit Logs

                </a>

            @endcan

            @canall([
                'view-patient-records',
                'manage-patient-records',
                'import-historical-data'
            ])

            <a href="{{ route('dashboard.research.import') }}" class="btn btn-outline-primary">

                Historical Data Import

            </a>

            @endcanall

        </div>

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- Administrator navigation --}}

        @if(in_array($mode, ['admin', 'review'], true))

            <div class="d-flex flex-wrap gap-2 mb-4">

                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">

                    Clinical Dashboard

                </a>

                <a href="{{ route('admin.surveyor.assignments') }}" class="btn btn-outline-primary">

                    Patient Assignments

                </a>

                <a href="{{ route('admin.surveyor.submissions') }}" class="btn btn-outline-primary">

                    Survey Submissions

                </a>

            </div>

        @endif

        {{-- Admin assignment page --}}

        @if($mode === 'admin')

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

                    </div>

                @endif

                <div class="table-responsive">

                    <table class="table align-middle">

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

                                                <tr>

                                                    <td>
                                                        {{ $patient->formatted_patient_id }}
                                                    </td>

                                                    <td>
                                                        {{ $patient->study_code }}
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

                                                            <select name="surveyor_id" class="form-select form-select-sm" required>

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
                                                            ) }}" class="mt-2">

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
                                        {{ $patient->study_code }}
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

    </main>

</body>

</html>