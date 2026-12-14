<?php

namespace App\Http\Controllers;

use App\Models\CycleCount;
use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EmployeePortalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Unified Staff / Employee Mobile ERP Portal.
     * Shows only the modules and actions the authenticated user has permission to access.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->isSuperAdmin() || $user->usertype === 'admin';

        // Core portal module permissions
        $canCycleCount = $isAdmin || $user->can('cycle_count.view');
        $canCycleCountCreate = $isAdmin || $user->can('cycle_count.create');
        $canCycleCountApprove = $isAdmin || $user->can('cycle_count.edit');
        $canVariantImages = $isAdmin || $user->canAny(['variant_images.view', 'variant_images.edit', 'products.edit']);
        $canAttendance = $isAdmin || $user->canAny(['my_attendance.view', 'hr.attendance.view']);

        // Extended ERP module permissions
        $canPos = $isAdmin || $user->canAny(['sales.create', 'sales.view']);
        $canProducts = $isAdmin || $user->can('products.view');
        $canWarehouseStock = $isAdmin || $user->can('warehouse.stock.view');
        $canStockTransfer = $isAdmin || $user->can('stock.transfer.view');
        $canStockAdjust = $isAdmin || $user->canAny(['stock.adjust.view', 'stock.adjust.create']);
        $canPurchases = $isAdmin || $user->can('purchases.view');

        // 1. Cycle Count Summary (only if permitted)
        $cycleStats = [
            'pending' => 0,
            'started' => 0,
            'submitted' => 0,
            'approved' => 0,
            'total' => 0,
        ];
        $recentCounts = collect();

        if ($canCycleCount) {
            $baseQuery = CycleCount::query();
            if (!$isAdmin) {
                $baseQuery->where('assigned_to', $user->id);
            }

            $agg = (clone $baseQuery)->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('pending', 'recount_requested') THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'started' THEN 1 ELSE 0 END) as started,
                SUM(CASE WHEN status = 'submitted' THEN 1 ELSE 0 END) as submitted,
                SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved
            ")->first();

            $cycleStats = [
                'pending' => (int) ($agg->pending ?? 0),
                'started' => (int) ($agg->started ?? 0),
                'submitted' => (int) ($agg->submitted ?? 0),
                'approved' => (int) ($agg->approved ?? 0),
                'total' => (int) ($agg->total ?? 0),
            ];

            $recentCounts = (clone $baseQuery)
                ->with(['location', 'warehouse'])
                ->whereIn('status', ['pending', 'started', 'recount_requested', 'submitted'])
                ->orderByRaw("FIELD(status, 'started', 'recount_requested', 'pending', 'submitted')")
                ->orderBy('count_date', 'desc')
                ->limit(4)
                ->get();
        }

        // 2. Variant Images Summary (only if permitted)
        $variantStats = [
            'total_products' => 0,
            'total_variants' => 0,
            'missing_images' => 0,
        ];

        if ($canVariantImages) {
            $productsWithVariants = Product::where('is_active', true)
                ->whereNotNull('color')
                ->where('color', '!=', '')
                ->select('id', 'color')
                ->get();

            foreach ($productsWithVariants as $prod) {
                $decoded = is_string($prod->color) ? json_decode($prod->color, true) : $prod->color;
                if (!is_array($decoded) || empty($decoded) || !isset($decoded[0]['name'])) {
                    continue;
                }
                $variantStats['total_products']++;
                foreach ($decoded as $v) {
                    if (isset($v['is_active']) && ($v['is_active'] === false || $v['is_active'] === 0 || $v['is_active'] === '0')) {
                        continue;
                    }
                    $variantStats['total_variants']++;
                    if (empty($v['image'])) {
                        $variantStats['missing_images']++;
                    }
                }
            }
        }

        // 3. Today's Attendance Summary (only if permitted)
        $todayAttendance = null;
        $employee = $user->employee;
        if ($canAttendance && $employee && Schema::hasTable('hr_attendances')) {
            $todayAttendance = DB::table('hr_attendances')
                ->where('employee_id', $employee->id)
                ->whereDate('date', Carbon::today())
                ->first();
        }

        $companyName = Setting::get('company_name', 'Kent Hardware');
        $roleName = $user->isSuperAdmin()
            ? 'Super Admin'
            : ($user->roles->first()->name ?? ucfirst($user->usertype ?? 'Staff'));

        $hasAnyModule = $canCycleCount || $canVariantImages || $canAttendance
            || $canPos || $canProducts || $canWarehouseStock
            || $canStockTransfer || $canStockAdjust || $canPurchases;

        return view('admin_panel.employee_portal.index', compact(
            'user',
            'isAdmin',
            'employee',
            'companyName',
            'roleName',
            'canCycleCount',
            'canCycleCountCreate',
            'canCycleCountApprove',
            'canVariantImages',
            'canAttendance',
            'canPos',
            'canProducts',
            'canWarehouseStock',
            'canStockTransfer',
            'canStockAdjust',
            'canPurchases',
            'cycleStats',
            'recentCounts',
            'variantStats',
            'todayAttendance',
            'hasAnyModule'
        ));
    }
}
