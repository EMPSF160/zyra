<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionalLead extends Model
{
    protected $fillable = [
        'promotional_popup_id',
        'campaign_name',
        'full_name',
        'email',
        'country_id',
        'country_name',
        'country_iso',
        'phone_country_code',
        'mobile_number',
        'full_phone',
        'coupon_code',
        'discount_percentage',
        'consent_given',
        'dedup_key',
        'admin_whatsapp_status',
        'admin_email_status',
        'customer_whatsapp_status',
        'customer_email_status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'consent_given' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public function popup(): BelongsTo
    {
        return $this->belongsTo(PromotionalPopup::class, 'promotional_popup_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
