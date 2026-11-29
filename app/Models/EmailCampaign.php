<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class EmailCampaign extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'target_audience',
        'audience_filter',
        'message',
        'scheduled_at',
        'status',
        'total_sent',
        'success_count',
        'failed_count',
        'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'total_sent' => 'integer',
        'success_count' => 'integer',
        'failed_count' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'sent' => 'badge-success',
            'scheduled' => 'badge-warning',
            'sending' => 'badge-info',
            'failed' => 'badge-danger',
            default => 'badge-secondary',
        };
    }
}
