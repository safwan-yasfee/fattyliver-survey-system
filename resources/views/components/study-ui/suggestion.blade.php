
@extends('layouts.patients')
@section('title', 'Doctor Suggestion')

@section('content')
@php
    $timePoints = [
        'baseline' => 'Baseline',
        'month_3' => '3 Months',
        'month_6' => '6 Months',
        'month_12' => '12 Months',
    ];

    $visitLabel = $timePoints[$studyVisit->time_point]
        ?? $studyVisit->time_point;

    $keyLabs = $studyVisit->labResults->filter(
        fn ($lab) => in_array(
            strtoupper(trim((string) $lab->labTest?->test_code)),
            ['ALT', 'AST', 'PLATELET_COUNT', 'ALBUMIN'],
            true
        )
    );

    $templates = [
        'Diet' => 'Diet: ',
        'Exercise' => 'Exercise: ',
        'Medicine' => 'Medicine: ',
        'Follow-up' => 'Follow-up: ',
    ];

    $fastScheduled = in_array(
        $studyVisit->time_point,
        ['baseline', 'month_12'],
        true
    );

    $scores = [
        'FIB-4' => [
            'value' => $calculations['fib4'] ?? null,
            'precision' => 2,
            'message' => $calculations['fib4_message'] ?? 'Not calculated.',
            'date' => $calculations['fib4_date'] ?? null,
        ],
        'APRI' => [
            'value' => $calculations['apri'] ?? null,
            'precision' => 2,
            'message' => $calculations['apri_message'] ?? 'Not calculated.',
            'date' => $calculations['apri_date'] ?? null,
        ],
        'NFS' => [
            'value' => $calculations['nfs'] ?? null,
            'precision' => 3,
            'message' => $calculations['nfs_message'] ?? 'Not calculated.',
            'date' => $calculations['nfs_date'] ?? null,
        ],
        'FAST' => [
            'value' => $fastScheduled
                ? $studyVisit->recordedFibrosisScore?->fast_score : null,
            'precision' => 5,
            'message' => $fastScheduled
                ? 'Externally recorded score.'
                : 'Not scheduled for this visit.',
            'date' => $fastScheduled
                ? $studyVisit->recordedFibrosisScore?->fast_assessment_date?->format('Y-m-d')
                : null,
        ],
    ];

    $patientSummary = [
        'Patient Name' => $patient->full_name,
        'Study Code' => $patient->study_code,
        'Age at Assessment' => isset($calculations['age'])
            ? $calculations['age'] . ' years' : 'Not available',
        'Sex' => $patient->sex ?? 'Not recorded',
        'Assessment Date' => $studyVisit->assessment_date?->format('d M Y')
            ?? 'Not recorded',
        'BMI' => isset($calculations['bmi'])
            ? number_format($calculations['bmi'], 2) . ' kg/m²'
            : 'Not calculated',
    ];
@endphp

