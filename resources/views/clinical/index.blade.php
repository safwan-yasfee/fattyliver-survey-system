@extends('layouts.app')

@section('title', app()->getLocale() === 'bn'
    ? 'ক্লিনিক্যাল ড্যাশবোর্ড'
    : 'Clinical Dashboard')

@section('content')

@php
    $isBn = app()->getLocale() === 'bn';

    $trClinical = static fn (
        string $english,
        string $bangla
    ): string => $isBn ? $bangla : $english;

    $notRecorded = $trClinical(
        'Not recorded',
        'নথিভুক্ত নয়'
    );

    /*
    |--------------------------------------------------------------------------
    | Gender and risk translations
    |--------------------------------------------------------------------------
    */

    $genderLabels = [
        'male' => $trClinical('Male', 'পুরুষ'),
        'female' => $trClinical('Female', 'নারী'),
        'other' => $trClinical('Other', 'অন্যান্য'),
    ];

    $riskLabels = [
        'normal' => $trClinical('Normal', 'স্বাভাবিক'),
        'moderate' => $trClinical('Moderate', 'মাঝারি'),
        'high' => $trClinical('High', 'উচ্চ'),
    ];

@endphp


{{-- Page Heading --}}

<div class="page-heading">

    <div>

        <p class="eyebrow">
            {{ $trClinical(
                'Clinical workspace',
                'ক্লিনিক্যাল কর্মক্ষেত্র'
            ) }}
        </p>

        <h1>
            {{ $trClinical(
                'Clinical Dashboard',
                'ক্লিনিক্যাল ড্যাশবোর্ড'
            ) }}
        </h1>

        <p class="page-description">
            {{ $trClinical(
                'Patient overview and clinical review priorities.',
                'রোগীর সারসংক্ষেপ এবং ক্লিনিক্যাল পর্যালোচনার অগ্রাধিকার।'
            ) }}
        </p>

    </div>

    @can('create-patients')

        <a href="{{ route('patients.create') }}"
           class="btn btn-primary">

            <i class="bi bi-person-plus me-2"></i>

            {{ $trClinical(
                'Add Patient',
                'নতুন রোগী যুক্ত করুন'
            ) }}

        </a>

    @endcan

</div>


{{-- Dashboard Statistics --}}

<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            :label="$trClinical(
                'Total Patients',
                'মোট রোগী'
            )"
            :value="$stats['patients']"
            icon="people"
            tone="primary"
            :hint="$trClinical(
                'Active registered patients',
                'সক্রিয় নিবন্ধিত রোগী'
            )"
        />

    </div>


    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            :label="$trClinical(
                'Monthly Assessments',
                'মাসিক মূল্যায়ন'
            )"
            :value="$stats['visits_this_month']"
            icon="heart-pulse"
            tone="teal"
            :hint="$trClinical(
                'Assessments recorded this month',
                'এই মাসে নথিভুক্ত মূল্যায়ন'
            )"
        />

    </div>


    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            :label="$trClinical(
                'High Risk',
                'উচ্চ ঝুঁকি'
            )"
            :value="$stats['high'] ?? $notRecorded"
            icon="exclamation-triangle"
            tone="danger"
            :hint="$trClinical(
                'Recorded high-risk patients',
                'নথিভুক্ত উচ্চ ঝুঁকির রোগী'
            )"
        />

    </div>


    <div class="col-sm-6 col-xl-3">

        <x-stat-card
            :label="$trClinical(
                'Pending Today',
                'আজকের অপেক্ষমাণ ভিজিট'
            )"
            :value="$stats['today']"
            icon="calendar2-check"
            tone="amber"
            :hint="$trClinical(
                'Pending visits scheduled today',
                'আজকের নির্ধারিত অপেক্ষমাণ ভিজিট'
            )"
        />

    </div>

</div>


{{-- Patient Directory --}}

