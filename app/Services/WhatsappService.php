<?php

namespace App\Services;

use App\Jobs\SendWhatsappMessageJob;
use App\Mail\AdminAlertMail;
use App\Mail\PromotionalLeadAdminMail;
use App\Mail\PromotionalLeadCustomerMail;
use App\Models\Order;
use App\Models\PromotionalLead;
use App\Models\User;
use App\Models\WhatsappLog;
use App\Models\WhatsappSetting;
use App\Models\WhatsappTemplate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class WhatsappService
{
    public static function queueMessage(
        string $phone,
        string $eventType,
        array $variables = [],
        ?int $userId = null,
        ?int $orderId = null,
        ?string $dedupKey = null,
        ?string $imageUrl = null
    ): ?WhatsappLog {
        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        if ($cleanPhone === '') {
            return null;
        }

        if ($dedupKey && WhatsappLog::where('dedup_key', $dedupKey)->exists()) {
            return null;
        }

        $settings = WhatsappSetting::current();
        if (!$settings->is_enabled) {
            return null;
        }

        $template = WhatsappTemplate::where('event_type', $eventType)
            ->where('is_active', true)
            ->first();

        $body = $template ? $template->body : self::fallbackBody($eventType);
        foreach ($variables as $key => $val) {
            $body = str_replace('{{' . $key . '}}', (string) $val, $body);
        }

        $log = WhatsappLog::create([
            'user_id' => $userId,
            'order_id' => $orderId,
            'phone' => $cleanPhone,
            'event_type' => $eventType,
            'dedup_key' => $dedupKey,
            'message_body' => $body,
            'status' => 'queued',
        ]);

        SendWhatsappMessageJob::dispatch($log->id, $imageUrl);

        return $log;
    }

    public static function deliver(int $logId, ?string $imageUrl = null): void
    {
        $log = WhatsappLog::find($logId);
        if (!$log) {
            return;
        }

        $settings = WhatsappSetting::current();
        $token = $settings->access_token ?: env('WHATSAPP_ACCESS_TOKEN');
        $phoneNumberId = $settings->phone_number_id ?: env('WHATSAPP_PHONE_NUMBER_ID');
        $apiUrl = rtrim($settings->api_url ?: env('WHATSAPP_API_URL', 'https://graph.facebook.com/v20.0'), '/');

        if (!$token || !$phoneNumberId) {
            $log->update([
                'status' => 'simulated',
                'provider_response' => json_encode([
                    'mode' => 'sandbox_simulation',
                    'note' => 'Configure Phone Number ID & Access Token in Admin > WhatsApp API to dispatch live Meta Cloud API messages.',
                ]),
                'sent_at' => now(),
            ]);
            return;
        }

        $recipient = ltrim($log->phone, '+');
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $recipient,
            'type' => 'text',
            'text' => [
                'preview_url' => true,
                'body' => $log->message_body,
            ],
        ];

        try {
            $response = Http::withToken($token)
                ->timeout(12)
                ->post("{$apiUrl}/{$phoneNumberId}/messages", $payload);

            $log->update([
                'status' => $response->successful() ? 'sent' : 'failed',
                'provider_response' => $response->body(),
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            $log->update([
                'status' => 'failed',
                'provider_response' => $e->getMessage(),
                'sent_at' => now(),
            ]);
        }
    }

    public static function sendOrderConfirmation(Order $order): void
    {
        $order->load('items');
        $phone = self::combinePhone($order->phone_country_code, $order->customer_phone);
        $itemsSummary = $order->items->map(fn ($i) => "{$i->product_name} (x{$i->quantity}) - $" . number_format((float) $i->total, 2))->implode("\n");

        self::queueMessage(
            phone: $phone,
            eventType: 'order_confirmation',
            variables: [
                'name' => $order->customer_name,
                'order_number' => $order->order_number,
                'items' => $itemsSummary,
                'total' => '$' . number_format((float) $order->total_amount, 2),
                'address' => "{$order->shipping_address}, {$order->city}, {$order->country}",
                'payment_method' => strtoupper($order->payment_method),
                'payment_status' => ucfirst($order->payment_status),
                'order_url' => route('orders.track', ['order_number' => $order->order_number]),
            ],
            userId: $order->user_id,
            orderId: $order->id,
            dedupKey: "order_confirmed_{$order->id}"
        );

        self::sendAdminAlert(
            subject: "New ZYRA Order #{$order->order_number} — $" . number_format((float) $order->total_amount, 2),
            title: "New Order Received (#{$order->order_number})",
            eventType: 'order_admin_alert',
            body: "Customer: {$order->customer_name}\nEmail: {$order->customer_email}\nPhone: {$phone}\nTotal: $" . number_format((float) $order->total_amount, 2) . "\nPayment: " . strtoupper($order->payment_method) . " (" . ucfirst($order->payment_status) . ")\nItems:\n{$itemsSummary}",
            dedupKey: "order_admin_{$order->id}"
        );

        if (!empty($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new AdminAlertMail(
                    "ZYRA Order Confirmed — #{$order->order_number}",
                    "Thank You for Your Order (#{$order->order_number})",
                    "Hello {$order->customer_name},\n\nYour ZYRA order is confirmed.\nTotal: $" . number_format((float) $order->total_amount, 2) . "\nPayment: " . strtoupper($order->payment_method) . " (" . ucfirst($order->payment_status) . ")\nDelivery: {$order->shipping_address}, {$order->city}, {$order->country}\n\nItems:\n{$itemsSummary}\n\nTrack Order: " . route('orders.track', ['order_number' => $order->order_number])
                ));
            } catch (\Throwable) {
            }
        }
    }

    public static function sendOrderStatusUpdate(Order $order): void
    {
        $phone = self::combinePhone($order->phone_country_code, $order->customer_phone);
        $courier = $order->courier_company ?: 'ZYRA Express Courier';
        $trackingNumber = $order->tracking_number ?: 'Pending';
        $trackingUrl = $order->tracking_url ?: route('orders.track', ['order_number' => $order->order_number]);

        self::queueMessage(
            phone: $phone,
            eventType: 'order_status',
            variables: [
                'name' => $order->customer_name,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'courier' => $courier,
                'tracking_number' => $trackingNumber,
                'tracking_url' => $trackingUrl,
            ],
            userId: $order->user_id,
            orderId: $order->id,
            dedupKey: 'order_status_' . $order->id . '_' . md5($order->status)
        );

        $body = "Order: #{$order->order_number}\n"
            . "Customer: {$order->customer_name} ({$order->customer_email})\n"
            . "Status: {$order->status}\n"
            . "Courier: {$courier}\n"
            . "Tracking ID: {$trackingNumber}\n"
            . "Live Tracking Link: {$trackingUrl}";

        if (!empty($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new AdminAlertMail(
                    "ZYRA Order #{$order->order_number} Update — {$order->status}",
                    "Order Tracking Update (#{$order->order_number})",
                    $body
                ));
            } catch (\Throwable) {
            }
        }

        self::sendAdminAlert(
            subject: "ZYRA Tracking Update — #{$order->order_number} ({$order->status})",
            title: "Order Status Updated (#{$order->order_number})",
            eventType: 'order_tracking_admin_alert',
            body: $body,
            dedupKey: 'order_status_admin_' . $order->id . '_' . md5($order->status)
        );
    }

    public static function sendTrackingLookupNotification(Order $order): void
    {
        $courier = $order->courier_company ?: 'ZYRA Express Courier';
        $trackingNumber = $order->tracking_number ?: 'Pending';
        $trackingUrl = $order->tracking_url ?: route('orders.track', ['order_number' => $order->order_number]);
        $customerPhone = self::combinePhone($order->phone_country_code, $order->customer_phone);

        $body = "Order: #{$order->order_number}\n"
            . "Customer: {$order->customer_name} ({$order->customer_email})\n"
            . "Status: {$order->status}\n"
            . "Courier: {$courier}\n"
            . "Tracking ID: {$trackingNumber}\n"
            . "Live Tracking Link: {$trackingUrl}";

        $sessionKey = 'trk_' . $order->id . '_' . substr(session()->getId(), 0, 10);

        if (!empty($customerPhone)) {
            self::sendDirectMessage(
                $customerPhone,
                'order_tracking_lookup',
                "ZYRA Order #{$order->order_number} Tracking:\nStatus: {$order->status}\nCourier: {$courier}\nTracking ID: {$trackingNumber}\nLink: {$trackingUrl}",
                "{$sessionKey}_cust_wa"
            );
        }

        if (!empty($order->customer_email) && !session()->has("emailed_{$sessionKey}")) {
            try {
                Mail::to($order->customer_email)->send(new AdminAlertMail(
                    "ZYRA Order #{$order->order_number} Tracking Details",
                    "Your Order Tracking Details (#{$order->order_number})",
                    $body
                ));
                session()->put("emailed_{$sessionKey}", true);
            } catch (\Throwable) {
            }
        }

        self::sendAdminAlert(
            subject: "ZYRA Order Tracked — #{$order->order_number} ({$order->status})",
            title: "Order Tracking Checked (#{$order->order_number})",
            eventType: 'order_tracking_admin_alert',
            body: $body,
            dedupKey: "{$sessionKey}_admin"
        );
    }

    public static function sendDirectMessage(
        string $phone,
        string $eventType,
        string $body,
        ?string $dedupKey = null
    ): ?WhatsappLog {
        $cleanPhone = preg_replace('/[^0-9+]/', '', $phone);
        if ($cleanPhone === '') {
            return null;
        }

        if ($dedupKey && WhatsappLog::where('dedup_key', $dedupKey)->exists()) {
            return null;
        }

        $settings = WhatsappSetting::current();
        if (!$settings->is_enabled) {
            return null;
        }

        $log = WhatsappLog::create([
            'phone' => $cleanPhone,
            'event_type' => $eventType,
            'dedup_key' => $dedupKey,
            'message_body' => $body,
            'status' => 'queued',
        ]);

        SendWhatsappMessageJob::dispatch($log->id, null);

        return $log->fresh();
    }

    public static function sendPromotionalLeadNotifications(PromotionalLead $lead): void
    {
        $settings = WhatsappSetting::current();
        $dateText = ($lead->submitted_at ?? $lead->created_at ?? now())->format('d F Y, h:i A');

        // 1. Admin WhatsApp Alert
        $adminWaStatus = 'skipped';
        if (!empty($settings->admin_notification_phone)) {
            $adminMessage = "New Zyra Website Lead!\n"
                . "Name: {$lead->full_name}\n"
                . "Email: " . ($lead->email ?: 'Not provided') . "\n"
                . "Mobile: " . ($lead->full_phone ?: 'Not provided') . "\n"
                . "Country: " . ($lead->country_name ?: 'Not specified') . "\n"
                . "Campaign: {$lead->campaign_name}\n"
                . "Coupon: {$lead->coupon_code}\n"
                . "Date: {$dateText}\n"
                . "A new customer has registered interest in your promotional offer.";

            $waLog = self::sendDirectMessage(
                $settings->admin_notification_phone,
                'promo_lead_admin',
                $adminMessage,
                "promo_lead_admin_wa_{$lead->id}"
            );
            $adminWaStatus = $waLog ? $waLog->status : 'skipped';
        }

        // 2. Admin Email Alert
        $adminEmailStatus = 'skipped';
        $adminEmail = $settings->admin_notification_email ?: env('ADMIN_NOTIFICATION_EMAIL', 'admin@zyra-luxury.com');
        if (!empty($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(new PromotionalLeadAdminMail($lead));
                $adminEmailStatus = config('mail.default') === 'log' ? 'logged' : 'sent';
            } catch (\Throwable) {
                $adminEmailStatus = 'failed';
            }
        }

        // 3. Optional Customer Coupon Delivery (when consent is given)
        $customerWaStatus = 'skipped';
        $customerEmailStatus = 'skipped';

        if ($lead->consent_given) {
            if (!empty($lead->full_phone)) {
                $custWaMsg = "Congratulations {$lead->full_name}! Your exclusive ZYRA {$lead->discount_percentage}% OFF offer ({$lead->campaign_name}) is ready.\n"
                    . "Coupon Code: {$lead->coupon_code}\n"
                    . "Shop Now: " . url('/shop');
                $custLog = self::sendDirectMessage(
                    $lead->full_phone,
                    'promo_lead_customer',
                    $custWaMsg,
                    "promo_lead_cust_wa_{$lead->id}"
                );
                $customerWaStatus = $custLog ? $custLog->status : 'skipped';
            }

            if (!empty($lead->email)) {
                try {
                    Mail::to($lead->email)->send(new PromotionalLeadCustomerMail($lead));
                    $customerEmailStatus = config('mail.default') === 'log' ? 'logged' : 'sent';
                } catch (\Throwable) {
                    $customerEmailStatus = 'failed';
                }
            }
        }

        $lead->update([
            'admin_whatsapp_status' => $adminWaStatus,
            'admin_email_status' => $adminEmailStatus,
            'customer_whatsapp_status' => $customerWaStatus,
            'customer_email_status' => $customerEmailStatus,
        ]);
    }

    public static function sendAdminAlert(
        string $subject,
        string $title,
        string $eventType,
        string $body,
        ?string $dedupKey = null
    ): void {
        $settings = WhatsappSetting::current();

        if (!empty($settings->admin_notification_phone)) {
            self::sendDirectMessage(
                $settings->admin_notification_phone,
                $eventType,
                $body,
                $dedupKey ? "{$dedupKey}_wa" : null
            );
        }

        $adminEmail = $settings->admin_notification_email ?: env('ADMIN_NOTIFICATION_EMAIL', 'prakashsurya3015@gmail.com');
        if (!empty($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(new AdminAlertMail($subject, $title, $body));
            } catch (\Throwable) {
            }
        }
    }

    public static function notifyUser(
        User $user,
        string $subject,
        string $title,
        string $eventType,
        string $body,
        ?string $dedupKey = null
    ): void {
        if ($user->whatsapp_consent && !empty($user->phone)) {
            $phone = self::combinePhone($user->phone_country_code, $user->phone);
            self::sendDirectMessage(
                $phone,
                $eventType,
                $body,
                $dedupKey ? "{$dedupKey}_wa" : null
            );
        }

        if (!empty($user->email)) {
            try {
                Mail::to($user->email)->send(new AdminAlertMail($subject, $title, $body));
            } catch (\Throwable) {
            }
        }
    }

    public static function combinePhone(?string $countryCode, ?string $phone): string
    {
        $clean = preg_replace('/[^0-9+]/', '', (string) $phone);
        if ($clean === '') {
            return '';
        }

        return str_starts_with($clean, '+') ? $clean : (($countryCode ?: '+1') . $clean);
    }

    private static function fallbackBody(string $eventType): string
    {
        return match ($eventType) {
            'welcome' => "Welcome to ZYRA, {{name}}. Discover The Art of Everyday Luxury at {{shop_url}}",
            'login_security' => "ZYRA Security Alert: New sign-in to your account on {{time}}. If this wasn't you, please reset your password.",
            'add_to_cart' => "ZYRA Atelier: {{product_name}} ({{price}}) is in your shopping bag. Complete your selection: {{cart_url}}",
            'abandoned_cart' => "ZYRA Reminder: Your curated pieces ({{items}}) are waiting in your bag. Checkout here: {{checkout_url}}",
            'order_confirmation' => "ZYRA Order Confirmed #{{order_number}}\n{{items}}\nTotal: {{total}}\nPayment: {{payment_method}} ({{payment_status}})\nDelivery: {{address}}\nTrack: {{order_url}}",
            'order_status' => "ZYRA Order #{{order_number}} Update: {{status}}\nCourier: {{courier}}\nTracking ID: {{tracking_number}}\nLive Link: {{tracking_url}}",
            'cancellation' => "ZYRA Cancellation Update for Order #{{order_number}}: {{scope}} cancelled ({{reason}}).",
            'refund_update' => "ZYRA Refund Update for Order #{{order_number}}: Status {{refund_status}} for {{refund_amount}}. Ref: {{transaction_id}}",
            default => "ZYRA Notification: {{message}}",
        };
    }
}
