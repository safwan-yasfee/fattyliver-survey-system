<header class="su-page-header">
    <div>
        <p class="su-eyebrow">PATIENT WORKSPACE</p>

        <h1>@yield('title')</h1>

        <p class="text-secondary mb-0">
            {{ $patient->full_name }}
            · {{ $patient->study_code }}
            · {{ $patient->sex ?? 'Sex not recorded' }}
        </p>
    </div>

    <x-study-ui.button
        :href="route('patients.show', $patient)"
        tone="back"
        icon="arrow-left">
        Patient profile
    </x-study-ui.button>
</header>