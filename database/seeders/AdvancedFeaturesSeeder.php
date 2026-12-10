<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PromotionalPopup;
use App\Models\WhatsappSetting;
use App\Models\WhatsappTemplate;
use Illuminate\Database\Seeder;

class AdvancedFeaturesSeeder extends Seeder
{
    public function run(): void
    {
        WhatsappSetting::current();

        $templates = [
            ['slug' => 'welcome', 'name' => 'Welcome Message', 'event_type' => 'welcome', 'body' => "Welcome to ZYRA, {{name}}.\n\nExperience The Art of Everyday Luxury. Explore our latest atelier pieces: {{shop_url}}"],
            ['slug' => 'login_security', 'name' => 'Login Security Alert', 'event_type' => 'login_security', 'body' => "ZYRA Security Notice: A sign-in to your account occurred on {{time}}. If this was not you, please update your password immediately."],
            ['slug' => 'add_to_cart', 'name' => 'Add to Cart Notification', 'event_type' => 'add_to_cart', 'body' => "ZYRA Atelier: {{product_name}} ({{price}}) has been added to your shopping bag.\nReturn to your bag: {{cart_url}}"],
            ['slug' => 'abandoned_cart', 'name' => 'Abandoned Cart Reminder', 'event_type' => 'abandoned_cart', 'body' => "ZYRA Reminder: Your curated pieces ({{items}}) await in your shopping bag.\nComplete your acquisition: {{checkout_url}}"],
            ['slug' => 'order_confirmation', 'name' => 'Order Confirmation', 'event_type' => 'order_confirmation', 'body' => "ZYRA Order Confirmed #{{order_number}}\n\n{{items}}\nTotal: {{total}}\nPayment: {{payment_method}} ({{payment_status}})\nDelivery: {{address}}\nTrack Order: {{order_url}}"],
            ['slug' => 'order_status', 'name' => 'Order Status Update', 'event_type' => 'order_status', 'body' => "ZYRA Order #{{order_number}} Update: {{status}}\nCourier: {{courier}}\nTracking ID: {{tracking_number}}\nLive Tracking: {{tracking_url}}"],
            ['slug' => 'cancellation', 'name' => 'Order Cancellation', 'event_type' => 'cancellation', 'body' => "ZYRA Cancellation Notice for Order #{{order_number}}: {{scope}} cancelled.\nReason: {{reason}}"],
            ['slug' => 'refund_update', 'name' => 'Refund Status Update', 'event_type' => 'refund_update', 'body' => "ZYRA Refund Update for Order #{{order_number}}:\nStatus: {{refund_status}}\nAmount: {{refund_amount}}\nReference: {{transaction_id}}"],
        ];

        foreach ($templates as $t) {
            WhatsappTemplate::updateOrCreate(['slug' => $t['slug']], $t + ['is_active' => true]);
        }

        $countries = [
            ['name' => 'United States', 'iso_code' => 'US', 'flag' => '🇺🇸', 'dial_code' => '+1', 'phone_min_length' => 10, 'phone_max_length' => 10, 'sort_order' => 1],
            ['name' => 'United Kingdom', 'iso_code' => 'GB', 'flag' => '🇬🇧', 'dial_code' => '+44', 'phone_min_length' => 10, 'phone_max_length' => 11, 'sort_order' => 2],
            ['name' => 'India', 'iso_code' => 'IN', 'flag' => '🇮🇳', 'dial_code' => '+91', 'phone_min_length' => 10, 'phone_max_length' => 10, 'sort_order' => 3],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'flag' => '🇦🇪', 'dial_code' => '+971', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 4],
            ['name' => 'France', 'iso_code' => 'FR', 'flag' => '🇫🇷', 'dial_code' => '+33', 'phone_min_length' => 9, 'phone_max_length' => 10, 'sort_order' => 5],
            ['name' => 'Italy', 'iso_code' => 'IT', 'flag' => '🇮🇹', 'dial_code' => '+39', 'phone_min_length' => 9, 'phone_max_length' => 11, 'sort_order' => 6],
            ['name' => 'Germany', 'iso_code' => 'DE', 'flag' => '🇩🇪', 'dial_code' => '+49', 'phone_min_length' => 10, 'phone_max_length' => 12, 'sort_order' => 7],
            ['name' => 'Canada', 'iso_code' => 'CA', 'flag' => '🇨🇦', 'dial_code' => '+1', 'phone_min_length' => 10, 'phone_max_length' => 10, 'sort_order' => 8],
            ['name' => 'Australia', 'iso_code' => 'AU', 'flag' => '🇦🇺', 'dial_code' => '+61', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 9],
            ['name' => 'Singapore', 'iso_code' => 'SG', 'flag' => '🇸🇬', 'dial_code' => '+65', 'phone_min_length' => 8, 'phone_max_length' => 8, 'sort_order' => 10],
            ['name' => 'Japan', 'iso_code' => 'JP', 'flag' => '🇯🇵', 'dial_code' => '+81', 'phone_min_length' => 10, 'phone_max_length' => 11, 'sort_order' => 11],
            ['name' => 'Switzerland', 'iso_code' => 'CH', 'flag' => '🇨🇭', 'dial_code' => '+41', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 12],
            ['name' => 'Saudi Arabia', 'iso_code' => 'SA', 'flag' => '🇸🇦', 'dial_code' => '+966', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 13],
            ['name' => 'Qatar', 'iso_code' => 'QA', 'flag' => '🇶🇦', 'dial_code' => '+974', 'phone_min_length' => 8, 'phone_max_length' => 8, 'sort_order' => 14],
            ['name' => 'Spain', 'iso_code' => 'ES', 'flag' => '🇪🇸', 'dial_code' => '+34', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 15],
            ['name' => 'Netherlands', 'iso_code' => 'NL', 'flag' => '🇳🇱', 'dial_code' => '+31', 'phone_min_length' => 9, 'phone_max_length' => 9, 'sort_order' => 16],
            ['name' => 'South Korea', 'iso_code' => 'KR', 'flag' => '🇰🇷', 'dial_code' => '+82', 'phone_min_length' => 9, 'phone_max_length' => 11, 'sort_order' => 17],
            ['name' => 'Brazil', 'iso_code' => 'BR', 'flag' => '🇧🇷', 'dial_code' => '+55', 'phone_min_length' => 10, 'phone_max_length' => 11, 'sort_order' => 18],
        ];

