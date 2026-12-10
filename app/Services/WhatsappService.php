<?php

namespace App\Services;

use App\Jobs\SendWhatsappMessageJob;
use App\Models\Order;
use App\Models\WhatsappLog;
use App\Models\WhatsappSetting;
use App\Models\WhatsappTemplate;
use Illuminate\Support\Facades\Http;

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
        $phone = ($order->phone_country_code ?? '') . $order->customer_phone;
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
    }

    public static function sendOrderStatusUpdate(Order $order): void
    {
        $phone = ($order->phone_country_code ?? '') . $order->customer_phone;

        self::queueMessage(
            phone: $phone,
            eventType: 'order_status',
            variables: [
                'name' => $order->customer_name,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'courier' => $order->courier_company ?: 'ZYRA Express Courier',
                'tracking_number' => $order->tracking_number ?: 'Pending',
                'tracking_url' => $order->tracking_url ?: route('orders.track', ['order_number' => $order->order_number]),
            ],
            userId: $order->user_id,
            orderId: $order->id,
            dedupKey: 'order_status_' . $order->id . '_' . md5($order->status)
        );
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