<section class="ehr-card" id="patients">

    <div class="card-heading">

        <div>

            <h2>
                {{ $trClinical(
                    'Patient Directory',
                    'রোগীর তালিকা'
                ) }}
            </h2>

            <p>
                {{ $patients->total() }}

                {{ $trClinical(
                    'matching records',
                    'টি মিল পাওয়া রেকর্ড'
                ) }}
            </p>

        </div>

    </div>


    {{-- Search and Filters --}}

    <form method="GET"
          action="{{ route('interface.clinical') }}"
          class="row g-2 p-3">

        <div class="col-md-4">

            <input type="search"
                   name="q"
                   value="{{ $q }}"
                   class="form-control"

                   placeholder="{{ $trClinical(
                       'Search name or study code',
                       'নাম অথবা স্টাডি কোড দিয়ে খুঁজুন'
                   ) }}"

                   aria-label="{{ $trClinical(
                       'Search patients',
                       'রোগী অনুসন্ধান করুন'
                   ) }}">

        </div>


        {{-- Risk Filter --}}

        <div class="col-md-3">

            <select name="risk"
                    class="form-select"

                    aria-label="{{ $trClinical(
                        'Risk category',
                        'ঝুঁকির শ্রেণি'
                    ) }}"

                    @disabled(!$riskAvailable)>

                <option value="">

                    {{ $trClinical(
                        'All risk categories',
                        'সকল ঝুঁকির শ্রেণি'
                    ) }}

                </option>


                <option value="normal"
                    @selected($risk === 'normal')>

                    {{ $riskLabels['normal'] }}

                </option>


                <option value="moderate"
                    @selected($risk === 'moderate')>

                    {{ $riskLabels['moderate'] }}

                </option>


                <option value="high"
                    @selected($risk === 'high')>

                    {{ $riskLabels['high'] }}

                </option>

            </select>

        </div>


        {{-- Appointment Filter --}}

        <div class="col-md-3">

            <select name="appointments"
                    class="form-select"

                    aria-label="{{ $trClinical(
                        'Appointments',
                        'অ্যাপয়েন্টমেন্ট'
                    ) }}">

                <option value="">

                    {{ $trClinical(
                        'All appointments',
                        'সকল অ্যাপয়েন্টমেন্ট'
                    ) }}

                </option>


                <option value="today"
                    @selected($appointments === 'today')>

                    {{ $trClinical(
                        'Pending today',
                        'আজকের অপেক্ষমাণ ভিজিট'
                    ) }}

                </option>

            </select>

        </div>


        {{-- Search Actions --}}

        <div class="col-md-2 d-flex gap-2">

            <button class="btn btn-primary"
                    type="submit">

                {{ $trClinical(
                    'Search',
                    'খুঁজুন'
                ) }}

            </button>

            <a href="{{ route('interface.clinical') }}"
               class="btn btn-outline-secondary">

                {{ $trClinical(
                    'Reset',
                    'রিসেট'
                ) }}

            </a>

        </div>

    </form>


    {{-- Patient Table --}}

    <div class="table-responsive">

        <table class="table ehr-table align-middle">

            <thead>

                <tr>

                    <th>
                        {{ $trClinical(
                            'Study Code',
                            'স্টাডি কোড'
                        ) }}
                    </th>

                    <th>
                        {{ $trClinical(
                            'Patient',
                            'রোগী'
                        ) }}
                    </th>

                    <th>
                        {{ $trClinical(
                            'Age / Gender',
                            'বয়স / লিঙ্গ'
                        ) }}
                    </th>

                    <th>
                        {{ $trClinical(
                            'Fibrosis Stage',
                            'ফাইব্রোসিসের পর্যায়'
                        ) }}
                    </th>

                    <th>
                        {{ $trClinical(
                            'Risk',
                            'ঝুঁকি'
                        ) }}
                    </th>

                    <th>
                        {{ $trClinical(
                            'Last Attendance',
                            'সর্বশেষ উপস্থিতি'
                        ) }}
                    </th>

                    <th class="text-end">
                        {{ $trClinical(
                            'Actions',
                            'কার্যক্রম'
                        ) }}
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse ($patients as $patient)

                    @php

                        $genderKey = strtolower(
                            trim(
                                (string) ($patient['gender'] ?? '')
                            )
                        );

                        $genderLabel =
                            $genderLabels[$genderKey]
                            ?? ($patient['gender'] ?? $notRecorded);

                        $riskKey = strtolower(
                            trim(
                                (string) ($patient['risk'] ?? '')
                            )
                        );

                    @endphp

                    <tr>

                        {{-- Study Code --}}

                        <td class="record-code">

                            {{ $patient['study_code'] }}

                        </td>


                        {{-- Patient Name --}}

                        <td>

                            <a class="patient-name"

                               href="{{ route(
                                   'interface.patient',
                                   $patient['id']
                               ) }}">

                                {{ $patient['name'] }}

                            </a>

                        </td>


                        {{-- Age and Gender --}}

                        <td>

                            {{ $patient['age'] !== null

                                ? $patient['age'].' '.
                                    $trClinical(
                                        'years',
                                        'বছর'
                                    )

                                : $notRecorded }}

                            <small class="d-block text-secondary">

                                {{ $genderLabel }}

                            </small>

                        </td>


                        {{-- Fibrosis Stage --}}

                        <td>

                            {{ $patient['stage'] ?? $notRecorded }}

                        </td>


                        {{-- Risk Status --}}

                        <td>

                            @if (
                                array_key_exists(
                                    $riskKey,
                                    $riskLabels
                                )
                            )

                                <span class="risk-badge risk-{{ $riskKey }}">

                                    {{ $riskLabels[$riskKey] }}

                                </span>

                            @elseif ($patient['risk'])

                                <span class="badge bg-secondary">

                                    {{ $patient['risk'] }}

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    {{ $notRecorded }}

                                </span>

                            @endif

                        </td>


                        {{-- Last Attendance --}}

                        <td>

                            {{ $patient['last_visit']

                                ?->format('d M Y')

                                ?? $notRecorded }}

                        </td>


                        {{-- Patient Actions --}}

                        <td class="text-end">

                            <div class="dropdown">

                                <button type="button"

                                        class="btn btn-sm
                                               btn-outline-primary
                                               dropdown-toggle"

                                        data-bs-toggle="dropdown"

                                        aria-expanded="false">

                                    {{ $trClinical(
                                        'Open',
                                        'খুলুন'
                                    ) }}

                                </button>


                                <ul class="dropdown-menu dropdown-menu-end">

                                    <li>

                                        <a class="dropdown-item"

                                           href="{{ route(
                                               'interface.patient',
                                               $patient['id']
                                           ) }}">

                                            {{ $trClinical(
                                                'Patient Overview',
                                                'রোগীর সারসংক্ষেপ'
                                            ) }}

                                        </a>

                                    </li>


                                    <li>

                                        <a class="dropdown-item"

                                           href="{{ route(
                                               'patients.show',
                                               $patient['id']
                                           ) }}">

                                            {{ $trClinical(
                                                'Full Clinical Record',
                                                'সম্পূর্ণ ক্লিনিক্যাল রেকর্ড'
                                            ) }}

                                        </a>

                                    </li>


                                    <li>

                                        <a class="dropdown-item"

                                           href="{{ route(
                                               'interface.patient',
                                               $patient['id']
                                           ) }}#laboratory">

                                            {{ $trClinical(
                                                'Laboratory Results',
                                                'ল্যাবরেটরি পরীক্ষার ফলাফল'
                                            ) }}

                                        </a>

                                    </li>


                                    <li>

                                        <a class="dropdown-item"

                                           href="{{ route(
                                               'interface.patient',
                                               $patient['id']
                                           ) }}#attendance">

                                            {{ $trClinical(
                                                'Attendance History',
                                                'উপস্থিতির ইতিহাস'
                                            ) }}

                                        </a>

                                    </li>

                                </ul>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="empty-state text-center py-5">

                            <i class="bi bi-search"></i>

                            <p>
                                {{ $trClinical(
                                    'No patients found.',
                                    'কোনো রোগী পাওয়া যায়নি।'
                                ) }}
                            </p>

                            <a href="{{ route('interface.clinical') }}">

                                {{ $trClinical(
                                    'Clear filters',
                                    'ফিল্টার মুছে ফেলুন'
                                ) }}

                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Table Footer and Pagination --}}

    <div class="table-footer">

        <span>

            {{ $patients->total() }}

            {{ $trClinical(
                'registered matching records',
                'টি নিবন্ধিত রেকর্ড পাওয়া গেছে'
            ) }}

        </span>

        {{ $patients->links('pagination::bootstrap-5') }}

    </div>

</section>

@endsection