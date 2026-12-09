@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn' ? 'রোগীর গবেষণা রেকর্ড' : 'Patient Study Record')

@section('content')
    @php
        /*
         * Controller data contract:
         * $patient, $studyVisit
         * $wizardData: saved values grouped by section
         * $completedSections: section keys confirmed complete by the server
         * $saveUrl: unified section-save endpoint
         * $labRanges: lab limits keyed by test code
         * $consentVersions: approved active versions
         */
        $wizardBn = app()->getLocale() === 'bn';

        $wizardLabels = [
            'Patient Study Record' => 'রোগীর গবেষণা রেকর্ড',
            'Clinical Study Record' => 'ক্লিনিক্যাল গবেষণা রেকর্ড',
            'Back to Patient' => 'রোগীর প্রোফাইলে ফিরে যান',
            'Record Completion' => 'রেকর্ড সম্পন্ন হওয়ার অগ্রগতি',
            'Saved record completion' => 'সংরক্ষিত রেকর্ডের অগ্রগতি',
            'Patient record sections' => 'রোগীর রেকর্ডের বিভাগসমূহ',
            'sections' => 'বিভাগ',
            'Section' => 'বিভাগ',
            'of' => 'এর মধ্যে',
            'Saved complete' => 'সম্পন্ন ও সংরক্ষিত',
            'Pending' => 'অসম্পন্ন',
            'Previous' => 'পূর্ববর্তী',
            'Next' => 'পরবর্তী',
            'Save' => 'সংরক্ষণ করুন',
            'Save & Finish' => 'সংরক্ষণ ও শেষ করুন',
            'Save & Next' => 'সংরক্ষণ ও পরবর্তী বিভাগ',

            'Completion reflects saved sections.' =>
                'অগ্রগতি সংরক্ষিত বিভাগগুলোর ভিত্তিতে প্রদর্শিত হয়।',

            'Missing information is not treated as normal.' =>
                'অনুপলব্ধ তথ্যকে স্বাভাবিক হিসেবে গণ্য করা হয় না।',

            'Beyond supplied critical limit' =>
                'প্রদত্ত সংকটজনক সীমার বাইরে',

            '↓ Below reference range' =>
                '↓ রেফারেন্স সীমার নিচে',

            '↑ Above reference range' =>
                '↑ রেফারেন্স সীমার উপরে',

            'Within supplied reference limits' =>
                'প্রদত্ত রেফারেন্স সীমার মধ্যে',

            'Your session expired. Sign in again before saving.' =>
                'আপনার সেশনের মেয়াদ শেষ হয়েছে। সংরক্ষণের আগে পুনরায় সাইন ইন করুন।',

            'The save could not be confirmed. Please try again.' =>
                'সংরক্ষণ নিশ্চিত করা যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।',

            'Please check the highlighted fields.' =>
                'অনুগ্রহ করে চিহ্নিত তথ্যের ঘরগুলো পরীক্ষা করুন।',

            'Unable to save this section.' =>
                'এই বিভাগটি সংরক্ষণ করা যায়নি।',

            'Section saved successfully.' =>
                'বিভাগটি সফলভাবে সংরক্ষিত হয়েছে।',

            'Unable to save. Please try again.' =>
                'সংরক্ষণ করা যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।',

            'PDF, JPEG or PNG.' =>
                'PDF, JPEG অথবা PNG।',
        ];

        $trWizard = static fn(string $label): string =>
            $wizardBn
                ? ($wizardLabels[$label] ?? $label)
                : $label;

        $wizardData = $wizardData ?? [];
        $completedSections = $completedSections ?? [];
        $labRanges = $labRanges ?? [];
        $saveUrl = $saveUrl ?? null;
        $consentVersions = $consentVersions ?? collect();

        $sections = [
            'profile' => ['Profile', 'রোগীর পরিচিতি', 'person-vcard'],
            'medical' => ['Medical History', 'চিকিৎসার ইতিহাস', 'clipboard2-pulse'],
            'lifestyle' => ['Lifestyle', 'জীবনযাপন', 'activity'],
            'vitals' => ['Vitals', 'শারীরিক পরিমাপ', 'heart-pulse'],
            'labs' => ['Laboratory Tests', 'ল্যাব পরীক্ষা', 'droplet'],
            'imaging' => ['Elastography', 'লিভার ইমেজিং', 'radioactive'],
            'adherence' => ['Treatment Adherence', 'ওষুধ গ্রহণ', 'capsule'],
            'safety' => ['Adverse Events', 'পার্শ্বপ্রতিক্রিয়া', 'shield-exclamation'],
            'followup' => ['Follow-up', 'পরবর্তী পর্যবেক্ষণ', 'calendar2-check'],
            'consent' => ['Bangla Consent', 'বাংলা সম্মতিপত্র', 'file-earmark-check'],
            'education' => ['Diet & Education', 'খাদ্য ও স্বাস্থ্যশিক্ষা', 'journal-medical'],
        ];

        $yesNo = ['1' => 'Yes / হ্যাঁ', '0' => 'No / না'];

        /*
         * Field groups form the UI structure.
         * The save adapter must validate each section independently.
         */
        $fields = [
            'profile' => [
                ['full_name', 'Full Name / নাম', 'text', true],
                ['date_of_birth', 'Date of Birth / জন্মতারিখ', 'date'],
                ['sex', 'Sex / লিঙ্গ', 'select', false, [
                    'Male' => 'Male / পুরুষ',
                    'Female' => 'Female / নারী',
                    'Other' => 'Other / অন্যান্য',
                ]],
                ['phone', 'Mobile / মোবাইল', 'tel'],
                ['occupation', 'Occupation / পেশা', 'text'],
                ['address', 'Address / ঠিকানা', 'textarea'],
            ],
            'medical' => [
                ['mash_diagnosis_date', 'MASH Diagnosis Date / রোগ নির্ণয়ের তারিখ', 'date'],
                ['mash_duration_months', 'MASH Duration — months / সময়কাল', 'number'],
                ['previous_nash_diagnosis', 'Previous NASH Diagnosis / পূর্বে NASH', 'select', false, $yesNo],
                ['previous_liver_biopsy', 'Previous Liver Biopsy / লিভার বায়োপসি', 'select', false, $yesNo],
                ['has_hypertension', 'Hypertension / উচ্চ রক্তচাপ', 'select', false, $yesNo],
                ['has_type_2_diabetes', 'Type 2 Diabetes / ডায়াবেটিস', 'select', false, $yesNo],
                ['notes', 'Medical History Notes / বিস্তারিত', 'textarea'],
            ],
            'lifestyle' => [
                ['activity_level', 'Physical Activity / শারীরিক কার্যক্রম', 'select', false, [
                    'Sedentary' => 'Sedentary / নিষ্ক্রিয়',
                    'Mild' => 'Mild / হালকা',
                    'Moderate' => 'Moderate / মাঝারি',
                    'Vigorous' => 'Vigorous / বেশি',
                ]],
                ['activity_days_per_week', 'Activity Days per Week / সপ্তাহে দিন', 'number'],
                ['dietary_pattern', 'Dietary Pattern / খাদ্যাভ্যাস', 'select', false, [
                    'High-fat' => 'High-fat / বেশি চর্বি',
                    'High-carbohydrate' => 'High-carbohydrate / বেশি শর্করা',
                    'Balanced' => 'Balanced / সুষম',
                    'Other' => 'Other / অন্যান্য',
                ]],
                ['sugary_beverages_per_week', 'Sugary Drinks per Week / মিষ্টি পানীয়', 'number'],
                ['smoking_status', 'Smoking / ধূমপান', 'select', false, [
                    'Never' => 'Never / কখনও নয়',
                    'Former' => 'Former / পূর্বে',
                    'Current' => 'Current / বর্তমানে',
                ]],
                ['notes', 'Lifestyle Notes / বিস্তারিত', 'textarea'],
            ],
            'vitals' => [
                ['weight_kg', 'Weight — kg / ওজন', 'number'],
                ['height_cm', 'Height — cm / উচ্চতা', 'number'],
                ['waist_cm', 'Waist — cm / কোমর', 'number'],
                ['systolic_bp', 'Systolic BP — mmHg / সিস্টোলিক', 'number'],
                ['diastolic_bp', 'Diastolic BP — mmHg / ডায়াস্টোলিক', 'number'],
                ['heart_rate', 'Heart Rate — bpm / হৃদস্পন্দন', 'number'],
            ],
            'imaging' => [
                ['assessment_date', 'Imaging Date / পরীক্ষার তারিখ', 'date', true],
                ['lsm_kpa', 'LSM — kPa / লিভারের দৃঢ়তা', 'number'],
                ['lisa_db_m', 'LiSA — dB/m', 'number'],
                ['fibrosis_stage', 'Fibrosis Stage / ফাইব্রোসিস', 'select', false, [
                    'F0' => 'F0', 'F1' => 'F1', 'F2' => 'F2',
                    'F3' => 'F3', 'F4' => 'F4',
                ]],
                ['steatosis_grade', 'Steatosis Grade / স্টিয়াটোসিস', 'select', false, [
                    'S0' => 'S0', 'S1' => 'S1', 'S2' => 'S2', 'S3' => 'S3',
                ]],
                ['notes', 'Imaging Notes / বিস্তারিত', 'textarea'],
            ],
            'adherence' => [
                ['assessment_date', 'Assessment Date / মূল্যায়নের তারিখ', 'date', true],
                ['tablets_prescribed', 'Tablets Prescribed / নির্ধারিত ট্যাবলেট', 'number'],
                ['tablets_returned', 'Tablets Returned / ফেরত ট্যাবলেট', 'number'],
                ['missed_doses', 'Missed Doses / বাদ পড়া ডোজ', 'number'],
                ['assessment_method', 'Assessment Method / মূল্যায়ন পদ্ধতি', 'select', false, [
                    'pill_count' => 'Pill count / ট্যাবলেট গণনা',
                    'self_report' => 'Self-report / রোগীর তথ্য',
                    'medication_diary' => 'Medication diary / ওষুধের ডায়েরি',
                ]],
                ['notes', 'Adherence Notes / বিস্তারিত', 'textarea'],
            ],
            'followup' => [
                ['assessment_date', 'Follow-up Date / পর্যবেক্ষণের তারিখ', 'date', true],
                ['progress', 'Patient Progress / রোগীর অগ্রগতি', 'textarea'],
                ['assessment', 'Clinical Assessment / চিকিৎসকের মূল্যায়ন', 'textarea'],
                ['plan', 'Follow-up Plan / পরবর্তী পরিকল্পনা', 'textarea'],
                ['next_visit_date', 'Next Visit Date / পরবর্তী সাক্ষাৎ', 'date'],
            ],
            'education' => [
                ['counselling_date', 'Counselling Date / পরামর্শের তারিখ', 'date', true],
                ['diet_category', 'Diet Plan / খাদ্য পরিকল্পনা', 'select', false, [
                    '1200' => '1200 kcal',
                    '1500' => '1500 kcal',
                    '1800' => '1800 kcal',
                    '2100' => '2100 kcal',
                ]],
                ['diet_advice', 'Diet Advice / খাদ্য পরামর্শ', 'textarea'],
                ['exercise_advice', 'Exercise Advice / ব্যায়ামের পরামর্শ', 'textarea'],
                ['goals', 'Agreed Goals / নির্ধারিত লক্ষ্য', 'textarea'],
                ['notes', 'Education Notes / স্বাস্থ্যশিক্ষা', 'textarea'],
            ],
        ];

        $safetyFields = [
            'fatigue' => 'Fatigue / ক্লান্তি',
            'headache' => 'Headache / মাথাব্যথা',
            'nausea' => 'Nausea / বমিভাব',
            'diarrhea' => 'Diarrhoea / ডায়রিয়া',
            'abdominal_pain' => 'Abdominal Pain / পেটব্যথা',
            'other_adverse_effects' => 'Other Effects / অন্যান্য',
            'any_severe_adverse_effect' => 'Severe Effect / গুরুতর উপসর্গ',
            'hospitalization_due_to_adverse_effect' => 'Hospitalization / হাসপাতালে ভর্তি',
            'dose_reduction_required' => 'Dose Reduction / ডোজ কমানো',
            'temporary_drug_interruption' => 'Temporary Interruption / সাময়িক বন্ধ',
            'permanent_drug_discontinuation' => 'Permanent Discontinuation / স্থায়ীভাবে বন্ধ',
        ];

        $labTests = [
            'ALT' => ['ALT', 'U/L'],
            'AST' => ['AST', 'U/L'],
            'ALP' => ['ALP', 'U/L'],
            'TOTAL_BILIRUBIN' => ['Total Bilirubin', 'mg/dL'],
            'ALBUMIN' => ['Albumin', 'g/dL'],
            'PLATELET_COUNT' => ['Platelet Count', '×10³/µL'],
            'FPG' => ['Fasting Plasma Glucose', 'mg/dL'],
            'HBA1C' => ['HbA1c', '%'],
            'TOTAL_CHOLESTEROL' => ['Total Cholesterol', 'mg/dL'],
            'LDL' => ['LDL', 'mg/dL'],
            'HDL' => ['HDL', 'mg/dL'],
            'TRIGLYCERIDES' => ['Triglycerides', 'mg/dL'],
            'CREATININE' => ['Serum Creatinine', 'mg/dL'],
            'TSH' => ['TSH', 'µIU/mL'],
            'FREE_T4' => ['Free T4', 'ng/dL'],
            'HBSAG' => ['HBsAg', null],
            'ANTI_HCV' => ['Anti-HCV', null],
        ];

        $completedSections = array_values(array_intersect(
            array_keys($sections),
            $completedSections
        ));

        $role = strtolower(trim((string) auth()->user()->role?->name));
        $canEdit = in_array($role, ['admin', 'assistant'], true);

        $percentage = round(
            count($completedSections) / count($sections) * 100
        );
    @endphp

    <div class="record-wizard"
         id="record-wizard"
         data-save-url="{{ $saveUrl }}"
         data-can-edit="{{ $canEdit ? '1' : '0' }}">

        <header class="d-flex justify-content-between align-items-start
                       flex-wrap gap-3 mb-4">
            <div>
                <p class="rw-eyebrow">{{ $trWizard('Clinical Study Record') }}</p>
                <h1 class="h2 mb-2">Patient Record / রোগীর তথ্য</h1>

                <p class="text-secondary mb-0">
                    {{ $patient->full_name }}
                    · {{ $patient->study_code }}
                    · {{ ucwords(str_replace('_', ' ', $studyVisit->time_point)) }}
                </p>
            </div>

            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                {{ $trWizard('Back to Patient') }}
            </a>
        </header>

        <section class="rw-progress-card mb-4"
                 aria-label="{{ $trWizard('Saved record completion') }}">
            <div class="d-flex justify-content-between gap-3 mb-2">
                <span class="fw-semibold">{{ $trWizard('Record Completion') }}</span>
                <strong id="rw-progress-label">
                    {{ count($completedSections) }} / 11 {{ $trWizard('sections') }}
                </strong>
            </div>

            <div class="progress"
                 id="rw-progress"
                 role="progressbar"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 aria-valuenow="{{ $percentage }}"
                 aria-label="{{ $trWizard('Saved record completion') }}">
                <div class="progress-bar"
                     id="rw-progress-bar"
                     style="width: {{ $percentage }}%"></div>
            </div>

            <p class="small text-secondary mb-0 mt-2">
                {{ $trWizard('Completion reflects saved sections.') }}
                {{ $trWizard('Missing information is not treated as normal.') }}
            </p>
        </section>

        <div class="rw-layout">
            <aside class="rw-navigation">
                <div class="rw-step-list"
                     role="tablist"
                     aria-label="{{ $trWizard('Patient record sections') }}"
                     aria-orientation="vertical">

                    @foreach ($sections as $key => [$title, $bangla, $icon])
                       @php
    $complete = in_array($key, $completedSections, true);
