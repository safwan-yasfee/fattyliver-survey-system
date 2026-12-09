<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermissionAuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PermissionAuditLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('view-permission-audit-logs');

        $validated = $request->validate([

            'action' => ['nullable', 'string', 'max:100'],

            'role_id' => ['nullable', 'integer', 'exists:roles,id'],

            'user_id' => ['nullable', 'integer', 'exists:users,id'],

            'permission_id' => [
                'nullable',
                'integer',
                'exists:permissions,id',
            ],

            'date_from' => ['nullable', 'date_format:Y-m-d'],

            'date_to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        // 1. Retrieve audit logs.

        $query = PermissionAuditLog::query()
            ->with([
                'performedBy.role',
                'targetUser.role',
                'targetRole',
                'permission',
            ]);

        // 2. Filter by action.

        if (!empty($validated['action'])) {

            $query->where(
                'action',
                $validated['action']
            );
        }

        // 3. Filter by target role.

        if (!empty($validated['role_id'])) {

            $query->where(
                'target_role_id',
                $validated['role_id']
            );
        }

        // 4. Filter by target user.

        if (!empty($validated['user_id'])) {

            $query->where(
                'target_user_id',
                $validated['user_id']
            );
        }

        // 5. Filter by permission.

        if (!empty($validated['permission_id'])) {

            $query->where(
                'permission_id',
                $validated['permission_id']
            );
        }

        // 6. Filter by date range.

        if (!empty($validated['date_from'])) {

            $query->whereDate(
                'created_at',
                '>=',
                $validated['date_from']
            );
        }

        if (!empty($validated['date_to'])) {

            $query->whereDate(
                'created_at',
                '<=',
                $validated['date_to']
            );
        }

        // 7. Paginate audit records.

        $logs = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // 8. Retrieve filter options.

        $roles = Role::orderBy('name')->get();

        $users = User::orderBy('name')
            ->get(['id', 'name', 'role_id']);

        $permissions = Permission::orderBy('display_name')
            ->get();

        $actions = PermissionAuditLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        // 9. Dashboard statistics.

        $statistics = [

            'total' => PermissionAuditLog::count(),

            'today' => PermissionAuditLog::whereDate(
                'created_at',
                today()
            )->count(),

            'granted' => PermissionAuditLog::whereIn(
                'action',
                [
                    'role_permission_granted',
                    'user_permission_granted',
                ]
            )->count(),

            'revoked' => PermissionAuditLog::whereIn(
                'action',
                [
                    'role_permission_revoked',
                    'user_permission_denied',
                ]
            )->count(),

            'supervisor_changes' =>
                PermissionAuditLog::whereIn(
                    'action',
                    [
                        'supervisor_assigned',
                        'supervisor_changed',
                        'supervisor_removed',
                    ]
                )->count(),
        ];

        return view('admin.permission-audit-logs.index', [

            'logs' => $logs,

            'roles' => $roles,

            'users' => $users,

            'permissions' => $permissions,

            'actions' => $actions,

            'statistics' => $statistics,

            'filters' => $validated,
        ]);
    }
}