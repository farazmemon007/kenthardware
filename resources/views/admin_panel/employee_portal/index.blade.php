@extends('admin_panel.layout.app')

@section('content')
<style>
    .erp-mobile-portal {
        background: #f1f5f9;
        min-height: calc(100vh - 64px);
        padding: 14px 14px 86px 14px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .erp-portal-container {
        max-width: 1080px;
        margin: 0 auto;
    }

    /* Native App Hero Banner */
    .erp-hero-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #1d4ed8 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.18);
        position: relative;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .erp-hero-card::after {
        content: "";
        position: absolute;
        right: -35px;
        top: -35px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        pointer-events: none;
    }
    .erp-avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.18);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 800;
        color: #ffffff;
        flex-shrink: 0;
    }
    .erp-role-pill {
        background: rgba(59, 130, 246, 0.28);
        border: 1px solid rgba(147, 197, 253, 0.45);
        color: #e0f2fe;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .erp-clock-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 6px 11px;
        font-size: 11.5px;
        font-weight: 600;
        color: #e2e8f0;
        text-align: right;
    }

    /* Quick KPI Strip */
    .erp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
        gap: 10px;
        margin-bottom: 18px;
    }
    .erp-kpi-tile {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 13px 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: inherit;
        transition: transform 0.14s ease, box-shadow 0.14s ease;
    }
    .erp-kpi-tile:active {
        transform: scale(0.98);
    }
    .erp-kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .erp-kpi-val {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .erp-kpi-lbl {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    /* Section Header */
    .erp-section-title {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Module Cards */
    .erp-module-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }
    .erp-module-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }
    .erp-module-badge-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .erp-module-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .erp-module-sub {
        font-size: 12.5px;
        color: #64748b;
        margin: 2px 0 0 0;
    }

    /* Mini task rows inside Cycle Count card */
    .erp-task-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 8px;
        text-decoration: none;
        color: #0f172a;
    }
    .erp-task-item:last-child {
        margin-bottom: 0;
    }
    .erp-task-item:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    /* App Launcher Grid for additional ERP modules */
    .erp-app-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    @media (min-width: 768px) {
        .erp-app-grid {
            grid-template-columns: repeat(4, 1fr);
        }
        .erp-mobile-portal {
            padding: 22px 24px 40px 24px;
        }
    }
    .erp-app-tile {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 12px;
        text-decoration: none;
        color: #0f172a;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        transition: all 0.15s ease;
    }
    .erp-app-tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
        color: #0f172a;
    }
    .erp-app-tile-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .erp-app-tile-name {
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.25;
    }
    .erp-app-tile-desc {
        font-size: 11px;
        color: #64748b;
        line-height: 1.25;
    }
    .erp-btn-action {
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        padding: 9px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
</style>

<div class="erp-mobile-portal">
    <div class="erp-portal-container">

        {{-- 1. Native App Hero Header --}}
        <div class="erp-hero-card">
            <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                <div class="d-flex align-items-center gap-3">
                    <div class="erp-avatar-circle">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-white-50" style="font-size: 11.5px; font-weight: 600;">
                            {{ $companyName }} • Staff ERP App
                        </div>
                        <h4 class="mb-1 fw-bold text-white" style="font-size: 18px; letter-spacing: -0.2px;">
                            {{ $user->name }}
                        </h4>
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="erp-role-pill">
                                <i class="fas fa-shield-alt"></i> {{ $roleName }}
                            </span>
                            @if($employee && !empty($employee->employee_code))
                                <span class="erp-role-pill" style="background: rgba(255,255,255,0.14); border-color: rgba(255,255,255,0.28);">
                                    <i class="fas fa-id-badge"></i> {{ $employee->employee_code }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="erp-clock-chip d-none d-sm-block">
                    <div id="portalLiveTime" style="font-size: 14px; font-weight: 800; color: #ffffff;">{{ now()->format('h:i A') }}</div>
                    <div>{{ now()->format('D, d M Y') }}</div>
                </div>
            </div>
        </div>

        @if(!$hasAnyModule)
            {{-- Empty State when user has zero permissions --}}
            <div class="erp-module-card text-center py-5">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary" style="width: 64px; height: 64px; font-size: 26px;">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <h5 class="fw-bold text-dark mb-1">No Modules Assigned</h5>
                <p class="text-muted small mb-0">
                    Your account does not have any portal permissions enabled yet.<br>
                    Please contact your administrator to assign permissions to your role.
                </p>
            </div>
        @else

            {{-- 2. Quick KPI Strip (Permission-Gated) --}}
            <div class="erp-kpi-grid">
                @if($canCycleCount)
                    <a href="{{ route('cycle_count.index') }}" class="erp-kpi-tile">
                        <div class="erp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div>
                            <div class="erp-kpi-val">{{ $cycleStats['pending'] + $cycleStats['started'] }}</div>
                            <div class="erp-kpi-lbl">Active Counts</div>
                        </div>
                    </a>
                @endif

                @if($canVariantImages)
                    <a href="{{ route('employee.variant_images.index') }}" class="erp-kpi-tile">
                        <div class="erp-kpi-icon" style="background: #f5f3ff; color: #7c3aed;">
                            <i class="fas fa-images"></i>
                        </div>
                        <div>
                            <div class="erp-kpi-val">{{ $variantStats['missing_images'] }}</div>
                            <div class="erp-kpi-lbl">Missing Images</div>
                        </div>
                    </a>
                @endif

                @if($canAttendance)
                    <a href="{{ route('my-attendance') }}" class="erp-kpi-tile">
                        <div class="erp-kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div>
                            <div class="erp-kpi-val" style="font-size: 14px;">
                                @if($todayAttendance && !empty($todayAttendance->check_in))
                                    {{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}
                                @else
                                    Not Marked
                                @endif
                            </div>
                            <div class="erp-kpi-lbl">Today Check-In</div>
                        </div>
                    </a>
                @endif
            </div>

            {{-- 3. Primary Workspace Modules --}}
            <div class="erp-section-title">
                <span>My Workspace</span>
                <span class="text-primary" style="font-size: 11px; font-weight: 700;">Permission Controlled</span>
            </div>

            {{-- 3A. Cycle Counts & Physical Audit --}}
            @if($canCycleCount)
                <div class="erp-module-card">
                    <div class="erp-module-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="erp-module-badge-icon" style="background: #eff6ff; color: #2563eb;">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <div>
                                <h5 class="erp-module-title">Cycle Counts &amp; Physical Audit</h5>
                                <p class="erp-module-sub">
                                    Pending: <strong>{{ $cycleStats['pending'] }}</strong> •
                                    In Progress: <strong>{{ $cycleStats['started'] }}</strong> •
                                    Submitted: <strong>{{ $cycleStats['submitted'] }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($recentCounts->isNotEmpty())
                        <div class="mb-3">
                            @foreach($recentCounts as $cc)
                                @php
                                    $statusBadge = match($cc->status) {
                                        'started' => 'bg-primary text-white',
                                        'recount_requested' => 'bg-danger text-white',
                                        'submitted' => 'bg-warning text-dark',
                                        default => 'bg-secondary-subtle text-dark border',
                                    };
                                    $locLabel = $cc->location->code ?? $cc->location->name ?? ('Count #' . $cc->id);
                                    $whLabel = $cc->warehouse->warehouse_name ?? '';
                                    $targetUrl = ($cc->status === 'submitted' && $canCycleCountApprove)
                                        ? route('cycle_count.approve_screen', $cc->id)
                                        : route('cycle_count.sheet', $cc->id);
                                @endphp
                                <a href="{{ $targetUrl }}" class="erp-task-item">
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-truncate" style="font-size: 13.5px;">
                                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                            {{ $locLabel }}
                                            @if($whLabel)
                                                <span class="text-muted fw-normal">• {{ $whLabel }}</span>
                                            @endif
                                        </div>
                                        <div class="text-muted" style="font-size: 11.5px;">
                                            Date: {{ $cc->count_date ? \Carbon\Carbon::parse($cc->count_date)->format('d M Y') : '-' }}
                                        </div>
                                    </div>
                                    <span class="badge {{ $statusBadge }}" style="font-size: 11px; padding: 5px 9px; border-radius: 8px;">
                                        {{ ucfirst(str_replace('_', ' ', $cc->status)) }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('cycle_count.index') }}" class="btn btn-primary erp-btn-action flex-grow-1">
                            <i class="fas fa-list-check"></i> Open All Counts
                        </a>
                        @if($canCycleCountCreate)
                            <a href="{{ route('cycle_count.create') }}" class="btn btn-outline-primary erp-btn-action">
                                <i class="fas fa-plus"></i> Assign
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- 3B. Variant Images Manager --}}
            @if($canVariantImages)
                <div class="erp-module-card">
                    <div class="erp-module-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="erp-module-badge-icon" style="background: #f5f3ff; color: #7c3aed;">
                                <i class="fas fa-images"></i>
                            </div>
                            <div>
                                <h5 class="erp-module-title">Variant Images Manager</h5>
                                <p class="erp-module-sub">
                                    Products: <strong>{{ $variantStats['total_products'] }}</strong> •
                                    Variants: <strong>{{ $variantStats['total_variants'] }}</strong> •
                                    Missing: <strong class="text-danger">{{ $variantStats['missing_images'] }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('employee.variant_images.index') }}" class="btn text-white erp-btn-action flex-grow-1" style="background: #7c3aed; border-color: #7c3aed;">
                            <i class="fas fa-camera"></i> Upload &amp; Manage Variant Images
                        </a>
                    </div>
                </div>
            @endif

            {{-- 3C. My Attendance & Leaves --}}
            @if($canAttendance)
                <div class="erp-module-card">
                    <div class="erp-module-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="erp-module-badge-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="fas fa-user-clock"></i>
                            </div>
                            <div>
                                <h5 class="erp-module-title">My Attendance &amp; Leaves</h5>
                                <p class="erp-module-sub">
                                    @if($todayAttendance && !empty($todayAttendance->check_in))
                                        Checked in at <strong>{{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}</strong>
                                        @if(!empty($todayAttendance->check_out))
                                            • Out: <strong>{{ \Carbon\Carbon::parse($todayAttendance->check_out)->format('h:i A') }}</strong>
                                        @endif
                                    @else
                                        View daily attendance logs &amp; leave history
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('my-attendance') }}" class="btn btn-success erp-btn-action w-100">
                        <i class="fas fa-calendar-check"></i> Open My Attendance
                    </a>
                </div>
            @endif

            {{-- 4. Additional Permitted ERP Modules --}}
            @php
                $hasExtendedErp = $canPos || $canProducts || $canWarehouseStock || $canStockTransfer || $canStockAdjust || $canPurchases;
            @endphp
            @if($hasExtendedErp)
                <div class="erp-section-title mt-3">
                    <span>ERP Operations</span>
                </div>
                <div class="erp-app-grid">
                    @if($canPos)
                        <a href="{{ route('pos.index') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #eff6ff; color: #2563eb;">
                                <i class="fas fa-cash-register"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">POS &amp; Sales</div>
                                <div class="erp-app-tile-desc">Create quick sale invoices</div>
                            </div>
                        </a>
                    @endif

                    @if($canProducts)
                        <a href="{{ route('product') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #f0f9ff; color: #0284c7;">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">Products Catalog</div>
                                <div class="erp-app-tile-desc">View items &amp; pricing</div>
                            </div>
                        </a>
                    @endif

                    @if($canWarehouseStock)
                        <a href="{{ url('warehouse_stocks') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #fef3c7; color: #d97706;">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">Warehouse Stock</div>
                                <div class="erp-app-tile-desc">Check rack &amp; stock levels</div>
                            </div>
                        </a>
                    @endif

                    @if($canStockTransfer)
                        <a href="{{ url('stock_transfers') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #ecfeff; color: #0891b2;">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">Stock Transfer</div>
                                <div class="erp-app-tile-desc">Move stock between locations</div>
                            </div>
                        </a>
                    @endif

                    @if($canStockAdjust)
                        <a href="{{ route('stock_adjustments.index') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #fef2f2; color: #dc2626;">
                                <i class="fas fa-sliders-h"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">Stock Adjustment</div>
                                <div class="erp-app-tile-desc">Adjust inventory variances</div>
                            </div>
                        </a>
                    @endif

                    @if($canPurchases)
                        <a href="{{ route('Purchase.home') }}" class="erp-app-tile">
                            <div class="erp-app-tile-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div>
                                <div class="erp-app-tile-name">Purchases</div>
                                <div class="erp-app-tile-desc">View supplier purchases</div>
                            </div>
                        </a>
                    @endif
                </div>
            @endif

        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const clockEl = document.getElementById('portalLiveTime');
        if (clockEl) {
            setInterval(function() {
                const now = new Date();
                clockEl.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }, 30000);
        }
    });
</script>
@endsection
