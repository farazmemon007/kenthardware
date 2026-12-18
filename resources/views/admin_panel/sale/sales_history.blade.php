@extends('admin_panel.layout.app')

@section('content')
<style>
    .qb-sh-shell {
        background: #dce5f1;
        border: 1px solid #7f9ab9;
        border-radius: 0;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
    }
    .qb-sh-titlebar {
        background: linear-gradient(180deg, #1b4273 0%, #123055 100%);
        border-bottom: 1px solid #0b223e;
        padding: 6px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #ffffff;
        height: 36px;
    }
    .qb-sh-titlebar .text-muted {
        color: #cbd5e1 !important;
    }
    .qb-sh-main-split {
        display: flex;
        height: calc(100vh - 182px);
        min-height: 440px;
        background: #dce5f1;
    }
    .qb-sh-sidebar {
        width: 146px;
        flex: 0 0 146px;
        background: linear-gradient(180deg, #dce5f1 0%, #cbd8e8 100%);
        border-right: 1px solid #9cb1ca;
        padding: 10px 8px;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .qb-sh-side-btn {
        background: linear-gradient(180deg, #4f96e2 0%, #2566b0 100%);
        border: 1px solid #1a4d87;
        border-radius: 4px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 12.5px;
        padding: 7px 10px;
        text-align: center;
        text-decoration: none !important;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.4), 0 1px 2px rgba(0,0,0,0.2);
        transition: filter 0.15s ease;
    }
    .qb-sh-side-btn:hover:not(:disabled) { filter: brightness(1.08); }
    .qb-sh-side-btn:disabled { opacity: 0.55; cursor: not-allowed; }
    .qb-sh-workspace {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }
    .qb-sh-toolbar {
        background: linear-gradient(180deg, #dce5f1 0%, #cbd8e8 100%);
        border-bottom: 1px solid #9cb1ca;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 10px;
        margin-bottom: 0;
        flex-wrap: nowrap;
    }
    .qb-sh-btn {
        background: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
        border: 1px solid #8fa4be;
        border-radius: 4px;
        color: #193452;
        font-size: 12.5px;
        font-weight: 700;
        padding: 4px 12px;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.85);
    }
    .qb-sh-btn:hover:not(:disabled) {
        background: linear-gradient(180deg, #f8fafc 0%, #cbd5e1 100%);
    }
    .qb-sh-content-split {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        gap: 0;
    }
    .qb-sh-grid-wrap {
        flex: 1 1 auto;
        min-width: 0;
        background: #ffffff;
        overflow: auto;
    }
    .qb-sh-table {
        width: 100% !important;
        border-collapse: collapse;
        font-size: 1rem;
        color: #1a202c;
    }
    .qb-sh-table thead th {
        background: linear-gradient(180deg, #f7f9fc 0%, #e2eaf3 100%);
        border-bottom: 1px solid #aebfd4;
        border-right: 1px solid #c9d7e5;
        color: #193452;
        font-size: 1rem;
        font-weight: 700;
        height: 24px !important;
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 2;
        text-align: left;
    }
    .qb-sh-table tbody td {
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #edf2f7;
        font-size: 1rem;
        color: #1a202c !important;
        vertical-align: middle;
        white-space: nowrap;
    }
    .qb-sh-table tbody tr.sh-row:hover td {
        background-color: #eff6ff !important;
    }
    .qb-sh-table tbody tr.sh-row.sh-selected td {
        background-color: #dbeafe !important;
        color: #0f172a !important;
        font-weight: 600;
    }
    .qb-sh-details-pane {
        width: 400px;
        flex: 0 0 400px;
        background: #ffffff;
        border-left: 2px solid #9cb1ca;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        font-size: 16px !important;
    }
    .qb-sh-details-pane * {
        font-size: 16px !important;
    }
</style>

<div class="qb-sh-shell">
    {{-- Title Bar --}}
    <div class="qb-sh-titlebar">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-history" style="color: #1e40af; font-size: 15px;"></i>
            <span class="fw-bold" style="font-size: 14px;">Sales History</span>
            <span class="badge bg-white text-dark border border-secondary-subtle ms-1" id="shCountBadge" style="font-size: 11px;">{{ count($historyRows) }} Record(s)</span>
        </div>
        <span class="text-muted small">Click any row &bull; Press <strong>F8</strong> for Details</span>
    </div>

    <div class="qb-sh-main-split">
        {{-- Left QuickBooks Vertical Sidebar --}}
        <div class="qb-sh-sidebar">
            @can('sales.create')
            <a href="{{ route('sale.add') }}" class="qb-sh-side-btn">Make a Sale</a>
            @endcan
            <a href="{{ route('sale.return.index') }}" class="qb-sh-side-btn">Accept Return</a>
            <button type="button" class="qb-sh-side-btn" id="shSideReprint" disabled>Reprint</button>
            <a href="{{ route('report.sale') }}" class="qb-sh-side-btn">Reports</a>
        </div>

        {{-- Right Workspace --}}
        <div class="qb-sh-workspace">
            {{-- Top Toolbar --}}
            <form method="GET" action="{{ route('sale.history') }}" id="shFilterForm" class="qb-sh-toolbar">
                <div class="d-flex align-items-center gap-2 flex-nowrap flex-grow-1" style="min-width: 0;">
                    <div class="dropdown" style="flex-shrink: 0;">
                        <button type="button" class="dropdown-toggle d-inline-flex align-items-center gap-1" data-bs-toggle="dropdown" data-toggle="dropdown"
                                style="background: linear-gradient(180deg, #5cb85c 0%, #398439 100%); border: 1px solid #2b672b; color: #ffffff; font-weight: 700; font-size: 13px; height: 28px; padding: 0 12px; border-radius: 3px; box-shadow: inset 0 1px 0 rgba(255,255,255,0.35), 0 1px 2px rgba(0,0,0,0.18); cursor: pointer; white-space: nowrap;">
                            <i class="fas fa-receipt me-1"></i> I Want to...
                        </button>
                        <ul class="dropdown-menu shadow-sm" style="font-size: 12.5px;">
                            <li><a class="dropdown-item" href="javascript:void(0)" id="shMenuToggleDetails">Show/Hide Details (F8)</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" id="shMenuReprint">Reprint Selected Receipt</a></li>
                            <li><a class="dropdown-item" href="{{ route('sale.return.index') }}">Take Return / Exchange</a></li>
                            @can('sales.create')
                            <li><a class="dropdown-item" href="{{ route('sale.add') }}">Make a Sale</a></li>
                            @endcan
                            <li><a class="dropdown-item" href="{{ route('report.sale') }}">Run Sales Report</a></li>
                        </ul>
                    </div>

                    <input type="text" name="q" id="shSearchInput" value="{{ $q }}"
                           style="height: 28px; flex: 1 1 auto; min-width: 220px; border: 1px solid #60a5fa; border-radius: 3px; background: #ffffff; font-size: 13px; padding: 0 10px; color: #0f172a; outline: none;"
                           placeholder="Search receipt #, customer, or manual bill...">

                    <select name="range" id="shRangeSelect" class="form-select form-select-sm" style="width: 145px; height: 28px; border: 1px solid #9cb1ca; border-radius: 3px; font-size: 12.5px;" onchange="document.getElementById('shFilterForm').submit();">
                        <option value="this_week" {{ $range === 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ $range === 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="last_30" {{ $range === 'last_30' ? 'selected' : '' }}>Last 30 Days</option>
                        <option value="last_90" {{ $range === 'last_90' ? 'selected' : '' }}>Last 90 Days</option>
                        <option value="ytd" {{ $range === 'ytd' ? 'selected' : '' }}>Year to Date</option>
                        <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All Time</option>
                    </select>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="qb-sh-btn" id="shToggleDetailsBtn">Show Details</button>
                </div>
            </form>

            {{-- Split Grid + Details Pane --}}
            <div class="qb-sh-content-split">
                <div class="qb-sh-grid-wrap">
                    <table class="qb-sh-table" id="shTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Receipt Type</th>
                                <th>Receipt #</th>
                                <th>Cashier</th>
                                <th>Full Name</th>
                                <th class="text-end">No. of Items</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Total Qty Sold</th>
                                <th>Payment</th>
                            </tr>
                        </thead>
                        <tbody id="shTableBody">
                            @forelse($historyRows as $idx => $row)
                                <tr class="sh-row {{ $idx === 0 ? 'sh-selected' : '' }}" data-idx="{{ $idx }}" style="cursor: pointer;">
                                    <td>{{ $row['date'] }}</td>
                                    <td>{{ $row['status'] }}</td>
                                    <td>{{ $row['receipt_type'] }}</td>
                                    <td class="font-monospace fw-semibold text-primary">{{ $row['receipt_no'] }}</td>
                                    <td>{{ $row['cashier'] }}</td>
                                    <td>{{ $row['customer'] }}</td>
                                    <td class="text-end">{{ $row['no_of_items'] }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($row['total'], 2) }}</td>
                                    <td class="text-end">{{ $row['total_qty'] }}</td>
                                    <td>{{ $row['payment'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">No matching records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Right Details Preview Pane (Hidden by default, toggled via Show Details / F8) --}}
                <div id="shDetailsPane" class="qb-sh-details-pane d-none" style="font-size: 16px;">
                    <div class="p-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-start" style="font-size: 12px;">
                        <div>
                            <div class="fw-semibold text-dark" id="shDetDate">-</div>
                            <div class="text-secondary" id="shDetCashier">-</div>
                        </div>
                        <div class="text-end text-secondary">
                            <div class="fw-semibold text-dark" id="shDetCustomer">-</div>
                            <div>Store 1</div>
                        </div>
                    </div>
                    <div class="flex-grow-1 overflow-auto bg-white">
                        <table class="table table-sm mb-0" style="font-size: 11.5px; table-layout: fixed; width: 100%;">
                            <thead class="table-light" style="border-bottom: 1px solid #cbd5e1;">
                                <tr>
                                    <th style="width: 30%; min-width: 110px; padding: 4px 6px;">Item Name</th>
                                    <th style="width: 38%; padding: 4px 6px;">Attr</th>
                                    <th class="text-end" style="width: 13%; padding: 4px 6px;">Qty</th>
                                    <th class="text-end" style="width: 17%; padding: 4px 6px;">Price</th>
                                </tr>
                            </thead>
                            <tbody id="shDetItemsBody"></tbody>
                        </table>
                    </div>
                    <div class="p-2 px-3 bg-light border-top" style="font-size: 12px;">
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Subtotal</span>
                            <span class="fw-semibold text-dark" id="shDetSubtotal">0.00</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Discount</span>
                            <span class="fw-semibold text-danger" id="shDetDiscount">0.00</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-dark border-top mt-1 pt-1" style="font-size: 13px;">
                            <span>Total</span>
                            <span id="shDetTotal">0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top">
                            <span class="badge bg-success-subtle text-success border border-success-subtle" id="shDetPayment">Cash</span>
                            <button type="button" class="qb-sh-btn" id="shDetReprintBtn">Reprint</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Command Actions Bar (Exact Sales Receipt Navy Theme) --}}
    <div style="height: 42px; background: linear-gradient(180deg, #2a4668 0%, #172b42 100%); border-top: 1px solid #0f2035; padding: 0 12px; display: flex; align-items: center; justify-content: space-between; color: #e2eaf4; font-size: 12px;">
        <div class="d-flex align-items-center gap-2">
            <span style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.18); border-radius: 4px; padding: 3px 10px; font-weight: 600;">
                Total Receipts: <strong class="text-white">{{ count($historyRows) }}</strong>
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" id="shCmdToggleDetails" style="background: linear-gradient(180deg, #3f5d7f 0%, #273d57 100%); border: 1px solid #1a2a3e; color: #e2eaf4; border-radius: 4px; padding: 5px 16px; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);">Show Details (F8)</button>
            <button type="button" id="shCmdReprint" style="background: linear-gradient(180deg, #5398e0 0%, #256bb6 100%); border: 1px solid #194f8b; color: #ffffff; border-radius: 4px; padding: 5px 18px; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: inset 0 1px 0 rgba(255,255,255,0.4), 0 1px 2px rgba(0,0,0,0.2);">Reprint</button>
            @can('sales.create')
            <a href="{{ route('sale.add') }}" style="background: linear-gradient(180deg, #5398e0 0%, #256bb6 100%); border: 1px solid #194f8b; color: #ffffff !important; border-radius: 4px; padding: 5px 18px; font-weight: 700; font-size: 13px; text-decoration: none; box-shadow: inset 0 1px 0 rgba(255,255,255,0.4), 0 1px 2px rgba(0,0,0,0.2);">Make a Sale</a>
            @endcan
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const historyData = @json($historyRows);
    let selectedIdx = historyData.length ? 0 : -1;
    let detailsOpen = false;

    function esc(s) {
        return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function updateDetailsPane() {
        const pane = document.getElementById('shDetailsPane');
        const btnReprint = document.getElementById('shSideReprint');
        const rec = (selectedIdx >= 0 && historyData[selectedIdx]) ? historyData[selectedIdx] : null;
        if (btnReprint) btnReprint.disabled = !rec;

        if (!detailsOpen || !rec) {
            pane.classList.add('d-none');
            return;
        }
        pane.classList.remove('d-none');
        document.getElementById('shDetDate').textContent = 'Date ' + rec.date_full;
        document.getElementById('shDetCashier').textContent = rec.cashier;
        document.getElementById('shDetCustomer').textContent = rec.customer;
        document.getElementById('shDetSubtotal').textContent = parseFloat(rec.subtotal || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('shDetDiscount').textContent = parseFloat(rec.discount || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('shDetTotal').textContent = parseFloat(rec.total || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        document.getElementById('shDetPayment').textContent = rec.payment || 'Cash';

        const formatAttr = (raw) => {
            if (!raw || raw === '-') return '-';
            let val = String(raw).trim();
            if (/^[A-Za-z0-9+/=]{8,}$/.test(val) && !val.includes(' ')) {
                try {
                    const decoded = atob(val);
                    const obj = JSON.parse(decoded);
                    if (obj && typeof obj === 'object') {
                        return Object.entries(obj).map(([k, v]) => `${k}: ${v}`).join(', ');
                    }
                } catch (e) {}
            }
            return val;
        };

        const tbody = document.getElementById('shDetItemsBody');
        tbody.innerHTML = (rec.items || []).map(it => {
            const attrText = formatAttr(it.attribute);
            const itemDesc = it.sales_description || it.description || it.name;
            return `
            <tr style="font-size: 16px;">
                <td class="fw-semibold text-dark" style="padding: 6px 8px; white-space: normal; word-break: break-word;" title="${esc(itemDesc)}">${esc(itemDesc)}</td>
                <td class="text-secondary" style="padding: 6px 8px; white-space: normal; word-break: break-word;" title="${esc(attrText)}"><span class="badge bg-light text-dark border" style="font-weight:500; font-size: 14px; white-space: normal; text-align: left;">${esc(attrText)}</span></td>
                <td class="text-end fw-semibold" style="padding: 6px 8px; white-space: nowrap;">${it.qty}</td>
                <td class="text-end fw-semibold" style="padding: 6px 8px; white-space: nowrap;">${parseFloat(it.price || 0).toFixed(2)}</td>
            </tr>
        `;
        }).join('');
    }

    function toggleDetails() {
        detailsOpen = !detailsOpen;
        document.getElementById('shToggleDetailsBtn').textContent = detailsOpen ? 'Hide Details' : 'Show Details';
        updateDetailsPane();
    }

    function reprintSelected() {
        const rec = (selectedIdx >= 0 && historyData[selectedIdx]) ? historyData[selectedIdx] : null;
        if (rec && rec.invoice_url) {
            window.open(rec.invoice_url, '_blank');
        }
    }

    document.querySelectorAll('#shTableBody .sh-row').forEach(tr => {
        tr.addEventListener('click', function() {
            document.querySelectorAll('#shTableBody .sh-row.sh-selected').forEach(r => r.classList.remove('sh-selected'));
            this.classList.add('sh-selected');
            selectedIdx = parseInt(this.dataset.idx, 10);
            updateDetailsPane();
        });
    });

    document.getElementById('shToggleDetailsBtn')?.addEventListener('click', toggleDetails);
    document.getElementById('shCmdToggleDetails')?.addEventListener('click', toggleDetails);
    document.getElementById('shMenuToggleDetails')?.addEventListener('click', toggleDetails);
    document.getElementById('shSideReprint')?.addEventListener('click', reprintSelected);
    document.getElementById('shDetReprintBtn')?.addEventListener('click', reprintSelected);
    document.getElementById('shCmdReprint')?.addEventListener('click', reprintSelected);
    document.getElementById('shMenuReprint')?.addEventListener('click', reprintSelected);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'F8') {
            e.preventDefault();
            toggleDetails();
        }
    });

    updateDetailsPane();
});
</script>
@endsection
