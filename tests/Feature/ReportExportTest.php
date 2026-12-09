<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Role;
use App\Models\User;
use App\Models\StudyAuditLog;
use App\Services\ResearchVisitExport;
use App\Models\Permission;
use App\Models\UserPermission;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use App\Models\LabTest;
use App\Models\ConsentVersion;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use PHPUnit\Framework\Attributes\DataProvider;

use Tests\TestCase;

class ReportExportTest extends TestCase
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
            $this->users[$role] =
                $this->createStaff($role);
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
    | Synthetic Patient and Visit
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

            'full_name' => 'Synthetic Report Patient ' . $number,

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

    private function createVisit(
        Patient $patient
    ): Visit {
        return $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => now()->toDateString(),
            'visited_at' => null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Doctor Suggestion Helper
    |--------------------------------------------------------------------------
    */

    private function createSuggestion(
        Patient $patient,
        Visit $visit
    ): int {
        $this->signInAs('Doctor');

        $this->post(
            route('study-ui.suggestion.store', [
                $patient,
                $visit,
            ]),
            [
                'suggestion' =>
                    'Synthetic doctor suggestion',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('study-ui.suggestion', [
                    $patient,
                    $visit,
                ])
            );

        return (int) DB::table('study_suggestions')
            ->where('visit_id', $visit->getKey())
            ->latest('id')
            ->value('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Role Providers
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

    public static function exportAuthorizedRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Doctor' => ['Doctor'],
        ];
    }

    public static function restrictedSuggestionRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Assistant' => ['Assistant'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Test A: Patient Report Access
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_authorized_staff_can_view_patient_report(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $response = $this->get(
            route('study-ui.report', $patient)
        );

        $response->assertOk()
            ->assertViewIs(
                'components.study-ui.report'
            )
            ->assertViewHas('patient')
            ->assertViewHas('rows')
            ->assertViewHas('series')
            ->assertViewHas('suggestions')
            ->assertViewHas('generatedAt')
            ->assertViewHas('generatedBy')
            ->assertSee($patient->full_name);

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $this->assertStringContainsString(
            'private',
            $response->headers->get('Cache-Control')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test B: Printable Report
    |--------------------------------------------------------------------------
    */

    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_open_printable_report(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $response = $this->get(
            route('study-ui.report.print', $patient)
        );

        $response->assertOk()
            ->assertViewIs(
                'components.study-ui.report-document'
            )
            ->assertSee($patient->full_name);

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test C: Assistant Export Restrictions
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_export_patient_report(): void
    {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $routes = [
            'study-ui.report.print',
            'study-ui.report.pdf',
            'study-ui.report.excel',
        ];

        foreach ($routes as $routeName) {
            $this->get(
                route($routeName, $patient)
            )->assertForbidden();
        }

        $this->assertSame(
            0,
            StudyAuditLog::whereIn('action', [
                'export_pdf',
                'export_excel',
            ])->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test D: Guest Restrictions
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_access_patient_reports(): void
    {
        $patient = $this->createPatient();

        foreach ([
            'study-ui.report',
            'study-ui.report.print',
            'study-ui.report.pdf',
            'study-ui.report.excel',
        ] as $routeName) {
            $this->get(
                route($routeName, $patient)
            )->assertRedirect(
                    route('login')
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Test E: Doctor Suggestion Access
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_staff_can_view_doctor_suggestions(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->createSuggestion(
            $patient,
            $visit
        );

        $this->signInAs($role);

        $this->get(
            route('study-ui.suggestion', [
                $patient,
                $visit,
            ])
        )->assertOk()
            ->assertViewIs(
                'components.study-ui.suggestion'
            )
            ->assertViewHas('suggestions')
            ->assertViewHas('calculations')
            ->assertSee(
                'Synthetic doctor suggestion'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Test F: Doctor Suggestion and Audit
    |--------------------------------------------------------------------------
    */

    public function test_doctor_can_save_suggestion_with_audit(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $id = $this->createSuggestion(
            $patient,
            $visit
        );

        $this->assertDatabaseHas(
            'study_suggestions',
            [
                'id' => $id,

                'visit_id' =>
                    $visit->getKey(),

                'author_id' =>
                    $doctor->id,

                'suggestion' =>
                    'Synthetic doctor suggestion',
            ]
        );

        $this->assertDatabaseHas(
            'study_audit_logs',
            [
                'user_id' => $doctor->id,
                'action' => 'create',
                'subject_type' => 'study_suggestion',
                'subject_id' => (string) $id,
            ]
        );

        $this->assertDatabaseCount(
            'study_suggestions',
            1
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test G: Non-Doctor Suggestion Restrictions
    |--------------------------------------------------------------------------
    */

    #[DataProvider('restrictedSuggestionRoles')]
    public function test_non_doctor_cannot_create_suggestion(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->postJson(
            route('study-ui.suggestion.store', [
                $patient,
                $visit,
            ]),
            [
                'suggestion' =>
                    'Unauthorized suggestion',
            ]
        )->assertForbidden();

        $this->assertDatabaseCount(
            'study_suggestions',
            0
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test H: Suggestion Validation
    |--------------------------------------------------------------------------
    */

    public static function invalidSuggestions(): array
    {
        return [
            'Missing suggestion' => [[]],

            'Empty suggestion' => [
                ['suggestion' => ''],
            ],

            'Excessive length' => [
                ['suggestion' => str_repeat('A', 10001)],
            ],
        ];
    }

    #[DataProvider('invalidSuggestions')]
    public function test_invalid_doctor_suggestion_is_rejected(
        array $data
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->postJson(
            route('study-ui.suggestion.store', [
                $patient,
                $visit,
            ]),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'suggestion'
            );

        $this->assertDatabaseCount(
            'study_suggestions',
            0
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test I: Authorized Suggestion Printing
    |--------------------------------------------------------------------------
    */

    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_print_suggestion(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $id = $this->createSuggestion(
            $patient,
            $visit
        );

        $this->signInAs($role);

        $response = $this->get(
            route('study-ui.suggestion.print', [
                $patient,
                $visit,
                $id,
            ])
        );

        $response->assertOk()
            ->assertViewIs(
                'components.study-ui.suggestion-print'
            )
            ->assertSee(
                'Synthetic doctor suggestion'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test J: Assistant Printing Restrictions
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_print_doctor_suggestion(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $id = $this->createSuggestion(
            $patient,
            $visit
        );

        $this->signInAs('Assistant');

        $this->get(
            route('study-ui.suggestion.print', [
                $patient,
                $visit,
                $id,
            ])
        )->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Test K: Cross-Patient Protection
    |--------------------------------------------------------------------------
    */

    public function test_suggestion_cannot_be_accessed_through_another_patient(): void
    {
        $firstPatient = $this->createPatient();

        $secondPatient = $this->createPatient();

        $visit = $this->createVisit(
            $firstPatient
        );

        $id = $this->createSuggestion(
            $firstPatient,
            $visit
        );

        $this->get(
            route('study-ui.suggestion', [
                $secondPatient,
                $visit,
            ])
        )->assertNotFound();

        $this->postJson(
            route('study-ui.suggestion.store', [
                $secondPatient,
                $visit,
            ]),
            [
                'suggestion' =>
                    'Cross-patient modification',
            ]
        )->assertNotFound();

        $this->get(
            route('study-ui.suggestion.print', [
                $secondPatient,
                $visit,
                $id,
            ])
        )->assertNotFound();

        $this->assertDatabaseCount(
            'study_suggestions',
            1
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test L: Cross-Visit Protection
    |--------------------------------------------------------------------------
    */

    public function test_suggestion_cannot_be_printed_using_another_visit(): void
    {
        $patient = $this->createPatient();

        $firstVisit = $this->createVisit(
            $patient
        );

        $secondVisit = $patient->visits()
            ->create([
                'time_point' => 'month_3',
                'due_date' => now()->toDateString(),
                'visited_at' => null,
            ]);

        $id = $this->createSuggestion(
            $patient,
            $firstVisit
        );

        $this->get(
            route('study-ui.suggestion.print', [
                $patient,
                $secondVisit,
                $id,
            ])
        )->assertNotFound();
    }
    private function assertExportAudit(
        Patient $patient,
        User $user,
        string $action,
        int $expectedCount = 1
    ): void {
        $query = StudyAuditLog::query()
            ->where('action', $action)
            ->where('subject_type', 'Patient')
            ->where('subject_id', (string) $patient->getKey())
            ->where('user_id', $user->id);

        $this->assertSame(
            $expectedCount,
            $query->count()
        );

        $this->assertNotNull(
            $query->latest('id')->firstOrFail()->created_at
        );
    }
    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_download_pdf_report(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $response = $this->get(
            route('study-ui.report.pdf', $patient)
        );

        $response->assertOk()
            ->assertDownload(
                'Patient_Report_' .
                $patient->getKey() .
                '.pdf'
            )
            ->assertHeader(
                'Content-Type',
                'application/pdf'
            )
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $content = $response->getContent();

        // Verify actual PDF file signature.

        $this->assertStringStartsWith(
            '%PDF-',
            $content
        );

        $this->assertStringContainsString(
            '%%EOF',
            $content
        );

        $this->assertGreaterThan(
            1000,
            strlen($content)
        );

        // Verify privacy headers.

        $this->assertStringContainsString(
            'private',
            $response->headers->get('Cache-Control')
        );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        // Verify export audit.

        $this->assertExportAudit(
            $patient,
            $user,
            'export_pdf'
        );
    }
    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_download_excel_report(
        string $role
    ): void {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $this->createSuggestion(
            $patient,
            $visit
        );

        $user = $this->signInAs($role);

        // Record synthetic vital measurements.

        $this->put(
            route(
                'patients.visits.vitals.update',
                [$patient, $visit]
            ),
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

        $response = $this->get(
            route('study-ui.report.excel', $patient)
        );

        $response->assertOk()
            ->assertDownload(
                'Patient_Report_' .
                $patient->getKey() .
                '.xlsx'
            )
            ->assertHeader(
                'Content-Type',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            )
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $this->assertStringContainsString(
            'private',
            $response->headers->get('Cache-Control')
        );

        // Execute the streamed response.

        $contents = $response->streamedContent();

        $this->assertStringStartsWith(
            "PK\x03\x04",
            $contents
        );

        // Save only to a temporary testing file.

        $path = tempnam(
            sys_get_temp_dir(),
            'report-test-'
        );

        $this->assertNotFalse($path);

        $workbook = null;

        try {
            file_put_contents($path, $contents);

            $workbook = IOFactory::createReader('Xlsx')
                ->load($path);

            $this->assertSame(
                7,
                $workbook->getSheetCount()
            );

            $this->assertSame([
                'Patient Profile',
                'Study Visits',
                'Vitals',
                'Laboratory Results',
                'Liver Scores',
                'Treatment Summary',
                'Doctor Suggestions',
            ], $workbook->getSheetNames());

            // Verify patient profile.

            $profile = $workbook->getSheetByName(
                'Patient Profile'
            );

            $this->assertSame(
                $patient->study_code,
                $profile->getCell('B3')->getValue()
            );

            $this->assertSame(
                $patient->full_name,
                $profile->getCell('B4')->getValue()
            );

            $this->assertSame(
                (string) $patient->phone,
                $profile->getCell('B7')->getValue()
            );

            $this->assertSame(
                DataType::TYPE_STRING,
                $profile->getCell('B7')->getDataType()
            );

            // Verify clinical measurements.

            $vitals = $workbook->getSheetByName(
                'Vitals'
            );

            $this->assertEquals(
                75,
                $vitals->getCell('B2')->getValue()
            );

            $this->assertEquals(
                170,
                $vitals->getCell('C2')->getValue()
            );

            $this->assertEqualsWithDelta(
                75 / (1.70 ** 2),
                (float) $vitals->getCell('D2')->getValue(),
                0.05
            );

            $this->assertSame(
                DataType::TYPE_NUMERIC,
                $vitals->getCell('B2')->getDataType()
            );

            // Verify doctor suggestion.

            $suggestions = $workbook->getSheetByName(
                'Doctor Suggestions'
            );

            $this->assertSame(
                'Synthetic doctor suggestion',
                $suggestions->getCell('D2')->getValue()
            );

        } finally {
            if ($workbook !== null) {
                $workbook->disconnectWorksheets();
            }

            if (is_file($path)) {
                unlink($path);
            }
        }

        // Verify audit after consuming the streamed file.

        $this->assertExportAudit(
            $patient,
            $user,
            'export_excel'
        );
    }
    public function test_excel_export_preserves_formula_like_text(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $formulaLikeText = '=1+1';

        $patient->update([
            'full_name' => $formulaLikeText,
        ]);

        $response = $this->get(
            route('study-ui.report.excel', $patient)
        )->assertOk()
            ->assertDownload();

        $contents = $response->streamedContent();

        $path = tempnam(
            sys_get_temp_dir(),
            'formula-test-'
        );

        $this->assertNotFalse($path);

        $workbook = null;

        try {
            file_put_contents($path, $contents);

            $workbook = IOFactory::createReader('Xlsx')
                ->load($path);

            $cell = $workbook
                ->getSheetByName('Patient Profile')
                ->getCell('B4');

            $this->assertSame(
                $formulaLikeText,
                $cell->getValue()
            );

            $this->assertSame(
                DataType::TYPE_STRING,
                $cell->getDataType()
            );

            $this->assertNotSame(
                DataType::TYPE_FORMULA,
                $cell->getDataType()
            );

        } finally {
            if ($workbook !== null) {
                $workbook->disconnectWorksheets();
            }

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
    public function test_patient_report_does_not_include_other_patient_data(): void
    {
        $firstPatient = $this->createPatient();

        $secondPatient = $this->createPatient();

        $firstVisit = $this->createVisit(
            $firstPatient
        );

        $secondVisit = $this->createVisit(
            $secondPatient
        );

        $this->signInAs('Doctor');

        $this->post(
            route('study-ui.suggestion.store', [
                $firstPatient,
                $firstVisit,
            ]),
            [
                'suggestion' => 'FIRST-PATIENT-ADVICE',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->post(
            route('study-ui.suggestion.store', [
                $secondPatient,
                $secondVisit,
            ]),
            [
                'suggestion' => 'SECOND-PATIENT-PRIVATE-ADVICE',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        foreach ([
            'study-ui.report',
            'study-ui.report.print',
        ] as $routeName) {
            $response = $this->get(
                route($routeName, $firstPatient)
            );

            $response->assertOk()
                ->assertSee('FIRST-PATIENT-ADVICE')
                ->assertDontSee(
                    'SECOND-PATIENT-PRIVATE-ADVICE'
                );

            $response->assertDontSee(
                $secondPatient->full_name
            );
        }
    }
    public function test_patient_access_denial_blocks_reports_and_suggestions(): void
    {
        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $suggestionId = $this->createSuggestion(
            $patient,
            $visit
        );

        $doctor = $this->signInAs('Doctor');

        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $doctor->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $this->users['Admin']->id,
        ]);

        foreach ([
            'study-ui.report',
            'study-ui.report.print',
            'study-ui.report.pdf',
            'study-ui.report.excel',
        ] as $routeName) {
            $this->get(
                route($routeName, $patient)
            )->assertForbidden();
        }

        $this->get(
            route('study-ui.suggestion', [
                $patient,
                $visit,
            ])
        )->assertForbidden();

        $this->postJson(
            route('study-ui.suggestion.store', [
                $patient,
                $visit,
            ]),
            [
                'suggestion' => 'Blocked suggestion',
            ]
        )->assertForbidden();

        $this->get(
            route('study-ui.suggestion.print', [
                $patient,
                $visit,
                $suggestionId,
            ])
        )->assertForbidden();

        $this->assertDatabaseCount(
            'study_suggestions',
            1
        );

        $this->assertSame(
            0,
            StudyAuditLog::whereIn('action', [
                'export_pdf',
                'export_excel',
            ])->count()
        );
    }
    public function test_bangla_pdf_redirects_to_printable_report(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $this->withSession([
            'locale' => 'bn',
        ]);

        $response = $this->get(
            route('study-ui.report.pdf', $patient)
        );

        $response->assertRedirect(
            route('study-ui.report.print', $patient)
        );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'export_pdf'
            )->count()
        );
    }
    private function parseResearchCsv(string $content): array
    {
        // Remove the UTF-8 BOM when present.
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        $stream = fopen('php://temp', 'w+');

        try {
            fwrite($stream, $content);
            rewind($stream);

            $rows = [];

            while (
                ($row = fgetcsv(
                    $stream,
                    0,
                    ',',
                    '"',
                    ''
                )) !== false
            ) {
                $rows[] = $row;
            }

            return $rows;

        } finally {
            fclose($stream);
        }
    }
    private function assertResearchExportAudit(
        User $user,
        string $action,
        string $subjectType
    ): void {
        $this->assertDatabaseHas(
            'study_audit_logs',
            [
                'user_id' => $user->id,
                'action' => $action,
                'subject_type' => $subjectType,
            ]
        );
    }
    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_export_patient_summary_csv(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        // Prepare a completed visit fixture.
        $visit->update([
            'visited_at' => now(),
        ]);

        $response = $this->get(
            route(
                'dashboard.research.patients.export'
            )
        );

        $response->assertOk()
            ->assertDownload(
                'research-patients.csv'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $content = $response->streamedContent();

        $rows = $this->parseResearchCsv($content);

        $this->assertSame([
            'study_code',
            'eligibility_status',
            'consent_status',
            'consent_version',
            'completed_visits',
        ], $rows[0]);

        $this->assertCount(2, $rows);

        $this->assertSame([
            $patient->study_code,
            'unreviewed',
            'not_recorded',
            '',
            '1',
        ], $rows[1]);

        // Direct personal identifiers must not appear.

        $this->assertStringNotContainsString(
            $patient->full_name,
            $content
        );

        $this->assertStringNotContainsString(
            $patient->phone,
            $content
        );

        $this->assertStringNotContainsString(
            $patient->email,
            $content
        );

        $this->assertResearchExportAudit(
            $user,
            'export_research_csv',
            'ResearchPatient'
        );
    }
    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_export_visit_summary_csv(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();

        $baseline = $this->createVisit($patient);

        $baseline->update([
            'visited_at' => now(),
        ]);

        $month3 = $patient->visits()->create([
            'time_point' => 'month_3',
            'due_date' =>
                now()->addMonths(3)->toDateString(),
            'visited_at' => null,
        ]);

        $response = $this->get(
            route('dashboard.research.export')
        );

        $response->assertOk()
            ->assertDownload(
                'research-visit-summary.csv'
            )
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $content = $response->streamedContent();

        $rows = $this->parseResearchCsv($content);

        $this->assertSame([
            'study_code',
            'time_point',
            'due_date',
            'completed_at',
        ], $rows[0]);

        $this->assertCount(3, $rows);

        $records = collect(
            array_slice($rows, 1)
        )->keyBy(fn($row) => $row[1]);

        $this->assertSame(
            $patient->study_code,
            $records['baseline'][0]
        );

        $this->assertSame(
            $baseline->fresh()
                ->visited_at
                ->format('Y-m-d H:i:s'),
            $records['baseline'][3]
        );

        $this->assertSame(
            $month3->due_date->format('Y-m-d'),
            $records['month_3'][2]
        );

        $this->assertSame(
            '',
            $records['month_3'][3]
        );

        $this->assertStringNotContainsString(
            $patient->full_name,
            $content
        );

        $this->assertResearchExportAudit(
            $user,
            'export_research_visit_summary_csv',
            'ResearchVisit'
        );
    }
    #[DataProvider('exportAuthorizedRoles')]
    public function test_authorized_staff_can_export_detailed_research_csv(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();

        $patient->update([
            'occupation' => 'Service',
            'education_level' => 'Graduate',
            'residence_type' => 'Urban',
        ]);

        $visit = $this->createVisit($patient);

        $this->put(
            route(
                'patients.visits.vitals.update',
                [$patient, $visit]
            ),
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

        $response = $this->get(
            route(
                'dashboard.research.patients.export-detailed'
            )
        );

        $response->assertOk()
            ->assertDownload(
                'research-visit-details.csv'
            )
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $content = $response->streamedContent();

        $this->assertStringStartsWith(
            "\xEF\xBB\xBF",
            $content
        );

        $rows = $this->parseResearchCsv($content);

        $this->assertSame(
            ResearchVisitExport::columns(),
            $rows[0]
        );

        $this->assertCount(2, $rows);

        $this->assertCount(
            count($rows[0]),
            $rows[1]
        );

        $record = array_combine(
            $rows[0],
            $rows[1]
        );

        // Patient and visit identification.

        $this->assertSame(
            $patient->study_code,
            $record['study_code']
        );

        $this->assertSame(
            'baseline',
            $record['time_point']
        );

        // Verify coded demographic values.

        $this->assertSame(
            '1',
            $record['sex_code']
        );

        $this->assertSame(
            '1',
            $record['occupation_code']
        );

        $this->assertSame(
            'mapped',
            $record['occupation_mapping_status']
        );

        $this->assertSame(
            '4',
            $record['education_code']
        );

        $this->assertSame(
            '1',
            $record['residence_code']
        );

        // Verify clinical measurements.

        $this->assertEquals(
            75,
            (float) $record['weight_kg']
        );

        $this->assertEquals(
            170,
            (float) $record['height_cm']
        );

        $this->assertEqualsWithDelta(
            75 / (1.70 ** 2),
            (float) $record['bmi'],
            0.05
        );

        // Missing data must remain empty.

        $this->assertSame(
            '',
            $record['alt_value']
        );

        $this->assertSame(
            '',
            $record['fast_score']
        );

        $this->assertSame(
            '',
            $record['fatigue']
        );

        $this->assertSame(
            '0',
            $record['adverse_event_count']
        );

        // Direct personal identifiers must not appear.

        foreach ([
            $patient->full_name,
            $patient->phone,
            $patient->email,
            $patient->address,
        ] as $privateValue) {
            $this->assertStringNotContainsString(
                $privateValue,
                $content
            );
        }

        $this->assertResearchExportAudit(
            $user,
            'export_research_detailed_csv',
            'ResearchVisit'
        );
    }
    public static function researchExportRoutes(): array
    {
        return [
            'Patient summary' => [
                'dashboard.research.patients.export',
            ],

            'Visit summary' => [
                'dashboard.research.export',
            ],

            'Detailed research' => [
                'dashboard.research.patients.export-detailed',
            ],
        ];
    }

    #[DataProvider('researchExportRoutes')]
    public function test_assistant_cannot_export_research_data(
        string $routeName
    ): void {
        $this->signInAs('Assistant');

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $this->get(
            route($routeName)
        )->assertForbidden();

        $this->assertSame(
            0,
            StudyAuditLog::whereIn('action', [
                'export_research_csv',
                'export_research_visit_summary_csv',
                'export_research_detailed_csv',
            ])->count()
        );
    }
    #[DataProvider('researchExportRoutes')]
    public function test_guest_cannot_export_research_data(
        string $routeName
    ): void {
        $this->get(
            route($routeName)
        )->assertRedirect(
                route('login')
            );
    }
    #[DataProvider('researchExportRoutes')]
    public function test_research_csv_neutralizes_formula_like_study_codes(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $patient->update([
            'study_code' => '=1+1',
        ]);

        $response = $this->get(
            route($routeName)
        )->assertOk()
            ->assertDownload();

        $rows = $this->parseResearchCsv(
            $response->streamedContent()
        );

        $this->assertCount(2, $rows);

        $record = array_combine(
            $rows[0],
            $rows[1]
        );

        $this->assertSame(
            "'=1+1",
            $record['study_code']
        );
    }
    #[DataProvider('researchExportRoutes')]
    public function test_archived_patients_are_excluded_from_research_exports(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $activePatient = $this->createPatient();

        $archivedPatient = $this->createPatient();

        $this->createVisit($activePatient);

        $this->createVisit($archivedPatient);

        // Soft-delete the synthetic patient.

        $archivedPatient->delete();

        $response = $this->get(
            route($routeName)
        )->assertOk()
            ->assertDownload();

        $rows = $this->parseResearchCsv(
            $response->streamedContent()
        );

        $codes = [];

        foreach (array_slice($rows, 1) as $row) {
            $record = array_combine(
                $rows[0],
                $row
            );

            $codes[] = $record['study_code'];
        }

        $this->assertContains(
            $activePatient->study_code,
            $codes
        );

        $this->assertNotContains(
            $archivedPatient->study_code,
            $codes
        );

        $this->assertCount(1, $codes);
    }
    public static function filteredResearchRoutes(): array
    {
        return [
            'Patient summary' => [
                'dashboard.research.patients.export',
            ],

            'Detailed research' => [
                'dashboard.research.patients.export-detailed',
            ],
        ];
    }

    #[DataProvider('filteredResearchRoutes')]
    public function test_research_export_respects_study_code_search(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $firstPatient = $this->createPatient();

        $secondPatient = $this->createPatient();

        $this->createVisit($firstPatient);

        $this->createVisit($secondPatient);

        $response = $this->get(
            route($routeName, [
                'search' => $firstPatient->study_code,
            ])
        )->assertOk()
            ->assertDownload();

        $rows = $this->parseResearchCsv(
            $response->streamedContent()
        );

        $this->assertCount(2, $rows);

        $record = array_combine(
            $rows[0],
            $rows[1]
        );

        $this->assertSame(
            $firstPatient->study_code,
            $record['study_code']
        );

        $this->assertNotSame(
            $secondPatient->study_code,
            $record['study_code']
        );
    }
    #[DataProvider('filteredResearchRoutes')]
    public function test_invalid_research_export_filters_are_rejected(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $this->getJson(
            route($routeName, [
                'eligibility' => 'invalid-status',
            ])
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'eligibility'
            );

        $this->getJson(
            route($routeName, [
                'consent' => 'invalid-consent',
            ])
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'consent'
            );

        $this->getJson(
            route($routeName, [
                'search' => str_repeat('A', 31),
            ])
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'search'
            );

        $this->assertSame(
            0,
            StudyAuditLog::whereIn('action', [
                'export_research_csv',
                'export_research_detailed_csv',
            ])->count()
        );
    }
    public function test_detailed_export_contains_recorded_lab_results(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        $labTest = LabTest::where('test_code', 'ALT')
            ->firstOrFail();

        $this->put(
            route('patients.visits.labs.update', [
                $patient,
                $visit,
            ]),
            [
                'lab_test_id' => $labTest->id,
                'result_value' => 45,
                'unit' => 'U/L',
                'reference_upper_limit' => 40,
                'tested_at' => now()->toDateString(),
                'notes' => 'PRIVATE-LAB-NOTE',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $response = $this->get(
            route(
                'dashboard.research.patients.export-detailed'
            )
        )->assertOk()
            ->assertDownload();

        $content = $response->streamedContent();

        $rows = $this->parseResearchCsv($content);

        $this->assertCount(2, $rows);

        $record = array_combine(
            $rows[0],
            $rows[1]
        );

        $this->assertEquals(
            45,
            (float) $record['alt_value']
        );

        $this->assertSame(
            'U/L',
            $record['alt_unit']
        );

        $this->assertEquals(
            40,
            (float) $record['alt_upper_reference_limit']
        );

        $this->assertSame(
            now()->toDateString(),
            $record['alt_tested_at']
        );

        $this->assertSame(
            '',
            $record['ast_value']
        );

        $this->assertStringNotContainsString(
            'PRIVATE-LAB-NOTE',
            $content
        );
    }
    public function test_detailed_export_preserves_multiple_adherence_records(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        foreach ([
            ['Medication A', 27],
            ['Medication B', 24],
        ] as [$medication, $taken]) {

            $this->post(
                route(
                    'patients.visits.treatments.store',
                    [$patient, $visit]
                ),
                [
                    'medication_name' => $medication,
                    'start_date' => now()->toDateString(),
                    'status' => 'active',
                    'notes' => 'PRIVATE-TREATMENT-NOTE',
                ]
            )->assertSessionHasNoErrors()
                ->assertRedirect();

            $treatment = $visit->treatments()
                ->where('medication_name', $medication)
                ->firstOrFail();

            $this->put(
                route(
                    'patients.visits.treatments.adherence.update',
                    [$patient, $visit, $treatment]
                ),
                [
                    'assessment_date' =>
                        now()->toDateString(),

                    'count_basis' => 'expected_taken',

                    'tablets_expected' => 30,

                    'tablets_taken' => $taken,

                    'assessment_method' => 'pill_count',

                    'missed_doses' => 30 - $taken,

                    'missed_dose_reason' => 'forgotten',

                    'notes' => 'PRIVATE-ADHERENCE-NOTE',
                ]
            )->assertSessionHasNoErrors()
                ->assertRedirect();
        }

        $response = $this->get(
            route(
                'dashboard.research.patients.export-detailed'
            )
        )->assertOk()
            ->assertDownload();

        $content = $response->streamedContent();

        $rows = $this->parseResearchCsv($content);

        $this->assertCount(2, $rows);

        $record = array_combine(
            $rows[0],
            $rows[1]
        );

        $adherence = json_decode(
            $record['adherence_assessments_json'],
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $this->assertCount(2, $adherence);

        $percentages = array_map(
            fn($item) =>
                (float) $item['adherence_percentage'],
            $adherence
        );

        sort($percentages);

        $this->assertSame(
            [80.0, 90.0],
            $percentages
        );

        foreach ($adherence as $assessment) {
            $this->assertEquals(
                30,
                $assessment['tablets_expected']
            );

            $this->assertSame(
                'expected_taken',
                $assessment['count_basis']
            );

            $this->assertEquals(
                1,
                $assessment['assessment_method_code']
            );
        }

        foreach ([
            'Medication A',
            'Medication B',
            'PRIVATE-TREATMENT-NOTE',
            'PRIVATE-ADHERENCE-NOTE',
        ] as $privateValue) {
            $this->assertStringNotContainsString(
                $privateValue,
                $content
            );
        }
    }
    #[DataProvider('filteredResearchRoutes')]
    public function test_research_export_uses_latest_eligibility_review(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $firstPatient = $this->createPatient();

        $secondPatient = $this->createPatient();

        $this->createVisit($firstPatient);
        $this->createVisit($secondPatient);

        // First patient changes from pending to eligible.

        foreach (['pending', 'eligible'] as $status) {

            $this->post(
                route(
                    'patients.eligibility.store',
                    $firstPatient
                ),
                [
                    'status' => $status,
                    'notes' => 'Synthetic review history',
                ]
            )->assertSessionHasNoErrors()
                ->assertRedirect();
        }

        // Second patient remains pending.

        $this->post(
            route(
                'patients.eligibility.store',
                $secondPatient
            ),
            [
                'status' => 'pending',
                'notes' => 'Pending review',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        foreach ([
            'eligible' => $firstPatient,
            'pending' => $secondPatient,
        ] as $status => $expectedPatient) {

            $response = $this->get(
                route($routeName, [
                    'eligibility' => $status,
                ])
            )->assertOk()
                ->assertDownload();

            $rows = $this->parseResearchCsv(
                $response->streamedContent()
            );

            $this->assertCount(2, $rows);

            $record = array_combine(
                $rows[0],
                $rows[1]
            );

            $this->assertSame(
                $expectedPatient->study_code,
                $record['study_code']
            );

            $this->assertSame(
                $status,
                $record['eligibility_status']
            );
        }
    }
    #[DataProvider('filteredResearchRoutes')]
    public function test_research_export_respects_consent_status(
        string $routeName
    ): void {
        $this->signInAs('Doctor');

        $signedPatient = $this->createPatient();

        $withdrawnPatient = $this->createPatient();

        $unrecordedPatient = $this->createPatient();

        foreach ([
            $signedPatient,
            $withdrawnPatient,
            $unrecordedPatient,
        ] as $patient) {
            $this->createVisit($patient);
        }

        $version = ConsentVersion::create([
            'version_code' => 'REPORT-TEST-V1',
            'title' => 'Synthetic Research Consent',
            'effective_date' =>
                now()->subDays(30)->toDateString(),
            'is_active' => true,
        ]);

        foreach ([
            $signedPatient,
            $withdrawnPatient,
        ] as $patient) {

            $this->post(
                route('patients.consents.store', $patient),
                [
                    'consent_version_id' => $version->id,

                    'signed_at' =>
                        now()->subDays(2)
                            ->format('Y-m-d\TH:i'),

                    'consent_confirmed' => '1',
                ]
            )->assertSessionHasNoErrors()
                ->assertRedirect();
        }

        $consent = $withdrawnPatient
            ->latestConsent()
            ->firstOrFail();

        $this->patch(
            route('patients.consents.withdraw', [
                $withdrawnPatient,
                $consent,
            ]),
            [
                'withdrawn_at' =>
                    now()->subDay()->format('Y-m-d\TH:i'),

                'withdrawal_reason' =>
                    'Synthetic withdrawal',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        foreach ([
            'signed' => $signedPatient,
            'withdrawn' => $withdrawnPatient,
            'not_recorded' => $unrecordedPatient,
        ] as $status => $expectedPatient) {

            $response = $this->get(
                route($routeName, [
                    'consent' => $status,
                ])
            )->assertOk()
                ->assertDownload();

            $rows = $this->parseResearchCsv(
                $response->streamedContent()
            );

            $this->assertCount(2, $rows);

            $record = array_combine(
                $rows[0],
                $rows[1]
            );

            $this->assertSame(
                $expectedPatient->study_code,
                $record['study_code']
            );

            $this->assertSame(
                $status,
                $record['consent_status']
            );

            $this->assertSame(
                $status === 'not_recorded'
                ? ''
                : $version->version_code,
                $record['consent_version']
            );
        }
    }
    #[DataProvider('researchExportRoutes')]
    public function test_individual_patient_access_denial_blocks_research_export(
        string $routeName
    ): void {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->createVisit($patient);

        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $doctor->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $this->users['Admin']->id,
        ]);

        $this->get(
            route($routeName)
        )->assertForbidden();

        $this->assertSame(
            0,
            StudyAuditLog::whereIn('action', [
                'export_research_csv',
                'export_research_visit_summary_csv',
                'export_research_detailed_csv',
            ])->count()
        );
    }
    public function test_doctor_can_record_suggestion_after_visit_completion(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $visit = $this->createVisit($patient);

        // Prepare a completed visit fixture.

        $visit->update([
            'visited_at' => now(),
        ]);

        $originalVisit =
            $visit->fresh()->getAttributes();

        $id = $this->createSuggestion(
            $patient,
            $visit
        );

        $this->assertDatabaseHas(
            'study_suggestions',
            [
                'id' => $id,
                'visit_id' => $visit->getKey(),
                'author_id' => $this->users['Doctor']->id,
                'suggestion' => 'Synthetic doctor suggestion',
            ]
        );

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );
    }
}