<div class="modern-page">

    {{-- Page Header --}}
    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="page-eyebrow mb-2">CLINICAL WORKSPACE / DOCTOR ADVICE</p>
            <h1 class="page-title mb-1">Doctor Suggestion</h1>
            <p class="text-secondary mb-0">
                Record and review patient-specific clinical advice.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('study-ui.scores', $patient) }}"
               class="btn btn-outline-primary">
                <i class="bi bi-activity me-1"></i> Liver Score Panel
            </a>
            <a href="{{ route('patients.show', $patient) }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Patient Profile
            </a>
        </div>
    </header>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif

    {{-- Patient Banner --}}
    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 fw-bold text-white">{{ $patient->full_name }}</h2>
            <p class="text-white-50 mb-0">
                Study Code: {{ $patient->study_code }}
            </p>
        </div>
        <div>
            <small class="text-white-50">Study Visit</small>
            <div class="fs-5 fw-bold text-white">{{ $visitLabel }}</div>
        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-4">

            {{-- Patient Summary --}}
            <section class="modern-card mb-4">
                <h2 class="section-title">
                    <i class="bi bi-person-vcard me-1"></i> Patient Summary
                </h2>

                <dl class="mb-0">
                    @foreach ($patientSummary as $label => $value)
                        <dt class="small text-secondary">{{ $label }}</dt>
                        <dd class="fw-medium">{{ $value }}</dd>
                    @endforeach
                </dl>
            </section>

            {{-- Liver Scores --}}
            <section class="modern-card mb-4">
                <h2 class="section-title">
                    <i class="bi bi-activity me-1"></i> Liver Scores
                </h2>

                <div class="row g-2">
                    @foreach ($scores as $label => $score)
                        <div class="col-12 col-sm-6 col-lg-12 col-xl-6">
                            <div class="border rounded-3 p-3 h-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="fw-bold">{{ $label }}</small>
                                    <i class="bi bi-lock text-secondary"></i>
                                </div>

                                <div class="fs-4 fw-bold text-primary my-2">
                                    {{ $score['value'] !== null
                                        ? number_format($score['value'], $score['precision'])
                                        : '—' }}
                                </div>

                                <span class="badge {{ $score['value'] !== null
                                    ? 'text-bg-primary'
                                    : 'text-bg-secondary' }}">

                                    @if ($score['value'] !== null)
                                        {{ $label === 'FAST' ? 'Recorded' : 'Calculated' }}
                                    @elseif ($label === 'FAST' && !$fastScheduled)
                                        Not scheduled
                                    @else
                                        Unavailable
                                    @endif
                                </span>

                                <p class="small text-secondary mt-2 mb-2">
                                    {{ $score['message'] }}
                                </p>

                                <small class="text-secondary">
                                    Date: {{ $score['date'] ?? 'Not recorded' }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('study-ui.scores', $patient) }}"
                       class="btn btn-outline-primary">
                        <i class="bi bi-graph-up me-1"></i>
                        View Full Liver Score Panel
                    </a>

                    <a href="{{ route('patients.visits.vitals.edit', [$patient, $studyVisit]) }}"
                       class="btn btn-outline-secondary btn-sm">
                        View Vitals & Calculations
                    </a>

                    <a href="{{ route('patients.visits.labs.edit', [$patient, $studyVisit]) }}"
                       class="btn btn-outline-secondary btn-sm">
                        View Laboratory Results
                    </a>
                </div>

                <p class="small text-secondary mt-3 mb-0">
                    <i class="bi bi-lock me-1"></i>
                    Read-only scores. Clinical interpretation requires clinician review.
                </p>
            </section>

            {{-- Laboratory Summary --}}
            <section class="modern-card mb-4">
                <h2 class="section-title">
                    <i class="bi bi-clipboard2-pulse me-1"></i>
                    Key Laboratory Results
                </h2>

                @forelse ($keyLabs as $lab)
                    <div class="border-bottom py-3">
                        <div class="small text-secondary">
                            {{ $lab->labTest?->name ?? 'Laboratory Test' }}
                        </div>
                        <strong class="text-dark">
                            {{ $lab->result_value ?? $lab->result_text ?? 'Not recorded' }}
                            {{ $lab->unit }}
                        </strong>
                        <div class="small text-secondary">
                            {{ $lab->tested_at?->format('d M Y') ?? 'Date unavailable' }}
                        </div>
                    </div>
                @empty
                    <div class="text-center text-secondary py-3">
                        <i class="bi bi-clipboard2-data fs-3 d-block mb-2"></i>
                        No key laboratory results recorded for this visit.
                    </div>
                @endforelse
            </section>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-8">

            {{-- Doctor Advice --}}
            <section class="modern-card mb-4">
                <h2 class="section-title">
                    <i class="bi bi-chat-square-text me-1"></i>
                    Advice for This Visit
                </h2>

                @can('write-doctor-suggestion')
                    <p class="small text-secondary">
                        Select a template heading and enter patient-specific clinical advice.
                    </p>

                    {{-- Quick Templates --}}
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($templates as $label => $template)
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm suggestion-template"
                                    data-template="{{ $template }}">
                                <i class="bi bi-plus-circle me-1"></i>
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Suggestion Form --}}
                    <form method="POST"
                          action="{{ route('study-ui.suggestion.store', [$patient, $studyVisit]) }}">
                        @csrf

                        <label for="suggestion" class="form-label">
                            Doctor Suggestion / চিকিৎসকের পরামর্শ
                            <span class="text-danger">*</span>
                        </label>

                        <textarea id="suggestion"
                                  name="suggestion"
                                  class="form-control @error('suggestion') is-invalid @enderror"
                                  rows="10"
                                  maxlength="10000"
                                  placeholder="Enter patient-specific clinical advice..."
                                  required>{{ old('suggestion') }}</textarea>

                        @error('suggestion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="suggestion-count"
                             class="small text-secondary text-end mt-2">
                            0 / 10000
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Reset
                            </button>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Save Suggestion
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-secondary mb-0">
                        <i class="bi bi-lock me-1"></i>
                        Doctor suggestions are read-only for your role.
                    </div>
                @endcan
            </section>

            {{-- Suggestion History --}}
            <section class="modern-card mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h2 class="section-title mb-0">
                        <i class="bi bi-clock-history me-1"></i>
                        Suggestion History
                    </h2>
                    <span class="badge text-bg-light">
                        {{ $suggestions->count() }} Records
                    </span>
                </div>

                @forelse ($suggestions as $record)
                    <article class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <strong>
                                    <i class="bi bi-person-circle me-1 text-primary"></i>
                                    {{ $record->author_name ?? 'Author unavailable' }}
                                </strong>
                                <div class="small text-secondary mt-1">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ $record->created_at
                                        ? \Illuminate\Support\Carbon::parse($record->created_at)->format('d M Y, h:i A')
                                        : 'Date unavailable' }}
                                </div>
                            </div>

                            <span class="badge text-bg-primary">
                                {{ $timePoints[$record->time_point] ?? $record->time_point }}
                            </span>
                        </div>

                        <div class="bg-light rounded-3 p-3 preserve-text"
                             style="overflow-wrap: anywhere;">{{ $record->suggestion }}</div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                            <small class="text-secondary">
                                Reference: ADV-{{ $record->id }}
                            </small>

                            <a href="{{ route('study-ui.suggestion.print', [
                                $patient, $record->visit_id, $record->id
                            ]) }}"
                               class="btn btn-outline-primary btn-sm"
                               target="_blank" rel="noopener">
                                <i class="bi bi-printer me-1"></i> Print Advice
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="text-center text-secondary py-4">
                        <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                        No doctor suggestions recorded.
                    </div>
                @endforelse
            </section>
        </div>
    </div>

    {{-- Confidentiality Notice --}}
    <p class="small text-secondary text-center">
        <i class="bi bi-shield-lock me-1"></i>
        Confidential clinical advice — authorized access only.
    </p>

</div>
@endsection

@push('scripts')
<script>
    (() => {
        const textarea = document.getElementById('suggestion');
        const counter = document.getElementById('suggestion-count');

        if (!textarea || !counter) return;

        const updateCounter = () => {
            counter.textContent = textarea.value.length + ' / 10000';
        };

        document.querySelectorAll('.suggestion-template').forEach(button => {
            button.addEventListener('click', () => {
                const addition =
                    (textarea.value ? '\n\n' : '') + button.dataset.template;

                if (textarea.value.length + addition.length > 10000) return;

                textarea.value += addition;
                textarea.focus();
                updateCounter();
            });
        });

        textarea.addEventListener('input', updateCounter);
        textarea.form.addEventListener('reset', () => {
            setTimeout(updateCounter, 0);
        });

        updateCounter();
    })();
</script>
@endpush
