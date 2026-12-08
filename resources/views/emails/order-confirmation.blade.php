<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation | ZYRA</title>
</head>
<body style="margin:0; padding:40px 16px; background-color:#FAF9F6; font-family:'Helvetica Neue', Arial, sans-serif; color:#171717;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:0 auto; background-color:#FFFFFF; border:1px solid #E8E2D9;">
        <tr>
            <td style="padding:36px 40px; text-align:center; border-bottom:1px solid #E8E2D9;">
                <div style="font-family:Georgia, serif; font-size:28px; letter-spacing:8px; font-weight:600; color:#171717;">
                    ZYRA<span style="color:#C6A66B;">.</span>
                </div>
                <div style="font-size:11px; letter-spacing:3px; text-transform:uppercase; color:#C6A66B; margin-top:6px;">
                    The Art of Everyday Luxury
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding:36px 40px;">
                <p style="font-size:11px; letter-spacing:2.5px; text-transform:uppercase; color:#C6A66B; margin:0 0 8px;">Order Confirmed</p>
                <h1 style="font-family:Georgia, serif; font-size:26px; font-weight:400; margin:0 0 16px;">
                    Thank you, {{ $order->customer_name ?? 'Valued Client' }}
                </h1>
                <p style="font-size:14px; line-height:1.7; color:#77736D; margin:0 0 24px;">
                    Your order <strong>{{ $order->order_number ?? 'ZYRA-2027-1001' }}</strong> has been received by the ZYRA Atelier and is being prepared in our signature ivory presentation box.
                </p>

                <div style="background-color:#FAF9F6; border:1px solid #E8E2D9; padding:16px 20px; margin-bottom:24px; font-size:13px;">
                    <div><strong>Tracking Reference:</strong> {{ $order->tracking_number ?? 'ZY-TRK-8849201' }}</div>
                    <div style="margin-top:4px;"><strong>Total Amount:</strong> ${{ number_format($order->total_amount ?? 680, 2) }}</div>
                </div>

                <a href="{{ url('/track-order') }}" style="display:inline-block; background-color:#171717; color:#FAF9F6; text-decoration:none; padding:14px 28px; font-size:11px; letter-spacing:2.5px; text-transform:uppercase;">
                    Track Your Shipment
                </a>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 40px; background-color:#171717; color:#FAF9F6; text-align:center; font-size:12px;">
                <div>ZYRA Luxury Accessories · 725 Fifth Avenue, New York</div>
                <div style="color:#C6A66B; margin-top:4px;">concierge@zyra-luxury.com</div>
            </td>
        </tr>
    </table>
</body>
</html>
