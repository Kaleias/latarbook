<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password reset code</title>
</head>
<body style="margin: 0; padding: 0; background: #0D1117; font-family: Arial, Helvetica, sans-serif; color: #C4C4C4;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background: #0D1117; padding: 32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 480px; background: #171B23; border: 1px solid #2E3545; border-radius: 10px;">
                    <tr>
                        <td style="padding: 24px 28px; border-bottom: 1px solid #2E3545;">
                            <span style="font-size: 22px; font-weight: bold; color: #254AB9;">LATARSMART</span><span style="font-size: 22px; font-weight: bold; color: #FFD700;">PA</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 12px; font-size: 16px; color: #ffffff;">Hi {{ $userName }},</p>
                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.6;">
                                Use this code to reset your password. Enter it on the reset page together with your new password.
                            </p>
                            <div style="text-align: center; margin: 0 0 24px;">
                                <span style="display: inline-block; padding: 14px 24px; background: #0D1117; border: 1px solid #254AB9; border-radius: 8px; font-family: 'Courier New', monospace; font-size: 32px; font-weight: bold; letter-spacing: 10px; color: #ffffff;">{{ $code }}</span>
                            </div>
                            <p style="margin: 0 0 8px; font-size: 13px; color: #8b949e;">This code expires in {{ $expiresInMinutes }} minutes.</p>
                            <p style="margin: 0; font-size: 13px; color: #8b949e;">If you didn't ask to reset your password, you can ignore this email. Your password won't change.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
