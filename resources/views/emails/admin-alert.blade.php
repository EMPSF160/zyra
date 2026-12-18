<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>{{ $alertSubject }}</title></head>
<body style="margin:0;padding:24px;background:#F6F7F9;color:#1C2229;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E6EB;padding:32px;">
        <div style="border-bottom:1px solid #E2E6EB;padding-bottom:16px;margin-bottom:24px;">
            <img src="{{ url('/images/zyra-logo.jpg') }}" alt="Zyra" style="height:36px;width:auto;display:block;">
        </div>
        <p style="font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#FF6A00;margin:0 0 8px;">Admin Alert Notification</p>
        <h2 style="margin:0 0 16px;font-weight:500;font-size:21px;color:#1C2229;">{{ $alertTitle }}</h2>
        <pre style="white-space:pre-wrap;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.65;color:#1C2229;background:#F6F7F9;border:1px solid #E2E6EB;padding:16px;margin:0 0 22px;">{{ $alertBody }}</pre>
        <a href="{{ url('/admin') }}" style="display:inline-block;background:#FF6A00;color:#FFFFFF;text-decoration:none;padding:12px 24px;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;font-weight:600;">
            Open Admin Dashboard
        </a>
    </div>
</body>
</html>
