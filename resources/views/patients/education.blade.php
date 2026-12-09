@can('view-patient-records')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'bn' ? 'bn' : 'en' }}">

@php
    $isBn = app()->getLocale() === 'bn';

    $tr = static fn ($en, $bn) => $isBn ? $bn : $en;

    $notRecorded = $tr(
        'Not recorded',
        'নথিভুক্ত নয়'
    );

    $visitLabels = [
        'baseline' => $tr('Baseline', 'প্রাথমিক ভিজিট'),
        'month_3' => $tr('3 Months', '৩ মাস'),
        'month_6' => $tr('6 Months', '৬ মাস'),
        'month_12' => $tr('12 Months', '১২ মাস'),
    ];

    $category = $plan?->diet_category;

    $hasTemplate = is_array($selectedTemplate);

    $sections = [
        [
            'title' => $tr(
                'Recorded Dietary Advice',
                'নথিভুক্ত খাদ্যাভ্যাসের পরামর্শ'
            ),
            'value' => $plan?->diet_advice,
        ],
        [
            'title' => $tr(
                'Recorded Exercise Advice',
                'নথিভুক্ত ব্যায়ামের পরামর্শ'
            ),
            'value' => $plan?->exercise_advice,
        ],
        [
            'title' => $tr(
                'Patient Goals',
                'রোগীর নির্ধারিত লক্ষ্য'
            ),
            'value' => $plan?->goals,
        ],
    ];
