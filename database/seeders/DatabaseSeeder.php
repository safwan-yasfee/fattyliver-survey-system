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
        foreach (['Admin', 'Doctor', 'Assistant', 'Surveyor',] as $role) {
            Role::firstOrCreate([
                'name' => $role,
            ]);
        }

        // Initialize laboratory test definitions.
        $this->call([
            LabTestSeeder::class,
        ]);
    }
}