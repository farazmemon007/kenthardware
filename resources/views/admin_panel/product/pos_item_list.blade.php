@extends('admin_panel.layout.app')
@section('content')
<style>
    /* ── Modernized QuickBooks POS Desktop Theme (Same Layout, Modern Colors & Polish) ── */
    .qb-pos-wrapper {
        font-family: 'Inter', 'Segoe UI', Tahoma, sans-serif;
        font-size: 12px;
        color: #0f172a;
        background: #f1f5f9;
        height: calc(100vh - 70px);
        min-height: 480px;
        display: flex;
        flex-direction: column;
        user-select: none;
    }

    .qb-title-bar {
        background: linear-gradient(90deg, #1e40af 0%, #2563eb 100%);
        color: #ffffff;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 9px 16px;
        border-bottom: 1px solid #1d4ed8;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .qb-toolbar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .qb-toolbar-left, .qb-toolbar-center, .qb-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .qb-btn-want {
        background: linear-gradient(180deg, #10b981 0%, #059669 100%);
        color: #fff;
        border: 1px solid #047857;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25);
        transition: all 0.15s ease;
    }
    .qb-btn-want:hover { background: linear-gradient(180deg, #34d399 0%, #10b981 100%); color: #fff; }

    .qb-btn-grey {
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .qb-btn-grey:hover { background: #f8fafc; border-color: #94a3b8; color: #0f172a; }
    .qb-btn-grey.active { background: #4f46e5; border-color: #4338ca; color: #ffffff; }

    .qb-search-box {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .qb-search-box input {
        height: 34px;
        width: 250px;
        padding: 5px 30px 5px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background: #f8fafc;
        color: #0f172a;
        transition: all 0.15s ease;
    }
    .qb-search-box input:focus {
        outline: none;
        background: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .qb-search-box .qb-search-icon {
        position: absolute;
        right: 10px;
        color: #64748b;
        pointer-events: none;
        font-size: 13px;
    }

    .qb-filter-select {
        height: 34px;
        background: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 0 12px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .qb-filter-select:focus { outline: none; border-color: #6366f1; }
    .qb-filter-select option { background: #fff; color: #0f172a; }

    .qb-workspace {
        flex: 1;
        display: flex;
        overflow: hidden;
        background: #ffffff;
        margin: 12px 14px 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    }

    .qb-grid-pane {
        flex: 1;
        overflow: auto;
        background: #ffffff;
    }
    .qb-grid-pane.narrow {
        flex: 0 0 86px;
        max-width: 86px;
        border-right: 2px solid #8fa0b5;
    }
    .qb-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1.1rem;
        font-family: 'Inter', 'Segoe UI', sans-serif;
    }
    .qb-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: linear-gradient(180deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e3a8a;
        font-weight: 700;
        text-align: left;
        height: 36px !important;
        padding: 7px 10px !important;
        line-height: 1.2 !important;
        font-size: 0.92rem;
        letter-spacing: 0.3px;
        border-right: 1px solid #93c5fd;
        border-bottom: 2px solid #60a5fa;
        white-space: nowrap;
        cursor: pointer;
    }
    .qb-col-resizer {
        position: absolute;
        top: 0;
        right: 0;
        width: 6px;
        height: 100%;
        cursor: col-resize;
        user-select: none;
        z-index: 10;
    }
    .qb-col-resizer:hover, .qb-col-resizer.resizing {
        background: rgba(53, 110, 192, 0.35);
    }
    .qb-col-menu-wrap { position: relative; }
    .qb-col-menu {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        z-index: 1000;
        min-width: 220px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        padding: 8px 12px;
        display: none;
        font-size: 14px;
    }
    .qb-col-menu.show { display: block; }
    .qb-col-menu label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 4px;
        border-radius: 4px;
        cursor: pointer;
        margin: 0;
        color: #1e293b;
    }
    .qb-col-menu label:hover { background: #f1f5f9; }
    .qb-table tbody tr { background: #ffffff; cursor: pointer; transition: background 0.12s ease; }
    .qb-table tbody tr:nth-child(even) { background: #eff6ff; }
    .qb-table tbody tr:hover { background: #e0e7ff; }
    .qb-table tbody tr.qb-selected { background: #dbeafe !important; color: #1e3a8a; font-weight: 600; }
    .qb-table tbody tr.qb-selected td:first-child { box-shadow: inset 3px 0 0 #2563eb; }
    .qb-table tbody td {
        padding: 7px 10px !important;
        line-height: 1.25 !important;
        font-size: 0.95rem;
        border-right: 1px solid #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 220px;
    }
    .qb-table tbody td.text-end { text-align: right; font-variant-numeric: tabular-nums; font-weight: 600; }

    .qb-detail-pane {
        flex: 1;
        display: none;
        flex-direction: column;
        background: #f1f5f9;
        overflow: hidden;
    }
    .qb-detail-pane.open { display: flex; }
    .qb-detail-header {
        background: linear-gradient(90deg, #312e81 0%, #4f46e5 100%);
        color: #ffffff;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .qb-detail-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 14px 18px;
    }
    .qb-detail-top {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
    }
    .qb-item-thumb {
        width: 76px;
        height: 62px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 11px;
        text-align: center;
        flex-shrink: 0;
        overflow: hidden;
    }
    .qb-item-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .qb-detail-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(240px, 1fr));
        gap: 14px;
        margin-bottom: 14px;
    }
    .qb-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
    }
    .qb-card-header {
        background: #eef2ff;
        color: #3730a3;
        font-weight: 700;
        font-size: 13.5px;
        padding: 8px 14px;
        border-bottom: 1px solid #e0e7ff;
    }
    .qb-card-body { padding: 12px 14px; font-size: 13.5px; }
    .qb-field-row {
        display: flex;
        align-items: center;
        margin-bottom: 7px;
        gap: 10px;
    }
    .qb-field-label {
        width: 120px;
        text-align: left;
        color: #64748b;
        font-weight: 600;
        font-size: 13px;
        flex-shrink: 0;
    }
    .qb-field-val {
        flex: 1;
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 4px 10px;
        min-height: 28px;
        font-size: 13.5px;
        font-weight: 500;
    }
    .qb-mini-btn {
        background: #4f46e5;
        color: #fff;
        border: 1px solid #4338ca;
        border-radius: 5px;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .qb-mini-btn:hover { background: #4338ca; }

    .qb-comments-box {
        background: #fefce8;
        border: 1px solid #fde68a;
        border-radius: 6px;
        min-height: 110px;
        padding: 10px;
        font-size: 13px;
        color: #334155;
    }

    .qb-history-scroll {
        max-height: 210px;
        overflow: auto;
        background: #fff;
        border-top: 1px solid #c4cdd8;
    }
    .qb-history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }
    .qb-history-table thead th {
        position: sticky;
        top: 0;
        background: #f0f3f7;
        color: #334e7b;
        font-weight: 600;
        padding: 3px 8px;
        border-bottom: 1px solid #c4cdd8;
        text-align: left;
        white-space: nowrap;
    }
    .qb-history-table tbody tr:nth-child(even) { background: #f4f7fb; }
    .qb-history-table tbody tr:hover { background: #dff0fb; }
    .qb-history-table tbody td {
        padding: 3px 8px;
        white-space: nowrap;
        border-bottom: 1px solid #eef1f5;
    }

    .qb-status-bar {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 8px 16px;
        font-size: 12.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .qb-want-wrap { position: relative; }
    .qb-want-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 999;
        min-width: 230px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        display: none;
        padding: 6px;
    }
    .qb-want-menu.show { display: block; }
    .qb-want-item {
        padding: 7px 12px;
        font-size: 14px;
        color: #1e293b;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        text-decoration: none;
        transition: background 0.12s ease, color 0.12s ease;
    }
    .qb-want-item:hover { background: #eef2ff; color: #4338ca; }
    .qb-want-divider { height: 1px; background: #e2e8f0; margin: 4px 6px; }
</style>

<div class="qb-pos-wrapper">
    {{-- Title Bar --}}
    <div class="qb-title-bar">
        <span>Item List</span>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('products.index') }}" style="color:#d7e5f8;font-size:11px;text-decoration:none;">&larr; Standard Products View</a>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="qb-toolbar">
        <div class="qb-toolbar-left">
            <div class="qb-want-wrap">
                <button type="button" class="qb-btn-want" id="qbWantBtn">
                    <i class="fas fa-user-cog"></i> I Want to... <i class="fas fa-caret-down"></i>
                </button>
                <div class="qb-want-menu" id="qbWantMenu">
                    <a href="javascript:void(0)" class="qb-want-item" id="qbMenuToggleDetails"><span>Show/Hide Details</span><span class="text-muted">F8</span></a>
                    <div class="qb-want-divider"></div>
                    @can('products.create')
                    <a href="{{ route('product.create') }}" class="qb-want-item"><span>Add</span></a>
                    @endcan
                    <a href="javascript:void(0)" class="qb-want-item" id="qbMenuEdit"><span>Edit</span></a>
                    <a href="javascript:void(0)" class="qb-want-item" id="qbMenuPrintTags"><span>Print Tags</span><span class="text-muted">Ctrl+F10</span></a>
                </div>
            </div>
        </div>

        <div class="qb-toolbar-center">
            <div class="qb-search-box">
                <input type="text" id="qbSearchInput" placeholder="Search Inventory" value="{{ request('search') }}">
                <i class="fas fa-search qb-search-icon"></i>
            </div>

            <select id="qbCustomFilter" class="qb-filter-select">
                <option value="all">All Items</option>
                <option value="active">Active Only</option>
                <option value="inactive">Inactive Only</option>
                <option value="in_stock">In Stock (&gt; 0)</option>
                <option value="out_of_stock">Out / Negative Stock</option>
            </select>
        </div>

        <div class="qb-toolbar-right">
            <div class="qb-col-menu-wrap">
                <button type="button" class="qb-btn-grey" id="qbColumnsBtn" title="Show / Hide Columns">Columns <i class="fas fa-caret-down"></i></button>
                <div class="qb-col-menu" id="qbColumnsMenu"></div>
            </div>
            <button type="button" class="qb-btn-grey" id="qbShowDetailsBtn">Show Details</button>
            @can('products.create')
            <a href="{{ route('product.create') }}" class="qb-btn-grey">Add</a>
            @endcan
            <button type="button" class="qb-btn-grey" id="qbEditBtn">Edit</button>
        </div>
    </div>

    {{-- Main Workspace --}}
    <div class="qb-workspace">
        <div class="qb-grid-pane" id="qbGridPane">
            <table class="qb-table" id="qbItemTable">
                <thead>
                    <tr>
                        <th class="col-item-no">Item #</th>
                        <th class="col-full">Unique Serial No</th>
                        <th class="col-full text-center" style="width: 56px;">Image</th>
                        <th class="col-full">Item Name</th>
                        <th class="col-full">Sales Description</th>
                        <th class="col-full">Vendor Description</th>
                        <th class="col-full">Attributes</th>
                        <th class="col-full">Location</th>
                        <th class="col-full text-end">Avail Qty</th>
                        <th class="col-full">P-Code</th>
                        <th class="col-full text-end">Active Price</th>
                    </tr>
                </thead>
                <tbody id="qbItemTbody">
                    @include('admin_panel.product.partials.pos_item_rows', ['rows' => $rows])
                </tbody>
            </table>
        </div>

        {{-- Split-Pane Inventory Item Detail --}}
        <div class="qb-detail-pane" id="qbDetailPane">
            <div class="qb-detail-header">
                <span>Inventory Item Detail</span>
                <button type="button" id="qbCloseDetailBtn" style="background:none;border:none;color:#fff;font-weight:bold;cursor:pointer;">&times;</button>
            </div>
            <div class="qb-detail-scroll">
                <div class="qb-detail-top">
                    <div class="qb-item-thumb" id="qbDetailThumb">
                        <i class="fas fa-camera" style="font-size:18px;margin-bottom:2px;"></i>
                        <span>No picture</span>
                    </div>
                    <div>
                        <div style="font-size:18px;font-weight:700;color:#111;" id="qbDetailName">—</div>
                        <div style="font-size:12px;color:#444;">Item Number: <strong id="qbDetailItemNo">—</strong></div>
                    </div>
                </div>

                <div class="qb-detail-cards">
                    <div class="qb-card">
                        <div class="qb-card-header">Basic Info</div>
                        <div class="qb-card-body">
                            <div class="qb-field-row"><span class="qb-field-label">Type</span><span class="qb-field-val">Inventory</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">Department</span><span class="qb-field-val" id="qbDetailDept">—</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">Sales Description</span><span class="qb-field-val" id="qbDetailDesc">—</span></div>
                            <div class="qb-field-row">
                                <span class="qb-field-label">Reg Price</span>
                                <span class="qb-field-val" id="qbDetailPrice">0.00</span>
                                <button type="button" class="qb-mini-btn" id="qbOpenPricingBtn">Pricing</button>
                            </div>
                            <div class="qb-field-row"><span class="qb-field-label">Avg. Unit Cost</span><span class="qb-field-val" id="qbDetailCost">0.00</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">On-Hand Qty</span><span class="qb-field-val" id="qbDetailQty">0</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">UPC / Barcode</span><span class="qb-field-val" id="qbDetailUpc">—</span></div>
                        </div>
                    </div>

                    <div class="qb-card">
                        <div class="qb-card-header">More Info</div>
                        <div class="qb-card-body">
                            <div class="qb-field-row"><span class="qb-field-label">Vendor / Brand</span><span class="qb-field-val" id="qbDetailBrand">—</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">Item No.</span><span class="qb-field-val" id="qbDetailCode">—</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">Base Unit</span><span class="qb-field-val" id="qbDetailUnit">—</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">P-Code</span><span class="qb-field-val" id="qbDetailPCode">—</span></div>
                            <div class="qb-field-row"><span class="qb-field-label">Status</span><span class="qb-field-val" id="qbDetailStatus">Active</span></div>
                        </div>
                    </div>

                    <div class="qb-card">
                        <div class="qb-card-header">Comments</div>
                        <div class="qb-card-body">
                            <div class="qb-comments-box" id="qbDetailComments"></div>
                        </div>
                    </div>
                </div>

                {{-- History Card --}}
                <div class="qb-card">
                    <div class="qb-card-header">History</div>
                    <div class="qb-history-scroll">
                        <table class="qb-history-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th style="text-align:right;">Change</th>
                                    <th style="text-align:right;">On-Hand</th>
                                    <th>Doc #</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody id="qbHistoryTbody">
                                <tr><td colspan="6" style="text-align:center;color:#777;padding:12px;">Select an item to view history</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Status Bar --}}
    <div class="qb-status-bar">
        <div>
            <span id="qbRecordCount">{{ count($rows) }}</span> record(s) in results &nbsp;&nbsp;
            <span id="qbSelectedCount">0 item(s) selected</span>
        </div>
        <div>
            <span id="qbChunkStatus" class="text-muted" style="font-size:11px;">
                {{ $hasMore ? 'Scroll down to load more (25 per chunk)' : 'All items loaded' }}
            </span>
        </div>
    </div>
</div>

{{-- Pricing Modal --}}
<div class="modal fade" id="qbPricingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="font-family:'Segoe UI',Tahoma,sans-serif;font-size:12px;border-radius:3px;">
            <div class="modal-header py-2" style="background:linear-gradient(180deg,#5d6773,#434c56);color:#fff;">
                <h6 class="modal-title mb-0" style="font-size:13px;">Item Pricing</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background:#eef2f7;">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="qb-card p-2">
                            <div class="fw-bold mb-2 text-primary">Price Levels</div>
                            <div class="d-flex justify-content-between mb-1"><span>Regular Price:</span><strong id="qbModalRegPrice">0.00</strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Wholesale:</span><strong id="qbModalWholesale">0.00</strong></div>
                            <div class="d-flex justify-content-between"><span>Web Price:</span><strong id="qbModalWebPrice">0.00</strong></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="qb-card p-2">
                            <div class="fw-bold mb-2 text-primary">Price Calculation</div>
                            <div class="d-flex justify-content-between mb-1"><span>Cost:</span><strong id="qbModalCost">0.00</strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Margin:</span><strong id="qbModalMargin">0%</strong></div>
                            <div class="d-flex justify-content-between"><span>Markup:</span><strong id="qbModalMarkup">0%</strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin_panel.partials.variant_image_lightbox')

<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedRow = null;
    let currentProductData = null;

    const wantBtn = document.getElementById('qbWantBtn');
    const wantMenu = document.getElementById('qbWantMenu');
    const showDetailsBtn = document.getElementById('qbShowDetailsBtn');
    const closeDetailBtn = document.getElementById('qbCloseDetailBtn');
    const detailPane = document.getElementById('qbDetailPane');
    const gridPane = document.getElementById('qbGridPane');
    const searchInput = document.getElementById('qbSearchInput');
    const customFilter = document.getElementById('qbCustomFilter');

    wantBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        wantMenu.classList.toggle('show');
    });
    document.addEventListener('click', () => wantMenu?.classList.remove('show'));

    function selectRow(tr) {
        document.querySelectorAll('#qbItemTbody tr.qb-selected').forEach(r => r.classList.remove('qb-selected'));
        tr.classList.add('qb-selected');
        selectedRow = tr;
        document.getElementById('qbSelectedCount').textContent = '1 item(s) selected';
        if (detailPane.classList.contains('open')) {
            loadItemDetail(tr.dataset.id);
        }
    }

    const itemTbody = document.getElementById('qbItemTbody');
    itemTbody?.addEventListener('click', (e) => {
        const tr = e.target.closest('tr.qb-item-row');
        if (tr) selectRow(tr);
    });
    itemTbody?.addEventListener('dblclick', (e) => {
        const tr = e.target.closest('tr.qb-item-row');
        if (tr?.dataset.editUrl) window.location.href = tr.dataset.editUrl;
    });

    function toggleDetails() {
        const isOpen = detailPane.classList.toggle('open');
        gridPane.classList.toggle('narrow', isOpen);
        document.querySelectorAll('#qbItemTable .col-full').forEach(el => {
            el.style.display = isOpen ? 'none' : '';
        });
        showDetailsBtn.textContent = isOpen ? 'Hide Details' : 'Show Details';
        showDetailsBtn.classList.toggle('active', isOpen);

        if (isOpen) {
            if (!selectedRow) {
                const first = document.querySelector('#qbItemTbody tr.qb-item-row:not([style*="display: none"])');
                if (first) selectRow(first);
            } else {
                loadItemDetail(selectedRow.dataset.id);
            }
        }
    }

    showDetailsBtn?.addEventListener('click', toggleDetails);
    closeDetailBtn?.addEventListener('click', toggleDetails);
    document.getElementById('qbMenuToggleDetails')?.addEventListener('click', toggleDetails);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'F8') { e.preventDefault(); toggleDetails(); }
    });

    // ── Column Resize & Show/Hide (persisted in localStorage) ──
    const qbTable = document.getElementById('qbItemTable');
    const qbColsBtn = document.getElementById('qbColumnsBtn');
    const qbColsMenu = document.getElementById('qbColumnsMenu');
    const COL_WIDTHS_KEY = 'qb_pos_col_widths_v2';
    const COL_HIDDEN_KEY = 'qb_pos_hidden_cols_v2';

    let savedWidths = {};
    let hiddenCols = [];
    try { savedWidths = JSON.parse(localStorage.getItem(COL_WIDTHS_KEY) || '{}'); } catch (e) {}
    try { hiddenCols = JSON.parse(localStorage.getItem(COL_HIDDEN_KEY) || '[]'); } catch (e) {}

    function applyColWidth(colIdx, widthPx) {
        const th = qbTable.querySelector(`thead th:nth-child(${colIdx + 1})`);
        if (th) {
            th.style.width = widthPx + 'px';
            th.style.minWidth = widthPx + 'px';
            th.style.maxWidth = widthPx + 'px';
        }
        qbTable.querySelectorAll(`tbody td:nth-child(${colIdx + 1})`).forEach(td => {
            td.style.width = widthPx + 'px';
            td.style.minWidth = widthPx + 'px';
            td.style.maxWidth = widthPx + 'px';
        });
    }

    function applyColVisibility(colIdx, visible) {
        const displayVal = visible ? '' : 'none';
        const th = qbTable.querySelector(`thead th:nth-child(${colIdx + 1})`);
        if (th) th.style.display = displayVal;
        qbTable.querySelectorAll(`tbody td:nth-child(${colIdx + 1})`).forEach(td => {
            td.style.display = displayVal;
        });
    }

    const ths = Array.from(qbTable.querySelectorAll('thead th'));
    if (qbColsMenu) {
        qbColsMenu.innerHTML = '';
        ths.forEach((th, idx) => {
            const labelText = th.textContent.trim();
            if (savedWidths[idx]) applyColWidth(idx, savedWidths[idx]);
            const isHidden = hiddenCols.includes(idx);
            if (isHidden) applyColVisibility(idx, false);

            // Add resizer handle
            const resizer = document.createElement('div');
            resizer.className = 'qb-col-resizer';
            th.appendChild(resizer);

            resizer.addEventListener('mousedown', (e) => {
                e.stopPropagation();
                e.preventDefault();
                const startX = e.pageX;
                const startW = th.getBoundingClientRect().width;
                resizer.classList.add('resizing');

                function onMove(ev) {
                    const newW = Math.max(45, Math.round(startW + (ev.pageX - startX)));
                    applyColWidth(idx, newW);
                    savedWidths[idx] = newW;
                }
                function onUp() {
                    resizer.classList.remove('resizing');
                    localStorage.setItem(COL_WIDTHS_KEY, JSON.stringify(savedWidths));
                    document.removeEventListener('mousemove', onMove);
                    document.removeEventListener('mouseup', onUp);
                }
                document.addEventListener('mousemove', onMove);
                document.addEventListener('mouseup', onUp);
            });

            // Add checkbox in Columns menu
            const lbl = document.createElement('label');
            const chk = document.createElement('input');
            chk.type = 'checkbox';
            chk.checked = !isHidden;
            chk.addEventListener('change', () => {
                applyColVisibility(idx, chk.checked);
                if (chk.checked) {
                    hiddenCols = hiddenCols.filter(i => i !== idx);
                } else if (!hiddenCols.includes(idx)) {
                    hiddenCols.push(idx);
                }
                localStorage.setItem(COL_HIDDEN_KEY, JSON.stringify(hiddenCols));
            });
            lbl.appendChild(chk);
            lbl.appendChild(document.createTextNode(labelText));
            qbColsMenu.appendChild(lbl);
        });

        const resetBtn = document.createElement('button');
        resetBtn.type = 'button';
        resetBtn.className = 'qb-mini-btn w-100 mt-1';
        resetBtn.textContent = 'Reset Columns';
        resetBtn.addEventListener('click', () => {
            localStorage.removeItem(COL_WIDTHS_KEY);
            localStorage.removeItem(COL_HIDDEN_KEY);
            window.location.reload();
        });
        qbColsMenu.appendChild(resetBtn);
    }

    qbColsBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        qbColsMenu?.classList.toggle('show');
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.qb-col-menu-wrap')) qbColsMenu?.classList.remove('show');
    });

    function openSelectedEdit() {
        if (selectedRow?.dataset.editUrl) window.location.href = selectedRow.dataset.editUrl;
    }
    document.getElementById('qbEditBtn')?.addEventListener('click', openSelectedEdit);
    document.getElementById('qbMenuEdit')?.addEventListener('click', openSelectedEdit);
    document.getElementById('qbMenuPrintTags')?.addEventListener('click', () => {
        if (selectedRow?.dataset.printUrl) window.open(selectedRow.dataset.printUrl, '_blank');
    });

    let hasMorePages = @json($hasMore);
    let nextPage = {{ $currentPage + 1 }};
    let isLoadingChunk = false;
    let activeRequestId = 0;
    let searchAbortController = null;
    let searchDebounceTimer = null;
    const posItemListUrl = @json(route('products.pos-item-list'));
    const chunkStatusEl = document.getElementById('qbChunkStatus');

    function syncTableLayoutAfterAppend() {
        Object.keys(savedWidths).forEach(colIdx => {
            if (savedWidths[colIdx]) applyColWidth(Number(colIdx), savedWidths[colIdx]);
        });
        hiddenCols.forEach(colIdx => applyColVisibility(Number(colIdx), false));
        if (detailPane?.classList.contains('open')) {
            document.querySelectorAll('#qbItemTable .col-full').forEach(el => {
                el.style.display = 'none';
            });
        }
    }

    function applyLocalRowFilter() {
        const q = (searchInput.value || '').trim().toLowerCase();
        const tokens = q ? q.split(/[\s\/,]+/).filter(Boolean) : [];
        const f = customFilter.value;
        let visible = 0;
        document.querySelectorAll('#qbItemTbody tr.qb-item-row').forEach(tr => {
            const hay = tr.dataset.search || '';
            const active = tr.dataset.active === '1';
            const qty = parseFloat(tr.dataset.qty || '0');
            let ok = tokens.length === 0 || tokens.every(tok => hay.includes(tok));
            if (ok && f === 'active') ok = active;
            if (ok && f === 'inactive') ok = !active;
            if (ok && f === 'in_stock') ok = qty > 0;
            if (ok && f === 'out_of_stock') ok = qty <= 0;
            tr.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });
        document.getElementById('qbRecordCount').textContent = visible;
    }

    function updateChunkStatusText() {
        if (!chunkStatusEl) return;
        if (isLoadingChunk) {
            chunkStatusEl.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading more items...';
        } else if (hasMorePages) {
            chunkStatusEl.textContent = 'Scroll down to load more (25 per chunk)';
        } else {
            chunkStatusEl.textContent = 'All items loaded';
        }
    }

    function removeScrollLoader() {
        document.getElementById('qbScrollLoaderRow')?.remove();
    }

    function showScrollLoader() {
        removeScrollLoader();
        if (!itemTbody) return;
        const tr = document.createElement('tr');
        tr.id = 'qbScrollLoaderRow';
        tr.innerHTML = '<td colspan="11" style="text-align:center;color:#555;padding:8px;background:#f8fafc;"><i class="fas fa-spinner fa-spin me-1"></i> Loading next 25 items...</td>';
        itemTbody.appendChild(tr);
    }

    async function fetchChunk(page, reset = false) {
        if (isLoadingChunk && !reset) return;
        if (reset && searchAbortController) {
            searchAbortController.abort();
        }
        if (reset) {
            searchAbortController = new AbortController();
        }
        const controller = reset ? searchAbortController : new AbortController();
        const reqId = ++activeRequestId;

        isLoadingChunk = true;
        updateChunkStatusText();
        if (!reset) showScrollLoader();

        const params = new URLSearchParams({
            ajax: '1',
            page: String(page),
            search: (searchInput?.value || '').trim(),
            status: customFilter?.value || 'all',
        });

        try {
            const resp = await fetch(`${posItemListUrl}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                signal: controller.signal,
            });
            if (!resp.ok) throw new Error('Network response was not ok');
            const data = await resp.json();

            removeScrollLoader();
            if (reset && itemTbody) {
                itemTbody.innerHTML = data.html || '';
                selectedRow = null;
                document.getElementById('qbSelectedCount').textContent = '0 item(s) selected';
                if (gridPane) gridPane.scrollTop = 0;
            } else if (itemTbody && data.html) {
                itemTbody.insertAdjacentHTML('beforeend', data.html);
            }

            hasMorePages = !!data.has_more;
            nextPage = data.next_page || (page + 1);
            syncTableLayoutAfterAppend();
            applyLocalRowFilter();
        } catch (err) {
            removeScrollLoader();
            if (err.name === 'AbortError') return;
        } finally {
            if (reqId === activeRequestId) {
                isLoadingChunk = false;
                updateChunkStatusText();
                // If viewport still has room and more pages exist, auto-load next chunk
                if (gridPane && hasMorePages && gridPane.scrollHeight <= gridPane.clientHeight + 20) {
                    fetchChunk(nextPage, false);
                }
            }
        }
    }

    // Infinite Scroll on #qbGridPane (and window fallback): load next 25 items when approaching bottom
    function checkAndLoadNextChunk() {
        if (!hasMorePages || isLoadingChunk) return;
        const paneNearBottom = gridPane && (gridPane.scrollTop + gridPane.clientHeight >= gridPane.scrollHeight - 120);
        const winNearBottom = (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 200);
        if (paneNearBottom || winNearBottom) {
            fetchChunk(nextPage, false);
        }
    }
    gridPane?.addEventListener('scroll', checkAndLoadNextChunk);
    window.addEventListener('scroll', checkAndLoadNextChunk, { passive: true });

    // Live Search: instant local filter + debounced server-side chunked search
    searchInput?.addEventListener('input', () => {
        applyLocalRowFilter();
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            fetchChunk(1, true);
        }, 280);
    });

    customFilter?.addEventListener('change', () => {
        applyLocalRowFilter();
        fetchChunk(1, true);
    });

    applyLocalRowFilter();

    function loadItemDetail(productId) {
        if (!productId) return;
        fetch(`/productview/${productId}`)
            .then(r => r.json())
            .then(data => {
                currentProductData = data;
                document.getElementById('qbDetailName').textContent = data.item_name || '—';
                document.getElementById('qbDetailItemNo').textContent = data.item_number || data.item_code || '—';
                document.getElementById('qbDetailDept').textContent = data.category_relation?.name || '—';
                document.getElementById('qbDetailDesc').textContent = data.item_name || '—';
                document.getElementById('qbDetailPrice').textContent = parseFloat(data.sale_price_per_piece || 0).toFixed(2);
                document.getElementById('qbDetailCost').textContent = parseFloat(data.purchase_price_per_piece || 0).toFixed(2);
                document.getElementById('qbDetailQty').textContent = data.total_stock_qty ?? 0;
                document.getElementById('qbDetailUpc').textContent = data.barcode_path || '—';
                document.getElementById('qbDetailBrand').textContent = data.brand?.name || '—';
                document.getElementById('qbDetailCode').textContent = data.item_code || '—';
                document.getElementById('qbDetailUnit').textContent = data.unit?.name || '—';
                document.getElementById('qbDetailPCode').textContent = data.p_code || '—';
                document.getElementById('qbDetailStatus').textContent = data.is_active ? 'Active' : 'Inactive';
                document.getElementById('qbDetailComments').textContent = data.meta_description || '';

                const thumb = document.getElementById('qbDetailThumb');
                if (data.image) {
                    thumb.innerHTML = `<img src="/uploads/products/${data.image}" alt="">`;
                } else {
                    thumb.innerHTML = `<i class="fas fa-camera" style="font-size:18px;margin-bottom:2px;"></i><span>No picture</span>`;
                }
            }).catch(() => {});

        const histBody = document.getElementById('qbHistoryTbody');
        histBody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#777;padding:10px;">Loading history...</td></tr>';
        fetch(`/report/item-stock-history/${productId}`)
            .then(r => r.json())
            .then(res => {
                const rows = Array.isArray(res) ? res : (res.history || res.data || []);
                if (!rows.length) {
                    histBody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#777;padding:10px;">No history records found</td></tr>';
                    return;
                }
                histBody.innerHTML = rows.map(h => `
                    <tr>
                        <td>${h.date || h.created_at || ''}</td>
                        <td>${h.type || h.transaction_type || ''}</td>
                        <td style="text-align:right;font-weight:600;">${h.change ?? h.qty ?? ''}</td>
                        <td style="text-align:right;">${h.on_hand ?? h.balance ?? ''}</td>
                        <td>${h.doc_no || h.invoice_no || h.reference || ''}</td>
                        <td>${h.details || h.party_name || h.customer_name || h.vendor_name || ''}</td>
                    </tr>
                `).join('');
            }).catch(() => {
                histBody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#999;padding:10px;">Unable to load history</td></tr>';
            });
    }

    document.getElementById('qbOpenPricingBtn')?.addEventListener('click', () => {
        if (!currentProductData) return;
        const reg = parseFloat(currentProductData.sale_price_per_piece || 0);
        const cost = parseFloat(currentProductData.purchase_price_per_piece || 0);
        const ws = parseFloat(currentProductData.wholesale_price || 0);
        const web = parseFloat(currentProductData.web_sale_price || 0);
        const margin = reg > 0 ? (((reg - cost) / reg) * 100).toFixed(1) + '%' : '0%';
        const markup = cost > 0 ? (((reg - cost) / cost) * 100).toFixed(1) + '%' : '0%';

        document.getElementById('qbModalRegPrice').textContent = reg.toFixed(2);
        document.getElementById('qbModalWholesale').textContent = ws.toFixed(2);
        document.getElementById('qbModalWebPrice').textContent = web.toFixed(2);
        document.getElementById('qbModalCost').textContent = cost.toFixed(2);
        document.getElementById('qbModalMargin').textContent = margin;
        document.getElementById('qbModalMarkup').textContent = markup;

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            new bootstrap.Modal(document.getElementById('qbPricingModal')).show();
        }
    });
});
</script>
@endsection
