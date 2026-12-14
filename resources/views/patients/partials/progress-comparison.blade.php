@php
    $progressRows = collect($progressComparison['rows'])
        ->keyBy('key');

    $currentPoint = $progressComparison['current_point'];

    $displayValue = static function ($measurement) {
        $value = $measurement['value'] ?? null;

        if ($value === null) {
            return '—';
        }

        return is_numeric($value)
            ? rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.')
            : (string) $value;
    };
@endphp

<style>
    .progress-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .progress-heading {
        color: #173650;
        font-size: 1.25rem;
        font-weight: 700;
    }

    .progress-metric {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        height: 100%;
    }

    .progress-metric-value {
        color: #173650;
        font-size: 1.8rem;
        font-weight: 700;
        margin: 8px 0;
    }

    .progress-chart-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        height: 100%;
    }

    .progress-chart {
        position: relative;
        height: 260px;
    }

    .progress-table th {
        background: #173650;
        color: white;
        white-space: nowrap;
        vertical-align: middle;
    }

    .progress-table td {
        vertical-align: middle;
        white-space: nowrap;
    }
</style>

<section class="progress-panel">

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="progress-heading mb-1">
                Patient Progress Comparison
            </h2>

            <p class="text-secondary mb-0">
                Baseline and completed follow-up visits
            </p>
        </div>

        <span class="badge bg-primary">
            {{ $progressComparison['current_label'] }}
        </span>

    </div>

    {{-- Summary cards --}}

    <div class="row g-3 mb-4">

        @foreach (['weight_kg', 'bmi', 'waist_cm', 'systolic_bp'] as $key)

            @php
                $row = $progressRows->get($key);

                $measurement = $row['values'][
                    $currentPoint ?? 'baseline'
                ];
            @endphp

            <div class="col-6 col-xl-3">

                <div class="progress-metric">

                    <div class="text-secondary small">
                        {{ $row['label'] }}
                    </div>

                    <div class="progress-metric-value">
                        {{ $displayValue($measurement) }}

                        <small class="fs-6">
                            {{ $measurement['unit'] }}
                        </small>
                    </div>

                    <div class="small text-secondary">

                        @if ($row['difference'] !== null)

                            {{ $row['difference'] > 0 ? '+' : '' }}

                            {{ $row['difference'] }}

                            {{ $measurement['unit'] }}

                            from Baseline

                        @else

                            No follow-up comparison

                        @endif

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    {{-- Charts --}}

    <div class="row g-3 mb-4" id="patient-progress-charts">
    </div>

    {{-- Detailed comparison table --}}

    <h3 class="h5 fw-bold mb-3">
        Detailed Visit Comparison
    </h3>

    <div class="table-responsive">

        <table class="table table-hover
                      table-bordered progress-table">

            <thead>

                <tr>
                    <th scope="col">Measurement</th>

                    @foreach ($progressComparison['labels'] as $label)
                        <th scope="col">{{ $label }}</th>
                    @endforeach

                    <th scope="col">
                        Difference
                    </th>

                    <th scope="col">
                        Change (%)
                    </th>
                </tr>

            </thead>

            <tbody>

                @foreach (['Vitals', 'Laboratory'] as $category)

                    <tr class="table-light">
                        <td colspan="7" class="fw-bold">
                            {{ $category }}
                        </td>
                    </tr>

                    @foreach ($progressRows->where('category', $category) as $row)

                        <tr>

                            <td class="fw-semibold">
                                {{ $row['label'] }}
                            </td>

                            @foreach ($progressComparison['labels'] as $point => $label)

                                @php
                                    $measurement = $row['values'][$point];
                                @endphp

                                <td>

                                    {{ $displayValue($measurement) }}

                                    @if ($measurement['value'] !== null)
                                        <small class="text-secondary">
                                            {{ $measurement['unit'] }}
                                        </small>
                                    @endif

                                </td>

                            @endforeach

                            <td>

                                @if ($row['difference'] !== null)

                                    {{ $row['difference'] > 0 ? '+' : '' }}

                                    {{ $row['difference'] }}

                                @else
                                    —
                                @endif

                            </td>

                            <td>

                                @if ($row['percentage_change'] !== null)

                                    {{ $row['percentage_change'] > 0 ? '+' : '' }}

                                    {{ $row['percentage_change'] }}%

                                @else
                                    —
                                @endif

                            </td>

                        </tr>

                    @endforeach

                @endforeach

            </tbody>

        </table>

    </div>

    <p class="small text-secondary mb-0">

        Difference and percentage change compare Baseline
        with {{ $progressComparison['current_label'] }}.

        Missing results are not treated as zero.
        Changes do not automatically indicate clinical improvement.

    </p>

