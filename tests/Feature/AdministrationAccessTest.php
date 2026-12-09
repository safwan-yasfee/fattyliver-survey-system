<?php

namespace Tests\Feature;

use App\Models\SupervisorAssignment;
use App\Models\PermissionAuditLog;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Services\PermissionService;
use App\Http\Middleware\EnsureActiveAccount;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\StudyUiPermissionSeeder;
use Database\Seeders\ClinicalPermissionSeeder;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use Tests\TestCase;

class AdministrationAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $doctor;

    private User $assistant;

    /*
    |--------------------------------------------------------------------------
    | Database Safety Check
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
                'Unsafe test database configuration. Testing stopped.'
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

        // Isolate permission authorization testing.
        // OTP and account middleware require separate tests.

        $this->withoutMiddleware(
            EnsureActiveAccount::class
        );

        $this->admin = $this->createStaff('Admin');

        $this->doctor = $this->createStaff('Doctor');

        $this->assistant = $this->createStaff('Assistant');
    }

    private function createStaff(string $roleName): User
    {
        $role = Role::where('name', $roleName)
            ->firstOrFail();

        $user = new User();

        $user->forceFill([

            'name' => 'Test ' . $roleName,

            'email' => strtolower($roleName)
                . '@example.test',

            'password' => Hash::make('Test@123456'),

            'role_id' => $role->id,

            'is_active' => true,

            'status' => 'active',

            'approved_at' => now(),

            'password_set_at' => now(),

            'email_verified_at' => now(),

        ])->save();

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | AT-01: Verify Permission Definitions
    |--------------------------------------------------------------------------
    */

   public function test_thirty_eight_permissions_exist(): void
{
    $this->assertDatabaseCount('permissions', 38);
}

    /*
    |--------------------------------------------------------------------------
    | AT-02: Admin Page Access
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_open_administration_pages(): void
    {
        $this->actingAs($this->admin, 'web');

        $this->get(route('admin.roles-permissions.index'))
            ->assertOk();

        $this->get(route('admin.user-access.index'))
            ->assertOk();

        $this->get(route(
            'admin.user-access.edit',
            $this->doctor
        ))->assertOk();

        $this->get(route('admin.supervisor-assignments.index'))
            ->assertOk();

        $this->get(route('admin.permission-audit-logs.index'))
            ->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | AT-03: Doctor Access Restriction
    |--------------------------------------------------------------------------
    */

    public function test_doctor_cannot_open_administration_pages(): void
    {
        $this->actingAs($this->doctor, 'web');

        $this->get(route('admin.roles-permissions.index'))
            ->assertForbidden();

        $this->get(route('admin.user-access.index'))
            ->assertForbidden();

        $this->get(route(
            'admin.user-access.edit',
            $this->doctor
        ))->assertForbidden();

        $this->get(route('admin.supervisor-assignments.index'))
            ->assertForbidden();

        $this->get(route('admin.permission-audit-logs.index'))
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | AT-04: Assistant Access Restriction
    |--------------------------------------------------------------------------
    */

    public function test_assistant_cannot_manage_permissions(): void
    {
        $this->actingAs($this->assistant, 'web');

        $this->get(route('admin.roles-permissions.index'))
            ->assertForbidden();

        $this->get(route('admin.user-access.index'))
            ->assertForbidden();

        $this->get(route('admin.supervisor-assignments.index'))
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | AT-05: Guest Access Restriction
    |--------------------------------------------------------------------------
    */

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.roles-permissions.index'))
            ->assertRedirect(route('login'));
    }

    /*
    |--------------------------------------------------------------------------
    | AT-06: Grant Individual Permission
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_grant_individual_permission(): void
    {
        $permission = Permission::where(
            'name',
            'create-patients'
        )->firstOrFail();

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'grant',
                ]
            )->assertRedirect()
             ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
            'allowed' => true,
        ]);

        $this->assertTrue(
            app(PermissionService::class)->allows(
                $this->doctor,
                'create-patients'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'performed_by' => $this->admin->id,
            'target_user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
            'action' => 'user_permission_granted',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AT-07: Deny Individual Permission
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_deny_individual_permission(): void
    {
        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'deny',
                ]
            )->assertRedirect()
             ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
            'allowed' => false,
        ]);

        $this->assertFalse(
            app(PermissionService::class)->allows(
                $this->doctor,
                'view-patient-records'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'target_user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
            'action' => 'user_permission_denied',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AT-08: Restore Role Inheritance
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_restore_role_inheritance(): void
    {
        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        UserPermission::create([
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
            'allowed' => false,
            'granted_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'inherit',
                ]
            )->assertRedirect()
             ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('user_permissions', [
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
        ]);

        $this->assertTrue(
            app(PermissionService::class)->allows(
                $this->doctor,
                'view-patient-records'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'target_user_id' => $this->doctor->id,
            'action' => 'user_permission_inherited',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AT-09: Protected Permission Restriction
    |--------------------------------------------------------------------------
    */

    public function test_admin_cannot_grant_protected_permission(): void
    {
        $permission = Permission::where(
            'name',
            'manage-users'
        )->firstOrFail();

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'grant',
                ]
            )->assertForbidden();

        $this->assertDatabaseMissing('user_permissions', [
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | AT-10: Protect Admin Role
    |--------------------------------------------------------------------------
    */

    public function test_admin_role_cannot_be_modified(): void
    {
        $this->actingAs($this->admin, 'web')
            ->patch(
                route(
                    'admin.roles-permissions.update',
                    $this->admin->role_id
                ),
                [
                    'permissions' => [],
                ]
            )->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | AT-11: Prevent Unauthorized Permission Changes
    |--------------------------------------------------------------------------
    */

    public function test_doctor_cannot_grant_own_permissions(): void
    {
        $permission = Permission::where(
            'name',
            'create-patients'
        )->firstOrFail();

        $this->actingAs($this->doctor, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'grant',
                ]
            )->assertForbidden();

        $this->assertDatabaseCount('user_permissions', 0);
    }



    public function test_admin_can_grant_role_permission(): void
{
    $role = $this->doctor->role;

    $permission = Permission::where(
        'name',
        'create-patients'
    )->firstOrFail();

    $ids = $role->permissions()
        ->pluck('permissions.id')
        ->push($permission->id)
        ->unique()
        ->values()
        ->all();

    $this->actingAs($this->admin, 'web')
        ->patch(
            route('admin.roles-permissions.update', $role),
            ['permissions' => $ids]
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('role_permissions', [
        'role_id' => $role->id,
        'permission_id' => $permission->id,
    ]);

    $this->assertTrue(
        app(PermissionService::class)->allows(
            $this->doctor,
            'create-patients'
        )
    );

    $this->assertDatabaseHas('permission_audit_logs', [
        'target_role_id' => $role->id,
        'permission_id' => $permission->id,
        'action' => 'role_permission_granted',
    ]);
}
public function test_admin_can_revoke_role_permission(): void
{
    $role = $this->doctor->role;

    $permission = Permission::where(
        'name',
        'view-patient-records'
    )->firstOrFail();

    $ids = $role->permissions()
        ->pluck('permissions.id')
        ->reject(fn ($id) => $id == $permission->id)
        ->values()
        ->all();

    $this->actingAs($this->admin, 'web')
        ->patch(
            route('admin.roles-permissions.update', $role),
            ['permissions' => $ids]
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseMissing('role_permissions', [
        'role_id' => $role->id,
        'permission_id' => $permission->id,
    ]);

    $this->assertFalse(
        app(PermissionService::class)->allows(
            $this->doctor,
            'view-patient-records'
        )
    );

    $this->assertDatabaseHas('permission_audit_logs', [
        'target_role_id' => $role->id,
        'permission_id' => $permission->id,
        'action' => 'role_permission_revoked',
    ]);
}
public function test_protected_role_permissions_are_preserved(): void
{
    $role = $this->doctor->role;

    $protected = Permission::where(
        'name',
        'write-doctor-suggestion'
    )->firstOrFail();

    $this->actingAs($this->admin, 'web')
        ->patch(
            route('admin.roles-permissions.update', $role),
            ['permissions' => []]
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('role_permissions', [
        'role_id' => $role->id,
        'permission_id' => $protected->id,
    ]);

    $this->assertTrue(
        app(PermissionService::class)->allows(
            $this->doctor,
            'write-doctor-suggestion'
        )
    );
}

public function test_admin_can_assign_assistant_supervisor(): void
{
    $this->actingAs($this->admin, 'web')
        ->patch(
            route(
                'admin.supervisor-assignments.update',
                $this->assistant
            ),
            [
                'supervisor_id' => $this->doctor->id,
                'remarks' => 'Clinical support',
            ]
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('supervisor_assignments', [
        'assistant_id' => $this->assistant->id,
        'supervisor_id' => $this->doctor->id,
        'assigned_by' => $this->admin->id,
    ]);

    $this->assertDatabaseHas('permission_audit_logs', [
        'target_user_id' => $this->assistant->id,
        'action' => 'supervisor_assigned',
    ]);

    // Assignment must not transfer Doctor privileges.

    $this->assertFalse(
        app(PermissionService::class)->allows(
            $this->assistant,
            'write-doctor-suggestion'
        )
    );
}
public function test_assistant_cannot_supervise_themselves(): void
{
    $this->actingAs($this->admin, 'web')
        ->patch(
            route(
                'admin.supervisor-assignments.update',
                $this->assistant
            ),
            [
                'supervisor_id' => $this->assistant->id,
            ]
        )
        ->assertSessionHasErrors('supervisor_id');

    $this->assertDatabaseCount(
        'supervisor_assignments',
        0
    );
}

public function test_admin_can_change_assistant_supervisor(): void
{
    SupervisorAssignment::create([
        'assistant_id' => $this->assistant->id,
        'supervisor_id' => $this->doctor->id,
        'assigned_by' => $this->admin->id,
        'assigned_at' => now(),
    ]);

    $this->actingAs($this->admin, 'web')
        ->patch(
            route(
                'admin.supervisor-assignments.update',
                $this->assistant
            ),
            [
                'supervisor_id' => $this->admin->id,
                'remarks' => 'Administrative support',
            ]
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('supervisor_assignments', [
        'assistant_id' => $this->assistant->id,
        'supervisor_id' => $this->admin->id,
    ]);

    $this->assertDatabaseCount(
        'supervisor_assignments',
        1
    );

    $this->assertDatabaseHas('permission_audit_logs', [
        'target_user_id' => $this->assistant->id,
        'action' => 'supervisor_changed',
    ]);
}

public function test_admin_can_remove_supervisor_assignment(): void
{
    SupervisorAssignment::create([
        'assistant_id' => $this->assistant->id,
        'supervisor_id' => $this->doctor->id,
        'assigned_by' => $this->admin->id,
        'assigned_at' => now(),
    ]);

    $this->actingAs($this->admin, 'web')
        ->delete(
            route(
                'admin.supervisor-assignments.destroy',
                $this->assistant
            )
        )
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseMissing('supervisor_assignments', [
        'assistant_id' => $this->assistant->id,
    ]);

    $this->assertDatabaseHas('permission_audit_logs', [
        'target_user_id' => $this->assistant->id,
        'action' => 'supervisor_removed',
    ]);
}
public function test_admin_can_filter_permission_audit_logs(): void
{
    $permission = Permission::where(
        'name',
        'create-patients'
    )->firstOrFail();

    PermissionAuditLog::create([
        'performed_by' => $this->admin->id,
        'target_user_id' => $this->doctor->id,
        'target_role_id' => $this->doctor->role_id,
        'permission_id' => $permission->id,
        'action' => 'user_permission_granted',
        'old_values' => ['access' => 'inherit'],
        'new_values' => ['access' => 'grant'],
    ]);

    PermissionAuditLog::create([
        'performed_by' => $this->admin->id,
        'target_user_id' => $this->assistant->id,
        'target_role_id' => $this->assistant->role_id,
        'permission_id' => $permission->id,
        'action' => 'user_permission_denied',
        'old_values' => ['access' => 'inherit'],
        'new_values' => ['access' => 'deny'],
    ]);

    $response = $this->actingAs($this->admin, 'web')
        ->get(route('admin.permission-audit-logs.index', [
            'action' => 'user_permission_granted',
            'user_id' => $this->doctor->id,
        ]));

    $response->assertOk();

    $response->assertViewHas('logs', function ($logs) {
        return $logs->total() === 1
            && $logs->first()->action
                === 'user_permission_granted'
            && $logs->first()->target_user_id
                == $this->doctor->id;
    });
}

}
