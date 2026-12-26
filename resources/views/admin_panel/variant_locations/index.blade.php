@extends('admin_panel.layout.app')

@section('content')
<style>
    .vl-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        padding-bottom: 48px;
    }

    /* Header */
    .vl-header {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 22px;
        margin-bottom: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }
    .vl-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px 0;
        letter-spacing: -0.02em;
    }
    .vl-sub {
        font-size: 0.84rem;
        color: #64748b;
        margin: 0;
    }
    .vl-header-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .vl-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.25);
        text-decoration: none;
        white-space: nowrap;
    }
    .vl-btn-primary:hover {
        filter: brightness(1.06);
    }
    .vl-btn-secondary {
        background: #ffffff;
        color: #334155 !important;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 15px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        white-space: nowrap;
    }
    .vl-btn-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a !important;
    }

    /* KPI Cards */
    .vl-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    @media (max-width: 992px) {
        .vl-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 576px) {
        .vl-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
    .vl-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .vl-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .vl-kpi-icon.blue { background: #eff6ff; color: #2563eb; }
    .vl-kpi-icon.green { background: #ecfdf5; color: #059669; }
    .vl-kpi-icon.amber { background: #fffbeb; color: #d97706; }
    .vl-kpi-icon.purple { background: #f5f3ff; color: #7c3aed; }
    .vl-kpi-val {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }
    .vl-kpi-lbl {
        font-size: 0.78rem;
        font-weight: 600;
        color: #64748b;
    }

    /* Main Card */
    .vl-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    /* Filter Bar */
    .vl-filter-bar {
        padding: 14px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vl-search-wrap {
        position: relative;
        flex: 1 1 260px;
        max-width: 400px;
    }
    .vl-search-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .vl-input, .vl-select {
        height: 38px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.86rem;
        font-weight: 500;
        outline: none;
        padding: 6px 12px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .vl-input:focus, .vl-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .vl-search-input {
        width: 100%;
        padding-left: 34px;
    }
    .vl-filter-select {
        min-width: 165px;
        max-width: 280px;
        font-weight: 600;
    }

    /* Bulk Action Bar */
    .vl-bulk-bar {
        display: none;
        padding: 10px 18px;
        background: #eff6ff;
        border-bottom: 1px solid #bfdbfe;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vl-bulk-bar.show {
        display: flex;
    }
    .vl-bulk-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #1d4ed8;
        color: #ffffff;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .vl-bulk-controls {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .vl-btn-bulk-clear {
        background: #ffffff;
        color: #dc2626;
        border: 1.5px solid #fca5a5;
        border-radius: 9px;
        padding: 6px 12px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
    }
    .vl-btn-bulk-clear:hover {
        background: #fef2f2;
    }

    /* Table */
    .vl-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .vl-table {
        width: 100%;
        min-width: 860px;
        border-collapse: collapse;
        margin: 0;
    }
    .vl-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
        text-align: left;
    }
    .vl-table tbody td {
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .vl-table tbody tr:hover td {
        background: #f8fafc;
    }
    .vl-table tbody tr.is-selected td {
        background: #eff6ff !important;
    }
    .vl-chk {
        width: 17px;
        height: 17px;
        cursor: pointer;
        accent-color: #2563eb;
    }
    .vl-ucode {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.8rem;
        font-weight: 700;
        color: #1e3a8a;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 6px;
        padding: 3px 7px;
        white-space: nowrap;
        display: inline-block;
    }
    .vl-prod-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.9rem;
        line-height: 1.25;
    }
    .vl-variant-sub {
        font-size: 0.79rem;
        color: #475569;
        font-weight: 600;
        margin-top: 2px;
    }
    .vl-stock-val {
        font-weight: 700;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
        text-align: right;
        white-space: nowrap;
    }

    /* Location Badges */
    .vl-loc-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.79rem;
        font-weight: 700;
        line-height: 1.25;
        max-width: 260px;
    }
    .vl-loc-badge.rack {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
    }
    .vl-loc-badge.shelf {
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
        color: #6d28d9;
    }
    .vl-loc-badge.legacy {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
    }
    .vl-loc-badge.unassigned {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        color: #b45309;
    }

    /* Inline Move Controls */
    .vl-inline-assign {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .vl-row-select {
        height: 34px;
        min-width: 200px;
        max-width: 250px;
        font-size: 0.82rem;
        font-weight: 600;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        padding: 3px 8px;
        background: #ffffff;
        color: #0f172a;
        outline: none;
    }
    .vl-row-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.14);
    }
    .vl-btn-save-row {
        height: 34px;
        padding: 0 12px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .vl-btn-save-row:hover {
        background: #1d4ed8;
    }
    .vl-btn-save-row:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    /* Pagination */
    .vl-pagination {
        padding: 12px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 0.84rem;
        color: #475569;
    }
    .vl-page-btns {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .vl-page-btn {
        height: 34px;
        padding: 0 13px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
    }
    .vl-page-btn:hover:not(:disabled) {
        background: #f1f5f9;
        border-color: #94a3b8;
    }
    .vl-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    /* Custom Vanilla Modal */
    .vl-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 3000;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .vl-modal-backdrop.open {
        display: flex;
    }
    .vl-modal-box {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }
    .vl-modal-head {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .vl-modal-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .vl-modal-close {
        background: transparent;
        border: none;
        font-size: 1.5rem;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
        padding: 0 4px;
    }
    .vl-modal-body {
        padding: 18px 20px;
    }
    .vl-form-group {
        margin-bottom: 14px;
    }
    .vl-form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
    }
    .vl-modal-foot {
        padding: 13px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .vl-type-toggle {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .vl-type-btn {
        padding: 9px 10px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #334155;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
    }
    .vl-type-btn.active {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
    }

    /* Toast */
    .vl-toast {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 4000;
        min-width: 240px;
        max-width: 380px;
        padding: 12px 16px;
        border-radius: 12px;
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 600;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.25);
        display: none;
    }
    .vl-toast.show { display: block; }
    .vl-toast.success { background: #059669; }
    .vl-toast.error { background: #dc2626; }
</style>

<div class="vl-page container-fluid px-3 px-md-4 pt-3">
    {{-- Header --}}
    <div class="vl-header">
        <div>
            <h3 class="vl-title"><i class="fas fa-map-pin text-primary me-2"></i>Variant Location Manager</h3>
            <p class="vl-sub">Assign &amp; move product variants across Warehouse Racks and Shop Shelves</p>
        </div>
        <div class="vl-header-actions">
            <button type="button" class="vl-btn-primary" id="btnOpenQuickLocModal">
                <i class="fas fa-plus"></i> Quick Add Rack / Shelf
            </button>
            <a href="{{ route('storage_locations.index') }}" class="vl-btn-secondary">
                <i class="fas fa-layer-group"></i> Manage Locations
            </a>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="vl-kpi-grid">
        <div class="vl-kpi-card">
            <div class="vl-kpi-icon blue"><i class="fas fa-cubes"></i></div>
            <div>
                <div class="vl-kpi-val" id="vlStatTotal">—</div>
                <div class="vl-kpi-lbl">Total Variants</div>
            </div>
        </div>
        <div class="vl-kpi-card">
            <div class="vl-kpi-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="vl-kpi-val" id="vlStatAssigned">—</div>
                <div class="vl-kpi-lbl">Assigned</div>
            </div>
        </div>
        <div class="vl-kpi-card">
            <div class="vl-kpi-icon amber"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="vl-kpi-val" id="vlStatUnassigned">—</div>
                <div class="vl-kpi-lbl">Unassigned</div>
            </div>
        </div>
        <div class="vl-kpi-card">
            <div class="vl-kpi-icon purple"><i class="fas fa-warehouse"></i></div>
            <div>
                <div class="vl-kpi-val" id="vlStatLocations">{{ $racks->count() + $shelves->count() }}</div>
                <div class="vl-kpi-lbl">Racks &amp; Shelves</div>
            </div>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="vl-card">
        {{-- Filter Bar --}}
        <div class="vl-filter-bar">
            <div class="vl-search-wrap">
                <i class="fas fa-search"></i>
                <input type="text"
                       id="vlSearchInput"
                       class="vl-input vl-search-input"
                       placeholder="Search U-Code, product, variant, SKU, rack/shelf..."
                       autocomplete="off">
            </div>
            <select id="vlStatusFilter" class="vl-select vl-filter-select" aria-label="Filter by assignment status">
                <option value="all">All Variants</option>
                <option value="unassigned">Unassigned Only</option>
                <option value="assigned">Assigned Only</option>
            </select>
            <select id="vlLocationFilter" class="vl-select vl-filter-select" aria-label="Filter by location"></select>
            <button type="button" id="vlBtnClearFilters" class="vl-btn-secondary" style="height:38px;">
                <i class="fas fa-rotate-left"></i> Clear
            </button>
        </div>

        {{-- Bulk Action Bar --}}
        <div class="vl-bulk-bar" id="vlBulkBar">
            <div class="vl-bulk-badge">
                <i class="fas fa-check-square"></i>
                <span id="vlBulkCount">0</span> selected
            </div>
            <div class="vl-bulk-controls">
                <select id="vlBulkLocationSelect" class="vl-select vl-filter-select" aria-label="Target location for selected variants"></select>
                <button type="button" class="vl-btn-primary" id="vlBtnBulkAssign" style="padding:7px 14px;">
                    <i class="fas fa-map-marker-alt"></i> Assign / Move Selected
                </button>
                <button type="button" class="vl-btn-bulk-clear" id="vlBtnBulkClear">
                    <i class="fas fa-eraser"></i> Clear Location
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="vl-table-wrap">
            <table class="vl-table">
                <thead>
                    <tr>
                        <th style="width:42px; text-align:center;">
                            <input type="checkbox" id="vlSelectAll" class="vl-chk" aria-label="Select all on page">
                        </th>
                        <th style="width:140px;">U-Code</th>
                        <th>Product &amp; Variant</th>
                        <th style="width:95px; text-align:right;">Stock</th>
                        <th style="width:240px;">Current Location</th>
                        <th style="width:290px;">Set / Move Location</th>
                    </tr>
                </thead>
                <tbody id="vlTableBody">
                    <tr>
                        <td colspan="6" style="text-align:center; padding:36px; color:#64748b;">
                            <i class="fas fa-spinner fa-spin me-1"></i> Loading variants...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="vl-pagination">
            <div id="vlPageInfo">Showing 0 entries</div>
            <div class="vl-page-btns">
                <button type="button" class="vl-page-btn" id="vlBtnPrev" disabled>&laquo; Prev</button>
                <span id="vlPageNum" style="font-weight:700; padding:0 8px;">Page 1 / 1</span>
                <button type="button" class="vl-page-btn" id="vlBtnNext" disabled>Next &raquo;</button>
            </div>
        </div>
    </div>
</div>

{{-- Quick Add Rack / Shelf Modal --}}
<div class="vl-modal-backdrop" id="vlQuickLocModal" aria-hidden="true">
    <div class="vl-modal-box">
        <div class="vl-modal-head">
            <h5 class="vl-modal-title"><i class="fas fa-plus-circle text-primary me-1"></i> Quick Add Rack / Shelf</h5>
            <button type="button" class="vl-modal-close" id="vlCloseQuickLocModal" aria-label="Close">&times;</button>
        </div>
        <form id="vlQuickLocForm" autocomplete="off">
            <div class="vl-modal-body">
                <div class="vl-form-group">
                    <label class="vl-form-label">Location Type</label>
                    <div class="vl-type-toggle">
                        <button type="button" class="vl-type-btn active" data-loc-type="warehouse_rack">
                            <i class="fas fa-warehouse me-1"></i> Warehouse Rack
                        </button>
                        <button type="button" class="vl-type-btn" data-loc-type="shop_shelf">
                            <i class="fas fa-store me-1"></i> Shop Shelf
                        </button>
                    </div>
                    <input type="hidden" id="qlType" value="warehouse_rack">
                </div>

                <div class="vl-form-group" id="qlWarehouseGroup">
                    <label class="vl-form-label" for="qlWarehouseId">Warehouse <span class="text-danger">*</span></label>
                    <select id="qlWarehouseId" class="vl-select w-100">
                        <option value="">-- Select Warehouse --</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->warehouse_name ?? ('Warehouse #' . $w->id) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="vl-form-group" id="qlBranchGroup" style="display:none;">
                    <label class="vl-form-label" for="qlBranchId">Shop / Branch <span class="text-danger">*</span></label>
                    <select id="qlBranchId" class="vl-select w-100">
                        <option value="">-- Select Shop / Branch --</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="vl-form-group">
                    <label class="vl-form-label" for="qlName">Name <span class="text-danger">*</span></label>
                    <input type="text" id="qlName" class="vl-input w-100" placeholder="e.g., Rack A-1 or Shelf 3" required>
                </div>

                <div class="vl-form-group mb-0">
                    <label class="vl-form-label" for="qlCode">Short Code (Optional)</label>
                    <input type="text" id="qlCode" class="vl-input w-100" placeholder="e.g., A1, SH-3">
                </div>
            </div>
            <div class="vl-modal-foot">
                <button type="button" class="vl-btn-secondary" id="vlCancelQuickLoc">Cancel</button>
                <button type="submit" class="vl-btn-primary" id="vlSaveQuickLoc">
                    <i class="fas fa-check"></i> Create Location
                </button>
            </div>
        </form>
    </div>
</div>

<div class="vl-toast" id="vlToast"></div>

@php
    $locationsPayload = $racks->concat($shelves)->map(function ($loc) {
        return [
            'id' => $loc->id,
            'type' => $loc->type,
            'name' => $loc->name,
            'code' => $loc->code,
            'full_display_name' => $loc->full_display_name,
        ];
    })->values();
@endphp

<script>
(function() {
    'use strict';

    const LIST_URL = @json(route('variant_locations.list', [], false));
    const ASSIGN_URL = @json(route('variant_locations.assign', [], false));
    const QUICK_LOC_URL = @json(route('variant_locations.quick_location', [], false));
    const CSRF_TOKEN = @json(csrf_token());

    let locationsData = @json($locationsPayload);
    let currentRows = [];
    let selectedMap = new Map(); // key: `${product_id}|${variant_key}` -> item object
    let currentPage = 1;
    let lastPage = 1;
    let searchTimer = null;
    let toastTimer = null;

    const $searchInput = document.getElementById('vlSearchInput');
    const $statusFilter = document.getElementById('vlStatusFilter');
    const $locationFilter = document.getElementById('vlLocationFilter');
    const $bulkBar = document.getElementById('vlBulkBar');
    const $bulkCount = document.getElementById('vlBulkCount');
    const $bulkSelect = document.getElementById('vlBulkLocationSelect');
    const $selectAll = document.getElementById('vlSelectAll');
    const $tableBody = document.getElementById('vlTableBody');
    const $pageInfo = document.getElementById('vlPageInfo');
    const $pageNum = document.getElementById('vlPageNum');
    const $btnPrev = document.getElementById('vlBtnPrev');
    const $btnNext = document.getElementById('vlBtnNext');
    const $statTotal = document.getElementById('vlStatTotal');
    const $statAssigned = document.getElementById('vlStatAssigned');
    const $statUnassigned = document.getElementById('vlStatUnassigned');
    const $statLocations = document.getElementById('vlStatLocations');
    const $toast = document.getElementById('vlToast');

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(msg, type) {
        if (!$toast) return;
        $toast.textContent = msg;
        $toast.className = 'vl-toast show ' + (type === 'error' ? 'error' : 'success');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { $toast.className = 'vl-toast'; }, 3200);
    }

    function buildLocationOptionsHtml(selectedId, placeholderText) {
        const racks = locationsData.filter(l => l.type === 'warehouse_rack');
        const shelves = locationsData.filter(l => l.type === 'shop_shelf');
        let html = `<option value="">${escapeHtml(placeholderText)}</option>`;
        if (racks.length) {
            html += '<optgroup label="Warehouse Racks">';
            racks.forEach(l => {
                const sel = String(selectedId || '') === String(l.id) ? 'selected' : '';
                html += `<option value="${l.id}" ${sel}>${escapeHtml(l.full_display_name)}</option>`;
            });
            html += '</optgroup>';
        }
        if (shelves.length) {
            html += '<optgroup label="Shop Shelves">';
            shelves.forEach(l => {
                const sel = String(selectedId || '') === String(l.id) ? 'selected' : '';
                html += `<option value="${l.id}" ${sel}>${escapeHtml(l.full_display_name)}</option>`;
            });
            html += '</optgroup>';
        }
        return html;
    }

    function refreshAllLocationDropdowns() {
        const filterVal = $locationFilter.value;
        const bulkVal = $bulkSelect.value;
        $locationFilter.innerHTML = buildLocationOptionsHtml(filterVal, 'All Locations');
        $bulkSelect.innerHTML = buildLocationOptionsHtml(bulkVal, '-- Choose Rack / Shelf --');
        document.querySelectorAll('.vl-row-select').forEach(sel => {
            const curVal = sel.value;
            sel.innerHTML = buildLocationOptionsHtml(curVal, '-- Unassigned (Clear) --');
        });
        if ($statLocations) {
            $statLocations.textContent = locationsData.length;
        }
    }

    function rowKey(row) {
        return row.product_id + '|' + row.variant_key;
    }

    function updateBulkBar() {
        const count = selectedMap.size;
        $bulkCount.textContent = count;
        $bulkBar.classList.toggle('show', count > 0);
        if (currentRows.length > 0) {
            const allChecked = currentRows.every(r => selectedMap.has(rowKey(r)));
            $selectAll.checked = allChecked;
        } else {
            $selectAll.checked = false;
        }
    }

    function renderLocationBadge(row) {
        if (!row.is_assigned || !row.location_label) {
            return '<span class="vl-loc-badge unassigned"><i class="fas fa-exclamation-circle"></i> Unassigned</span>';
        }
        if (row.location_type === 'warehouse_rack') {
            return `<span class="vl-loc-badge rack"><i class="fas fa-warehouse"></i> ${escapeHtml(row.location_label)}</span>`;
        }
        if (row.location_type === 'shop_shelf') {
            return `<span class="vl-loc-badge shelf"><i class="fas fa-store"></i> ${escapeHtml(row.location_label)}</span>`;
        }
        return `<span class="vl-loc-badge legacy"><i class="fas fa-map-pin"></i> ${escapeHtml(row.location_label)}</span>`;
    }

    function renderRows() {
        if (!currentRows.length) {
            $tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:36px; color:#64748b;"><i class="fas fa-search me-1"></i> No matching variants found.</td></tr>';
            updateBulkBar();
            return;
        }

        $tableBody.innerHTML = currentRows.map((row, idx) => {
            const key = rowKey(row);
            const checked = selectedMap.has(key);
            return `<tr data-row-idx="${idx}" class="${checked ? 'is-selected' : ''}">
                <td style="text-align:center;">
                    <input type="checkbox" class="vl-chk vl-row-chk" data-row-idx="${idx}" ${checked ? 'checked' : ''}>
                </td>
                <td><span class="vl-ucode">${escapeHtml(row.u_code)}</span></td>
                <td>
                    <div class="vl-prod-name">${escapeHtml(row.product_name)}</div>
                    <div class="vl-variant-sub">${escapeHtml(row.variant_label)}</div>
                </td>
                <td class="vl-stock-val">${escapeHtml(row.stock)}</td>
                <td>${renderLocationBadge(row)}</td>
                <td>
                    <div class="vl-inline-assign">
                        <select class="vl-row-select" data-row-idx="${idx}">
                            ${buildLocationOptionsHtml(row.storage_location_id, '-- Unassigned (Clear) --')}
                        </select>
                        <button type="button" class="vl-btn-save-row" data-row-idx="${idx}">
                            <i class="fas fa-save"></i> Save
                        </button>
                    </div>
                </td>
            </tr>`;
        }).join('');

        updateBulkBar();
    }

    function loadList(page) {
        currentPage = page || 1;
        const params = new URLSearchParams({
            search: ($searchInput.value || '').trim(),
            status: $statusFilter.value || 'all',
            storage_location_id: $locationFilter.value || '',
            page: String(currentPage),
            per_page: '25',
        });

        $tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#64748b;"><i class="fas fa-spinner fa-spin me-1"></i> Loading variants...</td></tr>';

        fetch(LIST_URL + '?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(res => {
            currentRows = Array.isArray(res.data) ? res.data : [];
            const meta = res.meta || {};
            const stats = res.stats || {};

            currentPage = meta.current_page || 1;
            lastPage = meta.last_page || 1;
            const total = meta.total || 0;
            const perPage = meta.per_page || 25;
            const start = total ? ((currentPage - 1) * perPage + 1) : 0;
            const end = Math.min(total, currentPage * perPage);

            $pageInfo.textContent = total ? `Showing ${start}–${end} of ${total} variants` : 'Showing 0 variants';
            $pageNum.textContent = `Page ${currentPage} / ${lastPage}`;
            $btnPrev.disabled = currentPage <= 1;
            $btnNext.disabled = currentPage >= lastPage;

            $statTotal.textContent = stats.total ?? 0;
            $statAssigned.textContent = stats.assigned ?? 0;
            $statUnassigned.textContent = stats.unassigned ?? 0;

            renderRows();
        })
        .catch(() => {
            $tableBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:32px; color:#dc2626;">Failed to load variants. Please refresh the page.</td></tr>';
        });
    }

    function assignItems(items, storageLocationId, onDone) {
        fetch(ASSIGN_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                storage_location_id: storageLocationId ? parseInt(storageLocationId, 10) : null,
                items: items,
            }),
        })
        .then(async r => {
            const data = await r.json().catch(() => ({}));
            if (!r.ok || !data.success) {
                throw new Error(data.message || 'Could not update location.');
            }
            return data;
        })
        .then(data => {
            showToast(data.message || 'Location updated!', 'success');
            if (typeof onDone === 'function') onDone(data);
        })
        .catch(err => {
            showToast(err.message || 'Failed to save location.', 'error');
            if (typeof onDone === 'function') onDone(null);
        });
    }

    // Filter events
    $searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadList(1), 220);
    });
    $statusFilter.addEventListener('change', () => loadList(1));
    $locationFilter.addEventListener('change', () => loadList(1));
    document.getElementById('vlBtnClearFilters').addEventListener('click', function() {
        $searchInput.value = '';
        $statusFilter.value = 'all';
        $locationFilter.value = '';
        loadList(1);
    });

    // Pagination events
    $btnPrev.addEventListener('click', () => { if (currentPage > 1) loadList(currentPage - 1); });
    $btnNext.addEventListener('click', () => { if (currentPage < lastPage) loadList(currentPage + 1); });

    // Table delegation (checkboxes & inline Save)
    $selectAll.addEventListener('change', function() {
        currentRows.forEach((row, idx) => {
            const key = rowKey(row);
            if ($selectAll.checked) {
                selectedMap.set(key, {
                    product_id: row.product_id,
                    variant_index: row.variant_index,
                    variant_key: row.variant_key,
                });
            } else {
                selectedMap.delete(key);
            }
            const tr = $tableBody.querySelector(`tr[data-row-idx="${idx}"]`);
            if (tr) {
                tr.classList.toggle('is-selected', $selectAll.checked);
                const chk = tr.querySelector('.vl-row-chk');
                if (chk) chk.checked = $selectAll.checked;
            }
        });
        updateBulkBar();
    });

    $tableBody.addEventListener('change', function(e) {
        if (!e.target.classList.contains('vl-row-chk')) return;
        const idx = parseInt(e.target.dataset.rowIdx, 10);
        const row = currentRows[idx];
        if (!row) return;
        const key = rowKey(row);
        if (e.target.checked) {
            selectedMap.set(key, {
                product_id: row.product_id,
                variant_index: row.variant_index,
                variant_key: row.variant_key,
            });
        } else {
            selectedMap.delete(key);
        }
        const tr = e.target.closest('tr');
        if (tr) tr.classList.toggle('is-selected', e.target.checked);
        updateBulkBar();
    });

    $tableBody.addEventListener('click', function(e) {
        const btn = e.target.closest('.vl-btn-save-row');
        if (!btn) return;
        const idx = parseInt(btn.dataset.rowIdx, 10);
        const row = currentRows[idx];
        if (!row) return;
        const sel = $tableBody.querySelector(`.vl-row-select[data-row-idx="${idx}"]`);
        const targetLocId = sel ? sel.value : '';

        btn.disabled = true;
        assignItems([{
            product_id: row.product_id,
            variant_index: row.variant_index,
            variant_key: row.variant_key,
        }], targetLocId, function(ok) {
            btn.disabled = false;
            if (ok) {
                loadList(currentPage);
            }
        });
    });

    // Bulk assign & clear
    document.getElementById('vlBtnBulkAssign').addEventListener('click', function() {
        const items = Array.from(selectedMap.values());
        if (!items.length) return;
        const locId = $bulkSelect.value;
        if (!locId) {
            showToast('Please select a target Rack or Shelf first.', 'error');
            $bulkSelect.focus();
            return;
        }
        this.disabled = true;
        const self = this;
        assignItems(items, locId, function(ok) {
            self.disabled = false;
            if (ok) {
                selectedMap.clear();
                loadList(currentPage);
            }
        });
    });

    document.getElementById('vlBtnBulkClear').addEventListener('click', function() {
        const items = Array.from(selectedMap.values());
        if (!items.length) return;
        if (!confirm(`Clear storage location for ${items.length} selected variant(s)?`)) return;
        this.disabled = true;
        const self = this;
        assignItems(items, null, function(ok) {
            self.disabled = false;
            if (ok) {
                selectedMap.clear();
                loadList(currentPage);
            }
        });
    });

    // Quick Add Rack / Shelf Modal (Vanilla JS)
    const $modal = document.getElementById('vlQuickLocModal');
    const $qlType = document.getElementById('qlType');
    const $qlWhGroup = document.getElementById('qlWarehouseGroup');
    const $qlBrGroup = document.getElementById('qlBranchGroup');
    const $qlForm = document.getElementById('vlQuickLocForm');

    function openQuickLocModal() {
        $modal.classList.add('open');
        $modal.removeAttribute('aria-hidden');
        document.getElementById('qlName').focus();
    }
    function closeQuickLocModal() {
        $modal.classList.remove('open');
        $modal.setAttribute('aria-hidden', 'true');
        $qlForm.reset();
        setQuickLocType('warehouse_rack');
    }
    function setQuickLocType(type) {
        $qlType.value = type;
        document.querySelectorAll('.vl-type-btn').forEach(b => {
            b.classList.toggle('active', b.dataset.locType === type);
        });
        $qlWhGroup.style.display = type === 'warehouse_rack' ? '' : 'none';
        $qlBrGroup.style.display = type === 'shop_shelf' ? '' : 'none';
    }

    document.getElementById('btnOpenQuickLocModal').addEventListener('click', openQuickLocModal);
    document.getElementById('vlCloseQuickLocModal').addEventListener('click', closeQuickLocModal);
    document.getElementById('vlCancelQuickLoc').addEventListener('click', closeQuickLocModal);
    $modal.addEventListener('click', function(e) {
        if (e.target === $modal) closeQuickLocModal();
    });
    document.querySelectorAll('.vl-type-btn').forEach(b => {
        b.addEventListener('click', () => setQuickLocType(b.dataset.locType));
    });

    $qlForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const type = $qlType.value;
        const name = (document.getElementById('qlName').value || '').trim();
        const code = (document.getElementById('qlCode').value || '').trim();
        const warehouse_id = document.getElementById('qlWarehouseId').value || null;
        const branch_id = document.getElementById('qlBranchId').value || null;

        if (type === 'warehouse_rack' && !warehouse_id) {
            showToast('Please select a Warehouse.', 'error');
            return;
        }
        if (type === 'shop_shelf' && !branch_id) {
            showToast('Please select a Shop / Branch.', 'error');
            return;
        }
        if (!name) {
            showToast('Please enter a Rack / Shelf name.', 'error');
            return;
        }

        const saveBtn = document.getElementById('vlSaveQuickLoc');
        saveBtn.disabled = true;

        fetch(QUICK_LOC_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ type, name, code, warehouse_id, branch_id }),
        })
        .then(async r => {
            const data = await r.json().catch(() => ({}));
            if (!r.ok || !data.success) {
                throw new Error(data.message || 'Could not create location.');
            }
            return data;
        })
        .then(data => {
            if (data.location) {
                locationsData.push(data.location);
                refreshAllLocationDropdowns();
                $bulkSelect.value = String(data.location.id);
            }
            showToast('Location created successfully!', 'success');
            closeQuickLocModal();
        })
        .catch(err => {
            showToast(err.message || 'Failed to create location.', 'error');
        })
        .finally(() => {
            saveBtn.disabled = false;
        });
    });

    // Init
    refreshAllLocationDropdowns();
    loadList(1);
})();
</script>
@endsection
