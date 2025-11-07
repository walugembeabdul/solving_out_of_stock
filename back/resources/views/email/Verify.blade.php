<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f9fafb; font-family: Arial, sans-serif; color: #333;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 40px 0;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="480"
                    style="background-color: #ffffff; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                    <tr>
                        <td align="center" style="padding: 40px 30px 20px 30px;">
                            <h2 style="margin: 0; color: #111827; font-size: 22px;">Verify Your Email Address</h2>
                        </td>
                        <td align="center" style="padding: 40px 30px 20px 30px;">
                            <h2 style="margin: 0; color: #111827; font-size: 22px;">Hello {{$user->name}}</h2>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 0 30px 30px 30px;">
                            <p style="font-size: 15px; color: #4b5563; line-height: 1.5; margin-bottom: 30px;">
                                Thank you for registering! Please click the button below to verify your email address.
                            </p>

                            <a href="{{ url('/email/verify/'.$user->verify_token) }}"
                               style="display: inline-block; padding: 12px 24px; background-color: #4f46e5; color: #ffffff;
                                      text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px;">
                                Verify Email
                            </a>

                            <p style="font-size: 13px; color: #6b7280; margin-top: 30px;">
                                Or copy and paste this link into your browser:<br>
                                <a href="{{ url('/email/verify/'.$user->verify_token) }}"
                                   style="color: #4f46e5; text-decoration: underline; word-break: break-all;">
                                    {{ url('/email/verify/'.$user->verify_token) }}
                                </a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 20px 30px; border-top: 1px solid #e5e7eb;">
                            <p style="font-size: 12px; color: #9ca3af; margin: 0;">
                                If you didn’t create an account, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
