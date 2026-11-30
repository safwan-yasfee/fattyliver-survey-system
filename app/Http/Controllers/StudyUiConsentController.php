<?php

namespace App\Http\Controllers;

use App\Models\ConsentVersion;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudyUiConsentController extends Controller
{
    public function index(Patient $patient)
    {
        $versions = ConsentVersion::query()
            ->where('is_active', true)
            ->whereDate('effective_date', '<=', today())
            ->whereNotNull('body_en')
            ->whereNotNull('body_bn')
            ->where('body_en', '<>', '')
            ->where('body_bn', '<>', '')
            ->orderByDesc('effective_date')
            ->get();

        $consents = $patient->consents()
            ->with('consentVersion')
            ->orderByDesc('id')
            ->get();

        return view(
            'study-ui.consent',
            compact('patient', 'versions', 'consents')
        );
    }

    public function store(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'consent_version_id' => [
                'required',
                'integer',
                'exists:consent_versions,id',
            ],
            'consent_confirmed' => ['accepted'],
            'signer_name' => ['required', 'string', 'max:255'],
            'signature_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            'signed_at' => [
                'required',
                'date_format:Y-m-d\TH:i',
                'before_or_equal:now',
            ],
        ]);

        $signed = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $data['signed_at'],
            config('app.timezone')
        )->startOfMinute();

        if ($signed->toDateString() !== $data['signature_date']) {
            throw ValidationException::withMessages([
                'signature_date' =>
                    'Signature date must match the signing date.',
            ]);
        }

        DB::transaction(function () use (
            $request,
            $patient,
            $data,
            $signed
        ) {
            $locked = Patient::whereKey($patient->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $version = ConsentVersion::whereKey(
                $data['consent_version_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (
                ! $version->is_active ||
                ! $version->body_en ||
                ! $version->body_bn ||
                ! $version->effective_date ||
                $version->effective_date->toDateString()
                    > $signed->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'consent_version_id' =>
                        'Select an active approved version effective on the signing date.',
                ]);
            }

            $latest = $locked->consents()
                ->orderByDesc('id')
                ->first();

            if (
                $latest
                && (
                    ($latest->signed_at
                        && $signed->lt($latest->signed_at))
                    || ($latest->withdrawn_at
                        && $signed->lte($latest->withdrawn_at))
                )
            ) {
                throw ValidationException::withMessages([
                    'signed_at' =>
                        'Signing must follow the latest consent and any withdrawal.',
                ]);
            }

            if (
                $latest &&
                $latest->signed_at &&
                ! $latest->withdrawn_at &&
                (int) $latest->consent_version_id
                    === (int) $version->id
            ) {
                throw ValidationException::withMessages([
                    'consent_version_id' =>
                        'This version is already signed and unwithdrawn.',
                ]);
            }

            $record = $locked->consents()->make([
                'consent_version_id' => $version->id,
                'signed_at' => $signed,
            ]);

            $record->signer_name = $data['signer_name'];
            $record->signature_date = $data['signature_date'];
            $record->recorded_by = $request->user()->id;
            $record->save();
        });

        return back()->with('success', 'Consent record saved.');
    }

    public function print(Patient $patient, int $consent)
    {
        $record = $patient->consents()
            ->with('consentVersion')
            ->findOrFail($consent);

        return view(
            'study-ui.consent-print',
            compact('patient', 'record')
        );
    }
}