@endphp

                        <button type="button"
                                id="tab-{{ $key }}"
                                class="rw-step {{ $loop->first ? 'is-active' : '' }} {{ $complete ? 'is-complete' : '' }}"
                                role="tab"
                                aria-controls="panel-{{ $key }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                tabindex="{{ $loop->first ? '0' : '-1' }}"
                                data-step="{{ $key }}">
                            <span class="rw-step-number">
                                <span data-step-number>{{ $loop->iteration }}</span>
                                <i class="bi bi-check-lg"
                                   data-step-check
                                   aria-hidden="true"></i>
                            </span>

                            <span class="rw-step-copy">
                                <strong>{{ $title }}</strong>
                                <small lang="bn">{{ $bangla }}</small>
                            </span>

                            <span class="visually-hidden" data-step-status>
                                {{ $complete ? $trWizard('Saved complete') : $trWizard('Pending') }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </aside>

            <main class="rw-content">
                <div id="rw-message"
                     class="alert d-none"
                     role="status"
                     aria-live="polite"></div>

                @foreach ($sections as $key => [$title, $bangla, $icon])
                    <section id="panel-{{ $key }}"
                             class="rw-panel"
                             role="tabpanel"
                             aria-labelledby="tab-{{ $key }}"
                             tabindex="0"
                             @if (! $loop->first) hidden @endif>

                        <form class="rw-section-form"
                              method="POST"
                              enctype="multipart/form-data"
                              @if ($saveUrl) action="{{ $saveUrl }}" @endif
                              data-section="{{ $key }}">
                            @csrf

                            <input type="hidden"
                                   name="section"
                                   value="{{ $key }}">

                            <div class="rw-panel-heading">
                                <span class="rw-section-icon">
                                    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                                </span>

                                <div>
                                    <p class="rw-eyebrow mb-1">
                                        @if ($wizardBn)
                                        ১১টি বিভাগের মধ্যে {{ $loop->iteration }} নম্বর বিভাগ
                                    @else
                                        Section {{ $loop->iteration }} of 11
                                    @endif
                                    </p>

                                    <h2 class="h4 mb-1">{{ $title }}</h2>
                                    <p class="text-secondary mb-0" lang="bn">
                                        {{ $bangla }}
                                    </p>
                                </div>
                            </div>

                         <fieldset @disabled(! $canEdit)>
                                <div class="rw-panel-body">
                                   <?php if ($key === 'labs'): ?>
                                        <div class="row g-3 mb-4">
                                            <x-record-field
                                                name="labs.tested_at"
                                                label="Test Date / পরীক্ষার তারিখ"
                                                type="date"
                                                :required="true"
                                                :value="data_get($wizardData, 'labs.tested_at')"
                                            />
                                        </div>

                                        <div class="row g-3">
                                            @foreach ($labTests as $code => [$labName, $unit])
                                                @php
                                                    $range = $labRanges[$code] ?? [];
                                                    $qualitative = in_array(
                                                        $code,
                                                        ['HBSAG', 'ANTI_HCV'],
                                                        true
                                                    );
                                                @endphp

                                                <div class="col-md-6 col-xl-4">
                                                    <div class="rw-lab-field"
                                                         data-field-key="labs.results.{{ $code }}.value">
                                                        <label for="lab-{{ $code }}"
                                                               class="form-label">
                                                            {{ $labName }}
                                                        </label>

                                                        @if ($qualitative)
                                                            <select id="lab-{{ $code }}"
                                                                    name="labs[results][{{ $code }}][value]"
                                                                    class="form-select">
                                                                <option value="">Not recorded</option>

                                                                @foreach ([
                                                                    'positive' => 'Positive',
                                                                    'negative' => 'Negative',
                                                                    'reactive' => 'Reactive',
                                                                    'non-reactive' => 'Non-reactive',
                                                                    'indeterminate' => 'Indeterminate',
                                                                ] as $value => $label)
                                                                    <option value="{{ $value }}"
                                                                            @selected(
                                                                                old(
                                                                                    "labs.results.$code.value",
                                                                                    data_get($wizardData, "labs.results.$code.value")
                                                                                ) === $value
                                                                            )>
                                                                        {{ $label }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <div class="input-group">
                                                                <input id="lab-{{ $code }}"
                                                                       name="labs[results][{{ $code }}][value]"
                                                                       type="number"
                                                                       step="0.0001"
                                                                       class="form-control"
                                                                       value="{{ old(
                                                                           "labs.results.$code.value",
                                                                           data_get($wizardData, "labs.results.$code.value")
                                                                       ) }}"
                                                                       data-lab-input
                                                                       data-normal-min="{{ $range['normal_min'] ?? '' }}"
                                                                       data-normal-max="{{ $range['normal_max'] ?? '' }}"
                                                                       data-critical-min="{{ $range['critical_min'] ?? '' }}"
                                                                       data-critical-max="{{ $range['critical_max'] ?? '' }}"
                                                                       aria-describedby="range-{{ $code }}">

                                                                <span class="input-group-text">
                                                                    {{ $unit }}
                                                                </span>
                                                            </div>
                                                        @endif

                                                        <div id="range-{{ $code }}"
                                                             class="form-text">
                                                            @if (! $qualitative)
                                                                @if (
                                                                    isset($range['normal_min']) ||
                                                                    isset($range['normal_max'])
                                                                )
                                                                    Reference:
                                                                    {{ $range['normal_min'] ?? '—' }}
                                                                    –
                                                                    {{ $range['normal_max'] ?? '—' }}
                                                                    {{ $unit }}
                                                                @else
                                                                    Reference range not supplied.
                                                                @endif
                                                            @else
                                                                Select the reported result.
                                                            @endif
                                                        </div>

                                                        <div class="rw-lab-status small mt-2"
                                                             data-lab-status
                                                             aria-live="polite"></div>

                                                        <div class="invalid-feedback"
                                                             data-field-error></div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                   <?php elseif ($key === 'safety'): ?>
                                        <div class="row g-3">
                                            <x-record-field
                                                name="safety.assessment_date"
                                                label="Assessment Date / মূল্যায়নের তারিখ"
                                                type="date"
                                                :required="true"
                                                :value="data_get($wizardData, 'safety.assessment_date')"
                                            />

                                            @foreach ($safetyFields as $field => $label)
                                                <x-record-field
                                                    :name="'safety.' . $field"
                                                    :label="$label"
                                                    type="select"
                                                    :options="[
                                                        '0' => 'Absent / No',
                                                        '1' => 'Present / Yes',
                                                    ]"
                                                    :value="data_get($wizardData, 'safety.' . $field)"
                                                />
                                            @endforeach

                                            <x-record-field
                                                name="safety.notes"
                                                label="Safety Notes / বিস্তারিত"
                                                type="textarea"
                                                :value="data_get($wizardData, 'safety.notes')"
                                            />
                                        </div>

                                 <?php elseif ($key === 'consent'): ?>
                                        <div class="rw-consent-copy mb-4" lang="bn">
                                            <h3 class="h6">অবগত সম্মতি</h3>

                                            @if (! empty($approvedConsentText))
                                                <div style="white-space: pre-wrap">{{ $approvedConsentText }}</div>
                                            @else
                                                <p class="mb-0">
                                                    রোগীকে অনুমোদিত গবেষণার তথ্যপত্র ও
                                                    সম্মতিপত্র পড়তে দিন এবং প্রয়োজনীয়
                                                    বিষয়গুলো ব্যাখ্যা করুন।
                                                </p>
                                            @endif
                                        </div>

                                        <div class="row g-3">
                                            <x-record-field
                                                name="consent.consent_version_id"
                                                label="Consent Version / সম্মতিপত্রের সংস্করণ"
                                                type="select"
                                                :required="true"
                                                :options="$consentVersions->pluck('version_code', 'id')->all()"
                                                :value="data_get($wizardData, 'consent.consent_version_id')"
                                            />

                                            <x-record-field
                                                name="consent.signed_at"
                                                label="Signed Date & Time / স্বাক্ষরের সময়"
                                                type="datetime-local"
                                                :required="true"
                                                :value="data_get($wizardData, 'consent.signed_at')"
                                            />

                                            <div class="col-12">
                                                <label for="wizard-consent-file"
                                                       class="form-label">
                                                    Signed Document / স্বাক্ষরিত কপি
                                                </label>

                                                <input id="wizard-consent-file"
                                                       name="consent[signed_document]"
                                                       type="file"
                                                       accept=".pdf,.jpg,.jpeg,.png"
                                                       class="form-control">

                                                <div class="form-text">
                                                    {{ $trWizard('PDF, JPEG or PNG.') }}
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-check">
                                                    <input id="wizard-consent-confirmed"
                                                           name="consent[confirmed]"
                                                           type="checkbox"
                                                           value="1"
                                                           class="form-check-input"
                                                           required>

                                                    <label for="wizard-consent-confirmed"
                                                           class="form-check-label">
                                                        I confirm that consent was obtained.
                                                        / অবগত সম্মতি গ্রহণ করা হয়েছে।
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                    <?php else: ?>
                                        <div class="row g-3">
                                            @foreach ($fields[$key] ?? [] as $field)
                                                <x-record-field
                                                    :name="$key . '.' . $field[0]"
                                                    :label="$field[1]"
                                                    :type="$field[2]"
                                                    :required="$field[3] ?? false"
                                                    :options="$field[4] ?? []"
                                                    :value="data_get($wizardData, $key . '.' . $field[0])"
                                                />
                                            @endforeach
                                        </div>
                                   <?php endif; ?>
                                </div>
                            </fieldset>

                            <footer class="rw-actions">
                                <button type="button"
                                        class="btn btn-outline-secondary rounded-pill"
                                        data-previous
                                        @disabled($loop->first)>
                                    <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>
                                    {{ $trWizard('Previous') }}
                                </button>

                                <div class="d-flex flex-wrap gap-2">
                                    @if ($canEdit)
                                        <button type="submit"
                                                class="btn btn-success rounded-pill"
                                                data-save-mode="save"
                                                @disabled(! $saveUrl)>
                                            <span class="spinner-border spinner-border-sm me-2"
                                                  data-save-spinner
                                                  aria-hidden="true"
                                                  hidden></span>
                                            <i class="bi bi-check2-circle me-2"
                                               data-save-icon
                                               aria-hidden="true"></i>
                                            {{ $trWizard('Save') }}
                                        </button>

                                        <button type="submit"
                                                class="btn btn-success rounded-pill"
                                                data-save-mode="next"
                                                @disabled(! $saveUrl)>
                                            <span class="spinner-border spinner-border-sm me-2"
                                                  data-save-spinner
                                                  aria-hidden="true"
                                                  hidden></span>
                                            <i class="bi bi-arrow-right-circle me-2"
                                               data-save-icon
                                               aria-hidden="true"></i>
                                            {{ $loop->last ? $trWizard('Save & Finish') : $trWizard('Save & Next') }}
                                        </button>
                                    @else
                                        <button type="button"
                                                class="btn btn-primary rounded-pill"
                                                data-next
                                                @disabled($loop->last)>
                                            {{ $trWizard('Next') }}
                                            <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </footer>
                        </form>
                    </section>
                @endforeach
            </main>
        </div>
    </div>
