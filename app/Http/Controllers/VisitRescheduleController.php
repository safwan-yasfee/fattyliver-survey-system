<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Services\StudyMonitoringData;
use App\Support\StudyAudit;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class VisitRescheduleController extends Controller
{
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
    | View Appointment and Rescheduling History
    |--------------------------------------------------------------------------
    */

    public function edit(
        Patient $patient,
        int $visit
    ): Response {

        Gate::authorize('view-patient-records');

        $studyVisit = $patient->visits()
            ->findOrFail($visit);

        $latest = DB::table('visit_reschedules')
            ->where('visit_id', $studyVisit->getKey())
            ->orderByDesc('id')
            ->first();

        $currentAppointmentDate =
            $latest?->appointment_date
            ?? $studyVisit->due_date?->format('Y-m-d');

        $history = DB::table('visit_reschedules as r')
            ->leftJoin(
                'users as u',
                'r.changed_by',
                '=',
                'u.id'
            )
            ->where(
                'r.visit_id',
                $studyVisit->getKey()
            )
            ->select([
                'r.*',
                'u.name as changed_by_name',
            ])
            ->orderByDesc('r.id')
            ->paginate(10);

        return response()
            ->view('patients.reschedule-visit', [

                'patient' => $patient,

                'studyVisit' => $studyVisit,

                'currentAppointmentDate' =>
                    $currentAppointmentDate,

                'latestHistoryId' =>
                    (int) ($latest?->id ?? 0),

                'history' => $history,

                'today' => StudyMonitoringData::today(),

            ])
            ->header(
                'Cache-Control',
                'private, no-store'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Appointment Schedule
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Patient $patient,
        int $visit
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | Clinical Authorization
        |--------------------------------------------------------------------------
        */

        Gate::authorize('view-patient-records');
        Gate::authorize('reschedule-visits');

        /*
        |--------------------------------------------------------------------------
        | Validate Rescheduling Request
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'appointment_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' .
                    StudyMonitoringData::today()->toDateString(),
            ],

            'reason' => [
                'required',
                'string',
                'max:2000',
            ],

            'latest_history_id' => [
                'required',
                'integer',
                'min:0',
            ],

        ], [], [

            'appointment_date' => $this->message(
                'new appointment date',
                'নতুন অ্যাপয়েন্টমেন্টের তারিখ'
            ),

            'reason' => $this->message(
                'rescheduling reason',
                'সময়সূচি পরিবর্তনের কারণ'
            ),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Process Appointment Change Safely
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $request,
            $patient,
            $visit,
            $data
        ) {

            // Ensure the patient has not been archived.

            $activePatient = Patient::query()
                ->whereKey($patient->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Verify the patient–visit relationship.

            $studyVisit = $activePatient->visits()
                ->whereKey($visit)
                ->lockForUpdate()
                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | Prevent Rescheduling Completed Visits
            |--------------------------------------------------------------------------
            */

            if ($studyVisit->visited_at !== null) {

                throw ValidationException::withMessages([

                    'appointment_date' => $this->message(
                        'A completed visit cannot be rescheduled.',
                        'সম্পন্ন ভিজিটের সময়সূচি পরিবর্তন করা যাবে না।'
                    ),

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Retrieve Latest Appointment History
            |--------------------------------------------------------------------------
            */

            $latest = DB::table('visit_reschedules')
                ->where(
                    'visit_id',
                    $studyVisit->getKey()
                )
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $latestId = (int) ($latest?->id ?? 0);

            /*
            |--------------------------------------------------------------------------
            | Prevent Concurrent Appointment Overwrites
            |--------------------------------------------------------------------------
            */

            if (
                $latestId !==
                (int) $data['latest_history_id']
            ) {

                throw ValidationException::withMessages([

                    'appointment_date' => $this->message(
                        'The appointment has already changed. Reload the page before continuing.',
                        'অ্যাপয়েন্টমেন্টের সময়সূচি ইতোমধ্যে পরিবর্তন হয়েছে। পুনরায় চেষ্টা করার আগে পেজটি রিফ্রেশ করুন।'
                    ),

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Verify New Appointment Date
            |--------------------------------------------------------------------------
            */

            $previousDate =
                $latest?->appointment_date
                ?? $studyVisit->due_date?->format('Y-m-d');

            if (
                $previousDate ===
                $data['appointment_date']
            ) {

                throw ValidationException::withMessages([

                    'appointment_date' => $this->message(
                        'Select a different appointment date.',
                        'একটি ভিন্ন অ্যাপয়েন্টমেন্টের তারিখ নির্বাচন করুন।'
                    ),

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Save Appointment History
            |--------------------------------------------------------------------------
            |
            | The original research due date remains unchanged.
            |
            */

            DB::table('visit_reschedules')->insert([

                'visit_id' =>
                    $studyVisit->getKey(),

                'previous_appointment_date' =>
                    $previousDate,

                'appointment_date' =>
                    $data['appointment_date'],

                'reason' =>
                    trim($data['reason']),

                'changed_by' =>
                    $request->user()->id,

                'created_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Record Audit Activity
            |--------------------------------------------------------------------------
            */

            StudyAudit::record(
                'reschedule_visit',
                $studyVisit,
                [
                    'appointment_date',
                    'reason',
                ]
            );

        });

        /*
        |--------------------------------------------------------------------------
        | Return Success Response
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('patients.visits.reschedule.edit', [
                $patient,
                $visit,
            ])
            ->with(
                'success',
                $this->message(
                    'Appointment rescheduled successfully.',
                    'অ্যাপয়েন্টমেন্টের সময়সূচি সফলভাবে পরিবর্তন হয়েছে।'
                )
            );
    }
}