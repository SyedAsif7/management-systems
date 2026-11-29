<?php

namespace App\Models;

use App\User;
use Eloquent;

class EmailOtp extends Eloquent
{
    protected $fillable = [
        'email',
        'otp_code',
        'purpose',
        'user_id',
        'attempts',
        'is_used',
        'expires_at',
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isExpired()
    {
        return now()->gt($this->expires_at);
    }

    public function isValid($code)
    {
        return !$this->is_used && !$this->isExpired() && hash_equals((string)$this->otp_code, (string)$code);
    }
}
