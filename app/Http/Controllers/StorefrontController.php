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

        $departments = \App\Support\AcademicCatalog::departments();
        $coursesByDepartment = $this->groupCoursesByDepartment($featuredCourses, $departments);

        return view('pages.storefront.index', compact(
            'categories',
            'featuredCourses',
            'userEnrolledCourseIds',
            'announcements',
            'faculties',
            'departments',
            'coursesByDepartment'
        ));
    }

    /**
     * Public Course Catalog with Emerald & Gold Department/Program/Search filter widget
     */
    public function courses(Request $request)
    {
        $categoryCode = trim((string) $request->query('category', ''));
        $activeDepartment = trim((string) $request->query('department', ''));
        $activeType = trim((string) $request->query('type', ''));
        $activeSearch = trim((string) ($request->query('search', $request->query('q', ''))));

        $departments = \App\Support\AcademicCatalog::departments();
        $programTypes = \App\Support\AcademicCatalog::programTypes();

        $validDeptSlugs = array_column($departments, 'slug');
        if ($activeDepartment !== '' && !in_array($activeDepartment, $validDeptSlugs, true)) {
            $activeDepartment = '';
        }

        try {
            $courses = MyClass::where('is_published', true)
                ->whereNotNull('slug')
                ->with(['category', 'sections'])
                ->orderBy('name', 'asc')
                ->get();
            $categories = ClassType::whereIn('code', ['QT', 'IS', 'AU', 'WS'])->get();
        } catch (\Throwable $e) {
            $courses = collect();
            $categories = collect();
        }

        $courseFilterMeta = [];
        $initialMatchIds = [];
        foreach ($courses as $course) {
            $meta = \App\Support\AcademicCatalog::resolveCourseMeta($course);
            $courseFilterMeta[$course->id] = $meta;
            if (\App\Support\AcademicCatalog::matchesFilter($course, $meta, $activeDepartment, $activeType, $activeSearch, $categoryCode)) {
                $initialMatchIds[] = $course->id;
            }
        }

        $userEnrolledCourseIds = \Illuminate\Support\Facades\Auth::check()
            ? \App\Models\Enrollment::where('student_id', \Illuminate\Support\Facades\Auth::id())->pluck('my_class_id')->toArray()
            : [];

        return view('pages.storefront.courses', compact(
            'courses',
            'categories',
            'categoryCode',
            'departments',
            'programTypes',
            'activeDepartment',
            'activeType',
            'activeSearch',
            'courseFilterMeta',
            'initialMatchIds',
            'userEnrolledCourseIds'
        ));
    }

    /**
     * Dedicated 7 Academic Departments Showcase & Program Breakdown Page
     */
    public function departments(Request $request, $slug = null)
    {
        $departments = \App\Support\AcademicCatalog::departments();
        $selectedSlug = trim((string) ($slug ?: $request->query('department', '')));
        $validSlugs = array_column($departments, 'slug');
        if ($selectedSlug !== '' && !in_array($selectedSlug, $validSlugs, true)) {
            $selectedSlug = '';
        }

        try {
            $publishedCourses = MyClass::where('is_published', true)
                ->whereNotNull('slug')
                ->with(['category', 'sections'])
                ->orderBy('name', 'asc')
                ->get();
        } catch (\Throwable $e) {
            $publishedCourses = collect();
        }

        $coursesByDepartment = $this->groupCoursesByDepartment($publishedCourses, $departments);

        return view('pages.storefront.departments', compact('departments', 'selectedSlug', 'coursesByDepartment'));
    }

    /**
     * Group published courses by their mapped Academic Department slugs.
     */
    private function groupCoursesByDepartment($courses, array $departments): array
    {
        $grouped = [];
        foreach ($departments as $dept) {
            $grouped[$dept['slug']] = [];
        }
        foreach ($courses as $course) {
            $meta = \App\Support\AcademicCatalog::resolveCourseMeta($course);
            foreach ($meta['departments'] as $deptSlug) {
                if (isset($grouped[$deptSlug])) {
                    $grouped[$deptSlug][] = $course;
                }
            }
        }
        return $grouped;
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
        $marksheetData = [
            'showMarksheet' => false,
            'showReportCard' => false,
            'parentName' => 'Not Specified',
            'studentAddress' => 'Not Specified',
            'studentCode' => '',
            'studentPhotoBase64' => '',
            'marksheetRows' => [],
            'totalMaxMarks' => 0,
            'totalObtainedMarks' => 0,
            'overallPercentage' => 0,
            'overallGrade' => 'N/A',
            'resultStatus' => 'Awaiting Grades',
            'reportCard' => [],
        ];

        if ($verifyCode !== '') {
            try {
                $enrollment = Enrollment::where('order_id', $verifyCode)
                    ->orWhere('id', Qs::decodeHash($verifyCode) ?: 0)
                    ->with(['student', 'course.category', 'batch'])
                    ->first();

                if ($enrollment) {
                    $marksheetData = $this->buildMarksheetData($enrollment, false);
                }
            } catch (\Throwable $e) {
                $enrollment = null;
            }
        }

        return view('pages.storefront.verify_certificate', compact('verifyCode', 'enrollment', 'marksheetData'));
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

        $marksheetData = $this->buildMarksheetData($enrollment, true);
        $showMarksheet = $marksheetData['showMarksheet'];
        $showReportCard = $marksheetData['showReportCard'];
        $reportCard = $marksheetData['reportCard'];
        $parentName = $marksheetData['parentName'];
        $studentAddress = $marksheetData['studentAddress'];
        $studentCode = $marksheetData['studentCode'];
        $studentPhotoBase64 = $marksheetData['studentPhotoBase64'];
        $marksheetRows = $marksheetData['marksheetRows'];
        $totalMaxMarks = $marksheetData['totalMaxMarks'];
        $totalObtainedMarks = $marksheetData['totalObtainedMarks'];
        $overallPercentage = $marksheetData['overallPercentage'];
        $overallGrade = $marksheetData['overallGrade'];
        $resultStatus = $marksheetData['resultStatus'];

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
                'sealBase64',
                'showMarksheet',
                'showReportCard',
                'reportCard',
                'parentName',
                'studentAddress',
                'studentCode',
                'studentPhotoBase64',
                'marksheetRows',
                'totalMaxMarks',
                'totalObtainedMarks',
                'overallPercentage',
                'overallGrade',
                'resultStatus'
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
            if (\App\Helpers\Qs::hasTable('digital_products')) {
                $baseQuery = \App\Models\DigitalProduct::query();
                if (\App\Helpers\Qs::hasTable('digital_product_purchases')) {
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

            if ($user && \App\Helpers\Qs::hasTable('digital_product_purchases')) {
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
            if (\App\Helpers\Qs::hasTable('test_series')) {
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

    /**
     * Build structured marksheet data (Page 2 + verification transcript).
     */
    private function buildMarksheetData(Enrollment $enrollment, bool $includePhotoBase64 = false): array
    {
        $student = $enrollment->student;
        // Result Card & Report Card require >= 6 months course duration AND enabled toggle
        $showMarksheet = (bool) ($enrollment->course && $enrollment->course->isAcademicCardsEnabled());
        $showReportCard = $showMarksheet;
        $parentName = 'Not Specified';
        $studentAddress = 'Not Specified';
        $studentCode = 'STU-' . str_pad((string) ($enrollment->student_id ?: 1), 4, '0', STR_PAD_LEFT);
        $studentPhotoBase64 = '';
        $marksheetRows = [];
        $totalMaxMarks = 0;
        $totalObtainedMarks = 0;
        $overallPercentage = 0;
        $overallGrade = 'N/A';
        $resultStatus = 'Awaiting Grades';
        $reportCard = [];

        if ($showMarksheet) {
            if ($student) {
                $parentName = !empty($student->parent_name) ? $student->parent_name : 'Not Specified';
                $studentAddress = !empty($student->address) ? $student->address : 'Not Specified';
                $studentCode = !empty($student->code) ? $student->code : $studentCode;
                if ($includePhotoBase64) {
                    $studentPhotoBase64 = $this->resolveStudentPhotoBase64($student);
                }
            }

            $savedMarks = is_array($enrollment->marksheet_marks) ? $enrollment->marksheet_marks : [];
            if (!empty($savedMarks)) {
                foreach ($savedMarks as $row) {
                    $subjectName = trim((string) ($row['subject'] ?? ''));
                    if ($subjectName === '') {
                        continue;
                    }
                    $maxM = max(1, (float) ($row['max_marks'] ?? 100));
                    $obtM = max(0, (float) ($row['obtained_marks'] ?? 0));
                    $pct = isset($row['percentage']) ? (float) $row['percentage'] : round(($obtM / $maxM) * 100, 1);
                    $grade = !empty($row['grade']) ? (string) $row['grade'] : $this->resolveMarksheetGrade($pct);
                    $marksheetRows[] = [
                        'subject' => $subjectName,
                        'max_marks' => $maxM,
                        'obtained_marks' => $obtM,
                        'percentage' => $pct,
                        'grade' => $grade,
                    ];
                    $totalMaxMarks += $maxM;
                    $totalObtainedMarks += $obtM;
                }
            } elseif ($enrollment->student_id && $enrollment->my_class_id) {
                $dbMarks = \App\Models\Mark::with(['subject', 'grade'])
                    ->where('student_id', $enrollment->student_id)
                    ->where('my_class_id', $enrollment->my_class_id)
                    ->get();
                foreach ($dbMarks as $m) {
                    $subjectName = $m->subject ? $m->subject->name : 'Course Module';
                    $obtM = is_numeric($m->exm) ? (float) $m->exm : (is_numeric($m->cum) ? (float) $m->cum : (float) ($m->tca ?? 0));
                    $maxM = 100.0;
                    $pct = round(($obtM / $maxM) * 100, 1);
                    $grade = $m->grade ? $m->grade->name : $this->resolveMarksheetGrade($pct);
                    $marksheetRows[] = [
                        'subject' => $subjectName,
                        'max_marks' => $maxM,
                        'obtained_marks' => $obtM,
                        'percentage' => $pct,
                        'grade' => $grade,
                    ];
                    $totalMaxMarks += $maxM;
                    $totalObtainedMarks += $obtM;
                }
            }

            if ($totalMaxMarks > 0) {
                $overallPercentage = round(($totalObtainedMarks / $totalMaxMarks) * 100, 1);
                $overallGrade = $this->resolveMarksheetGrade($overallPercentage);
                if ($overallPercentage >= 75) {
                    $resultStatus = 'Passed with Distinction';
                } elseif ($overallPercentage >= 40) {
                    $resultStatus = 'Passed';
                } else {
                    $resultStatus = 'Needs Improvement';
                }
            }

            $rawRc = is_array($enrollment->report_card_data) ? $enrollment->report_card_data : [];
            $defaultAcademicRating = $overallPercentage >= 85
                ? 'Outstanding (Distinction)'
                : ($overallPercentage >= 70
                    ? 'Very Good'
                    : ($overallPercentage >= 50 ? 'Good Standing' : ($totalMaxMarks > 0 ? 'Satisfactory' : 'In Progress')));
            $defaultTeacherRemark = $totalMaxMarks > 0
                ? 'Demonstrated commendable dedication, sincere Adab, and consistent participation throughout the coursework and live Halqa evaluations.'
                : 'Enrolled in active academic evaluation; final faculty evaluation comments will update upon term assessment completion.';
            $defaultDeanRemark = 'Promoted & certified by the Academic Council of AL-TAQWA Institute of Islamic Studies (Taleem, Tarbiyah & Tazkiyah).';

            $reportCard = [
                'attendance_pct' => isset($rawRc['attendance_pct']) && is_numeric($rawRc['attendance_pct']) ? round((float) $rawRc['attendance_pct'], 1) : 92.0,
                'classes_attended' => !empty($rawRc['classes_attended']) ? (string) $rawRc['classes_attended'] : 'Regular Halqa Attendance',
                'assignments_grade' => !empty($rawRc['assignments_grade']) ? (string) $rawRc['assignments_grade'] : ($overallGrade !== 'N/A' ? $overallGrade . ' (Consistent)' : 'Very Good'),
                'punctuality_rating' => !empty($rawRc['punctuality_rating']) ? (string) $rawRc['punctuality_rating'] : 'Excellent',
                'conduct_rating' => !empty($rawRc['conduct_rating']) ? (string) $rawRc['conduct_rating'] : 'Exemplary Adab & Akhlaq',
                'participation_rating' => !empty($rawRc['participation_rating']) ? (string) $rawRc['participation_rating'] : 'Active & Engaged',
                'academic_rating' => $defaultAcademicRating,
                'teacher_remarks' => !empty($rawRc['teacher_remarks']) ? (string) $rawRc['teacher_remarks'] : $defaultTeacherRemark,
                'dean_remarks' => !empty($rawRc['dean_remarks']) ? (string) $rawRc['dean_remarks'] : $defaultDeanRemark,
            ];
        }

        return compact(
            'showMarksheet',
            'showReportCard',
            'reportCard',
            'parentName',
            'studentAddress',
            'studentCode',
            'studentPhotoBase64',
            'marksheetRows',
            'totalMaxMarks',
            'totalObtainedMarks',
            'overallPercentage',
            'overallGrade',
            'resultStatus'
        );
    }

    /**
     * Resolve student photo as base64 data URI for Dompdf without failing on missing/remote assets.
     */
    private function resolveStudentPhotoBase64($student): string
    {
        try {
            $rawPhoto = (string) ($student->getRawOriginal('photo') ?? '');
            $accessorPhoto = (string) ($student->photo ?? '');

            if (strpos($rawPhoto, 'data:image/') === 0) {
                return $rawPhoto;
            }

            $rel = ltrim((string) (parse_url($rawPhoto ?: $accessorPhoto, PHP_URL_PATH) ?: ''), '/');
            if ($rel !== '') {
                foreach ([public_path($rel), base_path('public/' . $rel)] as $candidate) {
                    if ($candidate && is_file($candidate)) {
                        $bytes = @file_get_contents($candidate);
                        if ($bytes !== false && $bytes !== '') {
                            $info = @getimagesizefromstring($bytes);
                            $mime = ($info && !empty($info['mime'])) ? $info['mime'] : 'image/png';
                            return 'data:' . $mime . ';base64,' . base64_encode($bytes);
                        }
                    }
                }
            }

            $remote = preg_match('#^https?://#i', $rawPhoto) ? $rawPhoto : (preg_match('#^https?://#i', $accessorPhoto) ? $accessorPhoto : '');
            if ($remote !== '') {
                $ctx = stream_context_create([
                    'http' => ['timeout' => 2],
                    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
                ]);
                $bytes = @file_get_contents($remote, false, $ctx);
                if ($bytes !== false && $bytes !== '') {
                    $info = @getimagesizefromstring($bytes);
                    if ($info && !empty($info['mime'])) {
                        return 'data:' . $info['mime'] . ';base64,' . base64_encode($bytes);
                    }
                }
            }

            foreach ([public_path('global_assets/images/user.png'), base_path('public/global_assets/images/user.png')] as $fallback) {
                if (is_file($fallback)) {
                    $bytes = @file_get_contents($fallback);
                    if ($bytes !== false && $bytes !== '') {
                        return 'data:image/png;base64,' . base64_encode($bytes);
                    }
                }
            }
        } catch (\Throwable $e) {
            return '';
        }

        return '';
    }

    /**
     * Resolve letter grade from marks percentage.
     */
    private function resolveMarksheetGrade(float $pct): string
    {
        if ($pct >= 90) return 'A+';
        if ($pct >= 80) return 'A';
        if ($pct >= 70) return 'B+';
        if ($pct >= 60) return 'B';
        if ($pct >= 50) return 'C';
        if ($pct >= 40) return 'D';
        return 'F';
    }
}
