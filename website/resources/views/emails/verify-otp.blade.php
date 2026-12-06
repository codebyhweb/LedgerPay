<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LedgerPay Verification Code</title>
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; background-color: #F4F7F6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #101D32; }
    </style>
</head>
<body style="margin: 0; padding: 32px 16px; background-color: #F4F7F6;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; margin: 0 auto; background-color: #FFFFFF; border-radius: 20px; overflow: hidden; border: 1px solid #E6EBF0; box-shadow: 0 4px 16px rgba(16, 29, 50, 0.04);">
        <!-- Header -->
        <tr>
            <td style="background-color: #101D32; padding: 32px 36px; text-align: left;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="vertical-align: middle; padding-right: 12px;">
                            <svg width="28" height="36" viewBox="22 13 56 74" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 13H52A26 26 0 0 1 76.39 30H22Z" fill="#FFFFFF"/>
                                <path d="M22 36H77.83A26 26 0 0 1 73.91 53H22Z" fill="#FFFFFF"/>
                                <path d="M22 59H68.61A26 26 0 0 1 52 65H44V87H22Z" fill="#A7F3D0"/>
                            </svg>
                        </td>
                        <td style="vertical-align: middle;">
                            <span style="font-size: 24px; font-weight: 700; color: #FFFFFF; letter-spacing: -0.5px;">ledgerpay</span>
                        </td>
                    </tr>
                </table>
                <div style="color: #A7F3D0; font-size: 13px; font-weight: 600; margin-top: 16px; letter-spacing: 0.5px; text-transform: uppercase;">
                    Security Verification
                </div>
            </td>
        </tr>

        <!-- Main Body -->
        <tr>
            <td style="padding: 36px 36px 28px 36px;">
                <h1 style="font-size: 22px; font-weight: 700; color: #101D32; margin: 0 0 12px 0; line-height: 1.3;">
                    Verify your email address
                </h1>
                <p style="font-size: 15px; color: #3A4A63; line-height: 1.6; margin: 0 0 24px 0;">
                    Hello,
                </p>
                <p style="font-size: 15px; color: #3A4A63; line-height: 1.6; margin: 0 0 24px 0;">
                    Thank you for signing up with <strong>LedgerPay</strong>. To complete your account verification, enter the 6-digit one-time code below on the verification screen:
                </p>

                <!-- OTP Box -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 28px 0; background-color: #F4F7F6; border: 2px dashed #0E7A5A; border-radius: 16px;">
                    <tr>
                        <td style="padding: 24px 20px; text-align: center;">
                            <div style="font-size: 11px; font-weight: 700; color: #6B7A90; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px;">
                                One-Time Verification Code
                            </div>
                            <div style="font-size: 38px; font-weight: 800; color: #101D32; letter-spacing: 10px; font-family: 'Courier New', Courier, monospace;">
                                {{ $code }}
                            </div>
                            <div style="font-size: 12px; color: #0E7A5A; font-weight: 600; margin-top: 8px;">
                                Valid for 10 minutes
                            </div>
                        </td>
                    </tr>
                </table>

                <p style="font-size: 14px; color: #6B7A90; line-height: 1.5; margin: 0 0 24px 0;">
                    If you did not request this verification code or didn't attempt to register on LedgerPay, please safely disregard this email or contact support immediately.
                </p>

                <!-- Security Box -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #FDF1DC; border-radius: 12px; border-left: 4px solid #D97706; margin-bottom: 24px;">
                    <tr>
                        <td style="padding: 14px 16px;">
                            <p style="font-size: 12px; color: #78350F; line-height: 1.5; margin: 0;">
                                <strong>Security Notice:</strong> LedgerPay staff will never call, SMS, or email you to ask for your verification code, password, or 4-digit transaction PIN. Never share this code with anyone.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color: #F4F7F6; padding: 24px 36px; border-top: 1px solid #E6EBF0; text-align: center;">
                <p style="font-size: 12px; color: #6B7A90; margin: 0 0 6px 0;">
                    &copy; {{ date('Y') }} LedgerPay Technologies Ltd. All rights reserved.
                </p>
                <p style="font-size: 12px; color: #6B7A90; margin: 0;">
                    Transfers &middot; Wallets &middot; Everyday Bills
                </p>
                <p style="font-size: 11px; color: #94A3B8; margin: 12px 0 0 0;">
                    Questions? Reach us at <a href="mailto:support@ledgerpay.example" style="color: #0E7A5A; text-decoration: none; font-weight: 600;">support@ledgerpay.example</a>
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
