<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Role;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\VisitVital;
use App\Models\LabTest;
use App\Models\LabResult;
use App\Models\FibrosisScore;
use App\Models\MedicalHistory;
use App\Models\LifestyleProfile;
use App\Models\DietPlan;
use App\Models\Treatment;
use App\Models\Adherence;
use App\Models\AdverseEvent;
use App\Models\FollowUp;
use App\Models\ElastographyResult;
use App\Models\ClinicalAlert;
use App\Models\EligibilityReview;
use App\Models\Consent;
use App\Models\ConsentVersion;
use App\Models\ConsentDocument;
use App\Models\VisitSafetyAssessment;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;
use App\Mail\Transport\GmailApiTransport;

use App\Services\PermissionService;
use App\Observers\StudyAuditObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

        Mail::extend('gmail', function (array $config = []) {
            return new GmailApiTransport($config);
        });
        Mail::extend('brevo', function (array $config = []) {
            return (new BrevoTransportFactory)->create(
                new Dsn(
                    'brevo+api',
                    'default',
                    config('services.brevo.key')
                )
            );
        });

        if (getenv('RENDER') === 'true') {
            URL::forceScheme('https');
        }
        /*
        |--------------------------------------------------------------------------
        | Dynamic Role-Based Authorization
        |--------------------------------------------------------------------------
        */

        $permissions = [



            // Granular Clinical Permissions

            'edit-medical-history',
            'edit-lifestyle-profile',
            'schedule-visits',
            'record-visit-data',
            'complete-visits',
            'reschedule-visits',
            'manage-lab-results',
            'manage-imaging-results',
            'manage-fibrosis-scores',
            'manage-safety-assessments',
            'manage-treatment',
            'record-adherence',
            'record-adverse-events',
            'manage-counselling',
            'manage-follow-ups',
            'manage-clinical-alerts',
            'approve-visit-revisions',
            'import-historical-data',

            // Study UI Management

            'write-study-records',
            'write-study-advice',
            'export-study-records',

            // Patient Management

            'view-patient-records',
            'create-patients',
            'manage-patient-records',
            'archive-patients',

            // Clinical Management

            'review-patient-eligibility',
            'record-patient-consent',
            'write-doctor-suggestion',

            // Administration

            'manage-users',
            'manage-permissions',
            'manage-user-access',
            'assign-supervisors',
            'view-audit-logs',
            'view-permission-audit-logs',

            // Survey Management

            'view-survey-dashboard',
            'view-assigned-patients',
            'collect-survey-data',
            'submit-survey-data',
        ];

        foreach ($permissions as $permission) {

            Gate::define(
                $permission,
                function (User $user) use ($permission): bool {

                    return app(PermissionService::class)
                        ->allows($user, $permission);
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Automatic Study Audit Logging
        |--------------------------------------------------------------------------
        */

        $auditedModels = [

                // User and role management

            User::class,
            Role::class,

                // Patient management

            Patient::class,
            MedicalHistory::class,
            LifestyleProfile::class,

                // Clinical visits

            Visit::class,
            VisitVital::class,

                // Laboratory and imaging

            LabTest::class,
            LabResult::class,
            ElastographyResult::class,
            FibrosisScore::class,

                // Treatment and counselling

            Treatment::class,
            Adherence::class,
            DietPlan::class,

                // Patient safety

            AdverseEvent::class,
            VisitSafetyAssessment::class,
            ClinicalAlert::class,

                // Follow-up

            FollowUp::class,

                // Research management

            EligibilityReview::class,
            Consent::class,
            ConsentVersion::class,
            ConsentDocument::class,
        ];

        foreach ($auditedModels as $model) {

            $model::observe(
                StudyAuditObserver::class
            );
        }
    }
}