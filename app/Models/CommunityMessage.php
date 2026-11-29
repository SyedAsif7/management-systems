<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class CommunityMessage extends Model
{
    protected $fillable = [
        'community_id',
        'sender_id',
        'message',
        'attachment_path',
        'attachment_type',
        'is_announcement',
    ];

    protected $casts = [
        'is_announcement' => 'boolean',
    ];

    public function community()
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
