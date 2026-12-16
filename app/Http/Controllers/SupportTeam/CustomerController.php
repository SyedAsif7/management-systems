<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\AiLead;
use App\Models\Enquiry;
use App\Models\MyClass;
use App\Rules\ValidEmail;
use App\Rules\ValidPhone;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Enquiries Records Table View
     */
    public function enquiries(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Enquiry::with('user')->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $enquiries = $query->paginate($perPage)->appends($request->query());
        $counts = [
            'all' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'contacted' => Enquiry::where('status', 'contacted')->count(),
            'resolved' => Enquiry::where('status', 'resolved')->count(),
        ];

        return view('pages.support_team.customers.enquiries', compact('enquiries', 'counts', 'search', 'status', 'perPage'));
    }

    /**
     * Update Enquiry Status
     */
    public function updateEnquiryStatus(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $status = $request->input('status', 'resolved');

        $enquiry->update(['status' => $status]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "Enquiry marked as {$status}!"]);
        }

        return back()->with('flash_success', "Enquiry status updated to {$status} successfully.");
    }

    /**
     * Delete Enquiry Record
     */
    public function deleteEnquiry($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        return back()->with('flash_success', 'Enquiry record deleted successfully.');
    }

    /**
     * AI Lead Records Table View
     */
    public function aiLeads(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $status = $request->input('status');
        $source = $request->input('source');

        $query = AiLead::with(['my_class', 'converted_user'])->orderBy('last_activity', 'desc')->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('course_name', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($source && $source !== 'all') {
            $query->where('source', $source);
        }

        $leads = $query->paginate($perPage)->appends($request->query());
        $courses = MyClass::where('is_published', true)->get();

        $counts = [
            'all' => AiLead::count(),
            'new' => AiLead::where('status', 'new')->count(),
            'contacted' => AiLead::where('status', 'contacted')->count(),
            'converted' => AiLead::where('status', 'converted')->count(),
            'cold' => AiLead::where('status', 'cold')->count(),
        ];

        return view('pages.support_team.customers.ai_leads', compact('leads', 'counts', 'courses', 'search', 'status', 'source', 'perPage'));
    }

    /**
     * Update AI Lead Status
     */
    public function updateLeadStatus(Request $request, $id)
    {
        $lead = AiLead::findOrFail($id);
        $status = $request->input('status', 'contacted');

        $lead->update([
            'status' => $status,
            'notes' => $request->input('notes', $lead->notes),
            'last_activity' => Carbon::now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "Lead marked as {$status}!"]);
        }

        return back()->with('flash_success', "AI Lead status updated to {$status}.");
    }

    /**
     * Convert AI Lead to Registered Learner Account
     */
    public function convertLeadToLearner(Request $request, $id)
    {
        $lead = AiLead::findOrFail($id);

        if ($lead->email && User::where('email', $lead->email)->exists()) {
            $user = User::where('email', $lead->email)->first();
            $lead->update(['status' => 'converted', 'converted_user_id' => $user->id]);
            return back()->with('flash_success', "Lead was already a registered learner ({$user->name}). Marked as Converted!");
        }

        $email = $lead->email ?: 'learner_' . Str::random(6) . '@altaqwauniversity.com';
        $baseUsername = Str::slug(explode('@', $email)[0]) ?: 'student';
        $username = $baseUsername . rand(10, 99);
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . rand(100, 999);
        }
        $name = $lead->name ?: 'Prospective Student';
        $phone = $lead->phone;

        $user = User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'code' => strtoupper(substr(md5(uniqid('', true)), 0, 7)),
            'phone' => $phone,
            'user_type' => 'student',
            'password' => Hash::make('Taqwa@2026'),
            'email_verified_at' => Carbon::now(),
            'coins_balance' => 50,
            'is_active' => true,
        ]);

        $lead->update([
            'status' => 'converted',
            'converted_user_id' => $user->id,
            'last_activity' => Carbon::now(),
        ]);

        return redirect()->route('admin.learners.show', $user->id)
            ->with('flash_success', "AI Lead successfully converted into Student Account! Default Password: Taqwa@2026");
    }

    /**
     * Delete AI Lead
     */
    public function deleteLead($id)
    {
        $lead = AiLead::findOrFail($id);
        $lead->delete();

        return back()->with('flash_success', 'AI Lead record deleted successfully.');
    }

    /**
     * Public Frontend Enquiry Capture API
     */
    public function submitPublicEnquiry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => ['required', 'max:255', new ValidEmail()],
            'phone' => ['required', new ValidPhone()],
            'message' => 'required|string|max:4000',
        ]);

        $enquiry = Enquiry::create([
            'name' => trim($data['name']),
            'email' => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'phone' => !empty($data['phone']) ? trim($data['phone']) : null,
            'message' => trim($data['message']),
            'status' => 'new',
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Jazakallahu Khair! Your enquiry has been received. Our academic advisor will contact you shortly.',
        ]);
    }

    /**
     * Public Lead Capture API (AI Assistant / WhatsApp / Checkout Abandoned)
     */
    public function logPublicLead(Request $request)
    {
        $request->validate([
            'email' => ['nullable', 'max:255', new ValidEmail()],
            'phone' => ['nullable', new ValidPhone()],
            'name' => 'nullable|string|max:255',
        ]);

        $email = $request->input('email');
        $phone = $request->input('phone');

        if (!$email && !$phone) {
            return response()->json(['success' => false, 'message' => 'Contact detail required'], 422);
        }

        $lead = AiLead::updateOrCreate(
            ['email' => $email ? strtolower(trim($email)) : null, 'phone' => $phone ? trim($phone) : null],
            [
                'name' => $request->input('name', 'Prospective Visitor'),
                'course_name' => $request->input('course_name'),
                'my_class_id' => $request->input('my_class_id'),
                'source' => $request->input('source', 'ai_assistant'),
                'status' => 'new',
                'notes' => $request->input('notes'),
                'last_activity' => Carbon::now(),
            ]
        );

        return response()->json(['success' => true, 'lead_id' => $lead->id]);
    }
}
