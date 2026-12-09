@can('view-patient-records')
@php
    $reportSvgBn = app()->getLocale() === 'bn';

    $reportSvgLabels = [
        'Baseline' => 'প্রাথমিক',
        '3M' => '৩ মাস',
        '6M' => '৬ মাস',
        '12M' => '১২ মাস',

        '3 Month' => '৩ মাস',
        '6 Month' => '৬ মাস',
        '12 Month' => '১২ মাস',

        '3 Months' => '৩ মাস',
        '6 Months' => '৬ মাস',
        '12 Months' => '১২ মাস',

        'ALT and AST trend; exact values in the following table' =>
            'ALT ও AST পরিবর্তনের ধারা; সঠিক মান পরবর্তী টেবিলে রয়েছে',
    ];

    $trReportSvg = static fn(string $label): string =>
        $reportSvgBn
            ? ($reportSvgLabels[$label] ?? $label)
            : $label;

    $numbers = array_filter(
        array_merge($series['alt'], $series['ast']),
        fn ($value) => is_numeric($value)
    );

    $maximum = max([
        1,
        ...array_map(
            fn ($value) => (float) $value,
            $numbers
        ),
    ]);

    $segments = [];

    foreach ([
        'alt' => '#167b99',
        'ast' => '#14857e'
    ] as $key => $color) {

        $path = '';
        $previous = false;

        foreach ($series[$key] as $index => $value) {

            if (! is_numeric($value)) {

                $previous = false;

                continue;
            }

            $x = 48 + $index * 146;

            $y = 128 -
                ((float) $value / $maximum) * 100;

            $path .= ($previous ? ' L' : ' M')
                . $x . ',' . round($y, 2);

            $previous = true;
        }

        $segments[] = compact('path', 'color');
    }
@endphp

<svg class="su-svg-trend"
     viewBox="0 0 540 170"
     xmlns="http://www.w3.org/2000/svg"
     role="img"
     aria-label="{{ $trReportSvg('ALT and AST trend; exact values in the following table') }}">

    <path d="M40,24 L40,135 L510,135"
          fill="none"
          stroke="#cbd5df"/>

    <text x="5"
          y="25"
          font-size="10"
          fill="#52677b">

        {{ round($maximum, 1) }}

    </text>

    <text x="22"
          y="137"
          font-size="10"
          fill="#52677b">0</text>

    @foreach ($segments as $segment)

        <path d="{{ $segment['path'] }}"
              fill="none"
              stroke="{{ $segment['color'] }}"
              stroke-width="2.5"/>

    @endforeach

    @foreach ($series['labels'] as $index => $label)

        <text x="{{ 48 + $index * 146 }}"
              y="154"
              text-anchor="middle"
              font-size="10"
              fill="#52677b">

            {{ $trReportSvg($label) }}

        </text>

    @endforeach

    <text x="360"
          y="15"
          font-size="11"
          fill="#167b99">ALT</text>

    <text x="415"
          y="15"
          font-size="11"
          fill="#14857e">AST</text>

</svg>
@endcan