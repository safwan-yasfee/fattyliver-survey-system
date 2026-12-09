@php
    $isBangla = app()->getLocale() === 'bn';

    $errorCode = trim($__env->yieldContent('code'));

    $errors = [

        '401' => [
            'en' => [
                'Unauthorized',
                'Please sign in to access this resource.',
            ],
            'bn' => [
                'অনুমোদন প্রয়োজন',
                'এই তথ্য ব্যবহারের জন্য অনুগ্রহ করে সাইন ইন করুন।',
            ],
        ],

        '402' => [
            'en' => [
                'Payment Required',
                'This resource requires additional authorization.',
            ],
            'bn' => [
                'পেমেন্ট প্রয়োজন',
                'এই তথ্য ব্যবহারের জন্য অতিরিক্ত অনুমোদন প্রয়োজন।',
            ],
        ],

        '403' => [
            'en' => [
                'Access Denied',
                'You do not have permission to access this resource. Contact your administrator if necessary.',
            ],
            'bn' => [
                'প্রবেশাধিকার নেই',
                'এই তথ্য ব্যবহারের অনুমতি আপনার নেই। প্রয়োজনে প্রশাসকের সঙ্গে যোগাযোগ করুন।',
            ],
        ],

        '404' => [
            'en' => [
                'Page Not Found',
                'The requested page or record could not be found.',
            ],
            'bn' => [
                'পেজ খুঁজে পাওয়া যায়নি',
                'আপনার অনুরোধ করা পেজ অথবা রেকর্ডটি খুঁজে পাওয়া যায়নি।',
            ],
        ],

        '419' => [
            'en' => [
                'Session Expired',
                'Your request has expired. Please return to the application and try again.',
            ],
            'bn' => [
                'সেশনের মেয়াদ শেষ',
                'আপনার অনুরোধের মেয়াদ শেষ হয়েছে। অনুগ্রহ করে অ্যাপ্লিকেশনে ফিরে আবার চেষ্টা করুন।',
            ],
        ],

        '429' => [
            'en' => [
                'Too Many Requests',
                'Too many requests have been submitted. Please try again later.',
            ],
            'bn' => [
                'অতিরিক্ত অনুরোধ',
                'অনেক বেশি অনুরোধ পাঠানো হয়েছে। অনুগ্রহ করে কিছুক্ষণ পরে আবার চেষ্টা করুন।',
            ],
        ],

        '500' => [
            'en' => [
                'Server Error',
                'An unexpected error occurred. Please try again or contact your administrator.',
            ],
            'bn' => [
                'সার্ভারে সমস্যা',
                'একটি অপ্রত্যাশিত সমস্যা হয়েছে। আবার চেষ্টা করুন অথবা প্রশাসকের সঙ্গে যোগাযোগ করুন।',
            ],
        ],

        '503' => [
            'en' => [
                'Service Unavailable',
                'The service is temporarily unavailable. Please try again later.',
            ],
            'bn' => [
                'সেবা সাময়িকভাবে বন্ধ',
                'সেবাটি বর্তমানে উপলব্ধ নয়। অনুগ্রহ করে কিছুক্ষণ পরে আবার চেষ্টা করুন।',
            ],
        ],

    ];

    $language = $isBangla ? 'bn' : 'en';

    $fallback = $isBangla
        ? [
            'অনুরোধ সম্পন্ন করা যায়নি',
            'অনুগ্রহ করে আবার চেষ্টা করুন অথবা প্রশাসকের সঙ্গে যোগাযোগ করুন।',
        ]
        : [
            'Unable to Complete Request',
            'Please try again or contact your administrator.',
        ];

    [$errorTitle, $errorMessage] =
        $errors[$errorCode][$language] ?? $fallback;

    $brand = $isBangla
        ? 'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা সিস্টেম'
        : 'Fatty Liver Research & Management System';

    $workspace = $isBangla
        ? 'ক্লিনিক্যাল গবেষণা কর্মক্ষেত্র'
        : 'Clinical Study Workspace';

    $returnLabel = $isBangla
        ? 'অ্যাপ্লিকেশনে ফিরে যান'
        : 'Return to Application';

    $contactLabel = $isBangla
        ? 'সহায়তার জন্য সিস্টেম প্রশাসকের সঙ্গে যোগাযোগ করুন।'
        : 'Contact your system administrator for assistance.';

    $confidentialLabel = $isBangla
        ? 'গোপনীয় ক্লিনিক্যাল গবেষণা সিস্টেম'
        : 'Confidential Clinical Research System';
