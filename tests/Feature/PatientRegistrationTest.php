<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Prevent tests from modifying the development database.
        if (
            !app()->environment('testing') ||
            config('database.default') !== 'sqlite' ||
            DB::connection()->getDatabaseName() !== ':memory:' ||
            !empty(config('database.connections.sqlite.url'))
        ) {
            throw new \RuntimeException(
                'Patient tests require an isolated SQLite memory database.'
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
    | Create an authorized test user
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
    | Synthetic patient information
    |--------------------------------------------------------------------------
    */

    private function patientData(): array
    {
        return [
            'full_name' => 'Synthetic Test Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
            'phone' => '01700000000',
            'occupation' => 'Test Occupation',
            'education_level' => 'Graduate',
            'address' => 'Fictional Test Address',
            'email' => 'patient@example.test',
            'residence_type' => 'Urban',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Test 1: Admin can register a patient
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_register_patient(): void
    {
        $this->signInAs('Admin');

        $response = $this->post(
            route('patients.store'),
            $this->patientData()
        );

        $response->assertSessionHasNoErrors();

        $response->assertRedirect(
            route('patients.index')
        );

        $this->assertDatabaseHas('patients', [
            'full_name' => 'Synthetic Test Patient',
            'sex' => 'Male',
            'phone' => '+8801700000000',
        ]);

        $this->assertDatabaseCount('patients', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 2: Assistant can register a patient
    |--------------------------------------------------------------------------
    */

    public function test_assistant_can_register_patient(): void
    {
        $this->signInAs('Assistant');

        $this->post(
            route('patients.store'),
            $this->patientData()
        )->assertRedirect(
                route('patients.index')
            );

        $this->assertDatabaseCount('patients', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 3: Doctor cannot register a patient
    |--------------------------------------------------------------------------
    */

    public function test_doctor_cannot_register_patient(): void
    {
        $this->signInAs('Doctor');

        $this->post(
            route('patients.store'),
            $this->patientData()
        )->assertForbidden();

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 4: Guest cannot register a patient
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_register_patient(): void
    {
        $this->post(
            route('patients.store'),
            $this->patientData()
        )->assertRedirect(
                route('login')
            );

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 5: Patient name is required
    |--------------------------------------------------------------------------
    */

    public function test_patient_name_is_required(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['full_name'] = '';

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasErrors('full_name');

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 6: Future birth date is rejected
    |--------------------------------------------------------------------------
    */

    public function test_future_birth_date_is_rejected(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['date_of_birth'] =
            now()->addDay()->toDateString();

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasErrors('date_of_birth');

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 7: Invalid sex value is rejected
    |--------------------------------------------------------------------------
    */

    public function test_invalid_sex_is_rejected(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['sex'] = 'Invalid';

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasErrors('sex');

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 8: Invalid phone number is rejected
    |--------------------------------------------------------------------------
    */

    public function test_invalid_phone_is_rejected(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['phone'] = '12345';

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 9: Invalid patient email is rejected
    |--------------------------------------------------------------------------
    */

    public function test_invalid_email_is_rejected(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['email'] = 'invalid-email';

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasErrors('email');

        $this->assertDatabaseCount('patients', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Test 10: Study code is automatically generated
    |--------------------------------------------------------------------------
    */

    public function test_study_code_is_generated(): void
    {
        $this->signInAs('Admin');

        $data = $this->patientData();

        $data['study_code'] = 'MANUAL-CODE';

        $this->post(
            route('patients.store'),
            $data
        )->assertSessionHasNoErrors();

        $patient = Patient::query()->firstOrFail();

        $this->assertMatchesRegularExpression(
            '/\AFL[0-9]{6}\z/',
            $patient->study_code
        );

        $this->assertNotSame(
            'MANUAL-CODE',
            $patient->study_code
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 11: Study codes are unique
    |--------------------------------------------------------------------------
    */

    public function test_generated_study_codes_are_unique(): void
    {
        $this->signInAs('Admin');

        $first = $this->patientData();

        $second = $this->patientData();

        $second['full_name'] = 'Second Test Patient';

        $second['phone'] = '01800000000';

        $second['email'] = 'second@example.test';

        $this->post(
            route('patients.store'),
            $first
        )->assertSessionHasNoErrors();

        $this->post(
            route('patients.store'),
            $second
        )->assertSessionHasNoErrors();

        $this->assertDatabaseCount('patients', 2);

        $this->assertSame(
            2,
            Patient::query()
                ->distinct()
                ->count('study_code')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 12: Access without OTP is denied
    |--------------------------------------------------------------------------
    */

    public function test_registration_without_otp_is_denied(): void
    {
        $this->signInAs('Admin');

        session()->forget([
            'otp_verified_user_id',
            'otp_verified_at',
        ]);

        $this->post(
            route('patients.store'),
            $this->patientData()
        )->assertRedirect(
                route('login')
            );

        $this->assertDatabaseCount('patients', 0);
    }
}