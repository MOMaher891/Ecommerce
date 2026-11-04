<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type', // 'percentage', 'fixed'
        'value',
        'min_cart_value',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_cart_value' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    public function isValidForSubtotal(float $subtotal, ?string &$errorMessage = null): bool
    {
        if (! $this->is_active) {
            $errorMessage = 'This coupon is no longer active.';

            return false;
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            $errorMessage = 'This coupon is not active yet.';

            return false;
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            $errorMessage = 'This coupon has expired.';

            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            $errorMessage = 'This coupon has reached its maximum usage limit.';

            return false;
        }

        if ($this->min_cart_value !== null && $subtotal < (float) $this->min_cart_value) {
            $errorMessage = "Minimum cart value of \${$this->min_cart_value} is required to apply this coupon.";

            return false;
        }

        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'percentage') {
            $discount = ($subtotal * (float) $this->value) / 100.0;
        } else {
            $discount = (float) $this->value;
        }

        if ($this->max_discount_amount !== null && $discount > (float) $this->max_discount_amount) {
            $discount = (float) $this->max_discount_amount;
        }

        return min($discount, $subtotal);
    }
}
