<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\VisitVital;
use App\Models\LabResult;
use App\Models\FibrosisScore;
use App\Observers\StudyAuditObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Role and account verification
        $allowed = static function (User $user, array $roles): bool {
            $role = strtolower(
                trim((string) $user->role?->name)
            );

            return (int) $user->is_active === 1
                && $user->status === 'active'
                && in_array($role, $roles, true);
        };

        // 1. View patient records
        Gate::define(
            'view-patient-records',
            fn (User $user): bool => $allowed(
                $user,
                ['admin', 'doctor', 'assistant']
            )
        );

        // 2. Manage patient records
        Gate::define(
            'manage-patient-records',
            fn (User $user): bool => $allowed(
                $user,
                ['admin']
            )
        );

        // 3. Archive and restore patients
        Gate::define(
            'archive-patients',
            fn (User $user): bool => $allowed(
                $user,
                ['admin', 'assistant']
            )
        );

        // 4. Manage users
        Gate::define(
            'manage-users',
            fn (User $user): bool => $allowed(
                $user,
                ['admin']
            )
        );

        // 5. Review patient eligibility
        Gate::define(
            'review-patient-eligibility',
            fn (User $user): bool => $allowed(
                $user,
                ['admin', 'doctor']
            )
        );

        // 6. Record patient consent
        Gate::define(
            'record-patient-consent',
            fn (User $user): bool => $allowed(
                $user,
                ['admin', 'doctor']
            )
        );

        // 7. Write doctor suggestions
        Gate::define(
            'write-doctor-suggestion',
            fn (User $user): bool => $allowed(
                $user,
                ['doctor']
            )
        );

        // 8. View audit logs
        Gate::define(
            'view-audit-logs',
            fn (User $user): bool => $allowed(
                $user,
                ['admin']
            )
        );

        // Register Audit Observer
        $auditedModels = [
            User::class,
            Patient::class,
            Visit::class,
            VisitVital::class,
            LabResult::class,
            FibrosisScore::class,
        ];

        foreach ($auditedModels as $model) {
            $model::observe(StudyAuditObserver::class);
        }
    }
}