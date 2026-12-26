<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\CustomerLedger;
use App\Models\Product;
use App\Models\ProductBooking;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\Stock;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Services\PCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer_relation', 'items.product.warehouseStocks', 'returns'])
            ->whereIn('sale_status', ['draft', 'booked', 'posted', 'returned']);

        // Apply Status Filter
        if ($request->has('status') && $request->status != 'all') {
            $query->where('sale_status', $request->status);
        }

        // Helper for flexible date parsing
        $parseDate = function ($dateStr) {
            if (empty($dateStr)) return null;
            $dateStr = trim($dateStr);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
                return $dateStr;
            }
            if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $dateStr, $m)) {
                return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
            }
            try {
                return \Carbon\Carbon::parse($dateStr)->format('Y-m-d');
            } catch (\Exception $e) {
                return $dateStr;
            }
        };

        // Apply Date Filters
        if ($request->filled('from_date')) {
            $fromDate = $parseDate($request->from_date);
            if ($fromDate) {
                $query->whereDate('created_at', '>=', $fromDate);
            }
        }
        if ($request->filled('to_date')) {
            $toDate = $parseDate($request->to_date);
            if ($toDate) {
                $query->whereDate('created_at', '<=', $toDate);
            }
        }

        // Apply Mobile Number Filter (both registered customer and walkin phone)
        if ($request->filled('mobile_no')) {
            $mobile = trim($request->mobile_no);
            $query->where(function ($q) use ($mobile) {
                $q->where('walkin_phone', 'like', "%{$mobile}%")
                  ->orWhereHas('customer_relation', function ($cq) use ($mobile) {
                      $cq->where('mobile', 'like', "%{$mobile}%");
                  });
            });
        }

        // Apply Bill No / Invoice No Filter
        $billNo = $request->input('bill_no') ?? $request->input('invoice_no');
        if (!empty($billNo)) {
            $billNo = trim($billNo);
            $query->where(function ($q) use ($billNo) {
                $q->where('invoice_no', 'like', "%{$billNo}%")
                  ->orWhere('reference', 'like', "%{$billNo}%")
                  ->orWhere('id', 'like', "%{$billNo}%");
            });
        }

        // Apply M.Bill # (Reference) Filter
        if ($request->filled('reference')) {
            $query->where('reference', 'like', "%{$request->reference}%");
        }

        // Apply Customer Filter (Supports ID, Walk-in, or Free-text Name)
        if ($request->filled('customer_id')) {
            $customerFilter = trim($request->customer_id);

            if (\Illuminate\Support\Str::startsWith($customerFilter, 'walkin:')) {
                $walkinName = substr($customerFilter, 7);
                $query->where('walkin_name', 'like', "%{$walkinName}%");
            } elseif (is_numeric($customerFilter)) {
                $cust = Customer::find($customerFilter);
                $custName = $cust ? $cust->customer_name : null;
                $firstWord = $custName ? explode(' ', trim($custName))[0] : '';
                $query->where(function ($q) use ($customerFilter, $custName, $firstWord) {
                    $q->where('customer_id', $customerFilter);
                    if (!empty($custName)) {
                        $q->orWhere('walkin_name', 'like', "%{$custName}%");
                        if (strlen($firstWord) >= 3) {
                            $q->orWhere('walkin_name', 'like', "%{$firstWord}%");
                        }
                    }
                });
            } else {
                $query->where(function ($q) use ($customerFilter) {
                    $q->where('walkin_name', 'like', "%{$customerFilter}%")
                      ->orWhereHas('customer_relation', function ($cq) use ($customerFilter) {
                          $cq->where('customer_name', 'like', "%{$customerFilter}%")
                             ->orWhere('mobile', 'like', "%{$customerFilter}%");
                      });
                });
            }
        }

        // Order By (Most recent / newest on top)
        $orderBy = $request->input('order_by', 'id');
        if ($orderBy === 'invoice_no') {
            $query->orderBy('invoice_no', 'desc')->orderBy('id', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $sales = $query->get();

        $stats = [
            'total_count' => $sales->count(),
            'total_net' => (float) $sales->sum('total_net'),
            'total_discount' => (float) $sales->sum('total_extradiscount'),
            'posted_count' => $sales->where('sale_status', 'posted')->count(),
            'draft_count' => $sales->where('sale_status', 'draft')->count(),
            'booked_count' => $sales->where('sale_status', 'booked')->count(),
            'returned_count' => $sales->whereIn('sale_status', ['returned', 1])->count(),
        ];

        // If AJAX request, return only table rows partial & stats
        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin_panel.sale.partials.sales_table_body', compact('sales'))->render(),
                'stats' => $stats
            ]);
        }

        // Load all registered customers for filter dropdown
        $customers = Customer::orderBy('customer_name')->get();

        // Also load distinct walk-in customer names from sales
        $walkinCustomers = Sale::whereNotNull('walkin_name')
            ->where('walkin_name', '!=', '')
            ->where('walkin_name', '!=', 'Walk-in Customer')
            ->distinct()
            ->pluck('walkin_name')
            ->filter()
            ->unique()
            ->sort();

        return view('admin_panel.sale.index', compact('sales', 'customers', 'walkinCustomers', 'stats'));
    }

    public function addsale()
    {
        $customer = Customer::all();
        $warehouse = Warehouse::all();
        
        $allSeries = \App\Models\InvoiceSeries::orderBy('prefix', 'asc')->get();
        $defaultSeries = $allSeries->where('is_default', 1)->first() ?: $allSeries->first();
        $activePrefix = $defaultSeries ? $defaultSeries->prefix : 'INV';
        $nextInvoiceNumber = \App\Models\InvoiceSeries::generateNextNo($activePrefix);

        $recentProducts = Product::where('is_active', true)->where('can_be_sold', 1)->latest()->take(12)->get();
        $salesOfficers = \App\Models\SalesOfficer::orderBy('name')->get();
        $vendors = \App\Models\Vendor::orderBy('name')->get();
        $carpenters = \App\Models\Carpenter::active()->orderBy('name')->get();

        // Filter accounts (Cash/Bank) for Payment Voucher
        $accounts = \App\Services\BalanceService::getCashAndBankAccounts();

        $balanceService = app(\App\Services\BalanceService::class);
        $defaultCashAccountId = $balanceService->getCashAccountId();
        $defaultBankAccountId = $balanceService->getBankAccountId();
        $defaultGiftAccountId = $balanceService->getGiftAccountId();
        $allAccounts = \App\Models\Account::with('head')->where('status', 1)->orderBy('title')->get();

        return view('admin_panel.sale.add_sale222', compact(
            'warehouse', 'customer', 'nextInvoiceNumber', 'accounts', 
            'recentProducts', 'allSeries', 'activePrefix', 'salesOfficers', 'vendors',
            'defaultCashAccountId', 'defaultBankAccountId', 'defaultGiftAccountId', 'allAccounts', 'carpenters'
        ));
    }

    public function searchpname(Request $request)
    {
        $q = $request->get('q');
        $warehouseId = $request->get('warehouse_id', 1);

        $products = Product::with(['brand'])
            ->leftJoin('warehouse_stocks', function ($join) use ($warehouseId) {
                $join->on('products.id', '=', 'warehouse_stocks.product_id')
                    ->where('warehouse_stocks.warehouse_id', $warehouseId);
            })
            ->where('products.is_active', true) /* Only active products */
            ->where('products.can_be_sold', 1)
            ->where(function ($query) use ($q) {
                $query->where('products.item_name', 'like', "%{$q}%")
                    ->orWhere('products.item_code', 'like', "%{$q}%")
                    ->orWhere('products.item_number', 'like', "%{$q}%")
                    ->orWhere('products.p_code', 'like', "%{$q}%")
                    ->orWhere('products.rot_p_code', 'like', "%{$q}%")
                    ->orWhere('products.barcode_path', 'like', "%{$q}%")
                    ->orWhere('products.color', 'like', "%{$q}%");

                if (str_contains($q, '-')) {
                    $pParts = explode('-', $q, 2);
                    $skyPart = trim($pParts[0]);
                    $rotPart = trim($pParts[1]);
                    if (!empty($skyPart) && !empty($rotPart)) {
                        $query->orWhere(function ($sub) use ($skyPart, $rotPart) {
                            $sub->where('products.p_code', 'like', "%{$skyPart}%")
                                ->where('products.rot_p_code', 'like', "%{$rotPart}%");
                        });
                    }
                }
            })
            ->select(
                'products.*',
                'warehouse_stocks.total_pieces as wh_stock',
                'warehouse_stocks.quantity as wh_box_qty'
            )
            ->limit(50)
            ->get()
            ->map(function ($product) {
                if (empty($product->p_code)) {
                    $skyPrice = $product->sale_price_per_piece > 0 ? $product->sale_price_per_piece : ($product->sale_price_per_box ?? 0);
                    $product->p_code = PCodeService::encode($skyPrice);
                }
                if (empty($product->rot_p_code)) {
                    $rotPrice = $product->wholesale_price ?? 0;
                    $product->rot_p_code = PCodeService::encode($rotPrice);
                }
                $product->sky_p_code = $product->p_code;
                $product->combined_p_code = PCodeService::formatCombined($product->p_code, $product->rot_p_code);
                $product->uom_units = $product->getUomUnitsList();
                $product->uom_sell_unit = $product->getUomSellUnit();
                $product->base_unit_name = $product->unit ? $product->unit->name : 'Pcs';
                return $product;
            });


        return response()->json($products);
    }

    public function store(Request $request)
    {
        if ($request->filled('booking_id') || $request->filled('edit_id')) {
            $saleId = $request->input('booking_id') ?: $request->input('edit_id');
            $sale = Sale::find($saleId);
            if ($sale) {
                return $this->processSale($request, $sale);
            }
        }
        return $this->processSale($request, new Sale);
    }

    public function edit(Sale $sale)
    {
        //
    }

    public function convertFromBooking($id)
    {
        $booking = ProductBooking::findOrFail($id);
        $customers = Customer::all();
        $products = explode(',', $booking->product);
        $codes = explode(',', $booking->product_code);
        $brands = explode(',', $booking->brand);
        $units = explode(',', $booking->unit);
        $prices = explode(',', $booking->per_price);
        $discounts = explode(',', $booking->per_discount);
        $qtys = explode(',', $booking->qty);
        $totals = explode(',', $booking->per_total);
        $colors_json = json_decode($booking->color, true);

        $items = [];
        foreach ($products as $index => $p) {
            $product = Product::where('item_name', trim($p))
                ->orWhere('item_code', trim($codes[$index] ?? ''))
                ->first();

            $items[] = [
                'product_id' => $product->id ?? '',
                'item_name' => $product->item_name ?? $p,
                'item_code' => $product->item_code ?? ($codes[$index] ?? ''),
                'uom' => $product->brand->name ?? ($brands[$index] ?? ''),
                'unit' => $product->unit_id ?? ($units[$index] ?? ''),
                'price' => floatval($prices[$index] ?? 0),
                'discount' => floatval($discounts[$index] ?? 0),
                'qty' => intval($qtys[$index] ?? 1),
                'total' => floatval($totals[$index] ?? 0),
                'color' => isset($colors_json[$index]) ? json_decode($colors_json[$index], true) : [],
            ];
        }

        return view('admin_panel.sale.booking_edit', [
            'Customer' => $customers,
            'booking' => $booking,
            'bookingItems' => $items,
        ]);
    }

    public function saleretun($id)
    {
        $sale = Sale::with(['items.product.unit', 'items.product.brand', 'customer_relation'])->findOrFail($id);
        $customers = Customer::all();
        $items = $this->_getSaleItems($sale);

        // Get Cash/Bank accounts for payment voucher
        $accounts = \App\Services\BalanceService::getCashAndBankAccounts();

        // Calculate return deadline from database settings
        $returnDeadlineDays = \App\Models\SystemSetting::get('return_deadline_days', 30);
        $returnDeadline = $sale->created_at->copy()->addDays($returnDeadlineDays);
        $isWithinDeadline = now()->lte($returnDeadline);

        // Get already returned quantities for this sale
        $alreadyReturned = \App\Models\SaleReturn::where('sale_id', $sale->id)
            ->whereIn('return_status', ['approved', 'completed'])
            ->get();

        // Calculate max returnable for each item
        foreach ($items as &$item) {
            $returned = 0;
            foreach ($alreadyReturned as $return) {
                $returnProductIds = explode(',', $return->product_code);
                $returnQtys = explode(',', $return->qty);

                foreach ($returnProductIds as $idx => $code) {
                    if (trim($code) === $item['item_code']) {
                        $returned += (float) ($returnQtys[$idx] ?? 0);
                    }
                }
            }

            $item['already_returned'] = $returned;
            $item['max_returnable'] = max(0, $item['qty'] - $returned);
        }

        return view('admin_panel.sale.return.create', [
            'sale' => $sale,
            'Customer' => $customers,
            'saleItems' => $items,
            'accounts' => $accounts,
            'returnDeadline' => $returnDeadline,
            'isWithinDeadline' => $isWithinDeadline,
            'returnDeadlineDays' => $returnDeadlineDays,
        ]);
    }

    public function storeSaleReturn(Request $request)
    {
        // Validation
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'customer' => 'required|exists:customers,id',
            'product_id' => 'required|array|min:1',
            'qty' => 'required|array',
            'payment_account_id' => 'required|array|min:1',
            'payment_amount' => 'required|array|min:1',
            'quality_status' => 'nullable|in:good,damaged,defective,pending_inspection',
        ]);

        // Load the sale
        $sale = Sale::findOrFail($request->sale_id);

        // --- VALIDATION 1: Return Deadline Policy ---
        $returnDeadlineDays = \App\Models\SystemSetting::get('return_deadline_days', 30);

        // Check if returns are disabled (0 days = no returns allowed)
        if ($returnDeadlineDays == 0) {
            return back()->with('error', 'Returns are currently disabled by store policy.');
        }

        $returnDeadline = $sale->created_at->copy()->addDays($returnDeadlineDays);
        $isWithinDeadline = now()->lte($returnDeadline);

        // Check if return is past deadline
        if (! $isWithinDeadline) {
            $user = auth()->user();
            $isSuperAdmin = $user->hasRole('Super Admin');
            $canApprovePastDeadline = $user->can_approve_past_deadline_returns ?? false;

            // Only Super Admin or users with special permission can approve past deadline returns
            if (! $isSuperAdmin && ! $canApprovePastDeadline) {
                $daysLate = now()->diffInDays($returnDeadline);

                return back()->with('error', "Return period expired! This sale is {$daysLate} days past the {$returnDeadlineDays}-day return deadline (Sale Date: {$sale->created_at->format('d/m/Y')}). Only Super Admin can approve past deadline returns.");
            }

            // Log that this is a past-deadline return approved by authorized user
            \Log::info("Past deadline return approved by {$user->name} (ID: {$user->id}) for Sale #{$sale->id}");
        }

        // --- VALIDATION 2: Partial Return - Prevent returning more than sold ---
        $product_ids = $request->product_id ?? [];
        $quantities = $request->qty ?? [];

        // Get already returned quantities
        $alreadyReturned = \App\Models\SaleReturn::where('sale_id', $sale->id)
            ->whereIn('return_status', ['approved', 'completed', 'pending']) // Include pending to prevent duplicate submissions
            ->get();

        foreach ($product_ids as $index => $product_id) {
            $returnQty = (float) ($quantities[$index] ?? 0);

            if ($returnQty <= 0) {
                continue;
            }

            // Find original sale item
            $saleItem = $sale->items->where('product_id', $product_id)->first();

            if (! $saleItem) {
                return back()->with('error', "Product ID {$product_id} was not found in the original sale.");
            }

            // Calculate already returned quantity for this product
            $previouslyReturned = 0;
            foreach ($alreadyReturned as $return) {
                $returnProductIds = $request->product_id;
                $returnQtys = explode(',', $return->qty);

                // Match by product_id in the combined string
                $productCodes = explode(',', $return->product_code);
                foreach ($productCodes as $idx => $code) {
                    $product = \App\Models\Product::where('item_code', trim($code))->first();
                    if ($product && $product->id == $product_id) {
                        $previouslyReturned += (float) ($returnQtys[$idx] ?? 0);
                    }
                }
            }

            $rUomRatio = (float) ($request->return_uom_ratio[$index] ?? ($saleItem->uom_ratio ?? 1));
            if ($rUomRatio <= 0) $rUomRatio = 1.0;
            $rUomName = $request->return_uom_name[$index] ?? ($units[$index] ?? ($saleItem->uom_name ?? null));
            $hasUomRatio = (!empty($rUomName) || abs($rUomRatio - 1.0) > 0.00001) && (float) ($saleItem->uom_ratio ?? 1) != 1.0;
            $returnBaseQty = $hasUomRatio ? ($returnQty * $rUomRatio) : $returnQty;

            $maxReturnable = (float) $saleItem->total_pieces - $previouslyReturned;

            if ($returnBaseQty > $maxReturnable + 0.0001) {
                $productName = $saleItem->product_name ?? "Product #{$product_id}";

                return back()->with('error', "Cannot return {$returnQty} ({$returnBaseQty} base) of '{$productName}'. Maximum returnable: {$maxReturnable} (Sold: {$saleItem->total_pieces}, Already Returned: {$previouslyReturned}).");
            }
        }

        DB::beginTransaction();

        try {
            $warehouseId = (int) ($request->input('warehouse_id', 1));

            $product_names = $request->product ?? [];
            $product_codes = $request->item_code ?? [];
            $brands = $request->uom ?? [];
            $units = $request->unit ?? [];
            $prices = $request->price ?? [];
            $discounts = $request->item_disc ?? [];
            $totals = $request->total ?? [];
            $colors = $request->color ?? [];

            $combined_products = $combined_codes = $combined_brands = $combined_units = [];
            $combined_prices = $combined_discounts = $combined_qtys = $combined_totals = $combined_colors = [];

            $jsonItems = [];
            $total_items = 0;

            // Process each returned item logic
            foreach ($product_ids as $index => $product_id) {
                $qty = max(0.0, (float) ($quantities[$index] ?? 0));
                $price = max(0.0, (float) ($prices[$index] ?? 0));

                if (! $product_id || $qty <= 0) {
                    continue;
                }

                $saleItemForJson = $sale->items->where('product_id', $product_id)->first();
                // Add to JSON structure for later processing
                $jsonItems[] = [
                    'product_id' => $product_id,
                    'qty'        => $qty,
                    'price'      => $price,
                    'uom_name'   => $request->return_uom_name[$index] ?? ($units[$index] ?? ($saleItemForJson->uom_name ?? null)),
                    'uom_ratio'  => (float) ($request->return_uom_ratio[$index] ?? ($saleItemForJson->uom_ratio ?? 1)),
                    'color'      => $colors[$index] ?? ($saleItemForJson->color ?? null),
                ];

                $combined_products[] = $product_names[$index] ?? '';
                $combined_codes[] = $product_codes[$index] ?? '';
                $combined_brands[] = $brands[$index] ?? '';
                $combined_units[] = $units[$index] ?? '';
                $combined_prices[] = $price;
                $combined_discounts[] = $discounts[$index] ?? 0;
                $combined_qtys[] = $qty;
                $combined_totals[] = $totals[$index] ?? 0;

                $decodedColor = $colors[$index] ?? [];
                $combined_colors[] = is_array($decodedColor) ? json_encode($decodedColor) : json_encode((array) json_decode($decodedColor, true));

                // NOTE: Stock updates are now deferred to the approval step
                $total_items += $qty;
            }

            // Prepare Payment Details
            $paymentAccountIds = $request->payment_account_id ?? [];
            $paymentAmounts = $request->payment_amount ?? [];
            $jsonPayments = [];

            foreach ($paymentAccountIds as $idx => $id) {
                if (($paymentAmounts[$idx] ?? 0) > 0) {
                    $jsonPayments[] = ['account_id' => $id, 'amount' => $paymentAmounts[$idx]];
                }
            }

            // Create Sale Return Record
            $saleReturn = new SaleReturn;
            $saleReturn->sale_id = $request->sale_id;
            $saleReturn->customer = $request->customer;
            $saleReturn->reference = $request->reference;
            $saleReturn->product = implode(',', $combined_products);
            $saleReturn->product_code = implode(',', $combined_codes);
            $saleReturn->brand = implode(',', $combined_brands);
            $saleReturn->unit = implode(',', $combined_units);
            $saleReturn->per_price = implode(',', $combined_prices);
            $saleReturn->per_discount = implode(',', $combined_discounts);
            $saleReturn->qty = implode(',', $combined_qtys);
            $saleReturn->per_total = implode(',', $combined_totals);
            $saleReturn->color = json_encode($combined_colors);
            $saleReturn->total_amount_Words = $request->total_amount_Words;
            $saleReturn->total_bill_amount = $request->total_subtotal;
            $saleReturn->total_extradiscount = $request->total_extra_cost;
            $saleReturn->total_net = $request->total_net;
            $saleReturn->cash = $request->cash;
            $saleReturn->card = $request->card;
            $saleReturn->change = $request->change;
            $saleReturn->total_items = $total_items;
            $saleReturn->return_note = $request->return_note;

            // Store comprehensive data for later processing
            $saleReturn->refund_details = json_encode([
                'items' => $jsonItems,
                'payments' => $jsonPayments,
                'warehouse_id' => $warehouseId,
                'customer_id' => $request->customer,
                'total_net' => $request->total_net,
            ]);

            // --- WORKFLOW STATUS FIELDS ---
            $autoApproveThreshold = \App\Models\SystemSetting::get('return_auto_approve_threshold', 0);
            $returnAmount = (float) $request->total_net;
            $requireApproval = \App\Models\SystemSetting::get('return_require_approval', true);

            if (($autoApproveThreshold > 0 && $returnAmount <= $autoApproveThreshold) || ! $requireApproval) {
                $saleReturn->return_status = 'approved';
                // Dates set in _processApproval
            } else {
                $saleReturn->return_status = 'pending';
            }

            // Quality Status
            $saleReturn->quality_status = $request->quality_status ?? 'pending_inspection';
            if ($request->quality_status && in_array($request->quality_status, ['good', 'damaged', 'defective'])) {
                $saleReturn->inspected_by = auth()->id();
            }

            // Return Deadline
            $saleReturn->return_deadline = $returnDeadline;
            $saleReturn->is_within_deadline = $isWithinDeadline;

            $saleReturn->save();

            // If Approved, process transactions immediately
            if ($saleReturn->return_status === 'approved') {
                $this->_processApproval($saleReturn);
            }

            DB::commit();

            // Create notification for super admins
            try {
                \App\Models\SystemNotification::createSaleReturnNotification($saleReturn, $sale);
            } catch (\Exception $e) {
                \Log::error('Notification creation failed: '.$e->getMessage());
                // Don't fail the return process if notification fails
            }

            return redirect()->route('sale.index')->with('success', 'Sale return processed successfully with journal entries and payment voucher.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Sale Return Error: '.$e->getMessage());

            return back()->with('error', 'Sale return failed: '.$e->getMessage());
        }
    }

    public function salereturnview()
    {
        $SaleReturns = SaleReturn::with(['sale.customer_relation', 'customer_relation'])->orderBy('id', 'desc')->get();

        // Calculate stats
        $stats = [
            'total' => $SaleReturns->count(),
            'pending' => $SaleReturns->where('return_status', 'pending')->count(),
            'approved' => $SaleReturns->where('return_status', 'approved')->count(),
            'rejected' => $SaleReturns->where('return_status', 'rejected')->count(),
            'completed' => $SaleReturns->where('return_status', 'completed')->count(),
        ];

        return view('admin_panel.sale.return.index', compact('SaleReturns', 'stats'));
    }

    /**
     * Approve a sale return
     */
    public function approveReturn($id)
    {
        try {
            $return = SaleReturn::findOrFail($id);

            // Check if already processed
            if ($return->return_status !== 'pending') {
                return back()->with('error', 'This return has already been processed.');
            }

            DB::beginTransaction();

            // If we have refund_details, it means we used the new workflow where
            // actions were deferred until approval.
            if (! empty($return->refund_details)) {
                $this->_processApproval($return);
            } else {
                // Legacy support: If no refund_details, it means stock/accounting
                // were likely done at creation time (old behavior), so just update status.
                $return->return_status = 'approved';
                $return->approved_by = auth()->id();
                $return->approved_at = now();
                $return->save();
            }

            DB::commit();

            return back()->with('success', 'Return approved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Return approval failed: '.$e->getMessage());

            return back()->with('error', 'Failed to approve return: '.$e->getMessage());
        }
    }

    /**
     * Process the physical and financial transactions for a return
     */
    private function _processApproval($saleReturn)
    {
        $data = is_string($saleReturn->refund_details) ? json_decode($saleReturn->refund_details, true) : $saleReturn->refund_details;

        if (! $data) {
            throw new \Exception('Invalid return data for processing');
        }

        $warehouseId = $data['warehouse_id'] ?? 1; // Default to 1 if missing
        $items = $data['items'] ?? [];
        $payments = $data['payments'] ?? [];
        $srMovements = [];

        // 1. Update Stock & Original Sale Items
        $sale = Sale::find($saleReturn->sale_id);

        $stockService = app(\App\Services\StockService::class);
        foreach ($items as $item) {
            $productId = $item['product_id'];
            $qty = (float) $item['qty'];

            if ($qty <= 0) {
                continue;
            }

            // Find variant color from SaleItem or snapshot
            $saleColor = $item['color'] ?? null;
            $sItem = ($sale && $sale->items) ? $sale->items->where('product_id', $productId)->first() : null;
            if (empty($saleColor) && $sItem) {
                $saleColor = $sItem->color;
            }

            $itemUomRatio = (float) ($item['uom_ratio'] ?? ($sItem->uom_ratio ?? 1));
            $itemUomName = $item['uom_name'] ?? ($sItem->uom_name ?? null);
            $stockQty = $qty;

            if ($itemUomRatio > 0 && abs($itemUomRatio - 1.0) > 0.00001) {
                $stockQty = $qty * $itemUomRatio;
            } elseif (!empty($saleColor)) {
                try {
                    $b64Decoded = base64_decode($saleColor, true);
                    $variantData = $b64Decoded !== false ? json_decode($b64Decoded, true) : null;
                    if (!is_array($variantData)) {
                        $variantData = is_string($saleColor) ? json_decode($saleColor, true) : $saleColor;
                    }
                    if (is_array($variantData) && isset($variantData['conv_factor'])) {
                        $sizeMode = $item['size_mode'] ?? ($sItem->size_mode ?? '');
                        if (!in_array($sizeMode, ['by_kg', 'by_gm', 'by_feet', 'by_meter', 'by_pieces'])) {
                            $factor = (float) $variantData['conv_factor'];
                            if ($factor > 0) {
                                $stockQty = $qty * $factor;
                            }
                        }
                    }
                } catch (\Exception $e) {}
            }

            $stockService->adjustStock(
                (int) $warehouseId,
                (int) $productId,
                (float) $stockQty,
                $saleColor,
                null,
                null,
                'SR',
                (int) $saleReturn->id,
                'Sale return approved',
                true,
                'in'
            );

            // Update Sales Item (Decrement sold quantity and revenue)
            if ($sale && $sale->items) {
                $saleItem = $sale->items->where('product_id', $productId)->first();
                if ($saleItem) {
                    $returnPrice = (float) ($saleItem->price ?? 0);
                    // Calculate discount per piece to ensure net total is correctly reduced
                    $discountPerPiece = $saleItem->total_pieces > 0 ? ($saleItem->discount_amount / $saleItem->total_pieces) : 0;

                    $saleItem->total_pieces = max(0, (float) $saleItem->total_pieces - $stockQty);
                    $prod = Product::find($productId);
                    $ppb = $prod && $prod->pieces_per_box > 0 ? $prod->pieces_per_box : 1;
                    if (in_array($saleItem->size_mode, ['by_cartons', 'by_size'])) {
                        $saleItem->qty = $saleItem->total_pieces / $ppb;
                        $saleItem->loose_pieces = fmod((float)$saleItem->total_pieces, (float)$ppb);
                    } elseif (abs((float) ($saleItem->uom_ratio ?? 1) - 1.0) > 0.00001) {
                        $saleItem->qty = max(0, (float) $saleItem->qty - $qty);
                        $saleItem->loose_pieces = 0;
                    } else {
                        $saleItem->qty = $saleItem->total_pieces;
                        $saleItem->loose_pieces = 0;
                    }

                    // Recalculate item total after return
                    $lineUnitPrice = ($saleItem->uom_ratio > 0 && abs((float)$saleItem->uom_ratio - 1.0) > 0.00001)
                        ? ((float) $saleItem->qty * (float) $saleItem->price)
                        : ($saleItem->total_pieces * (float) $saleItem->price);
                    $newDiscount = $saleItem->total_pieces * $discountPerPiece;
                    $saleItem->discount_amount = $newDiscount;
                    $saleItem->total = max(0, $lineUnitPrice - $newDiscount);

                    $saleItem->save();
                }
            }
        }

        // 2. Update Sale Header Totals
        if ($sale) {
            $allSaleItems = \App\Models\SaleItem::where('sale_id', $sale->id)->get();
            $sale->total_bill_amount = $allSaleItems->sum('total');
            // Recalculate Net (Accounting for extra discount if any)
            $sale->total_net = max(0, $sale->total_bill_amount - ($sale->total_extradiscount ?? 0));
            $sale->total_items = $allSaleItems->sum('total_pieces');
            $sale->save();
        }

        // Inert Stock Movements
        if (! empty($srMovements)) {
            DB::table('stock_movements')->insert($srMovements);
        }

        // 2. Journal Entries
        $customer = Customer::find($data['customer_id'] ?? $saleReturn->customer);
        $returnAmount = (float) $saleReturn->total_net;
        $date = now()->format('Y-m-d');
        $journalService = app(\App\Services\JournalEntryService::class);
        $balanceService = app(\App\Services\BalanceService::class);

        // Accounts
        $arAccountId = $balanceService->getAccountsReceivableId();
        $salesAccountId = $balanceService->getSalesRevenueId();

        if ($returnAmount > 0) {
            // Debit Sales Return (or Sales Revenue)
            $journalService->recordEntry(
                $saleReturn,
                $salesAccountId,
                $returnAmount,
                0,
                "Sale Return #{$saleReturn->id} - Invoice #{$sale->invoice_no}",
                $date
            );

            // Credit Customer (AR)
            $journalService->recordEntry(
                $saleReturn,
                $arAccountId,
                0,
                $returnAmount,
                "Sale Return #{$saleReturn->id} - Invoice #{$sale->invoice_no}",
                $date,
                $customer
            );
        }

        // 3. Process Payments (Refunds)
        $totalPaid = 0;
        foreach ($payments as $payment) {
            $amount = (float) ($payment['amount'] ?? 0);
            $accountId = $payment['account_id'];

            if ($amount <= 0 || ! $accountId) {
                continue;
            }

            $totalPaid += $amount;

            // Credit Cash/Bank (Money Out)
            $journalService->recordEntry(
                $saleReturn,
                $accountId,
                0,
                $amount,
                "Refund Payment for Sale Return #{$saleReturn->id}",
                $date
            );
        }

        // Debit Customer (AR) for the refund amount (since we paid them back)
        // Logic: Return credited AR (balance down). Refund debits AR (balance up/neutralized).
        // Net result: Sales reversed, Cash paid out. Customer balance neutral.
        if ($totalPaid > 0) {
            $journalService->recordEntry(
                $saleReturn,
                $arAccountId,
                $totalPaid,
                0,
                "Refund Payment for Sale Return #{$saleReturn->id}",
                $date,
                $customer
            );

            // Create Payment Voucher Record
            \App\Models\CustomerPayment::create([
                'customer_id' => $customer->id,
                'admin_or_user_id' => auth()->id(),
                'voucher_no' => 'SR-'.$saleReturn->id,
                'payment_date' => $date,
                'payment_method' => 'Cash',
                'amount' => $totalPaid,
                'note' => "Refund for Sale Return #{$saleReturn->id}",
                'type' => 'refund',
            ]);

            // Auto-Generate Payment Voucher (PV) for Refund
            try {
                $pvid = \App\Models\PaymentVoucher::generateInvoiceNo();
                // Extract accounts and amounts
                $pvAccounts = [];
                $pvAmounts = [];
                foreach ($payments as $p) {
                    if (($p['amount'] ?? 0) > 0) {
                        $pvAccounts[] = $p['account_id'];
                        $pvAmounts[] = $p['amount'];
                    }
                }

                \App\Models\PaymentVoucher::create([
                    'pvid' => $pvid,
                    'party_id' => $customer->id,
                    'type' => 'customer',
                    'total_amount' => $totalPaid,
                    'payment_date' => $date,
                    'row_account_id' => json_encode($pvAccounts),
                    'row_account_head' => json_encode([]),
                    'row_amount' => json_encode($pvAmounts),
                    'remarks' => "Refund for Sale Return #{$saleReturn->id}",
                ]);
            } catch (\Exception $e) {
                \Log::error('Refund PV Creation Failed: '.$e->getMessage());
            }
        }

        // 4. Update Status
        $saleReturn->return_status = 'approved';
        $saleReturn->approved_by = auth()->id();
        $saleReturn->approved_at = now();
        $saleReturn->save();
    }

    /**
     * Reject a sale return
     */
    public function rejectReturn(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        try {
            $return = SaleReturn::findOrFail($id);

            // Check if already processed
            if ($return->return_status !== 'pending') {
                return back()->with('error', 'This return has already been processed.');
            }

            // Update return status
            $return->return_status = 'rejected';
            $return->approved_by = auth()->id();
            $return->approved_at = now();
            $return->rejection_reason = $request->rejection_reason;
            $return->save();

            return back()->with('success', 'Return rejected successfully!');

        } catch (\Exception $e) {
            \Log::error('Return rejection failed: '.$e->getMessage());

            return back()->with('error', 'Failed to reject return: '.$e->getMessage());
        }
    }

    /**
     * Show detailed sale return information
     */
    public function saleReturnDetail($id)
    {
        $saleReturn = SaleReturn::with('customer_relation')->findOrFail($id);
        $sale = Sale::with(['customer_relation', 'items.product'])->findOrFail($saleReturn->sale_id);

        // Parse return items
        $returnItems = [];
        $productNames = explode(',', $saleReturn->product);
        $productCodes = explode(',', $saleReturn->product_code);
        $brands = explode(',', $saleReturn->brand);
        $units = explode(',', $saleReturn->unit);
        $prices = explode(',', $saleReturn->per_price);
        $discounts = explode(',', $saleReturn->per_discount);
        $quantities = explode(',', $saleReturn->qty);
        $totals = explode(',', $saleReturn->per_total);

        for ($i = 0; $i < count($productNames); $i++) {
            $returnItems[] = [
                'product_name' => $productNames[$i] ?? '',
                'product_code' => $productCodes[$i] ?? '',
                'brand' => $brands[$i] ?? '',
                'unit' => $units[$i] ?? '',
                'price' => $prices[$i] ?? 0,
                'discount' => $discounts[$i] ?? 0,
                'quantity' => $quantities[$i] ?? 0,
                'total' => $totals[$i] ?? 0,
            ];
        }

        // Get payment details
        $payments = \App\Models\CustomerPayment::where('note', 'like', "%Sale Return #{$saleReturn->id}%")->get();

        // Get journal entries
        $journalEntries = \App\Models\JournalEntry::where('source_type', 'App\Models\SaleReturn')
            ->where('source_id', $saleReturn->id)
            ->with('account')
            ->get();

        // Get approver and inspector info
        $approver = $saleReturn->approved_by ? \App\Models\User::find($saleReturn->approved_by) : null;
        $inspector = $saleReturn->inspected_by ? \App\Models\User::find($saleReturn->inspected_by) : null;

        return view('admin_panel.sale.return.detail', compact(
            'saleReturn',
            'sale',
            'returnItems',
            'payments',
            'journalEntries',
            'approver',
            'inspector'
        ));
    }

    public function saleinvoice($id)
    {
        $sale = Sale::with(['customer_relation.salesOfficer'])->findOrFail($id);
        $items = $this->_getSaleItems($sale);
        $isEstimate = request()->query('type') === 'estimate';

        // Calculate Balances for Invoice
        $previousBalance = 0;
        $currentBalance = 0;

        // Find the Journal Entry for this Sale (Debit side)
        // We look for the entry by its description which matches the invoice number
        $journalEntry = \App\Models\JournalEntry::where('party_type', \App\Models\Customer::class)
            ->where('party_id', $sale->customer_id)
            ->where('description', "Sale Invoice #{$sale->invoice_no}")
            ->first();

        if ($journalEntry && $sale->customer_id) {
            // Calculate Previous Balance: Sum of (Dr - Cr) for all entries BEFORE this one
            $previousBalance = \App\Models\JournalEntry::where('party_type', \App\Models\Customer::class)
                ->where('party_id', $sale->customer_id)
                ->where('id', '<', $journalEntry->id)
                ->sum(\Illuminate\Support\Facades\DB::raw('debit - credit'));
        } else {
            // Fallback if no journal entry (not posted yet)
            // The customer's current balance is effectively the previous balance before this sale is posted
            if ($sale->customer_id) {
                $balanceService = app(\App\Services\BalanceService::class);
                $previousBalance = $balanceService->getCustomerBalance($sale->customer_id);
            } else {
                $previousBalance = 0;
            }
        }
        $currentBalance = $previousBalance + $sale->total_net;

        if ($sale->sale_status === 'booked' && !$sale->is_booking) {
            return view('admin_panel.sale.salequotation', [
                'sale' => $sale,
                'saleItems' => $items,
            ]);
        }

        return view('admin_panel.sale.saleinvoice', [
            'sale' => $sale,
            'saleItems' => $items,
            'previousBalance' => $previousBalance,
            'currentBalance' => $currentBalance,
            'isEstimate' => $isEstimate,
        ]);
    }

    public function saleedit($id)
    {
        // 1. Fetch Sale with relations (including nested items.product for pre-fill)
        // Eager load warehouseStocks to display stock in edit view
        $sale = Sale::with(['items.product.warehouseStocks', 'customer_relation', 'carpenter'])->findOrFail($id);

        if (in_array($sale->sale_status, ['cancelled', 'returned'])) {
            return redirect()->route('sale.index')->with('error', 'Cannot edit a '.$sale->sale_status.' sale.');
        }

        // 2. Data for Dropdowns (Same as addsale)
        $customer = Customer::all();
        $warehouse = Warehouse::all();
        $allSeries = \App\Models\InvoiceSeries::orderBy('prefix', 'asc')->get();
        $defaultSeries = $allSeries->where('is_default', 1)->first() ?: $allSeries->first();
        $activePrefix = $defaultSeries ? $defaultSeries->prefix : 'INV';
        $recentProducts = Product::where('is_active', true)->where('can_be_sold', 1)->latest()->take(12)->get();
        $salesOfficers = \App\Models\SalesOfficer::orderBy('name')->get();
        $vendors = \App\Models\Vendor::orderBy('name')->get();
        $carpenters = \App\Models\Carpenter::active()->orderBy('name')->get();

        // Filter accounts (Cash/Bank) for Receipt Voucher
        $accounts = \App\Services\BalanceService::getCashAndBankAccounts();

        // Find existing receipt voucher details to pre-populate payment rows accurately
        $receiptVoucher = \App\Models\VoucherMaster::where('remarks', 'like', "%#{$sale->invoice_no}%")
            ->where('voucher_type', \App\Models\VoucherMaster::TYPE_RECEIPT)
            ->with('details.account')
            ->first();

        $receiptLines = [];
        $savedChangeAccountId = $sale->change_account_id;

        if ($receiptVoucher && $receiptVoucher->details->count() > 0) {
            foreach ($receiptVoucher->details as $d) {
                if ((float)$d->debit > 0) {
                    $receiptLines[] = [
                        'account_id' => $d->account_id,
                        'amount' => (float)$d->debit,
                    ];
                } elseif ((float)$d->credit > 0 && stripos($d->narration, 'change') !== false) {
                    $savedChangeAccountId = $d->account_id;
                }
            }
        }

        // Fallback if no voucher details found, but sale has cash or card recorded
        if (empty($receiptLines)) {
            $balanceService = app(\App\Services\BalanceService::class);
            $cashAccId = $balanceService->getCashAccountId();
            $bankAccId = $balanceService->getBankAccountId();

            if ((float)$sale->cash > 0) {
                $receiptLines[] = [
                    'account_id' => $cashAccId,
                    'amount' => (float)$sale->cash,
                ];
            }
            if ((float)$sale->card > 0) {
                $receiptLines[] = [
                    'account_id' => $bankAccId,
                    'amount' => (float)$sale->card,
                ];
            }
        }

        // 3. Reuse nextInvoiceNumber var for current invoice no (view expects this variable name)
        $nextInvoiceNumber = $sale->invoice_no;

        // 4. Return the Edit Sale View
        return view('admin_panel.sale.edit_sale', compact(
            'warehouse', 'customer', 'nextInvoiceNumber', 'accounts',
            'sale', 'recentProducts', 'allSeries', 'activePrefix',
            'carpenters', 'salesOfficers', 'vendors', 'receiptLines', 'savedChangeAccountId'
        ));
    }

    public function updatesale(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);
        if (in_array($sale->sale_status, ['cancelled', 'returned'])) {
            return redirect()->back()->with('error', 'Cannot edit a '.$sale->sale_status.' sale.');
        }

        return $this->processSale($request, $sale);
    }

    public function saledc($id)
    {
        $sale = Sale::with('customer_relation')->findOrFail($id);
        $items = $this->_getSaleItems($sale);

        return view('admin_panel.sale.saledc', ['sale' => $sale, 'saleItems' => $items]);
    }

    public function saledcThermal($id)
    {
        $sale = Sale::with('customer_relation')->findOrFail($id);
        $items = $this->_getSaleItems($sale);

        return view('admin_panel.sale.saledc_thermal', ['sale' => $sale, 'saleItems' => $items]);
    }

    public function saleMarketSlip(Request $request, $id)
    {
        $sale = Sale::with(['customer_relation', 'items.product'])->findOrFail($id);
        $items = $this->getMarketSlipItems($sale);

        return view('admin_panel.sale.market_slip', [
            'sale' => $sale,
            'items' => $items,
        ]);
    }

    public function salereceipt($id)
    {
        $sale = Sale::with(['customer_relation', 'change_account'])->findOrFail($id);
        $items = $this->_getSaleItems($sale);

        // Logic for Previous Balance (copied from saleinvoice)
        $journalEntry = \App\Models\JournalEntry::where('party_type', \App\Models\Customer::class)
            ->where('party_id', $sale->customer_id)
            ->where('description', "Sale Invoice #{$sale->invoice_no}")
            ->first();

        $previousBalance = 0;
        $currentBalance = 0;

        if ($journalEntry && $sale->customer_id) {
            // Calculate Previous Balance: Sum of (Dr - Cr) for all entries BEFORE this one
            $previousBalance = \App\Models\JournalEntry::where('party_type', \App\Models\Customer::class)
                ->where('party_id', $sale->customer_id)
                ->where('id', '<', $journalEntry->id)
                ->sum(\Illuminate\Support\Facades\DB::raw('debit - credit'));
        } else {
            // Fallback if no journal entry (legacy or draft)
            if ($sale->customer_id) {
                $balanceService = app(\App\Services\BalanceService::class);
                $previousBalance = $balanceService->getCustomerBalance($sale->customer_id);
            }
        }
        $currentBalance = $previousBalance + $sale->total_net;

        // Payment Breakdown (Multi-Account Tender details from Receipt Voucher)
        $tenderPayments = [];
        $totalPaidAmount = 0;

        $receiptVoucher = \App\Models\VoucherMaster::with(['details.account'])
            ->where('remarks', 'like', "%{$sale->invoice_no}%")
            ->where('voucher_type', \App\Models\VoucherMaster::TYPE_RECEIPT)
            ->first();

        if ($receiptVoucher && $receiptVoucher->details) {
            foreach ($receiptVoucher->details as $d) {
                if ((float)$d->debit > 0) {
                    $accTitle = $d->account ? $d->account->title : 'Payment Account';
                    $tenderPayments[] = [
                        'account_id'    => $d->chart_of_account_id,
                        'account_title' => $accTitle,
                        'amount'        => (float)$d->debit,
                    ];
                    $totalPaidAmount += (float)$d->debit;
                }
            }
        }

        // Fallback if no receipt voucher details found
        if (empty($tenderPayments)) {
            if ((float)$sale->cash > 0) {
                $tenderPayments[] = [
                    'account_id'    => null,
                    'account_title' => 'Cash',
                    'amount'        => (float)$sale->cash,
                ];
                $totalPaidAmount += (float)$sale->cash;
            }
            if ((float)$sale->card > 0) {
                $tenderPayments[] = [
                    'account_id'    => null,
                    'account_title' => 'Bank / Online',
                    'amount'        => (float)$sale->card,
                ];
                $totalPaidAmount += (float)$sale->card;
            }
        }

        return view('admin_panel.sale.salereceipt', [
            'sale' => $sale,
            'saleItems' => $items,
            'previousBalance' => $previousBalance,
            'currentBalance' => $currentBalance,
            'tenderPayments' => $tenderPayments,
            'totalPaidAmount' => $totalPaidAmount,
        ]);
    }

    public function postFinal(Request $request)
    {
        // If the request contains full form data, we process it as an update + post
        // If it only contains an ID, we just transition state?
        // Based on previous code, it receives form data.
        $request->merge(['action' => 'post']);

        if ($request->booking_id) {
            $sale = Sale::findOrFail($request->booking_id);
            return $this->processSale($request, $sale);
        }

        return $this->processSale($request, new Sale);
    }

    private function processSale(Request $request, Sale $sale)
    {
        $isWalkin = $request->input('is_walkin') == '1';

        $hasReturns = is_array($request->input('return_product_id')) && count($request->input('return_product_id')) > 0;

        $rules = [
            'product_id' => $hasReturns ? 'nullable|array' : 'required|array|min:1',
            'product_id.*' => 'nullable|exists:products,id',
            'qty' => $hasReturns ? 'nullable|array' : 'required|array|min:1',
            'warehouse_id' => 'nullable|array',
            'sales_description' => 'nullable|array',
            'sales_description.*' => 'nullable|string|max:1000',
        ];

        if ($isWalkin) {
            $request->merge([
                'walkin_name' => $request->filled('walkin_name') ? $request->walkin_name : 'Walk-in Customer',
                'customer' => null
            ]);
            $rules['walkin_name'] = 'nullable|string|max:255';
            $rules['walkin_phone'] = 'nullable|string|max:50';
            $rules['walkin_address'] = 'nullable|string';
            $rules['reference'] = 'nullable|string';
        } else {
            $rules['customer'] = 'required|exists:customers,id';
        }

        $request->validate($rules);

        // Prevent duplicate products (removed to allow multiple variants of the same product)
        // if (count($request->product_id) !== count(array_unique($request->product_id))) {
        //     throw \Illuminate\Validation\ValidationException::withMessages(['product_id' => 'Duplicate products are not allowed in a single sale. Please merge quantities.']);
        // }

        $status = in_array($request->action, ['post', 'sale', 'posted']) ? 'posted' : 'booked';

        // Concurrency Safe Transaction
        try {
            return DB::transaction(function () use ($request, $sale, $status, $isWalkin) {

                // If this is an update to a previously posted sale, rollback its impact first
                if ($sale->exists && $sale->sale_status === 'posted') {
                    $this->rollbackPostedSale($sale);
                }

            // 2. Prepare Header Data
            $isNew = ! $sale->exists;
            $sale->customer_id = $request->customer;
            $sale->walkin_name = $isWalkin ? ($request->walkin_name ?: 'Walk-in Customer') : null;
            $sale->walkin_phone = $isWalkin ? ($request->walkin_phone ?: $request->tel) : null;
            $sale->walkin_address = $isWalkin ? ($request->walkin_address ?: $request->address) : null;
            $sale->reference = $request->reference;
            $sale->total_amount_Words = $request->total_amount_Words; // Consider auto-generating this too?
            $sale->sale_status = $status;

            // Credit Days & Due Date (Optional)
            if ($request->filled('credit_days') && $request->credit_days > 0) {
                $creditDays = (int) $request->credit_days;
                $sale->credit_days = $creditDays;

                // Use existing created_at for edits, or now() for new sales
                $baseDate = $sale->created_at ? $sale->created_at->copy() : now();
                $sale->due_date = $baseDate->addDays($creditDays);
            } else {
                // No credit days = no notification
                $sale->credit_days = null;
                $sale->due_date = null;
            }

            if ($isNew) {
                // Check if user provided manual invoice number or selected series
                $invInput = $request->input('Invoice_no') ?: $request->input('invoice_no');
                if (!empty($invInput)) {
                    $manualInvoice = trim($invInput);

                    // Check for duplicates
                    $exists = Sale::where('invoice_no', $manualInvoice)->exists();
                    if ($exists) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'invoice_no' => "Invoice number '{$manualInvoice}' already exists. Please use a different number or click refresh.",
                        ]);
                    }

                    $sale->invoice_no = $manualInvoice;
                } else {
                    // Auto-generate unique invoice number
                    $sale->invoice_no = Sale::generateInvoiceNo();
                }
            }

            // We will calculate totals from verified items
            $total_bill = 0;
            $total_items = 0;

            // Determine if this is a booking transaction
            if ($request->action === 'booking' || ($status === 'booked' && $sale->is_booking)) {
                $sale->is_booking = 1;
            } else {
                $sale->is_booking = 0;
            }

            if ($request->filled('sale_date')) {
                $sale->created_at = \Carbon\Carbon::parse($request->sale_date)->format('Y-m-d H:i:s');
            }

            $sale->save(); // Save first to get ID

            if ($isNew) {
                // Increment Invoice Series counter if matching series prefix
                \App\Models\InvoiceSeries::incrementCounterForInvoice($sale->invoice_no);
            }

            // 3. Process Items
            // Delete old items if updating
            if (! $isNew) {
                // Restore stock if we were somehow editing a posted sale (should be blocked, but safety first)
                // For now, we blocked editing posted sales, so strictly 'booked'.
                SaleItem::where('sale_id', $sale->id)->delete();
            }

            $productIds = $request->product_id ?? [];
            $quantities = $request->qty ?? []; // Assumed pieces based on previous context, or Box?
            // User: "qty > 0". Previous code used qty as boxes and total_pieces as real qty.
            // Let's stick to: Frontend sends 'qty' (Boxes) and we calculate total_pieces?
            // Or Frontend sends 'total_pieces'?
            // Looking at invoice blade: $item['qty'] is boxes.
            // Let's assume input 'qty' is BOXES.

            $defaultWhId = auth()->user()->warehouse_id ?? 1;
            $warehouses = $request->warehouse_id ?? [];
            $discounts = $request->item_disc ?? [];
            $salesDescriptions = $request->input('sales_description', []);

            $manualItemsForLedger = [];

            foreach ($productIds as $index => $pid) {
                $product = null;
                $uomResolved = null;
                $isManual = (isset($request->is_manual[$index]) && $request->is_manual[$index] == '1');

                if (! $isManual && ! $pid) {
                    continue;
                }

                $qtyInput = (float) ($quantities[$index] ?? 0);
                if ($qtyInput <= 0) {
                    continue;
                }

                if ($isManual) {
                    $inputPrice = (float) ($request->price_per_piece[$index] ?? 0);
                    $dbPrice = $inputPrice;
                    $ppb = 1;
                    $productName = $request->manual_product_name[$index] ?? 'Manual Product';
                    $brandId = null;
                    $unitId = null;
                    $sizeMode = 'pieces';
                    
                    $totalPieces = (float) ($request->total_pieces[$index] ?? 0);
                    if ($totalPieces <= 0) $totalPieces = $qtyInput;
                    $loose = 0;
                    $storedQtyBox = $totalPieces;
                    
                    $manualVendorId = $request->manual_vendor_id[$index] ?? null;
                    $manualPurchasePrice = (float) ($request->manual_purchase_price[$index] ?? 0);
                    $manualPaymentAmount = (float) ($request->manual_vendor_payment_amount[$index] ?? 0);
                    $manualAccountId = $request->manual_vendor_account_id[$index] ?? null;
                } else {
                    $product = Product::findOrFail($pid);

                    // QuickBooks POS Multi-UOM Price & Ratio resolution
                    $uomRatioReq = isset($request->uom_ratio[$index]) && (float) $request->uom_ratio[$index] > 0 ? (float) $request->uom_ratio[$index] : 1.0;
                    $uomNameReq = $request->uom_name[$index] ?? ($request->unit[$index] ?? null);
                    $uomResolved = app(\App\Services\StockService::class)->resolveUomDetails($product, $uomNameReq, $uomRatioReq);

                    // USE INPUT PRICE (User override) else Priority 1 UOM tier price else base price * ratio
                    $inputPrice = (float) ($request->price_per_piece[$index] ?? 0);
                    if ($inputPrice > 0) {
                        $dbPrice = $inputPrice;
                    } elseif (!empty($uomNameReq) || abs($uomRatioReq - 1.0) > 0.00001) {
                        $dbPrice = (float) ($uomResolved['price'] ?? 0);
                    } else {
                        $dbPrice = $product->sale_price_per_piece > 0 ? (float) $product->sale_price_per_piece : 0;
                    }

                    \Log::info("SaleItem #{$index}: Product {$product->item_name}, UOM: " . ($uomNameReq ?: '-') . ", InputPrice: {$inputPrice}, FinalPrice: {$dbPrice}");

                    $vData = [];
                    if (!empty($request->color[$index])) {
                        $b64 = base64_decode($request->color[$index], true);
                        $vData = ($b64 !== false) ? json_decode($b64, true) : json_decode($request->color[$index], true);
                        if (!is_array($vData)) $vData = [];
                    }

                    $liveVariant = null;
                    if ($product && !empty($product->color)) {
                        $prodVariants = json_decode($product->color, true);
                        if (is_array($prodVariants)) {
                            if (!empty($vData['serial_no'])) {
                                $liveVariant = collect($prodVariants)->firstWhere('serial_no', $vData['serial_no']);
                            }
                            if (!$liveVariant && !empty($vData['barcode'])) {
                                $liveVariant = collect($prodVariants)->firstWhere('barcode', $vData['barcode']);
                            }
                            if (!$liveVariant && !empty($vData['name'])) {
                                $liveVariant = collect($prodVariants)->first(function($v) use ($vData) {
                                    $n1 = strtolower(trim($v['name'] ?? ''));
                                    $n2 = strtolower(trim($vData['name'] ?? ''));
                                    return $n1 === $n2 || ($n1 && $n2 && (str_contains($n1, $n2) || str_contains($n2, $n1)));
                                });
                            }
                            if (!$liveVariant && !empty($vData['size']) && $vData['size'] !== '-') {
                                $liveVariant = collect($prodVariants)->first(function($v) use ($vData) {
                                    $s1 = strtolower(trim($v['size'] ?? ''));
                                    $s2 = strtolower(trim($vData['size'] ?? ''));
                                    return $s1 === $s2 || ($s1 && $s2 && (str_starts_with($s1, $s2) || str_starts_with($s2, $s1)));
                                });
                            }
                            if (!$liveVariant && count($prodVariants) === 1) {
                                $liveVariant = $prodVariants[0];
                            }
                        }
                    }

                    $ppb = 1;
                    if ($liveVariant && !empty($liveVariant['conv_factor']) && (float)$liveVariant['conv_factor'] > 0) {
                        $ppb = (float)$liveVariant['conv_factor'];
                    } elseif ($liveVariant && !empty($liveVariant['pieces_per_box']) && (float)$liveVariant['pieces_per_box'] > 0) {
                        $ppb = (float)$liveVariant['pieces_per_box'];
                    } elseif ($product->pieces_per_box > 0) {
                        $ppb = (float)$product->pieces_per_box;
                    } elseif (!empty($vData['conv_factor']) && (float)$vData['conv_factor'] > 0) {
                        $ppb = (float)$vData['conv_factor'];
                    } elseif (!empty($vData['pieces_per_box']) && (float)$vData['pieces_per_box'] > 0) {
                        $ppb = (float)$vData['pieces_per_box'];
                    }

                    if ($ppb <= 0) $ppb = 1;

                    $totalPieces = 0;
                    $loose = (float) ($request->loose_pieces[$index] ?? 0); // Legacy/Fallback

                    // Quantity Logic based on Size Mode
                    if ($product->size_mode === 'by_cartons' || $product->size_mode === 'by_size') {
                        // For Carton/Size modes, Frontend sends 'total_pieces' (Calculated Pieces)
                        // and 'qty' contains "Box.Loose" string.
                        $reqTotal = (float) ($request->total_pieces[$index] ?? 0);

                        if ($reqTotal > 0) {
                            $totalPieces = $reqTotal;
                        } else {
                            // Fallback: Parse "Box.Loose" manually if Frontend failed/missing
                            $qStr = (string) ($quantities[$index] ?? '');
                            $parts = explode('.', $qStr);
                            $boxes = (int) ($parts[0] ?? 0);
                            $l = isset($parts[1]) ? (int) $parts[1] : 0;
                            $totalPieces = ($boxes * $ppb) + $l;
                        }
                    } else {
                        // Start of By Piece
                        $reqTotal = (float) ($request->total_pieces[$index] ?? 0);
                        if ($reqTotal > 0) {
                            $totalPieces = $reqTotal;
                        } else {
                            $qStr = (string) ($quantities[$index] ?? '');
                            $parts = explode('.', $qStr);
                            $boxes = (int) ($parts[0] ?? 0);
                            $l = isset($parts[1]) ? (int) $parts[1] : 0;
                            // For by_pieces, both fields act as plain piece counts in frontend
                            $totalPieces = $boxes + $l;
                        }
                    }

                    // Calculate boxes for storage (reverse calculation)
                    // For weight/measure modes (kg/gm/feet/meter), qty equals total_pieces (quantity in that unit).
                    // Only carton/size modes treat qty as a BOX count divided by pieces-per-box.
                    if (in_array($product->size_mode, ['by_cartons', 'by_size'])) {
                        $storedQtyBox = $ppb > 0 ? ($totalPieces / $ppb) : $totalPieces;
                    } else {
                        $storedQtyBox = $totalPieces;
                    }
                    
                    $productName = $product->item_name;
                    $brandId = $product->brand_id;
                    $unitId = $product->unit_id;
                    $sizeMode = $product->size_mode;
                }

                $discount = (float) ($discounts[$index] ?? 0);
                // 'pkr' means fixed PKR amount;  anything else ('percent' or missing) = percentage
                $discType = $request->discount_type[$index] ?? 'percent';

                // QuickBooks POS UOM Multiplier & Unit Name (supports both >1 and <1 ratios e.g. 0.1)
                $uomRatio = isset($request->uom_ratio[$index]) && (float)$request->uom_ratio[$index] > 0 ? (float)$request->uom_ratio[$index] : 1.0;
                $uomName = $request->uom_name[$index] ?? ($request->unit[$index] ?? null);
                if (isset($uomResolved) && $uomResolved['matched'] && abs($uomRatio - 1.0) < 0.00001) {
                    $uomRatio = (float) $uomResolved['ratio'];
                }
                if (abs($uomRatio - 1.0) > 0.00001 || !empty($uomName)) {
                    $totalPieces = $qtyInput * $uomRatio;
                    $storedQtyBox = $qtyInput;
                }

                // Calculate Line Gross (before discount)
                $frontendGross = (float) ($request->gross_amount[$index] ?? 0);
                $frontendNet   = (float) ($request->total[$index] ?? 0);

                $calculatedGross = 0;
                if (abs($uomRatio - 1.0) > 0.00001 || !empty($uomName)) {
                    $calculatedGross = round($qtyInput * $dbPrice, 2);
                } elseif ($sizeMode === 'by_cartons') {
                    $subUnit = $request->sub_unit_mode[$index] ?? 'main';
                    if ($subUnit === 'pcs') {
                        $calculatedGross = round($totalPieces * $dbPrice, 2);
                    } else {
                        $calculatedGross = round($storedQtyBox * $dbPrice, 2);
                    }
                } else {
                    $calculatedGross = round($totalPieces * $dbPrice, 2);
                }

                // Primary source is always real calculation ($totalPieces * $dbPrice)
                if ($calculatedGross > 0) {
                    $lineGross = $calculatedGross;
                } elseif ($frontendGross > 0) {
                    $lineGross = $frontendGross;
                } elseif ($frontendNet > 0) {
                    // frontendNet was already after discount in frontend
                    if ($discType === 'pkr') {
                        $lineGross = $frontendNet + $discount;
                    } else {
                        $lineGross = $discount < 100 ? round($frontendNet / (1 - ($discount / 100)), 2) : $frontendNet;
                    }
                } else {
                    $lineGross = 0;
                }

                // Apply Discount correctly
                if ($discType === 'pkr') {
                    // User entered a fixed PKR amount
                    $calcDiscountAmount  = min($lineGross, $discount);
                    // Back-calculate the equivalent percent for storage/reporting (avoid division by zero)
                    $calcDiscountPercent = $lineGross > 0 ? round(($calcDiscountAmount / $lineGross) * 100, 4) : 0;
                } else {
                    // User entered a percentage
                    $calcDiscountPercent = $discount;
                    $calcDiscountAmount  = round(($lineGross * $discount) / 100, 2);
                }

                $lineTotal = max(0, round($lineGross - $calcDiscountAmount, 2));

                $colorVal = $request->color[$index] ?? null;
                $sizeVal = $request->size_display[$index] ?? ($request->size[$index] ?? null);

                if ($sizeVal !== null && $sizeVal !== '' && $sizeVal !== '-') {
                    $vData = [];
                    if (!empty($colorVal)) {
                        $b64 = base64_decode($colorVal, true);
                        $vData = ($b64 !== false) ? json_decode($b64, true) : json_decode($colorVal, true);
                    }
                    if (!is_array($vData)) {
                        $vData = [];
                    }
                    $vData['size'] = $sizeVal;
                    $colorVal = base64_encode(json_encode($vData));
                }

                $saleItem = new SaleItem;
                $saleItem->sale_id = $sale->id;
                $saleItem->product_id = $isManual ? null : $pid;
                $saleItem->item_number = $request->item_number[$index] ?? ($isManual ? null : ($vData['item_number'] ?? ($vData['item_no'] ?? ($product->item_number ?? null))));
                $saleItem->color = $colorVal;
                $saleItem->warehouse_id = !empty($warehouses[$index]) ? $warehouses[$index] : $defaultWhId;
                $saleItem->product_name = $productName; // Store name snapshot
                $salesDescription = trim((string) ($salesDescriptions[$index] ?? ''));
                $saleItem->sales_description = $salesDescription !== '' ? $salesDescription : null;

                $saleItem->qty = $storedQtyBox; // Store as Box equivalent for consistency
                $saleItem->total_pieces = $totalPieces;
                $saleItem->loose_pieces = $loose;

                $saleItem->price = $dbPrice;
                $saleItem->discount_percent = $calcDiscountPercent;
                $saleItem->discount_amount = $calcDiscountAmount;
                $saleItem->total = $lineTotal;

                // P-Code assignment (Sky P-Code & Rot P-Code)
                $itemPCode = $request->p_code[$index] ?? null;
                $itemRotPCode = $request->rot_p_code[$index] ?? null;
                if (empty($itemPCode)) {
                    if (!$isManual && isset($product) && $product) {
                        $itemPCode = $product->p_code ?: PCodeService::encode($product->sale_price_per_piece ?: $inputPrice);
                        $itemRotPCode = $product->rot_p_code ?: PCodeService::encode($product->wholesale_price ?: 0);
                    } elseif ($isManual) {
                        $itemPCode = PCodeService::encode($inputPrice);
                    }
                }
                $saleItem->p_code = $itemPCode;
                $saleItem->rot_p_code = $itemRotPCode;

                // Meta
                $saleItem->brand_id = $brandId;
                $saleItem->unit_id = $unitId;
                $saleItem->uom_name = $uomName;
                $saleItem->uom_ratio = $uomRatio;
                $saleItem->size_mode = $sizeMode;

                // Available stock tracking at sale time
                $itemAvailStock = isset($request->stock[$index]) && $request->stock[$index] !== '' ? (float)$request->stock[$index] : null;
                if ($itemAvailStock === null) {
                    if ($isManual) {
                        $itemAvailStock = 0;
                    } elseif ($liveVariant && isset($liveVariant['stock'])) {
                        $itemAvailStock = (float)$liveVariant['stock'];
                    } elseif ($pid) {
                        $itemAvailStock = (float)\App\Models\WarehouseStock::where('product_id', $pid)->sum('total_pieces');
                    } else {
                        $itemAvailStock = 0;
                    }
                }
                $saleItem->stock = $itemAvailStock;

                if ($isManual) {
                    $saleItem->is_manual = 1;
                    $saleItem->vendor_id = $manualVendorId;
                    $saleItem->purchase_price = $manualPurchasePrice;

                    $manualItemsForLedger[] = [
                        'vendor_id' => $manualVendorId,
                        'product_name' => $productName,
                        'qty' => $totalPieces,
                        'purchase_price' => $manualPurchasePrice,
                        'payment_amount' => $manualPaymentAmount,
                        'account_id' => $manualAccountId,
                    ];
                }

                $saleItem->save();

                $total_bill += $lineTotal;
                $total_items += $totalPieces;
            }

            $paymentMethod = $request->input('payment_method', 'cash');

            // Update Sale Totals
            $sale->total_bill_amount = $total_bill;
            $sale->total_extradiscount = $request->total_extra_cost ?? 0;
            $sale->total_net = max(0, $total_bill - $sale->total_extradiscount);
            $sale->total_items = $total_items;

            // Pre-calculate Return Amount from return rows (if any) to determine true Net Payable
            $precalcReturnAmount = 0;
            $rawReturnPids = $request->input('return_product_id');
            if (is_array($rawReturnPids) && count($rawReturnPids) > 0) {
                foreach ($rawReturnPids as $rIdx => $rPid) {
                    $rQty = (float)($request->return_qty[$rIdx] ?? 0);
                    $rPrice = (float)($request->return_price[$rIdx] ?? 0);
                    if ($rQty > 0) {
                        $precalcReturnAmount += ($rQty * $rPrice);
                    }
                }
            }
            $netPayable = max(0, $sale->total_net - $precalcReturnAmount);
            $isNetRefund = ($precalcReturnAmount > $sale->total_net);
            $netRefundAmount = $isNetRefund ? ($precalcReturnAmount - $sale->total_net) : 0;

            if ($status === 'posted') {
                if ($isNetRefund) {
                    $refundMethod = $request->input('refund_method', $paymentMethod);
                    $refundCash = (float)$request->input('refund_cash_amount', 0);
                    $refundBank = (float)$request->input('refund_bank_amount', 0);
                    $refundKhata = (float)$request->input('refund_khata_amount', 0);

                    // If individual refund amounts were not sent via modal, allocate automatically
                    if (($refundCash + $refundBank + $refundKhata) <= 0.009) {
                        $inputCash = (float)($request->cash ?? 0);
                        $inputCard = (float)($request->card ?? 0);
                        if ($inputCash > 0 || $inputCard > 0) {
                            $refundCash = $inputCash;
                            $refundBank = $inputCard;
                            $refundKhata = max(0, $netRefundAmount - ($refundCash + $refundBank));
                        } elseif ($paymentMethod === 'cash') {
                            $refundCash = $netRefundAmount;
                        } elseif (in_array($paymentMethod, ['debit', 'check', 'gift', 'bank'])) {
                            $refundBank = $netRefundAmount;
                        } elseif (in_array($paymentMethod, ['credit', 'account'])) {
                            if ($isWalkin) {
                                throw \Illuminate\Validation\ValidationException::withMessages([
                                    'customer' => 'Walk-in customers cannot have refund credited to Ledger. Please select a registered customer or refund via Cash/Bank.'
                                ]);
                            }
                            $refundKhata = $netRefundAmount;
                        } else {
                            $refundCash = $netRefundAmount;
                        }
                    }

                    if ($isWalkin && $refundKhata > 0.009) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'customer' => 'Walk-in customers cannot have refund credited to Ledger. Please select a registered customer or refund via Cash/Bank.'
                        ]);
                    }

                    $sale->cash = $refundCash;
                    $sale->card = $refundBank;
                    $sale->change = 0;
                    if (empty($sale->reference)) {
                        $sale->reference = 'Sale Return / Refund for Receipt #' . ($request->input('original_sale_id')[0] ?? '');
                    }
                } else {
                    $inputCash = (float)($request->cash ?? 0);
                    $inputCard = (float)($request->card ?? 0);

                    // If dynamic Multi-Account rows were submitted (receipt_account_id / payment_account_id) without top-level cash/card totals
                    $multiAccIds = $request->input('receipt_account_id', $request->input('payment_account_id', []));
                    $multiAmts = $request->input('receipt_amount', $request->input('payment_amount', []));
                    if (($inputCash + $inputCard) <= 0.009 && is_array($multiAccIds) && is_array($multiAmts)) {
                        $accModels = \App\Models\Account::with('head')->whereIn('id', array_filter($multiAccIds))->get()->keyBy('id');
                        foreach ($multiAccIds as $idx => $accId) {
                            $amt = (float) ($multiAmts[$idx] ?? 0);
                            if ($amt > 0.009 && $accId && isset($accModels[$accId])) {
                                $headName = strtolower($accModels[$accId]->head->name ?? '');
                                $code = strtoupper($accModels[$accId]->account_code ?? '');
                                if ($headName === 'cash' || $code === 'CASH') {
                                    $inputCash += $amt;
                                } else {
                                    $inputCard += $amt;
                                }
                            }
                        }
                    }
                    $totalPaid = $inputCash + $inputCard;

                    // 100% Credit / Ledger / Account (No upfront cash or card)
                    if (in_array($paymentMethod, ['credit', 'account']) && $totalPaid <= 0.009 && $netPayable > 0) {
                        if ($isWalkin) {
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'customer' => 'Account / Credit sale requires a registered customer to record in ledger. Please select or add a customer.'
                            ]);
                        }
                        $sale->cash = 0;
                        $sale->card = 0;
                        $sale->change = -$netPayable;
                    } else {
                        // Cash, Debit, Split, Account, etc.
                        // Fallback for single tender if both inputs are 0
                        if ($inputCash <= 0.009 && $inputCard <= 0.009 && !in_array($paymentMethod, ['credit', 'account'])) {
                            if ($paymentMethod === 'debit' || $paymentMethod === 'check') {
                                $inputCard = $netPayable;
                            } else {
                                $inputCash = $netPayable;
                            }
                            $totalPaid = $inputCash + $inputCard;
                        }

                        $sale->cash = $inputCash;
                        $sale->card = $inputCard;
                        $sale->change = round($totalPaid - $netPayable, 2);

                        // If change is negative, remaining balance is Due on customer ledger
                        if ($sale->change < -0.05 && $netPayable > 0) {
                            if ($isWalkin) {
                                $unpaidAmt = number_format(abs($sale->change), 2);
                                throw \Illuminate\Validation\ValidationException::withMessages([
                                    'customer' => "Walk-in customers cannot have unpaid balance on Ledger (Rs. {$unpaidAmt}). Please select a registered customer or pay 100% upfront."
                                ]);
                            }
                        }
                    }
                }
            } else {
                // Booking / Put on Hold
                $sale->cash = (float)($request->cash ?? 0);
                $sale->card = (float)($request->card ?? 0);
                $sale->change = 0;
            }

            $sale->change_account_id = $request->input('change_account_id') ?: null;

            $sale->save();

            // Process Carpenter Commission
            $carpenterId = $request->input('carpenter_id');
            if (!empty($carpenterId) && (int)$carpenterId > 0) {
                $commType = $request->input('carpenter_commission_type', 'percentage');
                $commRate = (float) $request->input('carpenter_commission_rate', 0);
                $netBill = (float) $sale->total_net;

                if ($commType === 'percentage') {
                    $commAmount = round(($netBill * $commRate) / 100, 2);
                    $effectivePercent = $commRate;
                } else {
                    $commAmount = round($commRate, 2);
                    $effectivePercent = $netBill > 0 ? round(($commAmount / $netBill) * 100, 4) : 0;
                }

                $sale->carpenter_id = $carpenterId;
                $sale->carpenter_commission_type = $commType;
                $sale->carpenter_commission_rate = $commRate;
                $sale->carpenter_commission_amount = $commAmount;
                $sale->save();

                $existingComm = \App\Models\CarpenterCommission::where('sale_id', $sale->id)->first();
                $commStatus = $existingComm ? $existingComm->status : 'pending';

                \App\Models\CarpenterCommission::updateOrCreate(
                    ['sale_id' => $sale->id],
                    [
                        'carpenter_id' => $carpenterId,
                        'commission_type' => $commType,
                        'commission_rate' => $commRate,
                        'sale_amount' => $netBill,
                        'commission_amount' => $commAmount,
                        'effective_percentage' => $effectivePercent,
                        'status' => $commStatus,
                    ]
                );
            } elseif ($request->has('carpenter_id') && empty($carpenterId)) {
                $sale->carpenter_id = null;
                $sale->carpenter_commission_rate = 0;
                $sale->carpenter_commission_amount = 0;
                $sale->carpenter_commission_approved = 0;
                $sale->save();
                \App\Models\CarpenterCommission::where('sale_id', $sale->id)->delete();
            }

            // Process returned/exchange items (if any)
            $returnProductIds = $request->input('return_product_id');
            $totalReturnAmountForNet = 0;
            if (is_array($returnProductIds) && count($returnProductIds) > 0) {
                $rawOrigSaleIds = $request->input('original_sale_id');
                $originalSaleIds = is_array($rawOrigSaleIds)
                    ? array_filter(array_unique($rawOrigSaleIds))
                    : ($rawOrigSaleIds ? [$rawOrigSaleIds] : []);
                
                foreach ($originalSaleIds as $origSaleId) {
                    $origSale = is_numeric($origSaleId)
                        ? Sale::with('items')->find($origSaleId)
                        : Sale::with('items')->where('invoice_no', $origSaleId)->first();
                    if (!$origSale) continue;

                    $lastReturnId = \App\Models\SaleReturn::max('id') ?? 0;
                    do {
                        $lastReturnId++;
                        $nextInvoice = 'SR-' . str_pad($lastReturnId, 4, '0', STR_PAD_LEFT);
                    } while (\App\Models\SaleReturn::where('return_invoice', $nextInvoice)->exists());

                    $carpenterRate = 0;
                    if (!empty($origSale->carpenter_id)) {
                        if ($origSale->carpenter_commission_type === 'percentage') {
                            $carpenterRate = (float)$origSale->carpenter_commission_rate;
                        } elseif ($origSale->total_bill_amount > 0 && (float)$origSale->carpenter_commission_amount > 0) {
                            $carpenterRate = round(((float)$origSale->carpenter_commission_amount / (float)$origSale->total_bill_amount) * 100, 4);
                        }
                    }

                    $returnHeader = \App\Models\SaleReturn::create([
                        'sale_id' => $origSale->id,
                        'return_invoice' => $nextInvoice,
                        'customer_id' => $sale->customer_id ?: ($origSale->customer_id ?: null),
                        'warehouse_id' => 1,
                        'return_date' => now()->format('Y-m-d'),
                        'remarks' => 'QuickBooks Return on Sales Receipt #' . $sale->invoice_no,
                        'status' => 'posted',
                        'carpenter_id' => $origSale->carpenter_id,
                        'carpenter_commission_rate' => $carpenterRate,
                        'carpenter_deduction_amount' => 0,
                    ]);

                    $movements = [];
                    $saleReturnTotalAmount = 0;
                    $totalCarpenterDeduction = 0;

                    $manualVendorReturnsForLedger = [];

                    foreach ($returnProductIds as $idx => $rPid) {
                        $itemOrigId = is_array($rawOrigSaleIds) ? ($rawOrigSaleIds[$idx] ?? null) : $rawOrigSaleIds;
                        if ($itemOrigId == $origSaleId || $itemOrigId == $origSale->id || $itemOrigId == $origSale->invoice_no) {
                            $rQty = (float)$request->return_qty[$idx];
                            if ($rQty <= 0) continue;

                            $rPrice = (float)$request->return_price[$idx];
                            $rColor = $request->return_color[$idx];

                            if ($carpenterRate > 0) {
                                $itemCommDeduction = round(($rQty * $rPrice * $carpenterRate) / 100, 2);
                                $totalCarpenterDeduction += $itemCommDeduction;
                            }
                            
                            $rIsManual = isset($request->return_is_manual[$idx]) && $request->return_is_manual[$idx] == '1';
                            $rSaleItemId = $request->return_sale_item_id[$idx] ?? null;

                            if ($rIsManual) {
                                $origSaleItem = $origSale->items->where('id', $rSaleItemId)->first();
                            } else {
                                $origSaleItem = $origSale->items->where('product_id', $rPid)->first();
                            }

                            $rUomRatio = (float) ($request->return_uom_ratio[$idx] ?? ($origSaleItem->uom_ratio ?? 1));
                            if ($rUomRatio <= 0) $rUomRatio = 1.0;
                            $rUomName = $request->return_uom_name[$idx] ?? ($origSaleItem->uom_name ?? null);
                            $hasRUom = !empty($rUomName) || abs($rUomRatio - 1.0) > 0.00001;
                            $rBaseQty = ($hasRUom && abs((float)($origSaleItem->uom_ratio ?? 1) - 1.0) > 0.00001)
                                ? ($rQty * $rUomRatio)
                                : $rQty;

                            if (!$origSaleItem || $rBaseQty > (float) $origSaleItem->total_pieces + 0.0001) {
                                $productName = $origSaleItem->product_name ?? "Product #" . ($rIsManual ? $rSaleItemId : $rPid);
                                $maxReturnable = $origSaleItem ? $origSaleItem->total_pieces : 0;
                                throw \Illuminate\Validation\ValidationException::withMessages([
                                    'return_qty' => "Cannot return {$rQty} of '{$productName}'. Maximum returnable: {$maxReturnable}.",
                                ]);
                            }

                            if ($rIsManual) {
                                $ppb = 1;
                            } else {
                                $rProduct = \App\Models\Product::find($rPid);
                                $ppb = $rProduct && $rProduct->pieces_per_box > 0 ? $rProduct->pieces_per_box : 1;
                            }
                            
                            $lineTotal = $rQty * $rPrice;
                            $saleReturnTotalAmount += $lineTotal;
                            $totalReturnAmountForNet += $lineTotal;

                            \App\Models\SaleReturnItem::create([
                                'sale_return_id' => $returnHeader->id,
                                'product_id' => $rIsManual ? null : $rPid,
                                'is_manual' => $rIsManual ? 1 : 0,
                                'product_name' => $rIsManual ? $origSaleItem->product_name : null,
                                'vendor_id' => $rIsManual ? $origSaleItem->vendor_id : null,
                                'purchase_price' => $rIsManual ? $origSaleItem->purchase_price : null,
                                'color' => $rColor,
                                'warehouse_id' => 1,
                                'qty' => $rQty,
                                'boxes' => $ppb > 0 ? ($rQty / $ppb) : $rQty,
                                'loose_pieces' => $ppb > 1 ? fmod($rQty, $ppb) : 0,
                                'price' => $rPrice,
                                'item_discount' => 0,
                                'unit' => $rUomName ?: 'pc',
                                'uom_name' => $rUomName,
                                'uom_ratio' => $rUomRatio,
                                'line_total' => $lineTotal,
                            ]);

                            if ($rIsManual) {
                                $manualVendorReturnsForLedger[] = [
                                    'vendor_id' => $origSaleItem->vendor_id,
                                    'product_name' => $origSaleItem->product_name,
                                    'qty' => $rQty,
                                    'purchase_price' => $origSaleItem->purchase_price,
                                ];
                            } else {
                                $stockQty = $rBaseQty;
                                if (!$hasRUom && !empty($rColor)) {
                                    try {
                                        $b64Decoded = base64_decode($rColor, true);
                                        $variantData = $b64Decoded !== false ? json_decode($b64Decoded, true) : null;
                                        if (!is_array($variantData)) {
                                            $variantData = is_string($rColor) ? json_decode($rColor, true) : $rColor;
                                        }
                                        if (is_array($variantData) && isset($variantData['conv_factor'])) {
                                            $origSizeMode = $origSaleItem->size_mode ?? '';
                                            if (!in_array($origSizeMode, ['by_kg', 'by_gm'])) {
                                                $factor = (float)$variantData['conv_factor'];
                                                if ($factor > 0) {
                                                    $stockQty = $rQty * $factor;
                                                }
                                            }
                                        }
                                    } catch (\Exception $e) {}
                                }

                                $returnWhId = (int) ($origSaleItem->warehouse_id ?: 1);
                                app(\App\Services\StockService::class)->adjustStock(
                                    $returnWhId,
                                    (int) $rPid,
                                    (float) $stockQty,
                                    $rColor,
                                    null,
                                    null,
                                    'SALE_RETURN',
                                    (int) $returnHeader->id,
                                    "Exchange Return #{$nextInvoice} on Sale #{$sale->invoice_no}",
                                    true,
                                    'in'
                                );
                            }
                            
                            // Note: We DO NOT decrement from the original Sale Item.
                            // A Sale Return is a separate transaction and does not alter the historical Sale Invoice.
                        }
                    }

                    if (!empty($movements)) {
                        DB::table('stock_movements')->insert($movements);
                    }

                    // Recalculate true change based on net payable
                    $netRemainingDue = max(0, $sale->total_net - $totalReturnAmountForNet);
                    $sale->change = ($sale->total_net >= $totalReturnAmountForNet) ? round($sale->cash - $netRemainingDue, 2) : 0;
                    $sale->reference = $sale->reference ?: ("Exchange/Return for " . $origSale->invoice_no);
                    $sale->save();

                    // Update Return Header Totals & Carpenter Deduction
                    $returnHeader->update([
                        'bill_amount' => $saleReturnTotalAmount,
                        'net_amount' => $saleReturnTotalAmount,
                        'paid' => $saleReturnTotalAmount,
                        'balance' => 0,
                        'carpenter_deduction_amount' => $totalCarpenterDeduction,
                    ]);

                    // Automatically Adjust Carpenter Commission (ERP International Standard)
                    if ($totalCarpenterDeduction > 0 && !empty($origSale->carpenter_id)) {
                        $commRecord = \App\Models\CarpenterCommission::where('sale_id', $origSale->id)->first();
                        if ($commRecord) {
                            if ($commRecord->status === 'paid') {
                                // Already paid: Create automatic Commission Clawback / Recovery entry
                                \App\Models\CarpenterCommission::create([
                                    'carpenter_id' => $origSale->carpenter_id,
                                    'sale_id' => $origSale->id,
                                    'commission_type' => 'fixed',
                                    'commission_rate' => 0,
                                    'sale_amount' => 0,
                                    'commission_amount' => -$totalCarpenterDeduction,
                                    'effective_percentage' => 0,
                                    'status' => 'approved',
                                    'notes' => "Commission Clawback for Return #{$nextInvoice} (Original Sale #{$origSale->invoice_no})",
                                ]);
                            } else {
                                // Pending or Approved: Reduce payable commission amount directly
                                $newCommAmount = max(0, round((float)$commRecord->commission_amount - $totalCarpenterDeduction, 2));
                                $newSaleAmount = max(0, round((float)$commRecord->sale_amount - $saleReturnTotalAmount, 2));
                                $commRecord->commission_amount = $newCommAmount;
                                $commRecord->sale_amount = $newSaleAmount;
                                $retNote = "[Return #{$nextInvoice}: -Rs. " . number_format($totalCarpenterDeduction, 2) . "]";
                                $commRecord->notes = trim(($commRecord->notes ?? '') . ' ' . $retNote);
                                if ($newCommAmount <= 0) {
                                    $commRecord->status = 'cancelled';
                                }
                                $commRecord->save();

                                // Keep original sale commission in sync
                                $origSale->carpenter_commission_amount = $newCommAmount;
                                if ($newCommAmount <= 0) {
                                    $origSale->carpenter_id = null;
                                }
                                $origSale->save();
                            }
                        }
                    }

                    // Check if all sold pieces are now returned
                    $totalSold = $origSale->items->sum('total_pieces');
                    $totalReturned = \App\Models\SaleReturnItem::join('sale_returns', 'sale_returns.id', '=', 'sale_return_items.sale_return_id')
                        ->where('sale_returns.sale_id', $origSale->id)
                        ->sum('sale_return_items.qty');
                    if ($totalReturned >= $totalSold && $totalSold > 0) {
                        $origSale->update(['sale_status' => 'returned']);
                    }


                    // --- MANUAL PRODUCT VENDOR RETURN LEDGER ---
                    if (isset($manualVendorReturnsForLedger) && count($manualVendorReturnsForLedger) > 0) {
                        try {
                            $journalService = app(\App\Services\JournalEntryService::class);
                            $balanceService = app(\App\Services\BalanceService::class);
                            $date = now()->format('Y-m-d');
                            $purchasesAccount = \App\Models\Account::where('title', 'like', '%Purchase%')->first();
                            $purchasesAccountId = $purchasesAccount ? $purchasesAccount->id : $balanceService->getSalesRevenueId(); 

                            foreach ($manualVendorReturnsForLedger as $mRetItem) {
                                $vendor = \App\Models\Vendor::find($mRetItem['vendor_id']);
                                if (!$vendor) continue;

                                $cogsReturnAmount = $mRetItem['qty'] * $mRetItem['purchase_price'];

                                // Debit Vendor, Credit Purchases/COGS
                                $journalService->recordEntry(
                                    clone $returnHeader, 
                                    $balanceService->getAccountsPayableId(),
                                    $cogsReturnAmount,
                                    0,
                                    "Manual Purchase Return for POS Sale Exchange #{$sale->invoice_no} ({$mRetItem['product_name']})",
                                    $date,
                                    $vendor
                                );

                                $journalService->recordEntry(
                                    clone $returnHeader,
                                    $purchasesAccountId, 
                                    0,
                                    $cogsReturnAmount,
                                    "Manual Purchase Return for POS Sale Exchange #{$sale->invoice_no} ({$mRetItem['product_name']})",
                                    $date
                                );
                            }
                        } catch (\Exception $e) {
                            \Log::error('Exchange Return Vendor Ledger Error: '.$e->getMessage());
                        }
                    }
                }
            }

            // 4. Handle Status Logic
            if ($status === 'posted') {
                \Log::info('Proceeding to Auto-Receipt & Ledger logic for Sale #'.$sale->invoice_no);

                // 1. DEDUCT STOCK FROM WAREHOUSE
                $allowNegative = $request->boolean('allow_insufficient_stock') || $request->input('allow_insufficient_stock') == '1';
                $this->handleStockImpact($sale, 'out', $allowNegative);

                $totalReturnVal = $totalReturnAmountForNet ?? 0;
                $isExchange = $totalReturnVal > 0;
                $trueNetPayable = $sale->total_net - $totalReturnVal;

                try {
                    $balanceService = app(\App\Services\BalanceService::class);
                    $journalService = app(\App\Services\JournalEntryService::class);
                    $arAccountId = $balanceService->getAccountsReceivableId();
                    $salesAccountId = $balanceService->getSalesRevenueId();
                    $date = $sale->created_at->format('Y-m-d');
                    $custForVoucher = $sale->customer_relation ?? ($sale->customer_id ? \App\Models\Customer::find($sale->customer_id) : null);

                if ($isExchange && $trueNetPayable < -0.009) {
                    // =========================================================================
                    // NET REFUND / RETURN TO CUSTOMER (INTERNATIONAL ERP COMPLIANT)
                    // =========================================================================
                    $netRefund = abs($trueNetPayable);

                    // Accounts to credit for payout (Cash Drawer or Bank Account)
                    $refundCashAccountId = (int)($request->input('refund_cash_account_id') ?: $balanceService->getCashAccountId());
                    $refundBankAccountId = (int)($request->input('refund_bank_account_id') ?: ($request->input('change_account_id') ?: $balanceService->getBankAccountId()));

                    $refundCash = (float)($request->input('refund_cash_amount') ?? $sale->cash ?? 0);
                    $refundBank = (float)($request->input('refund_bank_amount') ?? $sale->card ?? 0);
                    $refundKhata = (float)($request->input('refund_khata_amount') ?? 0);

                    // If not specifically broken down by tender modal, allocate by paymentMethod
                    if (($refundCash + $refundBank + $refundKhata) <= 0.009) {
                        if ($paymentMethod === 'cash') {
                            $refundCash = $netRefund;
                        } elseif (in_array($paymentMethod, ['debit', 'check', 'gift', 'bank'])) {
                            $refundBank = $netRefund;
                        } elseif (in_array($paymentMethod, ['credit', 'account']) && !$isWalkin) {
                            $refundKhata = $netRefund;
                        } else {
                            $refundCash = $netRefund;
                        }
                    }

                    try {
                        // 1. REVENUE REDUCTION: Debit Sales Return / Revenue
                        $journalService->recordEntry(
                            clone $sale,
                            $salesAccountId,
                            $totalReturnVal,
                            0,
                            "Sales Return / Revenue Reduction for POS Return on #{$sale->invoice_no}",
                            $date
                        );

                        // If there were also sold items on this exchange, record sale voucher for sold portion
                        if ($sale->total_net > 0 && $custForVoucher) {
                            $balanceService->createSaleVoucher(
                                $custForVoucher,
                                $sale->total_net,
                                $sale->invoice_no,
                                $date
                            );
                        }

                        // 2. REGISTERED CUSTOMER AR & LEDGER vs WALKIN
                        if ($custForVoucher) {
                            // A. Credit Customer AR by Total Return Amount (Credit Note on Customer Ledger)
                            $journalService->recordEntry(
                                clone $sale,
                                $arAccountId,
                                0,
                                $totalReturnVal,
                                "Sale Return Credit Note for POS Receipt #{$sale->invoice_no}",
                                $date,
                                $custForVoucher
                            );

                            // B. Legacy Customer Ledger:
                            // ONLY reduce customer ledger by the net amount left on Khata ($refundKhata)
                            // plus any exchange difference ($sale->total_net). If customer was paid cash/bank,
                            // their ledger balance must NOT be reduced (since they took physical cash away).
                            $netKhataEffect = $sale->total_net - $refundKhata;
                            if (abs($netKhataEffect) > 0.009) {
                                $this->updateLedger($sale, $netKhataEffect);
                            }

                            // C. Refund Payout Entries (if cash or bank money left the shop)
                            if ($refundCash > 0.009) {
                                // Debit Customer AR (Settling the credit)
                                $journalService->recordEntry(
                                    clone $sale,
                                    $arAccountId,
                                    $refundCash,
                                    0,
                                    "Cash Refund Paid for Return on #{$sale->invoice_no}",
                                    $date,
                                    $custForVoucher
                                );
                                // Credit Cash Account (Shop Cash Drawer decreases)
                                $journalService->recordEntry(
                                    clone $sale,
                                    $refundCashAccountId,
                                    0,
                                    $refundCash,
                                    "Cash Refund Paid for Return on #{$sale->invoice_no}",
                                    $date
                                );
                                // Log Customer Payment Voucher
                                \App\Models\CustomerPayment::create([
                                    'customer_id' => $custForVoucher->id,
                                    'admin_or_user_id' => auth()->id(),
                                    'payment_date' => $date,
                                    'payment_method' => 'Cash Refund',
                                    'amount' => $refundCash,
                                    'note' => "Cash Refund Paid for POS Receipt #{$sale->invoice_no}"
                                ]);
                            }

                            if ($refundBank > 0.009) {
                                // Debit Customer AR
                                $journalService->recordEntry(
                                    clone $sale,
                                    $arAccountId,
                                    $refundBank,
                                    0,
                                    "Bank Refund Paid for Return on #{$sale->invoice_no}",
                                    $date,
                                    $custForVoucher
                                );
                                // Credit Bank Account (Bank balance decreases)
                                $journalService->recordEntry(
                                    clone $sale,
                                    $refundBankAccountId,
                                    0,
                                    $refundBank,
                                    "Bank Refund Paid for Return on #{$sale->invoice_no}",
                                    $date
                                );
                                // Log Customer Payment Voucher
                                \App\Models\CustomerPayment::create([
                                    'customer_id' => $custForVoucher->id,
                                    'admin_or_user_id' => auth()->id(),
                                    'payment_date' => $date,
                                    'payment_method' => 'Bank Refund',
                                    'amount' => $refundBank,
                                    'note' => "Bank Refund Paid for POS Receipt #{$sale->invoice_no}"
                                ]);
                            }
                        } else {
                            // WALKIN CUSTOMER (No AR Ledger)
                            // Payout directly credits Cash drawer or Bank account
                            if ($refundCash > 0.009) {
                                $journalService->recordEntry(
                                    clone $sale,
                                    $refundCashAccountId,
                                    0,
                                    $refundCash,
                                    "Walk-in Cash Refund for POS Return #{$sale->invoice_no}",
                                    $date
                                );
                            }
                            if ($refundBank > 0.009) {
                                $journalService->recordEntry(
                                    clone $sale,
                                    $refundBankAccountId,
                                    0,
                                    $refundBank,
                                    "Walk-in Bank Refund for POS Return #{$sale->invoice_no}",
                                    $date
                                );
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error('POS Return Accounting Error: ' . $e->getMessage());
                    }

                } else {
                    // =========================================================================
                    // NORMAL SALE OR NET POSITIVE EXCHANGE (MONEY INFLOW)
                    // =========================================================================
                    // 2. LEGACY LEDGER: Post Invoice First (Increases Balance)
                    if ($isExchange) {
                        if ($trueNetPayable > 0.009) {
                            $this->updateLedger($sale, $trueNetPayable);
                        }
                    } else {
                        $this->updateLedger($sale);
                    }

                    try {
                        if ($isExchange) {
                            if ($trueNetPayable > 0 && $custForVoucher) {
                                $balanceService->createSaleVoucher(
                                    $custForVoucher,
                                    $trueNetPayable,
                                    $sale->invoice_no,
                                    $date
                                );
                            }
                        } else {
                            if ($custForVoucher) {
                                $balanceService->createSaleVoucher(
                                    $custForVoucher,
                                    $sale->total_net,
                                    $sale->invoice_no,
                                    $date
                                );
                            }
                        }

                        // AUTO RECEIPT (ENTRY 2: THE PAYMENT & MULTI-ACCOUNT TENDER)
                        $receiptAccIds = $request->input('receipt_account_id', $request->input('payment_account_id', []));
                        $receiptAmts = $request->input('receipt_amount', $request->input('payment_amount', []));

                        $filteredAccIds = [];
                        $filteredAmts = [];
                        if (is_array($receiptAccIds) && is_array($receiptAmts)) {
                            foreach ($receiptAccIds as $idx => $accId) {
                                $amt = (float)($receiptAmts[$idx] ?? 0);
                                if ($amt > 0.009 && !empty($accId)) {
                                    $filteredAccIds[] = (int)$accId;
                                    $filteredAmts[] = $amt;
                                }
                            }
                        }

                        // Fallback if no receipt amounts explicitly sent, but cash/card was received
                        if (empty($filteredAccIds) && ($sale->cash > 0.009 || $sale->card > 0.009) && !in_array($paymentMethod, ['credit', 'account'])) {
                            if ($sale->cash > 0.009) {
                                $filteredAccIds[] = (int)$balanceService->getCashAccountId();
                                $filteredAmts[] = (float)$sale->cash;
                            }
                            if ($sale->card > 0.009) {
                                $chosenBankId = (int)($request->input('change_account_id') ?: $balanceService->getBankAccountId());
                                $filteredAccIds[] = $chosenBankId;
                                $filteredAmts[] = (float)$sale->card;
                            }
                        }

                        if (!empty($filteredAccIds) && array_sum($filteredAmts) > 0.009) {
                            $transactionService = app(\App\Services\TransactionService::class);
                            $transactionService->createReceiptFromSale(
                                $sale,
                                $filteredAccIds,
                                $filteredAmts,
                                $sale->change_account_id
                            );
                        }
                    } catch (\Exception $e) {
                        \Log::error('POS Sale Accounting Error: ' . $e->getMessage());
                    }
                }

                    // --- MANUAL PRODUCT VENDOR LEDGER ---
                    if (isset($manualItemsForLedger) && count($manualItemsForLedger) > 0) {
                        $purchasesAccount = \App\Models\Account::where('title', 'like', '%Purchase%')->first();
                        $purchasesAccountId = $purchasesAccount ? $purchasesAccount->id : $balanceService->getSalesRevenueId(); 

                        foreach ($manualItemsForLedger as $mItem) {
                            $vendor = \App\Models\Vendor::find($mItem['vendor_id']);
                            if (!$vendor) continue;

                            $cogsAmount = $mItem['qty'] * $mItem['purchase_price'];

                            // 1. Purchase (Vendor Payable)
                            $journalService->recordEntry(
                                clone $sale, // Clone to avoid overriding attributes
                                $purchasesAccountId,
                                $cogsAmount,
                                0,
                                "Manual Purchase for POS Sale #{$sale->invoice_no} ({$mItem['product_name']})",
                                $date
                            );

                            $journalService->recordEntry(
                                clone $sale,
                                $balanceService->getAccountsPayableId(), 
                                0,
                                $cogsAmount,
                                "Manual Purchase for POS Sale #{$sale->invoice_no} ({$mItem['product_name']})",
                                $date,
                                $vendor
                            );

                            // 2. Vendor Payment (if paid)
                            if ($mItem['payment_amount'] > 0 && $mItem['account_id']) {
                                $journalService->recordEntry(
                                    clone $sale,
                                    $balanceService->getAccountsPayableId(),
                                    $mItem['payment_amount'],
                                    0,
                                    "Payment for Manual Purchase - POS Sale #{$sale->invoice_no}",
                                    $date,
                                    $vendor
                                );

                                $journalService->recordEntry(
                                    clone $sale,
                                    $mItem['account_id'],
                                    0,
                                    $mItem['payment_amount'],
                                    "Payment for Manual Purchase - POS Sale #{$sale->invoice_no}",
                                    $date
                                );
                            }
                        }
                    }

                } catch (\Exception $e) {
                    \Log::error('Professional Ledger Posting Error: '.$e->getMessage());
                }
            } elseif ($status === 'booked' && $sale->is_booking) {
                // For Bookings, we don't deduct stock or post the sales invoice to the ledger,
                // BUT we do want to record any advance payment made.
                try {
                    $transactionService = app(\App\Services\TransactionService::class);
                    $transactionService->createReceiptFromSale(
                        $sale,
                        $request->input('receipt_account_id', []),
                        $request->input('receipt_amount', []),
                        $sale->change_account_id
                    );
                } catch (\Exception $e) {
                    \Log::error('Booking Advance Payment Ledger Error: '.$e->getMessage());
                }
            }

            // If AJAX/JSON response needed
            $msgStatus = $status === 'booked' ? ($sale->is_booking ? 'Booked' : 'Quoted') : ucfirst($status);

            if ($request->ajax() || $request->wantsJson()) {
                $receiptUrl = route('sales.receipt', $sale->id) . '?from=pos';
                $hasMarketItems = $this->hasMarketShortageItems($sale);
                $marketSlipUrl = route('sales.market_slip', $sale->id) . '?from=pos';

                return response()->json([
                    'ok' => true,
                    'booking_id' => $sale->id,
                    'msg' => 'Sale '.$msgStatus.' Successfully',
                    'invoice_url' => $receiptUrl,
                    'receipt_url' => $receiptUrl,
                    'has_market_items' => $hasMarketItems,
                    'market_slip_url' => $marketSlipUrl,
                ]);
            }

            return redirect()->route('sale.index')->with('success', 'Sale saved as '.$msgStatus);
        });
        } catch (\Exception $e) {
            $errorMsg = $e->getMessage();
            $isInsufficientStock = str_contains($errorMsg, 'Insufficient stock for');
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                $errorMsg = 'Validation Error: ' . implode(', ', collect($e->errors())->flatten()->toArray());
            } else {
                \Log::error('Sale Save Error: ' . $errorMsg . "\n" . $e->getTraceAsString());
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'ok' => false,
                    'insufficient_stock' => $isInsufficientStock,
                    'message' => $errorMsg
                ], 422);
            }
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }
    }

    public function handleStockImpact(Sale $sale, $type = 'out', $allowNegative = false)
    {
        // Type: 'out' (Sale Posted), 'in' (Sale Cancelled), 'return' (Returned)
        $sale->load('items.product');

        $shopWh = Warehouse::where('location', 'Shop')->first() ?: Warehouse::find(1);
        $shopWhId = $shopWh ? (int) $shopWh->id : 1;
        $stockService = app(\App\Services\StockService::class);

        foreach ($sale->items as $item) {
            if ($item->is_manual || empty($item->product_id)) {
                continue;
            }

            $product = $item->product;
            $productMode = $product->size_mode ?? '';
            $qtyPieces = (float) $item->total_pieces;

            if (($productMode === 'by_kg' || $productMode === 'by_gm') && $qtyPieces <= 0) {
                $qtyPieces = (float) $item->qty;
            }
            if ($qtyPieces <= 0) {
                continue;
            }

            $variantMatch = $product ? $stockService->resolveVariant($product, $item->color) : null;
            $vKey = $variantMatch['variant_key'] ?? null;
            $vIdx = $variantMatch['index'] ?? null;

            if ($type === 'out') {
                // Ensure Shop row (per-variant when product has variants) exists cleanly
                $shopStock = $stockService->resolveOrCreateStockRow($shopWhId, $product, $item->color, $vIdx);
                $requestedWhId = $item->warehouse_id ? (int) $item->warehouse_id : $shopWhId;

                // RULE: Transfer from requested source warehouse to Shop first if requestedWh != shopWh
                if ($requestedWhId !== $shopWhId) {
                    $srcStock = WarehouseStock::where('product_id', $item->product_id)
                        ->where('warehouse_id', $requestedWhId)
                        ->when($vKey !== null, fn ($q) => $q->where('variant_key', $vKey))
                        ->when($vKey === null, fn ($q) => $q->whereNull('variant_key'))
                        ->lockForUpdate()
                        ->first();

                    $srcAvail = $srcStock ? (float) $srcStock->total_pieces : 0;
                    $transferQty = min($qtyPieces, $srcAvail);

                    if ($transferQty > 0) {
                        $stockService->adjustStock(
                            $requestedWhId,
                            (int) $item->product_id,
                            -$transferQty,
                            $item->color,
                            $vIdx,
                            null,
                            'stock_transfer',
                            $sale->id,
                            "Transfer out to Shop (Wh #{$shopWhId}) for Sale #{$sale->invoice_no}",
                            true,
                            'out'
                        );
                        $shopStock = $stockService->adjustStock(
                            $shopWhId,
                            (int) $item->product_id,
                            $transferQty,
                            $item->color,
                            $vIdx,
                            null,
                            'stock_transfer',
                            $sale->id,
                            "Transfer in from Warehouse #{$requestedWhId} to Shop for Sale #{$sale->invoice_no}",
                            true,
                            'in'
                        );

                        \App\Models\StockTransfer::create([
                            'from_warehouse_id' => $requestedWhId,
                            'to_warehouse_id' => $shopWhId,
                            'to_shop' => true,
                            'product_id' => $item->product_id,
                            'quantity' => $transferQty,
                            'remarks' => "Auto-transfer from Wh #{$requestedWhId} to Shop for POS Sale #{$sale->invoice_no}",
                        ]);
                    }
                }

                // Refresh shop row balance & auto-pull deficit for THIS variant from other warehouses if needed
                $shopStock->refresh();
                if ((float) $shopStock->total_pieces < $qtyPieces) {
                    $deficit = $qtyPieces - (float) $shopStock->total_pieces;
                    $otherStocks = WarehouseStock::where('product_id', $item->product_id)
                        ->where('warehouse_id', '!=', $shopWhId)
                        ->when($vKey !== null, fn ($q) => $q->where('variant_key', $vKey))
                        ->when($vKey === null, fn ($q) => $q->whereNull('variant_key'))
                        ->where('total_pieces', '>', 0)
                        ->orderByDesc('total_pieces')
                        ->lockForUpdate()
                        ->get();

                    foreach ($otherStocks as $oStock) {
                        if ($deficit <= 0) break;
                        $avail = (float) $oStock->total_pieces;
                        if ($avail <= 0) continue;
                        $takeQty = min($deficit, $avail);

                        $stockService->adjustStock(
                            (int) $oStock->warehouse_id,
                            (int) $item->product_id,
                            -$takeQty,
                            $item->color,
                            $vIdx,
                            null,
                            'stock_transfer',
                            $sale->id,
                            "Transfer out to Shop (Wh #{$shopWhId}) for Sale #{$sale->invoice_no}",
                            true,
                            'out'
                        );
                        $shopStock = $stockService->adjustStock(
                            $shopWhId,
                            (int) $item->product_id,
                            $takeQty,
                            $item->color,
                            $vIdx,
                            null,
                            'stock_transfer',
                            $sale->id,
                            "Transfer in from Wh #{$oStock->warehouse_id} to Shop for Sale #{$sale->invoice_no}",
                            true,
                            'in'
                        );

                        \App\Models\StockTransfer::create([
                            'from_warehouse_id' => $oStock->warehouse_id,
                            'to_warehouse_id' => $shopWhId,
                            'to_shop' => true,
                            'product_id' => $item->product_id,
                            'quantity' => $takeQty,
                            'remarks' => "Auto-transfer deficit from Wh #{$oStock->warehouse_id} to Shop for POS Sale #{$sale->invoice_no}",
                        ]);

                        $deficit -= $takeQty;
                    }
                }

                $shopStock->refresh();
                if ((float) $shopStock->total_pieces < $qtyPieces && !$allowNegative) {
                    $availFormatted = number_format(max(0, (float) $shopStock->total_pieces), 3);
                    $unitLabel = in_array($productMode, ['by_kg', 'by_gm']) ? 'Kg' : ($product->unit->name ?? 'Pcs');

                    // Check if another warehouse has stock for this product/variant
                    $altStocks = WarehouseStock::where('product_id', $item->product_id)
                        ->where('warehouse_id', '!=', $shopWhId)
                        ->where('total_pieces', '>', 0)
                        ->orderByDesc('total_pieces')
                        ->get();

                    if ($altStocks->isNotEmpty()) {
                        $whList = $altStocks->map(function ($s) use ($unitLabel) {
                            $wName = Warehouse::find($s->warehouse_id)?->warehouse_name ?? "Warehouse #{$s->warehouse_id}";
                            return $wName . ' (' . rtrim(rtrim(number_format((float) $s->total_pieces, 2, '.', ''), '0'), '.') . ' ' . $unitLabel . ')';
                        })->implode(', ');
                        throw new \Exception('Insufficient stock for ' . $item->product_name . ' in current warehouse (' . $availFormatted . ' ' . $unitLabel . '). Stock available in ' . $whList . '.');
                    }

                    throw new \Exception('Insufficient stock for ' . $item->product_name . '. Available across all locations: ' . $availFormatted . ' ' . $unitLabel);
                }

                $stockService->adjustStock(
                    $shopWhId,
                    (int) $item->product_id,
                    -$qtyPieces,
                    $item->color,
                    $vIdx,
                    null,
                    'sale',
                    $sale->id,
                    'Sale Posted #' . $sale->invoice_no . ' (Sold from Shop)',
                    true,
                    'out'
                );

                $item->warehouse_id = $shopWhId;
                $item->save();
            } elseif ($type === 'in' || $type === 'return') {
                $stockService->adjustStock(
                    $shopWhId,
                    (int) $item->product_id,
                    $qtyPieces,
                    $item->color,
                    $vIdx,
                    null,
                    'sale_' . $type,
                    $sale->id,
                    'Sale ' . ucfirst($type) . ' #' . $sale->invoice_no . ' (Restored to Shop)',
                    true,
                    'in'
                );
            }
        }
    }

    public function updateLedger(Sale $sale, $customAmount = null)
    {
        $customer_id = $sale->customer_id;
        if (! $customer_id) {
            return;
        }

        $ledger = CustomerLedger::where('customer_id', $customer_id)->latest('id')->first();
        // Fallback: If no ledger, check Customer Master
        if (! $ledger) {
            $cust = \App\Models\Customer::find($customer_id);
            $prev_bal = $cust->previous_balance ?? 0;
        } else {
            $prev_bal = $ledger->closing_balance;
        }

        $amount = $customAmount !== null ? $customAmount : $sale->total_net;
        $new_bal = $prev_bal + $amount;

        \Log::info("Legacy Ledger (Invoice): Customer #{$customer_id}. Prev: {$prev_bal} + Sale: {$sale->total_net} = New: {$new_bal}");

        CustomerLedger::create([
            'customer_id' => $customer_id,
            'admin_or_user_id' => auth()->id() ?? 1,
            'description' => 'Sale Invoice #'.$sale->invoice_no,
            'previous_balance' => $prev_bal,
            'closing_balance' => $new_bal,
            'opening_balance' => 0, // Schema might require this
        ]);

        // Update Customer Master
        $cust = \App\Models\Customer::find($customer_id);
        if ($cust) {
            $cust->previous_balance = $new_bal;
            $cust->save();
        }
    }

    /**
     * Auto-generate receipt voucher when sale is posted
     */
    private function autoGenerateReceiptVoucher(Sale $sale, Request $request)
    {
        // Get account IDs from request (from receipt voucher section)
        $accountIds = $request->input('receipt_account_id', []);
        $amounts = $request->input('receipt_amount', []);

        // If no accounts selected, use default cash account
        if (empty($accountIds) || empty(array_filter($accountIds))) {
            $accountIds = [1]; // Default to account ID 1 (Cash)
            $amounts = [$sale->cash];
        }

        // Generate unique RVID
        $lastRV = \App\Models\ReceiptsVoucher::orderBy('id', 'desc')->first();
        $nextNumber = $lastRV ? (int) preg_replace('/[^0-9]/', '', $lastRV->rvid) + 1 : 1;
        $rvid = 'RV-'.str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Create receipt voucher
        \App\Models\ReceiptsVoucher::create([
            'rvid' => $rvid,
            'party_id' => $sale->customer_id,
            'type' => 'customer',
            'total_amount' => $sale->cash,
            'receipt_date' => now()->format('Y-m-d'),
            'row_account_id' => json_encode($accountIds),
            'row_account_head' => json_encode([]), // Can be populated if needed
            'row_amount' => json_encode($amounts),
            'remarks' => 'Auto-generated from Sale Invoice #'.$sale->invoice_no,
            'processed' => true, // Mark as processed since it's linked to sale
        ]);
    }

    private function _getSaleItems($sale)
    {
        // Legacy support wrapper or direct relation
        // Re-implementing correctly based on new structure
        return $sale->items->map(function ($item) {
            $variant = [];
            if (!empty($item->color)) {
                // Try base64 decode first (since frontend sends base64 variant_data in color field)
                $b64Decoded = base64_decode($item->color, true);
                if ($b64Decoded !== false) {
                    $json = json_decode($b64Decoded, true);
                    if (is_array($json)) {
                        $variant = $json;
                    }
                }
                // Fallback to normal JSON
                if (empty($variant)) {
                    $json = json_decode($item->color, true);
                    if (is_array($json)) {
                        $variant = $json;
                    } else {
                        $variant = ['color' => $item->color];
                    }
                }
            }

            $liveVariant = null;
            if ($item->product && !empty($item->product->color)) {
                $prodVariants = json_decode($item->product->color, true);
                if (is_array($prodVariants)) {
                    if (!empty($variant['barcode'])) {
                        $liveVariant = collect($prodVariants)->firstWhere('barcode', $variant['barcode']);
                    }
                    if (!$liveVariant && !empty($variant['name'])) {
                        $liveVariant = collect($prodVariants)->first(function($v) use ($variant) {
                            $n1 = strtolower(trim($v['name'] ?? ''));
                            $n2 = strtolower(trim($variant['name'] ?? ''));
                            return $n1 === $n2 || ($n1 && $n2 && (str_contains($n1, $n2) || str_contains($n2, $n1)));
                        });
                    }
                    if (!$liveVariant && !empty($variant['size']) && $variant['size'] !== '-') {
                        $liveVariant = collect($prodVariants)->first(function($v) use ($variant) {
                            $s1 = strtolower(trim($v['size'] ?? ''));
                            $s2 = strtolower(trim($variant['size'] ?? ''));
                            return $s1 === $s2 || ($s1 && $s2 && (str_starts_with($s1, $s2) || str_starts_with($s2, $s1)));
                        });
                    }
                    if (!$liveVariant && count($prodVariants) === 1) {
                        $liveVariant = $prodVariants[0];
                    }
                }
            }

            $ppb = 1;
            if ($liveVariant && !empty($liveVariant['conv_factor']) && (float)$liveVariant['conv_factor'] > 0) {
                $ppb = (float)$liveVariant['conv_factor'];
            } elseif ($liveVariant && !empty($liveVariant['pieces_per_box']) && (float)$liveVariant['pieces_per_box'] > 0) {
                $ppb = (float)$liveVariant['pieces_per_box'];
            } elseif ($item->product && (float)$item->product->pieces_per_box > 0) {
                $ppb = (float)$item->product->pieces_per_box;
            } elseif (!empty($variant['conv_factor']) && (float)$variant['conv_factor'] > 0) {
                $ppb = (float)$variant['conv_factor'];
            } elseif (!empty($variant['pieces_per_box']) && (float)$variant['pieces_per_box'] > 0) {
                $ppb = (float)$variant['pieces_per_box'];
            } elseif (!empty($item->pieces_per_box) && (float)$item->pieces_per_box > 0) {
                $ppb = (float)$item->pieces_per_box;
            }

            if ($ppb <= 0) $ppb = 1;

            $variantUnit = $variant['unit'] ?? ($liveVariant['unit'] ?? ($item->product->unit->name ?? ''));

            return [
                'is_manual' => $item->is_manual,
                'product_id' => $item->product_id,
                'item_name' => $item->is_manual ? ($item->product_name ?? 'Manual Product') . ' (Manual)' : ($item->product_name ?? $item->product->item_name ?? 'Item'),
                'sales_description' => $item->sales_description,
                'item_code' => $item->product->item_code ?? '',
                'brand' => $item->product->brand->name ?? '',
                'unit' => !empty($item->uom_name) ? $item->uom_name : ($item->product->unit->name ?? ''), // QuickBooks UOM or standard unit
                'uom_name' => $item->uom_name ?? '',
                'uom_ratio' => (float)($item->uom_ratio ?? 1),
                'qty' => (!empty($item->uom_name) || abs((float)($item->uom_ratio ?? 1) - 1.0) > 0.00001) ? (float)$item->qty : (float)$item->total_pieces,
                'qty_box' => (float) $item->qty, // Store Box Count separately
                'total_pieces' => (float) $item->total_pieces,
                'loose_pieces' => (int) $item->loose_pieces,
                'price' => (float) $item->price, // Price Per Piece / Unit
                'discount' => (float) $item->discount_percent, // Legacy
                'discount_percent' => (float) $item->discount_percent,
                'discount_amount' => (float) $item->discount_amount,
                'total' => (float) $item->total,
                'variant_name' => $variant['name'] ?? '',
                'color_val' => $variant['color'] ?? '',
                'size_val' => $variant['size'] ?? '',
                'variant_unit' => $variantUnit,
                'weight_per_piece' => $variant['weight_per_piece'] ?? $item->product->weight_per_piece ?? 0,
                'color' => is_array($variant) ? $variant : [$item->color], // for legacy compatibility
                'pieces_per_box' => $ppb,
                'price_per_piece' => ($item->total_pieces > 0) ? ($item->total / $item->total_pieces) : 0,
                // Add dimension and m² data from product
                'height' => $item->product->height ?? 0,
                'width' => $item->product->width ?? 0,
                'pieces_per_m2' => $item->product->pieces_per_m2 ?? 0,
                'size_mode' => $item->size_mode ?? $item->product->size_mode ?? 'std',
            ];
        });
    }

    /**
     * Get processed items for Local Market Purchase Slip with shortage calculations
     */
    public function getMarketSlipItems(Sale $sale)
    {
        $sale->loadMissing(['items.product.brand', 'items.product.unit']);

        return $sale->items->map(function ($item) {
            $isManual = (bool)($item->is_manual || empty($item->product_id));
            $product = $item->product;

            $itemName = $isManual
                ? ($item->product_name ?: 'Manual Product') . ' (Manual)'
                : ($item->product_name ?: ($product->item_name ?? 'Item'));

            $itemCode = $product->item_code ?? '';

            // Extract variant
            $variant = [];
            if (!empty($item->color)) {
                $b64Decoded = base64_decode($item->color, true);
                if ($b64Decoded !== false) {
                    $json = json_decode($b64Decoded, true);
                    if (is_array($json)) {
                        $variant = $json;
                    }
                }
                if (empty($variant)) {
                    $json = json_decode($item->color, true);
                    if (is_array($json)) {
                        $variant = $json;
                    } elseif (!empty($item->color)) {
                        $variant = ['color' => $item->color];
                    }
                }
            }

            // Find live variant from product if available
            $liveVariant = null;
            if ($product && !empty($product->color)) {
                $prodVariants = is_string($product->color) ? json_decode($product->color, true) : $product->color;
                if (is_array($prodVariants)) {
                    if (!empty($variant['serial_no'])) {
                        $liveVariant = collect($prodVariants)->firstWhere('serial_no', $variant['serial_no']);
                    }
                    if (!$liveVariant && !empty($variant['barcode'])) {
                        $liveVariant = collect($prodVariants)->firstWhere('barcode', $variant['barcode']);
                    }
                    if (!$liveVariant && !empty($variant['name'])) {
                        $liveVariant = collect($prodVariants)->first(function($v) use ($variant) {
                            $n1 = strtolower(trim($v['name'] ?? ''));
                            $n2 = strtolower(trim($variant['name'] ?? ''));
                            return $n1 === $n2 || ($n1 && $n2 && (str_contains($n1, $n2) || str_contains($n2, $n1)));
                        });
                    }
                    if (!$liveVariant && !empty($variant['size']) && $variant['size'] !== '-') {
                        $liveVariant = collect($prodVariants)->first(function($v) use ($variant) {
                            $s1 = strtolower(trim($v['size'] ?? ''));
                            $s2 = strtolower(trim($variant['size'] ?? ''));
                            return $s1 === $s2 || ($s1 && $s2 && (str_starts_with($s1, $s2) || str_starts_with($s2, $s1)));
                        });
                    }
                    if (!$liveVariant && count($prodVariants) === 1) {
                        $liveVariant = $prodVariants[0];
                    }
                }
            }

            // Pieces per box
            $ppb = 1;
            if ($liveVariant && !empty($liveVariant['conv_factor']) && (float)$liveVariant['conv_factor'] > 0) {
                $ppb = (float)$liveVariant['conv_factor'];
            } elseif ($liveVariant && !empty($liveVariant['pieces_per_box']) && (float)$liveVariant['pieces_per_box'] > 0) {
                $ppb = (float)$liveVariant['pieces_per_box'];
            } elseif ($product && (float)$product->pieces_per_box > 0) {
                $ppb = (float)$product->pieces_per_box;
            } elseif (!empty($variant['conv_factor']) && (float)$variant['conv_factor'] > 0) {
                $ppb = (float)$variant['conv_factor'];
            } elseif (!empty($variant['pieces_per_box']) && (float)$variant['pieces_per_box'] > 0) {
                $ppb = (float)$variant['pieces_per_box'];
            }
            if ($ppb <= 0) $ppb = 1;

            $soldPieces = (float)($item->total_pieces > 0 ? $item->total_pieces : $item->qty);
            $sizeMode = $item->size_mode ?? ($product->size_mode ?? 'std');

            // Format Variant Display String
            $variantParts = [];
            $vName = $variant['name'] ?? ($liveVariant['name'] ?? '');
            if (!empty($vName) && strtolower(trim($vName)) !== strtolower(trim($product->item_name ?? ''))) {
                $variantParts[] = $vName;
            }

            $sizeStr = '';
            if (!empty($variant['size']) && $variant['size'] !== '-') {
                $sizeStr = $variant['size'];
            } elseif (!empty($item->size_display) && $item->size_display !== '-') {
                $sizeStr = $item->size_display;
            } elseif (($sizeMode == 'by_size') && ($product->height ?? 0) > 0 && ($product->width ?? 0) > 0) {
                $sizeStr = number_format($product->width, 0) . 'x' . number_format($product->height, 0);
            }
            if (!empty($sizeStr)) $variantParts[] = 'Size: ' . $sizeStr;

            $colorStr = '';
            if (!empty($variant['color']) && $variant['color'] !== '-') {
                $colorStr = $variant['color'];
            }
            if (!empty($colorStr)) $variantParts[] = 'Color: ' . $colorStr;

            $variantDisplay = implode(' | ', $variantParts);

            // Determine stock & shortage
            $recordedStock = $item->stock !== null ? (float)$item->stock : null;
            $availStock = 0;
            $isShortage = false;
            $shortageQty = 0;

            if ($isManual) {
                $availStock = 0;
                $isShortage = true;
                $shortageQty = $soldPieces;
            } elseif ($recordedStock !== null && $recordedStock > 0) {
                $availStock = $recordedStock;
                if ($soldPieces > $availStock) {
                    $isShortage = true;
                    $shortageQty = $soldPieces - $availStock;
                } else {
                    $isShortage = false;
                    $shortageQty = 0;
                }
            } else {
                // Check variant stock first if variant exists
                $variantStock = null;
                if ($liveVariant && isset($liveVariant['stock'])) {
                    $variantStock = (float)$liveVariant['stock'];
                }
                $whStock = $product ? (float)\App\Models\WarehouseStock::where('product_id', $product->id)->sum('total_pieces') : 0;

                if ($variantStock !== null) {
                    $availStock = $variantStock;
                    if ($variantStock <= 0) {
                        $isShortage = true;
                        $shortageQty = $soldPieces;
                    } elseif ($variantStock < $soldPieces) {
                        $isShortage = true;
                        $shortageQty = $soldPieces - $variantStock;
                    }
                } else {
                    $availStock = max(0, $whStock);
                    if ($whStock < 0) {
                        $isShortage = true;
                        $shortageQty = min($soldPieces, abs($whStock));
                        if ($shortageQty <= 0) $shortageQty = $soldPieces;
                    } elseif ($whStock == 0) {
                        $isShortage = true;
                        $shortageQty = $soldPieces;
                    } elseif ($whStock < $soldPieces) {
                        $isShortage = true;
                        $shortageQty = $soldPieces - $whStock;
                    }
                }
            }

            // Unit string
            $unit = $variant['unit'] ?? ($liveVariant['unit'] ?? ($product->unit->name ?? 'Pcs'));

            // Format Qty strings
            $formatQtyDisplay = function ($pieces) use ($sizeMode, $ppb, $unit) {
                $pieces = (float)$pieces;
                if ($sizeMode === 'by_pieces' || $ppb <= 1) {
                    return rtrim(rtrim(number_format($pieces, 2), '0'), '.') . ' ' . $unit;
                }
                $boxes = floor($pieces / $ppb);
                $loose = (int)($pieces % $ppb);
                $cStr = $sizeMode === 'by_cartons' ? 'Crtn' : 'Box';
                if ($boxes > 0 && $loose > 0) {
                    return "{$boxes} {$cStr} + {$loose} Pc";
                } elseif ($boxes > 0) {
                    return "{$boxes} {$cStr}";
                } else {
                    return "{$loose} Pcs";
                }
            };

            return (object) [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'is_manual' => $isManual,
                'item_name' => $itemName,
                'sales_description' => $item->sales_description ?? '',
                'item_code' => $itemCode,
                'variant_display' => $variantDisplay,
                'unit' => $unit,
                'ppb' => $ppb,
                'size_mode' => $sizeMode,
                'sold_pieces' => $soldPieces,
                'avail_stock' => $availStock,
                'shortage_qty' => $shortageQty > 0 ? $shortageQty : $soldPieces,
                'is_shortage' => $isShortage,
                'sold_display' => $formatQtyDisplay($soldPieces),
                'shortage_display' => $formatQtyDisplay($shortageQty > 0 ? $shortageQty : $soldPieces),
            ];
        });
    }

    /**
     * Check if a sale contains items that require local market purchase
     */
    public function hasMarketShortageItems(Sale $sale)
    {
        return $sale->hasMarketShortage();
    }

    /**
     * Generate a unique invoice number with duplicate checking
     */
    private function generateUniqueInvoiceNo()
    {
        $maxAttempts = 100;
        $attempt = 0;
        
        $lastId = \App\Models\Sale::max('id') ?? 0;

        do {
            $lastId++;
            $invoiceNo = 'INV-'.str_pad($lastId, 4, '0', STR_PAD_LEFT);

            // Check if this invoice number already exists
            $exists = \App\Models\Sale::where('invoice_no', $invoiceNo)->exists();

            if (! $exists) {
                return $invoiceNo;
            }

            $attempt++;
        } while ($attempt < $maxAttempts);

        // Fallback: use timestamp-based unique number
        return 'INV-'.date('YmdHis');
    }

    private function rollbackPostedSale(Sale $sale)
    {
        // 1. Restore Stock
        $this->handleStockImpact($sale, 'in');

        // NOTE: We intentionally do NOT delete the previous 'sale'/'sale_in' stock movements here.
        // Stock movements are an append-only audit trail. Deleting the original deduction while
        // leaving the restore (sale_in) would make the ledger non-conserving (movement sum would
        // no longer match the warehouse running balance). Each edit appends a fresh
        // restore (sale_in) + deduct (sale) pair so the trail stays truthful and balanced.

        // 2. Reverse and delete Vouchers & Journal Entries
        $journalService = app(\App\Services\JournalEntryService::class);

        // Find all VoucherMaster records related to this sale (JV and RV)
        // Exact regex matching ensures we do not accidentally match #INV-1 against #INV-10
        $vouchers = \App\Models\VoucherMaster::where('remarks', 'like', "%#{$sale->invoice_no}%")->get()
            ->filter(function($v) use ($sale) {
                return preg_match('/#\s*' . preg_quote($sale->invoice_no, '/') . '(?!\d)/i', $v->remarks);
            });

        foreach ($vouchers as $voucher) {
            // Reverse account balances and delete journal entries
            $journalService->reverseEntriesForSource($voucher);

            // Delete details
            \App\Models\VoucherDetail::where('voucher_master_id', $voucher->id)->delete();

            // Delete master
            $voucher->delete();
        }

        // Reverse any direct journal entries attached directly to $sale
        $journalService->reverseEntriesForSource($sale);

        // Delete any customer payment vouchers logged for this invoice
        \App\Models\CustomerPayment::where('note', 'like', "%#{$sale->invoice_no}%")->delete();

        // 3. Rollback Legacy Customer Ledger & Customer Master Balance
        if ($sale->customer_id) {
            $ledgerEntries = \App\Models\CustomerLedger::where('customer_id', $sale->customer_id)
                ->where('description', 'like', "%#{$sale->invoice_no}%")
                ->get()
                ->filter(function($l) use ($sale) {
                    return preg_match('/#\s*' . preg_quote($sale->invoice_no, '/') . '(?!\d)/i', $l->description);
                });

            $totalNetImpact = 0;
            foreach ($ledgerEntries as $entry) {
                $totalNetImpact += ($entry->closing_balance - $entry->previous_balance);
                $entry->delete();
            }

            if ($totalNetImpact != 0) {
                $cust = \App\Models\Customer::find($sale->customer_id);
                if ($cust) {
                    $cust->previous_balance -= $totalNetImpact;
                    $cust->save();
                }
            }
        }
    }

    public function confirmBooking($id)
    {
        $sale = Sale::findOrFail($id);

        if ($sale->sale_status !== 'booked') {
            return redirect()->back()->with('error', 'Only booked sales can be confirmed.');
        }

        DB::beginTransaction();
        try {
            // Update status to posted (which is the system-wide confirmed status)
            $sale->sale_status = 'posted';
            $sale->save();

            // 1. DEDUCT STOCK FROM WAREHOUSE
            $allowNegative = request()->boolean('allow_insufficient_stock') || request()->input('allow_insufficient_stock') == '1';
            $this->handleStockImpact($sale, 'out', $allowNegative);

            // 2. LEGACY LEDGER: Post Invoice First (Increases Balance)
            $this->updateLedger($sale);

            // 3. PROFESSIONAL LEDGER POSTING (ENTRY 1: THE INVOICE)
            $journalService = app(\App\Services\JournalEntryService::class);
            $balanceService = app(\App\Services\BalanceService::class);

            $custForVoucher = $sale->customer_relation ?? \App\Models\Customer::find($sale->customer_id);

            if ($custForVoucher) {
                $balanceService->createSaleVoucher(
                    $custForVoucher,
                    $sale->total_net,
                    $sale->invoice_no,
                    $sale->created_at->format('Y-m-d')
                );
            }

            // 4. AUTO RECEIPT (ENTRY 2: THE PAYMENT)
            $transactionService = app(\App\Services\TransactionService::class);
            $transactionService->createReceiptFromSale($sale);

            DB::commit();

            return redirect()->back()->with('success', 'Booking confirmed and converted to sale successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Booking Confirmation Error: '.$e->getMessage());
            return redirect()->back()->with('error', 'Failed to confirm booking: '.$e->getMessage());
        }
    }

    /**
     * Fetch all invoice series and generated number
     */
    public function fetchInvoiceSeries(Request $request)
    {
        $seriesList = \App\Models\InvoiceSeries::orderBy('prefix', 'asc')->get();
        $activePrefix = $request->prefix ?: ($seriesList->where('is_default', 1)->first()->prefix ?? ($seriesList->first()->prefix ?? 'INV'));
        $invoiceNo = \App\Models\InvoiceSeries::generateNextNo($activePrefix);

        return response()->json([
            'series' => $seriesList,
            'active_prefix' => strtoupper($activePrefix),
            'invoice_no' => $invoiceNo
        ]);
    }

    /**
     * Create or update invoice series prefix
     */
    public function storeInvoiceSeries(Request $request)
    {
        $request->validate([
            'prefix' => 'required|string|max:20',
            'next_number' => 'required|numeric|min:1',
            'padding' => 'nullable|numeric|min:1|max:10',
        ]);

        $prefix = strtoupper(trim($request->prefix));
        $padding = (int) ($request->padding ?: 4);
        $nextNum = (int) $request->next_number;

        $series = \App\Models\InvoiceSeries::updateOrCreate(
            ['prefix' => $prefix],
            [
                'next_number' => $nextNum,
                'padding' => $padding,
                'updated_at' => now()
            ]
        );

        $generatedNo = \App\Models\InvoiceSeries::generateNextNo($prefix);

        return response()->json([
            'success' => true,
            'message' => "Invoice Series {$prefix} saved successfully!",
            'series' => $series,
            'prefix' => $prefix,
            'invoice_no' => $generatedNo
        ]);
    }

    /**
     * AJAX endpoint to generate next invoice number for selected prefix
     */
    public function generateInvoiceNoAjax(Request $request)
    {
        $prefix = $request->prefix;
        $invoiceNo = \App\Models\InvoiceSeries::generateNextNo($prefix);
        return response()->json(['invoice_no' => $invoiceNo]);
    }

    /**
     * QuickBooks POS Desktop 12.0 style Sales History screen
     */
    public function salesHistory(Request $request)
    {
        $range = $request->get('range', 'last_30');
        $q = trim((string) $request->get('q', ''));

        $query = Sale::with(['customer_relation', 'items.product'])
            ->orderByDesc('id');

        $now = now();
        if ($range === 'this_week') {
            $query->where('created_at', '>=', $now->copy()->startOfWeek());
        } elseif ($range === 'this_month') {
            $query->where('created_at', '>=', $now->copy()->startOfMonth());
        } elseif ($range === 'last_30') {
            $query->where('created_at', '>=', $now->copy()->subDays(30));
        } elseif ($range === 'last_90') {
            $query->where('created_at', '>=', $now->copy()->subDays(90));
        } elseif ($range === 'ytd') {
            $query->where('created_at', '>=', $now->copy()->startOfYear());
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('invoice_no', 'like', "%{$q}%")
                    ->orWhere('id', 'like', "%{$q}%")
                    ->orWhere('manual_bill_no', 'like', "%{$q}%")
                    ->orWhereHas('customer_relation', function ($cq) use ($q) {
                        $cq->where('customer_name', 'like', "%{$q}%");
                    });
            });
        }

        $sales = $query->limit(500)->get();

        $historyRows = $sales->map(function ($s) {
            $items = $s->items ?? collect();
            $totalQty = $items->sum(fn($i) => abs((float) ($i->total_pieces ?? $i->qty ?? 0)));
            $isReturn = ($s->sale_status === 'returned' || (float) $s->total_net < 0);
            $statusLabel = match ($s->sale_status) {
                'returned' => 'Reversing',
                'draft' => 'Draft',
                'booked' => 'Booked',
                default => 'Regular',
            };
            $receiptType = $isReturn ? 'Return' : 'Sales';
            $customerName = $s->customer_relation->customer_name ?? ($s->walkin_name ?: 'Walk-in Customer');
            $cashierName = $s->creater->name ?? (\App\Models\User::find($s->creater_id)->name ?? 'Staff');

            $mappedItems = $items->map(function ($it) {
                $v = is_array($it->variant_data) ? $it->variant_data : (json_decode($it->variant_data ?? '{}', true) ?: []);
                return [
                    'item_no' => $it->item_code ?? ($v['serial_no'] ?? ($it->product->item_code ?? '-')),
                    'name' => $it->item_name ?? ($it->product->item_name ?? 'Item'),
                    'attribute' => $v['color'] ?? ($it->color ?: '-'),
                    'size' => $v['size'] ?? ($it->size ?: '-'),
                    'qty' => (float) ($it->total_pieces ?? $it->qty ?? 0),
                    'price' => (float) ($it->price ?? 0),
                    'total' => (float) ($it->total ?? 0),
                ];
            })->values();

            return [
                'id' => $s->id,
                'date' => $s->created_at ? $s->created_at->format('n/j/Y') : '-',
                'date_full' => $s->created_at ? $s->created_at->format('d-M-Y h:i A') : '-',
                'status' => $statusLabel,
                'receipt_type' => $receiptType,
                'receipt_no' => $s->invoice_no ?? ('#' . $s->id),
                'cashier' => $cashierName,
                'customer' => $customerName,
                'no_of_items' => $items->count(),
                'subtotal' => (float) ($s->total_gross ?? $s->total_net ?? 0),
                'discount' => (float) ($s->total_discount ?? 0),
                'total' => (float) ($s->total_net ?? 0),
                'total_qty' => $totalQty,
                'payment' => ucfirst((string) ($s->payment_method ?? 'Cash')),
                'invoice_url' => route('sales.invoice', $s->id),
                'return_url' => route('sale.return.index'),
                'items' => $mappedItems,
            ];
        })->values();

        return view('admin_panel.sale.sales_history', compact('historyRows', 'range', 'q'));
    }
}
