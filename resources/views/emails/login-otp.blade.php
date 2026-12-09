<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Verification</title>
</head>

<body style="margin:0;
             padding:0;
             background-color:#f1f5f9;
             font-family:Arial,Helvetica,sans-serif;">

<table role="presentation"
       width="100%"
       cellspacing="0"
       cellpadding="0"
       style="background-color:#f1f5f9;">

    <tr>
        <td align="center" style="padding:30px 12px;">

            <table role="presentation"
                   width="100%"
                   cellspacing="0"
                   cellpadding="0"
                   style="max-width:600px;
                          background-color:#ffffff;
                          border-radius:12px;
                          overflow:hidden;">

                <!-- Header -->

                <tr>
                    <td align="center"
                        style="background-color:#123e3a;
                               padding:30px 20px;
                               color:#ffffff;">

                        <h1 style="margin:0;
                                   font-size:23px;
                                   line-height:1.5;">

                            Fatty Liver Research
                            &amp; Management

                        </h1>

                        <p style="margin:10px 0 0;
                                  font-size:12px;
                                  color:#b7ded7;
                                  letter-spacing:2px;">

                            SECURE AUTHENTICATION

                        </p>

                    </td>
                </tr>

                <!-- Email Body -->

                <tr>
                    <td style="padding:32px 24px;">

                        <h2 style="margin:0 0 24px;
                                   color:#172b2a;
                                   font-size:24px;">

                            Login Verification

                        </h2>

                        <p style="color:#475569;
                                  font-size:15px;">

                            Dear User,

                        </p>

                        <p style="color:#475569;
                                  font-size:15px;
                                  line-height:1.8;">

                            A sign-in request has been made
                            to your account. Use the
                            verification code below to
                            continue.

                        </p>

                        <!-- OTP Code -->

                        <table role="presentation"
                               width="100%"
                               cellspacing="0"
                               cellpadding="0"
                               style="margin:25px 0;
                                      background-color:#edf7f4;
                                      border-radius:10px;">

                            <tr>
                                <td align="center"
                                    style="padding:25px 10px;">

                                    <p style="margin:0;
                                              font-size:12px;
                                              color:#475569;
                                              letter-spacing:1px;">

                                        YOUR VERIFICATION CODE

                                    </p>

                                    <p style="margin:18px 0;
                                              font-size:36px;
                                              font-weight:bold;
                                              letter-spacing:8px;
                                              color:#123e3a;">

                                        {{ $code }}

                                    </p>

                                    <p style="margin:0;
                                              font-size:13px;
                                              color:#64748b;">

                                        Expires in 5 minutes

                                    </p>

                                </td>
                            </tr>

                        </table>

                        <!-- Security Reminder -->

                        <table role="presentation"
                               width="100%"
                               cellspacing="0"
                               cellpadding="0"
                               style="background-color:#fffbeb;
                                      border:1px solid #fde68a;
                                      border-radius:8px;">

                            <tr>
                                <td style="padding:16px;">

                                    <strong style="color:#92400e;
                                                   font-size:14px;">

                                        Security Reminder

                                    </strong>

                                    <p style="margin:8px 0 0;
                                              color:#475569;
                                              font-size:13px;
                                              line-height:1.7;">

                                        Never share this code
                                        with anyone.

                                        If you did not request
                                        this code, contact your
                                        system administrator.

                                    </p>

                                </td>
                            </tr>

                        </table>

                        <p style="margin:28px 0 0;
                                  text-align:center;
                                  color:#94a3b8;
                                  font-size:12px;">

                            This is an automated email.
                            Please do not reply.

                        </p>

                    </td>
                </tr>

                <!-- Footer -->

                <tr>
                    <td align="center"
                        style="background-color:#123e3a;
                               padding:22px 15px;
                               color:#ffffff;">

                        <p style="margin:0;
                                  font-size:13px;">

                            Fatty Liver Research
                            &amp; Management System

                        </p>

                        <p style="margin:8px 0 0;
                                  font-size:12px;
                                  color:#b7ded7;">

                            Better records. Better care.

                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

</table>

</body>
</html>