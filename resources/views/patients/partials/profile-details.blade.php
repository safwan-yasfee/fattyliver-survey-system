@php
    $isBangla = app()->getLocale() === 'bn';

    $residenceLabels = [
        'Urban' => $isBangla ? 'শহরাঞ্চল' : 'Urban',
        'Rural' => $isBangla ? 'গ্রামাঞ্চল' : 'Rural',
    ];
@endphp

<div class="row g-3 mb-3">

    {{-- Occupation --}}

    <div class="col-md-6">

        <label for="occupation" class="form-label">

            {{ $isBangla ? 'পেশা' : 'Occupation' }}

        </label>

        <input
            id="occupation"
            name="occupation"
            type="text"
            class="form-control @error('occupation') is-invalid @enderror"
            maxlength="150"
            value="{{ old('occupation', $patient?->occupation) }}"
            placeholder="{{ $isBangla
                ? 'রোগীর পেশা লিখুন'
                : 'Enter patient occupation' }}"
        >

        @error('occupation')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>


    {{-- Education Level --}}

    <div class="col-md-6">

        <label for="education_level" class="form-label">

            {{ $isBangla ? 'শিক্ষাগত যোগ্যতা' : 'Education Level' }}

        </label>

        <input
            id="education_level"
            name="education_level"
            type="text"
            class="form-control @error('education_level') is-invalid @enderror"
            maxlength="100"
            value="{{ old('education_level', $patient?->education_level) }}"
            placeholder="{{ $isBangla
                ? 'শিক্ষাগত যোগ্যতা লিখুন'
                : 'Enter education level' }}"
        >

        @error('education_level')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>


    {{-- Residence Type --}}

    <div class="col-md-6">

        <label for="residence_type" class="form-label">

            {{ $isBangla ? 'বাসস্থানের ধরন' : 'Residence' }}

        </label>

        <select
            id="residence_type"
            name="residence_type"
            class="form-select @error('residence_type') is-invalid @enderror"
        >

            <option value="" @selected(
                old('residence_type', $patient?->residence_type) === null
                || old('residence_type', $patient?->residence_type) === ''
            )>

                {{ __('dashboard.not_recorded') }}

            </option>

            @foreach ($residenceLabels as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old('residence_type', $patient?->residence_type)
                        === $value
                    )
                >

                    {{ $label }}

                </option>

            @endforeach

        </select>

        @error('residence_type')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>


    {{-- Patient Email --}}

    <div class="col-md-6">

        <label for="email" class="form-label">

            {{ $isBangla ? 'রোগীর ইমেইল' : 'Patient Email' }}

        </label>

        <input
            id="email"
            name="email"
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            maxlength="255"
            autocomplete="email"
            value="{{ old('email', $patient?->email) }}"
            placeholder="{{ $isBangla
                ? 'রোগীর ইমেইল লিখুন'
                : 'Enter patient email' }}"
        >

        @error('email')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>


    {{-- Patient Address --}}

    <div class="col-12">

        <label for="address" class="form-label">

            {{ $isBangla ? 'ঠিকানা' : 'Address' }}

        </label>

        <textarea
            id="address"
            name="address"
            class="form-control @error('address') is-invalid @enderror"
            rows="3"
            maxlength="2000"
            autocomplete="street-address"
            placeholder="{{ $isBangla
                ? 'রোগীর সম্পূর্ণ ঠিকানা লিখুন'
                : 'Enter complete patient address' }}"
        >{{ old('address', $patient?->address) }}</textarea>

        @error('address')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

</div>