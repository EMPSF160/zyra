<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('whatsapp_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('whatsapp_settings', 'admin_notification_email')) {
                $table->string('admin_notification_email')->nullable()->after('admin_notification_phone');
            }
        });

        Schema::create('promotional_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotional_popup_id')->nullable()->constrained('promotional_popups')->nullOnDelete();
            $table->string('campaign_name');
            $table->string('full_name');
            $table->string('email')->nullable()->index();
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('country_name')->nullable();
            $table->string('country_iso', 5)->nullable();
            $table->string('phone_country_code', 10)->nullable();
            $table->string('mobile_number')->nullable()->index();
            $table->string('full_phone')->nullable();
            $table->string('coupon_code');
            $table->integer('discount_percentage')->default(10);
            $table->boolean('consent_given')->default(true);
            $table->string('dedup_key')->nullable()->unique();
            $table->string('admin_whatsapp_status')->default('pending');
            $table->string('admin_email_status')->default('pending');
            $table->string('customer_whatsapp_status')->default('skipped');
            $table->string('customer_email_status')->default('skipped');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotional_leads');
        Schema::table('whatsapp_settings', function (Blueprint $table) {
            if (Schema::hasColumn('whatsapp_settings', 'admin_notification_email')) {
                $table->dropColumn('admin_notification_email');
            }
        });
    }
};
