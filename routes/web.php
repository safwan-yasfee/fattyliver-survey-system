<?php
use App\Http\Controllers\StudyAuditController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\StudySuggestionController;
use App\Http\Controllers\AdherenceController;
use App\Http\Controllers\AdverseEventController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ClinicalAlertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DietPlanController;
use App\Http\Controllers\ElastographyResultController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LabResultController;
use App\Http\Controllers\LifestyleProfileController;
use App\Http\Controllers\MedicalHistoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TreatmentController;
use App\Http\Middleware\EnsureActiveAccount;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LiverScoreController;
use App\Http\Controllers\PatientReportController;


// Home
Route::get('/', function () {
    return redirect()->route(
        auth()->check() ? 'dashboard' : 'login'
    );
});

// Bangla and English language switching
Route::post('/language/{locale}', [
    LanguageController::class,
    'switch',
])
    ->whereIn('locale', ['en', 'bn'])
    ->name('language.switch');
// Login and password recovery
// Login and password recovery
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        LoginController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login',
    ])->middleware('throttle:30,1');

    // Forgot Password
    Route::get('/forgot-password', [
        PasswordResetController::class,
        'showForgotForm',
    ])->name('password.request');

    // Send password reset email
    Route::post('/forgot-password', [
        PasswordResetController::class,
        'sendResetLink',
    ])->middleware('throttle:5,1')
      ->name('password.email');

    // Display reset password form
    Route::get('/reset-password/{token}', [
        PasswordResetController::class,
        'showResetForm',
    ])->name('password.reset');

    // Save new password
    Route::post('/reset-password', [
        PasswordResetController::class,
        'resetPassword',
    ])->middleware('throttle:5,1')
      ->name('password.update');

});
    // Additional IP-wide limit.
    // LoginController separately limits failures per email + IP.
    Route::post('/login', [
        LoginController::class,
        'login',
    ])->middleware('throttle:30,1');
