<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\Patient;
use App\Models\LabTest;
use App\Models\StudyAuditLog;
use App\Services\HistoricalImportTemplate;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use App\Models\Permission;
use App\Models\UserPermission;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

use PHPUnit\Framework\Attributes\DataProvider;

use Tests\TestCase;

class HistoricalImportTest extends TestCase
{
    use RefreshDatabase;

    private array $users = [];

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
    | Test A: Admin Import Page
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_historical_import_page(): void
    {
        $this->signInAs('Admin');

        $response = $this->get(
            route('dashboard.research.import')
        );

        $response->assertOk()
            ->assertViewIs('research.import')
            ->assertViewHas('result')
            ->assertViewHas('workbookErrors')
            ->assertViewHas('confirmationToken')
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test B: Non-Admin Authorization
    |--------------------------------------------------------------------------
    */

    public static function restrictedRoles(): array
    {
        return [
            'Doctor' => ['Doctor'],
            'Assistant' => ['Assistant'],
        ];
    }

    #[DataProvider('restrictedRoles')]
    public function test_non_admin_cannot_access_import_module(
        string $role
    ): void {
        $this->signInAs($role);

        $originalCount = Patient::withTrashed()->count();

        $this->get(
            route('dashboard.research.import')
        )->assertForbidden();

        $this->get(
            route('dashboard.research.import.template')
        )->assertForbidden();

        $this->postJson(
            route('dashboard.research.import.preview'),
            []
        )->assertForbidden();

        $this->postJson(
            route('dashboard.research.import.confirm'),
            []
        )->assertForbidden();

        $this->assertSame(
            $originalCount,
            Patient::withTrashed()->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test C: Guest Restrictions
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_access_import_module(): void
    {
        foreach ([
            'dashboard.research.import',
            'dashboard.research.import.template',
        ] as $routeName) {
            $this->get(
                route($routeName)
            )->assertRedirect(
                    route('login')
                );
        }

        foreach ([
            'dashboard.research.import.preview',
            'dashboard.research.import.confirm',
        ] as $routeName) {
            $this->post(
                route($routeName),
                []
            )->assertRedirect(
                    route('login')
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Test D: Actual Excel Template Download
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_download_excel_import_template(): void
    {
        $this->signInAs('Admin');

        $response = $this->get(
            route('dashboard.research.import.template')
        );

        $response->assertOk()
            ->assertDownload(
                'Historical_Data_Import.xlsx'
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

        $contents = $response->streamedContent();

        $this->assertStringStartsWith(
            "PK\x03\x04",
            $contents
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test E: Invalid Workbook Upload
    |--------------------------------------------------------------------------
    */

    public static function invalidWorkbookTypes(): array
    {
        return [
            'Missing file' => ['missing'],
            'Invalid file type' => ['invalid_type'],
            'Oversized workbook' => ['oversized'],
            'Invalid extension' => ['invalid_extension'],
        ];
    }

    #[DataProvider('invalidWorkbookTypes')]
    public function test_invalid_workbook_upload_is_rejected(
        string $condition
    ): void {
        $this->signInAs('Admin');

        $originalCount = Patient::withTrashed()->count();

        $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

        $data = match ($condition) {
            'missing' => [],

            'invalid_type' => [
                'file' => UploadedFile::fake()->create(
                    'invalid.txt',
                    10,
                    'text/plain'
                ),
            ],

            'oversized' => [
                'file' => UploadedFile::fake()->create(
                    'large.xlsx',
                    5121,
                    $mime
                ),
            ],

            'invalid_extension' => [
                'file' => UploadedFile::fake()->create(
                    'invalid.txt',
                    10,
                    $mime
                ),
            ],
        };

        $this->post(
            route('dashboard.research.import.preview'),
            $data
        )->assertSessionHasErrors('file');

        $this->assertSame(
            $originalCount,
            Patient::withTrashed()->count()
        );

        $this->assertNull(
            session('historical_import_preview')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test F: Opening Import Page Clears Old Preview
    |--------------------------------------------------------------------------
    */

    public function test_import_page_clears_previous_confirmation(): void
    {
        $admin = $this->signInAs('Admin');

        $this->withSession([
            'historical_import_preview' => [
                'token' => str_repeat('a', 64),
                'hash' => str_repeat('b', 64),
                'user_id' => $admin->id,
                'expires_at' =>
                    now()->addMinutes(15)->timestamp,
            ],
        ]);

        $this->get(
            route('dashboard.research.import')
        )->assertOk()
            ->assertSessionMissing(
                'historical_import_preview'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Test G: Confirmation Requires Explicit Acceptance
    |--------------------------------------------------------------------------
    */

    public function test_import_requires_explicit_confirmation(): void
    {
        $this->signInAs('Admin');

        $originalCount = Patient::withTrashed()->count();

        $file = UploadedFile::fake()->create(
            'historical.xlsx',
            10,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $file,
                'confirmation_token' =>
                    str_repeat('a', 64),
                'confirm_import' => '0',
            ]
        )->assertSessionHasErrors(
                'confirm_import'
            );

        $this->assertSame(
            $originalCount,
            Patient::withTrashed()->count()
        );
    }
    private function createWorkbook(): Spreadsheet
    {
        $spreadsheet = HistoricalImportTemplate::build();

        $lab = LabTest::where('test_code', 'ALT')
            ->where('is_active', true)
            ->firstOrFail();

        // Configure the approved laboratory unit
// exclusively in the isolated testing database.

        $lab->update([
            'unit' => 'U/L',
        ]);

        $lab->refresh();


        // Patients worksheet.

        $patients = $spreadsheet->getSheetByName(
            'Patients'
        );

        $patients->fromArray([
            [
                'FL900001',
                'Synthetic Historical Patient',
                '1985-05-15',
                'Male',
                null,
                'Service',
                'Graduate',
                'Fictional Test Address',
                'historical@example.test',
                'Urban',
            ],
        ], null, 'A2');

        // Preserve the original leading zero.

        $patients->setCellValueExplicit(
            'E2',
            '01700000000',
            DataType::TYPE_STRING
        );

        // Visits worksheet.

        $spreadsheet->getSheetByName('Visits')
            ->fromArray([
                [
                    'FL900001',
                    'baseline',
                    '2025-01-15',
                    '2025-01-15',
                    'due',
                    '0',
                ],
            ], null, 'A2', true);

        // Laboratory Results worksheet.

        $spreadsheet->getSheetByName('Laboratory Results')
            ->fromArray([
                [
                    'FL900001',
                    'baseline',
                    'ALT',
                    45,
                    null,
                    $lab->unit,
                    '2025-01-15',
                    40,
                    'Synthetic historical laboratory result',
                ],
            ], null, 'A2');

        return $spreadsheet;
    }
    private function workbookContents(
        Spreadsheet $spreadsheet
    ): string {

        $path = tempnam(
            sys_get_temp_dir(),
            'historical-test-'
        );

        $this->assertNotFalse($path);

        try {
            $writer = new Xlsx($spreadsheet);

            $writer->setPreCalculateFormulas(false);

            $writer->save($path);

            $contents = file_get_contents($path);

            $this->assertNotFalse($contents);

            return $contents;

        } finally {
            $spreadsheet->disconnectWorksheets();

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
    private function uploadWorkbook(
        string $contents
    ): UploadedFile {

        return UploadedFile::fake()->createWithContent(
            'Historical_Data_Import.xlsx',
            $contents
        );
    }
    private function previewWorkbook(
        string $contents
    ): string {

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertOk()
            ->assertViewIs('research.import');

        $result = $response->viewData('result');

        $this->assertTrue(
            $result['ready_for_review'],
            json_encode(
                $result,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );

        $token = $response->viewData(
            'confirmationToken'
        );

        $this->assertIsString($token);

        $this->assertSame(
            64,
            strlen($token)
        );

        return $token;
    }
    public function test_valid_workbook_preview_does_not_import_records(): void
    {
        $admin = $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertOk()
            ->assertViewIs('research.import');

        $result = $response->viewData('result');

        $this->assertTrue(
            $result['ready_for_review']
        );

        $this->assertSame(3, $result['total_rows']);
        $this->assertSame(3, $result['valid_rows']);
        $this->assertSame(0, $result['invalid_rows']);

        $this->assertNull(
            $result['validated_data']
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);

        $preview = session(
            'historical_import_preview'
        );

        $this->assertIsArray($preview);

        $this->assertSame(
            $admin->id,
            $preview['user_id']
        );

        $this->assertSame(
            hash('sha256', $contents),
            $preview['hash']
        );

        $this->assertSame(
            64,
            strlen($preview['token'])
        );

        $this->assertSame(
            now()->addMinutes(15)->timestamp,
            $preview['expires_at']
        );

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_admin_can_confirm_and_import_valid_workbook(): void
    {
        $admin = $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $token = $this->previewWorkbook(
            $contents
        );

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $this->uploadWorkbook($contents),

                'confirmation_token' => $token,

                'confirm_import' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('dashboard.research.import')
            )
            ->assertSessionHas('import_success', [
                'patients' => 1,
                'visits' => 1,
                'laboratory' => 1,
                'total' => 3,
            ])
            ->assertSessionMissing(
                'historical_import_preview'
            );

        // Verify imported patient.

        $patient = Patient::where(
            'study_code',
            'FL900001'
        )->firstOrFail();

        $this->assertSame(
            'Synthetic Historical Patient',
            $patient->full_name
        );

        $this->assertSame(
            '+8801700000000',
            $patient->phone
        );

        $this->assertSame(
            '1985-05-15',
            $patient->date_of_birth->format('Y-m-d')
        );

        // Verify imported visit.

        $visit = $patient->visits()
            ->firstOrFail();

        $this->assertSame(
            'baseline',
            $visit->time_point
        );

        $this->assertSame(
            '2025-01-15',
            $visit->due_date->format('Y-m-d')
        );

        $this->assertNull(
            $visit->visited_at
        );

        $this->assertFalse(
            $visit->has_ifg_or_diabetes
        );

        // Verify imported laboratory result.

        $lab = $visit->labResults()
            ->firstOrFail();

        $this->assertEquals(
            45,
            (float) $lab->result_value
        );

        $this->assertEquals(
            40,
            (float) $lab->reference_upper_limit
        );

        $this->assertSame(
            '2025-01-15',
            $lab->tested_at->format('Y-m-d')
        );

        $this->assertSame(
            'ALT',
            $lab->labTest->test_code
        );

        // Verify exactly three imported records.

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseCount('lab_results', 1);

        // Verify audit history.

        foreach ([
            'Patient' => $patient->getKey(),
            'Visit' => $visit->getKey(),
            'LabResult' => $lab->getKey(),
        ] as $type => $id) {

            $this->assertDatabaseHas(
                'study_audit_logs',
                [
                    'action' => 'historical_import',
                    'subject_type' => $type,
                    'subject_id' => (string) $id,
                    'user_id' => $admin->id,
                ]
            );
        }

        $this->assertSame(
            3,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_empty_workbook_is_not_ready_for_import(): void
    {
        $this->signInAs('Admin');

        $contents = $this->workbookContents(
            HistoricalImportTemplate::build()
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertOk();

        $result = $response->viewData('result');

        $this->assertSame(
            0,
            $result['total_rows']
        );

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public static function invalidHistoricalRows(): array
    {
        return [
            'Missing patient name' => [
                'Patients',
                'B2',
                null,
            ],

            'Future birth date' => [
                'Patients',
                'C2',
                '2099-01-01',
            ],

            'Invalid visit time point' => [
                'Visits',
                'B2',
                'month_24',
            ],

            'Assessment before birth' => [
                'Visits',
                'D2',
                '1980-01-01',
            ],

            'Invalid laboratory code' => [
                'Laboratory Results',
                'C2',
                'UNKNOWN-LAB',
            ],

            'Invalid laboratory unit' => [
                'Laboratory Results',
                'F2',
                'INVALID-UNIT',
            ],

            'Future laboratory date' => [
                'Laboratory Results',
                'G2',
                '2099-01-01',
            ],
        ];
    }

    #[DataProvider('invalidHistoricalRows')]
    public function test_invalid_historical_rows_block_import(
        string $sheet,
        string $cell,
        mixed $value
    ): void {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        $workbook->getSheetByName($sheet)
            ->setCellValue($cell, $value);

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertGreaterThan(
            0,
            $result['invalid_rows']
        );

        $this->assertGreaterThan(
            0,
            $result['summary'][$sheet]['invalid']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public function test_workbook_formulas_are_rejected(): void
    {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        $workbook->getSheetByName('Laboratory Results')
            ->setCellValueExplicit(
                'D2',
                '=40+5',
                DataType::TYPE_FORMULA
            );

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $errors = $result['results']
        ['Laboratory Results'][0]['errors'];

        $this->assertContains(
            'result_value: formulas are not allowed.',
            $errors
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('lab_results', 0);
    }
    public static function invalidWorkbookStructures(): array
    {
        return [
            'Missing worksheet' => ['missing_sheet'],
            'Unexpected worksheet' => ['extra_sheet'],
            'Invalid header' => ['invalid_header'],
        ];
    }

    #[DataProvider('invalidWorkbookStructures')]
    public function test_invalid_workbook_structure_is_rejected(
        string $condition
    ): void {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        switch ($condition) {
            case 'missing_sheet':

                $sheet = $workbook->getSheetByName(
                    'Laboratory Results'
                );

                $workbook->removeSheetByIndex(
                    $workbook->getIndex($sheet)
                );

                break;

            case 'extra_sheet':

                $workbook->createSheet()
                    ->setTitle('Unexpected');

                break;

            case 'invalid_header':

                $workbook->getSheetByName('Patients')
                    ->setCellValue('A1', 'patient_code');

                break;
        }

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        );

        $response->assertUnprocessable()
            ->assertViewIs('research.import');

        $this->assertNotEmpty(
            $response->viewData('workbookErrors')
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public static function duplicateWorkbookRows(): array
    {
        return [
            'Duplicate patient' => [
                'Patients',
                'A2:J2',
                'Duplicate study code in workbook.',
            ],

            'Duplicate visit' => [
                'Visits',
                'A2:F2',
                'Duplicate patient/time-point combination in workbook.',
            ],

            'Duplicate laboratory result' => [
                'Laboratory Results',
                'A2:I2',
                'Duplicate laboratory result in workbook.',
            ],
        ];
    }

    #[DataProvider('duplicateWorkbookRows')]
    public function test_duplicate_workbook_records_are_rejected(
        string $sheetName,
        string $range,
        string $expectedError
    ): void {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        $sheet = $workbook->getSheetByName(
            $sheetName
        );

        $values = $sheet->rangeToArray(
            $range,
            null,
            false,
            false
        );

        $sheet->fromArray(
            $values,
            null,
            'A3',
            true
        );

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertGreaterThan(
            0,
            $result['invalid_rows']
        );

        $this->assertContains(
            $expectedError,
            $result['results'][$sheetName][1]['errors']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public function test_existing_patient_cannot_be_overwritten(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Original Existing Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $original = $patient->fresh()->getAttributes();

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertContains(
            'Study code already exists. Existing patients cannot be overwritten.',
            $result['results']['Patients'][0]['errors']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $this->assertSame(
            $original,
            $patient->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public function test_archived_patient_cannot_receive_historical_records(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Synthetic Archived Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $patient->delete();

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertContains(
            'Study code belongs to an archived patient.',
            $result['results']['Patients'][0]['errors']
        );

        $this->assertContains(
            'Archived patients cannot receive imported visits.',
            $result['results']['Visits'][0]['errors']
        );

        $this->assertContains(
            'Laboratory results cannot be imported for archived patients.',
            $result['results']['Laboratory Results'][0]['errors']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);

        $this->assertTrue(
            Patient::withTrashed()
                ->findOrFail($patient->getKey())
                ->trashed()
        );
    }
    public function test_existing_visit_cannot_be_overwritten(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Existing Historical Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => '2025-01-10',
            'visited_at' => null,
        ]);

        $original = $visit->fresh()->getAttributes();

        $workbook = $this->createWorkbook();

        // Patient already exists, so remove the patient row.

        $workbook->getSheetByName('Patients')
            ->removeRow(2);

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertContains(
            'Visit already exists and will not be overwritten.',
            $result['results']['Visits'][0]['errors']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $this->assertSame(
            $original,
            $visit->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public function test_completed_visit_cannot_receive_imported_lab_results(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Completed Visit Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => '2025-01-15',
            'visited_at' => now(),
        ]);

        $original = $visit->fresh()->getAttributes();

        $workbook = $this->createWorkbook();

        $workbook->getSheetByName('Patients')
            ->removeRow(2);

        $workbook->getSheetByName('Visits')
            ->removeRow(2);

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $result = $response->viewData('result');

        $this->assertFalse(
            $result['ready_for_review']
        );

        $this->assertContains(
            'Completed visits require a separate authorized correction process.',
            $result['results']['Laboratory Results'][0]['errors']
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $this->assertSame(
            $original,
            $visit->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('lab_results', 0);
    }
    public function test_existing_laboratory_result_cannot_be_overwritten(): void
    {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Existing Laboratory Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => '2025-01-15',
            'visited_at' => null,
        ]);

        $lab = LabTest::where(
            'test_code',
            'ALT'
        )->firstOrFail();

        $result = $visit->labResults()->create([
            'lab_test_id' => $lab->id,
            'result_value' => 35,
            'unit' => 'U/L',
            'reference_upper_limit' => 40,
            'tested_at' => '2025-01-15',
        ]);

        $original = $result->fresh()->getAttributes();

        $workbook->getSheetByName('Patients')
            ->removeRow(2);

        $workbook->getSheetByName('Visits')
            ->removeRow(2);

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' => $this->uploadWorkbook($contents),
            ]
        )->assertOk();

        $preview = $response->viewData('result');

        $this->assertFalse(
            $preview['ready_for_review']
        );

        $this->assertContains(
            'Laboratory result already exists and will not be overwritten.',
            $preview['results']['Laboratory Results'][0]['errors']
        );

        $this->assertSame(
            $original,
            $result->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('lab_results', 1);

        $this->assertNull(
            $response->viewData('confirmationToken')
        );
    }
    public static function invalidConfirmationConditions(): array
    {
        return [
            'Missing preview' => ['missing'],
            'Invalid token' => ['invalid'],
            'Expired token' => ['expired'],
            'Different workbook' => ['different_file'],
            'Different user' => ['different_user'],
        ];
    }

    #[DataProvider('invalidConfirmationConditions')]
    public function test_invalid_import_confirmation_is_rejected(
        string $condition
    ): void {
        $admin = $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $token = str_repeat('a', 64);

        if ($condition !== 'missing') {
            $token = $this->previewWorkbook(
                $contents
            );
        }

        switch ($condition) {
            case 'invalid':

                $token = str_repeat('b', 64);

                break;

            case 'expired':

                $preview = session(
                    'historical_import_preview'
                );

                $preview['expires_at'] =
                    now()->subMinute()->timestamp;

                $this->withSession([
                    'historical_import_preview' =>
                        $preview,
                ]);

                break;

            case 'different_file':

                $workbook = $this->createWorkbook();

                $workbook->getSheetByName('Patients')
                    ->setCellValue(
                        'B2',
                        'Different Historical Patient'
                    );

                $contents = $this->workbookContents(
                    $workbook
                );

                break;

            case 'different_user':

                $preview = session(
                    'historical_import_preview'
                );

                $preview['user_id'] =
                    $this->users['Doctor']->id;

                $this->withSession([
                    'historical_import_preview' =>
                        $preview,
                ]);

                break;
        }

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $this->uploadWorkbook($contents),

                'confirmation_token' => $token,

                'confirm_import' => '1',
            ]
        )->assertRedirect(
                route('dashboard.research.import')
            )
            ->assertSessionHasErrors('import')
            ->assertSessionMissing(
                'historical_import_preview'
            );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_import_confirmation_token_cannot_be_reused(): void
    {
        $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $token = $this->previewWorkbook(
            $contents
        );

        // First confirmation succeeds.

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $this->uploadWorkbook($contents),
                'confirmation_token' => $token,
                'confirm_import' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertSessionHas('import_success')
            ->assertSessionMissing(
                'historical_import_preview'
            );

        // Attempt to reuse the consumed token.

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $this->uploadWorkbook($contents),
                'confirmation_token' => $token,
                'confirm_import' => '1',
            ]
        )->assertRedirect(
                route('dashboard.research.import')
            )
            ->assertSessionHasErrors('import');

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseCount('lab_results', 1);

        $this->assertSame(
            3,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_import_revalidates_records_after_preview(): void
    {
        $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $token = $this->previewWorkbook(
            $contents
        );

        // Simulate another process registering the same
        // study code after the workbook was previewed.

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Patient Created After Preview',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $original = $patient->fresh()->getAttributes();

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' => $this->uploadWorkbook($contents),
                'confirmation_token' => $token,
                'confirm_import' => '1',
            ]
        )->assertRedirect(
                route('dashboard.research.import')
            )
            ->assertSessionHasErrors('file')
            ->assertSessionMissing(
                'historical_import_preview'
            );

        $this->assertSame(
            $original,
            $patient->fresh()->getAttributes()
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_import_rolls_back_after_partial_insertion_failure(): void
    {
        $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $token = $this->previewWorkbook(
            $contents
        );

        /*
         * Create a temporary SQLite trigger to simulate
         * a laboratory insertion failure.
         *
         * This operates only in the testing database.
         */

        DB::unprepared("
        CREATE TEMP TRIGGER test_import_lab_failure
        BEFORE INSERT ON lab_results
        BEGIN
            SELECT RAISE(
                ABORT,
                'Synthetic laboratory insertion failure'
            );
        END;
    ");

        try {

            $this->post(
                route('dashboard.research.import.confirm'),
                [
                    'file' =>
                        $this->uploadWorkbook($contents),

                    'confirmation_token' => $token,

                    'confirm_import' => '1',
                ]
            )->assertRedirect(
                    route('dashboard.research.import')
                )
                ->assertSessionHasErrors('import')
                ->assertSessionMissing(
                    'historical_import_preview'
                );

            // All partially inserted records must be removed.

            $this->assertDatabaseCount(
                'patients',
                0
            );

            $this->assertDatabaseCount(
                'visits',
                0
            );

            $this->assertDatabaseCount(
                'lab_results',
                0
            );

            // Import audit records must also be rolled back.

            $this->assertSame(
                0,
                StudyAuditLog::where(
                    'action',
                    'historical_import'
                )->count()
            );

        } finally {

            DB::unprepared(
                'DROP TRIGGER IF EXISTS test_import_lab_failure'
            );
        }
    }
    public function test_import_can_add_visit_to_existing_patient(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Existing Historical Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $originalPatient =
            $patient->fresh()->getAttributes();

        $workbook = $this->createWorkbook();

        // Do not attempt to recreate the patient.

        $workbook->getSheetByName('Patients')
            ->removeRow(2);

        $contents = $this->workbookContents(
            $workbook
        );

        $token = $this->previewWorkbook(
            $contents
        );

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' =>
                    $this->uploadWorkbook($contents),

                'confirmation_token' => $token,

                'confirm_import' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertSessionHas('import_success', [
                'patients' => 0,
                'visits' => 1,
                'laboratory' => 1,
                'total' => 2,
            ]);

        $this->assertSame(
            $originalPatient,
            $patient->fresh()->getAttributes()
        );

        $visit = $patient->visits()
            ->firstOrFail();

        $this->assertSame(
            'baseline',
            $visit->time_point
        );

        $this->assertNull(
            $visit->visited_at
        );

        $this->assertEquals(
            45,
            (float) $visit->labResults()
                ->firstOrFail()
                ->result_value
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseCount('lab_results', 1);

        $this->assertSame(
            2,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }
    public function test_import_can_add_laboratory_result_to_existing_visit(): void
    {
        $this->signInAs('Admin');

        $patient = Patient::create([
            'study_code' => 'FL900001',
            'full_name' => 'Existing Visit Patient',
            'date_of_birth' => '1985-05-15',
            'sex' => 'Male',
        ]);

        $visit = $patient->visits()->create([
            'time_point' => 'baseline',
            'due_date' => '2025-01-15',
            'visited_at' => null,
        ]);

        $originalVisit =
            $visit->fresh()->getAttributes();

        $workbook = $this->createWorkbook();

        $workbook->getSheetByName('Patients')
            ->removeRow(2);

        $workbook->getSheetByName('Visits')
            ->removeRow(2);

        $contents = $this->workbookContents(
            $workbook
        );

        $token = $this->previewWorkbook(
            $contents
        );

        $this->post(
            route('dashboard.research.import.confirm'),
            [
                'file' =>
                    $this->uploadWorkbook($contents),

                'confirmation_token' => $token,

                'confirm_import' => '1',
            ]
        )->assertSessionHasNoErrors()
            ->assertSessionHas('import_success', [
                'patients' => 0,
                'visits' => 0,
                'laboratory' => 1,
                'total' => 1,
            ]);

        $this->assertSame(
            $originalVisit,
            $visit->fresh()->getAttributes()
        );

        $result = $visit->labResults()
            ->firstOrFail();

        $this->assertEquals(
            45,
            (float) $result->result_value
        );

        $this->assertSame(
            'U/L',
            $result->unit
        );

        $this->assertDatabaseCount('patients', 1);
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseCount('lab_results', 1);

        $this->assertSame(
            1,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }

    public static function workbookResourceLimits(): array
    {
        return [
            'Excessive data rows' => [
                'rows',
                'exceeds the maximum of 1000 data rows.',
            ],

            'Unexpected columns' => [
                'columns',
                'contains unexpected columns.',
            ],
        ];
    }

    #[DataProvider('workbookResourceLimits')]
    public function test_workbook_resource_limits_are_enforced(
        string $condition,
        string $expectedError
    ): void {
        $this->signInAs('Admin');

        $workbook = $this->createWorkbook();

        $sheet = $workbook->getSheetByName(
            'Patients'
        );

        if ($condition === 'rows') {

            // Row 1 is the header.
            // Row 1002 exceeds the permitted data range.

            $sheet->setCellValue(
                'A1002',
                'FL999999'
            );

        } else {

            // Patients supports columns A through J.

            $sheet->setCellValue(
                'K1',
                'unexpected_column'
            );
        }

        $contents = $this->workbookContents(
            $workbook
        );

        $response = $this->post(
            route('dashboard.research.import.preview'),
            [
                'file' =>
                    $this->uploadWorkbook($contents),
            ]
        )->assertUnprocessable();

        $errors = implode(
            ' ',
            $response->viewData('workbookErrors')
        );

        $this->assertStringContainsString(
            $expectedError,
            $errors
        );

        $this->assertNull(
            $response->viewData('confirmationToken')
        );

        $response->assertSessionMissing(
            'historical_import_preview'
        );

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);
    }
    public static function forbiddenWorkbookEntries(): array
    {
        return [
            'Macro entry' => [
                'xl/vbaProject.bin',
            ],

            'External link entry' => [
                'xl/externalLinks/externalLink1.xml',
            ],

            'Embedded object entry' => [
                'xl/embeddings/object1.bin',
            ],
        ];
    }

    #[DataProvider('forbiddenWorkbookEntries')]
    public function test_forbidden_workbook_entries_are_rejected(
        string $entry
    ): void {
        $this->signInAs('Admin');

        $contents = $this->workbookContents(
            $this->createWorkbook()
        );

        $path = tempnam(
            sys_get_temp_dir(),
            'historical-zip-'
        );

        $this->assertNotFalse($path);

        try {

            file_put_contents(
                $path,
                $contents
            );

            $zip = new \ZipArchive();

            $this->assertTrue(
                $zip->open($path)
            );

            // Harmless placeholder content.
            // No executable macros or external links.

            try {

                $this->assertTrue(
                    $zip->addFromString(
                        $entry,
                        'Synthetic test placeholder'
                    )
                );

            } finally {

                $zip->close();
            }

            $modifiedContents =
                file_get_contents($path);

            $this->assertNotFalse(
                $modifiedContents
            );

            $response = $this->post(
                route('dashboard.research.import.preview'),
                [
                    'file' => $this->uploadWorkbook(
                        $modifiedContents
                    ),
                ]
            )->assertUnprocessable();

            $this->assertContains(
                'Macros, external links and embedded objects are not supported.',
                $response->viewData('workbookErrors')
            );

            $response->assertSessionMissing(
                'historical_import_preview'
            );

            $this->assertDatabaseCount('patients', 0);
            $this->assertDatabaseCount('visits', 0);
            $this->assertDatabaseCount('lab_results', 0);

        } finally {

            if (is_file($path)) {
                unlink($path);
            }
        }
    }
    public static function deniedImportPermissions(): array
    {
        return [
            'Patient view denied' => [
                'view-patient-records',
            ],

            'Patient management denied' => [
                'manage-patient-records',
            ],
        ];
    }

    #[DataProvider('deniedImportPermissions')]
    public function test_individual_permission_denial_blocks_import(
        string $permissionName
    ): void {
        $admin = $this->signInAs('Admin');

        $permission = Permission::where(
            'name',
            $permissionName
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $admin->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $admin->id,
        ]);

        $this->get(
            route('dashboard.research.import')
        )->assertForbidden();

        $this->get(
            route('dashboard.research.import.template')
        )->assertForbidden();

        $this->postJson(
            route('dashboard.research.import.preview'),
            []
        )->assertForbidden();

        $this->postJson(
            route('dashboard.research.import.confirm'),
            []
        )->assertForbidden();

        $this->assertDatabaseCount('patients', 0);
        $this->assertDatabaseCount('visits', 0);
        $this->assertDatabaseCount('lab_results', 0);

        $this->assertSame(
            0,
            StudyAuditLog::where(
                'action',
                'historical_import'
            )->count()
        );
    }

}