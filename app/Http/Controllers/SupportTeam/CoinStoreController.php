<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\DigitalProductPurchase;
use App\Services\CoinService;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CoinStoreController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isStaff = in_array($user->user_type, ['admin', 'super_admin', 'teacher']);
        $search = trim((string) $request->query('search', ''));
        $tab = $request->query('tab', 'all');
        if (!in_array($tab, ['all', 'unlocked'])) {
            $tab = 'all';
        }

        $products = collect();
        $purchasedIds = [];

        if (Schema::hasTable('digital_products')) {
            $query = DigitalProduct::with('creator')->orderBy('id', 'desc');
            if (!$isStaff) {
                $query->where('is_active', true);
            }
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            }
            $products = $query->get();
        }

        if (Schema::hasTable('digital_product_purchases')) {
            $purchasedIds = DigitalProductPurchase::where('user_id', $user->id)
                ->pluck('digital_product_id')
                ->map(function ($v) { return (int) $v; })
                ->all();
        }

        $unlockedProducts = $products->filter(function ($p) use ($purchasedIds) {
            return in_array((int) $p->id, $purchasedIds, true);
        })->values();

        return view('pages.support_team.store.index', [
            'products' => $products,
            'unlockedProducts' => $unlockedProducts,
            'purchasedIds' => $purchasedIds,
            'userCoins' => CoinService::getBalance($user),
            'isStaff' => $isStaff,
            'search' => $search,
            'activeTab' => $tab,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:2000',
            'coin_price' => 'required|integer|min:0|max:100000',
            'pdf_file' => 'required|file|mimes:pdf|max:20480',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        $pdf = $request->file('pdf_file');
        $pdfDir = storage_path('app/store_pdfs');
        File::ensureDirectoryExists($pdfDir);

        $originalName = $pdf->getClientOriginalName() ?: ($validated['name'] . '.pdf');
        $fileSize = (int) $pdf->getSize();
        $safeFilename = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.pdf';
        $pdf->move($pdfDir, $safeFilename);
        $storedRelativePath = 'store_pdfs/' . $safeFilename;

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $img = $request->file('cover_image');
            $imgDir = public_path('uploads/store_covers');
            File::ensureDirectoryExists($imgDir);
            $imgExt = $img->getClientOriginalExtension() ?: 'jpg';
            $imgName = time() . '_' . Str::random(8) . '.' . $imgExt;
            $img->move($imgDir, $imgName);
            $coverPath = 'uploads/store_covers/' . $imgName;
        }

        DigitalProduct::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'category' => $validated['category'] ?: 'PDF Study Pack',
            'description' => $validated['description'] ?? null,
            'coin_price' => (int) $validated['coin_price'],
            'price' => 0,
            'file_path' => $storedRelativePath,
            'file_name' => $originalName,
            'file_size' => $fileSize,
            'image' => $coverPath,
            'created_by' => Auth::id(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('storefront.store')
            ->with('flash_success', 'PDF added to Store successfully!');
    }

    public function buy(Request $request, $product_id)
    {
        $product = DigitalProduct::where('is_active', true)->findOrFail($product_id);
        $user = Auth::user();

        $result = DB::transaction(function () use ($user, $product) {
            $alreadyOwned = DigitalProductPurchase::where('user_id', $user->id)
                ->where('digital_product_id', $product->id)
                ->exists();

            if ($alreadyOwned) {
                return ['status' => 'already_owned', 'coins_balance' => CoinService::getBalance($user->fresh())];
            }

            $freshUser = User::where('id', $user->id)->lockForUpdate()->first() ?: $user;
            $cost = max(0, (int) $product->coin_price);

            if ($cost > 0 && (int) $freshUser->coins_balance < $cost) {
                return [
                    'status' => 'insufficient_coins',
                    'needed' => $cost,
                    'balance' => (int) $freshUser->coins_balance,
                ];
            }

            $tx = null;
            if ($cost > 0) {
                $tx = CoinService::redeemCoins(
                    $freshUser,
                    $cost,
                    'store_pdf_purchase',
                    "Unlocked Store PDF: {$product->name}"
                );
                if (!$tx) {
                    return [
                        'status' => 'insufficient_coins',
                        'needed' => $cost,
                        'balance' => (int) $freshUser->coins_balance,
                    ];
                }
            }

            DigitalProductPurchase::create([
                'user_id' => $freshUser->id,
                'digital_product_id' => $product->id,
                'coins_spent' => $cost,
                'coin_transaction_id' => $tx ? $tx->id : null,
                'purchased_at' => Carbon::now(),
            ]);

            return [
                'status' => 'purchased',
                'coins_balance' => (int) $freshUser->fresh()->coins_balance,
            ];
        });

        if ($result['status'] === 'insufficient_coins') {
            $msg = "Insufficient Coins! This PDF costs {$result['needed']} Coins and your balance is {$result['balance']} Coins.";
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('storefront.store')->with('flash_danger', $msg);
        }

        $successMsg = $result['status'] === 'already_owned'
            ? "You already unlocked \"{$product->name}\"!"
            : "MashaAllah! Unlocked \"{$product->name}\" for {$product->coin_price} Coins.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'status' => $result['status'],
                'coins_balance' => $result['coins_balance'],
                'download_url' => route('storefront.store.download', $product->id),
                'message' => $successMsg,
            ]);
        }

        return redirect()
            ->route('storefront.store', ['tab' => 'unlocked'])
            ->with('flash_success', $successMsg);
    }

    public function download(Request $request, $product_id)
    {
        $product = DigitalProduct::findOrFail($product_id);
        $user = Auth::user();
        $isStaff = in_array($user->user_type, ['admin', 'super_admin', 'teacher']);

        $hasAccess = $isStaff
            || (int) $product->coin_price === 0
            || DigitalProductPurchase::where('user_id', $user->id)
                ->where('digital_product_id', $product->id)
                ->exists();

        if (!$hasAccess) {
            abort(403, 'Please unlock this PDF with Coins in the Store first.');
        }

        $fullPath = $product->file_path ? storage_path('app/' . $product->file_path) : null;
        if (!$fullPath || !file_exists($fullPath)) {
            return back()->with('flash_danger', 'PDF file not found on server.');
        }

        $downloadName = $product->file_name ?: (Str::slug($product->name) . '.pdf');

        if ($request->boolean('dl')) {
            return response()->download($fullPath, $downloadName, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
        ]);
    }

    public function destroy($product_id)
    {
        $product = DigitalProduct::findOrFail($product_id);

        if ($product->file_path) {
            $fullPath = storage_path('app/' . $product->file_path);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }
        if ($product->image) {
            $coverFull = public_path($product->image);
            if (file_exists($coverFull)) {
                @unlink($coverFull);
            }
        }

        DigitalProductPurchase::where('digital_product_id', $product->id)->delete();
        $product->delete();

        return redirect()
            ->route('storefront.store')
            ->with('flash_success', 'Store PDF removed.');
    }
}
