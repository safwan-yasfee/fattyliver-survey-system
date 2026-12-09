<?php

namespace Tests\Feature;
use App\Models\StudyAuditLog;
use App\Models\Permission;
use App\Models\UserPermission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Patient;
use App\Models\Role;
use App\Models\User;
use App\Models\Consent;
use App\Models\ConsentVersion;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use PHPUnit\Framework\Attributes\DataProvider;

use Tests\TestCase;

class ConsentEligibilityTest extends TestCase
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
        Storage::fake('consent_documents');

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
    | Test Staff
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

            'full_name' => 'Synthetic Consent Patient',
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
    | Consent Version
    |--------------------------------------------------------------------------
    */

    private function createVersion(
        array $attributes = []
    ): ConsentVersion {
        return ConsentVersion::create(
            array_merge([
                'version_code' =>
                    'TEST-V' . (ConsentVersion::count() + 1),

                'title' => 'Synthetic Research Consent',

                'effective_date' =>
                    now()->subDays(30)->toDateString(),

                'is_active' => true,

                'notes' => 'Automated test version',
            ], $attributes)
        );
    }

    private function consentData(
        ConsentVersion $version
    ): array {
        return [
            'consent_version_id' => $version->id,

            'signed_at' =>
                now()->subDays(2)->format('Y-m-d\TH:i'),

            'consent_confirmed' => '1',

            'notes' => 'Synthetic consent record',
        ];
    }

    private function withdrawalData(): array
    {
        return [
            'withdrawn_at' =>
                now()->subDay()->format('Y-m-d\TH:i'),

            'withdrawal_reason' =>
                'Synthetic withdrawal reason',
        ];
    }

    private function recordConsent(
        Patient $patient,
        ConsentVersion $version
    ): Consent {
        $this->post(
            route('patients.consents.store', $patient),
            $this->consentData($version)
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.consents.index', $patient)
            );

        return $patient->latestConsent()
            ->firstOrFail();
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

    public static function consentAuthorizedRoles(): array
    {
        return [
            'Admin' => ['Admin'],
            'Doctor' => ['Doctor'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 1: Page Access
    |--------------------------------------------------------------------------
    */

    #[DataProvider('clinicalStaffRoles')]
    public function test_staff_can_view_eligibility_and_consent(
        string $role
    ): void {
        $this->signInAs($role);

        $patient = $this->createPatient();

        $this->createVersion();

        $this->get(
            route('patients.eligibility.edit', $patient)
        )->assertOk()
            ->assertViewIs('patients.eligibility');

        $this->get(
            route('patients.consents.index', $patient)
        )->assertOk()
            ->assertViewIs('patients.consents');
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 2: Eligibility Review History
    |--------------------------------------------------------------------------
    */

    #[DataProvider('consentAuthorizedRoles')]
    public function test_authorized_staff_can_record_eligibility_history(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();

        $url = route(
            'patients.eligibility.store',
            $patient
        );

        foreach ([
            'pending',
            'eligible',
            'not_eligible',
        ] as $status) {
            $this->post($url, [
                'status' => $status,
                'notes' => 'Synthetic review: ' . $status,
            ])->assertSessionHasNoErrors()
                ->assertRedirect(
                    route(
                        'patients.eligibility.edit',
                        $patient
                    )
                );
        }

        $this->assertSame(
            3,
            $patient->eligibilityReviews()->count()
        );

        $latest = $patient->latestEligibilityReview()
            ->firstOrFail();

        $this->assertSame(
            'not_eligible',
            $latest->status
        );

        $this->assertEquals(
            $user->id,
            $latest->reviewed_by
        );

        $this->assertNotNull($latest->reviewed_at);

        $this->assertSame(
            1,
            $patient->eligibilityReviews()
                ->where('status', 'eligible')
                ->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 3: Assistant Restrictions
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_modify_eligibility_or_consent(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $originalConsent =
            $consent->fresh()->getAttributes();

        $this->signInAs('Assistant');

        $this->postJson(
            route('patients.eligibility.store', $patient),
            [
                'status' => 'eligible',
            ]
        )->assertForbidden();

        $secondVersion = $this->createVersion();

        $this->postJson(
            route('patients.consents.store', $patient),
            $this->consentData($secondVersion)
        )->assertForbidden();

        $this->patchJson(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertForbidden();

        $this->assertSame(
            0,
            $patient->eligibilityReviews()->count()
        );

        $this->assertSame(
            1,
            $patient->consents()->count()
        );

        $this->assertSame(
            $originalConsent,
            $consent->fresh()->getAttributes()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 4: Eligibility Validation
    |--------------------------------------------------------------------------
    */

    public static function invalidEligibilityData(): array
    {
        return [
            'Invalid status' => [
                ['status' => 'unknown'],
                'status',
            ],

            'Missing ineligibility reason' => [
                ['status' => 'not_eligible'],
                'notes',
            ],
        ];
    }

    #[DataProvider('invalidEligibilityData')]
    public function test_invalid_eligibility_is_rejected(
        array $data,
        string $field
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $this->postJson(
            route('patients.eligibility.store', $patient),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertSame(
            0,
            $patient->eligibilityReviews()->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 5: Consent Lifecycle
    |--------------------------------------------------------------------------
    */

    #[DataProvider('consentAuthorizedRoles')]
    public function test_authorized_staff_can_record_withdraw_and_renew_consent(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $version = $this->createVersion();

        // Record initial consent.

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $this->assertEquals(
            $version->id,
            $consent->consent_version_id
        );

        $this->assertEquals(
            $user->id,
            $consent->recorded_by
        );

        $this->assertNotNull($consent->signed_at);
        $this->assertNull($consent->withdrawn_at);

        $originalSigningDate =
            $consent->signed_at->toDateTimeString();

        // Withdraw consent.

        $this->patch(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.consents.index', $patient)
            );

        $consent->refresh();

        $this->assertNotNull(
            $consent->withdrawn_at
        );

        $this->assertEquals(
            $user->id,
            $consent->withdrawn_by
        );

        $this->assertSame(
            'Synthetic withdrawal reason',
            $consent->withdrawal_reason
        );

        $this->assertSame(
            $originalSigningDate,
            $consent->signed_at->toDateTimeString()
        );

        // Record renewed consent after withdrawal.

        $data = $this->consentData($version);

        $data['signed_at'] =
            now()->subHour()->format('Y-m-d\TH:i');

        $this->post(
            route('patients.consents.store', $patient),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.consents.index', $patient)
            );

        $latest = $patient->latestConsent()
            ->firstOrFail();

        $this->assertNotEquals(
            $consent->id,
            $latest->id
        );

        $this->assertNull(
            $latest->withdrawn_at
        );

        $this->assertSame(
            2,
            $patient->consents()->count()
        );

        $this->assertNotNull(
            $consent->fresh()->withdrawn_at
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 6: Duplicate Consent
    |--------------------------------------------------------------------------
    */

    public function test_duplicate_active_consent_is_rejected(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $original =
            $consent->fresh()->getAttributes();

        $this->postJson(
            route('patients.consents.store', $patient),
            $this->consentData($version)
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'consent_version_id'
            );

        $this->assertSame(
            1,
            $patient->consents()->count()
        );

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 7: Invalid Consent Versions
    |--------------------------------------------------------------------------
    */

    public static function invalidConsentVersions(): array
    {
        return [
            'Inactive version' => ['inactive'],

            'Version not yet effective' => ['future'],
        ];
    }

    #[DataProvider('invalidConsentVersions')]
    public function test_invalid_consent_version_is_rejected(
        string $condition
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $attributes = match ($condition) {
            'inactive' => [
                'is_active' => false,
            ],

            'future' => [
                'effective_date' =>
                    now()->addDay()->toDateString(),
            ],
        };

        $version = $this->createVersion($attributes);

        $this->postJson(
            route('patients.consents.store', $patient),
            $this->consentData($version)
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'consent_version_id'
            );

        $this->assertSame(
            0,
            $patient->consents()->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 8: Mandatory Consent Confirmation
    |--------------------------------------------------------------------------
    */

    public function test_unconfirmed_consent_is_rejected(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $data = $this->consentData($version);

        $data['consent_confirmed'] = '0';

        $this->postJson(
            route('patients.consents.store', $patient),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'consent_confirmed'
            );

        $this->assertSame(
            0,
            $patient->consents()->count()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 9: Cross-Patient Consent Protection
    |--------------------------------------------------------------------------
    */

    public function test_consent_cannot_be_withdrawn_through_another_patient(): void
    {
        $this->signInAs('Doctor');

        $firstPatient = $this->createPatient();
        $secondPatient = $this->createPatient();

        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $firstPatient,
            $version
        );

        $original =
            $consent->fresh()->getAttributes();

        $this->patchJson(
            route('patients.consents.withdraw', [
                $secondPatient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertNotFound();

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 10: Only Latest Consent Can Be Withdrawn
    |--------------------------------------------------------------------------
    */

    public function test_older_consent_cannot_be_withdrawn(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $firstVersion = $this->createVersion();
        $secondVersion = $this->createVersion();

        $firstConsent = $this->recordConsent(
            $patient,
            $firstVersion
        );

        $latestConsent = $this->recordConsent(
            $patient,
            $secondVersion
        );

        $this->assertNotEquals(
            $firstConsent->id,
            $latestConsent->id
        );

        $this->patchJson(
            route('patients.consents.withdraw', [
                $patient,
                $firstConsent,
            ]),
            $this->withdrawalData()
        )->assertUnprocessable()
            ->assertJsonValidationErrors('consent');

        $this->assertNull(
            $firstConsent->fresh()->withdrawn_at
        );

        $this->assertNull(
            $latestConsent->fresh()->withdrawn_at
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test Group 11: Withdrawal Chronology
    |--------------------------------------------------------------------------
    */

    public function test_withdrawal_before_signing_is_rejected(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $data = $this->withdrawalData();

        $data['withdrawn_at'] =
            now()->subDays(3)->format('Y-m-d\TH:i');

        $this->patchJson(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'withdrawn_at'
            );

        $this->assertNull(
            $consent->fresh()->withdrawn_at
        );
    }
    private function uploadConsentDocument(
        Patient $patient,
        Consent $consent
    ): \App\Models\ConsentDocument {

        $file = UploadedFile::fake()
            ->image('signed-consent.png', 400, 300);

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' => $file,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('patients.consents.index', $patient)
            );

        return $consent->documents()
            ->latest('id')
            ->firstOrFail();
    }
    #[DataProvider('consentAuthorizedRoles')]
    public function test_authorized_staff_can_upload_and_download_consent_document(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

        $disk = Storage::disk('consent_documents');

        $disk->assertExists(
            $document->storage_path
        );

        $this->assertSame(
            'signed-consent.png',
            $document->original_name
        );

        $this->assertSame(
            'image/png',
            $document->mime_type
        );

        $this->assertEquals(
            $user->id,
            $document->uploaded_by
        );

        $this->assertGreaterThan(
            0,
            $document->file_size
        );

        // Verify storage path.

        $this->assertStringStartsWith(
            'consents/' . $consent->id . '/',
            $document->storage_path
        );

        // Verify the stored file checksum.

        $contents = $disk->get(
            $document->storage_path
        );

        $this->assertSame(
            hash('sha256', $contents),
            $document->sha256
        );

        // Verify sensitive metadata is hidden.

        $serialized = $document->toArray();

        $this->assertArrayNotHasKey(
            'storage_path',
            $serialized
        );

        $this->assertArrayNotHasKey(
            'sha256',
            $serialized
        );

        // Download the document.

        $response = $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        );

        $response->assertOk()
            ->assertDownload(
                'signed-consent-' .
                $document->id .
                '.png'
            )
            ->assertHeader(
                'Content-Type',
                'image/png'
            )
            ->assertHeader(
                'X-Content-Type-Options',
                'nosniff'
            );

        $this->assertStringContainsString(
            'no-store',
            $response->headers->get('Cache-Control')
        );

        $this->assertSame(
            $contents,
            $response->streamedContent()
        );
    }
    public function test_assistant_cannot_upload_or_download_consent_documents(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

        $this->signInAs('Assistant');

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' =>
                    UploadedFile::fake()->image('blocked.png'),
            ]
        )->assertForbidden();

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        )->assertForbidden();

        $this->assertSame(
            1,
            $consent->documents()->count()
        );

        $this->assertCount(
            1,
            Storage::disk('consent_documents')
                ->allFiles()
        );
    }
    public static function invalidConsentDocuments(): array
    {
        return [
            'Invalid file type' => ['invalid_type'],
            'Oversized file' => ['oversized'],
            'Invalid extension' => ['invalid_extension'],
        ];
    }

    #[DataProvider('invalidConsentDocuments')]
    public function test_invalid_consent_document_is_rejected(
        string $condition
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $file = match ($condition) {
            'invalid_type' =>
                UploadedFile::fake()->create(
                    'invalid.txt',
                    10,
                    'text/plain'
                ),

            'oversized' =>
                UploadedFile::fake()
                    ->image('large.png')
                    ->size(10241),

            'invalid_extension' =>
                UploadedFile::fake()
                    ->image('invalid.png.txt'),
        };

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' => $file,
            ]
        )->assertSessionHasErrors(
                'signed_document'
            );

        $this->assertSame(
            0,
            $consent->documents()->count()
        );

        $this->assertSame(
            [],
            Storage::disk('consent_documents')
                ->allFiles()
        );
    }
    public function test_consent_documents_cannot_be_accessed_through_another_patient(): void
    {
        $this->signInAs('Doctor');

        $firstPatient = $this->createPatient();
        $secondPatient = $this->createPatient();

        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $firstPatient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $firstPatient,
            $consent
        );

        $this->get(
            route('patients.consents.documents.download', [
                $secondPatient,
                $consent,
                $document,
            ])
        )->assertNotFound();

        $this->post(
            route('patients.consents.documents.store', [
                $secondPatient,
                $consent,
            ]),
            [
                'signed_document' =>
                    UploadedFile::fake()->image('blocked.png'),
            ]
        )->assertNotFound();

        $this->assertSame(
            1,
            $consent->documents()->count()
        );

        $this->assertSame(
            0,
            $secondPatient->consents()->count()
        );
    }
    public function test_document_cannot_be_downloaded_using_another_consent(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $firstVersion = $this->createVersion();
        $secondVersion = $this->createVersion();

        $firstConsent = $this->recordConsent(
            $patient,
            $firstVersion
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $firstConsent
        );

        $secondConsent = $this->recordConsent(
            $patient,
            $secondVersion
        );

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $secondConsent,
                $document,
            ])
        )->assertNotFound();

        $this->assertSame(
            1,
            $firstConsent->documents()->count()
        );

        $this->assertSame(
            0,
            $secondConsent->documents()->count()
        );
    }
    public function test_missing_consent_document_returns_not_found(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

        Storage::disk('consent_documents')
            ->delete($document->storage_path);

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        )->assertNotFound();

        $this->assertDatabaseHas(
            'consent_documents',
            [
                'id' => $document->id,
            ]
        );
    }
    public function test_admin_can_create_and_manage_consent_version(): void
    {
        $this->signInAs('Admin');

        $this->get(
            route('admin.consent-versions.index')
        )->assertOk();

        $data = [
            'version_code' => 'ADMIN-TEST-V1',
            'title' => 'Synthetic Consent Version',
            'effective_date' => now()->toDateString(),
            'is_active' => true,
            'notes' => 'Automated version test',
        ];

        $this->post(
            route('admin.consent-versions.store'),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect(
                route('admin.consent-versions.index')
            );

        $version = ConsentVersion::where(
            'version_code',
            'ADMIN-TEST-V1'
        )->firstOrFail();

        $this->assertTrue($version->is_active);

        $url = url(
            'admin/consent-versions/' .
            $version->id .
            '/availability'
        );

        // Deactivate version.

        $this->patch($url, [
            'is_active' => false,
        ])->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertFalse(
            $version->fresh()->is_active
        );

        // Reactivate version.

        $this->patch($url, [
            'is_active' => true,
        ])->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertTrue(
            $version->fresh()->is_active
        );
    }
    public static function restrictedVersionRoles(): array
    {
        return [
            'Doctor' => ['Doctor'],
            'Assistant' => ['Assistant'],
        ];
    }

    #[DataProvider('restrictedVersionRoles')]
    public function test_non_admin_cannot_manage_consent_versions(
        string $role
    ): void {
        $this->signInAs($role);

        $version = $this->createVersion();

        $original =
            $version->fresh()->getAttributes();

        $originalCount =
            ConsentVersion::count();

        $this->get(
            route('admin.consent-versions.index')
        )->assertForbidden();

        $this->postJson(
            route('admin.consent-versions.store'),
            [
                'version_code' => 'BLOCKED-V1',
                'title' => 'Unauthorized version',
                'effective_date' => now()->toDateString(),
                'is_active' => true,
            ]
        )->assertForbidden();

        $this->patchJson(
            url(
                'admin/consent-versions/' .
                $version->id .
                '/availability'
            ),
            [
                'is_active' => false,
            ]
        )->assertForbidden();

        $this->assertSame(
            $originalCount,
            ConsentVersion::count()
        );

        $this->assertSame(
            $original,
            $version->fresh()->getAttributes()
        );
    }
    public function test_future_consent_version_cannot_be_activated(): void
    {
        $this->signInAs('Admin');

        $data = [
            'version_code' => 'FUTURE-TEST-V1',
            'title' => 'Future Consent Version',
            'effective_date' =>
                now()->addDays(30)->toDateString(),
            'is_active' => true,
        ];

        // Reject active future version creation.

        $this->postJson(
            route('admin.consent-versions.store'),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'effective_date'
            );

        $this->assertDatabaseMissing(
            'consent_versions',
            [
                'version_code' => 'FUTURE-TEST-V1',
            ]
        );

        // Allow creation as inactive.

        $data['is_active'] = false;

        $this->post(
            route('admin.consent-versions.store'),
            $data
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $version = ConsentVersion::where(
            'version_code',
            'FUTURE-TEST-V1'
        )->firstOrFail();

        // Reject premature activation.

        $this->patchJson(
            url(
                'admin/consent-versions/' .
                $version->id .
                '/availability'
            ),
            [
                'is_active' => true,
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors('version');

        $this->assertFalse(
            $version->fresh()->is_active
        );
    }
    public function test_duplicate_consent_version_code_is_rejected(): void
    {
        $this->signInAs('Admin');

        $version = $this->createVersion();

        $this->postJson(
            route('admin.consent-versions.store'),
            [
                'version_code' => $version->version_code,
                'title' => 'Duplicate Version',
                'effective_date' => now()->toDateString(),
                'is_active' => true,
            ]
        )->assertUnprocessable()
            ->assertJsonValidationErrors(
                'version_code'
            );

        $this->assertSame(
            1,
            ConsentVersion::where(
                'version_code',
                $version->version_code
            )->count()
        );
    }
    public static function supportedDocumentFormats(): array
    {
        return [
            'PDF' => ['pdf', 'application/pdf'],
            'JPEG' => ['jpg', 'image/jpeg'],
        ];
    }

    #[DataProvider('supportedDocumentFormats')]
    public function test_supported_consent_document_formats(
        string $extension,
        string $mimeType
    ): void {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $file = match ($extension) {
            'pdf' => UploadedFile::fake()->createWithContent(
                'signed-consent.pdf',
                "%PDF-1.4\n% Synthetic test document\n%%EOF\n"
            ),

            'jpg' => UploadedFile::fake()->image(
                'signed-consent.jpg',
                400,
                300
            ),
        };

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' => $file,
            ]
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $document = $consent->documents()
            ->firstOrFail();

        $this->assertSame(
            $mimeType,
            $document->mime_type
        );

        $disk = Storage::disk('consent_documents');

        $disk->assertExists(
            $document->storage_path
        );

        $contents = $disk->get(
            $document->storage_path
        );

        $this->assertSame(
            hash('sha256', $contents),
            $document->sha256
        );

        $response = $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        );

        $response->assertOk()
            ->assertDownload(
                'signed-consent-' .
                $document->id .
                '.' .
                $extension
            )
            ->assertHeader(
                'Content-Type',
                $mimeType
            );

        $this->assertSame(
            $contents,
            $response->streamedContent()
        );
    }
    public function test_consent_cannot_be_withdrawn_twice(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $url = route(
            'patients.consents.withdraw',
            [$patient, $consent]
        );

        $this->patch(
            $url,
            $this->withdrawalData()
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $original =
            $consent->fresh()->getAttributes();

        $data = [
            'withdrawn_at' =>
                now()->format('Y-m-d\TH:i'),

            'withdrawal_reason' =>
                'Attempted second withdrawal',
        ];

        $this->patchJson($url, $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('consent');

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }
    public function test_consent_cannot_be_signed_before_latest_consent(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();

        $firstVersion = $this->createVersion();
        $secondVersion = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $firstVersion
        );

        $original =
            $consent->fresh()->getAttributes();

        $data = $this->consentData(
            $secondVersion
        );

        $data['signed_at'] =
            now()->subDays(3)->format('Y-m-d\TH:i');

        $this->postJson(
            route('patients.consents.store', $patient),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors('signed_at');

        $this->assertSame(
            1,
            $patient->consents()->count()
        );

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }
    public function test_renewed_consent_must_follow_withdrawal(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $this->patch(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertSessionHasNoErrors()
            ->assertRedirect();

        $consent->refresh();

        $original = $consent->getAttributes();

        $data = $this->consentData($version);

        // Use exactly the withdrawal time.

        $data['signed_at'] =
            $consent->withdrawn_at
                ->format('Y-m-d\TH:i');

        $this->postJson(
            route('patients.consents.store', $patient),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors('signed_at');

        $this->assertSame(
            1,
            $patient->consents()->count()
        );

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }
    public function test_future_consent_signing_date_is_rejected(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $data = $this->consentData($version);

        $data['signed_at'] =
            now()->addDay()->format('Y-m-d\TH:i');

        $this->postJson(
            route('patients.consents.store', $patient),
            $data
        )->assertUnprocessable()
            ->assertJsonValidationErrors('signed_at');

        $this->assertSame(
            0,
            $patient->consents()->count()
        );
    }
    public function test_patient_access_denial_blocks_consent_modules(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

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

        $original =
            $consent->fresh()->getAttributes();

        $this->get(
            route('patients.eligibility.edit', $patient)
        )->assertForbidden();

        $this->get(
            route('patients.consents.index', $patient)
        )->assertForbidden();

        $this->postJson(
            route('patients.eligibility.store', $patient),
            ['status' => 'eligible']
        )->assertForbidden();

        $secondVersion = $this->createVersion();

        $this->postJson(
            route('patients.consents.store', $patient),
            $this->consentData($secondVersion)
        )->assertForbidden();

        $this->patchJson(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertForbidden();

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        )->assertForbidden();

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' =>
                    UploadedFile::fake()->image('blocked.png'),
            ]
        )->assertForbidden();

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );

        $this->assertSame(
            0,
            $patient->eligibilityReviews()->count()
        );

        $this->assertSame(
            1,
            $patient->consents()->count()
        );

        $this->assertSame(
            1,
            $consent->documents()->count()
        );
    }
    #[DataProvider('consentAuthorizedRoles')]
    public function test_consent_document_download_is_audited(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

        $query = StudyAuditLog::query()
            ->where(
                'action',
                'download_consent_document'
            )
            ->where(
                'subject_type',
                'ConsentDocument'
            )
            ->where(
                'subject_id',
                (string) $document->id
            );

        $originalCount = $query->count();

        // Download the signed consent document.

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        )->assertOk()
            ->assertDownload();

        // Exactly one new download audit must exist.

        $this->assertSame(
            $originalCount + 1,
            $query->count()
        );

        $log = $query->latest('id')
            ->firstOrFail();

        $this->assertEquals(
            $user->id,
            $log->user_id
        );

        $this->assertSame(
            'download_consent_document',
            $log->action
        );

        $this->assertSame(
            'ConsentDocument',
            $log->subject_type
        );

        $this->assertSame(
            (string) $document->id,
            (string) $log->subject_id
        );

        $this->assertNotNull(
            $log->created_at
        );
    }
    public function test_denied_document_download_is_not_logged_as_successful(): void
    {
        $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $this->recordConsent(
            $patient,
            $version
        );

        $document = $this->uploadConsentDocument(
            $patient,
            $consent
        );

        $originalCount = StudyAuditLog::where(
            'action',
            'download_consent_document'
        )->count();

        $this->signInAs('Assistant');

        $this->get(
            route('patients.consents.documents.download', [
                $patient,
                $consent,
                $document,
            ])
        )->assertForbidden();

        $this->assertSame(
            $originalCount,
            StudyAuditLog::where(
                'action',
                'download_consent_document'
            )->count()
        );
    }
    public function test_audit_excludes_sensitive_field_names(): void
    {
        $doctor = $this->signInAs('Doctor');

        \App\Support\StudyAudit::activity(
            'synthetic_security_test',
            'ConsentDocument',
            '123',
            [
                'original_name',
                'mime_type',
                'file_size',
                'storage_path',
                'sha256',
                'password',
                'temporary_password',
                'remember_token',
                'two_factor_secret',
                'access_token',
                'created_at',
                'updated_at',
                'PASSWORD',
                'original_name',
            ],
            $doctor->id
        );

        $log = StudyAuditLog::where(
            'action',
            'synthetic_security_test'
        )->firstOrFail();

        $fields = $log->field_names;

        if (is_string($fields)) {
            $fields = json_decode(
                $fields,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        }

        $this->assertSame(
            [
                'original_name',
                'mime_type',
                'file_size',
            ],
            $fields
        );

        $this->assertEquals(
            $doctor->id,
            $log->user_id
        );
    }
    #[DataProvider('consentAuthorizedRoles')]
    public function test_unsigned_consent_cannot_receive_document(
        string $role
    ): void {
        $user = $this->signInAs($role);

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $patient->consents()->make([
            'consent_version_id' => $version->id,
            'signed_at' => null,
            'notes' => 'Synthetic unsigned consent',
        ]);

        $consent->recorded_by = $user->id;

        $consent->save();

        $this->assertNull(
            $consent->signed_at
        );

        $original =
            $consent->fresh()->getAttributes();

        $this->post(
            route('patients.consents.documents.store', [
                $patient,
                $consent,
            ]),
            [
                'signed_document' =>
                    UploadedFile::fake()
                        ->image('unsigned.png'),
            ]
        )->assertUnprocessable();

        $this->assertSame(
            0,
            $consent->documents()->count()
        );

        $this->assertSame(
            [],
            Storage::disk('consent_documents')
                ->allFiles()
        );

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }
    public function test_unsigned_consent_cannot_be_withdrawn(): void
    {
        $doctor = $this->signInAs('Doctor');

        $patient = $this->createPatient();
        $version = $this->createVersion();

        $consent = $patient->consents()->make([
            'consent_version_id' => $version->id,
            'signed_at' => null,
            'notes' => 'Synthetic unsigned consent',
        ]);

        $consent->recorded_by = $doctor->id;

        $consent->save();

        $original =
            $consent->fresh()->getAttributes();

        $this->patchJson(
            route('patients.consents.withdraw', [
                $patient,
                $consent,
            ]),
            $this->withdrawalData()
        )->assertUnprocessable()
            ->assertJsonValidationErrors('consent');

        $this->assertNull(
            $consent->fresh()->withdrawn_at
        );

        $this->assertSame(
            $original,
            $consent->fresh()->getAttributes()
        );
    }
}