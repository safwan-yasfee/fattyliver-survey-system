<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', app()->getLocale() === 'bn'
            ? 'রোগীর কার্যক্ষেত্র'
            : 'Patient Workspace')
        | {{ app()->getLocale() === 'bn'
            ? 'ফ্যাটি লিভার গবেষণা'
            : 'Fatty Liver Research' }}
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('styles')
</head>

<body class="su">

    @php
        $studyUsersBn = app()->getLocale() === 'bn';
    @endphp

    <a href="#main-content" class="visually-hidden-focusable">
        {{ $studyUsersBn
            ? 'মূল বিষয়বস্তুতে যান'
            : 'Skip to content' }}
    </a>

    @include('study-ui.partials.sidebar')

    <div class="su-shell">
        @include('study-ui.partials.topbar')

        <main id="main-content" class="su-main" tabindex="-1">

            <nav class="su-breadcrumb"
                 aria-label="{{ $studyUsersBn
                    ? 'নেভিগেশন পথ'
                    : 'Breadcrumb' }}">

                <a href="{{ route('dashboard') }}">
                    {{ $studyUsersBn
                        ? 'কার্যক্ষেত্র'
                        : 'Workspace' }}
                </a>

                <i class="bi bi-chevron-right" aria-hidden="true"></i>

                <span>@yield('title')</span>
            </nav>

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">

                    <strong>
                        {{ $studyUsersBn
                            ? 'অনুগ্রহ করে নিচের বিষয়গুলো পরীক্ষা করুন:'
                            : 'Please check the following:' }}
                    </strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            @yield('content')

        </main>

        @include('study-ui.partials.footer')
    </div>

    <div class="modal fade"
         id="suConfirm"
         tabindex="-1"
         aria-labelledby="suConfirmTitle"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h2 id="suConfirmTitle" class="modal-title fs-5">
                        {{ $studyUsersBn
                            ? 'পরিবর্তন নিশ্চিত করুন'
                            : 'Confirm change' }}
                    </h2>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="{{ $studyUsersBn
                                ? 'বন্ধ করুন'
                                : 'Close' }}"></button>

                </div>

                <div id="suConfirmText" class="modal-body"></div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                        {{ $studyUsersBn
                            ? 'বাতিল করুন'
                            : 'Cancel' }}

                    </button>

                    <button type="button"
                            id="suConfirmYes"
                            class="btn btn-danger">

                        <i class="bi bi-check2"></i>

                        {{ $studyUsersBn
                            ? 'নিশ্চিত করুন'
                            : 'Confirm' }}

                    </button>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/study-ui.js') }}" defer></script>

    @stack('scripts')

</body>
</html>