</section>

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const progress = {{ \Illuminate\Support\Js::from(
        $progressComparison
    ) }};

    const container = document.getElementById(
        'patient-progress-charts'
    );

    if (!container) return;

    if (typeof Chart === 'undefined') {
        container.textContent = 'Charts could not be loaded.';
        return;
    }

    const points = Object.keys(progress.labels);
    const labels = Object.values(progress.labels);

    const colors = [
        '#2563eb',
        '#0d9488',
        '#d97706',
        '#7c3aed',
        '#e11d48'
    ];

    function normalize(value) {

        return String(value ?? '')
            .toUpperCase()
            .replace(/[^A-Z0-9]/g, '');
    }

    function normalizeUnit(value) {

        const unit = String(value ?? '')
            .toLowerCase()
            .replace(/\s+/g, '');

        return unit === 'iu/l' ? 'u/l' : unit;
    }

    const groups = [
        {
            title: 'Liver Enzyme Trend',
            tests: ['ALT', 'AST', 'ALP'],
            unit: 'U/L'
        },
        {
            title: 'Body Weight Trend',
            tests: ['weight_kg'],
            unit: 'kg'
        },
        {
            title: 'BMI Trend',
            tests: ['bmi'],
            unit: 'kg/m²'
        },
        {
            title: 'Waist Circumference',
            tests: ['waist_cm'],
            unit: 'cm'
        },
        {
            title: 'Blood Pressure Trend',
            tests: ['systolic_bp', 'diastolic_bp'],
            unit: 'mmHg'
        },
        {
            title: 'Lipid Profile Trend',
            tests: [
                'HDL', 'LDL', 'TC', 'TG',
                'HDL Cholesterol',
                'LDL Cholesterol',
                'Total Cholesterol',
                'Triglycerides'
            ],
            unit: 'mg/dL'
        },
        {
            title: 'HbA1c Trend',
            tests: ['HBA1C'],
            unit: '%'
        },
        {
            title: 'Fasting Plasma Glucose',
            tests: ['FPG', 'FBG', 'Fasting Plasma Glucose',
                    'Fasting Blood Glucose'],
            unit: 'mg/dL'
        }
    ];

    groups.forEach(function (group) {

        const testKeys = group.tests.map(normalize);

        const rows = progress.rows.filter(function (row) {

            return [
                row.key,
                row.code,
                row.label
            ].some(value => testKeys.includes(normalize(value)));
        });

        const datasets = rows.map(function (row, index) {

            return {
                label: row.label,

                data: points.map(function (point) {

                    const result = row.values[point];

                    if (
                        typeof result.value !== 'number' ||
                        normalizeUnit(result.unit)
                            !== normalizeUnit(group.unit)
                    ) {
                        return null;
                    }

                    return result.value;
                }),

                borderColor: colors[index % colors.length],
                backgroundColor: colors[index % colors.length],
                borderWidth: 2,
                pointRadius: 5,
                tension: 0.2,
                spanGaps: false
            };

        }).filter(dataset =>
            dataset.data.some(value => value !== null)
        );

        if (!datasets.length) return;

        const column = document.createElement('div');
        column.className = 'col-md-6';

        const card = document.createElement('div');
        card.className = 'progress-chart-box';

        const heading = document.createElement('h4');
        heading.className = 'h6 fw-bold mb-3';
        heading.textContent = group.title;

        const wrapper = document.createElement('div');
        wrapper.className = 'progress-chart';

        const canvas = document.createElement('canvas');
        canvas.setAttribute('aria-label', group.title);
        canvas.setAttribute('role', 'img');

        wrapper.appendChild(canvas);
        card.appendChild(heading);
        card.appendChild(wrapper);
        column.appendChild(card);
        container.appendChild(column);

        new Chart(canvas, {

            type: 'line',

            data: {
                labels: labels,
                datasets: datasets
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    mode: 'index',
                    intersect: false
                },

                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },

                scales: {
                    y: {
                        title: {
                            display: true,
                            text: group.unit
                        }
                    }
                }
            }
        });
    });
});
</script>

@endpush