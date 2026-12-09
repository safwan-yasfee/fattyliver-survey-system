<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;
use App\Models\Permission;
use App\Models\UserPermission;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientProfileTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Protect the development database.
        if (
            !app()->environment('testing') ||
            config('database.default') !== 'sqlite' ||
            DB::connection()->getDatabaseName() !== ':memory:' ||
            !empty(config('database.connections.sqlite.url'))
        ) {
            throw new \RuntimeException(
                'Tests require an isolated SQLite memory database.'
            );
        }

        $this->assertSame(
            0,
            Artisan::call('migrate', [
                '--force' => true,
            ])
        );

        $this->seed([
            DatabaseSeeder::class,
            PermissionSeeder::class,
            StudyUiPermissionSeeder::class,
            ClinicalPermissionSeeder::class,
        ]);
    }
    /*
    |--------------------------------------------------------------------------
    | Create authenticated test account
    |--------------------------------------------------------------------------
    */

    private function signInAs(string $roleName): User
    {
        $role = Role::query()->firstOrCreate([
            'name' => $roleName,
        ]);

        $user = new User();

        $user->forceFill([
            'name' => 'Automated Test User',
            'email' => strtolower($roleName)
                . '@example.test',
            'password' => Hash::make(
                'TestingOnly!2026'
            ),
            'role_id' => $role->id,
            'is_active' => true,
            'status' => 'active',
            'password_set_at' => now(),
        ]);

        $user->save();

        $this->actingAs($user, 'web');

        $this->withSession([
            'auth_password_fingerprint' =>
                hash(
                    'sha256',
                    $user->getAuthPassword()
                ),

            'otp_verified_user_id' =>
                (int) $user->id,

            'otp_verified_at' =>
                now()->timestamp,

            'locale' => 'en',
        ]);

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | Create synthetic patient
    |--------------------------------------------------------------------------
    */

    private function createPatient(
        array $attributes = []
    ): Patient {

        return Patient::create(array_merge([
            'study_code' =>
                'FL-' . (string) \Illuminate\Support\Str::ulid(),

            'full_name' => 'Synthetic Profile Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
            'phone' => '+8801700000000',
            'occupation' => 'Test Occupation',
            'education_level' => 'Graduate',
            'address' => 'Fictional Test Address',
            'email' => 'patient@example.test',
            'residence_type' => 'Urban',

        ], $attributes));
    }

    /*
    |--------------------------------------------------------------------------
    | Updated patient data
    |--------------------------------------------------------------------------
    */

    private function updatedData(): array
    {
        return [
            'full_name' => 'Updated Test Patient',
            'date_of_birth' => '1986-06-15',
            'sex' => 'Female',
            'phone' => '01800000000',
            'occupation' => 'Updated Occupation',
            'education_level' => 'Graduate',
            'address' => 'Updated Fictional Address',
            'email' => 'updated@example.test',
            'residence_type' => 'Rural',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Test 1: Admin can open patient profile
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_patient_profile(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $this->get(
            route('patients.show', $patient)
        )->assertOk()
            ->assertViewIs('patients.show')
            ->assertViewHas('patient');
    }

    /*
    |--------------------------------------------------------------------------
    | Test 2: Doctor can open patient profile
    |--------------------------------------------------------------------------
    */

    public function test_doctor_can_view_patient_profile(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->get(
            route('patients.show', $patient)
        )->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Test 3: Assistant can open patient profile
    |--------------------------------------------------------------------------
    */

    public function test_assistant_can_view_patient_profile(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $this->get(
            route('patients.show', $patient)
        )->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | Test 4: Admin can open edit page
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_open_edit_page(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $this->get(
            route('patients.edit', $patient)
        )->assertOk()
            ->assertViewIs('patients.edit');
    }

    /*
    |--------------------------------------------------------------------------
    | Test 5: Admin can update patient
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_update_patient(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $this->put(
            route('patients.update', $patient),
            $this->updatedData()
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.show', $patient)
            );

        $this->assertDatabaseHas('patients', [
            'patient_id' => $patient->patient_id,
            'full_name' => 'Updated Test Patient',
            'sex' => 'Female',
            'phone' => '+8801800000000',
            'residence_type' => 'Rural',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 6: Doctor cannot edit patient profile
    |--------------------------------------------------------------------------
    */

    public function test_doctor_cannot_edit_patient(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->get(
            route('patients.edit', $patient)
        )->assertForbidden();

        $this->put(
            route('patients.update', $patient),
            $this->updatedData()
        )->assertForbidden();

        $this->assertSame(
            'Synthetic Profile Patient',
            $patient->fresh()->full_name
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 7: Assistant cannot edit patient profile
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_edit_patient(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $this->get(
            route('patients.edit', $patient)
        )->assertForbidden();

        $this->put(
            route('patients.update', $patient),
            $this->updatedData()
        )->assertForbidden();

        $this->assertSame(
            'Synthetic Profile Patient',
            $patient->fresh()->full_name
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 8: Guest cannot access patient profile
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_view_patient(): void
    {
        $patient = $this->createPatient();

        $this->get(
            route('patients.show', $patient)
        )->assertRedirect(
                route('login')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 9: Study code cannot be changed
    |--------------------------------------------------------------------------
    */

    public function test_study_code_cannot_be_changed(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $originalCode = $patient->study_code;

        $data = $this->updatedData();

        $data['study_code'] = 'UNAUTHORIZED-CODE';

        $this->put(
            route('patients.update', $patient),
            $data
        )->assertSessionHasNoErrors();

        $this->assertSame(
            $originalCode,
            $patient->fresh()->study_code
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 10: Invalid update is rejected
    |--------------------------------------------------------------------------
    */

    public function test_invalid_patient_update_is_rejected(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $data = $this->updatedData();

        $data['full_name'] = '';

        $data['date_of_birth'] =
            now()->addDay()->toDateString();

        $data['phone'] = '12345';

        $this->put(
            route('patients.update', $patient),
            $data
        )->assertSessionHasErrors([
                    'full_name',
                    'date_of_birth',
                    'phone',
                ]);

        $this->assertSame(
            'Synthetic Profile Patient',
            $patient->fresh()->full_name
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 11: Patient search by name
    |--------------------------------------------------------------------------
    */

    public function test_patient_search_by_name(): void
    {
        $this->signInAs('Admin');

        $this->createPatient([
            'full_name' => 'Alpha Synthetic Patient',
        ]);

        $this->createPatient([
            'full_name' => 'Beta Synthetic Patient',
        ]);

        $response = $this->get(
            route('patients.index', [
                'search' => 'Alpha',
            ])
        );

        $response->assertOk();

        $response->assertViewHas(
            'patients',
            fn($patients) =>
                $patients->total() === 1 &&
                $patients->first()->full_name
                === 'Alpha Synthetic Patient'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 12: Patient search by study code
    |--------------------------------------------------------------------------
    */

    public function test_patient_search_by_study_code(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $this->createPatient();

        $response = $this->get(
            route('patients.index', [
                'search' => $patient->study_code,
            ])
        );

        $response->assertOk();

        $response->assertViewHas(
            'patients',
            fn($patients) =>
                $patients->total() === 1 &&
                $patients->first()->patient_id
                === $patient->patient_id
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 13: Patient filter by sex
    |--------------------------------------------------------------------------
    */

    public function test_patient_filter_by_sex(): void
    {
        $this->signInAs('Admin');

        $this->createPatient([
            'sex' => 'Male',
        ]);

        $this->createPatient([
            'sex' => 'Female',
        ]);

        $response = $this->get(
            route('patients.index', [
                'sex' => 'Female',
            ])
        );

        $response->assertOk();

        $response->assertViewHas(
            'patients',
            fn($patients) =>
                $patients->total() === 1 &&
                $patients->first()->sex === 'Female'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 14: Archived patient is excluded from active list
    |--------------------------------------------------------------------------
    */

    public function test_archived_patient_is_hidden_from_active_list(): void
    {
        $this->signInAs('Admin');

        $active = $this->createPatient();

        $archived = $this->createPatient();

        $archived->delete();

        $response = $this->get(
            route('patients.index')
        );

        $response->assertOk();

        $response->assertViewHas(
            'patients',
            fn($patients) =>
                $patients->total() === 1 &&
                $patients->first()->patient_id
                === $active->patient_id
        );

        $this->assertSoftDeleted('patients', [
            'patient_id' => $archived->patient_id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 15: Missing patient returns 404
    |--------------------------------------------------------------------------
    */

    public function test_missing_patient_returns_not_found(): void
    {
        $this->signInAs('Admin');

        $this->get(
            route('patients.show', 999999)
        )->assertNotFound();
    }
    public function test_admin_can_archive_patient(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $this->delete(
            route('patients.destroy', $patient)
        )->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSoftDeleted('patients', [
            'patient_id' => $patient->patient_id,
        ]);
    }
    public function test_assistant_can_archive_patient(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $this->delete(
            route('patients.destroy', $patient)
        )->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSoftDeleted('patients', [
            'patient_id' => $patient->patient_id,
        ]);
    }

    public function test_doctor_cannot_archive_patient(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->delete(
            route('patients.destroy', $patient)
        )->assertForbidden();

        $this->assertDatabaseHas('patients', [
            'patient_id' => $patient->patient_id,
            'deleted_at' => null,
        ]);
    }
    public function test_admin_can_restore_patient(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $patient->delete();

        $this->patch(
            route('patients.restore', [
                'patient' => $patient->patient_id,
            ])
        )->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('patients', [
            'patient_id' => $patient->patient_id,
            'deleted_at' => null,
        ]);
    }
    public function test_assistant_can_restore_patient(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $patient->delete();

        $this->patch(
            route('patients.restore', [
                'patient' => $patient->patient_id,
            ])
        )->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('patients', [
            'patient_id' => $patient->patient_id,
            'deleted_at' => null,
        ]);
    }
    public function test_doctor_cannot_restore_patient(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $patient->delete();

        $this->patch(
            route('patients.restore', [
                'patient' => $patient->patient_id,
            ])
        )->assertForbidden();

        $this->assertSoftDeleted('patients', [
            'patient_id' => $patient->patient_id,
        ]);
    }
    public function test_doctor_cannot_view_archived_patients(): void
    {
        $this->signInAs('Doctor');

        $this->get(
            route('patients.archived')
        )->assertForbidden();
    }
    public function test_individual_permission_denial_blocks_patient_access(): void
    {
        $user = $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $user->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $user->id,
        ]);

        $this->get(
            route('patients.index')
        )->assertForbidden();

        $this->get(
            route('patients.show', $patient)
        )->assertForbidden();
    }
    public function test_granted_permission_allows_doctor_to_edit_patient(): void
    {
        $user = $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $permission = Permission::where(
            'name',
            'manage-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $user->id,
            'permission_id' => $permission->id,
            'allowed' => true,
            'granted_by' => $user->id,
        ]);

        $this->get(
            route('patients.edit', $patient)
        )->assertOk();

        $this->put(
            route('patients.update', $patient),
            $this->updatedData()
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.show', $patient)
            );

        $this->assertDatabaseHas('patients', [
            'patient_id' => $patient->patient_id,
            'full_name' => 'Updated Test Patient',
        ]);
    }
    public function test_admin_can_view_archived_patients(): void
    {
        $this->signInAs('Admin');

        $patient = $this->createPatient();

        $patient->delete();

        $this->get(
            route('patients.archived')
        )->assertOk();
    }
    public function test_assistant_can_view_archived_patients(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $patient->delete();

        $this->get(
            route('patients.archived')
        )->assertOk();
    }
    public function test_surveyor_cannot_open_patient_list(): void
    {
        $this->signInAs('Surveyor');

        $this->get(
            route('patients.index')
        )->assertForbidden();

        $this->assertAuthenticated('web');
    }

    public function test_surveyor_cannot_access_patient_json(): void
    {
        $this->signInAs('Surveyor');

        $patient = $this->createPatient();

        $this->getJson(
            route('patients.show', $patient)
        )->assertForbidden();

        $this->assertAuthenticated('web');
    }
}