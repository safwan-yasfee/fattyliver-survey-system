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
    | Supported Roles
    |--------------------------------------------------------------------------
    */

    private const SUPPORTED_ROLES = [
        'Admin',
        'Doctor',
        'Assistant',
        'Surveyor',
    ];

    /*
    |--------------------------------------------------------------------------
    | Surveyor Permissions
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
    | Essential Administrator Permissions
    |--------------------------------------------------------------------------
    */

    private const ADMIN_CORE_PERMISSIONS = [
        'manage-users',
        'manage-permissions',
        'manage-user-access',
    ];

    /*
    |--------------------------------------------------------------------------
    | Locked System Permissions
    |--------------------------------------------------------------------------
    */

    private const LOCKED_PERMISSIONS = [
        'manage-users',
        'manage-permissions',
        'manage-user-access',
        'assign-supervisors',
        'view-audit-logs',
        'view-permission-audit-logs',
        'approve-visit-revisions',
        'import-historical-data',
    ];

    /*
    |--------------------------------------------------------------------------
    | Role Eligibility
    |--------------------------------------------------------------------------
    |
    | These rules define which roles may receive a permission.
    | They do not automatically grant access.
    |
    */

    private const PROTECTED_ROLES = [

        // Survey management

        'view-survey-dashboard' => [
            'Surveyor',
        ],

        'view-assigned-patients' => [
            'Surveyor',
        ],

        'collect-survey-data' => [
            'Surveyor',
        ],

        'submit-survey-data' => [
            'Surveyor',
        ],

        // Clinical data entry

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

        'reschedule-visits' => [
            'Admin',
            'Doctor',
            'Assistant',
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

        'manage-follow-ups' => [
            'Admin',
            'Doctor',
            'Assistant',
        ],

        // Laboratory and imaging

        'manage-lab-results' => [
            'Admin',
            'Doctor',
        ],

        'manage-imaging-results' => [
            'Admin',
            'Doctor',
        ],

        // Doctor-specific clinical responsibilities

        'complete-visits' => [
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

        'manage-counselling' => [
            'Doctor',
        ],

        'manage-clinical-alerts' => [
            'Doctor',
        ],

        'write-doctor-suggestion' => [
            'Doctor',
        ],

        // Study management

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

        // Consent and eligibility

        'review-patient-eligibility' => [
            'Admin',
            'Doctor',
        ],

        'record-patient-consent' => [
            'Admin',
            'Doctor',
        ],

        // System administration

        'approve-visit-revisions' => [
            'Admin',
        ],

        'import-historical-data' => [
            'Admin',
        ],

        'manage-users' => [
            'Admin',
        ],

        'manage-permissions' => [
            'Admin',
        ],

        'manage-user-access' => [
            'Admin',
        ],

        'assign-supervisors' => [
            'Admin',
        ],

        'view-audit-logs' => [
            'Admin',
        ],

        'view-permission-audit-logs' => [
            'Admin',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | All Configurable Section Permissions
    |--------------------------------------------------------------------------
    */

    private const CONFIGURABLE_OPERATIONS = [

        // Patient management

        'view-patient-records',
        'create-patients',
        'manage-patient-records',
        'archive-patients',

        // Clinical records

        'edit-medical-history',
        'edit-lifestyle-profile',
        'schedule-visits',
        'record-visit-data',
        'complete-visits',
        'reschedule-visits',

        // Laboratory and imaging

        'manage-lab-results',
        'manage-imaging-results',
        'manage-fibrosis-scores',

        // Treatment and safety

        'manage-safety-assessments',
        'manage-treatment',
        'record-adherence',
        'record-adverse-events',
        'manage-counselling',
        'manage-clinical-alerts',

        // Follow-up management

        'manage-follow-ups',

        // Study and research

        'write-study-records',
        'write-study-advice',
        'export-study-records',

        // Eligibility and consent

        'review-patient-eligibility',
        'record-patient-consent',

        // Doctor suggestions

        'write-doctor-suggestion',

        // Survey management

        'collect-survey-data',
        'submit-survey-data',
    ];

    /*
    |--------------------------------------------------------------------------
    | Check Role Eligibility
    |--------------------------------------------------------------------------
    */

    public function roleMayUse(
        string $roleName,
        Permission $permission
    ): bool {

        if (
            !in_array(
                $roleName,
                self::SUPPORTED_ROLES,
                true
            )
        ) {
            return false;
        }

        $name = $permission->name;

        // Preserve Surveyor patient-data boundaries.
        // Dedicated registration must be integrated separately.

        if (
            $roleName === 'Surveyor' &&
            !in_array(
                $name,
                [
                    ...self::SURVEYOR_PERMISSIONS,
                    'create-patients',
                ],
                true
            )
        ) {
            return false;
        }

        // Survey permissions belong only to Surveyors.

        if (
            $roleName !== 'Surveyor' &&
            in_array(
                $name,
                self::SURVEYOR_PERMISSIONS,
                true
            )
        ) {
            return false;
        }

        // Enforce clinical and administrative eligibility.

        if (
            $permission->is_protected ||
            isset(self::PROTECTED_ROLES[$name])
        ) {
            return in_array(
                $roleName,
                self::PROTECTED_ROLES[$name] ?? [],
                true
            );
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Check Whether Admin Can Configure a Permission
    |--------------------------------------------------------------------------
    */

    public function canConfigure(
        string $roleName,
        Permission $permission
    ): bool {

        // Reject permissions outside role eligibility.

        if (
            !$this->roleMayUse(
                $roleName,
                $permission
            )
        ) {
            return false;
        }

        $name = $permission->name;

        // Never delegate essential system administration.

        if (
            in_array(
                $name,
                self::LOCKED_PERMISSIONS,
                true
            )
        ) {
            return false;
        }

        // Preserve essential Admin patient access.

        if (
            $roleName === 'Admin' &&
            in_array($name, [
                'view-patient-records',
                'manage-patient-records',
            ], true)
        ) {
            return false;
        }

        // Preserve the Surveyor workspace and assigned-patient access.

        if (
            $roleName === 'Surveyor' &&
            in_array($name, [
                'view-survey-dashboard',
                'view-assigned-patients',
            ], true)
        ) {
            return false;
        }

        // Allow all approved section permissions.

        return in_array(
            $name,
            self::CONFIGURABLE_OPERATIONS,
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Essential Admin Control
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

        // 1. Validate account.

        if (
            !$user ||
            !$user->isActive() ||
            $user->requiresPasswordSetup() ||
            !$user->role
        ) {
            return false;
        }

        // 2. Find permission definition.

        $permission = Permission::query()
            ->where('name', $permissionName)
            ->first();

        if (!$permission) {
            return false;
        }

        $roleName = $user->role->name;

        // 3. Enforce role eligibility.

        if (
            !$this->roleMayUse(
                $roleName,
                $permission
            )
        ) {
            return false;
        }

        // 4. Protect essential Admin control.

        if (
            $roleName === 'Admin' &&
            $this->isAdminCore($permissionName)
        ) {
            return true;
        }

        // 5. Check eligible individual user overrides.

        // 5. Enforce individual permission overrides.

        $override = UserPermission::query()
            ->where('user_id', $user->id)
            ->where('permission_id', $permission->id)
            ->first();

        if ($override !== null) {

            // Always respect an existing individual denial.

            if (!$override->allowed) {
                return false;
            }

            // Additional grants must comply with configuration policy.

            if ($this->canConfigure($roleName, $permission)) {
                return true;
            }
        }

        // 6. Inherit default role permission.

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

            if (
                $this->allows(
                    $user,
                    $permission
                )
            ) {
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

            if (
                !$this->allows(
                    $user,
                    $permission
                )
            ) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Effective Permissions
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