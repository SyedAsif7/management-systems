<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\PushNotification;
use App\Models\PushNotificationRecipient;
use App\Models\Section;
use App\Models\StudentRecord;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PushNotificationController extends Controller
{
    /**
     * Admin Personalized Push Notifications Center
     */
    public function index()
    {
        $students = User::where('user_type', 'student')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'email', 'coins_balance', 'is_active']);

        $courses = MyClass::orderBy('name', 'asc')->get(['id', 'name']);
        $batches = Section::with('my_class')->orderBy('name', 'asc')->get(['id', 'name', 'my_class_id']);

        $studentMeta = [];
        try {
            if (Schema::hasTable('enrollments')) {
                $enrollments = Enrollment::with(['course', 'batch'])
                    ->whereIn('student_id', $students->pluck('id'))
                    ->get();
                foreach ($enrollments as $enr) {
                    $label = trim(($enr->course ? $enr->course->name : '') . ($enr->batch ? ' · ' . $enr->batch->name : ''));
                    if ($label !== '') {
                        $studentMeta[$enr->student_id][] = $label;
                    }
                }
            }
        } catch (\Throwable $e) {
            $studentMeta = [];
        }

        $campaigns = collect();
        if (Schema::hasTable('push_notifications')) {
            $query = PushNotification::with('sender')->orderBy('id', 'desc');
            if (Schema::hasTable('push_notification_recipients')) {
                $query->withCount([
                    'recipients',
                    'recipients as pushed_count' => function ($q) {
                        $q->where('is_pushed', true);
                    },
                    'recipients as read_count' => function ($q) {
                        $q->whereNotNull('read_at');
                    },
                ]);
            }
            $campaigns = $query->take(30)->get();
        }

        return view('pages.support_team.push_notifications.index', compact(
            'students',
            'courses',
            'batches',
            'studentMeta',
            'campaigns'
        ));
    }

    /**
     * Dispatch a Personalized Push Notification to targeted students
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'message' => 'required|string|max:2000',
            'target_type' => 'required|in:students,batch,course,all_students',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'integer',
            'section_id' => 'nullable|integer',
            'my_class_id' => 'nullable|integer',
            'priority' => 'nullable|in:normal,important,urgent',
            'action_url' => 'nullable|string|max:500',
            'action_label' => 'nullable|string|max:60',
        ]);

        if ($validated['target_type'] === 'students' && empty($validated['student_ids'])) {
            return back()->withInput()->with('flash_danger', 'Please select at least one student to send a personalized notification.');
        }
        if ($validated['target_type'] === 'batch' && empty($validated['section_id'])) {
            return back()->withInput()->with('flash_danger', 'Please select a batch/cohort.');
        }
        if ($validated['target_type'] === 'course' && empty($validated['my_class_id'])) {
            return back()->withInput()->with('flash_danger', 'Please select a course.');
        }

        $targetStudents = $this->resolveTargetStudents($validated);

        if ($targetStudents->isEmpty()) {
            return back()->withInput()->with('flash_danger', 'No matching students found for the selected audience.');
        }

        $priority = $validated['priority'] ?? 'normal';
        $now = Carbon::now();

        DB::transaction(function () use ($validated, $targetStudents, $priority, $now) {
            $notification = PushNotification::create([
                'sender_id' => Auth::id(),
                'title' => $validated['title'],
                'message' => $validated['message'],
                'target_type' => $validated['target_type'],
                'target_meta' => [
                    'student_ids' => $validated['target_type'] === 'students' ? $targetStudents->pluck('id')->values()->all() : [],
                    'section_id' => $validated['section_id'] ?? null,
                    'my_class_id' => $validated['my_class_id'] ?? null,
                ],
                'action_url' => $validated['action_url'] ?? null,
                'action_label' => $validated['action_label'] ?? null,
                'priority' => $priority,
                'recipients_count' => $targetStudents->count(),
                'sent_at' => $now,
            ]);

            foreach ($targetStudents as $student) {
                $personalizedTitle = $this->personalizeText($validated['title'], $student);
                $personalizedMessage = $this->personalizeText($validated['message'], $student);

                PushNotificationRecipient::create([
                    'push_notification_id' => $notification->id,
                    'user_id' => $student->id,
                    'personalized_title' => $personalizedTitle,
                    'personalized_message' => $personalizedMessage,
                    'is_pushed' => false,
                ]);
            }
        });

        return redirect()
            ->route('admin.push_notifications.index')
            ->with('flash_success', "Personalized push notification sent to {$targetStudents->count()} student(s)!");
    }

    /**
     * Delete a push notification campaign
     */
    public function destroy($notification_id)
    {
        $notification = PushNotification::findOrFail($notification_id);

        DB::transaction(function () use ($notification) {
            PushNotificationRecipient::where('push_notification_id', $notification->id)->delete();
            $notification->delete();
        });

        return redirect()
            ->route('admin.push_notifications.index')
            ->with('flash_success', 'Push notification removed.');
    }

    /**
     * Poll live unpushed & recent notifications for authenticated user
     */
    public function poll(Request $request)
    {
        $user = Auth::user();
        if (!Schema::hasTable('push_notification_recipients') || !Schema::hasTable('push_notifications')) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
                'unpushed' => [],
                'recent' => [],
            ]);
        }

        $unpushedRows = PushNotificationRecipient::with('notification')
            ->where('user_id', $user->id)
            ->where('is_pushed', false)
            ->orderBy('id', 'asc')
            ->take(5)
            ->get();

        if ($unpushedRows->isNotEmpty()) {
            PushNotificationRecipient::whereIn('id', $unpushedRows->pluck('id'))
                ->update([
                    'is_pushed' => true,
                    'pushed_at' => Carbon::now(),
                ]);
        }

        $unreadCount = PushNotificationRecipient::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        $recentRows = PushNotificationRecipient::with('notification')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        $format = function ($rec) {
            $parent = $rec->notification;
            return [
                'recipient_id' => $rec->id,
                'notification_id' => $rec->push_notification_id,
                'title' => $rec->personalized_title ?: ($parent ? $parent->title : 'Notification'),
                'message' => $rec->personalized_message ?: ($parent ? $parent->message : ''),
                'priority' => $parent ? $parent->priority : 'normal',
                'action_url' => $parent && $parent->action_url ? $parent->action_url : route('notifications.index'),
                'action_label' => $parent && $parent->action_label ? $parent->action_label : 'View Details',
                'is_read' => !is_null($rec->read_at),
                'time_ago' => $rec->created_at ? $rec->created_at->diffForHumans() : 'Just now',
            ];
        };

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'unpushed' => $unpushedRows->map($format)->values(),
            'recent' => $recentRows->map($format)->values(),
        ]);
    }

    /**
     * Student / User Notifications Inbox Page
     */
    public function studentInbox()
    {
        $items = collect();
        if (Schema::hasTable('push_notification_recipients')) {
            $items = PushNotificationRecipient::with(['notification.sender'])
                ->where('user_id', Auth::id())
                ->orderBy('id', 'desc')
                ->paginate(20);

            // Mark visible unpushed items as pushed
            PushNotificationRecipient::where('user_id', Auth::id())
                ->where('is_pushed', false)
                ->update([
                    'is_pushed' => true,
                    'pushed_at' => Carbon::now(),
                ]);
        }

        return view('pages.support_team.push_notifications.inbox', compact('items'));
    }

    /**
     * Mark single notification read
     */
    public function markRead(Request $request, $recipient_id)
    {
        if (Schema::hasTable('push_notification_recipients')) {
            PushNotificationRecipient::where('id', $recipient_id)
                ->where('user_id', Auth::id())
                ->update(['read_at' => Carbon::now()]);
        }

        if ($request->expectsJson()) {
            $unreadCount = Schema::hasTable('push_notification_recipients')
                ? PushNotificationRecipient::where('user_id', Auth::id())->whereNull('read_at')->count()
                : 0;
            return response()->json(['success' => true, 'unread_count' => $unreadCount]);
        }

        return back();
    }

    /**
     * Mark all notifications read
     */
    public function markAllRead(Request $request)
    {
        if (Schema::hasTable('push_notification_recipients')) {
            PushNotificationRecipient::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->update(['read_at' => Carbon::now()]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'unread_count' => 0]);
        }

        return back()->with('flash_success', 'All notifications marked as read.');
    }

    /**
     * Resolve recipient User records from audience filter
     */
    protected function resolveTargetStudents(array $data)
    {
        $targetType = $data['target_type'];

        if ($targetType === 'students') {
            return User::where('user_type', 'student')
                ->whereIn('id', array_map('intval', $data['student_ids'] ?? []))
                ->get();
        }

        if ($targetType === 'batch') {
            $sectionId = (int) $data['section_id'];
            $ids = collect();
            if (Schema::hasTable('enrollments')) {
                $ids = $ids->merge(Enrollment::where('section_id', $sectionId)->pluck('student_id'));
            }
            if (Schema::hasTable('student_records')) {
                $ids = $ids->merge(StudentRecord::where('section_id', $sectionId)->pluck('user_id'));
            }
            return User::where('user_type', 'student')->whereIn('id', $ids->filter()->unique())->get();
        }

        if ($targetType === 'course') {
            $courseId = (int) $data['my_class_id'];
            $ids = collect();
            if (Schema::hasTable('enrollments')) {
                $ids = $ids->merge(Enrollment::where('my_class_id', $courseId)->pluck('student_id'));
            }
            if (Schema::hasTable('student_records')) {
                $ids = $ids->merge(StudentRecord::where('my_class_id', $courseId)->pluck('user_id'));
            }
            return User::where('user_type', 'student')->whereIn('id', $ids->filter()->unique())->get();
        }

        return User::where('user_type', 'student')->get();
    }

    /**
     * Replace personalization placeholders ({name}, {first_name}, {coins})
     */
    protected function personalizeText($template, User $student)
    {
        $fullName = trim((string) $student->name) ?: 'Student';
        $parts = preg_split('/\s+/', $fullName);
        $firstName = $parts[0] ?: $fullName;
        $coins = (int) ($student->coins_balance ?? 0);

        return strtr((string) $template, [
            '{name}' => $fullName,
            '{first_name}' => $firstName,
            '{coins}' => (string) $coins,
        ]);
    }
}
