<?php

use App\Http\Controllers\SurveyorController;
use App\Http\Controllers\PatientController;
use App\Http\Middleware\EnsureActiveAccount;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
])->group(function () {

    // Administrator assignment management.

    Route::prefix('admin/surveyor')
        ->name('admin.surveyor.')
        ->group(function () {

            Route::get(
                '/assignments',
                [SurveyorController::class, 'assignments']
            )->name('assignments');

            Route::post(
                '/assignments/{patient}',
                [SurveyorController::class, 'assign']
            )
                ->whereNumber('patient')
                ->name('assign');

            Route::delete(
                '/assignments/{patient}',
                [SurveyorController::class, 'revoke']
            )
                ->whereNumber('patient')
                ->name('revoke');

            Route::get(
                '/submissions',
                [SurveyorController::class, 'submissions']
            )->name('submissions');
        });

    // Restricted Surveyor workspace.

    Route::prefix('surveyor')
        ->name('surveyor.')
        ->group(function () {

            Route::get(
                '/dashboard',
                [SurveyorController::class, 'dashboard']
            )->name('dashboard');

            // Delegated patient registration.

            Route::get(
                '/register-patient',
                [SurveyorController::class, 'registrationForm']
            )->name('register');

            Route::post(
                '/register-patient',
                [PatientController::class, 'store']
            )
                ->middleware([
                    'can:view-survey-dashboard',
                    'can:view-assigned-patients',
                    'can:create-patients',
                    'throttle:15,1',
                ])
                ->name('register.store');

            // Survey collection.

            Route::get(
                '/patients/{patient}',
                [SurveyorController::class, 'show']
            )
                ->whereNumber('patient')
                ->name('show');

            Route::post(
                '/patients/{patient}/submit',
                [SurveyorController::class, 'store']
            )
                ->whereNumber('patient')
                ->middleware('throttle:15,1')
                ->name('store');
        });
});