<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Models\ClassType;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\Repositories\MyClassRepo;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    protected $my_class;

    public function __construct(MyClassRepo $my_class)
    {
        $this->my_class = $my_class;
    }

    /**
     * Public Homepage / Landing page
     */
    public function index()
    {
        try {
            $categories = ClassType::whereIn('code', ['QT', 'IS', 'AU', 'WS'])
                ->with(['my_classes' => function ($q) {
                    $q->where('is_published', true)->whereNotNull('slug');
                }])
                ->get();
        } catch (\Throwable $e) {
            $categories = collect();
        }

        try {
            $featuredCourses = MyClass::where('is_published', true)
                ->whereNotNull('slug')
                ->with(['category', 'sections'])
                ->orderBy('name', 'asc')
                ->get();
        } catch (\Throwable $e) {
            $featuredCourses = collect();
        }

        $userEnrolledCourseIds = \Illuminate\Support\Facades\Auth::check()
            ? Enrollment::where('student_id', \Illuminate\Support\Facades\Auth::id())->pluck('my_class_id')->toArray()
            : [];

        try {
            $announcements = \Illuminate\Support\Facades\Schema::hasTable('announcements')
                ? \App\Models\Announcement::active()->get()
                : collect();
        } catch (\Throwable $e) {
            $announcements = collect();
        }

        try {
            $faculties = \Illuminate\Support\Facades\Schema::hasTable('faculties')
                ? \App\Models\Faculty::where('is_active', true)->with('courses')->orderBy('order')->get()
                : collect();
        } catch (\Throwable $e) {
            $faculties = collect();
        }

        return view('pages.storefront.index', compact('categories', 'featuredCourses', 'userEnrolledCourseIds', 'announcements', 'faculties'));
    }

    /**
     * Public Course Catalog with category filter
     */
    public function courses(Request $request)
    {
        $categoryCode = $request->query('category');
        try {
            $query = MyClass::where('is_published', true)->whereNotNull('slug')->with(['category', 'sections']);

            if ($categoryCode) {
                $cat = ClassType::where('code', $categoryCode)->first();
                if ($cat) {
                    $query->where('class_type_id', $cat->id);
                }
            }

            $courses = $query->orderBy('name', 'asc')->get();
            $categories = ClassType::whereIn('code', ['QT', 'IS', 'AU', 'WS'])->get();
        } catch (\Throwable $e) {
            $courses = collect();
            $categories = collect();
        }

        $userEnrolledCourseIds = \Illuminate\Support\Facades\Auth::check()
            ? \App\Models\Enrollment::where('student_id', \Illuminate\Support\Facades\Auth::id())->pluck('my_class_id')->toArray()
            : [];

        return view('pages.storefront.courses', compact('courses', 'categories', 'categoryCode', 'userEnrolledCourseIds'));
    }

    /**
     * Single Course Detail Page
     */
    public function courseDetail($slug)
    {
        try {
            $course = MyClass::where('slug', $slug)
                ->with(['category', 'sections.teacher', 'faculties'])
                ->firstOrFail();

            $relatedCourses = MyClass::where('class_type_id', $course->class_type_id)
                ->where('id', '<>', $course->id)
                ->where('is_published', true)
                ->take(3)
                ->get();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('courseDetail error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            abort(404, 'Course not found.');
        }

        $isEnrolled = \Illuminate\Support\Facades\Auth::check()
            ? \App\Models\Enrollment::where('student_id', \Illuminate\Support\Facades\Auth::id())
                ->where('my_class_id', $course->id)
                ->exists()
            : false;

        return view('pages.storefront.course_detail', compact('course', 'relatedCourses', 'isEnrolled'));
    }

    /**
     * Public Certificate Verification
     */
    public function verifyCertificate(Request $request, $code = null)
    {
        $verifyCode = trim((string) ($code ?: $request->query('code')));
        $enrollment = null;

        if ($verifyCode !== '') {
            try {
                $enrollment = Enrollment::where('order_id', $verifyCode)
                    ->orWhere('id', Qs::decodeHash($verifyCode) ?: 0)
                    ->with(['student', 'course.category', 'batch'])
                    ->first();
            } catch (\Throwable $e) {
                $enrollment = null;
            }
        }

        return view('pages.storefront.verify_certificate', compact('verifyCode', 'enrollment'));
    }

    /**
     * Download Official High-Res Sanad Certificate PDF
     */
    public function downloadCertificate(Request $request, $code)
    {
        $enrollment = Enrollment::where('order_id', $code)
            ->orWhere('id', Qs::decodeHash($code) ?: 0)
            ->with(['student', 'course.category', 'batch'])
            ->firstOrFail();

        $logoPath = file_exists(public_path('assets/images/altaqwa-logo.png'))
            ? public_path('assets/images/altaqwa-logo.png')
            : base_path('public/assets/images/altaqwa-logo.png');
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';

        $sealPath = file_exists(public_path('assets/images/altaqwa-seal.png'))
            ? public_path('assets/images/altaqwa-seal.png')
            : base_path('public/assets/images/altaqwa-seal.png');
        $sealBase64 = file_exists($sealPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($sealPath)) : '';

        $certCode = $enrollment->order_id ?: ('ALT-' . str_pad($enrollment->id, 4, '0', STR_PAD_LEFT));
        $issueDate = $enrollment->completed_at ? $enrollment->completed_at->format('F d, Y') : ($enrollment->updated_at ? $enrollment->updated_at->format('F d, Y') : date('F d, Y'));

        $studentName = $enrollment->student ? $enrollment->student->name : 'Syed Asif';
        $rawCourseName = $enrollment->course ? $enrollment->course->name : 'Seerat-un-Nabi Program';
        $courseName = str_replace(["\u{FDFA}", 'ﷺ'], '(PBUH)', $rawCourseName);
        $courseName = preg_replace('/\s+/', ' ', trim($courseName));

        $categoryName = ($enrollment->course && $enrollment->course->category) ? $enrollment->course->category->name : 'Faculty of Islamic Sciences';
        $duration = $enrollment->course ? ($enrollment->course->duration_label ?: '6 Months') : '6 Months';
        $cohort = $enrollment->batch ? $enrollment->batch->name : 'General Community Batch';

        $oldErrorReporting = error_reporting(0);
        $prevHandler = set_error_handler(function ($errno, $errstr) {
            if ($errno & (E_DEPRECATED | E_USER_DEPRECATED | E_NOTICE | E_USER_NOTICE)) {
                return true;
            }
            return false;
        });
        try {
            $pdf = \PDF::loadView('pages.certificates.sanad_pdf', compact(
                'enrollment',
                'certCode',
                'issueDate',
                'studentName',
                'courseName',
                'categoryName',
                'duration',
                'cohort',
                'logoBase64',
                'sealBase64'
            ));
            $pdf->setPaper('a4', 'landscape');

            $pdfOutput = $pdf->output();
        } finally {
            if ($prevHandler !== null) {
                restore_error_handler();
            }
            error_reporting($oldErrorReporting);
        }

        $fileName = 'AL-TAQWA_Sanad_' . preg_replace('/[^A-Za-z0-9_-]/', '', $certCode) . '.pdf';

        return response($pdfOutput, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Length' => strlen($pdfOutput),
        ]);
    }

    /**
     * Store page (Complete Multi-Type Store + Admin Digital Products Studio)
     */
    public function store(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $sortBy = $request->query('sort');
        $typeFilter = $request->query('type', 'all');
        $validTypes = array_keys(\App\Models\DigitalProduct::PRODUCT_TYPES);
        if ($typeFilter !== 'all' && !in_array($typeFilter, $validTypes, true)) {
            $typeFilter = 'all';
        }

        $user = \Illuminate\Support\Facades\Auth::user();
        $isStaff = $user && in_array($user->user_type, ['admin', 'super_admin', 'teacher']);

        $defaultTab = $isStaff ? 'manage' : 'all';
        $tab = $request->query('tab', $defaultTab);
        $allowedTabs = $isStaff ? ['manage', 'create', 'all', 'unlocked'] : ['all', 'unlocked'];
        if (!in_array($tab, $allowedTabs, true)) {
            $tab = $defaultTab;
        }

        $perPage = (int) $request->query('per_page', 12);
        if (!in_array($perPage, [12, 24, 50], true)) {
            $perPage = 12;
        }

        $userCoins = $user ? \App\Services\CoinService::getBalance($user) : 0;
        $products = collect();
        $manageProducts = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        $purchasedIds = [];

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('digital_products')) {
                $baseQuery = \App\Models\DigitalProduct::query();
                if (\Illuminate\Support\Facades\Schema::hasTable('digital_product_purchases')) {
                    $baseQuery->withCount('purchases');
                }

                // Storefront catalog query (only published active items for browsing)
                $storeQuery = clone $baseQuery;
                $storeQuery->where('is_active', true);

                if ($typeFilter !== 'all' && \Illuminate\Support\Facades\Schema::hasColumn('digital_products', 'product_type')) {
                    $storeQuery->where('product_type', $typeFilter);
                }

                if ($search !== '') {
                    $storeQuery->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('description', 'like', "%{$search}%")
                          ->orWhere('category', 'like', "%{$search}%");
                    });
                }

                if ($sortBy === 'price_low') {
                    $storeQuery->orderBy('coin_price', 'asc');
                } elseif ($sortBy === 'price_high') {
                    $storeQuery->orderBy('coin_price', 'desc');
                } else {
                    $storeQuery->orderBy('id', 'desc');
                }

                $products = $storeQuery->get();

                if ($isStaff) {
                    $manageQuery = clone $baseQuery;
                    if ($search !== '') {
                        $manageQuery->where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                              ->orWhere('category', 'like', "%{$search}%");
                        });
                    }
                    $manageProducts = $manageQuery->orderBy('id', 'desc')->paginate($perPage)->appends($request->query());
                }
            }

            if ($user && \Illuminate\Support\Facades\Schema::hasTable('digital_product_purchases')) {
                $purchasedIds = \App\Models\DigitalProductPurchase::where('user_id', $user->id)
                    ->pluck('digital_product_id')
                    ->map(function ($v) { return (int) $v; })
                    ->all();
            }
        } catch (\Throwable $e) {
            $products = collect();
        }

        $unlockedProducts = $products->filter(function ($p) use ($purchasedIds) {
            return in_array((int) $p->id, $purchasedIds, true);
        })->values();

        return view('pages.storefront.store', [
            'products' => $products,
            'manageProducts' => $manageProducts,
            'unlockedProducts' => $unlockedProducts,
            'purchasedIds' => $purchasedIds,
            'userCoins' => $userCoins,
            'isStaff' => $isStaff,
            'search' => $search,
            'sortBy' => $sortBy,
            'typeFilter' => $typeFilter,
            'activeTab' => $tab,
            'perPage' => $perPage,
        ]);
    }

    /**
     * Test Series List page - Matching Image 3
     */
    public function testSeries(Request $request)
    {
        $search = $request->query('search');
        $testSeries = collect();

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('test_series')) {
                $query = \App\Models\TestSeries::where('is_active', true);

                if ($search) {
                    $query->where('title', 'like', "%{$search}%");
                }

                $testSeries = $query->orderBy('id', 'desc')->get();
            }
        } catch (\Throwable $e) {
            $testSeries = collect();
        }

        return view('pages.storefront.test_series', compact('testSeries', 'search'));
    }
}
