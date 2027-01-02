<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request — Al-Madina Enterprises ERP</title>
</head>
<body style="margin:0; padding:0; background-color:#e6f0fc; font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; color:#0b2863;">
    <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="background-color:#e6f0fc; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" width="600" style="max-width:600px; width:100%; background:#ffffff; border-radius:18px; border:2px solid #1565c0; overflow:hidden; box-shadow:0 12px 30px rgba(0,65,130,0.16);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(95deg, #00449E 0%, #0866D9 100%); padding:24px 28px; text-align:left;">
                            <div style="font-size:20px; font-weight:800; color:#ffffff; letter-spacing:-0.01em;">
                                Al-Madina Enterprises
                            </div>
                            <div style="font-size:12.5px; font-weight:600; color:#dbeafe; margin-top:4px;">
                                Enterprise Resource Planning (ERP) &bull; Account Security
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px 30px 26px;">
                            <div style="font-size:18px; font-weight:800; color:#0b2863; margin-bottom:12px;">
                                Password Reset Verification
                            </div>
                            <p style="margin:0 0 14px; font-size:14px; line-height:1.65; color:#334155;">
                                Assalam-o-Alaikum <strong>{{ $userName }}</strong>,
                            </p>
                            <p style="margin:0 0 20px; font-size:14px; line-height:1.65; color:#334155;">
                                We received a request to reset the ERP portal password for your account (<strong>{{ $userEmail }}</strong>). Click the secure button below to set a new password:
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="margin:22px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block; background:#0866d9; color:#ffffff; text-decoration:none; font-size:15px; font-weight:700; padding:14px 32px; border-radius:11px; border:1px solid #00449e;">
                                            Reset My Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background:#f4f8ff; border:1px solid #bfdbfe; border-radius:10px; padding:12px 15px; font-size:12.5px; line-height:1.55; color:#1e3a8a; margin-bottom:18px;">
                                This password reset link will expire in <strong>{{ $expireMinutes }} minutes</strong>. If you did not request a password reset, please ignore this email — your account remains safe.
                            </div>

                            <p style="margin:0 0 6px; font-size:12px; font-weight:700; color:#64748b;">
                                Button not working? Copy and paste this secure link into your browser:
                            </p>
                            <p style="margin:0; font-size:11.5px; line-height:1.5; word-break:break-all; color:#0284c7;">
                                <a href="{{ $resetUrl }}" style="color:#0284c7; text-decoration:underline;">{{ $resetUrl }}</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:16px 30px; font-size:11.5px; color:#64748b; text-align:center;">
                            &copy; {{ date('Y') }} Al-Madina Enterprises | ERP System. Automated security email — please do not share your reset link.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
