<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use App\Models\StorageLocation;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VariantLocationController extends Controller
{
    /**
     * Display the Variant Location Manager page.
     */
    public function index()
    {
        $warehouses = Warehouse::orderBy('warehouse_name')->get();
        $branches = Branch::orderBy('name')->get();

        $racks = StorageLocation::with('warehouse')
            ->where('type', 'warehouse_rack')
            ->orderBy('warehouse_id')
            ->orderBy('name')
            ->get();

        $shelves = StorageLocation::with('branch')
            ->where('type', 'shop_shelf')
            ->orderBy('branch_id')
            ->orderBy('name')
            ->get();

        return view('admin_panel.variant_locations.index', compact('warehouses', 'branches', 'racks', 'shelves'));
    }

    /**
     * Return paginated list of product variants with current storage locations and stats.
     */
    public function list(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $status = strtolower(trim((string) $request->get('status', 'all')));
        $filterLocId = $request->get('storage_location_id');
        $filterLocId = ($filterLocId !== null && $filterLocId !== '') ? (int) $filterLocId : null;
        $page = max(1, (int) $request->get('page', 1));
        $perPage = max(1, min(100, (int) $request->get('per_page', 25)));

        $stockService = app(StockService::class);

        $products = Product::query()
            ->select('id', 'item_name', 'item_code', 'item_number', 'color', 'is_active')
            ->with(['warehouseStocks.storageLocation.warehouse', 'warehouseStocks.storageLocation.branch', 'warehouseStocks.warehouse'])
            ->where('is_active', true)
            ->orderBy('item_name')
            ->get();

        $allLocationsById = StorageLocation::with(['warehouse', 'branch'])->get()->keyBy('id');

        $allRows = [];
        $totalCount = 0;
        $assignedCount = 0;
        $unassignedCount = 0;

        foreach ($products as $p) {
            $variants = [];
            if (! empty($p->color)) {
                $parsed = is_string($p->color) ? json_decode($p->color, true) : $p->color;
                if (is_array($parsed) && count($parsed) > 0 && isset($parsed[0]) && is_array($parsed[0])) {
                    $variants = $parsed;
                }
            }

            if (count($variants) > 0) {
                foreach ($variants as $vIdx => $v) {
                    $vKey = $stockService->buildVariantKey($v, $vIdx);
                    $ws = $p->warehouseStocks->first(function ($row) use ($vKey) {
                        return $row->variant_key === $vKey;
                    });

                    $vColor = (isset($v['color']) && $v['color'] !== '-') ? trim((string) $v['color']) : '';
                    $vSize = (isset($v['size']) && $v['size'] !== '-') ? trim((string) $v['size']) : '';
                    $vAttrParts = array_filter([$vColor, $vSize], fn ($x) => $x !== '');
                    $vName = trim((string) ($v['name'] ?? $p->item_name));
                    $displayVariant = ! empty($vAttrParts)
                        ? implode(' / ', $vAttrParts)
                        : ($vName !== '' && $vName !== $p->item_name ? $vName : 'Variant #' . ($vIdx + 1));

                    $locId = $ws?->storage_location_id ? (int) $ws->storage_location_id : null;
                    if (! $locId && ! empty($v['storage_location_id'])) {
                        $locId = (int) $v['storage_location_id'];
                    }

                    $locObj = $locId ? ($ws?->storageLocation ?: $allLocationsById->get($locId)) : null;
                    $legacyLocText = trim((string) ($v['location'] ?? ($v['rack_shelf'] ?? '')));

                    $isAssigned = $locObj !== null || $legacyLocText !== '';
                    $locationLabel = $locObj
                        ? $locObj->full_display_name
                        : ($legacyLocText !== '' ? $legacyLocText : null);
                    $locationType = $locObj ? $locObj->type : ($legacyLocText !== '' ? 'legacy' : null);

                    $stockVal = $ws
                        ? (float) $ws->total_pieces
                        : (float) ($v['stock'] ?? 0);

                    $uCode = trim((string) ($v['item_number'] ?? ($v['item_no'] ?? ($v['sku'] ?? ($p->item_number ?: $p->item_code)))));

                    $row = [
                        'product_id' => $p->id,
                        'variant_index' => $vIdx,
                        'variant_key' => $vKey,
                        'u_code' => $uCode !== '' ? $uCode : ('P-' . $p->id),
                        'product_name' => $p->item_name,
                        'variant_label' => $displayVariant,
                        'sku' => (string) ($v['sku'] ?? $p->item_code ?? ''),
                        'stock' => round($stockVal, 4),
                        'warehouse_id' => $ws?->warehouse_id,
                        'warehouse_name' => $ws?->warehouse?->warehouse_name ?? null,
                        'storage_location_id' => $locObj?->id,
                        'location_label' => $locationLabel,
                        'location_type' => $locationType,
                        'is_assigned' => $isAssigned,
                    ];

                    $totalCount++;
                    if ($isAssigned) {
                        $assignedCount++;
                    } else {
                        $unassignedCount++;
                    }

                    $allRows[] = $row;
                }
            } else {
                $ws = $p->warehouseStocks->first(function ($row) {
                    return $row->variant_key === 'default' || $row->variant_key === null || $row->variant_key === '';
                });

                $locId = $ws?->storage_location_id ? (int) $ws->storage_location_id : null;
                $locObj = $locId ? ($ws?->storageLocation ?: $allLocationsById->get($locId)) : null;
                $isAssigned = $locObj !== null;
                $stockVal = (float) ($ws?->total_pieces ?? $p->warehouseStocks->sum('total_pieces'));
                $uCode = trim((string) ($p->item_number ?: $p->item_code));

                $row = [
                    'product_id' => $p->id,
                    'variant_index' => null,
                    'variant_key' => 'default',
                    'u_code' => $uCode !== '' ? $uCode : ('P-' . $p->id),
                    'product_name' => $p->item_name,
                    'variant_label' => 'Standard',
                    'sku' => (string) ($p->item_code ?? ''),
                    'stock' => round($stockVal, 4),
                    'warehouse_id' => $ws?->warehouse_id,
                    'warehouse_name' => $ws?->warehouse?->warehouse_name ?? null,
                    'storage_location_id' => $locObj?->id,
                    'location_label' => $locObj?->full_display_name,
                    'location_type' => $locObj?->type,
                    'is_assigned' => $isAssigned,
                ];

                $totalCount++;
                if ($isAssigned) {
                    $assignedCount++;
                } else {
                    $unassignedCount++;
                }

                $allRows[] = $row;
            }
        }

        // Apply filters
        $searchLower = strtolower($search);
        $filtered = array_values(array_filter($allRows, function ($row) use ($searchLower, $status, $filterLocId) {
            if ($status === 'assigned' && ! $row['is_assigned']) {
                return false;
            }
            if ($status === 'unassigned' && $row['is_assigned']) {
                return false;
            }
            if ($filterLocId !== null && (int) ($row['storage_location_id'] ?? 0) !== $filterLocId) {
                return false;
            }
            if ($searchLower !== '') {
                $haystack = strtolower(implode(' ', [
                    $row['u_code'],
                    $row['product_name'],
                    $row['variant_label'],
                    $row['sku'],
                    $row['location_label'] ?? '',
                    $row['warehouse_name'] ?? '',
                ]));
                if (! str_contains($haystack, $searchLower)) {
                    return false;
                }
            }
            return true;
        }));

        $filteredTotal = count($filtered);
        $lastPage = max(1, (int) ceil($filteredTotal / $perPage));
        $page = min($page, $lastPage);
        $offset = ($page - 1) * $perPage;
        $paginated = array_slice($filtered, $offset, $perPage);

        return response()->json([
            'data' => $paginated,
            'meta' => [
                'current_page' => $page,
                'last_page' => $lastPage,
                'total' => $filteredTotal,
                'per_page' => $perPage,
            ],
            'stats' => [
                'total' => $totalCount,
                'assigned' => $assignedCount,
                'unassigned' => $unassignedCount,
            ],
        ]);
    }

    /**
     * Assign, move, or clear storage location for one or many product variants.
     */
    public function assign(Request $request)
    {
        $validated = $request->validate([
            'storage_location_id' => 'nullable|exists:storage_locations,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variant_index' => 'nullable|integer|min:0',
            'items.*.variant_key' => 'nullable|string|max:191',
        ]);

        $locId = $validated['storage_location_id'] ?? null;
        $location = $locId ? StorageLocation::with(['warehouse', 'branch'])->find($locId) : null;
        $locationLabel = $location ? $location->full_display_name : null;
        $locationType = $location ? $location->type : null;
        $defaultWarehouseId = Warehouse::value('id');
        $stockService = app(StockService::class);

        $updatedCount = 0;

        DB::transaction(function () use ($validated, $location, $locationLabel, $defaultWarehouseId, $stockService, &$updatedCount) {
            // Group items by product_id to minimize product JSON saves
            $grouped = [];
            foreach ($validated['items'] as $item) {
                $grouped[(int) $item['product_id']][] = $item;
            }

            foreach ($grouped as $productId => $items) {
                $product = Product::find($productId);
                if (! $product) {
                    continue;
                }

                $variants = [];
                $hasJsonVariants = false;
                if (! empty($product->color)) {
                    $parsed = is_string($product->color) ? json_decode($product->color, true) : $product->color;
                    if (is_array($parsed) && count($parsed) > 0 && isset($parsed[0]) && is_array($parsed[0])) {
                        $variants = $parsed;
                        $hasJsonVariants = true;
                    }
                }

                $productJsonDirty = false;

                foreach ($items as $item) {
                    $vIdx = isset($item['variant_index']) && $item['variant_index'] !== null ? (int) $item['variant_index'] : null;
                    $vKey = trim((string) ($item['variant_key'] ?? ''));

                    if ($hasJsonVariants && $vIdx !== null && isset($variants[$vIdx])) {
                        if ($vKey === '') {
                            $vKey = $stockService->buildVariantKey($variants[$vIdx], $vIdx);
                        }

                        if ($location) {
                            $variants[$vIdx]['storage_location_id'] = $location->id;
                            $variants[$vIdx]['location'] = $locationLabel;
                            $variants[$vIdx]['rack_shelf'] = $location->name;
                        } else {
                            unset($variants[$vIdx]['storage_location_id']);
                            $variants[$vIdx]['location'] = '';
                            $variants[$vIdx]['rack_shelf'] = '';
                        }
                        $productJsonDirty = true;
                        $variantName = $variants[$vIdx]['name'] ?? $product->item_name;
                    } else {
                        if ($vKey === '') {
                            $vKey = 'default';
                        }
                        $variantName = $product->item_name;
                    }

                    // Locate existing WarehouseStock row matching (product_id, variant_key)
                    $ws = WarehouseStock::where('product_id', $product->id)
                        ->where(function ($q) use ($vKey) {
                            $q->where('variant_key', $vKey);
                            if ($vKey === 'default') {
                                $q->orWhereNull('variant_key')->orWhere('variant_key', '');
                            }
                        })
                        ->first();

                    $targetWarehouseId = null;
                    if ($location && $location->type === 'warehouse_rack' && $location->warehouse_id) {
                        $targetWarehouseId = (int) $location->warehouse_id;
                    } elseif ($ws && $ws->warehouse_id) {
                        $targetWarehouseId = (int) $ws->warehouse_id;
                    } else {
                        $targetWarehouseId = $defaultWarehouseId ? (int) $defaultWarehouseId : null;
                    }

                    if ($ws) {
                        $updateData = [
                            'storage_location_id' => $location ? $location->id : null,
                        ];
                        if ($location && $location->type === 'warehouse_rack' && $location->warehouse_id) {
                            $updateData['warehouse_id'] = (int) $location->warehouse_id;
                        }
                        if ($vKey !== '' && ($ws->variant_key === null || $ws->variant_key === '')) {
                            $updateData['variant_key'] = $vKey;
                        }
                        $ws->update($updateData);
                    } elseif ($targetWarehouseId) {
                        $initialPieces = ($hasJsonVariants && $vIdx !== null && isset($variants[$vIdx]))
                            ? (float) ($variants[$vIdx]['stock'] ?? 0)
                            : 0;
                        WarehouseStock::create([
                            'warehouse_id' => $targetWarehouseId,
                            'product_id' => $product->id,
                            'variant_key' => $vKey,
                            'variant_name' => $variantName,
                            'quantity' => $initialPieces,
                            'total_pieces' => $initialPieces,
                            'storage_location_id' => $location ? $location->id : null,
                        ]);
                    }

                    $updatedCount++;
                }

                if ($productJsonDirty) {
                    $product->color = json_encode($variants);
                    $product->save();
                }
            }
        });

        $message = $location
            ? "Updated location for {$updatedCount} item(s) to {$locationLabel}."
            : "Cleared location for {$updatedCount} item(s).";

        return response()->json([
            'success' => true,
            'message' => $message,
            'updated_count' => $updatedCount,
            'storage_location_id' => $location?->id,
            'location_label' => $locationLabel,
            'location_type' => $locationType,
        ]);
    }

    /**
     * Quickly create a new Warehouse Rack or Shop Shelf from the Variant Locations screen.
     */
    public function quickCreateLocation(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:warehouse_rack,shop_shelf',
            'name' => 'required|string|max:191',
            'code' => 'nullable|string|max:100',
            'warehouse_id' => 'required_if:type,warehouse_rack|nullable|exists:warehouses,id',
            'branch_id' => 'required_if:type,shop_shelf|nullable|exists:branches,id',
        ]);

        $type = $validated['type'];
        $name = trim($validated['name']);

        $dupQuery = StorageLocation::where('type', $type)->where('name', $name);
        if ($type === 'warehouse_rack') {
            $dupQuery->where('warehouse_id', $validated['warehouse_id']);
        } else {
            $dupQuery->where('branch_id', $validated['branch_id']);
        }

        if ($dupQuery->exists()) {
            return response()->json([
                'success' => false,
                'message' => $type === 'warehouse_rack'
                    ? 'This Rack name already exists in the selected Warehouse.'
                    : 'This Shelf name already exists in the selected Shop / Branch.',
            ], 422);
        }

        $location = StorageLocation::create([
            'type' => $type,
            'name' => $name,
            'code' => ! empty($validated['code']) ? trim($validated['code']) : null,
            'warehouse_id' => $type === 'warehouse_rack' ? $validated['warehouse_id'] : null,
            'branch_id' => $type === 'shop_shelf' ? $validated['branch_id'] : null,
            'creater_id' => Auth::id(),
        ]);

        $location->load(['warehouse', 'branch']);

        return response()->json([
            'success' => true,
            'location' => [
                'id' => $location->id,
                'type' => $location->type,
                'name' => $location->name,
                'code' => $location->code,
                'full_display_name' => $location->full_display_name,
            ],
        ]);
    }
}
