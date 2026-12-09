<?php

namespace Tests\Feature;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;
use App\Models\LabTest;
use App\Models\Visit;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use App\Models\UserPermission;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use PHPUnit\Framework\Attributes\DataProvider;

use Tests\TestCase;

class ClinicalAuthorizationTest extends TestCase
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

    /*
    |--------------------------------------------------------------------------
    | Test Setup
    |--------------------------------------------------------------------------
    */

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

    private function createPatient(): Patient
    {
        return Patient::create([
            'study_code' => 'FL' . str_pad(
                (string) (Patient::withTrashed()->count() + 1),
                6,
                '0',
                STR_PAD_LEFT
            ),

            'full_name' => 'Synthetic Clinical Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
            'phone' => '+8801700000000',
            'occupation' => 'Test Occupation',
            'education_level' => 'Graduate',
            'address' => 'Fictional Test Address',
            'email' => 'patient@example.test',
            'residence_type' => 'Urban',
        ]);
    }

    private function createVisit(Patient $patient): Visit
    {
        return $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => now()->toDateString(),
            'visited_at' => null,
        ]);
    }

    private function vitalsData(): array
    {
        return [
            'weight_kg' => 75,
            'height_cm' => 170,
            'waist_cm' => 90,
            'systolic_bp' => 120,
            'diastolic_bp' => 80,
            'heart_rate' => 72,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical Staff Roles
    |--------------------------------------------------------------------------
    */

    public static function clinicalStaffRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Doctor' => ['Doctor'],
            'Assistant' => ['Assistant'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Visit Scheduling
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_schedule_visit(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $this->post(
            route('patients.visits.store', $patient),
            [
                'time_point' => 'baseline',
                'due_date' => now()->toDateString(),
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.show', $patient)
            );

        $this->assertDatabaseHas('visits', [
            'patient_id' => $patient->patient_id,
            'time_point' => 'baseline',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Vitals Recording and Updating
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_record_vitals(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->put(
            route('patients.visits.vitals.update', [
                $patient,
                $visit,
            ]),
            $this->vitalsData()
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.visits.vitals.edit', [
                    $patient,
                    $visit,
                ])
            );

        $this->assertDatabaseHas('visit_vitals', [
            'visit_id' => $visit->visit_id,
            'weight_kg' => 75,
            'height_cm' => 170,
        ]);

        // Update the existing measurements.

        $data = $this->vitalsData();

        $data['weight_kg'] = 72;

        $this->put(
            route('patients.visits.vitals.update', [
                $patient,
                $visit,
            ]),
            $data
        )->assertSessionHasNoErrors();

        $this->assertDatabaseHas('visit_vitals', [
            'visit_id' => $visit->visit_id,
            'weight_kg' => 72,
        ]);

        $this->assertDatabaseCount('visit_vitals', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | Visit Assessment
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_record_assessment(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $doctor = $this->users['Doctor'];

        $this->put(
            route('patients.visits.assessment.update', [
                $patient,
                $visit,
            ]),
            [
                'assessment' => [
                    'assessment_date' => now()->toDateString(),
                    'investigator_id' => $doctor->id,
                    'has_ifg_or_diabetes' => false,
                ],
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.visits.vitals.edit', [
                    $patient,
                    $visit,
                ])
            );

        $this->assertDatabaseHas('visits', [
            'visit_id' => $visit->visit_id,
            'investigator_id' => $doctor->id,
            'has_ifg_or_diabetes' => false,
        ]);

        $this->assertNotNull(
            $visit->fresh()->assessment_date
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Restricted Clinical Modification Routes
    |--------------------------------------------------------------------------
    */

    public static function restrictedClinicalRoutes(): array
    {
        return [
            'Assistant laboratory' => [
                'Assistant',
                'PUT',
                'patients.visits.labs.update',
            ],

            'Assistant imaging' => [
                'Assistant',
                'PUT',
                'patients.visits.elastography.update',
            ],

            'Admin FAST' => [
                'Admin',
                'PUT',
                'patients.visits.fast.update',
            ],

            'Assistant FAST' => [
                'Assistant',
                'PUT',
                'patients.visits.fast.update',
            ],

            'Admin safety' => [
                'Admin',
                'PUT',
                'patients.visits.safety.update',
            ],

            'Assistant safety' => [
                'Assistant',
                'PUT',
                'patients.visits.safety.update',
            ],

            'Admin treatment' => [
                'Admin',
                'POST',
                'patients.visits.treatments.store',
            ],

            'Assistant treatment' => [
                'Assistant',
                'POST',
                'patients.visits.treatments.store',
            ],

            'Admin counselling' => [
                'Admin',
                'PUT',
                'patients.visits.counselling.update',
            ],

            'Assistant counselling' => [
                'Assistant',
                'PUT',
                'patients.visits.counselling.update',
            ],

            'Admin alerts' => [
                'Admin',
                'POST',
                'patients.visits.alerts.store',
            ],

            'Assistant alerts' => [
                'Assistant',
                'POST',
                'patients.visits.alerts.store',
            ],

            'Admin completion' => [
                'Admin',
                'PATCH',
                'patients.visits.complete',
            ],

            'Assistant completion' => [
                'Assistant',
                'PATCH',
                'patients.visits.complete',
            ],
        ];
    }

    #[DataProvider('restrictedClinicalRoutes')]
    public function test_unauthorized_clinical_modification_is_denied(
        string $role,
        string $method,
        string $routeName
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $originalVisit = $visit->fresh()->getAttributes();

        $this->json(
            $method,
            route($routeName, [
                $patient,
                $visit,
            ]),
            []
        )->assertForbidden();

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('visit_vitals', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Individual Permission Denial
    |--------------------------------------------------------------------------
    */

    public function test_patient_access_denial_blocks_clinical_access(): void
    {
        $user = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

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

        $this->get(
            route('patients.visits.vitals.edit', [
                $patient,
                $visit,
            ])
        )->assertForbidden();

        $this->putJson(
            route('patients.visits.vitals.update', [
                $patient,
                $visit,
            ]),
            $this->vitalsData()
        )->assertForbidden();

        $this->assertDatabaseCount('visit_vitals', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Cross-Patient Visit Protection
    |--------------------------------------------------------------------------
    */

    public function test_visit_cannot_be_accessed_through_another_patient(): void
    {
        $this->signInAs('Doctor');

        $firstPatient = $this->createPatient();
        $secondPatient = $this->createPatient();

        $visit = $this->createVisit($firstPatient);

        $this->get(
            route('patients.visits.vitals.edit', [
                $secondPatient,
                $visit,
            ])
        )->assertNotFound();

        $this->putJson(
            route('patients.visits.vitals.update', [
                $secondPatient,
                $visit,
            ]),
            $this->vitalsData()
        )->assertNotFound();

        $this->assertDatabaseCount('visit_vitals', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Guest Restriction
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_modify_clinical_records(): void
    {
        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->put(
            route('patients.visits.vitals.update', [
                $patient,
                $visit,
            ]),
            $this->vitalsData()
        )->assertRedirect(route('login'));

        $this->assertDatabaseCount('visit_vitals', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Clinical Page Rendering
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_view_clinical_pages(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        foreach ([
            'patients.visits.vitals.edit',
            'patients.visits.labs.edit',
        ] as $routeName) {

            $this->get(
                route($routeName, [
                    $patient,
                    $visit,
                ])
            )->assertOk();
        }
    }
    public static function laboratoryAndImagingRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Doctor' => ['Doctor'],
        ];
    }

    #[DataProvider('laboratoryAndImagingRoles')]
    public function test_authorized_staff_can_save_lab_results(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $test = LabTest::where('is_active', true)
            ->where('test_code', 'ALT')
            ->firstOrFail();

        $data = [
            'lab_test_id' => $test->id,
            'result_value' => 45,
            'unit' => 'U/L',
            'reference_upper_limit' => 40,
            'tested_at' => now()->toDateString(),
            'notes' => 'Synthetic laboratory result',
        ];

        $url = route('patients.visits.labs.update', [
            $patient,
            $visit,
        ]);

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.visits.labs.edit', [
                    'patient' => $patient,
                    'visit' => $visit->getKey(),
                    'test' => $test->id,
                ])
            );

        $this->assertDatabaseHas('lab_results', [
            'visit_id' => $visit->visit_id,
            'lab_test_id' => $test->id,
            'result_value' => 45,
        ]);

        // Update the existing laboratory result.

        $data['result_value'] = 35;

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('lab_results', [
            'visit_id' => $visit->visit_id,
            'lab_test_id' => $test->id,
            'result_value' => 35,
        ]);

        $this->assertDatabaseCount('lab_results', 1);
    }
    #[DataProvider('laboratoryAndImagingRoles')]
    public function test_authorized_staff_can_save_elastography(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'assessment_date' => now()->toDateString(),
            'lsm_kpa' => 8.5,
            'cap_db_m' => 280,
            'lisa_db_m' => 270,
            'fibrosis_stage' => 'F2',
            'steatosis_grade' => 'S2',
            'notes' => 'Synthetic imaging result',
        ];

        $url = route(
            'patients.visits.elastography.update',
            [$patient, $visit]
        );

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.elastography.edit',
                    [$patient, $visit]
                )
            );

        $result = $visit->elastographyResult()
            ->firstOrFail();

        $this->assertSame(
            8.5,
            (float) $result->lsm_kpa
        );

        $this->assertSame(
            'F2',
            $result->fibrosis_stage
        );

        // Update the existing imaging result.

        $data['lsm_kpa'] = 7.5;

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            7.5,
            (float) $result->fresh()->lsm_kpa
        );

        $this->assertSame(
            1,
            $visit->elastographyResult()->count()
        );
    }
    public function test_doctor_can_save_safety_assessment(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'assessment_date' => now()->toDateString(),

            'fatigue' => true,
            'headache' => false,
            'nausea' => false,
            'diarrhea' => false,
            'abdominal_pain' => false,
            'other_adverse_effects' => false,
            'any_severe_adverse_effect' => false,
            'hospitalization_due_to_adverse_effect' => false,
            'dose_reduction_required' => false,
            'temporary_drug_interruption' => false,
            'permanent_drug_discontinuation' => false,

            'notes' => 'Synthetic safety assessment',
        ];

        $this->put(
            route(
                'patients.visits.safety.update',
                [$patient, $visit]
            ),
            ['safety' => $data]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.adverse-events.index',
                    [$patient, $visit]
                )
            );

        $assessment = $visit->safetyAssessment()
            ->firstOrFail();

        $this->assertTrue(
            (bool) $assessment->fatigue
        );

        $this->assertFalse(
            (bool) $assessment->headache
        );

        $this->assertEquals(
            $doctor->id,
            $assessment->recorded_by
        );

        $this->assertEquals(
            $doctor->id,
            $assessment->updated_by
        );
    }
    public function test_doctor_can_create_and_update_treatment(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'medication_name' => 'Synthetic Test Medication',
            'start_date' => now()->toDateString(),
            'status' => 'active',
            'notes' => 'Automated treatment test',
        ];

        $this->post(
            route(
                'patients.visits.treatments.store',
                [$patient, $visit]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.treatments.index',
                    [$patient, $visit]
                )
            );

        $treatment = $visit->treatments()
            ->firstOrFail();

        $this->assertSame(
            'Synthetic Test Medication',
            $treatment->medication_name
        );

        $this->assertEquals(
            $doctor->id,
            $treatment->recorded_by
        );

        // Update the existing treatment status.

        $data['status'] = 'paused';

        $this->put(
            route(
                'patients.visits.treatments.update',
                [$patient, $visit, $treatment]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'paused',
            $treatment->fresh()->status
        );

        $this->assertSame(
            1,
            $visit->treatments()->count()
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_record_adverse_event(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'event_date' => now()->toDateString(),
            'description' => 'Synthetic adverse event',
            'severity' => 'Mild',
            'is_serious' => false,
            'outcome' => 'Under observation',
            'notes' => 'Automated test record',
        ];

        $this->post(
            route(
                'patients.visits.adverse-events.store',
                [$patient, $visit]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.adverse-events.index',
                    [$patient, $visit]
                )
            );

        $event = $visit->adverseEvents()
            ->firstOrFail();

        $this->assertSame(
            'Synthetic adverse event',
            $event->description
        );

        $data['outcome'] = 'Recovered';

        $this->put(
            route(
                'patients.visits.adverse-events.update',
                [$patient, $visit, $event]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'Recovered',
            $event->fresh()->outcome
        );

        $this->assertSame(
            1,
            $visit->adverseEvents()->count()
        );
    }
    public function test_doctor_can_save_counselling(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'counselling_date' => now()->toDateString(),
            'diet_advice' => 'Synthetic diet advice',
            'exercise_advice' => 'Synthetic exercise advice',
            'goals' => 'Test counselling goal',
            'notes' => 'Automated counselling test',
        ];

        $url = route(
            'patients.visits.counselling.update',
            [$patient, $visit]
        );

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.counselling.edit',
                    [$patient, $visit]
                )
            );

        $plan = $visit->dietPlan()
            ->firstOrFail();

        $this->assertSame(
            'Synthetic diet advice',
            $plan->diet_advice
        );

        $this->assertEquals(
            $patient->patient_id,
            $plan->patient_id
        );

        $this->assertEquals(
            $doctor->id,
            $plan->recorded_by
        );

        $data['goals'] = 'Updated counselling goal';

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'Updated counselling goal',
            $plan->fresh()->goals
        );

        $this->assertSame(
            1,
            $visit->dietPlan()->count()
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_save_followup(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $data = [
            'follow_up_date' => now()->toDateString(),
            'progress_notes' => 'Synthetic progress notes',
            'assessment' => 'Synthetic assessment',
            'plan' => 'Synthetic follow-up plan',
            'next_follow_up_date' =>
                now()->addDays(30)->toDateString(),
        ];

        $this->post(
            route(
                'patients.visits.follow-up.store',
                [$patient, $visit]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.follow-up.index',
                    [$patient, $visit]
                )
            );

        $entry = $visit->followUps()
            ->firstOrFail();

        $this->assertSame(
            'Synthetic progress notes',
            $entry->progress_notes
        );

        $this->assertEquals(
            $user->id,
            $entry->recorded_by
        );

        $data['progress_notes'] =
            'Updated progress notes';

        $this->put(
            route(
                'patients.visits.follow-up.update',
                [$patient, $visit, $entry]
            ),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'Updated progress notes',
            $entry->fresh()->progress_notes
        );

        $this->assertSame(
            1,
            $visit->followUps()->count()
        );
    }
    public function test_doctor_can_create_and_resolve_alert(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->post(
            route(
                'patients.visits.alerts.store',
                [$patient, $visit]
            ),
            [
                'alert_type' => 'Test Alert',
                'message' => 'Synthetic clinical alert',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.alerts.index',
                    [$patient, $visit]
                )
            );

        $alert = $visit->clinicalAlerts()
            ->firstOrFail();

        $this->assertSame(
            'open',
            $alert->status
        );

        $this->assertEquals(
            $doctor->id,
            $alert->recorded_by
        );

        $this->patch(
            route(
                'patients.visits.alerts.resolve',
                [$patient, $visit, $alert]
            ),
            [
                'resolution_notes' =>
                    'Synthetic alert resolution',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $alert->refresh();

        $this->assertSame(
            'resolved',
            $alert->status
        );

        $this->assertEquals(
            $doctor->id,
            $alert->resolved_by
        );

        $this->assertNotNull(
            $alert->resolved_at
        );

        $this->assertSame(
            'Synthetic alert resolution',
            $alert->resolution_notes
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_reschedule_visit(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $originalDueDate =
            $visit->due_date->toDateString();

        $newAppointmentDate =
            now()->addDays(7)->toDateString();

        $this->patch(
            route(
                'patients.visits.reschedule.update',
                [$patient, $visit]
            ),
            [
                'appointment_date' =>
                    $newAppointmentDate,

                'reason' =>
                    'Synthetic appointment change',

                'latest_history_id' => 0,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.reschedule.edit',
                    [$patient, $visit]
                )
            );

        $this->assertDatabaseHas('visit_reschedules', [
            'visit_id' => $visit->visit_id,

            'previous_appointment_date' =>
                $originalDueDate,

            'appointment_date' =>
                $newAppointmentDate,

            'changed_by' => $user->id,
        ]);

        // Original research due date must remain unchanged.

        $this->assertSame(
            $originalDueDate,
            $visit->fresh()->due_date->toDateString()
        );

        $this->assertDatabaseCount(
            'visit_reschedules',
            1
        );

        // Reject an outdated appointment history ID.

        $this->patch(
            route(
                'patients.visits.reschedule.update',
                [$patient, $visit]
            ),
            [
                'appointment_date' =>
                    now()->addDays(14)->toDateString(),

                'reason' =>
                    'Outdated appointment request',

                'latest_history_id' => 0,
            ]
        )->assertSessionHasErrors(
                'appointment_date'
            );

        $this->assertDatabaseCount(
            'visit_reschedules',
            1
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_save_medical_history(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $data = [
            'mash_diagnosis_date' => '2025-01-15',
        ];

        $url = route(
            'patients.medical-history.update',
            $patient
        );

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.medical-history.edit',
                    $patient
                )
            );

        $history = $patient->medicalHistory()
            ->firstOrFail();

        $this->assertSame(
            '2025-01-15',
            \Illuminate\Support\Carbon::parse(
                $history->mash_diagnosis_date
            )->toDateString()
        );

        // Update existing medical history.

        $data['mash_diagnosis_date'] = '2025-02-15';

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            '2025-02-15',
            \Illuminate\Support\Carbon::parse(
                $history->fresh()->mash_diagnosis_date
            )->toDateString()
        );

        $this->assertSame(
            1,
            $patient->medicalHistory()->count()
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_save_lifestyle(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $data = [
            'physical_activity' => 'Synthetic activity record',
            'dietary_habits' => 'Synthetic dietary record',
            'smoking_history' => 'Never smoked',
            'notes' => 'Automated lifestyle test',
        ];

        $url = route(
            'patients.lifestyle.update',
            $patient
        );

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.lifestyle.edit',
                    $patient
                )
            );

        $lifestyle = $patient->lifestyleProfile()
            ->firstOrFail();

        $this->assertSame(
            'Synthetic activity record',
            $lifestyle->physical_activity
        );

        $this->assertSame(
            'Never smoked',
            $lifestyle->smoking_history
        );

        // Update existing lifestyle record.

        $data['physical_activity'] =
            'Updated synthetic activity record';

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'Updated synthetic activity record',
            $lifestyle->fresh()->physical_activity
        );

        $this->assertSame(
            1,
            $patient->lifestyleProfile()->count()
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_record_adherence(
        string $role
    ): void {
        // Only a Doctor can create the treatment.

        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->post(
            route(
                'patients.visits.treatments.store',
                [$patient, $visit]
            ),
            [
                'medication_name' => 'Synthetic Test Medication',
                'start_date' => now()->toDateString(),
                'status' => 'active',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $treatment = $visit->treatments()
            ->firstOrFail();

        // Switch to the role being tested.

        $this->signInAs($role);

        $url = route(
            'patients.visits.treatments.adherence.update',
            [$patient, $visit, $treatment]
        );

        /*
        |--------------------------------------------------------------------------
        | Method 1: Expected and Taken
        |--------------------------------------------------------------------------
        */

        $data = [
            'assessment_date' => now()->toDateString(),
            'count_basis' => 'expected_taken',
            'tablets_expected' => 30,
            'tablets_taken' => 27,
            'assessment_method' => 'pill_count',
            'missed_doses' => 3,
            'missed_dose_reason' => 'forgotten',
            'notes' => 'Synthetic adherence test',
        ];

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $assessment = $treatment->adherence()
            ->firstOrFail();

        $this->assertSame(
            90.0,
            (float) $assessment->adherence_percentage
        );

        $this->assertSame(
            'expected_taken',
            $assessment->count_basis
        );

        /*
        |--------------------------------------------------------------------------
        | Method 2: Prescribed and Returned
        |--------------------------------------------------------------------------
        */

        $data = [
            'assessment_date' => now()->toDateString(),
            'count_basis' => 'prescribed_returned',
            'tablets_prescribed' => 30,
            'tablets_returned' => 6,
            'assessment_method' => 'pill_count',
            'missed_doses' => 6,
            'missed_dose_reason' => 'forgotten',
        ];

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $assessment->refresh();

        $this->assertSame(
            80.0,
            (float) $assessment->adherence_percentage
        );

        $this->assertSame(
            'prescribed_returned',
            $assessment->count_basis
        );

        $this->assertSame(
            1,
            $treatment->adherence()->count()
        );

        /*
        |--------------------------------------------------------------------------
        | Reject Invalid Tablet Counts
        |--------------------------------------------------------------------------
        */

        $data['tablets_returned'] = 35;

        $this->put($url, $data)
            ->assertSessionHasErrors('tablets_returned');

        // The previously saved percentage must remain unchanged.

        $this->assertSame(
            80.0,
            (float) $assessment->fresh()->adherence_percentage
        );
    }
    public static function allowedFastTimePoints(): array
    {
        return [
            'Baseline' => ['baseline'],
            'Month 12' => ['month_12'],
        ];
    }

    #[DataProvider('allowedFastTimePoints')]
    public function test_doctor_can_save_fast_score(
        string $timePoint
    ): void {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $patient->visits()->create([
            'time_point' => $timePoint,
            'due_date' => now()->toDateString(),
            'visited_at' => null,
        ]);

        $data = [
            'fast_score' => 0.65,
            'fast_assessment_date' => now()->toDateString(),
            'fast_source' => 'Synthetic FAST report',
            'fast_notes' => 'Automated FAST score test',
        ];

        $url = route(
            'patients.visits.fast.update',
            [$patient, $visit]
        );

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.fast.edit',
                    [$patient, $visit]
                )
            );

        $record = $visit->recordedFibrosisScore()
            ->firstOrFail();

        $this->assertSame(
            0.65,
            (float) $record->fast_score
        );

        $this->assertEquals(
            $doctor->id,
            $record->recorded_by
        );

        $this->assertEquals(
            $doctor->id,
            $record->updated_by
        );

        // Update the existing FAST score.

        $data['fast_score'] = 0.45;

        $this->put($url, $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $record->refresh();

        $this->assertSame(
            0.45,
            (float) $record->fast_score
        );

        $this->assertEquals(
            $doctor->id,
            $record->recorded_by
        );

        $this->assertSame(
            1,
            $visit->recordedFibrosisScore()->count()
        );
    }
    public static function restrictedFastTimePoints(): array
    {
        return [
            'Month 3' => ['month_3'],
            'Month 6' => ['month_6'],
        ];
    }

    #[DataProvider('restrictedFastTimePoints')]
    public function test_fast_score_is_restricted_to_allowed_visits(
        string $timePoint
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $patient->visits()->create([
            'time_point' => $timePoint,
            'due_date' => now()->toDateString(),
            'visited_at' => null,
        ]);

        $this->putJson(
            route(
                'patients.visits.fast.update',
                [$patient, $visit]
            ),
            [
                'fast_score' => 0.65,
                'fast_assessment_date' => now()->toDateString(),
                'fast_source' => 'Synthetic FAST report',
            ]
        )->assertNotFound();

        $this->assertSame(
            0,
            $visit->recordedFibrosisScore()->count()
        );
    }
    public static function invalidFastScores(): array
    {
        return [
            'Negative score' => [-0.10],
            'Above maximum' => [1.10],
            'Excess decimal places' => [0.123456],
        ];
    }

    #[DataProvider('invalidFastScores')]
    public function test_invalid_fast_score_is_rejected(
        float $score
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->putJson(
            route(
                'patients.visits.fast.update',
                [$patient, $visit]
            ),
            [
                'fast_score' => $score,
                'fast_assessment_date' => now()->toDateString(),
                'fast_source' => 'Synthetic FAST report',
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors('fast_score');

        $this->assertSame(
            0,
            $visit->recordedFibrosisScore()->count()
        );
    }
    private function createReadyToCompleteVisit(
        Patient $patient
    ): Visit {
        $doctor = $this->signInAs('Doctor');

        $visit = $this->createVisit($patient);

        // Record vital measurements.

        $this->put(
            route(
                'patients.visits.vitals.update',
                [$patient, $visit]
            ),
            $this->vitalsData()
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        // Record visit assessment.

        $this->put(
            route(
                'patients.visits.assessment.update',
                [$patient, $visit]
            ),
            [
                'assessment' => [
                    'assessment_date' =>
                        now()->toDateString(),

                    'investigator_id' =>
                        $doctor->id,

                    'has_ifg_or_diabetes' => false,
                ],
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        // Record safety assessment.

        $this->put(
            route(
                'patients.visits.safety.update',
                [$patient, $visit]
            ),
            [
                'safety' => [
                    'assessment_date' =>
                        now()->toDateString(),

                    'fatigue' => false,
                    'headache' => false,
                    'nausea' => false,
                    'diarrhea' => false,
                    'abdominal_pain' => false,
                    'other_adverse_effects' => false,
                    'any_severe_adverse_effect' => false,
                    'hospitalization_due_to_adverse_effect' => false,
                    'dose_reduction_required' => false,
                    'temporary_drug_interruption' => false,
                    'permanent_drug_discontinuation' => false,
                    'notes' => 'Synthetic safety assessment',
                ],
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $visit->refresh();

        $this->assertSame(
            [],
            \App\Services\VisitCompletionChecklist::issues(
                $patient,
                $visit
            )
        );

        return $visit;
    }
    public function test_doctor_cannot_complete_incomplete_visit(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $visit = $this->createVisit($patient);

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasErrors(
                'visit_completion'
            );

        $this->assertNull(
            $visit->fresh()->visited_at
        );
    }
    public function test_doctor_can_complete_valid_visit(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        $this->assertNull(
            $visit->fresh()->visited_at
        );

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route(
                    'patients.visits.vitals.edit',
                    [$patient, $visit]
                )
            );

        $this->assertNotNull(
            $visit->fresh()->visited_at
        );
    }
    public function test_repeated_completion_preserves_original_timestamp(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        $url = route(
            'patients.visits.complete',
            [$patient, $visit]
        );

        $this->patch($url)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalTimestamp = $visit->fresh()
            ->visited_at
            ->toDateTimeString();

        // Simulate another completion request tomorrow.

        $this->travel(1)->days();

        try {
            $this->patch($url)
                ->assertSessionHasNoErrors()
                ->assertRedirect();

            $this->assertSame(
                $originalTimestamp,
                $visit->fresh()
                    ->visited_at
                    ->toDateTimeString()
            );
        } finally {
            $this->travelBack();
        }
    }
    public static function completedVisitProtectedRoutes(): array
    {
        return [
            'Vitals' => [
                'PUT',
                'patients.visits.vitals.update',
            ],

            'Assessment' => [
                'PUT',
                'patients.visits.assessment.update',
            ],

            'Laboratory results' => [
                'PUT',
                'patients.visits.labs.update',
            ],

            'Elastography' => [
                'PUT',
                'patients.visits.elastography.update',
            ],

            'FAST score' => [
                'PUT',
                'patients.visits.fast.update',
            ],

            'Safety assessment' => [
                'PUT',
                'patients.visits.safety.update',
            ],

            'Rescheduling' => [
                'PATCH',
                'patients.visits.reschedule.update',
            ],

            'Treatment creation' => [
                'POST',
                'patients.visits.treatments.store',
            ],

            'Counselling' => [
                'PUT',
                'patients.visits.counselling.update',
            ],
        ];
    }

    #[DataProvider('completedVisitProtectedRoutes')]
    public function test_completed_visit_modification_is_blocked(
        string $method,
        string $routeName
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        // Complete the visit through the actual endpoint.

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $visit->refresh();

        $this->assertNotNull(
            $visit->visited_at
        );

        // Capture original database records.

        $originalVisit =
            $visit->getAttributes();

        $originalVitals =
            $visit->vitals()->firstOrFail()
                ->getAttributes();

        $originalSafety =
            $visit->safetyAssessment()->firstOrFail()
                ->getAttributes();

        // Attempt unauthorized modification of a completed visit.

        $this->json(
            $method,
            route(
                $routeName,
                [$patient, $visit]
            ),
            [
                'weight_kg' => 95,
                'fast_score' => 0.99,
            ]
        )->assertStatus(409)
            ->assertJsonStructure(['message']);

        // Verify the existing clinical records remain unchanged.

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertSame(
            $originalVitals,
            $visit->vitals()->firstOrFail()
                ->getAttributes()
        );

        $this->assertSame(
            $originalSafety,
            $visit->safetyAssessment()->firstOrFail()
                ->getAttributes()
        );

        $this->assertSame(
            0,
            $visit->labResults()->count()
        );

        $this->assertSame(
            0,
            $visit->elastographyResult()->count()
        );

        $this->assertSame(
            0,
            $visit->recordedFibrosisScore()->count()
        );

        $this->assertSame(
            0,
            $visit->treatments()->count()
        );

        $this->assertSame(
            0,
            $visit->dietPlan()->count()
        );

        $this->assertDatabaseCount(
            'visit_reschedules',
            0
        );
    }
    public function test_completed_visit_browser_update_is_blocked(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalVitals =
            $visit->vitals()->firstOrFail()
                ->getAttributes();

        $data = $this->vitalsData();

        $data['weight_kg'] = 95;

        $this->put(
            route(
                'patients.visits.vitals.update',
                [$patient, $visit]
            ),
            $data
        )->assertRedirect(
                route('patients.show', $patient)
            )->assertSessionHasErrors(
                'visit_locked'
            );

        $this->assertSame(
            $originalVitals,
            $visit->vitals()->firstOrFail()
                ->getAttributes()
        );
    }

    private function createCompletedVisitWithRecords(): array
    {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        // Create treatment.

        $this->post(
            route(
                'patients.visits.treatments.store',
                [$patient, $visit]
            ),
            [
                'medication_name' => 'Synthetic Test Medication',
                'start_date' => now()->toDateString(),
                'status' => 'active',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $treatment = $visit->treatments()
            ->firstOrFail();

        // Record medication adherence.

        $this->put(
            route(
                'patients.visits.treatments.adherence.update',
                [$patient, $visit, $treatment]
            ),
            [
                'assessment_date' => now()->toDateString(),
                'count_basis' => 'expected_taken',
                'tablets_expected' => 30,
                'tablets_taken' => 27,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $adherence = $treatment->adherence()
            ->firstOrFail();

        // Create follow-up record.

        $this->post(
            route(
                'patients.visits.follow-up.store',
                [$patient, $visit]
            ),
            [
                'follow_up_date' => now()->toDateString(),
                'progress_notes' => 'Original follow-up notes',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $followup = $visit->followUps()
            ->firstOrFail();

        // Create adverse event.

        $this->post(
            route(
                'patients.visits.adverse-events.store',
                [$patient, $visit]
            ),
            [
                'event_date' => now()->toDateString(),
                'description' => 'Original adverse event',
                'severity' => 'Mild',
                'is_serious' => false,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $event = $visit->adverseEvents()
            ->firstOrFail();

        // Complete the visit.

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $visit->refresh();

        $this->assertNotNull($visit->visited_at);

        return [
            $patient,
            $visit,
            $treatment,
            $adherence,
            $followup,
            $event,
        ];
    }
    public static function completedChildRecordRoutes(): array
    {
        return [
            'Treatment update' => [
                'treatment',
                'patients.visits.treatments.update',
            ],

            'Adherence update' => [
                'adherence',
                'patients.visits.treatments.adherence.update',
            ],

            'Follow-up update' => [
                'followup',
                'patients.visits.follow-up.update',
            ],

            'Adverse event update' => [
                'event',
                'patients.visits.adverse-events.update',
            ],
        ];
    }

    #[DataProvider('completedChildRecordRoutes')]
    public function test_completed_child_records_cannot_be_modified(
        string $recordType,
        string $routeName
    ): void {
        [
            $patient,
            $visit,
            $treatment,
            $adherence,
            $followup,
            $event,
        ] = $this->createCompletedVisitWithRecords();

        $records = [
            'treatment' => $treatment,
            'adherence' => $adherence,
            'followup' => $followup,
            'event' => $event,
        ];

        $originalRecords = [];

        foreach ($records as $key => $record) {
            $originalRecords[$key] =
                $record->fresh()->getAttributes();
        }

        $originalVisit =
            $visit->fresh()->getAttributes();

        $parameter = match ($recordType) {
            'treatment', 'adherence' => $treatment,
            'followup' => $followup,
            'event' => $event,
        };

        $data = match ($recordType) {
            'treatment' => [
                'medication_name' => 'Changed Medication',
                'start_date' => now()->toDateString(),
                'status' => 'stopped',
            ],

            'adherence' => [
                'assessment_date' => now()->toDateString(),
                'count_basis' => 'expected_taken',
                'tablets_expected' => 30,
                'tablets_taken' => 10,
            ],

            'followup' => [
                'follow_up_date' => now()->toDateString(),
                'progress_notes' => 'Unauthorized change',
            ],

            'event' => [
                'event_date' => now()->toDateString(),
                'description' => 'Unauthorized change',
            ],
        };

        $this->putJson(
            route(
                $routeName,
                [$patient, $visit, $parameter]
            ),
            $data
        )->assertStatus(409)
            ->assertJsonStructure(['message']);

        // Verify every existing child record remains unchanged.

        foreach ($records as $key => $record) {
            $this->assertSame(
                $originalRecords[$key],
                $record->fresh()->getAttributes()
            );
        }

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $this->assertSame(
            1,
            $visit->treatments()->count()
        );

        $this->assertSame(
            1,
            $treatment->adherence()->count()
        );

        $this->assertSame(
            1,
            $visit->followUps()->count()
        );

        $this->assertSame(
            1,
            $visit->adverseEvents()->count()
        );
    }
    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_add_monitoring_after_completion(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalVisit =
            $visit->fresh()->getAttributes();

        $user = $this->signInAs($role);

        // Add new follow-up information.

        $this->post(
            route(
                'patients.visits.follow-up.store',
                [$patient, $visit]
            ),
            [
                'follow_up_date' => now()->toDateString(),
                'progress_notes' => 'Post-completion monitoring',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $entry = $visit->followUps()
            ->firstOrFail();

        $this->assertSame(
            'Post-completion monitoring',
            $entry->progress_notes
        );

        $this->assertEquals(
            $user->id,
            $entry->recorded_by
        );

        // Record a new adverse event.

        $this->post(
            route(
                'patients.visits.adverse-events.store',
                [$patient, $visit]
            ),
            [
                'event_date' => now()->toDateString(),
                'description' => 'Post-completion adverse event',
                'severity' => 'Mild',
                'is_serious' => false,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $event = $visit->adverseEvents()
            ->firstOrFail();

        $this->assertSame(
            'Post-completion adverse event',
            $event->description
        );

        // Completed visit itself must remain unchanged.

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );
    }
    public function test_doctor_can_manage_alerts_after_completion(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $originalVisit =
            $visit->fresh()->getAttributes();

        $this->post(
            route(
                'patients.visits.alerts.store',
                [$patient, $visit]
            ),
            [
                'alert_type' => 'Post-completion alert',
                'message' => 'Synthetic monitoring alert',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $alert = $visit->clinicalAlerts()
            ->firstOrFail();

        $this->assertSame(
            'open',
            $alert->status
        );

        $this->patch(
            route(
                'patients.visits.alerts.resolve',
                [$patient, $visit, $alert]
            ),
            [
                'resolution_notes' => 'Synthetic resolution',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(
            'resolved',
            $alert->fresh()->status
        );

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );
    }
    public static function invalidCompletionRequirements(): array
    {
        return [
            'Missing assessment date' => [
                'missing_assessment_date',
            ],

            'Future assessment date' => [
                'future_assessment_date',
            ],

            'Assessment before birth' => [
                'assessment_before_birth',
            ],

            'Missing investigator' => [
                'missing_investigator',
            ],

            'Missing vital measurements' => [
                'missing_vitals',
            ],

            'Empty vital measurements' => [
                'empty_vitals',
            ],

            'Missing safety assessment' => [
                'missing_safety',
            ],

            'Future safety assessment date' => [
                'future_safety_date',
            ],
        ];
    }

    #[DataProvider('invalidCompletionRequirements')]
    public function test_completion_checklist_rejects_invalid_records(
        string $condition
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createReadyToCompleteVisit(
            $patient
        );

        // Deliberately introduce invalid test data.

        switch ($condition) {
            case 'missing_assessment_date':
                $visit->update([
                    'assessment_date' => null,
                ]);
                break;

            case 'future_assessment_date':
                $visit->update([
                    'assessment_date' =>
                        now()->addDay()->toDateString(),
                ]);
                break;

            case 'assessment_before_birth':
                $visit->update([
                    'assessment_date' =>
                        $patient->date_of_birth
                            ->copy()
                            ->subDay()
                            ->toDateString(),
                ]);
                break;

            case 'missing_investigator':
                $visit->update([
                    'investigator_id' => null,
                ]);
                break;

            case 'missing_vitals':
                $visit->vitals()->delete();
                break;

            case 'empty_vitals':
                $visit->vitals()->update([
                    'weight_kg' => null,
                    'height_cm' => null,
                    'waist_cm' => null,
                    'systolic_bp' => null,
                    'diastolic_bp' => null,
                    'heart_rate' => null,
                ]);
                break;

            case 'missing_safety':
                $visit->safetyAssessment()->delete();
                break;

            case 'future_safety_date':
                $visit->safetyAssessment()->update([
                    'assessment_date' =>
                        now()->addDay()->toDateString(),
                ]);
                break;
        }

        $this->assertNotEmpty(
            \App\Services\VisitCompletionChecklist::issues(
                $patient,
                $visit->fresh()
            )
        );

        $this->patch(
            route(
                'patients.visits.complete',
                [$patient, $visit]
            )
        )->assertSessionHasErrors(
                'visit_completion'
            );

        $this->assertNull(
            $visit->fresh()->visited_at
        );
    }
}