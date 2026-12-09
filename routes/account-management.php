<?php

use App\Http\Controllers\Admin\ConsentVersionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\FirstPasswordController;
use App\Http\Middleware\EnsureActiveAccount;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\UserPermissionController;
use App\Http\Controllers\Admin\SupervisorAssignmentController;
use App\Http\Controllers\Admin\PermissionAuditLogController;

// First-time password setup

Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
])->group(function () {

    Route::get('/account/first-password', [
        FirstPasswordController::class,
        'show',
    ])->name('first-password.show');

    Route::post('/account/first-password', [
        FirstPasswordController::class,
        'store',
    ])
        ->middleware('throttle:6,1')
        ->name('first-password.store');
});

// Admin account management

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

        Route::post('/users/{user}/temporary-password', [
            UserController::class,
            'resetTemporaryPassword',
        ])
            ->whereNumber('user')
            ->middleware('throttle:6,1')
            ->name('users.temporary-password');

        // Existing consent version routes
    
        Route::get('/consent-versions', [
            ConsentVersionController::class,
            'index',
        ])->name('consent-versions.index');

        Route::post('/consent-versions', [
            ConsentVersionController::class,
            'store',
        ])->name('consent-versions.store');

        Route::patch(
            '/consent-versions/{consentVersion}/availability',
            [
                ConsentVersionController::class,
                'availability',
            ]
        )
            ->whereNumber('consentVersion')
            ->name('consent-versions.availability');
    });


/*
|--------------------------------------------------------------------------
| Roles, Permissions and Administration
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:web',
    EnsureActiveAccount::class,
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Roles & Permissions
        |--------------------------------------------------------------------------
        */

        Route::middleware('can:manage-permissions')
            ->group(function () {

                Route::get('/roles-permissions', [
                    RolePermissionController::class,
                    'index',
                ])->name('roles-permissions.index');

                Route::patch('/roles-permissions/{role}', [
                    RolePermissionController::class,
                    'update',
                ])
                    ->whereNumber('role')
                    ->middleware('throttle:20,1')
                    ->name('roles-permissions.update');
            });

        /*
        |--------------------------------------------------------------------------
        | Individual User Access Control
        |--------------------------------------------------------------------------
        */

        Route::middleware('can:manage-user-access')
            ->group(function () {

                Route::get('/user-access', [
                    UserPermissionController::class,
                    'index',
                ])->name('user-access.index');

                Route::get('/user-access/{user}', [
                    UserPermissionController::class,
                    'edit',
                ])
                    ->whereNumber('user')
                    ->name('user-access.edit');

                Route::patch('/user-access/{user}', [
                    UserPermissionController::class,
                    'update',
                ])
                    ->whereNumber('user')
                    ->middleware('throttle:20,1')
                    ->name('user-access.update');
            });

        /*
        |--------------------------------------------------------------------------
        | Supervisor Assignment
        |--------------------------------------------------------------------------
        */

        Route::middleware('can:assign-supervisors')
            ->group(function () {

                Route::get('/supervisor-assignments', [
                    SupervisorAssignmentController::class,
                    'index',
                ])->name('supervisor-assignments.index');

                Route::patch('/supervisor-assignments/{assistant}', [
                    SupervisorAssignmentController::class,
                    'update',
                ])
                    ->whereNumber('assistant')
                    ->middleware('throttle:20,1')
                    ->name('supervisor-assignments.update');

                Route::delete('/supervisor-assignments/{assistant}', [
                    SupervisorAssignmentController::class,
                    'destroy',
                ])
                    ->whereNumber('assistant')
                    ->middleware('throttle:20,1')
                    ->name('supervisor-assignments.destroy');
            });

        /*
        |--------------------------------------------------------------------------
        | Permission Audit Logs
        |--------------------------------------------------------------------------
        */

        Route::get('/permission-audit-logs', [
            PermissionAuditLogController::class,
            'index',
        ])
            ->middleware('can:view-permission-audit-logs')
            ->name('permission-audit-logs.index');
    });