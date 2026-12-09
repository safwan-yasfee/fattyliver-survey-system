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
    /*
    |--------------------------------------------------------------------------
    | Display User Access Management
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Display Individual User Permissions
    |--------------------------------------------------------------------------
    */

    public function edit(
        User $user,
        PermissionService $service
    ): View {

        Gate::authorize('manage-user-access');

        abort_unless(
            in_array($user->role?->name, [
                'Doctor',
                'Assistant',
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
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Individual User Permission
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $user,
        PermissionAuditService $audit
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

        DB::transaction(function () use ($request, $user, $validated, $audit) {

            // 1. Lock the selected user.

            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            abort_unless(
                in_array($account->role?->name, [
                    'Doctor',
                    'Assistant',
                ], true),
                403,
                'This account cannot be modified.'
            );

            // 2. Retrieve the selected permission.

            $permission = Permission::query()
                ->findOrFail($validated['permission_id']);

            // Only explicitly approved permissions
            // are editable during this development phase.

            $editablePermissions = [
                'view-patient-records',
                'create-patients',
                'manage-patient-records',
                'archive-patients',
            ];

            abort_if(
                $permission->is_protected ||
                !in_array(
                    $permission->name,
                    $editablePermissions,
                    true
                ),
                403,
                'This permission is restricted.'
            );

            // 3. Retrieve the previous override.

            $existing = UserPermission::query()
                ->where('user_id', $account->id)
                ->where('permission_id', $permission->id)
                ->first();

            $oldAccess = $existing === null
                ? 'inherit'
                : ($existing->allowed ? 'grant' : 'deny');

            $newAccess = $validated['access'];

            // 4. Skip unchanged permissions.

            if ($oldAccess === $newAccess) {
                return;
            }

            // 5. Restore role-based inheritance.

            if ($newAccess === 'inherit') {

                $existing?->delete();

                $action = 'user_permission_inherited';

            } else {

                // 6. Save individual grant or denial.

                UserPermission::updateOrCreate(
                    [
                        'user_id' => $account->id,

                        'permission_id' => $permission->id,
                    ],
                    [
                        'allowed' => $newAccess === 'grant',

                        'granted_by' =>
                            $request->user()->id,
                    ]
                );

                $action = $newAccess === 'grant'
                    ? 'user_permission_granted'
                    : 'user_permission_denied';
            }

            // 7. Record the permission change.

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