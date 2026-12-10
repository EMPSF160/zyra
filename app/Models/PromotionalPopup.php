<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionalPopup extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'discount_percentage',
        'coupon_code',
        'cta_text',
        'cta_url',
        'target_audience',
        'frequency',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function leads()
    {
        return $this->hasMany(PromotionalLead::class, 'promotional_popup_id');
    }
}
