<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\DigitalProductPurchase;
use App\Services\CoinService;
use App\Services\R2StorageService;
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
    public function store(Request $request)
    {
        $validTypes = implode(',', array_keys(DigitalProduct::PRODUCT_TYPES));

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'product_type' => "nullable|in:{$validTypes}",
            'category' => 'nullable|string|max:80',
            'product_label' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:2000',
            'coin_price' => 'required|integer|min:0|max:100000',
            'price' => 'nullable|numeric|min:0|max:999999',
            'is_active' => 'nullable|boolean',
            'pdf_file' => 'nullable|file|max:51200',
            'product_file' => 'nullable|file|max:51200',
            'external_url' => 'nullable|url|max:500',
            'text_content' => 'nullable|string|max:20000',
            'stock_quantity' => 'nullable|integer|min:0|max:100000',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        $productType = $validated['product_type'] ?? 'document';
        $uploadedFile = $request->file('product_file') ?: $request->file('pdf_file');

        if ($productType === 'document' && !$uploadedFile && empty($validated['external_url'])) {
            return back()->withErrors(['product_file' => 'Please upload a document/PDF file for a Document product.'])->withInput();
        }
        if ($productType === 'image' && !$uploadedFile && !$request->hasFile('cover_image')) {
            return back()->withErrors(['product_file' => 'Please upload an image file for an Image product.'])->withInput();
        }
        if ($productType === 'video' && !$uploadedFile && empty($validated['external_url'])) {
            return back()->withErrors(['external_url' => 'Please upload a video file or provide a video URL.'])->withInput();
        }
        if ($productType === 'text' && empty(trim((string) ($validated['text_content'] ?? '')))) {
            return back()->withErrors(['text_content' => 'Please provide the text content for a Text product.'])->withInput();
        }
        if ($productType === 'link' && empty($validated['external_url'])) {
            return back()->withErrors(['external_url' => 'Please provide the protected URL for a Link product.'])->withInput();
        }

        $storedRelativePath = null;
        $originalName = null;
        $fileSize = null;
        $r2 = app(R2StorageService::class);

        if ($uploadedFile) {
            $originalName = $uploadedFile->getClientOriginalName() ?: ($validated['name'] . '.' . ($uploadedFile->getClientOriginalExtension() ?: 'pdf'));
            $fileSize = (int) $uploadedFile->getSize();
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'pdf');
            $safeFilename = time() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $ext;
            $r2Key = 'store_pdfs/' . $safeFilename;

            if ($r2->isConfigured()) {
                if (!$r2->putUploadedFile($uploadedFile, $r2Key)) {
                    $detail = $r2->getLastError();
                    $errMsg = 'Failed to upload product file to Cloudflare R2 storage.';
                    if ($detail !== '') {
                        $errMsg .= ' (' . Str::limit($detail, 140) . ')';
                    }
                    return back()->withErrors(['pdf_file' => $errMsg])->withInput();
                }
                $storedRelativePath = 'r2:' . $r2Key;
            } else {
                $storeDir = storage_path('app/store_pdfs');
                File::ensureDirectoryExists($storeDir);
                $uploadedFile->move($storeDir, $safeFilename);
                $storedRelativePath = 'store_pdfs/' . $safeFilename;
            }
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $img = $request->file('cover_image');
            $imgExt = strtolower($img->getClientOriginalExtension() ?: 'jpg');
            $imgName = time() . '_' . Str::random(8) . '.' . $imgExt;
            $coverKey = 'store_covers/' . $imgName;

            if ($r2->isConfigured()) {
                if ($r2->putUploadedFile($img, $coverKey)) {
                    $coverPath = $r2->publicAssetUrl($coverKey);
                    if ($productType === 'image' && !$storedRelativePath) {
                        $storedRelativePath = 'r2:' . $coverKey;
                        $originalName = $img->getClientOriginalName() ?: $imgName;
                        $fileSize = (int) $img->getSize();
                    }
                }
            } else {
                $imgDir = public_path('uploads/store_covers');
                File::ensureDirectoryExists($imgDir);
                $img->move($imgDir, $imgName);
                $coverPath = 'uploads/store_covers/' . $imgName;

                if ($productType === 'image' && !$storedRelativePath) {
                    File::ensureDirectoryExists(storage_path('app/store_pdfs'));
                    copy($imgDir . '/' . $imgName, storage_path('app/store_pdfs/' . $imgName));
                    $storedRelativePath = 'store_pdfs/' . $imgName;
                    $originalName = $img->getClientOriginalName() ?: $imgName;
                }
            }
        }

        $payload = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'category' => ($validated['category'] ?? '') ?: 'PDF Study Pack',
            'product_type' => $productType,
            'product_label' => $validated['product_label'] ?? null,
            'description' => $validated['description'] ?? null,
            'coin_price' => (int) $validated['coin_price'],
            'price' => isset($validated['price']) ? (float) $validated['price'] : 0,
            'file_path' => $storedRelativePath,
            'file_name' => $originalName,
            'file_size' => $fileSize,
            'external_url' => $validated['external_url'] ?? null,
            'text_content' => $validated['text_content'] ?? null,
            'stock_quantity' => isset($validated['stock_quantity']) ? (int) $validated['stock_quantity'] : null,
            'image' => $coverPath,
            'created_by' => Auth::id(),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ];

        DigitalProduct::create($this->filterColumns('digital_products', $payload));

        return redirect()
            ->route('storefront.store', ['tab' => 'manage'])
            ->with('flash_success', 'Digital product created successfully!');
    }

    public function update(Request $request, $product_id)
    {
        $product = DigitalProduct::findOrFail($product_id);
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'category' => 'nullable|string|max:80',
            'product_label' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:2000',
            'coin_price' => 'required|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
            'external_url' => 'nullable|url|max:500',
            'text_content' => 'nullable|string|max:20000',
            'stock_quantity' => 'nullable|integer|min:0|max:100000',
        ]);

        $payload = [
            'name' => $validated['name'],
            'category' => ($validated['category'] ?? '') ?: $product->category,
            'product_label' => $validated['product_label'] ?? $product->product_label,
            'description' => $validated['description'] ?? $product->description,
            'coin_price' => (int) $validated['coin_price'],
            'external_url' => $validated['external_url'] ?? $product->external_url,
            'text_content' => $validated['text_content'] ?? $product->text_content,
            'stock_quantity' => array_key_exists('stock_quantity', $validated) ? $validated['stock_quantity'] : $product->stock_quantity,
            'is_active' => $request->boolean('is_active'),
        ];

        $product->update($this->filterColumns('digital_products', $payload));

        return redirect()
            ->route('storefront.store', ['tab' => 'manage'])
            ->with('flash_success', "Updated \"{$product->name}\" successfully!");
    }

    public function toggleStatus($product_id)
    {
        $product = DigitalProduct::findOrFail($product_id);
        $product->is_active = !$product->is_active;
        $product->save();

        return redirect()
            ->route('storefront.store', ['tab' => 'manage'])
            ->with('flash_success', $product->is_active
                ? "\"{$product->name}\" is now Published in the Store."
                : "\"{$product->name}\" moved to Unpublished.");
    }

    public function buy(Request $request, $product_id)
    {
        $product = DigitalProduct::where('is_active', true)->findOrFail($product_id);
        $user = Auth::user();
        $shippingDetails = trim((string) $request->input('shipping_details', ''));

        if ($product->product_type === 'physical_goods' && $shippingDetails === '') {
            $msg = 'Please provide your delivery address / phone number for physical goods.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('storefront.store', ['tab' => 'all'])->with('flash_danger', $msg);
        }

        $result = DB::transaction(function () use ($user, $product, $shippingDetails) {
            $alreadyOwned = DigitalProductPurchase::where('user_id', $user->id)
                ->where('digital_product_id', $product->id)
                ->exists();

            if ($alreadyOwned) {
                return ['status' => 'already_owned', 'coins_balance' => CoinService::getBalance($user->fresh())];
            }

            if ($product->product_type === 'physical_goods' && $product->stock_quantity !== null && $product->stock_quantity <= 0) {
                return ['status' => 'out_of_stock'];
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
                    "Unlocked Store Item: {$product->name}"
                );
                if (!$tx) {
                    return [
                        'status' => 'insufficient_coins',
                        'needed' => $cost,
                        'balance' => (int) $freshUser->coins_balance,
                    ];
                }
            }

            $purchasePayload = [
                'user_id' => $freshUser->id,
                'digital_product_id' => $product->id,
                'coins_spent' => $cost,
                'coin_transaction_id' => $tx ? $tx->id : null,
                'shipping_details' => $shippingDetails !== '' ? $shippingDetails : null,
                'purchased_at' => Carbon::now(),
            ];
            DigitalProductPurchase::create($this->filterColumns('digital_product_purchases', $purchasePayload));

            if ($product->product_type === 'physical_goods' && $product->stock_quantity !== null && $product->stock_quantity > 0) {
                $product->decrement('stock_quantity');
            }

            return [
                'status' => 'purchased',
                'coins_balance' => (int) $freshUser->fresh()->coins_balance,
            ];
        });

        if ($result['status'] === 'out_of_stock') {
            $msg = "\"{$product->name}\" is currently out of stock.";
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('storefront.store', ['tab' => 'all'])->with('flash_danger', $msg);
        }

        if ($result['status'] === 'insufficient_coins') {
            $msg = "Insufficient Coins! This item costs {$result['needed']} Coins and your balance is {$result['balance']} Coins.";
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('storefront.store', ['tab' => 'all'])->with('flash_danger', $msg);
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
            abort(403, 'Please unlock this product with Coins in the Store first.');
        }

        $extMimeMap = [
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'm3u8' => 'application/vnd.apple.mpegurl',
            'zip' => 'application/zip',
        ];

        $r2 = app(R2StorageService::class);
        if ($product->file_path && strpos($product->file_path, 'r2:') === 0) {
            $r2Key = substr($product->file_path, 3);
            $ext = strtolower(pathinfo($r2Key, PATHINFO_EXTENSION) ?: 'pdf');
            $downloadName = $product->file_name ?: (Str::slug($product->name) . '.' . $ext);
            $mimeType = $extMimeMap[$ext] ?? 'application/octet-stream';
            $disposition = ($request->boolean('dl') ? 'attachment' : 'inline') . '; filename="' . addslashes($downloadName) . '"';

            if ($r2->isConfigured()) {
                return redirect()->away($r2->presignedGetUrl($r2Key, 300, [
                    'response-content-disposition' => $disposition,
                    'response-content-type' => $mimeType,
                ]));
            }
            return back()->with('flash_danger', 'Cloudflare R2 storage is not configured in this environment.');
        }

        $fullPath = $product->file_path ? storage_path('app/' . $product->file_path) : null;
        if (!$fullPath || !file_exists($fullPath)) {
            if ($product->external_url) {
                return redirect()->away($product->external_url);
            }
            return back()->with('flash_danger', 'Product file not found on server.');
        }

        $downloadName = $product->file_name ?: (Str::slug($product->name) . '.' . pathinfo($fullPath, PATHINFO_EXTENSION));
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $detectedMime = @mime_content_type($fullPath);
        $mimeType = $extMimeMap[$ext] ?? (($detectedMime && $detectedMime !== 'application/x-empty') ? $detectedMime : 'application/octet-stream');

        if ($request->boolean('dl')) {
            return response()->download($fullPath, $downloadName, [
                'Content-Type' => $mimeType,
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . addslashes($downloadName) . '"',
        ]);
    }

    public function destroy($product_id)
    {
        $product = DigitalProduct::findOrFail($product_id);

        $r2 = app(R2StorageService::class);
        if ($product->file_path) {
            $r2FileKey = $r2->extractKeyFromStoredPath($product->file_path);
            if ($r2FileKey) {
                $r2->deleteObject($r2FileKey);
            } else {
                $fullPath = storage_path('app/' . $product->file_path);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }
        if ($product->image) {
            $r2CoverKey = $r2->extractKeyFromStoredPath($product->image);
            if ($r2CoverKey) {
                $r2->deleteObject($r2CoverKey);
            } else {
                $coverFull = public_path($product->image);
                if (file_exists($coverFull)) {
                    @unlink($coverFull);
                }
            }
        }

        DigitalProductPurchase::where('digital_product_id', $product->id)->delete();
        $product->delete();

        return redirect()
            ->route('storefront.store', ['tab' => 'manage'])
            ->with('flash_success', 'Digital product deleted.');
    }

    protected function filterColumns($table, array $data)
    {
        try {
            $cols = Schema::getColumnListing($table);
            if (!empty($cols)) {
                return array_intersect_key($data, array_flip($cols));
            }
        } catch (\Throwable $e) {
        }
        return $data;
    }
}
