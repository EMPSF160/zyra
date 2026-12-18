<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappSetting extends Model
{
    protected $fillable = [
        'provider',
        'api_url',
        'phone_number_id',
        'business_account_id',
        'access_token',
        'admin_notification_phone',
        'admin_notification_email',
        'is_enabled',
        'abandoned_cart_intervals',
        'cancellable_statuses',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'abandoned_cart_intervals' => 'array',
            'cancellable_statuses' => 'array',
        ];
    }

    public static function current(): self
    {
        return self::first() ?? self::create([
            'provider' => 'meta_cloud',
            'api_url' => env('WHATSAPP_API_URL', 'https://graph.facebook.com/v20.0'),
            'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
            'business_account_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),
            'access_token' => env('WHATSAPP_ACCESS_TOKEN'),
            'admin_notification_phone' => env('WHATSAPP_ADMIN_PHONE', '+918056205964'),
            'admin_notification_email' => env('ADMIN_NOTIFICATION_EMAIL', 'prakashsurya3015@gmail.com'),
            'is_enabled' => true,
            'abandoned_cart_intervals' => [30, 120, 1440],
            'cancellable_statuses' => ['Order Confirmed', 'Order Packed'],
        ]);
    }
}
