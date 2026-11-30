@extends('study-ui.layout')

@section('title', 'Print consent')

@section('content')
    <div class="su-report-toolbar d-flex gap-2 mb-4">
        <x-study-ui.button tone="export" icon="printer" data-print>
            Print consent
        </x-study-ui.button>

        <x-study-ui.button
            :href="route('study-ui.consent', $patient)"
            tone="back"
            icon="arrow-left">
            Back
        </x-study-ui.button>
    </div>

    <article class="su-report">
        <h1>Informed consent / অবহিত সম্মতি</h1>

        <p>
            {{ $patient->full_name }}
            · {{ $patient->study_code }}
        </p>

        <p>
            <strong>Version:</strong>
            {{ $record->consentVersion?->version_code ?? '—' }}

            · <strong>Signed:</strong>
            {{ $record->signed_at?->format('d M Y H:i') ?? '—' }}
        </p>

        @if ($record->withdrawn_at)
            <p class="text-danger">
                <strong>
                    Withdrawn on
                    {{ $record->withdrawn_at->format('d M Y H:i') }}.
                    Historical record.
                </strong>
            </p>
        @endif

        <h2>{{ $record->consentVersion?->title }}</h2>

        <section lang="bn" class="su-preline">{{ $record->consentVersion?->body_bn
            ?: 'Approved Bangla text was not recorded for this legacy version.' }}</section>

        <hr>

        <section lang="en" class="su-preline">{{ $record->consentVersion?->body_en
            ?: 'Approved English text was not recorded for this legacy version.' }}</section>

        <div class="su-report-signature">
            <p>
                Participant name / অংশগ্রহণকারীর নাম:
                {{ $record->signer_name ?? 'Not recorded' }}
            </p>

            <p>
                Signature / স্বাক্ষর: ______________________

                Date / তারিখ:
                {{ $record->signature_date ?? '________________' }}
            </p>

            <p>
                Researcher: ______________________
                Signature: ______________________
            </p>

            <p>
                Witness, if required: ______________________
                Signature: ______________________
            </p>
        </div>

        <p class="small text-secondary">
            Printed record copy. Signed originals remain the source evidence.
        </p>
    </article>
@endsection