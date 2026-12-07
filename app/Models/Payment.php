<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_number',
        'method',
        'status',
        'amount',
        'gateway',
        'transaction_id',
        'reference_number',
        'description',
        'paid_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'در انتظار پرداخت',
            'successful' => 'موفق',
            'failed' => 'ناموفق',
            'refunded' => 'مسترد شده',
            default => 'نامشخص',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->method) {
            'online' => 'پرداخت آنلاین',
            'cash' => 'نقدی',
            'card_to_card' => 'کارت به کارت',
            'bank_transfer' => 'واریز بانکی',
            'cod' => 'پرداخت در محل',
            default => 'نامشخص',
        };
    }
}
