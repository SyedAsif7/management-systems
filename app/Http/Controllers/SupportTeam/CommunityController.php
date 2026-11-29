<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\CommunityMessage;
use App\Models\MyClass;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    /**
     * Community Hub Split-Pane Messaging View
     */
    public function index(Request $request)
    {
        $groups = Community::with(['latest_message.sender'])
            ->where('type', 'group')
            ->orderBy('updated_at', 'desc')
            ->get();

        $inboxes = Community::with(['latest_message.sender'])
            ->where('type', 'inbox')
            ->orderBy('updated_at', 'desc')
            ->get();

        $activeId = $request->input('community_id');
        $activeCommunity = null;

        if ($activeId) {
            $activeCommunity = Community::with(['messages.sender'])->find($activeId);
        }

        if (!$activeCommunity) {
            $activeCommunity = $groups->first() ?: $inboxes->first();
            if ($activeCommunity) {
                $activeCommunity->load(['messages.sender']);
            }
        }

        $courses = MyClass::where('is_published', true)->get();

        return view('pages.support_team.community.index', compact('groups', 'inboxes', 'activeCommunity', 'courses'));
    }

    /**
     * Create New Community Channel (Group / Inbox)
     */
    public function storeCommunity(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:group,inbox',
            'my_class_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'is_announcement_only' => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Community::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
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

        return redirect()->route('admin.community.index', ['community_id' => $community->id])
            ->with('flash_success', "Community channel '{$community->name}' created successfully!");
    }

    /**
     * Fetch Messages for a Community (JSON)
     */
    public function getMessages($id)
    {
        $community = Community::findOrFail($id);
        $messages = CommunityMessage::with('sender')
            ->where('community_id', $community->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'message' => $msg->message,
                    'attachment_path' => $msg->attachment_path ? asset($msg->attachment_path) : null,
                    'attachment_type' => $msg->attachment_type,
                    'is_announcement' => $msg->is_announcement,
                    'sender_name' => $msg->sender ? $msg->sender->name : 'Member',
                    'sender_initials' => $msg->sender ? $msg->sender->avatar_initials : 'AL',
                    'sender_photo' => $msg->sender ? $msg->sender->photo : asset('global_assets/images/user.png'),
                    'is_me' => $msg->sender_id === auth()->id(),
                    'created_time' => $msg->created_at->format('h:i A'),
                    'created_date' => $msg->created_at->format('d M Y'),
                ];
            });

        return response()->json([
            'success' => true,
            'community_name' => $community->name,
            'is_announcement_only' => (bool)$community->is_announcement_only,
            'messages' => $messages,
        ]);
    }

    /**
     * Send Message in Community
     */
    public function sendMessage(Request $request, $id)
    {
        $community = Community::findOrFail($id);

        $request->validate([
            'message' => 'nullable|string',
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

            if (!in_array($ext, $allowedExts)) {
                return response()->json(['success' => false, 'message' => 'Security Error: Attachment file type is not permitted.'], 422);
            }
            $filename = 'comm_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move(public_path('uploads/community'), $filename);
            $attachmentPath = 'uploads/community/' . $filename;

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $attachmentType = 'image';
            } elseif ($ext === 'pdf') {
                $attachmentType = 'pdf';
            } elseif (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'])) {
                $attachmentType = 'audio';
            } else {
                $attachmentType = 'doc';
            }
        }

        $msg = CommunityMessage::create([
            'community_id' => $community->id,
            'sender_id' => auth()->id(),
            'message' => $request->input('message'),
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
            'is_announcement' => $request->has('is_announcement') || (bool)$request->input('is_announcement'),
        ]);

        $community->touch();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $msg->id,
                    'message' => $msg->message,
                    'attachment_path' => $msg->attachment_path ? asset($msg->attachment_path) : null,
                    'attachment_type' => $msg->attachment_type,
                    'is_announcement' => $msg->is_announcement,
                    'sender_name' => auth()->user()->name,
                    'sender_initials' => auth()->user()->avatar_initials,
                    'sender_photo' => auth()->user()->photo,
                    'is_me' => true,
                    'created_time' => $msg->created_at->format('h:i A'),
                ],
            ]);
        }

        return back();
    }

    /**
     * Toggle Announcement-Only Mode
     */
    public function toggleAnnouncementOnly($id)
    {
        $community = Community::findOrFail($id);
        $newVal = !$community->is_announcement_only;
        $community->update(['is_announcement_only' => $newVal]);

        $statusStr = $newVal ? 'Announcement-Only Mode Enabled' : 'Normal Group Discussion Mode Enabled';
        return back()->with('flash_success', "{$community->name}: {$statusStr}");
    }
}
