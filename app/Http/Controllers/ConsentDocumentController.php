<?php

namespace App\Http\Controllers;
use App\Support\StudyAudit;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConsentDocumentController extends Controller
{
    public function store(
        Request $request,
        Patient $patient,
        int $consent
    ): RedirectResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('record-patient-consent');

        // The consent must belong to the patient in the URL.
        $record = $patient->consents()->findOrFail($consent);

        abort_unless(
            $record->signed_at !== null,
            422,
            __('consent_messages.signed_consent_required')
        );

        $request->validate([
            'signed_document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'extensions:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $file = $request->file('signed_document');

        $allowedTypes = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];

        $mimeType = $file->getMimeType();

        if (!isset($allowedTypes[$mimeType])) {
            return back()->withErrors([
                'signed_document' =>
                    __('consent_messages.invalid_document_type'),
            ]);
        }

        $checksum = hash_file('sha256', $file->getRealPath());

        if ($checksum === false) {
            return back()->withErrors([
                'signed_document' => __('consent_messages.document_read_failed'),
            ]);
        }

        // Original name is for display only, never used as a storage path.
        $originalName = basename(
            str_replace('\\', '/', $file->getClientOriginalName())
        );

        $originalName = preg_replace(
            '/[\x00-\x1F\x7F]/',
            '',
            $originalName
        ) ?? 'Signed document';

        $originalName = Str::limit(
            $originalName !== '' ? $originalName : 'Signed document',
            250,
            ''
        );

        $disk = Storage::disk('consent_documents');
        $path = null;

        try {
            $filename = (string) Str::ulid()
                . '.'
                . $allowedTypes[$mimeType];

            $path = $file->storeAs(
                'consents/' . $record->id,
                $filename,
                'consent_documents'
            );

            if (!is_string($path) || $path === '') {
                throw new \RuntimeException('Document storage failed.');
            }

            DB::transaction(function () use ($record, $request, $path, $originalName, $mimeType, $file, $checksum): void {
                $document = $record->documents()->make();

                $document->storage_path = $path;
                $document->original_name = $originalName;
                $document->mime_type = $mimeType;
                $document->file_size = $file->getSize();
                $document->sha256 = $checksum;
                $document->uploaded_by = $request->user()->id;

                $document->save();
            });
        } catch (\Throwable $exception) {
            // Remove an orphaned file when database saving fails.
            if (is_string($path) && $path !== '') {
                try {
                    $disk->delete($path);
                } catch (\Throwable $cleanupException) {
                    report($cleanupException);
                }
            }

            report($exception);

            return back()->withErrors([
                'signed_document' =>
                    __('consent_messages.document_save_failed'),
            ]);
        }

        return redirect()
            ->route('patients.consents.index', $patient)
            ->with('success', __('consent_messages.document_uploaded'));
    }

    public function download(
        Patient $patient,
        int $consent,
        int $document
    ): StreamedResponse {
        Gate::authorize('view-patient-records');
        Gate::authorize('export-study-records');

        // Scope both records to prevent cross-patient access.
        $record = $patient->consents()->findOrFail($consent);

        $fileRecord = $record->documents()->findOrFail($document);

        $allowedTypes = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
        ];

        abort_unless(
            isset($allowedTypes[$fileRecord->mime_type]),
            404
        );

        abort_unless(
            str_starts_with(
                $fileRecord->storage_path,
                'consents/' . $record->id . '/'
            ),
            404
        );

        $disk = Storage::disk('consent_documents');

        abort_unless(
            $disk->exists($fileRecord->storage_path),
            404,
            __('consent_messages.document_not_found')
        );

        // Use a safe download name rather than the uploaded filename.
        $downloadName = 'signed-consent-'
            . $fileRecord->id
            . '.'
            . $allowedTypes[$fileRecord->mime_type];

        StudyAudit::record(
            'download_consent_document',
            $fileRecord
        );

        return $disk->download(
            $fileRecord->storage_path,
            $downloadName,
            [
                'Content-Type' => $fileRecord->mime_type,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}