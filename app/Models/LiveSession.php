<?php

namespace App\Models;

use Eloquent;

class LiveSession extends Eloquent
{
    protected $fillable = [
        'section_id',
        'title',
        'session_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'teacher_name',
        'live_room_id',
        'meeting_url',
        'recording_url',
        'notes_pdf_url',
        'teacher_notes',
        'notes_enabled',
        'test_title',
        'test_duration_minutes',
        'test_questions',
        'test_enabled',
        'status', // scheduled, live, completed
    ];

    protected $casts = [
        'session_date' => 'date',
        'teacher_notes' => 'array',
        'notes_enabled' => 'boolean',
        'test_questions' => 'array',
        'test_enabled' => 'boolean',
        'duration_minutes' => 'integer',
        'test_duration_minutes' => 'integer',
    ];

    public function batch()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function getEffectiveRoomIdAttribute()
    {
        return $this->live_room_id ?: ($this->batch ? $this->batch->live_room_id : 'altaqwa-main-room');
    }

    public function getEffectiveMeetingUrlAttribute()
    {
        if (!empty($this->meeting_url)) {
            return $this->meeting_url;
        }
        $roomId = $this->effective_room_id;
        return "https://meet.jit.si/{$roomId}";
    }
}
