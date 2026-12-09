<?php

namespace App\Services;

use App\Models\PermissionAuditLog;
use Illuminate\Http\Request;

class PermissionAuditService
{
    public function record(
        Request $request,
        string $action,
        ?int $targetUserId = null,
        ?int $targetRoleId = null,
        ?int $permissionId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $remarks = null
    ): PermissionAuditLog {

        return PermissionAuditLog::create([

            'performed_by' => $request->user()->id,

            'target_user_id' => $targetUserId,

            'target_role_id' => $targetRoleId,

            'permission_id' => $permissionId,

            'action' => $action,

            'old_values' => $oldValues,

            'new_values' => $newValues,

            'ip_address' => $request->ip(),

            'remarks' => $remarks,
        ]);
    }
}