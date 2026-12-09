<?php

namespace App\Support;

use App\Models\User;
use App\Services\PermissionService;

final class StudyUiAccess
{
    /*
    |--------------------------------------------------------------------------
    | Get User Role
    |--------------------------------------------------------------------------
    */

    public static function role(?User $user): string
    {
        return strtolower(
            trim((string) $user?->role?->name)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Check Study UI Permission
    |--------------------------------------------------------------------------
    */

    public static function allows(
        ?User $user,
        string $ability
    ): bool {

        if (
            !$user ||
            !$user->isActive() ||
            $user->requiresPasswordSetup()
        ) {
            return false;
        }

        $permission = match ($ability) {

            'admin' => 'manage-users',

            'write' => 'write-study-records',

            'advice' => 'write-study-advice',

            'export' => 'export-study-records',

            'view' => 'view-patient-records',

            default => null,
        };

        if ($permission === null) {
            return false;
        }

        return app(PermissionService::class)
            ->allows($user, $permission);
    }
}