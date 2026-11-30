<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    private function makeUser(
        string $role,
        bool $active = true,
        string $status = 'active'
    ): User {
        $user = new User();

        $user->forceFill([
            'is_active' => $active,
            'status' => $status,
        ]);

        $roleModel = new Role();
        $roleModel->forceFill(['name' => $role]);

        $user->setRelation('role', $roleModel);

        return $user;
    }

    public function test_admin_permissions(): void
    {
        $gate = Gate::forUser($this->makeUser('Admin'));

        $permissions = [
            'view-patient-records',
            'manage-patient-records',
            'archive-patients',
            'manage-users',
            'review-patient-eligibility',
            'record-patient-consent',
        ];

        foreach ($permissions as $permission) {
            $this->assertTrue(
                $gate->allows($permission),
                $permission
            );
        }
    }

    public function test_doctor_permissions(): void
    {
        $gate = Gate::forUser($this->makeUser('Doctor'));

        $this->assertTrue($gate->allows('view-patient-records'));
        $this->assertTrue($gate->allows('review-patient-eligibility'));
        $this->assertTrue($gate->allows('record-patient-consent'));

        $this->assertFalse($gate->allows('manage-patient-records'));
        $this->assertFalse($gate->allows('archive-patients'));
        $this->assertFalse($gate->allows('manage-users'));
    }

    public function test_assistant_permissions(): void
    {
        $gate = Gate::forUser($this->makeUser('Assistant'));

        $this->assertTrue($gate->allows('view-patient-records'));
        $this->assertTrue($gate->allows('archive-patients'));

        $this->assertFalse($gate->allows('manage-patient-records'));
        $this->assertFalse($gate->allows('manage-users'));
        $this->assertFalse($gate->allows('review-patient-eligibility'));
        $this->assertFalse($gate->allows('record-patient-consent'));
    }

    public function test_inactive_users_are_denied(): void
    {
        foreach (['Admin', 'Doctor', 'Assistant'] as $role) {
            $user = $this->makeUser($role, false);

            $this->assertFalse(
                Gate::forUser($user)->allows('view-patient-records')
            );
        }
    }

    public function test_suspended_users_are_denied(): void
    {
        foreach (['Admin', 'Doctor', 'Assistant'] as $role) {
            $user = $this->makeUser($role, false, 'suspended');

            $this->assertFalse(
                Gate::forUser($user)->allows('view-patient-records')
            );
        }
    }

    public function test_unknown_role_is_denied(): void
    {
        $user = $this->makeUser('Unknown');

        $this->assertFalse(
            Gate::forUser($user)->allows('view-patient-records')
        );
    }

    public function test_pending_account_is_denied(): void
    {
        $user = $this->makeUser('Doctor', true, 'pending');

        $this->assertFalse(
            Gate::forUser($user)->allows('view-patient-records')
        );
    }
}