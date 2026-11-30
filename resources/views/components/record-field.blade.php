@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'options' => [],
    'required' => false,
    'help' => null,
])

@php
    $id = 'field-' . str_replace(['.', '_'], '-', $name);

    $inputName = preg_replace(
        '/\.([^.]+)/',
        '[$1]',
        $name
    );

    $fieldValue = old($name, $value);

    if (is_bool($fieldValue)) {
        $fieldValue = $fieldValue ? '1' : '0';
    }

    $fieldValue = is_scalar($fieldValue)
        ? (string) $fieldValue
        : '';
@endphp

<div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6 col-xl-4' }}"
     data-field-key="{{ $name }}">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}

        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'select')
        <select id="{{ $id }}"
                name="{{ $inputName }}"
                class="form-select"
                @required($required)
                aria-describedby="{{ $id }}-error">
            <option value="">Not recorded / তথ্য নেই</option>

            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}"
                        @selected($fieldValue === (string) $optionValue)>
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $id }}"
                  name="{{ $inputName }}"
                  class="form-control"
                  rows="3"
                  maxlength="10000"
                  @required($required)
                  aria-describedby="{{ $id }}-error">{{ $fieldValue }}</textarea>
    @else
        <input id="{{ $id }}"
               name="{{ $inputName }}"
               type="{{ $type }}"
               class="form-control"
               @if ($type === 'number') step="any" @endif
               value="{{ $fieldValue }}"
               @required($required)
               aria-describedby="{{ $id }}-error">
    @endif

    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif

    <div id="{{ $id }}-error"
         class="invalid-feedback"
         data-field-error></div>
</div>