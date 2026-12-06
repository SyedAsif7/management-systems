<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class PushNotificationRecipient extends Model
{
    protected $fillable = [
        'push_notification_id',
        'user_id',
        'personalized_title',
        'personalized_message',
        'is_pushed',
        'pushed_at',
        'read_at',
    ];

    protected $casts = [
        'is_pushed' => 'boolean',
        'pushed_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    public function notification()
    {
        return $this->belongsTo(PushNotification::class, 'push_notification_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