@endphp

<!DOCTYPE html>

<html lang="{{ $language }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="robots" content="noindex, nofollow">

    <title>{{ $errorCode }} — {{ $errorTitle }}</title>

    <style>

        :root {
            color-scheme: light;
            --primary: #115e59;
            --primary-dark: #104c50;
            --text: #172b35;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f1f6f7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;

            padding: 24px;

            font-family: system-ui, -apple-system,
                         "Segoe UI", sans-serif;

            color: var(--text);

            background:
                radial-gradient(
                    circle at top left,
                    #d7eeeb,
                    transparent 48%
                ),
                var(--background);
        }

        html[lang="bn"] body {
            font-family: "Nirmala UI",
                         "Hind Siliguri",
                         system-ui,
                         sans-serif;
            line-height: 1.8;
        }

        .error-container {
            width: 100%;
            max-width: 580px;
        }

        .error-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;

            box-shadow:
                0 20px 60px rgba(15, 76, 80, 0.10);
        }

        .brand-header {
            padding: 25px 30px;
            background: var(--primary-dark);
            color: #ffffff;
        }

        .brand-name {
            margin: 0 0 6px;
            font-size: 18px;
            font-weight: 700;
        }

        .brand-subtitle {
            margin: 0;
            font-size: 13px;
            color: #d0e7e5;
        }

        .error-content {
            padding: 40px 32px;
            text-align: center;
        }

        .error-icon {
            width: 76px;
            height: 76px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 20px;

            border-radius: 22px;
            background: #e4f3f0;
            color: var(--primary);
        }

        .error-code {
            margin: 0;
            font-size: clamp(64px, 15vw, 100px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -3px;
            color: var(--primary);
        }

        .error-title {
            margin: 18px 0 12px;
            font-size: 26px;
            line-height: 1.5;
            font-weight: 700;
        }

        .error-message {
            max-width: 430px;
            margin: 0 auto 26px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            padding: 13px 22px;
            border-radius: 10px;

            background: var(--primary);
            color: #ffffff;

            text-decoration: none;
            font-size: 14px;
            font-weight: 600;

            transition: background 0.2s ease;
        }

        .button:hover {
            background: var(--primary-dark);
        }

        .button:focus-visible {
            outline: 3px solid #2dd4bf;
            outline-offset: 4px;
        }

        .contact-note {
            margin: 25px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .error-footer {
            padding: 18px 24px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }

        @media (max-width: 480px) {

            body {
                padding: 15px;
            }

            .brand-header {
                padding: 20px;
            }

            .error-content {
                padding: 30px 20px;
            }

            .error-title {
                font-size: 22px;
            }

            .button {
                width: 100%;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }

    </style>

</head>

<body>

    <main class="error-container">

        <section class="error-card"
                 aria-labelledby="error-title">

            <header class="brand-header">

                <p class="brand-name">
                    {{ $brand }}
                </p>

                <p class="brand-subtitle">
                    {{ $workspace }}
                </p>

            </header>

            <div class="error-content">

                <div class="error-icon" aria-hidden="true">

                    <svg width="38"
                         height="38"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>

                        <path d="M12 8v4"/>

                        <path d="M12 16h.01"/>

                    </svg>

                </div>

                <p class="error-code">
                    {{ $errorCode }}
                </p>

                <h1 class="error-title" id="error-title">
                    {{ $errorTitle }}
                </h1>

                <p class="error-message">
                    {{ $errorMessage }}
                </p>

                <div class="actions">

                    <a href="{{ url('/') }}"
                       class="button">

                        <svg width="18"
                             height="18"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <path d="M19 12H5"/>

                            <path d="m12 19-7-7 7-7"/>

                        </svg>

                        {{ $returnLabel }}

                    </a>

                </div>

                <p class="contact-note">
                    {{ $contactLabel }}
                </p>

            </div>

            <footer class="error-footer">

                {{ $confidentialLabel }}

            </footer>

        </section>

    </main>

</body>

</html>