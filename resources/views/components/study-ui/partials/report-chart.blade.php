@can('view-patient-records')
@php
    $reportChartBn = app()->getLocale() === 'bn';

    $reportChartLabels = [

        'FIB-4 Trend' =>
            'FIB-4 পরিবর্তনের ধারা',

        'APRI Trend' =>
            'APRI পরিবর্তনের ধারা',

        'NFS Trend' =>
            'NFS পরিবর্তনের ধারা',

        'FAST Trend' =>
            'FAST পরিবর্তনের ধারা',

        'BMI Trend' =>
            'BMI পরিবর্তনের ধারা',

        'ALT Trend' =>
            'ALT পরিবর্তনের ধারা',

        'AST Trend' =>
            'AST পরিবর্তনের ধারা',

        'Fibrosis-4 Index' =>
            'ফাইব্রোসিস-৪ সূচক',

        'APRI Score' =>
            'APRI স্কোর',

        'NAFLD Fibrosis Score' =>
            'NAFLD ফাইব্রোসিস স্কোর',

        'Externally recorded score' =>
            'বাহ্যিকভাবে গণনা করে নথিভুক্ত স্কোর',

        'Score' => 'স্কোর',

        'Baseline' => 'প্রাথমিক',
        '3M' => '৩ মাস',
        '6M' => '৬ মাস',
        '12M' => '১২ মাস',

        '3 Months' => '৩ মাস',
        '6 Months' => '৬ মাস',
        '12 Months' => '১২ মাস',

        'No comparable data available.' =>
            'তুলনাযোগ্য তথ্য উপলব্ধ নেই।',
    ];

    $trReportChart = static fn(string $label): string =>
        $reportChartBn
            ? ($reportChartLabels[$label] ?? $label)
            : $label;

    $chartValues = array_values($values);
    $validValues = array_values(array_filter(
        $chartValues,
        fn ($value) => is_numeric($value) && is_finite((float) $value)
    ));

    $width = 460;
    $height = 220;

    $left = 55;
    $right = 25;
    $top = 35;
    $bottom = 45;

    $plotWidth = $width - $left - $right;
    $plotHeight = $height - $top - $bottom;

    $min = count($validValues) ? min($validValues) : 0;
    $max = count($validValues) ? max($validValues) : 1;

    if ($min == $max) {
        $padding = max(abs($min) * 0.1, 0.1);
        $min -= $padding;
        $max += $padding;
    }

    $range = $max - $min;
    $points = [];

    foreach ($chartValues as $index => $value) {
        $x = $left + ($index * $plotWidth /
            max(count($chartValues) - 1, 1));

        $y = is_numeric($value) && is_finite((float) $value)
            ? $top + (($max - (float) $value) / $range) * $plotHeight
            : null;

        $points[] = [
            'x' => $x,
            'y' => $y,
            'value' => $value,
        ];
    }
@endphp

<div class="border rounded-3 p-3 h-100"
     style="break-inside: avoid;">

    <h3 class="h6 fw-bold mb-1">
        {{ $trReportChart($chartTitle) }}
    </h3>

    <small class="text-secondary">
        {{ $trReportChart($chartUnit ?? 'Score') }}
    </small>

    @if (count($validValues))

        <svg viewBox="0 0 {{ $width }} {{ $height }}"
             xmlns="http://www.w3.org/2000/svg"
             role="img"
             aria-label="{{ $trReportChart($chartTitle) }}"
             style="width:100%; height:auto;">

            {{-- Horizontal Grid Lines --}}
            @for ($i = 0; $i <= 4; $i++)
                @php
                    $gridY = $top + ($i * $plotHeight / 4);
                    $gridValue = $max - ($i * $range / 4);
                @endphp

                <line x1="{{ $left }}"
                      y1="{{ $gridY }}"
                      x2="{{ $width - $right }}"
                      y2="{{ $gridY }}"
                      stroke="#e2e8f0"
                      stroke-dasharray="4 4" />

                <text x="{{ $left - 8 }}"
                      y="{{ $gridY + 4 }}"
                      font-size="10"
                      text-anchor="end"
                      fill="#64748b">
                    {{ number_format($gridValue, $chartPrecision ?? 2) }}
                </text>
            @endfor

            {{-- Axes --}}
            <line x1="{{ $left }}"
                  y1="{{ $top }}"
                  x2="{{ $left }}"
                  y2="{{ $height - $bottom }}"
                  stroke="#94a3b8" />

            <line x1="{{ $left }}"
                  y1="{{ $height - $bottom }}"
                  x2="{{ $width - $right }}"
                  y2="{{ $height - $bottom }}"
                  stroke="#94a3b8" />

            {{-- Trend Lines --}}
            @foreach ($points as $index => $point)
                @if (
                    $index > 0 &&
                    $point['y'] !== null &&
                    $points[$index - 1]['y'] !== null
                )
                    <line
                        x1="{{ $points[$index - 1]['x'] }}"
                        y1="{{ $points[$index - 1]['y'] }}"
                        x2="{{ $point['x'] }}"
                        y2="{{ $point['y'] }}"
                        stroke="{{ $chartColor ?? '#176da3' }}"
                        stroke-width="2.5"
                        stroke-linecap="round" />
                @endif
            @endforeach

            {{-- Data Points --}}
            @foreach ($points as $index => $point)

                @if ($point['y'] !== null)

                    <circle cx="{{ $point['x'] }}"
                            cy="{{ $point['y'] }}"
                            r="4.5"
                            fill="{{ $chartColor ?? '#176da3' }}"
                            stroke="white"
                            stroke-width="1.5" />

                    <text x="{{ $point['x'] }}"
                          y="{{ $point['y'] - 12 }}"
                          font-size="10"
                          font-weight="bold"
                          text-anchor="middle"
                          fill="#23384d">
                        {{ number_format(
                            $point['value'],
                            $chartPrecision ?? 2
                        ) }}
                    </text>

                @endif

                {{-- Visit Labels --}}
                <text x="{{ $point['x'] }}"
                      y="{{ $height - 20 }}"
                      font-size="11"
                      text-anchor="middle"
                      fill="#64748b">

                    {{ $trReportChart($chartLabels[$index] ?? '') }}

                </text>

            @endforeach

        </svg>

    @else

        <div class="text-center text-secondary py-5">
            <i class="bi bi-graph-up fs-3 d-block mb-2"></i>
            {{ $trReportChart('No comparable data available.') }}
        </div>

    @endif

</div>
@endcan
