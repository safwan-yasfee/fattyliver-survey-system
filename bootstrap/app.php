<?php

use App\Http\Middleware\EnsureActiveAccount;
use App\Http\Middleware\ProtectCompletedVisit;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(

    basePath: dirname(__DIR__)

)

    ->withRouting(

        web: __DIR__ . '/../routes/web.php',

        commands: __DIR__ . '/../routes/console.php',

        health: '/up',

    )

    ->withMiddleware(function (Middleware $middleware): void {
        /*
|--------------------------------------------------------------------------
| Render HTTPS Reverse Proxy
|--------------------------------------------------------------------------
*/

        if (getenv('RENDER') === 'true') {
            $middleware->trustProxies(
                at: '*',
                headers: Request::HEADER_X_FORWARDED_PROTO
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Bangla and English language support
        |--------------------------------------------------------------------------
        */

        $middleware->appendToGroup(

            'web',

            SetLocale::class

        );

        /*
        |--------------------------------------------------------------------------
        | Account security
        |--------------------------------------------------------------------------
        */

        $middleware->appendToGroup(

            'web',

            EnsureActiveAccount::class

        );

        /*
        |--------------------------------------------------------------------------
        | Completed clinical visit protection
        |--------------------------------------------------------------------------
        */

        $middleware->appendToGroup(

            'web',

            ProtectCompletedVisit::class

        );

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        /*
        |--------------------------------------------------------------------------
        | Confidential input protection
        |--------------------------------------------------------------------------
        |
        | Prevent selected sensitive fields from being
        | flashed to the session after validation failure.
        |
        */

        $exceptions->dontFlash([

            // Authentication information
            'current_password',

            'password',

            'password_confirmation',

            'temporary_password',

            'token',
            'otp',
            'otp_code',

            'remember_token',

            'two_factor_secret',

            'two_factor_recovery_codes',

            // Clinical correction information
            'corrected_value',

            'previous_values',

            'corrected_values',

            'correction_reason',

            'rejection_reason',

            // Historical import information
            'confirmation_token',

            'confirm_import',

            'confirm_approval',

            'file',

        ]);

    })

    ->create();