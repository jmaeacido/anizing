<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>You’re invited to AniZing</title>
</head>
<body style="margin:0;padding:0;background:#eaf3ff;color:#061a3a;font-family:Segoe UI,Arial,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eaf3ff;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;overflow:hidden;background:#ffffff;border:2px solid #075dff;box-shadow:8px 8px 0 #c8ddfb;">
                    <tr>
                        <td style="padding:28px 34px;background:#061536;text-align:center;">
                            <img src="{{ $appUrl }}/anizing-wordmark.png" width="230" alt="AniZing" style="display:block;max-width:100%;height:auto;margin:0 auto;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:42px 38px;">
                            <p style="margin:0 0 10px;color:#075dff;font-size:12px;font-weight:800;letter-spacing:2px;text-transform:uppercase;">Private invitation · 招待状</p>
                            <h1 style="margin:0 0 18px;color:#061a3a;font-size:34px;line-height:1.1;">Your anime library is ready.</h1>
                            <p style="margin:0 0 28px;color:#617796;font-size:16px;line-height:1.7;">You’ve been invited to create an AniZing account. Save favorites, continue watching across devices, and keep your viewing history private.</p>
                            <table role="presentation" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="background:#075dff;box-shadow:5px 5px 0 #00c8ff;">
                                        <a href="{{ $registrationUrl }}" style="display:inline-block;padding:15px 24px;color:#ffffff;font-size:15px;font-weight:800;text-decoration:none;">Create your account</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:28px 0 0;color:#617796;font-size:13px;line-height:1.6;">This private link can be used once and expires in {{ $expiresInHours }} {{ $expiresInHours === 1 ? 'hour' : 'hours' }}. If you weren’t expecting this invitation, you can safely ignore this email.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 38px;border-top:1px solid #c8ddfb;background:#f7fbff;color:#617796;font-size:12px;line-height:1.6;">AniZing · Your private anime library<br><a href="{{ $appUrl }}" style="color:#075dff;">{{ $appUrl }}</a></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
