@extends('layouts.patients')

@section('title', app()->getLocale() === 'bn'
    ? 'পুরোনো তথ্য আমদানি'
: 'Historical Data Import')

@section('content')
@can('view-patient-records')
@can('manage-patient-records')
@can('import-historical-data')

    @php
        $isBn = app()->getLocale() === 'bn';

        $t = static fn($en, $bn) =>
            $isBn ? $bn : $en;

        $sheetLabels = [
            'Patients' => $t(
                'Patients',
                'রোগীর তথ্য'
            ),

            'Visits' => $t(
                'Study Visits',
                'গবেষণা ভিজিট'
            ),

            'Laboratory Results' => $t(
                'Laboratory Results',
                'ল্যাবরেটরি পরীক্ষার ফলাফল'
            ),
        ];
    @endphp

    <style>
        .import-page {
            color: #23384d;
            font-size: 14px;
        }

        .import-banner {
            background: linear-gradient(125deg,
                    #104c50,
                    #168477);
            color: #ffffff;
            padding: 28px;
            border-radius: 20px;
            margin-bottom: 24px;
        }

        .import-banner h1 {
            font-size: clamp(24px, 4vw, 34px);
            font-weight: 700;
        }

        .import-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 5px 20px rgba(15, 76, 80, .05);
        }

        .import-title {
            color: #104c50;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .import-description {
            color: #64748b;
            font-size: 13px;
        }

        .import-icon {
            display: grid;
            place-items: center;
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #e7f4ef;
            color: #168477;
            font-size: 26px;
            margin-bottom: 16px;
        }

        .import-upload {
            border: 2px dashed #b6d7ce;
            background: #f5faf9;
            border-radius: 14px;
            padding: 24px;
        }

        .import-stat {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            height: 100%;
        }

        .import-stat-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .import-stat-value {
            font-size: 32px;
            font-weight: 700;
            margin-top: 8px;
        }

        .import-step {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid #edf1f5;
        }

        .import-step:last-child {
            border-bottom: 0;
        }

        .import-step-number {
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            background: #e7f4ef;
            color: #104c50;
            border-radius: 50%;
            font-weight: 700;
        }

        .import-table th {
            color: #475569;
            font-size: 12px;
            white-space: nowrap;
        }

        .import-table td {
            font-size: 13px;
            padding: 14px 10px;
            vertical-align: middle;
        }

        .import-errors {
            color: #b42318;
            font-size: 12px;
            padding-left: 18px;
            margin-bottom: 0;
        }

        .import-page .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        html[lang="bn"] .import-page {
            line-height: 1.8;
        }

        @media (max-width: 576px) {

            .import-banner,
            .import-card,
            .import-upload {
                padding: 16px;
            }
        }
    </style>

    <div class="modern-page import-page">

        {{-- Page heading --}}

        <header class="import-banner">

            <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-3">

                <div>

                    <p class="small text-white-50 mb-2">

                        {{ $t(
        'RESEARCH WORKSPACE / DATA IMPORT',
        'গবেষণা কর্মক্ষেত্র / তথ্য আমদানি'
    ) }}

                    </p>

                    <h1 class="mb-2">

                        <i class="bi bi-cloud-arrow-up me-2"></i>

                        {{ $t(
        'Historical Data Import',
        'পুরোনো তথ্য আমদানি'
    ) }}

                    </h1>

                    <p class="text-white-50 mb-0">

                        {{ $t(
        'Validate historical patient and study records securely.',
        'পুরোনো রোগী ও গবেষণার তথ্য নিরাপদে যাচাই করুন।'
    ) }}

                    </p>

                </div>

                <a href="{{ route('dashboard.research') }}" class="btn btn-light">

                    <i class="bi bi-arrow-left me-1"></i>

                    {{ $t(
        'Research Dashboard',
        'গবেষণা ড্যাশবোর্ড'
    ) }}

                </a>

            </div>

        </header>

        {{-- Import success summary --}}

        @if (session('import_success'))

            @php
                $importCounts = session('import_success');
            @endphp

            <section class="import-card border-success">

                <h2 class="import-title text-success">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ $t(
                'Historical Import Successful',
                'পুরোনো তথ্য সফলভাবে আমদানি হয়েছে'
            ) }}

                </h2>

                <div class="row g-3 mt-2">

                    @foreach ([
                            'patients' => $t(
                                'Patients Imported',
                                'আমদানি করা রোগী'
                            ),
                            'visits' => $t(
                                'Visits Imported',
                                'আমদানি করা ভিজিট'
                            ),
                            'laboratory' => $t(
                                'Laboratory Results Imported',
                                'আমদানি করা পরীক্ষার ফলাফল'
                            ),
                        ] as $key => $label)

                        <div class="col-md-4">

                            <div class="bg-light rounded-3 p-3">

                                <div class="small text-secondary">

                                    {{ $label }}

                                </div>

                                <div class="fs-3 fw-bold text-success">

                                    {{ $importCounts[$key] }}

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="alert alert-success mt-3 mb-0">

                    {{ $t(
                'Total imported records',
                'মোট আমদানি করা রেকর্ড'
            ) }}:

                    <strong>{{ $importCounts['total'] }}</strong>

                </div>

                <a href="{{ route('patients.index') }}" class="btn btn-outline-primary mt-3">

                    <i class="bi bi-people me-1"></i>

                    {{ $t(
                'Open Patient List',
                'রোগীর তালিকা খুলুন'
            ) }}

                </a>

            </section>

        @endif


        {{-- Import errors --}}

        @if ($errors->any())

            <div class="alert alert-danger">

                <h2 class="h6 fw-bold">

                    {{ $t(
                'Import Review Required',
                'আমদানি পর্যালোচনা প্রয়োজন'
            ) }}

                </h2>

                <ul class="mb-0">

                    @foreach ($errors->all() as $message)

                        <li>{{ $message }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Permission and safety notice --}}

        <div class="alert alert-info small mb-4">

            <i class="bi bi-shield-lock me-1"></i>

            {{ $t(
        'Administrator access only. Preview is read-only. Database records are created only after explicit import confirmation.',
        'শুধুমাত্র অ্যাডমিনের জন্য। প্রিভিউ শুধু যাচাইয়ের জন্য। আমদানি নিশ্চিত করার পর ডেটাবেজ রেকর্ড তৈরি হবে।'
    ) }}

        </div>


        <div class="row g-4">

            {{-- Template download --}}

            <div class="col-lg-5">

                <section class="import-card">

                    <div class="import-icon">

                        <i class="bi bi-file-earmark-excel"></i>

                    </div>

                    <h2 class="import-title">

                        {{ $t(
        'Download Import Template',
        'আমদানির টেমপ্লেট ডাউনলোড করুন'
    ) }}

                    </h2>

                    <p class="import-description">

                        {{ $t(
        'Use the standard Excel workbook with predefined worksheets and column headings.',
        'নির্ধারিত ওয়ার্কশিট ও কলামসহ স্ট্যান্ডার্ড Excel ফাইল ব্যবহার করুন।'
    ) }}

                    </p>

                    @foreach ([
                            'Instructions' => $t(
                                'Instructions',
                                'নির্দেশাবলি'
                            ),
                            'Patients' => $sheetLabels['Patients'],
                            'Visits' => $sheetLabels['Visits'],
                            'Laboratory Results' =>
                                $sheetLabels['Laboratory Results'],
                        ] as $sheet => $label)

                        <div class="d-flex align-items-center
                                                gap-2 border-bottom py-3">

                            <i class="bi bi-file-earmark-spreadsheet
                                                  text-success"></i>

                            <span>{{ $label }}</span>

                        </div>

                    @endforeach

                    <a href="{{ route(
        'dashboard.research.import.template'
    ) }}" class="btn btn-success w-100 mt-4">

                        <i class="bi bi-download me-1"></i>

                        {{ $t(
        'Download Excel Template',
        'Excel টেমপ্লেট ডাউনলোড করুন'
    ) }}

                    </a>

                </section>

            </div>


            {{-- Upload and validation --}}

            <div class="col-lg-7">

                <section class="import-card">

                    <div class="import-icon">

                        <i class="bi bi-cloud-arrow-up"></i>

                    </div>

                    <h2 class="import-title">

                        {{ $t(
        'Upload Historical Workbook',
        'পুরোনো তথ্যের ওয়ার্কবুক আপলোড করুন'
    ) }}

                    </h2>

                    <p class="import-description">

                        {{ $t(
        'Select a completed Excel template for read-only validation.',
        'শুধু যাচাই করার জন্য পূরণ করা Excel টেমপ্লেট নির্বাচন করুন।'
    ) }}

                    </p>

                    <form method="POST" action="{{ route(
        'dashboard.research.import.preview'
    ) }}" enctype="multipart/form-data">

                        @csrf

                        <div class="import-upload">

                            <label for="historical_file" class="form-label">

                                {{ $t(
        'Select Excel File',
        'Excel ফাইল নির্বাচন করুন'
    ) }}

                            </label>

                            <input type="file" id="historical_file" name="file" accept=".xlsx"
                                class="form-control @error('file') is-invalid @enderror" required>

                            @error('file')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                            <div class="small text-secondary mt-3">

                                {{ $t(
        'Supported format: XLSX. Maximum size: 5 MB.',
        'সমর্থিত ফরম্যাট: XLSX। সর্বোচ্চ আকার: ৫ MB।'
    ) }}

                            </div>

                            <div class="small text-secondary mt-1">

                                {{ $t(
        'Maximum 1,000 data rows per worksheet.',
        'প্রতি ওয়ার্কশিটে সর্বোচ্চ ১,০০০ তথ্যের সারি।'
    ) }}

                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">

                            <i class="bi bi-check2-square me-1"></i>

                            {{ $t(
        'Validate & Preview',
        'যাচাই ও প্রিভিউ'
    ) }}

                        </button>

                    </form>

                    <div class="small text-secondary mt-3">

                        <i class="bi bi-lock me-1"></i>

                        {{ $t(
        'Uploaded workbooks are processed temporarily. No permanent uploaded workbook is created by this page.',
        'আপলোড করা ওয়ার্কবুক সাময়িকভাবে প্রক্রিয়া করা হয়। এই পেজ স্থায়ীভাবে আপলোড করা ফাইল সংরক্ষণ করে না।'
    ) }}

                    </div>

                </section>

            </div>

        </div>


        {{-- Workbook-level errors --}}

        @if (!empty($workbookErrors))

            <section class="alert alert-danger">

                <h2 class="h6 fw-bold">

                    <i class="bi bi-exclamation-triangle me-1"></i>

                    {{ $t(
                'Workbook Validation Failed',
                'ওয়ার্কবুক যাচাই ব্যর্থ হয়েছে'
            ) }}

                </h2>

                <ul class="mb-0">

                    @foreach ($workbookErrors as $message)

                        <li>{{ $message }}</li>

                    @endforeach

                </ul>

            </section>

        @endif


        {{-- Validation preview --}}

        @if ($result !== null)

            <section id="import-preview" class="mb-4">

                <h2 class="import-title mb-3">

                    <i class="bi bi-clipboard-check me-2"></i>

                    {{ $t(
                'Validation Summary',
                'যাচাইয়ের সারসংক্ষেপ'
            ) }}

                </h2>

                <div class="row g-3 mb-4">

                    <div class="col-md-4">

                        <div class="import-stat">

                            <div class="import-stat-label">

                                {{ $t(
                'Total Rows',
                'মোট সারি'
            ) }}

                            </div>

                            <div class="import-stat-value text-primary">

                                {{ $result['total_rows'] }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="import-stat">

                            <div class="import-stat-label">

                                {{ $t(
                'Valid Rows',
                'বৈধ সারি'
            ) }}

                            </div>

                            <div class="import-stat-value text-success">

                                {{ $result['valid_rows'] }}

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="import-stat">

                            <div class="import-stat-label">

                                {{ $t(
                'Invalid Rows',
                'অবৈধ সারি'
            ) }}

                            </div>

                            <div class="import-stat-value text-danger">

                                {{ $result['invalid_rows'] }}

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Validation status --}}

                @if ($result['ready_for_review'])

                    <div class="alert alert-success">

                        <i class="bi bi-check-circle me-1"></i>

                        {{ $t(
                        'All rows passed the current validation rules. No database records have been created.',
                        'সব সারি বর্তমান যাচাইয়ের নিয়ম অতিক্রম করেছে। কোনো ডেটাবেজ রেকর্ড তৈরি হয়নি।'
                    ) }}

                    </div>

                @elseif ($result['total_rows'] === 0)

                    <div class="alert alert-info">

                        <i class="bi bi-info-circle me-1"></i>

                        {{ $t(
                        'The workbook contains no data rows.',
                        'ওয়ার্কবুকে কোনো তথ্যের সারি নেই।'
                    ) }}

                    </div>

                @else

                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-circle me-1"></i>

                        {{ $t(
                        'Correct the invalid rows and upload the workbook again.',
                        'অবৈধ সারিগুলো সংশোধন করে ওয়ার্কবুক আবার আপলোড করুন।'
                    ) }}

                    </div>

                @endif


                {{-- Worksheet summary --}}

                <section class="import-card">

                    <h2 class="import-title">

                        {{ $t(
                'Worksheet Summary',
                'ওয়ার্কশিটের সারসংক্ষেপ'
            ) }}

                    </h2>

                    <div class="table-responsive">

                        <table class="table table-hover
                                                  import-table align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th scope="col">
                                        {{ $t('Worksheet', 'ওয়ার্কশিট') }}
                                    </th>

                                    <th scope="col">
                                        {{ $t('Total', 'মোট') }}
                                    </th>

                                    <th scope="col">
                                        {{ $t('Valid', 'বৈধ') }}
                                    </th>

                                    <th scope="col">
                                        {{ $t('Invalid', 'অবৈধ') }}
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($result['summary'] as $sheet => $summary)

                                    <tr>

                                        <th scope="row">

                                            {{ $sheetLabels[$sheet] ?? $sheet }}

                                        </th>

                                        <td>

                                            {{ $summary['total'] }}

                                        </td>

                                        <td class="text-success fw-semibold">

                                            {{ $summary['valid'] }}

                                        </td>

                                        <td class="text-danger fw-semibold">

                                            {{ $summary['invalid'] }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </section>


                {{-- Individual worksheet validation results --}}

                @foreach ($result['results'] as $sheet => $rows)

                    @if (!empty($rows))

                        <section class="import-card">

                            <h2 class="import-title">

                                <i class="bi bi-file-earmark-spreadsheet me-2"></i>

                                {{ $sheetLabels[$sheet] ?? $sheet }}

                            </h2>

                            <div class="table-responsive" style="max-height: 480px; overflow: auto;">

                                <table class="table table-hover
                                                                          import-table align-middle">

                                    <thead class="table-light sticky-top">

                                        <tr>

                                            <th scope="col">

                                                {{ $t(
                                'Excel Row',
                                'Excel সারি'
                            ) }}

                                            </th>

                                            <th scope="col">

                                                {{ $t(
                                'Status',
                                'অবস্থা'
                            ) }}

                                            </th>

                                            <th scope="col">

                                                {{ $t(
                                'Validation Details',
                                'যাচাইয়ের বিবরণ'
                            ) }}

                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach ($rows as $row)

                                            <tr>

                                                <td class="fw-semibold">

                                                    {{ $row['row'] }}

                                                </td>

                                                <td>

                                                    @if ($row['status'] === 'valid')

                                                                    <span class="badge text-bg-success">

                                                                        {{ $t(
                                                            'Valid',
                                                            'বৈধ'
                                                        ) }}

                                                                    </span>

                                                    @else

                                                                    <span class="badge text-bg-danger">

                                                                        {{ $t(
                                                            'Invalid',
                                                            'অবৈধ'
                                                        ) }}

                                                                    </span>

                                                    @endif

                                                </td>

                                                <td>

                                                    @if (empty($row['errors']))

                                                                    <span class="text-secondary">

                                                                        {{ $t(
                                                            'Validation passed',
                                                            'যাচাই সফল হয়েছে'
                                                        ) }}

                                                                    </span>

                                                    @else

                                                        <ul class="import-errors">

                                                            @foreach ($row['errors'] as $message)

                                                                <li>

                                                                    {{ $message }}

                                                                </li>

                                                            @endforeach

                                                        </ul>

                                                    @endif

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </section>

                    @endif

                @endforeach


                {{-- Import remains disabled --}}

                {{-- Authorized import confirmation --}}

                <section class="import-card">

                    <h2 class="import-title">

                        <i class="bi bi-shield-check me-2"></i>

                        {{ $t(
                'Import Confirmation',
                'আমদানি নিশ্চিতকরণ'
            ) }}

                    </h2>

                    @if (
                                $result['ready_for_review']
                                && !empty($confirmationToken)
                            )

                            <div class="alert alert-warning">

                                <i class="bi bi-exclamation-triangle me-1"></i>

                                {{ $t(
                            'Confirming this import will create new database records. Review the workbook carefully before continuing.',
                            'আমদানি নিশ্চিত করলে নতুন ডেটাবেজ রেকর্ড তৈরি হবে। চালিয়ে যাওয়ার আগে ওয়ার্কবুক ভালোভাবে পর্যালোচনা করুন।'
                        ) }}

                            </div>

                            <form method="POST" action="{{ route(
                            'dashboard.research.import.confirm'
                        ) }}" enctype="multipart/form-data">

                                @csrf

                                <input type="hidden" name="confirmation_token" value="{{ $confirmationToken }}">

                                <div class="mb-3">

                                    <label for="confirmed_file" class="form-label">

                                        {{ $t(
                            'Select the Same Validated Workbook',
                            'একই যাচাই করা ওয়ার্কবুক নির্বাচন করুন'
                        ) }}

                                    </label>

                                    <input type="file" id="confirmed_file" name="file" accept=".xlsx" class="form-control" required>

                                    <small class="text-secondary">

                                        {{ $t(
                            'The file must be identical to the validated workbook. Confirmation expires after 15 minutes.',
                            'ফাইলটি যাচাই করা ওয়ার্কবুকের সঙ্গে অভিন্ন হতে হবে। নিশ্চিতকরণের সময়সীমা ১৫ মিনিট।'
                        ) }}

                                    </small>

                                </div>

                                <div class="form-check mb-4">

                                    <input type="checkbox" class="form-check-input" name="confirm_import" id="confirm_import" value="1"
                                        required>

                                    <label class="form-check-label" for="confirm_import">

                                        {{ $t(
                            'I have reviewed the workbook and authorize the creation of new historical records.',
                            'আমি ওয়ার্কবুক পর্যালোচনা করেছি এবং নতুন পুরোনো তথ্যের রেকর্ড তৈরির অনুমোদন দিচ্ছি।'
                        ) }}

                                    </label>

                                </div>

                                <button type="submit" class="btn btn-success">

                                    <i class="bi bi-database-add me-1"></i>

                                    {{ $t(
                            'Confirm & Import Records',
                            'নিশ্চিত করে রেকর্ড আমদানি করুন'
                        ) }}

                                </button>

                                <a href="{{ route(
                            'dashboard.research.import'
                        ) }}" class="btn btn-outline-secondary">

                                    {{ $t('Cancel', 'বাতিল') }}

                                </a>

                            </form>

                    @else

                            <p class="import-description">

                                {{ $t(
                            'A non-empty workbook must pass all validation rules before import is available.',
                            'আমদানির আগে তথ্যসহ ওয়ার্কবুককে সব যাচাইয়ের নিয়ম অতিক্রম করতে হবে।'
                        ) }}

                            </p>

                            <button type="button" class="btn btn-secondary" disabled>

                                <i class="bi bi-lock me-1"></i>

                                {{ $t(
                            'Import Unavailable',
                            'আমদানি করা যাচ্ছে না'
                        ) }}

                            </button>

                            <a href="{{ route(
                            'dashboard.research.import'
                        ) }}" class="btn btn-outline-primary">

                                {{ $t(
                            'Validate Another File',
                            'অন্য ফাইল যাচাই করুন'
                        ) }}

                            </a>

                    @endif

                </section>

            </section>

        @endif


        {{-- Import instructions --}}

        <section class="import-card">

            <h2 class="import-title">

                <i class="bi bi-info-circle me-2"></i>

                {{ $t(
        'Import Instructions',
        'আমদানির নির্দেশাবলি'
    ) }}

            </h2>

            @php
                $steps = [

                    $t(
                        'Download the official Excel template.',
                        'নির্ধারিত Excel টেমপ্লেট ডাউনলোড করুন।'
                    ),

                    $t(
                        'Enter historical data without changing worksheet names or column headings.',
                        'ওয়ার্কশিট ও কলামের নাম পরিবর্তন না করে পুরোনো তথ্য লিখুন।'
                    ),

                    $t(
                        'Use YYYY-MM-DD dates and approved laboratory test codes and units.',
                        'YYYY-MM-DD তারিখ এবং অনুমোদিত ল্যাব টেস্ট কোড ও ইউনিট ব্যবহার করুন।'
                    ),

                    $t(
                        'Upload the workbook and review validation errors.',
                        'ওয়ার্কবুক আপলোড করে যাচাইয়ের ত্রুটি পর্যালোচনা করুন।'
                    ),

                    $t(
                        'Correct invalid or duplicate records before further review.',
                        'পরবর্তী পর্যালোচনার আগে অবৈধ বা একাধিক রেকর্ড সংশোধন করুন।'
                    ),

                ];
            @endphp

            @foreach ($steps as $index => $step)

                <div class="import-step">

                    <span class="import-step-number">

                        {{ $index + 1 }}

                    </span>

                    <span>{{ $step }}</span>

                </div>

            @endforeach

        </section>


        {{-- Confidentiality notice --}}

        <div class="alert alert-warning small">

            <i class="bi bi-shield-lock me-1"></i>

            {{ $t(
        'Historical workbooks may contain confidential medical information. Use approved secure storage and do not share patient files with unauthorized individuals.',
        'পুরোনো ওয়ার্কবুকে গোপনীয় চিকিৎসার তথ্য থাকতে পারে। অনুমোদিত নিরাপদ স্টোরেজ ব্যবহার করুন এবং অননুমোদিত ব্যক্তির সঙ্গে রোগীর ফাইল শেয়ার করবেন না।'
    ) }}

        </div>

    </div>

@endcan
@endcan
@endcan

@endsection