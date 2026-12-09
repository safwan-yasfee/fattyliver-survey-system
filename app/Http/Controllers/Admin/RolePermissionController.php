<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use App\Services\PermissionAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Roles and Permissions
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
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
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Role Permissions
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Role $role,
        PermissionAuditService $audit
    ): RedirectResponse {

        Gate::authorize('manage-permissions');

        // Only Admin may modify role permissions.

        abort_unless(
            $request->user()->hasRole('Admin'),
            403
        );

        // Keep Admin role permissions protected.

        abort_if(
            $role->name === 'Admin',
            403,
            'Admin role permissions cannot be modified.'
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

        DB::transaction(function () use ($request, $role, $validated, $audit) {

            $lockedRole = Role::query()
                ->lockForUpdate()
                ->findOrFail($role->id);

            abort_unless(
                in_array(
                    $lockedRole->name,
                    ['Doctor', 'Assistant'],
                    true
                ),
                403,
                'This role cannot be modified yet.'
            );

            $oldIds = $lockedRole->permissions()
                ->pluck('permissions.id')
                ->map(fn($id) => (int) $id)
                ->all();

            // Preserve protected permissions.

            $protectedIds = Permission::query()
                ->where('is_protected', true)
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->all();

            $existingProtected = array_intersect(
                $oldIds,
                $protectedIds
            );

            $requestedIds = array_map(
                'intval',
                $validated['permissions']
            );

            $allowedEditableIds = Permission::query()
                ->whereIn('name', [
                    'view-patient-records',
                    'create-patients',
                    'manage-patient-records',
                    'archive-patients',
                ])
                ->where('is_protected', false)
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->all();

            $editableIds = array_intersect(
                $requestedIds,
                $allowedEditableIds
            );

            $newIds = array_values(
                array_unique(
                    array_merge(
                        $existingProtected,
                        $editableIds
                    )
                )
            );

            // Keep unfinished Survey features restricted.

            $surveyIds = Permission::query()
                ->where('module', 'Survey')
                ->pluck('id')
                ->all();

            $newIds = array_values(
                array_diff($newIds, $surveyIds)
            );

            $lockedRole->permissions()
                ->sync($newIds);

            // Record newly granted permissions.

            foreach (
                array_diff($newIds, $oldIds) as $id
            ) {

                $audit->record(
                    request: $request,
                    action: 'role_permission_granted',
                    targetRoleId: $lockedRole->id,
                    permissionId: $id,
                    oldValues: ['allowed' => false],
                    newValues: ['allowed' => true]
                );
            }

            // Record revoked permissions.

            foreach (
                array_diff($oldIds, $newIds) as $id
            ) {

                $audit->record(
                    request: $request,
                    action: 'role_permission_revoked',
                    targetRoleId: $lockedRole->id,
                    permissionId: $id,
                    oldValues: ['allowed' => true],
                    newValues: ['allowed' => false]
                );
            }
        });

        return back()->with(
            'success',
            'Role permissions updated successfully.'
        );
    }
}