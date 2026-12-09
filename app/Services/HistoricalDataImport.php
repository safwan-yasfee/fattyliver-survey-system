<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Support\StudyAudit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HistoricalDataImport
{
    private const MAX_ROWS = 1000;

    private const MAX_FILE_SIZE = 5242880;

    private const HEADERS = [

        'Patients' => [
            'study_code',
            'full_name',
            'date_of_birth',
            'sex',
            'phone',
            'occupation',
            'education_level',
            'address',
            'email',
            'residence_type',
        ],

        'Visits' => [
            'study_code',
            'time_point',
            'due_date',
            'assessment_date',
            'attendance_status',
            'has_ifg_or_diabetes',
        ],

        'Laboratory Results' => [
            'study_code',
            'time_point',
            'lab_test_code',
            'result_value',
            'result_text',
            'unit',
            'tested_at',
            'reference_upper_limit',
            'notes',
        ],

    ];

    private const TIME_POINTS = [
        'baseline',
        'month_3',
        'month_6',
        'month_12',
    ];

    /*
    |--------------------------------------------------------------------------
    | Main read-only preview
    |--------------------------------------------------------------------------
    */

    public function preview(string $path): array
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');

        return $this->analyze($path);
    }

    private function analyze(
        string $path,
        bool $includeRows = false
    ): array {
        $this->validateFile($path);

        $reader = new Xlsx();

        // Formula expressions must remain visible for rejection.
        $reader->setReadDataOnly(false);

        $reader->setReadEmptyCells(false);

        $reader->setLoadSheetsOnly(
            array_keys(self::HEADERS)
        );

        $spreadsheet = $reader->load($path);

        try {

            $results = [

                'Patients' => [],

                'Visits' => [],

                'Laboratory Results' => [],

            ];

            $patientRows = [];

            $visitRows = [];

            $labRows = [];

            $seenPatients = [];

            $seenVisits = [];

            $seenLabs = [];

            /*
            |--------------------------------------------------------------------------
            | Validate patient records first
            |--------------------------------------------------------------------------
            */

            $sheet = $spreadsheet->getSheetByName(
                'Patients'
            );

            if (!$sheet) {
                $this->fail('Missing Patients worksheet.');
            }

            foreach (
                $this->readRows($sheet, 'Patients')
                as $row
            ) {

                $data = $row['data'];

                $errors = $row['errors'];

                $errors = array_merge(
                    $errors,
                    $this->validatePatient($data)
                );

                $key = $this->key(
                    $data['study_code'] ?? ''
                );

                if ($key !== '') {

                    if (isset($seenPatients[$key])) {

                        $errors[] =
                            'Duplicate study code in workbook.';

                    }

                    $seenPatients[$key] = true;

                    $existing = DB::table('patients')

                        ->where(
                            'study_code',
                            $data['study_code']
                        )

                        ->first([
                            'patient_id',
                            'deleted_at',
                        ]);

                    if ($existing) {

                        $errors[] =
                            $existing->deleted_at !== null

                            ? 'Study code belongs to an archived patient.'

                            : 'Study code already exists. Existing patients cannot be overwritten.';

                    }

                }

                if (empty($errors)) {

                    $patientRows[$key] = $data;

                }

                $results['Patients'][] =
                    $this->result(
                        $row['number'],
                        $errors
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | Validate visit records
            |--------------------------------------------------------------------------
            */

            $sheet = $spreadsheet->getSheetByName(
                'Visits'
            );

            if (!$sheet) {
                $this->fail('Missing Visits worksheet.');
            }

            foreach (
                $this->readRows($sheet, 'Visits')
                as $row
            ) {

                $data = $row['data'];

                $errors = array_merge(
                    $row['errors'],
                    $this->validateVisit($data)
                );

                $patientKey = $this->key(
                    $data['study_code'] ?? ''
                );

                $visitKey = $patientKey
                    . '|'
                    . ($data['time_point'] ?? '');

                if (isset($seenVisits[$visitKey])) {

                    $errors[] =
                        'Duplicate patient/time-point combination in workbook.';

                }

                $seenVisits[$visitKey] = true;

                $patient = $this->findPatient(
                    $data['study_code'] ?? null
                );

                if (
                    $patient
                    && $patient->deleted_at !== null
                ) {

                    $errors[] =
                        'Archived patients cannot receive imported visits.';

                } elseif (
                    !$patient
                    && !isset($patientRows[$patientKey])
                ) {

                    $errors[] =
                        'Patient does not exist or has an invalid patient row.';

                }

                if ($patient && !$patient->deleted_at) {

                    $existingVisit = DB::table('visits')

                        ->where(
                            'patient_id',
                            $patient->patient_id
                        )

                        ->where(
                            'time_point',
                            $data['time_point'] ?? ''
                        )

                        ->exists();

                    if ($existingVisit) {

                        $errors[] =
                            'Visit already exists and will not be overwritten.';

                    }

                }

                $birthDate = $patient?->date_of_birth

                    ?? (
                        $patientRows[$patientKey]
                        ['date_of_birth']
                        ?? null
                    );

                if (
                    $birthDate
                    && !empty($data['assessment_date'])
                    && $data['assessment_date'] < $birthDate
                ) {

                    $errors[] =
                        'Assessment date cannot be before date of birth.';

                }

                if (empty($errors)) {

                    $visitRows[$visitKey] = $data;

                }

                $results['Visits'][] =
                    $this->result(
                        $row['number'],
                        $errors
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | Validate laboratory results
            |--------------------------------------------------------------------------
            */

            $sheet = $spreadsheet->getSheetByName(
                'Laboratory Results'
            );

            if (!$sheet) {

                $this->fail(
                    'Missing Laboratory Results worksheet.'
                );

            }

            foreach (
                $this->readRows(
                    $sheet,
                    'Laboratory Results'
                ) as $row
            ) {

                $data = $row['data'];

                $errors = array_merge(
                    $row['errors'],
                    $this->validateLaboratory($data)
                );

                $patientKey = $this->key(
                    $data['study_code'] ?? ''
                );

                $visitKey = $patientKey
                    . '|'
                    . ($data['time_point'] ?? '');

                $labKey = $visitKey
                    . '|'
                    . $this->key(
                        $data['lab_test_code'] ?? ''
                    );

                if (isset($seenLabs[$labKey])) {

                    $errors[] =
                        'Duplicate laboratory result in workbook.';

                }

                $seenLabs[$labKey] = true;

                $patient = $this->findPatient(
                    $data['study_code'] ?? null
                );

                $existingVisit = null;

                if (
                    $patient
                    && $patient->deleted_at !== null
                ) {

                    $errors[] =
                        'Laboratory results cannot be imported for archived patients.';

                } elseif ($patient) {

                    $existingVisit = DB::table('visits')

                        ->where(
                            'patient_id',
                            $patient->patient_id
                        )

                        ->where(
                            'time_point',
                            $data['time_point'] ?? ''
                        )

                        ->first([
                            'visit_id',
                            'visited_at',
                        ]);

                }

                if (
                    !$existingVisit
                    && !isset($visitRows[$visitKey])
                ) {

                    $errors[] =
                        'Matching visit does not exist or has an invalid visit row.';

                }

                if (
                    $existingVisit
                    && $existingVisit->visited_at !== null
                ) {

                    $errors[] =
                        'Completed visits require a separate authorized correction process.';

                }

                $test = DB::table('lab_tests')

                    ->where(
                        'test_code',
                        $data['lab_test_code'] ?? ''
                    )

                    ->where('is_active', true)

                    ->first([
                        'id',
                        'test_code',
                        'unit',
                    ]);

                if (!$test) {

                    $errors[] =
                        'Laboratory test code is invalid or inactive.';

                } else {

                    $approvedUnit = trim(
                        (string) $test->unit
                    );

                    $providedUnit = trim(
                        (string) ($data['unit'] ?? '')
                    );

                    if (
                        $approvedUnit !== ''
                        && $providedUnit !== $approvedUnit
                    ) {

                        $errors[] =
                            'Reported unit does not match the approved laboratory unit.';

                    }

                    if ($existingVisit) {

                        $existingResult =
                            DB::table('lab_results')

                                ->where(
                                    'visit_id',
                                    $existingVisit->visit_id
                                )

                                ->where(
                                    'lab_test_id',
                                    $test->id
                                )

                                ->exists();

                        if ($existingResult) {

                            $errors[] =
                                'Laboratory result already exists and will not be overwritten.';

                        }

                    }

                }

                $birthDate = $patient?->date_of_birth

                    ?? (
                        $patientRows[$patientKey]
                        ['date_of_birth']
                        ?? null
                    );

                if (
                    $birthDate
                    && !empty($data['tested_at'])
                    && $data['tested_at'] < $birthDate
                ) {

                    $errors[] =
                        'Test date cannot be before date of birth.';

                }

                if (empty($errors)) {

                    $labRows[$labKey] = $data;

                }

                $results['Laboratory Results'][] =
                    $this->result(
                        $row['number'],
                        $errors
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | Aggregate validation results
            |--------------------------------------------------------------------------
            */

            $summary = [];

            $totalRows = 0;

            $totalValid = 0;

            $totalInvalid = 0;

            foreach ($results as $name => $rows) {

                $valid = collect($rows)

                    ->where('status', 'valid')

                    ->count();

                $invalid = count($rows) - $valid;

                $summary[$name] = [

                    'total' => count($rows),

                    'valid' => $valid,

                    'invalid' => $invalid,

                ];

                $totalRows += count($rows);

                $totalValid += $valid;

                $totalInvalid += $invalid;

            }

            return [

                'summary' => $summary,

                'total_rows' => $totalRows,

                'valid_rows' => $totalValid,

                'invalid_rows' => $totalInvalid,

                'ready_for_review' =>
                    $totalRows > 0
                    && $totalInvalid === 0,

                'results' => $results,

                'validated_data' => $includeRows
                    ? [
                        'patients' => array_values($patientRows),
                        'visits' => array_values($visitRows),
                        'laboratory' => array_values($labRows),
                    ]
                    : null,

            ];

        } finally {

            $spreadsheet->disconnectWorksheets();

            unset($spreadsheet);

        }
    }

    /*
|--------------------------------------------------------------------------
| Authorized historical data import
|--------------------------------------------------------------------------
*/

    public function import(string $path): array
    {
        Gate::authorize('view-patient-records');
        Gate::authorize('manage-patient-records');
        Gate::authorize('import-historical-data');

        return DB::transaction(function () use ($path) {

            /*
            |--------------------------------------------------------------------------
            | Revalidate immediately before insertion
            |--------------------------------------------------------------------------
            */

            $analysis = $this->analyze(
                $path,
                true
            );

            if (!$analysis['ready_for_review']) {

                $this->fail(
                    'The workbook contains invalid records or no importable data. Validate it again.'
                );

            }

            $data = $analysis['validated_data'];

            $counts = [

                'patients' => 0,

                'visits' => 0,

                'laboratory' => 0,

            ];

            $now = now();

            /*
            |--------------------------------------------------------------------------
            | Import new patients
            |--------------------------------------------------------------------------
            */

            foreach ($data['patients'] as $row) {

                $exists = DB::table('patients')

                    ->where(
                        'study_code',
                        $row['study_code']
                    )

                    ->exists();

                if ($exists) {

                    $this->fail(
                        'A patient study code already exists. Import cancelled.'
                    );

                }

                if (
                    !empty($row['phone'])
                    && str_starts_with(
                        $row['phone'],
                        '01'
                    )
                ) {

                    $row['phone'] =
                        '+88' . $row['phone'];

                }

                $patientId = DB::table('patients')

                    ->insertGetId(

                        array_merge($row, [

                            'created_at' => $now,

                            'updated_at' => $now,

                        ]),

                        'patient_id'

                    );

                StudyAudit::activity(

                    'historical_import',

                    'Patient',

                    (string) $patientId,

                    array_keys($row)

                );

                $counts['patients']++;

            }

            /*
            |--------------------------------------------------------------------------
            | Import new visits
            |--------------------------------------------------------------------------
            */

            foreach ($data['visits'] as $row) {

                $patient = DB::table('patients')

                    ->where(
                        'study_code',
                        $row['study_code']
                    )

                    ->whereNull('deleted_at')

                    ->lockForUpdate()

                    ->first();

                if (!$patient) {

                    $this->fail(
                        'An active patient could not be located. Import cancelled.'
                    );

                }

                if (
                    $patient->date_of_birth
                    && !empty($row['assessment_date'])
                    && $row['assessment_date']
                    < $patient->date_of_birth
                ) {

                    $this->fail(
                        'Assessment date precedes date of birth.'
                    );

                }

                $exists = DB::table('visits')

                    ->where(
                        'patient_id',
                        $patient->patient_id
                    )

                    ->where(
                        'time_point',
                        $row['time_point']
                    )

                    ->exists();

                if ($exists) {

                    $this->fail(
                        'A duplicate visit was detected. Import cancelled.'
                    );

                }

                $visitData = [

                    'patient_id' =>
                        $patient->patient_id,

                    'time_point' =>
                        $row['time_point'],

                    'due_date' =>
                        $row['due_date'],

                    'assessment_date' =>
                        $row['assessment_date'],

                    'attendance_status' =>
                        $row['attendance_status']
                        ?? 'due',

                    'has_ifg_or_diabetes' =>
                        $row['has_ifg_or_diabetes'],

                    'visited_at' => null,

                    'created_at' => $now,

                    'updated_at' => $now,

                ];

                $visitId = DB::table('visits')

                    ->insertGetId(

                        $visitData,

                        'visit_id'

                    );

                StudyAudit::activity(

                    'historical_import',

                    'Visit',

                    (string) $visitId,

                    array_keys($visitData)

                );

                $counts['visits']++;

            }

            /*
            |--------------------------------------------------------------------------
            | Import laboratory results
            |--------------------------------------------------------------------------
            */

            foreach ($data['laboratory'] as $row) {

                $patient = DB::table('patients')

                    ->where(
                        'study_code',
                        $row['study_code']
                    )

                    ->whereNull('deleted_at')

                    ->lockForUpdate()

                    ->first();

                if (!$patient) {

                    $this->fail(
                        'Laboratory patient is unavailable.'
                    );

                }

                if (
                    $patient->date_of_birth
                    && $row['tested_at']
                    < $patient->date_of_birth
                ) {

                    $this->fail(
                        'Laboratory test date precedes date of birth.'
                    );

                }

                $visit = DB::table('visits')

                    ->where(
                        'patient_id',
                        $patient->patient_id
                    )

                    ->where(
                        'time_point',
                        $row['time_point']
                    )

                    ->lockForUpdate()

                    ->first();

                if (!$visit) {

                    $this->fail(
                        'Matching visit could not be located.'
                    );

                }

                if ($visit->visited_at !== null) {

                    $this->fail(
                        'Completed visits cannot receive imported laboratory results.'
                    );

                }

                $test = DB::table('lab_tests')

                    ->where(
                        'test_code',
                        $row['lab_test_code']
                    )

                    ->where('is_active', true)

                    ->lockForUpdate()

                    ->first();

                if (!$test) {

                    $this->fail(
                        'Laboratory test is unavailable or inactive.'
                    );

                }

                $approvedUnit = trim(
                    (string) $test->unit
                );

                $reportedUnit = trim(
                    (string) ($row['unit'] ?? '')
                );

                if (
                    $approvedUnit !== ''
                    && $approvedUnit !== $reportedUnit
                ) {

                    $this->fail(
                        'Laboratory unit validation failed.'
                    );

                }

                $exists = DB::table('lab_results')

                    ->where(
                        'visit_id',
                        $visit->visit_id
                    )

                    ->where(
                        'lab_test_id',
                        $test->id
                    )

                    ->exists();

                if ($exists) {

                    $this->fail(
                        'Duplicate laboratory result detected. Import cancelled.'
                    );

                }

                $labData = [

                    'visit_id' =>
                        $visit->visit_id,

                    'lab_test_id' =>
                        $test->id,

                    'result_value' =>
                        $row['result_value'],

                    'result_text' =>
                        $row['result_text'],

                    'unit' =>
                        $row['unit'],

                    'tested_at' =>
                        $row['tested_at'],

                    'reference_upper_limit' =>
                        $row['reference_upper_limit'],

                    'notes' =>
                        $row['notes'],

                    'created_at' => $now,

                    'updated_at' => $now,

                ];

                $resultId = DB::table('lab_results')

                    ->insertGetId($labData);

                StudyAudit::activity(

                    'historical_import',

                    'LabResult',

                    (string) $resultId,

                    array_keys($labData)

                );

                $counts['laboratory']++;

            }

            /*
            |--------------------------------------------------------------------------
            | Return committed import totals
            |--------------------------------------------------------------------------
            */

            return [

                'patients' =>
                    $counts['patients'],

                'visits' =>
                    $counts['visits'],

                'laboratory' =>
                    $counts['laboratory'],

                'total' =>
                    array_sum($counts),

            ];

        }, 3);
    }



    /*
    |--------------------------------------------------------------------------
    | File validation
    |--------------------------------------------------------------------------
    */

    private function validateFile(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {

            $this->fail(
                'Import file cannot be found or read.'
            );

        }

        $size = filesize($path);

        if (
            $size === false
            || $size === 0
            || $size > self::MAX_FILE_SIZE
        ) {

            $this->fail(
                'Excel workbook must be between 1 byte and 5 MB.'
            );

        }

        /*
         * Check compressed workbook size before loading.
         */

        $zip = new \ZipArchive();

        if (
            $zip->open(
                $path,
                \ZipArchive::RDONLY
            ) !== true
        ) {

            $this->fail(
                'The uploaded file is not a valid XLSX workbook.'
            );

        }

        try {

            if ($zip->numFiles > 300) {

                $this->fail(
                    'Workbook contains too many internal files.'
                );

            }

            $uncompressedSize = 0;

            for ($i = 0; $i < $zip->numFiles; $i++) {

                $entry = $zip->statIndex($i);

                if ($entry === false) {

                    $this->fail(
                        'Unable to inspect workbook contents.'
                    );

                }

                $uncompressedSize +=
                    (int) $entry['size'];

                if (
                    $uncompressedSize
                    > 20971520
                ) {

                    $this->fail(
                        'Expanded workbook exceeds the allowed size.'
                    );

                }

                $name = strtolower(
                    $entry['name']
                );

                if (
                    str_contains($name, 'vbaproject')
                    || str_starts_with(
                        $name,
                        'xl/externallinks/'
                    )
                    || str_starts_with(
                        $name,
                        'xl/embeddings/'
                    )
                ) {

                    $this->fail(
                        'Macros, external links and embedded objects are not supported.'
                    );

                }

            }

        } finally {

            $zip->close();

        }

        $reader = new Xlsx();

        if (!$reader->canRead($path)) {

            $this->fail(
                'Only readable XLSX workbooks are supported.'
            );

        }

        $worksheets =
            $reader->listWorksheetInfo($path);

        $expectedSheets = array_merge(
            ['Instructions'],
            array_keys(self::HEADERS)
        );

        $actualSheets = array_column(
            $worksheets,
            'worksheetName'
        );

        if (
            array_diff($expectedSheets, $actualSheets)
            || array_diff($actualSheets, $expectedSheets)
        ) {

            $this->fail(
                'Workbook worksheet names do not match the standard template.'
            );

        }

        foreach ($worksheets as $sheet) {

            $name = $sheet['worksheetName'];

            if ($name === 'Instructions') {

                continue;

            }

            if (
                $sheet['totalRows']
                > self::MAX_ROWS + 1
            ) {

                $this->fail(
                    $name
                    . ' exceeds the maximum of 1000 data rows.'
                );

            }

            if (
                $sheet['totalColumns']
                > count(self::HEADERS[$name])
            ) {

                $this->fail(
                    $name
                    . ' contains unexpected columns.'
                );

            }

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Read spreadsheet rows without evaluating formulas
    |--------------------------------------------------------------------------
    */

    private function readRows(
        Worksheet $sheet,
        string $name
    ): array {

        $headers = self::HEADERS[$name];

        foreach ($headers as $index => $header) {

            $column =
                Coordinate::stringFromColumnIndex(
                    $index + 1
                );

            $cell = $sheet->getCell(
                $column . '1'
            );

            if (
                $cell->getDataType() === DataType::TYPE_FORMULA
                || $cell->getValue() !== $header
            ) {

                $this->fail(
                    $name
                    . ': invalid header in column '
                    . $column
                    . '.'
                );

            }

        }

        $highestRow = $sheet->getHighestDataRow();

        if ($highestRow > self::MAX_ROWS + 1) {

            $this->fail(
                $name . ': too many data rows.'
            );

        }

        $rows = [];

        for (
            $rowNumber = 2;
            $rowNumber <= $highestRow;
            $rowNumber++
        ) {

            $data = [];

            $errors = [];

            $hasValue = false;

            foreach ($headers as $index => $header) {

                $column =
                    Coordinate::stringFromColumnIndex(
                        $index + 1
                    );

                $cell = $sheet->getCell(
                    $column . $rowNumber
                );

                $value = $cell->getValue();

                if (
                    $cell->getDataType()
                    === DataType::TYPE_FORMULA
                ) {

                    $errors[] =
                        $header
                        . ': formulas are not allowed.';

                    $data[$header] = null;

                    $hasValue = true;

                    continue;

                }

                if (
                    $cell->getDataType()
                    === DataType::TYPE_ERROR
                    || (
                        $value !== null
                        && !is_scalar($value)
                    )
                ) {

                    $errors[] =
                        $header
                        . ': unsupported cell value.';

                    $data[$header] = null;

                    $hasValue = true;

                    continue;

                }

                if ($value === null) {

                    $data[$header] = null;

                    continue;

                }

                if (is_bool($value)) {

                    $value = $value ? '1' : '0';

                }

                $value = trim((string) $value);

                $data[$header] =
                    $value === ''
                    ? null
                    : $value;

                if ($value !== '') {

                    $hasValue = true;

                }

            }

            if ($hasValue || !empty($errors)) {

                $rows[] = [

                    'number' => $rowNumber,

                    'data' => $data,

                    'errors' => $errors,

                ];

            }

        }

        return $rows;
    }

    /*
    |--------------------------------------------------------------------------
    | Patient validation rules
    |--------------------------------------------------------------------------
    */

    private function validatePatient(
        array $data
    ): array {

        $today =
            StudyMonitoringData::today()
                ->toDateString();

        return Validator::make($data, [

            'study_code' => [
                'required',
                'string',
                'max:30',
                'regex:/\A[A-Za-z0-9_-]+\z/',
            ],

            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'date_of_birth' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],

            'sex' => [
                'nullable',
                Rule::in([
                    'Male',
                    'Female',
                    'Other',
                ]),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:14',
                'regex:/\A(?:01[3-9][0-9]{8}|\+8801[3-9][0-9]{8})\z/',
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:150',
            ],

            'education_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'address' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'residence_type' => [
                'nullable',
                Rule::in([
                    'Urban',
                    'Rural',
                ]),
            ],

        ])->errors()->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Visit validation rules
    |--------------------------------------------------------------------------
    */

    private function validateVisit(
        array $data
    ): array {

        $today =
            StudyMonitoringData::today()
                ->toDateString();

        $errors = Validator::make($data, [

            'study_code' => [
                'required',
                'string',
                'max:30',
                'regex:/\A[A-Za-z0-9_-]+\z/',
            ],

            'time_point' => [
                'required',
                Rule::in(self::TIME_POINTS),
            ],

            'due_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'assessment_date' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],

            'attendance_status' => [
                'nullable',
                Rule::in([
                    'due',
                    'missed',
                ]),
            ],

            'has_ifg_or_diabetes' => [
                'nullable',
                Rule::in(['0', '1']),
            ],

        ])->errors()->all();

        if (
            ($data['attendance_status'] ?? null)
            === 'missed'
            && (
                empty($data['due_date'])
                || $data['due_date'] > $today
            )
        ) {

            $errors[] =
                'A future visit cannot be marked as missed.';

        }

        return $errors;
    }

    /*
    |--------------------------------------------------------------------------
    | Laboratory validation rules
    |--------------------------------------------------------------------------
    */

    private function validateLaboratory(
        array $data
    ): array {

        $today =
            StudyMonitoringData::today()
                ->toDateString();

        return Validator::make($data, [

            'study_code' => [
                'required',
                'string',
                'max:30',
                'regex:/\A[A-Za-z0-9_-]+\z/',
            ],

            'time_point' => [
                'required',
                Rule::in(self::TIME_POINTS),
            ],

            'lab_test_code' => [
                'required',
                'string',
                'max:100',
            ],

            'result_value' => [
                'nullable',
                'required_without:result_text',
                'numeric',
                'decimal:0,4',
                'between:-9999999999,9999999999',
            ],

            'result_text' => [
                'nullable',
                'required_without:result_value',
                'string',
                'max:10000',
            ],

            'unit' => [
                'nullable',
                'required_with:reference_upper_limit',
                'string',
                'max:50',
            ],

            'tested_at' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . $today,
            ],

            'reference_upper_limit' => [
                'nullable',
                'numeric',
                'decimal:0,4',
                'gt:0',
                'max:9999999999.9999',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:10000',
            ],

        ])->errors()->all();
    }

    /*
    |--------------------------------------------------------------------------
    | Patient lookup, including archived patients
    |--------------------------------------------------------------------------
    */

    private function findPatient(
        ?string $studyCode
    ): ?object {

        if (!$studyCode) {

            return null;

        }

        return DB::table('patients')

            ->where('study_code', $studyCode)

            ->first([
                'patient_id',
                'date_of_birth',
                'deleted_at',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Duplicate detection key
    |--------------------------------------------------------------------------
    */

    private function key(?string $value): string
    {
        return mb_strtolower(
            trim((string) $value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Safe validation result
    |--------------------------------------------------------------------------
    */

    private function result(
        int $rowNumber,
        array $errors
    ): array {

        $errors = array_values(
            array_unique($errors)
        );

        return [

            'row' => $rowNumber,

            'status' =>
                empty($errors)
                ? 'valid'
                : 'invalid',

            'errors' => $errors,

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Workbook validation failure
    |--------------------------------------------------------------------------
    */

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([

            'file' => $message,

        ]);
    }
}