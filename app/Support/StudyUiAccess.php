<?php

namespace App\Support;

use App\Models\User;

final class StudyUiAccess
{
    public static function role(?User $user): string
    {
        return strtolower(trim((string) $user?->role?->name));
    }

    public static function allows(
        ?User $user,
        string $ability
    ): bool {
        if (
            ! $user ||
            (int) $user->is_active !== 1 ||
            $user->status !== 'active'
        ) {
            return false;
        }

        $roles = match ($ability) {
            'admin' => ['admin'],
            'write' => ['admin', 'assistant'],
            'advice', 'export' => ['admin', 'doctor'],
            'view' => ['admin', 'doctor', 'assistant'],
            default => [],
        };

        return in_array(self::role($user), $roles, true);
    }
}