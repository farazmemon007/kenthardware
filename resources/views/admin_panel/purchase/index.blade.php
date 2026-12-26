@extends('admin_panel.layout.app')

@section('content')
    <style>
        /* Premium ERP Card & Container Styling */
        .premium-card {
            border: 2px solid #cbd5e1 !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
            background-color: #ffffff;
            margin-top: 10px;
        }
        
        /* Clean & Bold Filter Panel */
        .filter-panel {
            background-color: #f8fafc !important;
            border: 2px dashed #94a3b8 !important;
            border-radius: 10px !important;
            padding: 18px !important;
        }
        
        .filter-panel label {
            font-size: 12px;
            font-weight: 700 !important;
            color: #475569 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .filter-panel .form-control,
        .filter-panel .form-select {
            border: 2px solid #cbd5e1 !important;
            border-radius: 6px !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            transition: all 0.2s ease-in-out;
            height: 38px !important;
        }
        
        .filter-panel .form-control:focus,
        .filter-panel .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        }
        
        /* Elegant & Bold Buttons */
        .btn-premium-primary {
            background-color: #2563eb !important;
            border: 2px solid #1d4ed8 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            height: 38px !important;
            padding: 0 16px !important;
            transition: all 0.2s;
        }
        .btn-premium-primary:hover {
            background-color: #1d4ed8 !important;
            transform: translateY(-1px);
        }
        
        .btn-premium-secondary {
            background-color: #ffffff !important;
            border: 2px solid #cbd5e1 !important;
            color: #475569 !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
            height: 38px !important;
            padding: 0 16px !important;
            transition: all 0.2s;
        }
        .btn-premium-secondary:hover {
            background-color: #f1f5f9 !important;
            border-color: #94a3b8 !important;
            color: #1e293b !important;
        }

        /* Compact Button Styling for Action List */
        .btn-xs {
            padding: 4px 8px !important;
            font-size: 11px !important;
            border-radius: 4px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            margin: 2px !important;
        }
        .btn-xs i {
            font-size: 10px !important;
        }
        .btn-xs:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.08) !important;
        }

        /* Premium Action Dropdown Button */
        .btn-premium-action {
            background-color: #f8fafc !important;
            border: 2px solid #cbd5e1 !important;
            color: #475569 !important;
            font-weight: 700 !important;
            border-radius: 6px !important;
            height: 32px !important;
            padding: 0 12px !important;
            font-size: 11px !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease-in-out !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05) !important;
        }
        .btn-premium-action:hover, 
        .btn-premium-action:focus, 
        .btn-premium-action[aria-expanded="true"] {
            background-color: #f1f5f9 !important;
            border-color: #94a3b8 !important;
            color: #1e293b !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.08) !important;
        }
        .btn-premium-action::after {
            margin-left: 6px !important;
            vertical-align: middle !important;
        }

        /* Premium Dropdown Menu Customizations */
        .dropdown-menu {
            border: 2px solid #e2e8f0 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            padding: 6px 0 !important;
            z-index: 1050 !important;
        }
        .dropdown-item {
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            padding: 8px 16px !important;
            transition: all 0.15s ease-in-out !important;
        }
        .dropdown-item:hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }
        .dropdown-divider {
            border-top: 2px solid #e2e8f0 !important;
            margin: 6px 0 !important;
        }

        /* Premium Bold Table Styling */
        .premium-table {
            border: 2px solid #475569 !important; /* Bold outer border */
            border-radius: 8px !important;
            overflow: visible !important;
        }
        
        .premium-table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            border-bottom: 3px solid #475569 !important; /* Thick bottom border under headers */
            border-right: 2px solid #cbd5e1 !important;
            padding: 12px 10px !important;
        }
        
        .premium-table thead th:last-child {
            border-right: none !important;
        }
        
        .premium-table tbody td {
            border: 2px solid #e2e8f0 !important; /* Bold borders between all cells */
            padding: 12px 10px !important;
            font-size: 13px !important;
            color: #334155 !important;
            background-color: #ffffff;
        }
        
        .premium-table tbody tr:hover td {
            background-color: #f8fafc !important; /* Elegant row hover background */
        }
        
        /* Table Responsive border fix + Sale List style + Action menu never clipped */
        .table-responsive,
        .card,
        .card-body,
        .dataTables_wrapper {
            overflow: visible !important;
        }
        .table-responsive {
            border-radius: 8px !important;
        }
        #purchase-table {
            width: 100% !important;
            table-layout: auto !important;
            font-size: 13px !important;
        }
        #purchase-table thead th {
            padding: 8px 7px !important;
            font-size: 11.5px !important;
            white-space: nowrap !important;
            background: #eff6ff !important;
            color: #1e3a8a !important;
            border-bottom: 2px solid #93c5fd !important;
        }
        #purchase-table tbody td {
            padding: 7px 7px !important;
            font-size: 13px !important;
            white-space: nowrap !important;
        }
        #purchase-table tbody tr:nth-child(even) {
            background: #f8fafc !important;
        }
        #purchase-table tbody tr:hover {
            background: #eff6ff !important;
        }
        #purchase-table .dropdown-menu {
            z-index: 9999 !important;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15) !important;
            border-radius: 8px !important;
        }

        /* Custom styled controls for inline Bulk Discount Card */
        .btn-circle-custom {
            width: 32px !important;
            height: 32px !important;
            border-radius: 50% !important;
            border: 1px solid #cbd5e1 !important;
            color: #475569 !important;
            background-color: transparent !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s;
        }
        .btn-circle-custom:hover {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
        }

        /* Mobile Breakpoints (< 768px) */
        @media (max-width: 768px) {
            .purch-hdr-actions {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                width: 100%;
            }
            .purch-hdr-actions .btn {
                width: 100%;
                justify-content: center;
                height: 38px;
                font-size: 0.8rem;
            }
            .purch-status-pills {
                display: flex !important;
                gap: 6px;
                overflow-x: auto;
                padding-bottom: 6px;
                -webkit-overflow-scrolling: touch;
            }
            .purch-status-pills .btn {
                flex: 0 0 auto;
                white-space: nowrap;
            }
            .table-responsive {
                display: none !important;
            }
        }
        @media (min-width: 769px) {
            .purch-hdr-actions {
                display: flex;
                gap: 8px;
            }
            .purch-status-pills {
                display: flex;
                gap: 8px;
            }
        }
        /* ===== Sale-List look-alike ===== */
        .main-content .container-fluid.py-4 { padding-top: 8px !important; padding-left: 8px !important; padding-right: 8px !important; }
        .pl-hdr { display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;
            background: linear-gradient(90deg,#0f2a4a 0%,#1e3a5f 100%); color:#fff; padding:8px 14px; border-radius:6px 6px 0 0; }
        .pl-hdr-title { font-size:20px; font-weight:700; display:flex; align-items:center; gap:10px; }
        .pl-hdr-title i { color:#60a5fa; }
        .pl-hdr-title span { font-size:14px; font-weight:500; color:#93c5fd; letter-spacing:1px; }
        .pl-hdr-actions { display:flex; gap:6px; flex-wrap:wrap; }
        .pl-hbtn { display:inline-flex; align-items:center; gap:6px; padding:6px 16px; border-radius:6px; font-weight:700; font-size:15px; color:#fff !important; text-decoration:none; border:1px solid rgba(0,0,0,.2); }
        .pl-hbtn-red { background: linear-gradient(180deg,#ef4444,#dc2626); }
        .pl-hbtn-blue { background: linear-gradient(180deg,#3b82f6,#2563eb); }
        .pl-hbtn-green { background: linear-gradient(180deg,#22c55e,#16a34a); }
        .pl-toolbar { display:flex; flex-wrap:nowrap; align-items:center; justify-content:space-between; gap:6px; background:#eef2f7; padding:5px 8px; border:1px solid #d6dee8; border-top:0; overflow-x:auto; }
        .pl-pills { display:flex; gap:4px; flex-wrap:nowrap; align-items:center; background:transparent; padding:0; border:0; flex-shrink:0; }
        .pl-pill { display:inline-flex; align-items:center; gap:4px; height:28px; padding:0 9px; background:#fff; border:1px solid #cbd5e1; border-radius:999px; color:#0f172a !important; font-weight:700; font-size:12px; text-decoration:none; white-space:nowrap; }
        .pl-pill.active { border:2px solid #0f172a; }
        .premium-card { border-radius:0 0 6px 6px !important; border:1px solid #d6dee8 !important; border-top:0 !important; box-shadow:none !important; }
        .pl-filter-form { display:flex; flex-wrap:nowrap; align-items:center; gap:4px; margin:0; flex-shrink:0; }
        .pl-filter-form .form-control, .pl-filter-form .form-select { height:30px !important; padding:0 6px !important; border-radius:6px !important; font-size:12px !important; border:1px solid #cbd5e1 !important; width:auto !important; }
        .pl-filter-form #quick_filter { width:108px !important; }
        .pl-filter-form #filter_from_date, .pl-filter-form #filter_to_date { width:95px !important; }
        .pl-filter-form #filter_bill_no { width:76px !important; }
        .pl-filter-form #filter_vendor_id { width:115px !important; }
        .pl-filter-form #btnSearch { background:#1d4ed8 !important; border:1px solid #1e40af !important; color:#fff !important; border-radius:6px !important; height:30px; padding:0 10px; font-size:12px; font-weight:600; white-space:nowrap; display:inline-flex; align-items:center; gap:4px; }
        .pl-filter-form #btnReset { background:#fff !important; border:1px solid #94a3b8 !important; color:#0f172a !important; border-radius:6px !important; height:30px; padding:0 9px; font-size:12px; font-weight:600; white-space:nowrap; display:inline-flex; align-items:center; gap:4px; }
        @media (max-width: 1199px) {
            .pl-toolbar, .pl-pills, .pl-filter-form { flex-wrap:wrap; }
        }
        .table-responsive { padding: 0 10px 10px 10px !important; }
        #purchase-table thead th { background:#fff !important; color:#0f172a !important; font-weight:800 !important; font-size:14px !important; border-bottom:2px solid #cbd5e1 !important; border-top:0 !important; padding:10px 10px !important; }
        #purchase-table tbody td { font-size:15px !important; padding:12px 10px !important; border-bottom:1px solid #e2e8f0 !important; }
        #purchase-table tbody tr:nth-child(even) { background:#fff !important; }
        #purchase-table tbody tr:hover { background:#e0ecfb !important; }
    </style>

    <div class="main-content">
        <div class="main-content-inner">
            <div class="container-fluid py-4">

                @php $pStatus = request('status') ?: 'all'; @endphp
                {{-- Sale-List style dark header bar --}}
                <div class="pl-hdr">
                    <div class="pl-hdr-title"><i class="fas fa-file-invoice"></i> Purchase Management <span>/ INVOICES</span></div>
                    <div class="pl-hdr-actions">
                        <a class="pl-hbtn pl-hbtn-red" href="{{ route('purchase.return.index') }}"><i class="fas fa-undo"></i> Returns</a>
                        @can('purchases.create')
                            <a class="pl-hbtn pl-hbtn-green" href="{{ route('add_purchase') }}"><i class="fas fa-plus"></i> + Add Purchase</a>
                        @endcan
                    </div>
                </div>

                {{-- Combined Status Pills + Filter Toolbar (Single Row) --}}
                <div class="pl-toolbar">
                    <div class="pl-pills">
                        <a href="{{ route('Purchase.home', ['status' => 'all']) }}" class="pl-pill {{ $pStatus == 'all' ? 'active' : '' }}">All</a>
                        <a href="{{ route('Purchase.home', ['status' => 'approved']) }}" class="pl-pill {{ $pStatus == 'approved' ? 'active' : '' }}"><i class="fas fa-check-circle" style="color:#10b981"></i> Approved</a>
                        <a href="{{ route('Purchase.home', ['status' => 'draft']) }}" class="pl-pill {{ $pStatus == 'draft' ? 'active' : '' }}"><i class="fas fa-pencil-alt" style="color:#eab308"></i> Draft</a>
                        <a href="{{ route('Purchase.home', ['status' => 'Returned']) }}" class="pl-pill {{ $pStatus == 'Returned' ? 'active' : '' }}"><i class="fas fa-undo" style="color:#ef4444"></i> Returned</a>
                    </div>

                    <form id="filterForm" class="pl-filter-form" autocomplete="off">
                        <select id="quick_filter" class="form-select">
                            <option value="custom">Custom Range</option>
                            <option value="daily">Daily (Today)</option>
                            <option value="weekly">Weekly (This Week)</option>
                            <option value="monthly">Monthly (This Month)</option>
                            <option value="yearly">Yearly (This Year)</option>
                        </select>
                        <input type="text" class="form-control datepicker-custom bg-white" name="from_date" id="filter_from_date" placeholder="From Date">
                        <input type="text" class="form-control datepicker-custom bg-white" name="to_date" id="filter_to_date" placeholder="To Date">
                        <input type="text" class="form-control" name="bill_no" id="filter_bill_no" placeholder="PUR-...">
                        <select class="form-select" name="vendor_id" id="filter_vendor_id">
                            <option value="">All Vendors</option>
                            @foreach ($vendors as $v)
                                <option value="{{ $v->id }}">{{ $v->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-premium-secondary" id="btnReset">
                            <i class="fas fa-undo"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-premium-primary" id="btnSearch">
                            <i class="fas fa-search"></i>Search
                        </button>
                    </form>
                </div>

                <div class="card premium-card">
                    <div class="card-body p-0">
                        @if (session('success'))
                            <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mb-4">
                                <i class="fas fa-check-circle"></i>
                                <span>{{ session('success') }}</span>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table id="purchase-table" class="table table-hover align-middle datanew premium-table" style="width:100%">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 ps-3 rounded-start text-secondary fw-semibold text-uppercase small" style="width: 40px; vertical-align: middle;">
                                            <input type="checkbox" id="selectAllPurchases" style="cursor: pointer; width: 16px; height: 16px; margin: 0 auto !important;">
                                        </th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Bill#</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Date</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Invoice No</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Status</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Vendor</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small">Location</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small text-end">Inline Disc</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small text-end">Add. Disc</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small text-end">Net Amount</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small text-end">Paid</th>
                                        <th class="py-3 text-secondary fw-semibold text-uppercase small text-end">Due</th>
                                        <th class="py-3 pe-3 rounded-end text-secondary fw-semibold text-uppercase small text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="purchaseTableBody">
                                    @include('admin_panel.purchase.partials.purchase_table_body')
                                </tbody>
                            </table>
                        </div>

                        <!-- Bulk Discount Card (Sticky/Floating action bar below table) -->
                        <div id="bulk-discount-bar" class="d-none card mt-4 shadow-lg border-2" style="border: 2px solid #2563eb !important; border-radius: 14px; background-color: #ffffff; position: sticky; bottom: 20px; z-index: 1040; box-shadow: 0 10px 35px rgba(37, 99, 235, 0.18) !important;">
                            <div class="card-body p-3 p-md-4">
                                <div class="d-flex flex-column">
                                    <!-- Header Row -->
                                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                        <div class="d-flex align-items-center gap-2" style="color: #2563eb; font-size: 16px; font-weight: 700;">
                                            <i class="fas fa-tag me-1"></i>
                                            <span>Additional Discount for <span id="selected-purchases-count-text" class="badge bg-primary text-white rounded-pill px-2">0</span> Selected Purchases</span>
                                        </div>
                                        <button type="button" id="btn-minimize-bulk-bar" class="btn btn-sm btn-outline-secondary rounded-circle py-0 px-2" title="Close" style="width: 28px; height: 28px; line-height: 1;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Discount Type Toggle & Input -->
                                    <div class="row g-3 align-items-end mb-3">
                                        <div class="col-md-4 col-12">
                                            <label class="form-label mb-1 text-secondary font-weight-bold fw-bold small">DISCOUNT TYPE</label>
                                            <div class="btn-group w-100" role="group">
                                                <button type="button" class="btn btn-sm btn-primary fw-bold btn-discount-type active" data-type="percentage">
                                                    <i class="fas fa-percent me-1"></i> Percentage (%)
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold btn-discount-type" data-type="fixed">
                                                    <i class="fas fa-money-bill-wave me-1"></i> Fixed (Rs.)
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-12">
                                            <label class="form-label mb-1 text-secondary font-weight-bold fw-bold small" id="bulk-discount-label">DISCOUNT PERCENTAGE (%)</label>
                                            <div class="input-group">
                                                <input type="number" id="bulk-discount-input" min="0" max="100" step="0.1" class="form-control" placeholder="Enter discount percentage (e.g. 5 for 5%)" style="border: 2px solid #cbd5e1 !important; border-radius: 8px 0 0 8px !important; height: 40px; font-size: 14px; font-weight: 600;">
                                                <span class="input-group-text fw-bold text-primary bg-light" id="bulk-discount-addon" style="border: 2px solid #cbd5e1; border-left: none; border-radius: 0 8px 8px 0 !important; padding: 0 16px;">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Footer Actions -->
                                    <div class="d-flex flex-wrap align-items-center justify-content-between pt-2 border-top gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" id="btn-save-bulk-discount" class="btn btn-premium-primary px-4 py-2 d-flex align-items-center" style="height: 38px; font-weight: 700; border-radius: 8px;">
                                                <i class="fas fa-check me-2 mr-2"></i> Apply Additional Discount
                                            </button>
                                            <button type="button" id="btn-cancel-bulk-discount" class="btn btn-premium-secondary px-3 py-2" style="height: 38px; font-weight: 600; border-radius: 8px;">
                                                Deselect All
                                            </button>
                                        </div>
                                        <div class="text-muted small fw-semibold">
                                            <span id="selected-ratio-text">0 of 0</span> purchases selected
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Purchase Put-Away (Set Variant Locations) Modal --}}
    <style>
        .pa-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.58);
            z-index: 3200;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .pa-backdrop.open { display: flex; }
        .pa-modal {
            width: 100%;
            max-width: 980px;
            max-height: 90vh;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .pa-head {
            padding: 16px 20px;
            background: linear-gradient(135deg, #1b4273 0%, #123055 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .pa-title { font-size: 1.08rem; font-weight: 800; margin: 0; }
        .pa-meta { font-size: 0.82rem; color: #cbd5e1; margin-top: 2px; }
        .pa-close {
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.28);
            color: #ffffff;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            font-size: 1.3rem;
            line-height: 1;
            cursor: pointer;
        }
        .pa-bulk-bar {
            padding: 11px 20px;
            background: #f1f5f9;
            border-bottom: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .pa-body {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 0;
        }
        .pa-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
        }
        .pa-table thead th {
            background: #f8fafc;
            color: #334155;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 11px 14px;
            border-bottom: 2px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 5;
        }
        .pa-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            font-size: 0.88rem;
        }
        .pa-loc-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .pa-loc-badge.rack { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
        .pa-loc-badge.shelf { background: #f5f3ff; border: 1px solid #ddd6fe; color: #6d28d9; }
        .pa-loc-badge.legacy { background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; }
        .pa-loc-badge.none { background: #fffbeb; border: 1px solid #fcd34d; color: #b45309; }
        .pa-foot {
            padding: 13px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }
        .pa-select {
            height: 35px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 4px 8px;
            font-size: 0.83rem;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .pa-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.16);
        }
    </style>

    <div class="pa-backdrop" id="purchasePutawayModal" aria-hidden="true">
        <div class="pa-modal">
            <div class="pa-head">
                <div>
                    <h5 class="pa-title"><i class="fas fa-map-pin me-2"></i>Set Variant Locations (Put-Away)</h5>
                    <div class="pa-meta" id="paPurchaseMeta">Loading purchase details...</div>
                </div>
                <button type="button" class="pa-close" id="paCloseBtn" onclick="closePurchasePutawayModal()" aria-label="Close">&times;</button>
            </div>
            <div class="pa-bulk-bar">
                <div class="fw-bold small text-dark"><i class="fas fa-bolt text-primary me-1"></i> Apply Same Rack / Shelf to All Items:</div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <select id="paBulkSelect" class="pa-select" style="min-width: 240px;"></select>
                    <button type="button" class="btn btn-sm btn-primary fw-bold px-3" id="paApplyAllBtn" style="height:35px; border-radius:8px;">
                        Apply to All
                    </button>
                </div>
            </div>
            <div class="pa-body">
                <table class="pa-table">
                    <thead>
                        <tr>
                            <th style="width:130px;">Item #</th>
                            <th>Product &amp; Variant</th>
                            <th style="width:90px; text-align:right;">Qty</th>
                            <th style="width:220px;">Current Location</th>
                            <th style="width:260px;">Assign Rack / Shelf</th>
                        </tr>
                    </thead>
                    <tbody id="paItemsBody">
                        <tr>
                            <td colspan="5" style="text-align:center; padding:32px; color:#64748b;">
                                <i class="fas fa-spinner fa-spin me-1"></i> Loading items...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="pa-foot">
                <button type="button" class="btn btn-outline-secondary fw-semibold px-4" onclick="closePurchasePutawayModal()" style="border-radius:8px;">Close</button>
                <button type="button" class="btn btn-success fw-bold px-4" id="paSaveAllBtn" style="border-radius:8px;">
                    <i class="fas fa-save me-1"></i> Save All Locations
                </button>
            </div>
        </div>
    </div>

    <script>
    (function() {
        'use strict';

        var CSRF_TOKEN = @json(csrf_token());
        var PUTAWAY_BASE = @json(url('purchase'));
        var activePurchaseId = null;
        var paItems = [];
        var paLocations = [];

        function esc(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function buildLocOptions(selectedId, placeholder) {
            var racks = paLocations.filter(function(l) { return l.type === 'warehouse_rack'; });
            var shelves = paLocations.filter(function(l) { return l.type === 'shop_shelf'; });
            var html = '<option value="">' + esc(placeholder || '-- Select Rack / Shelf --') + '</option>';
            if (racks.length) {
                html += '<optgroup label="Warehouse Racks">';
                racks.forEach(function(l) {
                    var sel = String(selectedId || '') === String(l.id) ? 'selected' : '';
                    html += '<option value="' + l.id + '" ' + sel + '>' + esc(l.full_display_name) + '</option>';
                });
                html += '</optgroup>';
            }
            if (shelves.length) {
                html += '<optgroup label="Shop Shelves">';
                shelves.forEach(function(l) {
                    var sel = String(selectedId || '') === String(l.id) ? 'selected' : '';
                    html += '<option value="' + l.id + '" ' + sel + '>' + esc(l.full_display_name) + '</option>';
                });
                html += '</optgroup>';
            }
            return html;
        }

        function renderBadge(item) {
            if (!item.location_label) {
                return '<span class="pa-loc-badge none"><i class="fas fa-exclamation-circle"></i> Unassigned</span>';
            }
            var cls = item.location_type === 'warehouse_rack' ? 'rack' : (item.location_type === 'shop_shelf' ? 'shelf' : 'legacy');
            var icon = item.location_type === 'warehouse_rack' ? 'fa-warehouse' : (item.location_type === 'shop_shelf' ? 'fa-store' : 'fa-map-pin');
            return '<span class="pa-loc-badge ' + cls + '"><i class="fas ' + icon + '"></i> ' + esc(item.location_label) + '</span>';
        }

        function notify(type, title, text) {
            if (window.Swal && typeof window.Swal.fire === 'function') {
                return window.Swal.fire({ icon: type, title: title, text: text });
            }
            alert((title ? title + '\n' : '') + (text || ''));
        }

        window.closePurchasePutawayModal = function() {
            var modal = document.getElementById('purchasePutawayModal');
            if (!modal) return;
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        };

        window.openPurchasePutawayModal = function(purchaseId) {
            activePurchaseId = purchaseId;
            var modal = document.getElementById('purchasePutawayModal');
            var metaEl = document.getElementById('paPurchaseMeta');
            var bodyEl = document.getElementById('paItemsBody');
            var bulkSel = document.getElementById('paBulkSelect');

            metaEl.textContent = 'Loading purchase #' + purchaseId + '...';
            bodyEl.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:32px; color:#64748b;"><i class="fas fa-spinner fa-spin me-1"></i> Loading items...</td></tr>';
            bulkSel.innerHTML = '<option value="">Loading...</option>';
            modal.classList.add('open');
            modal.removeAttribute('aria-hidden');

            fetch(PUTAWAY_BASE + '/' + purchaseId + '/putaway-items', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var p = data.purchase || {};
                paItems = Array.isArray(data.items) ? data.items : [];
                paLocations = Array.isArray(data.locations) ? data.locations : [];

                metaEl.textContent = (p.invoice_no || ('#' + purchaseId)) + '  •  ' + (p.vendor_name || 'N/A') + '  •  ' + (p.purchase_date || '');
                bulkSel.innerHTML = buildLocOptions('', '-- Choose Rack / Shelf --');

                if (!paItems.length) {
                    bodyEl.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:28px; color:#64748b;">No items found in this purchase.</td></tr>';
                    return;
                }

                bodyEl.innerHTML = paItems.map(function(item, idx) {
                    return '<tr>' +
                        '<td><span style="font-family:monospace; font-weight:700; color:#1e3a8a;">' + esc(item.display_code) + '</span></td>' +
                        '<td><div style="font-weight:700; color:#0f172a;">' + esc(item.product_name) + '</div>' +
                        '<div style="font-size:0.79rem; color:#475569; font-weight:600;">' + esc(item.variant_label) + '</div></td>' +
                        '<td style="text-align:right; font-weight:700;">' + esc(item.qty) + ' ' + esc(item.unit) + '</td>' +
                        '<td>' + renderBadge(item) + '</td>' +
                        '<td><select class="pa-select pa-row-select w-100" data-idx="' + idx + '">' +
                        buildLocOptions(item.storage_location_id, '-- Unassigned (Clear) --') +
                        '</select></td>' +
                    '</tr>';
                }).join('');
            })
            .catch(function() {
                bodyEl.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:28px; color:#dc2626;">Failed to load purchase items. Please try again.</td></tr>';
            });
        };

        var modalEl = document.getElementById('purchasePutawayModal');
        if (modalEl) {
            modalEl.addEventListener('click', function(e) {
                if (e.target === modalEl) window.closePurchasePutawayModal();
            });
        }

        var applyBtn = document.getElementById('paApplyAllBtn');
        if (applyBtn) {
            applyBtn.addEventListener('click', function() {
                var val = document.getElementById('paBulkSelect').value;
                if (!val) {
                    notify('warning', 'Select Location', 'Please choose a Rack or Shelf first.');
                    return;
                }
                document.querySelectorAll('.pa-row-select').forEach(function(sel) {
                    sel.value = val;
                });
            });
        }

        var saveBtn = document.getElementById('paSaveAllBtn');
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                if (!activePurchaseId || !paItems.length) return;
                var assignments = paItems.map(function(item, idx) {
                    var sel = document.querySelector('.pa-row-select[data-idx="' + idx + '"]');
                    var val = sel ? sel.value : '';
                    return {
                        product_id: item.product_id,
                        variant_key: item.variant_key,
                        variant_index: item.variant_index,
                        storage_location_id: val ? parseInt(val, 10) : null
                    };
                });

                saveBtn.disabled = true;
                var origHtml = saveBtn.innerHTML;
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';

                fetch(PUTAWAY_BASE + '/' + activePurchaseId + '/putaway-save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ assignments: assignments })
                })
                .then(async function(r) {
                    var data = await r.json().catch(function() { return {}; });
                    if (!r.ok || !data.success) {
                        throw new Error(data.message || 'Could not save locations.');
                    }
                    return data;
                })
                .then(function(data) {
                    notify('success', 'Locations Saved!', data.message || 'All locations updated.');
                    window.openPurchasePutawayModal(activePurchaseId);
                })
                .catch(function(err) {
                    notify('error', 'Save Failed', err.message || 'Unexpected error.');
                })
                .finally(function() {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = origHtml;
                });
            });
        }
    })();
    </script>
@endsection

@section('js')

    <script>
        $(document).ready(function() {
            // Function to initialize DataTable
            function initDataTable() {
                if ($.fn.DataTable.isDataTable('.datanew')) {
                    $('.datanew').DataTable().destroy();
                }
                $('.datanew').DataTable({
                    "pageLength": 10,
                    "order": [],
                    "language": {
                        "search": "",
                        "searchPlaceholder": "Search purchases..."
                    },
                    "dom": "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                });
            }

            // Initial call
            initDataTable();

            // Action menu never clipped: direct click-based portal to document.body
            var activePortal = null;
            function restorePortalMenu() {
                if (!activePortal) return;
                var m = activePortal.menu, p = activePortal.parent, t = activePortal.toggle;
                activePortal = null;
                if (t) t.setAttribute('aria-expanded', 'false');
                if (m) {
                    m.classList.remove('show');
                    ['display', 'position', 'inset', 'transform', 'margin', 'z-index', 'top', 'left', 'min-width'].forEach(function (k) {
                        m.style.removeProperty(k);
                    });
                    if (p && m.parentNode === document.body) {
                        p.appendChild(m);
                    }
                }
            }
            $(document).on('click', '#purchase-table [data-toggle="dropdown"], #purchase-table [data-bs-toggle="dropdown"], #purchase-table .dropdown-toggle', function (e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                var toggle = this;
                if (activePortal && activePortal.toggle === toggle) {
                    restorePortalMenu();
                    return;
                }
                restorePortalMenu();
                var wrap = toggle.closest('.dropdown, .btn-group') || toggle.parentElement;
                var menu = wrap ? wrap.querySelector('.dropdown-menu') : null;
                if (!menu) return;
                activePortal = { menu: menu, parent: wrap, toggle: toggle };
                toggle.setAttribute('aria-expanded', 'true');
                document.body.appendChild(menu);
                menu.classList.add('show');
                menu.style.setProperty('display', 'block', 'important');
                menu.style.setProperty('position', 'fixed', 'important');
                menu.style.setProperty('inset', 'auto', 'important');
                menu.style.setProperty('transform', 'none', 'important');
                menu.style.setProperty('margin', '0', 'important');
                menu.style.setProperty('z-index', '999999', 'important');
                menu.style.setProperty('min-width', '210px', 'important');
                var r = toggle.getBoundingClientRect();
                var mw = menu.offsetWidth || 220;
                var mh = menu.offsetHeight || 220;
                var left = Math.max(8, Math.min(r.right - mw, window.innerWidth - mw - 8));
                var top = (r.bottom + mh + 8 > window.innerHeight) ? Math.max(8, r.top - mh - 4) : r.bottom + 4;
                menu.style.setProperty('top', top + 'px', 'important');
                menu.style.setProperty('left', left + 'px', 'important');
            });
            $(document).on('click', function (e) {
                if (!activePortal) return;
                if (e.target.closest && e.target.closest('.dropdown-menu') === activePortal.menu) {
                    if (e.target.closest('.dropdown-item')) {
                        setTimeout(restorePortalMenu, 50);
                    }
                    return;
                }
                restorePortalMenu();
            });
            $(document).on('keydown', function (e) {
                if (e.key === 'Escape' && activePortal) {
                    restorePortalMenu();
                }
            });
            window.addEventListener('scroll', function () {
                if (activePortal) restorePortalMenu();
            }, true);
            window.addEventListener('resize', function () {
                if (activePortal) restorePortalMenu();
            });

            // Submit form via AJAX
            // Quick Filter Logic
            $(document).on('change', '#quick_filter', function() {
                let val = $(this).val();
                let today = new Date();
                let start = new Date();
                let end = new Date();

                if (val === 'daily') {
                    // Start and end are both today
                } else if (val === 'weekly') {
                    // Start is first day of current week (let's use Monday)
                    let day = today.getDay(); // 0 is Sunday, 1 is Monday
                    let diff = today.getDate() - day + (day === 0 ? -6 : 1);
                    start.setDate(diff);
                } else if (val === 'monthly') {
                    // Start is 1st of current month
                    start.setDate(1);
                } else if (val === 'yearly') {
                    // Start is Jan 1st of current year
                    start.setMonth(0, 1);
                } else if (val === 'custom') {
                    return; // Don't change dates for custom
                }

                let pickerFrom = document.getElementById('filter_from_date')._flatpickr;
                let pickerTo = document.getElementById('filter_to_date')._flatpickr;
                if(pickerFrom) pickerFrom.setDate(start);
                else $("#filter_from_date").val(start.toISOString().split('T')[0]);
                
                if(pickerTo) pickerTo.setDate(end);
                else $("#filter_to_date").val(end.toISOString().split('T')[0]);
                
                $('#filterForm').trigger('submit');
            });

            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                const $btn = $('#btnSearch');
                const origHtml = $btn.html();
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Searching...');

                $.ajax({
                    url: '{{ route("Purchase.home") }}',
                    method: 'GET',
                    data: $(this).serialize(),
                    success: function(response) {
                        $btn.prop('disabled', false).html(origHtml);
                        
                        // 1. Destroy DataTable first to release DOM bindings
                        if ($.fn.DataTable.isDataTable('.datanew')) {
                            $('.datanew').DataTable().destroy();
                        }
                        
                        // 2. Safely replace the table body HTML
                        $('#purchaseTableBody').html(response.html);
                        
                        // 3. Re-initialize the DataTable on the new HTML
                        $('.datanew').DataTable({
                            "pageLength": 10,
                            "order": [],
                            "language": {
                                "search": "",
                                "searchPlaceholder": "Search purchases..."
                            },
                            "dom": "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                                "<'row'<'col-sm-12'tr>>" +
                                "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                        });
                    },
                    error: function(err) {
                        $btn.prop('disabled', false).html(origHtml);
                        Swal.fire('Error', 'Failed to retrieve filtered list.', 'error');
                    }
                });
            });

            // Reset form
            $('#btnReset').on('click', function() {
                $('#filterForm')[0].reset();
                $('#filterForm').trigger('submit');
            });

            // Confirm Purchase Action
            $(document).on('click', '.confirm-purchase-btn', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');

                Swal.fire({
                    title: "Confirm Purchase?",
                    text: "This will finalize the purchase, update stocks, and post ledgers.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, Confirm it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            method: "GET",
                            success: function(response) {
                                if (response.invoice_url) {
                                    window.open(response.invoice_url, '_blank');
                                }
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Confirmed!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.reload();
                                });
                            },
                            error: function(xhr) {
                                let msg = 'Something went wrong.';
                                if (xhr.responseJSON && xhr.responseJSON.message) msg =
                                    xhr.responseJSON.message;
                                Swal.fire('Error', msg, 'error');
                            }
                        });
                    }
                });
            });

            // Delete Confirmation
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                let form = $(this).closest("form");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Helper to get checkboxes across DataTables and DOM
            function getPurchaseCheckboxes() {
                if ($.fn.DataTable.isDataTable('#purchase-table')) {
                    return $('#purchase-table').DataTable().$('input.select-purchase-row');
                }
                return $('#purchase-table').find('input.select-purchase-row');
            }

            // Bulk select checkboxes logic
            function updateBulkDiscountBar() {
                let $boxes = getPurchaseCheckboxes();
                let $checked = $boxes.filter(':checked');
                let count = $checked.length;
                let total = $boxes.length;

                // Visual row highlighting
                $('#purchase-table tbody tr').removeClass('table-active bg-light');
                $checked.each(function() {
                    $(this).closest('tr').addClass('table-active bg-light');
                });

                if (count > 0) {
                    $('#selected-purchases-count-text').text(count);
                    $('#selected-ratio-text').text(count + ' of ' + total);
                    $('#bulk-discount-bar').removeClass('d-none');
                } else {
                    $('#bulk-discount-bar').addClass('d-none');
                }
            }

            $(document).on('change', '.select-purchase-row', function() {
                updateBulkDiscountBar();
                let $boxes = getPurchaseCheckboxes();
                let allChecked = $boxes.length > 0 && $boxes.length === $boxes.filter(':checked').length;
                $('#selectAllPurchases').prop('checked', allChecked);
            });

            $(document).on('change', '#selectAllPurchases', function() {
                let isChecked = $(this).is(':checked');
                let $boxes = getPurchaseCheckboxes();
                $boxes.prop('checked', isChecked);
                updateBulkDiscountBar();
            });

            // Cancel / Deselect button functionality
            $(document).on('click', '#btn-cancel-bulk-discount, #btn-minimize-bulk-bar', function() {
                let $boxes = getPurchaseCheckboxes();
                $boxes.prop('checked', false);
                $('#selectAllPurchases').prop('checked', false);
                updateBulkDiscountBar();
            });

            // Discount Type Toggle (Percentage % vs Fixed Rs.)
            let currentDiscountType = 'percentage';
            $(document).on('click', '.btn-discount-type', function() {
                $('.btn-discount-type').removeClass('active btn-primary').addClass('btn-outline-primary');
                $(this).addClass('active btn-primary').removeClass('btn-outline-primary');
                currentDiscountType = $(this).data('type');
                
                if (currentDiscountType === 'fixed') {
                    $('#bulk-discount-label').text('DISCOUNT AMOUNT (RS.)');
                    $('#bulk-discount-addon').text('Rs.');
                    $('#bulk-discount-input').attr({
                        'placeholder': 'Enter discount amount (e.g. 500 for Rs. 500)',
                        'max': ''
                    });
                } else {
                    $('#bulk-discount-label').text('DISCOUNT PERCENTAGE (%)');
                    $('#bulk-discount-addon').text('%');
                    $('#bulk-discount-input').attr({
                        'placeholder': 'Enter discount percentage (e.g. 5 for 5%)',
                        'max': '100'
                    });
                }
            });

            // Recheck on AJAX table redraw
            $(document).ajaxComplete(function(event, xhr, settings) {
                if (settings && settings.url && (settings.url.indexOf('Purchase') !== -1 || settings.url.indexOf('purchase') !== -1)) {
                    $('#selectAllPurchases').prop('checked', false);
                    updateBulkDiscountBar();
                }
            });

            $(document).on('draw.dt', function() {
                updateBulkDiscountBar();
                let $boxes = getPurchaseCheckboxes();
                let allChecked = $boxes.length > 0 && $boxes.length === $boxes.filter(':checked').length;
                $('#selectAllPurchases').prop('checked', allChecked);
            });

            // Save bulk additional discount
            $(document).on('click', '#btn-save-bulk-discount', function() {
                let $boxes = getPurchaseCheckboxes();
                let selectedIds = $boxes.filter(':checked').map(function() {
                    return $(this).val();
                }).get();
                let discountValue = parseFloat($('#bulk-discount-input').val());

                if (selectedIds.length === 0) {
                    Swal.fire('Error', 'Please select at least one purchase.', 'error');
                    return;
                }
                if (isNaN(discountValue) || discountValue < 0 || (currentDiscountType === 'percentage' && discountValue > 100)) {
                    let errMsg = currentDiscountType === 'percentage'
                        ? 'Please enter a valid discount percentage (0 to 100).'
                        : 'Please enter a valid discount amount (0 or more).';
                    Swal.fire('Error', errMsg, 'error');
                    return;
                }

                let btn = $(this);
                let origHtml = btn.html();
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

                $.ajax({
                    url: '{{ route("purchases.bulk-additional-discount") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        purchase_ids: selectedIds,
                        discount_value: discountValue,
                        discount_percentage: discountValue,
                        discount_type: currentDiscountType
                    },
                    success: function(response) {
                        btn.prop('disabled', false).html(origHtml);
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Failed to save discount.', 'error');
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html(origHtml);
                        let msg = 'Failed to save discount.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        });
    </script>
@endsection
