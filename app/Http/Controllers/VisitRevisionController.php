<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\VisitRevision;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VisitRevisionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Supported clinical correction fields
    |--------------------------------------------------------------------------
    */

    private const FIELDS = [

        'weight_kg' => 'Weight (kg)',

        'height_cm' => 'Height (cm)',

        'waist_cm' => 'Waist circumference (cm)',

        'systolic_bp' => 'Systolic blood pressure',

        'diastolic_bp' => 'Diastolic blood pressure',

        'heart_rate' => 'Heart rate',

    ];

    /*
    |--------------------------------------------------------------------------
    | Revision history page
    |--------------------------------------------------------------------------
    */

    public function index(
        Patient $patient,
        int $visit
    ): Response {

        $this->authorizeReviewer();

        $studyVisit = $patient->visits()

            ->with('vitals')

            ->findOrFail($visit);

        $revisions = VisitRevision::query()

            ->where(
                'visit_id',
                $studyVisit->visit_id
            )

            ->with([

                'requester:id,name',

                'approver:id,name',

                'appliedBy:id,name',

            ])

            ->orderByDesc('id')

            ->paginate(15);

        $fields = self::FIELDS;

        return response()

            ->view(

                'patients.revisions',

                compact(

                    'patient',

                    'studyVisit',

                    'revisions',

                    'fields'

                )

            )

            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Doctor submits a correction request
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('write-doctor-suggestion');

        $data = $request->validate([

            'field' => [

                'required',

                Rule::in(
                    array_keys(self::FIELDS)
                ),

            ],

            'corrected_value' => [

                'required',

                'numeric',

            ],

            'correction_reason' => [

                'required',

                'string',

                'min:10',

                'max:2000',

            ],

        ]);

        $field = $data['field'];

        $correctedValue = $this->normalizeValue(

            $field,

            $data['corrected_value']

        );

        DB::transaction(function () use ($patient, $visit, $request, $data, $field, $correctedValue) {

            /*
             * Lock the patient and completed visit.
             */

            $studyVisit = $this->lockVisit(

                $patient,

                $visit

            );

            /*
             * Only existing vital records can be corrected.
             */

            $vitals = $studyVisit->vitals()

                ->lockForUpdate()

                ->firstOrFail();

            $previousValue =
                $vitals->getRawOriginal($field);

            if (

                $previousValue !== null

                && $this->normalizeValue(

                    $field,

                    $previousValue

                ) === $correctedValue

            ) {

                $this->fail(

                    'The proposed value is identical to the current recorded value.'

                );

            }

            /*
             * Prevent overlapping pending corrections.
             */

            $existingRequests = VisitRevision::query()

                ->where(
                    'visit_id',
                    $studyVisit->visit_id
                )

                ->where(
                    'subject_type',
                    'VisitVital'
                )

                ->where(
                    'subject_id',
                    (string) $vitals->getKey()
                )

                ->whereIn('status', [

                    VisitRevision::STATUS_PENDING,

                    VisitRevision::STATUS_APPROVED,

                ])

                ->get();

            foreach ($existingRequests as $existing) {

                if (

                    in_array(

                        $field,

                        $existing->changed_fields ?? [],

                        true

                    )

                ) {

                    $this->fail(

                        'A correction request is already awaiting review for this field.'

                    );

                }

            }

            /*
             * Store encrypted clinical revision data.
             */

            $revision = new VisitRevision();

            $revision->visit_id =
                $studyVisit->visit_id;

            $revision->subject_type =
                'VisitVital';

            $revision->subject_id =
                (string) $vitals->getKey();

            $revision->changed_fields = [
                $field,
            ];

            $revision->previous_values = [

                $field => $previousValue,

            ];

            $revision->corrected_values = [

                $field => $correctedValue,

            ];

            $revision->correction_reason =
                $data['correction_reason'];

            $revision->requested_by =
                $request->user()->id;

            $revision->status =
                VisitRevision::STATUS_PENDING;

            $revision->save();

            /*
             * General audit contains metadata only.
             */

            StudyAudit::activity(

                'revision_requested',

                'VisitRevision',

                (string) $revision->id,

                [$field]

            );

        });

        return redirect()

            ->route(

                'patients.visits.revisions.index',

                [$patient, $visit]

            )

            ->with(

                'success',

                $this->message(

                    'Correction request submitted successfully.',

                    'সংশোধনের আবেদন সফলভাবে জমা হয়েছে।'

                )

            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator approves and applies the correction
    |--------------------------------------------------------------------------
    */

    public function approve(
        Request $request,
        Patient $patient,
        int $visit,
        int $revision
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('approve-visit-revisions');

        $request->validate([

            'confirm_approval' => [

                'required',

                'accepted',

            ],

        ]);

        DB::transaction(function () use ($request, $patient, $visit, $revision) {

            $studyVisit = $this->lockVisit(

                $patient,

                $visit

            );

            $record = VisitRevision::query()

                ->where(
                    'visit_id',
                    $studyVisit->visit_id
                )

                ->lockForUpdate()

                ->findOrFail($revision);

            /*
             * Requests can only be applied once.
             */

            if (!$record->isPending()) {

                $this->fail(

                    'This correction request has already been processed.'

                );

            }

            /*
             * Separation of responsibilities.
             */

            if (

                (int) $record->requested_by

                ===

                (int) $request->user()->id

            ) {

                $this->fail(

                    'You cannot approve your own correction request.'

                );

            }

            /*
             * Only the approved clinical record type
             * is permitted.
             */

            if ($record->subject_type !== 'VisitVital') {

                $this->fail(

                    'Unsupported clinical correction type.'

                );

            }

            $fields = $record->changed_fields;

            $previousValues = $record->previous_values;

            $correctedValues = $record->corrected_values;

            if (

                !is_array($fields)

                || count($fields) !== 1

                || !is_array($previousValues)

                || !is_array($correctedValues)

            ) {

                $this->fail(

                    'Invalid correction request structure.'

                );

            }

            $field = $fields[0];

            if (

                !is_string($field)

                || !array_key_exists(

                    $field,

                    self::FIELDS

                )

                || !array_key_exists(

                    $field,

                    $previousValues

                )

                || !array_key_exists(

                    $field,

                    $correctedValues

                )

            ) {

                $this->fail(

                    'Invalid correction field.'

                );

            }

            /*
             * Verify that the target record still belongs
             * to this completed visit.
             */

            $vitals = $studyVisit->vitals()

                ->lockForUpdate()

                ->firstOrFail();

            if (

                (string) $vitals->getKey()

                !==

                (string) $record->subject_id

            ) {

                $this->fail(

                    'The original clinical record is no longer available.'

                );

            }

            /*
             * Detect changes since the request was created.
             */

            $currentValue =
                $vitals->getRawOriginal($field);

            $originalValue =
                $previousValues[$field];

            $currentNormalized =
                $currentValue === null

                ? null

                : $this->normalizeValue(

                    $field,

                    $currentValue

                );

            $originalNormalized =
                $originalValue === null

                ? null

                : $this->normalizeValue(

                    $field,

                    $originalValue

                );

            if (

                $currentNormalized

                !==

                $originalNormalized

            ) {

                $this->fail(

                    'The clinical value has changed since this request was submitted. A new correction request is required.'

                );

            }

            /*
             * Revalidate the proposed clinical value.
             */

            $correctedValue = $this->normalizeValue(

                $field,

                $correctedValues[$field]

            );

            if ($correctedValue === $currentNormalized) {

                $this->fail(

                    'The requested correction no longer changes the recorded value.'

                );

            }

            /*
             * Apply only the explicitly approved field.
             *
             * The existing StudyAuditObserver will record
             * the model update.
             */

            $vitals->setAttribute(

                $field,

                $correctedValue

            );

            $vitals->save();

            /*
             * Complete approval and application in the
             * same database transaction.
             */

            $record->approved_by =
                $request->user()->id;

            $record->applied_by =
                $request->user()->id;

            $record->approved_at = now();

            $record->applied_at = now();

            $record->status =
                VisitRevision::STATUS_APPLIED;

            $record->save();

            StudyAudit::activity(

                'revision_applied',

                'VisitRevision',

                (string) $record->id,

                [$field]

            );

        });

        return redirect()

            ->route(

                'patients.visits.revisions.index',

                [$patient, $visit]

            )

            ->with(

                'success',

                $this->message(

                    'Correction approved and applied successfully.',

                    'সংশোধন অনুমোদন ও সফলভাবে প্রয়োগ করা হয়েছে।'

                )

            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator rejects a correction request
    |--------------------------------------------------------------------------
    */

    public function reject(
        Request $request,
        Patient $patient,
        int $visit,
        int $revision
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('approve-visit-revisions');

        $data = $request->validate([

            'rejection_reason' => [

                'required',

                'string',

                'min:10',

                'max:2000',

            ],

        ]);

        DB::transaction(function () use ($request, $patient, $visit, $revision, $data) {

            $studyVisit = $this->lockVisit(

                $patient,

                $visit

            );

            $record = VisitRevision::query()

                ->where(
                    'visit_id',
                    $studyVisit->visit_id
                )

                ->lockForUpdate()

                ->findOrFail($revision);

            if (!$record->isPending()) {

                $this->fail(

                    'Only pending correction requests can be rejected.'

                );

            }

            if (

                (int) $record->requested_by

                ===

                (int) $request->user()->id

            ) {

                $this->fail(

                    'You cannot review your own correction request.'

                );

            }

            $record->status =
                VisitRevision::STATUS_REJECTED;

            $record->rejection_reason =
                $data['rejection_reason'];

            $record->save();

            StudyAudit::activity(

                'revision_rejected',

                'VisitRevision',

                (string) $record->id,

                $record->changed_fields ?? []

            );

        });

        return redirect()

            ->route(

                'patients.visits.revisions.index',

                [$patient, $visit]

            )

            ->with(

                'success',

                $this->message(

                    'Correction request rejected.',

                    'সংশোধনের আবেদন প্রত্যাখ্যান করা হয়েছে।'

                )

            );
    }

    /*
    |--------------------------------------------------------------------------
    | Revision history authorization
    |--------------------------------------------------------------------------
    */

    private function authorizeReviewer(): void
    {
        Gate::authorize('view-patient-records');

        abort_unless(
            (
                Gate::allows('manage-patient-records')
                && Gate::allows('approve-visit-revisions')
            )
            || Gate::allows('write-doctor-suggestion'),
            403
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Lock active patient and completed clinical visit
    |--------------------------------------------------------------------------
    */

    private function lockVisit(
        Patient $patient,
        int $visit
    ): Visit {

        $activePatient = Patient::query()

            ->whereKey($patient->getKey())

            ->lockForUpdate()

            ->firstOrFail();

        $studyVisit = $activePatient->visits()

            ->whereKey($visit)

            ->lockForUpdate()

            ->firstOrFail();

        if ($studyVisit->visited_at === null) {

            $this->fail(

                'The revision process is only available for completed visits.'

            );

        }

        return $studyVisit;
    }

    /*
    |--------------------------------------------------------------------------
    | Validate and normalize clinical values
    |--------------------------------------------------------------------------
    */

    private function normalizeValue(
        string $field,
        mixed $value
    ): string {

        $rules = match ($field) {

            'weight_kg',

            'height_cm',

            'waist_cm' => [

                    'required',

                    'numeric',

                    'decimal:0,2',

                    'gt:0',

                    'max:999.99',

                ],

            'systolic_bp',

            'diastolic_bp',

            'heart_rate' => [

                    'required',

                    'integer',

                    'min:1',

                    'max:65535',

                ],

            default => throw
                ValidationException::withMessages([

                    'field' =>
                        'Unsupported correction field.',

                ]),

        };

        $validator = Validator::make(

            ['corrected_value' => $value],

            ['corrected_value' => $rules]

        );

        $validated = $validator->validate();

        return in_array(

            $field,

            [

                'weight_kg',

                'height_cm',

                'waist_cm',

            ],

            true

        )

            ? number_format(

                (float) $validated['corrected_value'],

                2,

                '.',

                ''

            )

            : (string) (int) $validated['corrected_value'];
    }

    /*
    |--------------------------------------------------------------------------
    | Bilingual success messages
    |--------------------------------------------------------------------------
    */

    private function message(
        string $english,
        string $bangla
    ): string {

        return app()->getLocale() === 'bn'

            ? $bangla

            : $english;
    }

    /*
    |--------------------------------------------------------------------------
    | Validation failure
    |--------------------------------------------------------------------------
    */

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([

            'revision' => $message,

        ]);
    }
}