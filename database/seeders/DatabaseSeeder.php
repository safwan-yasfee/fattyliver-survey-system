<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Initialize application roles.
        foreach ([
            'Admin',
            'Doctor',
            'Assistant',
            'Surveyor',
        ] as $role) {

            Role::firstOrCreate([
                'name' => $role,
            ]);
        }

        // Initialize permissions and laboratory definitions.
        $this->call([
            PermissionSeeder::class,
            StudyUiPermissionSeeder::class,
            ClinicalPermissionSeeder::class,
            LabTestSeeder::class,
        ]);
    }
}