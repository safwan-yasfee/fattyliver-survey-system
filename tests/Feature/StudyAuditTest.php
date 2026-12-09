<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Support\StudyAudit;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudyAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (
            !app()->environment('testing') ||
            config('database.default') !== 'sqlite' ||
            config('database.connections.sqlite.database') !== ':memory:' ||
            !empty(config('database.connections.sqlite.url'))
        ) {
            throw new \RuntimeException(
                'Tests must use the isolated SQLite memory database.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->seed(PermissionSeeder::class);

        $this->seed(StudyUiPermissionSeeder::class);

        $this->seed(ClinicalPermissionSeeder::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Create Test User
    |--------------------------------------------------------------------------
    */

    private function makeUser(
        string $roleName,
        bool $active = true
    ): User {

        $role = Role::where(
            'name',
            $roleName
        )->first();

        // Unknown role is used only for denial testing.

        if (!$role) {

            $role = new Role();

            $role->forceFill([
                'name' => $roleName,
            ]);

            $user = new User();

            $user->forceFill([
                'id' => 999,
                'name' => 'Unknown Test User',
                'is_active' => $active,
                'status' => $active
                    ? 'active'
                    : 'inactive',
                'password_set_at' => now(),
            ]);

            $user->setRelation('role', $role);

            return $user;
        }

        $user = new User();

        $user->forceFill([
            'name' => $roleName . ' Audit Test User',

            'email' => strtolower($roleName)
                . '.audit@example.test',

            'password' => Hash::make(
                'SyntheticTestPassword123!'
            ),

            'role_id' => $role->id,

            'is_active' => $active,

            'status' => $active
                ? 'active'
                : 'inactive',

            'password_set_at' => now(),

            'approved_at' => now(),

            'email_verified_at' => now(),
        ]);

        $user->save();

        return $user->load('role');
    }

    /*
    |--------------------------------------------------------------------------
    | Test 1 — Admin Audit Access
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_view_audit_logs(): void
    {
        $user = $this->makeUser('Admin');

        $this->assertTrue(
            Gate::forUser($user)
                ->allows('view-audit-logs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 2 — Doctor Audit Restriction
    |--------------------------------------------------------------------------
    */

    public function test_doctor_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Doctor');

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-audit-logs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 3 — Assistant Audit Restriction
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Assistant');

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-audit-logs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 4 — Inactive Admin Restriction
    |--------------------------------------------------------------------------
    */

    public function test_inactive_admin_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser(
            'Admin',
            false
        );

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-audit-logs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 5 — Unknown Role Restriction
    |--------------------------------------------------------------------------
    */

    public function test_unknown_role_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Unknown');

        $this->assertFalse(
            Gate::forUser($user)
                ->allows('view-audit-logs')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Test 6 — Guest Access Restriction
    |--------------------------------------------------------------------------
    */

    public function test_guest_cannot_access_audit_page(): void
    {
        $this->get('/admin/audit')
            ->assertRedirect(route('login'));
    }

    /*
    |--------------------------------------------------------------------------
    | Test 7 — Audit Helper Methods
    |--------------------------------------------------------------------------
    */

    public function test_audit_helper_methods_exist(): void
    {
        $methods = [
            'record',
            'activity',
            'login',
            'logout',
            'exportPdf',
            'exportExcel',
        ];

        foreach ($methods as $method) {

            $this->assertTrue(
                method_exists(
                    StudyAudit::class,
                    $method
                )
            );
        }
    }
}