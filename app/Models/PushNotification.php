<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class PushNotification extends Model
{
    protected $fillable = [
        'sender_id',
        'title',
        'message',
        'target_type',
        'target_meta',
        'action_url',
        'action_label',
        'priority',
        'recipients_count',
        'sent_at',
    ];

    protected $casts = [
        'target_meta' => 'array',
        'recipients_count' => 'integer',
        'sent_at' => 'datetime',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipients()
    {
        return $this->hasMany(PushNotificationRecipient::class, 'push_notification_id');
    }
}
