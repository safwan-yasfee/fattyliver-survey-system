<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Approved</title>
</head>

<body style="margin:0;padding:25px;background:#f1f5f9;
font-family:Arial,sans-serif;color:#243746;">

    <div style="max-width:600px;margin:auto;background:#ffffff;
    border-radius:12px;overflow:hidden;">

        <div style="background:#164e63;color:#ffffff;
        padding:25px;text-align:center;">

            <h2 style="margin:0;">
                Fatty Liver Research
            </h2>

            <p>Research & Management System</p>

        </div>

        <div style="padding:30px;">

            <h2 style="color:#198754;">
                Account Approved
            </h2>

            <p>Hello {{ $user->name }},</p>

            <p>
                Your account has been approved by the
                system administrator.
            </p>

            <div style="background:#f1f5f9;padding:20px;
            border-radius:8px;">

                <p>
                    <strong>Email:</strong><br>
                    {{ $user->email }}
                </p>

                <p>
                    <strong>Temporary Password:</strong><br>
                    {{ $temporaryPassword }}
                </p>

                <p>
                    <strong>Assigned Role:</strong><br>
                    {{ $user->role?->name }}
                </p>

                <p>
                    <strong>Password Validity:</strong><br>
                    24 hours
                </p>

            </div>

            <p>
                Please sign in using your temporary password
                and create your permanent password.
            </p>

            <p>
                Your temporary password will expire
                after 24 hours.
            </p>

            <div style="text-align:center;margin:30px 0;">

                <a href="{{ $loginUrl }}"
                   style="background:#164e63;color:#ffffff;
                   padding:14px 30px;border-radius:6px;
                   text-decoration:none;">

                    Sign In to Your Account

                </a>

            </div>

            <p style="color:#b45309;">
                Do not share your temporary password
                with anyone.
            </p>

        </div>

        <div style="background:#e2e8f0;padding:15px;
        text-align:center;font-size:12px;">

            Fatty Liver Research & Management System<br>
            This is an automated email.

        </div>

    </div>

</body>
</html>