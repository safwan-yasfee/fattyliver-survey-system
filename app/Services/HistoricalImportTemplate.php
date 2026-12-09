<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class HistoricalImportTemplate
{
    public static function build(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();

        $spreadsheet->getProperties()
            ->setCreator('Fatty Liver Research System')
            ->setTitle('Historical Data Import Template')
            ->setDescription(
                'Standard template for historical study records'
            );

        /*
        |--------------------------------------------------------------------------
        | Instructions worksheet
        |--------------------------------------------------------------------------
        */

        $instructions = $spreadsheet->getActiveSheet();

        $instructions->setTitle('Instructions');

        $instructions->fromArray([
            ['HISTORICAL DATA IMPORT TEMPLATE', ''],
            ['Field', 'Instructions'],

            [
                'Purpose',
                'Import historical patient and study records.',
            ],

            [
                'Study Code',
                'Required. Must uniquely identify the patient.',
            ],

            [
                'Date Format',
                'Use YYYY-MM-DD for all dates.',
            ],

            [
                'Sex',
                'Male, Female or Other.',
            ],

            [
                'Residence',
                'Urban or Rural.',
            ],

            [
                'Time Point',
                'baseline, month_3, month_6 or month_12.',
            ],

            [
                'IFG or Diabetes',
                'Use 1 for Yes, 0 for No, or leave blank.',
            ],

            [
                'Lab Test Code',
                'Use an existing approved laboratory test code.',
            ],

            [
                'Laboratory Units',
                'Use the approved unit for the selected test.',
            ],

            [
                'Missing Values',
                'Leave unavailable optional fields blank.',
            ],

            [
                'Duplicates',
                'Existing records must not be overwritten automatically.',
            ],

            [
                'Visit Completion',
                'Historical records require separate completion review.',
            ],

            [
                'Confidentiality',
                'Store and transfer this workbook securely.',
            ],

            [
                'Approval',
                'Data must be validated before import.',
            ],

            [
                'Worksheet Structure',
                'Do not rename worksheets or column headings.',
            ],

        ], null, 'A1');

        $instructions->mergeCells('A1:B1');

        self::styleHeader(
            $instructions,
            'A1:B1'
        );

        self::styleHeader(
            $instructions,
            'A2:B2'
        );

        $instructions->getColumnDimension('A')
            ->setWidth(25);

        $instructions->getColumnDimension('B')
            ->setWidth(90);

        $instructions->getStyle('A3:B17')
            ->getAlignment()
            ->setWrapText(true)
            ->setVertical(
                Alignment::VERTICAL_CENTER
            );

        $instructions->freezePane('A3');

        /*
        |--------------------------------------------------------------------------
        | Patients worksheet
        |--------------------------------------------------------------------------
        */

        $patients = $spreadsheet->createSheet();

        $patients->setTitle('Patients');

        self::prepareSheet(
            $patients,
            [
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
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Visits worksheet
        |--------------------------------------------------------------------------
        */

        $visits = $spreadsheet->createSheet();

        $visits->setTitle('Visits');

        self::prepareSheet(
            $visits,
            [
                'study_code',
                'time_point',
                'due_date',
                'assessment_date',
                'attendance_status',
                'has_ifg_or_diabetes',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Laboratory results worksheet
        |--------------------------------------------------------------------------
        */

        $laboratory = $spreadsheet->createSheet();

        $laboratory->setTitle('Laboratory Results');

        self::prepareSheet(
            $laboratory,
            [
                'study_code',
                'time_point',
                'lab_test_code',
                'result_value',
                'result_text',
                'unit',
                'tested_at',
                'reference_upper_limit',
                'notes',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Default worksheet
        |--------------------------------------------------------------------------
        */

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    /*
    |--------------------------------------------------------------------------
    | Prepare import worksheets
    |--------------------------------------------------------------------------
    */

    private static function prepareSheet(
        Worksheet $sheet,
        array $headers
    ): void {

        $sheet->fromArray(
            [$headers],
            null,
            'A1'
        );

        $lastColumn =
            Coordinate::stringFromColumnIndex(
                count($headers)
            );

        self::styleHeader(
            $sheet,
            'A1:' . $lastColumn . '1'
        );

        $sheet->freezePane('A2');

        $sheet->setAutoFilter(
            'A1:' . $lastColumn . '1'
        );

        foreach ($headers as $index => $header) {

            $column =
                Coordinate::stringFromColumnIndex(
                    $index + 1
                );

            $sheet->getColumnDimension($column)
                ->setWidth(
                    max(
                        20,
                        strlen($header) + 6
                    )
                );

            /*
             * Preserve leading zeros in codes and phone numbers.
             * Dates are stored as YYYY-MM-DD text.
             */

            $sheet->getStyle(
                $column . '2:' . $column . '1001'
            )
                ->getNumberFormat()
                ->setFormatCode(
                    NumberFormat::FORMAT_TEXT
                );

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Common header design
    |--------------------------------------------------------------------------
    */

    private static function styleHeader(
        Worksheet $sheet,
        string $range
    ): void {

        $sheet->getStyle($range)
            ->applyFromArray([

                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],

                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => '104C50',
                    ],
                ],

                'alignment' => [
                    'horizontal' =>
                        Alignment::HORIZONTAL_CENTER,

                    'vertical' =>
                        Alignment::VERTICAL_CENTER,

                    'wrapText' => true,
                ],

            ]);

        $sheet->getRowDimension(1)
            ->setRowHeight(32);
    }
}