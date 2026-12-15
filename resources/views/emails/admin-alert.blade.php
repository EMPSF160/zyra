<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>{{ $alertSubject }}</title></head>
<body style="margin:0;padding:24px;background:#FAF9F6;color:#171717;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E7E2D8;padding:32px;">
        <div style="font-size:22px;letter-spacing:0.25em;font-weight:600;border-bottom:1px solid #E7E2D8;padding-bottom:16px;margin-bottom:24px;">
            ZYRA <span style="color:#C6A66B;">•</span>
        </div>
        <p style="font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#C6A66B;margin:0 0 8px;">Admin Alert Notification</p>
        <h2 style="margin:0 0 16px;font-weight:500;font-size:21px;">{{ $alertTitle }}</h2>
        <pre style="white-space:pre-wrap;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.65;color:#171717;background:#FAF9F6;border:1px solid #EFECE6;padding:16px;margin:0 0 22px;">{{ $alertBody }}</pre>
        <a href="{{ url('/admin') }}" style="display:inline-block;background:#171717;color:#FAF9F6;text-decoration:none;padding:12px 24px;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;">
            Open Admin Dashboard
        </a>
    </div>
</body>
</html>
