<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Your Exclusive ZYRA Offer</title></head>
<body style="margin:0;padding:24px;background:#FAF9F6;color:#171717;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E7E2D8;padding:32px;text-align:center;">
        <div style="font-size:22px;letter-spacing:0.25em;font-weight:600;border-bottom:1px solid #E7E2D8;padding-bottom:16px;margin-bottom:24px;">
            ZYRA <span style="color:#C6A66B;">•</span>
        </div>
        <p style="font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#C6A66B;margin:0 0 8px;">{{ $lead->campaign_name }}</p>
        <h2 style="margin:0 0 12px;font-weight:500;font-size:24px;">Congratulations, {{ $lead->full_name }}!</h2>
        <p style="font-size:14px;color:#77736D;line-height:1.6;margin:0 0 22px;">
            Your exclusive {{ $lead->discount_percentage }}% atelier privilege is ready. Apply the code below at checkout.
        </p>

        <div style="background:#FAF9F6;border:1px dashed #C6A66B;padding:16px;margin:0 auto 24px;max-width:300px;font-size:20px;font-weight:600;letter-spacing:0.2em;">
            {{ $lead->coupon_code }}
        </div>

        <a href="{{ url('/shop') }}" style="display:inline-block;background:#171717;color:#FAF9F6;text-decoration:none;padding:13px 28px;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;">
            Shop Now
        </a>
    </div>
</body>
</html>
