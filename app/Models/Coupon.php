<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount',
        'type',
        'min_order_amount',
        'max_discount_amount',
        'used_count',
        'usage_limit',
        'valid_from',
        'valid_to',
        'status',
    ];

    protected $casts = [
        'discount' => 'float',
        'min_order_amount' => 'float',
        'max_discount_amount' => 'float',
        'used_count' => 'integer',
        'usage_limit' => 'integer',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
    ];

    public function isValidForAmount($amount)
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = Carbon::now();
        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_to && $now->gt($this->valid_to)) {
            return false;
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return false;
        }

        if ($this->min_order_amount && $amount < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($amount)
    {
        if (!$this->isValidForAmount($amount)) {
            return 0;
        }

        if ($this->type === 'fixed') {
            $deduction = min($this->discount, $amount);
        } else {
            // Percentage
            $deduction = ($amount * $this->discount) / 100;
        }

        if ($this->max_discount_amount && $deduction > $this->max_discount_amount) {
            $deduction = $this->max_discount_amount;
        }

        return round($deduction, 2);
    }
}
