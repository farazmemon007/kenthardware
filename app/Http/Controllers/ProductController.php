<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Subcategory;
use App\Models\Unit;
use App\Models\StorageLocation;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Models\Branch;
use App\Models\PackageType;
use App\Models\StockAdjustment;
use App\Models\SystemNotification;
use App\Services\PCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Milon\Barcode\DNS1D;

class ProductController extends Controller
{
    public function getPrice(Request $request)
    {
        $product = Product::find($request->product_id);

        if (! $product) {
            return response()->json(['retail_price' => 0]);
        }

        // Determine price based on mode
        $price = 0;
        if ($product->size_mode === 'by_size') {
            $price = $product->price_per_m2;
        } else {
            // For by_cartons or by_pieces, use the box/piece price
            $price = $product->sale_price_per_box;
        }

        return response()->json([
            'retail_price'          => $price,
            'wholesale_price'       => (float)($product->wholesale_price ?? 0),
            'weight_per_piece'      => (float)($product->weight_per_piece ?? 0),
            'size_mode'             => $product->size_mode,
            'pieces_per_box'        => $product->pieces_per_box,
            'price_per_m2'          => $product->price_per_m2,
            'sale_price_per_box'    => $product->sale_price_per_box,
            'sale_price_per_piece'  => $product->sale_price_per_piece,
            'height'                => $product->height,
            'width'                 => $product->width,
            'item_code'             => $product->item_code,
            'purchase_discount_percent' => $product->purchase_discount_percent ?? 0,
            'sale_discount_percent'     => $product->sale_discount_percent ?? 0,
        ]);
    }

    public function productget()
    {
        $products = Product::all();

        return response()->json($products);
    }

