<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role_id',
    'is_active',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // 1. User role

    public function role(): BelongsTo
    {
        return $this->belongsTo(
            Role::class,
            'role_id'
        );
    }

    public function hasRole(string $roleName): bool
    {
        return $this->role?->name === $roleName;
    }

    // 2. Account status

    public function isActive(): bool
    {
        return (bool) $this->is_active
            && $this->status === 'active';
    }

    // 3. Email verification and OTP

    public function hasCompletedEmailVerification(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function requiresLoginOtp(): bool
    {
        return $this->hasRole('Admin')
            || !$this->hasCompletedEmailVerification();
    }

    // 4. Password setup

    public function requiresPasswordSetup(): bool
    {
        return $this->password_set_at === null;
    }

    public function hasValidTemporaryPassword(): bool
    {
        return $this->requiresPasswordSetup()
            && $this->temporary_password_expires_at !== null
            && $this->temporary_password_expires_at->isFuture();
    }

    // 5. Individual user permissions

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'user_permissions',
            'user_id',
            'permission_id'
        )
        ->withPivot('allowed', 'granted_by')
        ->withTimestamps();
    }

    public function userPermissions(): HasMany
    {
        return $this->hasMany(
            UserPermission::class,
            'user_id'
        );
    }

    // 6. Assistant supervisor assignment

    public function supervisorAssignment(): HasOne
    {
        return $this->hasOne(
            SupervisorAssignment::class,
            'assistant_id'
        );
    }

    public function supervisedAssignments(): HasMany
    {
        return $this->hasMany(
            SupervisorAssignment::class,
            'supervisor_id'
        );
    }

    // 7. Assistants assigned to this supervisor

    public function assistants(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'supervisor_assignments',
            'supervisor_id',
            'assistant_id'
        )
        ->withPivot([
            'assigned_by',
            'assigned_at',
            'remarks',
        ])
        ->withTimestamps();
    }

    // 8. Permission audit history

    public function permissionAuditLogs(): HasMany
    {
        return $this->hasMany(
            PermissionAuditLog::class,
            'performed_by'
        );
    }

    // 9. Database attribute casting

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role_id' => 'integer',
            'is_active' => 'boolean',
            'approved_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password_set_at' => 'datetime',
            'temporary_password_expires_at' => 'datetime',
        ];
    }
}