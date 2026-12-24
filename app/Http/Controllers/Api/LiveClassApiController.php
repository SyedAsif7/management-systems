<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LiveSession;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LiveClassApiController extends Controller
{
    /**
     * Get live session details for a specific batch / room (locked to enrolled students, staff, or API key)
     */
    public function batchLive(Request $request, $room_id)
    {
        $user = Auth::user();
        $isApiKey = (bool) $request->attributes->get('api_key_authenticated', false);
        $isStaff = $user && in_array($user->user_type, ['admin', 'super_admin', 'teacher'], true);

        if (!$user && !$isApiKey) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $session = LiveSession::where('live_room_id', $room_id)
            ->orWhereHas('section', function ($q) use ($room_id) {
                $q->where('live_room_id', $room_id);
            })
            ->with(['section.my_class', 'section.teacher'])
            ->latest('session_date')
            ->first();

        $section = $session && $session->section
            ? $session->section
            : Section::where('live_room_id', $room_id)->with(['my_class', 'teacher'])->first();

        if ($user && !$isStaff && !$isApiKey) {
            if (!$section) {
                return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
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
                return response()->json(['success' => false, 'message' => 'Enrollment required for this Halqa.'], 403);
            }
        }

        if (!$session) {
            if ($section) {
                return response()->json([
                    'success' => true,
                    'is_live' => false,
                    'batch' => [
                        'id' => $section->id,
                        'name' => $section->name,
                        'course' => $section->my_class ? $section->my_class->name : 'General Course',
                        'teacher' => $section->teacher ? $section->teacher->name : 'Ustadh',
                        'timing' => $section->class_timing,
                        'room_id' => $section->live_room_id,
                        'join_url' => url("/join/{$section->live_room_id}"),
                    ],
                    'session' => null,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No active Halqa found for room ' . $room_id,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'is_live' => ($session->status === 'live' || $session->session_date->isToday()),
            'session' => [
                'id' => $session->id,
                'title' => $session->title,
                'session_date' => $session->session_date->toDateString(),
                'start_time' => $session->start_time,
                'end_time' => $session->end_time,
                'status' => $session->status,
                'effective_room_id' => $session->effective_room_id,
                'effective_meeting_url' => $session->effective_meeting_url,
                'recording_url' => (!$session->isRecordingExpired()) ? $session->recording_url : null,
                'notes_pdf_url' => $session->notes_pdf_url,
                'join_url' => url("/join/{$session->effective_room_id}"),
            ],
            'batch' => $session->section ? [
                'id' => $session->section->id,
                'name' => $session->section->name,
                'course' => $session->section->my_class ? $session->section->my_class->name : null,
                'teacher' => $session->section->teacher ? $session->section->teacher->name : null,
            ] : null,
        ]);
    }

    /**
     * Get upcoming and live halqas for authenticated student or staff/API key
     */
    public function studentHalqas(Request $request)
    {
        $user = Auth::user();
        $isApiKey = (bool) $request->attributes->get('api_key_authenticated', false);

        if (!$user && !$isApiKey) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        if ($user && !in_array($user->user_type, ['admin', 'super_admin', 'teacher'], true)) {
            $enrollments = \App\Models\Enrollment::where('student_id', $user->id)
                ->whereIn('status', ['active', 'completed', 'scholarship'])
                ->get(['section_id', 'my_class_id']);
            $sectionIds = $enrollments->pluck('section_id')->filter()->all();
            $courseIds = $enrollments->pluck('my_class_id')->filter()->all();

            if (empty($sectionIds) && empty($courseIds)) {
                return response()->json(['success' => true, 'count' => 0, 'data' => []]);
            }

            $sessions = LiveSession::where(function ($q) use ($sectionIds, $courseIds) {
                if (!empty($sectionIds)) {
                    $q->whereIn('section_id', $sectionIds);
                }
                if (!empty($courseIds)) {
                    $q->orWhereHas('section', function ($sq) use ($courseIds) {
                        $sq->whereIn('my_class_id', $courseIds);
                    });
                }
            })
            ->with(['section.my_class', 'section.teacher'])
            ->orderBy('session_date', 'asc')
            ->take(15)
            ->get();
        } else {
            $sessions = LiveSession::with(['section.my_class', 'section.teacher'])
                ->orderBy('session_date', 'asc')
                ->take(15)
                ->get();
        }

        $formatted = $sessions->map(function ($s) {
            return [
                'id' => $s->id,
                'title' => $s->title,
                'course' => $s->section && $s->section->my_class ? $s->section->my_class->name : 'AL-TAQWA Program',
                'teacher' => $s->section && $s->section->teacher ? $s->section->teacher->name : 'Institute Scholar',
                'session_date' => $s->session_date ? $s->session_date->toDateString() : null,
                'start_time' => $s->start_time,
                'end_time' => $s->end_time,
                'status' => $s->status,
                'join_url' => url("/join/{$s->effective_room_id}"),
                'recording_url' => (!$s->isRecordingExpired()) ? $s->recording_url : null,
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $formatted->count(),
            'data' => $formatted,
        ]);
    }
}
