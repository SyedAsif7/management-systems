<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\MyClass;
use App\Services\RazorpayService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Coupons Records List
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Coupon::orderBy('created_at', 'desc');

        if ($search) {
            $query->where('code', 'like', "%{$search}%");
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $coupons = $query->paginate($perPage)->appends($request->query());

        $stats = [
            'total' => Coupon::count(),
            'active' => Coupon::where('status', 'active')->count(),
            'inactive' => Coupon::where('status', 'inactive')->count(),
            'expired' => Coupon::where('status', 'expired')->orWhere('valid_to', '<', Carbon::now())->count(),
        ];

        return view('pages.support_team.coupons.index', compact('coupons', 'stats', 'search', 'status', 'perPage'));
    }

    /**
     * Store new coupon
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'discount' => 'required|numeric|min:0.01',
            'type' => 'required|in:percentage,fixed',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;

        Coupon::create($data);

        return back()->with('flash_success', "Coupon code '{$data['code']}' created successfully!");
    }

    /**
     * Update existing coupon
     */
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'discount' => 'required|numeric|min:0.01',
            'type' => 'required|in:percentage,fixed',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'valid_to' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $coupon->update($data);

        return back()->with('flash_success', "Coupon '{$coupon->code}' updated successfully!");
    }

    /**
     * Toggle Coupon Status (Active / Inactive)
     */
    public function toggleStatus($id)
    {
        $coupon = Coupon::findOrFail($id);
        $newStatus = $coupon->status === 'active' ? 'inactive' : 'active';
        $coupon->update(['status' => $newStatus]);

        return back()->with('flash_success', "Coupon '{$coupon->code}' status changed to {$newStatus}.");
    }

    /**
     * Delete Coupon
     */
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $code = $coupon->code;
        $coupon->delete();

        return back()->with('flash_success', "Coupon '{$code}' deleted successfully.");
    }

    /**
     * Apply Coupon at Storefront Checkout (AJAX endpoint)
     */
    public function applyCheckout(Request $request)
    {
        $code = strtoupper(trim($request->input('code')));
        $slug = $request->input('course_slug');
        $amount = (float)$request->input('amount', 0);

        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Please enter a coupon code.'], 422);
        }

        if ($slug) {
            $course = MyClass::where('slug', $slug)->first();
            if (!$course) {
                return response()->json(['success' => false, 'message' => 'Course not found.'], 404);
            }
            // Always derive course amount from authoritative DB record + billing cycle when course_slug is supplied
            try {
                $plan = app(RazorpayService::class)->computeBillingPlan($course, $request->input('billing_cycle'));
                $amount = (float) $plan['plan_price'];
            } catch (\InvalidArgumentException $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
        }

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid coupon code. Please check and try again.'], 404);
        }

        if (!$coupon->isValidForAmount($amount)) {
            $msg = 'Coupon is expired or inactive.';
            if ($coupon->min_order_amount && $amount < $coupon->min_order_amount) {
                $msg = "Coupon requires a minimum order of ₹{$coupon->min_order_amount}.";
            } elseif ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                $msg = 'Coupon usage limit has been reached.';
            }
            return response()->json(['success' => false, 'message' => $msg], 422);
        }

        $discount = $coupon->calculateDiscount($amount);
        $newTotal = max(0, $amount - $discount);

        return response()->json([
            'success' => true,
            'code' => $coupon->code,
            'discount_type' => $coupon->type,
            'discount_val' => $coupon->discount,
            'discount_amount' => $discount,
            'new_total' => $newTotal,
            'message' => "Coupon '{$coupon->code}' applied successfully! Saved ₹{$discount}.",
        ]);
    }
}