    private function resolveMasterUnit($unitInput, ?string $fallbackName = null): ?Unit
    {
        if (!empty($unitInput)) {
            if (is_numeric($unitInput)) {
                return Unit::find((int) $unitInput);
            }
            $name = trim((string) $unitInput);
            if ($name !== '') {
                return Unit::whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])->first()
                    ?? Unit::create(['name' => $name]);
            }
        }
        $fallbackName = trim((string) ($fallbackName ?? ''));
        if ($fallbackName !== '') {
            return Unit::whereRaw('LOWER(TRIM(name)) = ?', [strtolower($fallbackName)])->first()
                ?? Unit::create(['name' => $fallbackName]);
        }
        return null;
    }

    private function upsertStocks(int $productId, float $qtyDelta, int $branchId = 1, int $warehouseId = 1): void
    {
        // Fallback to first warehouse if the requested one doesn't exist
        if ($warehouseId === 1 && !\App\Models\Warehouse::find(1)) {
            $firstWh = \App\Models\Warehouse::first();
            $warehouseId = $firstWh ? $firstWh->id : (\App\Models\Warehouse::create(['warehouse_name' => 'Main Warehouse', 'location' => 'Main'])->id);
        }

        app(\App\Services\StockService::class)->adjustStock(
            (int) $warehouseId,
            (int) $productId,
            (float) $qtyDelta,
            null,
            null,
            null,
            'ADJ',
            (int) $productId,
            'Stock Adjustment',
            false
        );
    }

    // ===== High Performance Select2 Search (Ajax) =====
    public function ajaxSearch(Request $request)
    {
        $term = $request->get('term') ?? $request->get('q') ?? '';
        $productId = $request->get('product_id');

        $context = strtolower($request->get('for') ?? $request->get('type') ?? $request->get('context') ?? '');
        if (empty($context)) {
            $referer = strtolower($request->headers->get('referer', ''));
            if (str_contains($referer, 'purchase') || str_contains($referer, 'inward')) {
                $context = 'purchase';
            } elseif (str_contains($referer, 'sale') || str_contains($referer, 'pos') || str_contains($referer, 'booking')) {
                $context = 'sale';
            }
        }

        $query = Product::query()
            ->select('id', 'item_name', 'item_code', 'item_number', 'barcode_path', 'size_mode', 'unit_id', 'brand_id', 'height', 'width', 'pieces_per_box', 'purchase_price_per_box', 'purchase_price_per_m2', 'purchase_price_per_piece', 'pieces_per_m2', 'purchase_discount_percent', 'sale_discount_percent', 'color', 'attributes_data', 'sale_price_per_piece', 'wholesale_price', 'p_code', 'rot_p_code', 'uom_data', 'image', 'web_main_image', 'can_be_sold', 'can_be_purchased')
            ->with(['unit', 'brand', 'warehouseStocks'])
            ->withSum('warehouseStocks', 'total_pieces') /* Sum PIECES, not boxes */
            ->where('is_active', true); /* Only active products */

        if ($context === 'sale') {
            $query->where('can_be_sold', 1);
        } elseif ($context === 'purchase') {
            $query->where('can_be_purchased', 1);
        }

        $searchTokens = !empty($term)
            ? preg_split('/[\s\/,]+/', trim($term), -1, PREG_SPLIT_NO_EMPTY)
            : [];

        if (!empty($productId)) {
            $query->where('id', $productId);
        } elseif (!empty($searchTokens)) {
            // QuickBooks-style multi-word, order-independent search:
            // Every space-separated token must match product name, variant attributes/size, brand, SKU, item #, or barcode.
            foreach ($searchTokens as $tok) {
                $query->where(function ($q) use ($tok) {
                    $q->where('item_name', 'like', "%{$tok}%")
                        ->orWhere('item_code', 'like', "%{$tok}%")
                        ->orWhere('item_number', 'like', "%{$tok}%")
                        ->orWhere('p_code', 'like', "%{$tok}%")
                        ->orWhere('rot_p_code', 'like', "%{$tok}%")
                        ->orWhere('barcode_path', 'like', "%{$tok}%")
                        ->orWhere('color', 'like', "%{$tok}%")
                        ->orWhereHas('brand', function ($bq) use ($tok) {
                            $bq->where('name', 'like', "%{$tok}%");
                        });

                    if (str_contains($tok, '-')) {
                        $parts = explode('-', $tok, 2);
                        $sPart = trim($parts[0]);
                        $rPart = trim($parts[1]);
                        if ($sPart !== '' && $rPart !== '') {
                            $q->orWhere(function ($sub) use ($sPart, $rPart) {
                                $sub->where('p_code', 'like', "%{$sPart}%")
                                    ->where('rot_p_code', 'like', "%{$rPart}%");
                            });
                        }
                    }
                });
            }

            // Priority relevance ordering when searching by term
            $firstToken = $searchTokens[0] ?? $term;
            $exactItemNumJson1 = '%"item_number":"' . $term . '"%';
            $exactItemNumJson2 = '%"item_no":"' . $term . '"%';
            $query->orderByRaw("
                CASE 
                    WHEN item_number = ? THEN 1
                    WHEN color LIKE ? OR color LIKE ? THEN 2
                    WHEN item_code = ? THEN 3
                    WHEN item_number LIKE ? THEN 4
                    WHEN item_name LIKE ? THEN 5
                    WHEN item_name LIKE ? THEN 6
                    ELSE 7
                END ASC
            ", [$term, $exactItemNumJson1, $exactItemNumJson2, $term, "{$term}%", "{$term}%", "{$firstToken}%"]);
        }

        $chunkVariants = $request->boolean('chunk_variants');
        $vLimit = max(1, min(50, (int) ($request->get('limit', 10) ?: 10)));
        $vOffset = max(0, (int) ($request->get('offset', 0) ?: 0));

        if ($chunkVariants) {
            $perPage = min(200, max(50, (int) ceil(($vOffset + $vLimit + 10) / 2)));
        } else {
            $perPage = !empty($productId) ? 50 : (!empty($term) ? 40 : 10);
        }
        $products = $query->paginate($perPage); // Lazy loading

        $results = $products->getCollection()->flatMap(function ($p) use ($term, $productId, $searchTokens, $context) {
            $stockPieces = (float) ($p->warehouse_stocks_sum_total_pieces ?? 0);
            $ppb = $p->pieces_per_box > 0 ? $p->pieces_per_box : 1;

            $unitName = $p->unit->name ?? match($p->size_mode) {
                'by_kg' => 'Kg',
                'by_gm' => 'Gm',
                'by_ton' => 'Ton',
                'by_meter' => 'Meter',
                'by_feet' => 'Ft',
                'by_cartons' => 'Carton',
                'by_size' => 'M²',
                default => 'Pcs',
            };

            $stockDisplay = $stockPieces;
            if (($p->size_mode === 'by_cartons' || $p->size_mode === 'by_size') && $ppb > 1) {
                $boxes = floor($stockPieces / $ppb);
                $loose = $stockPieces % $ppb;
                $stockDisplay = $loose > 0 ? "$boxes.$loose" : $boxes;
            }

            $variants = [];
            if ($p->color) {
                try {
                    $parsed = is_string($p->color) ? json_decode($p->color, true) : $p->color;
                    if (is_array($parsed) && count($parsed) > 0 && isset($parsed[0]['name'])) {
                        $variants = $parsed;
                    }
                } catch (\Exception $e) {}
            }

            if (count($variants) > 0) {
                $stockService = app(\App\Services\StockService::class);
                $hasSplitRows = $p->warehouseStocks->whereNotNull('variant_key')->isNotEmpty();

                $expanded = [];
                foreach ($variants as $vIdx => $v) {
                    if ($context === 'sale' && isset($v['is_active']) && ((int) $v['is_active'] === 0 || $v['is_active'] === false)) {
                        continue;
                    }
                    $vSize = (isset($v['size']) && $v['size'] !== '-') ? trim($v['size']) : '';
                    $vColor = (isset($v['color']) && $v['color'] !== '-') ? trim($v['color']) : '';
                    $vBaseName = trim($v['name'] ?? $p->item_name);

                    // If color/attribute is empty or '-', extract clean attribute from variant name or SKU
                    if (empty($vColor) || $vColor === '-') {
                        if (preg_match('/\(([^)]+)\)/', $vBaseName, $m)) {
                            $parts = array_map('trim', explode('/', $m[1]));
                            if (count($parts) >= 2) {
                                $vColor = $parts[0];
                                if (empty($vSize) || $vSize === '-') $vSize = $parts[1];
                            } elseif (count($parts) === 1) {
                                $vColor = $parts[0];
                            }
                        } elseif (!empty($v['sku']) && str_contains($v['sku'], '-')) {
                            $skuSuffix = substr($v['sku'], strrpos($v['sku'], '-') + 1);
                            $skuParts = array_map('trim', explode('/', $skuSuffix));
                            if (!empty($skuParts[0])) $vColor = $skuParts[0];
                        }
                    }

                    // Clean full descriptive text without duplicating size or attributes
                    $descParts = [];
                    if (!empty($vColor) && $vColor !== '-') $descParts[] = $vColor;
                    if (!empty($vSize) && $vSize !== '-') $descParts[] = $vSize;
                    $descSuffix = !empty($descParts) ? ' (' . implode(' / ', $descParts) . ')' : '';
                    $vSalesDesc = $p->item_name . $descSuffix;
                    $vName = $vSalesDesc;
                    
                    $vUnitName = $v['unit'] ?? $unitName;
                    $isCartonMode = ($p->size_mode === 'by_cartons' || strtolower($vUnitName) === 'carton');
                    $vPpb = (float) ($p->pieces_per_box ?? 1);
                    if ($isCartonMode) {
                        $vConv = (float) ($v['conv_factor'] ?? 0);
                        if ($vConv > 0) $vPpb = $vConv;
                    }
                    if ($vPpb <= 0) $vPpb = 1;

                    $vKey = $stockService->buildVariantKey($v, $vIdx);
                    $vWhRows = $p->warehouseStocks->where('variant_key', $vKey);
                    if ($vWhRows->isNotEmpty()) {
                        $vBalance = max(0, (float) $vWhRows->sum('total_pieces'));
                    } elseif (!$hasSplitRows && isset($v['conv_factor']) && $p->size_mode === 'by_kg') {
                        $factor = (float) $v['conv_factor'];
                        $factor = $factor > 0 ? $factor : 1;
                        $vBalance = ($factor == 1)
                            ? max(0, $stockPieces)
                            : (int) floor(max(0, $stockPieces) / $factor);
                    } else {
                        $vRawStock = (string) ($v['stock'] ?? '0');
                        if ($isCartonMode && $vPpb >= 1 && strpos($vRawStock, '.') !== false) {
                            $parts = explode('.', $vRawStock);
                            $boxes = (int) ($parts[0] ?? 0);
                            $looseP = (int) ($parts[1] ?? 0);
                            $vBalance = max(0, ($boxes * $vPpb) + $looseP);
                        } else {
                            $vConv = (float) ($v['conv_factor'] ?? ($isCartonMode ? $vPpb : 1));
                            $vBalance = max(0, (float) $vRawStock * ($vConv > 0 ? $vConv : 1));
                        }
                    }

                    $v['variant_key'] = $vKey;
                    $v['variant_index'] = $vIdx;

                    $vStockDisplay = $vBalance;

                    if (isset($v['conv_factor']) && $p->size_mode === 'by_kg') {
                        $factor = (float) $v['conv_factor'];
                        if ($factor != 1 && !isset($v['unit'])) {
                            $vUnitName = 'Pcs';
                        }
                        
                        if ($factor == 1) {
                            if ($vBalance < 0.001) {
                                $vStockDisplay = "0 {$vUnitName} (0 Gm)";
                            } elseif ($vBalance < 1 && $vBalance > 0) {
                                $gmVal = (int) round($vBalance * 1000);
                                $vStockDisplay = "{$vBalance} {$vUnitName} ({$gmVal} Gm)";
                            } else {
                                $vStockDisplay = "{$vBalance} {$vUnitName}";
                            }
                        } else {
                            $pcsCount = (int) floor($vBalance);
                            $vStockDisplay = "{$pcsCount}";
                        }
                    } elseif (($p->size_mode === 'by_cartons' || $p->size_mode === 'by_size') && $vPpb > 1) {
                        $vBoxes = (int) floor($vBalance / $vPpb);
                        $vLoose = (int) round($vBalance - ($vBoxes * $vPpb));
                        $vStockDisplay = $vLoose > 0 ? "$vBoxes.$vLoose" : $vBoxes;
                    }

                    $vSerial = $v['serial_no'] ?? '';
                    $vItemNumber = trim((string)($v['item_number'] ?? ($v['item_no'] ?? '')));
                    $serialBadge = !empty($vSerial) ? "[{$vSerial}] " : '';
                    $itemNumBadge = !empty($vItemNumber) ? "[#{$vItemNumber}] " : '';

                    // If a search term was entered and product_id is not specified, check if this variant matches all tokens (in any order)
                    if (!empty($searchTokens) && empty($productId)) {
                        $brandNameLower = strtolower($p->brand->name ?? '');
                        $vSkyP = strtolower((string)($v['sky_p_code'] ?? ($v['p_code'] ?? ($p->p_code ?? ''))));
                        $vRotP = strtolower((string)($v['rot_p_code'] ?? ($p->rot_p_code ?? '')));
                        $searchableHaystack = strtolower(trim(implode(' ', [
                            $p->item_name ?? '',
                            $vBaseName,
                            $vName,
                            $vColor,
                            $vSize,
                            $brandNameLower,
                            $p->item_code ?? '',
                            $vSerial,
                            $vItemNumber,
                            trim((string)($v['sales_desc'] ?? '')),
                            $v['sku'] ?? '',
                            $v['barcode'] ?? '',
                            $p->barcode_path ?? '',
                            $vSkyP,
                            $vRotP,
                            ($vSkyP !== '' && $vRotP !== '') ? "{$vSkyP}-{$vRotP}" : '',
                        ])));

                        $compactHaystack = preg_replace('/[\s\/\-_,()]+/', '', $searchableHaystack);
                        $isMatch = true;
                        foreach ($searchTokens as $tok) {
                            $tokLower = strtolower($tok);
                            $tokCompact = preg_replace('/[\s\/\-_,()]+/', '', $tokLower);
                            if (!str_contains($searchableHaystack, $tokLower) && ($tokCompact === '' || !str_contains($compactHaystack, $tokCompact))) {
                                $isMatch = false;
                                break;
                            }
                        }

                        if (!$isMatch) {
                            continue;
                        }
                    }

                    $v['current_stock'] = $vStockDisplay;
                    $variantJson = json_encode($v);

                    $vImg = !empty($v['image']) ? $v['image'] : null;
                    $imageUrl = null;
                    if (!empty($vImg)) {
                        $imageUrl = str_starts_with($vImg, 'http') ? $vImg : asset('uploads/products/' . $vImg);
                    }

                    $expanded[] = [
                        'id' => $p->id . '|variant|' . base64_encode($variantJson),
                        'product_id' => $p->id,
                        'text' => "{$itemNumBadge}{$serialBadge}{$vSalesDesc} (SKU: {$p->item_code})",
                        'item_number' => $vItemNumber,
                        'serial_no' => $vSerial,
                        'sku' => !empty($v['sku']) ? $v['sku'] : ($p->item_code ?? ''),
                        'stock' => $vStockDisplay,
                        'stock_pieces' => $vBalance,
                        'name' => $p->item_name, // Clean base product name for Item Name column
                        'product_name' => $p->item_name,
                        'item_name' => $p->item_name,
                        'image' => $imageUrl,
                        'variant_name' => $vSalesDesc,
                        'sales_desc' => !empty($v['sales_desc']) ? trim((string)$v['sales_desc']) : $vSalesDesc,
                        'color' => !empty($vColor) ? $vColor : '-',
                        'attribute' => !empty($vColor) ? $vColor : '-',
                        'size' => !empty($vSize) ? $vSize : '-',
                        'attributes' => $v['attributes'] ?? ($v['attribute_values'] ?? null),
                        'attributes_data' => $p->attributes_data,
                        'size_mode' => $p->size_mode,
                        'unit_name' => $vUnitName,
                        'pieces_per_box' => $vPpb,
                        'ppb' => $vPpb,
                        'trade_price' => $v['purch_price'] ?? $p->purchase_price_per_piece ?? 0,
                        'retail_price' => $v['sale_price'] ?? $p->sale_price_per_piece ?? 0,
                        'wholesale_price' => $v['wholesale_price'] ?? $p->wholesale_price ?? 0,
                        'weight_per_piece' => $v['weight_per_piece'] ?? $p->weight_per_piece ?? 0,
                        'purchase_price_per_piece' => $v['purch_price'] ?? $p->purchase_price_per_piece ?? 0,
                        'purchase_price_per_box' => ($v['purch_price'] ?? $p->purchase_price_per_piece ?? 0) * $vPpb,
                        'purchase_price_per_m2' => $p->purchase_price_per_m2 ?? 0,
                        'sale_discount_percent' => $p->sale_discount_percent ?? 0,
                        'variant_data' => base64_encode($variantJson),
                        'p_code' => !empty($v['sky_p_code']) ? $v['sky_p_code'] : (!empty($v['p_code']) ? $v['p_code'] : PCodeService::encode($v['sale_price'] ?? 0)),
                        'sky_p_code' => !empty($v['sky_p_code']) ? $v['sky_p_code'] : (!empty($v['p_code']) ? $v['p_code'] : PCodeService::encode($v['sale_price'] ?? 0)),
                        'rot_p_code' => !empty($v['rot_p_code']) ? $v['rot_p_code'] : PCodeService::encode($v['wholesale_price'] ?? 0),
                        'combined_p_code' => PCodeService::formatCombined(
                            !empty($v['sky_p_code']) ? $v['sky_p_code'] : (!empty($v['p_code']) ? $v['p_code'] : PCodeService::encode($v['sale_price'] ?? 0)),
                            !empty($v['rot_p_code']) ? $v['rot_p_code'] : PCodeService::encode($v['wholesale_price'] ?? 0)
                        ),
                        'variant_key' => $vKey,
                        'variant_index' => $vIdx,
                        'storage_location_id' => $vWhRows->first()?->storage_location_id ?? ($v['storage_location_id'] ?? null),
                        'is_active' => isset($v['is_active']) ? (int)$v['is_active'] : 1,
                        'uom_units' => $p->getVariantUomUnitsList($v),
                        'uom_sell_unit' => $p->getVariantUomSellUnit($v),
                        'base_unit_name' => $unitName,
                    ];
                }
                return $expanded;
            }

            $prodImg = $p->image ?: $p->web_main_image;
            $imageUrl = null;
            if (!empty($prodImg)) {
                $imageUrl = str_starts_with($prodImg, 'http') ? $prodImg : asset('uploads/products/' . $prodImg);
            }

            return [[
                'id' => $p->id,
                'text' => ($p->item_number ? "[#{$p->item_number}] " : "") . $p->item_name." (SKU: {$p->item_code})",
                'item_number' => $p->item_number ?? '',
                'sku' => $p->item_code ?? '',
                'stock' => $stockDisplay,
                'stock_pieces' => $stockPieces,
                'name' => $p->item_name,
                'item_name' => $p->item_name,
                'product_name' => $p->item_name,
                'sales_desc' => $p->item_name,
                'attribute' => !empty($p->color) && !is_array($p->color) ? $p->color : '-',
                'color' => !empty($p->color) && !is_array($p->color) ? $p->color : '-',
                'size' => ($p->height && $p->width) ? "{$p->height}x{$p->width}" : '-',
                'image' => $imageUrl,
                'size_mode' => $p->size_mode,
                'unit_name' => $unitName,
                'pieces_per_box' => $ppb,
                'ppb' => $ppb,
                'trade_price' => $p->purchase_price_per_piece ?? 0,
                'retail_price' => $p->sale_price_per_piece ?? 0,
                'wholesale_price' => $p->wholesale_price ?? 0,
                'weight_per_piece' => $p->weight_per_piece ?? 0,
                'purchase_price_per_piece' => $p->purchase_price_per_piece ?? 0,
                'purchase_price_per_box' => $p->purchase_price_per_box ?? (($p->purchase_price_per_piece ?? 0) * $ppb),
                'purchase_price_per_m2' => $p->purchase_price_per_m2 ?? 0,
                'sale_discount_percent' => $p->sale_discount_percent ?? 0,
                'variant_data' => '',
                'p_code' => !empty($p->p_code) ? $p->p_code : PCodeService::encode($p->sale_price_per_piece ?? 0),
                'sky_p_code' => !empty($p->p_code) ? $p->p_code : PCodeService::encode($p->sale_price_per_piece ?? 0),
                'rot_p_code' => !empty($p->rot_p_code) ? $p->rot_p_code : PCodeService::encode($p->wholesale_price ?? 0),
                'combined_p_code' => PCodeService::formatCombined(
                    !empty($p->p_code) ? $p->p_code : PCodeService::encode($p->sale_price_per_piece ?? 0),
                    !empty($p->rot_p_code) ? $p->rot_p_code : PCodeService::encode($p->wholesale_price ?? 0)
                ),
                'uom_units' => $p->getUomUnitsList(),
                'uom_sell_unit' => $p->getUomSellUnit(),
                'base_unit_name' => $unitName,
                'storage_location_id' => $p->warehouseStocks->first()?->storage_location_id ?? null,
            ]];
        });

        // Exact match sorting: Place exact Item #, SKU, Name, Attribute & Phrase matches at the very top, then partial matches
        if (!empty($term)) {
            $termLower = strtolower(trim($term));
            $termTokens = preg_split('/[\s\/,]+/', $termLower, -1, PREG_SPLIT_NO_EMPTY);
            $results = $results->sortByDesc(function ($item) use ($termLower, $termTokens) {
                $itemNum = strtolower(trim((string)($item['item_number'] ?? '')));
                $serial = strtolower(trim((string)($item['serial_no'] ?? '')));
                $sku = strtolower(trim((string)($item['sku'] ?? '')));
                $name = strtolower(trim((string)($item['name'] ?? '')));
                $variantName = strtolower(trim((string)($item['variant_name'] ?? ($item['sales_desc'] ?? ''))));
                $color = strtolower(trim((string)($item['color'] ?? '')));
                $size = strtolower(trim((string)($item['size'] ?? '')));
                $pCode = strtolower(trim((string)($item['p_code'] ?? '')));
                $combPCode = strtolower(trim((string)($item['combined_p_code'] ?? '')));

                // Collect individual attribute values (e.g., "s lock", "20m")
                $attrVals = [];
                if ($color !== '' && $color !== '-') $attrVals[] = $color;
                if ($size !== '' && $size !== '-') $attrVals[] = $size;
                if (!empty($item['variant_data'])) {
                    $vd = json_decode(base64_decode((string)$item['variant_data']), true);
                    if (is_array($vd) && !empty($vd['attributes']) && is_array($vd['attributes'])) {
                        foreach ($vd['attributes'] as $av) {
                            $avClean = strtolower(trim((string)$av));
                            if ($avClean !== '') $attrVals[] = $avClean;
                        }
                    }
                }
                if (preg_match('/\(([^()]+)\)\s*$/', $variantName, $m)) {
                    foreach (explode('/', $m[1]) as $seg) {
                        $segClean = strtolower(trim($seg));
                        if ($segClean !== '') $attrVals[] = $segClean;
                    }
                }
                $attrVals = array_values(array_unique($attrVals));

                // 1. Exact matches (highest priority)
                if ($itemNum !== '' && $itemNum === $termLower) return 2000;
                if ($serial !== '' && $serial === $termLower) return 1900;
                if ($sku !== '' && $sku === $termLower) return 1800;
                if ($name !== '' && $name === $termLower) return 1700;
                if ($variantName !== '' && $variantName === $termLower) return 1650;
                if (in_array($termLower, $attrVals, true)) return 1600;
                if (($pCode !== '' && $pCode === $termLower) || ($combPCode !== '' && $combPCode === $termLower)) return 1550;

                // 2. Prefix / starts-with matches
                if ($itemNum !== '' && str_starts_with($itemNum, $termLower)) return 1200;
                if ($serial !== '' && str_starts_with($serial, $termLower)) return 1150;
                if ($sku !== '' && str_starts_with($sku, $termLower)) return 1100;
                if ($name !== '' && str_starts_with($name, $termLower)) return 1000;
                foreach ($attrVals as $av) {
                    if (str_starts_with($av, $termLower)) return 950;
                }

                // 3. Exact phrase substring match (e.g., "s lock" inside "pdc (s lock / 20m)")
                if ($variantName !== '' && str_contains($variantName, $termLower)) return 900;
                if ($itemNum !== '' && str_contains($itemNum, $termLower)) return 850;
                if ($name !== '' && str_contains($name, $termLower)) return 800;

                // 4. Whole-word token match vs partial match
                $combined = trim("$name $variantName " . implode(' ', $attrVals));
                if (!empty($termTokens)) {
                    $allWholeWords = true;
                    foreach ($termTokens as $tok) {
                        if (!preg_match('/\b' . preg_quote($tok, '/') . '\b/i', $combined)) {
                            $allWholeWords = false;
                            break;
                        }
                    }
                    if ($allWholeWords) return 400;
                }

                return 100;
            })->values();
        }

        if ($chunkVariants) {
            $totalLoadedVariants = $results->count();
            $sliced = $results->slice($vOffset, $vLimit)->values();
            $nextOffset = $vOffset + $sliced->count();
            $hasMore = ($nextOffset < $totalLoadedVariants) || $products->hasMorePages();

            return response()->json([
                'results' => $sliced,
                'pagination' => ['more' => $hasMore],
                'next_offset' => $nextOffset,
            ]);
        }

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $products->hasMorePages()],
        ]);
    }

    // ===== Product search (general) =====
    public function searchProducts(Request $request)
    {
        $term = $request->get('q', '');

        $context = strtolower($request->get('for') ?? $request->get('type') ?? $request->get('context') ?? '');
        if (empty($context)) {
            $referer = strtolower($request->headers->get('referer', ''));
            if (str_contains($referer, 'purchase') || str_contains($referer, 'inward')) {
                $context = 'purchase';
            } elseif (str_contains($referer, 'sale') || str_contains($referer, 'booking')) {
                $context = 'sale';
            }
        }

        $query = Product::with('category_relation', 'sub_category_relation', 'brand')
            ->withSum('warehouseStocks', 'total_pieces')
            ->where('is_active', true); /* Only active products */

        if ($context === 'sale') {
            $query->where('can_be_sold', 1);
        } elseif ($context === 'purchase') {
            $query->where('can_be_purchased', 1);
        }

        $products = $query->when($term, function ($query) use ($term) {
                $query->where(function ($sub) use ($term) {
                    $sub->where('item_name', 'like', "%{$term}%")
                        ->orWhere('item_code', 'like', "%{$term}%")
                        ->orWhere('item_number', 'like', "%{$term}%")
                        ->orWhere('color', 'like', "%{$term}%")
                        ->orWhereHas('category_relation', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('sub_category_relation', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('brand', fn ($q) => $q->where('name', 'like', "%{$term}%"));
                });
            })
            ->limit(500) // limit for performance
            ->get();

        return response()->json($products->map(function ($p, $key) {
            $stockPieces = (float) ($p->warehouse_stocks_sum_total_pieces ?? 0);

            // Calculate Stock Display (Boxes vs Pieces)
            $stockDisplay = $stockPieces;
            $ppb = $p->pieces_per_box > 0 ? $p->pieces_per_box : 1;

            if (($p->size_mode === 'by_cartons' || $p->size_mode === 'by_size') && $p->pieces_per_box > 0) {
                $boxes = floor($stockPieces / $ppb);
                $loose = $stockPieces % $ppb;
                $stockDisplay = $loose > 0 ? "$boxes.$loose" : $boxes;
            }

            return [
                'id' => $p->id,
                'item_code' => $p->item_code,
                'item_number' => $p->item_number ?? '',
                'item_name' => $p->item_name,
                'image' => $p->image ? asset('uploads/products/'.$p->image) : null,
                'category_name' => $p->category_relation->name ?? '-',
                'sub_category_name' => $p->sub_category_relation->name ?? '-',
                'height' => $p->height ?? null,
                'width' => $p->width ?? null,
                'pieces_per_box' => $ppb,
                'size_mode' => $p->size_mode,
                'stock' => $stockDisplay,
                'trade_price' => $p->purchase_price_per_piece ?? 0,
                'total_m2' => number_format($p->total_m2 ?? 0, 2),
                'price_per_m2' => number_format($p->price_per_m2 ?? 0, 2),
                'total_price' => number_format($p->total_price ?? 0, 2),
                'brand_name' => $p->brand->name ?? '-',
                'p_code' => !empty($p->p_code) ? $p->p_code : PCodeService::encode($p->purchase_price_per_piece ?? 0),
                'uom_units' => $p->getUomUnitsList(),
                'uom_sell_unit' => $p->getUomSellUnit(),
                'base_unit_name' => $p->unit->name ?? 'Pcs',
            ];
        }));
    }

    private function applyProductSearchFilter($query, ?string $search): void
    {
        $s = trim((string) $search);
        if ($s === '') {
            return;
        }
        $searchTokens = preg_split('/[\s\/,]+/', $s, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($searchTokens as $tok) {
            // Pre-resolve small lookup tables to avoid slow correlated EXISTS / nested whereHas
            $brandIds = Brand::where('name', 'like', "%{$tok}%")->pluck('id')->all();
            $catIds = Category::where('name', 'like', "%{$tok}%")->pluck('id')->all();
            $subCatIds = Subcategory::where('name', 'like', "%{$tok}%")->pluck('id')->all();
            $warehouseIds = Warehouse::where('warehouse_name', 'like', "%{$tok}%")
                ->orWhere('location', 'like', "%{$tok}%")
                ->pluck('id')->all();
            $storageLocationIds = StorageLocation::where('name', 'like', "%{$tok}%")
                ->orWhere('code', 'like', "%{$tok}%")
                ->pluck('id')->all();

            $query->where(function ($q) use ($tok, $brandIds, $catIds, $subCatIds, $warehouseIds, $storageLocationIds) {
                $q->where('item_name', 'like', "%{$tok}%")
                    ->orWhere('item_code', 'like', "%{$tok}%")
                    ->orWhere('item_number', 'like', "%{$tok}%")
                    ->orWhere('barcode_path', 'like', "%{$tok}%")
                    ->orWhere('p_code', 'like', "%{$tok}%")
                    ->orWhere('rot_p_code', 'like', "%{$tok}%")
                    ->orWhere('color', 'like', "%{$tok}%")
                    ->orWhere('attributes_data', 'like', "%{$tok}%");

                if (!empty($brandIds)) {
                    $q->orWhereIn('brand_id', $brandIds);
                }
                if (!empty($catIds)) {
                    $q->orWhereIn('category_id', $catIds);
                }
                if (!empty($subCatIds)) {
                    $q->orWhereIn('sub_category_id', $subCatIds);
                }

                $q->orWhereHas('warehouseStocks', function ($wq) use ($tok, $warehouseIds, $storageLocationIds) {
                    $wq->where('remarks', 'like', "%{$tok}%")
                        ->orWhere('variant_name', 'like', "%{$tok}%");
                    if (!empty($warehouseIds)) {
                        $wq->orWhereIn('warehouse_id', $warehouseIds);
                    }
                    if (!empty($storageLocationIds)) {
                        $wq->orWhereIn('storage_location_id', $storageLocationIds);
                    }
                });

                if (str_contains($tok, '-')) {
                    $parts = explode('-', $tok, 2);
                    $sPart = trim($parts[0]);
                    $rPart = trim($parts[1]);
                    if ($sPart !== '' && $rPart !== '') {
                        $q->orWhere(function ($sub) use ($sPart, $rPart) {
                            $sub->where('p_code', 'like', "%{$sPart}%")
                                ->where('rot_p_code', 'like', "%{$rPart}%");
                        });
                    }
                }
            });
        }
    }

    // ===== List page =====
    public function product(Request $request)
    {
        $query = Product::query()
            ->select([
                'id', 'item_name', 'item_code', 'item_number', 'image', 'size_mode',
                'pieces_per_box', 'alert_carton_quantity', 'height', 'width',
                'purchase_price_per_m2', 'price_per_m2', 'purchase_price_per_piece',
                'sale_price_per_piece', 'sale_price_per_box', 'wholesale_price',
                'p_code', 'rot_p_code', 'is_active',
                'category_id', 'sub_category_id', 'unit_id', 'brand_id', 'created_at'
            ])
            ->with([
                'category_relation:id,name',
                'sub_category_relation:id,name',
                'unit:id,name',
                'brand:id,name',
            ])
            ->withSum('warehouseStocks', 'total_pieces');

        // ── Filters ──
        if ($request->filled('search')) {
            $this->applyProductSearchFilter($query, $request->search);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $canViewProductCost = $this->canViewProductCost();

        // Fast AJAX response for live search / filter / pagination (skip heavy dropdown queries)
        if ($request->ajax() || $request->boolean('ajax')) {
            $tbodyHtml = view('admin_panel.product.partials.table_rows', compact('products', 'canViewProductCost'))->render();
            $mobileHtml = view('admin_panel.product.partials.mobile_cards', compact('products', 'canViewProductCost'))->render();
            $showingHtml = 'Showing <strong>' . ($products->firstItem() ?? 0) . '–' . ($products->lastItem() ?? 0) . '</strong> of <strong>' . $products->total() . '</strong> products';
            $linksHtml = (string) $products->appends($request->except('ajax'))->links();

            return response()->json([
                'tbody_html' => $tbodyHtml,
                'mobile_html' => $mobileHtml,
                'showing_html' => $showingHtml,
                'links_html' => $linksHtml,
                'total' => $products->total(),
                'active_count' => $products->getCollection()->where('is_active', 1)->count(),
                'inactive_count' => $products->getCollection()->where('is_active', 0)->count(),
            ]);
        }

        $categories           = Category::orderBy('name')->get();
        $brands               = Brand::orderBy('name')->get();
        $allProductsList      = Product::where('is_active', true)->select('id', 'item_name', 'item_code')->orderBy('item_name')->get();
        $warehousesList       = Warehouse::select('id', 'warehouse_name', 'location')->orderBy('warehouse_name')->get();
        $shopsList            = Branch::select('id', 'name', 'address')->orderBy('name')->get();
        $storageLocationsList = StorageLocation::select('id', 'warehouse_id', 'branch_id', 'name', 'code', 'type')->orderBy('name')->get();

        $dueCycleCount = Product::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('next_count_date')
                  ->orWhere('next_count_date', '<=', Carbon::today()->toDateString());
            })->count();

        return view('admin_panel.product.index', compact('products', 'categories', 'brands', 'allProductsList', 'warehousesList', 'shopsList', 'storageLocationsList', 'dueCycleCount', 'canViewProductCost'));
    }

    private function canViewProductCost(): bool
    {
        $user = Auth::user();

        return $user !== null
            && $user->hasAnyRole(['Admin', 'Super Admin', 'admin', 'superAdmin'])
            && $user->can('products.view_cost');
    }

    public function posItemList(Request $request)
    {
        $perPage = 25;
        $page = max(1, (int) $request->input('page', 1));
        $offset = ($page - 1) * $perPage;
        $targetCount = $offset + $perPage + 1; // +1 to detect has_more without full scan

        $search = trim((string) $request->input('search', ''));
        $searchTokens = $search !== '' ? preg_split('/[\s\/,]+/', strtolower($search), -1, PREG_SPLIT_NO_EMPTY) : [];
        $filter = $request->input('status', 'all');

        $query = Product::with([
            'brand',
            'warehouseStocks.warehouse',
            'warehouseStocks.storageLocation',
        ])->withSum('warehouseStocks', 'total_pieces')
          ->latest();

        if ($search !== '') {
            $this->applyProductSearchFilter($query, $search);
        }

        if ($filter === 'active') {
            $query->where('is_active', true);
        } elseif ($filter === 'inactive') {
            $query->where('is_active', false);
        }

        $collectedRows = [];
        $query->chunk(25, function ($productsChunk) use (&$collectedRows, $targetCount, $searchTokens, $filter) {
            foreach ($productsChunk as $p) {
                $vars = json_decode($p->color, true);
                $hasVars = is_array($vars) && count($vars) > 0;
                $rowsList = $hasVars ? $vars : [null];

                $wsLocStr = $p->warehouseStocks->map(function ($ws) {
                    return trim(($ws->remarks ?? '') . ' ' . ($ws->warehouse->warehouse_name ?? '') . ' ' . ($ws->warehouse->location ?? '') . ' ' . ($ws->storageLocation->name ?? '') . ' ' . ($ws->storageLocation->code ?? ''));
                })->implode(' ');

                foreach ($rowsList as $v) {
                    $isVar          = is_array($v);
                    $itemNo         = $isVar ? (($v['serial_no'] ?? '') ?: (($v['item_number'] ?? '') ?: ($p->item_number ?: $p->item_code))) : ($p->item_number ?: $p->item_code);
                    $uniqueSerialNo = $isVar ? ($v['item_number'] ?? '') : ($p->item_number ?? '');
                    $attrVal        = $isVar ? ($v['color'] ?? '') : '';
                    $sizeVal        = $isVar ? ($v['size'] ?? '') : ($p->size_mode ?? '');
                    $locVal         = $isVar ? ($v['location'] ?? '') : '';
                    $qty            = $isVar ? (float) ($v['stock'] ?? 0) : (float) ($p->warehouse_stocks_sum_total_pieces ?? $p->total_stock_qty ?? 0);
                    $skyP           = $isVar ? ($v['sky_p_code'] ?? ($v['p_code'] ?? '')) : ($p->p_code ?? '');
                    $rotP           = $isVar ? ($v['rot_p_code'] ?? '') : ($p->rot_p_code ?? '');
                    $pCode          = ($skyP && $rotP) ? "{$skyP}-{$rotP}" : ($skyP ?: $rotP);
                    $price          = $isVar ? number_format((float) ($v['sale_price'] ?? $p->sale_price_per_piece ?? 0), 2) : number_format((float) ($p->sale_price_per_piece ?? 0), 2);
                    $varActive      = $isVar ? (($v['is_active'] ?? 1) == 1 && $p->is_active) : (bool) $p->is_active;
                    $varNameStr     = $isVar ? ($v['name'] ?? '') : '';

                    // Combine all attributes into a single display string
                    $allAttributes  = '';
                    if ($varNameStr !== '' && preg_match('/\(([^()]+)\)\s*$/', $varNameStr, $attrMatch)) {
                        $allAttributes = trim($attrMatch[1]);
                    }
                    if ($allAttributes === '') {
                        $allAttributes = implode(' / ', array_filter(
                            [$attrVal, $sizeVal],
                            fn($val) => $val !== '' && $val !== '-' && $val !== 'std'
                        ));
                    }
                    $rawImg         = $isVar ? (!empty($v['image']) ? $v['image'] : '') : ($p->image ?: $p->web_main_image);
                    $imageUrl       = '';
                    if (!empty($rawImg)) {
                        $imageUrl = str_starts_with($rawImg, 'http') ? $rawImg : asset('uploads/products/' . ltrim($rawImg, '/'));
                    }
                    $salesDesc      = ($isVar && !empty($v['sales_desc'])) ? trim((string)$v['sales_desc']) : ($varNameStr ?: $p->item_name);

                    if ($filter === 'active' && !$varActive) continue;
                    if ($filter === 'inactive' && $varActive) continue;
                    if ($filter === 'in_stock' && $qty <= 0) continue;
                    if ($filter === 'out_of_stock' && $qty > 0) continue;

                    $searchHay = strtolower(trim(implode(' ', array_filter([
                        $itemNo,
                        $uniqueSerialNo,
                        $p->item_code ?? '',
                        $p->item_number ?? '',
                        $p->barcode_path ?? '',
                        $p->item_name ?? '',
                        $p->brand->name ?? '',
                        $varNameStr,
                        $salesDesc,
                        $allAttributes,
                        $attrVal,
                        $sizeVal,
                        $locVal,
                        $p->remarks ?? '',
                        $wsLocStr,
                        $pCode,
                    ]))));

                    if (!empty($searchTokens)) {
                        $allMatch = true;
                        foreach ($searchTokens as $tok) {
                            if (!str_contains($searchHay, $tok)) {
                                $allMatch = false;
                                break;
                            }
                        }
                        if (!$allMatch) continue;
                    }

                    $collectedRows[] = [
                        'product_id'       => $p->id,
                        'varActive'        => $varActive,
                        'qty'              => $qty,
                        'qty_display'      => rtrim(rtrim(number_format($qty, 2, '.', ''), '0'), '.') ?: '0',
                        'edit_url'         => route('products.edit', $p->id),
                        'print_url'        => route('product.barcode', $p->id),
                        'search_hay'       => $searchHay,
                        'item_no'          => $itemNo,
                        'unique_serial_no' => $uniqueSerialNo,
                        'image_url'        => \App\Http\Controllers\VariantImageController::resolveImageUrl($isVar ? ($v['image'] ?? ($p->image ?: $p->web_main_image)) : ($p->image ?: $p->web_main_image)),
                        'image_url'        => $imageUrl,
                        'item_name'        => $p->item_name,
                        'sales_desc'       => $salesDesc,
                        'brand_name'       => $p->brand->name ?? '',
                        'attr_val'         => $allAttributes,
                        'size_val'         => $sizeVal,
                        'loc_val'          => $locVal,
                        'p_code'           => $pCode,
                        'price'            => $price,
                    ];

                    if (count($collectedRows) >= $targetCount) {
                        return false; // Stop chunking early
                    }
                }
            }
        });

        $rows = array_slice($collectedRows, $offset, $perPage);
        $hasMore = count($collectedRows) > ($offset + $perPage);
        $currentPage = $page;

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'html' => view('admin_panel.product.partials.pos_item_rows', compact('rows'))->render(),
                'has_more' => $hasMore,
                'next_page' => $page + 1,
                'count' => count($rows),
            ]);
        }

        $categories = Category::orderBy('name')->get();
        $brands     = Brand::orderBy('name')->get();

        return view('admin_panel.product.pos_item_list', compact('rows', 'hasMore', 'currentPage', 'categories', 'brands'));
    }

    public function productview($id)
    {
        $canViewProductCost = $this->canViewProductCost();
        $product = Product::with([
            'category_relation',
            'sub_category_relation',
            'brand',
            'unit',
            'warehouseStocks',
        ])->find($id);

        if (! $product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Calculate derived fields
        $totalPieces = $product->warehouseStocks->sum('total_pieces');
        $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;

        $boxes = 0;
        $loose = 0;

        if ($product->size_mode === 'by_cartons' || $product->size_mode === 'by_size') {
            $boxes = floor($totalPieces / $ppb);
            $loose = $totalPieces % $ppb;
        } else {
            // For by_pieces, boxes is essentially the piece count if we treat it largely
            // But strict interpretation:
            $boxes = $totalPieces;
            $loose = 0;
        }

        // Append these purely for the view (not saved in DB)
        $product->setAttribute('calculated_total_stock_qty', $totalPieces);
        $product->setAttribute('calculated_boxes_quantity', $boxes);
        $product->setAttribute('calculated_loose_pieces', $loose);

        if ($product->color) {
            $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
            if (is_array($parsed) && count($parsed) > 0 && is_array($parsed[0])) {
                $sales = \Illuminate\Support\Facades\DB::table('sale_items')->where('product_id', $id)->get();
                $purchases = \Illuminate\Support\Facades\DB::table('purchase_items')->where('product_id', $id)->get();
                $returns = \Illuminate\Support\Facades\DB::table('sale_return_items')->where('product_id', $id)->get();
                $purchReturns = \Illuminate\Support\Facades\DB::table('purchase_return_items')->where('product_id', $id)->get();

                foreach ($parsed as &$v) {
                    $vPpb = isset($v['conv_factor']) && (float)$v['conv_factor'] > 0 ? (float)$v['conv_factor'] : $ppb;
                    $vInitial = (float)($v['stock'] ?? 0);
                    if ($product->size_mode === 'by_cartons') {
                        $vInitial = $vInitial * $vPpb;
                    }

                    $sold = 0;
                    foreach ($sales as $s) {
                        if ($this->matchSaleItemToVariant($s, $v)) {
                            $sold += (float)$s->total_pieces;
                        }
                    }

                    $purchased = 0;
                    foreach ($purchases as $pi) {
                        if ($this->matchSaleItemToVariant($pi, $v)) {
                            $pUnit = strtolower(trim($pi->unit ?? ''));
                            if (in_array($pUnit, ['carton', 'ctn', 'box'])) {
                                $purchased += ((float)$pi->qty) * $vPpb;
                            } else {
                                $purchased += (float)$pi->qty;
                            }
                        }
                    }

                    $returned = 0;
                    foreach ($returns as $r) {
                        if ($this->matchSaleItemToVariant($r, $v)) {
                            $returned += (float)$r->qty;
                        }
                    }

                    $pReturned = 0;
                    foreach ($purchReturns as $pr) {
                        if ($this->matchSaleItemToVariant($pr, $v)) {
                            $pReturned += (float)$pr->qty;
                        }
                    }

                    $vBalance = max(0, $vInitial + $purchased - $sold + $returned - $pReturned);
                    $v['stock'] = $vBalance;
                    $v['current_stock'] = $vBalance;
                    if (empty($v['sky_p_code'])) {
                        $v['sky_p_code'] = !empty($v['p_code']) ? $v['p_code'] : PCodeService::encode($v['sale_price'] ?? 0);
                    }
                    if (empty($v['rot_p_code'])) {
                        $v['rot_p_code'] = PCodeService::encode($v['wholesale_price'] ?? 0);
                    }
                    if (empty($v['p_code'])) {
                        $v['p_code'] = $v['sky_p_code'];
                    }
                    if (empty($v['location'])) {
                        $v['location'] = !empty($v['rack_shelf']) ? $v['rack_shelf'] : (!empty($product->remarks) ? $product->remarks : '');
                    }
                }
                $product->color = $parsed;
            }
        }

        if (empty($product->p_code)) {
            $product->p_code = PCodeService::encode($product->sale_price_per_piece ?: ($product->sale_price_per_box ?? 0));
        }
        if (empty($product->rot_p_code)) {
            $product->rot_p_code = PCodeService::encode($product->wholesale_price ?? 0);
        }

        // Attach physical location breakdown across warehouses
        $locationBreakdown = [];
        if ($product->warehouseStocks) {
            foreach ($product->warehouseStocks as $ws) {
                $whName = $ws->warehouse ? $ws->warehouse->warehouse_name : ('Warehouse #' . $ws->warehouse_id);
                $whLoc  = $ws->warehouse ? ($ws->warehouse->location ?? '') : '';
                $locationBreakdown[] = [
                    'warehouse_id'       => $ws->warehouse_id,
                    'warehouse_name'     => $whName,
                    'warehouse_location' => $whLoc,
                    'total_pieces'       => (float)$ws->total_pieces,
                    'quantity'           => (float)$ws->quantity,
                    'rack_shelf'         => $ws->remarks ?? '',
                ];
            }
        }
        $product->setAttribute('location_breakdown', $locationBreakdown);
        $product->setAttribute('cycle_count_metrics', $this->calculateCycleCountMetrics($product));

        if (! $canViewProductCost) {
            $product->makeHidden([
                'purchase_price',
                'purchase_price_per_box',
                'purchase_price_per_piece',
                'purchase_price_per_m2',
                'purchase_discount_percent',
                'average_purchase_price',
                'avg_cost',
                'cost',
                'cost_price',
            ]);

            $variants = $product->color;
            if (is_array($variants)) {
                foreach ($variants as &$variant) {
                    if (is_array($variant)) {
                        unset(
                            $variant['purch_price'],
                            $variant['purchase_price'],
                            $variant['purchase_price_per_box'],
                            $variant['purchase_price_per_piece'],
                            $variant['purchase_price_per_m2'],
                            $variant['cost'],
                            $variant['cost_price']
                        );
                    }
                }
                unset($variant);
                $product->color = $variants;
            }
        }

        $product->setAttribute('can_view_cost', $canViewProductCost);

        return response()->json($product);
    }

    // //////////////////////

    // /////////////////////////

    // ===== Create page =====
    public function view_store()
    {
        $categories = Category::select('id', 'name')->get();
        $units = Unit::orderBy('name')->get();
        $brands = Brand::select('id', 'name')->get();
        $warehouses = Warehouse::select('id', 'warehouse_name')->get();
        $branches = Branch::select('id', 'name')->get();
        $storageLocations = StorageLocation::with(['warehouse:id,warehouse_name', 'branch:id,name'])->orderBy('name')->get();
        $packageTypes = PackageType::orderBy('pieces_per_box', 'asc')->get();

        return view('admin_panel.product.create', compact('categories', 'units', 'brands', 'warehouses', 'branches', 'storageLocations', 'packageTypes'));
    }

    public function storePackageType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'pieces_per_box' => 'required|numeric|min:1',
        ]);

        $pkg = PackageType::firstOrCreate(
            ['name' => trim($request->name)],
            ['pieces_per_box' => (int) $request->pieces_per_box]
        );

        return response()->json([
            'status' => 'success',
            'success' => true,
            'message' => 'Standard packaging created successfully',
            'package_type' => $pkg,
            'id' => $pkg->id,
            'name' => $pkg->name,
            'pieces_per_box' => $pkg->pieces_per_box,
        ]);
    }

    // ===== Dependent subcategories =====
    public function getSubcategories($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)->get();

        return response()->json($subcategories);
    }

    public function getAllSubcategoriesJson()
    {
        return response()->json(Subcategory::orderBy('name')->get(['id', 'name']));
    }

    public function getCategoriesJson()
    {
        return response()->json(Category::orderBy('name')->get(['id', 'name']));
    }

    public function getProductsByCategory(Request $request)
    {
        $categoryId = $request->get('category_id');
        $search = trim((string)($request->get('search') ?? $request->get('q') ?? ''));

        $query = Product::where('is_active', true)
            ->where('can_be_sold', 1)
            ->select('id', 'item_name', 'item_code', 'item_number', 'sale_price_per_piece', 'wholesale_price', 'color', 'p_code', 'rot_p_code', 'category_id', 'image', 'web_main_image')
            ->withSum('warehouseStocks', 'total_pieces');

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('item_number', 'like', "%{$search}%")
                    ->orWhere('p_code', 'like', "%{$search}%")
                    ->orWhere('rot_p_code', 'like', "%{$search}%")
                    ->orWhere('barcode_path', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%");
            });

            // Priority ordering for search by variant item number / SKU / name
            $exactItemNumJson1 = '%"item_number":"' . $search . '"%';
            $exactItemNumJson2 = '%"item_no":"' . $search . '"%';
            $query->orderByRaw("
                CASE 
                    WHEN item_number = ? THEN 1
                    WHEN color LIKE ? OR color LIKE ? THEN 2
                    WHEN item_code = ? THEN 3
                    WHEN item_number LIKE ? THEN 4
                    WHEN item_name LIKE ? THEN 5
                    ELSE 6
                END ASC
            ", [$search, $exactItemNumJson1, $exactItemNumJson2, $search, "{$search}%", "{$search}%"]);
        } else {
            $query->orderBy('item_name');
        }

        $limit = !empty($search) ? 100 : 500;
        $products = $query->limit($limit)->get();

        $result = $products->map(function ($p) {
            $stock = (float) ($p->warehouse_stocks_sum_total_pieces ?? 0);
            $hasVariants = false;
            $variantNumbers = [];
            $variantItems = [];

            if ($p->color) {
                try {
                    $parsed = is_string($p->color) ? json_decode($p->color, true) : $p->color;
                    if (is_string($parsed)) {
                        $parsed = json_decode($parsed, true);
                    }
                    if (is_array($parsed) && count($parsed) > 0 && isset($parsed[0]['name'])) {
                        $hasVariants = true;
                        foreach ($parsed as $v) {
                            $vNum = trim((string)($v['item_number'] ?? ($v['item_no'] ?? '')));
                            if ($vNum !== '') {
                                $variantNumbers[] = $vNum;
                            }
                            $variantItems[] = [
                                'item_number' => $vNum,
                                'serial_no' => $v['serial_no'] ?? '',
                                'name' => $v['name'] ?? '',
                                'color' => $v['color'] ?? '',
                                'size' => $v['size'] ?? '',
                            ];
                        }
                    }
                } catch (\Exception $e) {}
            }

            $imageUrl = $p->image_url;

            $rotPCode = !empty($p->rot_p_code) ? $p->rot_p_code : PCodeService::encode($p->wholesale_price ?? 0);

            return [
                'id' => $p->id,
                'name' => $p->item_name,
                'sku' => $p->item_code ?? '',
                'item_number' => (string)($p->item_number ?? ''),
                'variant_numbers' => $variantNumbers,
                'variant_items' => $variantItems,
                'price' => (float) ($p->sale_price_per_piece ?? 0),
                'stock' => $stock,
                'stock_pieces' => $stock,
                'has_variants' => $hasVariants,
                'color' => $p->color,
                'p_code' => $p->p_code ?? '',
                'sky_p_code' => $p->p_code ?? '',
                'rot_p_code' => $rotPCode,
                'category_id' => $p->category_id,
                'image' => $imageUrl,
            ];
        });

        return response()->json(['products' => $result]);
    }

    public function getBrandsJson()
    {
        return response()->json(Brand::orderBy('name')->get(['id', 'name']));
    }

    // ===== Barcode =====
    public function generateBarcode(Request $request)
    {
        $barcodeNumber = $request->filled('code') ? $request->code : rand(100000000000, 999999999999);
        $barcodePNG = (new DNS1D)->getBarcodePNG($barcodeNumber, 'C39', 3, 50);
        $barcodeImage = 'data:image/png;base64,'.$barcodePNG;

        return response()->json([
            'barcode_number' => $barcodeNumber,
            'barcode_image' => $barcodeImage,
        ]);
    }

    // ===== Store product =====
    // ===== Store product =====
    public function store_product(Request $request)
    {
        if (! Auth::id()) {
            return $request->wantsJson()
                ? response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401)
                : redirect()->route('login');
        }

        // 1. Validate
        $validation = $this->validateProductRequest($request);
        if ($validation->fails()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'errors' => $validation->errors()], 422);
            }

            return redirect()->back()->withErrors($validation)->withInput();
        }

        $mode = $request->size_mode;

        // Initialize variables
        $height = 0;
        $width = 0;
        $piecesPerBox = 0;
        $boxesQuantity = 0;
        $loosePieces = 0;
        $pieceQuantity = 0;

        $totalM2 = 0;
        $totalStockQty = 0;
        $m2PerPiece = 0;
        $piecesPerM2 = 0; // New: How many pieces fit in 1 m²

        // Pricing Vars
        $pricePerM2 = 0;
        $purchasePricePerM2 = 0;

        $salePricePerBox = 0;
        $purchasePricePerPiece = 0;
        $purchasePricePerBox = 0;
        $salePricePerPiece = 0;

        $totalPrice = 0;
        $totalPurchasePrice = 0;

        if ($mode === 'by_size') {
            // By Size Mode
            $height = (float) $request->height;
            $width = (float) $request->width;
            $piecesPerBox = (int) $request->pieces_per_box;
            $boxesQuantity = (int) $request->boxes_quantity;
            // No loose pieces in by_size usually, but if needed add here

            // Pricing inputs
            $pricePerM2 = (float) $request->price_per_m2;
            $purchasePricePerM2 = (float) $request->purchase_price_per_m2;

            $m2PerPiece = ($height * $width) / 10000;
            $m2PerBox = $m2PerPiece * $piecesPerBox;
            $totalM2 = $m2PerBox; // Storing m2 per box as requested instead of total stock m2

            // Store m2 per piece (0.72) directly as requested, even though column name is pieces_per_m2
            $piecesPerM2 = $m2PerPiece;

            $totalStockQty = $boxesQuantity * $piecesPerBox; // Store in Pieces

            // Prices calculated from m²
            $salePricePerPiece = $m2PerPiece * $pricePerM2;
            $salePricePerBox = $m2PerBox * $pricePerM2;
            $purchasePricePerPiece = $m2PerPiece * $purchasePricePerM2;
            $purchasePricePerBox = $m2PerBox * $purchasePricePerM2;

        } elseif ($mode === 'by_cartons') {
            // By Cartons Mode
            $piecesPerBox = (int) $request->pieces_per_box;
            if ($piecesPerBox <= 0) $piecesPerBox = 1;
            
            $boxesQuantityRaw = (string) $request->boxes_quantity;
            $loosePieces = (int) $request->loose_pieces;
            
            if (strpos($boxesQuantityRaw, '.') !== false) {
                $parts = explode('.', $boxesQuantityRaw);
                $boxesQuantity = (int)($parts[0] ?? 0);
                $looseFromDec = (int)($parts[1] ?? 0);
                $totalStockQty = ($piecesPerBox * $boxesQuantity) + $looseFromDec + $loosePieces;
            } else {
                $boxesQuantity = (int) $request->boxes_quantity;
                $totalStockQty = ($piecesPerBox * $boxesQuantity) + $loosePieces;
            }

            $inputSaleCtn = (float) $request->sale_price_per_box;
            $inputPurchCtn = (float) $request->purchase_price_per_piece;

            $salePricePerBox = $inputSaleCtn;
            $salePricePerPiece = $piecesPerBox > 1 ? ($inputSaleCtn / $piecesPerBox) : $inputSaleCtn;

            $purchasePricePerBox = $inputPurchCtn;
            $purchasePricePerPiece = $piecesPerBox > 1 ? ($inputPurchCtn / $piecesPerBox) : $inputPurchCtn;

        } else {
            // Treat by_pieces, by_kg, by_meter, by_gm as piece-based mode
            $pieceQuantity = (float) $request->piece_quantity;
            $piecesPerBox = 1;
            $boxesQuantity = $pieceQuantity;
            $totalStockQty = $pieceQuantity;

            $inputSalePc = $request->filled('sale_price_per_piece')
                ? (float) $request->sale_price_per_piece
                : (float) $request->sale_price_per_box;
            $inputPurchPc = (float) $request->purchase_price_per_piece;

            $salePricePerPiece = $inputSalePc;
            $salePricePerBox = $inputSalePc;
            $purchasePricePerPiece = $inputPurchPc;
            $purchasePricePerBox = $inputPurchPc;
        }

        $userId = Auth::id();

        // Auto item_code
        $lastProduct = Product::orderBy('id', 'desc')->first();
        $nextCode = $lastProduct ? ('ITEM-'.str_pad($lastProduct->id + 1, 4, '0', STR_PAD_LEFT)) : 'ITEM-0001';

        // Image upload
        if ($request->hasFile('image')) {
            $destDir = public_path('uploads/products');
            if (!file_exists($destDir)) {
                @mkdir($destDir, 0777, true);
            }
            $file = $request->file('image');
            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($destDir, $filename);

            // Also keep a copy in root uploads if running in public_html/root mode
            $rootUploadsDir = base_path('uploads/products');
            if (realpath(base_path()) !== realpath(public_path()) && file_exists(base_path('index.php'))) {
                if (!file_exists($rootUploadsDir)) {
                    @mkdir($rootUploadsDir, 0777, true);
                }
                @copy($destDir . DIRECTORY_SEPARATOR . $filename, $rootUploadsDir . DIRECTORY_SEPARATOR . $filename);
            }

            $imagePath = $filename;
        } elseif ($request->file('image') && !$request->file('image')->isValid()) {
            $uploadError = $request->file('image')->getErrorMessage();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Image upload failed: ' . $uploadError . '. Check server upload_max_filesize limit.'], 422);
            }
            return redirect()->back()->withErrors(['image' => 'Image upload failed: ' . $uploadError]);
        } else {
            $imagePath = null;
        }

        // Master Unit & Packaging Resolution
        $uomPayload = app(\App\Services\StockService::class)->normalizeUomData($request->uom_data);
        $uomBaseName = is_array($uomPayload['base_unit'] ?? null)
            ? ($uomPayload['base_unit']['name'] ?? null)
            : ($uomPayload['base_unit_name'] ?? null);
        $masterUnit = $this->resolveMasterUnit($request->unit_id ?? $request->unit, $uomBaseName);
        $masterUnitId = $masterUnit ? $masterUnit->id : null;
        $masterUnitName = $masterUnit ? $masterUnit->name : ($uomBaseName ?: 'Pcs');

        $packingType = $request->packing_type ?? 'standard';
        $packingName = null;
        if ($packingType === 'custom') {
            $packingName = $request->custom_packing_name ?: 'Custom';
            $customPpb = (int) ($request->custom_pieces_per_box ?? $request->pieces_per_box ?? 1);
            if ($customPpb > 0) {
                $piecesPerBox = $customPpb;
            }
        } else {
            if ($request->filled('package_type_id')) {
                $pkg = PackageType::find($request->package_type_id);
                if ($pkg) {
                    $packingName = $pkg->name;
                    if ($pkg->pieces_per_box > 0) {
                        $piecesPerBox = (int) $pkg->pieces_per_box;
                    }
                }
            }
            if (!$packingName) {
                $packingName = $request->packing_name ?? 'Standard';
            }
        }
        if ($piecesPerBox <= 0) {
            $piecesPerBox = (int) ($request->pieces_per_box ?? 1);
            if ($piecesPerBox <= 0) $piecesPerBox = 1;
        }

        DB::transaction(function () use ($request, $userId, $nextCode, $imagePath, $mode, $height, $width, $piecesPerBox, $boxesQuantity,
            $totalM2, $pricePerM2, $purchasePricePerM2, $totalStockQty, $piecesPerM2,
            $salePricePerPiece, $salePricePerBox, $purchasePricePerPiece, $purchasePricePerBox,
            $masterUnitId, $masterUnitName, $packingType, $packingName) {

            $variants = [];
            if ($request->has('variant_name')) {
                $names = $request->variant_name;
                $sizes = $request->variant_size;
                $colors = $request->variant_color;
                $stocks = $request->variant_stock;
                $sale_prices = $request->variant_sale_price;
                $wholesale_prices = $request->variant_wholesale_price;
                $weight_factors = $request->variant_weight_per_piece;
                $purch_prices = $request->variant_purchase_price;
                $alerts = $request->variant_alert_qty;
                $barcodes = $request->variant_barcode;
                $conv_factors = $request->variant_conv_factor;
                $is_bases = $request->variant_is_base;
                $units = $request->variant_unit;
                $refs = $request->variant_ref;
                $locations = $request->variant_location ?? [];
                $serial_nos = $request->variant_serial_no ?? [];
                $item_numbers = $request->variant_item_number ?? [];
                $variant_pcodes = $request->variant_p_code ?? [];
                $variant_sky_pcodes = $request->variant_sky_pcode ?? ($request->variant_p_code ?? []);
                $variant_rot_pcodes = $request->variant_rot_pcode ?? [];
                $variant_images = $request->input('variant_image', []);
                $variant_is_actives = $request->input('variant_is_active', []);
                $variant_attributes = $request->input('variant_attributes', []);
                $variant_sales_descs = $request->input('variant_sales_desc', []);
                $variant_uom_data = $request->input('variant_uom_data', []);
                $prefix = \App\Services\VariantSerialService::generatePrefix($request->product_name ?? 'Product');

                // Validate Conv Factors if Weight Unit is selected
                if (in_array($mode, ['by_kg', 'by_gm', 'by_ton'])) {
                    $factors = [];
                    $baseCount = 0;
                    for ($i = 0; $i < count($names); $i++) {
                        if (!empty($names[$i])) {
                            $factor = (float)($conv_factors[$i] ?? 0);
                            $isBase = (int)($is_bases[$i] ?? 0);
                            if ($factor <= 0) {
                                throw new \Exception("Conversion Factor must be greater than 0.");
                            }
                            if ($isBase === 1) {
                                $baseCount++;
                                if ($factor != 1) {
                                    throw new \Exception("Base variant must have Conversion Factor exactly equal to 1.");
                                }
                                // Base factor is not added to duplicate list
                            } else {
                                // Non‑base variant: ensure uniqueness
                                if (in_array((string)$factor, $factors, true)) {
                                    throw new \Exception("Duplicate Conversion Factor found: " . $factor);
                                }
                                $factors[] = (string)$factor;
                            }
                        }
                    }
                    if ($baseCount !== 1) {
                        throw new \Exception("Exactly one Base Variant is required for weight units.");
                    }
                }

                $variantStockSum = 0;
                $baseConvForCarton = null;
                for ($i = 0; $i < count($names); $i++) {
                    if (!empty($names[$i])) {
                        $vStockRaw = (string)($stocks[$i] ?? '0');
                        $vStock = (float)$vStockRaw;
                        $vConvFactor = (float)($conv_factors[$i] ?? 0);
                        $isBase = (int)($is_bases[$i] ?? 0);
                        if ($vConvFactor <= 0) $vConvFactor = 1;

                        if (in_array($mode, ['by_kg', 'by_gm', 'by_ton'])) {
                            if ($isBase === 1) {
                                $variantStockSum += $vStock;
                            }
                        } elseif ($mode === 'by_cartons') {
                            if ($isBase === 1 || $baseConvForCarton === null) {
                                $baseConvForCarton = $vConvFactor;
                            }
                            if (strpos($vStockRaw, '.') !== false) {
                                $parts = explode('.', $vStockRaw);
                                $boxes = (int)($parts[0] ?? 0);
                                $loose = (int)($parts[1] ?? 0);
                                $variantStockSum += ($boxes * $vConvFactor) + $loose;
                            } else {
                                $variantStockSum += ($vStock * $vConvFactor);
                            }
                        } else {
                            $variantStockSum += $vStock;
                        }

                        $vSalePrice = (float)($sale_prices[$i] ?? 0);
                        $vPurchPrice = (float)($purch_prices[$i] ?? 0);
                        $vWholesalePrice = (float)($wholesale_prices[$i] ?? 0);

                        if (($mode === 'by_cartons' || strtolower($units[$i] ?? '') === 'carton') && $vConvFactor > 1) {
                            $vSalePrice = round($vSalePrice / $vConvFactor, 4);
                            $vPurchPrice = round($vPurchPrice / $vConvFactor, 4);
                            $vWholesalePrice = round($vWholesalePrice / $vConvFactor, 4);
                        }

                        $rawSerial = trim((string)($serial_nos[$i] ?? ''));
                        $vSerial = $rawSerial !== '' ? $rawSerial : sprintf('%s-%04d', $prefix, count($variants) + 1);
                        $vItemNumber = trim((string)($item_numbers[$i] ?? ''));

                        $vSkyPCode = PCodeService::encode($vSalePrice);
                        $vRotPCode = PCodeService::encode($vWholesalePrice);
                        $vImage = $this->resolveVariantImagePath($request, $i, $variant_images);
                        $vAttrs = null;
                        if (!empty($variant_attributes[$i])) {
                            $decodedAttrs = is_string($variant_attributes[$i]) ? json_decode($variant_attributes[$i], true) : $variant_attributes[$i];
                            if (is_array($decodedAttrs) && !empty($decodedAttrs)) {
                                $vAttrs = $decodedAttrs;
                            }
                        }

                        $vRowData = [
                            'name' => $names[$i],
                            'sales_desc' => trim((string)($variant_sales_descs[$i] ?? '')),
                            'item_number' => $vItemNumber,
                            'size' => $sizes[$i] ?? '-',
                            'color' => $colors[$i] ?? '-',
                            'attributes' => $vAttrs,
                            'stock' => $vStock,
                            'sale_price' => $vSalePrice,
                            'wholesale_price' => $vWholesalePrice,
                            'weight_per_piece' => $weight_factors[$i] ?? 0,
                            'purch_price' => $vPurchPrice,
                            'alert' => $alerts[$i] ?? 0,
                            'barcode' => $barcodes[$i] ?? '',
                            'sku' => $refs[$i] ?? '',
                            'serial_no' => $vSerial,
                            'conv_factor' => $vConvFactor,
                            'is_base_variant' => $is_bases[$i] ?? 0,
                            'unit' => !empty($units[$i]) ? $units[$i] : $masterUnitName,
                            'location' => $locations[$i] ?? '',
                            'p_code' => $vSkyPCode,
                            'sky_p_code' => $vSkyPCode,
                            'rot_p_code' => $vRotPCode,
                            'image' => $vImage,
                            'image_updated_by' => $vImage !== '' ? (Auth::user()->name ?? 'Admin') : null,
                            'image_updated_at' => $vImage !== '' ? now()->format('Y-m-d H:i:s') : null,
                            'is_active' => isset($variant_is_actives[$i]) ? ((int)$variant_is_actives[$i] ? 1 : 0) : 1,
                        ];
                        if (!empty($variant_uom_data[$i])) {
                            $normVarUom = app(\App\Services\StockService::class)->normalizeUomData($variant_uom_data[$i]);
                            if (is_array($normVarUom) && (!empty($normVarUom['units']) || !empty($normVarUom['base_unit']) || !empty($normVarUom['base_unit_name']))) {
                                $vRowData['uom_data'] = $normVarUom;
                            }
                        }
                        $variants[] = $vRowData;
                    }
                }

                // Per-variant active/inactive state is already captured via variant_is_active[] above.
                    
                    if (count($variants) > 0) {
                        $totalStockQty = $variantStockSum;
                        if ($mode === 'by_cartons' && $baseConvForCarton) {
                            $piecesPerBox = (int)$baseConvForCarton;
                        }
                        $boxesQuantity = $piecesPerBox > 0 ? $totalStockQty / $piecesPerBox : $totalStockQty;

                        $baseVariant = collect($variants)->firstWhere('is_base_variant', 1) ?? $variants[0];
                        if ($baseVariant) {
                            if ((float) ($baseVariant['sale_price'] ?? 0) > 0 && ($salePricePerPiece <= 0 || $mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton')) {
                                $salePricePerPiece = (float) ($baseVariant['sale_price'] ?? 0);
                            }
                            if ((float) ($baseVariant['purch_price'] ?? 0) > 0 && ($purchasePricePerPiece <= 0 || $mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton')) {
                                $purchasePricePerPiece = (float) ($baseVariant['purch_price'] ?? 0);
                            }
                            if ($mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton') {
                                $purchasePricePerBox = round($purchasePricePerPiece * $piecesPerBox, 2);
                                $salePricePerBox = round($salePricePerPiece * $piecesPerBox, 2);
                            }
                        }
                    }
                }

                $skyPrice = $salePricePerPiece > 0 ? $salePricePerPiece : (float)($request->retail_price ?? ($request->sale_price_per_piece ?? 0));
                $rotPrice = (float)($request->wholesale_price ?: (!empty($variants) ? ($baseVariant['wholesale_price'] ?? 0) : 0));
                $productSkyPCode = PCodeService::encode($skyPrice);
                $productRotPCode = PCodeService::encode($rotPrice);

                $cleanAttributesData = null;
                if ($request->filled('attributes_data')) {
                    $rawAttr = $request->attributes_data;
                    if (is_string($rawAttr)) {
                        $rawAttr = json_decode($rawAttr, true);
                        if (is_string($rawAttr)) $rawAttr = json_decode($rawAttr, true);
                    }
                    if (is_array($rawAttr) && !empty($rawAttr)) {
                        $cleanAttributesData = $rawAttr;
                    }
                }

                $firstVariantItemNumber = null;
                foreach ($variants as $vRow) {
                    if (!empty($vRow['item_number'])) {
                        $firstVariantItemNumber = $vRow['item_number'];
                        break;
                    }
                }
                $resolvedItemNumber = $firstVariantItemNumber ?? ($request->filled('item_number') ? trim((string)$request->item_number) : null);

                // Create product
                $product = Product::create([
                    'creater_id' => $userId,
                    'category_id' => $request->category_id,
                    'sub_category_id' => $request->sub_category_id,
                    'item_code' => !empty($request->reference) ? $request->reference : (!empty($request->item_code) ? $request->item_code : $nextCode),
                    'item_number' => $resolvedItemNumber,
                    'item_name' => $request->product_name,
                    'barcode_path' => $request->barcode ?? $request->barcode_path ?? rand(100000000000, 999999999999),
                    'p_code' => $productSkyPCode,
                    'rot_p_code' => $productRotPCode,
                'unit_id' => $masterUnitId,
                'packing_type' => $packingType,
                'packing_name' => $packingName,
                'brand_id' => $request->brand_id,
                'model' => $request->model,
                'image' => $imagePath,
                'color' => count($variants) > 0 ? json_encode($variants) : ($request->color ? json_encode($request->color) : null),
                'attributes_data' => $cleanAttributesData,
                'uom_data' => app(\App\Services\StockService::class)->normalizeUomData($request->uom_data),
                'purchase_discount_percent' => $request->purchase_discount_percent ?? 0,
                'sale_discount_percent' => $request->sale_discount_percent ?? 0,
                'alert_quantity' => $request->alert_quantity,
                'alert_carton_quantity' => $request->alert_carton_quantity,
                'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
                'can_be_sold' => $request->has('can_be_sold') ? ($request->boolean('can_be_sold') ? 1 : 0) : 1,
                'can_be_purchased' => $request->has('can_be_purchased') ? ($request->boolean('can_be_purchased') ? 1 : 0) : 1,

                // New Fields
                'size_mode' => $mode,
                'height' => $height,
                'width' => $width,
                'pieces_per_box' => $piecesPerBox,
                'pieces_per_m2' => $piecesPerM2,
                // 'boxes_quantity' => $boxesQuantity, // Removed: Not in DB
                // 'loose_pieces' => $loosePieces,     // Removed: Not in DB
                // 'piece_quantity' => $pieceQuantity, // Removed: Not in DB
                // 'total_stock_qty' => $totalStockQty, // Removed: Not in DB

                'total_m2' => $totalM2,

                // Prices
                'price_per_m2' => $pricePerM2,
                'purchase_price_per_m2' => $purchasePricePerM2,

                'sale_price_per_box' => $salePricePerBox,
                'sale_price_per_piece' => $salePricePerPiece,
                'wholesale_price' => $rotPrice,
                'weight_per_piece' => $request->weight_per_piece ?? 0,
                'purchase_price_per_piece' => $purchasePricePerPiece,
                'purchase_price_per_box' => $purchasePricePerBox,

                'is_part' => 0,
                'is_assembled' => 0,
                'is_web_visible' => $request->has('is_web_visible') ? 1 : 0,
                'show_on_homepage' => $request->has('show_on_homepage') ? 1 : 0,
                'auto_hide_out_of_stock' => $request->has('auto_hide_out_of_stock') ? 1 : 0,
                'promo_tag' => $request->promo_tag ?? $request->tags,
                'web_sale_price' => $request->web_sale_price,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($request->filled('attributes_data')) {
                $this->syncAttributesPayloadToMaster($request->attributes_data);
            }

            $stockService = app(\App\Services\StockService::class);
            $targetWh = null;
            if ($request->filled('warehouse_id')) {
                $targetWh = \App\Models\Warehouse::find($request->warehouse_id);
            }
            if (!$targetWh) {
                $targetWh = \App\Models\Warehouse::first() ?? \App\Models\Warehouse::create([
                    'warehouse_name' => 'Main Warehouse',
                    'location' => 'Main',
                ]);
            }

            if (count($variants) > 0) {
                $createdAnyVariantStock = false;
                foreach ($variants as $vIdx => $v) {
                    $vCf = (float) ($v['conv_factor'] ?? ($mode === 'by_cartons' ? $piecesPerBox : 1));
                    if ($vCf <= 0) $vCf = 1.0;

                    $vRaw = (string) ($v['stock'] ?? '0');
                    $vPieces = 0.0;
                    if (!in_array($mode, ['by_kg', 'by_gm', 'by_ton']) || (int) ($v['is_base_variant'] ?? 0) === 1 || $vCf == 1.0) {
                        if ($mode === 'by_cartons' && $vCf > 1 && strpos($vRaw, '.') !== false) {
                            [$b, $l] = array_pad(explode('.', $vRaw, 2), 2, 0);
                            $vPieces = ((int) $b * $vCf) + (int) $l;
                        } else {
                            $vPieces = (float) $vRaw * ($mode === 'by_cartons' ? $vCf : 1.0);
                        }
                    }

                    $vLoc = trim((string) ($v['location'] ?? ($request->remarks ?? '')));
                    if ($vPieces > 0 || $vLoc !== '') {
                        $stockService->setStock(
                            (int) $targetWh->id,
                            (int) $product->id,
                            (float) $vPieces,
                            null,
                            (int) $vIdx,
                            $vLoc ?: null,
                            'INIT',
                            (int) $product->id,
                            'Initial Stock',
                            'adjustment'
                        );
                        $createdAnyVariantStock = true;
                    }
                }

                if (!$createdAnyVariantStock) {
                    WarehouseStock::create([
                        'warehouse_id'        => $targetWh->id,
                        'product_id'          => $product->id,
                        'quantity'            => $boxesQuantity ?? 0,
                        'total_pieces'        => $totalStockQty,
                        'storage_location_id' => $stockService->resolveStorageLocationId($request->remarks, $targetWh->id),
                        'remarks'             => $request->filled('remarks') ? $request->remarks : 'Initial Stock',
                    ]);
                }
            } else {
                // Non-variant Warehouse Stock
                WarehouseStock::create([
                    'warehouse_id'        => $targetWh->id,
                    'product_id'          => $product->id,
                    'quantity'            => $boxesQuantity ?? 0,
                    'total_pieces'        => $totalStockQty,
                    'storage_location_id' => $stockService->resolveStorageLocationId($request->remarks, $targetWh->id),
                    'remarks'             => $request->filled('remarks') ? $request->remarks : 'Initial Stock',
                ]);

                // Log Stock Movement (Initial)
                if ($totalStockQty > 0) {
                    StockMovement::create([
                        'product_id' => $product->id,
                        'type'       => 'adjustment',
                        'qty'        => $totalStockQty,
                        'ref_type'   => 'INIT',
                        'note'       => 'Initial Stock',
                    ]);
                }
            }

            $stockService->syncProductTotals($product);

            // Upload Website Gallery Images
            if ($request->hasFile('web_images')) {
                foreach ($request->file('web_images') as $index => $file) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/products'), $fileName);

                    $rootUploadsDir = base_path('uploads/products');
                    if (realpath(base_path()) !== realpath(public_path()) && file_exists(base_path('index.php'))) {
                        if (!file_exists($rootUploadsDir)) {
                            @mkdir($rootUploadsDir, 0777, true);
                        }
                        @copy(public_path('uploads/products') . DIRECTORY_SEPARATOR . $fileName, $rootUploadsDir . DIRECTORY_SEPARATOR . $fileName);
                    }

                    \App\Models\ProductWebImage::create([
                        'product_id' => $product->id,
                        'image_path' => $fileName,
                        'sort_order' => $index
                    ]);
                }
            }
        });

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Product created successfully', 'product_id' => $product->id ?? null]);
        }

        return redirect()->back()->with('success', 'Product created successfully');
    }

    /*
    // ===== Parts search (for BOM modal) with real available qty =====
        public function searchPartName(Request $request)
    {
        $q = $request->get('q', '');

        $parts = Product::where('is_part', 1)
            ->leftJoin('stocks', 'stocks.product_id', '=', 'products.id')
            ->where(function ($x) use ($q) {
                $x->where('products.item_name', 'like', "%{$q}%")
                  ->orWhere('products.item_code', 'like', "%{$q}%");
            })
            ->groupBy('products.id', 'products.item_name', 'products.item_code', 'products.unit_id')
            ->selectRaw('products.id, products.item_name, products.item_code, products.unit_id, COALESCE(SUM(stocks.qty),0) as available_qty')
            ->limit(20)
            ->get();

        return response()->json($parts->map(function ($p) {
            return [
                'id'            => $p->id,
                'item_name'     => $p->item_name,
                'item_code'     => $p->item_code,
                'unit'          => optional(Unit::find($p->unit_id))->name ?? '',
                'available_qty' => (float)$p->available_qty,
            ];
        }));
    }
    */

    // ===== Update product =====
    public function update(Request $request, $id)
    {
        $userId = auth()->id();

        if ($request->wantsJson()) {
            $validation = $this->validateProductRequest($request);
            if ($validation->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validation->errors()], 422);
            }
            $validated = $validation->validated();
        } else {
            $validation = $this->validateProductRequest($request);
            $validation->validate();
        }

        $mode = $request->size_mode;

        // Initialize variables (defaults)
        $height = 0;
        $width = 0;
        $piecesPerBox = 0;
        $boxesQuantity = 0;
        $loosePieces = 0;
        $pieceQuantity = 0;

        $totalM2 = 0;
        $totalStockQty = 0;
        $m2PerPiece = 0;
        $piecesPerM2 = 0; // New: How many pieces fit in 1 m²

        $pricePerM2 = 0;
        $purchasePricePerM2 = 0;

        $salePricePerPiece = 0;
        $salePricePerBox = 0;
        $purchasePricePerPiece = 0;
        $purchasePricePerBox = 0;

        $totalPrice = 0;
        $totalPurchasePrice = 0;

        if ($mode === 'by_size') {
            $height = (float) $request->height;
            $width = (float) $request->width;
            $piecesPerBox = (int) $request->pieces_per_box;
            $boxesQuantity = (int) $request->boxes_quantity;

            // Pricing
            $pricePerM2 = (float) $request->price_per_m2;
            $purchasePricePerM2 = (float) $request->purchase_price_per_m2;

            $m2PerPiece = ($height * $width) / 10000;
            $m2PerBox = $m2PerPiece * $piecesPerBox;
            $totalM2 = $m2PerBox * $boxesQuantity;

            // Calculate pieces per m²
            $piecesPerM2 = $m2PerPiece > 0 ? (1 / $m2PerPiece) : 0;

            // Logic validation
            if ($totalM2 <= 0) {
                if ($request->wantsJson()) {
                    return response()->json(['status' => 'error', 'errors' => ['total_m2' => ['Total m² cannot be zero.']]], 422);
                }

                return redirect()->back()->withErrors(['total_m2' => 'Total m² cannot be zero.']);
            }

            $totalPrice = $totalM2 * $pricePerM2;
            $totalPurchasePrice = $totalM2 * $purchasePricePerM2;

            // Set total stock qty for by_size (stored in pieces)
            $totalStockQty = $boxesQuantity * $piecesPerBox;

            $salePricePerPiece = $salePricePerBox; // as salePricePerBox is piece price input
            $salePricePerBox = $salePricePerPiece * $piecesPerBox;
            $purchasePricePerPiece = $purchasePricePerPiece;
            $purchasePricePerBox = $purchasePricePerPiece * $piecesPerBox;

            $totalPrice = $totalStockQty * $salePricePerPiece;
            $totalPurchasePrice = $totalStockQty * $purchasePricePerPiece;

        } elseif ($mode === 'by_cartons') {
            // By Cartons Mode
            $piecesPerBox = (int) $request->pieces_per_box;
            if ($piecesPerBox <= 0) $piecesPerBox = 1;

            $boxesQuantityRaw = (string) $request->boxes_quantity;
            $loosePieces = (int) $request->loose_pieces;

            if (strpos($boxesQuantityRaw, '.') !== false) {
                $parts = explode('.', $boxesQuantityRaw);
                $boxesQuantity = (int)($parts[0] ?? 0);
                $looseFromDec = (int)($parts[1] ?? 0);
                $totalStockQty = ($piecesPerBox * $boxesQuantity) + $looseFromDec + $loosePieces;
            } else {
                $boxesQuantity = (int) $request->boxes_quantity;
                $totalStockQty = ($piecesPerBox * $boxesQuantity) + $loosePieces;
            }

            $inputSaleCtn = (float) $request->sale_price_per_box;
            $inputPurchCtn = (float) $request->purchase_price_per_piece;

            $salePricePerBox = $inputSaleCtn;
            $salePricePerPiece = $piecesPerBox > 1 ? ($inputSaleCtn / $piecesPerBox) : $inputSaleCtn;

            $purchasePricePerBox = $inputPurchCtn;
            $purchasePricePerPiece = $piecesPerBox > 1 ? ($inputPurchCtn / $piecesPerBox) : $inputPurchCtn;

            $totalPrice = $totalStockQty * $salePricePerPiece;
            $totalPurchasePrice = $totalStockQty * $purchasePricePerPiece;

        } else {
            // Treat by_pieces, by_kg, by_meter, by_gm, by_feet, by_ton as piece-based mode
            $pieceQuantity = (float) $request->piece_quantity;
            $piecesPerBox = 1;

            // Pricing
            $salePricePerBox = $request->filled('sale_price_per_piece')
                ? (float) $request->sale_price_per_piece
                : (float) $request->sale_price_per_box;
            $purchasePricePerPiece = (float) $request->purchase_price_per_piece;

            $totalStockQty = $pieceQuantity;

            $salePricePerPiece = $salePricePerBox;
            $salePricePerBox = $salePricePerPiece;
            $purchasePricePerPiece = $purchasePricePerPiece;
            $purchasePricePerBox = $purchasePricePerPiece;

            $totalPrice = $totalStockQty * $salePricePerBox;
            $totalPurchasePrice = $totalStockQty * $purchasePricePerPiece;
        }

        // image handle
        $imagePath = Product::where('id', $id)->value('image');
        if ($request->hasFile('image')) {
            $destDir = public_path('uploads/products');
            if (!file_exists($destDir)) {
                @mkdir($destDir, 0777, true);
            }
            $file = $request->file('image');
            $imageName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($destDir, $imageName);

            // Also keep a copy in root uploads if running in public_html/root mode
            $rootUploadsDir = base_path('uploads/products');
            if (realpath(base_path()) !== realpath(public_path()) && file_exists(base_path('index.php'))) {
                if (!file_exists($rootUploadsDir)) {
                    @mkdir($rootUploadsDir, 0777, true);
                }
                @copy($destDir . DIRECTORY_SEPARATOR . $imageName, $rootUploadsDir . DIRECTORY_SEPARATOR . $imageName);
            }

            // Delete previous non-demo image if existed
            if ($imagePath && !str_starts_with($imagePath, 'product_') && !str_starts_with($imagePath, 'outfitter_')) {
                $oldPath = public_path('uploads/products/' . $imagePath);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
                $oldRootPath = base_path('uploads/products/' . $imagePath);
                if (file_exists($oldRootPath)) {
                    @unlink($oldRootPath);
                }
            }
            $imagePath = $imageName;
        } elseif ($request->file('image') && !$request->file('image')->isValid()) {
            $uploadError = $request->file('image')->getErrorMessage();
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Image upload failed: ' . $uploadError . '. Check server upload_max_filesize limit.'], 422);
            }
            return redirect()->back()->withErrors(['image' => 'Image upload failed: ' . $uploadError]);
        } elseif ($request->input('remove_image') == '1' || $request->input('remove_image') === true) {
            if ($imagePath && !str_starts_with($imagePath, 'product_') && !str_starts_with($imagePath, 'outfitter_')) {
                $oldPath = public_path('uploads/products/' . $imagePath);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
                $oldRootPath = base_path('uploads/products/' . $imagePath);
                if (file_exists($oldRootPath)) {
                    @unlink($oldRootPath);
                }
            }
            $imagePath = null;
        }

        // Master Unit & Packaging Resolution
        $uomPayload = app(\App\Services\StockService::class)->normalizeUomData($request->uom_data);
        $uomBaseName = is_array($uomPayload['base_unit'] ?? null)
            ? ($uomPayload['base_unit']['name'] ?? null)
            : ($uomPayload['base_unit_name'] ?? null);
        $masterUnit = $this->resolveMasterUnit($request->unit_id ?? $request->unit ?? Product::where('id', $id)->value('unit_id'), $uomBaseName);
        $masterUnitId = $masterUnit ? $masterUnit->id : null;
        $masterUnitName = $masterUnit ? $masterUnit->name : ($uomBaseName ?: 'Pcs');

        $packingType = $request->packing_type ?? (Product::where('id', $id)->value('packing_type') ?? 'standard');
        $packingName = null;
        if ($packingType === 'custom') {
            $packingName = $request->custom_packing_name ?: (Product::where('id', $id)->value('packing_name') ?? 'Custom');
            $customPpb = (int) ($request->custom_pieces_per_box ?? $request->pieces_per_box ?? 1);
            if ($customPpb > 0) {
                $piecesPerBox = $customPpb;
            }
        } else {
            if ($request->filled('package_type_id')) {
                $pkg = PackageType::find($request->package_type_id);
                if ($pkg) {
                    $packingName = $pkg->name;
                    if ($pkg->pieces_per_box > 0) {
                        $piecesPerBox = (int) $pkg->pieces_per_box;
                    }
                }
            }
            if (!$packingName) {
                $packingName = $request->packing_name ?? Product::where('id', $id)->value('packing_name') ?? 'Standard';
            }
        }
        if ($piecesPerBox <= 0) {
            $piecesPerBox = (int) ($request->pieces_per_box ?? Product::where('id', $id)->value('pieces_per_box') ?? 1);
            if ($piecesPerBox <= 0) $piecesPerBox = 1;
        }

        DB::transaction(function () use ($request, $id, $userId, $imagePath, $mode, $height, $width, $piecesPerBox,
            $boxesQuantity, $loosePieces, $pieceQuantity,
            $totalM2, $pricePerM2, $purchasePricePerM2, $totalStockQty, $salePricePerBox, $purchasePricePerPiece, $piecesPerM2,
            $salePricePerPiece, $purchasePricePerBox,
            $masterUnitId, $masterUnitName, $packingType, $packingName) {

            $variants = [];
            if ($request->has('variant_name')) {
                $names = $request->variant_name;
                $sizes = $request->variant_size;
                $colors = $request->variant_color;
                $stocks = $request->variant_stock;
                $sale_prices = $request->variant_sale_price;
                $wholesale_prices = $request->variant_wholesale_price;
                $weight_factors = $request->variant_weight_per_piece;
                $purch_prices = $request->variant_purchase_price;
                $alerts = $request->variant_alert_qty;
                $barcodes = $request->variant_barcode;
                $conv_factors = $request->variant_conv_factor;
                $is_bases = $request->variant_is_base;
                $units = $request->variant_unit;
                $refs = $request->variant_ref;
                $locations = $request->variant_location ?? [];
                $serial_nos = $request->variant_serial_no ?? [];
                $item_numbers = $request->variant_item_number ?? [];
                $variant_pcodes = $request->variant_p_code ?? [];
                $variant_sky_pcodes = $request->variant_sky_pcode ?? ($request->variant_p_code ?? []);
                $variant_rot_pcodes = $request->variant_rot_pcode ?? [];
                $variant_images = $request->input('variant_image', []);
                $variant_is_actives = $request->input('variant_is_active', []);
                $variant_attributes = $request->input('variant_attributes', []);
                $variant_sales_descs = $request->input('variant_sales_desc', []);
                $variant_uom_data = $request->input('variant_uom_data', []);
                $prefix = \App\Services\VariantSerialService::generatePrefix($request->product_name ?? 'Product');

                // Validate Conv Factors if Weight Unit is selected
                if (in_array($mode, ['by_kg', 'by_gm', 'by_ton'])) {
                    $factors = [];
                    $baseCount = 0;
                    for ($i = 0; $i < count($names); $i++) {
                        if (!empty($names[$i])) {
                            $factor = (float)($conv_factors[$i] ?? 0);
                            $isBase = (int)($is_bases[$i] ?? 0);
                            if ($factor <= 0) {
                                throw new \Exception("Conversion Factor must be greater than 0.");
                            }
                            if ($isBase === 1) {
                                $baseCount++;
                                if ($factor != 1) {
                                    throw new \Exception("Base variant must have Conversion Factor exactly equal to 1.");
                                }
                                // do not add base factor to $factors array
                            } else {
                                // Non‑base variant: ensure uniqueness
                                if (in_array((string)$factor, $factors, true)) {
                                    throw new \Exception("Duplicate Conversion Factor found: " . $factor);
                                }
                                $factors[] = (string)$factor;
                            }
                        }
                    }
                    if ($baseCount !== 1) {
                        throw new \Exception("Exactly one Base Variant is required for weight units.");
                    }
                }

                $variantStockSum = 0;
                $baseConvForCarton = null;
                for ($i = 0; $i < count($names); $i++) {
                    if (!empty($names[$i])) {
                        $vStockRaw = (string)($stocks[$i] ?? '0');
                        $vStock = (float)$vStockRaw;
                        $vConvFactor = (float)($conv_factors[$i] ?? 0);
                        $isBase = (int)($is_bases[$i] ?? 0);
                        if ($vConvFactor <= 0) $vConvFactor = 1;

                        if (in_array($mode, ['by_kg', 'by_gm', 'by_ton'])) {
                            if ($isBase === 1) {
                                $variantStockSum += $vStock;
                            }
                        } elseif ($mode === 'by_cartons') {
                            if ($isBase === 1 || $baseConvForCarton === null) {
                                $baseConvForCarton = $vConvFactor;
                            }
                            if (strpos($vStockRaw, '.') !== false) {
                                $parts = explode('.', $vStockRaw);
                                $boxes = (int)($parts[0] ?? 0);
                                $loose = (int)($parts[1] ?? 0);
                                $variantStockSum += ($boxes * $vConvFactor) + $loose;
                            } else {
                                $variantStockSum += ($vStock * $vConvFactor);
                            }
                        } else {
                            $variantStockSum += $vStock;
                        }

                        $vSalePrice = (float)($sale_prices[$i] ?? 0);
                        $vPurchPrice = (float)($purch_prices[$i] ?? 0);
                        $vWholesalePrice = (float)($wholesale_prices[$i] ?? 0);

                        if (($mode === 'by_cartons' || strtolower($units[$i] ?? '') === 'carton') && $vConvFactor > 1) {
                            $vSalePrice = round($vSalePrice / $vConvFactor, 4);
                            $vPurchPrice = round($vPurchPrice / $vConvFactor, 4);
                            $vWholesalePrice = round($vWholesalePrice / $vConvFactor, 4);
                        }

                        $rawSerial = trim((string)($serial_nos[$i] ?? ''));
                        $vSerial = $rawSerial !== '' ? $rawSerial : sprintf('%s-%04d', $prefix, count($variants) + 1);
                        $vItemNumber = trim((string)($item_numbers[$i] ?? ''));

                        $vSkyPCode = PCodeService::encode($vSalePrice);
                        $vRotPCode = PCodeService::encode($vWholesalePrice);
                        $vImage = $this->resolveVariantImagePath($request, $i, $variant_images);
                        $vAttrs = null;
                        if (!empty($variant_attributes[$i])) {
                            $decodedAttrs = is_string($variant_attributes[$i]) ? json_decode($variant_attributes[$i], true) : $variant_attributes[$i];
                            if (is_array($decodedAttrs) && !empty($decodedAttrs)) {
                                $vAttrs = $decodedAttrs;
                            }
                        }

                        $vRowData = [
                            'name' => $names[$i],
                            'sales_desc' => trim((string)($variant_sales_descs[$i] ?? '')),
                            'item_number' => $vItemNumber,
                            'size' => $sizes[$i] ?? '-',
                            'color' => $colors[$i] ?? '-',
                            'attributes' => $vAttrs,
                            'stock' => $vStock,
                            'sale_price' => $vSalePrice,
                            'wholesale_price' => $vWholesalePrice,
                            'weight_per_piece' => $weight_factors[$i] ?? 0,
                            'purch_price' => $vPurchPrice,
                            'alert' => $alerts[$i] ?? 0,
                            'barcode' => $barcodes[$i] ?? '',
                            'sku' => $refs[$i] ?? '',
                            'serial_no' => $vSerial,
                            'conv_factor' => $vConvFactor,
                            'is_base_variant' => $is_bases[$i] ?? 0,
                            'unit' => !empty($units[$i]) ? $units[$i] : $masterUnitName,
                            'location' => $locations[$i] ?? '',
                            'p_code' => $vSkyPCode,
                            'sky_p_code' => $vSkyPCode,
                            'rot_p_code' => $vRotPCode,
                            'image' => $vImage,
                            'image_updated_by' => $vImage !== '' ? (Auth::user()->name ?? 'Admin') : null,
                            'image_updated_at' => $vImage !== '' ? now()->format('Y-m-d H:i:s') : null,
                            'is_active' => isset($variant_is_actives[$i]) ? ((int)$variant_is_actives[$i] ? 1 : 0) : 1,
                        ];
                        if (!empty($variant_uom_data[$i])) {
                            $normVarUom = app(\App\Services\StockService::class)->normalizeUomData($variant_uom_data[$i]);
                            if (is_array($normVarUom) && (!empty($normVarUom['units']) || !empty($normVarUom['base_unit']) || !empty($normVarUom['base_unit_name']))) {
                                $vRowData['uom_data'] = $normVarUom;
                            }
                        }
                        $variants[] = $vRowData;
                    }
                }

                // Per-variant active/inactive state is already captured via variant_is_active[] above.
                    
                    if (count($variants) > 0) {
                        $totalStockQty = $variantStockSum;
                        if ($mode === 'by_cartons' && $baseConvForCarton) {
                            $piecesPerBox = (int)$baseConvForCarton;
                        }
                        $boxesQuantity = $piecesPerBox > 0 ? $totalStockQty / $piecesPerBox : $totalStockQty;

                        $baseVariant = collect($variants)->firstWhere('is_base_variant', 1) ?? $variants[0];
                        if ($baseVariant) {
                            if ((float) ($baseVariant['sale_price'] ?? 0) > 0 && ($salePricePerPiece <= 0 || $mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton')) {
                                $salePricePerPiece = (float) ($baseVariant['sale_price'] ?? 0);
                            }
                            if ((float) ($baseVariant['purch_price'] ?? 0) > 0 && ($purchasePricePerPiece <= 0 || $mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton')) {
                                $purchasePricePerPiece = (float) ($baseVariant['purch_price'] ?? 0);
                            }
                            if ($mode === 'by_cartons' || strtolower($baseVariant['unit'] ?? '') === 'carton') {
                                $purchasePricePerBox = round($purchasePricePerPiece * $piecesPerBox, 2);
                                $salePricePerBox = round($salePricePerPiece * $piecesPerBox, 2);
                            }
                        }
                    }
                }

                // color update logic
                $final_color = null;
                if (count($variants) > 0) {
                    $final_color = json_encode($variants);
                } else if ($request->has('color')) {
                    $final_color = json_encode($request->color);
                } else {
                    // keep old color if not submitted
                    $final_color = Product::where('id', $id)->value('color');
                }

                $skyPrice = $salePricePerPiece > 0 ? $salePricePerPiece : (float)($request->retail_price ?? ($request->sale_price_per_piece ?? 0));
                $rotPrice = (float)($request->wholesale_price ?: (!empty($variants) ? ($baseVariant['wholesale_price'] ?? 0) : (Product::where('id', $id)->value('wholesale_price') ?? 0)));
                $productSkyPCode = PCodeService::encode($skyPrice);
                $productRotPCode = PCodeService::encode($rotPrice);

                $cleanAttributesData = Product::where('id', $id)->value('attributes_data');
                if ($request->has('attributes_data')) {
                    $rawAttr = $request->attributes_data;
                    if (is_string($rawAttr)) {
                        $rawAttr = json_decode($rawAttr, true);
                        if (is_string($rawAttr)) $rawAttr = json_decode($rawAttr, true);
                    }
                    $cleanAttributesData = (is_array($rawAttr) && !empty($rawAttr)) ? json_encode($rawAttr) : null;
                }

                $stockServiceForUom = app(\App\Services\StockService::class);
                $normalizedUomUpdate = $request->filled('uom_data')
                    ? $stockServiceForUom->normalizeUomData($request->uom_data)
                    : $stockServiceForUom->normalizeUomData(Product::where('id', $id)->value('uom_data'));

                $firstVariantItemNumber = null;
                foreach ($variants as $vRow) {
                    if (!empty($vRow['item_number'])) {
                        $firstVariantItemNumber = $vRow['item_number'];
                        break;
                    }
                }
                $resolvedItemNumber = $firstVariantItemNumber
                    ?? ($request->has('item_number')
                        ? ($request->filled('item_number') ? trim((string)$request->item_number) : null)
                        : Product::where('id', $id)->value('item_number'));

                Product::where('id', $id)->update([
                    'creater_id' => $userId,
                    'category_id' => $request->category_id,
                    'sub_category_id' => $request->sub_category_id,
                    'is_active' => $request->has('is_active') ? ($request->boolean('is_active') ? 1 : 0) : (Product::where('id', $id)->value('is_active') ?? 1),
                    'can_be_sold' => $request->has('can_be_sold') ? ($request->boolean('can_be_sold') ? 1 : 0) : (Product::where('id', $id)->value('can_be_sold') ?? 1),
                    'can_be_purchased' => $request->has('can_be_purchased') ? ($request->boolean('can_be_purchased') ? 1 : 0) : (Product::where('id', $id)->value('can_be_purchased') ?? 1),
                    'item_code' => $request->item_code ?? Product::where('id', $id)->value('item_code'),
                    'item_number' => $resolvedItemNumber,
                    'item_name' => $request->product_name,
                    'barcode_path' => $request->barcode_path ?? rand(100000000000, 999999999999),
                    'p_code' => $productSkyPCode,
                    'rot_p_code' => $productRotPCode,
                'unit_id' => $masterUnitId,
                'packing_type' => $packingType,
                'packing_name' => $packingName,
                'brand_id' => $request->brand_id,
                'model' => $request->model,
                'image' => $imagePath,
                'color' => $final_color,
                'attributes_data' => $cleanAttributesData,
                'uom_data' => is_array($normalizedUomUpdate) ? json_encode($normalizedUomUpdate) : null,
                'purchase_discount_percent' => $request->purchase_discount_percent ?? 0,
                'sale_discount_percent' => $request->sale_discount_percent ?? 0,
                'alert_quantity' => $request->alert_quantity,
                'alert_carton_quantity' => $request->alert_carton_quantity,

                // New Fields
                'size_mode' => $mode,
                'height' => $height,
                'width' => $width,
                'pieces_per_box' => $piecesPerBox,
                'pieces_per_m2' => $piecesPerM2,
                // 'boxes_quantity' => $boxesQuantity,
                // 'loose_pieces' => $loosePieces,
                // 'piece_quantity' => $pieceQuantity,
                // 'total_stock_qty' => $totalStockQty,

                'total_m2' => $totalM2,

                // Prices
                'price_per_m2' => $pricePerM2,
                'purchase_price_per_m2' => $purchasePricePerM2,

                'sale_price_per_box' => $salePricePerBox,
                'sale_price_per_piece' => $salePricePerPiece,
                'wholesale_price' => $rotPrice,
                'weight_per_piece' => $request->weight_per_piece ?? 0,
                'purchase_price_per_piece' => $purchasePricePerPiece,
                'purchase_price_per_box' => $purchasePricePerBox,

                // 'total_price' => $totalPrice, // Removed: Not in DB
                // 'total_purchase_price' => $totalPurchasePrice, // Removed: Not in DB

                'is_part' => 0,
                'is_assembled' => 0,
                'is_web_visible' => $request->has('is_web_visible') ? 1 : 0,
                'show_on_homepage' => $request->has('show_on_homepage') ? 1 : 0,
                'auto_hide_out_of_stock' => $request->has('auto_hide_out_of_stock') ? 1 : 0,
                'promo_tag' => $request->promo_tag,
                'web_sale_price' => $request->web_sale_price,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'updated_at' => now(),
            ]);

            if ($request->filled('attributes_data')) {
                $this->syncAttributesPayloadToMaster($request->attributes_data);
            }

            // BOM re-save logic removed as table does not exist
            // DB::table('product_boms')->where('product_id', $id)->delete();

            // Upload Website Gallery Images
            if ($request->hasFile('web_images')) {
                // Remove old images if new ones are uploaded
                $oldImages = \App\Models\ProductWebImage::where('product_id', $id)->get();
                foreach($oldImages as $oldImg) {
                    if(file_exists(public_path('uploads/products/'.$oldImg->image_path))) {
                        unlink(public_path('uploads/products/'.$oldImg->image_path));
                    }
                    $oldImg->delete();
                }

                foreach ($request->file('web_images') as $index => $file) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/products'), $fileName);

                    $rootUploadsDir = base_path('uploads/products');
                    if (realpath(base_path()) !== realpath(public_path()) && file_exists(base_path('index.php'))) {
                        if (!file_exists($rootUploadsDir)) {
                            @mkdir($rootUploadsDir, 0777, true);
                        }
                        @copy(public_path('uploads/products') . DIRECTORY_SEPARATOR . $fileName, $rootUploadsDir . DIRECTORY_SEPARATOR . $fileName);
                    }

                    \App\Models\ProductWebImage::create([
                        'product_id' => $id,
                        'image_path' => $fileName,
                        'sort_order' => $index
                    ]);
                }
            }

            $stockService = app(\App\Services\StockService::class);
            $updatedProduct = Product::find($id);
            $targetWh = \App\Models\Warehouse::first() ?? \App\Models\Warehouse::create([
                'warehouse_name' => 'Main Warehouse',
                'location' => 'Main',
            ]);
            $warehouseStock = \App\Models\WarehouseStock::where('product_id', $id)->first();
            $whId = $warehouseStock ? (int) $warehouseStock->warehouse_id : (int) $targetWh->id;

            if (count($variants) > 0) {
                foreach ($variants as $vIdx => $v) {
                    $vCf = (float) ($v['conv_factor'] ?? ($mode === 'by_cartons' ? $piecesPerBox : 1));
                    if ($vCf <= 0) $vCf = 1.0;

                    $vRaw = (string) ($v['stock'] ?? '0');
                    $vPieces = 0.0;
                    if (!in_array($mode, ['by_kg', 'by_gm', 'by_ton']) || (int) ($v['is_base_variant'] ?? 0) === 1 || $vCf == 1.0) {
                        if ($mode === 'by_cartons' && $vCf > 1 && strpos($vRaw, '.') !== false) {
                            [$b, $l] = array_pad(explode('.', $vRaw, 2), 2, 0);
                            $vPieces = ((int) $b * $vCf) + (int) $l;
                        } else {
                            $vPieces = (float) $vRaw * ($mode === 'by_cartons' ? $vCf : 1.0);
                        }
                    }

                    $vKey = $stockService->buildVariantKey($v, $vIdx);
                    $existingVRow = \App\Models\WarehouseStock::where('warehouse_id', $whId)
                        ->where('product_id', $id)
                        ->where('variant_key', $vKey)
                        ->first();
                    $vLoc = trim((string) ($v['location'] ?? ''));

                    if ($existingVRow || $vPieces > 0 || $vLoc !== '') {
                        $stockService->setStock(
                            $whId,
                            (int) $id,
                            (float) $vPieces,
                            null,
                            (int) $vIdx,
                            $vLoc ?: null,
                            'EDIT_INIT',
                            (int) $id,
                            'Initial stock changed via product edit',
                            'adjustment'
                        );
                    }
                }
            } else {
                $stockService->setStock(
                    $whId,
                    (int) $id,
                    (float) $totalStockQty,
                    null,
                    null,
                    $request->filled('remarks') ? $request->remarks : null,
                    'EDIT_INIT',
                    (int) $id,
                    'Initial stock changed via product edit',
                    'adjustment'
                );
            }

            // Manual stock adjustment (extra on top)
            if ($request->filled('stock_adjust') && (float) $request->stock_adjust != 0) {
                $adjQty = (float) $request->stock_adjust;
                $stockService->adjustStock(
                    $whId,
                    (int) $id,
                    $adjQty,
                    null,
                    null,
                    null,
                    'ADJ',
                    (int) $id,
                    'Manual stock adjustment',
                    true,
                    'adjustment'
                );
            } elseif ($updatedProduct) {
                $stockService->syncProductTotals($updatedProduct);
            }
        });

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Product updated successfully', 'product_id' => (int) $id]);
        }

        return redirect()->back()->with('success', 'Product updated successfully');
    }

    /**
     * Append a chunk/batch of variants to an existing product (prevents HTTP 413 on large variant matrices).
     */
    public function appendVariantsBatch(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->unpackVariantsPayload($request);

        $names = $request->variant_name ?? [];
        if (empty($names)) {
            return response()->json(['status' => 'success', 'message' => 'Empty batch skipped', 'product_id' => $product->id]);
        }

        $sizes = $request->variant_size ?? [];
        $colors = $request->variant_color ?? [];
        $stocks = $request->variant_stock ?? [];
        $sale_prices = $request->variant_sale_price ?? [];
        $wholesale_prices = $request->variant_wholesale_price ?? [];
        $weight_factors = $request->variant_weight_per_piece ?? [];
        $purch_prices = $request->variant_purchase_price ?? [];
        $alerts = $request->variant_alert_qty ?? [];
        $barcodes = $request->variant_barcode ?? [];
        $conv_factors = $request->variant_conv_factor ?? [];
        $is_bases = $request->variant_is_base ?? [];
        $units = $request->variant_unit ?? [];
        $refs = $request->variant_ref ?? [];
        $locations = $request->variant_location ?? [];
        $serial_nos = $request->variant_serial_no ?? [];
        $item_numbers = $request->variant_item_number ?? [];
        $variant_images = $request->input('variant_image', []);
        $variant_is_actives = $request->input('variant_is_active', []);
        $variant_attributes = $request->input('variant_attributes', []);
        $variant_sales_descs = $request->input('variant_sales_desc', []);
        $deactivateBarcodes = array_filter((array) ($request->variant_deactivate_barcode ?? []), fn($b) => !empty($b));

        $mode = $product->size_mode ?? 'std';
        $masterUnitName = $product->unit->name ?? 'Pcs';
        $prefix = \App\Services\VariantSerialService::generatePrefix($product->item_name ?? 'Product');

        $existingVariants = json_decode($product->color, true);
        if (!is_array($existingVariants)) {
            $existingVariants = [];
        }

        for ($i = 0; $i < count($names); $i++) {
            if (empty($names[$i])) {
                continue;
            }
            $vStock = (float) ($stocks[$i] ?? 0);
            $vConvFactor = (float) ($conv_factors[$i] ?? 1);
            if ($vConvFactor <= 0) $vConvFactor = 1;

            $vSalePrice = (float) ($sale_prices[$i] ?? 0);
            $vPurchPrice = (float) ($purch_prices[$i] ?? 0);
            $vWholesalePrice = (float) ($wholesale_prices[$i] ?? 0);

            if (($mode === 'by_cartons' || strtolower($units[$i] ?? '') === 'carton') && $vConvFactor > 1) {
                $vSalePrice = round($vSalePrice / $vConvFactor, 4);
                $vPurchPrice = round($vPurchPrice / $vConvFactor, 4);
                $vWholesalePrice = round($vWholesalePrice / $vConvFactor, 4);
            }

            $rawSerial = trim((string) ($serial_nos[$i] ?? ''));
            $vSerial = $rawSerial !== '' ? $rawSerial : sprintf('%s-%04d', $prefix, count($existingVariants) + 1);
            $vItemNumber = trim((string) ($item_numbers[$i] ?? ''));
            $vBarcode = $barcodes[$i] ?? '';
            $vImage = $this->resolveVariantImagePath($request, $i, $variant_images);

            $vAttrs = null;
            if (!empty($variant_attributes[$i])) {
                $decodedAttrs = is_string($variant_attributes[$i]) ? json_decode($variant_attributes[$i], true) : $variant_attributes[$i];
                if (is_array($decodedAttrs) && !empty($decodedAttrs)) {
                    $vAttrs = $decodedAttrs;
                }
            }

            $isActive = isset($variant_is_actives[$i]) ? ((int) $variant_is_actives[$i] ? 1 : 0) : 1;
            if (!empty($deactivateBarcodes) && in_array($vBarcode, $deactivateBarcodes)) {
                $isActive = 0;
            }

            $existingVariants[] = [
                'name' => $names[$i],
                'sales_desc' => trim((string) ($variant_sales_descs[$i] ?? '')),
                'item_number' => $vItemNumber,
                'size' => $sizes[$i] ?? '-',
                'color' => $colors[$i] ?? '-',
                'attributes' => $vAttrs,
                'stock' => $vStock,
                'sale_price' => $vSalePrice,
                'wholesale_price' => $vWholesalePrice,
                'weight_per_piece' => $weight_factors[$i] ?? 0,
                'purch_price' => $vPurchPrice,
                'alert' => $alerts[$i] ?? 0,
                'barcode' => $vBarcode,
                'sku' => $refs[$i] ?? '',
                'serial_no' => $vSerial,
                'conv_factor' => $vConvFactor,
                'is_base_variant' => $is_bases[$i] ?? 0,
                'unit' => !empty($units[$i]) ? $units[$i] : $masterUnitName,
                'location' => $locations[$i] ?? '',
                'p_code' => PCodeService::encode($vSalePrice),
                'sky_p_code' => PCodeService::encode($vSalePrice),
                'rot_p_code' => PCodeService::encode($vWholesalePrice),
                'image' => $vImage,
                'image_updated_by' => $vImage !== '' ? (Auth::user()->name ?? 'Admin') : null,
                'image_updated_at' => $vImage !== '' ? now()->format('Y-m-d H:i:s') : null,
                'is_active' => $isActive,
            ];
        }

        $product->color = json_encode($existingVariants);
        $product->save();

        return response()->json([
            'status' => 'success',
            'product_id' => $product->id,
            'total_variants' => count($existingVariants),
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $userId = auth()->id();
        $productsData = $request->input('products', []);

        if (empty($productsData)) {
            return response()->json(['status' => 'error', 'message' => 'No products selected for update.'], 400);
        }

        try {
            DB::transaction(function () use ($productsData, $userId) {
                foreach ($productsData as $id => $data) {
                    $product = Product::findOrFail($id);
                    $updateData = [
                        'creater_id' => $userId,
                        'updated_at' => now(),
                    ];

                    // 1. Category
                    if (array_key_exists('category_id', $data)) {
                        $updateData['category_id'] = $data['category_id'];
                    }

                    // 2. Alert quantity (Min Qty in Cartons)
                    if (array_key_exists('alert_carton_quantity', $data)) {
                        $val = $data['alert_carton_quantity'];
                        $updateData['alert_carton_quantity'] = ($val !== null && $val !== '') ? (int)$val : null;
                        
                        // Sync alert_quantity (pieces) for legacy compatibility
                        $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;
                        $updateData['alert_quantity'] = ($val !== null && $val !== '') ? ((int)$val * $ppb) : null;
                    }

                    // 3. Discounts
                    if (array_key_exists('purchase_discount_percent', $data)) {
                        $updateData['purchase_discount_percent'] = (float)$data['purchase_discount_percent'];
                    }
                    if (array_key_exists('sale_discount_percent', $data)) {
                        $updateData['sale_discount_percent'] = (float)$data['sale_discount_percent'];
                    }

                    // 4. Prices
                    $tradePrice = null;
                    $retailPrice = null;

                    if (array_key_exists('purchase_price_per_piece', $data)) {
                        $tradePrice = (float)$data['purchase_price_per_piece'];
                    }
                    if (array_key_exists('sale_price_per_piece', $data)) {
                        $retailPrice = (float)$data['sale_price_per_piece'];
                    }

                    if ($product->size_mode === 'by_size') {
                        $m2PerPiece = ($product->height * $product->width) / 10000;
                        $m2PerBox = $m2PerPiece * ($product->pieces_per_box ?: 1);

                        if ($tradePrice !== null) {
                            $updateData['purchase_price_per_piece'] = $tradePrice;
                            $purchasePricePerM2 = $m2PerPiece > 0 ? ($tradePrice / $m2PerPiece) : 0;
                            $updateData['purchase_price_per_m2'] = $purchasePricePerM2;
                            $updateData['purchase_price_per_box'] = $m2PerBox * $purchasePricePerM2;
                        }

                        if ($retailPrice !== null) {
                            $updateData['sale_price_per_piece'] = $retailPrice;
                            $pricePerM2 = $m2PerPiece > 0 ? ($retailPrice / $m2PerPiece) : 0;
                            $updateData['price_per_m2'] = $pricePerM2;
                            $updateData['sale_price_per_box'] = $m2PerBox * $pricePerM2;
                        }
                    } elseif ($product->size_mode === 'by_cartons') {
                        $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;

                        if ($tradePrice !== null) {
                            $updateData['purchase_price_per_piece'] = $tradePrice;
                            $updateData['purchase_price_per_box'] = $tradePrice * $ppb;
                        }

                        if ($retailPrice !== null) {
                            $updateData['sale_price_per_piece'] = $retailPrice;
                            $updateData['sale_price_per_box'] = $retailPrice * $ppb;
                        }
                    } else { // by_pieces / fallback
                        if ($tradePrice !== null) {
                            $updateData['purchase_price_per_piece'] = $tradePrice;
                            $updateData['purchase_price_per_box'] = $tradePrice;
                        }

                        if ($retailPrice !== null) {
                            $updateData['sale_price_per_piece'] = $retailPrice;
                            $updateData['sale_price_per_box'] = $retailPrice;
                        }
                    }

                    $product->update($updateData);
                }
            });

            return response()->json(['status' => 'success', 'message' => 'Products bulk updated successfully.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // ===== Edit view =====
    public function edit($id)
    {
        $product = Product::with('category_relation', 'sub_category_relation', 'unit', 'brand', 'warehouseStocks')
            ->findOrFail($id);
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $brands = Brand::all();

        // Calculate current stock from WarehouseStock (the real source of truth)
        $totalPieces = $product->warehouseStocks->sum('total_pieces');
        $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;

        if ($product->size_mode === 'by_cartons' || $product->size_mode === 'by_size') {
            $product->boxes_quantity = (int) floor($totalPieces / $ppb);
            $product->loose_pieces   = (int) ($totalPieces % $ppb);
        } elseif ($product->size_mode === 'by_pieces') {
            $product->piece_quantity  = (int) $totalPieces;
            $product->boxes_quantity  = 0;
            $product->loose_pieces    = 0;
        }

        // Robustly parse variants from $product->color
        $variants = [];
        if (!empty($product->color)) {
            $raw = $product->color;
            if (is_string($raw)) {
                // Check if base64 encoded
                $b64 = base64_decode($raw, true);
                if ($b64 !== false && (str_starts_with(trim($b64), '[') || str_starts_with(trim($b64), '{'))) {
                    $raw = $b64;
                }
                $decoded = json_decode($raw, true);
                // Handle double json encoded strings
                if (is_string($decoded)) {
                    $decoded2 = json_decode($decoded, true);
                    if (is_array($decoded2)) {
                        $decoded = $decoded2;
                    }
                }
            } else {
                $decoded = $raw;
            }

            if (is_array($decoded)) {
                if (isset($decoded['name'])) {
                    $variants = [$decoded];
                } elseif (isset($decoded[0])) {
                    if (is_array($decoded[0])) {
                        $variants = array_values($decoded);
                    } elseif (is_string($decoded[0])) {
                        foreach ($decoded as $idx => $cName) {
                            $variants[] = [
                                'name' => $product->item_name . ($cName ? ' - ' . $cName : ''),
                                'size' => '',
                                'color' => $cName,
                                'unit' => optional($product->unit)->name ?? ($product->size_mode === 'by_cartons' ? 'Carton' : 'Pcs'),
                                'stock' => $idx === 0 ? (($product->size_mode === 'by_cartons') ? (($product->boxes_quantity ?: 0) . ($product->loose_pieces ? '.' . $product->loose_pieces : '')) : ($totalPieces ?: 0)) : 0,
                                'sale_price' => $product->sale_price_per_piece ?? $product->sale_price_per_box ?? 0,
                                'wholesale_price' => $product->wholesale_price ?? 0,
                                'purch_price' => $product->purchase_price_per_piece ?? 0,
                                'alert' => $product->alert_quantity ?? 0,
                                'barcode' => '',
                                'conv_factor' => ($product->size_mode === 'by_cartons') ? ($product->pieces_per_box ?: 1) : 1,
                                'is_base_variant' => $idx === 0 ? 1 : 0
                            ];
                        }
                    }
                } else {
                    $variants = array_values($decoded);
                }
            } elseif (is_string($raw) && trim($raw) !== '' && trim($raw) !== 'null') {
                $variants[] = [
                    'name' => $product->item_name . ' - ' . $raw,
                    'size' => '',
                    'color' => $raw,
                    'unit' => optional($product->unit)->name ?? ($product->size_mode === 'by_cartons' ? 'Carton' : 'Pcs'),
                    'stock' => ($product->size_mode === 'by_cartons') ? (($product->boxes_quantity ?: 0) . ($product->loose_pieces ? '.' . $product->loose_pieces : '')) : ($totalPieces ?: 0),
                    'sale_price' => $product->sale_price_per_piece ?: $product->sale_price_per_box ?: 0,
                    'wholesale_price' => $product->wholesale_price ?? 0,
                    'purch_price' => $product->purchase_price_per_piece ?? 0,
                    'alert' => $product->alert_quantity ?? 0,
                    'barcode' => $product->barcode_path ?? '',
                    'conv_factor' => ($product->size_mode === 'by_cartons') ? ($product->pieces_per_box ?: 1) : 1,
                    'is_base_variant' => 1
                ];
            }
        }

        if (empty($variants)) {
            $variants = [
                [
                    'name' => $product->item_name,
                    'size' => '-',
                    'color' => '-',
                    'unit' => optional($product->unit)->name ?? ($product->size_mode === 'by_cartons' ? 'Carton' : 'Pcs'),
                    'stock' => ($product->size_mode === 'by_cartons') ? (($product->boxes_quantity ?: 0) . ($product->loose_pieces ? '.' . $product->loose_pieces : '')) : ($totalPieces ?: 0),
                    'sale_price' => $product->sale_price_per_piece ?: $product->sale_price_per_box ?: 0,
                    'wholesale_price' => $product->wholesale_price ?: 0,
                    'purch_price' => $product->purchase_price_per_piece ?: 0,
                    'alert' => $product->alert_quantity ?: 0,
                    'barcode' => $product->barcode_path ?: '',
                    'conv_factor' => ($product->size_mode === 'by_cartons') ? ($product->pieces_per_box ?: 1) : 1,
                    'is_base_variant' => 1,
                ]
            ];
        }

        if (!empty($variants)) {
            $hasBase = false;
            foreach ($variants as $v) {
                if (!empty($v['is_base_variant'])) {
                    $hasBase = true;
                    break;
                }
            }
            if (!$hasBase && isset($variants[0])) {
                $variants[0]['is_base_variant'] = 1;
            }
        }

        if ($product->size_mode === 'by_cartons' && !empty($variants)) {
            foreach ($variants as &$v) {
                $cf = (float)($v['conv_factor'] ?? $ppb);
                if ($cf > 1) {
                    if (isset($v['sale_price']) && (float)$v['sale_price'] > 0) $v['sale_price'] = (string) round((float)$v['sale_price'] * $cf, 2);
                    if (isset($v['purch_price']) && (float)$v['purch_price'] > 0) $v['purch_price'] = (string) round((float)$v['purch_price'] * $cf, 2);
                    if (isset($v['wholesale_price']) && (float)$v['wholesale_price'] > 0) $v['wholesale_price'] = (string) round((float)$v['wholesale_price'] * $cf, 2);
                }
            }
        }

        $storageLocations = StorageLocation::with(['warehouse:id,warehouse_name', 'branch:id,name'])->orderBy('name')->get();
        $units = Unit::all();
        $packageTypes = PackageType::orderBy('pieces_per_box', 'asc')->get();
        $warehouses = Warehouse::select('id', 'warehouse_name')->get();
        $branches = Branch::select('id', 'name')->get();

        return view('admin_panel.product.edit', compact('product', 'categories', 'subcategories', 'brands', 'variants', 'storageLocations', 'units', 'packageTypes', 'warehouses', 'branches'));
    }

    // ===== 38mm x 26mm Label Printing for Product & Variants =====
    public function barcode(Request $request, $id)
    {
        return $this->printLabels($request, $id);
    }

    public function printLabels(Request $request, $id)
    {
        $product = Product::with(['category_relation', 'sub_category_relation', 'brand', 'unit'])->findOrFail($id);

        $categoryName = $product->category_relation ? trim($product->category_relation->name) : '';
        $subCategoryName = $product->sub_category_relation ? trim($product->sub_category_relation->name) : '';

        $variants = [];
        if ($product->color) {
            $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
            if (is_string($parsed)) {
                $parsed = json_decode($parsed, true);
            }
            if (is_array($parsed) && count($parsed) > 0 && is_array($parsed[0])) {
                $variants = $parsed;
            }
        }

        $layout = $request->input('layout', 'thermal');
        if (!in_array($layout, ['thermal', 'a4'])) {
            $layout = 'thermal';
        }

        $selectedVariantIndex = $request->input('variant_index');
        $copiesParam = (int) $request->input('copies', 1);
        $copiesParam = max(1, min($copiesParam, 100));

        $variantsCopies = $request->input('variant_copies', []);
        if (is_string($variantsCopies)) {
            $decoded = json_decode($variantsCopies, true);
            if (is_array($decoded)) {
                $variantsCopies = $decoded;
            }
        }

        // Always print separate individual label per variant
        $groupBy = 'individual';

        $labelsToPrint = [];

        if (!empty($variants)) {
            if ($groupBy === 'location') {
                // Group selected variants by Rack / Location
                $locationGroups = [];
                foreach ($variants as $idx => $v) {
                    if ($selectedVariantIndex !== null && $selectedVariantIndex !== '' && (int)$selectedVariantIndex !== (int)$idx) {
                        continue;
                    }
                    $copies = isset($variantsCopies[$idx]) ? max(0, (int)$variantsCopies[$idx]) : $copiesParam;
                    if ($copies <= 0 && ($selectedVariantIndex === null || $selectedVariantIndex === '')) {
                        continue;
                    }
                    if ($copies <= 0) $copies = 1;

                    $vLoc = !empty($v['location']) ? trim($v['location']) : (!empty($v['rack_shelf']) ? trim($v['rack_shelf']) : (!empty($product->remarks) ? trim($product->remarks) : 'Unassigned'));

                    if (!isset($locationGroups[$vLoc])) {
                        $locationGroups[$vLoc] = [
                            'location' => $vLoc,
                            'items'    => [],
                            'copies'   => $copies,
                        ];
                    }
                    $locationGroups[$vLoc]['items'][] = [
                        'variant' => $v,
                        'idx'     => $idx,
                        'copies'  => $copies,
                    ];
                    $locationGroups[$vLoc]['copies'] = max($locationGroups[$vLoc]['copies'], $copies);
                }

                foreach ($locationGroups as $locKey => $group) {
                    $groupCopies = $group['copies'];
                    $locDisplayName = ($locKey === 'Unassigned' || empty($locKey)) ? '—' : $locKey;

                    $varTitles = [];
                    $skyCodes = [];
                    $rotCodes = [];

                    foreach ($group['items'] as $gItem) {
                        $gv = $gItem['variant'];
                        $gvName = $gv['name'] ?? $gv['variant_name'] ?? '';
                        $cleanV = '';
                        if (!empty($gvName)) {
                            if (preg_match('/\((.*?)\)/', $gvName, $m)) {
                                $cleanV = $m[1];
                            } else {
                                $cleanV = trim(str_ireplace($product->item_name, '', $gvName));
                                $cleanV = trim($cleanV, " -/()");
                            }
                        }
                        if (empty($cleanV)) {
                            $parts = [];
                            if (!empty($gv['size']) && $gv['size'] !== '-') $parts[] = $gv['size'];
                            if (!empty($gv['color']) && $gv['color'] !== '-') $parts[] = $gv['color'];
                            $cleanV = implode('/', $parts);
                        }
                        if (!empty($cleanV)) {
                            $cleanV = preg_replace('/\bstandard\b\s*[\/\-]?\s*/i', '', $cleanV);
                            $cleanV = trim($cleanV, " -/()");
                        }
                        if (!empty($cleanV) && !in_array($cleanV, $varTitles)) {
                            $varTitles[] = $cleanV;
                        }

                        $sPrice = isset($gv['sale_price']) && $gv['sale_price'] !== '' ? (float)$gv['sale_price'] : ($product->sale_price_per_piece ?: 0);
                        $rPrice = isset($gv['wholesale_price']) && $gv['wholesale_price'] !== '' ? (float)$gv['wholesale_price'] : ($product->wholesale_price ?: 0);
                        $sCode = PCodeService::encode($sPrice);
                        $rCode = PCodeService::encode($rPrice);
                        if (!empty($sCode) && !in_array($sCode, $skyCodes)) $skyCodes[] = $sCode;
                        if (!empty($rCode) && !in_array($rCode, $rotCodes)) $rotCodes[] = $rCode;
                    }

                    $locSerials = [];
                    foreach ($group['items'] as $gItem) {
                        $gv = $gItem['variant'];
                        $gvNum = !empty($gv['item_number']) ? trim((string)$gv['item_number']) : (!empty($gv['item_no']) ? trim((string)$gv['item_no']) : '');
                        if (empty($gvNum) && !empty($product->item_number)) {
                            $gvNum = trim((string)$product->item_number);
                        }
                        if (empty($gvNum) && !empty($gv['serial_no'])) {
                            $gvNum = trim((string)$gv['serial_no']);
                        }
                        if (!empty($gvNum)) {
                            $cleanNum = str_starts_with($gvNum, '#') ? $gvNum : '#' . $gvNum;
                            if (!in_array($cleanNum, $locSerials)) {
                                $locSerials[] = $cleanNum;
                            }
                        }
                    }
                    $masterPNum = !empty($product->item_number) ? (str_starts_with($product->item_number, '#') ? $product->item_number : '#' . $product->item_number) : ($product->model ?: $product->item_code);
                    $displaySerial = !empty($locSerials) ? implode(', ', $locSerials) : $masterPNum;

                    $combinedSky = implode('/', $skyCodes);
                    $combinedRot = implode('/', $rotCodes);
                    $line2 = PCodeService::formatCombined($combinedSky, $combinedRot);

                    $varListStr = implode(', ', $varTitles);
                    $line1 = !empty($varListStr) ? "{$product->item_name} - {$varListStr}" : $product->item_name;

                    $labelData = [
                        'line_1'          => $line1,
                        'line_2'          => $line2,
                        'line_3'          => $locDisplayName,
                        'category'        => $categoryName,
                        'subcategory'     => $subCategoryName,
                        'code_serial'     => $displaySerial,
                        'product_name'    => $product->item_name,
                        'short_name'      => $product->item_name,
                        'item_code'       => $product->model ?: $product->item_code,
                        'variant_name'    => $varListStr,
                        'full_title'      => $line1,
                        'sky_pcode'       => $combinedSky,
                        'rot_pcode'       => $combinedRot,
                        'pcodes_combined' => $line2,
                        'location'        => $locDisplayName,
                        'serial_no'       => $displaySerial,
                        'barcode'         => $product->barcode_path ?: $product->item_code,
                        'barcode_svg'     => '',
                    ];

                    for ($c = 0; $c < $groupCopies; $c++) {
                        $labelsToPrint[] = $labelData;
                    }
                }
            } else {
                // Individual label per variant
                foreach ($variants as $idx => $v) {
                    // If a specific variant is requested, skip others
                    if ($selectedVariantIndex !== null && $selectedVariantIndex !== '' && (int)$selectedVariantIndex !== (int)$idx) {
                        continue;
                    }

                    $copies = isset($variantsCopies[$idx]) ? max(0, (int)$variantsCopies[$idx]) : $copiesParam;
                    if ($copies <= 0 && ($selectedVariantIndex === null || $selectedVariantIndex === '')) {
                        continue;
                    }
                    if ($copies <= 0) $copies = 1;

                    $salePrice = isset($v['sale_price']) && $v['sale_price'] !== '' ? (float)$v['sale_price'] : ($product->sale_price_per_piece ?: 0);
                    $rotPrice = isset($v['wholesale_price']) && $v['wholesale_price'] !== '' ? (float)$v['wholesale_price'] : ($product->wholesale_price ?: 0);

                    $skyPCode = PCodeService::encode($salePrice);
                    $rotPCode = PCodeService::encode($rotPrice);

                    $vLocation = !empty($v['location']) ? trim($v['location']) : (!empty($v['rack_shelf']) ? trim($v['rack_shelf']) : (!empty($product->remarks) ? trim($product->remarks) : ''));

                    $vSerial = !empty($v['serial_no']) ? trim($v['serial_no']) : '';
                    $vBarcode = !empty($v['barcode']) ? trim($v['barcode']) : (!empty($vSerial) ? $vSerial : ($product->barcode_path ?: $product->item_code));

                    // Unique Variant Item Number (only variant's own item_number, or '—' if none)
                    $vItemNum = !empty($v['item_number']) ? trim((string)$v['item_number']) : (!empty($v['item_no']) ? trim((string)$v['item_no']) : '');
                    $codeOrSerial = $vItemNum ?: (!empty($vSerial) ? $vSerial : ($product->model ?: $product->item_code));
                    $displayItemNum = !empty($vItemNum) ? ltrim($vItemNum, '#') : '—';

                    // Clean variant title
                    $vName = $v['name'] ?? $v['variant_name'] ?? '';
                    $cleanVariantPart = '';
                    if (!empty($vName)) {
                        if (preg_match('/\((.*?)\)/', $vName, $m)) {
                            $cleanVariantPart = $m[1];
                        } else {
                            $cleanVariantPart = trim(str_ireplace($product->item_name, '', $vName));
                            $cleanVariantPart = trim($cleanVariantPart, " -/()");
                        }
                    }
                    if (empty($cleanVariantPart)) {
                        $attrParts = [];
                        if (!empty($v['size']) && $v['size'] !== '-') $attrParts[] = $v['size'];
                        if (!empty($v['color']) && $v['color'] !== '-') $attrParts[] = $v['color'];
                        $cleanVariantPart = implode(' / ', $attrParts);
                    }

                    // Remove "Standard" from variant name
                    if (!empty($cleanVariantPart)) {
                        $cleanVariantPart = preg_replace('/\bstandard\b\s*[\/\-]?\s*/i', '', $cleanVariantPart);
                        $cleanVariantPart = trim($cleanVariantPart, " -/()");
                    }

                    $barcodeSvg = $this->generateSafeBarcodeSvg($vBarcode);

                    $codeOrSerial = !empty($vSerial) ? $vSerial : ($product->model ?: $product->item_code);

                    // Build Line 1: Product Name & Clean Variant Name
                    $line1 = !empty($cleanVariantPart) ? "{$product->item_name} - {$cleanVariantPart}" : $product->item_name;

                    // Build Line 2: PCODE - ROOT
                    $line2 = PCodeService::formatCombined($skyPCode, $rotPCode);

                    // Build Line 3: LOCATION
                    $line3 = $vLocation;

                    $labelData = [
                        'line_1'          => $line1,
                        'line_2'          => $line2,
                        'line_3'          => $line3,
                        'category'        => $categoryName,
                        'subcategory'     => $subCategoryName,
                        'code_serial'     => $codeOrSerial,
                        'product_name'    => $product->item_name,
                        'short_name'      => $product->item_name,
                        'item_code'       => $product->model ?: $product->item_code,
                        'variant_name'    => $cleanVariantPart,
                        'full_title'      => $vName ?: $product->item_name . ($cleanVariantPart ? " ({$cleanVariantPart})" : ''),
                        'sky_pcode'       => $skyPCode,
                        'rot_pcode'       => $rotPCode,
                        'pcodes_combined' => $line2,
                        'location'        => $vLocation,
                        'serial_no'       => !empty($vSerial) ? $vSerial : $displayItemNum,
                        'item_number'     => $displayItemNum,
                        'barcode'         => $vBarcode,
                        'barcode_svg'     => $barcodeSvg,
                    ];

                    for ($c = 0; $c < $copies; $c++) {
                        $labelsToPrint[] = $labelData;
                    }
                }
            }
        }

        // Master product label if no variants or none matched
        if (empty($labelsToPrint)) {
            $basePrice = $product->size_mode === 'by_size' ? $product->price_per_m2 : ($product->sale_price_per_piece ?: ($product->sale_price_per_box ?: 0));
            $baseRotPrice = $product->wholesale_price ?: 0;

            $skyPCode = PCodeService::encode($basePrice);
            $rotPCode = PCodeService::encode($baseRotPrice);

            $loc = !empty($product->remarks) ? trim($product->remarks) : '';
            $barcode = $product->barcode_path ?: $product->item_code;
            $barcodeSvg = $this->generateSafeBarcodeSvg($barcode);

            $pNum = !empty($product->item_number) ? trim((string)$product->item_number) : ($product->model ?: $product->item_code);
            $displayItemNum = !empty($pNum) ? ltrim($pNum, '#') : '—';
            $codeOrSerial = $pNum;

            // Build Line 1: Product Name
            $line1 = $product->item_name;

            $line2 = PCodeService::formatCombined($skyPCode, $rotPCode);
            $line3 = $loc;

            $labelData = [
                'line_1'          => $line1,
                'line_2'          => $line2,
                'line_3'          => $line3,
                'category'        => $categoryName,
                'subcategory'     => $subCategoryName,
                'code_serial'     => $codeOrSerial,
                'product_name'    => $product->item_name,
                'short_name'      => $product->item_name,
                'item_code'       => $product->model ?: $product->item_code,
                'variant_name'    => '',
                'full_title'      => $product->item_name,
                'sky_pcode'       => $skyPCode,
                'rot_pcode'       => $rotPCode,
                'pcodes_combined' => $line2,
                'location'        => $loc,
                'serial_no'       => $displayItemNum,
                'item_number'     => $displayItemNum,
                'barcode'         => $barcode,
                'barcode_svg'     => $barcodeSvg,
            ];

            for ($c = 0; $c < $copiesParam; $c++) {
                $labelsToPrint[] = $labelData;
            }
        }

        $companyName = \App\Models\Setting::where('key', 'company_name')->value('value') ?: 'Kent Hardware';

        return view('admin_panel.product.labels_print', compact('product', 'labelsToPrint', 'variants', 'layout', 'companyName'));
    }

    /**
     * Generate safe barcode SVG with fallback to prevent printing errors
     */
    private function generateSafeBarcodeSvg($code): string
    {
        if (empty($code)) {
            return '';
        }
        $cleanCode = preg_replace('/[^\x20-\x7E]/', '', trim((string)$code));
        if (empty($cleanCode)) {
            return '';
        }

        $normalizeSvg = function (string $svg): string {
            $svg = preg_replace('/<\?xml.*?\?>/is', '', $svg);
            $svg = preg_replace('/<!DOCTYPE.*?>/is', '', $svg);
            $svg = trim($svg);

            if (preg_match('/<svg\b[^>]*>/i', $svg, $m)) {
                $tag = $m[0];
                if (!preg_match('/\bviewBox\s*=/i', $tag)
                    && preg_match('/\bwidth\s*=\s*["\']([0-9.]+)["\']/i', $tag, $wm)
                    && preg_match('/\bheight\s*=\s*["\']([0-9.]+)["\']/i', $tag, $hm)) {
                    $newTag = preg_replace(
                        '/>$/',
                        ' viewBox="0 0 ' . $wm[1] . ' ' . $hm[1] . '" preserveAspectRatio="xMidYMid meet">',
                        $tag,
                        1
                    );
                    $svg = str_replace($tag, $newTag, $svg);
                }
            }

            return $svg;
        };

        try {
            $svg = \DNS1D::getBarcodeSVG($cleanCode, 'C128', 1.0, 20);
            return $normalizeSvg($svg);
        } catch (\Throwable $e) {
            try {
                $alphanumeric = preg_replace('/[^A-Z0-9\-\.\ \$\/\+\%]/i', '', strtoupper($cleanCode));
                if (!empty($alphanumeric)) {
                    $svg = \DNS1D::getBarcodeSVG($alphanumeric, 'C39', 1.0, 20);
                    return $normalizeSvg($svg);
                }
            } catch (\Throwable $e2) {
                return '';
            }
            return '';
        }
    }

    /**
     * Unpack packed variants_payload_json into request inputs so large variant matrices
     * don't hit PHP max_input_vars / max_multipart_body_parts / 413 limits.
     */
    private function unpackVariantsPayload(Request $request): void
    {
        if ($request->filled('variants_payload_json')) {
            $decoded = json_decode($request->input('variants_payload_json'), true);
            if (is_array($decoded) && !empty($decoded)) {
                $request->merge($decoded);
            }
        }
    }

    // Shared validation rules
    private function validateProductRequest(Request $request)
    {
        $this->unpackVariantsPayload($request);

        $rules = [
            'product_name' => 'required|string|max:255',
            'category_id' => 'required',
            'sub_category_id' => 'nullable',
            'brand_id' => 'nullable',
            'unit' => 'nullable',
            'model' => 'nullable', // Made nullable
            'size_mode' => 'required|in:by_size,by_cartons,by_pieces,by_kg,by_meter,by_gm,by_feet,by_ton',
            'purchase_discount_percent' => 'nullable|numeric|min:0|max:100',
            'sale_discount_percent' => 'nullable|numeric|min:0|max:100',
            'alert_quantity' => 'nullable|integer|min:0',
            'alert_carton_quantity' => 'nullable|integer|min:0',
        ];

        // Conditional rules logic
        $mode = $request->size_mode;

        if ($mode === 'by_size') {
            $rules = array_merge($rules, [
                'height' => 'required|numeric|gt:0',
                'width' => 'required|numeric|gt:0',
                'pieces_per_box' => 'required|integer|gt:0',
                'boxes_quantity' => 'required|integer|min:0', // Allowed 0 stock
                'price_per_m2' => 'required|numeric|min:0', // Allowed 0 price
                'purchase_price_per_m2' => 'required|numeric|min:0',
            ]);
        } elseif ($mode === 'by_cartons') {
            $rules = array_merge($rules, [
                'pieces_per_box' => 'nullable|integer|min:1',
                'boxes_quantity' => 'nullable|numeric|min:0',
                'loose_pieces' => 'nullable|integer|min:0',
                'sale_price_per_box' => 'nullable|numeric|min:0',
                'purchase_price_per_piece' => 'nullable|numeric|min:0',
            ]);
        } else {
            $rules = array_merge($rules, [
                'piece_quantity' => 'nullable|numeric|min:0', // Allowed 0 stock
                'sale_price_per_box' => 'nullable|numeric|min:0',
                'purchase_price_per_piece' => 'nullable|numeric|min:0',
            ]);
        }

        return \Illuminate\Support\Facades\Validator::make($request->all(), $rules);
    }

    // AJAX Validation Endpoint
    public function validateForm(Request $request)
    {
        $validator = $this->validateProductRequest($request);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        return response()->json(['status' => 'success', 'message' => 'Valid']);
    }

    // ===== Toggle Product Active/Inactive =====
    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = !$product->is_active;
        $product->save();

        return response()->json([
            'success'   => true,
            'is_active' => $product->is_active,
            'message'   => $product->is_active ? 'Product activated successfully.' : 'Product deactivated successfully.',
        ]);
    }

    // ===== Delete / Destroy Product =====
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $productName = $product->item_name;

            // Safe soft delete
            $product->delete();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'status'  => 'success',
                    'success' => true,
                    'message' => "Product '{$productName}' deleted successfully.",
                ]);
            }

            return redirect()->route('product')->with('success', "Product '{$productName}' deleted successfully.");
        } catch (\Exception $e) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'success' => false,
                    'message' => 'Failed to delete product: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->route('product')->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    /**
     * Match a sale item to a specific variant based on size and color stored in color field.
     */
    private function matchSaleItemToVariant($saleItem, $variant)
    {
        $itemColor = $saleItem->color;
        if (empty($itemColor)) {
            return false;
        }

        $itemVariant = [];
        $b64Decoded = base64_decode($itemColor, true);
        if ($b64Decoded !== false) {
            $json = json_decode($b64Decoded, true);
            if (is_array($json)) {
                $itemVariant = $json;
            }
        }
        if (empty($itemVariant)) {
            $json = json_decode($itemColor, true);
            if (is_array($json)) {
                $itemVariant = $json;
            }
        }

        if (empty($itemVariant)) {
            // Simple string comparison
            return strtolower(trim($itemColor)) === strtolower(trim($variant['color'] ?? ''));
        }

        // Compare name, color and size
        $vColor = strtolower(trim($variant['color'] ?? '-'));
        $vSize = strtolower(trim($variant['size'] ?? '-'));
        $vName = strtolower(trim($variant['name'] ?? ''));

        $itemVColor = strtolower(trim($itemVariant['color'] ?? ($itemVariant['color_val'] ?? '-')));
        $itemVSize = strtolower(trim($itemVariant['size'] ?? ($itemVariant['size_val'] ?? '-')));
        $itemVName = strtolower(trim($itemVariant['name'] ?? ''));

        if ($vColor === '') $vColor = '-';
        if ($vSize === '') $vSize = '-';
        if ($itemVColor === '') $itemVColor = '-';
        if ($itemVSize === '') $itemVSize = '-';

        $colorSizeMatch = ($vColor === $itemVColor && $vSize === $itemVSize);

        if ($vName !== '' && $itemVName !== '') {
            return $colorSizeMatch && ($vName === $itemVName);
        }

        return $colorSizeMatch;
    }

    /**
     * QuickBooks POS Style: Update Style Matrix (Sizes x Attributes)
     */
    public function updateStyle(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $variantsInput = $request->input('variants', []);
        
        if (is_string($variantsInput)) {
            $variantsInput = json_decode($variantsInput, true) ?: [];
        }

        DB::beginTransaction();
        try {
            $existingVariants = [];
            if ($product->color) {
                $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
                if (is_array($parsed)) {
                    $existingVariants = $parsed;
                }
            }

            $totalStockPieces = 0;
            $updatedVariants = [];

            foreach ($variantsInput as $idx => $vIn) {
                $attr = trim($vIn['color'] ?? ($vIn['attribute'] ?? '-'));
                $size = trim($vIn['size'] ?? '-');
                $stock = max(0, (float)($vIn['stock'] ?? ($vIn['current_stock'] ?? 0)));
                $salePrice = isset($vIn['sale_price']) && $vIn['sale_price'] !== '' ? (float)$vIn['sale_price'] : ($product->sale_price_per_piece ?: ($product->sale_price_per_box ?: 0));
                $wholesalePrice = isset($vIn['wholesale_price']) && $vIn['wholesale_price'] !== '' ? (float)$vIn['wholesale_price'] : ($product->wholesale_price ?: 0);
                $location = trim($vIn['location'] ?? ($vIn['rack_shelf'] ?? ($product->remarks ?: '')));

                $orig = $existingVariants[$idx] ?? [];
                $vName = $vIn['name'] ?? ($orig['name'] ?? ($product->item_name . " ({$size} - {$attr})"));
                $barcode = $vIn['barcode'] ?? ($orig['barcode'] ?? ($orig['serial_no'] ?? ''));

                $skyPCode = PCodeService::encode($salePrice);
                $rotPCode = PCodeService::encode($wholesalePrice);

                $updatedVariants[] = array_merge($orig, [
                    'name'            => $vName,
                    'color'           => $attr,
                    'size'            => $size,
                    'stock'           => $stock,
                    'current_stock'   => $stock,
                    'sale_price'      => $salePrice,
                    'wholesale_price' => $wholesalePrice,
                    'sky_p_code'      => $skyPCode,
                    'rot_p_code'      => $rotPCode,
                    'p_code'          => $skyPCode,
                    'location'        => $location,
                    'rack_shelf'      => $location,
                    'barcode'         => $barcode,
                ]);

                $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;
                $convFactor = isset($vIn['conv_factor']) && (float)$vIn['conv_factor'] > 0 ? (float)$vIn['conv_factor'] : $ppb;
                if ($product->size_mode === 'by_cartons') {
                    $totalStockPieces += ($stock * $convFactor);
                } else {
                    $totalStockPieces += $stock;
                }
            }

            // Save variants JSON
            $product->color = $updatedVariants;
            $product->save();

            // Sync total stock to WarehouseStock
            $warehouseId = auth()->user()->warehouse_id ?? 1;
            if (!Warehouse::find($warehouseId)) {
                $wh = Warehouse::first();
                $warehouseId = $wh ? $wh->id : 1;
            }

            $whStock = WarehouseStock::firstOrNew([
                'warehouse_id' => $warehouseId,
                'product_id'   => $product->id,
            ]);

            $whStock->total_pieces = $totalStockPieces;
            $whStock->quantity = ($product->pieces_per_box > 0) ? ($totalStockPieces / $product->pieces_per_box) : $totalStockPieces;
            $whStock->save();

            DB::commit();

            return response()->json([
                'status'       => 'success',
                'message'      => 'Style matrix and variant stock updated successfully!',
                'total_pieces' => $totalStockPieces,
                'variants'     => $updatedVariants,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to update style matrix: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update product attribute configurations (exclusions, active states, etc.) via AJAX.
     */
    public function updateAttributeConfigurations(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $attributesData = $request->input('attributes_data');
            if (is_string($attributesData)) {
                $attributesData = json_decode($attributesData, true) ?: [];
            }

            $product->attributes_data = $attributesData;
            $product->save();

            if (!empty($attributesData) && is_array($attributesData)) {
                $this->syncAttributesPayloadToMaster($attributesData);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Attribute configurations saved successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to save attribute configurations: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * QuickBooks POS Style: Apply Physical Inventory Count Differences & Restart Cycle Count Timer
     */
    public function applyPhysicalInventory(Request $request)
    {
        $items = $request->input('items', []);
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }

        if (empty($items)) {
            return response()->json(['status' => 'error', 'message' => 'No items provided for physical inventory.'], 400);
        }

        $userId = auth()->id() ?: 1;
        $reqWarehouseId = $request->input('warehouse_id');
        $warehouseId = 1;
        if ($reqWarehouseId && $reqWarehouseId !== 'all') {
            $locStr = (string)$reqWarehouseId;
            if (str_starts_with($locStr, 'wh_')) {
                $warehouseId = (int) str_replace('wh_', '', $locStr);
            } elseif (str_starts_with($locStr, 'branch_') || str_starts_with($locStr, 'shop_')) {
                $bId = (int) str_replace(['branch_', 'shop_'], '', $locStr);
                $whOfBranch = Warehouse::where('branch_id', $bId)->first();
                $warehouseId = $whOfBranch ? $whOfBranch->id : (Warehouse::first()?->id ?? 1);
            } elseif (is_numeric($locStr)) {
                $warehouseId = (int) $locStr;
            }
        } else {
            $warehouseId = auth()->user()->warehouse_id ?? (Warehouse::first()?->id ?? 1);
        }
        if (!Warehouse::find($warehouseId)) {
            $wh = Warehouse::first();
            $warehouseId = $wh ? $wh->id : 1;
        }

        DB::beginTransaction();
        try {
            $appliedCount = 0;
            $groupedByProduct = [];

            foreach ($items as $item) {
                $productId = (int)($item['product_id'] ?? 0);
                if (!$productId) continue;
                $groupedByProduct[$productId][] = $item;
            }

            $countedProductNames = [];

            foreach ($groupedByProduct as $productId => $prodItems) {
                $product = Product::find($productId);
                if (!$product) continue;

                $countedProductNames[] = $product->item_name;

                $existingVariants = [];
                if ($product->color) {
                    $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
                    if (is_array($parsed)) {
                        $existingVariants = $parsed;
                    }
                }

                $totalStockAdjustmentDelta = 0;

                foreach ($prodItems as $pItem) {
                    $expected = (float)($pItem['expected_qty'] ?? 0);
                    $counted  = (float)($pItem['counted_qty'] ?? 0);
                    $diff     = $counted - $expected;

                    if ($diff == 0 && empty($pItem['force_apply'])) {
                        continue;
                    }

                    $varIdx = isset($pItem['variant_index']) && $pItem['variant_index'] !== '' ? (int)$pItem['variant_index'] : null;
                    $variantLabel = $pItem['variant_name'] ?? ($pItem['attribute'] ?? '');

                    if ($varIdx !== null && isset($existingVariants[$varIdx])) {
                        $existingVariants[$varIdx]['stock'] = $counted;
                        $existingVariants[$varIdx]['current_stock'] = $counted;
                    }

                    $adjType = $diff >= 0 ? 'add' : 'subtract';
                    $adjQty  = abs($diff);

                    // Create audit log in StockAdjustment
                    StockAdjustment::create([
                        'user_id'      => $userId,
                        'warehouse_id' => $warehouseId,
                        'product_id'   => $productId,
                        'variant_key'  => $varIdx !== null ? (string)$varIdx : null,
                        'variant_name' => $variantLabel ?: 'Physical Count',
                        'type'         => $adjType,
                        'qty'          => $adjQty,
                        'old_stock'    => $expected,
                        'new_stock'    => $counted,
                        'reason'       => 'Physical Cycle Count Reconciliation (' . date('Y-m-d H:i') . ')',
                    ]);

                    $totalStockAdjustmentDelta += $diff;
                    $appliedCount++;
                }

                if (!empty($existingVariants)) {
                    $product->color = $existingVariants;
                }

                // Update WarehouseStock for target warehouse
                $whStock = WarehouseStock::firstOrNew([
                    'warehouse_id' => $warehouseId,
                    'product_id'   => $productId,
                ]);

                $ppb = $product->pieces_per_box > 0 ? $product->pieces_per_box : 1;
                $newTotalPieces = max(0, (float)($whStock->total_pieces ?? 0) + $totalStockAdjustmentDelta);
                $whStock->total_pieces = $newTotalPieces;
                $whStock->quantity = $newTotalPieces / $ppb;
                $whStock->save();

                // Restart Cycle Count Timer for this product
                $metrics = $this->calculateCycleCountMetrics($product);
                $cycleDays = (int)($product->cycle_count_days ?: $metrics['suggested_days']);
                if ($product->cycle_count_frequency_mode === 'auto') {
                    $cycleDays = $metrics['suggested_days'];
                    $product->cycle_count_class = $metrics['suggested_class'];
                }

                $product->last_counted_at = Carbon::now();
                $product->next_count_date = Carbon::now()->addDays($cycleDays)->toDateString();
                $product->save();
            }

            DB::commit();

            // Create SystemNotification for inventory cycle count completion
            try {
                $targetUsers = \App\Models\User::pluck('id')->toArray();
                if (!empty($targetUsers)) {
                    $whModel = Warehouse::find($warehouseId);
                    $whName = $whModel ? $whModel->warehouse_name : ('Warehouse #' . $warehouseId);
                    $prodSummary = count($countedProductNames) <= 3 
                        ? implode(', ', $countedProductNames) 
                        : (count($countedProductNames) . ' products');

                    SystemNotification::createForUsers($targetUsers, [
                        'title'       => '📋 Cycle Count Reconciled & Timer Restarted',
                        'message'     => "Physical inventory count reconciled ({$prodSummary}) at {$whName}. {$appliedCount} variance adjustments posted. Next count timer restarted.",
                        'type'        => 'inventory_audit',
                        'source_type' => 'App\Models\StockAdjustment',
                        'action_url'  => '/product',
                        'is_read'     => false,
                    ]);
                }
            } catch (\Exception $notifEx) {
                // Log and continue if notification fails
            }

            return response()->json([
                'status'        => 'success',
                'message'       => "Physical inventory reconciliation applied successfully! ({$appliedCount} items adjusted). Next cycle count timer restarted.",
                'applied_count' => $appliedCount,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to apply physical inventory: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cycle Count: Calculate 3-Month Sales Velocity & ABC Classification
     */
    public function calculateCycleCountMetrics($product)
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3);
        $threeMonthSalesPcs = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('sale_items')) {
            $threeMonthSalesPcs = (float) DB::table('sale_items')
                ->where('product_id', $product->id)
                ->where('created_at', '>=', $threeMonthsAgo)
                ->sum('total_pieces');
        }
        $monthlyAvgSales = round($threeMonthSalesPcs / 3, 2);

        // ABC Classification Logic:
        // Class A: High Velocity (>= 50 pcs/mo) -> 7 Days (or 1 Day)
        // Class B: Medium Velocity (15 - 49 pcs/mo) -> 30 Days (Monthly)
        // Class C: Low Velocity (< 15 pcs/mo) -> 90 Days (Quarterly)
        $suggestedClass = 'C';
        $suggestedDays = 90;
        if ($monthlyAvgSales >= 50) {
            $suggestedClass = 'A';
            $suggestedDays = 7;
        } elseif ($monthlyAvgSales >= 15) {
            $suggestedClass = 'B';
            $suggestedDays = 30;
        }

        $currentClass = $product->abc_class ?: ($product->cycle_count_class ?: $suggestedClass);
        $currentDays = (int)($product->cycle_count_days ?: $suggestedDays);
        $frequencyMode = $product->cycle_count_frequency_mode ?: 'auto';
        $fsnClass = $product->fsn_class ?: 'N';
        $xyzClass = $product->xyz_class ?: 'Z';
        $riskScore = $product->risk_priority_score ?: 3;

        $nextCountDate = $product->next_count_date ? Carbon::parse($product->next_count_date)->format('Y-m-d') : null;
        $isDue = empty($product->next_count_date) || Carbon::parse($product->next_count_date)->isPast() || Carbon::parse($product->next_count_date)->isToday();

        return [
            'three_month_sales' => $threeMonthSalesPcs,
            'monthly_avg_sales' => $monthlyAvgSales,
            'suggested_class'   => $suggestedClass,
            'suggested_days'    => $suggestedDays,
            'current_class'     => $currentClass,
            'current_days'      => $currentDays,
            'abc_class'         => $currentClass,
            'fsn_class'         => $fsnClass,
            'xyz_class'         => $xyzClass,
            'risk_score'        => $riskScore,
            'velocity_combo'    => "{$currentClass}-{$fsnClass}-{$xyzClass}",
            'frequency_mode'    => $frequencyMode,
            'next_count_date'   => $nextCountDate,
            'last_counted_at'   => $product->last_counted_at ? Carbon::parse($product->last_counted_at)->format('Y-m-d H:i') : null,
            'is_due'            => $isDue,
        ];
    }

    /**
     * Cycle Count: Fetch Products & Stock Breakdown by Location / Shop / Warehouse
     */
    public function getCycleCountByLocation($warehouse_id)
    {
        $isAll = ($warehouse_id === 'all');
        $isBranch = false;
        $branchId = null;
        $whId = null;

        if (!$isAll) {
            $locStr = (string)$warehouse_id;
            if (str_starts_with($locStr, 'branch_') || str_starts_with($locStr, 'shop_')) {
                $isBranch = true;
                $branchId = (int) str_replace(['branch_', 'shop_'], '', $locStr);
            } elseif (str_starts_with($locStr, 'wh_')) {
                $whId = (int) str_replace('wh_', '', $locStr);
            } elseif (is_numeric($locStr)) {
                $whId = (int) $locStr;
            }
        }

        $shopShelves = [];
        $branchWhIds = [];
        if ($isBranch && $branchId) {
            $shopShelves = StorageLocation::where('branch_id', $branchId)->get();
            $branchWhIds = Warehouse::where('branch_id', $branchId)->pluck('id')->toArray();
        }

        $whRacks = [];
        if ($whId) {
            $whRacks = StorageLocation::where('warehouse_id', $whId)->get();
        }

        $storageLocationId = request('storage_location_id') ?: request('location_id');
        $targetStorageLoc = null;
        if ($storageLocationId && $storageLocationId !== 'all') {
            $targetStorageLoc = StorageLocation::find((int)$storageLocationId);
        }

        $products = Product::where('is_active', true)
            ->with(['warehouseStocks.warehouse', 'category_relation', 'brand'])
            ->orderBy('item_name')
            ->get();

        $result = [];

        foreach ($products as $prod) {
            $metrics = $this->calculateCycleCountMetrics($prod);

            $variants = [];
            if ($prod->color) {
                $parsed = is_string($prod->color) ? json_decode($prod->color, true) : $prod->color;
                if (is_array($parsed)) {
                    $variants = $parsed;
                }
            }

            $isMatch = false;
            $locationSpecificStock = null;

            if ($targetStorageLoc) {
                // Specific Rack or Shelf Filter requested
                $tName = strtolower(trim($targetStorageLoc->name));
                $tCode = $targetStorageLoc->code ? strtolower(trim($targetStorageLoc->code)) : '';

                $filteredVariants = [];
                $matchedStock = 0;
                foreach ($variants as $v) {
                    $vLoc = strtolower(trim($v['location'] ?? ''));
                    if (!$vLoc) continue;
                    if ($vLoc === $tName || ($tCode && $vLoc === $tCode) || str_contains($vLoc, $tName) || ($tCode && str_contains($vLoc, $tCode))) {
                        $filteredVariants[] = $v;
                        $matchedStock += (float)($v['stock'] ?? $v['current_stock'] ?? 0);
                    }
                }

                $wsLocStock = 0;
                $hasWsMatch = false;
                foreach ($prod->warehouseStocks as $ws) {
                    if ($ws->storage_location_id == $targetStorageLoc->id) {
                        $hasWsMatch = true;
                        $wsLocStock += (float)$ws->total_pieces;
                    } elseif ($targetStorageLoc->warehouse_id && $ws->warehouse_id == $targetStorageLoc->warehouse_id) {
                        $rem = strtolower(trim($ws->remarks ?? ''));
                        if ($rem && ($rem === $tName || ($tCode && $rem === $tCode) || str_contains($rem, $tName) || ($tCode && str_contains($rem, $tCode)))) {
                            $hasWsMatch = true;
                            $wsLocStock += (float)$ws->total_pieces;
                        }
                    }
                }

                if (!empty($filteredVariants)) {
                    $isMatch = true;
                    $variants = $filteredVariants;
                    $locationSpecificStock = $matchedStock;
                } elseif ($hasWsMatch) {
                    $isMatch = true;
                    $locationSpecificStock = $wsLocStock;
                    if (empty($variants)) {
                        $variants = [[
                            'name'     => $prod->item_name,
                            'location' => $targetStorageLoc->name,
                            'stock'    => $wsLocStock,
                            'barcode'  => $prod->barcode_path ?: $prod->item_code,
                            'serial_no'=> $prod->item_code,
                            'p_code'   => $prod->p_code,
                            'size'     => 'Regular',
                            'color'    => 'Standard',
                        ]];
                    }
                } else {
                    $isMatch = false;
                }
            } elseif ($isAll) {
                $isMatch = true;
                $locationSpecificStock = (float) $prod->warehouseStocks->sum('total_pieces');
            } elseif ($isBranch) {
                // Check if any variant has shelf in this branch
                $matchedVariantStock = 0;
                $hasVariantInBranch = false;
                foreach ($variants as $v) {
                    $vLoc = strtolower(trim($v['location'] ?? ''));
                    if (!$vLoc) continue;
                    foreach ($shopShelves as $sh) {
                        $shName = strtolower(trim($sh->name));
                        $shCode = $sh->code ? strtolower(trim($sh->code)) : '';
                        if ($vLoc === $shName || ($shCode && $vLoc === $shCode) || str_contains($vLoc, $shName) || ($shCode && str_contains($vLoc, $shCode))) {
                            $hasVariantInBranch = true;
                            $matchedVariantStock += (float) ($v['stock'] ?? 0);
                            break;
                        }
                    }
                }

                $hasWhStockInBranch = false;
                if (!empty($branchWhIds)) {
                    $bWhStock = $prod->warehouseStocks->whereIn('warehouse_id', $branchWhIds)->sum('total_pieces');
                    if ($bWhStock > 0) {
                        $hasWhStockInBranch = true;
                        $matchedVariantStock += $bWhStock;
                    }
                }

                if ($hasVariantInBranch || $hasWhStockInBranch) {
                    $isMatch = true;
                    $locationSpecificStock = (float) $matchedVariantStock;
                }
            } elseif ($whId) {
                $whStock = $prod->warehouseStocks->where('warehouse_id', $whId)->sum('total_pieces');
                $hasWhStock = $prod->warehouseStocks->where('warehouse_id', $whId)->isNotEmpty();

                $hasVariantInWh = false;
                foreach ($variants as $v) {
                    $vLoc = strtolower(trim($v['location'] ?? ''));
                    if (!$vLoc) continue;
                    foreach ($whRacks as $rk) {
                        $rkName = strtolower(trim($rk->name));
                        $rkCode = $rk->code ? strtolower(trim($rk->code)) : '';
                        if ($vLoc === $rkName || ($rkCode && $vLoc === $rkCode) || str_contains($vLoc, $rkName) || ($rkCode && str_contains($vLoc, $rkCode))) {
                            $hasVariantInWh = true;
                            break;
                        }
                    }
                }

                if ($hasWhStock || $hasVariantInWh) {
                    $isMatch = true;
                    $locationSpecificStock = (float) $whStock;
                }
            }

            if (!$isMatch) {
                continue;
            }

            $locationBreakdown = [];
            foreach ($prod->warehouseStocks as $ws) {
                $locationBreakdown[] = [
                    'warehouse_id'       => $ws->warehouse_id,
                    'warehouse_name'     => $ws->warehouse->warehouse_name ?? ('Warehouse #' . $ws->warehouse_id),
                    'warehouse_location' => $ws->warehouse->location ?? '',
                    'total_pieces'       => (float)$ws->total_pieces,
                    'quantity'           => (float)$ws->quantity,
                    'rack_shelf'         => $ws->remarks ?? '',
                ];
            }

            $result[] = [
                'id'                         => $prod->id,
                'item_code'                  => $prod->item_code,
                'item_name'                  => $prod->item_name,
                'image'                      => $prod->image,
                'category_name'              => $prod->category_relation->name ?? '',
                'barcode_path'               => $prod->barcode_path,
                'size_mode'                  => $prod->size_mode,
                'calculated_total_stock_qty' => $locationSpecificStock !== null ? $locationSpecificStock : $prod->warehouseStocks->sum('total_pieces'),
                'color'                      => $variants,
                'location_breakdown'         => $locationBreakdown,
                'cycle_count_metrics'        => $metrics,
            ];
        }

        return response()->json([
            'status'       => 'success',
            'warehouse_id' => $warehouse_id,
            'count'        => count($result),
            'products'     => $result,
        ]);
    }

    /**
     * Cycle Count: Fetch Products Due for Count Today or Past Due
     */
    public function getDueCycleCountItems()
    {
        $products = Product::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('next_count_date')
                  ->orWhere('next_count_date', '<=', Carbon::today()->toDateString());
            })
            ->with(['warehouseStocks.warehouse', 'category_relation', 'brand'])
            ->orderBy('next_count_date', 'asc')
            ->get();

        $result = [];
        foreach ($products as $prod) {
            $metrics = $this->calculateCycleCountMetrics($prod);
            $locationBreakdown = [];
            foreach ($prod->warehouseStocks as $ws) {
                $locationBreakdown[] = [
                    'warehouse_id'       => $ws->warehouse_id,
                    'warehouse_name'     => $ws->warehouse->warehouse_name ?? ('Warehouse #' . $ws->warehouse_id),
                    'warehouse_location' => $ws->warehouse->location ?? '',
                    'total_pieces'       => (float)$ws->total_pieces,
                    'quantity'           => (float)$ws->quantity,
                    'rack_shelf'         => $ws->remarks ?? '',
                ];
            }

            $variants = [];
            if ($prod->color) {
                $parsed = is_string($prod->color) ? json_decode($prod->color, true) : $prod->color;
                if (is_array($parsed)) {
                    $variants = $parsed;
                }
            }

            $result[] = [
                'id'                         => $prod->id,
                'item_code'                  => $prod->item_code,
                'item_name'                  => $prod->item_name,
                'image'                      => $prod->image,
                'category_name'              => $prod->category_relation->name ?? '',
                'barcode_path'               => $prod->barcode_path,
                'size_mode'                  => $prod->size_mode,
                'calculated_total_stock_qty' => $prod->warehouseStocks->sum('total_pieces'),
                'color'                      => $variants,
                'location_breakdown'         => $locationBreakdown,
                'cycle_count_metrics'        => $metrics,
            ];
        }

        return response()->json([
            'status'   => 'success',
            'count'    => count($result),
            'products' => $result,
        ]);
    }

    /**
     * Cycle Count: Update Schedule / Frequency Duration (1 Day, 7 Days, 30 Days, 90 Days, Auto ABC)
     */
    public function updateCycleCountSchedule(Request $request)
    {
        $productIds = $request->input('product_ids', []);
        if (is_numeric($productIds)) {
            $productIds = [(int)$productIds];
        } elseif (is_string($productIds)) {
            $productIds = json_decode($productIds, true) ?: [(int)$productIds];
        }

        $duration = $request->input('duration', '30'); // '1', '7', '30', '90', or 'auto'
        $mode = $request->input('mode', ($duration === 'auto' ? 'auto' : 'custom'));

        if (empty($productIds)) {
            return response()->json(['status' => 'error', 'message' => 'No products selected for schedule update.'], 400);
        }

        $updatedCount = 0;
        $products = Product::whereIn('id', $productIds)->get();

        foreach ($products as $prod) {
            $metrics = $this->calculateCycleCountMetrics($prod);

            if ($duration === 'auto') {
                $days = $metrics['suggested_days'];
                $class = $metrics['suggested_class'];
                $prod->cycle_count_frequency_mode = 'auto';
            } else {
                $days = max(1, (int)$duration);
                $prod->cycle_count_frequency_mode = 'custom';
                if ($days <= 7) {
                    $class = 'A';
                } elseif ($days <= 30) {
                    $class = 'B';
                } else {
                    $class = 'C';
                }
            }

            $prod->cycle_count_days = $days;
            $prod->cycle_count_class = $class;
            $prod->next_count_date = Carbon::now()->addDays($days)->toDateString();
            $prod->save();
            $updatedCount++;
        }

        $durationLabel = $duration === 'auto' ? 'Auto (ABC Velocity)' : ($duration . ' Day(s)');

        return response()->json([
            'status'        => 'success',
            'message'       => "Cycle count schedule updated for {$updatedCount} product(s) to {$durationLabel}.",
            'duration'      => $duration,
            'mode'          => $mode,
            'updated_count' => $updatedCount,
        ]);
    }

    /**
     * Synchronize configured product attributes payload into master attributes database tables.
     */
    protected function syncAttributesPayloadToMaster($attributesData)
    {
        try {
            $payload = $attributesData;
            if (is_string($payload)) {
                $payload = json_decode($payload, true);
            }
            if (is_string($payload)) {
                $payload = json_decode($payload, true);
            }
            if (!is_array($payload)) return;

            foreach ($payload as $item) {
                $aName = trim($item['name'] ?? '');
                if ($aName === '') continue;

                $attr = \App\Models\ProductAttribute::whereRaw('LOWER(TRIM(name)) = ?', [strtolower($aName)])->first();
                if (!$attr) {
                    $attr = \App\Models\ProductAttribute::create([
                        'name' => $aName,
                        'display_type' => 'Radio',
                        'creation_mode' => 'Instantly',
                    ]);
                }

                if (!empty($item['values']) && is_array($item['values'])) {
                    $existingVals = $attr->values()->pluck('value')->map(fn($v) => strtolower(trim($v)))->toArray();
                    $seq = (int)($attr->values()->max('sequence') ?? 0);
                    foreach ($item['values'] as $v) {
                        $valStr = trim(is_array($v) ? ($v['name'] ?? $v['value'] ?? '') : (string)$v);
                        if ($valStr !== '' && !in_array(strtolower($valStr), $existingVals, true)) {
                            \App\Models\ProductAttributeValue::create([
                                'product_attribute_id' => $attr->id,
                                'value' => $valStr,
                                'sequence' => ++$seq,
                            ]);
                            $existingVals[] = strtolower($valStr);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Error syncing attributes payload to master: ' . $e->getMessage());
        }
    }

    /**
     * Resolve or store a variant image for row $index from uploaded file or existing path.
     */
    private function resolveVariantImagePath(Request $request, int $index, array $variantImages): string
    {
        $files = $request->file('variant_image_file');
        if (is_array($files) && isset($files[$index]) && $files[$index] && $files[$index]->isValid()) {
            $file = $files[$index];
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            if (in_array($ext, $allowed, true)) {
                $dir = public_path('uploads/products/variants');
                if (!is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                $filename = 'var_' . time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $ext;
                $file->move($dir, $filename);
                return 'variants/' . $filename;
            }
        }

        return trim((string) ($variantImages[$index] ?? ''));
    }

    /**
     * Update only the targeted variant's regular sale price (or base product price if no variants)
     * when "Update my Regular Sales Price in inventory" is checked in the POS Item Price modal.
     */
    public function updateVariantSalePrice(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'new_price' => 'required|numeric|min:0',
            'variant_key' => 'nullable|string|max:191',
            'variant_index' => 'nullable|integer|min:0',
            'variant_name' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:191',
            'size' => 'nullable|string|max:191',
            'uom_name' => 'nullable|string|max:100',
            'uom_ratio' => 'nullable|numeric|min:0.0001',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $newPrice = round((float) $validated['new_price'], 2);
        $uomName = trim((string) ($validated['uom_name'] ?? ''));
        $uomRatio = (float) ($validated['uom_ratio'] ?? 1.0);
        if ($uomRatio <= 0) {
            $uomRatio = 1.0;
        }
        $isBaseUnit = abs($uomRatio - 1.0) < 0.0001;

        $variants = [];
        $hasVariants = false;
        if (! empty($product->color)) {
            $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
            if (is_array($parsed) && count($parsed) > 0 && isset($parsed[0]) && is_array($parsed[0])) {
                $variants = $parsed;
                $hasVariants = true;
            }
        }

        if ($hasVariants) {
            $stockService = app(\App\Services\StockService::class);
            $targetKey = trim((string) ($validated['variant_key'] ?? ''));
            $targetIdx = isset($validated['variant_index']) ? (int) $validated['variant_index'] : null;
            $targetName = strtolower(trim((string) ($validated['variant_name'] ?? '')));
            $targetColor = strtolower(trim((string) ($validated['color'] ?? '')));
            $targetSize = strtolower(trim((string) ($validated['size'] ?? '')));

            $matchedIdx = null;

            // 1. Exact variant_key match
            if ($targetKey !== '') {
                foreach ($variants as $idx => $v) {
                    if ($stockService->buildVariantKey($v, $idx) === $targetKey) {
                        $matchedIdx = $idx;
                        break;
                    }
                }
            }

            // 2. Variant index match
            if ($matchedIdx === null && $targetIdx !== null && isset($variants[$targetIdx])) {
                $matchedIdx = $targetIdx;
            }

            // 3. Variant name match
            if ($matchedIdx === null && $targetName !== '') {
                foreach ($variants as $idx => $v) {
                    $vName = strtolower(trim((string) ($v['name'] ?? '')));
                    $vSalesDesc = strtolower(trim((string) ($v['sales_desc'] ?? '')));
                    if ($vName === $targetName || ($vSalesDesc !== '' && $vSalesDesc === $targetName)) {
                        $matchedIdx = $idx;
                        break;
                    }
                }
            }

            // 4. Color + Size match
            if ($matchedIdx === null && ($targetColor !== '' || $targetSize !== '')) {
                foreach ($variants as $idx => $v) {
                    $vc = strtolower(trim((string) ($v['color'] ?? '')));
                    $vs = strtolower(trim((string) ($v['size'] ?? '')));
                    if ($vc === $targetColor && $vs === $targetSize) {
                        $matchedIdx = $idx;
                        break;
                    }
                }
            }

            if ($matchedIdx === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Matching variant not found for this product.',
                ], 404);
            }

            // Enforce Root Price boundary strictly on Base Unit (1x); bulk secondary packs may have discounted pack prices
            $rootPrice = (float) ($variants[$matchedIdx]['wholesale_price'] ?? ($product->wholesale_price ?? 0));
            $effectiveRoot = round($rootPrice * $uomRatio, 2);
            if ($isBaseUnit && $rootPrice > 0 && $newPrice < $rootPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Regular price cannot be lower than Root Price (Rs. ' . number_format($rootPrice, 2) . ').',
                ], 422);
            }

            $newPCode = PCodeService::encode($newPrice);

            if ($isBaseUnit) {
                $variants[$matchedIdx]['sale_price'] = $newPrice;
                $variants[$matchedIdx]['sky_p_code'] = $newPCode;
                $variants[$matchedIdx]['p_code'] = $newPCode;

                // Sync base unit price inside variant uom_data if defined
                if (!empty($variants[$matchedIdx]['uom_data'])) {
                    $vUom = $stockService->normalizeUomData($variants[$matchedIdx]['uom_data']);
                    if (is_array($vUom)) {
                        if (is_array($vUom['base_unit'] ?? null)) {
                            $vUom['base_unit']['price'] = $newPrice;
                        } else {
                            $vUom['base_unit'] = [
                                'name' => $uomName !== '' ? $uomName : ($variants[$matchedIdx]['unit'] ?? 'Pcs'),
                                'price' => $newPrice,
                                'cost' => (float) ($variants[$matchedIdx]['purch_price'] ?? 0),
                                'wholesale' => $rootPrice,
                            ];
                        }
                        if (!empty($vUom['units']) && is_array($vUom['units'])) {
                            foreach ($vUom['units'] as &$u) {
                                if (!empty($u['is_base']) || abs((float) ($u['ratio'] ?? 1) - 1.0) < 0.0001) {
                                    $u['price'] = $newPrice;
                                }
                            }
                            unset($u);
                        }
                        $variants[$matchedIdx]['uom_data'] = $vUom;
                    }
                }
            } else {
                // Secondary UoM update: isolate onto this variant's uom_data (cloning General if needed)
                $vUom = !empty($variants[$matchedIdx]['uom_data'])
                    ? $stockService->normalizeUomData($variants[$matchedIdx]['uom_data'])
                    : null;

                if (!is_array($vUom) || empty($vUom['units'])) {
                    $genList = $product->getUomUnitsList();
                    $baseRow = $genList[0] ?? ['name' => $variants[$matchedIdx]['unit'] ?? 'Pcs', 'price' => (float) ($variants[$matchedIdx]['sale_price'] ?? 0), 'cost' => (float) ($variants[$matchedIdx]['purch_price'] ?? 0)];
                    $secUnits = [];
                    foreach (array_slice($genList, 1) as $g) {
                        $secUnits[] = [
                            'name' => $g['name'],
                            'ratio' => (float) $g['ratio'],
                            'price' => (float) $g['price'],
                            'cost' => (float) $g['cost'],
                            'wholesale' => (float) ($g['wholesale'] ?? 0),
                            'is_base' => false,
                        ];
                    }
                    $vUom = [
                        'base_unit' => [
                            'name' => $baseRow['name'],
                            'price' => (float) ($variants[$matchedIdx]['sale_price'] ?? $baseRow['price']),
                            'cost' => (float) ($variants[$matchedIdx]['purch_price'] ?? $baseRow['cost']),
                            'wholesale' => $rootPrice,
                        ],
                        'sell_unit' => $product->getUomSellUnit(),
                        'units' => $secUnits,
                    ];
                }

                $foundUnit = false;
                $targetUnitLower = strtolower($uomName);
                foreach ($vUom['units'] as &$u) {
                    $uNameLower = strtolower(trim((string) ($u['name'] ?? '')));
                    $uRatioVal = (float) ($u['ratio'] ?? 1);
                    if (($targetUnitLower !== '' && $uNameLower === $targetUnitLower) || ($targetUnitLower === '' && abs($uRatioVal - $uomRatio) < 0.0001)) {
                        $u['price'] = $newPrice;
                        $foundUnit = true;
                        break;
                    }
                }
                unset($u);

                if (!$foundUnit) {
                    $vUom['units'][] = [
                        'name' => $uomName !== '' ? $uomName : ('Unit ' . $uomRatio . 'x'),
                        'ratio' => $uomRatio,
                        'price' => $newPrice,
                        'cost' => round(((float) ($variants[$matchedIdx]['purch_price'] ?? 0)) * $uomRatio, 4),
                        'wholesale' => $effectiveRoot,
                        'is_base' => false,
                    ];
                }

                $variants[$matchedIdx]['uom_data'] = $vUom;
                $newPCode = (string) ($variants[$matchedIdx]['sky_p_code'] ?? ($variants[$matchedIdx]['p_code'] ?? PCodeService::encode($variants[$matchedIdx]['sale_price'] ?? 0)));
            }

            $product->color = json_encode($variants);
            $product->save();

            return response()->json([
                'success' => true,
                'message' => $isBaseUnit
                    ? 'Variant regular sale price updated in inventory.'
                    : "Variant unit '{$uomName}' price updated in inventory.",
                'new_price' => $newPrice,
                'sky_p_code' => $newPCode,
                'uom_name' => $uomName,
                'uom_ratio' => $uomRatio,
                'scope' => $isBaseUnit ? 'variant' : 'variant_uom',
            ]);
        }

        // Base product without JSON variants — enforce Root Price boundary strictly on Base Unit (1x)
        $rootPrice = (float) ($product->wholesale_price ?? 0);
        if ($isBaseUnit && $rootPrice > 0 && $newPrice < $rootPrice) {
            return response()->json([
                'success' => false,
                'message' => 'Regular price cannot be lower than Root Price (Rs. ' . number_format($rootPrice, 2) . ').',
            ], 422);
        }

        $newPCode = PCodeService::encode($newPrice);

        if ($isBaseUnit) {
            $product->sale_price_per_piece = $newPrice;
            $product->p_code = $newPCode;
            $product->save();
        } else {
            $stockService = app(\App\Services\StockService::class);
            $pUom = $stockService->normalizeUomData($product->uom_data);
            if (!is_array($pUom) || empty($pUom['units'])) {
                $pUom = ['base_unit' => ['name' => $product->unit->name ?? 'Pcs', 'price' => (float) $product->sale_price_per_piece], 'units' => []];
            }
            $found = false;
            foreach ($pUom['units'] as &$u) {
                if (strtolower(trim((string) ($u['name'] ?? ''))) === strtolower($uomName)) {
                    $u['price'] = $newPrice;
                    $found = true;
                    break;
                }
            }
            unset($u);
            if (!$found) {
                $pUom['units'][] = ['name' => $uomName !== '' ? $uomName : ('Unit ' . $uomRatio . 'x'), 'ratio' => $uomRatio, 'price' => $newPrice, 'is_base' => false];
            }
            $product->uom_data = json_encode($pUom);
            $product->save();
            $newPCode = (string) ($product->p_code ?: $newPCode);
        }

        return response()->json([
            'success' => true,
            'message' => $isBaseUnit
                ? 'Product regular sale price updated in inventory.'
                : "Product unit '{$uomName}' price updated in inventory.",
            'new_price' => $newPrice,
            'sky_p_code' => $newPCode,
            'uom_name' => $uomName,
            'uom_ratio' => $uomRatio,
            'scope' => $isBaseUnit ? 'product' : 'product_uom',
        ]);
    }
}

