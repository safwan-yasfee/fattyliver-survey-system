@extends('layouts.auth')

@section('title', 'Privacy Policy')

@section('content')

<div class="container py-5" style="max-width: 900px;">

    <div class="card border-0 shadow-sm p-4 p-md-5">

        <h1 class="fw-bold text-primary mb-4">
            Privacy Policy
        </h1>

        <p>
            Fatty Liver Survey & Management System
        </p>

        <h4>1. Purpose of the Application</h4>

        <p>
            This application supports fatty liver research,
            patient record management, clinical assessments
            and follow-up monitoring.
        </p>

        <h4>2. Information Collected</h4>

        <p>
            The system processes authorized user account
            information, patient records, clinical data
            and research-related information.
        </p>

        <h4>3. Google User Data</h4>

        <p>
            The application uses the Gmail API to send
            authentication and account-related emails,
            including verification codes and account
            notifications.
        </p>

        <p>
            Gmail API access is intended for sending emails,
            not reading users' personal inboxes.
        </p>

        <h4>4. Data Protection</h4>

        <p>
            Access to patient and research information
            is restricted through authentication and
            role-based authorization.
        </p>

        <h4>5. Google API Compliance</h4>

        <p>
            The application's use and transfer of information
            received from Google APIs must adhere to the
            Google API Services User Data Policy,
            including the Limited Use requirements.
        </p>

        <h4>6. Data Retention and Deletion</h4>

        <p>
            Requests concerning data retention, correction
            or deletion should be directed to the
            responsible system administrator.
        </p>

        <h4>7. Contact Information</h4>

        <p>
            Contact the system administrator for questions
            regarding privacy and data protection.
        </p>

        <a href="{{ route('login') }}"
           class="btn btn-primary mt-4">
            Back to Login
        </a>

    </div>

</div>

@endsection