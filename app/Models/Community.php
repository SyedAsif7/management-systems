<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'my_class_id',
        'description',
        'avatar',
        'is_announcement_only',
        'created_by',
    ];

    protected $casts = [
        'is_announcement_only' => 'boolean',
    ];

    public function messages()
    {
        return $this->hasMany(CommunityMessage::class, 'community_id')->orderBy('created_at', 'asc');
    }

    public function latest_message()
    {
        return $this->hasOne(CommunityMessage::class, 'community_id')->latest();
    }

    public function my_class()
    {
        return $this->belongsTo(MyClass::class, 'my_class_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
