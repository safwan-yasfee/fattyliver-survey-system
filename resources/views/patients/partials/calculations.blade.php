@php
    $calcBn = app()->getLocale() === 'bn';

    $calcLabels = [
        'Calculated Results' => 'গণনাকৃত ফলাফল',
        'Calculated from saved information. Save your changes to update these results.' =>
            'সংরক্ষিত তথ্য থেকে গণনা করা হয়েছে। ফলাফল হালনাগাদ করতে পরিবর্তনগুলো সংরক্ষণ করুন।',
        'Age' => 'বয়স',
        'years' => 'বছর',
        'Not calculated' => 'গণনা করা হয়নি',
        'BMI' => 'BMI',
        'FIB-4' => 'FIB-4',
        'Lab assessment:' => 'ল্যাবরেটরি মূল্যায়ন:',
        'Assessment date' => 'মূল্যায়নের তারিখ',
        'Assessment Date' => 'মূল্যায়নের তারিখ',
        'Visit date' => 'ভিজিটের তারিখ',
        'Visit Date' => 'ভিজিটের তারিখ',
        'Due date' => 'নির্ধারিত তারিখ',
        'Due Date' => 'নির্ধারিত তারিখ',
        'Changes From Baseline' => 'প্রাথমিক পরিমাপ থেকে পরিবর্তন',
        'Measurement' => 'পরিমাপ',
        'Baseline' => 'প্রাথমিক',
        'Current' => 'বর্তমান',
        'Difference' => 'পার্থক্য',
        'Change (%)' => 'পরিবর্তন (%)',
        'Weight' => 'ওজন',
        'Body Weight' => 'শরীরের ওজন',
        'Body weight' => 'শরীরের ওজন',
        'Height' => 'উচ্চতা',
        'Waist Circumference' => 'কোমরের পরিধি',
        'Waist circumference' => 'কোমরের পরিধি',
        'Systolic Blood Pressure' => 'সিস্টোলিক রক্তচাপ',
        'Diastolic Blood Pressure' => 'ডায়াস্টোলিক রক্তচাপ',
        'Systolic BP' => 'সিস্টোলিক রক্তচাপ',
        'Diastolic BP' => 'ডায়াস্টোলিক রক্তচাপ',
        'Heart Rate' => 'হৃদস্পন্দনের হার',
        'Heart rate' => 'হৃদস্পন্দনের হার',
        'Negative values mean a decrease from baseline. Missing measurements are not treated as zero.' =>
            'ঋণাত্মক মান প্রাথমিক পরিমাপের তুলনায় হ্রাস নির্দেশ করে। অনুপলব্ধ পরিমাপকে শূন্য হিসেবে গণ্য করা হয় না।',
    ];

    $trCalc = static fn(string $text): string =>
        $calcBn ? ($calcLabels[$text] ?? $text) : $text;
@endphp

<section class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">

        <h2 class="h5 mb-3">
            {{ $trCalc('Calculated Results') }}
        </h2>

        <p class="text-secondary small">
            {{ $trCalc('Calculated from saved information. Save your changes to update these results.') }}
        </p>

        <div class="row g-3">

            {{-- Patient Age --}}

            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">

                    <h3 class="h6 text-secondary">
                        {{ $trCalc('Age') }}
                    </h3>

                    <p class="fs-4 fw-bold mb-1">
                        {{ $calculations['age'] !== null
                            ? $calculations['age'] . ' ' . $trCalc('years')
                            : $trCalc('Not calculated') }}
                    </p>

                    @if ($calculations['reference_date'])
                        <p class="small text-secondary mb-0">

                            {{ $trCalc((string) $calculations['date_source']) }}:

                            {{ $calculations['reference_date'] }}

                        </p>
                    @endif

                </div>
            </div>


            {{-- Body Mass Index --}}

            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">

                    <h3 class="h6 text-secondary">BMI</h3>

                    <p class="fs-4 fw-bold mb-0">
                        {{ $calculations['bmi'] !== null
                            ? number_format($calculations['bmi'], 2) . ' kg/m²'
                            : $trCalc('Not calculated') }}
                    </p>

                </div>
            </div>


            {{-- FIB-4 Score --}}

            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100">

                    <h3 class="h6 text-secondary">FIB-4</h3>

                    <p class="fs-4 fw-bold mb-1">
                        {{ $calculations['fib4'] !== null
                            ? number_format($calculations['fib4'], 2)
                            : $trCalc('Not calculated') }}
                    </p>

                    @if ($calculations['fib4_date'])
                        <p class="small text-secondary mb-1">

                            {{ $trCalc('Lab assessment:') }}

                            {{ $calculations['fib4_date'] }}

                        </p>
                    @endif

                    <p class="small text-secondary mb-0">
                        {{ $calculations['fib4_message'] }}
                    </p>

                </div>
            </div>

        </div>


        {{-- Changes From Baseline --}}

        @if ($calculations['changes'])

            <h3 class="h6 mt-4 mb-3">
                {{ $trCalc('Changes From Baseline') }}
            </h3>

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            @foreach ([
                                'Measurement',
                                'Baseline',
                                'Current',
                                'Difference',
                                'Change (%)'
                            ] as $heading)

                                <th scope="col">
                                    {{ $trCalc($heading) }}
                                </th>

                            @endforeach
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($calculations['changes'] as $change)

                            <tr>
                                <td>
                                    {{ $trCalc($change['label']) }}

                                    ({{ $change['unit'] }})
                                </td>

                                <td>
                                    {{ $change['baseline'] !== null
                                        ? number_format((float) $change['baseline'], 2)
                                        : '—' }}
                                </td>

                                <td>
                                    {{ $change['current'] !== null
                                        ? number_format((float) $change['current'], 2)
                                        : '—' }}
                                </td>

                                <td>
                                    @if ($change['difference'] !== null)

                                        {{ $change['difference'] > 0 ? '+' : '' }}{{ number_format($change['difference'], 2) }}

                                    @else

                                        —

                                    @endif
                                </td>

                                <td>
                                    @if ($change['percentage_change'] !== null)

                                        {{ $change['percentage_change'] > 0 ? '+' : '' }}{{ number_format($change['percentage_change'], 2) }}%

                                    @else

                                        —

                                    @endif
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <p class="small text-secondary mt-2 mb-0">
                {{ $trCalc('Negative values mean a decrease from baseline. Missing measurements are not treated as zero.') }}
            </p>

        @endif

    </div>
</section>