@endsection
@push('scripts')
<script>
(() => {
    const root = document.getElementById('record-wizard');

    if (!root) return;

    const tabs = [...root.querySelectorAll('[data-step]')];
    const panels = [...root.querySelectorAll('.rw-panel')];
    const message = document.getElementById('rw-message');

    let current = 0;
    let busy = false;

    function notify(text, type = 'success') {
        message.textContent = text;
        message.className = `alert alert-${type}`;
    }

    function activate(index, focusTab = false) {
        if (busy || index < 0 || index >= tabs.length) return;

        current = index;

        tabs.forEach((tab, position) => {
            const active = position === index;

            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.tabIndex = active ? 0 : -1;
            panels[position].hidden = !active;
        });

        if (focusTab) tabs[index].focus();
    }

    function updateProgress() {
        const complete = tabs.filter(
            tab => tab.classList.contains('is-complete')
        ).length;

        const percentage = Math.round(complete / tabs.length * 100);

        document.getElementById('rw-progress-label').textContent =
            `${complete} / ${tabs.length} ${ {{ Illuminate\Support\Js::from($trWizard('sections')) }} }`;

        document.getElementById('rw-progress-bar').style.width =
            `${percentage}%`;

        document.getElementById('rw-progress')
            .setAttribute('aria-valuenow', percentage);
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(index));

        tab.addEventListener('keydown', event => {
            let target = null;

            if (['ArrowDown', 'ArrowRight'].includes(event.key)) {
                target = (index + 1) % tabs.length;
            }

            if (['ArrowUp', 'ArrowLeft'].includes(event.key)) {
                target = (index - 1 + tabs.length) % tabs.length;
            }

            if (event.key === 'Home') target = 0;
            if (event.key === 'End') target = tabs.length - 1;

            if (target !== null) {
                event.preventDefault();
                activate(target, true);
            }
        });
    });

    root.querySelectorAll('[data-previous]').forEach(button => {
        button.addEventListener('click', () => activate(current - 1));
    });

    root.querySelectorAll('[data-next]').forEach(button => {
        button.addEventListener('click', () => activate(current + 1));
    });

    function numericLimit(input, key) {
        const raw = input.dataset[key];

        if (raw === undefined || raw.trim() === '') return null;

        const number = Number(raw);

        return Number.isFinite(number) ? number : null;
    }

    function evaluateLab(input) {
        const card = input.closest('.rw-lab-field');
        const status = card.querySelector('[data-lab-status]');

        card.classList.remove('is-borderline', 'is-critical');
        status.textContent = '';

        if (input.value.trim() === '' || !input.validity.valid) return;

        const value = Number(input.value);
        if (!Number.isFinite(value)) return;

        const normalMin = numericLimit(input, 'normalMin');
        const normalMax = numericLimit(input, 'normalMax');
        const criticalMin = numericLimit(input, 'criticalMin');
        const criticalMax = numericLimit(input, 'criticalMax');

        const critical =
            (criticalMin !== null && value < criticalMin) ||
            (criticalMax !== null && value > criticalMax);

        const abnormal =
            (normalMin !== null && value < normalMin) ||
            (normalMax !== null && value > normalMax);

        if (critical) {
            card.classList.add('is-critical');
            status.textContent = {{ Illuminate\Support\Js::from($trWizard('Beyond supplied critical limit')) }};
        } else if (abnormal) {
            card.classList.add('is-borderline');

            status.textContent =
                normalMin !== null && value < normalMin
                    ? {{ Illuminate\Support\Js::from($trWizard('↓ Below reference range')) }}
                    : {{ Illuminate\Support\Js::from($trWizard('↑ Above reference range')) }};
        } else if (normalMin !== null || normalMax !== null) {
            status.textContent = {{ Illuminate\Support\Js::from($trWizard('Within supplied reference limits')) }};
        }
    }

    root.querySelectorAll('[data-lab-input]').forEach(input => {
        input.addEventListener('input', () => evaluateLab(input));
        evaluateLab(input);
    });

    root.querySelectorAll('.rw-section-form').forEach(form => {
        form.addEventListener('submit', async event => {
            event.preventDefault();

            const endpoint = root.dataset.saveUrl;

            if (!endpoint || busy || !form.reportValidity()) return;

            const submitter = event.submitter;
            const next = submitter?.dataset.saveMode === 'next';
            const section = form.dataset.section;

            form.querySelectorAll('.is-invalid').forEach(input => {
                input.classList.remove('is-invalid');
            });

            form.querySelectorAll('[data-field-error]').forEach(error => {
                error.textContent = '';
            });

            const buttons = [...root.querySelectorAll(
                '.rw-actions button, [data-step]'
            )];

            const disabledStates = buttons.map(button => button.disabled);

            busy = true;
            buttons.forEach(button => button.disabled = true);

            submitter?.querySelector('[data-save-spinner]')
                ?.removeAttribute('hidden');

            const icon = submitter?.querySelector('[data-save-icon]');
            if (icon) icon.hidden = true;

            form.setAttribute('aria-busy', 'true');

            let moveNext = false;

            try {
                const response = await fetch(endpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });

                if (response.status === 401 || response.status === 419) {
                    throw new Error(
                        {{ Illuminate\Support\Js::from($trWizard('Your session expired. Sign in again before saving.')) }}
                    );
                }

                const contentType = response.headers.get('content-type') || '';

                if (!contentType.includes('application/json')) {
                    throw new Error(
                        {{ Illuminate\Support\Js::from($trWizard('The save could not be confirmed. Please try again.')) }}
                    );
                }

                const result = await response.json();

                if (response.status === 422) {
                    const errors = result.errors || {};

                    Object.entries(errors).forEach(([key, messages]) => {
                        const container = [...form.querySelectorAll(
                            '[data-field-key]'
                        )].find(field => field.dataset.fieldKey === key);

                        container?.querySelector('input, select, textarea')
                            ?.classList.add('is-invalid');

                        const error = container?.querySelector(
                            '[data-field-error]'
                        );

                        if (error) error.textContent = messages[0];
                    });

                    const firstMessage = Object.values(errors)
                        .flat()[0];

                    throw new Error(
                        firstMessage || {{ Illuminate\Support\Js::from($trWizard('Please check the highlighted fields.')) }}
                    );
                }

                if (!response.ok || result.saved !== true) {
                    throw new Error(
                        result.message || {{ Illuminate\Support\Js::from($trWizard('Unable to save this section.')) }}
                    );
                }

                const tab = tabs.find(tab => tab.dataset.step === section);

                // Only the server can confirm completion.
                tab.classList.toggle('is-complete', result.complete === true);

                tab.querySelector('[data-step-status]').textContent =
                    result.complete === true ? {{ Illuminate\Support\Js::from($trWizard('Saved complete')) }} : {{ Illuminate\Support\Js::from($trWizard('Pending')) }};

                updateProgress();
                notify(result.message || {{ Illuminate\Support\Js::from($trWizard('Section saved successfully.')) }});

                moveNext = next && current < tabs.length - 1;
            } catch (error) {
                notify(error.message || {{ Illuminate\Support\Js::from($trWizard('Unable to save. Please try again.')) }}, 'danger');
            } finally {
                busy = false;

                buttons.forEach((button, index) => {
                    button.disabled = disabledStates[index];
                });

                submitter?.querySelector('[data-save-spinner]')
                    ?.setAttribute('hidden', '');

                if (icon) icon.hidden = false;

                form.removeAttribute('aria-busy');
            }

            if (moveNext) activate(current + 1);
        });
    });
})();
</script>
@endpush