<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VariantImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Ensure the variant uploads directory exists.
     */
    private function ensureUploadDir(): string
    {
        $dir = public_path('uploads/products/variants');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Resolve a stored variant image path to a public URL.
     */
    public static function resolveImageUrl(?string $imgPath): ?string
    {
        if (empty($imgPath)) {
            return null;
        }
        if (str_starts_with($imgPath, 'http://') || str_starts_with($imgPath, 'https://')) {
            return $imgPath;
        }
        $clean = ltrim($imgPath, '/');
        if (file_exists(public_path('uploads/products/' . $clean))) {
            return asset('uploads/products/' . $clean);
        }
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }
        return asset('uploads/products/' . $clean);
    }

    /**
     * Delete an old variant image file if it lives in uploads/products/variants/
     * and is not referenced by any other variant on the product.
     */
    private function cleanupUnusedVariantFile(?string $oldPath, array $variants, int $skipIndex = -1): void
    {
        if (empty($oldPath) || !str_starts_with($oldPath, 'variants/')) {
            return;
        }

        foreach ($variants as $idx => $v) {
            if ($idx !== $skipIndex && ($v['image'] ?? '') === $oldPath) {
                return; // Still referenced by another variant
            }
        }

        $fullPath = public_path('uploads/products/' . $oldPath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * AJAX upload for Product Create / Edit variant matrix rows.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ]);

        $dir = $this->ensureUploadDir();
        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'var_' . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        $relativePath = 'variants/' . $filename;

        return response()->json([
            'status' => true,
            'path'   => $relativePath,
            'url'    => asset('uploads/products/' . $relativePath),
        ]);
    }

    private function authorizeVariantImageAccess(string $action = 'view'): void
    {
        $user = Auth::user();
        if (!$user || $user->isSuperAdmin() || $user->usertype === 'admin') {
            return;
        }
        $allowed = $action === 'edit'
            ? $user->canAny(['variant_images.edit', 'variant_images.create', 'products.edit'])
            : $user->canAny(['variant_images.view', 'variant_images.edit', 'products.edit']);

        if (!$allowed) {
            abort(403, 'You do not have permission to access Variant Images.');
        }
    }

    /**
     * Employee & Staff Portal: Variant Image Manager Page.
     */
    public function index()
    {
        $this->authorizeVariantImageAccess('view');
        return view('admin_panel.product.employee_variant_images');
    }

    /**
     * Search products & variants for the Employee Variant Image Portal.
     */
    public function search(Request $request)
    {
        $this->authorizeVariantImageAccess('view');
        $q = trim((string) $request->input('q', ''));
        $filter = $request->input('filter', 'all'); // all | missing | has_image
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 15;

        $query = Product::query()
            ->select('id', 'item_name', 'item_code', 'item_number', 'barcode_path', 'image', 'web_main_image', 'color', 'sale_price_per_piece')
            ->orderByDesc('id');

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('item_name', 'like', $like)
                    ->orWhere('item_code', 'like', $like)
                    ->orWhere('item_number', 'like', $like)
                    ->orWhere('barcode_path', 'like', $like)
                    ->orWhere('color', 'like', $like);
            });
        }

        $products = $query->limit(250)->get();

        $results = [];
        $totalVariantsCount = 0;
        $missingImagesCount = 0;

        foreach ($products as $product) {
            $rawColor = $product->color;
            if (is_string($rawColor)) {
                $decoded = json_decode($rawColor, true);
                if (is_string($decoded)) {
                    $decoded = json_decode($decoded, true);
                }
                $variants = is_array($decoded) ? $decoded : [];
            } elseif (is_array($rawColor)) {
                $variants = $rawColor;
            } else {
                $variants = [];
            }

            if (empty($variants)) {
                continue;
            }

            $matchedVariants = [];
            foreach ($variants as $vIdx => $v) {
                if (!is_array($v)) {
                    continue;
                }
                $vImg = trim((string) ($v['image'] ?? ''));
                $hasImg = $vImg !== '';

                $totalVariantsCount++;
                if (!$hasImg) {
                    $missingImagesCount++;
                }

                if ($filter === 'missing' && $hasImg) {
                    continue;
                }
                if ($filter === 'has_image' && !$hasImg) {
                    continue;
                }

                // If search query is provided, also allow filtering variants if query doesn't match product-level fields
                if ($q !== '') {
                    $qLower = mb_strtolower($q);
                    $prodMatch = str_contains(mb_strtolower((string) $product->item_name), $qLower)
                        || str_contains(mb_strtolower((string) $product->item_code), $qLower)
                        || str_contains(mb_strtolower((string) $product->item_number), $qLower)
                        || str_contains(mb_strtolower((string) $product->barcode_path), $qLower);

                    if (!$prodMatch) {
                        $vLoc = trim((string) ($v['location'] ?? ($v['rack_shelf'] ?? '')));
                        $vMatch = str_contains(mb_strtolower((string) ($v['name'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['serial_no'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['item_number'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['barcode'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['sku'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['color'] ?? '')), $qLower)
                            || str_contains(mb_strtolower((string) ($v['size'] ?? '')), $qLower)
                            || str_contains(mb_strtolower($vLoc), $qLower);
                        if (!$vMatch) {
                            continue;
                        }
                    }
                }

                $vLocation = trim((string) ($v['location'] ?? ($v['rack_shelf'] ?? '')));

                $matchedVariants[] = [
                    'index'            => $vIdx,
                    'name'             => $v['name'] ?? $product->item_name,
                    'serial_no'        => $v['serial_no'] ?? '-',
                    'item_number'      => $v['item_number'] ?? '-',
                    'sku'              => $v['sku'] ?? '-',
                    'color'            => $v['color'] ?? '-',
                    'size'             => $v['size'] ?? '-',
                    'barcode'          => $v['barcode'] ?? '',
                    'stock'            => $v['stock'] ?? 0,
                    'location'         => $vLocation !== '' ? $vLocation : '-',
                    'sale_price'       => $v['sale_price'] ?? $product->sale_price_per_piece ?? 0,
                    'image_path'       => $vImg,
                    'image_url'        => self::resolveImageUrl($vImg),
                    'image_updated_by' => $v['image_updated_by'] ?? null,
                    'image_updated_at' => $v['image_updated_at'] ?? null,
                ];
            }

            if (!empty($matchedVariants)) {
                $results[] = [
                    'id'          => $product->id,
                    'item_name'   => $product->item_name,
                    'item_code'   => $product->item_code,
                    'item_number' => $product->item_number,
                    'variants'    => $matchedVariants,
                ];
            }
        }

        $totalProducts = count($results);
        $pagedResults = array_slice($results, ($page - 1) * $perPage, $perPage);

        return response()->json([
            'status'         => true,
            'products'       => array_values($pagedResults),
            'total_products' => $totalProducts,
            'total_variants' => $totalVariantsCount,
            'missing_images' => $missingImagesCount,
            'page'           => $page,
            'last_page'      => max(1, (int) ceil($totalProducts / $perPage)),
        ]);
    }

    /**
     * Update a specific variant's image from the Employee Portal.
     */
    public function updateVariantImage(Request $request)
    {
        $this->authorizeVariantImageAccess('edit');
        $request->validate([
            'product_id'    => 'required|integer|exists:products,id',
            'variant_index' => 'required|integer|min:0',
            'image'         => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:5120',
        ]);

        $product = Product::findOrFail($request->product_id);
        $rawColor = $product->color;
        $variants = is_string($rawColor) ? json_decode($rawColor, true) : (is_array($rawColor) ? $rawColor : []);

        if (!is_array($variants) || !isset($variants[$request->variant_index])) {
            return response()->json([
                'status'  => false,
                'message' => 'Variant not found on this product.',
            ], 404);
        }

        $vIdx = (int) $request->variant_index;
        $oldPath = $variants[$vIdx]['image'] ?? '';

        $dir = $this->ensureUploadDir();
        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'var_' . $product->id . '_' . $vIdx . '_' . time() . '_' . Str::random(6) . '.' . $ext;
        $file->move($dir, $filename);

        $relativePath = 'variants/' . $filename;
        $updatedBy = Auth::user()->name ?? 'Staff';
        $updatedAt = now()->format('Y-m-d H:i:s');

        $variants[$vIdx]['image'] = $relativePath;
        $variants[$vIdx]['image_updated_by'] = $updatedBy;
        $variants[$vIdx]['image_updated_at'] = $updatedAt;

        $product->color = json_encode($variants);
        $product->save();

        $this->cleanupUnusedVariantFile($oldPath, $variants, $vIdx);

        return response()->json([
            'status'           => true,
            'message'          => 'Variant image updated successfully.',
            'image_path'       => $relativePath,
            'image_url'        => asset('uploads/products/' . $relativePath),
            'image_updated_by' => $updatedBy,
            'image_updated_at' => $updatedAt,
        ]);
    }

    /**
     * Remove a specific variant's image from the Employee Portal.
     */
    public function removeVariantImage(Request $request)
    {
        $this->authorizeVariantImageAccess('edit');
        $request->validate([
            'product_id'    => 'required|integer|exists:products,id',
            'variant_index' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($request->product_id);
        $rawColor = $product->color;
        $variants = is_string($rawColor) ? json_decode($rawColor, true) : (is_array($rawColor) ? $rawColor : []);

        if (!is_array($variants) || !isset($variants[$request->variant_index])) {
            return response()->json([
                'status'  => false,
                'message' => 'Variant not found on this product.',
            ], 404);
        }

        $vIdx = (int) $request->variant_index;
        $oldPath = $variants[$vIdx]['image'] ?? '';

        $variants[$vIdx]['image'] = '';
        $variants[$vIdx]['image_updated_by'] = Auth::user()->name ?? 'Staff';
        $variants[$vIdx]['image_updated_at'] = now()->format('Y-m-d H:i:s');

        $product->color = json_encode($variants);
        $product->save();

        $this->cleanupUnusedVariantFile($oldPath, $variants, $vIdx);

        return response()->json([
            'status'  => true,
            'message' => 'Variant image removed.',
        ]);
    }
}
