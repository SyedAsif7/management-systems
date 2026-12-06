<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class DigitalProductPurchase extends Model
{
    protected $fillable = [
        'user_id',
        'digital_product_id',
        'coins_spent',
        'coin_transaction_id',
        'shipping_details',
        'purchased_at',
    ];

    protected $casts = [
        'coins_spent' => 'integer',
        'purchased_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(DigitalProduct::class, 'digital_product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
