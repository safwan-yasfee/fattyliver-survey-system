<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SupervisorAssignment;
use App\Services\PermissionAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SupervisorAssignmentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Supervisor Assignments
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        Gate::authorize('assign-supervisors');

        // Retrieve Assistant accounts.

        $assistants = User::query()
            ->with([
                'role',
                'supervisorAssignment.supervisor.role',
            ])
            ->whereHas('role', function ($query) {
                $query->where('name', 'Assistant');
            })
            ->orderBy('name')
            ->paginate(15);

        // Retrieve eligible supervisors.

        $supervisors = User::query()
            ->with('role')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', [
                    'Admin',
                    'Doctor',
                ]);
            })
            ->where('is_active', true)
            ->where('status', 'active')
            ->whereNotNull('password_set_at')
            ->orderBy('name')
            ->get();

        return view(
            'admin.supervisor-assignments.index',
            [
                'assistants' => $assistants,
                'supervisors' => $supervisors,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Assign or Change Supervisor
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $assistant,
        PermissionAuditService $audit
    ): RedirectResponse {

        Gate::authorize('assign-supervisors');

        abort_unless(
            $request->user()->hasRole('Admin'),
            403
        );

        // 1. Validate submitted information.

        $validated = $request->validate([

            'supervisor_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $assistant,
            $validated,
            $audit
        ) {

            // 2. Lock both accounts in ID order.

            $accounts = User::query()
                ->whereIn('id', [
                    $assistant->id,
                    $validated['supervisor_id'],
                ])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $account = $accounts->get(
                $assistant->id
            );

            $supervisor = $accounts->get(
                $validated['supervisor_id']
            );

            // 3. Validate Assistant account.

            abort_unless(
                $account &&
                $account->hasRole('Assistant'),
                403,
                'Only Assistant accounts can be assigned.'
            );

            if (!$account->isActive()) {

                throw ValidationException::withMessages([
                    'assistant' =>
                        'The Assistant account must be active.',
                ]);
            }

            // 4. Prevent self-assignment.

            if (
                (int) $account->id ===
                (int) $validated['supervisor_id']
            ) {

                throw ValidationException::withMessages([
                    'supervisor_id' =>
                        'A user cannot supervise themselves.',
                ]);
            }

            // 5. Validate supervisor eligibility.

            if (
                !$supervisor ||
                !$supervisor->isActive() ||
                $supervisor->requiresPasswordSetup() ||
                !in_array(
                    $supervisor->role?->name,
                    ['Admin', 'Doctor'],
                    true
                )
            ) {

                throw ValidationException::withMessages([
                    'supervisor_id' =>
                        'Select an eligible active Admin or Doctor.',
                ]);
            }

            // 6. Retrieve previous assignment.

            $existing = SupervisorAssignment::query()
                ->where('assistant_id', $account->id)
                ->first();

            $oldValues = $existing
                ? [
                    'supervisor_id' =>
                        $existing->supervisor_id,

                    'remarks' =>
                        $existing->remarks,
                ]
                : null;

            $remarks = $validated['remarks'] ?? null;

            // Skip unchanged assignments.

            if (
                $existing &&
                (int) $existing->supervisor_id ===
                    (int) $supervisor->id &&
                $existing->remarks === $remarks
            ) {
                return;
            }

            // 7. Create or update assignment.

            SupervisorAssignment::updateOrCreate(
                [
                    'assistant_id' => $account->id,
                ],
                [
                    'supervisor_id' => $supervisor->id,

                    'assigned_by' =>
                        $request->user()->id,

                    'assigned_at' => now(),

                    'remarks' => $remarks,
                ]
            );

            // 8. Record audit history.

            $audit->record(
                request: $request,

                action: $existing
                    ? 'supervisor_changed'
                    : 'supervisor_assigned',

                targetUserId: $account->id,

                targetRoleId: $account->role_id,

                oldValues: $oldValues,

                newValues: [
                    'supervisor_id' => $supervisor->id,
                    'remarks' => $remarks,
                ]
            );
        }, 3);

        return back()->with(
            'success',
            'Supervisor assignment saved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Supervisor Assignment
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        User $assistant,
        PermissionAuditService $audit
    ): RedirectResponse {

        Gate::authorize('assign-supervisors');

        abort_unless(
            $request->user()->hasRole('Admin'),
            403
        );

        DB::transaction(function () use (
            $request,
            $assistant,
            $audit
        ) {

            $account = User::query()
                ->lockForUpdate()
                ->findOrFail($assistant->id);

            abort_unless(
                $account->hasRole('Assistant'),
                403
            );

            $assignment = SupervisorAssignment::query()
                ->where('assistant_id', $account->id)
                ->firstOrFail();

            $oldValues = [
                'supervisor_id' =>
                    $assignment->supervisor_id,

                'remarks' =>
                    $assignment->remarks,
            ];

            $assignment->delete();

            $audit->record(
                request: $request,

                action: 'supervisor_removed',

                targetUserId: $account->id,

                targetRoleId: $account->role_id,

                oldValues: $oldValues,

                newValues: [
                    'supervisor_id' => null,
                ]
            );
        }, 3);

        return back()->with(
            'success',
            'Supervisor assignment removed successfully.'
        );
    }
}