<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveClassTestAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'live_session_id',
        'test_key',
        'score',
        'total_questions',
        'answers',
        'completed_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'completed_at' => 'datetime',
    ];
}
