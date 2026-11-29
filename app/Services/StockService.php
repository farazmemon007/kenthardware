<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StorageLocation;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Decode uom_data whether passed as array, JSON string, or double-encoded JSON string.
     */
    public function normalizeUomData($rawUomData): ?array
    {
        if (empty($rawUomData)) {
            return null;
        }
        $data = $rawUomData;
        for ($i = 0; $i < 3 && is_string($data); $i++) {
            $decoded = json_decode($data, true);
            if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $data = $decoded;
        }
        return is_array($data) ? $data : null;
    }

    /**
     * Decode product->color variants array safely.
     */
    public function decodeVariants($colorColumn): array
    {
        if (empty($colorColumn)) {
            return [];
        }
        $decoded = is_string($colorColumn) ? json_decode($colorColumn, true) : $colorColumn;
        if (is_string($decoded)) {
            $decoded = json_decode($decoded, true);
        }
        if (is_array($decoded) && isset($decoded[0]) && is_array($decoded[0])) {
            return array_values($decoded);
        }
        return [];
    }

    /**
     * Build canonical variant key for warehouse_stocks / cycle_count_items / stock_movements.
     */
    public function buildVariantKey(array $variant, ?int $index = null): string
    {
        $serial = trim((string) ($variant['serial_no'] ?? ''));
        if ($serial !== '') {
            return 'SN:' . $serial;
        }
        $size = strtolower(trim((string) ($variant['size'] ?? '-')));
        $color = strtolower(trim((string) ($variant['color'] ?? '-')));
        $name = strtolower(trim((string) ($variant['name'] ?? '')));
        $key = "SC:{$size}|{$color}|{$name}";
        if ($key === 'SC:-|-|' && $index !== null) {
            return "IDX:{$index}";
        }
        return substr($key, 0, 191);
    }

    /**
     * Resolve a matching variant from product->color using index, JSON/base64 payload, or string key.
     */
    public function resolveVariant(Product $product, $colorPayloadOrKey = null, ?int $variantIndex = null): ?array
    {
        $variants = $this->decodeVariants($product->color);
        if (empty($variants)) {
            return null;
        }

        if ($variantIndex !== null && isset($variants[$variantIndex])) {
            $v = $variants[$variantIndex];
            return [
                'index'        => $variantIndex,
                'variant'      => $v,
                'variant_key'  => $this->buildVariantKey($v, $variantIndex),
                'variant_name' => $v['name'] ?? $product->item_name,
            ];
        }

        if (empty($colorPayloadOrKey)) {
            return null;
        }

        $needle = [];
        if (is_array($colorPayloadOrKey)) {
            $needle = $colorPayloadOrKey;
        } elseif (is_string($colorPayloadOrKey)) {
            $rawStr = trim($colorPayloadOrKey);
            if (str_starts_with($rawStr, 'SN:') || str_starts_with($rawStr, 'SC:') || str_starts_with($rawStr, 'IDX:')) {
                foreach ($variants as $idx => $v) {
                    if ($this->buildVariantKey($v, $idx) === $rawStr) {
                        return [
                            'index'        => $idx,
                            'variant'      => $v,
                            'variant_key'  => $rawStr,
                            'variant_name' => $v['name'] ?? $product->item_name,
                        ];
                    }
                }
            }
            $b64 = base64_decode($rawStr, true);
            $decoded = ($b64 !== false) ? json_decode($b64, true) : null;
            if (!is_array($decoded)) {
                $decoded = json_decode($rawStr, true);
            }
            if (is_array($decoded)) {
                $needle = $decoded;
            } elseif (str_contains($rawStr, '|')) {
                $parts = array_map('trim', explode('|', $rawStr));
                if (count($parts) >= 3) {
                    $needle = ['name' => $parts[0], 'size' => $parts[1], 'color' => $parts[2]];
                } elseif (count($parts) === 2) {
                    $needle = ['size' => $parts[0], 'color' => $parts[1]];
                }
            } else {
                $needle = ['name' => $rawStr, 'color' => $rawStr];
            }
        }

        $nSerial  = trim((string) ($needle['serial_no'] ?? ''));
        $nBarcode = trim((string) ($needle['barcode'] ?? ''));
        $nSize    = strtolower(trim((string) ($needle['size'] ?? ($needle['size_val'] ?? '-'))));
        $nColor   = strtolower(trim((string) ($needle['color'] ?? ($needle['color_val'] ?? '-'))));
        $nName    = strtolower(trim((string) ($needle['name'] ?? '')));

        foreach ($variants as $idx => $v) {
            if ($nSerial !== '' && trim((string) ($v['serial_no'] ?? '')) === $nSerial) {
                return ['index' => $idx, 'variant' => $v, 'variant_key' => $this->buildVariantKey($v, $idx), 'variant_name' => $v['name'] ?? $product->item_name];
            }
            if ($nBarcode !== '' && trim((string) ($v['barcode'] ?? '')) === $nBarcode) {
                return ['index' => $idx, 'variant' => $v, 'variant_key' => $this->buildVariantKey($v, $idx), 'variant_name' => $v['name'] ?? $product->item_name];
            }
        }

        foreach ($variants as $idx => $v) {
            $vSize  = strtolower(trim((string) ($v['size'] ?? '-')));
            $vColor = strtolower(trim((string) ($v['color'] ?? '-')));
            $vName  = strtolower(trim((string) ($v['name'] ?? '')));
            if (($vSize === $nSize && $vColor === $nColor) || ($nName !== '' && $vName === $nName)) {
                return ['index' => $idx, 'variant' => $v, 'variant_key' => $this->buildVariantKey($v, $idx), 'variant_name' => $v['name'] ?? $product->item_name];
            }
        }

        return null;
    }

    /**
     * Resolve storage_locations.id from rack/shelf name or code.
     */
    public function resolveStorageLocationId(?string $locationName, ?int $warehouseId = null): ?int
    {
        $loc = trim((string) ($locationName ?? ''));
        if ($loc === '') {
            return null;
        }
        $lower = strtolower($loc);
        $q = StorageLocation::query()->where(function ($sub) use ($lower) {
            $sub->whereRaw('LOWER(TRIM(name)) = ?', [$lower])
                ->orWhereRaw('LOWER(TRIM(code)) = ?', [$lower]);
        });
        if ($warehouseId) {
            $whMatch = (clone $q)->where('warehouse_id', $warehouseId)->value('id');
            if ($whMatch) {
                return (int) $whMatch;
            }
        }
        $any = $q->value('id');
        return $any ? (int) $any : null;
    }

    /**
     * Find UOM tier info for a product.
     */
    public function resolveUomDetails(Product $product, ?string $uomName = null, ?float $explicitRatio = null): array
    {
        $units = $product->getUomUnitsList();
        $baseName = $product->unit ? $product->unit->name : 'Pcs';
        $basePrice = (float) ($product->sale_price_per_piece ?: 0);
        $baseCost = (float) ($product->purchase_price_per_piece ?: 0);

        if (!empty($uomName)) {
            $needle = strtolower(trim($uomName));
            foreach ($units as $u) {
                if (strtolower(trim((string) ($u['name'] ?? ''))) === $needle) {
                    $ratio = (float) ($u['ratio'] ?? 1);
                    if ($ratio <= 0) {
                        $ratio = 1.0;
                    }
                    return [
                        'matched' => true,
                        'name'    => $u['name'],
                        'ratio'   => $ratio,
                        'price'   => (float) ($u['price'] ?? ($basePrice * $ratio)),
                        'cost'    => (float) ($u['cost'] ?? ($baseCost * $ratio)),
                        'is_base' => !empty($u['is_base']),
                    ];
                }
            }
        }

        $ratio = ($explicitRatio !== null && $explicitRatio > 0) ? (float) $explicitRatio : 1.0;
        return [
            'matched' => false,
            'name'    => $uomName ?: $baseName,
            'ratio'   => $ratio,
            'price'   => $basePrice * $ratio,
            'cost'    => $baseCost * $ratio,
            'is_base' => abs($ratio - 1.0) < 0.00001,
        ];
    }

    /**
     * Convert an input quantity (in selected UOM / unit / carton) to base stock units.
     */
    public function convertToBaseQty(
        Product $product,
        float $inputQty,
        ?string $uomName = null,
        ?float $explicitRatio = null,
        ?string $sizeMode = null,
        ?float $ppb = null,
        $variantJson = null,
        ?string $rawQtyString = null
    ): float {
        // 1. Check Multi-UOM first if explicit uomName matches or explicit ratio is non-1
        $uom = $this->resolveUomDetails($product, $uomName, $explicitRatio);
        if ($uom['matched'] && (!empty($uomName))) {
            return $inputQty * (float) $uom['ratio'];
        }
        if ($explicitRatio !== null && $explicitRatio > 0 && abs($explicitRatio - 1.0) > 0.00001) {
            return $inputQty * (float) $explicitRatio;
        }

        $mode = $sizeMode ?: ($product->size_mode ?? 'by_pieces');
        $unitLower = strtolower(trim((string) ($uomName ?? '')));
        $boxPpb = (float) ($ppb > 0 ? $ppb : ($product->pieces_per_box > 0 ? $product->pieces_per_box : 1));

        // 2. Carton / box syntax (e.g. 2.5 boxes = 2 boxes + 5 pcs)
        if ($mode === 'by_cartons' || in_array($unitLower, ['carton', 'ctn', 'box'])) {
            $str = $rawQtyString !== null ? (string) $rawQtyString : (string) $inputQty;
            if (strpos($str, '.') !== false && $boxPpb > 1) {
                [$boxes, $loose] = explode('.', $str, 2);
                return ((int) $boxes * $boxPpb) + (int) $loose;
            }
            return $inputQty * $boxPpb;
        }

        // 3. Gram to Kg conversion
        if (in_array($unitLower, ['gm', 'g', 'gram', 'grams']) && $mode === 'by_kg') {
            return $inputQty / 1000.0;
        }

        // 4. Kg / Gm piece-based variant conversion
        if (in_array($mode, ['by_kg', 'by_gm']) && $variantJson) {
            $resolved = $this->resolveVariant($product, $variantJson);
            $conv = $resolved ? (float) ($resolved['variant']['conv_factor'] ?? 1) : 1.0;
            if (in_array($unitLower, ['pcs', 'pc', 'piece']) || ($conv > 0 && abs($conv - 1.0) > 0.00001)) {
                return $inputQty * ($conv > 0 ? $conv : 1.0);
            }
        }

        return $inputQty;
    }

    /**
     * Ensure legacy unsplit (variant_key = NULL) row is split or converted cleanly before mutating a variant row.
     */
    protected function ensureVariantRowExists(int $warehouseId, Product $product, array $variantMatch): WarehouseStock
    {
        $vKey = $variantMatch['variant_key'];
        $existing = WarehouseStock::where('warehouse_id', $warehouseId)
            ->where('product_id', $product->id)
            ->where('variant_key', $vKey)
            ->lockForUpdate()
            ->first();

        if ($existing) {
            return $existing;
        }

        $variants = $this->decodeVariants($product->color);
        $legacyNullRow = WarehouseStock::where('warehouse_id', $warehouseId)
            ->where('product_id', $product->id)
            ->whereNull('variant_key')
            ->lockForUpdate()
            ->first();

        // Migrate legacy unsplit catch-all row cleanly into per-variant rows when possible
        if ($legacyNullRow) {
            if (count($variants) <= 1) {
                $legacyNullRow->variant_key = $vKey;
                $legacyNullRow->variant_name = $variantMatch['variant_name'];
                $legacyNullRow->save();
                return $legacyNullRow;
            }

            $vSum = 0.0;
            foreach ($variants as $v) {
                $cf = (float) ($v['conv_factor'] ?? 1);
                if ($cf <= 0) $cf = 1.0;
                $vSum += ((float) ($v['stock'] ?? 0)) * $cf;
            }
            $legacyTotal = (float) $legacyNullRow->total_pieces;

            if ($vSum > 0 && abs($legacyTotal - $vSum) < 0.01) {
                $targetRow = null;
                $legacyNullRow->delete();
                foreach ($variants as $idx => $v) {
                    $cf = (float) ($v['conv_factor'] ?? 1);
                    if ($cf <= 0) $cf = 1.0;
                    $vPieces = ((float) ($v['stock'] ?? 0)) * $cf;
                    $rowKey = $this->buildVariantKey($v, $idx);
                    $locStr = $v['location'] ?? '';
                    $created = WarehouseStock::create([
                        'warehouse_id'        => $warehouseId,
                        'product_id'          => $product->id,
                        'variant_key'         => $rowKey,
                        'variant_name'        => $v['name'] ?? $product->item_name,
                        'quantity'            => $cf > 0 ? floor($vPieces / $cf) : $vPieces,
                        'total_pieces'        => $vPieces,
                        'storage_location_id' => $this->resolveStorageLocationId($locStr, $warehouseId) ?? $legacyNullRow->storage_location_id,
                        'remarks'             => $locStr ?: $legacyNullRow->remarks,
                    ]);
                    if ($rowKey === $vKey) {
                        $targetRow = $created;
                    }
                }
                if ($targetRow) {
                    return $targetRow;
                }
            }
        }

        $v = $variantMatch['variant'];
        $locStr = $v['location'] ?? '';
        return WarehouseStock::create([
            'warehouse_id'        => $warehouseId,
            'product_id'          => $product->id,
            'variant_key'         => $vKey,
            'variant_name'        => $variantMatch['variant_name'],
            'quantity'            => 0,
            'total_pieces'        => 0,
            'storage_location_id' => $this->resolveStorageLocationId($locStr, $warehouseId),
            'remarks'             => $locStr ?: null,
        ]);
    }

    /**
     * Resolve or initialize the WarehouseStock row (per variant when applicable) for a given warehouse.
     */
    public function resolveOrCreateStockRow(
        int $warehouseId,
        Product $product,
        $colorPayloadOrKey = null,
        ?int $variantIndex = null
    ): WarehouseStock {
        $variantMatch = $this->resolveVariant($product, $colorPayloadOrKey, $variantIndex);
        if ($variantMatch) {
            return $this->ensureVariantRowExists($warehouseId, $product, $variantMatch);
        }

        return WarehouseStock::firstOrCreate(
            [
                'warehouse_id' => $warehouseId,
                'product_id'   => $product->id,
                'variant_key'  => null,
            ],
            [
                'quantity'       => 0,
                'total_pieces'   => 0,
            ]
        );
    }

    /**
     * Adjust stock by delta (positive or negative) for a specific variant (or non-variant product).
     */
    public function adjustStock(
        int $warehouseId,
        int $productId,
        float $deltaBaseQty,
        $colorPayloadOrKey = null,
        ?int $variantIndex = null,
        ?string $locationName = null,
        ?string $refType = null,
        ?int $refId = null,
        ?string $note = null,
        bool $logMovement = true,
        string $movementType = 'adjustment'
    ): WarehouseStock {
        $product = Product::lockForUpdate()->findOrFail($productId);
        $variantMatch = $this->resolveVariant($product, $colorPayloadOrKey, $variantIndex);

        if ($variantMatch) {
            $whStock = $this->ensureVariantRowExists($warehouseId, $product, $variantMatch);
        } else {
            $whStock = WarehouseStock::firstOrCreate(
                [
                    'warehouse_id' => $warehouseId,
                    'product_id'   => $productId,
                    'variant_key'  => null,
                ],
                [
                    'quantity'       => 0,
                    'total_pieces'   => 0,
                ]
            );
        }

        $oldPieces = (float) ($whStock->total_pieces ?? 0);
        $newPieces = $oldPieces + $deltaBaseQty;
        $ppb = (float) ($product->pieces_per_box > 0 ? $product->pieces_per_box : 1);

        $whStock->total_pieces = $newPieces;
        if ($ppb > 1 && in_array($product->size_mode, ['by_cartons', 'by_size'])) {
            $whStock->quantity = floor(max(0, $newPieces) / $ppb);
        } else {
            $whStock->quantity = $newPieces;
        }

        if (!empty($locationName)) {
            $locId = $this->resolveStorageLocationId($locationName, $warehouseId);
            if ($locId) {
                $whStock->storage_location_id = $locId;
            }
            $whStock->remarks = $locationName;
        }
        $whStock->save();

        if ($logMovement && abs($deltaBaseQty) > 0.00001) {
            DB::table('stock_movements')->insert([
                'product_id'   => $productId,
                'variant_key'  => $variantMatch['variant_key'] ?? null,
                'variant_name' => $variantMatch['variant_name'] ?? null,
                'type'         => $movementType,
                'qty'          => $deltaBaseQty,
                'ref_type'     => $refType,
                'ref_id'       => $refId,
                'note'         => $note ?: ("Warehouse #{$warehouseId}" . ($variantMatch ? " | Variant: {$variantMatch['variant_name']}" : '')),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        $this->syncProductTotals($product);

        return $whStock;
    }

    /**
     * Set absolute stock level for a specific variant or non-variant product (used by Opening Stock & Cycle Count).
     */
    public function setStock(
        int $warehouseId,
        int $productId,
        float $targetBaseQty,
        $colorPayloadOrKey = null,
        ?int $variantIndex = null,
        ?string $locationName = null,
        ?string $refType = null,
        ?int $refId = null,
        ?string $note = null,
        ?string $movementType = null
    ): array {
        $product = Product::lockForUpdate()->findOrFail($productId);
        $variantMatch = $this->resolveVariant($product, $colorPayloadOrKey, $variantIndex);

        if ($variantMatch) {
            $whStock = $this->ensureVariantRowExists($warehouseId, $product, $variantMatch);
        } else {
            $whStock = WarehouseStock::firstOrCreate(
                [
                    'warehouse_id' => $warehouseId,
                    'product_id'   => $productId,
                    'variant_key'  => null,
                ],
                [
                    'quantity'       => 0,
                    'total_pieces'   => 0,
                ]
            );
        }

        $oldPieces = (float) ($whStock->total_pieces ?? 0);
        $targetBaseQty = max(0, $targetBaseQty);
        $delta = $targetBaseQty - $oldPieces;
        $ppb = (float) ($product->pieces_per_box > 0 ? $product->pieces_per_box : 1);

        $whStock->total_pieces = $targetBaseQty;
        if ($ppb > 1 && in_array($product->size_mode, ['by_cartons', 'by_size'])) {
            $whStock->quantity = floor($targetBaseQty / $ppb);
        } else {
            $whStock->quantity = $targetBaseQty;
        }

        if ($locationName !== null && $locationName !== '') {
            $locId = $this->resolveStorageLocationId($locationName, $warehouseId);
            $whStock->storage_location_id = $locId;
            $whStock->remarks = $locationName;
        }
        $whStock->save();

        if (abs($delta) > 0.00001) {
            $mType = $movementType ?: ($refType === 'OPENING_STOCK' ? ($delta >= 0 ? 'in' : 'out') : 'adjustment');
            DB::table('stock_movements')->insert([
                'product_id'   => $productId,
                'variant_key'  => $variantMatch['variant_key'] ?? null,
                'variant_name' => $variantMatch['variant_name'] ?? null,
                'type'         => $mType,
                'qty'          => $delta,
                'ref_type'     => $refType,
                'ref_id'       => $refId,
                'note'         => $note ?: ("Warehouse #{$warehouseId}" . ($variantMatch ? " | Variant: {$variantMatch['variant_name']}" : '')),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        $this->syncProductTotals($product);

        return ['stock' => $whStock, 'old_pieces' => $oldPieces, 'new_pieces' => $targetBaseQty, 'delta' => $delta];
    }

    /**
     * Synchronize product.total_stock_qty, piece_quantity, and products.color[*].stock from warehouse_stocks.
     */
    public function syncProductTotals(Product $product): void
    {
        $rows = WarehouseStock::where('product_id', $product->id)->get();
        $grandTotal = (float) $rows->sum('total_pieces');

        $variants = $this->decodeVariants($product->color);
        if (!empty($variants)) {
            $byKey = [];
            foreach ($rows as $r) {
                if (!empty($r->variant_key)) {
                    $byKey[$r->variant_key] = ($byKey[$r->variant_key] ?? 0) + (float) $r->total_pieces;
                }
            }
            if (!empty($byKey)) {
                foreach ($variants as $idx => &$v) {
                    $vKey = $this->buildVariantKey($v, $idx);
                    if (array_key_exists($vKey, $byKey)) {
                        $cf = (float) ($v['conv_factor'] ?? 1);
                        if ($cf <= 0) $cf = 1.0;
                        $pieces = (float) $byKey[$vKey];
                        if ($product->size_mode === 'by_cartons' && $cf > 1) {
                            $b = (int) floor($pieces / $cf);
                            $l = (int) round($pieces - ($b * $cf));
                            $v['stock'] = $l > 0 ? (float) "{$b}.{$l}" : $b;
                        } else {
                            $v['stock'] = $cf != 1.0 && in_array($product->size_mode, ['by_kg', 'by_gm'])
                                ? round($pieces / $cf, 4)
                                : $pieces;
                        }
                    }
                }
                unset($v);
            }
        }

        $updateFields = [
            'total_stock_qty' => $grandTotal,
            'piece_quantity'  => (int) round($grandTotal),
            'updated_at'      => now(),
        ];
        if (!empty($variants)) {
            $updateFields['color'] = json_encode($variants);
        }

        DB::table('products')->where('id', $product->id)->update($updateFields);
        $product->refresh();
    }

    /**
     * Resolve live available stock for a product (and optional variant + warehouse) directly from warehouse_stocks.
     */
    public function getLiveStock(Product $product, ?int $variantIndex = null, $colorPayloadOrKey = null, ?int $warehouseId = null): float
    {
        $q = WarehouseStock::where('product_id', $product->id);
        if ($warehouseId) {
            $q->where('warehouse_id', $warehouseId);
        }

        $variantMatch = $this->resolveVariant($product, $colorPayloadOrKey, $variantIndex);
        if ($variantMatch) {
            $vQuery = (clone $q)->where('variant_key', $variantMatch['variant_key']);
            if ($vQuery->exists()) {
                return (float) $vQuery->sum('total_pieces');
            }
            // Fallback for legacy unsplit variant stock stored inside JSON
            $cf = (float) ($variantMatch['variant']['conv_factor'] ?? 1);
            if ($cf <= 0) $cf = 1.0;
            return ((float) ($variantMatch['variant']['stock'] ?? 0)) * $cf;
        }

        return (float) $q->sum('total_pieces');
    }
}
