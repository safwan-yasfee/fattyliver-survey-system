<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\ConsentVersion;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class SurveyorWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $surveyor;
    private User $secondSurveyor;
    private User $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->admin = $this->createStaff('Admin', 1);

        $this->surveyor = $this->createStaff(
            'Surveyor', 1
        );

        $this->secondSurveyor = $this->createStaff(
            'Surveyor', 2
        );

        $this->doctor = $this->createStaff('Doctor', 1);
    }

    private function createStaff(
        string $roleName,
        int $number
    ): User {

        $role = Role::where('name', $roleName)
            ->firstOrFail();

        $user = new User();

        $user->forceFill([
            'name' => 'Test ' . $roleName . ' ' . $number,

            'email' => strtolower($roleName)
                . $number . '@example.test',

            'password' => Hash::make('TestingOnly!2026'),

            'role_id' => $role->id,

            'is_active' => true,

            'status' => 'active',

            'approved_at' => now(),

            'password_set_at' => now(),

            'email_verified_at' => now(),

        ])->save();

        return $user;
    }

    private function signInAs(User $user): void
    {
        $this->actingAs($user, 'web');

        $this->withSession([
            'auth_password_fingerprint' =>
                hash('sha256', $user->getAuthPassword()),

            'otp_verified_user_id' => (int) $user->id,

            'otp_verified_at' => now()->timestamp,

            'locale' => 'en',
        ]);
    }

    private function createPatient(): Patient
    {
        $number = Patient::withTrashed()->count() + 1;

        return Patient::create([
            'study_code' => 'FL' . str_pad(
                (string) $number,
                6,
                '0',
                STR_PAD_LEFT
            ),

            'full_name' => 'Synthetic Survey Patient',

            'date_of_birth' => '1985-05-15',

            'sex' => 'Male',

            'phone' => '+8801700000000',

            'occupation' => 'Test Occupation',

            'education_level' => 'Graduate',

            'address' => 'Fictional Test Address',

            'email' => 'patient' . $number
                . '@example.test',

            'residence_type' => 'Urban',
        ]);
    }

    private function assignPatient(
        Patient $patient,
        User $surveyor
    ): void {

        $this->signInAs($this->admin);

        $this->post(
            route('admin.surveyor.assign', $patient),
            ['surveyor_id' => $surveyor->id]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();
    }

    private function recordConsent(
        Patient $patient,
        bool $withdrawn = false
    ): void {

        $version = ConsentVersion::create([
            'version_code' => 'TEST-V'
                . (ConsentVersion::count() + 1),

            'title' => 'Synthetic Research Consent',

            'effective_date' =>
                now()->subDays(30)->toDateString(),

            'is_active' => true,

            'notes' => 'Automated test version',
        ]);

        $consent = $patient->consents()->make([
            'consent_version_id' => $version->id,

            'signed_at' => now()->subDay(),

            'notes' => 'Synthetic test consent',
        ]);

        $consent->recorded_by = $this->admin->id;

        if ($withdrawn) {

            $consent->withdrawn_at = now();

            $consent->withdrawn_by = $this->admin->id;

            $consent->withdrawal_reason =
                'Automated withdrawal test';
        }

        $consent->save();
    }

    private function surveyData(): array
    {
        return [
            'survey_date' => now()->toDateString(),

            'physical_activity' =>
                'Walking thirty minutes daily',

            'dietary_habits' =>
                'Balanced synthetic diet information',

            'smoking_history' => 'Never smoked',

            'remarks' => 'Synthetic survey remarks',
        ];
    }

    // Test 01: Fresh installation permissions.

    public function test_surveyor_permissions_are_seeded(): void
    {
        $permissions = DB::table('role_permissions')
            ->join(
                'permissions',
                'role_permissions.permission_id',
                '=',
                'permissions.id'
            )
            ->where(
                'role_permissions.role_id',
                $this->surveyor->role_id
            )
            ->pluck('permissions.name')
            ->all();

        foreach ([
            'view-survey-dashboard',
            'view-assigned-patients',
            'collect-survey-data',
            'submit-survey-data',
        ] as $permission) {

            $this->assertContains(
                $permission,
                $permissions
            );
        }
    }

    // Test 02: Admin assigns a patient.

    public function test_admin_can_assign_patient(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient(
            $patient,
            $this->surveyor
        );

        $this->assertDatabaseHas(
            'surveyor_patient_assignments',
            [
                'patient_id' => $patient->getKey(),
                'surveyor_id' => $this->surveyor->id,
                'assigned_by' => $this->admin->id,
                'revoked_at' => null,
            ]
        );
    }

    // Test 03: Admin reassigns a patient.

    public function test_admin_can_reassign_patient(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient($patient, $this->surveyor);

        $this->assignPatient(
            $patient,
            $this->secondSurveyor
        );

        $this->assertDatabaseCount(
            'surveyor_patient_assignments', 1
        );

        $this->assertDatabaseHas(
            'surveyor_patient_assignments',
            [
                'patient_id' => $patient->getKey(),

                'surveyor_id' =>
                    $this->secondSurveyor->id,

                'revoked_at' => null,
            ]
        );

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertNotFound();

        $this->signInAs($this->secondSurveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertOk();
    }

    // Test 04: Admin revokes patient assignment.

    public function test_admin_can_revoke_assignment(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient($patient, $this->surveyor);

        $this->delete(
            route('admin.surveyor.revoke', $patient)
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $assignment = DB::table(
            'surveyor_patient_assignments'
        )
            ->where('patient_id', $patient->getKey())
            ->first();

        $this->assertNotNull($assignment->revoked_at);

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertNotFound();
    }

    // Test 05: Assigned patients appear on dashboard.

    public function test_surveyor_sees_only_assigned_patients(): void
    {
        $assigned = $this->createPatient();

        $unassigned = $this->createPatient();

        $this->assignPatient($assigned, $this->surveyor);

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.dashboard'))
            ->assertOk()
            ->assertSee($assigned->study_code)
            ->assertDontSee($unassigned->study_code);
    }

    // Test 06: Unassigned patient access is denied.

    public function test_unassigned_patient_access_is_denied(): void
    {
        $patient = $this->createPatient();

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertNotFound();

        $this->post(
            route('surveyor.store', $patient),
            $this->surveyData()
        )->assertNotFound();

        $this->assertDatabaseCount(
            'survey_submissions', 0
        );
    }

    // Test 07: Consent is required.

    public function test_survey_without_consent_is_denied(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertOk()
            ->assertViewHas('canCollect', false);

        $this->post(
            route('surveyor.store', $patient),
            $this->surveyData()
        )->assertSessionHasErrors('survey');

        $this->assertDatabaseCount(
            'survey_submissions', 0
        );
    }

    // Test 08: Withdrawn consent prevents collection.

    public function test_withdrawn_consent_blocks_submission(): void
    {
        $patient = $this->createPatient();

        $this->recordConsent($patient, true);

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertOk()
            ->assertViewHas('canCollect', false);

        $this->post(
            route('surveyor.store', $patient),
            $this->surveyData()
        )->assertSessionHasErrors('survey');

        $this->assertDatabaseCount(
            'survey_submissions', 0
        );
    }

    // Test 09: Valid survey submission.

    public function test_survey_with_active_consent_can_be_submitted(): void
    {
        $patient = $this->createPatient();

        $this->recordConsent($patient);

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.show', $patient))
            ->assertOk()
            ->assertViewHas('canCollect', true);

        $this->post(
            route('surveyor.store', $patient),
            $this->surveyData()
        )
            ->assertRedirect(route('surveyor.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas(
            'survey_submissions',
            [
                'patient_id' => $patient->getKey(),

                'surveyor_id' => $this->surveyor->id,
            ]
        );
    }

    // Test 10: Encryption of sensitive survey responses.

    public function test_survey_responses_are_encrypted(): void
    {
        $patient = $this->createPatient();

        $this->recordConsent($patient);

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $data = $this->surveyData();

        $this->post(
            route('surveyor.store', $patient),
            $data
        )->assertSessionHasNoErrors();

        $submission = DB::table('survey_submissions')
            ->where('patient_id', $patient->getKey())
            ->first();

        $this->assertNotNull($submission);

        foreach ([
            'physical_activity',
            'dietary_habits',
            'smoking_history',
            'remarks',
        ] as $field) {

            $this->assertNotSame(
                $data[$field],
                $submission->{$field}
            );

            $this->assertSame(
                $data[$field],

                Crypt::decryptString(
                    $submission->{$field}
                )
            );
        }
    }

    // Test 11: Admin can review survey submissions.

    public function test_admin_can_review_submitted_surveys(): void
    {
        $patient = $this->createPatient();

        $this->recordConsent($patient);

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $data = $this->surveyData();

        $this->post(
            route('surveyor.store', $patient),
            $data
        )->assertSessionHasNoErrors();

        $this->signInAs($this->admin);

        $this->get(route('admin.surveyor.submissions'))
            ->assertOk()
            ->assertSee($patient->study_code)
            ->assertSee($data['physical_activity'])
            ->assertSee($data['dietary_habits']);
    }

    // Test 12: Surveyors cannot manage assignments.

    public function test_surveyor_cannot_manage_assignments(): void
    {
        $patient = $this->createPatient();

        $this->signInAs($this->surveyor);

        $this->get(route('admin.surveyor.assignments'))
            ->assertForbidden();

        $this->post(
            route('admin.surveyor.assign', $patient),
            ['surveyor_id' => $this->surveyor->id]
        )->assertForbidden();

        $this->delete(
            route('admin.surveyor.revoke', $patient)
        )->assertForbidden();

        $this->get(route('admin.surveyor.submissions'))
            ->assertForbidden();
    }

    // Test 13: Surveyors cannot access clinical records.

    public function test_surveyor_cannot_access_clinical_records(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $this->get('/patients')->assertForbidden();

        $this->get('/patients/' . $patient->getKey())
            ->assertForbidden();
    }

    // Test 14: Archived patients cannot be accessed.

    public function test_archived_patient_access_is_denied(): void
    {
        $patient = $this->createPatient();

        $this->assignPatient($patient, $this->surveyor);

        $patient->delete();

        $this->signInAs($this->surveyor);

        $this->get(route('surveyor.dashboard'))
            ->assertOk()
            ->assertDontSee($patient->study_code);

        $this->get(route('surveyor.show', $patient))
            ->assertNotFound();

        $this->post(
            route('surveyor.store', $patient),
            $this->surveyData()
        )->assertNotFound();
    }

    // Test 15: Doctors cannot enter Surveyor workspace.

    public function test_doctor_cannot_access_surveyor_workspace(): void
    {
        $this->signInAs($this->doctor);

        $this->get(route('surveyor.dashboard'))
            ->assertForbidden();
    }

    // Test 16: Survey date validation.

    public function test_future_survey_date_is_rejected(): void
    {
        $patient = $this->createPatient();

        $this->recordConsent($patient);

        $this->assignPatient($patient, $this->surveyor);

        $this->signInAs($this->surveyor);

        $data = $this->surveyData();

        $data['survey_date'] =
            now()->addDay()->toDateString();

        $this->post(
            route('surveyor.store', $patient),
            $data
        )->assertSessionHasErrors('survey_date');

        $this->assertDatabaseCount(
            'survey_submissions', 0
        );
    }
}
