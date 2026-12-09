<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. Define system permissions.

            $permissions = [

                // Patient Management

                ['view-patient-records', 'View Patient Records', 'Patient', false],

                ['create-patients', 'Register Patients', 'Patient', false],

                ['manage-patient-records', 'Manage Patient Records', 'Patient', false],

                ['archive-patients', 'Archive Patients', 'Patient', false],

                // Clinical Management

                ['review-patient-eligibility', 'Review Patient Eligibility', 'Clinical', true],

                ['record-patient-consent', 'Record Patient Consent', 'Clinical', true],

                ['write-doctor-suggestion', 'Write Doctor Suggestions', 'Clinical', true],

                // Administration

                ['manage-users', 'Manage User Accounts', 'Administration', true],

                ['manage-permissions', 'Manage Roles and Permissions', 'Administration', true],

                ['manage-user-access', 'Manage Individual User Access', 'Administration', true],

                ['assign-supervisors', 'Assign Supervisors', 'Administration', true],

                ['view-audit-logs', 'View Audit Logs', 'Administration', true],

                ['view-permission-audit-logs', 'View Permission Audit Logs', 'Administration', true],

                // Survey Management

                ['view-survey-dashboard', 'View Survey Dashboard', 'Survey', false],

                ['view-assigned-patients', 'View Assigned Patients', 'Survey', false],

                ['collect-survey-data', 'Collect Survey Data', 'Survey', false],

                ['submit-survey-data', 'Submit Survey Data', 'Survey', false],

            ];

            // 2. Create permission definitions.

            foreach ($permissions as $item) {

                Permission::firstOrCreate(
                    ['name' => $item[0]],
                    [
                        'display_name' => $item[1],
                        'module' => $item[2],
                        'is_protected' => $item[3],
                    ]
                );
            }

            // 3. Define initial role permissions.

            $rolePermissions = [

                'Admin' => [
                    'view-patient-records',
                    'create-patients',
                    'manage-patient-records',
                    'archive-patients',
                    'review-patient-eligibility',
                    'record-patient-consent',
                    'manage-users',
                    'manage-permissions',
                    'manage-user-access',
                    'assign-supervisors',
                    'view-audit-logs',
                    'view-permission-audit-logs',
                ],

                'Doctor' => [
                    'view-patient-records',
                    'review-patient-eligibility',
                    'record-patient-consent',
                    'write-doctor-suggestion',
                ],

                'Assistant' => [
                    'view-patient-records',
                    'create-patients',
                    'archive-patients',
                ],

                'Surveyor' => [
                    'view-survey-dashboard',
                    'view-assigned-patients',
                    'collect-survey-data',
                    'submit-survey-data',
                ],
            ];

            // 4. Assign initial permissions.
            // Skip roles that already have permission records.

            foreach ($rolePermissions as $roleName => $names) {

                $role = Role::where(
                    'name',
                    $roleName
                )->firstOrFail();

                if ($role->permissions()->exists()) {
                    continue;
                }

                $permissionIds = Permission::whereIn(
                    'name',
                    $names
                )->pluck('id');

                $role->permissions()->syncWithoutDetaching(
                    $permissionIds
                );
            }
        });
    }
}