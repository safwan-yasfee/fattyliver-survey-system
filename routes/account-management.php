<?php

use App\Http\Controllers\Admin\ConsentVersionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AccountSetupController;
use App\Http\Middleware\EnsureActiveAccount;
use Illuminate\Support\Facades\Route;

// Invitation setup remains accessible before login.
Route::middleware([
    'guest:web',
    'throttle:6,1',
])->group(function () {
    Route::get('/account/setup/{token}', [
        AccountSetupController::class,
        'show',
    ])->name('account.setup.show');

    Route::post('/account/setup', [
        AccountSetupController::class,
        'store',
    ])->name('account.setup.store');
});

// Only authenticated, active Admin accounts can manage users.
Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
    'can:manage-users',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [
            UserController::class,
            'index',
        ])->name('users.index');

        Route::post('/users', [
            UserController::class,
            'store',
        ])->name('users.store');

        Route::post('/users/approve-selected', [
            UserController::class,
            'bulkApprove',
        ])
            ->middleware('throttle:6,1')
            ->name('users.approve-selected');

        Route::patch('/users/{user}/approve', [
            UserController::class,
            'approve',
        ])
            ->whereNumber('user')
            ->name('users.approve');

        Route::patch('/users/{user}/suspend', [
            UserController::class,
            'suspend',
        ])
            ->whereNumber('user')
            ->name('users.suspend');

        Route::patch('/users/{user}/reactivate', [
            UserController::class,
            'reactivate',
        ])
            ->whereNumber('user')
            ->name('users.reactivate');

        Route::post('/users/{user}/invite', [
            UserController::class,
            'resendInvite',
        ])
            ->whereNumber('user')
            ->middleware('throttle:6,1')
            ->name('users.invite');

        Route::get('/consent-versions', [
            ConsentVersionController::class,
            'index',
        ])->name('consent-versions.index');

        Route::post('/consent-versions', [
            ConsentVersionController::class,
            'store',
        ])->name('consent-versions.store');

        Route::patch('/consent-versions/{consentVersion}/availability', [
            ConsentVersionController::class,
            'availability',
        ])
            ->whereNumber('consentVersion')
            ->name('consent-versions.availability');
    });