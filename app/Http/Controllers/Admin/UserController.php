<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    private const ALLOWED_ROLES = [
        'Admin',
        'Doctor',
        'Assistant',
        'Surveyor',
    ];

    // 1. Display user management page

    public function index(Request $request): Response
    {
        Gate::authorize('manage-users');

        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status' => [
                'nullable',
                Rule::in([
                    'all',
                    'pending_approval',
                    'awaiting_password',
                    'active',
                    'suspended',
                ]),
            ],
        ]);

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? 'all';

        $query = User::query()->with('role');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )->orWhere(
                        'email',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        if ($status === 'pending_approval') {
            $query->where('status', 'pending')
                ->where('is_active', false);
        }

        if ($status === 'awaiting_password') {
            $query->where('status', 'active')
                ->where('is_active', true)
                ->whereNull('password_set_at');
        }

        if ($status === 'active') {
            $query->where('status', 'active')
                ->where('is_active', true)
                ->whereNotNull('password_set_at');
        }

        if ($status === 'suspended') {
            $query->where('status', 'suspended');
        }

        $users = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $roles = Role::whereIn(
            'name',
            self::ALLOWED_ROLES
        )
            ->orderBy('name')
            ->get();

        return response()
            ->view('admin.users.index', compact(
                'users',
                'roles',
                'search',
                'status'
            ))
            ->header(
                'Cache-Control',
                'no-store, private, max-age=0'
            )
            ->header('Pragma', 'no-cache');
    }

    // 2. Create account and generate temporary password

    public function store(
        Request $request
    ): RedirectResponse {
        Gate::authorize('manage-users');

        $roleIds = Role::whereIn(
            'name',
            self::ALLOWED_ROLES
        )->pluck('id')->all();

        $request->merge([
            'email' => strtolower(
                trim((string) $request->input('email'))
            ),
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'role_id' => [
                'required',
                Rule::in($roleIds),
            ],
        ]);

        $temporaryPassword = Str::random(64);

        $user = DB::transaction(function () use ($data, $temporaryPassword) {

            $user = new User();

            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role_id = $data['role_id'];

            $user->password = Hash::make(
                $temporaryPassword
            );

            $user->status = 'pending';
            $user->is_active = false;

            $user->password_set_at = null;

            // Expiration begins after approval.

            $user->temporary_password_expires_at = null;

            $user->save();

            return $user;
        });

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                __('admin_messages.account_created')
            );
    }

    // 3. Approve an individual account

    public function approve(
        Request $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('manage-users');

        $credentials = DB::transaction(
            function () use ($request, $user) {

                $account = User::query()
                    ->with('role')
                    ->lockForUpdate()
                    ->findOrFail($user->id);

                return $this->approveAccount(
                    $account,
                    $request->user()->id
                );
            }
        );

        $sent = $this->sendApprovalEmail(
            $credentials['user'],
            $credentials['password']
        );

        if (!$sent) {

            return back()->with(
                'warning',
                'Account approved, but email delivery failed.
            Generate a replacement temporary password
            for this account.'
            );
        }

        return back()->with(
            'success',
            'Account approved and temporary password
        submitted to the mail service.'
        );
    }

    // 4. Approve multiple accounts

    public function bulkApprove(
        Request $request
    ): RedirectResponse {

        Gate::authorize('manage-users');

        $data = $request->validate([
            'user_ids' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'user_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ]);

        $credentials = DB::transaction(
            function () use ($request, $data) {

                $accounts = User::query()
                    ->with('role')
                    ->whereIn('id', $data['user_ids'])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                abort_unless(
                    $accounts->count() === count($data['user_ids']),
                    422
                );

                $results = [];

                foreach ($accounts as $account) {

                    $results[] = $this->approveAccount(
                        $account,
                        $request->user()->id
                    );
                }

                return $results;
            }
        );

        $sent = 0;
        $failed = 0;

        foreach ($credentials as $item) {

            if (
                $this->sendApprovalEmail(
                    $item['user'],
                    $item['password']
                )
            ) {

                $sent++;

            } else {

                $failed++;
            }
        }

        if ($failed > 0) {

            return back()->with(
                'warning',
                "Accounts approved. Emails submitted: {$sent}.
            Failed: {$failed}. Check failed accounts."
            );
        }

        return back()->with(
            'success',
            "{$sent} accounts approved and emails submitted."
        );
    }
    // 5. Internal account approval logic

    private function approveAccount(
        User $user,
        int $adminId
    ): array {

        if (
            $user->status !== 'pending' ||
            $user->is_active ||
            !in_array(
                $user->role?->name,
                self::ALLOWED_ROLES,
                true
            )
        ) {
            throw ValidationException::withMessages([
                'user_ids' =>
                    __('admin_messages.invalid_pending_accounts'),
            ]);
        }

        $temporaryPassword = Str::password(20);

        $user->password = Hash::make($temporaryPassword);

        $user->status = 'active';
        $user->is_active = true;
        $user->approved_by = $adminId;
        $user->approved_at = now();

        $user->password_set_at = null;
        $user->remember_token = null;
        $user->email_verified_at = null;

        // Temporary password expires after 24 hours.
        $user->temporary_password_expires_at =
            now()->addHours(24);

        $user->save();

        Password::deleteToken($user);

        StudyAudit::record(
            'approve_account',
            $user
        );

        return [
            'user' => $user,
            'password' => $temporaryPassword,
        ];
    }


    private function sendApprovalEmail(
        User $user,
        string $temporaryPassword,
        bool $isReplacement = false
    ): bool {

        try {

            $mailer = config('mail.default');

            if (
                !in_array($mailer, ['smtp', 'brevo', 'resend', 'gmail'], true) ||
                config("mail.mailers.{$mailer}.transport") !== $mailer
            ) {
                throw new \RuntimeException(
                    'Secure mail transport unavailable.'
                );
            }

            $sent = Mail::mailer($mailer)->send(
                'emails.account-approved',
                [
                    'user' => $user,
                    'temporaryPassword' => $temporaryPassword,
                    'loginUrl' => route('login'),
                ],
                function ($message) use ($user, $isReplacement) {

                    $message
                        ->to($user->email)
                        ->subject(
                            $isReplacement
                            ? 'Your Replacement Temporary Password'
                            : 'Your Account Has Been Approved'
                        );
                }
            );

            return $sent !== null;

        } catch (\Throwable $exception) {

            // Do not log credentials or the email body.
            logger()->warning(
                'Account approval email failed.',
                [
                    'user_id' => $user->id,
                    'exception_type' => get_class($exception),
                    'configured_mailer' => config('mail.default'),
                ]
            );

            return false;
        }
    }

    // 6. Generate or reset temporary password

    public function resetTemporaryPassword(
        Request $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('manage-users');

        // Admin cannot reset their own password here.

        abort_if(
            $user->id === $request->user()->id,
            403,
            __('admin_messages.cannot_reset_own_password')
        );

        $temporaryPassword = Str::password(20);

        $account = DB::transaction(function () use ($user, $temporaryPassword) {

            $account = User::query()
                ->with('role')
                ->lockForUpdate()
                ->findOrFail($user->id);

            // Verify the account role.

            abort_unless(
                in_array(
                    $account->role?->name,
                    self::ALLOWED_ROLES,
                    true
                ),
                403
            );

            // Suspended accounts cannot receive passwords.

            abort_unless(
                in_array(
                    $account->status,
                    ['pending', 'active'],
                    true
                ),
                422,
                __('admin_messages.suspended_password_restriction')
            );

            // Protect established Admin accounts.

            abort_if(
                $account->hasRole('Admin') &&
                !$account->requiresPasswordSetup(),
                403,
                __('admin_messages.admin_recovery_required')
            );

            // Identify whether this is password recovery.

            $isRecovery =
                !$account->requiresPasswordSetup();

            // Replace previous password with new temporary password.

            $account->password = Hash::make(
                $temporaryPassword
            );

            // Force the user to set a new permanent password.

            $account->password_set_at = null;
            $account->email_verified_at = null;

            // Invalidate previous remember-me credentials.

            $account->remember_token = null;

            // Set temporary password expiration.

            $account->temporary_password_expires_at =
                $account->isActive()
                ? now()->addHours(24)
                : null;

            $account->save();

            // Invalidate previous password reset tokens.

            Password::deleteToken($account);

            // Record password recovery activity.

            StudyAudit::record(
                $isRecovery
                ? 'admin_password_reset'
                : 'reset_temporary_password',
                $account
            );

            return $account;
        });

        // Pending accounts receive credentials only after approval.
        if (!$account->isActive()) {
            return back()->with(
                'success',
                'Account remains pending. Credentials will be emailed after approval.'
            );
        }

        if (!$this->sendApprovalEmail($account, $temporaryPassword, true)) {
            return back()->with(
                'warning',
                'Password replaced, but email submission failed. Retry temporary password generation.'
            );
        }

        return back()->with(
            'success',
            'Replacement temporary password submitted to the mail service.'
        );
    }

    // 7. Suspend an account

    public function suspend(
        Request $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('manage-users');

        abort_if(
            $user->id === $request->user()->id,
            403,
            __('admin_messages.cannot_suspend_own_account')
        );

        DB::transaction(function () use ($user) {

            $account = User::query()
                ->with('role')
                ->lockForUpdate()
                ->findOrFail($user->id);

            // Protect Admin accounts.

            abort_if(
                $account->hasRole('Admin'),
                403,
                __('admin_messages.admin_security_review')
            );

            abort_unless(
                $account->isActive(),
                422
            );

            $account->status = 'suspended';
            $account->is_active = false;
            $account->remember_token = null;

            $account->temporary_password_expires_at = null;

            $account->save();

            StudyAudit::record(
                'suspend_account',
                $account
            );
        });

        return back()->with(
            'success',
            __('admin_messages.account_suspended')
        );
    }

    // 8. Reactivate a suspended account

    public function reactivate(
        Request $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('manage-users');

        DB::transaction(function () use ($user) {

            $account = User::query()
                ->with('role')
                ->lockForUpdate()
                ->findOrFail($user->id);

            abort_if(
                $account->hasRole('Admin'),
                403
            );

            abort_unless(
                $account->status === 'suspended',
                422
            );

            $account->status = 'active';
            $account->is_active = true;

            $account->save();

            StudyAudit::record(
                'reactivate_account',
                $account
            );
        });

        return back()->with(
            'success',
            __('admin_messages.account_reactivated')
        );
    }
}
