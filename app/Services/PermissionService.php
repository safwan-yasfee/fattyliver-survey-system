<?php

namespace App\Services;

use App\Models\User;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\UserPermission;

class PermissionService
{
    /*
    |--------------------------------------------------------------------------
    | Surveyor Permission Boundary
    |--------------------------------------------------------------------------
    */

    private const SURVEYOR_PERMISSIONS = [
        'view-survey-dashboard',
        'view-assigned-patients',
        'collect-survey-data',
        'submit-survey-data',
    ];

    /*
    |--------------------------------------------------------------------------
    | Protected Permission Restrictions
    |--------------------------------------------------------------------------
    */

    private const PROTECTED_ROLES = [
        'view-survey-dashboard' => ['Surveyor'],

        'view-assigned-patients' => ['Surveyor'],

        'collect-survey-data' => ['Surveyor'],

        'submit-survey-data' => ['Surveyor'],

        'edit-medical-history' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],





        'edit-lifestyle-profile' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'schedule-visits' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'record-visit-data' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'complete-visits' => [
            'Doctor',
        ],

        'reschedule-visits' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'manage-lab-results' => [
            'Admin',
            'Doctor',
        ],

        'manage-imaging-results' => [
            'Admin',
            'Doctor',
        ],

        'manage-fibrosis-scores' => [
            'Doctor',
        ],

        'manage-safety-assessments' => [
            'Doctor',
        ],

        'manage-treatment' => [
            'Doctor',
        ],

        'record-adherence' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'record-adverse-events' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'manage-counselling' => [
            'Doctor',
        ],

        'manage-follow-ups' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'manage-clinical-alerts' => [
            'Doctor',
        ],

        'approve-visit-revisions' => [
            'Admin',
        ],

        'import-historical-data' => [
            'Admin',
        ],
        'write-study-records' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        'write-study-advice' => [
            'Admin',
            'Doctor',
        ],

        'export-study-records' => [
            'Admin',
            'Doctor',
        ],



        'manage-users' => ['Admin'],

        'manage-permissions' => ['Admin'],

        'manage-user-access' => ['Admin'],

        'assign-supervisors' => ['Admin'],

        'view-audit-logs' => ['Admin'],

        'view-permission-audit-logs' => ['Admin'],

        'review-patient-eligibility' => [
            'Admin',
            'Doctor',
        ],

        'record-patient-consent' => [
            'Admin',
            'Doctor',
        ],

        'write-doctor-suggestion' => [
            'Doctor',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Check User Permission
    |--------------------------------------------------------------------------
    */

    public function allows(
        ?User $user,
        string $permissionName
    ): bool {

        // 1. Validate user account.

        if (
            !$user ||
            !$user->isActive() ||
            $user->requiresPasswordSetup() ||
            !$user->role
        ) {
            return false;
        }

        // 2. Enforce role boundaries.

        $roleName = $user->role->name;

        if (
            !in_array($roleName, [
                'Admin',
                'Doctor',
                'Assistant',
                'Surveyor',
            ], true)
        ) {
            return false;
        }

        // Restrict Surveyors to survey permissions.

        if (
            $roleName === 'Surveyor' &&
            !in_array(
                $permissionName,
                self::SURVEYOR_PERMISSIONS,
                true
            )
        ) {
            return false;
        }

        // Reserve survey permissions for Surveyors.

        if (
            $roleName !== 'Surveyor' &&
            in_array(
                $permissionName,
                self::SURVEYOR_PERMISSIONS,
                true
            )
        ) {
            return false;
        }

        // 3. Find permission definition.

        $permission = Permission::query()
            ->where('name', $permissionName)
            ->first();

        if (!$permission) {
            return false;
        }

        // 4. Check protected permission restrictions.

        if (
            $permission->is_protected ||
            isset(self::PROTECTED_ROLES[$permissionName])
        ) {

            $allowedRoles =
                self::PROTECTED_ROLES[$permissionName]
                ?? [];

            if (
                !in_array(
                    $roleName,
                    $allowedRoles,
                    true
                )
            ) {
                return false;
            }
        }

        // 5. Preserve essential Admin control.

        if (
            $user->hasRole('Admin') &&
            in_array($permissionName, [
                'manage-users',
                'manage-permissions',
                'manage-user-access',
            ], true)
        ) {
            return true;
        }

        // 6. Check individual user permission.

        $override = UserPermission::query()
            ->where('user_id', $user->id)
            ->where('permission_id', $permission->id)
            ->first();

        if ($override !== null) {
            return (bool) $override->allowed;
        }

        // 7. Check default role permission.

        return RolePermission::query()
            ->where('role_id', $user->role_id)
            ->where('permission_id', $permission->id)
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

            if ($this->allows($user, $permission)) {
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

            if (!$this->allows($user, $permission)) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Effective User Permissions
    |--------------------------------------------------------------------------
    */

    public function effectivePermissions(
        User $user
    ): array {

        return Permission::query()
            ->pluck('name')
            ->filter(
                fn($name) =>
                    $this->allows($user, $name)
            )
            ->values()
            ->all();
    }
}