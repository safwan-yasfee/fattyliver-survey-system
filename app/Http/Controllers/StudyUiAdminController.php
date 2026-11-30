<?php

namespace App\Http\Controllers;

use App\Models\ConsentVersion;
use App\Models\Role;
use App\Models\StudyAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudyUiAdminController extends Controller
{
    public function users(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($data['search'] ?? '');

        $users = User::with('role')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $roles = Role::whereIn('name', ['Doctor', 'Assistant'])
            ->orderBy('name')
            ->get();

        return view(
            'study-ui.users',
            compact('users', 'roles', 'search')
        );
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
                    ->whereIn('name', ['Doctor', 'Assistant']),
            ],
        ]);

        DB::transaction(function () use ($request, $user, $data) {
            $locked = User::with('role')
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $locked->id === $request->user()->id
                || ! in_array(
                    $locked->role?->name,
                    ['Doctor', 'Assistant'],
                    true
                ),
                403
            );

            $locked->name = $data['name'];
            $locked->role_id = $data['role_id'];
            $locked->save();
        });

        return back()->with('success', 'User details updated.');
    }

    public function status(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['active', 'suspended']),
            ],
        ]);

        DB::transaction(function () use ($request, $user, $data) {
            $locked = User::with('role')
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $locked->id === $request->user()->id
                || ! in_array(
                    $locked->role?->name,
                    ['Doctor', 'Assistant'],
                    true
                ),
                403
            );

            if (! in_array(
                $locked->status,
                ['active', 'suspended'],
                true
            )) {
                throw ValidationException::withMessages([
                    'status' =>
                        'Pending accounts must complete password setup and approval first.',
                ]);
            }

            $locked->status = $data['status'];
            $locked->is_active = $data['status'] === 'active';
            $locked->save();
        });

        return back()->with('success', 'Account status updated.');
    }

    public function audit(Request $request)
    {
        $filters = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'action' => [
                'nullable',
                Rule::in(['Create', 'Update', 'Delete', 'Login']),
            ],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('from')
                    ? ['after_or_equal:from']
                    : []),
            ],
        ]);

        $query = StudyAuditLog::with('user');

        foreach (['user_id', 'action'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (! empty($filters['from'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $filters['from']
            );
        }

        if (! empty($filters['to'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $filters['to']
            );
        }

        $logs = $query->latest('id')
            ->paginate(25)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);

        return view(
            'study-ui.audit',
            compact('logs', 'users', 'filters')
        );
    }

    public function consentText()
    {
        $versions = ConsentVersion::orderByDesc('id')->get();

        return view(
            'study-ui.consent-text',
            compact('versions')
        );
    }

    public function saveConsentText(
        Request $request,
        ConsentVersion $version
    ) {
        $data = $request->validate([
            'body_en' => ['required', 'string', 'max:100000'],
            'body_bn' => ['required', 'string', 'max:100000'],
        ]);

        DB::transaction(function () use ($version, $data) {
            $locked = ConsentVersion::whereKey($version->id)
                ->lockForUpdate()
                ->firstOrFail();

            $used = DB::table('consents')
                ->where('consent_version_id', $locked->id)
                ->exists();

            if ($used) {
                throw ValidationException::withMessages([
                    'body_en' =>
                        'A used version cannot be changed. Create a new version.',
                ]);
            }

            $locked->body_en = $data['body_en'];
            $locked->body_bn = $data['body_bn'];
            $locked->save();
        });

        return back()->with(
            'success',
            'Approved consent text saved.'
        );
    }
}