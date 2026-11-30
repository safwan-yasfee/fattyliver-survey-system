<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\StudySuggestion;
use App\Support\StudyUiData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudyUiController extends Controller
{
    public function visits(Patient $patient)
    {
        return view(
            'study-ui.visits',
            StudyUiData::patient($patient)
        );
    }

    public function visit(Patient $patient, int $visit)
    {
        $data = StudyUiData::patient($patient);

        $row = collect($data['rows'])->first(
            fn ($row) =>
                $row['visit']
                && (int) $row['visit']->getKey() === $visit
        );

        abort_unless($row, 404);

        return view(
            'study-ui.visit',
            $data + compact('row')
        );
    }

    public function attendance(
        Request $request,
        Patient $patient,
        int $visit
    ) {
        $data = $request->validate([
            'attendance_status' => [
                'required',
                Rule::in(['due', 'missed']),
            ],
        ]);

        DB::transaction(function () use ($patient, $visit, $data) {
            $record = $patient->visits()
                ->whereKey($visit)
                ->lockForUpdate()
                ->firstOrFail();

            if ($record->visited_at) {
                throw ValidationException::withMessages([
                    'attendance_status' =>
                        'Completed visits cannot be marked missed.',
                ]);
            }

            if (
                $data['attendance_status'] === 'missed'
                && (
                    ! $record->due_date ||
                    $record->due_date->gt(today())
                )
            ) {
                throw ValidationException::withMessages([
                    'attendance_status' =>
                        'A visit needs a due date of today or earlier before it can be marked missed.',
                ]);
            }

            $record->attendance_status =
                $data['attendance_status'] === 'missed'
                    ? 'missed'
                    : null;

            $record->save();
        });

        return back()->with(
            'success',
            'Attendance status updated.'
        );
    }

    public function scores(Patient $patient)
    {
        return view(
            'study-ui.scores',
            StudyUiData::patient($patient)
        );
    }

    public function suggestion(Patient $patient, int $visit)
    {
        $studyVisit = $patient->visits()
            ->with('labResults.labTest')
            ->findOrFail($visit);

        $data = StudyUiData::patient($patient);

        $row = collect($data['rows'])->firstWhere(
            'point',
            $studyVisit->time_point
        );

        abort_unless($row, 404);

        return view(
            'study-ui.suggestion',
            $data + compact('studyVisit', 'row')
        );
    }

    public function saveSuggestion(
        Request $request,
        Patient $patient,
        int $visit
    ) {
        $studyVisit = $patient->visits()->findOrFail($visit);

        $data = $request->validate([
            'suggestion' => [
                'required',
                'string',
                'max:10000',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $studyVisit,
            $data
        ) {
            $record = new StudySuggestion($data);
            $record->visit_id = $studyVisit->getKey();
            $record->author_id = $request->user()->id;
            $record->save();
        });

        return back()->with('success', 'Suggestion saved.');
    }

    public function report(Patient $patient)
    {
        return view(
            'study-ui.report',
            StudyUiData::patient($patient) + ['pdf' => false]
        );
    }

    public function pdf(Patient $patient)
    {
        abort_unless(
            class_exists(\Barryvdh\DomPDF\Facade\Pdf::class),
            503,
            'PDF renderer is not installed. Use Print / Save as PDF.'
        );

        return \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'study-ui.report-document',
            StudyUiData::patient($patient) + ['pdf' => true]
        )
            ->setPaper('a4')
            ->download(
                'patient-report-' . $patient->getKey() . '.pdf'
            );
    }

    public function excel(Patient $patient)
    {
        $data = StudyUiData::patient($patient);

        return response()->streamDownload(
            function () use ($data): void {
                $xml = fn ($value) => htmlspecialchars(
                    (string) $value,
                    ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                );

                echo '<?xml version="1.0" encoding="UTF-8"?>';

                echo '<Workbook
                    xmlns="urn:schemas-microsoft-com:office:spreadsheet"
                    xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
                    <Worksheet ss:Name="Visit scores"><Table>';

                $write = function (array $cells) use ($xml): void {
                    echo '<Row>';

                    foreach ($cells as $cell) {
                        echo '<Cell><Data ss:Type="String">'
                            . $xml($cell)
                            . '</Data></Cell>';
                    }

                    echo '</Row>';
                };

                $write([
                    'Study code',
                    'Visit',
                    'Status',
                    'FIB-4',
                    'APRI',
                    'NFS',
                ]);

                foreach ($data['rows'] as $row) {
                    $write([
                        $data['patient']->study_code,
                        $row['label'],
                        $row['status'],
                        $row['scores']['fib4']['value'] ?? '',
                        $row['scores']['apri']['value'] ?? '',
                        $row['scores']['nfs']['value'] ?? '',
                    ]);
                }

                echo '</Table></Worksheet></Workbook>';
            },
            'visit-scores-' . $patient->getKey() . '.xml',
            [
                'Content-Type' =>
                    'application/vnd.ms-excel; charset=UTF-8',
            ]
        );
    }
}