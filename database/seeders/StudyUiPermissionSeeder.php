<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudyUiPermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $definitions = [

                'write-study-records' => [
                    'display_name' => 'Write Study Records',
                    'roles' => ['Admin', 'Assistant'],
                ],

                'write-study-advice' => [
                    'display_name' => 'Write Study Advice',
                    'roles' => ['Admin', 'Doctor'],
                ],

                'export-study-records' => [
                    'display_name' => 'Export Study Records',
                    'roles' => ['Admin', 'Doctor'],
                ],

            ];

            foreach ($definitions as $name => $data) {

                $permission = Permission::query()
                    ->where('name', $name)
                    ->first();

                // Do not restore permissions that were
                // deliberately revoked later.

                if ($permission) {
                    continue;
                }

                $permission = Permission::create([
                    'name' => $name,
                    'display_name' => $data['display_name'],
                    'module' => 'Study',
                    'is_protected' => true,
                ]);

                $roles = Role::whereIn(
                    'name',
                    $data['roles']
                )->get();

                foreach ($roles as $role) {

                    $role->permissions()
                        ->syncWithoutDetaching([
                            $permission->id
                        ]);
                }
            }
        });
    }
}