<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('whatsapp_consent')->default(true)->after('country');
            $table->string('phone_country_code', 10)->default('+1')->after('role');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier_company')->nullable()->after('tracking_number');
            $table->string('tracking_url')->nullable()->after('courier_company');
            $table->string('coupon_code')->nullable()->after('discount_amount');
            $table->string('phone_country_code', 10)->nullable()->after('customer_phone');
            $table->string('payment_transaction_id')->nullable()->after('payment_status');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('status')->default('active')->after('total');
            $table->timestamp('cancelled_at')->nullable()->after('status');
        });

        Schema::create('whatsapp_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->default('meta_cloud');
            $table->string('api_url')->default('https://graph.facebook.com/v20.0');
            $table->string('phone_number_id')->nullable();
            $table->string('business_account_id')->nullable();
            $table->text('access_token')->nullable();
            $table->string('admin_notification_phone')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->json('abandoned_cart_intervals')->nullable();
            $table->json('cancellable_statuses')->nullable();
            $table->timestamps();
        });

        Schema::create('whatsapp_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('event_type');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('whatsapp_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('phone');
            $table->string('event_type');
            $table->string('dedup_key')->nullable()->index();
            $table->text('message_body');
            $table->string('status')->default('queued'); // queued, sent, simulated, failed
            $table->text('provider_response')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('promotional_popups', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->integer('discount_percentage')->default(10);
            $table->string('coupon_code');
            $table->string('cta_text')->default('Shop Now');
            $table->string('cta_url')->default('/shop');
            $table->string('target_audience')->default('all'); // all, new, existing
            $table->string('frequency')->default('once_session'); // once_session, once_day, always
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('discount_type')->default('percentage'); // percentage, fixed
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order_amount', 10, 2)->default(0);
            $table->integer('max_uses')->nullable();
            $table->integer('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('iso_code', 5)->unique();
            $table->string('flag', 16);
            $table->string('dial_code', 10);
            $table->integer('phone_min_length')->default(7);
            $table->integer('phone_max_length')->default(15);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('abandoned_cart_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('phone')->nullable();
            $table->integer('interval_minutes');
            $table->timestamp('sent_at');
            $table->timestamps();
        });

        Schema::create('order_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('scope')->default('item'); // item, order
            $table->string('reason');
            $table->text('comments')->nullable();
            $table->string('status')->default('submitted'); // submitted, approved, rejected
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_cancellation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payment_method');
            $table->decimal('refund_amount', 10, 2);
            $table->string('status')->default('Requested'); // Requested, Approved, Processing, Completed, Rejected
            $table->string('transaction_id')->nullable();
            $table->text('payout_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('order_cancellations');
        Schema::dropIfExists('abandoned_cart_reminders');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('promotional_popups');
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('whatsapp_templates');
        Schema::dropIfExists('whatsapp_settings');
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn(['status', 'cancelled_at']));
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['courier_company', 'tracking_url', 'coupon_code', 'phone_country_code', 'payment_transaction_id']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['whatsapp_consent', 'phone_country_code']));
    }
};
