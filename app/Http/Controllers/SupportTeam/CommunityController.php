<?php

namespace App\Http\Controllers\SupportTeam;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\CommunityMessage;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\StudentRecord;
use App\Services\R2StorageService;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    /**
     * Unified Community & Batch Chat Panel (Students, Teachers, Admins)
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $scope = $this->resolveUserScope($user);

        // Auto-provision batch-wise channels for enrolled/taught/active batches
        $this->ensureBatchChannels($scope['sections'], $user->id);

        $allChannels = Community::with(['latest_message.sender', 'my_class'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $visible = $allChannels->filter(function (Community $ch) use ($scope) {
            return $this->userCanAccessChannel($ch, $scope);
        })->values();

        $batches = $visible->where('type', 'cohort')->values();
        $groups = $visible->where('type', 'group')->values();
        $inboxes = $visible->where('type', 'inbox')->values();

        $hasExplicitSelection = $request->filled('community_id');
        $activeCommunity = null;

        if ($hasExplicitSelection) {
            $requestedId = (int) $request->input('community_id');
            $candidate = $visible->firstWhere('id', $requestedId);
            if (!$candidate && Community::where('id', $requestedId)->exists()) {
                abort(403, 'You do not have access to this batch or community channel.');
            }
            $activeCommunity = $candidate;
        }

        if (!$activeCommunity) {
            $activeCommunity = $batches->first() ?: ($groups->first() ?: $inboxes->first());
        }

        $canModerateActive = false;
        if ($activeCommunity) {
            $activeCommunity->load(['messages.sender', 'my_class']);
            $canModerateActive = $this->userCanModerateChannel($user, $activeCommunity, $scope);
        }

        $courses = $scope['is_admin']
            ? MyClass::where('is_published', true)->get()
            : collect();
        $sections = $scope['is_admin']
            ? Section::with('my_class')->orderBy('my_class_id')->orderBy('name')->get()
            : collect();

        $isAdmin = $scope['is_admin'];
        $isTeacher = $scope['is_teacher'];
        $canPostActive = ($isAdmin || $isTeacher);
        $baseRoutePrefix = $request->route() && Str::startsWith((string) $request->route()->getName(), 'admin.community.')
            ? 'admin.community'
            : 'chat';

        $waPhone = $this->resolveWhatsAppPhone();

        return view('pages.support_team.community.index', compact(
            'batches',
            'groups',
            'inboxes',
            'activeCommunity',
            'hasExplicitSelection',
            'canModerateActive',
            'canPostActive',
            'courses',
            'sections',
            'isAdmin',
            'isTeacher',
            'baseRoutePrefix',
            'waPhone'
        ));
    }

    /**
     * Create New Community or Batch Channel (Admin Only)
     */
    public function storeCommunity(Request $request)
    {
        if (!Qs::userIsTeamSA()) {
            abort(403, 'Only administrators can create new channels.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:group,inbox,cohort',
            'my_class_id' => 'nullable|integer',
            'section_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'is_announcement_only' => 'nullable|boolean',
        ]);

        $section = !empty($data['section_id']) ? Section::with('my_class')->find($data['section_id']) : null;
        if ($section) {
            $slug = 'batch-' . $section->id;
            $existing = Community::where('slug', $slug)->first();
            if ($existing) {
                $existing->update([
                    'name' => trim($data['name']),
                    'description' => $data['description'] ?? $existing->description,
                    'is_announcement_only' => $request->has('is_announcement_only'),
                ]);

                return redirect()->route('chat.index', ['community_id' => $existing->id])
                    ->with('flash_success', "Batch channel '{$existing->name}' updated!");
            }
            $data['type'] = 'cohort';
            $data['my_class_id'] = $section->my_class_id;
        } else {
            $baseSlug = Str::slug($data['name']) ?: 'channel';
            $slug = $baseSlug;
            $counter = 1;
            while (Community::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
        }

        $community = Community::create([
            'name' => trim($data['name']),
            'slug' => $slug,
            'type' => $data['type'],
            'my_class_id' => $data['my_class_id'] ?? null,
            'description' => $data['description'] ?? null,
            'is_announcement_only' => $request->has('is_announcement_only'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('chat.index', ['community_id' => $community->id])
            ->with('flash_success', "Channel '{$community->name}' created successfully!");
    }

    /**
     * Fetch Messages for a Community / Batch Channel (JSON)
     */
    public function getMessages(Request $request, $id)
    {
        $user = auth()->user();
        $community = Community::findOrFail($id);
        $scope = $this->resolveUserScope($user);

        if (!$this->userCanAccessChannel($community, $scope)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized channel access.'], 403);
        }

        $query = CommunityMessage::with('sender')
            ->where('community_id', $community->id);

        if ($request->filled('after_id')) {
            $query->where('id', '>', (int) $request->input('after_id'));
        }

        $messages = $query->orderBy('created_at', 'asc')
            ->get()
            ->map(function (CommunityMessage $msg) {
                return $this->formatMessagePayload($msg);
            });

        return response()->json([
            'success' => true,
            'community_name' => $community->name,
            'is_announcement_only' => (bool) $community->is_announcement_only,
            'can_moderate' => $this->userCanModerateChannel($user, $community, $scope),
            'can_post' => ($scope['is_admin'] || $scope['is_teacher']),
            'messages' => $messages,
        ]);
    }

    /**
     * Send Message in Community / Batch Channel
     */
    public function sendMessage(Request $request, $id)
    {
        $user = auth()->user();
        $community = Community::findOrFail($id);
        $scope = $this->resolveUserScope($user);

        if (!$this->userCanAccessChannel($community, $scope)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'You do not have permission to post in this channel.'], 403);
            }
            abort(403);
        }

        $canPost = ($scope['is_admin'] || $scope['is_teacher']);
        if (!$canPost) {
            $blockedMsg = 'Only administrators and teachers can send messages. Students can view messages only.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $blockedMsg], 403);
            }
            return back()->with('flash_danger', $blockedMsg);
        }

        $canModerate = $this->userCanModerateChannel($user, $community, $scope);

        if ($community->is_announcement_only && !$canModerate) {
            $blockedMsg = 'This channel is in Announcement-Only mode. Only Ustadhs and Admins can post messages here.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $blockedMsg], 403);
            }
            return back()->with('flash_danger', $blockedMsg);
        }

        $request->validate([
            'message' => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,mp3,wav,m4a,docx,zip|max:20480',
            'is_announcement' => 'nullable|boolean',
        ], [
            'attachment.mimes' => 'Only image (JPG, PNG, WEBP), document (PDF, DOCX, ZIP), or audio (MP3, WAV, M4A) files are permitted.',
            'attachment.max' => 'Attachment file size must not exceed 20 MB.',
        ]);

        if (!$request->filled('message') && !$request->hasFile('attachment')) {
            return response()->json(['success' => false, 'message' => 'Please enter a message or attach a file.'], 422);
        }

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'mp3', 'wav', 'm4a', 'docx', 'zip'];
            $ext = strtolower($file->getClientOriginalExtension());

            if (!in_array($ext, $allowedExts, true)) {
                return response()->json(['success' => false, 'message' => 'Security Error: Attachment file type is not permitted.'], 422);
            }

            $filename = 'comm_' . time() . '_' . Str::random(6) . '.' . $ext;
            $r2 = app(R2StorageService::class);
            if ($r2->isConfigured()) {
                $r2Key = 'community/' . $filename;
                if (!$r2->putUploadedFile($file, $r2Key)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload attachment to Cloudflare R2 storage.',
                    ], 422);
                }
                $attachmentPath = $r2->publicAssetUrl($r2Key);
            } else {
                try {
                    $targetDir = public_path('uploads/community');
                    if (!is_dir($targetDir)) {
                        @mkdir($targetDir, 0755, true);
                    }
                    $file->move($targetDir, $filename);
                    $attachmentPath = 'uploads/community/' . $filename;
                } catch (\Throwable $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File attachments cannot be stored without R2/S3 in this serverless environment. Please send text or share a link instead.',
                    ], 422);
                }
            }

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $attachmentType = 'image';
            } elseif ($ext === 'pdf') {
                $attachmentType = 'pdf';
            } elseif (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                $attachmentType = 'audio';
            } else {
                $attachmentType = 'doc';
            }
        }

        $msg = CommunityMessage::create([
            'community_id' => $community->id,
            'sender_id' => $user->id,
            'message' => $request->filled('message') ? trim((string) $request->input('message')) : null,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'is_announcement' => $canModerate && $request->boolean('is_announcement'),
        ]);

        $msg->setRelation('sender', $user);
        $community->touch();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $this->formatMessagePayload($msg),
            ]);
        }

        return back();
    }

    /**
     * Toggle Announcement-Only Mode (Admin or Assigned Batch Teacher)
     */
    public function toggleAnnouncementOnly($id)
    {
        $user = auth()->user();
        $community = Community::findOrFail($id);
        $scope = $this->resolveUserScope($user);

        if (!$this->userCanModerateChannel($user, $community, $scope)) {
            abort(403, 'You are not authorized to change announcement mode for this channel.');
        }

        $newVal = !$community->is_announcement_only;
        $community->update(['is_announcement_only' => $newVal]);

        $statusStr = $newVal ? 'Announcement-Only Mode Enabled' : 'Normal Group Discussion Mode Enabled';
        return back()->with('flash_success', "{$community->name}: {$statusStr}");
    }

    /**
     * Determine batches and courses visible to the current user.
     */
    protected function resolveUserScope(User $user): array
    {
        if (Qs::userIsTeamSA()) {
            $sections = Section::with('my_class')
                ->where('active', 1)
                ->orderBy('my_class_id')
                ->orderBy('name')
                ->get();

            if ($sections->isEmpty()) {
                $sections = Section::with('my_class')->orderBy('my_class_id')->orderBy('name')->get();
            }

            return [
                'is_admin' => true,
                'is_teacher' => true,
                'section_ids' => $sections->pluck('id')->all(),
                'course_ids' => $sections->pluck('my_class_id')->filter()->unique()->values()->all(),
                'sections' => $sections,
            ];
        }

        if (Qs::userIsTeacher()) {
            $teacherSections = Section::with('my_class')
                ->where('teacher_id', $user->id)
                ->get();

            return [
                'is_admin' => false,
                'is_teacher' => true,
                'section_ids' => $teacherSections->pluck('id')->map('intval')->all(),
                'course_ids' => $teacherSections->pluck('my_class_id')->filter()->map('intval')->unique()->values()->all(),
                'sections' => $teacherSections,
            ];
        }

        // Student (or general learner): scope strictly to their active/completed/scholarship batches & courses
        $enrollments = Enrollment::where('student_id', $user->id)
            ->whereIn('status', ['active', 'completed', 'scholarship'])
            ->with(['section.my_class', 'course'])
            ->get();

        $sectionIds = $enrollments->pluck('section_id')->filter()->map('intval')->unique()->values();
        $courseIds = $enrollments->pluck('my_class_id')->filter()->map('intval')->unique()->values();

        $studentRecord = StudentRecord::where('user_id', $user->id)->first();
        if ($studentRecord) {
            if ($studentRecord->section_id && !$sectionIds->contains((int) $studentRecord->section_id)) {
                $sectionIds->push((int) $studentRecord->section_id);
            }
            if ($studentRecord->my_class_id && !$courseIds->contains((int) $studentRecord->my_class_id)) {
                $courseIds->push((int) $studentRecord->my_class_id);
            }
        }

        $sections = $sectionIds->isNotEmpty()
            ? Section::with('my_class')->whereIn('id', $sectionIds->all())->get()
            : collect();

        foreach ($sections as $sec) {
            if ($sec->my_class_id && !$courseIds->contains((int) $sec->my_class_id)) {
                $courseIds->push((int) $sec->my_class_id);
            }
        }

        return [
            'is_admin' => false,
            'is_teacher' => false,
            'section_ids' => $sectionIds->all(),
            'course_ids' => $courseIds->all(),
            'sections' => $sections,
        ];
    }

    /**
     * Ensure every section in scope has its dedicated batch chat channel.
     */
    protected function ensureBatchChannels(Collection $sections, ?int $fallbackCreatorId): void
    {
        if ($sections->isEmpty()) {
            return;
        }

        $neededSlugs = $sections->map(function (Section $section) {
            return 'batch-' . $section->id;
        })->all();

        $existingSlugs = Community::whereIn('slug', $neededSlugs)->pluck('slug')->all();

        foreach ($sections as $section) {
            $slug = 'batch-' . $section->id;
            if (in_array($slug, $existingSlugs, true)) {
                continue;
            }

            $courseName = $section->my_class ? $section->my_class->name : null;
            $channelName = $courseName ? ($courseName . ' — ' . $section->name) : $section->name;
            $desc = 'Batch group chat for ' . $section->name;
            if (!empty($section->class_timing)) {
                $desc .= ' · ' . $section->class_timing;
            }

            Community::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => Str::limit($channelName, 250, ''),
                    'type' => 'cohort',
                    'my_class_id' => $section->my_class_id,
                    'description' => $desc,
                    'is_announcement_only' => false,
                    'created_by' => $section->teacher_id ?: $fallbackCreatorId,
                ]
            );
        }
    }

    /**
     * Check whether the user is permitted to view/participate in a channel.
     */
    protected function userCanAccessChannel(Community $community, array $scope): bool
    {
        if ($scope['is_admin']) {
            return true;
        }

        if ($community->type === 'cohort') {
            $sectionId = $this->extractBatchSectionId($community);
            if ($sectionId !== null) {
                return in_array($sectionId, $scope['section_ids'], true);
            }
            return $community->my_class_id && in_array((int) $community->my_class_id, $scope['course_ids'], true);
        }

        if ($community->type === 'inbox') {
            if ($scope['is_teacher']) {
                return true;
            }
            return empty($community->my_class_id) || in_array((int) $community->my_class_id, $scope['course_ids'], true);
        }

        // Open community groups (no course restriction) OR groups linked to the user's enrolled/taught course
        return empty($community->my_class_id) || in_array((int) $community->my_class_id, $scope['course_ids'], true);
    }

    /**
     * Check whether user can moderate (toggle announcement mode / send announcement).
     */
    protected function userCanModerateChannel(User $user, Community $community, array $scope): bool
    {
        if ($scope['is_admin']) {
            return true;
        }

        if (!$scope['is_teacher']) {
            return false;
        }

        $sectionId = $this->extractBatchSectionId($community);
        if ($sectionId !== null) {
            return in_array($sectionId, $scope['section_ids'], true);
        }

        return empty($community->my_class_id) || in_array((int) $community->my_class_id, $scope['course_ids'], true);
    }

    protected function extractBatchSectionId(Community $community): ?int
    {
        if (preg_match('/^batch-(\d+)$/', (string) $community->slug, $matches)) {
            return (int) $matches[1];
        }
        return null;
    }

    protected function formatMessagePayload(CommunityMessage $msg): array
    {
        $sender = $msg->sender;
        $roleLabel = 'Student';
        if ($sender) {
            if (in_array($sender->user_type, ['super_admin', 'admin'], true)) {
                $roleLabel = 'Admin';
            } elseif ($sender->user_type === 'teacher') {
                $roleLabel = 'Ustadh';
            }
        }

        return [
            'id' => $msg->id,
            'message' => $msg->message,
            'attachment_path' => $msg->attachment_path ? asset($msg->attachment_path) : null,
            'attachment_type' => $msg->attachment_type,
            'is_announcement' => (bool) $msg->is_announcement,
            'sender_name' => $sender ? $sender->name : 'Member',
            'sender_role' => $roleLabel,
            'sender_initials' => $sender ? $sender->avatar_initials : 'AL',
            'sender_photo' => $sender ? $sender->photo : asset('global_assets/images/user.png'),
            'is_me' => $msg->sender_id === auth()->id(),
            'created_time' => $msg->created_at ? $msg->created_at->format('h:i A') : '',
            'created_date' => $msg->created_at ? $msg->created_at->format('d M Y') : '',
        ];
    }

    protected function resolveWhatsAppPhone(): string
    {
        $rawPhone = env('ADMISSIONS_WHATSAPP', Qs::getSetting('phone') ?? '919076999639');
        $digits = preg_replace('/[^0-9]/', '', (string) $rawPhone);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }
        return $digits ?: '919076999639';
    }
}
