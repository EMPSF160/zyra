<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>New ZYRA Website Lead</title></head>
<body style="margin:0;padding:24px;background:#FAF9F6;color:#171717;font-family:Arial,Helvetica,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E7E2D8;padding:32px;">
        <div style="font-size:22px;letter-spacing:0.25em;font-weight:600;border-bottom:1px solid #E7E2D8;padding-bottom:16px;margin-bottom:24px;">
            ZYRA <span style="color:#C6A66B;">•</span>
        </div>
        <p style="font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#C6A66B;margin:0 0 8px;">New Promotional Lead Alert</p>
        <h2 style="margin:0 0 18px;font-weight:500;font-size:22px;">A new customer registered interest in your promotional offer.</h2>

        <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:24px;">
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;width:170px;">Customer Name</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;font-weight:600;">{{ $lead->full_name }}</td></tr>
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;">Email Address</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;">{{ $lead->email ?: 'Not provided' }}</td></tr>
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;">Mobile Number</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;">{{ $lead->full_phone ?: 'Not provided' }}</td></tr>
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;">Selected Country</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;">{{ $lead->country_name ?: 'Not specified' }}</td></tr>
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;">Campaign</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;">{{ $lead->campaign_name }} ({{ $lead->discount_percentage }}% OFF)</td></tr>
            <tr><td style="padding:10px 0;border-bottom:1px solid #EFECE6;color:#77736D;">Coupon Code</td><td style="padding:10px 0;border-bottom:1px solid #EFECE6;font-weight:600;color:#C6A66B;">{{ $lead->coupon_code }}</td></tr>
            <tr><td style="padding:10px 0;color:#77736D;">Submitted At</td><td style="padding:10px 0;">{{ ($lead->submitted_at ?? $lead->created_at)->format('d F Y, h:i A') }}</td></tr>
        </table>

        <a href="{{ url('/admin/promo-leads') }}" style="display:inline-block;background:#171717;color:#FAF9F6;text-decoration:none;padding:12px 24px;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;">
            View Leads in Admin
        </a>
    </div>
</body>
</html>
