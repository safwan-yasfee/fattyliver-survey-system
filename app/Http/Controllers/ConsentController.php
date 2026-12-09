<?php

namespace App\Http\Controllers;

use App\Models\ConsentVersion;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConsentController extends Controller
{
    public function index(Patient $patient): View
    {
        Gate::authorize('view-patient-records');

        $versions = ConsentVersion::query()
            ->where('is_active', true)
            ->whereNotNull('version_code')
            ->whereNotNull('title')
            ->whereDate('effective_date', '<=', today()->toDateString())
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->get();



        $latestConsent = $patient->latestConsent()
            ->with('consentVersion')
            ->first();

        $consents = $patient->consents()
            ->with([
                'consentVersion',
                'recordedBy',
                'withdrawnBy',
                'documents.uploadedBy',
            ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('patients.consents', compact(
            'patient',
            'versions',
            'latestConsent',
            'consents'
        ));
    }

    public function store(
        Request $request,
        Patient $patient
    ): RedirectResponse {
        Gate::authorize('record-patient-consent');

        $data = $request->validate([
            'consent_version_id' => [
                'required',
                'integer',
                'exists:consent_versions,id',
            ],
            'signed_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'before_or_equal:now',
            ],
            'consent_confirmed' => ['accepted'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $signedAt = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['signed_at'],
            config('app.timezone')
        )->startOfMinute();

        DB::transaction(function () use ($patient, $request, $data, $signedAt): void {
            // Serialize consent changes for this patient.
            $lockedPatient = Patient::query()
                ->whereKey($patient->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $version = ConsentVersion::query()
                ->whereKey($data['consent_version_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$version->is_active ||
                !$version->version_code ||
                !$version->title ||
                !$version->effective_date ||
                $version->effective_date->toDateString()
                > $signedAt->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'consent_version_id' =>
                        __('consent_messages.active_version_required'),
                ]);
            }

            $latest = $lockedPatient->consents()
                ->orderByDesc('id')
                ->first();

            if ($latest) {
                if (
                    $latest->signed_at &&
                    $signedAt->lt($latest->signed_at)
                ) {
                    throw ValidationException::withMessages([
                        'signed_at' =>
                            __('consent_messages.invalid_signing_date'),
                    ]);
                }

                if (
                    $latest->withdrawn_at &&
                    $signedAt->lte($latest->withdrawn_at)
                ) {
                    throw ValidationException::withMessages([
                        'signed_at' =>
                            __('consent_messages.consent_after_withdrawal'),
                    ]);
                }

                if (
                    !$latest->withdrawn_at &&
                    (int) $latest->consent_version_id === (int) $version->id
                ) {
                    throw ValidationException::withMessages([
                        'consent_version_id' =>
                            __('consent_messages.duplicate_consent_version'),
                    ]);
                }
            }

            $consent = $lockedPatient->consents()->make([
                'consent_version_id' => $version->id,
                'signed_at' => $signedAt,
                'notes' => $data['notes'] ?? null,
            ]);

            $consent->recorded_by = $request->user()->id;
            $consent->save();
        });

        return redirect()
            ->route('patients.consents.index', $patient)
            ->with('success', __('consent_messages.consent_recorded'));
    }

    public function withdraw(
        Request $request,
        Patient $patient,
        int $consent
    ): RedirectResponse {
        Gate::authorize('record-patient-consent');

        $data = $request->validate([
            'withdrawn_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'before_or_equal:now',
            ],
            'withdrawal_reason' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);

        $withdrawnAt = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['withdrawn_at'],
            config('app.timezone')
        )->startOfMinute();

        DB::transaction(function () use ($patient, $request, $consent, $data, $withdrawnAt): void {
            $lockedPatient = Patient::query()
                ->whereKey($patient->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $record = $lockedPatient->consents()
                ->findOrFail($consent);

            $latestId = $lockedPatient->consents()->max('id');

            if (
                (int) $record->id !== (int) $latestId ||
                !$record->signed_at ||
                $record->withdrawn_at
            ) {
                throw ValidationException::withMessages([
                    'consent' =>
                        __('consent_messages.latest_consent_required'),
                ]);
            }

            if ($withdrawnAt->lt($record->signed_at)) {
                throw ValidationException::withMessages([
                    'withdrawn_at' =>
                        __('consent_messages.invalid_withdrawal_date'),
                ]);
            }

            $record->withdrawn_at = $withdrawnAt;
            $record->withdrawn_by = $request->user()->id;
            $record->withdrawal_reason = $data['withdrawal_reason'];
            $record->save();
        });

        return redirect()
            ->route('patients.consents.index', $patient)
            ->with('success', __('consent_messages.consent_withdrawn'));
    }
}