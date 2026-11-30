<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Support\StudyUiData;
use App\Support\StudyAudit;
use App\Services\PatientReportExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PatientReportController extends Controller
{
    // 1. View Patient Report
    public function show(Patient $patient): Response
    {
        Gate::authorize('view-patient-records');

        return response()
            ->view(
                'components.study-ui.report',
                $this->reportData($patient)
            )
            ->header('Cache-Control', 'private, no-store');
    }

    // 2. Printable A4 Report
    public function print(Patient $patient): Response
    {
        Gate::authorize('view-patient-records');

        return response()
            ->view(
                'components.study-ui.report-document',
                $this->reportData($patient)
            )
            ->header('Cache-Control', 'private, no-store');
    }

    // 3. PDF Download
    public function pdf(Patient $patient): Response
    {
        Gate::authorize('view-patient-records');

        $filename = 'Patient_Report_' .
            $patient->getKey() . '.pdf';

        $response = Pdf::loadView(
                'components.study-ui.report-pdf',
                $this->reportData($patient)
            )
            ->setPaper('a4', 'portrait')
            ->setOption([
                'isRemoteEnabled' => false,
                'isPhpEnabled' => false,
                'defaultFont' => 'DejaVu Sans',
            ])
            ->download($filename)
            ->header('Cache-Control', 'private, no-store');

        // Record PDF generation
        StudyAudit::exportPdf($patient);

        return $response;
    }

    // 4. Excel Download
    public function excel(Patient $patient): StreamedResponse
    {
        Gate::authorize('view-patient-records');

        $data = $this->reportData($patient);

        $spreadsheet = app(PatientReportExport::class)
            ->build($data);

        $filename = 'Patient_Report_' .
            $patient->getKey() . '.xlsx';

        return response()->streamDownload(
            function () use ($spreadsheet, $patient) {
                try {
                    $writer = new Xlsx($spreadsheet);

                    // Record export before streaming
                    StudyAudit::exportExcel($patient);

                    $writer->save('php://output');

                } finally {
                    $spreadsheet->disconnectWorksheets();
                }
            },
            $filename,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                'Cache-Control' => 'private, no-store',

                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // 5. Shared Report Data
    private function reportData(Patient $patient): array
    {
        $patient->load([
            'medicalHistory',
            'lifestyleProfile',
            'latestConsent',
            'latestEligibilityReview',
        ]);

        $rows = StudyUiData::scoreRows($patient);

        foreach ($rows as $row) {
            if ($row['visit']) {
                $row['visit']->loadMissing([
                    'treatments',
                    'dietPlan',
                    'followUps',
                    'adverseEvents',
                    'elastographyResult',
                ]);
            }
        }

        $suggestions = DB::table('study_suggestions as s')
            ->join(
                'visits as v',
                's.visit_id',
                '=',
                'v.visit_id'
            )
            ->leftJoin(
                'users as u',
                's.author_id',
                '=',
                'u.id'
            )
            ->where('v.patient_id', $patient->getKey())
            ->select(
                's.*',
                'v.time_point',
                'u.name as author_name'
            )
            ->orderByDesc('s.created_at')
            ->orderByDesc('s.id')
            ->get();

        return [
            'patient' => $patient,
            'rows' => $rows,
            'series' => StudyUiData::chartSeries($rows),
            'suggestions' => $suggestions,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ];
    }
}