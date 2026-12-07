<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'price',
        'sale_price',
        'stock',
        'purchase_limit',
        'is_default',
        'is_active',
        'attributes',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'sale_price' => 'integer',
            'stock' => 'integer',
            'purchase_limit' => 'integer',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'attributes' => 'array',
            'sort_order' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getFinalPriceAttribute(): int
    {
        return $this->sale_price !== null
            && $this->sale_price < $this->price
                ? $this->sale_price
                : $this->price;
    }

    public function getDiscountPercentageAttribute(): int
    {
        if (
            $this->sale_price === null ||
            $this->sale_price >= $this->price ||
            $this->price <= 0
        ) {
            return 0;
        }

        return (int) round(
            (($this->price - $this->sale_price) / $this->price) * 100
        );
    }
}