/*
|--------------------------------------------------------------------------
| Email OTP Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest:web')
    ->prefix('login/otp')
    ->name('otp.')
    ->group(function () {

        Route::get('/', [
            OtpController::class,
            'show',
        ])->name('show');

        Route::post('/verify', [
            OtpController::class,
            'verify',
        ])
            ->middleware('throttle:5,1')
            ->block(30, 10)
            ->name('verify');

        Route::post('/resend', [
            OtpController::class,
            'resend',
        ])
            ->middleware('throttle:2,1')
            ->block(30, 10)
            ->name('resend');

        Route::post('/cancel', [
            OtpController::class,
            'cancel',
        ])
            ->middleware('throttle:5,1')
            ->block(30, 10)
            ->name('cancel');
    });

// Signed-in users with active accounts
Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
])->group(function () {
    Route::post('/logout', [
        LoginController::class,
        'logout',
    ])->name('logout');


    // Admin Audit Log
    Route::get(
        '/admin/audit',
        [StudyAuditController::class, 'index']
    )
        ->middleware('can:view-audit-logs')
        ->name('study-ui.admin.audit');

    // Archived patients — Admin and Assistant
    Route::middleware('can:archive-patients')->group(function () {
        Route::get('/patients/archived', [
            PatientController::class,
            'archived',
        ])->name('patients.archived');

        Route::patch('/patients/{patient}/restore', [
            PatientController::class,
            'restore',
        ])
            ->whereNumber('patient')
            ->name('patients.restore');

        Route::delete('/patients/{patient}', [
            PatientController::class,
            'destroy',
        ])
            ->whereNumber('patient')
            ->name('patients.destroy');
    });

    // Patient editing
    Route::middleware('can:manage-patient-records')->group(function () {
        Route::get('/patients/{patient}/edit', [
            PatientController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->name('patients.edit');

        Route::put('/patients/{patient}', [
            PatientController::class,
            'update',
        ])
            ->whereNumber('patient')
            ->name('patients.update');
    });

    // Dashboards and clinical records
    Route::middleware('can:view-patient-records')->group(function () {
        // Dashboards
        Route::get('/dashboard', [
            DashboardController::class,
            'clinical',
        ])->name('dashboard');

        Route::get('/dashboard/research', [
            DashboardController::class,
            'research',
        ])->name('dashboard.research');

        // Liver Score Panel
        Route::get(
            '/patients/{patient}/liver-scores',
            [LiverScoreController::class, 'index']
        )
            ->whereNumber('patient')
            ->name('study-ui.scores');


        // Patient Report
        Route::get(
            '/patients/{patient}/report',
            [PatientReportController::class, 'show']
        )
            ->whereNumber('patient')
            ->name('study-ui.report');

        // Printable A4 Patient Report
        Route::get(
            '/patients/{patient}/report/print',
            [PatientReportController::class, 'print']
        )
            ->whereNumber('patient')
            ->middleware('can:export-study-records')
            ->name('study-ui.report.print');

        // PDF Download
        Route::get(
            '/patients/{patient}/report/pdf',
            [PatientReportController::class, 'pdf']
        )
            ->whereNumber('patient')
            ->middleware('can:export-study-records')
            ->name('study-ui.report.pdf');

        // Excel Download
        Route::get(
            '/patients/{patient}/report/excel',
            [PatientReportController::class, 'excel']
        )
            ->whereNumber('patient')
            ->middleware('can:export-study-records')
            ->name('study-ui.report.excel');

        // Doctor Suggestion
        Route::get(
            '/patients/{patient}/visits/{visit}/suggestion',
            [StudySuggestionController::class, 'index']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('study-ui.suggestion');

        Route::post(
            '/patients/{patient}/visits/{visit}/suggestion',
            [StudySuggestionController::class, 'store']
        )
            ->middleware('can:write-doctor-suggestion')
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('study-ui.suggestion.store');

        Route::get(
            '/patients/{patient}/visits/{visit}/suggestion/{suggestion}/print',
            [StudySuggestionController::class, 'print']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('suggestion')
            ->middleware('can:export-study-records')
            ->name('study-ui.suggestion.print');


        Route::get(
            '/dashboard/research/patients/export-detailed',
            [\App\Http\Controllers\ResearchPatientController::class, 'exportDetailed']
        )->middleware('can:export-study-records')
            ->name('dashboard.research.patients.export-detailed');


        Route::post(
            '/patients/{patient}/consents/{consent}/documents',
            [\App\Http\Controllers\ConsentDocumentController::class, 'store']
        )
            ->whereNumber('patient')
            ->whereNumber('consent')
            ->middleware('can:record-patient-consent')
            ->name('patients.consents.documents.store');

        Route::get(
            '/patients/{patient}/consents/{consent}/documents/{document}',
            [\App\Http\Controllers\ConsentDocumentController::class, 'download']
        )
            ->whereNumber('patient')
            ->whereNumber('consent')
            ->whereNumber('document')
            ->middleware('can:export-study-records')
            ->name('patients.consents.documents.download');
        Route::get('/dashboard/research/visits/export', [
            DashboardController::class,
            'exportVisits',
        ])->middleware('can:export-study-records')
            ->name('dashboard.research.export');



        Route::get('/dashboard/research/patients/export', [
            \App\Http\Controllers\ResearchPatientController::class,
            'export',
        ])->middleware('can:export-study-records')
            ->name('dashboard.research.patients.export');

        Route::get('/dashboard/research/patients', [
            \App\Http\Controllers\ResearchPatientController::class,
            'index',
        ])->name('dashboard.research.patients');

        Route::get(
            '/dashboard/research/patients/{patient}/scores',
            [\App\Http\Controllers\ResearchPatientController::class, 'scores']
        )
            ->whereNumber('patient')
            ->name('dashboard.research.patients.scores');

        Route::get(
            '/patients/{patient}/history',
            [\App\Http\Controllers\PatientHistoryController::class, 'show']
        )
            ->whereNumber('patient')
            ->name('patients.history');

        Route::put(
            '/patients/{patient}/visits/{visit}/assessment',
            [PatientController::class, 'updateAssessment']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:record-visit-data')
            ->name('patients.visits.assessment.update');

        Route::get(
            '/patients/{patient}/visits/{visit}/fast-score',
            [\App\Http\Controllers\FibrosisScoreController::class, 'edit']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.fast.edit');

        Route::put(
            '/patients/{patient}/visits/{visit}/fast-score',
            [\App\Http\Controllers\FibrosisScoreController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-fibrosis-scores')
            ->name('patients.visits.fast.update');




        Route::put(
            '/patients/{patient}/visits/{visit}/safety-assessment',
            [\App\Http\Controllers\VisitSafetyAssessmentController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-safety-assessments')
            ->name('patients.visits.safety.update');





        Route::get('/patients/{patient}/consents', [
            \App\Http\Controllers\ConsentController::class,
            'index',
        ])
            ->whereNumber('patient')
            ->name('patients.consents.index');

        Route::post('/patients/{patient}/consents', [
            \App\Http\Controllers\ConsentController::class,
            'store',
        ])
            ->middleware('can:record-patient-consent')
            ->whereNumber('patient')
            ->name('patients.consents.store');

        Route::patch('/patients/{patient}/consents/{consent}/withdraw', [
            \App\Http\Controllers\ConsentController::class,
            'withdraw',
        ])
            ->middleware('can:record-patient-consent')
            ->whereNumber('patient')
            ->whereNumber('consent')
            ->name('patients.consents.withdraw');

        // Patients
        Route::get('/patients', [
            PatientController::class,
            'index',
        ])->name('patients.index');

        Route::get('/patients/create', [
            PatientController::class,
            'create',
        ])
            ->middleware('can:create-patients')
            ->name('patients.create');

        Route::post('/patients', [
            PatientController::class,
            'store',
        ])
            ->middleware('can:create-patients')
            ->name('patients.store');
        Route::get('/patients/{patient}', [
            PatientController::class,
            'show',
        ])
            ->whereNumber('patient')
            ->name('patients.show');

        // Medical history
        Route::get('/patients/{patient}/medical-history', [
            MedicalHistoryController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->name('patients.medical-history.edit');

        Route::put('/patients/{patient}/medical-history', [
            MedicalHistoryController::class,
            'update',
        ])
            ->middleware('can:edit-medical-history')
            ->whereNumber('patient')
            ->name('patients.medical-history.update');


        // View eligibility and review history
        Route::get('/patients/{patient}/eligibility', [
            \App\Http\Controllers\EligibilityReviewController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->name('patients.eligibility.edit');

        // Record an eligibility decision — Admin and Doctor
        Route::post('/patients/{patient}/eligibility', [
            \App\Http\Controllers\EligibilityReviewController::class,
            'store',
        ])
            ->middleware('can:review-patient-eligibility')
            ->whereNumber('patient')
            ->name('patients.eligibility.store');

        // Lifestyle
        Route::get('/patients/{patient}/lifestyle', [
            LifestyleProfileController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->name('patients.lifestyle.edit');

        Route::put('/patients/{patient}/lifestyle', [
            LifestyleProfileController::class,
            'update',
        ])
            ->whereNumber('patient')
            ->middleware('can:edit-lifestyle-profile')
            ->name('patients.lifestyle.update');

        // Schedule visit
        Route::post('/patients/{patient}/visits', [
            PatientController::class,
            'storeVisit',
        ])
            ->whereNumber('patient')
            ->middleware('can:schedule-visits')
            ->name('patients.visits.store');

        // Vitals
        Route::get('/patients/{patient}/visits/{visit}/vitals', [
            PatientController::class,
            'editVitals',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.vitals.edit');

        Route::put('/patients/{patient}/visits/{visit}/vitals', [
            PatientController::class,
            'updateVitals',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:record-visit-data')
            ->name('patients.visits.vitals.update');

        // Complete visit
        Route::patch('/patients/{patient}/visits/{visit}/complete', [
            PatientController::class,
            'completeVisit',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:complete-visits')
            ->name('patients.visits.complete');

        /*
|--------------------------------------------------------------------------
| Authorized Clinical Revisions
|--------------------------------------------------------------------------
*/

        Route::prefix(
            'patients/{patient}/visits/{visit}/revisions'
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->group(function () {

                // Revision history — Admin and Doctor
                // Additional authorization inside controller.
    
                Route::get(
                    '/',
                    [
                        \App\Http\Controllers\VisitRevisionController::class,
                        'index',
                    ]
                )->name(
                        'patients.visits.revisions.index'
                    );


                // Submit correction request — Doctor only.
    
                Route::post(
                    '/',
                    [
                        \App\Http\Controllers\VisitRevisionController::class,
                        'store',
                    ]
                )
                    ->middleware('can:write-doctor-suggestion')
                    ->middleware('throttle:10,1')
                    ->name(
                        'patients.visits.revisions.store'
                    );


                // Approve and apply correction — Admin only.
    
                Route::patch(
                    '/{revision}/approve',
                    [
                        \App\Http\Controllers\VisitRevisionController::class,
                        'approve',
                    ]
                )
                    ->whereNumber('revision')
                    ->middleware('can:manage-patient-records')
                    ->middleware('throttle:10,1')
                    ->middleware('can:approve-visit-revisions')
                    ->name(
                        'patients.visits.revisions.approve'
                    );


                // Reject correction request — Admin only.
    
                Route::patch(
                    '/{revision}/reject',
                    [
                        \App\Http\Controllers\VisitRevisionController::class,
                        'reject',
                    ]
                )
                    ->whereNumber('revision')
                    ->middleware('can:manage-patient-records')
                    ->middleware('throttle:10,1')
                    ->middleware('can:approve-visit-revisions')
                    ->name(
                        'patients.visits.revisions.reject'
                    );

            });

        // Lab results
        Route::get('/patients/{patient}/visits/{visit}/labs', [
            LabResultController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.labs.edit');

        Route::put('/patients/{patient}/visits/{visit}/labs', [
            LabResultController::class,
            'update',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-lab-results')
            ->name('patients.visits.labs.update');

        // Imaging
        Route::get('/patients/{patient}/visits/{visit}/elastography', [
            ElastographyResultController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.elastography.edit');

        Route::put('/patients/{patient}/visits/{visit}/elastography', [
            ElastographyResultController::class,
            'update',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-imaging-results')
            ->name('patients.visits.elastography.update');

        // Treatments
        Route::get('/patients/{patient}/visits/{visit}/treatments', [
            TreatmentController::class,
            'index',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.treatments.index');

        Route::post('/patients/{patient}/visits/{visit}/treatments', [
            TreatmentController::class,
            'store',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-treatment')
            ->name('patients.visits.treatments.store');

        Route::put(
            '/patients/{patient}/visits/{visit}/treatments/{treatment}',
            [TreatmentController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('treatment')
            ->middleware('can:manage-treatment')
            ->name('patients.visits.treatments.update');

        // Medication adherence
        Route::get(
            '/patients/{patient}/visits/{visit}/treatments/{treatment}/adherence',
            [AdherenceController::class, 'edit']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('treatment')
            ->name('patients.visits.treatments.adherence.edit');

        Route::put(
            '/patients/{patient}/visits/{visit}/treatments/{treatment}/adherence',
            [AdherenceController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('treatment')
            ->middleware('can:record-adherence')
            ->name('patients.visits.treatments.adherence.update');

        // Adverse events
        Route::get('/patients/{patient}/visits/{visit}/adverse-events', [
            AdverseEventController::class,
            'index',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.adverse-events.index');

        Route::post('/patients/{patient}/visits/{visit}/adverse-events', [
            AdverseEventController::class,
            'store',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:record-adverse-events')
            ->name('patients.visits.adverse-events.store');

        Route::put(
            '/patients/{patient}/visits/{visit}/adverse-events/{event}',
            [AdverseEventController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('event')
            ->middleware('can:record-adverse-events')
            ->name('patients.visits.adverse-events.update');

        // Diet and exercise counselling
        Route::get('/patients/{patient}/visits/{visit}/counselling', [
            DietPlanController::class,
            'edit',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.counselling.edit');

        Route::put('/patients/{patient}/visits/{visit}/counselling', [
            DietPlanController::class,
            'update',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-counselling')
            ->name('patients.visits.counselling.update');

        /*
|--------------------------------------------------------------------------
| Patient Education and Printable Dietary Guidance
|--------------------------------------------------------------------------
*/

        Route::get(
            '/patients/{patient}/visits/{visit}/education',
            [
                \App\Http\Controllers\PatientEducationController::class,
                'show',
            ]
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:view-patient-records')
            ->name('patients.visits.education.show');

        // Follow-up notes
        Route::get('/patients/{patient}/visits/{visit}/follow-up', [
            FollowUpController::class,
            'index',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.follow-up.index');

        Route::post('/patients/{patient}/visits/{visit}/follow-up', [
            FollowUpController::class,
            'store',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-follow-ups')
            ->name('patients.visits.follow-up.store');

        Route::put(
            '/patients/{patient}/visits/{visit}/follow-up/{entry}',
            [FollowUpController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('entry')
            ->middleware('can:manage-follow-ups')
            ->name('patients.visits.follow-up.update');

        // Clinical alerts
        Route::get('/patients/{patient}/visits/{visit}/alerts', [
            ClinicalAlertController::class,
            'index',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.alerts.index');

        Route::post('/patients/{patient}/visits/{visit}/alerts', [
            ClinicalAlertController::class,
            'store',
        ])
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:manage-clinical-alerts')
            ->name('patients.visits.alerts.store');

        Route::patch(
            '/patients/{patient}/visits/{visit}/alerts/{alert}/resolve',
            [ClinicalAlertController::class, 'resolve']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->whereNumber('alert')
            ->middleware('can:manage-clinical-alerts')
            ->name('patients.visits.alerts.resolve');

        // Smart Follow-up and Data Quality Dashboard
        Route::get(
            '/dashboard/study-monitoring',
            [\App\Http\Controllers\StudyMonitoringController::class, 'index']
        )->name('dashboard.study-monitoring');


        // Follow-up Calendar
        Route::get(
            '/dashboard/follow-up-calendar',
            [\App\Http\Controllers\FollowUpCalendarController::class, 'index']
        )->name('dashboard.follow-up-calendar');

        // Daily Notification History
        Route::get(
            '/dashboard/reminder-history',
            [\App\Http\Controllers\StudyReminderController::class, 'index']
        )->name('dashboard.reminder-history');

        // Research Data Completeness Dashboard
        Route::get(
            '/dashboard/research/completeness',
            [
                \App\Http\Controllers\ResearchCompletenessController::class,
                'index'
            ]
        )->name('dashboard.research.completeness');


        // Advanced Research Analytics
        Route::get(
            '/dashboard/research/analytics',
            [
                \App\Http\Controllers\ResearchAnalyticsController::class,
                'index'
            ]
        )->name('dashboard.research.analytics');

        /*
|--------------------------------------------------------------------------
| Historical Data Import — Admin Only
|--------------------------------------------------------------------------
*/

        Route::middleware([
            'can:manage-patient-records',
            'can:import-historical-data',
        ])->group(function () {

            Route::get(
                '/dashboard/research/import',
                [
                    \App\Http\Controllers\HistoricalImportController::class,
                    'index'
                ]
            )->name('dashboard.research.import');

            Route::get(
                '/dashboard/research/import/template',
                [
                    \App\Http\Controllers\HistoricalImportController::class,
                    'template'
                ]
            )->name('dashboard.research.import.template');

            Route::post(
                '/dashboard/research/import/preview',
                [
                    \App\Http\Controllers\HistoricalImportController::class,
                    'preview'
                ]
            )
                ->middleware('throttle:10,1')
                ->name('dashboard.research.import.preview');
            Route::post(

                '/dashboard/research/import/confirm',

                [

                    \App\Http\Controllers\HistoricalImportController::class,

                    'confirm'

                ]

            )
                ->middleware('throttle:3,1')

                ->block(120, 10)

                ->name('dashboard.research.import.confirm');

        });

        // Appointment rescheduling page
        Route::get(
            '/patients/{patient}/visits/{visit}/reschedule',
            [\App\Http\Controllers\VisitRescheduleController::class, 'edit']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->name('patients.visits.reschedule.edit');

        // Save new appointment
        Route::patch(
            '/patients/{patient}/visits/{visit}/reschedule',
            [\App\Http\Controllers\VisitRescheduleController::class, 'update']
        )
            ->whereNumber('patient')
            ->whereNumber('visit')
            ->middleware('can:reschedule-visits')
            ->name('patients.visits.reschedule.update');
    });




});

// Invitation links must remain accessible to guests.
// Admin routes in this separate file need their own protection.
require __DIR__ . '/account-management.php';
require __DIR__ . '/interface.php';
require __DIR__ . '/surveyor.php';

// Public Legal Pages

Route::view('/privacy-policy', 'legal.privacy-policy')
    ->name('privacy-policy');

Route::view('/terms-of-service', 'legal.terms-of-service')
    ->name('terms-of-service');