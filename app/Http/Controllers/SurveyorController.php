<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class SurveyorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Administrator Assignment Page
    |--------------------------------------------------------------------------
    */

    public function assignments(Request $request)
    {
        $this->authorizeAdmin($request);

        $patients = Patient::query()
            ->select([
                'patient_id',
                'study_code',
                'full_name',
            ])
            ->orderBy('patient_id')
            ->paginate(15);

        $surveyors = User::query()
            ->whereHas('role', function ($query) {
                $query->where('name', 'Surveyor');
            })
            ->where('is_active', true)
            ->where('status', 'active')
            ->whereNotNull('password_set_at')
            ->orderBy('name')
            ->get(['id', 'name']);

        $assignments = DB::table(
            'surveyor_patient_assignments as a'
        )
            ->join(
                'users as u',
                'a.surveyor_id',
                '=',
                'u.id'
            )
            ->whereIn(
                'a.patient_id',
                $patients->pluck('patient_id')
            )
            ->whereNull('a.revoked_at')
            ->select([
                'a.patient_id',
                'a.surveyor_id',
                'u.name as surveyor_name',
            ])
            ->get()
            ->keyBy('patient_id');

        return response()
            ->view('surveyor.index', [
                'mode' => 'admin',
                'patients' => $patients,
                'surveyors' => $surveyors,
                'assignments' => $assignments,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Assign or Reassign Patient
    |--------------------------------------------------------------------------
    */

    public function assign(
        Request $request,
        Patient $patient
    ) {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'surveyor_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ]);

        DB::transaction(function () use ($request, $patient, $data) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->getKey());

            $surveyor = User::query()
                ->lockForUpdate()
                ->findOrFail($data['surveyor_id']);

            if (
                !$surveyor->hasRole('Surveyor') ||
                !$surveyor->isActive() ||
                $surveyor->requiresPasswordSetup()
            ) {
                throw ValidationException::withMessages([
                    'surveyor_id' =>
                        'Select an eligible active Surveyor.',
                ]);
            }

            $existing = DB::table(
                'surveyor_patient_assignments'
            )->where(
                    'patient_id',
                    $patient->getKey()
                )->first();

            $values = [
                'surveyor_id' => $surveyor->id,

                'assigned_by' =>
                    $request->user()->id,

                'assigned_at' => now(),

                'revoked_at' => null,

                'updated_at' => now(),
            ];

            if ($existing) {

                DB::table('surveyor_patient_assignments')
                    ->where('id', $existing->id)
                    ->update($values);

            } else {

                DB::table('surveyor_patient_assignments')
                    ->insert(array_merge($values, [
                        'patient_id' =>
                            $patient->getKey(),

                        'created_at' => now(),
                    ]));
            }

            StudyAudit::activity(
                'surveyor_assigned',
                'Patient',
                (string) $patient->getKey(),
                ['surveyor_id', 'assigned_by']
            );

        }, 3);

        return back()->with(
            'success',
            'Patient assignment saved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Revoke Patient Assignment
    |--------------------------------------------------------------------------
    */

    public function revoke(
        Request $request,
        Patient $patient
    ) {
        $this->authorizeAdmin($request);

        DB::transaction(function () use ($patient) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->getKey());

            $updated = DB::table(
                'surveyor_patient_assignments'
            )
                ->where(
                    'patient_id',
                    $patient->getKey()
                )
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'updated_at' => now(),
                ]);

            abort_unless($updated, 404);

            StudyAudit::activity(
                'surveyor_assignment_revoked',
                'Patient',
                (string) $patient->getKey(),
                ['revoked_at']
            );

        }, 3);

        return back()->with(
            'success',
            'Patient assignment removed.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Surveyor Dashboard
    |--------------------------------------------------------------------------
    */

    public function dashboard(Request $request)
    {
        Gate::authorize('view-survey-dashboard');
        Gate::authorize('view-assigned-patients');

        $userId = $request->user()->id;

        $patients = Patient::query()
            ->join(
                'surveyor_patient_assignments as a',
                'patients.patient_id',
                '=',
                'a.patient_id'
            )
            ->where('a.surveyor_id', $userId)
            ->whereNull('a.revoked_at')
            ->select([
                'patients.patient_id',
                'patients.study_code',
                'a.assigned_at',
            ])
            ->orderBy('patients.patient_id')
            ->paginate(15);

        $submissions = DB::table('survey_submissions')
            ->where('surveyor_id', $userId)
            ->count();

        return response()
            ->view('surveyor.index', [
                'mode' => 'surveyor',
                'patients' => $patients,
                'submissions' => $submissions,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Survey Collection Form
    |--------------------------------------------------------------------------
    */
    public function registrationForm(Request $request)
    {
        abort_unless(
            $request->user()?->hasRole('Surveyor'),
            403
        );

        Gate::authorize('view-survey-dashboard');
        Gate::authorize('view-assigned-patients');
        Gate::authorize('create-patients');

        return response()
            ->view('surveyor.index', [
                'mode' => 'registration',
            ])
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }

    public function show(
        Request $request,
        Patient $patient
    ) {
        Gate::authorize('view-assigned-patients');
        Gate::authorize('collect-survey-data');

        $this->ensureAssigned(
            $request,
            $patient
        );

        $consent = $patient->latestConsent()
            ->first();

        $canCollect = $consent
            && $consent->signed_at !== null
            && $consent->withdrawn_at === null;

        return response()
            ->view('surveyor.index', [
                'mode' => 'form',
                'patient' => $patient,
                'canCollect' => $canCollect,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Survey
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Patient $patient
    ) {
        Gate::authorize('view-assigned-patients');
        Gate::authorize('collect-survey-data');
        Gate::authorize('submit-survey-data');

        $this->ensureAssigned(
            $request,
            $patient
        );

        $data = $request->validate([
            'survey_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'physical_activity' => [
                'required',
                'string',
                'max:2000',
            ],

            'dietary_habits' => [
                'required',
                'string',
                'max:2000',
            ],

            'smoking_history' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($request, $patient, $data) {

            $patient = Patient::query()
                ->lockForUpdate()
                ->findOrFail($patient->getKey());

            $this->ensureAssigned(
                $request,
                $patient
            );

            $consent = $patient->latestConsent()
                ->first();

            if (
                !$consent ||
                $consent->signed_at === null ||
                $consent->withdrawn_at !== null
            ) {
                throw ValidationException::withMessages([
                    'survey' =>
                        'Active patient consent is required.',
                ]);
            }

            if (
                $patient->date_of_birth &&
                $data['survey_date'] <
                $patient->date_of_birth->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'survey_date' =>
                        'Survey date cannot precede birth date.',
                ]);
            }

            // Encrypt sensitive survey responses.

            foreach ([
                'physical_activity',
                'dietary_habits',
                'smoking_history',
                'remarks',
            ] as $field) {

                $data[$field] = isset($data[$field])
                    ? Crypt::encryptString($data[$field])
                    : null;
            }

            $id = DB::table('survey_submissions')
                ->insertGetId(array_merge($data, [

                    'patient_id' =>
                        $patient->getKey(),

                    'surveyor_id' =>
                        $request->user()->id,

                    'submitted_at' => now(),

                    'created_at' => now(),

                    'updated_at' => now(),
                ]));

            StudyAudit::activity(
                'survey_submitted',
                'SurveySubmission',
                (string) $id,
                array_keys($data)
            );

        }, 3);

        return redirect()
            ->route('surveyor.dashboard')
            ->with(
                'success',
                'Survey submitted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Reviews Submitted Surveys
    |--------------------------------------------------------------------------
    */

    public function submissions(Request $request)
    {
        $this->authorizeAdmin($request);

        $submissions = DB::table('survey_submissions as s')
            ->join(
                'patients as p',
                's.patient_id',
                '=',
                'p.patient_id'
            )
            ->join(
                'users as u',
                's.surveyor_id',
                '=',
                'u.id'
            )
            ->whereNull('p.deleted_at')
            ->select([
                's.*',
                'p.study_code',
                'u.name as surveyor_name',
            ])
            ->orderByDesc('s.id')
            ->paginate(15);

        foreach ($submissions as $submission) {

            foreach ([
                'physical_activity',
                'dietary_habits',
                'smoking_history',
                'remarks',
            ] as $field) {

                $submission->{$field} =
                    $submission->{$field} !== null
                    ? Crypt::decryptString(
                        $submission->{$field}
                    )
                    : null;
            }
        }

        return response()
            ->view('surveyor.index', [
                'mode' => 'review',
                'submissions' => $submissions,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization Helpers
    |--------------------------------------------------------------------------
    */

    private function authorizeAdmin(
        Request $request
    ): void {

        abort_unless(
            $request->user()?->hasRole('Admin'),
            403
        );

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('manage-users');
    }

    private function ensureAssigned(
        Request $request,
        Patient $patient
    ): void {

        abort_unless(
            $request->user()?->hasRole('Surveyor'),
            403
        );

        $assigned = DB::table(
            'surveyor_patient_assignments'
        )
            ->where(
                'patient_id',
                $patient->getKey()
            )
            ->where(
                'surveyor_id',
                $request->user()->id
            )
            ->whereNull('revoked_at')
            ->exists();

        abort_unless($assigned, 404);
    }
}