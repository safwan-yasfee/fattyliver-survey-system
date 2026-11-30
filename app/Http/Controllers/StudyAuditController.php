<?php

namespace App\Http\Controllers;

use App\Models\StudyAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class StudyAuditController extends Controller
{
    public function index(Request $request): Response
    {
        // Admin-only access
        Gate::authorize('view-audit-logs');

        // Validate filters
        $filters = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'action' => ['nullable', 'string', 'max:20'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:from',
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = StudyAuditLog::query()
            ->with('user:id,name');

        // Filter by user
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Filter by action
        if (!empty($filters['action'])) {
            $query->whereRaw(
                'LOWER(action) = ?',
                [strtolower($filters['action'])]
            );
        }

        // Filter by date
        if (!empty($filters['from'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $filters['from']
            );
        }

        if (!empty($filters['to'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $filters['to']
            );
        }

        // Search records
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);

            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('subject_type', 'like', "%{$search}%")
                    ->orWhere('subject_id', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Paginated audit records
        $logs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        // User filter options
        $users = User::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // Audit statistics
        $statistics = [
            'total' => StudyAuditLog::count(),

            'today' => StudyAuditLog::whereDate(
                'created_at',
                today()
            )->count(),

            'creates' => StudyAuditLog::whereRaw(
                'LOWER(action) = ?',
                ['create']
            )->count(),

            'updates' => StudyAuditLog::whereRaw(
                'LOWER(action) = ?',
                ['update']
            )->count(),
        ];

        // Available audit actions
        $actions = StudyAuditLog::query()
            ->selectRaw('LOWER(action) AS normalized_action')
            ->distinct()
            ->orderBy('normalized_action')
            ->pluck('normalized_action');

        return response()
            ->view('components.study-ui.audit', [
                'logs' => $logs,
                'users' => $users,
                'filters' => $filters,
                'statistics' => $statistics,
                'actions' => $actions,
            ])
            ->header('Cache-Control', 'private, no-store');
    }
}