@extends('study-ui.layout')

@section('title', 'Visit timeline')

@section('content')
    @include('study-ui.partials.patient-header')

    <div class="su-visit-grid">
        @foreach ($rows as $row)
            @php
                $tone = match ($row['status']) {
                    'Completed' => 'success',
                    'Missed' => 'danger',
                    'Due' => 'warning',
                    default => 'secondary',
                };
            @endphp

            @if ($row['visit'])
                <a class="su-visit su-visit-{{ $tone }}"
                   href="{{ route('study-ui.visit', [$patient, $row['visit']]) }}"
                   aria-label="Open {{ $row['label'] }} visit">
            @else
                <div class="su-visit su-visit-secondary">
            @endif

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <i class="bi bi-calendar2-week su-visit-icon"></i>

                    <x-study-ui.badge :tone="$tone">
                        {{ $row['status'] }}
                    </x-study-ui.badge>
                </div>

                <h2>{{ $row['label'] }}</h2>

                <p class="text-secondary mb-2">
                    {{ $row['visit']?->due_date?->format('d M Y')
                        ?? 'No due date recorded' }}
                </p>

                @if ($row['status'] === 'Completed')
                    <small>
                        <i class="bi bi-check2-circle"></i>
                        Completed
                        {{ $row['visit']->visited_at->format('d M Y') }}
                    </small>
                @elseif ($row['overdue'] && $row['status'] === 'Due')
                    <small class="text-warning-emphasis">
                        Overdue · attendance not yet recorded
                    </small>
                @else
                    <small>
                        {{ $row['visit']
                            ? 'Open visit data'
                            : 'Schedule from patient profile' }}
                    </small>
                @endif

                @if ($row['visit'])
                    <i class="bi bi-arrow-up-right su-visit-arrow"
                       aria-hidden="true"></i>
                @endif

            @if ($row['visit'])
                </a>
            @else
                </div>
            @endif
        @endforeach
    </div>

    @if ($canWrite)
        <details class="su-card mt-3">
            <summary class="fw-semibold">
                Record missed attendance
            </summary>

            <p class="su-helper mt-2">
                Use after staff confirm that the patient missed the visit.
            </p>

            @foreach ($rows as $row)
                @if ($row['visit'] && ! $row['visit']->visited_at)
                    <form
                        class="d-flex flex-wrap gap-2 align-items-center my-2"
                        method="POST"
                        action="{{ route('study-ui.attendance', [$patient, $row['visit']]) }}"
                        data-confirm="Confirm the attendance change for {{ $row['label'] }}?">

                        @csrf
                        @method('PATCH')

                        <span class="me-auto">{{ $row['label'] }}</span>

                        <input type="hidden"
                               name="attendance_status"
                               value="{{ $row['status'] === 'Missed' ? 'due' : 'missed' }}">

                        <x-study-ui.button
                            type="submit"
                            :tone="$row['status'] === 'Missed' ? 'view' : 'delete'"
                            icon="calendar-x">
                            {{ $row['status'] === 'Missed'
                                ? 'Return to Due'
                                : 'Mark Missed' }}
                        </x-study-ui.button>
                    </form>
                @endif
            @endforeach
        </details>
    @endif

    <nav class="d-flex flex-wrap gap-2 mt-3"
         aria-label="Visit suggestions">
        @foreach ($rows as $row)
            @if ($row['visit'])
                <x-study-ui.button
                    :href="route('study-ui.suggestion', [$patient, $row['visit']])"
                    icon="chat-square-text">
                    {{ $row['label'] }} suggestion
                </x-study-ui.button>
            @endif
        @endforeach
    </nav>

    <x-study-ui.card
        title="Lab values across visits"
        icon="activity"
        class="mt-4">

        <p class="su-helper">
            ALT and AST in U/L. Missing or incompatible units appear as gaps.
        </p>

        <div class="su-chart">
            <canvas data-su-chart="labs"
                    role="img"
                    aria-label="ALT and AST across four study visits"></canvas>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Test</th>

                        @foreach ($series['labels'] as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach (['alt' => 'ALT (U/L)', 'ast' => 'AST (U/L)'] as $key => $label)
                        <tr>
                            <th>{{ $label }}</th>

                            @foreach ($series[$key] as $value)
                                <td>{{ $value ?? '—' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-study-ui.card>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <x-study-ui.button
            :href="route('study-ui.scores', $patient)"
            icon="speedometer2">
            Liver scores
        </x-study-ui.button>

        @if ($canExport)
            <x-study-ui.button
                :href="route('study-ui.report', $patient)"
                tone="export"
                icon="printer">
                Patient report
            </x-study-ui.button>
        @endif
    </div>

    @include('study-ui.partials.charts')
@endsection