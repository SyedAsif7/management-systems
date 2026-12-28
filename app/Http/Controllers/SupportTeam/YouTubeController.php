<?php

namespace App\Http\Controllers\SupportTeam;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\LiveSession;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\Setting;
use App\Services\YouTubeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Handles one-time Admin YouTube OAuth authorization and direct browser resumable uploads.
 */
class YouTubeController extends Controller
{
    protected $youtube;

    public function __construct(YouTubeService $youtube)
    {
        $this->youtube = $youtube;
    }

    /**
     * Redirect Admin to Google's OAuth 2.0 consent screen for youtube.upload.
     */
    public function connect(Request $request)
    {
        if (!$this->youtube->isClientConfigured()) {
            return redirect()->route('live_sessions.index')
                ->with('flash_danger', 'YOUTUBE_CLIENT_ID and YOUTUBE_CLIENT_SECRET must be configured first.');
        }

        $state = Str::random(40);
        $request->session()->put('youtube_oauth_state', $state);

        return redirect()->away($this->youtube->getConsentUrl($state));
    }

    /**
     * Handle Google OAuth callback, persist refresh_token safely in DB settings, and show once.
     */
    public function callback(Request $request)
    {
        $error = trim((string) $request->query('error', ''));
        if ($error !== '') {
            return redirect()->route('live_sessions.index')
                ->with('flash_danger', 'YouTube authorization was cancelled or denied (' . $error . ').');
        }

        $expectedState = (string) $request->session()->pull('youtube_oauth_state', '');
        $receivedState = (string) $request->query('state', '');
        if ($expectedState === '' || !hash_equals($expectedState, $receivedState)) {
            return redirect()->route('live_sessions.index')
                ->with('flash_danger', 'Invalid YouTube OAuth state token. Please try connecting again.');
        }

        $code = trim((string) $request->query('code', ''));
        if ($code === '') {
            return redirect()->route('live_sessions.index')
                ->with('flash_danger', 'Missing authorization code from Google.');
        }

        try {
            $tokenData = $this->youtube->exchangeAuthCode($code);
        } catch (\Throwable $e) {
            Log::error('YouTube OAuth callback error', ['error' => $e->getMessage()]);
            return redirect()->route('live_sessions.index')
                ->with('flash_danger', 'Unable to connect YouTube channel: ' . $e->getMessage());
        }

        $refreshToken = trim((string) ($tokenData['refresh_token'] ?? ''));
        if ($refreshToken !== '' && Qs::hasTable('settings')) {
            Setting::updateOrCreate(
                ['type' => 'youtube_refresh_token'],
                ['description' => $refreshToken]
            );
            Qs::clearSettingsCache();
        }

        $effectiveToken = $refreshToken !== '' ? $refreshToken : $this->youtube->getRefreshToken();

        return view('pages.support_team.live_sessions.youtube_connected', [
            'refreshToken' => $refreshToken,
            'hasStoredToken' => !empty($effectiveToken),
        ]);
    }

    /**
     * Initiate a YouTube Data API v3 resumable upload session and return the browser PUT URL.
     */
    public function initUpload(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:5000',
            'session_id' => 'nullable|integer|min:1',
            'class_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'file_size' => 'required|integer|min:1|max:137438953472',
            'mime_type' => ['required', 'string', 'max:120', 'regex:/^(video\/[A-Za-z0-9.+-]+|application\/octet-stream)$/i'],
        ]);

        if (!$this->youtube->isConnected()) {
            return response()->json([
                'status' => 'error',
                'message' => 'YouTube channel is not connected yet. Please connect YouTube from Admin first.',
            ], 503);
        }

        try {
            $origin = (string) ($request->header('Origin') ?: $request->getSchemeAndHttpHost());
            $uploadUrl = $this->youtube->initiateResumableUpload(
                $validated['title'],
                (string) ($validated['description'] ?? 'AL-TAQWA Institute of Islamic Studies — Class Recording'),
                (int) $validated['file_size'],
                $validated['mime_type'],
                $origin
            );

            return response()->json([
                'status' => 'ok',
                'upload_url' => $uploadUrl,
            ], 200);
        } catch (\Throwable $e) {
            Log::error('YouTube resumable init error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to initialize YouTube upload session. Check YouTube credentials and try again.',
            ], 502);
        }
    }

    /**
     * Save the uploaded Unlisted YouTube video URL onto the target LiveSession / Course record.
     */
    public function completeUpload(Request $request)
    {
        $validated = $request->validate([
            'video_id' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{6,32}$/'],
            'session_id' => 'nullable|integer|min:1',
            'section_id' => 'nullable|integer|min:1',
            'class_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'title' => 'nullable|string|max:180',
        ]);

        $videoId = $validated['video_id'];
        $watchUrl = 'https://www.youtube.com/watch?v=' . $videoId;
        $sessionId = $validated['session_id'] ?? null;
        $sectionId = $validated['section_id'] ?? null;
        $courseId = $validated['course_id'] ?? ($validated['class_id'] ?? null);

        $session = null;
        if ($sessionId) {
            $session = LiveSession::findOrFail((int) $sessionId);
        } elseif ($sectionId) {
            $section = Section::with('my_class')->findOrFail((int) $sectionId);
            $session = LiveSession::create([
                'section_id' => $section->id,
                'title' => $validated['title'] ?: ($section->my_class ? $section->my_class->name . ' — Recorded Class' : 'Recorded Class'),
                'session_date' => Carbon::today()->toDateString(),
                'start_time' => Carbon::now()->format('g:i A'),
                'duration_minutes' => 60,
                'live_room_id' => $section->live_room_id ?: 'altaqwa-main-room',
                'status' => 'completed',
            ]);
        } elseif ($courseId) {
            $sectionIds = Section::where('my_class_id', (int) $courseId)->pluck('id');
            if ($sectionIds->isNotEmpty()) {
                $session = LiveSession::whereIn('section_id', $sectionIds)
                    ->orderByDesc('session_date')
                    ->orderByDesc('id')
                    ->first();

                if (!$session) {
                    $course = MyClass::find((int) $courseId);
                    $session = LiveSession::create([
                        'section_id' => $sectionIds->first(),
                        'title' => $validated['title'] ?? ($course ? $course->name . ' — Recorded Class' : 'Recorded Class'),
                        'session_date' => Carbon::today()->toDateString(),
                        'start_time' => Carbon::now()->format('g:i A'),
                        'duration_minutes' => 60,
                        'status' => 'completed',
                    ]);
                }
            }
        }

        if (!$session) {
            return response()->json([
                'status' => 'error',
                'message' => 'Could not find a live class or batch section for this recording.',
            ], 422);
        }

        $updateData = [
            'recording_url' => $watchUrl,
            'status' => 'completed',
        ];
        if (Schema::hasColumn('live_sessions', 'recording_uploaded_at')) {
            $updateData['recording_uploaded_at'] = Carbon::now();
        }
        if (Schema::hasColumn('live_sessions', 'notes_enabled')) {
            $updateData['notes_enabled'] = true;
        }

        $session->update($updateData);

        return response()->json([
            'status' => 'ok',
            'video_id' => $videoId,
            'recording_url' => $watchUrl,
            'session_id' => $session->id,
            'message' => 'Unlisted YouTube recording attached to class!',
        ], 200);
    }
}
