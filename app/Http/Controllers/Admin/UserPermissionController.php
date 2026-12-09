<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Services\PermissionService;
use App\Services\PermissionAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserPermissionController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-user-access');

        $users = User::query()
            ->with('role')
            ->withCount('userPermissions')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', [
                    'Doctor',
                    'Assistant',
                    'Surveyor',
                ]);
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.user-access.index', [
            'users' => $users,
        ]);
    }

    public function edit(
        User $user,
        PermissionService $service
    ): View {

        Gate::authorize('manage-user-access');

        abort_unless(
            in_array($user->role?->name, [
                'Doctor',
                'Assistant',
                'Surveyor',
            ], true),
            403
        );

        $user->load([
            'role.permissions',
            'userPermissions',
        ]);

        $permissions = Permission::query()
            ->orderBy('module')
            ->orderBy('display_name')
            ->get();

        $rolePermissionIds = $user->role
            ->permissions
            ->pluck('id')
            ->all();

        $overrides = $user->userPermissions
            ->keyBy('permission_id');

        return view('admin.user-access.edit', [
            'user' => $user,
            'permissions' => $permissions,
            'rolePermissionIds' => $rolePermissionIds,
            'overrides' => $overrides,
            'effectivePermissions' =>
                $service->effectivePermissions($user),
            'permissionService' => $service,
        ]);
    }

    public function update(
        Request $request,
        User $user,
        PermissionAuditService $audit,
        PermissionService $service
    ): RedirectResponse {

        Gate::authorize('manage-user-access');

        abort_unless(
            $request->user()->hasRole('Admin'),
            403
        );

        $validated = $request->validate([
            'permission_id' => [
                'required',
                'integer',
                'exists:permissions,id',
            ],

            'access' => [
                'required',
                'in:inherit,grant,deny',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $user,
            $validated,
            $audit,
            $service
        ) {

            // Lock the selected user account.

            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            abort_unless(
                in_array($account->role?->name, [
                    'Doctor',
                    'Assistant',
                    'Surveyor',
                ], true),
                403,
                'This account cannot be modified.'
            );

            // Retrieve the selected permission.

            $permission = Permission::query()
                ->findOrFail(
                    $validated['permission_id']
                );

            // Apply the central permission policy.

            abort_unless(
                $service->canConfigure(
                    $account->role->name,
                    $permission
                ),
                403,
                'This permission is restricted for this role.'
            );

            // Retrieve any existing individual override.

            $existing = UserPermission::query()
                ->where('user_id', $account->id)
                ->where('permission_id', $permission->id)
                ->first();

            $oldAccess = $existing === null
                ? 'inherit'
                : ($existing->allowed
                    ? 'grant'
                    : 'deny');

            $newAccess = $validated['access'];

            // Skip unchanged permissions.

            if ($oldAccess === $newAccess) {
                return;
            }

            // Restore role-based inheritance.

            if ($newAccess === 'inherit') {

                $existing?->delete();

                $action = 'user_permission_inherited';

            } else {

                // Grant or deny individual permission.

                UserPermission::updateOrCreate(
                    [
                        'user_id' => $account->id,

                        'permission_id' =>
                            $permission->id,
                    ],
                    [
                        'allowed' =>
                            $newAccess === 'grant',

                        'granted_by' =>
                            $request->user()->id,
                    ]
                );

                $action = $newAccess === 'grant'
                    ? 'user_permission_granted'
                    : 'user_permission_denied';
            }

            // Record the change in permission audit logs.

            $audit->record(
                request: $request,
                action: $action,
                targetUserId: $account->id,
                targetRoleId: $account->role_id,
                permissionId: $permission->id,
                oldValues: [
                    'access' => $oldAccess,
                ],
                newValues: [
                    'access' => $newAccess,
                ]
            );
        });

        return back()->with(
            'success',
            'User permission updated successfully.'
        );
    }
}