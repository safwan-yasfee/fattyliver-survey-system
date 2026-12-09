@can('view-patient-records')
@php
    $nfsBn = app()->getLocale() === 'bn';
@endphp

<section class="card mb-4">
    <div class="card-body p-4">

        <h2 class="h5 mb-3">
            {{ $nfsBn ? 'NAFLD ফাইব্রোসিস স্কোর' : 'NAFLD Fibrosis Score' }}
        </h2>

        @if ($calculations['nfs'] !== null)

            <p class="fs-3 fw-bold mb-2">
                {{ number_format($calculations['nfs'], 3) }}
            </p>

            <p class="small text-secondary mb-1">
                {{ $nfsBn ? 'মূল্যায়নের তারিখ:' : 'Assessment date:' }}

                {{ $calculations['reference_date'] }}
            </p>

            <p class="small text-secondary mb-2">
                {{ $nfsBn ? 'ল্যাবরেটরি পরীক্ষার তারিখ:' : 'Laboratory test date:' }}

                {{ $calculations['nfs_date'] }}
            </p>

        @else

            <p class="fw-semibold mb-2">
                {{ $nfsBn ? 'গণনা করা হয়নি' : 'Not calculated' }}
            </p>

        @endif

        <p class="text-secondary mb-0">
            {{ $calculations['nfs_message'] }}
        </p>

    </div>
</section>
@endcan