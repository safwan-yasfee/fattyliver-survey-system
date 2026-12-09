@extends('layouts.patients')

@section('title', __('report_messages.title'))

@section('content')
@can('view-patient-records')
@php
    $englishReportMessages = trans(
        'report_messages',
        [],
        'en'
    );

    $translateSystemNote = static function (
        ?string $message
    ) use ($englishReportMessages): string {

        if ($message === null || $message === '') {
            return '';
        }

        if (!is_array($englishReportMessages)) {
            return $message;
        }

        $key = array_search(
            $message,
            $englishReportMessages,
            true
        );

        return $key !== false
            ? __('report_messages.' . $key)
            : $message;
    };
@endphp

<div class="modern-page">

    {{-- Page header --}}

    <header class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <p class="page-eyebrow mb-2">
                {{ __('report_messages.eyebrow') }}
            </p>

            <h1 class="page-title mb-1">
                {{ __('report_messages.title') }}
            </h1>

            <p class="text-secondary mb-0">
                {{ __('report_messages.intro') }}
            </p>

        </div>

        <a href="{{ route('dashboard.research.patients') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>

            {{ __('report_messages.patient_list') }}

        </a>

    </header>


    {{-- Research patient banner --}}

    <div class="modern-banner mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3"
         style="background: linear-gradient(120deg, #104c50, #168477);">

        <div>

            <p class="small text-white-50 mb-1">
                {{ __('report_messages.study_code') }}
            </p>

            <h2 class="h4 fw-bold text-white">
                {{ $patient->study_code }}
            </h2>

            <p class="text-white-50 mb-0">
                {{ __('report_messages.longitudinal') }}
            </p>

        </div>

        <span class="badge bg-light text-dark">

            {{ __('report_messages.baseline_vs_month12') }}

        </span>

    </div>


    {{-- Assessment dates --}}

    <div class="row g-3 mb-4">

        @foreach ([
            [
                __('report_messages.baseline_assessment'),
                $baselineVisit?->assessment_date
            ],
            [
                __('report_messages.month12_assessment'),
                $month12Visit?->assessment_date
            ]
        ] as [$label, $date])

            <div class="col-md-6">

                <div class="modern-card mb-0 h-100 d-flex align-items-center gap-3">

                    <div class="modern-avatar">

                        <i class="bi bi-calendar2-check fs-5"></i>

                    </div>

                    <div>

                        <div class="small text-secondary">
                            {{ $label }}
                        </div>

                        <div class="fs-5 fw-bold">

                            {{ $date?->format('d M Y')
                                ?? __('report_messages.not_recorded') }}

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- Individual score cards --}}

    <div class="row g-3 mb-4">

        @foreach ($rows as $row)

            <div class="col-sm-6 col-xl-3">

                <section class="modern-card mb-0 h-100">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h2 class="section-title mb-0">

                            {{ $row['label'] }}

                        </h2>

                        <div class="modern-avatar">

                            <i class="bi bi-activity"></i>

                        </div>

                    </div>

                    <p class="small text-secondary">

                        {{ $translateSystemNote($row['method']) }}

                    </p>

                    <div class="row g-2">

                        @foreach ([
                            'baseline' => __('report_messages.baseline'),
                            'month12' => __('report_messages.month12')
                        ] as $key => $label)

                            <div class="col-6">

                                <div class="bg-light rounded-3 p-3 h-100">

                                    <div class="small text-secondary mb-2">

                                        {{ $label }}

                                    </div>

                                    <div class="fw-bold text-primary">

                                        {{ $row[$key] !== null
                                            ? number_format(
                                                (float) $row[$key],
                                                $row['precision']
                                            )
                                            : (
                                                $row['label'] === 'FAST'
                                                    ? __('report_messages.not_recorded')
                                                    : __('report_messages.not_calculated')
                                            )
                                        }}

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="border-top mt-3 pt-3">

                        <div class="small text-secondary mb-1">

                            {{ __('report_messages.numeric_change') }}

                        </div>

                        <div class="fs-5 fw-bold">

                            @if ($row['difference'] !== null)

                                {{ $row['difference'] > 0 ? '+' : '' }}{{ number_format(
                                    $row['difference'],
                                    $row['precision']
                                ) }}

                            @else

                                <span class="small text-secondary">

                                    {{ __('report_messages.not_available') }}

                                </span>

                            @endif

                        </div>

                    </div>

                </section>

            </div>

        @endforeach

    </div>


    {{-- Comparison table --}}

    <section class="modern-card">

        <h2 class="section-title">

            <i class="bi bi-bar-chart me-2"></i>

            {{ __('report_messages.comparison_heading') }}

        </h2>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>

                        <th scope="col">

                            {{ __('report_messages.score') }}

                        </th>

                        <th scope="col">

                            {{ __('report_messages.method') }}

                        </th>

                        <th scope="col">

                            {{ __('report_messages.baseline') }}

                        </th>

                        <th scope="col">

                            {{ __('report_messages.month12') }}

                        </th>

                        <th scope="col">

                            {{ __('report_messages.numeric_change') }}

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($rows as $row)

                        <tr>

                            <th scope="row">

                                <span class="badge text-bg-light">

                                    {{ $row['label'] }}

                                </span>

                            </th>

                            <td>

                                {{ $translateSystemNote($row['method']) }}

                            </td>

                            @foreach ([
                                'baseline' => 'baseline_date',
                                'month12' => 'month12_date'
                            ] as $key => $dateKey)

                                <td>

                                    @if ($row[$key] !== null)

                                        <strong>

                                            {{ number_format(
                                                (float) $row[$key],
                                                $row['precision']
                                            ) }}

                                        </strong>

                                    @else

                                        <span class="text-secondary">

                                            {{ $row['label'] === 'FAST'
                                                ? __('report_messages.not_recorded')
                                                : __('report_messages.not_calculated')
                                            }}

                                        </span>

                                    @endif

                                    <div class="small text-secondary mt-1">

                                        {{ $row[$dateKey]
                                            ?? __('report_messages.date_unavailable') }}

                                    </div>

                                </td>

                            @endforeach

                            <td>

                                @if ($row['difference'] !== null)

                                    <span class="fw-semibold">

                                        {{ $row['difference'] > 0 ? '+' : '' }}{{ number_format(
                                            $row['difference'],
                                            $row['precision']
                                        ) }}

                                    </span>

                                @else

                                    <span class="text-secondary">

                                        {{ __('report_messages.not_available') }}

                                    </span>

                                    <div class="small text-secondary">

                                        {{ $translateSystemNote(
                                            $row['comparison_note']
                                        ) }}

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        {{-- Clinical comparison disclaimer --}}

        <div class="alert alert-info small mt-4 mb-0">

            <strong>

                {{ __('report_messages.comparison_method') }}

            </strong>

            {{ __('report_messages.comparison_description') }}

        </div>

    </section>


    {{-- Calculation and report details --}}

    <section class="modern-card">

        <h2 class="section-title">

            <i class="bi bi-calculator me-2"></i>

            {{ __('report_messages.details') }}

        </h2>

        <div class="accordion" id="scoreDetails">

            @foreach ($rows as $row)

                @php

                    if ($row['label'] === 'FAST') {

                        // Preserve the original externally reported
                        // source text. Translate only the missing-data
                        // fallback message.

                        $baselineNote =
                            $baselineVisit?->recordedFibrosisScore?->fast_source
                            ?? __('report_messages.external_score_missing');

                        $month12Note =
                            $month12Visit?->recordedFibrosisScore?->fast_source
                            ?? __('report_messages.external_score_missing');

                    } else {

                        $baselineNote = $translateSystemNote(
                            $row['baseline_note']
                        );

                        $month12Note = $translateSystemNote(
                            $row['month12_note']
                        );

                    }

                @endphp

                <div class="accordion-item rounded-3 mb-3 overflow-hidden">

                    <h3 class="accordion-header">

                        <button class="accordion-button collapsed fw-semibold"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#score-detail-{{ $loop->index }}"
                                aria-expanded="false"
                                aria-controls="score-detail-{{ $loop->index }}">

                            {{ $row['label'] }}

                            —

                            {{ $translateSystemNote($row['method']) }}

                        </button>

                    </h3>

                    <div id="score-detail-{{ $loop->index }}"
                         class="accordion-collapse collapse">

                        <div class="accordion-body">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <div class="bg-light rounded-3 p-3 h-100">

                                        <h4 class="h6 fw-bold">

                                            {{ __('report_messages.baseline') }}

                                        </h4>

                                        <div class="preserve-text">

                                            {{ $baselineNote }}

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="bg-light rounded-3 p-3 h-100">

                                        <h4 class="h6 fw-bold">

                                            {{ __('report_messages.month12') }}

                                        </h4>

                                        <div class="preserve-text">

                                            {{ $month12Note }}

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </section>


    {{-- Confidentiality footer --}}

    <p class="small text-secondary text-center">

        <i class="bi bi-shield-lock me-1"></i>

        {{ __('report_messages.confidentiality') }}

    </p>

</div>
@endcan
@endsection