        foreach ($countries as $c) {
            Country::updateOrCreate(['iso_code' => $c['iso_code']], $c + ['is_active' => true]);
        }

        Coupon::updateOrCreate(['code' => 'ZYRA15'], [
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'min_order_amount' => 100,
            'max_uses' => 500,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(6),
        ]);

        Coupon::updateOrCreate(['code' => 'ATELIER50'], [
            'discount_type' => 'fixed',
            'discount_value' => 50,
            'min_order_amount' => 300,
            'max_uses' => 250,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(6),
        ]);

        PromotionalPopup::firstOrCreate(['coupon_code' => 'ZYRA15'], [
            'title' => 'Private Atelier Welcome',
            'subtitle' => 'First Acquisition Privilege',
            'description' => 'Enjoy 15% off your first ZYRA piece — sculpted in Italian full-grain leather, brushed steel, and mulberry silk.',
            'discount_percentage' => 15,
            'cta_text' => 'Shop Now',
            'cta_url' => '/shop',
            'target_audience' => 'all',
            'frequency' => 'once_session',
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonths(6),
            'is_active' => true,
        ]);

        // Normalize seeded orders to the 8 official statuses
        Order::where('order_number', 'ZYRA-2027-1001')->update([
            'status' => 'Order Shipped',
            'courier_company' => 'DHL Express',
            'tracking_url' => 'https://www.dhl.com/en/express/tracking.html?AWB=ZY-TRK-8849201',
            'phone_country_code' => '+1',
        ]);
        Order::where('order_number', 'ZYRA-2027-1002')->update([
            'status' => 'Successfully Delivered',
            'courier_company' => 'FedEx Priority',
            'tracking_url' => 'https://www.fedex.com/fedextrack/?trknbr=ZY-TRK-8849550',
            'phone_country_code' => '+1',
        ]);
    }
}
