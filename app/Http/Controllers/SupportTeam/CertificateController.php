<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\CertificateTemplate;
use App\Models\Enrollment;
use App\Models\MyClass;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CertificateController extends Controller
{
    /**
     * Display Certificate Templates and Issued Certificates (Matching Image 9)
     */
    public function index(Request $request)
    {
        $templates = CertificateTemplate::orderBy('id', 'asc')->get();
        $defaultTemplate = $templates->where('is_default', true)->first() ?: $templates->first();

        $search = $request->query('search');
        $perPage = (int) $request->query('per_page', 10);
        $viewMode = $request->query('view', 'grid'); // grid or table

        $query = Enrollment::with(['student', 'course'])
            ->whereIn('status', ['active', 'completed', 'graduated', 'paid']);

        if ($search) {
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhereHas('course', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('order_id', 'like', "%{$search}%");
        }

        $certificates = $query->orderBy('id', 'desc')->paginate($perPage);

        return view('pages.support_team.certificates.index', compact(
            'templates',
            'defaultTemplate',
            'certificates',
            'search',
            'perPage',
            'viewMode'
        ));
    }

    /**
     * Set a template as the default active certificate design
     */
    public function setDefault($id)
    {
        try {
            DB::transaction(function() use ($id) {
                CertificateTemplate::query()->update(['is_default' => false]);
                CertificateTemplate::where('id', $id)->update(['is_default' => true]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Default certificate template successfully updated!'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update template: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Preview Certificate Template in browser
     */
    public function preview($code)
    {
        $template = CertificateTemplate::where('code', $code)->firstOrFail();
        return view('pages.support_team.certificates.preview', compact('template'));
    }
}
