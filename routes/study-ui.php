<?php

use App\Http\Controllers\StudyUiAdminController;
use App\Http\Controllers\StudyUiConsentController;
use App\Http\Controllers\StudyUiController;
use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\StudyUiRole;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
    StudyUiRole::class,
])
    ->prefix('study-ui')
    ->name('study-ui.')
    ->group(function () {
        Route::get(
            'patients/{patient}/visits',
            [StudyUiController::class, 'visits']
        )->name('visits');

        Route::get(
            'patients/{patient}/visits/{visit}',
            [StudyUiController::class, 'visit']
        )->whereNumber('visit')->name('visit');

        Route::patch(
            'patients/{patient}/visits/{visit}/attendance',
            [StudyUiController::class, 'attendance']
        )
            ->middleware(StudyUiRole::class . ':write')
            ->whereNumber('visit')
            ->name('attendance');

        Route::get(
            'patients/{patient}/scores',
            [StudyUiController::class, 'scores']
        )->name('scores');

        Route::get(
            'patients/{patient}/visits/{visit}/suggestion',
            [StudyUiController::class, 'suggestion']
        )->whereNumber('visit')->name('suggestion');

        Route::post(
            'patients/{patient}/visits/{visit}/suggestion',
            [StudyUiController::class, 'saveSuggestion']
        )
            ->middleware(StudyUiRole::class . ':advice')
            ->whereNumber('visit')
            ->name('suggestion.store');

        Route::middleware(StudyUiRole::class . ':export')
            ->group(function () {
                Route::get(
                    'patients/{patient}/report',
                    [StudyUiController::class, 'report']
                )->name('report');

                Route::get(
                    'patients/{patient}/report/pdf',
                    [StudyUiController::class, 'pdf']
                )
                    ->middleware('throttle:10,1')
                    ->name('report.pdf');

                Route::get(
                    'patients/{patient}/report/excel',
                    [StudyUiController::class, 'excel']
                )
                    ->middleware('throttle:10,1')
                    ->name('report.excel');

                Route::get(
                    'patients/{patient}/consents/{consent}/print',
                    [StudyUiConsentController::class, 'print']
                )
                    ->whereNumber('consent')
                    ->name('consent.print');
            });

        Route::get(
            'patients/{patient}/consent',
            [StudyUiConsentController::class, 'index']
        )->name('consent');

        Route::post(
            'patients/{patient}/consent',
            [StudyUiConsentController::class, 'store']
        )
            ->middleware(StudyUiRole::class . ':write')
            ->name('consent.store');

        Route::prefix('admin')
            ->name('admin.')
            ->middleware(StudyUiRole::class . ':admin')
            ->group(function () {
                Route::get(
                    'users',
                    [StudyUiAdminController::class, 'users']
                )->name('users');

                Route::put(
                    'users/{user}',
                    [StudyUiAdminController::class, 'updateUser']
                )->whereNumber('user')->name('users.update');

                Route::patch(
                    'users/{user}/status',
                    [StudyUiAdminController::class, 'status']
                )->whereNumber('user')->name('users.status');

                Route::get(
                    'audit',
                    [StudyUiAdminController::class, 'audit']
                )->name('audit');

                Route::get(
                    'consent-text',
                    [StudyUiAdminController::class, 'consentText']
                )->name('consent-text');

                Route::put(
                    'consent-text/{version}',
                    [StudyUiAdminController::class, 'saveConsentText']
                )
                    ->whereNumber('version')
                    ->name('consent-text.update');
            });
    });