@php
    $isBn = app()->getLocale() === 'bn';

    $tr = fn ($en, $bn) => $isBn ? $bn : $en;

    $remainingSeconds = max(
        0,
        $expiresAt->getTimestamp() - now()->timestamp
    );
@endphp

<!DOCTYPE html>
<html lang="{{ $isBn ? 'bn' : 'en' }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="referrer" content="no-referrer">

    <title>
        {{ $tr('Login Verification', 'লগইন যাচাইকরণ') }}
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        :root {
            --primary: #123e3a;
            --primary-hover: #19584f;
            --muted: #64748b;
            --border: #dce7e3;
            --light-green: #e8f5ef;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(
                    circle at top left,
                    #d8ede5,
                    transparent 45%
                ),
                linear-gradient(
                    135deg,
                    #f4f8f6,
                    #e5efeb
                );

            font-family:
                "Segoe UI",
                "Nirmala UI",
                Arial,
                sans-serif;

            color: #172b2a;
        }

        .otp-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 32px 16px;
        }

        .brand-section {
            text-align: center;
            margin-bottom: 26px;
        }

        .brand-title {
            color: var(--primary);
            font-weight: 750;
            font-size: 24px;
            margin-bottom: 7px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .otp-card {
            width: 100%;
            max-width: 460px;
            padding: 32px;
            border: 1px solid var(--border);
            border-radius: 24px;
            background: #ffffff;
            box-shadow:
                0 18px 60px rgba(18, 62, 58, 0.09);
        }

        .language-switch {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
            margin-bottom: 16px;
        }

        .language-button {
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--muted);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
        }

        .language-button.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .security-icon {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: var(--light-green);
            color: #167568;
            border-radius: 50%;
        }

        .otp-title {
            font-size: 27px;
            font-weight: 750;
            text-align: center;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .otp-description {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 26px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #334155;
        }

        .otp-input {
            height: 66px;
            border-radius: 13px;
            border: 1.5px solid var(--border);
            text-align: center;
            letter-spacing: 10px;
            font-size: 30px;
            font-weight: 700;
            color: var(--primary);
            padding-left: 18px;
        }

        .otp-input::placeholder {
            color: #cbd5e1;
        }

        .otp-input:focus {
            border-color: #167568;
            box-shadow:
                0 0 0 4px rgba(22, 117, 104, 0.10);
        }

        .otp-meta {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
            margin: 14px 0 22px;
        }

        .timer {
            color: #167568;
            font-weight: 700;
        }

        .timer.expired {
            color: #b91c1c;
        }

        .verify-button {
            width: 100%;
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: 650;
            transition: background 0.2s;
        }

        .verify-button:hover {
            background: var(--primary-hover);
            color: #ffffff;
        }

        .verify-button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .resend-section {
            text-align: center;
            margin-top: 23px;
            font-size: 13px;
            color: var(--muted);
        }

        .resend-button {
            border: none;
            background: transparent;
            color: #167568;
            font-weight: 650;
            padding: 5px;
        }

        .resend-button:disabled {
            color: #94a3b8;
            cursor: not-allowed;
        }

        .cancel-button {
            width: 100%;
            padding: 12px;
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .cancel-button:hover {
            background: #edf2f7;
        }

        .security-footer {
            max-width: 460px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            margin-top: 24px;
            line-height: 1.8;
        }

        .alert {
            border-radius: 10px;
            font-size: 13px;
        }

        @media (max-width: 480px) {

            .otp-card {
                padding: 24px 20px;
                border-radius: 18px;
            }

            .brand-title {
                font-size: 20px;
            }

            .otp-title {
                font-size: 23px;
            }

            .otp-input {
                font-size: 25px;
                letter-spacing: 7px;
            }

        }

    </style>

</head>

<body>

<main class="otp-wrapper">

    <!-- Project Branding -->

    <div class="brand-section">

        <h1 class="brand-title">

            {{ $tr(
                'Fatty Liver Research & Management',
                'ফ্যাটি লিভার গবেষণা ও ব্যবস্থাপনা'
            ) }}

        </h1>

        <div class="brand-subtitle">

            {{ $tr(
                'Clinical Study Workspace',
                'ক্লিনিক্যাল গবেষণা কর্মক্ষেত্র'
            ) }}

        </div>

    </div>

    <!-- Verification Card -->

    <div class="otp-card">

        <!-- Language Switch -->

        <div class="language-switch">

            @foreach (['en' => 'English', 'bn' => 'বাংলা'] as $locale => $label)

                <form method="POST"
                      action="{{ route('language.switch', $locale) }}">

                    @csrf

                    <button type="submit"
                            class="language-button
                            {{ app()->getLocale() === $locale
                                ? 'active'
                                : '' }}">

                        {{ $label }}

                    </button>

                </form>

            @endforeach

        </div>

        <!-- Security Icon -->

        <div class="security-icon">

            <svg width="36"
                 height="36"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11"/>

                <path d="m9 12 2 2 4-4"/>

            </svg>

        </div>

        <h2 class="otp-title">

            {{ $tr(
                'Verify your identity',
                'আপনার পরিচয় যাচাই করুন'
            ) }}

        </h2>

        <p class="otp-description">

            {{ $tr(
                'Enter the six-digit verification code sent to your registered email address.',
                'আপনার নিবন্ধিত ইমেইলে পাঠানো ছয় সংখ্যার যাচাইকরণ কোডটি লিখুন।'
            ) }}

        </p>

        <!-- Success Message -->

        @if (session('status'))

            <div class="alert alert-success"
                 role="status">

                {{ session('status') }}

            </div>

        @endif

        <!-- Validation Messages -->

        @if ($errors->any())

            <div class="alert alert-danger"
                 role="alert">

                @foreach ($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        @if ($isExpired)

            <div class="alert alert-warning">

                {{ $tr(
                    'Your code has expired. Request a new code to continue.',
                    'আপনার কোডের মেয়াদ শেষ হয়েছে। নতুন কোডের জন্য অনুরোধ করুন।'
                ) }}

            </div>

        @endif

        <!-- OTP Verification Form -->

        <form method="POST"
              action="{{ route('otp.verify') }}"
              autocomplete="off">

            @csrf

            <div class="mb-2">

                <label for="otp"
                       class="form-label">

                    {{ $tr(
                        'Verification code',
                        'যাচাইকরণ কোড'
                    ) }}

                </label>

                <input type="text"
                       name="otp"
                       id="otp"
                       class="form-control otp-input"
                       maxlength="6"
                       minlength="6"
                       inputmode="numeric"
                       pattern="[0-9]{6}"
                       autocomplete="one-time-code"
                       placeholder="000000"
                       dir="ltr"
                       aria-describedby="otpTimer"
                       required
                       autofocus
                       @disabled($isExpired)>

            </div>

            <div class="otp-meta">

                <div>

                    {{ $tr(
                        'Expires in:',
                        'মেয়াদ বাকি:'
                    ) }}

                    <span class="timer"
                          id="otpTimer"
                          role="timer"
                          data-seconds="{{ $remainingSeconds }}">

                        --:--

                    </span>

                </div>

                <div>

                    {{ $tr(
                        'Attempts remaining:',
                        'অবশিষ্ট চেষ্টা:'
                    ) }}

                    <strong>
                        {{ $remainingAttempts }}
                    </strong>

                </div>

            </div>

            <button type="submit"
                    id="verifyButton"
                    class="verify-button"
                    @disabled($isExpired)>

                {{ $tr(
                    'Verify & Continue',
                    'যাচাই করে এগিয়ে যান'
                ) }}

            </button>

        </form>

        <!-- Resend Code -->

        <div class="resend-section">

            {{ $tr(
                "Didn't receive the code?",
                'কোড পাননি?'
            ) }}

            <form method="POST"
                  action="{{ route('otp.resend') }}">

                @csrf

                <button type="submit"
                        class="resend-button"
                        @disabled(!$canResend)>

                    {{ $tr(
                        'Resend verification code',
                        'পুনরায় যাচাইকরণ কোড পাঠান'
                    ) }}

                </button>

            </form>

            @if (!$canResend)

                <div class="mt-2 small">

                    {{ $tr(
                        'Please wait at least 60 seconds after the last code was sent, then refresh this page.',
                        'শেষ কোড পাঠানোর পর অন্তত ৬০ সেকেন্ড অপেক্ষা করে পেজটি রিফ্রেশ করুন।'
                    ) }}

                </div>

            @endif

        </div>

        <hr class="my-4">

        <!-- Cancel Authentication -->

        <form method="POST"
              action="{{ route('otp.cancel') }}">

            @csrf

            <button type="submit"
                    class="cancel-button">

                &larr;

                {{ $tr(
                    'Back to Sign In',
                    'সাইন ইন পেজে ফিরে যান'
                ) }}

            </button>

        </form>

    </div>

    <!-- Confidentiality Footer -->

    <div class="security-footer">

        {{ $tr(
            'Secure authentication · Confidential clinical workspace',
            'নিরাপদ যাচাইকরণ · গোপনীয় ক্লিনিক্যাল কর্মক্ষেত্র'
        ) }}

        <br>

        {{ $tr(
            'Never share your verification code with anyone.',
            'আপনার যাচাইকরণ কোড কারও সাথে শেয়ার করবেন না।'
        ) }}

    </div>

</main>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const otpInput = document.getElementById('otp');

        const timer = document.getElementById('otpTimer');

        const verifyButton =
            document.getElementById('verifyButton');

        const expiredText = @json(
            $tr('Expired', 'মেয়াদ শেষ')
        );

        if (otpInput) {

            otpInput.addEventListener('input', function () {

                this.value = this.value
                    .replace(/[^0-9]/g, '')
                    .slice(0, 6);

            });

        }

        const deadline = Date.now() +
            Math.max(
                0,
                Number(timer.dataset.seconds)
            ) * 1000;

        function updateTimer() {

            const seconds = Math.max(
                0,
                Math.ceil(
                    (deadline - Date.now()) / 1000
                )
            );

            if (seconds <= 0) {

                timer.textContent = expiredText;

                timer.classList.add('expired');

                verifyButton.disabled = true;

                otpInput.disabled = true;

                return;

            }

            const minutes = Math.floor(seconds / 60);

            const remaining = seconds % 60;

            timer.textContent =
                String(minutes).padStart(2, '0')
                + ':'
                + String(remaining).padStart(2, '0');

        }

        updateTimer();

        setInterval(updateTimer, 1000);

    });

</script>

</body>

</html>