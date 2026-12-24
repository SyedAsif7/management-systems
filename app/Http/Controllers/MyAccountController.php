<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Http\Requests\UserChangePass;
use App\Http\Requests\UserUpdate;
use App\Models\BloodGroup;
use App\Models\Enrollment;
use App\Models\LiveSession;
use App\Models\Nationality;
use App\Models\PaymentRecord;
use App\Models\State;
use App\Repositories\UserRepo;
use App\Services\R2StorageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MyAccountController extends Controller
{
    protected $user;

    public function __construct(UserRepo $user)
    {
        $this->user = $user;
    }

    public function edit_profile()
    {
        $user = Auth::user();

        try {
            $relations = [];
            if (Schema::hasTable('nationalities')) $relations[] = 'nationality';
            if (Schema::hasTable('states')) $relations[] = 'state';
            if (Schema::hasTable('lgas')) $relations[] = 'lga';
            if (Schema::hasTable('blood_groups')) $relations[] = 'blood_group';
            if (Schema::hasTable('student_records')) $relations[] = 'student_record';
            if (!empty($relations)) {
                $user->loadMissing($relations);
            }
        } catch (\Throwable $e) {
            // Skip optional relation eager-loading if minimal schema
        }

        $enrollments = collect();
        $courseMaterials = collect();
        $paymentHistory = collect();
        $storeOrders = collect();
        $certificates = collect();
        $nationalities = collect();
        $states = collect();
        $bloodGroups = collect();

        try {
            if (Schema::hasTable('enrollments')) {
                $enrollmentWith = ['course', 'batch', 'section'];
                if (Schema::hasTable('class_types')) {
                    $enrollmentWith[] = 'course.category';
                }
                $enrollments = Enrollment::where('student_id', $user->id)
                    ->with($enrollmentWith)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $certificates = $enrollments->filter(function ($enr) {
                    return $enr->status === 'completed' || !empty($enr->order_id);
                })->values();

                // Course purchase transactions in unified ledger
                foreach ($enrollments as $enr) {
                    $paymentHistory->push((object) [
                        'ref' => $enr->order_id ?: ('ENR-' . $enr->id),
                        'item' => $enr->course ? $enr->course->name : 'Course Enrollment',
                        'category' => ucfirst(str_replace('_', ' ', $enr->fee_type ?: 'one_time')),
                        'amount' => (float) $enr->amount_paid,
                        'status' => ucfirst($enr->status ?: 'active'),
                        'date' => $enr->created_at,
                        'certificate_code' => $enr->order_id,
                    ]);
                }

                // Class notes & active (non-expired 15-day) session recordings from enrolled batches
                $sectionIds = $enrollments->pluck('section_id')->filter()->unique()->values()->toArray();
                if (!empty($sectionIds) && Schema::hasTable('live_sessions')) {
                    LiveSession::pruneExpiredRecordings(LiveSession::RECORDING_RETENTION_DAYS);
                    $courseMaterials = LiveSession::whereIn('section_id', $sectionIds)
                        ->where(function ($q) {
                            $q->whereNotNull('notes_pdf_url')
                                ->orWhereNotNull('recording_url');
                        })
                        ->with(['section.my_class'])
                        ->orderBy('session_date', 'desc')
                        ->take(25)
                        ->get();
                }
            }

            if (Schema::hasTable('payment_records')) {
                $manualRecords = PaymentRecord::where('student_id', $user->id)
                    ->with('payment')
                    ->orderBy('created_at', 'desc')
                    ->get();

                foreach ($manualRecords as $pr) {
                    $paymentHistory->push((object) [
                        'ref' => $pr->ref_no ?: ('INV-' . $pr->id),
                        'item' => $pr->payment ? $pr->payment->title : 'Institute Tuition Invoice',
                        'category' => $pr->paid ? 'Paid Invoice' : 'Balance Due: ₹' . number_format((float) $pr->balance, 2),
                        'amount' => (float) $pr->amt_paid,
                        'status' => $pr->paid ? 'Paid' : 'Partial',
                        'date' => $pr->created_at,
                        'certificate_code' => null,
                    ]);
                }
            }

            $paymentHistory = $paymentHistory->sortByDesc('date')->values();

            // Store orders (only if persistent store order table exists)
            foreach (['store_orders', 'product_orders', 'digital_product_orders'] as $table) {
                if (Schema::hasTable($table)) {
                    $query = DB::table($table);
                    if (Schema::hasColumn($table, 'user_id')) {
                        $query->where('user_id', $user->id);
                    } elseif (Schema::hasColumn($table, 'student_id')) {
                        $query->where('student_id', $user->id);
                    }
                    $storeOrders = $query->orderBy('created_at', 'desc')->get();
                    break;
                }
            }
        } catch (\Throwable $e) {
            Log::warning('MyAccount history query partial failure', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            if (Schema::hasTable('nationalities')) {
                $nationalities = Nationality::orderBy('name')->get();
            }
            if (Schema::hasTable('states')) {
                $states = State::orderBy('name')->get();
            }
            if (Schema::hasTable('blood_groups')) {
                $bloodGroups = BloodGroup::orderBy('name')->get();
            }
        } catch (\Throwable $e) {
            // Optional reference tables may be empty/absent in minimal setups
        }

        return view('pages.support_team.my_account', [
            'my' => $user,
            'enrollments' => $enrollments,
            'courseMaterials' => $courseMaterials,
            'paymentHistory' => $paymentHistory,
            'storeOrders' => $storeOrders,
            'certificates' => $certificates,
            'nationalities' => $nationalities,
            'states' => $states,
            'bloodGroups' => $bloodGroups,
        ]);
    }

    public function update_profile(UserUpdate $req)
    {
        $user = Auth::user();

        $fields = ['name', 'parent_name', 'email', 'phone', 'phone2', 'gender', 'dob', 'address', 'nal_id', 'state_id', 'bg_id'];
        $d = [];
        foreach ($fields as $field) {
            if ($req->has($field)) {
                $val = $req->input($field);
                $d[$field] = is_string($val) ? trim($val) : $val;
                if ($d[$field] === '') {
                    $d[$field] = null;
                }
            }
        }

        // Preserve non-nullable name if omitted
        if (empty($d['name'])) {
            $d['name'] = $user->name;
        }

        if ($req->filled('username')) {
            $d['username'] = trim($req->input('username'));
        }

        $photoNotice = null;
        if ($req->hasFile('photo')) {
            $photo = $req->file('photo');
            $ext = strtolower($photo->getClientOriginalExtension() ?: 'jpg');
            $filename = sprintf('profile_%d_%s.%s', $user->id, Str::random(10), $ext);

            $r2 = app(R2StorageService::class);
            if ($r2->isConfigured()) {
                $r2Key = 'profiles/' . $filename;
                if ($r2->putUploadedFile($photo, $r2Key)) {
                    $d['photo'] = $r2->publicAssetUrl($r2Key);
                } else {
                    $dataUri = $this->encodeAvatarDataUri($photo->getRealPath());
                    if ($dataUri) {
                        $this->ensurePhotoColumnCapacity();
                        $d['photo'] = $dataUri;
                    } else {
                        $photoNotice = 'Profile details saved, but the photo could not be uploaded to Cloudflare R2.';
                    }
                }
            } elseif (config('filesystems.default') === 's3') {
                try {
                    $storedPath = $photo->storeAs('uploads/profiles', $filename, 's3');
                    $d['photo'] = Storage::disk('s3')->url($storedPath);
                } catch (\Throwable $e) {
                    Log::error('Profile photo S3 upload failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
                    $dataUri = $this->encodeAvatarDataUri($photo->getRealPath());
                    if ($dataUri) {
                        $this->ensurePhotoColumnCapacity();
                        $d['photo'] = $dataUri;
                    } else {
                        $photoNotice = 'Profile details saved, but the photo could not be uploaded to object storage.';
                    }
                }
            } else {
                $targetDir = public_path('uploads/profiles');
                $isServerless = !empty($_SERVER['VERCEL']) || !empty(getenv('VERCEL'));
                try {
                    if (!$isServerless && !is_dir($targetDir)) {
                        @mkdir($targetDir, 0755, true);
                    }

                    if (!$isServerless && is_dir($targetDir) && is_writable($targetDir)) {
                        $photo->move($targetDir, $filename);
                        $d['photo'] = 'uploads/profiles/' . $filename;
                    } else {
                        $dataUri = $this->encodeAvatarDataUri($photo->getRealPath());
                        if ($dataUri) {
                            $this->ensurePhotoColumnCapacity();
                            $d['photo'] = $dataUri;
                        } else {
                            Log::warning('Profile photo upload skipped: public directory not writable and GD resize unavailable.', [
                                'user_id' => $user->id,
                            ]);
                            $photoNotice = 'Profile details saved, but the uploaded image format could not be processed.';
                        }
                    }
                } catch (\Throwable $e) {
                    Log::error('Profile photo upload failed', ['user_id' => $user->id, 'error' => $e->getMessage()]);
                    $dataUri = $this->encodeAvatarDataUri($photo->getRealPath());
                    if ($dataUri) {
                        $this->ensurePhotoColumnCapacity();
                        $d['photo'] = $dataUri;
                    } else {
                        $photoNotice = 'Profile details saved, but photo upload failed: ' . $e->getMessage();
                    }
                }
            }
        }

        $this->user->update($user->id, $d);

        $firstName = explode(' ', trim($user->name ?: 'Learner'))[0];
        $redirect = back()->with('flash_success', "Saved, {$firstName}! Your account profile details have been updated.");
        if ($photoNotice) {
            $redirect->with('flash_info', $photoNotice);
        }

        return $redirect;
    }

    /**
     * Resize & compress an uploaded profile image into a small base64 JPEG data URI
     * so profile photos persist in MySQL across read-only serverless deployments (Vercel).
     */
    protected function encodeAvatarDataUri(?string $path): ?string
    {
        if (!$path || !is_readable($path) || !function_exists('imagecreatefromstring')) {
            return null;
        }

        $raw = @file_get_contents($path);
        if ($raw === false) {
            return null;
        }

        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= 0 || $h <= 0) {
            imagedestroy($src);
            return null;
        }

        $size = 240;
        $dst = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        $minSide = min($w, $h);
        $srcX = (int) (($w - $minSide) / 2);
        $srcY = (int) (($h - $minSide) / 2);

        imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $size, $size, $minSide, $minSide);
        imagedestroy($src);

        ob_start();
        imagejpeg($dst, null, 82);
        $jpeg = ob_get_clean();
        imagedestroy($dst);

        if (!$jpeg) {
            return null;
        }

        return 'data:image/jpeg;base64,' . base64_encode($jpeg);
    }

    /**
     * Ensure MySQL `users.photo` column can store Data-URI avatars on serverless hosts.
     */
    protected function ensurePhotoColumnCapacity(): void
    {
        try {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE `users` MODIFY `photo` MEDIUMTEXT NULL');
            }
        } catch (\Throwable $e) {
            // Safe fallback if already altered or lacking DDL privilege
        }
    }

    public function change_pass(UserChangePass $req)
    {
        $user = Auth::user();
        $firstName = explode(' ', trim($user->name ?: 'Learner'))[0];
        $user_id = $user->id;
        $my_pass = $user->password;
        $old_pass = $req->current_password;
        $new_pass = $req->password;

        if (password_verify($old_pass, $my_pass)) {
            $data['password'] = Hash::make($new_pass);
            $this->user->update($user_id, $data);
            return back()->with('flash_success', "Saved, {$firstName}! Your password has been changed securely.");
        }

        return back()->with('flash_danger', "Not Saved, {$firstName}! Your current password did not match.");
    }
}
