<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Services\VisitCalculations;
use App\Services\VisitCompletionChecklist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('view-patient-records');

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sex' => ['nullable', 'in:Male,Female,Other'],
        ]);

        $search = trim($filters['search'] ?? '');
        $sex = $filters['sex'] ?? '';

        $patients = Patient::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('study_code', 'like', '%' . $search . '%')
                        ->orWhere('full_name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->when($sex !== '', function ($query) use ($sex) {
                $query->where('sex', $sex);
            })
            ->orderByDesc('patient_id')
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact(
            'patients',
            'search',
            'sex'
        ));
    }

    public function create(): View
    {
        abort_if(
            auth()->user()?->hasRole('Surveyor'),
            403
        );

        Gate::authorize('create-patients');

        return view('patients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create-patients');

        // Surveyor registration authorization.

        if ($request->user()->hasRole('Surveyor')) {

            abort_unless(
                $request->routeIs('surveyor.register.store'),
                403
            );

            Gate::authorize('view-survey-dashboard');
            Gate::authorize('view-assigned-patients');
        }

        // Validate patient registration information.

        $data = $request->validate([

            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'sex' => [
                'nullable',
                'in:Male,Female,Other',
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:150',
            ],

            'education_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'address' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'residence_type' => [
                'nullable',
                'in:Urban,Rural',
            ],

            'phone' => [
                'bail',
                'nullable',
                'string',
                'max:14',
                'regex:/\A(?:01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})\z/',
            ],

        ], [

            'phone.regex' =>
                __('patient_messages.invalid_phone'),

            'phone.max' =>
                __('patient_messages.phone_length'),

        ], [

            'full_name' =>
                __('patient_messages.full_name'),

            'phone' =>
                __('patient_messages.mobile_number'),

            'education_level' =>
                __('patient_messages.education_level'),

            'residence_type' =>
                __('patient_messages.residence'),
        ]);

        // Normalize Bangladesh mobile number.

        if (
            isset($data['phone']) &&
            str_starts_with($data['phone'], '01')
        ) {
            $data['phone'] = '+88' . $data['phone'];
        }

        // Generate unique eight-character study code.

        do {

            $studyCode = 'FL' . str_pad(
                (string) random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );

        } while (
            Patient::withTrashed()
                ->where('study_code', $studyCode)
                ->exists()
        );

        $data['study_code'] = $studyCode;

        // Create patient record.

        Patient::create($data);

        // Redirect Surveyor to the restricted dashboard.

        if ($request->user()->hasRole('Surveyor')) {

            return redirect()
                ->route('surveyor.dashboard')
                ->with(
                    'success',
                    __('patient_messages.patient_registered')
                );
        }

        // Redirect other authorized staff to patient list.

        return redirect()
            ->route('patients.index')
            ->with(
                'success',
                __('patient_messages.patient_registered')
            );
    }

    public function show(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        $visits = $patient->visits()
            ->get()
            ->keyBy('time_point');

        $visitIds = $visits
            ->pluck('visit_id')
            ->values();

        $latestRescheduleIds = DB::table('visit_reschedules')
            ->whereIn('visit_id', $visitIds)
            ->selectRaw('MAX(id)')
            ->groupBy('visit_id');

        $appointmentChanges = DB::table('visit_reschedules')
            ->whereIn('id', $latestRescheduleIds)
            ->get()
            ->keyBy('visit_id');

        return view('patients.show', compact(
            'patient',
            'visits',
            'appointmentChanges'
        ));
    }

    public function edit(Patient $patient): View
    {
        Gate::authorize('manage-patient-records');
        return view('patients.edit', compact('patient'));
    }

    public function update(
        Request $request,
        Patient $patient
    ): RedirectResponse {
        Gate::authorize('manage-patient-records');
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'sex' => ['nullable', 'in:Male,Female,Other'],
            'occupation' => ['nullable', 'string', 'max:150'],
            'education_level' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'email' => ['nullable', 'email', 'max:255'],
            'residence_type' => ['nullable', 'in:Urban,Rural'],
            'phone' => [
                'bail',
                'nullable',
                'string',
                'max:14',
                'regex:/\A(?:01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})\z/',
            ],
        ], [
            'phone.regex' =>
                __('patient_messages.invalid_phone'),
            'phone.max' =>
                __('patient_messages.phone_length'),
        ], [
            'full_name' => __('patient_messages.full_name'),
            'phone' => __('patient_messages.mobile_number'),
            'education_level' => __('patient_messages.education_level'),
            'residence_type' => __('patient_messages.residence'),
        ]);

        if (
            isset($data['phone']) &&
            str_starts_with($data['phone'], '01')
        ) {
            $data['phone'] = '+88' . $data['phone'];
        }

        // The patient code is not editable.
        $patient->update($data);

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', __('patient_messages.patient_updated'));
    }

    public function archived(): View
    {
        Gate::authorize('archive-patients');

        $patients = Patient::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(15);

        return view('patients.archived', compact('patients'));
    }

    public function restore(int $patient): RedirectResponse
    {
        Gate::authorize('archive-patients');

        $archivedPatient = Patient::onlyTrashed()
            ->findOrFail($patient);

        $archivedPatient->restore();

        return redirect()
            ->route('patients.archived')
            ->with('success', __('patient_messages.patient_restored'));
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        Gate::authorize('archive-patients');

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', __('patient_messages.patient_archived'));
    }

    public function storeVisit(
        Request $request,
        Patient $patient
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('schedule-visits');

        $data = $request->validate([
            'time_point' => [
                'required',
                'in:baseline,month_3,month_6,month_12',
            ],
            'due_date' => [
                'required',
                'date_format:Y-m-d',
            ],
        ]);

        $visit = $patient->visits()->firstOrCreate(
            ['time_point' => $data['time_point']],
            ['due_date' => $data['due_date']]
        );

        if (!$visit->wasRecentlyCreated) {
            return back()
                ->withErrors([
                    'time_point' =>
                        __('patient_messages.duplicate_visit'),
                ])
                ->withInput();
        }

        return redirect()
            ->route('patients.show', $patient)
            ->with('visit_success', __('patient_messages.visit_scheduled'));
    }

    public function editVitals(
        Patient $patient,
        int $visit
    ): View {
        $studyVisit = $patient->visits()
            ->with(['vitals', 'investigator'])
            ->findOrFail($visit);

        $calculations = VisitCalculations::forVisit(
            $patient,
            $studyVisit
        );

        $investigators = $this->investigatorQuery(
            $studyVisit->investigator_id
        )
            ->orderBy('name')
            ->get();

        $completionIssues = VisitCompletionChecklist::issues(
            $patient,
            $studyVisit
        );

        return view('patients.vitals', [
            'patient' => $patient,
            'studyVisit' => $studyVisit,
            'vitals' => $studyVisit->vitals,
            'calculations' => $calculations,
            'investigators' => $investigators,
            'completionIssues' => $completionIssues,
        ]);
    }

    public function updateVitals(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('record-visit-data');

        $studyVisit = $patient->visits()->findOrFail($visit);

        $data = $request->validate([
            'weight_kg' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999.99',
            ],
            'height_cm' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999.99',
            ],
            'waist_cm' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'gt:0',
                'max:999.99',
            ],
            'systolic_bp' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
            'diastolic_bp' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
            'heart_rate' => [
                'nullable',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $studyVisit->vitals()->updateOrCreate([], $data);

        return redirect()
            ->route('patients.visits.vitals.edit', [
                $patient,
                $studyVisit,
            ])
            ->with('success', __('patient_messages.vitals_saved'));
    }

    public function updateAssessment(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('record-visit-data');

        $studyVisit = $patient->visits()->findOrFail($visit);

        $allowedInvestigatorIds = $this->investigatorQuery(
            $studyVisit->investigator_id
        )->pluck('id')->all();

        $validated = $request->validateWithBag('assessment', [
            'assessment' => [
                'required',
                'array:assessment_date,investigator_id,has_ifg_or_diabetes',
            ],
            'assessment.assessment_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'assessment.investigator_id' => [
                'required',
                'integer',
                Rule::in($allowedInvestigatorIds),
            ],
            'assessment.has_ifg_or_diabetes' => [
                'present',
                'nullable',
                'boolean',
            ],
        ], [], [
            'assessment.assessment_date' => __('patient_messages.assessment_date'),
            'assessment.investigator_id' => __('patient_messages.investigator'),
            'assessment.has_ifg_or_diabetes' =>
                __('patient_messages.glycemic_status'),
        ]);

        $data = $validated['assessment'];

        $studyVisit->update([
            'assessment_date' => $data['assessment_date'],
            'investigator_id' => $data['investigator_id'],
            'has_ifg_or_diabetes' => $data['has_ifg_or_diabetes'],
        ]);

        return redirect()
            ->route('patients.visits.vitals.edit', [
                $patient,
                $studyVisit,
            ])
            ->with('success', __('patient_messages.assessment_saved'));
    }

    public function completeVisit(
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('complete-visits');

        $completed = DB::transaction(function () use ($patient, $visit): bool {
            $studyVisit = $patient->visits()
                ->whereKey($visit)
                ->lockForUpdate()
                ->firstOrFail();

            if ($studyVisit->visited_at !== null) {
                return false;
            }

            $issues = VisitCompletionChecklist::issues(
                $patient,
                $studyVisit
            );

            if ($issues !== []) {
                throw ValidationException::withMessages([
                    'visit_completion' => $issues,
                ]);
            }

            $studyVisit->visited_at = now();
            $studyVisit->save();

            return true;
        });

        return redirect()
            ->route('patients.visits.vitals.edit', [
                $patient,
                $visit,
            ])
            ->with(
                'success',
                $completed
                ? __('patient_messages.visit_completed')
                : __('patient_messages.visit_already_completed')
            );
    }

    private function investigatorQuery(
        ?int $currentInvestigatorId
    ): \Illuminate\Database\Eloquent\Builder {
        return User::query()
            ->with('role')
            ->where(function ($query) use ($currentInvestigatorId) {
                $query->where(function ($activeStaff) {
                    $activeStaff
                        ->where('is_active', true)
                        ->where('status', 'active')
                        ->whereHas('role', function ($roles) {
                            $roles->whereIn('name', ['Admin', 'Doctor']);
                        });
                });

                // Preserve the investigator assigned to an existing record.
                if ($currentInvestigatorId !== null) {
                    $query->orWhere('id', $currentInvestigatorId);
                }
            });
    }
}