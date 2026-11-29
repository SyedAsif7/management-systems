<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class AiLead extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'course_name',
        'my_class_id',
        'source',
        'status',
        'notes',
        'last_activity',
        'converted_user_id',
    ];

    protected $casts = [
        'last_activity' => 'datetime',
    ];

    public function my_class()
    {
        return $this->belongsTo(MyClass::class, 'my_class_id');
    }

    public function converted_user()
    {
        return $this->belongsTo(User::class, 'converted_user_id');
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'converted' => 'badge-success',
            'contacted' => 'badge-info',
            'cold' => 'badge-secondary',
            default => 'badge-primary',
        };
    }
}
