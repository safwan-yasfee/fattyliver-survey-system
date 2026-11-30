<?php

namespace App\Http\Middleware;

use App\Support\StudyUiAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudyUiRole
{
    public function handle(
        Request $request,
        Closure $next,
        string $ability = 'view'
    ): Response {
        abort_unless(
            StudyUiAccess::allows($request->user(), $ability),
            403
        );

        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'private, no-store'
        );

        $response->headers->set(
            'X-Content-Type-Options',
            'nosniff'
        );

        return $response;
    }
}