@endphp

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="referrer" content="no-referrer">

    <title>
        {{ $tr(
            'Patient Education',
            'রোগীর স্বাস্থ্যশিক্ষা'
        ) }}
    </title>

    <style>

        :root {
            --primary: #104c50;
            --teal: #168477;
            --text: #23384d;
            --muted: #64748b;
            --border: #dce6e9;
            --surface: #f1f5f9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--surface);
            color: var(--text);

            font-family:
                Arial,
                "Nirmala UI",
                "Noto Sans Bengali",
                sans-serif;

            font-size: 14px;
            line-height: 1.7;
        }

        html[lang="bn"] body,
        [lang="bn"] {
            font-family:
                "Nirmala UI",
                "Noto Sans Bengali",
                sans-serif;

            line-height: 1.9;
        }

        .toolbar {
            max-width: 210mm;
            margin: 24px auto 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .button {
            display: inline-block;
            border: 1px solid var(--primary);
            border-radius: 9px;
            padding: 10px 18px;
            text-decoration: none;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .button-primary {
            background: var(--primary);
            color: white;
        }

        .button-outline {
            background: white;
            color: var(--primary);
        }

        .paper {
            width: 100%;
            max-width: 210mm;
            background: white;
            margin: 0 auto 30px;
            padding: 12mm;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(15,76,80,.08);
        }

        .document-header {
            border-bottom: 3px solid var(--teal);
            padding-bottom: 20px;
            margin-bottom: 24px;
        }

        .eyebrow {
            color: var(--teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0 0 8px;
        }

        h1 {
            font-size: 27px;
            line-height: 1.4;
            color: var(--primary);
            margin: 0 0 8px;
        }

        h2 {
            font-size: 17px;
            color: var(--primary);
            margin: 0 0 14px;
        }

        p {
            margin: 0 0 12px;
        }

        .muted {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .summary-item {
            border: 1px solid var(--border);
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .summary-label {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .summary-value {
            font-weight: 700;
            color: var(--primary);
        }

        .section {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .section-title {
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .diet-category {
            background: #edf9f5;
            border: 1px solid #b8dfd4;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 22px;
        }

        .calorie-value {
            font-size: 30px;
            font-weight: 700;
            color: var(--primary);
            margin: 6px 0;
        }

        .advice-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            line-height: 1.9;
        }

        .notice {
            border: 1px solid #fed7aa;
            background: #fff7ed;
            color: #9a3412;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .information {
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1e40af;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .document-footer {
            border-top: 2px solid var(--teal);
            margin-top: 30px;
            padding-top: 18px;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .signature-line {
            margin-top: 45px;
            padding-top: 8px;
            border-top: 1px solid #334155;
            text-align: center;
        }

        .confidential {
            font-size: 11px;
            color: var(--muted);
            text-align: center;
            margin-top: 24px;
        }

        @media screen and (max-width: 600px) {

            .paper {
                padding: 20px;
                border-radius: 0;
            }

            .toolbar {
                padding: 0 15px;
            }

            .summary-grid,
            .signature-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 22px;
            }
        }

        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @media print {

            body {
                background: white;
                font-size: 10pt;
            }

            .no-print {
                display: none !important;
            }

            .paper {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .document-header,
            .summary-item,
            .diet-category,
            .notice,
            .document-footer {
                break-inside: avoid;
            }

            h1, h2 {
                break-after: avoid;
            }

            .advice-text {
                orphans: 3;
                widows: 3;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

    </style>

</head>

<body>

    {{-- Navigation and Printing --}}

    <nav class="toolbar no-print">

        <a class="button button-outline"
           href="{{ route(
               'patients.visits.counselling.edit',
               [$patient, $studyVisit]
           ) }}">

            ← {{ $tr(
                'Back to Counselling',
                'পরামর্শের পৃষ্ঠায় ফিরে যান'
            ) }}

        </a>

        <button type="button"
        @can('export-study-records')
                class="button button-primary"
                onclick="window.print()">

            {{ $tr(
                'Print / Save as PDF',
                'প্রিন্ট / পিডিএফ সংরক্ষণ'
            ) }}

        </button>
        @endcan

    </nav>


    <main class="paper">

        {{-- Document Header --}}

        <header class="document-header">

            <p class="eyebrow">

                {{ $tr(
                    'FATTY LIVER RESEARCH & MANAGEMENT',
                    'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা'
                ) }}

            </p>

            <h1>

                {{ $tr(
                    'Patient Education & Dietary Guidance',
                    'রোগীর স্বাস্থ্যশিক্ষা ও খাদ্যাভ্যাসের নির্দেশনা'
                ) }}

            </h1>

            <p class="muted">

                {{ $tr(
                    'Visit-specific diet and exercise counselling record.',
                    'ভিজিটভিত্তিক খাদ্যাভ্যাস ও ব্যায়ামের পরামর্শের রেকর্ড।'
                ) }}

            </p>

        </header>


        {{-- Patient Information --}}

        <div class="summary-grid">

            <div class="summary-item">

                <span class="summary-label">

                    {{ $tr(
                        'Patient Name',
                        'রোগীর নাম'
                    ) }}

                </span>

                <div class="summary-value">

                    {{ $patient->full_name }}

                </div>

            </div>

            <div class="summary-item">

                <span class="summary-label">

                    {{ $tr(
                        'Study Code',
                        'স্টাডি কোড'
                    ) }}

                </span>

                <div class="summary-value">

                    {{ $patient->study_code }}

                </div>

            </div>

            <div class="summary-item">

                <span class="summary-label">

                    {{ $tr(
                        'Study Visit',
                        'স্টাডি ভিজিট'
                    ) }}

                </span>

                <div class="summary-value">

                    {{ $visitLabels[$studyVisit->time_point]
                        ?? $studyVisit->time_point }}

                </div>

            </div>

            <div class="summary-item">

                <span class="summary-label">

                    {{ $tr(
                        'Counselling Date',
                        'পরামর্শের তারিখ'
                    ) }}

                </span>

                <div class="summary-value">

                    {{ $plan?->counselling_date
                        ?->format('d M Y')
                        ?? $notRecorded }}

                </div>

            </div>

        </div>


        {{-- Clinical Review Notice --}}

        <div class="notice">

            <strong>

                {{ $tr(
                    'Clinical Review Required',
                    'চিকিৎসকের পর্যালোচনা প্রয়োজন'
                ) }}

            </strong>

            <p style="margin: 6px 0 0">

                {{ $tr(
                    'This document reproduces recorded counselling information. It is not an automatically generated prescription. A qualified clinician must review its suitability before patient distribution.',
                    'এই নথিতে নথিভুক্ত পরামর্শের তথ্য প্রদর্শিত হয়েছে। এটি স্বয়ংক্রিয়ভাবে তৈরি কোনো চিকিৎসা নির্দেশনা নয়। রোগীকে দেওয়ার আগে যোগ্য চিকিৎসকের পর্যালোচনা প্রয়োজন।'
                ) }}

            </p>

        </div>


        @if (!$plan)

            <div class="information">

                {{ $tr(
                    'No dietary or exercise counselling record is available for this visit. Please consult the responsible clinical team.',
                    'এই ভিজিটের খাদ্যাভ্যাস বা ব্যায়ামের কোনো পরামর্শ নথিভুক্ত নেই। দায়িত্বপ্রাপ্ত চিকিৎসা দলের সঙ্গে যোগাযোগ করুন।'
                ) }}

            </div>

        @else


            {{-- Recorded Dietary Category --}}

            <section class="diet-category">

                <h2>

                    {{ $tr(
                        'Recorded Dietary Category',
                        'নথিভুক্ত খাদ্যাভ্যাসের শ্রেণি'
                    ) }}

                </h2>

                @if (
                    $hasTemplate
                    && in_array(
                        (string) $category,
                        ['1200', '1500', '1800', '2100'],
                        true
                    )
                )

                    <div class="calorie-value">

                        {{ $category }} kcal

                    </div>

                    <p lang="bn">

                        {{ $selectedTemplate['label']
                            ?? $category }}

                    </p>

                    <p class="muted">

                        {{ $tr(
                            'Recorded template category; not an independently calculated calorie requirement.',
                            'নথিভুক্ত ডায়েট টেমপ্লেটের শ্রেণি; স্বতন্ত্রভাবে গণনা করা ক্যালরির চাহিদা নয়।'
                        ) }}

                    </p>

                @else

                    <p>

                        {{ $tr(
                            'No recognized calorie template recorded.',
                            'স্বীকৃত কোনো ক্যালরি টেমপ্লেট নথিভুক্ত নেই।'
                        ) }}

                    </p>

                @endif

            </section>


            {{-- Recorded Counselling Advice --}}

            @foreach ($sections as $section)

                <section class="section">

                    <h2 class="section-title">

                        {{ $section['title'] }}

                    </h2>

                    @if (filled($section['value']))

                        <div class="advice-text">{{ $section['value'] }}</div>

                    @else

                        <p class="muted">

                            {{ $notRecorded }}

                        </p>

                    @endif

                </section>

            @endforeach


            {{-- Template Reference: Screen Only --}}

            @if (
                $hasTemplate
                && filled($selectedTemplate['diet_advice'] ?? null)
            )

                <section class="section no-print">

                    <h2 class="section-title">

                        {{ $tr(
                            'Dietary Template Reference',
                            'ডায়েট টেমপ্লেটের রেফারেন্স'
                        ) }}

                    </h2>

                    <p class="muted">

                        {{ $tr(
                            'Reference material only. This may differ from the recorded advice and is excluded from the patient printout.',
                            'শুধুমাত্র রেফারেন্সের জন্য। এটি নথিভুক্ত পরামর্শ থেকে ভিন্ন হতে পারে এবং রোগীর প্রিন্ট কপিতে অন্তর্ভুক্ত হবে না।'
                        ) }}

                    </p>

                    <details>

                        <summary style="cursor: pointer;
                                        color: #104c50;
                                        font-weight: 600">

                            {{ $tr(
                                'View Source Diet Template',
                                'মূল ডায়েট টেমপ্লেট দেখুন'
                            ) }}

                        </summary>

                        <div class="advice-text"
                             lang="bn"
                             style="margin-top: 16px">{{ $selectedTemplate['diet_advice'] }}</div>

                    </details>

                    @if ($dietSource)

                        <p class="muted"
                           style="margin-top: 15px">

                            {{ $tr(
                                'Source',
                                'তথ্যসূত্র'
                            ) }}:

                            {{ $dietSource }}

                            @if (isset($selectedTemplate['page']))

                                · {{ $tr('Page', 'পৃষ্ঠা') }}

                                {{ $selectedTemplate['page'] }}

                            @endif

                        </p>

                    @endif

                </section>

            @endif

        @endif


        {{-- Footer --}}

        <footer class="document-footer">

            <div class="signature-grid">

                <div>

                    <p class="muted">

                        {{ $tr(
                            'Counselling Recorded By',
                            'পরামর্শ নথিভুক্তকারী'
                        ) }}

                    </p>

                    <strong>

                        {{ $plan?->recordedBy?->name
                            ?? $notRecorded }}

                    </strong>

                    <p class="muted"
                       style="margin-top: 12px">

                        {{ $tr(
                            'Document Generated By',
                            'নথি প্রস্তুতকারী'
                        ) }}:

                        {{ $generatedBy }}

                    </p>

                    <p class="muted">

                        {{ $generatedAt->format('d M Y, h:i A') }}

                        (UTC+6)

                    </p>

                </div>

                <div class="signature-line">

                    {{ $tr(
                        'Clinician Review / Signature',
                        'চিকিৎসকের পর্যালোচনা / স্বাক্ষর'
                    ) }}

                </div>

            </div>

            <p class="confidential">

                {{ $tr(
                    'CONFIDENTIAL PATIENT DOCUMENT',
                    'গোপনীয় রোগীর নথি'
                ) }}

            </p>

            <p class="confidential"
               style="margin-top: 5px">

                {{ $tr(
                    'For authorized clinical and patient education use only.',
                    'শুধুমাত্র অনুমোদিত চিকিৎসা ও রোগীর স্বাস্থ্যশিক্ষার কাজে ব্যবহারের জন্য।'
                ) }}

            </p>

        </footer>

    </main>

</body>

</html>
@endcan