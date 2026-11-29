<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WarehouseStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'product_id',
        'variant_key',
        'variant_name',
        'quantity',
        'total_pieces',
        'remarks',
        'storage_location_id',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    // App\Models\WarehouseStock.php
    //  Rename relation
    public function stockWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    // public function product() {
    //     return $this->belongsTo(Product::class);
    // }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'warehouse_stocks', 'warehouse_id', 'product_id')
            ->withPivot('quantity', 'price', 'remarks');
    }

    public function storageLocation()
    {
        return $this->belongsTo(StorageLocation::class, 'storage_location_id');
    }

    protected static function booted()
    {
        static::saved(function ($warehouseStock) {
            $product = $warehouseStock->product;
            if (! $product) {
                return;
            }

            $totalPieces = (float) self::where('product_id', $product->id)->sum('total_pieces');
            $ppb = (float) ($product->pieces_per_box > 0 ? $product->pieces_per_box : 1);
            $cartons = floor($totalPieces / $ppb);

            $piecesThreshold = (float) ($product->alert_quantity ?? 0);
            $cartonThreshold = (float) ($product->alert_carton_quantity ?? 0);

            $lowByPieces = $piecesThreshold > 0 && $totalPieces <= $piecesThreshold;
            $lowByCartons = $cartonThreshold > 0 && $cartons < $cartonThreshold;

            if ($lowByPieces || $lowByCartons) {
                // Avoid firing false low-stock alerts when an empty 0-qty placeholder row is initialized on product creation
                if ($warehouseStock->wasRecentlyCreated && $totalPieces <= 0) {
                    return;
                }
                \App\Models\SystemNotification::createStockAlertNotification($product, $totalPieces);
            } else {
                \App\Models\SystemNotification::where('source_type', 'App\Models\Product')
                    ->where('source_id', $product->id)
                    ->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        });
    }
}
