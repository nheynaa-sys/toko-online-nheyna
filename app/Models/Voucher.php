<?php

namespace App\Models;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'discount_type',
    'discount_value',
    'min_purchase',
    'usage_limit',
    'valid_from',
    'valid_until',
])]
class Voucher extends Model
{
    protected $table = 'vouchers';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_type' => DiscountType::class,
            'discount_value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'usage_limit' => 'integer',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Determine whether the voucher can be applied to the given subtotal.
     */
    public function isValidFor(float $subtotal): bool
    {
        $now = now();

        if ($this->valid_from !== null && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until !== null && $now->gt($this->valid_until)) {
            return false;
        }

        if ($subtotal < (float) $this->min_purchase) {
            return false;
        }

        if ($this->usage_limit !== null && $this->orders()->count() >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    /**
     * Calculate the discount amount for the given subtotal.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->isValidFor($subtotal)) {
            return 0.0;
        }

        $discount = match ($this->discount_type) {
            DiscountType::Percentage => round($subtotal * ((float) $this->discount_value / 100), 2),
            DiscountType::FixedAmount => (float) $this->discount_value,
        };

        return min($subtotal, $discount);
    }
}
