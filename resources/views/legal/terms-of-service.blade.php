@extends('layouts.auth')

@section('title', 'Terms of Service')

@section('content')

<div class="container py-5" style="max-width: 900px;">

    <div class="card border-0 shadow-sm p-4 p-md-5">

        <h1 class="fw-bold text-primary mb-4">
            Terms of Service
        </h1>

        <p>
            Fatty Liver Survey & Management System
        </p>

        <h4>1. Acceptance of Terms</h4>

        <p>
            By accessing this application, authorized users
            agree to comply with these terms.
        </p>

        <h4>2. Authorized Access</h4>

        <p>
            Access is limited to approved administrators,
            doctors, assistants, surveyors and other
            authorized personnel.
        </p>

        <h4>3. User Responsibilities</h4>

        <p>
            Users must protect their login credentials,
            maintain accurate records and preserve
            patient confidentiality.
        </p>

        <h4>4. Clinical Responsibilities</h4>

        <p>
            The application supports clinical and research
            workflows but does not replace professional
            medical judgment.
        </p>

        <h4>5. Prohibited Activities</h4>

        <p>
            Unauthorized access, disclosure, modification
            or misuse of patient information is prohibited.
        </p>

        <h4>6. Account Suspension</h4>

        <p>
            Access may be suspended or revoked by the
            responsible administrator when necessary.
        </p>

        <h4>7. Contact Information</h4>

        <p>
            Contact the system administrator for questions
            regarding these terms.
        </p>

        <a href="{{ route('login') }}"
           class="btn btn-primary mt-4">
            Back to Login
        </a>

    </div>

</div>

@endsection