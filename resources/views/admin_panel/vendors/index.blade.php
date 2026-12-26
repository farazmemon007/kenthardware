@extends('admin_panel.layout.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    .vendor-page {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        padding-bottom: 40px;
    }

    /* Page Header */
    .vendor-header {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 20px 24px;
        border-radius: 16px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }
    .vendor-title {
        font-weight: 800;
        font-size: 1.35rem;
        color: #0f172a;
        margin-bottom: 2px;
        letter-spacing: -0.02em;
    }
    .vendor-sub {
        font-size: 0.82rem;
        color: #64748b;
    }

    /* Action Buttons Hub */
    .vendor-action-hub {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .btn-vendor-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        color: #ffffff !important;
        border: none;
        padding: 9px 18px;
        font-size: 0.86rem;
        font-weight: 600;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.22);
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }
    .btn-vendor-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }
    .btn-vendor-sub {
        background: #ffffff;
        color: #475569 !important;
        border: 1.5px solid #cbd5e1;
        padding: 9px 16px;
        font-size: 0.84rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-vendor-sub:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a !important;
    }

    /* Stat Cards */
    .vendor-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        display: flex;
        align-items: center;
        gap: 16px;
        height: 100%;
    }
    .vendor-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #eef2ff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .vendor-stat-val {
        font-weight: 800;
        font-size: 1.25rem;
        color: #0f172a;
        line-height: 1.2;
    }
    .vendor-stat-lbl {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 500;
    }

    /* Card & Table */
    .vendor-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }
    .vendor-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .vendor-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .datanew {
        width: 100% !important;
        margin-bottom: 0 !important;
    }
    .datanew thead th {
        background: #f1f5f9;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e2e8f0;
        padding: 12px 16px;
        white-space: nowrap;
    }
    .datanew tbody td {
        padding: 11px 16px;
        vertical-align: middle;
        font-size: 0.9rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .datanew tbody tr:hover {
        background-color: #f8fafc;
    }
    .vendor-name-text {
        font-weight: 700;
        color: #0f172a;
        text-transform: capitalize;
        font-size: 0.94rem;
    }
    .vendor-phone-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #334155;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.84rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .vendor-balance-pill {
        display: inline-flex;
        align-items: center;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        border-radius: 8px;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 0.86rem;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .vendor-address-text {
        color: #475569 !important;
        text-transform: capitalize;
        font-size: 0.88rem;
    }
    .vendor-action-cell {
        white-space: nowrap;
    }
    .vendor-action-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .vendor-action-wrap .btn {
        padding: 5px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
        white-space: nowrap;
        margin: 0;
    }

    /* Filter Bar */
    .vendor-filter-bar {
        padding: 12px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vendor-filter-search-wrap {
        position: relative;
        flex: 1 1 260px;
        max-width: 420px;
    }
    .vendor-filter-search-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .vendor-filter-input {
        width: 100%;
        height: 38px;
        padding: 6px 12px 6px 34px;
        font-size: 0.88rem;
        font-weight: 500;
        color: #0f172a;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .vendor-filter-input:focus,
    .vendor-filter-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }
    .vendor-filter-select {
        height: 38px;
        padding: 6px 12px;
        font-size: 0.86rem;
        font-weight: 600;
        color: #334155;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        outline: none;
        min-width: 185px;
    }
    .vendor-filter-reset {
        height: 38px;
        padding: 0 14px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #475569;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .vendor-filter-reset:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }
    @media (max-width: 768px) {
        .vendor-filter-bar {
            padding: 12px 14px;
        }
        .vendor-filter-search-wrap,
        .vendor-filter-select,
        .vendor-filter-reset {
            width: 100%;
            max-width: none;
            justify-content: center;
        }
    }

    /* Avatar Circle */
    .vendor-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4f46e5;
        font-weight: 800;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Mobile Cards View */
    .mobile-vendor-cards {
        display: none;
        padding: 14px;
        flex-direction: column;
        gap: 12px;
    }
    .vendor-mcard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .vendor-mcard-hdr {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .vendor-mcard-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #0f172a;
    }
    .vendor-mcard-details {
        display: flex;
        flex-direction: column;
        gap: 6px;
        font-size: 0.82rem;
        color: #475569;
        padding: 8px 0;
    }
    .vendor-mcard-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
    }

    /* Responsive Breakpoints */
    @media (max-width: 768px) {
        .vendor-header {
            padding: 16px;
        }
        .vendor-action-hub {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .btn-vendor-primary, .btn-vendor-sub {
            width: 100%;
            justify-content: center;
            height: 40px;
            font-size: 0.78rem;
            padding: 6px;
        }
        .vendor-table-wrap {
            display: none !important;
        }
        .mobile-vendor-cards {
            display: flex;
        }
    }
</style>

<div class="vendor-page container-fluid px-3 px-md-4 pt-3">
    
    {{-- Header Row --}}
    <div class="vendor-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h3 class="vendor-title"><i class="fas fa-truck-loading text-primary me-2"></i>Vendor Management</h3>
            <div class="vendor-sub">Manage suppliers, opening balances, ledgers and payments</div>
        </div>
        <div class="vendor-action-hub">
            @can('vendors.create')
                <button type="button" class="btn-vendor-primary" id="btnAddVendor" onclick="openNewVendorModal()">
                    <i class="fas fa-plus"></i> Add Vendor
                </button>
            @endcan
            <a href="{{ url('vendors-ledger') }}" class="btn-vendor-sub">
                <i class="fas fa-book me-1"></i> Ledger
            </a>
            <a href="{{ route('vendor.payments') }}" class="btn-vendor-sub">
                <i class="fas fa-money-check-alt me-1"></i> Payments
            </a>
            <a href="{{ url('vendor/bilties') }}" class="btn-vendor-sub">
                <i class="fas fa-shipping-fast me-1"></i> Bilty
            </a>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-md-4">
            <div class="vendor-stat-card">
                <div class="vendor-stat-icon"><i class="fas fa-store"></i></div>
                <div>
                    <div class="vendor-stat-val">{{ count($vendors) }}</div>
                    <div class="vendor-stat-lbl">Total Vendors</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Card --}}
    <div class="vendor-card">
        <div class="vendor-card-header">
            <div class="fw-bold text-dark"><i class="fas fa-list me-1 text-muted"></i> All Vendors</div>
            <div class="text-muted small" id="vendorShowingCount">Showing {{ count($vendors) }} entries</div>
        </div>

        {{-- Vendor Filter Bar --}}
        <div class="vendor-filter-bar">
            <div class="vendor-filter-search-wrap">
                <i class="fas fa-search"></i>
                <input type="text"
                       id="vendorSearchInput"
                       class="vendor-filter-input"
                       placeholder="Search by name, phone, or address..."
                       autocomplete="off">
            </div>
            <select id="vendorBalanceFilter" class="vendor-filter-select" aria-label="Filter by opening balance">
                <option value="all">All Balances</option>
                <option value="positive">Opening Balance &gt; 0</option>
                <option value="zero">Zero Balance</option>
            </select>
            <button type="button" id="btnResetVendorFilter" class="vendor-filter-reset">
                <i class="fas fa-rotate-left"></i> Clear
            </button>
        </div>

        @if (session()->has('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 mx-4 mt-3 mb-0">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Desktop Table View --}}
        <div class="vendor-table-wrap p-3">
            <table class="table table-hover align-middle datanew">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">#</th>
                        <th class="text-start">Vendor Name</th>
                        <th class="text-start">Contact Phone</th>
                        <th class="text-start">Opening Balance</th>
                        <th class="text-start">Address</th>
                        <th class="text-end pe-4" style="width: 170px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vendors as $key => $v)
                        <tr class="vendor-row"
                            data-name="{{ strtolower($v->name ?? '') }}"
                            data-phone="{{ strtolower($v->phone ?? '') }}"
                            data-address="{{ strtolower($v->address ?? '') }}"
                            data-balance="{{ (float) $v->opening_balance }}">
                            <td class="text-center fw-bold text-muted">{{ $key + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="vendor-avatar">
                                        {{ strtoupper(substr($v->name, 0, 1)) }}
                                    </div>
                                    <span class="vendor-name-text">{{ $v->name }}</span>
                                </div>
                            </td>
                            <td>
                                @if ($v->phone)
                                    <span class="vendor-phone-pill"><i class="fas fa-phone-alt text-muted"></i>{{ $v->phone }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="vendor-balance-pill">Rs. {{ number_format((float) $v->opening_balance, 2) }}</span>
                            </td>
                            <td class="vendor-address-text">{{ Str::limit($v->address, 35) ?: '—' }}</td>
                            <td class="text-end pe-4 vendor-action-cell">
                                <div class="vendor-action-wrap">
                                    @include('admin_panel.partials.action_buttons', [
                                        'editRoute' => 'javascript:void(0)',
                                        'deleteRoute' => url('vendor/delete/' . $v->id),
                                        'editIsLink' => false,
                                        'permissions' => [
                                            'edit' => 'vendors.edit',
                                            'delete' => 'vendors.delete',
                                        ],
                                        'dataId' => $v->id,
                                    ])
                                </div>
                                <!-- Hidden inputs for reliable JS edit -->
                                <input type="hidden" class="v-name" value="{{ $v->name }}">
                                <input type="hidden" class="v-phone" value="{{ $v->phone }}">
                                <input type="hidden" class="v-balance" value="{{ $v->opening_balance }}">
                                <input type="hidden" class="v-address" value="{{ $v->address }}">
                            </td>
                        </tr>
                    @endforeach
                    <tr id="vendorNoMatchRow" style="display: none;">
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-search me-1"></i> No matching vendors found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View (< 768px) --}}
        <div class="mobile-vendor-cards">
            @foreach ($vendors as $key => $v)
                <div class="vendor-mcard"
                     data-name="{{ strtolower($v->name ?? '') }}"
                     data-phone="{{ strtolower($v->phone ?? '') }}"
                     data-address="{{ strtolower($v->address ?? '') }}"
                     data-balance="{{ (float) $v->opening_balance }}">
                    <div class="vendor-mcard-hdr">
                        <div class="d-flex align-items-center gap-2">
                            <div class="vendor-avatar">
                                {{ strtoupper(substr($v->name, 0, 1)) }}
                            </div>
                            <div class="vendor-mcard-title">{{ $v->name }}</div>
                        </div>
                        <span class="badge bg-light text-dark border">#{{ $key + 1 }}</span>
                    </div>

                    <div class="vendor-mcard-details">
                        @if ($v->phone)
                            <div><i class="fas fa-phone me-2 text-primary"></i> <strong>Phone:</strong> {{ $v->phone }}</div>
                        @endif
                        <div><i class="fas fa-wallet me-2 text-success"></i> <strong>Opening Balance:</strong> <span class="text-success fw-bold">Rs. {{ number_format((float) $v->opening_balance, 2) }}</span></div>
                        @if ($v->address)
                            <div><i class="fas fa-map-marker-alt me-2 text-muted"></i> <strong>Address:</strong> {{ Str::limit($v->address, 50) }}</div>
                        @endif
                    </div>

                    <div class="vendor-mcard-actions">
                        @include('admin_panel.partials.action_buttons', [
                            'editRoute' => 'javascript:void(0)',
                            'deleteRoute' => url('vendor/delete/' . $v->id),
                            'editIsLink' => false,
                            'permissions' => [
                                'edit' => 'vendors.edit',
                                'delete' => 'vendors.delete',
                            ],
                            'dataId' => $v->id,
                        ])
                    </div>

                    <!-- Hidden inputs for mobile JS edit -->
                    <input type="hidden" class="v-name" value="{{ $v->name }}">
                    <input type="hidden" class="v-phone" value="{{ $v->phone }}">
                    <input type="hidden" class="v-balance" value="{{ $v->opening_balance }}">
                    <input type="hidden" class="v-address" value="{{ $v->address }}">
                </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Add/Edit Vendor Modal --}}
<div class="modal fade" id="vendorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <form action="{{ url('vendor/store') }}" method="POST" id="vendorForm">
                @csrf
                <input type="hidden" id="vendor_id" name="id">

                <div class="modal-header bg-white px-4 py-3 border-bottom">
                    <h5 class="modal-title fw-bold text-dark" id="modalTitle"><i class="fas fa-truck text-primary me-2"></i>New Vendor</h5>
                    <button type="button" class="btn-close close" data-dismiss="modal" data-bs-dismiss="modal" onclick="closeVendorModal()" aria-label="Close" style="background: transparent; border: none; font-size: 1.5rem; line-height: 1; padding: 0 6px; cursor: pointer; opacity: 0.7;">&times;</button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="vname" class="form-label fw-semibold text-dark small">Vendor Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control px-3 py-2" name="name" id="vname" placeholder="Enter vendor name..." required style="border-radius: 10px; border: 1.5px solid #cbd5e1;" />
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="vphone" class="form-label fw-semibold text-dark small">Phone Number</label>
                            <input type="text" class="form-control px-3 py-2" name="phone" id="vphone" placeholder="Phone number..." style="border-radius: 10px; border: 1.5px solid #cbd5e1;" />
                        </div>
                        <div class="col-md-6">
                            <label for="opening_balance" class="form-label fw-semibold text-dark small">Opening Balance <span class="text-danger">*</span></label>
                            <input type="number" step="any" class="form-control px-3 py-2" name="opening_balance" id="opening_balance" placeholder="0.00" required style="border-radius: 10px; border: 1.5px solid #cbd5e1;" />
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="vaddress" class="form-label fw-semibold text-dark small">Full Address</label>
                        <textarea class="form-control px-3 py-2" name="address" id="vaddress" placeholder="Enter address details..." style="border-radius: 10px; border: 1.5px solid #cbd5e1; height: 90px;"></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-light px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-dismiss="modal" data-bs-dismiss="modal" onclick="closeVendorModal()" style="border-radius: 8px;">Cancel</button>
                    @canany(['vendors.create', 'vendors.edit'])
                        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm" style="border-radius: 8px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border: none;">
                            <i class="fas fa-check me-1"></i> Save Vendor
                        </button>
                    @endcanany
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    window.openVendorModal = function() {
        var modalEl = document.getElementById('vendorModal');
        if (!modalEl) return;

        try {
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.modal === 'function') {
                window.jQuery(modalEl).modal('show');
            }
        } catch (e) {
            console.error('Vendor modal show error:', e);
        }

        if (!modalEl.classList.contains('show')) {
            modalEl.style.display = 'block';
            modalEl.style.backgroundColor = 'rgba(15,23,42,0.55)';
            modalEl.removeAttribute('aria-hidden');
            modalEl.setAttribute('aria-modal', 'true');
            modalEl.classList.add('show');
            document.body.classList.add('modal-open');
        }
    };

    window.closeVendorModal = function() {
        var modalEl = document.getElementById('vendorModal');
        if (!modalEl) return;

        try {
            if (window.bootstrap && window.bootstrap.Modal) {
                var inst = window.bootstrap.Modal.getInstance(modalEl);
                if (inst) inst.hide();
            } else if (window.jQuery && window.jQuery.fn && typeof window.jQuery.fn.modal === 'function') {
                window.jQuery(modalEl).modal('hide');
            }
        } catch (e) {
            console.error('Vendor modal hide error:', e);
        }

        modalEl.classList.remove('show');
        modalEl.style.display = 'none';
        modalEl.style.backgroundColor = '';
        modalEl.setAttribute('aria-hidden', 'true');
        modalEl.removeAttribute('aria-modal');
        document.querySelectorAll('.modal-backdrop').forEach(function(el) {
            el.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    };

    window.openNewVendorModal = function() {
        var form = document.getElementById('vendorForm');
        if (form) form.reset();
        var idEl = document.getElementById('vendor_id');
        if (idEl) idEl.value = '';
        var titleEl = document.getElementById('modalTitle');
        if (titleEl) titleEl.innerHTML = '<i class="fas fa-truck text-primary me-2"></i>New Vendor';
        var balEl = document.getElementById('opening_balance');
        if (balEl) balEl.readOnly = false;
        window.openVendorModal();
    };

    // Real-time Vendor Filter (Desktop Table + Mobile Cards)
    (function() {
        var searchInput = document.getElementById('vendorSearchInput');
        var balanceFilter = document.getElementById('vendorBalanceFilter');
        var resetBtn = document.getElementById('btnResetVendorFilter');
        var countEl = document.getElementById('vendorShowingCount');
        var noMatchRow = document.getElementById('vendorNoMatchRow');
        var totalVendors = document.querySelectorAll('tr.vendor-row').length;

        function matchesVendor(el, q, balMode) {
            var name = el.getAttribute('data-name') || '';
            var phone = el.getAttribute('data-phone') || '';
            var address = el.getAttribute('data-address') || '';
            var balance = parseFloat(el.getAttribute('data-balance') || '0') || 0;

            var textMatch = !q || name.indexOf(q) !== -1 || phone.indexOf(q) !== -1 || address.indexOf(q) !== -1;
            var balMatch = true;
            if (balMode === 'positive') {
                balMatch = balance > 0;
            } else if (balMode === 'zero') {
                balMatch = balance === 0;
            }
            return textMatch && balMatch;
        }

        function filterVendors() {
            var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            var balMode = balanceFilter ? balanceFilter.value : 'all';
            var visibleCount = 0;

            document.querySelectorAll('tr.vendor-row').forEach(function(row) {
                var show = matchesVendor(row, q, balMode);
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.querySelectorAll('.vendor-mcard').forEach(function(card) {
                var show = matchesVendor(card, q, balMode);
                card.style.display = show ? '' : 'none';
            });

            if (countEl) {
                countEl.textContent = (q || balMode !== 'all')
                    ? 'Showing ' + visibleCount + ' of ' + totalVendors + ' entries'
                    : 'Showing ' + totalVendors + ' entries';
            }

            if (noMatchRow) {
                noMatchRow.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterVendors);
        if (balanceFilter) balanceFilter.addEventListener('change', filterVendors);
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (balanceFilter) balanceFilter.value = 'all';
                filterVendors();
                if (searchInput) searchInput.focus();
            });
        }
    })();
</script>

@endsection

@section('js')
<script>
    $(document).ready(function() {
        // Edit Vendor
        $(document).on('click', '.edit-btn', function(e) {
            e.preventDefault();
            const $container = $(this).closest('tr, .vendor-mcard');
            const id = $(this).data('id');

            const name = $container.find('.v-name').val();
            const phone = $container.find('.v-phone').val();
            const balance = $container.find('.v-balance').val();
            const address = $container.find('.v-address').val();

            $('#vendor_id').val(id);
            $('#vname').val(name);
            $('#vphone').val(phone);
            $('#opening_balance').val(balance).prop('readonly', false);
            $('#vaddress').val(address);

            $('#modalTitle').html('<i class="fas fa-edit text-primary me-2"></i>Edit Vendor');
            window.openVendorModal();
        });

        // Guard DataTable init so errors cannot block modal buttons
        try {
            if ($.fn && $.fn.DataTable) {
                if ($.fn.DataTable.isDataTable('.datanew')) {
                    $('.datanew').DataTable().destroy();
                }
                $('.datanew').DataTable({
                    "pageLength": 10,
                    "order": [],
                    "language": {
                        "search": "",
                        "searchPlaceholder": "Search vendors..."
                    },
                    "dom": "<'row mb-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                });
            }
        } catch (e) {
            console.error('Vendor DataTable init error:', e);
        }
    });
</script>
@endsection
