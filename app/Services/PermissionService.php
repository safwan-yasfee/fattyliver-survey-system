<?php

namespace App\Services;

use App\Models\User;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\UserPermission;

class PermissionService
{
    private const SUPPORTED_ROLES = [
        'Admin',
        'Doctor',
        'Assistant',
        'Surveyor',
    ];

    /*
    |--------------------------------------------------------------------------
    | Exclusive Administrator Authority
    |--------------------------------------------------------------------------
    |
    | Only Admin can manage accounts and permission assignments.
    | All other section permissions can be delegated.
    |
    */

    private const ADMIN_CORE_PERMISSIONS = [
        'manage-users',
        'manage-permissions',
        'manage-user-access',
    ];

    /*
    |--------------------------------------------------------------------------
    | Role Eligibility
    |--------------------------------------------------------------------------
    */

    public function roleMayUse(
        string $roleName,
        Permission $permission
    ): bool {

        if (!in_array(
            $roleName,
            self::SUPPORTED_ROLES,
            true
        )) {
            return false;
        }

        if ($this->isAdminCore($permission->name)) {
            return $roleName === 'Admin';
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Dynamic Permission Configuration
    |--------------------------------------------------------------------------
    */

    public function canConfigure(
        string $roleName,
        Permission $permission
    ): bool {

        if (!$this->roleMayUse(
            $roleName,
            $permission
        )) {
            return false;
        }

        // Prevent delegation of administrative authority.

        return !$this->isAdminCore(
            $permission->name
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Core Permissions
    |--------------------------------------------------------------------------
    */

    public function isAdminCore(
        string $name
    ): bool {

        return in_array(
            $name,
            self::ADMIN_CORE_PERMISSIONS,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Effective User Permission
    |--------------------------------------------------------------------------
    */

    public function allows(
        ?User $user,
        string $permissionName
    ): bool {

        // Reject unauthorized or inactive accounts.

        if (
            !$user ||
            !$user->isActive() ||
            $user->requiresPasswordSetup() ||
            !$user->role
        ) {
            return false;
        }

        $permission = Permission::query()
            ->where('name', $permissionName)
            ->first();

        if (!$permission) {
            return false;
        }

        $roleName = $user->role->name;

        if (!$this->roleMayUse(
            $roleName,
            $permission
        )) {
            return false;
        }

        // Essential administration permissions
        // cannot be delegated or removed.

        if ($this->isAdminCore($permissionName)) {
            return $roleName === 'Admin';
        }

        // Individual user permissions take priority.

        $override = UserPermission::query()
            ->where('user_id', $user->id)
            ->where(
                'permission_id',
                $permission->id
            )
            ->first();

        if ($override !== null) {
            return (bool) $override->allowed;
        }

        // Otherwise inherit default role permissions.

        return RolePermission::query()
            ->where('role_id', $user->role_id)
            ->where(
                'permission_id',
                $permission->id
            )
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Check Any Permission
    |--------------------------------------------------------------------------
    */

    public function allowsAny(
        ?User $user,
        array $permissions
    ): bool {

        foreach ($permissions as $permission) {

            if ($this->allows(
                $user,
                $permission
            )) {
                return true;
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Check All Permissions
    |--------------------------------------------------------------------------
    */

    public function allowsAll(
        ?User $user,
        array $permissions
    ): bool {

        foreach ($permissions as $permission) {

            if (!$this->allows(
                $user,
                $permission
            )) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Effective Permission List
    |--------------------------------------------------------------------------
    */

    public function effectivePermissions(
        User $user
    ): array {

        return Permission::query()
            ->pluck('name')
            ->filter(
                fn ($name) =>
                    $this->allows($user, $name)
            )
            ->values()
            ->all();
    }
}