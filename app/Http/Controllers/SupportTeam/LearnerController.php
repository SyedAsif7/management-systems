<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\CoinTransaction;
use App\Models\DigitalProductPurchase;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Models\Payment;
use App\Models\PaymentRecord;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LearnerController extends Controller
{
    /**
     * Learner Records Directory
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $field = $request->input('field', 'name');

        $query = User::where('user_type', 'student')->orderBy('created_at', 'desc');

        if ($search) {
            if ($field === 'email') {
                $query->where('email', 'like', "%{$search}%");
            } elseif ($field === 'phone') {
                $query->where('phone', 'like', "%{$search}%");
            } else {
                $query->where('name', 'like', "%{$search}%");
            }
        }

        $learners = $query->paginate($perPage)->appends($request->query());
        $totalLearners = User::where('user_type', 'student')->count();
        $activeLearners = User::where('user_type', 'student')->where('is_active', true)->count();

        return view('pages.support_team.learners.index', compact('learners', 'totalLearners', 'activeLearners', 'search', 'field', 'perPage'));
    }

    /**
     * Store new learner manually
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $baseUsername = Str::slug(explode('@', $data['email'])[0]) ?: 'student';
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter++;
        }

        $user = User::create([
            'name' => trim($data['name']),
            'username' => $username,
            'email' => strtolower(trim($data['email'])),
            'code' => strtoupper(substr(md5(uniqid('', true)), 0, 7)),
            'phone' => $data['phone'] ? trim($data['phone']) : null,
            'user_type' => 'student',
            'password' => Hash::make($data['password']),
            'email_verified_at' => Carbon::now(),
            'coins_balance' => 50,
            'is_active' => true,
        ]);

        return redirect()->route('admin.learners.show', $user->id)
            ->with('flash_success', "Learner '{$user->name}' created successfully!");
    }

    /**
     * Import learners via CSV bulk upload
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (empty($row) || empty($row[0])) continue;

            $name = trim($row[0]);
            $email = isset($row[1]) ? strtolower(trim($row[1])) : null;
            $phone = isset($row[2]) ? trim($row[2]) : null;
            $password = isset($row[3]) && !empty($row[3]) ? trim($row[3]) : 'Taqwa@2026';

            if (!$email || User::where('email', $email)->exists()) {
                $skipped++;
                continue;
            }

            $baseUsername = Str::slug(explode('@', $email)[0]) ?: 'student';
            $username = $baseUsername . rand(10, 99);
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . rand(100, 999);
            }

            User::create([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'code' => strtoupper(substr(md5(uniqid('', true)), 0, 7)),
                'phone' => $phone,
                'user_type' => 'student',
                'password' => Hash::make($password),
                'email_verified_at' => Carbon::now(),
                'coins_balance' => 50,
                'is_active' => true,
            ]);

            $imported++;
        }

        fclose($handle);

        return back()->with('flash_success', "Import completed: {$imported} learners added, {$skipped} duplicates skipped.");
    }

    /**
     * Download sample CSV template for learner import
     */
    public function sampleCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="altaqwa_learners_sample.csv"',
        ];

        $columns = ['Name', 'Email', 'Phone', 'Password'];
        $sampleData = [
            ['Syed Asif', 'asif@altaqwa.com', '+91 9876543210', 'Taqwa@2026'],
            ['Fatima Zahra', 'fatima@altaqwa.com', '+91 9123456789', 'Taqwa@2026'],
        ];

        $callback = function () use ($columns, $sampleData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export all learners to CSV
     */
    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="altaqwa_learners_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Coins Balance', 'Status', 'Last Login', 'Created At']);

            User::where('user_type', 'student')->chunk(200, function ($users) use ($file) {
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->phone,
                        $user->coins_balance,
                        $user->is_active ? 'Active' : 'Deactivated',
                        $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : 'Never',
                        $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Individual Learner 360° Profile View
     */
    public function show($learner_id)
    {
        $learner = User::with(['enrollments.my_class.class_type', 'coin_transactions'])->findOrFail($learner_id);

        $enrolledCourses = $learner->enrollments;
        $availableCourses = MyClass::where('is_published', true)->orderBy('name', 'asc')->get();

        // Payments & Transactions
        $payments = PaymentRecord::with('payment')
            ->where('student_id', $learner->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Real Digital Products purchased by learner
        $digitalProducts = collect();
        if (Schema::hasTable('digital_product_purchases')) {
            $digitalProducts = DigitalProductPurchase::with('product')
                ->where('user_id', $learner->id)
                ->orderByDesc('purchased_at')
                ->get()
                ->filter(function ($purchase) {
                    return $purchase->product !== null;
                })
                ->map(function ($purchase) {
                    $prod = $purchase->product;
                    return (object) [
                        'title' => $prod->name,
                        'type' => $prod->product_type ?: 'document',
                        'coins_spent' => (int) $purchase->coins_spent,
                        'purchased_at' => $purchase->purchased_at ? $purchase->purchased_at->format('d M Y') : ($purchase->created_at ? $purchase->created_at->format('d M Y') : 'N/A'),
                        'size' => $prod->file_size ? round($prod->file_size / 1024, 1) . ' KB' : ucfirst(str_replace('_', ' ', $prod->product_type ?: 'Digital Item')),
                    ];
                })
                ->values();
        }

        // Referral Data
        $referralCode = strtoupper('TAQWA' . substr(md5($learner->id . $learner->email), 0, 4));
        $referredCount = CoinTransaction::where('user_id', $learner->id)->where('description', 'like', '%referral%')->count();
        $referralCoins = CoinTransaction::where('user_id', $learner->id)->where('description', 'like', '%referral%')->sum('amount');

        return view('pages.support_team.learners.show', compact(
            'learner',
            'enrolledCourses',
            'availableCourses',
            'payments',
            'digitalProducts',
            'referralCode',
            'referredCount',
            'referralCoins'
        ));
    }

    /**
     * Update Learner Basic Info
     */
    public function update(Request $request, $learner_id)
    {
        $learner = User::findOrFail($learner_id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_name' => 'nullable|string|max:150',
            'email' => 'required|email|max:255|unique:users,email,' . $learner->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $learner->update($data);

        return back()->with('flash_success', 'Learner profile updated successfully.');
    }

    /**
     * Toggle Learner Status (Activate / Deactivate)
     */
    public function toggleStatus($learner_id)
    {
        $learner = User::findOrFail($learner_id);
        $newStatus = !$learner->is_active;
        $learner->update(['is_active' => $newStatus]);

        $statusText = $newStatus ? 'activated' : 'deactivated';
        return back()->with('flash_success', "Learner account has been {$statusText}.");
    }

    /**
     * Change Learner Password
     */
    public function changePassword(Request $request, $learner_id)
    {
        $learner = User::findOrFail($learner_id);

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $learner->update(['password' => Hash::make($request->password)]);

        return back()->with('flash_success', 'Password updated successfully for learner.');
    }

    /**
     * Assign Course to Learner
     */
    public function assignCourse(Request $request, $learner_id)
    {
        $learner = User::findOrFail($learner_id);
        $courseId = $request->input('my_class_id');

        $course = MyClass::findOrFail($courseId);

        $existing = Enrollment::where('student_id', $learner->id)->where('my_class_id', $course->id)->first();
        if ($existing) {
            return back()->with('flash_danger', 'Student is already enrolled in this course.');
        }

        Enrollment::create([
            'student_id' => $learner->id,
            'my_class_id' => $course->id,
            'amount_paid' => $course->selling_price ?: 0,
            'fee_type' => $course->fee_type ?: 'one_time',
            'status' => 'active',
            'valid_until' => Carbon::now()->addYear(),
        ]);

        return back()->with('flash_success', "Course '{$course->name}' assigned to learner successfully!");
    }

    /**
     * Delete Learner Record
     */
    public function destroy($learner_id)
    {
        $learner = User::findOrFail($learner_id);
        $name = $learner->name;

        // Cleanup related enrollments & logs
        Enrollment::where('student_id', $learner->id)->delete();
        $learner->delete();

        return redirect()->route('admin.learners.index')
            ->with('flash_success', "Learner '{$name}' deleted successfully.");
    }
}
