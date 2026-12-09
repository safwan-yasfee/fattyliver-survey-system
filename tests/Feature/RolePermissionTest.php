<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Services\PermissionService;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

use Tests\TestCase;

class RolePermissionTest extends TestCase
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

        foreach ([
            'Admin',
            'Doctor',
            'Assistant',
            'Surveyor',
        ] as $role) {
            $this->users[$role] = $this->makeUser($role);
        }
    }

    private function makeUser(string $roleName): User
    {
        $role = Role::where('name', $roleName)
            ->firstOrFail();

        $user = new User();

        $user->forceFill([
            'name' => 'Test ' . $roleName,
            'email' => strtolower($roleName) . '@example.test',
            'password' => Hash::make('Test@123456'),
            'role_id' => $role->id,
            'is_active' => true,
            'status' => 'active',
            'approved_at' => now(),
            'password_set_at' => now(),
            'email_verified_at' => now(),
        ])->save();

        return $user->load('role');
    }

    public function test_all_permissions_exist(): void
    {
        $this->assertDatabaseCount('permissions', 38);
    }

    public function test_admin_permissions(): void
    {
        $gate = Gate::forUser($this->users['Admin']);

        foreach ([
            'view-patient-records',
            'manage-patient-records',
            'archive-patients',
            'manage-users',
            'review-patient-eligibility',
            'record-patient-consent',
        ] as $permission) {
            $this->assertTrue(
                $gate->allows($permission),
                $permission
            );
        }
    }

    public function test_doctor_permissions(): void
    {
        $gate = Gate::forUser($this->users['Doctor']);

        foreach ([
            'view-patient-records',
            'review-patient-eligibility',
            'record-patient-consent',
        ] as $permission) {
            $this->assertTrue(
                $gate->allows($permission),
                $permission
            );
        }

        foreach ([
            'manage-patient-records',
            'archive-patients',
            'manage-users',
        ] as $permission) {
            $this->assertFalse(
                $gate->allows($permission),
                $permission
            );
        }
    }

    public function test_assistant_permissions(): void
    {
        $gate = Gate::forUser($this->users['Assistant']);

        $this->assertTrue(
            $gate->allows('view-patient-records')
        );

        $this->assertTrue(
            $gate->allows('archive-patients')
        );

        foreach ([
            'manage-patient-records',
            'manage-users',
            'review-patient-eligibility',
            'record-patient-consent',
        ] as $permission) {
            $this->assertFalse(
                $gate->allows($permission),
                $permission
            );
        }
    }

    public function test_clinical_permission_matrix(): void
    {
        $matrix = [
            'edit-medical-history' =>
                ['Admin', 'Doctor', 'Assistant'],

            'edit-lifestyle-profile' =>
                ['Admin', 'Doctor', 'Assistant'],

            'schedule-visits' =>
                ['Admin', 'Doctor', 'Assistant'],

            'record-visit-data' =>
                ['Admin', 'Doctor', 'Assistant'],

            'complete-visits' =>
                ['Doctor'],

            'reschedule-visits' =>
                ['Admin', 'Doctor', 'Assistant'],

            'manage-lab-results' =>
                ['Admin', 'Doctor'],

            'manage-imaging-results' =>
                ['Admin', 'Doctor'],

            'manage-fibrosis-scores' =>
                ['Doctor'],

            'manage-safety-assessments' =>
                ['Doctor'],

            'manage-treatment' =>
                ['Doctor'],

            'record-adherence' =>
                ['Admin', 'Doctor', 'Assistant'],

            'record-adverse-events' =>
                ['Admin', 'Doctor', 'Assistant'],

            'manage-counselling' =>
                ['Doctor'],

            'manage-follow-ups' =>
                ['Admin', 'Doctor', 'Assistant'],

            'manage-clinical-alerts' =>
                ['Doctor'],

            'approve-visit-revisions' =>
                ['Admin'],

            'import-historical-data' =>
                ['Admin'],
        ];

        $service = app(PermissionService::class);

        foreach ($matrix as $permission => $allowedRoles) {

            $this->assertDatabaseHas('permissions', [
                'name' => $permission,
                'is_protected' => true,
            ]);

            foreach ($this->users as $role => $user) {

                $expected = in_array(
                    $role,
                    $allowedRoles,
                    true
                );

                $this->assertSame(
                    $expected,
                    $service->allows($user, $permission),
                    "Service: {$role} / {$permission}"
                );

                $this->assertSame(
                    $expected,
                    Gate::forUser($user)->allows($permission),
                    "Gate: {$role} / {$permission}"
                );
            }
        }
    }

    public function test_surveyor_cannot_access_clinical_permissions(): void
    {
        $service = app(PermissionService::class);

        $surveyPermissions = [
            'view-survey-dashboard',
            'view-assigned-patients',
            'collect-survey-data',
            'submit-survey-data',
        ];

        $permissions = Permission::query()
            ->whereNotIn('name', $surveyPermissions)
            ->pluck('name');

        foreach ($permissions as $permission) {
            $this->assertFalse(
                $service->allows(
                    $this->users['Surveyor'],
                    $permission
                ),
                $permission
            );
        }
    }

    public function test_survey_permissions_are_reserved(): void
    {
        $service = app(PermissionService::class);

        foreach (['Admin', 'Doctor', 'Assistant'] as $role) {

            foreach ([
                'view-survey-dashboard',
                'view-assigned-patients',
                'collect-survey-data',
                'submit-survey-data',
            ] as $permission) {

                $this->assertFalse(
                    $service->allows(
                        $this->users[$role],
                        $permission
                    ),
                    "{$role} / {$permission}"
                );
            }
        }
    }

    public function test_inactive_users_are_denied(): void
    {
        foreach ($this->users as $user) {

            $user->forceFill([
                'is_active' => false,
            ]);

            $this->assertFalse(
                Gate::forUser($user)
                    ->allows('view-patient-records')
            );
        }
    }

    public function test_suspended_users_are_denied(): void
    {
        foreach ($this->users as $user) {

            $user->forceFill([
                'is_active' => false,
                'status' => 'suspended',
            ]);

            $this->assertFalse(
                Gate::forUser($user)
                    ->allows('view-patient-records')
            );
        }
    }

    public function test_pending_account_is_denied(): void
    {
        $user = $this->users['Doctor'];

        $user->forceFill([
            'status' => 'pending',
        ]);

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-patient-records')
        );
    }

    public function test_unknown_role_is_denied(): void
    {
        $user = $this->users['Doctor'];

        $role = new Role();

        $role->forceFill([
            'name' => 'Unknown',
        ]);

        $user->setRelation('role', $role);

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-patient-records')
        );
    }

    public function test_users_without_password_setup_are_denied(): void
    {
        foreach ($this->users as $user) {

            $user->forceFill([
                'password_set_at' => null,
            ]);

            $this->assertTrue(
                $user->requiresPasswordSetup()
            );

            $this->assertFalse(
                Gate::forUser($user)
                    ->allows('view-patient-records')
            );
        }
    }

    public function test_admin_authority_cannot_be_bypassed_by_override(): void
    {
        $service = app(PermissionService::class);

        foreach (['Doctor', 'Assistant', 'Surveyor'] as $role) {

            foreach ([
                'manage-users',
                'manage-permissions',
                'manage-user-access',
            ] as $name) {

                $permission = Permission::where(
                    'name',
                    $name
                )->firstOrFail();

                UserPermission::create([
                    'user_id' => $this->users[$role]->id,
                    'permission_id' => $permission->id,
                    'allowed' => true,
                    'granted_by' => $this->users['Admin']->id,
                ]);

                $this->assertFalse(
                    $service->allows(
                        $this->users[$role],
                        $name
                    )
                );

                $this->assertFalse(
                    Gate::forUser(
                        $this->users[$role]
                    )->allows($name)
                );
            }
        }
    }

    public function test_unknown_permission_is_denied(): void
    {
        foreach ($this->users as $user) {

            $this->assertFalse(
                app(PermissionService::class)->allows(
                    $user,
                    'nonexistent-permission'
                )
            );
        }
    }
    public function test_all_section_permissions_are_configurable(): void
    {
        $service = app(PermissionService::class);

        $permissions = Permission::all();

        foreach ([
            'Admin',
            'Doctor',
            'Assistant',
            'Surveyor',
        ] as $role) {

            $count = $permissions
                ->filter(
                    fn($permission) =>
                        $service->canConfigure(
                            $role,
                            $permission
                        )
                )
                ->count();

            $this->assertSame(
                35,
                $count,
                "{$role} must have 35 configurable permissions."
            );
        }
    }
}