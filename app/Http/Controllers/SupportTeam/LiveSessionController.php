<?php

namespace App\Http\Controllers\SupportTeam;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\LiveClassTestAttempt;
use App\Models\LiveSession;
use App\Models\Section;
use App\Repositories\LiveSessionRepo;
use App\Services\CoinService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class LiveSessionController extends Controller
{
    protected $liveRepo;

    public function __construct(LiveSessionRepo $liveRepo)
    {
        $this->liveRepo = $liveRepo;
    }

    public function index(Request $request)
    {
        $this->ensureToggleColumnsExist();
        LiveSession::pruneExpiredRecordings(LiveSession::RECORDING_RETENTION_DAYS);
        $user = Auth::user();
        $isStaff = in_array($user->user_type, ['admin', 'super_admin', 'teacher']);

        $activeTab = $request->query('tab', 'live');
        if (!in_array($activeTab, ['live', 'upcoming', 'completed'])) {
            $activeTab = 'live';
        }

        $forceDemo = $request->boolean('demo');

        if ($user->user_type === 'student') {
            $allSessions = $this->liveRepo->getForStudent($user->id);
            $sections = collect();
        } else {
            $allSessions = $this->liveRepo->all();
            $sections = Section::with('my_class')->get();
        }

        $realLive = collect();
        $realUpcoming = collect();
        $realCompleted = collect();

        foreach ($allSessions as $session) {
            $category = $this->resolveCategory($session);
            $formatted = $this->formatSessionCard($session, $category);

            if ($category === 'live') {
                $realLive->push($formatted);
            } elseif ($category === 'completed') {
                $realCompleted->push($formatted);
            } else {
                $realUpcoming->push($formatted);
            }
        }

        $demoCatalog = $this->getDemoCatalog();

        $showDemoLive = $forceDemo || $realLive->isEmpty();
        $showDemoUpcoming = $forceDemo || $realUpcoming->isEmpty();
        $showDemoCompleted = $forceDemo || $realCompleted->isEmpty();

        $liveCards = $showDemoLive ? collect($demoCatalog['live']) : $realLive;
        $upcomingCards = $showDemoUpcoming ? collect($demoCatalog['upcoming']) : $realUpcoming;
        $completedCards = $showDemoCompleted ? collect($demoCatalog['completed']) : $realCompleted;

        // Fetch user's latest completed scores per test key (if migration table exists)
        $latestScores = [];
        try {
            if (Schema::hasTable('live_class_test_attempts')) {
                $attempts = LiveClassTestAttempt::where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->get();
                foreach ($attempts as $att) {
                    if (!isset($latestScores[$att->test_key])) {
                        $latestScores[$att->test_key] = [
                            'score' => $att->score,
                            'total' => $att->total_questions,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            $latestScores = [];
        }

        $youtube = app(\App\Services\YouTubeService::class);

        return view('pages.support_team.live_sessions.index', [
            'activeTab' => $activeTab,
            'isStaff' => $isStaff,
            'isAdmin' => in_array($user->user_type, ['admin', 'super_admin']),
            'youtubeConnected' => $youtube->isConnected(),
            'youtubeClientConfigured' => $youtube->isClientConfigured(),
            'sections' => $sections,
            'liveCards' => $liveCards,
            'upcomingCards' => $upcomingCards,
            'completedCards' => $completedCards,
            'isDemoLive' => $showDemoLive,
            'isDemoUpcoming' => $showDemoUpcoming,
            'isDemoCompleted' => $showDemoCompleted,
            'latestScores' => $latestScores,
            // Preserve legacy variables for any views/tests inspecting them
            'sessions' => $allSessions,
            'pastRecordings' => $allSessions->filter(function ($s) {
                return !empty($s->recording_url) || $s->status === 'completed';
            })->values(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureToggleColumnsExist();

        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'title' => 'required|string|max:255',
            'session_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'duration_minutes' => 'nullable|integer|min:10|max:360',
            'teacher_name' => 'nullable|string|max:120',
            'status' => 'nullable|in:scheduled,live,completed',
            'live_room_id' => 'nullable|string|max:120',
            'meeting_url' => 'nullable|url',
            'recording_url' => 'nullable|url',
            'notes_pdf_url' => 'nullable|url',
            'note_title' => 'nullable|string|max:180',
            'note_content' => 'nullable|string|max:4000',
            'notes_enabled' => 'nullable|boolean',
            'test_enabled' => 'nullable|boolean',
            'test_title' => 'nullable|string|max:180',
            'test_duration_minutes' => 'nullable|integer|min:2|max:180',
        ]);

        $section = Section::with('teacher')->find($validated['section_id']);
        $roomId = !empty($validated['live_room_id'])
            ? $validated['live_room_id']
            : ($section && $section->live_room_id ? $section->live_room_id : 'altaqwa-room-' . $validated['section_id']);

        $payload = [
            'section_id' => $validated['section_id'],
            'title' => $validated['title'],
            'session_date' => $validated['session_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? null,
            'live_room_id' => $roomId,
            'meeting_url' => $validated['meeting_url'] ?? ('https://meet.jit.si/' . $roomId),
            'recording_url' => $validated['recording_url'] ?? null,
            'notes_pdf_url' => $validated['notes_pdf_url'] ?? null,
            'status' => $validated['status'] ?? 'scheduled',
        ];

        $teacherNotes = [];
        if (!empty($validated['note_title']) || !empty($validated['note_content'])) {
            $teacherNotes[] = [
                'id' => 'note-custom-1',
                'title' => $validated['note_title'] ?: ($validated['title'] . ' — Class Notes'),
                'type' => 'notes',
                'meta' => 'Notes · 1 min read',
                'content' => $validated['note_content'] ?: 'Key points and class notes from this live halqa.',
                'url' => null,
            ];
        }

        $hasProvidedNotes = !empty($teacherNotes) || !empty($validated['notes_pdf_url']) || !empty($validated['recording_url']);
        $notesEnabled = $request->has('notes_enabled')
            ? $request->boolean('notes_enabled')
            : $hasProvidedNotes;
        $testEnabled = $request->boolean('test_enabled', false);

        $optionalFields = [
            'duration_minutes' => (int) ($validated['duration_minutes'] ?? 60),
            'teacher_name' => $validated['teacher_name'] ?? ($section && $section->teacher ? $section->teacher->name : Auth::user()->name),
            'recording_uploaded_at' => !empty($validated['recording_url']) ? Carbon::now() : null,
            'teacher_notes' => !empty($teacherNotes) ? $teacherNotes : null,
            'notes_enabled' => $notesEnabled,
            'test_enabled' => $testEnabled,
            'test_title' => !empty($validated['test_title']) ? $validated['test_title'] : null,
            'test_duration_minutes' => !empty($validated['test_duration_minutes']) ? (int) $validated['test_duration_minutes'] : 10,
        ];

        $payload = $this->filterExistingColumns('live_sessions', array_merge($payload, $optionalFields));
        $this->liveRepo->create($payload);

        if ($request->expectsJson() || $request->ajax()) {
            return Qs::jsonStoreOk();
        }

        return redirect()
            ->route('live_sessions.index', ['tab' => ($validated['status'] ?? 'scheduled') === 'live' ? 'live' : (($validated['status'] ?? '') === 'completed' ? 'completed' : 'upcoming')])
            ->with('flash_success', 'Live class scheduled successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:scheduled,live,completed',
        ]);

        $session = LiveSession::findOrFail($id);
        $session->update(['status' => $request->status]);

        $tab = $request->status === 'live' ? 'live' : ($request->status === 'completed' ? 'completed' : 'upcoming');

        return redirect()
            ->route('live_sessions.index', ['tab' => $tab])
            ->with('flash_success', 'Class status updated to ' . strtoupper($request->status) . '.');
    }

    public function join(Request $request, $id)
    {
        $session = $this->liveRepo->find($id);
        if (!$session) {
            return redirect()->route('live_sessions.index')->with('flash_danger', 'Session not found.');
        }

        $user = Auth::user();
        $isStaff = $user && in_array($user->user_type, ['admin', 'super_admin', 'teacher']);
        if (!$isStaff && $session->status !== 'live') {
            return redirect()
                ->route('live_sessions.index', ['tab' => $this->resolveCategory($session)])
                ->with('flash_danger', 'Join Class is only enabled while the class is live.');
        }

        $isPrefetch = $this->isPrefetchRequest($request);
        $coinsAwarded = 0;
        if (!$isPrefetch && $user && $user->user_type === 'student' && $session->status === 'live') {
            $coinsAwarded = CoinService::awardLiveClassAttendance(
                $user,
                (int) $session->id,
                $session->effective_room_id ?? $session->live_room_id,
                $session->title ?? 'Live Class'
            );
        }

        return view('pages.support_team.live_sessions.room', compact('session', 'coinsAwarded'));
    }

    /**
     * Smart Deep Linking route for Web and Mobile (requires authenticated enrolled member or staff)
     */
    public function smartJoin(Request $request, $room_id)
    {
        $user = Auth::user();
        $isStaff = $user && in_array($user->user_type, ['admin', 'super_admin', 'teacher'], true);

        $session = LiveSession::where('live_room_id', $room_id)->latest('session_date')->first();
        $section = $session && $session->section_id
            ? Section::with('my_class')->find($session->section_id)
            : Section::with('my_class')->where('live_room_id', $room_id)->first();

        if (!$isStaff) {
            if (!$user || !$section) {
                abort(403, 'You are not authorized to access this live classroom.');
            }

            $enrolled = \App\Models\Enrollment::where('student_id', $user->id)
                ->whereIn('status', ['active', 'completed', 'scholarship'])
                ->where(function ($q) use ($section) {
                    $q->where('section_id', $section->id);
                    if ($section->my_class_id) {
                        $q->orWhere('my_class_id', $section->my_class_id);
                    }
                })
                ->exists();

            if (!$enrolled) {
                return redirect()->route('live_sessions.index')
                    ->with('flash_danger', 'Please enroll in this course to join the live halqa.');
            }

            if (!$session || $session->status !== 'live') {
                return redirect()->route('live_sessions.index')
                    ->with('flash_danger', 'Join Class is only enabled while the class is live.');
            }
        }

        if (!$session) {
            $title = $section && $section->my_class
                ? $section->my_class->name . ' — Live Halqa'
                : 'AL-TAQWA Live Halqa (' . $room_id . ')';

            $session = new LiveSession([
                'title' => $title,
                'live_room_id' => $room_id,
                'meeting_url' => 'https://meet.jit.si/' . $room_id,
            ]);
            if ($section) {
                $session->section_id = $section->id;
                $session->setRelation('section', $section);
            }
        }

        $isPrefetch = $this->isPrefetchRequest($request);
        $coinsAwarded = 0;
        if (!$isPrefetch && !$isStaff && $user && $user->user_type === 'student' && $session && $session->status === 'live') {
            $coinsAwarded = CoinService::awardLiveClassAttendance(
                $user,
                $session->id ? (int) $session->id : null,
                $room_id,
                $session->title ?? 'Live Class'
            );
        }

        return view('pages.support_team.live_sessions.room', compact('session', 'coinsAwarded'));
    }

    protected function isPrefetchRequest(Request $request): bool
    {
        return stripos((string) $request->header('Purpose'), 'prefetch') !== false
            || stripos((string) $request->header('Sec-Purpose'), 'prefetch') !== false
            || $request->header('X-Moz') === 'prefetch';
    }

    public function updateToggles(Request $request, $id)
    {
        $this->ensureToggleColumnsExist();
        $session = LiveSession::findOrFail($id);

        $data = [];
        $messages = [];

        if ($request->has('notes_enabled')) {
            $notesEnabled = $request->boolean('notes_enabled');
            $data['notes_enabled'] = $notesEnabled;
            $messages[] = 'Teacher Notes ' . ($notesEnabled ? 'enabled' : 'hidden');
        }

        if ($request->has('test_enabled')) {
            $testEnabled = $request->boolean('test_enabled');
            $data['test_enabled'] = $testEnabled;
            $messages[] = 'Class Test ' . ($testEnabled ? 'enabled' : 'hidden');
        }

        if (!empty($data)) {
            $session->update($this->filterExistingColumns('live_sessions', $data));
        }

        $tab = $this->resolveCategory($session);
        return redirect()
            ->route('live_sessions.index', ['tab' => $tab])
            ->with('flash_success', !empty($messages) ? implode(' & ', $messages) . ' for students.' : 'Session updated.');
    }

    public function updateRecording(Request $request, $id)
    {
        $this->ensureToggleColumnsExist();

        $validated = $request->validate([
            'recording_url' => 'nullable|url',
            'notes_pdf_url' => 'nullable|url',
            'note_title' => 'nullable|string|max:180',
            'note_content' => 'nullable|string|max:4000',
            'test_title' => 'nullable|string|max:180',
            'test_duration_minutes' => 'nullable|integer|min:2|max:180',
        ]);

        $session = LiveSession::findOrFail($id);

        $newRecUrl = array_key_exists('recording_url', $validated) ? $validated['recording_url'] : $session->recording_url;
        $data = [
            'recording_url' => $newRecUrl,
            'notes_pdf_url' => array_key_exists('notes_pdf_url', $validated) ? $validated['notes_pdf_url'] : $session->notes_pdf_url,
            'status' => 'completed',
        ];

        if (empty($newRecUrl)) {
            if (!empty($session->recording_url)) {
                $r2 = app(\App\Services\R2StorageService::class);
                if ($r2->isConfigured() && ($r2Key = $r2->extractKeyFromStoredPath($session->recording_url))) {
                    $r2->deleteObject($r2Key);
                }
            }
            $data['recording_uploaded_at'] = null;
        } elseif ($newRecUrl !== $session->recording_url || empty($session->recording_uploaded_at)) {
            $data['recording_uploaded_at'] = Carbon::now();
        }

        $addedNewNote = !empty($validated['note_title']) || !empty($validated['note_content']);
        if ($addedNewNote) {
            $existingNotes = is_array($session->teacher_notes ?? null) ? $session->teacher_notes : [];
            $existingNotes[] = [
                'id' => 'note-' . ($id . '-' . (count($existingNotes) + 1)),
                'title' => $validated['note_title'] ?: ($session->title . ' — Class Notes'),
                'type' => 'notes',
                'meta' => 'Notes · 1 min read',
                'content' => $validated['note_content'] ?: 'Study summary notes for ' . $session->title . '.',
                'url' => null,
            ];
            $data['teacher_notes'] = $existingNotes;
        }

        if ($request->has('notes_enabled_submitted')) {
            $data['notes_enabled'] = $request->boolean('notes_enabled');
        } elseif ($addedNewNote || !empty($validated['notes_pdf_url']) || !empty($validated['recording_url'])) {
            $data['notes_enabled'] = true;
        }

        if ($request->has('test_enabled_submitted')) {
            $data['test_enabled'] = $request->boolean('test_enabled');
        }
        if (!empty($validated['test_title'])) {
            $data['test_title'] = $validated['test_title'];
        }
        if (!empty($validated['test_duration_minutes'])) {
            $data['test_duration_minutes'] = (int) $validated['test_duration_minutes'];
        }

        $filtered = $this->filterExistingColumns('live_sessions', $data);
        $session->update($filtered);

        return redirect()
            ->route('live_sessions.index', ['tab' => 'completed'])
            ->with('flash_success', 'Notes, replay & test settings updated successfully!');
    }

    public function destroy($id)
    {
        $session = LiveSession::find($id);
        if ($session && !empty($session->recording_url)) {
            $r2 = app(\App\Services\R2StorageService::class);
            if ($r2->isConfigured() && ($r2Key = $r2->extractKeyFromStoredPath($session->recording_url))) {
                $r2->deleteObject($r2Key);
            }
        }
        $this->liveRepo->delete($id);
        return back()->with('flash_success', 'Session deleted successfully!');
    }

    /**
     * Show interactive Class Test screen for a Completed class
     */
    public function classTest(Request $request, $key)
    {
        $test = $this->resolveClassTest($key);
        if (!$test) {
            return redirect()
                ->route('live_sessions.index', ['tab' => 'completed'])
                ->with('flash_danger', 'Class Test not found.');
        }

        $clientQuestions = collect($test['questions'])->map(function ($q, $idx) {
            return [
                'index' => $idx,
                'question' => $q['question'],
                'options' => $q['options'],
            ];
        })->values()->all();

        return view('pages.support_team.live_sessions.class_test', [
            'testKey' => $test['key'],
            'pageHeaderTitle' => 'Class Test',
            'courseSubtitle' => $test['subtitle'],
            'durationMinutes' => $test['duration_minutes'],
            'questions' => $clientQuestions,
            'backUrl' => route('live_sessions.index', ['tab' => 'completed']),
            'submitUrl' => route('live_sessions.test_submit', $test['key']),
        ]);
    }

    /**
     * Grade and persist a Class Test submission
     */
    public function submitClassTest(Request $request, $key)
    {
        $test = $this->resolveClassTest($key);
        if (!$test) {
            return response()->json(['success' => false, 'message' => 'Test not found.'], 404);
        }

        $submittedAnswers = $request->input('answers', []);
        if (!is_array($submittedAnswers)) {
            $submittedAnswers = [];
        }

        $questions = $test['questions'];
        $total = count($questions);
        $score = 0;
        $breakdown = [];

        foreach ($questions as $idx => $q) {
            $chosen = isset($submittedAnswers[$idx]) && $submittedAnswers[$idx] !== null && $submittedAnswers[$idx] !== ''
                ? (int) $submittedAnswers[$idx]
                : null;
            $correct = (int) $q['correct_index'];
            $isCorrect = ($chosen !== null && $chosen === $correct);

            if ($isCorrect) {
                $score++;
            }

            $breakdown[] = [
                'index' => $idx,
                'question' => $q['question'],
                'options' => $q['options'],
                'chosen_index' => $chosen,
                'correct_index' => $correct,
                'is_correct' => $isCorrect,
            ];
        }

        try {
            if (Schema::hasTable('live_class_test_attempts')) {
                LiveClassTestAttempt::create([
                    'user_id' => Auth::id(),
                    'live_session_id' => $test['live_session_id'] ?? null,
                    'test_key' => $test['key'],
                    'score' => $score,
                    'total_questions' => $total,
                    'answers' => $submittedAnswers,
                    'completed_at' => Carbon::now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Non-fatal if migration hasn't run on remote environment yet
        }

        $percentage = $total > 0 ? (int) round(($score / $total) * 100) : 0;

        return response()->json([
            'success' => true,
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
            'breakdown' => $breakdown,
            'back_url' => route('live_sessions.index', ['tab' => 'completed']),
        ]);
    }

    /**
     * Determine whether a session belongs in Live, Upcoming, or Completed
     */
    protected function resolveCategory(LiveSession $session)
    {
        if ($session->status === 'live') {
            return 'live';
        }
        if ($session->status === 'completed' || !empty($session->recording_url)) {
            return 'completed';
        }
        if ($session->session_date && $session->session_date->lt(Carbon::today())) {
            return 'completed';
        }

        return 'upcoming';
    }

    /**
     * Normalize a DB LiveSession row into the exact UI card structure
     */
    protected function formatSessionCard(LiveSession $s, $category)
    {
        $batchName = $s->batch ? $s->batch->name : 'Batch';
        $courseName = ($s->batch && $s->batch->my_class) ? $s->batch->my_class->name : null;
        $teacherName = $s->teacher_name ?: (($s->batch && $s->batch->teacher) ? $s->batch->teacher->name : 'Ustaad');
        $durationMins = $s->duration_minutes ?: 60;

        $dateLabel = 'Scheduled';
        if ($s->session_date) {
            if ($s->session_date->isToday()) {
                $dateLabel = 'Today';
            } elseif ($s->session_date->isTomorrow()) {
                $dateLabel = 'Tomorrow';
            } elseif ($s->session_date->isYesterday()) {
                $dateLabel = 'Yesterday';
            } else {
                $dateLabel = $s->session_date->format('D, d M');
            }
        }
        $timeStr = $s->start_time ?: '6:00 PM';

        $timeMeta = $category === 'live'
            ? 'Live now · ' . $durationMins . ' min'
            : $dateLabel . ', ' . $timeStr . ' · ' . $durationMins . ' min';

        $notes = [];
        if (is_array($s->teacher_notes ?? null) && count($s->teacher_notes) > 0) {
            $notes = $s->teacher_notes;
        }

        if (!empty($s->notes_pdf_url)) {
            $notes[] = [
                'id' => 'session-' . $s->id . '-pdf',
                'title' => ($courseName ?: $s->title) . ' — Study PDF',
                'type' => 'pdf',
                'meta' => 'PDF · Study Material',
                'content' => null,
                'url' => $s->notes_pdf_url,
            ];
        }

        if (!empty($s->recording_url) && !$s->isRecordingExpired()) {
            $remDays = $s->recording_remaining_days;
            $notes[] = [
                'id' => 'session-' . $s->id . '-replay',
                'title' => 'Class Recording Replay',
                'type' => 'video',
                'meta' => $remDays !== null
                    ? 'Video Replay · ' . max(1, (int) $remDays) . 'd left'
                    : 'Video Replay · 15-day access',
                'content' => null,
                'url' => $s->recording_url,
                'youtube_id' => \App\Services\YouTubeService::extractVideoId($s->recording_url),
            ];
        }

        $notesEnabled = (bool) ($s->notes_enabled ?? false);
        $hasVisibleNotes = $notesEnabled && count($notes) > 0;
        $hasVisibleTest = (bool) ($s->test_enabled ?? false);

        $questionsCount = is_array($s->test_questions ?? null) && count($s->test_questions) > 0
            ? count($s->test_questions)
            : 5;
        $testDuration = $s->test_duration_minutes ?: 10;

        return [
            'id' => $s->id,
            'my_class_id' => $s->section ? $s->section->my_class_id : null,
            'is_demo' => false,
            'category' => $category,
            'can_join' => ($category === 'live' && $s->status === 'live'),
            'title' => $s->title,
            'teacher_name' => $teacherName,
            'batch_name' => $courseName ?: $batchName,
            'subtitle' => $teacherName . ' · ' . $batchName,
            'time_meta' => $timeMeta,
            'badge_label' => $category === 'live' ? 'LIVE' : ($category === 'completed' ? 'ENDED' : 'UPCOMING'),
            'helper_text' => $category === 'live' ? 'Class is in progress' : 'Join button activates when the class goes live',
            'join_url' => route('live_sessions.join', $s->id),
            'recording_url' => $s->recording_url,
            'notes_pdf_url' => $s->notes_pdf_url,
            'notes_enabled' => $notesEnabled,
            'has_notes' => $hasVisibleNotes,
            'notes' => $hasVisibleNotes ? $notes : [],
            'test_enabled' => $hasVisibleTest,
            'has_test' => $hasVisibleTest,
            'test_key' => 'session-' . $s->id,
            'test_title' => $s->test_title ?: 'Class Test',
            'test_meta' => $questionsCount . ' questions · ' . $testDuration . ' min',
            'test_url' => route('live_sessions.test', 'session-' . $s->id),
            'status' => $s->status,
        ];
    }

    /**
     * Built-in curated sample classes (demo) shown when DB has no sessions for a tab
     */
    protected function getDemoCatalog()
    {
        return [
            'live' => [
                [
                    'id' => 'demo-live-tajweed',
                    'is_demo' => true,
                    'category' => 'live',
                    'can_join' => true,
                    'title' => 'Tajweed Practice',
                    'subtitle' => 'Ustaad Abdullah · Tajweed Batch',
                    'time_meta' => 'Started 10 min ago · 60 min',
                    'badge_label' => 'LIVE',
                    'helper_text' => 'Class is in progress',
                    'join_url' => route('live_sessions.smart_join', 'altaqwa-tajweed-practice'),
                ],
            ],
            'upcoming' => [
                [
                    'id' => 'demo-upcoming-basics',
                    'is_demo' => true,
                    'category' => 'upcoming',
                    'can_join' => false,
                    'title' => 'Islamic Basics Class',
                    'subtitle' => 'Ustaadah Maryam · Basics Batch',
                    'time_meta' => 'Tomorrow, 6:00 PM · 45 min',
                    'badge_label' => 'UPCOMING',
                    'helper_text' => 'Join button activates when the class goes live',
                ],
                [
                    'id' => 'demo-upcoming-tafseer',
                    'is_demo' => true,
                    'category' => 'upcoming',
                    'can_join' => false,
                    'title' => 'Tafseer-e-Quran',
                    'subtitle' => 'Mufti Salman · Tafseer Batch',
                    'time_meta' => 'Friday, 7:00 PM · 60 min',
                    'badge_label' => 'UPCOMING',
                    'helper_text' => 'Join button activates when the class goes live',
                ],
            ],
            'completed' => [
                [
                    'id' => 'demo-completed-tafseer',
                    'is_demo' => true,
                    'category' => 'completed',
                    'can_join' => false,
                    'title' => 'Tafseer-e-Quran',
                    'subtitle' => 'Mufti Salman · Tafseer Batch',
                    'time_meta' => 'Today, 7:30 PM · 60 min',
                    'badge_label' => 'ENDED',
                    'has_notes' => true,
                    'notes' => [
                        [
                            'id' => 'demo-note-baqarah',
                            'title' => 'Surah Al-Baqarah — Class Summary',
                            'type' => 'notes',
                            'meta' => 'Notes · 1 min read',
                            'content' => "Surah Al-Baqarah is the second and longest surah of the Noble Qur'an (286 ayat), revealed primarily in Madinah.\n\n1. Opening Theme (Ayat 1-5): Describes the Muttaqeen (the God-conscious believers) who believe in the unseen, establish Salah, and spend from what Allah has provided.\n2. Core Purpose: Provides guidance for individual spirituality, family law, community ethics, and steadfastness upon Tawheed.\n3. Key Milestones Covered: The honor of Adam (AS), lessons from Bani Isra'il, the legacy of Ibrahim (AS), and Ayat al-Kursi (2:255).",
                            'url' => null,
                        ],
                        [
                            'id' => 'demo-note-kursi',
                            'title' => 'Ayat al-Kursi — Key Points',
                            'type' => 'pdf',
                            'meta' => 'PDF · 2 pages',
                            'content' => "Page 1 — Verse & Names of Allah\n• Surah Al-Baqarah, Ayah 255 — described by the Prophet ﷺ as the greatest ayah in the Qur'an.\n• Opens with Allah's absolute oneness and His two supreme names: Al-Hayy (The Ever-Living) and Al-Qayyum (The Sustainer of all existence).\n• Neither drowsiness (sinah) nor sleep overtakes Him.\n\nPage 2 — Daily Practice & Virtues\n• Sovereignty: Everything in the heavens and earth belongs to Him alone.\n• Knowledge: His Kursi extends over the heavens and the earth, and preserving them never fatigues Him.\n• Sunnah Protection: Recite Ayat al-Kursi after every obligatory (Fard) prayer and before sleeping each night.",
                            'url' => null,
                        ],
                    ],
                    'has_test' => true,
                    'test_key' => 'tafseer-e-quran',
                    'test_title' => 'Class Test',
                    'test_meta' => '5 questions · 10 min',
                    'test_url' => route('live_sessions.test', 'tafseer-e-quran'),
                ],
                [
                    'id' => 'demo-completed-tajweed',
                    'is_demo' => true,
                    'category' => 'completed',
                    'can_join' => false,
                    'title' => 'Tajweed Practice',
                    'subtitle' => 'Ustaad Abdullah · Tajweed Batch',
                    'time_meta' => 'Yesterday, 6:00 PM · 60 min',
                    'badge_label' => 'ENDED',
                    'has_notes' => true,
                    'notes' => [
                        [
                            'id' => 'demo-note-qalqalah',
                            'title' => 'Qalqalah Rules',
                            'type' => 'notes',
                            'meta' => 'Notes · 1 min read',
                            'content' => "Qalqalah means an echoing or bouncing release of sound when pronouncing five specific Arabic letters with Sukoon.\n\n1. The 5 Letters (Qutub Jad — قُطْبُ جَدّ): ق (Qaf), ط (Taa), ب (Baa), ج (Jeem), د (Daal).\n2. Qalqalah Sughra (Minor): Occurs in the middle of a word or continuous reading, e.g., يَقْطَعُونَ or يَدْخُلُونَ.\n3. Qalqalah Kubra (Major): Occurs when stopping on a Qalqalah letter at the end of an ayah, e.g., قُلْ هُوَ اللَّهُ أَحَدْ.\n4. Qalqalah Akbar (Strongest): When stopping on a Qalqalah letter that carries a Shaddah, e.g., الْحَقّ.",
                            'url' => null,
                        ],
                    ],
                    'has_test' => false,
                    'test_key' => 'tajweed-practice',
                    'test_title' => 'Class Test',
                    'test_meta' => '5 questions · 10 min',
                    'test_url' => route('live_sessions.test', 'tajweed-practice'),
                ],
            ],
        ];
    }

    /**
     * Resolve quiz metadata and questions by test key
     */
    protected function resolveClassTest($key)
    {
        if ($key === 'tafseer-e-quran') {
            return [
                'key' => 'tafseer-e-quran',
                'live_session_id' => null,
                'subtitle' => 'Tafseer-e-Quran · Tafseer Batch',
                'duration_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'Surah Al-Baqarah is which surah of the Qur’an?',
                        'options' => ['First', 'Second', 'Third', 'Fourth'],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Where was Surah Al-Baqarah primarily revealed?',
                        'options' => ['Makkah', 'Madinah', 'Taif', 'Jerusalem'],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'How many ayat (verses) are there in Surah Al-Baqarah?',
                        'options' => ['176', '200', '286', '310'],
                        'correct_index' => 2,
                    ],
                    [
                        'question' => 'Which famous verse in Surah Al-Baqarah (2:255) is known as the greatest ayah in the Qur’an?',
                        'options' => ['Ayat al-Birr', 'Ayat al-Kursi', 'Ayat an-Noor', 'Ayat al-Dayn'],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'Who are the "Muttaqeen" described in the opening verses of Surah Al-Baqarah?',
                        'options' => ['Those who travel often', 'Those conscious of Allah who establish Salah & believe in the unseen', 'Merchants of Makkah', 'Poets of Arabia'],
                        'correct_index' => 1,
                    ],
                ],
            ];
        }

        if ($key === 'tajweed-practice') {
            return [
                'key' => 'tajweed-practice',
                'live_session_id' => null,
                'subtitle' => 'Tajweed Practice · Tajweed Batch',
                'duration_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'Which five letters form the Qalqalah group (Qutub Jad)?',
                        'options' => ['ق ط ب ج د', 'ي ر م ل و ن', 'ص ض ط ظ', 'أ هـ ع ح غ خ'],
                        'correct_index' => 0,
                    ],
                    [
                        'question' => 'What does Qalqalah literally refer to in Tajweed recitation?',
                        'options' => ['Whispering breath', 'Echoing / bouncing release of sound', 'Nasal prolongation', 'Silent pause'],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'When does Qalqalah Sughra (minor Qalqalah) take place?',
                        'options' => ['At the middle of a word or continuous reading with Sukoon', 'Only when stopping on a Shaddah', 'Only on Noon Sakinah', 'After a Tanween'],
                        'correct_index' => 0,
                    ],
                    [
                        'question' => 'How many counts (harakaat) is Madd Asli (natural elongation) prolonged?',
                        'options' => ['1 count', '2 counts', '4 counts', '6 counts'],
                        'correct_index' => 1,
                    ],
                    [
                        'question' => 'How many throat letters (Huruf al-Halq) belong to Izhar Halqi?',
                        'options' => ['4 letters', '5 letters', '6 letters', '7 letters'],
                        'correct_index' => 2,
                    ],
                ],
            ];
        }

        if (strpos($key, 'session-') === 0) {
            $id = (int) substr($key, 8);
            $session = LiveSession::with(['batch.my_class', 'batch.teacher'])->find($id);
            if (!$session) {
                return null;
            }

            $user = Auth::user();
            $isStaff = $user && in_array($user->user_type, ['admin', 'super_admin', 'teacher']);
            if (!$isStaff && empty($session->test_enabled)) {
                return null;
            }

            $batchLabel = $session->batch ? $session->batch->name : 'Batch';
            $questions = is_array($session->test_questions ?? null) && count($session->test_questions) > 0
                ? $session->test_questions
                : $this->defaultQuestionsForTitle($session->title);

            return [
                'key' => 'session-' . $session->id,
                'live_session_id' => $session->id,
                'subtitle' => $session->title . ' · ' . $batchLabel,
                'duration_minutes' => $session->test_duration_minutes ?: 10,
                'questions' => $questions,
            ];
        }

        return null;
    }

    /**
     * Auto-add notes_enabled / test_enabled columns if remote DB hasn't run artisan migrate yet
     */
    protected function ensureToggleColumnsExist()
    {
        try {
            if (!Schema::hasTable('live_sessions')) {
                return;
            }
            $needNotes = !Schema::hasColumn('live_sessions', 'notes_enabled');
            $needTest = !Schema::hasColumn('live_sessions', 'test_enabled');
            $needExpiry = !Schema::hasColumn('live_sessions', 'recording_uploaded_at');
            if ($needNotes || $needTest || $needExpiry) {
                Schema::table('live_sessions', function ($table) use ($needNotes, $needTest, $needExpiry) {
                    if ($needNotes) {
                        $table->boolean('notes_enabled')->default(false);
                    }
                    if ($needTest) {
                        $table->boolean('test_enabled')->default(false);
                    }
                    if ($needExpiry) {
                        $table->timestamp('recording_uploaded_at')->nullable()->index();
                    }
                });
            }
        } catch (\Throwable $e) {
            // Non-fatal fallback
        }
    }

    /**
     * Fallback 5-question assessment for sessions without custom JSON quiz
     */
    protected function defaultQuestionsForTitle($title)
    {
        $lower = strtolower((string) $title);
        if (strpos($lower, 'tajweed') !== false || strpos($lower, 'makharij') !== false) {
            return $this->resolveClassTest('tajweed-practice')['questions'];
        }
        if (strpos($lower, 'baqarah') !== false || strpos($lower, 'tafseer') !== false) {
            return $this->resolveClassTest('tafseer-e-quran')['questions'];
        }

        return [
            [
                'question' => 'What is the primary purpose of seeking sacred Islamic knowledge (Ilm)?',
                'options' => ['Debate only', 'Acting upon it sincerely for the pleasure of Allah', 'Memorizing without understanding', 'Competing for status'],
                'correct_index' => 1,
            ],
            [
                'question' => 'Which noble city was the birthplace of Prophet Muhammad ﷺ?',
                'options' => ['Madinah', 'Makkah', 'Jerusalem', 'Taif'],
                'correct_index' => 1,
            ],
            [
                'question' => 'Which pillar of Islam is established five times daily?',
                'options' => ['Zakah', 'Salah', 'Sawm', 'Hajj'],
                'correct_index' => 1,
            ],
            [
                'question' => 'What should a student do right after attending a live Halqa session?',
                'options' => ['Skip revision', 'Review Teacher Notes & practice daily', 'Wait until final exam only', 'Close the notebook'],
                'correct_index' => 1,
            ],
            [
                'question' => 'Which surah is known as Umm al-Kitab (The Mother of the Book) recited in every rakah of Salah?',
                'options' => ['Surah Al-Ikhlas', 'Surah Al-Fatihah', 'Surah Al-Baqarah', 'Surah Yaseen'],
                'correct_index' => 1,
            ],
        ];
    }

    /**
     * Keep DB writes safe even if optional enhancement columns are not yet migrated
     */
    protected function filterExistingColumns($table, array $data)
    {
        try {
            $cols = Schema::getColumnListing($table);
            if (!empty($cols)) {
                return array_intersect_key($data, array_flip($cols));
            }
        } catch (\Throwable $e) {
            // Fall through
        }
        return $data;
    }
}
