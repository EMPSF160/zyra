<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'gender',
        'price',
        'compare_at_price',
        'description',
        'material',
        'dimensions',
        'colors',
        'image',
        'gallery',
        'stock',
        'is_new_arrival',
        'is_best_seller',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'colors' => 'array',
            'gallery' => 'array',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->compare_at_price || $this->compare_at_price <= $this->price) {
            return null;
        }

        return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    public function getHoverImageAttribute(): string
    {
        $gallery = $this->gallery ?? [];
        if (count($gallery) > 1) {
            return $gallery[1];
        }

        return $this->image;
    }
}
