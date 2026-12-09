<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\VisitRevision;
use App\Models\Role;
use App\Models\User;
use App\Models\StudyAuditLog;
use App\Models\Permission;
use App\Models\UserPermission;
use Illuminate\Support\Facades\Crypt;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use PHPUnit\Framework\Attributes\DataProvider;

use Tests\TestCase;

class VisitRevisionTest extends TestCase
{
    use RefreshDatabase;

    private array $users = [];

    /*
    |--------------------------------------------------------------------------
    | Database Safety
    |--------------------------------------------------------------------------
    */

    protected function beforeRefreshingDatabase(): void
    {
        if (
            !app()->environment('testing') ||
            config('database.default') !== 'sqlite' ||
            config('database.connections.sqlite.database') !== ':memory:' ||
            !empty(config('database.connections.sqlite.url'))
        ) {
            throw new \RuntimeException(
                'Unsafe testing database. Testing stopped.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DatabaseSeeder::class,
            PermissionSeeder::class,
            StudyUiPermissionSeeder::class,
            ClinicalPermissionSeeder::class,
        ]);

        foreach (['Admin', 'Doctor', 'Assistant'] as $role) {
            $this->users[$role] = $this->createStaff($role);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Authentication Helpers
    |--------------------------------------------------------------------------
    */

    private function createStaff(string $roleName): User
    {
        $role = Role::where('name', $roleName)
            ->firstOrFail();

        $user = new User();

        $user->forceFill([
            'name' => 'Test ' . $roleName,
            'email' => strtolower($roleName) . '@example.test',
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

    private function signInAs(string $role): User
    {
        $user = $this->users[$role];

        $this->actingAs($user, 'web');

        $this->withSession([
            'auth_password_fingerprint' =>
                hash('sha256', $user->getAuthPassword()),

            'otp_verified_user_id' => (int) $user->id,

            'otp_verified_at' => now()->timestamp,

            'locale' => 'en',
        ]);

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | Synthetic Patient
    |--------------------------------------------------------------------------
    */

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

            'full_name' => 'Synthetic Revision Patient ' . $number,

            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
            'phone' => '+8801700000000',
            'occupation' => 'Test Occupation',
            'education_level' => 'Graduate',
            'address' => 'Fictional Test Address',
            'email' => 'patient' . $number . '@example.test',
            'residence_type' => 'Urban',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical Visit Fixture
    |--------------------------------------------------------------------------
    */

    private function createVisit(
        Patient $patient,
        bool $completed = true
    ): Visit {

        $this->signInAs('Doctor');

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => now()->toDateString(),
            'visited_at' => null,
        ]);

        $this->put(
            route('patients.visits.vitals.update', [
                $patient,
                $visit,
            ]),
            [
                'weight_kg' => 75,
                'height_cm' => 170,
                'waist_cm' => 90,
                'systolic_bp' => 120,
                'diastolic_bp' => 80,
                'heart_rate' => 72,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        if ($completed) {
            $visit->update([
                'visited_at' => now(),
            ]);
        }

        return $visit->fresh();
    }

    /*
    |--------------------------------------------------------------------------
    | Revision Helpers
    |--------------------------------------------------------------------------
    */

    private function revisionData(
        array $attributes = []
    ): array {
        return array_merge([
            'field' => 'weight_kg',
            'corrected_value' => 72,
            'correction_reason' =>
                'Synthetic correction of recorded weight.',
        ], $attributes);
    }

    private function requestRevision(
        Patient $patient,
        Visit $visit,
        array $attributes = []
    ): VisitRevision {

        $this->signInAs('Doctor');

        $this->post(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData($attributes)
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.visits.revisions.index', [
                    $patient,
                    $visit,
                ])
            );

        return VisitRevision::where(
            'visit_id',
            $visit->getKey()
        )->latest('id')
            ->firstOrFail();
    }

    private function assertRevisionAudit(
        VisitRevision $revision,
        User $user,
        string $action
    ): void {

        $log = StudyAuditLog::where(
            'action',
            $action
        )->where(
                'subject_type',
                'VisitRevision'
            )->where(
                'subject_id',
                (string) $revision->id
            )->firstOrFail();

        $this->assertEquals(
            $user->id,
            $log->user_id
        );

        $this->assertNotNull(
            $log->created_at
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Role Providers
    |--------------------------------------------------------------------------
    */

    public static function reviewerRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Doctor' => ['Doctor'],
        ];
    }

    public static function restrictedRequesterRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Assistant' => ['Assistant'],
        ];
    }

    public static function restrictedReviewerRoles(): array
    {
        return [
            'Doctor' => ['Doctor'],
            'Assistant' => ['Assistant'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Test A: Revision History
    |--------------------------------------------------------------------------
    */

    #[DataProvider('reviewerRoles')]
    public function test_authorized_staff_can_view_revision_history(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $this->signInAs($role);

        $response = $this->get(
            route('patients.visits.revisions.index', [
                $patient,
                $visit,
            ])
        );

        $response->assertOk()
            ->assertViewIs('patients.revisions')
            ->assertViewHas('patient')
            ->assertViewHas('studyVisit')
            ->assertViewHas('revisions')
            ->assertViewHas('fields');

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $this->assertTrue(
            $revision->fresh()->isPending()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test B: Doctor Requests Correction
    |--------------------------------------------------------------------------
    */

    public function test_doctor_can_request_revision_without_changing_vitals(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        $originalVisit =
            $visit->fresh()->getAttributes();

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $this->assertTrue(
            $revision->isPending()
        );

        $this->assertSame(
            'VisitVital',
            $revision->subject_type
        );

        $this->assertEquals(
            $visit->getKey(),
            $revision->visit_id
        );

        $this->assertEquals(
            $this->users['Doctor']->id,
            $revision->requested_by
        );

        $this->assertSame(
            ['weight_kg'],
            $revision->changed_fields
        );

        $this->assertEquals(
            75,
            (float) $revision->previous_values['weight_kg']
        );

        $this->assertEquals(
            72,
            (float) $revision->corrected_values['weight_kg']
        );

        $this->assertNull($revision->approved_by);
        $this->assertNull($revision->applied_by);

        $this->assertSame(
            $originalVitals,
            $visit->vitals()
                ->firstOrFail()
                ->getAttributes()
        );

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertRevisionAudit(
            $revision,
            $this->users['Doctor'],
            'revision_requested'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test C: Unauthorized Correction Requests
    |--------------------------------------------------------------------------
    */

    #[DataProvider('restrictedRequesterRoles')]
    public function test_non_doctor_cannot_request_revision(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->signInAs($role);

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData()
        )->assertForbidden();

        $this->assertDatabaseCount(
            'visit_revisions',
            0
        );

        $this->assertEquals(
            75,
            (float) $visit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test D: Assistant History Restriction
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_view_revision_history(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->requestRevision($patient, $visit);

        $this->signInAs('Assistant');

        $this->get(
            route('patients.visits.revisions.index', [
                $patient,
                $visit,
            ])
        )->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Test E: Admin Approval and Application
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_approve_and_apply_revision(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $originalVisit =
            $visit->fresh()->getAttributes();

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        $admin = $this->signInAs('Admin');

        $this->patch(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.visits.revisions.index', [
                    $patient,
                    $visit,
                ])
            );

        $revision->refresh();

        $this->assertTrue(
            $revision->isApplied()
        );

        $this->assertEquals(
            $admin->id,
            $revision->approved_by
        );

        $this->assertEquals(
            $admin->id,
            $revision->applied_by
        );

        $this->assertNotNull(
            $revision->approved_at
        );

        $this->assertNotNull(
            $revision->applied_at
        );

        $vitals = $visit->vitals()
            ->firstOrFail();

        $this->assertEquals(
            72,
            (float) $vitals->weight_kg
        );

        // Every other clinical value must stay unchanged.

        $updatedVitals = $vitals->getAttributes();

        unset(
            $originalVitals['weight_kg'],
            $originalVitals['updated_at'],
            $updatedVitals['weight_kg'],
            $updatedVitals['updated_at']
        );

        $this->assertSame(
            $originalVitals,
            $updatedVitals
        );

        // The visit itself must remain unchanged.

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertRevisionAudit(
            $revision,
            $admin,
            'revision_applied'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test F: Admin Rejection
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_reject_revision_without_changing_vitals(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        $admin = $this->signInAs('Admin');

        $this->patch(
            route('patients.visits.revisions.reject', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'rejection_reason' =>
                    'Synthetic rejection for insufficient evidence.',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $revision->refresh();

        $this->assertTrue(
            $revision->isRejected()
        );

        $this->assertSame(
            'Synthetic rejection for insufficient evidence.',
            $revision->rejection_reason
        );

        $this->assertNull($revision->applied_at);
        $this->assertNull($revision->applied_by);

        $this->assertSame(
            $originalVitals,
            $visit->vitals()
                ->firstOrFail()
                ->getAttributes()
        );

        $this->assertRevisionAudit(
            $revision,
            $admin,
            'revision_rejected'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test G: Unauthorized Approval and Rejection
    |--------------------------------------------------------------------------
    */

    #[DataProvider('restrictedReviewerRoles')]
    public function test_non_admin_cannot_review_revision(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $original =
            $revision->fresh()->getAttributes();

        $this->signInAs($role);

        $this->patchJson(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertForbidden();

        $this->patchJson(
            route('patients.visits.revisions.reject', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'rejection_reason' =>
                    'Unauthorized rejection attempt.',
            ]
        )->assertForbidden();

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );

        $this->assertEquals(
            75,
            (float) $visit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test H: Pending Visit Cannot Be Revised
    |--------------------------------------------------------------------------
    */

    public function test_incomplete_visit_cannot_be_revised(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit(
            $patient,
            false
        );

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData()
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertDatabaseCount(
            'visit_revisions',
            0
        );

        $this->assertNull(
            $visit->fresh()->visited_at
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test I: Duplicate Pending Revision
    |--------------------------------------------------------------------------
    */

    public function test_duplicate_pending_revision_is_rejected(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $original =
            $revision->fresh()->getAttributes();

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData([
                'corrected_value' => 70,
            ])
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertDatabaseCount(
            'visit_revisions',
            1
        );

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test J: Identical Clinical Value
    |--------------------------------------------------------------------------
    */

    public function test_identical_correction_value_is_rejected(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData([
                'corrected_value' => 75,
            ])
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertDatabaseCount(
            'visit_revisions',
            0
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test K: Invalid Correction Validation
    |--------------------------------------------------------------------------
    */

    public static function invalidRevisionData(): array
    {
        return [
            'Unsupported field' => [
                ['field' => 'visited_at'],
                'field',
            ],

            'Negative weight' => [
                ['corrected_value' => -5],
                'corrected_value',
            ],

            'Zero weight' => [
                ['corrected_value' => 0],
                'corrected_value',
            ],

            'Weight above maximum' => [
                ['corrected_value' => 1000],
                'corrected_value',
            ],

            'Excess decimal precision' => [
                ['corrected_value' => '72.123'],
                'corrected_value',
            ],

            'Non-integer heart rate' => [
                [
                    'field' => 'heart_rate',
                    'corrected_value' => '72.5',
                ],
                'corrected_value',
            ],

            'Short correction reason' => [
                ['correction_reason' => 'Fix'],
                'correction_reason',
            ],

            'Empty correction reason' => [
                ['correction_reason' => ''],
                'correction_reason',
            ],

            'Excessive correction reason' => [
                [
                    'correction_reason' =>
                        str_repeat('A', 2001),
                ],
                'correction_reason',
            ],
        ];
    }

    #[DataProvider('invalidRevisionData')]
    public function test_invalid_revision_is_rejected(
        array $attributes,
        string $errorField
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData($attributes)
        )->assertUnprocessable()
            ->assertJsonValidationErrors($errorField);

        $this->assertDatabaseCount(
            'visit_revisions',
            0
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test L: Approval Confirmation
    |--------------------------------------------------------------------------
    */

    public function test_approval_requires_explicit_confirmation(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $this->signInAs('Admin');

        $this->patchJson(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '0',
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'confirm_approval'
            );

        $this->assertTrue(
            $revision->fresh()->isPending()
        );

        $this->assertEquals(
            75,
            (float) $visit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }
    public function test_revision_sensitive_data_is_encrypted(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        // Retrieve raw database values without Eloquent casts.

        $raw = DB::table('visit_revisions')
            ->where('id', $revision->id)
            ->first();

        $this->assertNotNull($raw);

        $this->assertNotSame(
            json_encode($revision->previous_values),
            $raw->previous_values
        );

        $this->assertNotSame(
            json_encode($revision->corrected_values),
            $raw->corrected_values
        );

        $this->assertNotSame(
            $revision->correction_reason,
            $raw->correction_reason
        );

        // Verify encrypted values can be decrypted correctly.

        $this->assertEquals(
            $revision->previous_values,
            json_decode(
                Crypt::decryptString($raw->previous_values),
                true,
                512,
                JSON_THROW_ON_ERROR
            )
        );

        $this->assertEquals(
            $revision->corrected_values,
            json_decode(
                Crypt::decryptString($raw->corrected_values),
                true,
                512,
                JSON_THROW_ON_ERROR
            )
        );

        $this->assertSame(
            $revision->correction_reason,
            Crypt::decryptString(
                $raw->correction_reason
            )
        );

        // Verify sensitive fields are hidden during serialization.

        $serialized = $revision->toArray();

        foreach ([
            'previous_values',
            'corrected_values',
            'correction_reason',
            'rejection_reason',
        ] as $field) {

            $this->assertArrayNotHasKey(
                $field,
                $serialized
            );
        }
    }
    public static function processedRevisionActions(): array
    {
        return [
            'Applied then approve' => [
                'approve',
                'approve',
            ],

            'Applied then reject' => [
                'approve',
                'reject',
            ],

            'Rejected then approve' => [
                'reject',
                'approve',
            ],

            'Rejected then reject' => [
                'reject',
                'reject',
            ],
        ];
    }

    #[DataProvider('processedRevisionActions')]
    public function test_processed_revision_cannot_be_reviewed_again(
        string $firstAction,
        string $secondAction
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $this->signInAs('Admin');

        $payloads = [
            'approve' => [
                'confirm_approval' => '1',
            ],

            'reject' => [
                'rejection_reason' =>
                    'Synthetic revision rejection reason.',
            ],
        ];

        // Process the original request.

        $this->patch(
            route(
                'patients.visits.revisions.' . $firstAction,
                [$patient, $visit, $revision]
            ),
            $payloads[$firstAction]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalRevision =
            $revision->fresh()->getAttributes();

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        $originalAuditCount = StudyAuditLog::where(
            'subject_type',
            'VisitRevision'
        )->where(
                'subject_id',
                (string) $revision->id
            )->count();

        // Attempt to process the same request again.

        $this->patchJson(
            route(
                'patients.visits.revisions.' . $secondAction,
                [$patient, $visit, $revision]
            ),
            $payloads[$secondAction]
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertSame(
            $originalRevision,
            $revision->fresh()->getAttributes()
        );

        $this->assertSame(
            $originalVitals,
            $visit->vitals()
                ->firstOrFail()
                ->getAttributes()
        );

        $this->assertSame(
            $originalAuditCount,
            StudyAuditLog::where(
                'subject_type',
                'VisitRevision'
            )->where(
                    'subject_id',
                    (string) $revision->id
                )->count()
        );
    }
    public static function selfReviewActions(): array
    {
        return [
            'Self approval' => ['approve'],
            'Self rejection' => ['reject'],
        ];
    }

    #[DataProvider('selfReviewActions')]
    public function test_requester_cannot_review_own_revision(
        string $action
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $admin = $this->signInAs('Admin');

        // Simulate a historical revision whose requester
        // is now an administrator.

        $revision->requested_by = $admin->id;

        $revision->save();

        $original =
            $revision->fresh()->getAttributes();

        $payload = $action === 'approve'
            ? [
                'confirm_approval' => '1',
            ]
            : [
                'rejection_reason' =>
                    'Synthetic self review attempt.',
            ];

        $this->patchJson(
            route(
                'patients.visits.revisions.' . $action,
                [$patient, $visit, $revision]
            ),
            $payload
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );

        $this->assertTrue(
            $revision->fresh()->isPending()
        );

        $this->assertEquals(
            75,
            (float) $visit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }
    public function test_stale_revision_cannot_overwrite_changed_vitals(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        // Simulate a changed underlying clinical record
        // in the isolated testing database.

        $vitals = $visit->vitals()
            ->firstOrFail();

        $vitals->update([
            'weight_kg' => 78,
        ]);

        $originalRevision =
            $revision->fresh()->getAttributes();

        $this->signInAs('Admin');

        $this->patchJson(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors('revision');

        $this->assertSame(
            $originalRevision,
            $revision->fresh()->getAttributes()
        );

        $this->assertEquals(
            78,
            (float) $vitals->fresh()->weight_kg
        );

        $this->assertTrue(
            $revision->fresh()->isPending()
        );

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'revision_applied'
            )->where(
                    'subject_type',
                    'VisitRevision'
                )->where(
                    'subject_id',
                    (string) $revision->id
                )->count()
        );
    }
    public function test_revision_cannot_be_accessed_through_another_patient(): void
    {
        $firstPatient = $this->createPatient();

        $secondPatient = $this->createPatient();

        $visit = $this->createVisit($firstPatient);

        $revision = $this->requestRevision(
            $firstPatient,
            $visit
        );

        $original =
            $revision->fresh()->getAttributes();

        // Doctor cannot view or request through
        // an incorrect patient relationship.

        $this->get(
            route('patients.visits.revisions.index', [
                $secondPatient,
                $visit,
            ])
        )->assertNotFound();

        $this->postJson(
            route('patients.visits.revisions.store', [
                $secondPatient,
                $visit,
            ]),
            $this->revisionData()
        )->assertNotFound();

        $this->signInAs('Admin');

        $this->patchJson(
            route('patients.visits.revisions.approve', [
                $secondPatient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertNotFound();

        $this->patchJson(
            route('patients.visits.revisions.reject', [
                $secondPatient,
                $visit,
                $revision,
            ]),
            [
                'rejection_reason' =>
                    'Invalid patient relationship.',
            ]
        )->assertNotFound();

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );

        $this->assertDatabaseCount(
            'visit_revisions',
            1
        );
    }
    public function test_revision_cannot_be_reviewed_using_another_visit(): void
    {
        $patient = $this->createPatient();

        $firstVisit = $this->createVisit($patient);

        $secondVisit = $patient->visits()->create([
            'time_point' => 'month_3',
            'due_date' => now()->toDateString(),
            'visited_at' => now(),
        ]);

        $revision = $this->requestRevision(
            $patient,
            $firstVisit
        );

        $original =
            $revision->fresh()->getAttributes();

        $this->signInAs('Admin');

        $this->patchJson(
            route('patients.visits.revisions.approve', [
                $patient,
                $secondVisit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertNotFound();

        $this->patchJson(
            route('patients.visits.revisions.reject', [
                $patient,
                $secondVisit,
                $revision,
            ]),
            [
                'rejection_reason' =>
                    'Invalid visit relationship.',
            ]
        )->assertNotFound();

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );

        $this->assertEquals(
            75,
            (float) $firstVisit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }
    public function test_completed_visit_without_vitals_cannot_be_revised(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => now()->toDateString(),
            'visited_at' => now(),
        ]);

        $this->postJson(
            route('patients.visits.revisions.store', [
                $patient,
                $visit,
            ]),
            $this->revisionData()
        )->assertNotFound();

        $this->assertDatabaseCount(
            'visit_revisions',
            0
        );

        $this->assertSame(
            0,
            $visit->vitals()->count()
        );
    }
    public function test_independent_fields_can_be_revised_separately(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $weightRevision = $this->requestRevision(
            $patient,
            $visit,
            [
                'field' => 'weight_kg',
                'corrected_value' => 72,
            ]
        );

        $heightRevision = $this->requestRevision(
            $patient,
            $visit,
            [
                'field' => 'height_cm',
                'corrected_value' => 172,
            ]
        );

        $this->assertNotEquals(
            $weightRevision->id,
            $heightRevision->id
        );

        $this->assertDatabaseCount(
            'visit_revisions',
            2
        );

        $this->signInAs('Admin');

        // Approve the weight correction.

        $this->patch(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $weightRevision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertTrue(
            $weightRevision->fresh()->isApplied()
        );

        $this->assertTrue(
            $heightRevision->fresh()->isPending()
        );

        $vitals = $visit->vitals()->firstOrFail();

        $this->assertEquals(
            72,
            (float) $vitals->weight_kg
        );

        $this->assertEquals(
            170,
            (float) $vitals->height_cm
        );

        // Approve the independent height correction.

        $this->patch(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $heightRevision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $vitals->refresh();

        $this->assertEquals(
            72,
            (float) $vitals->weight_kg
        );

        $this->assertEquals(
            172,
            (float) $vitals->height_cm
        );

        $this->assertTrue(
            $heightRevision->fresh()->isApplied()
        );
    }
    public function test_visit_remains_locked_after_revision_application(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $originalVisit =
            $visit->fresh()->getAttributes();

        $this->signInAs('Admin');

        $this->patch(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertTrue(
            $revision->fresh()->isApplied()
        );

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        foreach ([
            'Admin',
            'Doctor',
            'Assistant',
        ] as $role) {

            $this->signInAs($role);

            $this->putJson(
                route('patients.visits.vitals.update', [
                    $patient,
                    $visit,
                ]),
                [
                    'weight_kg' => 90,
                ]
            )->assertStatus(409);

            $this->assertSame(
                $originalVitals,
                $visit->vitals()
                    ->firstOrFail()
                    ->getAttributes()
            );
        }

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );
    }
    #[DataProvider('reviewerRoles')]
    public function test_patient_access_denial_blocks_revision_module(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $user = $this->signInAs($role);

        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $user->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $this->users['Admin']->id,
        ]);

        $original =
            $revision->fresh()->getAttributes();

        $this->get(
            route('patients.visits.revisions.index', [
                $patient,
                $visit,
            ])
        )->assertForbidden();

        if ($role === 'Doctor') {

            $this->postJson(
                route('patients.visits.revisions.store', [
                    $patient,
                    $visit,
                ]),
                $this->revisionData([
                    'field' => 'height_cm',
                    'corrected_value' => 172,
                ])
            )->assertForbidden();

        } else {

            $this->patchJson(
                route('patients.visits.revisions.approve', [
                    $patient,
                    $visit,
                    $revision,
                ]),
                [
                    'confirm_approval' => '1',
                ]
            )->assertForbidden();

            $this->patchJson(
                route('patients.visits.revisions.reject', [
                    $patient,
                    $visit,
                    $revision,
                ]),
                [
                    'rejection_reason' =>
                        'Synthetic denied review.',
                ]
            )->assertForbidden();
        }

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );

        $this->assertDatabaseCount(
            'visit_revisions',
            1
        );
    }
    public function test_rejection_reason_is_encrypted(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $admin = $this->signInAs('Admin');

        $reason = 'Synthetic confidential rejection reason.';

        $this->patch(
            route('patients.visits.revisions.reject', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'rejection_reason' => $reason,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $revision->refresh();

        $this->assertTrue(
            $revision->isRejected()
        );

        $raw = DB::table('visit_revisions')
            ->where('id', $revision->id)
            ->value('rejection_reason');

        $this->assertNotNull($raw);

        $this->assertNotSame(
            $reason,
            $raw
        );

        $this->assertSame(
            $reason,
            Crypt::decryptString($raw)
        );

        $this->assertSame(
            $reason,
            $revision->rejection_reason
        );

        $this->assertArrayNotHasKey(
            'rejection_reason',
            $revision->toArray()
        );

        $this->assertRevisionAudit(
            $revision,
            $admin,
            'revision_rejected'
        );
    }
    public static function remainingCorrectionFields(): array
    {
        return [
            'Waist circumference' => [
                'waist_cm',
                90,
                88.50,
            ],

            'Systolic blood pressure' => [
                'systolic_bp',
                120,
                125,
            ],

            'Diastolic blood pressure' => [
                'diastolic_bp',
                80,
                82,
            ],

            'Heart rate' => [
                'heart_rate',
                72,
                76,
            ],
        ];
    }

    #[DataProvider('remainingCorrectionFields')]
    public function test_supported_clinical_fields_can_be_corrected(
        string $field,
        int|float $previousValue,
        int|float $correctedValue
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $originalVitals = $visit->vitals()
            ->firstOrFail()
            ->getAttributes();

        $originalVisit =
            $visit->fresh()->getAttributes();

        $revision = $this->requestRevision(
            $patient,
            $visit,
            [
                'field' => $field,

                'corrected_value' =>
                    $correctedValue,
            ]
        );

        $this->assertEquals(
            $previousValue,
            (float) $revision->previous_values[$field]
        );

        $this->assertEquals(
            $correctedValue,
            (float) $revision->corrected_values[$field]
        );

        $admin = $this->signInAs('Admin');

        $this->patch(
            route('patients.visits.revisions.approve', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'confirm_approval' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertTrue(
            $revision->fresh()->isApplied()
        );

        $vitals = $visit->vitals()
            ->firstOrFail();

        $this->assertEquals(
            $correctedValue,
            (float) $vitals->{$field}
        );

        $updatedVitals =
            $vitals->getAttributes();

        unset(
            $originalVitals[$field],
            $originalVitals['updated_at'],
            $updatedVitals[$field],
            $updatedVitals['updated_at']
        );

        $this->assertSame(
            $originalVitals,
            $updatedVitals
        );

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertRevisionAudit(
            $revision,
            $admin,
            'revision_applied'
        );
    }
    public function test_doctor_can_submit_new_revision_after_rejection(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $firstRevision = $this->requestRevision(
            $patient,
            $visit
        );

        $this->signInAs('Admin');

        $this->patch(
            route('patients.visits.revisions.reject', [
                $patient,
                $visit,
                $firstRevision,
            ]),
            [
                'rejection_reason' =>
                    'Additional correction evidence required.',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalRevision =
            $firstRevision->fresh()->getAttributes();

        // Submit a new correction for the same field.

        $secondRevision = $this->requestRevision(
            $patient,
            $visit,
            [
                'corrected_value' => 73,

                'correction_reason' =>
                    'New synthetic correction evidence provided.',
            ]
        );

        $this->assertNotEquals(
            $firstRevision->id,
            $secondRevision->id
        );

        $this->assertTrue(
            $firstRevision->fresh()->isRejected()
        );

        $this->assertTrue(
            $secondRevision->isPending()
        );

        $this->assertDatabaseCount(
            'visit_revisions',
            2
        );

        $this->assertSame(
            $originalRevision,
            $firstRevision->fresh()->getAttributes()
        );

        $this->assertEquals(
            75,
            (float) $visit->vitals()
                ->firstOrFail()
                ->weight_kg
        );
    }
    public static function invalidRejectionReasons(): array
    {
        return [
            'Empty reason' => [''],

            'Short reason' => ['Fix'],

            'Excessive length' => [
                str_repeat('A', 2001),
            ],
        ];
    }

    #[DataProvider('invalidRejectionReasons')]
    public function test_invalid_rejection_reason_is_rejected(
        string $reason
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $revision = $this->requestRevision(
            $patient,
            $visit
        );

        $original =
            $revision->fresh()->getAttributes();

        $this->signInAs('Admin');

        $this->patchJson(
            route('patients.visits.revisions.reject', [
                $patient,
                $visit,
                $revision,
            ]),
            [
                'rejection_reason' => $reason,
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'rejection_reason'
            );

        $this->assertTrue(
            $revision->fresh()->isPending()
        );

        $this->assertSame(
            $original,
            $revision->fresh()->getAttributes()
        );
    }
}