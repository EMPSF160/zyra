<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'Order Confirmed',
        'Order Packed',
        'Order Shipped',
        'Out for Delivery',
        'Successfully Delivered',
        'Cancelled',
        'Returned',
        'Refund Processed',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'tracking_number',
        'courier_company',
        'tracking_url',
        'status',
        'customer_name',
        'customer_email',
        'customer_phone',
        'phone_country_code',
        'shipping_address',
        'city',
        'postal_code',
        'country',
        'payment_method',
        'payment_status',
        'payment_transaction_id',
        'subtotal',
        'discount_amount',
        'coupon_code',
        'shipping_amount',
        'total_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cancellations(): HasMany
    {
        return $this->hasMany(OrderCancellation::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
