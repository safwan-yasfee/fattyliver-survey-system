@php
    $consentDocumentBn = app()->getLocale() === 'bn';
@endphp

<div class="border-top pt-3 mt-3 mb-3">
    <h4 class="h6 mb-3">
        {{ $consentDocumentBn
            ? 'স্বাক্ষরিত নথিপত্র'
            : 'Signed Documents' }}
    </h4>

    @forelse ($record->documents as $document)
        <div class="d-flex justify-content-between align-items-start
                    flex-wrap gap-2 border rounded p-3 mb-2">
            <div style="overflow-wrap: anywhere">
                <p class="fw-semibold mb-1">
                    {{ $document->original_name }}
                </p>

                <p class="small text-secondary mb-0">
                    {{ number_format($document->file_size / 1024, 1) }} KB
                    <br>
                    {{ $consentDocumentBn ? 'আপলোডের সময়:' : 'Uploaded:' }}

                    {{ $document->created_at?->format('d M Y H:i') }}

                    <br>

                    {{ $consentDocumentBn ? 'আপলোড করেছেন:' : 'By:' }}

                    {{ $document->uploadedBy?->name
                        ?? ($consentDocumentBn
                            ? 'ব্যবহারকারী অনুপলব্ধ'
                            : 'User unavailable') }}
                </p>
            </div>

           @can('export-study-records')

    <a href="{{ route('patients.consents.documents.download', [
        $patient,
        $record,
        $document,
    ]) }}"
       class="btn btn-sm btn-outline-primary">

        {{ $consentDocumentBn
            ? 'ডাউনলোড করুন'
            : 'Download' }}

    </a>

@endcan
        </div>
    @empty
        <p class="text-secondary small">

            {{ $consentDocumentBn
                ? 'কোনো স্বাক্ষরিত নথি আপলোড করা হয়নি।'
                : 'No signed document uploaded.' }}

        </p>
    @endforelse

    @can('record-patient-consent')
        @if ($record->signed_at)
            <form method="POST"
                  action="{{ route('patients.consents.documents.store', [$patient, $record]) }}"
                  enctype="multipart/form-data"
                  class="mt-3">
                @csrf

                <label for="signed_document_{{ $record->id }}"
                       class="form-label">

                    {{ $consentDocumentBn
                        ? 'স্বাক্ষরিত সম্মতিপত্র আপলোড করুন'
                        : 'Upload Signed Consent' }}

                </label>

                <input id="signed_document_{{ $record->id }}"
                       name="signed_document"
                       type="file"
                       accept=".pdf,.jpg,.jpeg,.png"
                       class="form-control"
                       aria-describedby="document_help_{{ $record->id }}"
                       required>

                <div id="document_help_{{ $record->id }}"
                     class="form-text">

                    {{ $consentDocumentBn
                        ? 'PDF, JPEG অথবা PNG। সর্বোচ্চ ১০ MB।'
                        : 'PDF, JPEG or PNG. Maximum 10 MB.' }}

                    {{ $consentDocumentBn
                        ? 'এই সম্মতিপত্রের সংস্করণের জন্য স্বাক্ষরিত নথি আপলোড করুন।'
                        : 'Upload the signed document for this consent version.' }}

                </div>

                <button type="submit"
                        class="btn btn-outline-primary btn-sm mt-2">

                    {{ $consentDocumentBn
                        ? 'নথি আপলোড করুন'
                        : 'Upload Document' }}

                </button>
            </form>
        @endif
    @endcan
</div>