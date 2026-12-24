<?php

namespace App\Models;

use App\Services\R2StorageService;
use Carbon\Carbon;
use Eloquent;
use Illuminate\Support\Facades\Schema;

class LiveSession extends Eloquent
{
    public const RECORDING_RETENTION_DAYS = 15;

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
        'recording_uploaded_at',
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
        'recording_uploaded_at' => 'datetime',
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

    public function recordingReferenceTimestamp(): ?Carbon
    {
        if (!empty($this->recording_uploaded_at)) {
            return Carbon::parse($this->recording_uploaded_at);
        }
        if (!empty($this->updated_at)) {
            return Carbon::parse($this->updated_at);
        }
        if (!empty($this->session_date)) {
            return Carbon::parse($this->session_date)->endOfDay();
        }
        return null;
    }

    public function isRecordingExpired(int $retentionDays = self::RECORDING_RETENTION_DAYS): bool
    {
        if (empty($this->recording_url)) {
            return false;
        }

        $ref = $this->recordingReferenceTimestamp();
        if (!$ref) {
            return false;
        }

        return $ref->lte(Carbon::now()->subDays(max(1, $retentionDays)));
    }

    public function getRecordingRemainingDaysAttribute(): ?int
    {
        if (empty($this->recording_url)) {
            return null;
        }

        $ref = $this->recordingReferenceTimestamp();
        if (!$ref) {
            return self::RECORDING_RETENTION_DAYS;
        }

        $expiresAt = (clone $ref)->addDays(self::RECORDING_RETENTION_DAYS);
        $diffHours = Carbon::now()->diffInHours($expiresAt, false);
        if ($diffHours <= 0) {
            return 0;
        }
        return (int) ceil($diffHours / 24);
    }

    /**
     * Immediately remove expired class recordings (>15 days) from LMS DB and Cloudflare R2.
     */
    public static function pruneExpiredRecordings(int $retentionDays = self::RECORDING_RETENTION_DAYS): int
    {
        if (!Schema::hasTable('live_sessions')) {
            return 0;
        }

        $hasExpiryCol = Schema::hasColumn('live_sessions', 'recording_uploaded_at');
        $sessions = static::whereNotNull('recording_url')
            ->where('recording_url', '!=', '')
            ->get();

        if ($sessions->isEmpty()) {
            return 0;
        }

        $r2 = app(R2StorageService::class);
        $prunedCount = 0;

        foreach ($sessions as $session) {
            if (!$session->isRecordingExpired($retentionDays)) {
                continue;
            }

            if ($r2->isConfigured()) {
                $r2Key = $r2->extractKeyFromStoredPath($session->recording_url);
                if ($r2Key) {
                    $r2->deleteObject($r2Key);
                }
            }

            $update = ['recording_url' => null];
            if ($hasExpiryCol) {
                $update['recording_uploaded_at'] = null;
            }
            static::where('id', $session->id)->update($update);
            $prunedCount++;
        }

        return $prunedCount;
    }
}
