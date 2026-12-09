<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Services\PermissionAuditService;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(
        PermissionService $service
    ): View {

        Gate::authorize('manage-permissions');

        $roles = Role::query()
            ->with('permissions')
            ->withCount('users')
            ->orderBy('id')
            ->get();

        $permissions = Permission::query()
            ->orderBy('module')
            ->orderBy('display_name')
            ->get();

        return view('admin.roles-permissions.index', [
            'roles' => $roles,
            'permissions' => $permissions,
            'permissionService' => $service,
        ]);
    }

    public function update(
        Request $request,
        Role $role,
        PermissionAuditService $audit,
        PermissionService $service
    ): RedirectResponse {

        Gate::authorize('manage-permissions');

        abort_unless(
            $request->user()->hasRole('Admin'),
            403
        );

        if (!$request->has('permissions')) {
            $request->merge([
                'permissions' => [],
            ]);
        }

        $validated = $request->validate([
            'permissions' => [
                'present',
                'array',
            ],

            'permissions.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $role,
            $validated,
            $audit,
            $service
        ) {

            $lockedRole = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            abort_unless(
                in_array(
                    $lockedRole->name,
                    [
                        'Admin',
                        'Doctor',
                        'Assistant',
                        'Surveyor',
                    ],
                    true
                ),
                403,
                'Unknown role.'
            );

            // Existing permissions.

            $oldIds = $lockedRole->permissions()
                ->pluck('permissions.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Permissions selected by Admin.

            $requestedIds = array_map(
                'intval',
                $validated['permissions']
            );

            // Determine which permissions can be changed.

            $editableIds = Permission::query()
                ->get()
                ->filter(
                    fn (Permission $permission) =>
                        $service->canConfigure(
                            $lockedRole->name,
                            $permission
                        )
                )
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Reject unauthorized permission grants.

            abort_if(
                count(
                    array_diff(
                        $requestedIds,
                        $editableIds,
                        $oldIds
                    )
                ) > 0,
                403,
                'A requested permission is restricted for this role.'
            );

            // Preserve existing locked permissions.
            // Apply selected editable permissions.

            $newIds = array_values(
                array_unique(
                    array_merge(
                        array_diff(
                            $oldIds,
                            $editableIds
                        ),
                        array_intersect(
                            $requestedIds,
                            $editableIds
                        )
                    )
                )
            );

            // Save role permissions.

            $lockedRole->permissions()
                ->sync($newIds);

            // Audit newly granted permissions.

            foreach (
                array_diff($newIds, $oldIds) as $id
            ) {

                $audit->record(
                    request: $request,
                    action: 'role_permission_granted',
                    targetRoleId: $lockedRole->id,
                    permissionId: $id,
                    oldValues: [
                        'allowed' => false,
                    ],
                    newValues: [
                        'allowed' => true,
                    ]
                );
            }

            // Audit revoked permissions.

            foreach (
                array_diff($oldIds, $newIds) as $id
            ) {

                $audit->record(
                    request: $request,
                    action: 'role_permission_revoked',
                    targetRoleId: $lockedRole->id,
                    permissionId: $id,
                    oldValues: [
                        'allowed' => true,
                    ],
                    newValues: [
                        'allowed' => false,
                    ]
                );
            }
        });

        return back()->with(
            'success',
            'Role permissions updated successfully.'
        );
    }
}