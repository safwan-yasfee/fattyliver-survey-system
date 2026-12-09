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

    public function test_admin_core_permissions_cannot_be_revoked(): void
    {
        $role = $this->admin->role;

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.roles-permissions.update', $role),
                ['permissions' => []]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $service = app(PermissionService::class);

        $protectedPermissions = [
            'manage-users',
            'manage-permissions',
            'manage-user-access',

        ];

        foreach ($protectedPermissions as $name) {

            $this->assertTrue(
                $service->allows($this->admin, $name),
                "Essential Admin permission must remain: {$name}"
            );
        }

        $this->assertFalse(
            $service->allows(
                $this->admin,
                'create-patients'
            )
        );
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
            ->reject(fn($id) => $id == $permission->id)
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
    public function test_eligible_clinical_permission_can_be_revoked_and_restored(): void
    {
        $role = $this->doctor->role;

        $permission = Permission::where(
            'name',
            'write-doctor-suggestion'
        )->firstOrFail();

        $originalIds = $role->permissions()
            ->pluck('permissions.id')
            ->all();

        $updatedIds = array_values(
            array_diff(
                $originalIds,
                [$permission->id]
            )
        );

        $service = app(PermissionService::class);

        $this->assertTrue(
            $service->allows(
                $this->doctor,
                'write-doctor-suggestion'
            )
        );

        // Revoke the clinical permission.

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.roles-permissions.update', $role),
                ['permissions' => $updatedIds]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $role->id,
            'permission_id' => $permission->id,
        ]);

        $this->assertFalse(
            $service->allows(
                $this->doctor,
                'write-doctor-suggestion'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'target_role_id' => $role->id,
            'permission_id' => $permission->id,
            'action' => 'role_permission_revoked',
        ]);

        // Restore the clinical permission.

        $this->patch(
            route('admin.roles-permissions.update', $role),
            ['permissions' => $originalIds]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertTrue(
            $service->allows(
                $this->doctor,
                'write-doctor-suggestion'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'target_role_id' => $role->id,
            'permission_id' => $permission->id,
            'action' => 'role_permission_granted',
        ]);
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
    public function test_master_permission_matrix_displays_four_roles(): void
    {
        $this->actingAs($this->admin, 'web')
            ->get(route('admin.roles-permissions.index'))
            ->assertOk()
            ->assertSee('Master Role Permissions')
            ->assertSee('Save Admin')
            ->assertSee('Save Doctor')
            ->assertSee('Save Assistant')
            ->assertSee('Save Surveyor');
    }

    public function test_individual_override_takes_priority_over_role_default(): void
    {
        $permission = Permission::where(
            'name',
            'schedule-visits'
        )->firstOrFail();

        $service = app(PermissionService::class);

        $this->assertTrue(
            $service->allows(
                $this->doctor,
                'schedule-visits'
            )
        );

        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $this->doctor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'deny',
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertFalse(
            $service->allows(
                $this->doctor,
                'schedule-visits'
            )
        );

        $this->assertTrue(
            $service->allows(
                $this->assistant,
                'schedule-visits'
            )
        );

        $this->patch(
            route('admin.user-access.update', $this->doctor),
            [
                'permission_id' => $permission->id,
                'access' => 'grant',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertTrue(
            $service->allows(
                $this->doctor,
                'schedule-visits'
            )
        );

        $this->patch(
            route('admin.user-access.update', $this->doctor),
            [
                'permission_id' => $permission->id,
                'access' => 'inherit',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('user_permissions', [
            'user_id' => $this->doctor->id,
            'permission_id' => $permission->id,
        ]);

        $this->assertTrue(
            $service->allows(
                $this->doctor,
                'schedule-visits'
            )
        );
    }

    public function test_admin_can_delegate_lab_permission_to_assistant(): void
    {
        $permission = Permission::where(
            'name',
            'manage-lab-results'
        )->firstOrFail();

        $service = app(PermissionService::class);

        // Denied by default.
        $this->assertFalse(
            $service->allows(
                $this->assistant,
                'manage-lab-results'
            )
        );

        // Admin grants individual access.
        $this->actingAs($this->admin, 'web')
            ->patch(
                route(
                    'admin.user-access.update',
                    $this->assistant
                ),
                [
                    'permission_id' => $permission->id,
                    'access' => 'grant',
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $this->assistant->id,
            'permission_id' => $permission->id,
            'allowed' => true,
        ]);

        $this->assertTrue(
            $service->allows(
                $this->assistant,
                'manage-lab-results'
            )
        );

        // Admin revokes individual access.
        $this->patch(
            route(
                'admin.user-access.update',
                $this->assistant
            ),
            [
                'permission_id' => $permission->id,
                'access' => 'inherit',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertFalse(
            $service->allows(
                $this->assistant,
                'manage-lab-results'
            )
        );

        // Admin grants access to the Assistant role.
        $role = $this->assistant->role;

        $ids = $role->permissions()
            ->pluck('permissions.id')
            ->push($permission->id)
            ->unique()
            ->values()
            ->all();

        $this->patch(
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
            $service->allows(
                $this->assistant,
                'manage-lab-results'
            )
        );
    }
    public function test_surveyor_registration_can_be_granted_and_revoked(): void
    {
        $surveyor = $this->createStaff('Surveyor');

        $permission = Permission::where(
            'name',
            'create-patients'
        )->firstOrFail();

        $payload = [
            'full_name' => 'Synthetic Surveyor Patient',
            'sex' => 'Male',
        ];

        // Registration is denied by default.

        $this->actingAs($surveyor, 'web')
            ->get(route('surveyor.register'))
            ->assertForbidden();

        $this->post(
            route('surveyor.register.store'),
            $payload
        )->assertForbidden();

        // Admin grants registration permission.

        $this->actingAs($this->admin, 'web')
            ->get(
                route('admin.user-access.edit', $surveyor)
            )
            ->assertOk();

        $this->patch(
            route('admin.user-access.update', $surveyor),
            [
                'permission_id' => $permission->id,
                'access' => 'grant',
            ]
        )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('user_permissions', [
            'user_id' => $surveyor->id,
            'permission_id' => $permission->id,
            'allowed' => true,
        ]);

        // Surveyor can now register a patient.

        $this->actingAs($surveyor, 'web')
            ->get(route('surveyor.register'))
            ->assertOk();

        $this->get(route('surveyor.dashboard'))
            ->assertOk()
            ->assertSee('Register Patient');

        $this->post(
            route('surveyor.register.store'),
            $payload
        )
            ->assertRedirect(route('surveyor.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('patients', [
            'full_name' => $payload['full_name'],
        ]);

        // Registration must not create a patient assignment.

        $this->assertDatabaseCount(
            'surveyor_patient_assignments',
            0
        );

        // Clinical access remains restricted.

        $this->get('/patients')
            ->assertForbidden();

        $this->get('/patients/create')
            ->assertForbidden();

        $this->post('/patients', $payload)
            ->assertForbidden();

        // Admin removes the additional permission.

        $this->actingAs($this->admin, 'web')
            ->patch(
                route(
                    'admin.user-access.update',
                    $surveyor
                ),
                [
                    'permission_id' => $permission->id,
                    'access' => 'inherit',
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->actingAs($surveyor, 'web')
            ->get(route('surveyor.register'))
            ->assertForbidden();

        $this->post(
            route('surveyor.register.store'),
            $payload
        )->assertForbidden();

        $this->assertDatabaseCount('patients', 1);
    }

    public function test_admin_can_grant_surveyor_role_registration_without_clinical_access(): void
    {
        $surveyor = $this->createStaff('Surveyor');

        $role = $surveyor->role;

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

        $service = app(PermissionService::class);

        $this->assertTrue(
            $service->allows(
                $surveyor,
                'create-patients'
            )
        );

        $this->assertFalse(
            $service->allows(
                $surveyor,
                'view-patient-records'
            )
        );

        $this->assertFalse(
            $service->allows(
                $surveyor,
                'manage-patient-records'
            )
        );

        $this->assertDatabaseHas('permission_audit_logs', [
            'target_role_id' => $role->id,
            'permission_id' => $permission->id,
            'action' => 'role_permission_granted',
        ]);

        $this->actingAs($surveyor, 'web')
            ->get(route('surveyor.register'))
            ->assertOk();

        $this->get('/patients')
            ->assertForbidden();
    }
    public function test_admin_can_grant_and_revoke_surveyor_clinical_access(): void
    {
        $surveyor = $this->createStaff('Surveyor');

        $permission = Permission::where(
            'name',
            'view-patient-records'
        )->firstOrFail();

        // Denied before Admin grants access.
        $this->actingAs($surveyor, 'web')
            ->get('/patients')
            ->assertForbidden();

        // Admin grants permission.
        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $surveyor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'grant',
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        // Verify actual endpoint access.
        $this->actingAs($surveyor, 'web')
            ->get('/patients')
            ->assertOk();

        // Permission administration remains forbidden.
        $this->get(
            route('admin.roles-permissions.index')
        )->assertForbidden();

        $this->get(
            route('admin.user-access.index')
        )->assertForbidden();

        // Admin revokes access.
        $this->actingAs($this->admin, 'web')
            ->patch(
                route('admin.user-access.update', $surveyor),
                [
                    'permission_id' => $permission->id,
                    'access' => 'deny',
                ]
            )
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        // Access must immediately become forbidden.
        $this->actingAs($surveyor, 'web')
            ->get('/patients')
            ->assertForbidden();
    }


}
