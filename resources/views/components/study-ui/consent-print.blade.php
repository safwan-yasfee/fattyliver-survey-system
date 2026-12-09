@extends('study-ui.layout')

@section('title', app()->getLocale() === 'bn'
    ? 'সম্মতিপত্র প্রিন্ট'
    : 'Print Consent')

@section('content')
@can('view-patient-records')
@can('export-study-records')

@php
    $isBn = app()->getLocale() === 'bn';

    $trConsent = static fn (
        string $english,
        string $bangla
    ): string => $isBn ? $bangla : $english;

    $version = $record->consentVersion;

    $notRecorded = $trConsent(
        'Not recorded',
        'নথিভুক্ত নয়'
    );

    $signedAt = $record->signed_at
        ?->copy()
        ->timezone('Asia/Dhaka');

    $withdrawnAt = $record->withdrawn_at
        ?->copy()
        ->timezone('Asia/Dhaka');

@endphp

<style>
    .consent-document {
        color: #23384d;
        line-height: 1.7;
    }

    .consent-document [lang="bn"] {
        font-family:
            "Nirmala UI",
            "Noto Sans Bengali",
            "SolaimanLipi",
            sans-serif;

        line-height: 1.9;
    }

    .consent-header {
        border-bottom: 3px solid #176da3;
        padding-bottom: 20px;
        margin-bottom: 24px;
    }

    .consent-heading {
        color: #0f2a43;
        font-size: 25px;
        font-weight: 700;
    }

    .consent-info {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
    }

    .consent-info th,
    .consent-info td {
        border: 1px solid #dce6ef;
        padding: 10px;
        vertical-align: top;
        overflow-wrap: anywhere;
    }

    .consent-info th {
        width: 32%;
        background: #eef5fa;
        color: #0f2a43;
    }

    .consent-section {
        margin-bottom: 25px;
    }

    .consent-section h3 {
        color: #104c50;
        font-size: 17px;
        font-weight: 700;
        border-bottom: 1px solid #dce6ef;
        padding-bottom: 8px;
        margin-bottom: 15px;
    }

    .consent-text {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        font-size: 14px;
    }

    .consent-warning {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        padding: 14px;
        color: #9a3412;
        margin-bottom: 20px;
    }

    .consent-withdrawn {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 15px;
        color: #991b1b;
        margin-bottom: 20px;
    }

    .consent-signature {
        border-top: 2px solid #dce6ef;
        padding-top: 20px;
        margin-top: 30px;
    }

    .consent-signature-row {
        margin-bottom: 22px;
    }

    .consent-footer {
        border-top: 2px solid #176da3;
        padding-top: 15px;
        margin-top: 25px;
        font-size: 11px;
        color: #64748b;
    }

    @page {
        size: A4 portrait;
        margin: 14mm;
    }

    @media print {

        .su-report-toolbar,
        .no-print {
            display: none !important;
        }

        .consent-document {
            background: white !important;
            box-shadow: none !important;
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
        }

        .consent-header,
        .consent-signature-row,
        .consent-withdrawn,
        .consent-warning {
            break-inside: avoid;
        }

        h1, h2, h3 {
            break-after: avoid;
        }

        tr {
            break-inside: avoid;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>


{{-- Print Toolbar --}}

<div class="su-report-toolbar d-flex
            flex-wrap gap-2 mb-4 no-print">

    <x-study-ui.button
        tone="export"
        icon="printer"
        data-print>

        {{ $trConsent(
            'Print / Save as PDF',
            'প্রিন্ট / পিডিএফ সংরক্ষণ'
        ) }}

    </x-study-ui.button>

    <x-study-ui.button
        :href="route('study-ui.consent', $patient)"
        tone="back"
        icon="arrow-left">

        {{ $trConsent(
            'Back',
            'ফিরে যান'
        ) }}

    </x-study-ui.button>

</div>


<article class="su-report consent-document">

    {{-- Document Header --}}

    <header class="consent-header">

        <p class="text-secondary small mb-2">

            {{ $trConsent(
                'FATTY LIVER RESEARCH & MANAGEMENT SYSTEM',
                'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা সিস্টেম'
            ) }}

        </p>

        <h1 class="consent-heading">

            Informed Consent

            <span lang="bn">
                / অবহিত সম্মতি
            </span>

        </h1>

        <p class="text-secondary mb-0">

            {{ $trConsent(
                'Consent Record Copy',
                'সম্মতি রেকর্ডের অনুলিপি'
            ) }}

        </p>

    </header>


    {{-- Patient and Consent Information --}}

    <table class="consent-info">

        <tbody>

            <tr>

                <th>
                    {{ $trConsent(
                        'Patient Name',
                        'রোগীর নাম'
                    ) }}
                </th>

                <td>{{ $patient->full_name }}</td>

            </tr>

            <tr>

                <th>
                    {{ $trConsent(
                        'Study Code',
                        'স্টাডি কোড'
                    ) }}
                </th>

                <td>{{ $patient->study_code }}</td>

            </tr>

            <tr>

                <th>
                    {{ $trConsent(
                        'Consent Version',
                        'সম্মতিপত্রের সংস্করণ'
                    ) }}
                </th>

                <td>
                    {{ $version?->version_code
                        ?? $notRecorded }}
                </td>

            </tr>

            <tr>

                <th>
                    {{ $trConsent(
                        'Signed At',
                        'স্বাক্ষরের সময়'
                    ) }}
                </th>

                <td>

                    {{ $signedAt?->format('d M Y, h:i A')
                        ?? $notRecorded }}

                    @if ($signedAt)
                        (UTC+6)
                    @endif

                </td>

            </tr>

            <tr>

                <th>
                    {{ $trConsent(
                        'Record Status',
                        'রেকর্ডের অবস্থা'
                    ) }}
                </th>

                <td>

                    @if ($withdrawnAt)

                        <strong class="text-danger">

                            {{ $trConsent(
                                'Withdrawn',
                                'প্রত্যাহার করা হয়েছে'
                            ) }}

                        </strong>

                    @elseif ($signedAt)

                        <strong class="text-success">

                            {{ $trConsent(
                                'Signature recorded',
                                'স্বাক্ষর নথিভুক্ত'
                            ) }}

                        </strong>

                    @else

                        {{ $trConsent(
                            'Signature not recorded',
                            'স্বাক্ষর নথিভুক্ত নয়'
                        ) }}

                    @endif

                </td>

            </tr>

        </tbody>

    </table>


    {{-- Withdrawal Warning --}}

    @if ($withdrawnAt)

        <div class="consent-withdrawn">

            <strong>

                {{ $trConsent(
                    'Consent Withdrawn — Historical Record',
                    'সম্মতি প্রত্যাহার করা হয়েছে — ঐতিহাসিক রেকর্ড'
                ) }}

            </strong>

            <p class="mb-0 mt-2">

                {{ $trConsent(
                    'Withdrawn on:',
                    'প্রত্যাহারের সময়:'
                ) }}

                {{ $withdrawnAt->format('d M Y, h:i A') }}

                (UTC+6)

            </p>

            <p class="mb-0 mt-2">

                {{ $trConsent(
                    'This historical copy must not be treated as evidence of current consent.',
                    'এই ঐতিহাসিক অনুলিপিকে বর্তমান সম্মতির প্রমাণ হিসেবে গণ্য করা যাবে না।'
                ) }}

            </p>

        </div>

    @endif


    {{-- Missing Version Warning --}}

    @if (!$version)

        <div class="consent-warning">

            {{ $trConsent(
                'The original consent version is unavailable. This record copy does not establish the approved consent wording.',
                'সম্মতিপত্রের মূল সংস্করণ উপলব্ধ নয়। এই অনুলিপি অনুমোদিত সম্মতির মূল বক্তব্যের প্রমাণ নয়।'
            ) }}

        </div>

    @endif


    {{-- Original Consent Title --}}

    @if ($version?->title)

        <h2 class="h5 fw-bold mb-4">

            {{ $version->title }}

        </h2>

    @endif


    {{-- Original Bangla Consent Text --}}

    <section lang="bn" class="consent-section">

        <h3>বাংলা সম্মতিপত্র</h3>

        @if (filled($version?->body_bn))

            <div class="su-preline consent-text">{{ $version->body_bn }}</div>

        @else

            <div class="consent-warning">

                এই সংস্করণের অনুমোদিত বাংলা সম্মতিপত্রের
                বক্তব্য নথিভুক্ত নেই।

            </div>

        @endif

    </section>


    {{-- Original English Consent Text --}}

    <section lang="en" class="consent-section">

        <h3>English Consent Document</h3>

        @if (filled($version?->body_en))

            <div class="su-preline consent-text">{{ $version->body_en }}</div>

        @else

            <div class="consent-warning">

                Approved English consent text was not
                recorded for this version.

            </div>

        @endif

    </section>


    {{-- Signature Record Section --}}

    <section class="consent-signature">

        <h3 class="h6 fw-bold mb-4">

            {{ $trConsent(
                'Participant and Signature Information',
                'অংশগ্রহণকারী ও স্বাক্ষরের তথ্য'
            ) }}

        </h3>

        <div class="consent-signature-row">

            <strong>

                Participant name /

                <span lang="bn">
                    অংশগ্রহণকারীর নাম
                </span>:

            </strong>

            {{ $record->signer_name ?? $notRecorded }}

        </div>


        <div class="consent-signature-row">

            Signature /

            <span lang="bn">স্বাক্ষর</span>:

            ______________________

            <br>

            Date /

            <span lang="bn">তারিখ</span>:

            {{ $record->signature_date
                ?? '________________' }}

        </div>


        <div class="consent-signature-row">

            Researcher /

            <span lang="bn">গবেষক</span>:

            ______________________

            <br>

            Signature /

            <span lang="bn">স্বাক্ষর</span>:

            ______________________

        </div>


        <div class="consent-signature-row">

            Witness, if required /

            <span lang="bn">
                সাক্ষী, প্রয়োজন হলে
            </span>:

            ______________________

            <br>

            Signature /

            <span lang="bn">স্বাক্ষর</span>:

            ______________________

        </div>

    </section>


    {{-- Confidentiality Footer --}}

    <footer class="consent-footer">

        <p>

            {{ $trConsent(
                'Printed record copy. Signed originals remain the source evidence. Blank signature lines do not establish that a person has signed.',
                'মুদ্রিত রেকর্ডের অনুলিপি। স্বাক্ষরিত মূল নথিই প্রমাণ হিসেবে বিবেচিত হবে। খালি স্বাক্ষরের স্থান কোনো ব্যক্তির স্বাক্ষরের প্রমাণ নয়।'
            ) }}

        </p>

        <p class="text-center fw-bold mb-1">

            {{ $trConsent(
                'CONFIDENTIAL MEDICAL RECORD',
                'গোপনীয় চিকিৎসা নথি'
            ) }}

        </p>

        <p class="text-center mb-0">

            {{ $trConsent(
                'For authorized clinical and research use only.',
                'শুধুমাত্র অনুমোদিত চিকিৎসা ও গবেষণার কাজে ব্যবহারের জন্য।'
            ) }}

        </p>

    </footer>

</article>

@endcan
@endcan

@endsection