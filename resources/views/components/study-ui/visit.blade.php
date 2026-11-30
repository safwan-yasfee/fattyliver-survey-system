@extends('study-ui.layout')

@section('title', 'Visit record')

@section('content')
    @include('study-ui.partials.patient-header')

    <div class="d-flex gap-2 flex-wrap mb-4">
        <x-study-ui.badge>
            {{ $row['label'] }} · {{ $row['status'] }}
        </x-study-ui.badge>

        <x-study-ui.button
            :href="route('study-ui.suggestion', [$patient, $row['visit']])"
            icon="chat-square-text">
            Doctor suggestion
        </x-study-ui.button>

        @if ($canWrite)
            <x-study-ui.button
                :href="route('patients.visits.vitals.edit', [$patient, $row['visit']])"
                icon="pencil">
                Edit visit data
            </x-study-ui.button>
        @endif
    </div>

    @include('study-ui.partials.score-cards')

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <x-study-ui.card title="Vitals" icon="heart-pulse">
                <dl class="su-summary">
                    @foreach ([
                        'weight_kg' => 'Weight (kg)',
                        'height_cm' => 'Height (cm)',
                        'waist_cm' => 'Waist (cm)',
                        'systolic_bp' => 'Systolic BP (mmHg)',
                        'diastolic_bp' => 'Diastolic BP (mmHg)',
                        'heart_rate' => 'Heart rate (bpm)',
                    ] as $key => $label)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $row['visit']->vitals?->{$key} ?? '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-study-ui.card>
        </div>

        <div class="col-lg-6">
            <x-study-ui.card
                title="Imaging / elastography"
                icon="clipboard-pulse">

                <dl class="su-summary">
                    @foreach ([
                        'lsm_kpa' => 'LSM (kPa)',
                        'cap_db_m' => 'CAP (dB/m)',
                        'lisa_db_m' => 'LiSA (dB/m)',
                        'fibrosis_stage' => 'Reported fibrosis stage',
                        'steatosis_grade' => 'Reported steatosis grade',
                    ] as $key => $label)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>
                                {{ $row['visit']->elastographyResult?->{$key} ?? '—' }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </x-study-ui.card>
        </div>
    </div>

    <x-study-ui.card
        title="Laboratory results"
        icon="clipboard2-data"
        class="mt-4">

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Test</th>
                        <th>Result</th>
                        <th>Unit</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($row['visit']->labResults as $lab)
                        <tr>
                            <td>{{ $lab->labTest?->name ?? 'Unavailable test' }}</td>
                            <td>
                                {{ $lab->result_value ?? $lab->result_text ?? '—' }}
                            </td>
                            <td>{{ $lab->unit ?? '—' }}</td>
                            <td>{{ $lab->tested_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No lab results recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-study-ui.card>
@endsection