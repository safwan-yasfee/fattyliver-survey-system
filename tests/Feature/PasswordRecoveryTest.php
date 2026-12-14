<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LoginOtp;
use App\Models\AuthSecurityEvent;
use App\Services\AuthSecurityMonitor;
use App\Models\Role;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordRecoveryTest extends TestCase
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
                'Unsafe testing database. Testing stopped.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        Notification::fake();
    }

    private function makeUser(
        string $roleName = 'Doctor',
        array $attributes = []
    ): User {

        $role = Role::where('name', $roleName)
            ->firstOrFail();

        $user = new User();

        $user->forceFill(array_merge([

            'name' => 'Password Recovery Test User',
            'email' => Str::uuid() . '@example.test',
            'password' => Hash::make('OldPassword@123'),
            'role_id' => $role->id,
            'is_active' => true,
            'status' => 'active',
            'approved_at' => now(),
            'password_set_at' => now(),
            'email_verified_at' => now(),
            'remember_token' => Str::random(60),

        ], $attributes))->save();

        return $user;
    }

    private function resetData(
        User $user,
        string $token,
        string $password = 'NewPassword@456'
    ): array {

        return [
            'email' => $user->email,
            'token' => $token,
            'password' => $password,
            'password_confirmation' => $password,
        ];
    }

    // 01. Login page displays recovery link

    public function test_login_page_displays_forgot_password(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'));
    }

    // 02. Forgot Password page loads

    public function test_forgot_password_page_loads(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertViewIs('auth.forgot-password');
    }

    // 03. Reset Password page loads

    public function test_reset_password_page_loads(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))
            ->assertOk()
            ->assertViewIs('auth.reset-password')
            ->assertViewHas('token', $token);
    }

    // 04. All four roles can request recovery

    public function test_all_roles_can_request_reset_link(): void
    {
        foreach ([
            'Admin',
            'Doctor',
            'Assistant',
            'Surveyor',
        ] as $role) {

            $user = $this->makeUser($role);

            $this->from(route('password.request'))
                ->post(route('password.email'), [
                    'email' => $user->email,
                ])
                ->assertRedirect(route('password.request'))
                ->assertSessionHas('status');

            Notification::assertSentTo(
                $user,
                ResetPassword::class
            );
        }
    }

    // 05. Invalid email validation

    public function test_invalid_email_is_rejected(): void
    {
        $this->post(route('password.email'), [
            'email' => 'invalid-email',
        ])->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    // 06. Email is required

    public function test_email_is_required(): void
    {
        $this->post(route('password.email'), [])
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    // 07. Unknown email receives generic response

    public function test_unknown_email_receives_generic_response(): void
    {
        $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'unknown@example.test',
            ])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas(
                'status',
                'If your account is eligible, a password reset link will be sent to your registered email address.'
            );

        Notification::assertNothingSent();

        $this->assertDatabaseMissing(
            'password_reset_tokens',
            ['email' => 'unknown@example.test']
        );
    }

    // 08. Inactive account cannot request recovery

    public function test_inactive_account_cannot_request_reset(): void
    {
        $user = $this->makeUser('Doctor', [
            'is_active' => false,
        ]);

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertNothingSent();

        $this->assertDatabaseMissing(
            'password_reset_tokens',
            ['email' => $user->email]
        );
    }

    // 09. Suspended account protection

    public function test_suspended_account_cannot_request_reset(): void
    {
        $user = $this->makeUser('Doctor', [
            'is_active' => false,
            'status' => 'suspended',
        ]);

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    // 10. Unapproved account protection

    public function test_unapproved_account_cannot_request_reset(): void
    {
        $user = $this->makeUser('Doctor', [
            'approved_at' => null,
        ]);

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    // 11. First-time password setup protection

    public function test_temporary_password_user_cannot_request_reset(): void
    {
        $user = $this->makeUser('Doctor', [
            'password_set_at' => null,
            'temporary_password_expires_at' => now()->addHours(24),
        ]);

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    // 12. Valid token successfully resets password

    public function test_valid_token_resets_password(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertTrue(
            Hash::check('NewPassword@456', $user->password)
        );

        $this->assertFalse(
            Hash::check('OldPassword@123', $user->password)
        );

        $this->assertGuest();

        $this->assertDatabaseMissing(
            'password_reset_tokens',
            ['email' => $user->email]
        );
    }

    // 13. Invalid token is rejected

    public function test_invalid_token_is_rejected(): void
    {
        $user = $this->makeUser();

        Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, 'invalid-token')
        )->assertSessionHasErrors('email');

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $user->fresh()->password
            )
        );
    }

    // 14. Expired token is rejected

    public function test_expired_token_is_rejected(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $minutes = config(
            'auth.passwords.users.expire',
            30
        );

        $this->travel($minutes + 1)->minutes();

        try {

            $this->post(
                route('password.update'),
                $this->resetData($user, $token)
            )->assertSessionHasErrors('email');

            $this->assertTrue(
                Hash::check(
                    'OldPassword@123',
                    $user->fresh()->password
                )
            );

        } finally {

            $this->travelBack();
        }
    }

    // 15. Used token cannot be reused

    public function test_reset_token_cannot_be_reused(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $this->post(
            route('password.update'),
            $this->resetData(
                $user,
                $token,
                'AnotherPassword@789'
            )
        )->assertSessionHasErrors('email');

        $this->assertTrue(
            Hash::check(
                'NewPassword@456',
                $user->fresh()->password
            )
        );
    }

    // 16. Short password is rejected

    public function test_short_password_is_rejected(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token, 'Short123')
        )->assertSessionHasErrors('password');
    }

    // 17. Password confirmation must match

    public function test_password_confirmation_must_match(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $data = $this->resetData($user, $token);

        $data['password_confirmation'] = 'DifferentPassword@123';

        $this->post(
            route('password.update'),
            $data
        )->assertSessionHasErrors('password');
    }

    // 18. Reset token belongs to its original account

    public function test_token_cannot_reset_another_account(): void
    {
        $firstUser = $this->makeUser();

        $secondUser = $this->makeUser();

        $token = Password::createToken($firstUser);

        $this->post(
            route('password.update'),
            $this->resetData($secondUser, $token)
        )->assertSessionHasErrors('email');

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $secondUser->fresh()->password
            )
        );
    }

    // 19. Account disabled after receiving reset link

    public function test_disabled_user_cannot_use_existing_token(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $user->forceFill([
            'is_active' => false,
        ])->save();

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertSessionHasErrors('email');

        $this->assertFalse(
            $user->fresh()->is_active
        );

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $user->fresh()->password
            )
        );
    }

    // 20. Remember token rotates after password reset

    public function test_password_reset_rotates_remember_token(): void
    {
        $user = $this->makeUser();

        $oldRememberToken = $user->getRememberToken();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $this->assertNotEquals(
            $oldRememberToken,
            $user->fresh()->getRememberToken()
        );
    }

    // 21. Role and account approval remain unchanged

    public function test_password_reset_preserves_account_role(): void
    {
        $user = $this->makeUser('Surveyor');

        $roleId = $user->role_id;

        $approvedAt = $user->approved_at;

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $user->refresh();

        $this->assertEquals($roleId, $user->role_id);

        $this->assertEquals('Surveyor', $user->role->name);

        $this->assertEquals($approvedAt, $user->approved_at);

        $this->assertTrue($user->isActive());
    }

    // 22. Existing database sessions are revoked

    public function test_password_reset_revokes_existing_sessions(): void
    {
        config([
            'session.driver' => 'database',
        ]);

        $user = $this->makeUser();

        $otherUser = $this->makeUser();

        $sessionId = Str::random(40);

        $otherSessionId = Str::random(40);

        DB::table('sessions')->insert([
            [
                'id' => $sessionId,
                'user_id' => $user->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Browser',
                'payload' => base64_encode(serialize([])),
                'last_activity' => now()->timestamp,
            ],
            [
                'id' => $otherSessionId,
                'user_id' => $otherUser->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test Browser',
                'payload' => base64_encode(serialize([])),
                'last_activity' => now()->timestamp,
            ],
        ]);

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $this->assertDatabaseMissing('sessions', [
            'id' => $sessionId,
        ]);

        $this->assertDatabaseHas('sessions', [
            'id' => $otherSessionId,
        ]);
    }
    // 23. Pending OTP challenges are revoked after reset

    public function test_password_reset_revokes_pending_otp(): void
    {
        $user = $this->makeUser();

        $otherUser = $this->makeUser();

        $otp = LoginOtp::create([
            'user_id' => $user->id,
            'challenge_id' => bin2hex(random_bytes(32)),
            'otp_hash' => hash('sha256', '123456'),
            'password_fingerprint' => hash(
                'sha256',
                $user->password
            ),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'last_sent_at' => now(),
            'consumed_at' => null,
            'revoked_at' => null,
        ]);

        $otherOtp = LoginOtp::create([
            'user_id' => $otherUser->id,
            'challenge_id' => bin2hex(random_bytes(32)),
            'otp_hash' => hash('sha256', '654321'),
            'password_fingerprint' => hash(
                'sha256',
                $otherUser->password
            ),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'last_sent_at' => now(),
            'consumed_at' => null,
            'revoked_at' => null,
        ]);

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $this->assertNotNull(
            $otp->fresh()->revoked_at
        );

        $this->assertFalse(
            $otp->fresh()->isUsable()
        );

        $this->assertNull(
            $otherOtp->fresh()->revoked_at
        );

        $this->assertTrue(
            $otherOtp->fresh()->isUsable()
        );
    }
    public function test_successful_password_reset_is_audited(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $monitor = app(AuthSecurityMonitor::class);

        $this->assertDatabaseHas('auth_security_events', [
            'event_type' =>
                AuthSecurityEvent::PASSWORD_RESET_SUCCEEDED,

            'email_fingerprint' =>
                $monitor->emailFingerprint($user->email),
        ]);
    }
    public function test_failed_password_reset_is_audited(): void
    {
        $user = $this->makeUser();

        Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, 'invalid-token')
        )->assertSessionHasErrors('email');

        $monitor = app(AuthSecurityMonitor::class);

        $this->assertDatabaseHas('auth_security_events', [
            'event_type' =>
                AuthSecurityEvent::PASSWORD_RESET_FAILED,

            'email_fingerprint' =>
                $monitor->emailFingerprint($user->email),
        ]);

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $user->fresh()->password
            )
        );
    }
    public function test_password_reset_audit_protects_sensitive_data(): void
    {
        $user = $this->makeUser();

        $token = Password::createToken($user);

        $this->post(
            route('password.update'),
            $this->resetData($user, $token)
        )->assertRedirect(route('login'));

        $event = AuthSecurityEvent::query()
            ->where(
                'event_type',
                AuthSecurityEvent::PASSWORD_RESET_SUCCEEDED
            )
            ->firstOrFail();

        $this->assertSame(
            64,
            strlen($event->email_fingerprint)
        );

        $this->assertSame(
            64,
            strlen($event->ip_fingerprint)
        );

        $storedData = json_encode(
            $event->getAttributes()
        );

        $this->assertStringNotContainsString(
            $user->email,
            $storedData
        );

        $this->assertStringNotContainsString(
            $token,
            $storedData
        );

        $this->assertStringNotContainsString(
            'NewPassword@456',
            $storedData
        );

        $this->assertArrayNotHasKey(
            'email_fingerprint',
            $event->toArray()
        );

        $this->assertArrayNotHasKey(
            'ip_fingerprint',
            $event->toArray()
        );
    }
    public function test_reset_email_request_has_cooldown(): void
    {
        $user = $this->makeUser();

        for ($i = 0; $i < 2; $i++) {

            $this->post(route('password.email'), [
                'email' => $user->email,
            ])->assertSessionHas('status');
        }

        Notification::assertSentToTimes(
            $user,
            ResetPassword::class,
            1
        );
    }
    public function test_forgot_password_requests_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {

            $this->post(route('password.email'), [
                'email' => 'unknown@example.test',
            ])->assertSessionHas('status');
        }

        $this->post(route('password.email'), [
            'email' => 'unknown@example.test',
        ])->assertStatus(429);

        Notification::assertNothingSent();
    }
    public function test_password_reset_attempts_are_rate_limited(): void
    {
        $user = $this->makeUser();

        Password::createToken($user);

        for ($i = 0; $i < 5; $i++) {

            $this->post(
                route('password.update'),
                $this->resetData($user, 'invalid-token')
            )->assertSessionHasErrors('email');
        }

        $this->post(
            route('password.update'),
            $this->resetData($user, 'invalid-token')
        )->assertStatus(429);

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $user->fresh()->password
            )
        );
    }
    public function test_reset_email_delivery_failure_is_handled(): void
    {
        $user = $this->makeUser();

        Notification::shouldReceive('send')
            ->once()
            ->andThrow(
                new \RuntimeException(
                    'Simulated email delivery failure'
                )
            );

        $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => $user->email,
            ])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas(
                'status',
                'If your account is eligible, a password reset link will be sent to your registered email address.'
            );

        $monitor = app(AuthSecurityMonitor::class);

        $this->assertDatabaseHas('auth_security_events', [
            'event_type' =>
                AuthSecurityEvent::PASSWORD_RESET_DELIVERY_FAILED,

            'email_fingerprint' =>
                $monitor->emailFingerprint($user->email),
        ]);

        $this->assertTrue(
            Hash::check(
                'OldPassword@123',
                $user->fresh()->password
            )
        );
    }
}