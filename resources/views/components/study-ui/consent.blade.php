@extends('study-ui.layout')

@section('title', 'Informed consent / অবহিত সম্মতি')

@section('content')
@php
    $canWrite = auth()->user()?->can(
        'record-patient-consent'
    ) ?? false;

    $canExport = auth()->user()?->can(
        'export-study-records'
    ) ?? false;
@endphp

@can('view-patient-records')
    @include('study-ui.partials.patient-header')

    <div class="row g-4">
        <div class="col-lg-8">
            <x-study-ui.card
                title="Consent information / সম্মতিপত্র"
                icon="file-earmark-text">

                @if ($versions->isEmpty())
                    <div class="alert alert-info mb-0">
                        No active version with approved English and Bangla
                        text is available. Ask Admin to prepare a version.
                    </div>
                @else
                    <label for="consentVersion" class="form-label">
                        Consent version / সংস্করণ
                    </label>

                    <select id="consentVersion"
                            name="consent_version_id"
                            form="consentForm"
                            class="form-select mb-3"
                            required>
                        <option value="">
                            Choose version / সংস্করণ নির্বাচন করুন
                        </option>

                        @foreach ($versions as $version)
                            <option value="{{ $version->id }}"
                                @selected((string) old('consent_version_id') === (string) $version->id)>
                                {{ $version->version_code }}
                                · {{ $version->title }}
                            </option>
                        @endforeach
                    </select>

                    <div class="su-consent-scroll"
                         tabindex="0"
                         aria-label="Approved consent text">

                        @foreach ($versions as $version)
                            <div data-consent-version="{{ $version->id }}"
                                 hidden>
                                <h3 class="h5">{{ $version->title }}</h3>

                                <div data-consent-language="en"
                                     class="su-preline">{{ $version->body_en }}</div>

                                <div data-consent-language="bn"
                                     lang="bn"
                                     class="su-preline"
                                     hidden>{{ $version->body_bn }}</div>
                            </div>
                        @endforeach

                        <p id="consentPlaceholder" class="text-secondary">
                            Choose a version to read its approved text.
                        </p>
                    </div>
                @endif
            </x-study-ui.card>
        </div>

        <div class="col-lg-4">
            <x-study-ui.card
                title="Record consent / সম্মতি নথিভুক্ত করুন"
                icon="pen">

                @if ($canWrite && $versions->isNotEmpty())
                    <p class="su-helper">
                        Record the consent obtained from the participant.
                        Retain and upload the signed original.
                    </p>

                    <form id="consentForm"
                          method="POST"
                          action="{{ route('study-ui.consent.store', $patient) }}">
                        @csrf

                        <div class="form-check mb-4">
                            <input id="consentAgree"
                                   name="consent_confirmed"
                                   type="checkbox"
                                   value="1"
                                   class="form-check-input"
                                   required
                                   disabled>

                            <label for="consentAgree" class="form-check-label">
                                <span
                                    data-en="I agree / participant agreement confirmed"
                                    data-bn="অংশগ্রহণকারীর সম্মতি নিশ্চিত করা হয়েছে">
                                    I agree / participant agreement confirmed
                                </span>
                            </label>
                        </div>

                        <label for="signerName" class="form-label">
                            Participant name / অংশগ্রহণকারীর নাম
                        </label>

                        <input id="signerName"
                               name="signer_name"
                               class="form-control mb-3"
                               maxlength="255"
                               value="{{ old('signer_name') }}"
                               required>

                        <label for="signatureDate" class="form-label">
                            Signature date / স্বাক্ষরের তারিখ
                        </label>

                        <input id="signatureDate"
                               name="signature_date"
                               type="date"
                               class="form-control mb-3"
                               max="{{ today()->toDateString() }}"
                               value="{{ old('signature_date') }}"
                               required>

                        <label for="signedAt" class="form-label">
                            Signing date &amp; time / তারিখ ও সময়
                        </label>

                        <input id="signedAt"
                               name="signed_at"
                               type="datetime-local"
                               class="form-control mb-3"
                               max="{{ now()->format('Y-m-d\TH:i') }}"
                               value="{{ old('signed_at') }}"
                               required>

                        <x-study-ui.button
                            type="submit"
                            tone="save"
                            icon="check2-circle">
                            Save consent / সম্মতি সংরক্ষণ
                        </x-study-ui.button>
                    </form>
                @else
                    <p class="text-secondary">
                        {{ $canWrite
                            ? 'Prepare an approved consent version first.'
                            : 'Consent records are read-only for your role.' }}
                    </p>
                @endif
            </x-study-ui.card>
        </div>
    </div>

    <x-study-ui.card
        title="Consent history / সম্মতির ইতিহাস"
        icon="clock-history"
        class="mt-4">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Version</th>
                        <th>Signed</th>
                        <th>Participant</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($consents as $consent)
                        <tr>
                            <td>
                                {{ $consent->consentVersion?->version_code ?? '—' }}
                            </td>

                            <td>
                                {{ $consent->signed_at?->format('d M Y, H:i') ?? '—' }}
                            </td>

                            <td>
                                {{ $consent->signer_name ?? 'Not recorded' }}
                            </td>

                            <td>
                                <x-study-ui.badge
                                    :tone="$consent->withdrawn_at
                                        ? 'danger'
                                        : ($consent->signed_at ? 'success' : 'secondary')">
                                    {{ $consent->withdrawn_at
                                        ? 'Withdrawn'
                                        : ($consent->signed_at ? 'Signed' : 'Unsigned') }}
                                </x-study-ui.badge>
                            </td>

                            <td>
                                @if ($canExport && $consent->signed_at)
                                    <x-study-ui.button
                                        :href="route('study-ui.consent.print', [$patient, $consent])"
                                        tone="export"
                                        icon="printer"
                                        class="btn-sm">
                                        Print consent
                                    </x-study-ui.button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-4">
                                No consent recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('patients.consents.index'))
            <x-study-ui.button
                :href="route('patients.consents.index', $patient)"
                icon="paperclip"
                class="mt-3">
                Signed documents &amp; withdrawal history
            </x-study-ui.button>
        @endif
    </x-study-ui.card>
    @endcan
@endsection