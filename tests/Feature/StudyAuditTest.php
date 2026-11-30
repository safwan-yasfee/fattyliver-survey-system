<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Support\StudyAudit;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class StudyAuditTest extends TestCase
{
    private function makeUser(
        string $roleName,
        bool $active = true
    ): User {
        $role = new Role();

        $role->forceFill([
            'name' => $roleName,
        ]);

        $user = new User();

        $user->forceFill([
            'id' => 999,
            'name' => 'Test User',
            'is_active' => $active,
            'status' => $active ? 'active' : 'inactive',
        ]);

        $user->setRelation('role', $role);

        return $user;
    }

    // Test 1: Admin can access audit logs
    public function test_admin_can_view_audit_logs(): void
    {
        $user = $this->makeUser('Admin');

        $this->assertTrue(
            Gate::forUser($user)->allows('view-audit-logs')
        );
    }

    // Test 2: Doctor cannot access audit logs
    public function test_doctor_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Doctor');

        $this->assertFalse(
            Gate::forUser($user)->allows('view-audit-logs')
        );
    }

    // Test 3: Assistant cannot access audit logs
    public function test_assistant_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Assistant');

        $this->assertFalse(
            Gate::forUser($user)->allows('view-audit-logs')
        );
    }

    // Test 4: Inactive Admin cannot access audit logs
    public function test_inactive_admin_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Admin', false);

        $this->assertFalse(
            Gate::forUser($user)->allows('view-audit-logs')
        );
    }

    // Test 5: Unknown role cannot access audit logs
    public function test_unknown_role_cannot_view_audit_logs(): void
    {
        $user = $this->makeUser('Unknown');

        $this->assertFalse(
            Gate::forUser($user)->allows('view-audit-logs')
        );
    }

    // Test 6: Guest cannot access audit logs
    public function test_guest_cannot_access_audit_page(): void
    {
        $response = $this->get('/admin/audit');

        $response->assertRedirect(route('login'));
    }

    // Test 7: Audit helper methods exist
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
                method_exists(StudyAudit::class, $method)
            );
        }
    }
}