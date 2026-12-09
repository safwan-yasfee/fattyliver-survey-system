@php
    $translateHistory = static function ($label) {

        $key = 'clinical_history.' . $label;

        $translation = __($key);

        return $translation === $key
            ? $label
            : $translation;
    };
@endphp

@if ($records === null)

    <p class="text-secondary mb-0">

        {{ $translateHistory('Assessment records are not available.') }}

    </p>

@elseif ($records->isEmpty())

    <p class="text-secondary mb-0">

        {{ $translateHistory('No records entered.') }}

    </p>

@else

    @foreach ($records as $record)

        <div class="history-record border rounded p-3 mb-3">

            @if ($records->count() > 1)

                <h4 class="h6 mb-3">

                    {{ $translateHistory('Record') }}

                    {{ $loop->iteration }}

                </h4>

            @endif

            <dl class="row mb-0">

                @foreach ($record as $label => $value)

                    <dt class="col-sm-4">

                        {{ $translateHistory($label) }}

                    </dt>

                    <dd class="col-sm-8 history-value">

                        {{ $value }}

                    </dd>

                @endforeach

            </dl>

        </div>

    @endforeach

@endif