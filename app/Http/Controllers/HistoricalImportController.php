<?php

namespace App\Http\Controllers;

use App\Services\HistoricalDataImport;
use App\Services\HistoricalImportTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoricalImportController extends Controller
{
    private const PREVIEW_SESSION =
        'historical_import_preview';

    /*
    |--------------------------------------------------------------------------
    | Historical import page
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): Response
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');

        $request->session()->forget(
            self::PREVIEW_SESSION
        );

        return $this->renderPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Download Excel template
    |--------------------------------------------------------------------------
    */

    public function template(): StreamedResponse
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');
        return response()->streamDownload(

            function (): void {

                $spreadsheet =
                    HistoricalImportTemplate::build();

                try {

                    $writer = new Xlsx($spreadsheet);

                    $writer->save('php://output');

                } finally {

                    $spreadsheet->disconnectWorksheets();

                }

            },

            'Historical_Data_Import.xlsx',

            [

                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                'Cache-Control' =>
                    'private, no-store',

                'X-Content-Type-Options' =>
                    'nosniff',

            ]

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validate workbook and create confirmation token
    |--------------------------------------------------------------------------
    */

    public function preview(
        Request $request,
        HistoricalDataImport $service
    ): Response {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');

        $request->session()->forget(
            self::PREVIEW_SESSION
        );

        $request->validate([

            'file' => $this->fileRules(),

        ]);

        $path = $request
            ->file('file')
            ->getPathname();

        try {

            $result = $service->preview($path);

            $confirmationToken = null;

            if ($result['ready_for_review']) {

                $hash = hash_file(
                    'sha256',
                    $path
                );

                if ($hash === false) {

                    throw ValidationException::withMessages([

                        'file' =>
                            'Unable to verify workbook integrity.',

                    ]);

                }

                $confirmationToken =
                    bin2hex(random_bytes(32));

                $request->session()->put(

                    self::PREVIEW_SESSION,

                    [

                        'token' =>
                            $confirmationToken,

                        'hash' =>
                            $hash,

                        'user_id' =>
                            $request->user()->id,

                        'expires_at' =>
                            now()->addMinutes(15)
                                ->timestamp,

                    ]

                );

            }

            return $this->renderPage(

                result: $result,

                confirmationToken:
                $confirmationToken

            );

        } catch (ValidationException $exception) {

            return $this->renderPage(

                workbookErrors: collect(
                    $exception->errors()
                )->flatten()->all(),

                status: 422

            );

        } catch (\Exception $exception) {

            return $this->renderPage(

                workbookErrors: [

                    $this->message(

                        'The workbook could not be validated. Check its structure and system availability.',

                        'ওয়ার্কবুক যাচাই করা যায়নি। ফাইলের কাঠামো এবং সিস্টেমের অবস্থা পরীক্ষা করুন।'

                    ),

                ],

                status: 422

            );

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Confirm and execute database import
    |--------------------------------------------------------------------------
    */

    public function confirm(
        Request $request,
        HistoricalDataImport $service
    ): RedirectResponse {

        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');
        $validated = $request->validate([

            'file' =>
                $this->fileRules(),

            'confirmation_token' => [
                'required',
                'string',
                'size:64',
            ],

            'confirm_import' => [
                'required',
                'accepted',
            ],

        ]);

        /*
         * Remove the confirmation token before execution.
         * Failed imports require a fresh preview.
         */

        $preview = $request->session()->pull(
            self::PREVIEW_SESSION
        );

        if (
            !is_array($preview)

            || ($preview['user_id'] ?? null)
            !== $request->user()->id

            || ($preview['expires_at'] ?? 0)
            < now()->timestamp

            || !hash_equals(

                (string) ($preview['token'] ?? ''),

                $validated['confirmation_token']

            )
        ) {

            return redirect()

                ->route('dashboard.research.import')

                ->withErrors([

                    'import' => $this->message(

                        'Import confirmation expired or is invalid. Validate the workbook again.',

                        'আমদানি নিশ্চিতকরণের সময়সীমা শেষ হয়েছে অথবা এটি অবৈধ। ওয়ার্কবুক আবার যাচাই করুন।'

                    ),

                ]);

        }

        $path = $request

            ->file('file')

            ->getPathname();

        $hash = hash_file(
            'sha256',
            $path
        );

        if (
            $hash === false
            || !hash_equals(
                $preview['hash'],
                $hash
            )
        ) {

            return redirect()

                ->route('dashboard.research.import')

                ->withErrors([

                    'import' => $this->message(

                        'The selected workbook differs from the validated workbook. Validate it again.',

                        'নির্বাচিত ওয়ার্কবুক যাচাই করা ওয়ার্কবুকের সঙ্গে মিলছে না। আবার যাচাই করুন।'

                    ),

                ]);

        }

        try {

            $counts = $service->import($path);

        } catch (ValidationException $exception) {

            return redirect()

                ->route('dashboard.research.import')

                ->withErrors(
                    $exception->errors()
                );

        } catch (\Exception $exception) {

            return redirect()

                ->route('dashboard.research.import')

                ->withErrors([

                    'import' => $this->message(

                        'Import failed. Check database availability and duplicate records, then validate again.',

                        'আমদানি ব্যর্থ হয়েছে। ডেটাবেজ ও ডুপ্লিকেট রেকর্ড পরীক্ষা করে আবার যাচাই করুন।'

                    ),

                ]);

        }

        return redirect()

            ->route('dashboard.research.import')

            ->with(
                'import_success',
                $counts
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Shared upload rules
    |--------------------------------------------------------------------------
    */

    private function fileRules(): array
    {
        return [

            'required',

            'file',

            'mimes:xlsx',

            'extensions:xlsx',

            'max:5120',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | English and Bangla messages
    |--------------------------------------------------------------------------
    */

    private function message(
        string $english,
        string $bangla
    ): string {

        return app()->getLocale() === 'bn'

            ? $bangla

            : $english;
    }

    /*
    |--------------------------------------------------------------------------
    | Render import page
    |--------------------------------------------------------------------------
    */

    private function renderPage(

        ?array $result = null,

        array $workbookErrors = [],

        int $status = 200,

        ?string $confirmationToken = null

    ): Response {

        return response()

            ->view(

                'research.import',

                compact(

                    'result',

                    'workbookErrors',

                    'confirmationToken'

                ),

                $status

            )

            ->header(

                'Cache-Control',

                'private, no-store'

            )

            ->header(

                'X-Content-Type-Options',

                'nosniff'

            );
    }
}