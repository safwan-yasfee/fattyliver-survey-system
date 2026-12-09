<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClinicalPermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $definitions = [

                'edit-medical-history' => [
                    'Edit Medical History',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'edit-lifestyle-profile' => [
                    'Edit Lifestyle Profile',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'schedule-visits' => [
                    'Schedule Visits',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'record-visit-data' => [
                    'Record Visit Data',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'complete-visits' => [
                    'Complete Clinical Visits',
                    ['Doctor'],
                ],

                'reschedule-visits' => [
                    'Reschedule Visits',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'manage-lab-results' => [
                    'Manage Laboratory Results',
                    ['Admin', 'Doctor'],
                ],

                'manage-imaging-results' => [
                    'Manage Imaging Results',
                    ['Admin', 'Doctor'],
                ],

                'manage-fibrosis-scores' => [
                    'Manage Fibrosis Scores',
                    ['Doctor'],
                ],

                'manage-safety-assessments' => [
                    'Manage Safety Assessments',
                    ['Doctor'],
                ],

                'manage-treatment' => [
                    'Manage Clinical Treatment',
                    ['Doctor'],
                ],

                'record-adherence' => [
                    'Record Medication Adherence',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'record-adverse-events' => [
                    'Record Adverse Events',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'manage-counselling' => [
                    'Manage Diet and Exercise Counselling',
                    ['Doctor'],
                ],

                'manage-follow-ups' => [
                    'Manage Follow-up Records',
                    ['Admin', 'Doctor', 'Assistant'],
                ],

                'manage-clinical-alerts' => [
                    'Manage Clinical Alerts',
                    ['Doctor'],
                ],

                'approve-visit-revisions' => [
                    'Approve Clinical Visit Revisions',
                    ['Admin'],
                ],

                'import-historical-data' => [
                    'Import Historical Patient Data',
                    ['Admin'],
                ],
            ];

            foreach ($definitions as $name => $definition) {

                [$displayName, $allowedRoles] = $definition;

                $permission = Permission::query()
                    ->where('name', $name)
                    ->first();

                // Preserve existing permission configurations.

                if ($permission !== null) {
                    continue;
                }

                $permission = Permission::create([

                    'name' => $name,

                    'display_name' => $displayName,

                    'module' => 'Clinical',

                    'description' => null,

                    'is_protected' => true,
                ]);

                $roles = Role::query()
                    ->whereIn('name', $allowedRoles)
                    ->get();

                foreach ($roles as $role) {

                    $role->permissions()
                        ->syncWithoutDetaching([
                            $permission->id,
                        ]);
                }
            }
        });
    }
}