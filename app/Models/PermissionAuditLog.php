<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermissionAuditLog extends Model
{
    protected $fillable = [
        'performed_by',
        'target_user_id',
        'target_role_id',
        'permission_id',
        'action',
        'old_values',
        'new_values',
        'ip_address',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'performed_by'
        );
    }

    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'target_user_id'
        );
    }

    public function targetRole(): BelongsTo
    {
        return $this->belongsTo(
            Role::class,
            'target_role_id'
        );
    }

    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }
}