<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;

class StockTransferController extends Controller
{
    public function index()
    {
        $transfers = StockTransfer::with('fromWarehouse', 'toWarehouse', 'product')->get();

        return view('admin_panel.warehouses.stock_transfers.index', compact('transfers'));
    }

    public function create()
    {
        $warehouses = Warehouse::all();
        $products = Product::all();

        return view('admin_panel.warehouses.stock_transfers.create', compact('warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_warehouse_id' => 'required|integer',
            'product_id' => 'required|array',
            'product_id.*' => 'required|integer|exists:products,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|numeric|gt:0',
        ]);

        $fromWarehouse = $request->from_warehouse_id;
        $toWarehouse = $request->to_warehouse_id;
        $toShop = $request->to_shop ? true : false;
        $remarks = $request->remarks;
        $variantKeys = (array) $request->input('variant_key', []);

        // Aggregate quantities by product + optional variant
        $groupped = [];
        foreach ($request->product_id as $index => $pid) {
            $qty = (float) ($request->quantity[$index] ?? 0);
            $vKey = $variantKeys[$index] ?? null;
            $gKey = $pid . '::' . ($vKey ?? '');
            if ($qty > 0) {
                if (!isset($groupped[$gKey])) {
                    $groupped[$gKey] = ['product_id' => (int) $pid, 'variant_key' => $vKey, 'qty' => 0.0];
                }
                $groupped[$gKey]['qty'] += $qty;
            }
        }

        if ($fromWarehouse == $toWarehouse && ! $toShop) {
            return back()->with('error', 'Source and Destination warehouses cannot be the same.');
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($fromWarehouse, $toWarehouse, $toShop, $remarks, $groupped) {
                $stockService = app(\App\Services\StockService::class);

                foreach ($groupped as $entry) {
                    $productId = $entry['product_id'];
                    $vKey = $entry['variant_key'];
                    $totalQty = (float) $entry['qty'];

                    $product = Product::findOrFail($productId);
                    $sourceQuery = WarehouseStock::where('warehouse_id', $fromWarehouse)
                        ->where('product_id', $productId);
                    if (!empty($vKey)) {
                        $sourceQuery->where('variant_key', $vKey);
                    }
                    $sourceAvail = (float) $sourceQuery->lockForUpdate()->sum('total_pieces');
                    $productName = $product->item_name ?? 'Product #' . $productId;

                    if ($sourceAvail + 0.00001 < $totalQty) {
                        throw new \Exception("Insufficient stock for {$productName}. Requested Total: {$totalQty}, Available: {$sourceAvail}");
                    }

                    $transfer = StockTransfer::create([
                        'from_warehouse_id' => $fromWarehouse,
                        'to_warehouse_id' => $toShop ? null : $toWarehouse,
                        'to_shop' => $toShop,
                        'product_id' => $productId,
                        'quantity' => $totalQty,
                        'remarks' => $remarks,
                    ]);

                    $stockService->adjustStock(
                        (int) $fromWarehouse,
                        $productId,
                        -$totalQty,
                        $vKey,
                        null,
                        null,
                        'TRANSFER_OUT',
                        (int) $transfer->id,
                        'Transfer to ' . ($toShop ? 'Shop' : "Warehouse {$toWarehouse}"),
                        true,
                        'out'
                    );

                    if (! $toShop && $toWarehouse) {
                        $stockService->adjustStock(
                            (int) $toWarehouse,
                            $productId,
                            $totalQty,
                            $vKey,
                            null,
                            null,
                            'TRANSFER_IN',
                            (int) $transfer->id,
                            "Transfer from Warehouse {$fromWarehouse}",
                            true,
                            'in'
                        );
                    }
                }
            });

        } catch (\Exception $e) {
            return back()->with('error', 'Transfer Failed: '.$e->getMessage());
        }

        return redirect()->route('stock_transfers.index')->with('success', 'Stock transferred successfully.');
    }

    public function destroy(StockTransfer $stockTransfer)
    {
        // Optional: reverse the transfer if needed
        return back()->with('error', 'Deleting transfers not allowed.');
    }

    public function getStockQuantity(Request $request)
    {
        $qty = WarehouseStock::where('warehouse_id', $request->warehouse_id)
            ->where('product_id', $request->product_id)
            ->when($request->filled('variant_key'), fn ($q) => $q->where('variant_key', $request->variant_key))
            ->sum('total_pieces');

        return response()->json([
            'quantity' => (float) $qty,
        ]);
    }

    public function getProductsByWarehouse(Request $request)
    {
        $warehouseId = $request->warehouse_id;
        if (! $warehouseId) {
            return response()->json([]);
        }

        $products = Product::join('warehouse_stocks', 'products.id', '=', 'warehouse_stocks.product_id')
            ->where('warehouse_stocks.warehouse_id', $warehouseId)
            ->where('warehouse_stocks.total_pieces', '>', 0)
            ->select('products.id', 'products.item_name')
            ->distinct()
            ->get();

        return response()->json($products);
    }
}

// delvivery challan
// convet out per  stock ledger maintain
