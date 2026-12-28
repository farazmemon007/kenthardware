@extends('admin_panel.layout.app')

@section('content')
<script>document.body.classList.add('qb-fullscreen-mode');</script>
<style>
    /* ==========================================================
       QUICKBOOKS POS "SALES RECEIPT" PIXEL-PERFECT REPLICA
       ========================================================== */
    html, body {
        overflow: hidden !important;
        height: 100vh !important;
        max-height: 100vh !important;
        margin: 0 !important;
        padding: 0 !important;
        background-color: #090e1a !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }

    .container-scroller {
        height: 100vh !important;
        max-height: 100vh !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .rt_nav_header {
        flex: 0 0 auto !important;
        margin-bottom: 0 !important;
    }

    footer {
        display: none !important;
    }

    .app-page-body, .main-content, .content-wrapper, .main-panel {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        height: 100% !important;
        max-height: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }

    /* Fullscreen Mode (toggles off ERP navbar for true 100% full screen) */
    body.qb-fullscreen-mode .rt_nav_header {
        display: none !important;
    }
    body.qb-fullscreen-mode .app-page-body {
        height: 100vh !important;
        max-height: 100vh !important;
    }

    /* Outer Window Container: Occupies full remaining viewport without borders or empty margins */
    .qb-window {
        flex: 1 1 0% !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 0 !important;
        height: 100% !important;
        max-height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        overflow: hidden !important;
    }

    /* 1. Top Window Title Bar (Navy Blue / Odoo POS Style Multi-Order Strip) */
    .qb-title-bar {
        height: 34px !important;
        min-height: 34px !important;
        flex: 0 0 34px !important;
        background: linear-gradient(180deg, #18385e 0%, #102641 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 8px 0 12px;
        user-select: none;
        border-bottom: 1px solid #0a192b;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }

    .qb-title-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
        font-weight: 600;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .qb-title-tabs::-webkit-scrollbar {
        display: none;
    }

    .qb-title-text {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        color: #ffffff;
        white-space: nowrap;
        margin-right: 2px;
    }

    .qb-title-divider {
        width: 1px;
        height: 18px;
        background: rgba(255, 255, 255, 0.22);
        margin: 0 4px;
        flex-shrink: 0;
    }

    .qb-orders-label {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #93c5fd;
        white-space: nowrap;
        margin-right: 2px;
    }

    .qb-order-tabs-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    /* Odoo POS Order Pill Button */
    .qb-order-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #e2ecf8;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease;
        white-space: nowrap;
        line-height: 1.2;
    }
    .qb-order-tab:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.45);
        transform: translateY(-1px);
    }
    .qb-order-tab.active {
        background: #ffffff !important;
        color: #0f2744 !important;
        font-weight: 800 !important;
        border-color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
    }

    /* Item count badge inside tab */
    .qb-order-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        background: #0284c7;
        color: #ffffff;
        line-height: 1;
    }
    .qb-order-tab.active .qb-order-badge {
        background: #0f2744;
        color: #ffffff;
    }

    /* Discard / Close cross button */
    .qb-order-tab-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: bold;
        line-height: 1;
        margin-left: 2px;
        opacity: 0.65;
        transition: all 0.12s ease;
        cursor: pointer;
    }
    .qb-order-tab-close:hover {
        background: #ef4444;
        color: #ffffff !important;
        opacity: 1 !important;
        transform: scale(1.15);
    }

    /* Circular Add Button (+) */
    .qb-btn-add-order {
        width: 22px;
        height: 22px;
        min-width: 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00b4b0 0%, #008784 100%);
        border: 1px solid #006b68;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
        transition: all 0.16s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 0;
        flex-shrink: 0;
    }
    .qb-btn-add-order:hover {
        background: linear-gradient(135deg, #00cbca 0%, #009d9a 100%);
        transform: scale(1.12);
        box-shadow: 0 2px 8px rgba(0, 180, 176, 0.5);
    }

    .qb-win-close-btn {
        width: 20px;
        height: 18px;
        background: #c34343;
        border: 1px solid #7a1e1e;
        border-radius: 2px;
        color: #ffffff;
        font-size: 12px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
    }
    .qb-win-close-btn:hover {
        background: #e02424;
        color: #fff;
    }

    .qb-win-tool-btn {
        width: 20px;
        height: 18px;
        background: #234d7c;
        border: 1px solid #123257;
        border-radius: 2px;
        color: #ffffff;
        font-size: 10px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        padding: 0;
        transition: background 0.15s;
    }
    .qb-win-tool-btn:hover {
        background: #3970b1;
        color: #ffffff;
    }

    /* 2. Sub-Header: Search & Actions Strip */
    .qb-subheader-bar {
        height: 38px !important;
        min-height: 38px !important;
        flex: 0 0 38px !important;
        background: linear-gradient(180deg, #edf3fa 0%, #d4e0ee 100%);
        border-bottom: 1px solid #b2c5dc;
        display: flex;
        align-items: center;
        padding: 0 10px;
        gap: 10px;
    }

    /* Green "I Want to... ▼" Button */
    .qb-btn-iwantto {
        background: linear-gradient(180deg, #53af41 0%, #35832a 100%);
        border: 1px solid #286c1f;
        border-radius: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        padding: 4px 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        white-space: nowrap;
        user-select: none;
    }
    .qb-btn-iwantto:hover {
        filter: brightness(1.08);
        color: #ffffff;
    }

    /* Input Search Wrappers */
    .qb-search-box-wrap {
        position: relative;
        flex: 1;
        max-width: 420px;
    }

    .qb-search-input {
        width: 100%;
        height: 27px;
        padding: 2px 26px 2px 8px;
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        background: #ffffff;
        border: 1px solid #8ca4c3;
        border-radius: 3px;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        outline: none;
    }
    .qb-search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }
    .qb-search-input::placeholder {
        color: #72849a;
        font-style: italic;
        font-size: 12px;
    }

    .qb-input-caret {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        color: #4b78aa;
        font-size: 11px;
        pointer-events: auto;
        cursor: pointer;
        z-index: 5;
        padding: 4px;
        transition: color 0.15s ease;
    }
    .qb-input-caret:hover {
        color: #1e3a8a;
    }

    /* Autocomplete Dropdown */
    .qb-autocomplete-dropdown {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        right: 0;
        max-height: 320px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #7c98b9;
        border-radius: 4px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
        z-index: 1050;
        display: none;
    }

    .qb-autocomplete-item {
        padding: 6px 10px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .qb-autocomplete-item:hover, .qb-autocomplete-item.selected {
        background-color: #eaf2fc;
    }

    /* Multi-Column Product Autocomplete Dropdown (QuickBooks Style) */
    #qbItemSearchResults.qb-item-autocomplete-dropdown {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        right: auto;
        width: calc(100vw - 132px);
        max-width: calc(100vw - 132px);
        min-width: 720px;
        max-height: 460px;
        background: #ffffff;
        border: 1.5px solid #64748b;
        border-radius: 4px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.32), 0 3px 10px rgba(15, 23, 42, 0.15);
        z-index: 2500;
        display: none;
        overflow: hidden;
        padding: 0;
    }

    .qb-dropdown-header {
        height: 28px;
        flex: 0 0 28px;
        user-select: none;
    }

    .qb-dropdown-table-wrap {
        max-height: 400px;
        overflow-y: auto;
        overflow-x: auto;
        background: #ffffff;
    }

    .qb-dropdown-table {
        width: 100%;
        min-width: 980px;
        border-collapse: collapse;
        table-layout: auto;
        margin-bottom: 0;
    }

    .qb-dropdown-table thead th {
        background: linear-gradient(180deg, #edf2f7 0%, #cbd5e1 100%);
        border-bottom: 2px solid #64748b;
        border-right: 1px solid #94a3b8;
        color: #0f172a !important;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        height: 24px !important;
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        text-align: left;
        white-space: nowrap;
        user-select: none;
        position: sticky;
        top: 0;
        z-index: 5;
    }

    .qb-dropdown-table thead th:last-child {
        border-right: none;
    }

    .qb-dropdown-table tbody td {
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        border-bottom: 1px solid #cbd5e1;
        border-right: 1px solid #e2e8f0;
        font-size: 17px;
        color: #0f172a !important;
        vertical-align: middle;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .qb-dropdown-table tbody td:last-child {
        border-right: none;
    }

    .qb-dropdown-thumb {
        width: 24px;
        height: 24px;
        object-fit: cover;
        border-radius: 3px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        display: inline-block;
        vertical-align: middle;
    }

    .qb-col-resizer {
        position: absolute;
        top: 0;
        right: 0;
        width: 6px;
        height: 100%;
        cursor: col-resize;
        user-select: none;
        z-index: 20;
    }
    .qb-col-resizer:hover,
    .qb-col-resizer.resizing {
        background: rgba(37, 99, 235, 0.45);
    }

    .qb-dropdown-table tbody tr.qb-product-search-item {
        cursor: pointer;
        transition: background-color 0.1s ease;
    }

    /* Strip background (Zebra Striping) */
    .qb-dropdown-table tbody tr.qb-product-search-item:nth-child(odd) {
        background-color: #ffffff !important;
    }
    .qb-dropdown-table tbody tr.qb-product-search-item:nth-child(odd) td {
        background-color: #ffffff;
    }

    .qb-dropdown-table tbody tr.qb-product-search-item:nth-child(even) {
        background-color: #edf4fc !important;
    }
    .qb-dropdown-table tbody tr.qb-product-search-item:nth-child(even) td {
        background-color: #edf4fc;
    }

    /* Hover */
    .qb-dropdown-table tbody tr.qb-product-search-item:hover,
    .qb-dropdown-table tbody tr.qb-product-search-item:hover td {
        background-color: #dbeafe !important;
    }

    /* Selected Row */
    .qb-dropdown-table tbody tr.qb-product-search-item.selected,
    .qb-dropdown-table tbody tr.qb-product-search-item.selected td {
        background-color: #bfdbfe !important;
        color: #0f172a;
    }

    tr.qb-autocomplete-item {
        display: table-row !important;
        padding: 0 !important;
        border-bottom: none !important;
    }

    /* Odoo Style Customer Picker Modal & Cards */
    .modal-odoo-customer-dialog {
        max-width: 1120px;
    }
    .odoo-cust-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 12px;
        padding: 4px;
    }
    .odoo-customer-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .odoo-customer-card:hover {
        border-color: #1b4273;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(27, 66, 115, 0.12);
    }
    .odoo-customer-card.is-active-customer {
        border-color: #059669 !important;
        background-color: #f0fdf4 !important;
        box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.25);
    }
    .odoo-card-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
        box-shadow: 0 2px 4px rgba(0,0,0,0.12);
    }
    .odoo-card-name {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.25;
        text-transform: capitalize;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .odoo-card-meta {
        font-size: 12px;
        color: #475569;
        margin-top: 4px;
    }
    .odoo-card-footer {
        border-top: 1px dashed #e2e8f0;
        margin-top: 10px;
        padding-top: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .qb-odoo-customer-btn {
        height: 28px;
        font-size: 14px;
        font-weight: 700;
        padding: 0 10px;
        background: #ffffff;
        border: 1px solid #93c5fd;
        color: #1e40af;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }
    .qb-odoo-customer-btn:hover {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #1d4ed8;
    }
    .qb-odoo-customer-btn kbd {
        background: rgba(30, 64, 175, 0.12);
        color: #1e40af;
        font-size: 9px;
        padding: 1px 4px;
        border-radius: 3px;
        border: 1px solid #bfdbfe;
        margin-left: 2px;
    }

    /* Icon Buttons on Far Right of Subheader */
    .qb-icon-btn {
        width: 26px;
        height: 26px;
        background: linear-gradient(180deg, #5da0e8 0%, #2e71bd 100%);
        border: 1px solid #1c528f;
        border-radius: 3px;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.15);
    }
    .qb-icon-btn:hover {
        filter: brightness(1.1);
        color: #fff;
    }

    /* 3. Customer Status Banner */
    .qb-status-banner {
        min-height: 34px !important;
        height: auto !important;
        flex: 0 0 auto !important;
        background: #fbfdff;
        border-bottom: 1px solid #cbd7e6;
        padding: 3px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        user-select: none;
    }
    .qb-status-banner > div:first-child {
        min-width: 0;
        flex: 1 1 auto;
    }
    .qb-status-banner > div:last-child {
        flex-shrink: 0;
        flex-wrap: wrap;
    }

    /* Form Wrapper: stretches to fill all vertical space inside window */
    #saleForm {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
    }

    /* 4. Main Body: Split Sidebar & Grid Table */
    .qb-main-split {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        height: 100% !important;
        display: flex !important;
        overflow: hidden !important;
        background: #ffffff;
    }

    /* Left Action Sidebar */
    .qb-left-sidebar {
        width: clamp(146px, 11.5vw, 178px) !important;
        flex: 0 0 clamp(146px, 11.5vw, 178px) !important;
        height: 100% !important;
        background: linear-gradient(180deg, #dbe4ee 0%, #cbd8e8 100%);
        border-right: 1px solid #adc1d7;
        padding: 8px 6px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        overflow-y: auto;
    }

    /* Glossy Blue Vertical Button */
    .qb-side-btn {
        background: linear-gradient(180deg, #5ea5ee 0%, #3077c1 48%, #2061a9 52%, #195293 100%);
        border: 1px solid #15457a;
        border-radius: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.45), 0 2px 3px rgba(0, 0, 0, 0.2);
        color: #ffffff !important;
        font-weight: 700;
        font-size: clamp(12px, 0.85vw, 14px) !important;
        text-align: center;
        padding: 7px 6px;
        white-space: normal;
        word-break: normal;
        cursor: pointer;
        user-select: none;
        line-height: 1.25;
        text-decoration: none;
        display: block;
        width: 100%;
        transition: filter 0.1s ease;
    }
    .qb-side-btn:hover {
        filter: brightness(1.1);
        text-decoration: none;
    }
    .qb-side-btn:active {
        background: linear-gradient(180deg, #195293 0%, #2061a9 50%, #3077c1 100%);
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.35);
    }

    /* Right Main Table Area */
    .qb-table-pane {
        flex: 1 1 0% !important;
        min-width: 0 !important;
        min-height: 0 !important;
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        background: #ffffff;
        position: relative;
    }

    .qb-table-scroll {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: auto !important;
        background: #ffffff;
    }

    .qb-table-scroll::-webkit-scrollbar,
    .qb-left-sidebar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .qb-table-scroll::-webkit-scrollbar-track,
    .qb-left-sidebar::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    .qb-table-scroll::-webkit-scrollbar-thumb,
    .qb-left-sidebar::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 3px;
    }

    /* QuickBooks Table Grid - 100% Full-Width Responsive Across Entire Row */
    .qb-grid-table {
        width: 100% !important;
        min-width: 100% !important;
        border-collapse: collapse !important;
        table-layout: auto !important;
    }

    .qb-grid-table th {
        background: linear-gradient(180deg, #f7f9fc 0%, #e2eaf3 100%);
        border-bottom: 1px solid #aebfd4;
        border-right: 1px solid #c9d7e5;
        color: #193452;
        font-size: 1rem;
        font-weight: 700;
        height: 24px !important;
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        text-align: left;
        white-space: nowrap;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        user-select: none;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .qb-grid-table td {
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #edf2f7;
        font-size: 1rem;
        color: #1a202c;
        vertical-align: middle;
        white-space: nowrap;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        max-width: 0;
        cursor: pointer;
    }
    .qb-grid-table td > div,
    .qb-grid-table td > span {
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Column Width Proportions & Alignments (Auto-fit content & fill 100% row width) */
    .qb-grid-table th.col-item-no, .qb-grid-table td.col-item-no { width: 1%; min-width: 72px; white-space: nowrap; }
    .qb-grid-table th.col-image, .qb-grid-table td.col-image { width: 1%; min-width: 58px; text-align: center; padding: 2px 4px !important; }
    .qb-grid-table th.col-item-name, .qb-grid-table td.col-item-name { width: auto; min-width: 160px; font-weight: 700; }
    .qb-grid-table th.col-vendor-desc, .qb-grid-table td.col-vendor-desc { width: auto; min-width: 130px; }
    .qb-grid-table th.col-attribute, .qb-grid-table td.col-attribute { width: 1%; min-width: 100px; white-space: nowrap; }
    .qb-grid-table th.col-size, .qb-grid-table td.col-size { width: 1%; min-width: 100px; white-space: nowrap; }
    .qb-grid-table th.col-qty, .qb-grid-table td.col-qty { width: 1%; min-width: 76px; white-space: nowrap; text-align: right; }
    .qb-grid-table th.col-price, .qb-grid-table td.col-price { width: 1%; min-width: 84px; white-space: nowrap; text-align: right; }
    .qb-grid-table td.col-price {
        padding: 2px 4px !important;
        position: relative;
    }
    .qb-price-inline-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        width: 100%;
        gap: 3px;
    }
    .qb-price-inline-input {
        width: 100%;
        min-width: 60px;
        max-width: 85px;
        height: 25px;
        padding: 1px 5px;
        font-size: 1rem;
        font-weight: 600;
        text-align: right;
        color: inherit;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 3px;
        transition: all 0.12s ease;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.2;
    }
    .qb-price-inline-input:hover {
        border-color: #94a3b8;
        background-color: rgba(255, 255, 255, 0.75);
        cursor: text;
    }
    .qb-price-inline-input:focus {
        border-color: #2563eb !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25) !important;
        cursor: text;
    }
    .qb-price-inline-input.qb-price-invalid,
    .qb-price-inline-input.qb-price-invalid:focus,
    .qb-price-inline-input.qb-price-invalid:hover {
        border: 2px solid #dc2626 !important;
        background-color: #fef2f2 !important;
        color: #b91c1c !important;
        box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2) !important;
    }
    .qb-price-inline-input::-webkit-outer-spin-button,
    .qb-price-inline-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .qb-price-inline-input[type=number],
    .qb-qty-inline-input[type=number] {
        -moz-appearance: textfield;
    }
    .qb-qty-inline-input {
        width: 56px;
        height: 25px;
        padding: 1px 4px;
        font-size: 1rem;
        font-weight: 700;
        text-align: right;
        color: inherit;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 3px;
        transition: all 0.12s ease;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.2;
    }
    .qb-qty-inline-input:hover {
        border-color: #94a3b8;
        background-color: rgba(255, 255, 255, 0.75);
        cursor: text;
    }
    .qb-qty-inline-input:focus {
        border-color: #2563eb !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25) !important;
        cursor: text;
    }
    .qb-sales-desc-inline-input {
        width: 100%;
        min-width: 110px;
        height: 25px;
        padding: 1px 6px;
        font-size: 1rem;
        font-weight: 500;
        color: inherit;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 3px;
        transition: all 0.12s ease;
        cursor: pointer;
        font-family: inherit;
        line-height: 1.2;
    }
    .qb-sales-desc-inline-input:hover {
        border-color: #94a3b8;
        background-color: rgba(255, 255, 255, 0.75);
        cursor: text;
    }
    .qb-sales-desc-inline-input:focus {
        border-color: #2563eb !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        outline: none !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25) !important;
        cursor: text;
    }
    .qb-manual-total-input {
        width: 100%;
        min-width: 70px;
        max-width: 110px;
        height: 25px;
        padding: 1px 5px;
        border: 1px solid #94a3b8;
        border-radius: 3px;
        color: #0f172a;
        background: #ffffff;
        font: inherit;
    }
    .qb-manual-total-input:focus {
        border-color: #2563eb;
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
    }
    .qb-grid-table th.col-ext-price, .qb-grid-table td.col-ext-price { width: 1%; min-width: 92px; white-space: nowrap; text-align: right; font-weight: 700; }
    .qb-grid-table th.col-sales-desc, .qb-grid-table td.col-sales-desc { width: auto; min-width: 170px; }

    /* Product Thumbnail Cell Styles */
    .qb-row-thumb {
        width: 32px;
        height: 32px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        cursor: pointer;
        display: inline-block;
        vertical-align: middle;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .qb-row-thumb:hover {
        transform: scale(1.25);
        box-shadow: 0 3px 8px rgba(0,0,0,0.22);
        border-color: #3b82f6;
        z-index: 5;
        position: relative;
    }
    .qb-no-image-thumb {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        background: #f1f5f9;
        border: 1px dashed #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        color: #94a3b8;
        cursor: pointer;
        vertical-align: middle;
        margin: 0 auto;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .qb-no-image-thumb:hover {
        background: #e2e8f0;
        border-color: #94a3b8;
        color: #64748b;
    }

    /* Zebra Striping for Main Receipt Grid */
    .qb-grid-table tbody tr.qb-row-odd td {
        background-color: #ffffff;
    }
    .qb-grid-table tbody tr.qb-row-even td {
        background-color: #dce8f8;
    }
    .qb-grid-table tbody tr[data-uid]:hover td {
        background-color: #dbeafe;
    }

    /* Active Row Highlight: Pastel Mint Green */
    .qb-grid-table tr.qb-active-row td {
        background-color: #d5eed7 !important;
        color: #111827 !important;
    }

    /* Return Row: Bold Red */
    .qb-grid-table tr.qb-return-row td {
        color: #cc0000 !important;
        font-weight: 600;
    }

    /* Sub-text under Return Item / Size */
    .qb-row-subtext {
        font-size: 10.5px;
        margin-top: 2px;
        line-height: 1.2;
    }
    .qb-return-badge {
        color: #cc0000;
        font-weight: 700;
    }
    .qb-pcode-text {
        color: #4b5563;
        font-weight: 600;
        font-family: monospace;
    }

    /* In-Row Action Toolbar Attached to Selected Row */
    .qb-inrow-actionbar {
        background: #d5eed7;
        padding: 4px 8px;
        border-bottom: 1px solid #b7dcbb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .qb-row-btn {
        background: linear-gradient(180deg, #5398e0 0%, #266cb7 100%);
        border: 1px solid #1b508d;
        border-radius: 3px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 10.5px;
        padding: 2px 8px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.15);
        user-select: none;
    }
    .qb-row-btn:hover {
        filter: brightness(1.12);
    }
    .qb-row-btn:active {
        background: #1b508d;
    }

    /* 5. Bottom Summary Section (Compact, Space-Saving & Clean Modern POS Style) */
    .qb-summary-wrapper {
        flex: 0 0 auto !important;
        padding: 4px 12px !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        background: #f8fafc !important;
        border-top: 1px solid #e2e8f0 !important;
        min-height: 32px !important;
        gap: 12px !important;
        flex-wrap: wrap !important;
    }

    .qb-summary-stats-strip {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
    }
    .qb-stat-chip {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        background: rgba(255, 255, 255, 0.12) !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        border-radius: 4px !important;
        padding: 2px 7px !important;
        font-size: 11.5px !important;
        line-height: 1.2 !important;
        color: #cbd5e1 !important;
    }
    .qb-stat-chip.qb-chip-ret {
        background: rgba(239, 68, 68, 0.2) !important;
        border-color: rgba(248, 113, 113, 0.45) !important;
    }
    .qb-stat-lbl {
        font-weight: 500 !important;
        color: #cbd5e1 !important;
    }
    .qb-stat-num {
        font-weight: 700 !important;
        color: #ffffff !important;
    }

    .qb-summary-fin-strip {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 16px !important;
        flex-wrap: wrap !important;
    }
    .qb-fin-item {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        font-size: 13px !important;
        line-height: 1.2 !important;
        color: #334155 !important;
    }
    .qb-fin-lbl {
        font-weight: 500 !important;
        color: #64748b !important;
    }
    .qb-fin-val {
        font-weight: 700 !important;
        color: #0f172a !important;
    }
    .qb-fin-total-box {
        display: inline-flex !important;
        align-items: baseline !important;
        gap: 6px !important;
    }
    .qb-fin-total-lbl {
        font-size: 1.1rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
    }
    .qb-fin-total-val {
        font-size: 1.1rem !important;
        font-weight: 900 !important;
        color: #0f172a !important;
    }

    /* 6. Bottom Payment Tabs Strip */
    .qb-payment-bar {
        height: 38px !important;
        min-height: 38px !important;
        flex: 0 0 38px !important;
        background: linear-gradient(180deg, #dce5f1 0%, #cbd8e8 100%);
        border-top: 1px solid #b2c5dc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px;
    }

    .qb-payment-tabs-group {
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .qb-pay-tab {
        background: linear-gradient(180deg, #4f96e2 0%, #2566b0 100%);
        border: 1px solid #1a4d87;
        border-radius: 4px;
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem !important;
        padding: 5px 16px;
        cursor: pointer;
        user-select: none;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    .qb-pay-tab:hover {
        filter: brightness(1.08);
    }
    .qb-pay-tab.active {
        background: linear-gradient(180deg, #74b3f5 0%, #3e88dc 50%, #2974ca 51%, #1f64b4 100%) !important;
        border: 1px solid #14437a;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.25), 0 1px 0 rgba(255, 255, 255, 0.4) !important;
    }
    .qb-pay-tab[data-method="split"] {
        background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%);
        border-color: #0369a1;
    }
    .qb-pay-tab[data-method="credit"] {
        background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%);
        border-color: #b45309;
    }
    .qb-pay-tab[data-method="account"] {
        background: linear-gradient(180deg, #6366f1 0%, #4338ca 100%);
        border-color: #3730a3;
    }

    .qb-amount-due-banner {
        display: flex;
        align-items: baseline;
        gap: 12px;
    }
    .qb-due-label {
        font-size: 18px;
        font-weight: 800;
        color: #cc0000;
        letter-spacing: -0.3px;
    }
    .qb-due-value {
        font-size: 23px;
        font-weight: 800;
        color: #cc0000;
    }

    .qb-amount-due-banner.qb-banner-refund-mode {
        background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%) !important;
        border: 2px solid #ef4444 !important;
        border-radius: 6px !important;
        padding: 2px 14px !important;
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.45) !important;
    }
    .qb-amount-due-banner.qb-banner-refund-mode .qb-due-label {
        color: #fef08a !important;
        font-size: 16px !important;
    }
    .qb-amount-due-banner.qb-banner-refund-mode .qb-due-value {
        color: #ffffff !important;
        font-size: 24px !important;
    }

    /* 7. Bottom Dark Slate Command Bar */
    .qb-command-bar {
        height: 42px !important;
        min-height: 42px !important;
        flex: 0 0 42px !important;
        background: linear-gradient(180deg, #273e57 0%, #1c2d40 100%);
        border-top: 1px solid #142231;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 12px;
        gap: 8px;
    }

    .qb-cmd-btn-dark {
        background: linear-gradient(180deg, #3f5d7f 0%, #273d57 100%);
        border: 1px solid #1a2a3e;
        color: #e2eaf4;
        border-radius: 4px;
        padding: 5px 16px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }
    .qb-cmd-btn-dark:hover {
        filter: brightness(1.15);
        color: #ffffff;
    }

    .qb-cmd-btn-blue {
        background: linear-gradient(180deg, #5398e0 0%, #256bb6 100%);
        border: 1px solid #194f8b;
        color: #ffffff;
        border-radius: 4px;
        padding: 5px 18px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    .qb-cmd-btn-blue:hover {
        filter: brightness(1.12);
        color: #ffffff;
    }
    .qb-cmd-btn-blue:disabled, .qb-cmd-btn-dark:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    :root {
        --qb-catalog-width: clamp(540px, 60vw, 95vw);
    }

    /* ==========================================================
       CATALOG SIDE PANEL (SLIDE-IN RIGHT DRAWER - IMAGE 1)
       ========================================================== */
    .qb-catalog-panel {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: var(--qb-catalog-width, 60vw) !important;
        max-width: 95vw !important;
        height: 100vh !important;
        background: #f8fafc !important; /* Odoo Clean POS Canvas */
        z-index: 1060 !important;
        box-shadow: -8px 0 30px rgba(15, 23, 42, 0.25) !important;
        display: flex !important;
        flex-direction: column !important;
        transform: translateX(100%) !important;
        transition: transform 0.26s cubic-bezier(0.16, 1, 0.3, 1) !important;
        border-left: 3px solid #714b67 !important; /* Odoo Signature Plum Accent */
    }
    .qb-catalog-panel.open {
        transform: translateX(0) !important;
    }

    .qb-catalog-backdrop {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background: rgba(15, 23, 42, 0.45) !important;
        z-index: 1055 !important;
        display: none !important;
        backdrop-filter: blur(2px) !important;
    }
    .qb-catalog-backdrop.open {
        display: block !important;
    }

    /* Odoo Top Bar Catalog Slider Button */
    .qb-catalog-top-toggle-btn {
        height: 28px;
        background: linear-gradient(180deg, #714b67 0%, #53334c 100%);
        color: #ffffff;
        border: 1px solid #3d2337;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 10px;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .qb-catalog-top-toggle-btn:hover {
        background: linear-gradient(180deg, #86597b 0%, #714b67 100%);
        color: #ffffff;
    }
    .qb-catalog-top-toggle-btn kbd {
        background: rgba(0, 0, 0, 0.35);
        color: #f3e8ff;
        font-size: 9px;
        padding: 1px 4px;
        border-radius: 3px;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
    .qb-catalog-top-toggle-btn.active {
        background: linear-gradient(180deg, #dc2626 0%, #b91c1c 100%);
        border-color: #991b1b;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .qb-banner-toggle-btn {
        background: #ffffff;
        border: 1.5px solid #714b67;
        color: #714b67;
        font-size: 14px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }
    .qb-banner-toggle-btn:hover {
        background: #fdf2f8;
        color: #53334c;
    }
    .qb-banner-toggle-btn.active {
        background: #dc2626;
        border-color: #b91c1c;
        color: #ffffff;
    }

    /* Invisible hover sensor along the right edge of the device screen */
    .qb-right-edge-sensor {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        width: 18px !important;
        height: 100vh !important;
        z-index: 1049 !important;
        background: transparent !important;
        pointer-events: auto !important;
    }
    body.catalog-open .qb-right-edge-sensor {
        display: none !important;
        pointer-events: none !important;
    }

    /* Floating handle on the right edge of the screen */
    .qb-floating-catalog-handle {
        position: fixed !important;
        top: 45% !important;
        right: 0 !important;
        transform: translateY(-50%) translateX(100%) !important;
        z-index: 1050 !important;
        background: linear-gradient(180deg, #714b67 0%, #53334c 100%) !important;
        color: #ffffff !important;
        border: 1px solid #3d2337 !important;
        border-right: none !important;
        border-radius: 8px 0 0 8px !important;
        padding: 14px 9px !important;
        cursor: pointer !important;
        box-shadow: -3px 3px 12px rgba(0, 0, 0, 0.25) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        gap: 8px !important;
        user-select: none !important;
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), right 0.28s cubic-bezier(0.16, 1, 0.3, 1), background 0.15s ease, box-shadow 0.25s ease !important;
    }
    .qb-right-edge-sensor:hover + .qb-floating-catalog-handle,
    .qb-floating-catalog-handle:hover,
    .qb-floating-catalog-handle.qb-handle-revealed {
        transform: translateY(-50%) translateX(0) !important;
        box-shadow: -5px 4px 18px rgba(113, 75, 103, 0.45), 0 0 10px rgba(113, 75, 103, 0.3) !important;
    }
    .qb-floating-catalog-handle:hover {
        background: linear-gradient(180deg, #86597b 0%, #714b67 100%) !important;
        padding-left: 12px !important;
        color: #ffffff !important;
    }
    .qb-floating-catalog-handle .qb-handle-label {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        letter-spacing: 1px;
        font-size: 11px;
        font-weight: 800;
        color: #ffffff;
    }
    body.catalog-open .qb-floating-catalog-handle {
        right: var(--qb-catalog-width, 60vw) !important;
        transform: translateY(-50%) translateX(0) !important;
        background: linear-gradient(180deg, #dc2626 0%, #991b1b 100%) !important;
        border-color: #7f1d1d !important;
    }

    .active-btn-glow {
        box-shadow: 0 0 10px rgba(113, 75, 103, 0.8), inset 0 1px 0 rgba(255, 255, 255, 0.6) !important;
        border-color: #a855f7 !important;
    }
    .qb-catalog-header {
        background: linear-gradient(180deg, #714b67 0%, #53334c 100%) !important; /* Odoo Signature Plum */
        color: #ffffff !important;
        padding: 9px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        font-size: 1rem;
        flex: 0 0 auto;
        border-bottom: 2px solid #3d2337;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }
    .qb-catalog-header-btn {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        font-size: 12px;
        cursor: pointer;
        padding: 3px 10px;
        border-radius: 4px;
        transition: all 0.15s;
    }
    .qb-catalog-header-btn:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.3);
    }
    .qb-cat-tiles-wrapper {
        background: #ffffff !important;
        padding: 8px 10px;
        border-bottom: 1px solid #e2e8f0;
        flex: 0 0 auto;
        max-height: 180px;
        overflow-y: auto;
    }
    .qb-cat-tiles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(105px, 1fr));
        gap: 6px;
    }
    .qb-cat-tile {
        padding: 8px 6px;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        text-align: center;
        user-select: none;
        line-height: 1.25;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        word-break: break-word;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: all 0.15s ease;
    }
    .qb-cat-tile:hover {
        background: #fdf2f8;
        border-color: #714b67;
        color: #714b67;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(113, 75, 103, 0.12);
    }
    .qb-cat-tile.active {
        background: #714b67 !important;
        border-color: #53334c !important;
        color: #ffffff !important;
        box-shadow: 0 3px 8px rgba(113, 75, 103, 0.35) !important;
    }
    .qb-cat-tile.all-tile {
        background: #f0fdfa;
        color: #0f766e;
        border: 1.5px dashed #0d9488;
        font-weight: 800;
    }
    .qb-cat-tile.all-tile:hover {
        background: #ccfbf1;
        color: #115e59;
        border-color: #0f766e;
    }
    .qb-cat-tile.all-tile.active {
        background: #00a09d !important; /* Odoo Teal */
        border-color: #007977 !important;
        color: #ffffff !important;
        border-style: solid !important;
        box-shadow: 0 3px 8px rgba(0, 160, 157, 0.35) !important;
    }
    .qb-catalog-search-bar {
        padding: 8px 10px;
        background: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        flex: 0 0 auto;
        position: relative;
    }
    .qb-catalog-search-bar input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 32px 6px 10px;
        font-size: 1rem;
        color: #0f172a;
        outline: none;
        transition: all 0.15s ease;
    }
    .qb-catalog-search-bar input:focus {
        border-color: #714b67;
        box-shadow: 0 0 0 3px rgba(113, 75, 103, 0.15);
        background: #ffffff;
    }
    .qb-catalog-search-bar i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 1rem;
    }
    /* Catalog Sub-Toolbar: Items Count & Price Toggle Slider */
    .qb-catalog-toolbar {
        padding: 5px 12px;
        background: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 1rem;
        flex: 0 0 auto;
        user-select: none;
    }
    .qb-toggle-price-label {
        font-size: 1rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
    }
    /* Compact Odoo style toggle switch slider */
    .qb-switch {
        position: relative;
        display: inline-block;
        width: 32px;
        height: 18px;
        margin: 0;
    }
    .qb-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .qb-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 20px;
    }
    .qb-slider:before {
        position: absolute;
        content: "";
        height: 14px;
        width: 14px;
        left: 2px;
        bottom: 2px;
        background-color: #ffffff;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.25);
    }
    .qb-switch input:checked + .qb-slider {
        background-color: #714b67; /* Odoo signature Plum */
    }
    .qb-switch input:checked + .qb-slider:before {
        transform: translateX(14px);
    }
    /* Hide prices state */
    #qbCatalogPanel.hide-prices .qb-card-price {
        display: none !important;
    }
    #qbCatalogPanel.hide-prices .qb-prod-card {
        min-height: 88px !important;
    }
    .qb-prod-grid {
        flex: 1 1 0%;
        min-height: 0;
        overflow-y: auto;
        padding: 10px 8px;
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* At least 3 products in a row on desktop */
        gap: 8px;
        align-content: start;
        background: #f8fafc;
    }
    @media (min-width: 1550px) {
        .qb-prod-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }
    }
    @media (max-width: 991px) {
        :root {
            --qb-catalog-width: 82vw;
        }
    }
    @media (max-width: 850px) {
        .qb-prod-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        :root {
            --qb-catalog-width: 92vw;
        }
    }
    @media (max-width: 520px) {
        :root {
            --qb-catalog-width: 100vw;
        }
        .qb-prod-grid {
            grid-template-columns: 1fr;
        }
    }
    .qb-prod-card {
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 8px !important;
        padding: 6px !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
        display: flex !important;
        flex-direction: column !important;
        min-height: 132px !important;
        position: relative !important;
        overflow: hidden !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06) !important;
    }
    .qb-prod-card:hover {
        border-color: #2563eb !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.16) !important;
    }
    .qb-prod-card-img-wrap {
        width: 100% !important;
        height: 96px !important;
        padding: 4px !important;
        border-radius: 6px !important;
        overflow: hidden !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }
    .qb-prod-card-img-wrap img {
        max-width: 100% !important;
        max-height: 100% !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        display: block !important;
        filter: contrast(1.04) saturate(1.06) !important;
        transition: transform 0.25s ease !important;
    }
    .qb-prod-card:hover .qb-prod-card-img-wrap img {
        transform: scale(1.06) !important;
    }
    .qb-card-top-badge {
        font-size: 1rem !important;
        font-weight: 700 !important;
        padding: 2px 7px !important;
        border-radius: 4px !important;
        display: inline-flex !important;
        align-items: center !important;
        width: fit-content !important;
        margin-bottom: 0 !important;
        white-space: nowrap !important;
        position: relative !important;
        z-index: 2 !important;
    }
    .qb-card-top-badge.in-stock {
        background: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #bbf7d0 !important;
    }
    .qb-card-top-badge.out-stock {
        background: #fee2e2 !important;
        color: #b91c1c !important;
        border: 1px solid #fecaca !important;
    }
    .qb-card-title {
        font-weight: 800 !important;
        color: #000000 !important; /* Pure solid black for maximum visibility */
        font-size: 1rem !important;
        line-height: 1.25 !important;
        margin: 4px 0 5px 0 !important;
        display: block !important;
        max-height: 44px !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        word-break: break-word !important;
        flex: 0 0 auto !important;
        letter-spacing: -0.2px !important;
        position: relative !important;
        z-index: 2 !important;
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.9) !important;
    }
    .qb-card-sku {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
        font-size: 1rem !important;
        font-weight: 600 !important;
        color: #64748b !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        position: relative !important;
        z-index: 2 !important;
    }
    .qb-card-pcode {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
        font-size: 1rem !important;
        font-weight: 700 !important;
        color: #714b67 !important;
        background: #fdf2f8 !important;
        border: 1px solid #fbcfe8 !important;
        padding: 1px 5px !important;
        border-radius: 4px !important;
        letter-spacing: 0.3px !important;
        white-space: nowrap !important;
        position: relative !important;
        z-index: 2 !important;
    }
    .qb-card-price {
        font-weight: 800 !important;
        color: #059669 !important; /* Emerald green price */
        font-size: 1rem !important;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
        margin-top: 2px !important;
        position: relative !important;
        z-index: 2 !important;
    }

    /* ==========================================================
       QUICKBOOKS / ODOO STYLE UOM MODAL (POLISHED UI & NO OVERLAP)
       ========================================================== */
    #qbChooseUomModalAddSale .modal-dialog {
        max-width: 485px !important;
        width: 100% !important;
        margin: 1.75rem auto !important;
    }
    #qbChooseUomModalAddSale .modal-content {
        border-radius: 10px !important;
        overflow: hidden !important;
        border: 1.5px solid #1e3a5f !important;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.25) !important;
        background: #ffffff !important;
    }
    .qb-uom-modal-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
        padding: 11px 16px;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .qb-uom-modal-header .modal-title-text {
        font-size: 14px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.2;
    }
    .qb-uom-modal-header .modal-subtitle-text {
        font-size: 11px;
        color: #94a3b8;
        line-height: 1.2;
        margin-top: 2px;
    }
    .qb-uom-modal-header .btn-close-custom {
        background: transparent;
        border: none;
        color: #ffffff;
        font-size: 18px;
        line-height: 1;
        opacity: 0.8;
        cursor: pointer;
        padding: 4px;
        transition: opacity 0.15s ease;
    }
    .qb-uom-modal-header .btn-close-custom:hover {
        opacity: 1;
    }

    /* Product Specs Box */
    .qb-uom-product-info-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 13px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        margin-bottom: 12px;
    }
    .qb-uom-spec-table {
        width: 100%;
        margin-bottom: 0 !important;
        border-collapse: separate;
        border-spacing: 0 4px;
    }
    .qb-uom-spec-table td.spec-lbl {
        width: 30% !important;
        font-size: 12.5px !important;
        color: #64748b !important;
        font-weight: 600 !important;
        text-align: left !important;
        padding: 2px 4px !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
    }
    .qb-uom-spec-table td.spec-val {
        width: 70% !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        padding: 2px 4px !important;
        vertical-align: middle !important;
        word-break: break-word !important;
    }

    /* Unit Cards Container */
    #qbAddSaleModalUnitsContainer {
        display: flex;
        flex-direction: column;
        max-height: 310px;
        overflow-y: auto;
        padding: 2px;
    }
    #qbAddSaleModalUnitsContainer::-webkit-scrollbar {
        width: 6px;
    }
    #qbAddSaleModalUnitsContainer::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    /* Unit Card Item */
    .qb-uom-card-item {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: all 0.16s ease-in-out;
        display: flex;
        justify-content: space-between;
        align-items: center;
        user-select: none;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        position: relative;
    }
    .qb-uom-card-item:last-child {
        margin-bottom: 0;
    }
    .qb-uom-card-item:hover {
        border-color: #93c5fd;
        background: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.08);
    }
    .qb-uom-card-item.active {
        background: #f0f7ff !important;
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18), 0 2px 6px rgba(37, 99, 235, 0.10) !important;
    }

    /* Card Left Zone (Radio + Info) */
    .qb-uom-left-zone {
        display: flex;
        align-items: center;
        min-width: 0;
        flex: 1 1 auto;
    }
    .qb-uom-radio-wrap {
        width: 24px;
        height: 24px;
        min-width: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        flex-shrink: 0;
    }
    .qb-uom-radio-wrap i.qb-uom-check-icon {
        font-size: 19px;
        line-height: 1;
        transition: color 0.15s ease, transform 0.15s ease;
    }
    .qb-uom-check-icon.far {
        color: #94a3b8 !important;
    }
    .qb-uom-card-item:hover .qb-uom-check-icon.far {
        color: #3b82f6 !important;
    }
    .qb-uom-card-item.active .qb-uom-check-icon.fas {
        color: #2563eb !important;
        transform: scale(1.05);
    }

    /* Info Wrap */
    .qb-uom-info-wrap {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
    }
    .qb-uom-name-badge-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        line-height: 1.2;
    }
    .qb-uom-unit-name {
        font-weight: 700;
        font-size: 15.5px;
        color: #1e293b;
        margin-right: 8px;
        letter-spacing: -0.2px;
        transition: color 0.15s ease;
    }
    .qb-uom-card-item.active .qb-uom-unit-name {
        color: #1e40af !important;
    }

    /* Ratio Badge */
    .qb-uom-ratio-badge {
        display: inline-flex;
        align-items: center;
        font-size: 11px;
        font-weight: 600;
        padding: 2.5px 8px;
        border-radius: 6px;
        line-height: 1.2;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .qb-uom-card-item.active .qb-uom-ratio-badge,
    .qb-uom-ratio-badge.active {
        background: #2563eb !important;
        color: #ffffff !important;
        border-color: #1d4ed8 !important;
    }

    /* Default Sell Badge */
    .qb-uom-default-badge {
        display: inline-flex;
        align-items: center;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 5px;
        line-height: 1.2;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        margin-left: 6px;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Barcode Row (Fixed Overlap!) */
    .qb-uom-barcode-row {
        display: inline-flex;
        align-items: center;
        margin-top: 5px;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11px;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 2px 8px;
        line-height: 1.2;
        max-width: fit-content;
        transition: all 0.15s ease;
    }
    .qb-uom-barcode-row i {
        margin-right: 6px;
        font-size: 11px;
        color: #64748b;
    }
    .qb-uom-card-item.active .qb-uom-barcode-row {
        background: #dbeafe !important;
        border-color: #bfdbfe !important;
        color: #1e40af !important;
    }
    .qb-uom-card-item.active .qb-uom-barcode-row i {
        color: #2563eb !important;
    }

    /* Price Column (Right Zone) */
    .qb-uom-price-col {
        text-align: right;
        flex-shrink: 0;
        margin-left: 16px;
    }
    .qb-uom-price-val {
        display: flex;
        align-items: baseline;
        justify-content: flex-end;
        line-height: 1.2;
    }
    .qb-uom-currency {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-right: 4px;
        transition: color 0.15s ease;
    }
    .qb-uom-amount {
        font-size: 16.5px;
        font-weight: 800;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #0f172a;
        transition: color 0.15s ease;
    }
    .qb-uom-card-item.active .qb-uom-currency {
        color: #2563eb;
    }
    .qb-uom-card-item.active .qb-uom-amount {
        color: #1e40af !important;
    }
    .qb-uom-stock-hint {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
        white-space: nowrap;
    }
    .qb-uom-stock-hint i {
        font-size: 10px;
        margin-right: 4px;
        color: #94a3b8;
    }

    #btnCancelQbAddSaleUom:hover {
        background: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #1e293b !important;
    }
    #btnConfirmQbAddSaleUomChoice:hover {
        background: #1d4ed8 !important;
        border-color: #1d4ed8 !important;
        box-shadow: 0 4px 12px rgba(30,64,175,0.35) !important;
    }

    /* ==========================================================
       ZERO ITEM PRICE MODAL (IMAGE 2 REPLICA)
       ========================================================== */
    #modalZeroPriceItem .modal-dialog {
        max-width: 450px !important;
        width: 100% !important;
        margin: 1.75rem auto !important;
    }
    #modalZeroPriceItem #zpNewPriceInput {
        max-width: 150px !important;
        width: 150px !important;
        flex: 0 0 150px !important;
    }
    #modalQtyEntry .modal-dialog {
        max-width: 485px !important;
        width: 100% !important;
        margin: 1.75rem auto !important;
    }

    .qb-zero-price-header {
        background: linear-gradient(180deg, #3264a8 0%, #204a82 100%);
        color: #ffffff;
        padding: 5px 10px;
        font-weight: 700;
        font-size: 13px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .qb-info-circle-big {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #2563eb;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-family: serif;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .qb-modal-spec-table {
        width: 100%;
        font-size: 14.5px !important;
        margin-bottom: 0px !important;
        line-height: 1.3 !important;
    }
    .qb-modal-spec-table td {
        padding: 2px 4px !important;
        vertical-align: middle !important;
    }
    .qb-modal-spec-table td.spec-label {
        width: 34% !important;
        text-align: right !important;
        color: #475569 !important;
        font-weight: 500 !important; /* Clean readable weight - not bold */
        font-size: 14.5px !important; /* Larger readable size */
        padding-right: 14px !important;
        white-space: nowrap !important;
    }
    .qb-modal-spec-table td.spec-value {
        width: 66% !important;
        text-align: left !important;
        color: #0f172a !important;
        font-weight: 700 !important; /* Bold only where needed (values) */
        font-size: 15px !important; /* Larger readable size */
        word-break: break-word !important;
    }
    .qb-zero-price-box {
        background: #ffffff;
        border: 1.5px solid #94a3b8;
        border-radius: 6px;
        padding: 6px 12px !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    /* ==========================================================
       INSUFFICIENT QUANTITY MODAL (IMAGE 3 REPLICA)
       ========================================================== */
    .qb-insufficient-header {
        background: linear-gradient(180deg, #1e3a8a 0%, #172554 100%);
        color: #ffffff;
        padding: 6px 12px !important;
        font-weight: 700;
        font-size: 14.5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .qb-qty-stat-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2.5px 2px !important;
        font-size: 14px !important;
        color: #475569 !important;
        font-weight: 500 !important; /* Regular clean label */
    }
    .qb-qty-stat-line.total-avail {
        border-top: 1.5px solid #cbd5e1 !important;
        margin-top: 2px !important;
        padding-top: 3px !important;
        font-weight: 700 !important;
        font-size: 15px !important;
        color: #0f172a !important;
    }

    /* ==========================================================
       ODOO ENTERPRISE MATRIX VIEW FOR SALE SCREEN (Kent Theme)
       ========================================================== */
    .matrix-radio-pill {
        display: inline-flex !important;
        align-items: center !important;
        padding: 6px 14px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 6px !important;
        background: #ffffff !important;
        cursor: pointer !important;
        margin: 0 !important;
        transition: all 0.15s ease !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03) !important;
        user-select: none !important;
    }
    .matrix-radio-pill:hover {
        border-color: #2563eb !important;
        background: #f8fafc !important;
    }
    .matrix-radio-pill.selected-pill {
        border-color: #2563eb !important;
        background: #eff6ff !important;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2) !important;
    }
    .matrix-radio-pill.selected-pill .matrix-attr-val {
        color: #1e40af !important;
        font-weight: 700 !important;
    }
    .matrix-radio-pill.disabled-pill {
        opacity: 0.35 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    .matrix-radio-pill.disabled-pill .matrix-attr-val {
        color: #94a3b8 !important;
    }

    /* Shift Matrix Modal slightly left without breaking Bootstrap's smooth fade/slide animation */
    .modal-variant-picker-dialog {
        max-width: 830px !important;
        position: relative !important;
        left: -70px !important;
    }
    @media (max-width: 1200px) {
        .modal-variant-picker-dialog {
            max-width: 760px !important;
            left: -50px !important;
        }
    }

    .matrix-kpi-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        padding: 9px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 14px;
        gap: 12px;
    }
    .matrix-kpi-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }
    .matrix-kpi-item {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 0 12px;
    }
    .matrix-kpi-item:first-child {
        padding-left: 0;
    }
    .matrix-kpi-divider {
        width: 1px;
        height: 28px;
        background: #cbd5e1;
        margin: 0 4px;
        flex-shrink: 0;
    }
    .matrix-kpi-label {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        line-height: 1.2;
        margin-bottom: 2px;
        white-space: nowrap;
    }
    .matrix-kpi-value {
        font-size: 17px;
        font-weight: 800;
        line-height: 1.2;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    /* Customize Columns Modal Card Styles (Matching Product Create ERP UI) */
    .col-toggle-card {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        padding: 9px 12px !important;
        background: #ffffff !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 7px !important;
        cursor: pointer !important;
        user-select: none !important;
        transition: all 0.15s ease-in-out !important;
        margin-bottom: 0 !important;
        position: relative !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .col-toggle-card * {
        pointer-events: none !important;
    }
    .col-toggle-card:hover {
        border-color: #4f46e5 !important;
        background: #f8fafc !important;
        box-shadow: 0 2px 6px rgba(79, 70, 229, 0.1) !important;
    }
    .col-toggle-card.is-active {
        border-color: #4f46e5 !important;
        background: #f5f3ff !important;
    }
    .col-toggle-checkbox {
        width: 18px !important;
        height: 18px !important;
        border-radius: 4px !important;
        border: 1.5px solid #94a3b8 !important;
        background: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: all 0.15s ease-in-out !important;
        color: #ffffff !important;
        font-size: 10px !important;
    }
    .col-toggle-checkbox i {
        display: none !important;
    }
    .col-toggle-card.is-active .col-toggle-checkbox {
        background: #4f46e5 !important;
        border-color: #4f46e5 !important;
        color: #ffffff !important;
    }
    .col-toggle-card.is-active .col-toggle-checkbox i {
        display: inline-block !important;
    }
    .col-toggle-card .col-toggle-label {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        line-height: 1.2 !important;
        flex-grow: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .col-toggle-card.is-active .col-toggle-label {
        color: #312e81 !important;
    }

    /* ==============================================================
       QUICKBOOKS & ODOO SPLIT PAYMENT MODAL PREMIUM STYLING
       ============================================================== */
    #modalSelectPaymentAccount .modal-content {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #0f2744;
        box-shadow: 0 25px 50px -12px rgba(15, 39, 68, 0.45);
    }
    #modalSelectPaymentAccount .modal-header {
        background: linear-gradient(180deg, #18385e 0%, #0f2744 100%);
        border-bottom: 2px solid #0077c5;
        padding: 10px 18px;
    }
    .qb-split-hero-card {
        background: linear-gradient(135deg, #0e2238 0%, #17375a 100%);
        border-radius: 8px;
        padding: 12px 18px;
        color: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.15);
    }
    .qb-hero-lbl {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #93c5fd;
    }
    .qb-hero-amount {
        font-size: 26px;
        font-weight: 800;
        color: #facc15;
        font-family: 'Consolas', 'Courier New', monospace;
        line-height: 1.1;
    }
    .qb-hero-cust-badge {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 4px;
    }
    .qb-hero-bal-val {
        font-size: 13px;
        font-weight: 700;
        color: #f87171;
        font-family: 'Consolas', monospace;
    }

    /* Preset Buttons */
    .qb-split-presets-ribbon {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        background: #ffffff;
        padding: 7px 12px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }
    .qb-split-presets-ribbon .qb-preset-title {
        font-size: 10.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-right: 4px;
    }
    .qb-preset-btn {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        font-size: 11px;
        font-weight: 700;
        border-radius: 20px;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease-in-out;
    }
    .qb-preset-cash {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .qb-preset-cash:hover {
        background: #10b981;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
    }
    .qb-preset-bank {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .qb-preset-bank:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 2px 4px rgba(37, 99, 235, 0.3);
    }
    .qb-preset-khata {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .qb-preset-khata:hover {
        background: #f59e0b;
        color: #ffffff;
        border-color: #d97706;
        box-shadow: 0 2px 4px rgba(245, 158, 11, 0.3);
    }
    .qb-preset-split {
        background: #f5f3ff;
        color: #6d28d9;
        border: 1px solid #ddd6fe;
    }
    .qb-preset-split:hover {
        background: #7c3aed;
        color: #ffffff;
        border-color: #6d28d9;
        box-shadow: 0 2px 4px rgba(124, 58, 237, 0.3);
    }
    .qb-preset-clear {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .qb-preset-clear:hover {
        background: #64748b;
        color: #ffffff;
        border-color: #475569;
    }

    /* Tender Cards */
    .qb-tender-col-card {
        background: #ffffff;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .qb-tender-col-card:hover {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }
    .qb-tender-card-cash {
        border-top: 3px solid #10b981 !important;
    }
    .qb-tender-card-bank {
        border-top: 3px solid #0284c7 !important;
    }
    .qb-tender-card-khata {
        border-top: 3px solid #f59e0b !important;
    }
    .qb-tender-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px 6px;
        border-bottom: 1px solid #f1f5f9;
    }
    .qb-tender-title-wrap {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qb-tender-circle-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }
    .qb-tender-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.2px;
    }
    .qb-tender-full-btn {
        font-size: 9.5px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 4px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .qb-tender-body {
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .qb-tender-field-lbl {
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
        display: block;
    }
    .qb-tender-select {
        height: 28px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 5px !important;
        padding-top: 2px !important;
        padding-bottom: 2px !important;
    }
    .qb-tender-select:focus {
        border-color: #0284c7 !important;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15) !important;
    }
    .qb-tender-input-wrap {
        display: flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        overflow: hidden;
        background: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .qb-tender-input-wrap:focus-within {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .qb-tender-curr-addon {
        background: #f8fafc;
        border-right: 1px solid #e2e8f0;
        padding: 0 8px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        line-height: 32px;
        height: 32px;
    }
    .qb-tender-amount-input {
        border: none !important;
        box-shadow: none !important;
        height: 32px !important;
        font-size: 15px !important;
        font-weight: 800 !important;
        font-family: 'Consolas', 'Courier New', monospace !important;
        text-align: right !important;
        padding: 0 10px !important;
        width: 100% !important;
        -moz-appearance: textfield !important;
    }
    .qb-tender-amount-input::-webkit-outer-spin-button,
    .qb-tender-amount-input::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }

    /* Live Reconciliation Ribbon */
    .qb-reconcile-ribbon {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .qb-rec-calc-group {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .qb-rec-item {
        display: flex;
        flex-direction: column;
    }
    .qb-rec-lbl {
        font-size: 9.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .qb-rec-val {
        font-size: 14px;
        font-weight: 800;
        font-family: 'Consolas', monospace;
    }
    .qb-rec-operator {
        font-size: 16px;
        font-weight: 800;
        color: #94a3b8;
    }

    /* Responsive Guards Across Laptop, Desktop & 24"+ Screens (Prevents UI Overlap) */
    .qb-subheader-bar > button,
    .qb-subheader-bar > .qb-icon-btn {
        flex-shrink: 0;
    }
    .qb-search-box-wrap {
        min-width: 140px;
    }
    @media (max-width: 1280px) {
        .qb-subheader-bar {
            gap: 6px !important;
            padding: 0 8px !important;
        }
        .qb-btn-iwantto {
            padding: 4px 8px;
            font-size: 13px;
        }
        .qb-odoo-customer-btn,
        .qb-catalog-top-toggle-btn {
            padding: 3px 8px !important;
            font-size: 12.5px !important;
        }
        .qb-pay-tab {
            padding: 4px 11px !important;
            font-size: 0.92rem !important;
        }
        .qb-due-label {
            font-size: 15px !important;
        }
        .qb-due-value {
            font-size: 19px !important;
        }
    }
    @media (max-width: 1080px) {
        .qb-subheader-bar {
            height: auto !important;
            min-height: 38px !important;
            flex: 0 0 auto !important;
            flex-wrap: wrap !important;
            padding: 4px 8px !important;
        }
        .qb-payment-bar {
            height: auto !important;
            min-height: 38px !important;
            flex: 0 0 auto !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
            padding: 4px 10px !important;
        }
        .qb-payment-tabs-group {
            flex-wrap: wrap !important;
        }
        .qb-command-bar {
            height: auto !important;
            min-height: 42px !important;
            flex: 0 0 auto !important;
            flex-wrap: wrap !important;
            padding: 4px 10px !important;
        }
    }
    /* ── Mobile Flutter / Android App UI (<= 767px) ── */
    @media (max-width: 767px) {
        body, .container-fluid {
            background: #f3f6fb !important;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
            overflow-x: hidden !important;
        }
        .card, .erp-card, .qb-card {
            border-radius: 20px !important;
            border: 1px solid #e5eaf3 !important;
            box-shadow: 0 14px 30px -18px rgba(15, 23, 60, 0.35) !important;
        }
        .form-control, .form-select, .select2-selection--single {
            min-height: 42px !important;
            border-radius: 12px !important;
            font-size: 14px !important;
        }
        .btn {
            border-radius: 12px !important;
            min-height: 40px !important;
            font-weight: 600 !important;
        }
        /* Sale Grid Table -> Flutter Card List (No Horizontal Scroll) */
        .table-responsive {
            overflow-x: hidden !important;
            border: none !important;
            background: transparent !important;
        }
        .qb-grid-table,
        .qb-grid-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .qb-grid-table thead {
            display: none !important;
        }
        .qb-grid-table tbody tr {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px 10px !important;
            background: #ffffff !important;
            border: 1px solid #e5eaf3 !important;
            border-top: 3px solid #2563eb !important;
            border-radius: 18px !important;
            padding: 14px !important;
            margin-bottom: 12px !important;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 60, 0.35) !important;
            width: 100% !important;
        }
        .qb-grid-table tbody tr td {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            padding: 2px 0 !important;
            border: none !important;
            white-space: normal !important;
        }
        .qb-grid-table tbody tr td:first-child,
        .qb-grid-table tbody tr td:nth-child(2),
        .qb-grid-table tbody tr td:last-child {
            grid-column: 1 / -1 !important;
        }
        .qb-grid-table tbody tr td:last-child {
            flex-direction: row !important;
            justify-content: flex-end !important;
            padding-top: 8px !important;
            border-top: 1px solid #e5eaf3 !important;
        }
        .modal-dialog {
            margin: 8px !important;
            max-width: calc(100vw - 16px) !important;
        }
        .modal-content {
            border-radius: 20px !important;
            overflow: hidden !important;
        }
        .modal-footer {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }
</style>

<div class="qb-window">
    {{-- 1. WINDOW TITLE BAR (NAVY BLUE - ODOO POS MULTI-ORDER TABS) --}}
    <div class="qb-title-bar">
        <div class="qb-title-tabs">
            <span class="qb-title-text"><i class="fas fa-file-invoice text-info me-1"></i> Sales Receipt</span>

            <div class="qb-title-divider"></div>

            <span class="qb-orders-label"><i class="fas fa-layer-group me-1"></i> Orders:</span>

            {{-- Multi-Order Pills Strip --}}
            <div class="qb-order-tabs-wrapper" id="qbOrderTabsWrapper">
                <!-- Dynamically rendered by renderOrderTabs() -->
            </div>

            {{-- Circular Add Order (+) Button --}}
            <button type="button" class="qb-btn-add-order" id="qbBtnAddOrder" title="Add New Order Bill (+)">
                <i class="fas fa-plus"></i>
            </button>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="qb-win-tool-btn" id="btnToggleFullscreen" title="Restore Window">
                <i class="fas fa-compress"></i>
            </button>
            <a href="{{ route('sale.index', [], false) }}" class="qb-win-close-btn" title="Close Receipt">
                <i class="fas fa-times"></i>
            </a>
        </div>
    </div>

    {{-- 2. SUB-HEADER BAR: SEARCH & I WANT TO --}}
    <div class="qb-subheader-bar">
        {{-- "I Want to... ▼" Dropdown --}}
        <div class="dropdown">
            <button class="qb-btn-iwantto dropdown-toggle" type="button" id="btnIWantTo" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-receipt"></i> <span>I Want to...</span>
            </button>
            <ul class="dropdown-menu shadow-lg border-0 p-1" aria-labelledby="btnIWantTo" style="font-size: 12px; min-width: 190px;">
                <li><a class="dropdown-item fw-bold" href="#" id="menuQuickAddCustomer"><i class="fas fa-user-plus text-primary me-2"></i> Quick Customer (F2)</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuAddSeries"><i class="fas fa-barcode text-success me-2"></i> Add Invoice Series</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuChangeDate"><i class="far fa-calendar-alt text-info me-2"></i> Change Sale Date</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuCashier"><i class="fas fa-user-tie text-secondary me-2"></i> Cashier / Associate</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuCustomizeColumns"><i class="fas fa-columns text-primary me-2"></i> Customize Columns</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuPrintA4"><i class="fas fa-print text-dark me-2"></i> Print A4 Invoice</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuPrintThermal"><i class="fas fa-receipt text-dark me-2"></i> Print Thermal Receipt</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuPrintDC"><i class="fas fa-truck text-dark me-2"></i> Delivery Challan (DC)</a></li>
                <li><a class="dropdown-item fw-bold" href="#" id="menuQuotation"><i class="fas fa-file-invoice text-dark me-2"></i> Quotation</a></li>
            </ul>
        </div>

        {{-- Input 1: Scan or enter item information --}}
        <div class="qb-search-box-wrap">
            <input type="text" id="qbItemSearchInput" class="qb-search-input" placeholder="Scan or enter item information" autocomplete="off">
            <i class="fas fa-caret-down qb-input-caret" id="btnToggleItemDropdown" title="Show Products"></i>
            <div id="qbItemSearchResults" class="qb-autocomplete-dropdown qb-item-autocomplete-dropdown"></div>
        </div>

        {{-- Input 2: Enter customer name or phone with direct Odoo Screen access --}}
        <div class="qb-search-box-wrap" style="position: relative;">
            <input type="text" id="qbCustomerSearchInput" class="qb-search-input" placeholder="Enter customer name or phone (F2)" autocomplete="off">
            <i class="fas fa-caret-down qb-input-caret" id="btnToggleCustDropdown" title="Show Customers"></i>
            <div id="qbCustomerSearchResults" class="qb-autocomplete-dropdown"></div>
        </div>

        {{-- Far Right Tool Buttons --}}
        <button type="button" class="qb-odoo-customer-btn" id="btnOpenOdooCustomerModal" onclick="openOdooCustomerPicker()" title="Select Customer (F2)">
            <i class="fas fa-user-friends text-primary"></i> <span>Customers</span> <kbd>F2</kbd>
        </button>
        <button type="button" class="qb-catalog-top-toggle-btn" id="qbBtnToggleCatalog" onclick="toggleCatalog(event)" title="Show / Hide Product Catalog Slider (F4)">
            <i class="fas fa-th-large"></i> <span>Catalog Slider</span> <kbd>F4</kbd>
        </button>
        <button type="button" class="qb-icon-btn" id="qbBtnSearchFocus" title="Search Item (Focus)"><i class="fas fa-search"></i></button>
        <button type="button" class="qb-icon-btn" id="qbBtnClearCustomer" title="Quick Walk-in Customer (F3)" onclick="openQuickWalkinModal()"><i class="fas fa-walking"></i></button>
    </div>

    {{-- 3. CUSTOMER STATUS BANNER --}}
    <div class="qb-status-banner">
        <div class="d-flex align-items-center gap-2">
            <div id="qbCustomerAvatarBadge" style="width: 28px; height: 28px; border-radius: 50%; background: #d97706; color: #fff; font-size: 12px; font-weight: bold; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">WK</div>
            <div class="d-flex align-items-center flex-wrap">
                <span id="qbCustomerStatusLabel" class="fw-bold text-dark" style="font-size: 16px;">Walk-in Customer</span>
                <span id="qbCustomerDetailsText" class="text-secondary fw-semibold ms-2" style="font-size: 11px;"><span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace" style="font-size: 11px;">Walk-in</span></span>
            </div>
            <button type="button" class="btn btn-xs btn-outline-warning text-dark ms-1" id="qbBtnResetCustomerBanner" title="Edit Walk-in Details (F3)" onclick="openQuickWalkinModal()" style="font-size: 12px; padding: 2px 8px; border-radius: 4px;">
                <i class="fas fa-user-edit"></i> Edit Walk-in
            </button>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="qb-banner-toggle-btn" id="btnCarpenterCommission" onclick="openCarpenterModal(event)" title="Carpenter Commission (Hidden Backend)">
                <i class="fas fa-hammer me-1 text-secondary" id="carpenterBtnIcon"></i> <span id="carpenterBtnText">Carpenter</span>
                <span class="badge bg-success ms-1 d-none" id="carpenterActiveBadge" style="font-size: 9px; padding: 2px 4px;">Set</span>
            </button>
            <button type="button" class="qb-banner-toggle-btn" id="btnCustomizeSalesColumns" onclick="openCustomizeSalesColumnsModal(event)" data-toggle="modal" data-target="#modalCustomizeSalesColumns" data-bs-toggle="modal" data-bs-target="#modalCustomizeSalesColumns" title="Customize Columns (Show / Hide)">
                <i class="fas fa-columns me-1 text-primary"></i> <span>Columns</span>
            </button>
            <span class="badge bg-light text-primary border font-monospace px-2 py-1" id="qbInvoiceNoBadge" style="font-size: 14px;">{{ $nextInvoiceNumber ?? 'INV-0001' }}</span>
            <span class="text-muted" style="font-size: 14px;" id="qbDisplayDateText">{{ date('d-M-Y') }}</span>
        </div>
    </div>

    {{-- MAIN FORM FOR BACKEND COMPATIBILITY --}}
    <form id="saleForm" autocomplete="off" class="d-flex flex-column flex-grow-1 overflow-hidden" style="margin: 0;">
        @csrf
        {{-- Standard Hidden Fields required by SaleController --}}
        <input type="hidden" id="booking_id" name="booking_id" value="{{ $sale->id ?? '' }}">
        <input type="hidden" id="action" name="action" value="sale">
        <input type="hidden" id="allow_insufficient_stock" name="allow_insufficient_stock" value="0">
        <input type="hidden" id="inputCashReceived" name="cash" value="0">
        <input type="hidden" id="inputCardAmount" name="card" value="0">
        <input type="hidden" id="inputPaymentMethod" name="payment_method" value="cash">
        <input type="hidden" id="selectedPaymentAccountId" value="">
        <input type="hidden" id="totalBalance" value="0">
        <input type="hidden" id="inputInvoiceNo" name="Invoice_no" value="{{ $nextInvoiceNumber ?? 'INV-0001' }}">
        <input type="hidden" id="displayDateInput" name="sale_date" value="{{ date('Y-m-d') }}">
        <input type="hidden" id="creditDaysInput" name="credit_days" value="0">
        <input type="hidden" id="remarks" name="reference" value="">
        <input type="hidden" id="partyTypeSelect" name="partyType" value="Main Customer">

        {{-- Carpenter Commission Hidden Fields --}}
        <input type="hidden" id="carpenter_id" name="carpenter_id" value="">
        <input type="hidden" id="carpenter_commission_type" name="carpenter_commission_type" value="percentage">
        <input type="hidden" id="carpenter_commission_rate" name="carpenter_commission_rate" value="0">
        <input type="hidden" id="carpenter_commission_amount" name="carpenter_commission_amount" value="0">
        <input type="hidden" id="is_walkin" name="is_walkin" value="1">
        <input type="hidden" id="walkinNameInput" name="walkin_name" value="Walk-in Customer">
        <input type="hidden" id="walkinPhoneInput" name="walkin_phone" value="">
        <input type="hidden" id="walkinAddressInput" name="walkin_address" value="">
        <input type="hidden" id="walkinCnicInput" name="walkin_cnic" value="">
        <input type="hidden" id="customerSelect" name="customer" value="">
        <input type="hidden" id="address" name="address" value="">
        <input type="hidden" id="tel" name="tel" value="">
        <input type="hidden" id="previousBalance" value="0">
        <input type="hidden" id="rangeBalance" value="0">
        <input type="hidden" id="salesOfficerId" name="sales_officer_id" value="">
        <input type="hidden" id="overallDiscountVal" value="0">
        <input type="hidden" id="overallDiscountType" value="percent">

        {{-- Dynamic Payment Voucher Accounts Container --}}
        <div id="paymentAccountsContainer" class="d-none"></div>
        {{-- Dynamic Sale Items Form Inputs Container (Prevents Duplicate Array Inputs) --}}
        <div id="dynamicSaleItemsContainer" class="d-none"></div>

        {{-- 4. MAIN SPLIT: LEFT BUTTONS & MAIN TABLE --}}
        <div class="qb-main-split">
            {{-- Left Vertical Buttons Strip --}}
            <div class="qb-left-sidebar">
                <button type="button" class="qb-side-btn" id="btnQuickPick" onclick="toggleCatalog(event)"><i class="fas fa-th-large me-1"></i> Catalog Slider</button>
                <button type="button" class="qb-side-btn" id="btnGiveDiscount">Give Discount</button>
                <button type="button" class="qb-side-btn" id="btnAcceptReturn">Accept Return</button>
                <button type="button" class="qb-side-btn" id="btnCashierAssociate">Cashier/Associate</button>
                <button type="button" class="qb-side-btn" id="btnShowMessages">Show Messages (1)</button>
                <button type="button" class="qb-side-btn" id="btnChangeDate">Change Date</button>
            </div>

            {{-- Main Table Area --}}
            <div class="qb-table-pane">
                <div class="qb-table-scroll">
                    <table class="qb-grid-table" id="qbMainGridTable">
                        <thead>
                            <tr title="Right-click table header anytime to customize columns">
                                <th class="col-item-no">Item #</th>
                                <th class="col-image text-center">Image</th>
                                <th class="col-item-name">Product Name</th>
                                <th class="col-sales-desc">Sales Description</th>
                                <th class="col-vendor-desc">Vendor Description</th>
                                <th class="col-attribute">Attribute</th>
                                <th class="col-size">Size</th>
                                <th class="col-qty text-end">Qty</th>
                                <th class="col-price text-end">Price</th>
                                <th class="col-ext-price text-end">Ext Price</th>
                            </tr>
                        </thead>
                        <tbody id="salesTableBody">
                            {{-- Rows dynamically rendered here --}}
                        </tbody>
                    </table>
                </div>

                {{-- In-Row Action Toolbar (Moves below active selected row) --}}
                <div id="qbActiveRowToolbar" class="qb-inrow-actionbar d-none">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="qb-row-btn" id="btnRowEdit"><i class="fas fa-edit"></i> Edit</button>
                        <button type="button" class="qb-row-btn" id="btnRowReturnItem"><i class="fas fa-undo"></i> Return Item</button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="qb-row-btn" id="btnRowQtyPriceDisc">Qty/Price/Discount</button>
                        <button type="button" class="qb-row-btn" id="btnRowQtyPlus"><i class="fas fa-plus"></i> Qty+</button>
                        <button type="button" class="qb-row-btn" id="btnRowQtyMinus"><i class="fas fa-minus"></i> Qty-</button>
                        <button type="button" class="qb-row-btn" id="btnRowRemove" style="background: linear-gradient(180deg, #dc3545 0%, #b02a37 100%); border-color: #842029;"><i class="fas fa-trash-alt"></i> Remove</button>
                    </div>
                </div>

                {{-- 5. BOTTOM SUMMARY SECTION (Compact Modern Strip) --}}
                <div class="qb-summary-wrapper">
                    {{-- Right: Financial Totals (Vertical Stack Above Amount Due) --}}
                    <div class="qb-summary-fin-strip">
                        <div class="qb-fin-item">
                            <span class="qb-fin-lbl">SubTotal:</span>
                            <span class="qb-fin-val" id="qbStatSubTotal">0.00</span>
                        </div>
                        <div class="qb-fin-item">
                            <span class="qb-fin-lbl">Discount:</span>
                            <span class="qb-fin-val text-danger" id="qbStatDiscount">0.00</span>
                        </div>
                        <div class="qb-fin-item">
                            <span class="qb-fin-lbl">Tax:</span>
                            <span class="qb-fin-val">0.00</span>
                        </div>
                    </div>

                    {{-- Right: Grand Total (Above Amount Due) --}}
                    <div class="qb-fin-total-box">
                        <span class="qb-fin-total-lbl">Total:</span>
                        <span class="qb-fin-total-val" id="qbStatGrandTotal">0.00</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- 6. BOTTOM PAYMENT TABS STRIP --}}
        <div class="qb-payment-bar">
            <div class="qb-payment-tabs-group">
                <button type="button" class="qb-pay-tab active" data-method="cash" title="100% Cash Payment"><i class="fas fa-money-bill-wave me-1"></i> Cash</button>
                <button type="button" class="qb-pay-tab" data-method="credit" title="Credit / Custom Amount Allocation"><i class="fas fa-file-invoice me-1"></i> Credit</button>
                <button type="button" class="qb-pay-tab" data-method="debit" style="display: none !important;" title="100% Bank / Card"><i class="fas fa-credit-card me-1"></i> Debit</button>
                <button type="button" class="qb-pay-tab" data-method="check" style="display: none !important;" title="100% Bank Check"><i class="fas fa-money-check me-1"></i> Check</button>
                <button type="button" class="qb-pay-tab" data-method="gift" title="100% Gift Card"><i class="fas fa-gift me-1"></i> Gift</button>
                <button type="button" class="qb-pay-tab" data-method="account" title="100% Customer Ledger (Main Customer Only)"><i class="fas fa-book me-1"></i> Account</button>
                <button type="button" class="qb-pay-tab" data-method="split" style="background: linear-gradient(180deg, #38bdf8 0%, #0284c7 100%); border-color: #0369a1;" title="Split Payment Across Accounts"><i class="fas fa-random me-1"></i> Split</button>

                <div class="ms-2 d-inline-flex align-items-center">
                    <span class="badge bg-white text-dark border px-2 py-1 shadow-sm d-inline-flex align-items-center" style="font-size:11px; cursor:pointer;" onclick="openPaymentAccountSelectorModal()" title="Click to view / split payment across Chart of Accounts & Ledger">
                        <span id="qbActiveAccountBadge"><i class="fas fa-wallet text-success me-1"></i> Account: <strong>Shop Cash</strong></span>
                        <i class="fas fa-cog ms-2 text-primary" style="font-size:10px;"></i>
                    </span>
                </div>
            </div>
            <div class="qb-amount-due-banner">
                <span class="qb-due-label">Amount Due</span>
                <span class="qb-due-value" id="qbAmountDueVal">0.00</span>
            </div>
        </div>

        {{-- 7. BOTTOM COMMAND ACTIONS BAR (DARK SLATE) --}}
        <div class="qb-command-bar">
            <div class="qb-summary-stats-strip">
                <div class="qb-stat-chip" title="Number of distinct items sold">
                    <span class="qb-stat-lbl">No. of Items Sold:</span>
                    <span class="qb-stat-num" id="qbStatItemsSold">0</span>
                </div>
                <div class="qb-stat-chip" title="Total pieces / quantity sold">
                    <span class="qb-stat-lbl">Total Qty Sold:</span>
                    <span class="qb-stat-num" id="qbStatQtySold">0</span>
                </div>
                <div class="qb-stat-chip qb-chip-ret" title="Number of returned items">
                    <span class="qb-stat-lbl">Items Returned:</span>
                    <span class="qb-stat-num" style="color: #fca5a5 !important;" id="qbStatItemsReturned">0</span>
                </div>
                <div class="qb-stat-chip qb-chip-ret" title="Total returned quantity">
                    <span class="qb-stat-lbl">Qty Returned:</span>
                    <span class="qb-stat-num" style="color: #fca5a5 !important;" id="qbStatQtyReturned">0</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="qb-cmd-btn-dark" id="btnPutOnHold">Put on Hold</button>
                <button type="button" class="qb-cmd-btn-dark" id="btnCancelReceipt" onclick="handleCancelReceipt(event)">Cancel</button>
                <button type="button" class="qb-cmd-btn-blue" id="btnSaveOnly">Save Only</button>
                <button type="button" class="qb-cmd-btn-blue" id="btnSaveAndPrint">Save & Print</button>
            </div>
        </div>
    </form>
</div>

{{-- ==========================================================
     PRODUCT CATALOG SLIDER (ROOT LEVEL - IMAGE 1 REPLICA)
     ========================================================== --}}
{{-- Edge hover sensor & Floating Toggle Tab on the Right Boundary of Screen --}}
<div class="qb-right-edge-sensor" id="qbRightEdgeSensor" title="Move cursor here to reveal catalog handle"></div>
<div class="qb-floating-catalog-handle" id="qbFloatingToggleCatalog" onclick="toggleCatalog(event)" title="Show / Hide Product Catalog Slider (F4)">
    <i class="fas fa-chevron-left" id="qbHandleArrow"></i>
    <span class="qb-handle-label">CATALOG</span>
</div>

{{-- Floating Market Slip Tab (Appears only when out-of-stock / shortage items are in the sale) --}}
<div id="qbFloatingMarketSlipTab" onclick="window.openMarketSlipPanel(event)" title="View Out-of-Stock Items & Print Market Slip"
     style="display: none; position: fixed; right: 0; top: calc(50% + 78px); z-index: 1055; background: linear-gradient(180deg, #dc2626 0%, #991b1b 100%); color: #ffffff; border: 1px solid #7f1d1d; border-right: none; border-radius: 8px 0 0 8px; padding: 10px 7px; cursor: pointer; box-shadow: -3px 3px 12px rgba(0,0,0,0.22); flex-direction: column; align-items: center; gap: 5px; user-select: none;">
    <span class="badge bg-warning text-dark font-monospace" id="qbMarketSlipCountBadge" style="font-size: 10px; padding: 2px 5px; border-radius: 10px;">0</span>
    <span style="writing-mode: vertical-rl; transform: rotate(180deg); font-size: 11px; font-weight: 800; letter-spacing: 1px;">SLIP</span>
</div>

{{-- Market Slip Slide-in Panel --}}
<div id="qbMarketSlipBackdrop" onclick="window.closeMarketSlipPanel()" style="display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.35); z-index: 1064;"></div>
<div id="qbMarketSlipPanel" style="position: fixed; top: 0; right: -480px; width: 460px; max-width: 95vw; height: 100vh; background: #ffffff; z-index: 1065; box-shadow: -6px 0 24px rgba(15,23,42,0.22); display: flex; flex-direction: column; transition: right 0.25s ease; border-left: 2px solid #dc2626;">
    <div style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%); color: #ffffff; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between;">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-receipt text-warning"></i>
            <span class="fw-bold" style="font-size: 14px;">Market Purchase Slip (Out of Stock)</span>
        </div>
        <button type="button" class="btn btn-link text-white p-0 text-decoration-none shadow-none" onclick="window.closeMarketSlipPanel()" style="font-size: 18px; line-height: 1;"><i class="fas fa-times"></i></button>
    </div>
    <div class="p-2 px-3 bg-warning-subtle border-bottom text-dark d-flex justify-content-between align-items-center" style="font-size: 12px;">
        <span><i class="fas fa-exclamation-triangle text-danger me-1"></i> Items below have insufficient stock.</span>
        <button type="button" class="btn btn-sm btn-primary fw-bold px-3" onclick="window.printPreSaveMarketSlip()">
            <i class="fas fa-print me-1"></i> Print Slip
        </button>
    </div>
    <div class="flex-grow-1 overflow-auto p-2" id="qbMarketSlipListBody" style="background: #f8fafc;">
        {{-- Populated dynamically --}}
    </div>
</div>

{{-- Catalog Backdrop for Click-Outside --}}
<div class="qb-catalog-backdrop" id="qbCatalogBackdrop" onclick="closeCatalog(event)"></div>

{{-- Slide-in Right Catalog Panel --}}
<div class="qb-catalog-panel" id="qbCatalogPanel">
    <div class="qb-catalog-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-th-large text-info"></i>
            <span>Product Catalog</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 fw-bold text-nowrap" id="btnCloseCatalog" onclick="closeCatalog(event)" title="Hide Catalog Panel (ESC or F4)" style="font-size: 1rem;">
            <i class="fas fa-times me-1"></i> Hide Slider <kbd style="background: rgba(0,0,0,0.3); font-size: 1rem; padding: 1px 4px; border-radius: 3px;">ESC</kbd>
        </button>
    </div>
    
    {{-- Category Tiles Strip (Image 1 top colorful buttons) --}}
    <div class="qb-cat-tiles-wrapper">
        <div class="qb-cat-tiles-grid" id="qbCatTilesGrid">
            <div class="qb-cat-tile all-tile active" data-cat-id="all">
                <span>All Items</span>
            </div>
        </div>
    </div>

    {{-- Product Search Input --}}
    <div class="qb-catalog-search-bar">
        <input type="text" id="qbCatalogSearchInput" placeholder="Search products in catalog..." autocomplete="off">
        <i class="fas fa-search"></i>
    </div>

    {{-- Catalog Toolbar: Item Count & Slide Radio/Toggle Button for Prices --}}
    <div class="qb-catalog-toolbar">
        <div class="d-flex align-items-center">
            <i class="fas fa-cubes text-secondary me-1" style="font-size: 1rem;"></i>
            <span id="qbCatalogCountBadge" class="text-secondary fw-bold" style="font-size: 1rem;">0 items</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="qb-toggle-price-label" id="qbTogglePriceLabel" title="Click to show/hide prices">
                <i class="fas fa-eye text-primary me-1" id="qbTogglePriceIcon" style="font-size: 1rem;"></i>
                <span id="qbTogglePriceText">Show Prices</span>
            </span>
            <label class="qb-switch" title="Toggle prices on product cards">
                <input type="checkbox" id="qbToggleCatalogPrice" checked>
                <span class="qb-slider"></span>
            </label>
        </div>
    </div>

    {{-- Product Cards Grid (Image 1 bottom cards) --}}
    <div class="qb-prod-grid" id="qbCatalogProdGrid">
        <div class="text-center text-muted py-5" style="grid-column: 1 / -1; font-size: 12px;">
            <i class="fas fa-spinner fa-spin me-2"></i> Loading items...
        </div>
    </div>
</div>

{{-- ==========================================================
     MODALS: ACCEPT RETURN, QUICK PRODUCTS, EDIT ROW, ETC.
     ========================================================== --}}

{{-- Modal: Carpenter Commission (Hidden Backend) --}}
<div class="modal fade" id="modalCarpenterCommission" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px; overflow: hidden;">
            <div class="modal-header text-white py-2 px-3" style="background: linear-gradient(135deg, #1f2937 0%, #111827 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-hammer text-warning"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" style="font-size: 14px;">Carpenter Commission</h6>
                        <small class="text-white-50" style="font-size: 10.5px;">Set hidden backend commission</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3" style="background: #f8fafc;">
                {{-- Carpenter Select Field with Quick Add button --}}
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark mb-1" style="font-size: 12px;">
                        <i class="fas fa-user-tie text-primary me-1"></i> Carpenter Name
                    </label>
                    <div class="input-group input-group-sm">
                        <select id="modal_carpenter_id" class="form-select form-select-sm fw-bold" style="border: 1.5px solid #94a3b8 !important; background-color: #ffffff !important; color: #0f172a !important; border-radius: 4px 0 0 4px !important; padding: 4px 8px !important; height: 34px !important;">
                            <option value="">-- Select Carpenter --</option>
                            @if(isset($carpenters))
                                @foreach($carpenters as $carp)
                                    <option value="{{ $carp->id }}" 
                                            data-type="{{ $carp->default_commission_type }}" 
                                            data-rate="{{ $carp->default_commission_rate }}"
                                            data-name="{{ $carp->name }}"
                                            data-phone="{{ $carp->phone }}">
                                        {{ $carp->name }} {{ $carp->phone ? '('.$carp->phone.')' : '' }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        <button type="button" class="btn btn-outline-primary fw-bold" id="btnOpenAddCarpenterModal" title="Add New Carpenter">
                            <i class="fas fa-plus"></i> New
                        </button>
                    </div>
                </div>

                {{-- Commission Type & Rate --}}
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 12px;">
                            <i class="fas fa-percentage text-success me-1"></i> Commission Type
                        </label>
                        <select id="modal_carpenter_comm_type" class="form-select form-select-sm fw-bold" style="border: 1.5px solid #94a3b8 !important; background-color: #ffffff !important; color: #0f172a !important; border-radius: 4px !important; padding: 4px 8px !important; height: 34px !important;">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Rupees (Rs.)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 12px;">
                            <i class="fas fa-coins text-warning me-1"></i> Commission Value
                        </label>
                        <div class="input-group input-group-sm">
                            <input type="number" id="modal_carpenter_comm_rate" class="form-control form-control-sm fw-bold text-end" step="0.01" min="0" placeholder="0.00" value="0" style="border: 1.5px solid #94a3b8 !important; background-color: #ffffff !important; color: #0f172a !important; border-radius: 4px 0 0 4px !important; height: 34px !important;">
                            <span class="input-group-text fw-bold text-muted" id="modal_comm_unit_symbol">%</span>
                        </div>
                    </div>
                </div>

                {{-- Live Preview / Helper box --}}
                <div class="p-2 rounded border bg-white mb-2" style="font-size: 12px;">
                    <div class="d-flex justify-content-between text-muted mb-1">
                        <span>Current Sale Net:</span>
                        <strong class="text-dark font-monospace" id="modal_carp_sale_total">Rs. 0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between text-muted mb-1">
                        <span>Est. Commission:</span>
                        <strong class="text-success font-monospace" id="modal_carp_est_commission">Rs. 0.00</strong>
                    </div>
                    <div class="text-muted fst-italic" style="font-size: 10.5px; border-top: 1px dashed #e2e8f0; padding-top: 4px;">
                        <i class="fas fa-eye-slash text-secondary me-1"></i> Hidden: Will not show on customer receipt/invoice.
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3 bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-outline-danger btn-sm fw-bold" id="btnClearCarpenterCommission">
                    <i class="fas fa-times me-1"></i> Clear
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnApplyCarpenterCommission">
                        <i class="fas fa-check me-1"></i> Save & Apply
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Quick Add Carpenter --}}
<div class="modal fade" id="modalQuickAddCarpenter" tabindex="-1" aria-hidden="true" style="z-index: 1070;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px; overflow: hidden;">
            <div class="modal-header text-white py-2 px-3" style="background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white" style="font-size: 14px;">
                    <i class="fas fa-user-plus me-1 text-warning"></i> Quick Add New Carpenter
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3" style="background: #f8fafc;">
                <form id="formQuickAddCarpenter">
                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 12px;">Carpenter Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm fw-bold" id="quick_carp_name" required placeholder="e.g. Ustad Tariq">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Phone / Mobile</label>
                            <input type="text" class="form-control form-control-sm" id="quick_carp_phone" placeholder="0300-1234567">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">CNIC</label>
                            <input type="text" class="form-control form-control-sm" id="quick_carp_cnic" placeholder="Optional">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Default Comm. Type</label>
                            <select id="quick_carp_type" class="form-select form-select-sm">
                                <option value="percentage">Percentage (%)</option>
                                <option value="fixed">Fixed Rupees (Rs.)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Default Rate</label>
                            <input type="number" class="form-control form-control-sm text-end" id="quick_carp_rate" step="0.01" min="0" value="0" placeholder="0.00">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark mb-1" style="font-size: 11.5px;">Address / Area</label>
                        <input type="text" class="form-control form-control-sm" id="quick_carp_address" placeholder="Optional">
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2 px-3 bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" id="btnCancelQuickCarpenter">Cancel</button>
                <button type="button" class="btn btn-success btn-sm fw-bold px-3" id="btnSaveQuickCarpenter">
                    <i class="fas fa-save me-1"></i> Save Carpenter
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 1: Accept Return / Receipt Lookup --}}
<div class="modal fade" id="modalAcceptReturn" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-undo me-2"></i> Accept Return - Find Sales Receipt</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white fw-bold">Receipt / Invoice #</span>
                    <input type="text" id="returnSearchInvoiceNo" class="form-control fw-bold" placeholder="e.g. 7 or INV-0007">
                    <button class="btn btn-primary px-3 fw-bold" type="button" id="btnSearchReturnReceipt"><i class="fas fa-search me-1"></i> Find Receipt</button>
                </div>

                <div id="returnItemsContainer" class="border rounded-2 p-2 bg-light" style="max-height: 320px; overflow-y: auto;">
                    <div class="text-center text-muted py-4">Enter a sales receipt number above to load sold items for return.</div>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light d-flex justify-content-between">
                <span class="text-muted small" id="returnReceiptMeta"></span>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: QuickBooks & Odoo Split Tender & Chart of Accounts Selector --}}
<div class="modal fade" id="modalSelectPaymentAccount" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            {{-- Modal Header: QuickBooks Deep Blue --}}
            <div class="modal-header text-white py-2 px-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-cash-register text-warning fs-5"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" style="font-size: 14px; letter-spacing: 0.3px;">Payment Allocation & Chart of Accounts</h6>
                        <small class="text-white-50" style="font-size: 11px;">QuickBooks & Odoo Multi-Payment / Split Tender Engine</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalSelectPaymentAccount').modal('hide')"></button>
            </div>

            <div class="modal-body p-3 bg-light">
                {{-- Hero Bill & Customer Dashboard Card --}}
                <div class="qb-split-hero-card mb-3">
                    <div class="row align-items-center g-2">
                        <div class="col-sm-5 border-end border-white-10 pe-3">
                            <span class="qb-hero-lbl d-block"><i class="fas fa-file-invoice-dollar me-1"></i> Net Invoice Payable</span>
                            <div class="d-flex align-items-baseline gap-1 mt-1">
                                <span class="text-warning fw-bold fs-6">Rs.</span>
                                <span class="qb-hero-amount" id="qbModalGrandTotalDisplay">0.00</span>
                            </div>
                        </div>
                        <div class="col-sm-7 ps-sm-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-white-50 small fw-bold"><i class="fas fa-user me-1"></i> Customer:</span>
                                <span class="qb-hero-cust-badge" id="qbModalCustName">Walk-in Customer</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-white-50 small fw-bold"><i class="fas fa-history me-1"></i> Previous Ledger Bal:</span>
                                <span class="qb-hero-bal-val" id="qbModalCustPrevBal">Rs. 0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Fast 1-Click Preset Action Bar --}}
                <div class="qb-split-presets-ribbon mb-3">
                    <span class="qb-preset-title"><i class="fas fa-bolt text-warning me-1"></i> Quick Presets:</span>
                    <button type="button" class="qb-preset-btn qb-preset-cash" data-preset="full_cash">
                        <i class="fas fa-money-bill-wave me-1"></i> 100% Cash
                    </button>
                    <button type="button" class="qb-preset-btn qb-preset-bank" data-preset="full_bank">
                        <i class="fas fa-university me-1"></i> 100% Bank / Card
                    </button>
                    <button type="button" class="qb-preset-btn qb-preset-khata" data-preset="full_khata" id="qbPresetKhataBtn">
                        <i class="fas fa-book me-1"></i> 100% Ledger
                    </button>
                    <button type="button" class="qb-preset-btn qb-preset-split" data-preset="split_cash_bank">
                        <i class="fas fa-balance-scale me-1"></i> 50/50 Cash + Bank
                    </button>
                    <button type="button" class="qb-preset-btn qb-preset-clear" data-preset="clear">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                </div>

                {{-- Payment Methods & Accounts Container (3 Aligned Cards + Dynamic Extra Split Accounts) --}}
                @php
                    $modalAccounts = (isset($accounts) && $accounts->count()) ? $accounts : ($allAccounts ?? collect());
                    $modalAccountsJson = $modalAccounts->map(function($a) {
                        $hName = optional($a->head)->name ?: ($a->type ?: 'Account');
                        return [
                            'id' => (int) $a->id,
                            'title' => $a->title,
                            'head' => $hName,
                            'balance' => (float) ($a->current_balance ?? $a->opening_balance ?? 0),
                            'is_cash' => (stripos($hName, 'cash') !== false || stripos($a->title, 'cash') !== false),
                        ];
                    })->values();

                    $excludedSysCodes = ['AR', 'AP', 'SALES', 'PURCHASE', 'CASH'];
                    $excludedSysTitles = ['accounts receivable', 'accounts payable', 'sales revenue', 'purchase expense', 'cash in hand', 'cash'];
                    $chartAccountsSource = (isset($allAccounts) && $allAccounts->count()) ? $allAccounts : $modalAccounts;
                    $chartAccountsJson = $chartAccountsSource->filter(function($a) use ($excludedSysCodes, $excludedSysTitles) {
                        $code = strtoupper(trim($a->account_code ?? ''));
                        $title = strtolower(trim($a->title ?? ''));
                        $hName = strtolower(trim(optional($a->head)->name ?? ''));
                        if (in_array($code, $excludedSysCodes, true)) return false;
                        if (in_array($title, $excludedSysTitles, true)) return false;
                        if (stripos($title, 'cash in hand') !== false || stripos($hName, 'cash in hand') !== false) return false;
                        return true;
                    })->map(function($a) {
                        $hName = optional($a->head)->name ?: ($a->type ?: 'Account');
                        return [
                            'id' => (int) $a->id,
                            'title' => $a->title,
                            'head' => $hName,
                            'code' => $a->account_code ?? '',
                            'balance' => (float) ($a->current_balance ?? $a->opening_balance ?? 0),
                        ];
                    })->values();
                @endphp
                <div class="row g-2 mb-2">
                    {{-- 1. Cash Tender Card --}}
                    <div class="col-md-4">
                        <div class="qb-tender-col-card qb-tender-card-cash">
                            <div class="qb-tender-header">
                                <div class="qb-tender-title-wrap">
                                    <span class="qb-tender-circle-icon bg-success-subtle text-success"><i class="fas fa-money-bill-wave"></i></span>
                                    <span class="qb-tender-title text-success">Cash Tender</span>
                                </div>
                                <button type="button" class="btn btn-xs btn-outline-success qb-tender-full-btn" onclick="allocateFullTo('cash')">Full</button>
                            </div>
                            <div class="qb-tender-body">
                                <div>
                                    <label class="qb-tender-field-lbl">Deposit Account:</label>
                                    <select id="qbSplitCashAccountId" class="form-select qb-tender-select">
                                        @if($modalAccounts->count())
                                            @foreach($modalAccounts as $acc)
                                                @if(stripos($acc->title, 'cash') !== false || stripos(optional($acc->head)->name ?? '', 'cash') !== false || $acc->id == ($defaultCashAccountId ?? 2))
                                                    <option value="{{ $acc->id }}" {{ $acc->id == ($defaultCashAccountId ?? 2) ? 'selected' : '' }}>
                                                        {{ $acc->title }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        @else
                                            <option value="2" selected>Shop Cash</option>
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="qb-tender-field-lbl">Amount Received:</label>
                                    <div class="qb-tender-input-wrap">
                                        <span class="qb-tender-curr-addon text-success">Rs.</span>
                                        <input type="number" step="0.01" min="0" id="qbSplitCashInput" class="form-control qb-tender-amount-input text-success" placeholder="0.00" value="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Bank / Digital Account Card --}}
                    <div class="col-md-4">
                        <div class="qb-tender-col-card qb-tender-card-bank">
                            <div class="qb-tender-header">
                                <div class="qb-tender-title-wrap">
                                    <span class="qb-tender-circle-icon bg-primary-subtle text-primary"><i class="fas fa-university"></i></span>
                                    <span class="qb-tender-title text-primary">Bank / Account</span>
                                </div>
                                <button type="button" class="btn btn-xs btn-outline-primary qb-tender-full-btn" onclick="allocateFullTo('bank')">Full</button>
                            </div>
                            <div class="qb-tender-body">
                                <div>
                                    <label class="qb-tender-field-lbl">Select Bank Account:</label>
                                    <select id="qbSplitBankAccountId" class="form-select qb-tender-select">
                                        @if($modalAccounts->count())
                                            @foreach($modalAccounts as $acc)
                                                @if(!in_array(strtolower($acc->title), ['accounts payable', 'sales revenue', 'accounts receivable']))
                                                    <option value="{{ $acc->id }}" {{ $acc->id == ($defaultBankAccountId ?? 12) ? 'selected' : '' }}>
                                                        {{ $acc->title }} ({{ optional($acc->head)->name ?: ($acc->type ?: 'Bank') }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        @else
                                            <option value="12" selected>Bank Account</option>
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="qb-tender-field-lbl">Amount Paid:</label>
                                    <div class="qb-tender-input-wrap">
                                        <span class="qb-tender-curr-addon text-primary">Rs.</span>
                                        <input type="number" step="0.01" min="0" id="qbSplitBankInput" class="form-control qb-tender-amount-input text-primary" placeholder="0.00" value="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Customer Ledger (Due) Card --}}
                    <div class="col-md-4" id="qbKhataCardCol">
                        <div class="qb-tender-col-card qb-tender-card-khata">
                            <div class="qb-tender-header">
                                <div class="qb-tender-title-wrap">
                                    <span class="qb-tender-circle-icon bg-warning-subtle text-warning-emphasis"><i class="fas fa-book"></i></span>
                                    <span class="qb-tender-title text-warning-emphasis">Ledger</span>
                                </div>
                                <button type="button" class="btn btn-xs btn-outline-warning text-dark qb-tender-full-btn" onclick="allocateFullTo('khata')">Full</button>
                            </div>
                            <div class="qb-tender-body">
                                <div>
                                    <label class="qb-tender-field-lbl">Ledger Type:</label>
                                    <div class="form-control qb-tender-select bg-light text-truncate d-flex align-items-center" id="qbModalCustKhataTarget">
                                        Customer Ledger
                                    </div>
                                </div>
                                <div>
                                    <label class="qb-tender-field-lbl">Due on Ledger:</label>
                                    <div class="qb-tender-input-wrap">
                                        <span class="qb-tender-curr-addon text-warning-emphasis">Rs.</span>
                                        <input type="number" step="0.01" min="0" id="qbSplitKhataInput" class="form-control qb-tender-amount-input text-dark" placeholder="0.00" value="0.00">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dynamic Extra Accounts Repeater (for splitting across 3+ Cash/Bank accounts) --}}
                <div class="border rounded-2 p-2 mb-3 bg-light" id="qbExtraSplitWrapper">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold text-secondary" style="font-size: 11.5px;">
                            <i class="fas fa-layer-group me-1 text-primary"></i> Additional Split Accounts (3+ Accounts)
                        </span>
                        <button type="button" class="btn btn-xs btn-outline-primary fw-bold py-0 px-2" id="btnAddExtraSplitRow" style="font-size: 11px;">
                            <i class="fas fa-plus me-1"></i> Add Account
                        </button>
                    </div>
                    <div id="qbExtraSplitRowsContainer" class="d-flex flex-column gap-1"></div>
                </div>

                {{-- Live Double-Entry Balancing & Equation Dashboard --}}
                <div class="qb-reconcile-ribbon mb-2">
                    <div class="qb-rec-calc-group">
                        <div class="qb-rec-item">
                            <span class="qb-rec-lbl">Total Net Bill</span>
                            <span class="qb-rec-val text-dark" id="qbBalTotalBill">Rs. 0.00</span>
                        </div>
                        <span class="qb-rec-operator">−</span>
                        <div class="qb-rec-item">
                            <span class="qb-rec-lbl">Paid Upfront</span>
                            <span class="qb-rec-val text-success" id="qbBalTotalPaid">Rs. 0.00</span>
                        </div>
                        <span class="qb-rec-operator">=</span>
                        <div class="qb-rec-item">
                            <span class="qb-rec-lbl">Due on Ledger</span>
                            <span class="qb-rec-val text-warning-emphasis" id="qbBalDueKhata">Rs. 0.00</span>
                        </div>
                    </div>
                    <div id="qbBalStatusBadge">
                        <span class="badge bg-success text-white fw-bold px-2 py-1 shadow-sm" style="font-size: 11px;">
                            <i class="fas fa-check-circle me-1"></i> Exact Match (100% Balanced)
                        </span>
                    </div>
                </div>
                <div id="qbWalkinKhataWarning" class="alert alert-danger py-1 px-2 mb-0 small d-none" style="font-size: 11px; border-radius: 6px;">
                    <i class="fas fa-exclamation-triangle me-1"></i> <strong>Walk-in Customer:</strong> Unpaid Ledger balance is not allowed. Please select a registered customer or pay 100% in Cash/Bank.
                </div>
            </div>

            <div class="modal-footer py-2 px-3 bg-light d-flex justify-content-between align-items-center" style="border-top: 1px solid #e2e8f0;">
                <div class="small text-muted" style="font-size: 11.5px;">
                    Press <kbd style="background:#e2e8f0; color:#334155; padding:2px 5px; border-radius:3px;">Esc</kbd> to Cancel &nbsp;|&nbsp; 
                    <kbd style="background:#e2e8f0; color:#334155; padding:2px 5px; border-radius:3px;">Enter</kbd> to Apply
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalSelectPaymentAccount').modal('hide')" style="background: #f1f5f9; border-color: #cbd5e1; color: #475569;">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm" id="btnApplySplitPayment" style="background: linear-gradient(180deg, #1e4b85 0%, #12335e 100%); border-color: #0c2445; box-shadow: inset 0 1px 0 rgba(255,255,255,0.3), 0 2px 4px rgba(0,0,0,0.2);">
                        <i class="fas fa-check-circle me-1"></i> Apply Payment
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

{{-- Modal 2: Quick Pick Items --}}
<div class="modal fade" id="modalQuickPickItems" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-th me-2"></i> Quick Pick Items Catalog</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="quickPickCatalogSearch" class="form-control" placeholder="Search catalog by name, code, SKU, or p-code...">
                </div>

                <div class="row g-2 overflow-auto" id="quickPickCatalogGrid" style="max-height: 440px;">
                    @if(isset($recentProducts) && count($recentProducts) > 0)
                        @foreach($recentProducts as $prod)
                            @php
                                $saleCost = $prod->sale_price_per_piece > 0 ? $prod->sale_price_per_piece : ($prod->sale_price_per_box > 0 ? $prod->sale_price_per_box : ($prod->purchase_price_per_piece ?? 0));
                                $whCost = $prod->wholesale_price ?? ($prod->purchase_price_per_piece > 0 ? $prod->purchase_price_per_piece : 0);
                                $qSky = $prod->p_code ?: \App\Services\PCodeService::encode($saleCost);
                                $qRot = $prod->rot_p_code ?: \App\Services\PCodeService::encode($whCost);
                                $qCombined = \App\Services\PCodeService::formatCombined($qSky, $qRot);
                            @endphp
                            <div class="col-sm-6 col-md-4 col-lg-3 quick-pick-card-item" data-search="{{ strtolower($prod->item_name . ' ' . $prod->item_code . ' ' . $qCombined . ' ' . $qSky . ' ' . $qRot) }}">
                                <div class="card h-100 border shadow-sm p-2 cursor-pointer btn-add-direct-catalog" data-product-id="{{ $prod->id }}" style="cursor: pointer; transition: all 0.15s ease;">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="badge bg-secondary-subtle text-dark font-monospace small">#{{ $prod->item_code }}</span>
                                        @if(!empty($qCombined))
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace small" title="P-Code: {{ $qCombined }}">P: {{ $qCombined }}</span>
                                        @endif
                                    </div>
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 13px;" title="{{ $prod->item_name }}">{{ $prod->item_name }}</div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top" style="font-size: 12px;">
                                        <span class="text-success fw-bold">Stock: {{ $prod->total_pieces ?? $prod->stock ?? 0 }}</span>
                                        <span class="fw-bold text-primary">Rs. {{ number_format($prod->retail_price ?? $prod->sale_price_per_piece ?? 0, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 3: Give Overall Discount --}}
<div class="modal fade" id="modalGiveDiscount" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-percent me-2"></i> Give Discount</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Discount Type</label>
                    <select id="modalDiscountTypeSelect" class="form-select form-select-sm fw-bold">
                        <option value="percent">Percentage (%)</option>
                        <option value="amount">Fixed Amount (Rs.)</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Discount Value</label>
                    <input type="number" step="any" id="modalDiscountValueInput" class="form-control form-control-sm text-end fw-bold fs-6" value="0" min="0">
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalGiveDiscount').modal('hide')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnApplyOverallDiscount">Apply Discount</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 4: Cashier / Associate Selection --}}
<div class="modal fade" id="modalCashierAssociate" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-user-tie me-2"></i> Cashier / Associate</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Current Cashier</label>
                    <input type="text" class="form-control form-control-sm fw-bold bg-light" value="{{ auth()->user()?->name ?? 'Administrator' }}" readonly>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Sales Officer / Associate</label>
                    <select id="modalSalesOfficerSelect" class="form-select form-select-sm fw-bold">
                        <option value="">-- No Associate Assigned --</option>
                        @if(isset($salesOfficers))
                            @foreach($salesOfficers as $officer)
                                <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalCashierAssociate').modal('hide')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnApplyAssociate">Save Associate</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 5: Change Date & Due Date --}}
<div class="modal fade" id="modalChangeDate" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="far fa-calendar-alt me-2"></i> Change Date & Credit Days</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Sale Date</label>
                    <input type="date" id="modalSaleDateInput" class="form-control form-control-sm fw-bold" value="{{ date('Y-m-d') }}">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Credit Days</label>
                    <input type="number" id="modalCreditDaysInput" class="form-control form-control-sm fw-bold" value="0" min="0">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Remarks / Ref</label>
                    <input type="text" id="modalRemarksInput" class="form-control form-control-sm" placeholder="Optional notes...">
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalChangeDate').modal('hide')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnApplyChangeDate">Update</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 6: Edit Line Item (Qty / Price / Discount) --}}
<div class="modal fade" id="modalEditLineItem" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-sliders-h me-2"></i> Edit Line Item</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="editRowUid">
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Product Name</label>
                    <input type="text" id="editRowItemName" class="form-control form-control-sm fw-bold bg-light" readonly>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Quantity</label>
                        <input type="number" step="any" id="editRowQty" class="form-control form-control-sm text-end fw-bold">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Price (Rs.)</label>
                        <input type="number" step="any" id="editRowPrice" class="form-control form-control-sm text-end fw-bold">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Line Discount (%)</label>
                        <input type="number" step="any" id="editRowDiscount" class="form-control form-control-sm text-end" value="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-secondary">Attribute / Color</label>
                        <input type="text" id="editRowAttribute" class="form-control form-control-sm text-center">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-12">
                        <label class="form-label small fw-bold text-secondary">Size / Packing</label>
                        <input type="text" id="editRowSize" class="form-control form-control-sm text-center">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold text-secondary">Sales Description</label>
                    <input type="text" id="editRowDesc" class="form-control form-control-sm">
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalEditLineItem').modal('hide')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnSaveLineEdit">Save Changes</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Odoo-Style Customer / Partner Picker --}}
<div class="modal fade" id="modalOdooCustomerPicker" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-odoo-customer-dialog">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2 text-white" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-user-friends fs-5 text-white"></i>
                    <h6 class="modal-title fw-bold text-white mb-0">Select Customer</h6>
                    <span class="badge bg-white text-dark ms-2 fw-bold" id="odooCustHeaderCount" style="font-size: 11px;">0 Customers</span>
                </div>
                <div class="d-flex align-items-center gap-2" style="gap: 8px;">
                    <button type="button" class="btn btn-sm btn-success fw-bold font-weight-bold px-2 py-1" id="btnOdooCreateNewCust" style="font-size: 13px !important; font-weight: 700 !important; background-color: #15803d !important; border-color: #166534 !important; color: #ffffff !important;">
                        <i class="fas fa-user-plus me-1 mr-1"></i> + Create Customer
                    </button>
                    <button type="button" class="btn btn-sm btn-warning text-dark fw-bold font-weight-bold px-2 py-1" id="btnOdooSetWalkin" style="font-size: 13px !important; font-weight: 700 !important; color: #0f172a !important;">
                        <i class="fas fa-walking me-1 mr-1"></i> Set Walk-in
                    </button>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="bg-light border-bottom p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                            <input type="text" id="odooModalCustSearch" class="form-control border-start-0 fs-6" placeholder="Search by customer name, mobile, ID or address... (Live filter)">
                            <button class="btn btn-outline-secondary" type="button" id="btnOdooClearModalSearch" title="Clear Search"><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="btn-group btn-group-sm w-100" role="group">
                            <button type="button" class="btn btn-outline-primary active odoo-filter-btn" data-type="all">All</button>
                            <button type="button" class="btn btn-outline-primary odoo-filter-btn" data-type="Main Customer">Main</button>
                            <button type="button" class="btn btn-outline-danger odoo-filter-btn" data-type="dues"><i class="fas fa-exclamation-circle me-1"></i> With Dues</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body p-3 bg-light" style="min-height: 380px; max-height: 65vh; overflow-y: auto;">
                <div id="odooCustLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted fw-bold" style="font-size: 13px;">Loading customers...</div>
                </div>
                <div id="odooCustCardsGrid" class="odoo-cust-cards-grid" style="display: none;"></div>
                <div id="odooCustEmpty" class="text-center py-5 text-muted" style="display: none;">
                    <i class="fas fa-user-slash fa-3x mb-3 text-secondary opacity-50"></i>
                    <h6 class="fw-bold">No customers found</h6>
                    <p class="small text-secondary mb-3" id="odooCustEmptyMsg">No customer matched your search criteria.</p>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnOdooEmptyCreate"><i class="fas fa-user-plus me-1"></i> Add New Customer</button>
                </div>
            </div>
            <div class="modal-footer py-2 bg-white d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    <i class="fas fa-keyboard text-primary me-1"></i> Tip: Press <kbd>F2</kbd> anywhere to open Customer Screen. Click any card to select for the bill.
                </div>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Odoo-Style Quick Walk-in Customer Details --}}
<div class="modal fade" id="modalQuickWalkinCustomer" tabindex="-1" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2 text-white" style="background: linear-gradient(180deg, #d97706 0%, #b45309 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-walking fs-5 text-white"></i>
                    <h6 class="modal-title fw-bold text-white mb-0">Walk-in Customer Details (Odoo Style)</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-3 bg-light">
                {{-- ERP Notice Banner (Hidden) --}}
                <div class="alert alert-warning border border-warning-subtle py-2 px-3 small mb-3 text-dark d-none align-items-start gap-2 shadow-sm" style="display: none !important; background-color: #fffbeb; font-size: 11.5px; border-radius: 6px;">
                    <i class="fas fa-info-circle text-warning fs-6 mt-1"></i>
                    <div>
                        <strong>One-Time POS Customer:</strong> Ye details sirf is sale invoice aur reporting ke liye hain. Ye aap ke <u>Customer Master Directory</u> ya <u>Chart of Accounts (Ledger)</u> me save <b>nahi</b> hongi.
                    </div>
                </div>

                <style>
                    #modalQuickWalkinCustomer .form-label {
                        font-weight: 700 !important;
                        color: #0f172a !important;
                    }
                    #modalQuickWalkinCustomer .form-control,
                    #modalQuickWalkinCustomer .form-control::placeholder {
                        font-size: 13px !important;
                    }
                    /* ── Mobile Flutter / Android App UI (<= 767px) ── */
    @media (max-width: 767px) {
        body, .container-fluid {
            background: #f3f6fb !important;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
            overflow-x: hidden !important;
        }
        .card, .erp-card, .qb-card {
            border-radius: 20px !important;
            border: 1px solid #e5eaf3 !important;
            box-shadow: 0 14px 30px -18px rgba(15, 23, 60, 0.35) !important;
        }
        .form-control, .form-select, .select2-selection--single {
            min-height: 42px !important;
            border-radius: 12px !important;
            font-size: 14px !important;
        }
        .btn {
            border-radius: 12px !important;
            min-height: 40px !important;
            font-weight: 600 !important;
        }
        /* Sale Grid Table -> Flutter Card List (No Horizontal Scroll) */
        .table-responsive {
            overflow-x: hidden !important;
            border: none !important;
            background: transparent !important;
        }
        .qb-grid-table,
        .qb-grid-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .qb-grid-table thead {
            display: none !important;
        }
        .qb-grid-table tbody tr {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px 10px !important;
            background: #ffffff !important;
            border: 1px solid #e5eaf3 !important;
            border-top: 3px solid #2563eb !important;
            border-radius: 18px !important;
            padding: 14px !important;
            margin-bottom: 12px !important;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 60, 0.35) !important;
            width: 100% !important;
        }
        .qb-grid-table tbody tr td {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            padding: 2px 0 !important;
            border: none !important;
            white-space: normal !important;
        }
        .qb-grid-table tbody tr td:first-child,
        .qb-grid-table tbody tr td:nth-child(2),
        .qb-grid-table tbody tr td:last-child {
            grid-column: 1 / -1 !important;
        }
        .qb-grid-table tbody tr td:last-child {
            flex-direction: row !important;
            justify-content: flex-end !important;
            padding-top: 8px !important;
            border-top: 1px solid #e5eaf3 !important;
        }
        .modal-dialog {
            margin: 8px !important;
            max-width: calc(100vw - 16px) !important;
        }
        .modal-content {
            border-radius: 20px !important;
            overflow: hidden !important;
        }
        .modal-footer {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }
</style>
                <form id="formQuickWalkinCustomer" autocomplete="off" onsubmit="return false;">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark d-flex justify-content-between align-items-center mb-1">
                            <span><i class="fas fa-user me-1 text-primary"></i> Customer Name <small class="text-danger fw-bold">*Required</small></span>
                            <span class="text-muted" style="font-size: 11px;">Default: Walk-in Customer</span>
                        </label>
                        <input type="text" id="walkinModalName" class="form-control form-control-sm fw-bold text-dark" placeholder="Enter customer name..." value="Walk-in Customer" required>
                        <div class="d-flex gap-1 mt-1">
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 walkin-quick-preset" data-name="Walk-in Customer" style="font-size: 10.5px;">Default Walk-in</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 walkin-quick-preset" data-name="Cash Counter" style="font-size: 10.5px;">Cash Counter</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 walkin-quick-preset" data-name="Wholesale Spot" style="font-size: 10.5px;">Wholesale Spot</button>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                <i class="fas fa-phone-alt me-1 text-success"></i> Mobile / Phone <small class="text-muted fw-normal">(Optional)</small>
                            </label>
                            <input type="text" id="walkinModalPhone" class="form-control form-control-sm font-monospace" placeholder="Enter mobile / phone number (Optional)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                <i class="fas fa-id-card me-1 text-info"></i> CNIC / NTN <small class="text-muted fw-normal">(Optional)</small>
                            </label>
                            <input type="text" id="walkinModalCnic" class="form-control form-control-sm font-monospace" placeholder="Enter CNIC / NTN number (Optional)">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-map-marker-alt me-1 text-danger"></i> Address / Site Delivery / Location <small class="text-muted fw-normal">(Optional)</small></span>
                        </label>
                        <input type="text" id="walkinModalAddress" class="form-control form-control-sm" placeholder="Enter address / site delivery / location (Optional)">
                    </div>

                    <div class="mb-1">
                        <label class="form-label small fw-bold text-dark mb-1 d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-comment-dots me-1 text-secondary"></i> Invoice Note / Vehicle No / Reference <small class="text-muted fw-normal">(Optional)</small></span>
                        </label>
                        <input type="text" id="walkinModalRemarks" class="form-control form-control-sm" placeholder="Enter invoice note / vehicle no / reference (Optional)">
                    </div>
                </form>
            </div>

            <div class="modal-footer py-2 bg-white d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnQuickResetStandardWalkin" title="Reset directly to default Walk-in Customer">
                    <i class="fas fa-undo me-1"></i> Reset to Default
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning text-dark fw-bold btn-sm px-3 shadow-sm" id="btnSaveWalkinModal">
                        <i class="fas fa-check-circle me-1"></i> Apply to Bill
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Chart of Accounts Picker (Excludes Cash in Hand) --}}
<div class="modal fade" id="modalChartAccountPicker" tabindex="-1" aria-hidden="true" style="z-index: 1068;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-2" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold mb-0 text-white"><i class="fas fa-book me-2"></i> Select Account (Chart of Accounts)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalChartAccountPicker').modal('hide')" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-secondary-subtle"><i class="fas fa-search text-secondary"></i></span>
                        <input type="text" id="qbChartAccountSearchInput" class="form-control form-control-sm fw-semibold" placeholder="Search account by name, head or code..." autocomplete="off">
                    </div>
                </div>
                <div class="table-responsive border rounded" style="max-height: 360px; overflow-y: auto; border-color: #aebfd4 !important;">
                    <table class="table table-sm table-hover mb-0 align-middle" id="qbChartAccountPickerTable" style="font-size: 13px;">
                        <thead class="sticky-top" style="background: linear-gradient(180deg, #f7f9fc 0%, #e2eaf3 100%); border-bottom: 1.5px solid #aebfd4; color: #193452;">
                            <tr>
                                <th class="py-2 px-2">Account Title</th>
                                <th class="py-2 px-2">Head / Group</th>
                                <th class="py-2 px-2">Code</th>
                                <th class="py-2 px-2 text-end">Current Balance</th>
                                <th class="py-2 px-2 text-center" style="width: 95px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="qbChartAccountPickerBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalChartAccountPicker').modal('hide')">Cancel</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 7: Quick Add Customer Modal --}}
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header py-2 text-white" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold text-white mb-0"><i class="fas fa-user-plus me-2"></i> Quick Customer</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <form id="ajaxAddCustomerForm" autocomplete="off">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Customer Type <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="customer_type" id="modalCustomerType" required>
                                @foreach(\App\Models\CustomerType::orderBy('name')->get() as $type)
                                    <option value="{{ $type->name }}" {{ $type->name === 'Main Customer' ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="customer_name" id="modalCustomerName" required placeholder="Customer Name">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Mobile</label>
                            <input type="text" class="form-control form-control-sm" name="mobile" placeholder="0300-1234567">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label small fw-bold">Opening Balance</label>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="opening_balance" value="0">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-bold">Address</label>
                            <input type="text" class="form-control form-control-sm" name="address" placeholder="Address...">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnSaveAjaxCustomer"><i class="fas fa-save me-1"></i> Save Customer</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 8: Add Invoice Series --}}
<div class="modal fade" id="modalAddInvoiceSeries" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2 text-white" style="background: linear-gradient(180deg, #1b4273 0%, #123055 100%);">
                <h6 class="modal-title fw-bold text-white mb-0"><i class="fas fa-barcode me-2"></i> Add Invoice Series</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAddInvoiceSeries">
                @csrf
                <div class="modal-body p-3">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Prefix (e.g., SQ, POS, INV)</label>
                        <input type="text" name="prefix" class="form-control form-control-sm text-uppercase fw-bold" placeholder="e.g. SQ" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Starting Counter</label>
                        <input type="number" name="next_number" class="form-control form-control-sm fw-bold" placeholder="1" min="1" value="1" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Padding Length</label>
                        <select name="padding" class="form-select form-select-sm fw-bold">
                            <option value="4">4 Digits (0001)</option>
                            <option value="6" selected>6 Digits (000001)</option>
                            <option value="8">8 Digits (00000001)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalAddInvoiceSeries').modal('hide')">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold px-3" id="btnSaveSeries">Save Series</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal 9: Modern Visual Variant Picker & Odoo Enterprise Matrix View --}}
<div class="modal fade" id="modalVariantPicker" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-variant-picker-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px; overflow: hidden;">
            {{-- Header --}}
            <div class="modal-header py-2 px-3 text-white d-flex align-items-center justify-content-between" style="background: linear-gradient(180deg, #714b67 0%, #53334c 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-layer-group text-warning"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="pickerModalProductTitle">Select Product Variant</h6>
                        <small class="text-white-50" id="pickerModalProductSubtitle" style="font-size: 11px;"></small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Mode Switcher: Matrix vs Table -->
                    <div class="btn-group btn-group-sm p-0.5 bg-light rounded-pill border" role="group" aria-label="View Mode" style="border-color: #cbd5e1 !important;">
                        <button type="button" class="btn btn-sm px-3 fw-bold active rounded-pill" id="btnPickerModeMatrix" style="font-size: 11px; transition: all 0.2s; background: #714b67; color: #ffffff; padding: 3px 12px; border: none;">
                            <i class="fas fa-th-large me-1"></i> Matrix
                        </button>
                        <button type="button" class="btn btn-sm px-3 fw-bold rounded-pill btn-light text-muted" id="btnPickerModeTable" style="font-size: 11px; transition: all 0.2s; padding: 3px 12px; border: none;">
                            <i class="fas fa-table me-1"></i> Table
                        </button>
                    </div>

                    <button type="button" class="btn btn-link text-white p-0 text-decoration-none shadow-none" id="btnPickerModalCloseHeader" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="font-size: 20px; line-height: 1; opacity: 0.85; cursor: pointer;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body p-3 bg-light">
                <!-- Loading Spinner -->
                <div id="pickerLoadingSpinner" class="text-center py-5 d-none">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                    <p class="text-muted small mt-2 mb-0">Loading variants matrix...</p>
                </div>

                <!-- 1. Odoo Style Matrix View -->
                <div id="pickerMatrixContainer" class="bg-white p-3 rounded border">
                    <!-- Serial & Location Badge (Top Right when variant matched) -->
                    <div id="picker_matrix_serial_badge_container" class="d-none text-end d-flex align-items-center justify-content-end gap-2 mb-2">
                        <span class="badge font-monospace px-2.5 py-1" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11.5px; font-weight: 700; border-radius: 6px;" id="picker_matrix_serial_badge"></span>
                        <div id="picker_matrix_location_badge_wrap" class="d-none">
                            <span class="badge font-monospace px-2 py-0.5 shadow-sm d-inline-flex align-items-center" id="picker_matrix_location_badge" style="background: #f8fafc; color: #334155; border: 1px solid #cbd5e1; font-size: 10.5px; border-radius: 4px;" title="Variant Location">
                                <i class="fas fa-map-marker-alt text-danger" style="font-size: 9px; margin-right: 4px;"></i>
                                <span id="picker_matrix_location_text">---</span>
                            </span>
                        </div>
                    </div>

                    <!-- Dynamic Attribute Groups with Radio Pills + 100x100 Variant Image Preview -->
                    <div class="d-flex align-items-start gap-3">
                        <div id="pickerMatrixAttributeGroups" class="d-flex flex-column gap-2 mb-1 flex-grow-1" style="min-width: 0;">
                            <!-- Injected dynamically -->
                        </div>
                        <div id="pickerMatrixVariantImageWrap" class="border rounded bg-light d-flex align-items-center justify-content-center flex-column text-muted flex-shrink-0" style="width: 100px; height: 100px; overflow: hidden; border-color: #cbd5e1 !important;">
                            <i class="fas fa-image" style="font-size: 24px; opacity: 0.4;"></i>
                            <span style="font-size: 10px; margin-top: 4px;">No Image</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Standard Table View -->
                <div id="pickerTableContainer" class="d-none">
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="variantPickerSearchInput" class="form-control" placeholder="Filter variant by size, color, serial no...">
                    </div>
                    <div class="table-responsive bg-white border rounded" style="max-height: 340px; overflow-y: auto;">
                        <table class="table table-hover table-sm align-middle mb-0" id="variantPickerTable">
                            <thead class="table-light sticky-top" style="font-size: 11px;">
                                <tr>
                                    <th class="text-center" style="width: 85px;">Item #</th>
                                    <th class="text-center" style="width: 95px;">Serial No</th>
                                    <th>Variant / Attribute</th>
                                    <th class="text-center" style="width: 80px;">Size</th>
                                    <th class="text-center" style="width: 80px;">Color</th>
                                    <th class="text-center" style="width: 80px;">Stock</th>
                                    <th class="text-center" style="width: 80px;">P-Code</th>
                                    <th class="text-end" style="width: 90px;">Price</th>
                                    <th class="text-center" style="width: 80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="variantPickerTableBody">
                                <tr><td colspan="9" class="text-center py-4 text-muted">Loading variants...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer py-2 px-3 bg-light border-top d-flex flex-nowrap justify-content-between align-items-center gap-2" style="overflow-x: auto;">
                <div class="d-flex flex-row align-items-center flex-nowrap gap-2" style="min-width: 0;">
                    {{-- Compact KPI Strip in Footer: P-Code | Stock | [Admin/Super Admin: Cost & Hide/Show Prices] --}}
                    <div id="pickerFooterKpiStrip" class="matrix-kpi-group bg-white border rounded px-2 py-1 d-flex align-items-center flex-nowrap" style="gap: 10px; white-space: nowrap;">
                        @if(auth()->check() && auth()->user()->isSuperAdmin())
                        <div class="matrix-kpi-item d-none" style="display: none !important;">
                            <span class="matrix-kpi-label">Sky Price</span>
                            <div class="matrix-kpi-value text-success" id="picker_matrix_item_price" style="color: #059669 !important;">Rs. 0.00</div>
                        </div>
                        @endif

                        <div class="matrix-kpi-item">
                            <span class="matrix-kpi-label">P-Code:</span>
                            <div class="matrix-kpi-value text-primary font-monospace" id="picker_matrix_item_combined_pcode" style="color: #2563eb !important;">---</div>
                        </div>
                        <div class="matrix-kpi-divider"></div>

                        @if(auth()->check() && auth()->user()->isSuperAdmin())
                        <div class="matrix-kpi-item d-none" style="display: none !important;">
                            <span class="matrix-kpi-label">Rot Price</span>
                            <div class="matrix-kpi-value text-info" id="picker_matrix_item_rot_price" style="color: #0284c7 !important;">Rs. 0.00</div>
                        </div>
                        @endif

                        <div class="matrix-kpi-item">
                            <span class="matrix-kpi-label">Stock:</span>
                            <div class="matrix-kpi-value text-dark" id="picker_matrix_stock_display">0 Units</div>
                        </div>

                        @if(auth()->check() && auth()->user()->isSuperAdmin())
                        <div class="matrix-kpi-divider picker-matrix-numeric-divider d-none"></div>
                        <div class="matrix-kpi-item picker-matrix-numeric-price d-none">
                            <span class="matrix-kpi-label">Cost:</span>
                            <div class="matrix-kpi-value text-danger" id="picker_matrix_item_cost" style="color: #dc2626 !important;">Rs. 0.00</div>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 border rounded-pill ms-1 d-inline-flex align-items-center shadow-sm" id="btnTogglePickerMatrixPriceDigits" title="Show/Hide Numeric Prices" style="background: #ffffff; color: #475569; font-size: 11px; font-weight: 600; cursor: pointer; height: 28px; border-color: #cbd5e1;">
                            <i class="fas fa-eye-slash" id="iconPickerMatrixPriceEye" style="margin-right: 5px;"></i>
                            <span id="textPickerMatrixPriceToggle">Show Prices</span>
                        </button>
                        @endif
                    </div>

                    <div id="pickerSelectedVariantInfo" class="d-flex align-items-center flex-nowrap" style="gap: 6px; white-space: nowrap;">
                        <span class="text-muted small"><i class="fas fa-info-circle me-1 text-primary"></i> Select options above to view availability</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto flex-shrink-0">
                    <button type="button" class="btn btn-secondary btn-sm" id="btnPickerModalCloseFooter" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-sm fw-bold px-3 shadow-sm d-inline-flex align-items-center text-white" id="btnPickerAddMatrixVariant" style="background: #00a09d; border-color: #008a87;" disabled>
                        <i class="fas fa-check me-1"></i> Add Variant
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Customize Sales Grid Table Columns (Image Replica & Matching Products UI) --}}
<div id="modalCustomizeSalesColumns" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1075;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px; overflow: hidden;">
            <div class="modal-header py-2.5 px-3 bg-light border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-columns text-primary fs-6"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-dark" style="font-size: 14px;">Customize Table Columns</h6>
                        <span class="text-muted" style="font-size: 11px;">Show or hide columns in the Sales Receipt table</span>
                    </div>
                </div>
                <button type="button" class="btn btn-link text-secondary p-0 text-decoration-none shadow-none" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalCustomizeSalesColumns').modal('hide')" style="font-size: 18px; line-height: 1; cursor: pointer;"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="fw-semibold text-secondary" style="font-size: 12px;">Available Columns:</span>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;" id="salesColSelectAll">Select All</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 11px;" id="salesColResetDefault">Reset Default</button>
                    </div>
                </div>
                <div class="row g-2" id="salesColumnsChecklist">
                    @php
                        $salesCols = [
                            ['key' => 'col-item-no',     'label' => 'Item #'],
                            ['key' => 'col-image',       'label' => 'Image'],
                            ['key' => 'col-item-name',   'label' => 'Product Name'],
                            ['key' => 'col-sales-desc',  'label' => 'Sales Description'],
                            ['key' => 'col-vendor-desc', 'label' => 'Vendor Description'],
                            ['key' => 'col-attribute',   'label' => 'Attribute'],
                            ['key' => 'col-size',        'label' => 'Size'],
                            ['key' => 'col-qty',         'label' => 'Qty'],
                            ['key' => 'col-price',       'label' => 'Price'],
                            ['key' => 'col-ext-price',   'label' => 'Ext Price'],
                        ];
                    @endphp
                    @foreach($salesCols as $sc)
                        <div class="col-6 col-sm-6">
                            <div class="col-toggle-card is-active" data-col="{{ $sc['key'] }}" id="card_sales_{{ $sc['key'] }}" onclick="toggleSalesColumnCard('{{ $sc['key'] }}')">
                                <input type="checkbox" id="chk_sales_{{ $sc['key'] }}" data-col="{{ $sc['key'] }}" class="sales-col-chk d-none" checked>
                                <span class="col-toggle-checkbox">
                                    <i class="fas fa-check"></i>
                                </span>
                                <span class="col-toggle-label">
                                    {{ $sc['label'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer py-2 px-3 bg-light border-top d-flex justify-content-between align-items-center">
                <span class="text-muted fst-italic" style="font-size: 11px;"><i class="fas fa-info-circle me-1 text-primary"></i> Right-click table header anytime to open</span>
                <button type="button" class="btn btn-primary btn-sm px-4 rounded-pill" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalCustomizeSalesColumns').modal('hide')">Apply &amp; Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: QuickBooks POS Held Receipts Screen (Exact Desktop 12.0 Replica) --}}
<style>
    .qb-held-shell {
        background: #dce5f1;
        border: 1px solid #6b88ab;
        border-radius: 4px;
        overflow: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .qb-held-titlebar {
        background: linear-gradient(180deg, #b8cde5 0%, #8eb0d6 100%);
        border-bottom: 1px solid #6d8db3;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #0f294a;
    }
    .qb-held-main-split {
        display: flex;
        height: 490px;
        min-height: 420px;
        background: #dce5f1;
    }
    .qb-held-sidebar {
        width: 148px;
        flex: 0 0 148px;
        background: #cbd8e8;
        border-right: 1px solid #9ab0ca;
        padding: 10px 8px;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .qb-held-workspace {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #e9eff7;
        padding: 6px 8px 8px 8px;
    }
    .qb-held-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
        flex-wrap: wrap;
    }
    .qb-held-btn {
        background: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
        border: 1px solid #8fa4be;
        border-radius: 3px;
        color: #0f172a;
        font-size: 12.5px;
        font-weight: 600;
        padding: 4px 12px;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.85);
    }
    .qb-held-btn:hover:not(:disabled) {
        background: linear-gradient(180deg, #f8fafc 0%, #cbd5e1 100%);
        border-color: #64748b;
    }
    .qb-held-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }
    .qb-held-content-split {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        gap: 8px;
    }
    .qb-held-grid-wrap {
        flex: 1 1 auto;
        min-width: 0;
        background: #ffffff;
        border: 1px solid #8fa4be;
        overflow: auto;
    }
    .qb-held-grid-table {
        width: 100% !important;
        border-collapse: collapse;
        font-size: 12.5px;
        color: #0f172a;
    }
    .qb-held-grid-table thead th {
        background: linear-gradient(180deg, #f8fafc 0%, #dce5f1 100%);
        border-bottom: 1px solid #8fa4be;
        border-right: 1px solid #cbd5e1;
        color: #0f294a;
        font-weight: 700;
        padding: 5px 8px;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 2;
        text-align: left;
    }
    .qb-held-grid-table tbody td {
        padding: 5px 8px;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        color: #0f172a !important;
        white-space: nowrap;
    }
    .qb-held-grid-table tbody tr.held-receipt-row:hover td {
        background-color: #eff6ff !important;
        color: #0f172a !important;
    }
    .qb-held-grid-table tbody tr.held-receipt-row.qb-held-selected td {
        background-color: #cfe4fb !important;
        color: #0f172a !important;
        font-weight: 600;
    }
    .qb-held-details-pane {
        width: 395px;
        flex: 0 0 395px;
        background: #ffffff;
        border: 1px solid #8fa4be;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .qb-held-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-12deg);
        font-size: 46px;
        font-weight: 800;
        color: rgba(148, 163, 184, 0.25);
        pointer-events: none;
        user-select: none;
        letter-spacing: 2px;
    }
    /* ── Mobile Flutter / Android App UI (<= 767px) ── */
    @media (max-width: 767px) {
        body, .container-fluid {
            background: #f3f6fb !important;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
            overflow-x: hidden !important;
        }
        .card, .erp-card, .qb-card {
            border-radius: 20px !important;
            border: 1px solid #e5eaf3 !important;
            box-shadow: 0 14px 30px -18px rgba(15, 23, 60, 0.35) !important;
        }
        .form-control, .form-select, .select2-selection--single {
            min-height: 42px !important;
            border-radius: 12px !important;
            font-size: 14px !important;
        }
        .btn {
            border-radius: 12px !important;
            min-height: 40px !important;
            font-weight: 600 !important;
        }
        /* Sale Grid Table -> Flutter Card List (No Horizontal Scroll) */
        .table-responsive {
            overflow-x: hidden !important;
            border: none !important;
            background: transparent !important;
        }
        .qb-grid-table,
        .qb-grid-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .qb-grid-table thead {
            display: none !important;
        }
        .qb-grid-table tbody tr {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px 10px !important;
            background: #ffffff !important;
            border: 1px solid #e5eaf3 !important;
            border-top: 3px solid #2563eb !important;
            border-radius: 18px !important;
            padding: 14px !important;
            margin-bottom: 12px !important;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 60, 0.35) !important;
            width: 100% !important;
        }
        .qb-grid-table tbody tr td {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            padding: 2px 0 !important;
            border: none !important;
            white-space: normal !important;
        }
        .qb-grid-table tbody tr td:first-child,
        .qb-grid-table tbody tr td:nth-child(2),
        .qb-grid-table tbody tr td:last-child {
            grid-column: 1 / -1 !important;
        }
        .qb-grid-table tbody tr td:last-child {
            flex-direction: row !important;
            justify-content: flex-end !important;
            padding-top: 8px !important;
            border-top: 1px solid #e5eaf3 !important;
        }
        .modal-dialog {
            margin: 8px !important;
            max-width: calc(100vw - 16px) !important;
        }
        .modal-content {
            border-radius: 20px !important;
            overflow: hidden !important;
        }
        .modal-footer {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }
</style>
<div class="modal fade" id="modalHeldReceipts" tabindex="-1" aria-hidden="true" style="z-index: 1085;">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 1180px;">
        <div class="modal-content qb-held-shell shadow-lg">
            {{-- Title Bar --}}
            <div class="qb-held-titlebar">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-pause-circle" style="color: #1e40af; font-size: 16px;"></i>
                    <span class="fw-bold" style="font-size: 14px;">Held Receipts</span>
                    <span class="badge bg-white text-dark border border-secondary-subtle ms-1" id="heldReceiptsCountBadge" style="font-size: 11px;">0 Held</span>
                </div>
                <button type="button" class="btn btn-link text-dark p-0 text-decoration-none shadow-none" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalHeldReceipts').modal('hide')" style="font-size: 16px; line-height: 1; cursor: pointer;"><i class="fas fa-times"></i></button>
            </div>

            {{-- Main Split: Left Blue Sidebar + Right Held Receipts Workspace --}}
            <div class="qb-held-main-split">
                {{-- Left QuickBooks Vertical Buttons Strip --}}
                <div class="qb-held-sidebar">
                    <button type="button" class="qb-side-btn" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalHeldReceipts').modal('hide')">Make a Sale</button>
                    <button type="button" class="qb-side-btn" id="btnReprintHeld" disabled>Reprint</button>
                    <button type="button" class="qb-side-btn" id="btnDeleteHeldReceipt" disabled>Delete</button>
                </div>

                {{-- Right Workspace --}}
                <div class="qb-held-workspace">
                    {{-- Top Toolbar --}}
                    <div class="qb-held-toolbar">
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="width: 240px;">
                                <span class="input-group-text bg-white border-secondary-subtle"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="heldReceiptsSearch" class="form-control border-secondary-subtle" placeholder="Search...">
                            </div>
                            <select id="heldReceiptsDateFilter" class="form-select form-select-sm border-secondary-subtle" style="width: 135px;">
                                <option value="30" selected>Last 30 Days</option>
                                <option value="7">Last 7 Days</option>
                                <option value="1">Today</option>
                                <option value="all">All Time</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="qb-held-btn" id="btnToggleHeldDetails">Show Details</button>
                            <button type="button" class="qb-held-btn" id="btnUnholdSelected" disabled>Unhold</button>
                        </div>
                    </div>

                    {{-- Split Grid + Details Pane --}}
                    <div class="qb-held-content-split">
                        {{-- Main Held Receipts Table --}}
                        <div class="qb-held-grid-wrap">
                            <table class="qb-held-grid-table" id="heldReceiptsTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Receipt Type</th>
                                        <th>Cashier</th>
                                        <th>Full Name</th>
                                        <th class="text-end">No. of Items</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Total Qty Sold</th>
                                        <th>Payment</th>
                                    </tr>
                                </thead>
                                <tbody id="heldReceiptsTableBody">
                                    {{-- Dynamically populated --}}
                                </tbody>
                            </table>
                        </div>

                        {{-- Right Details Panel (Toggled by Show Details / Hide Details) --}}
                        <div id="heldDetailsPane" class="qb-held-details-pane d-none">
                            <div class="p-2 px-3 bg-light border-bottom d-flex justify-content-between align-items-start" style="font-size: 12px;">
                                <div>
                                    <div class="text-dark fw-semibold" id="heldDetailDate">-</div>
                                    <div class="text-secondary" id="heldDetailCashier">-</div>
                                </div>
                                <div class="text-end text-secondary">
                                    <div class="fw-semibold text-dark" id="heldDetailCustomer">-</div>
                                    <div>Store 1</div>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-auto position-relative bg-white">
                                <div class="qb-held-watermark">Held</div>
                                <table class="table table-sm mb-0" style="font-size: 11.5px; position: relative; z-index: 1;">
                                    <thead class="table-light" style="border-bottom: 1px solid #cbd5e1;">
                                        <tr>
                                            <th>Item Name</th>
                                            <th>Attribute</th>
                                            <th>Size</th>
                                            <th class="text-end">Qty</th>
                                            <th class="text-end">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody id="heldDetailItemsBody"></tbody>
                                </table>
                            </div>
                            <div class="p-2 px-3 bg-light border-top" style="font-size: 12px;">
                                <div class="d-flex justify-content-between">
                                    <span class="text-secondary">Subtotal</span>
                                    <span class="fw-semibold text-dark" id="heldDetailSubtotal">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-secondary">Discount</span>
                                    <span class="fw-semibold text-danger" id="heldDetailDiscount">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold text-dark border-top mt-1 pt-1" style="font-size: 13px;">
                                    <span>Total</span>
                                    <span id="heldDetailTotal">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top">
                                    <span class="badge bg-light text-dark border font-monospace" id="heldDetailPaymentMethod">Cash</span>
                                    <button type="button" class="qb-held-btn" id="btnReprintHeldPane">Reprint</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Product Image Preview & Details (QuickBooks / Odoo Clean Style) --}}
<div class="modal fade" id="modalItemImagePreview" tabindex="-1" aria-hidden="true" style="z-index: 10050 !important;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 860px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 6px; overflow: hidden; border: 1.5px solid #1e3a5f;">
            {{-- QuickBooks POS / Odoo Clean Header --}}
            <div class="qb-zero-price-header d-flex justify-content-between align-items-center" style="background: linear-gradient(180deg, #1e3a5f 0%, #152942 100%); padding: 9px 16px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-box-open text-warning" style="font-size: 17px;"></i>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-white" id="itemPreviewModalTitle" style="font-size: 16px;">Item Image &amp; Details</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size: 11px; padding: 2px 7px;">Product Quick View</span>
                        </div>
                        <span class="text-white-50 d-block" id="itemPreviewModalSubtitle" style="font-size: 12px; line-height: 1.2;">Preview item details, specifications, and live cipher codes</span>
                    </div>
                </div>
                <button type="button" class="btn btn-link text-white p-0 text-decoration-none shadow-none" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#modalItemImagePreview').modal('hide')" aria-label="Close" style="font-size: 20px; line-height: 1; opacity: 0.85; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body p-3" style="background: #eef2f8;">
                <div class="row g-3 align-items-stretch">
                    {{-- Left Column: Product Image Showcase (Odoo / QuickBooks Canvas) --}}
                    <div class="col-md-5 col-12 d-flex flex-column">
                        <div class="card h-100 border-0 shadow-sm p-3 d-flex flex-column justify-content-between" style="background: #ffffff; border: 1.5px solid #cbd5e1 !important; border-radius: 6px;">
                            <div class="d-flex align-items-center justify-content-center p-2 rounded" style="height: 250px; background: #fafafa; border: 1px solid #e2e8f0; position: relative; overflow: hidden;">
                                <img id="itemPreviewModalImg" src="" alt="Product Image" style="max-width: 100%; max-height: 235px; object-fit: contain; border-radius: 4px; display: none;">
                                <div id="itemPreviewModalNoImg" class="text-center text-muted py-4" style="display: none;">
                                    <i class="fas fa-image fa-3x mb-2 text-secondary" style="opacity: 0.35;"></i>
                                    <div class="fw-bold text-secondary" style="font-size: 14px;">No Image Available</div>
                                    <div class="small text-muted" style="font-size: 12px;">Upload in product catalog</div>
                                </div>
                            </div>
                            
                            <div class="mt-2 pt-2 border-top border-light-subtle d-flex align-items-center justify-content-between gap-2">
                                <a id="itemPreviewOpenNewTab" href="#" target="_blank" class="btn btn-outline-primary btn-sm flex-grow-1 text-truncate py-1.5" style="font-size: 12.5px; font-weight: 600; display: none;">
                                    <i class="fas fa-external-link-alt me-1.5"></i> Full Size View
                                </a>
                                <div class="badge bg-light text-secondary border font-monospace py-1.5 px-2.5" style="font-size: 12px;" title="Current Stock on Hand">
                                    <i class="fas fa-warehouse text-primary me-1"></i> Stock: <strong id="itemPreviewStockVal" class="text-dark">0</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Product Identity & Specifications Grid --}}
                    <div class="col-md-7 col-12 d-flex flex-column">
                        <div class="card h-100 border-0 shadow-sm p-3 d-flex flex-column justify-content-between" style="background: #ffffff; border: 1.5px solid #cbd5e1 !important; border-radius: 6px;">
                            {{-- Header Title Row (Increased font sizes) --}}
                            <div>
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-2 pb-1 border-bottom">
                                    <div class="flex-grow-1 overflow-hidden pe-2">
                                        <div class="text-muted text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">Product Name</div>
                                        <h4 class="fw-bold text-dark mb-0 text-truncate" id="itemPreviewName" style="font-size: 20px; color: #0f172a !important; line-height: 1.25;">-</h4>
                                        <div class="text-secondary small text-truncate mt-0.5" id="itemPreviewSalesDesc" style="font-size: 13.5px; font-weight: 500;">-</div>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        <span class="badge bg-primary text-white font-monospace px-3 py-1.5" style="font-size: 13px; font-weight: 700;" id="itemPreviewItemNo">-</span>
                                        <div class="mt-1" id="itemPreviewUnitBadge"></div>
                                    </div>
                                </div>

                                {{-- Specification Table (QuickBooks qb-modal-spec-table with larger fonts) --}}
                                <div class="qb-zero-price-box my-1" style="border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 10px 14px; background: #f8fafc;">
                                    <table class="qb-modal-spec-table" style="width: 100%;">
                                        <tr>
                                            <td class="spec-label" style="width: 32%; font-size: 15px !important; font-weight: 600 !important; color: #475569 !important; padding: 6px 14px 6px 4px !important;">Attribute</td>
                                            <td class="spec-value" style="font-size: 16px !important; font-weight: 700 !important; color: #0f172a !important; padding: 6px 4px !important;" id="itemPreviewAttribute">-</td>
                                        </tr>
                                        <tr>
                                            <td class="spec-label" style="width: 32%; font-size: 15px !important; font-weight: 600 !important; color: #475569 !important; padding: 6px 14px 6px 4px !important;">Size</td>
                                            <td class="spec-value" style="font-size: 16px !important; font-weight: 700 !important; color: #0f172a !important; padding: 6px 4px !important;" id="itemPreviewSize">-</td>
                                        </tr>
                                        <tr>
                                            <td class="spec-label" style="width: 32%; font-size: 15px !important; font-weight: 600 !important; color: #475569 !important; padding: 6px 14px 6px 4px !important;">Vendor / Dept</td>
                                            <td class="spec-value" style="font-size: 16px !important; font-weight: 700 !important; color: #0f172a !important; padding: 6px 4px !important;" id="itemPreviewVendor">-</td>
                                        </tr>
                                        <tr>
                                            <td class="spec-label" style="width: 32%; font-size: 15px !important; font-weight: 600 !important; color: #475569 !important; padding: 6px 14px 6px 4px !important;">P-Code</td>
                                            <td class="spec-value font-monospace" style="padding: 6px 4px !important;">
                                                <div class="d-inline-flex align-items-center gap-1.5 flex-wrap font-monospace" id="itemPreviewPCodeWrap">
                                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace px-2.5 py-1 fw-bold" style="font-size: 13.5px;" title="Combined P-Code">
                                                        <span id="itemPreviewCombinedVal">-</span>
                                                    </span>
                                                    <span class="badge text-white font-monospace px-2.5 py-1 d-none" style="background: #1e40af; font-size: 12px; font-weight: 700; border-radius: 4px;" title="Sky P-Code">
                                                        Sky: <span id="itemPreviewSkyVal">-</span>
                                                    </span>
                                                    <span class="badge text-white font-monospace px-2.5 py-1 d-none" style="background: #0f172a; font-size: 12px; font-weight: 700; border-radius: 4px;" title="Root P-Code">
                                                        Root: <span id="itemPreviewRotVal">-</span>
                                                    </span>
                                                    <span id="itemPreviewPCode" class="d-none">-</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-3 d-flex justify-content-between align-items-center" style="background: #e2e8f0; border-top: 1.5px solid #cbd5e1;">
                <span class="text-muted small" style="font-size: 12px;">
                    <i class="fas fa-info-circle text-primary me-1"></i> Press <kbd style="font-size: 10.5px; padding: 1px 5px;">Esc</kbd> or click Close to return
                </span>
                <button type="button" class="btn btn-secondary btn-sm px-4 fw-bold" data-bs-dismiss="modal" data-dismiss="modal" onclick="$('#modalItemImagePreview').modal('hide')" style="font-size: 13px;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- QUICKBOOKS DESKTOP POS & ODOO ERP: CHOOSE UNIT OF MEASURE MODAL (ADD SALE) -->
<div class="modal fade" id="qbChooseUomModalAddSale" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" style="z-index: 1080;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="qb-uom-modal-header">
                <div class="d-flex align-items-center">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(255, 255, 255, 0.12); display: flex; align-items: center; justify-content: center; margin-right: 12px; flex-shrink: 0;">
                        <i class="fas fa-layer-group text-warning" style="font-size: 15px;"></i>
                    </div>
                    <div>
                        <div class="modal-title-text">Select Unit of Measure (UoM)</div>
                        <div class="modal-subtitle-text">Choose selling unit, conversion ratio & price</div>
                    </div>
                </div>
                <button type="button" class="btn-close-custom" id="btnUomModalClose" title="Close (Esc)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-3" style="background: #f1f5f9;">
                <div class="qb-uom-product-info-box">
                    <table class="qb-uom-spec-table">
                        <tr>
                            <td class="spec-lbl">Item Name:</td>
                            <td class="spec-val text-primary" id="qbAddSaleModalProductName">-</td>
                        </tr>
                        <tr id="qbAddSaleModalSkuRow">
                            <td class="spec-lbl">Item # / SKU:</td>
                            <td class="spec-val font-monospace" id="qbAddSaleModalProductSku">-</td>
                        </tr>
                        <tr id="qbAddSaleModalVariantRow">
                            <td class="spec-lbl">Variant / Size:</td>
                            <td class="spec-val" id="qbAddSaleModalProductVariant">-</td>
                        </tr>
                        <tr>
                            <td class="spec-lbl">Stock on Hand:</td>
                            <td class="spec-val text-success fw-bold" id="qbAddSaleModalProductStock">-</td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                    <span class="fw-bold" style="font-size: 12.5px; color: #1e293b;">
                        <i class="fas fa-boxes text-primary" style="margin-right: 6px;"></i> Available Units:
                    </span>
                    <span class="text-muted" style="font-size: 11px;">
                        <kbd style="background: #e2e8f0; color: #334155; border: 1px solid #cbd5e1; border-radius: 4px; padding: 2px 6px; font-size: 10px; font-weight: 600;">↑</kbd> <kbd style="background: #e2e8f0; color: #334155; border: 1px solid #cbd5e1; border-radius: 4px; padding: 2px 6px; font-size: 10px; font-weight: 600;">↓</kbd> / Double-Click to Apply
                    </span>
                </div>

                <div id="qbAddSaleModalUnitsContainer">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>
            <div class="modal-footer py-2.5 px-3 bg-white border-top d-flex justify-content-between align-items-center" style="border-top: 1px solid #e2e8f0 !important;">
                <button type="button" class="btn btn-outline-secondary px-3 py-1.5" id="btnCancelQbAddSaleUom" style="border-radius: 6px; font-weight: 600; font-size: 13px; color: #475569; background: #ffffff; border: 1.5px solid #cbd5e1; transition: all 0.15s ease;">
                    <i class="fas fa-times" style="margin-right: 6px;"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary px-4 py-1.5 fw-bold" id="btnConfirmQbAddSaleUomChoice" style="background: #1e40af; border: 1.5px solid #1e40af; border-radius: 6px; box-shadow: 0 2px 6px rgba(30,64,175,0.25); font-size: 13px; display: inline-flex; align-items: center; transition: all 0.15s ease;">
                    <i class="fas fa-arrow-right" style="margin-right: 6px;"></i> Continue to Price
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 10: Item Price Entry / Zero Item Price (Image 1 & 2 Replica) --}}
<div class="modal fade" id="modalZeroPriceItem" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true" style="z-index: 1070;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px !important; width: 100% !important;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 6px; overflow: hidden; border: 1.5px solid #1e3a5f;">
            <div class="qb-zero-price-header d-flex justify-content-between align-items-center">
                <span id="zpModalTitle" class="fw-bold" style="font-size: 14px;">Item Price</span>
                <button type="button" class="btn btn-link text-white p-0 text-decoration-none shadow-none" data-dismiss="modal" data-bs-dismiss="modal" id="btnZPHeaderClose" style="font-size: 18px; line-height: 1; opacity: 0.85; cursor: pointer;"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body p-3" style="background: #eef2f8;">
                <div class="d-flex align-items-center gap-3 mb-2.5" id="zpPriceTitleRow" style="display: none;">
                    <div class="qb-info-circle-big">i</div>
                    <div class="fs-5 fw-bolder text-dark" id="zpPriceTitle"></div>
                </div>

                <div class="qb-zero-price-box mb-2.5">
                    <table class="qb-modal-spec-table">
                        <tr>
                            <td class="spec-label">Item Name</td>
                            <td class="spec-value" id="zpItemName">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Sales Description</td>
                            <td class="spec-value" id="zpSalesDesc">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Attribute</td>
                            <td class="spec-value" id="zpAttribute">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Size</td>
                            <td class="spec-value" id="zpSize">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Unit of Measure</td>
                            <td class="spec-value" id="zpUnit">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">P-Code</td>
                            <td class="spec-value font-monospace" id="zpPCode">
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace fw-bold me-1" style="font-size: 12px;" title="Combined P-Code"><span id="zpCombinedVal">-</span></span>
                                <span class="badge text-white font-monospace d-none" style="background: #1e40af; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Sky: <span id="zpSkyVal">-</span></span>
                                <span class="badge text-white font-monospace ms-1 d-none" style="background: #0f172a; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Root: <span id="zpRotVal">-</span></span>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="text-secondary small mb-2 text-center" id="zpDescText" style="line-height: 1.35; font-size: 12.5px;">
                    Enter the price to be charged on the document.
                </div>

                {{-- Price Input Field --}}
                <div class="d-flex align-items-center justify-content-center gap-2 mb-1.5">
                    <label class="fw-bold text-dark mb-0 text-nowrap" style="font-size: 13.5px; white-space: nowrap;">New Price</label>
                    <input type="number" step="any" id="zpNewPriceInput" class="form-control form-control-sm text-end fw-bold fs-6" style="max-width: 150px !important; width: 150px !important; flex: 0 0 150px !important; border: 1.5px solid #1e3a5f; height: 36px; border-radius: 4px;" placeholder="0.00" min="0">
                </div>

                {{-- Root Price & ROT Code Info (Hidden as requested) --}}
                <div class="text-center small mb-2" id="zpRootPriceInfo" style="font-size: 11.5px; font-weight: 600; color: #475569; display: none;">
                    Root Price: <span class="badge bg-secondary font-monospace" id="zpRootPriceBadge">Rs. 0.00</span>
                    <span id="zpRotCodeBadge" class="badge bg-dark font-monospace ms-1" style="display: none;">ROT: <span id="zpRotCodeVal"></span></span>
                </div>

                {{-- Price Below Root Warning Banner --}}
                <div id="zpPriceBelowRootWarning" class="alert alert-warning py-1.5 px-2 mb-2 small d-none" style="font-size: 12px; border-radius: 4px; border-left: 4px solid #d97706; background: #fffbeb; color: #92400e;">
                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                    <strong>Need Admin Permission:</strong> Price <span class="badge bg-danger font-monospace" id="zpWarnEnteredPrice">Rs. 0.00</span> is less than Root Price.
                </div>

                <div class="pt-2 border-top border-secondary-subtle">
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" id="chkUpdateSalePrice">
                        <label class="form-check-label text-dark small" for="chkUpdateSalePrice">
                            Update my Regular Sales Price in inventory
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="chkDontAskZeroPrice">
                        <label class="form-check-label text-muted small" for="chkDontAskZeroPrice">
                            Don't ask me this question in the future
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 d-flex justify-content-between" style="background: #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal" data-bs-dismiss="modal" id="btnZPCancel" onclick="$('#modalZeroPriceItem').modal('hide')">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm fw-bold px-4" id="btnZPContinue">Continue</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 11: Insufficient Quantity / Enter Quantity (Image 3 Replica) --}}
<div class="modal fade" id="modalQtyEntry" tabindex="-1" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" aria-hidden="true" style="z-index: 1075;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 485px !important; width: 100% !important;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 6px; overflow: hidden; border: 1.5px solid #1e3a5f;">
            <div id="qeModalHeader" class="qb-insufficient-header">
                <span id="qeModalTitle" class="fw-bold" style="font-size: 14px;">Insufficient Quantity</span>
                <button type="button" class="btn btn-link text-white p-0 text-decoration-none shadow-none" id="btnQEHeaderClose" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="font-size: 18px; line-height: 1; opacity: 0.9; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-2 px-3" style="background: #f1f5f9;">
                <div id="qeInsufficientAlert" class="mb-2 text-center" style="display: none; background: #fee2e2; border: 1.5px solid #ef4444; color: #991b1b; padding: 4px 8px; border-radius: 4px; font-size: 13.5px; font-weight: 800;">
                    <i class="fas fa-exclamation-triangle me-1 text-danger"></i> You don't have sufficient quantity to sell this item:
                </div>

                <div class="qb-zero-price-box mb-2">
                    <table class="qb-modal-spec-table">
                        <tr>
                            <td class="spec-label">Item Name</td>
                            <td class="spec-value" id="qeItemName">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Sales Description</td>
                            <td class="spec-value" id="qeSalesDesc">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Department</td>
                            <td class="spec-value" id="qeDept">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Vendor Name</td>
                            <td class="spec-value" id="qeVendor">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Attribute</td>
                            <td class="spec-value" id="qeAttribute">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Size</td>
                            <td class="spec-value" id="qeSize">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">Unit of Measure</td>
                            <td class="spec-value" id="qeUnit">-</td>
                        </tr>
                        <tr>
                            <td class="spec-label">P-Code</td>
                            <td class="spec-value font-monospace" id="qePCode">
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace fw-bold me-1" style="font-size: 12px;" title="Combined P-Code"><span id="qeCombinedVal">-</span></span>
                                <span class="badge text-white font-monospace d-none" style="background: #1e40af; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Sky: <span id="qeSkyVal">-</span></span>
                                <span class="badge text-white font-monospace ms-1 d-none" style="background: #0f172a; font-size: 11px; font-weight: 700; padding: 2px 6px; border-radius: 4px;">Root: <span id="qeRotVal">-</span></span>
                            </td>
                        </tr>
                    </table>
                </div>

                {{-- Stock Status Breakdown Lines --}}
                <div class="bg-white rounded border px-3 py-1.5 mb-2 shadow-sm" style="border-color: #cbd5e1 !important;">
                    <div class="qb-qty-stat-line">
                        <span style="color: #334155 !important; font-size: 14.5px !important; font-weight: 500 !important;">Quantity on hand:</span>
                        <span class="fw-bold" id="qeQtyOnHand" style="color: #0f172a !important; font-size: 15px !important;">0</span>
                    </div>
                    <div class="qb-qty-stat-line">
                        <span style="color: #334155 !important; font-size: 14.5px !important; font-weight: 500 !important;">Quantity on Customer Orders:</span>
                        <span class="fw-bold" style="color: #64748b !important; font-size: 15px !important;">0</span>
                    </div>
                    <div class="qb-qty-stat-line total-avail" style="border-top: 1.5px solid #cbd5e1 !important; margin-top: 3px; padding-top: 3px;">
                        <span style="color: #0f172a !important; font-size: 15px !important; font-weight: 700 !important;">Quantity Available:</span>
                        <span class="fw-bolder" id="qeQtyAvail" style="color: #1d4ed8 !important; font-size: 17px !important;">0</span>
                    </div>
                </div>

                {{-- Confirmed Price Line (Read-only from Step 1) --}}
                <div class="d-flex align-items-center justify-content-between px-2 py-1 mb-2 bg-white rounded border" style="border-color: #cbd5e1 !important;">
                    <span style="font-size: 13.5px; font-weight: 600; color: #475569;">
                        <i class="fas fa-tag text-primary me-1"></i> Confirmed Unit Price:
                    </span>
                    <span class="badge bg-success font-monospace fw-bold px-2.5 py-1" id="qeConfirmedPriceBadge" style="font-size: 14px;">Rs. 0.00</span>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 mb-2 px-1">
                    <label class="mb-0" style="font-size: 14.5px !important; font-weight: 600 !important; color: #1e293b !important;">Enter sales receipt quantity:</label>
                    <input type="number" step="any" id="qeQtyInput" class="form-control text-center" style="max-width: 90px; height: 34px; border: 1.5px solid #334155; border-radius: 4px; font-size: 16px !important; font-weight: 700 !important; color: #000000 !important;" value="1" min="1" autofocus>
                </div>

                <div class="form-check mt-1 pt-1.5 border-top border-dark-subtle" id="qeDontWarnRow" style="display: none;">
                    <input class="form-check-input" type="checkbox" id="chkDontWarnQty" style="cursor: pointer; width: 17px; height: 17px; border: 1.5px solid #475569;">
                    <label class="form-check-label ms-1" for="chkDontWarnQty" style="font-size: 13.5px !important; font-weight: 500 !important; color: #334155 !important; cursor: pointer; line-height: 1.3;">
                        Don't warn me again about insufficient item quantity
                    </label>
                </div>
            </div>
            <div class="modal-footer py-1.5 px-3 d-flex justify-content-between" style="background: #e2e8f0;">
                <button type="button" class="btn btn-secondary btn-sm px-3" id="btnQESeek" style="font-size: 13.5px; font-weight: 500;">Seek</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-danger btn-sm px-3" id="btnQERemoveItem" style="font-size: 13.5px; font-weight: 600;">Remove Item</button>
                    <button type="button" class="btn btn-primary btn-sm px-4" id="btnQEContinue" style="font-size: 14px; font-weight: 700;">Continue</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal 12: Staff Waiting for Price Approval --}}
<div class="modal fade" id="modalStaffWaitingApproval" tabindex="-1" data-backdrop="static" data-bs-backdrop="static" data-keyboard="false" data-bs-keyboard="false" aria-hidden="true" style="z-index: 1085;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px; overflow: hidden; border: 2px solid #2563eb !important;">
            <div class="modal-header py-2.5 px-3 text-white" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%); border-bottom: 2px solid #3b82f6;">
                <div class="d-flex align-items-center gap-2">
                    <span class="spinner-border spinner-border-sm text-warning" role="status"></span>
                    <h6 class="modal-title fw-bold mb-0 text-white" style="font-size: 13.5px;">Waiting for Admin Permission</h6>
                </div>
                <span class="badge bg-light text-primary font-monospace" id="waitingReqIdBadge">Req #--</span>
            </div>
            <div class="modal-body p-3 text-center" style="background: #f8fafc;">
                <div class="py-2">
                    <div class="mb-3">
                        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden">Waiting...</span>
                        </div>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" id="waitingItemNameText">-</h6>
                    <p class="text-muted small mb-3" id="waitingItemDescText">-</p>

                    <div class="card border p-2 mb-3 bg-white" style="border-color: #cbd5e1 !important;">
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted small">Quantity:</span>
                            <span class="fw-bold text-dark" id="waitingQtyText">1</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted small">Root / Floor Price:</span>
                            <span class="fw-bold text-secondary font-monospace" id="waitingRootPriceText">Rs. 0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span class="text-danger small fw-bold">Requested Price:</span>
                            <span class="fw-bolder text-danger fs-6 font-monospace" id="waitingReqPriceText">Rs. 0.00</span>
                        </div>
                    </div>

                    <div class="alert alert-info py-2 px-3 small mb-0 text-start" style="font-size: 11.5px; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;">
                        <i class="fas fa-info-circle me-1"></i>
                        A notification has been sent to Admin / Super Admin. This screen will automatically update as soon as Admin allows or rejects the request.
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3 d-flex justify-content-between bg-light" style="border-top: 1px solid #cbd5e1;">
                <span class="text-muted small" style="font-size: 11px;">
                    <i class="fas fa-sync fa-spin me-1 text-primary"></i> Listening for Admin...
                </span>
                <button type="button" class="btn btn-secondary btn-sm px-3 fw-bold" id="btnCancelWaitingApproval">
                    <i class="fas fa-times me-1"></i> Cancel Request
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
// ==============================================================
// GLOBAL CATALOG TOGGLE & F4 KEY HANDLER (IMMEDIATE AVAILABILITY)
// ==============================================================
window.openCatalog = function(e) {
    if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
    if (e && typeof e.preventDefault === 'function') e.preventDefault();

    const panel = document.getElementById('qbCatalogPanel');
    const backdrop = document.getElementById('qbCatalogBackdrop');
    if (panel) panel.classList.add('open');
    if (backdrop) backdrop.classList.add('open');
    document.body.classList.add('catalog-open');

    const topBtn = document.getElementById('qbBtnToggleCatalog');
    if (topBtn) {
        topBtn.classList.add('active');
        topBtn.innerHTML = '<i class="fas fa-times me-1"></i> <span>Hide Slider</span> <kbd>F4</kbd>';
    }
    const bannerBtn = document.getElementById('qbBtnToggleCatalogBanner');
    if (bannerBtn) {
        bannerBtn.classList.add('active');
        bannerBtn.innerHTML = '<i class="fas fa-times me-1"></i> <span>Hide Slider</span>';
    }
    const arrow = document.getElementById('qbHandleArrow');
    if (arrow) arrow.className = 'fas fa-chevron-right';

    const sideBtn = document.getElementById('btnQuickPick');
    if (sideBtn) sideBtn.classList.add('active-btn-glow');

    if (typeof window.loadCatalogCategories === 'function' && !window.catalogCategoriesLoaded) {
        window.loadCatalogCategories();
    }
    if (typeof window.loadCatalogProducts === 'function' && !window.catalogProductsLoaded) {
        window.loadCatalogProducts(window.activeCatalogCategory || 'all');
    }
};

window.closeCatalog = function(e) {
    if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
    if (e && typeof e.preventDefault === 'function') e.preventDefault();

    const panel = document.getElementById('qbCatalogPanel');
    const backdrop = document.getElementById('qbCatalogBackdrop');
    if (panel) panel.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
    document.body.classList.remove('catalog-open');

    const topBtn = document.getElementById('qbBtnToggleCatalog');
    if (topBtn) {
        topBtn.classList.remove('active');
        topBtn.innerHTML = '<i class="fas fa-th-large me-1"></i> <span>Catalog Slider</span> <kbd>F4</kbd>';
    }
    const bannerBtn = document.getElementById('qbBtnToggleCatalogBanner');
    if (bannerBtn) {
        bannerBtn.classList.remove('active');
        bannerBtn.innerHTML = '<i class="fas fa-th-large me-1 text-primary"></i> <span>Show Products Slider</span>';
    }
    const arrow = document.getElementById('qbHandleArrow');
    if (arrow) arrow.className = 'fas fa-chevron-left';

    const sideBtn = document.getElementById('btnQuickPick');
    if (sideBtn) sideBtn.classList.remove('active-btn-glow');
};

window.toggleCatalog = function(e) {
    if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
    if (e && typeof e.preventDefault === 'function') e.preventDefault();

    const panel = document.getElementById('qbCatalogPanel');
    if (panel && panel.classList.contains('open')) {
        window.closeCatalog(e);
    } else {
        window.openCatalog(e);
    }
};

function toggleCatalog(e) { window.toggleCatalog(e); }
function openCatalog(e) { window.openCatalog(e); }
function closeCatalog(e) { window.closeCatalog(e); }

// Global Keyboard Shortcuts (F4 Toggle Catalog, Escape Hide Catalog / Modals)
window.addEventListener('keydown', function(e) {
    if (e.key === 'F4' || e.keyCode === 115) {
        e.preventDefault();
        e.stopPropagation();
        window.toggleCatalog();
    } else if (e.key === 'Escape' || e.key === 'Esc' || e.keyCode === 27) {
        // If an open modal exists, hide it first
        const openModal = document.querySelector('.modal.show');
        if (openModal) {
            e.preventDefault();
            e.stopPropagation();
            $(openModal).modal('hide');
            return;
        }
        // If catalog panel is open, close/hide it
        const panel = document.getElementById('qbCatalogPanel');
        if (panel && panel.classList.contains('open')) {
            e.preventDefault();
            e.stopPropagation();
            window.closeCatalog(e);
        }
    }
}, true);

// Auto-reveal Side Catalog Button when cursor connects to the right boundary of the device
(function initSideCatalogEdgeDetection() {
    let hideTimer = null;

    function getHandle() {
        return document.getElementById('qbFloatingToggleCatalog');
    }

    function revealHandle() {
        if (document.body.classList.contains('catalog-open')) return;
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
        const handle = getHandle();
        if (handle) handle.classList.add('qb-handle-revealed');
    }

    function scheduleHideHandle(delay = 400) {
        if (document.body.classList.contains('catalog-open')) return;
        if (hideTimer) clearTimeout(hideTimer);
        hideTimer = setTimeout(function() {
            const handle = getHandle();
            if (handle) handle.classList.remove('qb-handle-revealed');
        }, delay);
    }

    // Window-level mouse tracking: check distance from right boundary of screen
    window.addEventListener('mousemove', function(e) {
        if (document.body.classList.contains('catalog-open')) return;

        // When mouse cursor reaches within 18px of the right boundary of device
        const distFromRight = window.innerWidth - e.clientX;
        if (distFromRight <= 18) {
            revealHandle();
        } else if (distFromRight > 85) {
            // Once cursor moves away past the handle width into workspace
            scheduleHideHandle(250);
        }
    }, { passive: true });

    // Direct event bindings on sensor & handle
    function bindListeners() {
        const handle = getHandle();
        const sensor = document.getElementById('qbRightEdgeSensor');

        if (sensor) {
            sensor.addEventListener('mouseenter', revealHandle);
        }
        if (handle) {
            handle.addEventListener('mouseenter', revealHandle);
            handle.addEventListener('mouseleave', function() {
                scheduleHideHandle(400);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindListeners);
    } else {
        bindListeners();
    }
})();

// ==============================================================
// SALES GRID COLUMN VISIBILITY SYSTEM (MATCHING PRODUCT CREATE)
// ==============================================================
window.SALES_GRID_COLUMNS = [
    { key: 'col-item-no',     label: 'Item #',             default: true },
    { key: 'col-image',       label: 'Image',              default: true },
    { key: 'col-item-name',   label: 'Product Name',       default: true },
    { key: 'col-sales-desc',  label: 'Sales Description',  default: false },
    { key: 'col-vendor-desc', label: 'Vendor Description', default: false },
    { key: 'col-attribute',   label: 'Attribute',          default: true },
    { key: 'col-size',        label: 'Size',               default: true },
    { key: 'col-qty',         label: 'Qty',                default: true },
    { key: 'col-price',       label: 'Price',              default: true },
    { key: 'col-ext-price',   label: 'Ext Price',          default: true }
];
window.SALES_GRID_COL_STORAGE_KEY = 'kent_sales_grid_columns_v5';

window.getSalesGridColPrefs = function() {
    const defaults = {};
    window.SALES_GRID_COLUMNS.forEach(function(c) { defaults[c.key] = c.default; });
    try {
        const saved = localStorage.getItem(window.SALES_GRID_COL_STORAGE_KEY);
        if (saved) {
            const parsed = JSON.parse(saved);
            if (parsed && typeof parsed === 'object') {
                return Object.assign({}, defaults, parsed);
            }
        }
    } catch(e) {}
    return defaults;
};

window.saveSalesGridColPrefs = function(prefs) {
    try {
        localStorage.setItem(window.SALES_GRID_COL_STORAGE_KEY, JSON.stringify(prefs));
    } catch(e) {}
};

window.applySalesGridColVisibility = function(prefs) {
    if (!prefs) prefs = window.getSalesGridColPrefs();
    let styleEl = document.getElementById('kentSalesGridColumnsCustomStyle');
    if (!styleEl) {
        styleEl = document.createElement('style');
        styleEl.id = 'kentSalesGridColumnsCustomStyle';
        document.head.appendChild(styleEl);
    }

    const cssRules = [];
    window.SALES_GRID_COLUMNS.forEach(function(col) {
        const isVisible = (prefs[col.key] !== false);
        if (!isVisible) {
            cssRules.push(
                '#qbMainGridTable .' + col.key + ' { display: none !important; }\n' +
                '#qbMainGridTable th.' + col.key + ' { display: none !important; }\n' +
                '#qbMainGridTable td.' + col.key + ' { display: none !important; }'
            );
        }
        document.querySelectorAll('#qbMainGridTable .' + col.key).forEach(function(el) {
            if (isVisible) {
                el.style.removeProperty('display');
            } else {
                el.style.setProperty('display', 'none', 'important');
            }
        });
    });
    styleEl.textContent = cssRules.join('\n');
};

window.updateSalesCardUI = function(colKey, isChecked) {
    const card = document.getElementById('card_sales_' + colKey);
    const chk = document.getElementById('chk_sales_' + colKey);
    if (chk) chk.checked = isChecked;
    if (card) {
        if (isChecked) {
            card.classList.add('is-active');
        } else {
            card.classList.remove('is-active');
        }
    }
};

window.toggleSalesColumnCard = function(colKey) {
    const prefs = window.getSalesGridColPrefs();
    const currentVal = (prefs[colKey] !== false);
    const newVal = !currentVal;

    // Prevent hiding all columns (at least 1 must remain visible)
    if (!newVal) {
        let activeCount = 0;
        window.SALES_GRID_COLUMNS.forEach(function(c) {
            if (c.key === colKey) return;
            if (prefs[c.key] !== false) activeCount++;
        });
        if (activeCount === 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: 'At least one column must remain visible',
                    showConfirmButton: false,
                    timer: 1600
                });
            }
            return;
        }
    }

    prefs[colKey] = newVal;
    window.updateSalesCardUI(colKey, newVal);
    window.saveSalesGridColPrefs(prefs);
    window.applySalesGridColVisibility(prefs);
};

window.syncSalesColumnsModalCards = function() {
    const prefs = window.getSalesGridColPrefs();
    window.SALES_GRID_COLUMNS.forEach(function(col) {
        const isChecked = (prefs[col.key] !== false);
        window.updateSalesCardUI(col.key, isChecked);
    });
};

window.openCustomizeSalesColumnsModal = function(e) {
    if (e && typeof e.preventDefault === 'function') e.preventDefault();
    if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
    if (typeof window.syncSalesColumnsModalCards === 'function') {
        window.syncSalesColumnsModalCards();
    }
    $('#modalCustomizeSalesColumns').modal('show');
};

window.productImageCache = window.productImageCache || {};

window.openItemImageModal = function(uid, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    const row = (typeof window.getGridRowByUid === 'function') 
        ? window.getGridRowByUid(uid) 
        : (typeof gridRows !== 'undefined' ? gridRows.find(r => r.uid === uid) : null);
    if (!row) return;

    $('#itemPreviewModalTitle').text(row.itemName || 'Item Preview');
    $('#itemPreviewModalSubtitle').text((row.itemNumber ? '#' + row.itemNumber + ' • ' : '') + (row.salesDesc || row.itemName || ''));
    $('#itemPreviewName').text(row.itemName || '-');
    $('#itemPreviewSalesDesc').text(row.salesDesc || '-');
    $('#itemPreviewItemNo').text(row.itemNumber || '-');
    $('#itemPreviewAttribute').text(row.attribute || '-');
    $('#itemPreviewSize').text(row.size || '-');
    
    // Sky and Root P-Codes
    let skyVal = row.pCode || '';
    if (!skyVal && row.price && typeof window.encodeToPCode === 'function') {
        skyVal = window.encodeToPCode(row.price);
    }
    let rotVal = row.rotCode || '';
    if (!rotVal && row.rootPrice && typeof window.encodeToPCode === 'function') {
        rotVal = window.encodeToPCode(row.rootPrice);
    }
    if (!rotVal && row.colorJson) {
        try {
            const vData = (typeof row.colorJson === 'string') ? JSON.parse(row.colorJson) : row.colorJson;
            if (vData) {
                rotVal = vData.rot_p_code || '';
                if (!rotVal && (vData.wholesale_price || vData.rot_price) && typeof window.encodeToPCode === 'function') {
                    rotVal = window.encodeToPCode(vData.wholesale_price || vData.rot_price);
                }
            }
        } catch (e) {}
    }

    const combVal = (window.formatCombinedPCode ? window.formatCombinedPCode(skyVal, rotVal) : (skyVal && rotVal ? `${skyVal}-${rotVal}` : (skyVal || rotVal))) || '---';
    $('#itemPreviewSkyVal').text(skyVal || '---');
    $('#itemPreviewRotVal').text(rotVal || '---');
    $('#itemPreviewCombinedVal').text(combVal);
    $('#itemPreviewPCode').text(combVal);

    $('#itemPreviewVendor').text(row.vendorDesc || '-');
    const numericPrice = parseFloat(row.price || 0);
    $('#itemPreviewPrice').text('Rs. ' + numericPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    $('#itemPreviewUnitBadge').html(`<span class="badge bg-light text-primary border font-monospace px-2.5 py-1" style="font-size: 13px; font-weight: 700;">${row.uomName || row.unit || 'Pcs'}</span>`);
    
    // Stock on Hand
    const stockQty = (row.stock !== undefined) ? row.stock : 0;
    $('#itemPreviewStockVal').text(stockQty);

    let imgUrl = row.image || '';
    if (!imgUrl && row.productId && window.productImageCache && window.productImageCache[row.productId]) {
        imgUrl = window.productImageCache[row.productId];
    }

    if (imgUrl) {
        $('#itemPreviewModalImg').attr('src', imgUrl).show();
        $('#itemPreviewModalNoImg').hide();
        $('#itemPreviewOpenNewTab').attr('href', imgUrl).css('display', 'inline-flex');
    } else {
        if (row.productId) {
            $.ajax({
                url: '{{ route('products.ajax.search', [], false) }}',
                data: { product_id: row.productId },
                dataType: 'json',
                success: function(res) {
                    if (res && res.results && res.results.length && res.results[0].image) {
                        const foundImg = res.results[0].image;
                        row.image = foundImg;
                        if (window.productImageCache) window.productImageCache[row.productId] = foundImg;
                        $('#itemPreviewModalImg').attr('src', foundImg).show();
                        $('#itemPreviewModalNoImg').hide();
                        $('#itemPreviewOpenNewTab').attr('href', foundImg).css('display', 'inline-flex');
                        if (typeof renderGrid === 'function') renderGrid();
                    }
                }
            });
        }
        $('#itemPreviewModalImg').hide();
        $('#itemPreviewModalNoImg').show();
        $('#itemPreviewOpenNewTab').hide();
    }

    $('#modalItemImagePreview').modal('show');
};

// Immediate application on parse so columns do not flicker
window.applySalesGridColVisibility();
window.isUserAdmin = {{ auth()->check() && auth()->user()->isSuperAdmin() ? 'true' : 'false' }};
window.currentUserId = {{ auth()->id() ?? 'null' }};
window.currentUserName = "{{ addslashes(auth()->user()->name ?? 'Staff') }}";

$(document).ready(function() {
    // CSRF Token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        }
    });

    let currentActivePaymentMethod = 'cash';
    let selectedRowUid = null;
    let gridRows = []; // State of rows in table

    // Global Payment Tender & Account Allocation State
    window.qbModalAccountsList = @json($modalAccountsJson ?? []);
    window.qbChartAccountsList = @json($chartAccountsJson ?? []);
    window.orderPaymentAllocation = {
        method: 'cash',
        cashAmount: 0,
        bankAmount: 0,
        cashAccountId: "{{ $defaultCashAccountId ?? 2 }}",
        bankAccountId: "{{ $defaultBankAccountId ?? 12 }}",
        khataAmount: 0,
        extraSplits: []
    };

    // ==============================================================
    // MULTI-ORDER BILL MANAGEMENT (ODOO POS STYLE)
    // ==============================================================
    let orders = [];
    let activeOrderIndex = 0;

    function createEmptyOrder(num) {
        return {
            id: 'ord_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5),
            number: num,
            gridRows: [],
            selectedRowUid: null,
            paymentMethod: 'cash',
            paymentAllocation: {
                method: 'cash',
                cashAmount: 0,
                bankAmount: 0,
                cashAccountId: "{{ $defaultCashAccountId ?? 2 }}",
                bankAccountId: "{{ $defaultBankAccountId ?? 12 }}",
                khataAmount: 0,
                extraSplits: []
            },
            customer: {
                id: '',
                is_walkin: '1',
                walkin_name: 'Walk-in Customer',
                address: '',
                tel: '',
                previousBalance: '0',
                rangeBalance: '0',
                statusLabel: 'Walk-in Customer',
                detailsText: '',
                salesOfficerId: ''
            },
            carpenter: {
                id: '',
                type: 'percentage',
                rate: '0',
                amount: '0',
                name: 'Carpenter'
            },
            notes: ''
        };
    }

    function saveCurrentOrderState() {
        if (!orders || !orders[activeOrderIndex]) return;
        orders[activeOrderIndex].gridRows = JSON.parse(JSON.stringify(gridRows));
        orders[activeOrderIndex].selectedRowUid = selectedRowUid;
        orders[activeOrderIndex].paymentMethod = currentActivePaymentMethod;
        orders[activeOrderIndex].paymentAllocation = JSON.parse(JSON.stringify(orderPaymentAllocation));
        orders[activeOrderIndex].customer = {
            id: $('#customerSelect').val() || '',
            is_walkin: $('#is_walkin').val() || '1',
            walkin_name: $('#walkinNameInput').val() || 'Walk-in Customer',
            walkin_phone: $('#walkinPhoneInput').val() || $('#tel').val() || '',
            walkin_address: $('#walkinAddressInput').val() || $('#address').val() || '',
            walkin_cnic: $('#walkinCnicInput').val() || '',
            address: $('#address').val() || '',
            tel: $('#tel').val() || '',
            previousBalance: $('#previousBalance').val() || '0',
            rangeBalance: $('#rangeBalance').val() || '0',
            statusLabel: $('#qbCustomerStatusLabel').text() || 'Walk-in Customer',
            detailsText: $('#qbCustomerDetailsText').text() || '',
            customer_code: $('#qbCustomerAvatarBadge').data('custCode') || '',
            salesOfficerId: $('#salesOfficerId').val() || ''
        };
        orders[activeOrderIndex].carpenter = {
            id: $('#carpenter_id').val() || '',
            type: $('#carpenter_commission_type').val() || 'percentage',
            rate: $('#carpenter_commission_rate').val() || '0',
            amount: $('#carpenter_commission_amount').val() || '0',
            name: $('#carpenterBtnText').text() || 'Carpenter'
        };
        orders[activeOrderIndex].notes = $('#saleNotes').length ? $('#saleNotes').val() : '';
    }

    function loadOrderState(index) {
        if (index < 0 || index >= orders.length) return;
        activeOrderIndex = index;
        const ord = orders[index];

        // 1. Restore gridRows
        gridRows = JSON.parse(JSON.stringify(ord.gridRows || []));
        selectedRowUid = ord.selectedRowUid || null;

        // 2. Restore customer details
        const c = ord.customer;
        if (c && c.is_walkin === '0' && c.id) {
            setCustomer({
                id: c.id,
                customer_id: c.customer_code || '',
                customer_name: c.walkin_name,
                address: c.address,
                mobile: c.tel,
                previous_balance: c.previousBalance,
                balance_range: c.rangeBalance,
                sales_officer_id: c.salesOfficerId
            });
        } else {
            applyWalkinDetails({
                name: (c && c.walkin_name) ? c.walkin_name : 'Walk-in Customer',
                phone: (c && (c.walkin_phone || c.tel)) ? (c.walkin_phone || c.tel) : '',
                address: (c && (c.walkin_address || c.address)) ? (c.walkin_address || c.address) : '',
                cnic: (c && c.walkin_cnic) ? c.walkin_cnic : ''
            });
        }

        // 3. Restore payment method & allocation
        if (ord.paymentAllocation) {
            orderPaymentAllocation = JSON.parse(JSON.stringify(ord.paymentAllocation));
            currentActivePaymentMethod = orderPaymentAllocation.method || 'cash';
        } else {
            currentActivePaymentMethod = ord.paymentMethod || 'cash';
            orderPaymentAllocation = {
                method: currentActivePaymentMethod,
                cashAmount: 0,
                bankAmount: 0,
                cashAccountId: "{{ $defaultCashAccountId ?? 2 }}",
                bankAccountId: "{{ $defaultBankAccountId ?? 3 }}",
                khataAmount: 0
            };
        }
        $('.qb-pay-tab').removeClass('active');
        $(`.qb-pay-tab[data-method="${currentActivePaymentMethod}"]`).addClass('active');

        // 4. Restore notes
        if ($('#saleNotes').length && ord.notes !== undefined) {
            $('#saleNotes').val(ord.notes);
        }

        // 5. Restore Carpenter Commission
        const carp = ord.carpenter || {};
        $('#carpenter_id').val(carp.id || '');
        $('#carpenter_commission_type').val(carp.type || 'percentage');
        $('#carpenter_commission_rate').val(carp.rate || '0');
        $('#carpenter_commission_amount').val(carp.amount || '0');

        if (carp.id && parseInt(carp.id) > 0) {
            const dispName = (carp.name && carp.name !== 'Carpenter') ? carp.name : 'Carpenter';
            $('#carpenterBtnText').text(dispName.length > 10 ? dispName.substring(0, 10) + '...' : dispName);
            const badgeText = carp.type === 'fixed' ? ('Rs.' + carp.rate) : (carp.rate + '%');
            $('#carpenterActiveBadge').removeClass('d-none').text(badgeText);
            $('#btnCarpenterCommission').addClass('border-success text-success');
        } else {
            $('#carpenterBtnText').text('Carpenter');
            $('#carpenterActiveBadge').addClass('d-none');
            $('#btnCarpenterCommission').removeClass('border-success text-success');
        }

        renderGrid();
        renderOrderTabs();
        syncPaymentAccounts();
    }

    function renderOrderTabs() {
        const $container = $('#qbOrderTabsWrapper');
        if (!$container.length) return;
        $container.empty();

        orders.forEach((ord, i) => {
            const isActive = (i === activeOrderIndex);
            const count = (ord.gridRows ? ord.gridRows.length : 0);
            const countBadge = count > 0 
                ? `<span class="qb-order-badge">${count}</span>` 
                : '';

            const $tab = $(`
                <div class="qb-order-tab ${isActive ? 'active' : ''}" data-index="${i}" title="Order #${ord.number} (${count} items)">
                    <i class="fas fa-receipt" style="font-size: 10px; opacity: 0.85;"></i>
                    <span>Order ${ord.number}</span>
                    ${countBadge}
                    <span class="qb-order-tab-close" data-index="${i}" title="Discard Order #${ord.number}">&times;</span>
                </div>
            `);
            $container.append($tab);
        });
    }

    function addNewOrder() {
        saveCurrentOrderState();
        const nextNum = orders.length + 1;
        const newOrd = createEmptyOrder(nextNum);
        orders.push(newOrd);
        activeOrderIndex = orders.length - 1;
        loadOrderState(activeOrderIndex);
    }

    function discardOrder(index, e) {
        if (e) {
            e.stopPropagation();
            e.preventDefault();
        }
        saveCurrentOrderState();
        const ord = orders[index];
        if (!ord) return;

        const count = ord.gridRows ? ord.gridRows.length : 0;

        function executeDiscard() {
            orders.splice(index, 1);
            if (orders.length === 0) {
                orders = [createEmptyOrder(1)];
                activeOrderIndex = 0;
            } else {
                // Renumber remaining orders sequentially so series stays clean (1, 2, 3...)
                orders.forEach((o, i) => {
                    o.number = i + 1;
                });
                if (activeOrderIndex >= orders.length) {
                    activeOrderIndex = orders.length - 1;
                } else if (activeOrderIndex > index) {
                    activeOrderIndex -= 1;
                }
            }
            loadOrderState(activeOrderIndex);
        }

        if (count > 0) {
            Swal.fire({
                title: `Discard Order ${ord.number}?`,
                text: `This bill has ${count} item(s). All entered items will be discarded.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Discard',
                cancelButtonText: 'Keep Bill'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeDiscard();
                }
            });
        } else {
            // Discard empty tab immediately
            executeDiscard();
        }
    }

    // Switch Order Tab on Click
    $(document).on('click', '.qb-order-tab', function(e) {
        if ($(e.target).closest('.qb-order-tab-close').length) return;
        const idx = parseInt($(this).data('index'));
        if (!isNaN(idx) && idx !== activeOrderIndex) {
            saveCurrentOrderState();
            loadOrderState(idx);
        }
    });

    // Discard Tab Cross Button Click
    $(document).on('click', '.qb-order-tab-close', function(e) {
        e.stopPropagation();
        e.preventDefault();
        const idx = parseInt($(this).data('index'));
        if (!isNaN(idx)) {
            discardOrder(idx, e);
        }
    });

    // Add Order (+) Button Click
    $(document).on('click', '#qbBtnAddOrder', function(e) {
        e.preventDefault();
        addNewOrder();
    });

    // Keyboard shortcut: Ctrl + Alt + N to create new order bill tab
    $(document).on('keydown', function(e) {
        if (e.ctrlKey && e.altKey && (e.key === 'n' || e.key === 'N')) {
            e.preventDefault();
            addNewOrder();
        }
    });

    // Initial order setup
    orders = [createEmptyOrder(1)];
    activeOrderIndex = 0;

    // Audio feedback for barcode scan (subtle beep)
    function playBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 880;
            gain.gain.value = 0.08;
            osc.start();
            setTimeout(() => { osc.stop(); ctx.close(); }, 80);
        } catch(e) {}
    }

    // ==============================================================
    // 1. AUTOCOMPLETE & DROPDOWN HELPER FUNCTIONS
    // ==============================================================
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function navigateDropdown($container, direction) {
        if (!$container.is(':visible')) return;
        const items = $container.find('.qb-product-search-item, .qb-customer-search-item, .qb-autocomplete-item');
        if (!items.length) return;
        let index = items.index(items.filter('.selected'));
        index += direction;
        if (index < 0) index = items.length - 1;
        if (index >= items.length) index = 0;
        items.removeClass('selected');
        const $curr = items.eq(index).addClass('selected');
        if ($curr.length && $curr[0].scrollIntoView) {
            $curr[0].scrollIntoView({ block: 'nearest' });
        }
    }

    // ==============================================================
    // 2. AUTOCOMPLETE: SCAN OR ENTER ITEM INFORMATION (QUICKBOOKS STYLE)
    // ==============================================================
    let itemSearchTimeout = null;
    window._qbCurrentItemResults = [];
    const $itemInput = $('#qbItemSearchInput');
    const $itemResults = $('#qbItemSearchResults');

    function isVariantActive(v) {
        if (!v) return false;
        if (v.is_active === 0 || v.is_active === '0' || v.is_active === false) return false;
        let vd = v._vData;
        if (!vd && v.variant_data) {
            try { vd = JSON.parse(atob(v.variant_data)); } catch(e) {
                try { vd = typeof v.variant_data === 'object' ? v.variant_data : JSON.parse(v.variant_data); } catch(e2) {}
            }
        }
        if (vd && (vd.is_active === 0 || vd.is_active === '0' || vd.is_active === false)) return false;
        return true;
    }

    function renderItemDropdown(results) {
        const activeResults = (results || []).filter(r => isVariantActive(r));
        window._qbCurrentItemResults = activeResults;

        if (!activeResults.length) {
            $itemResults.html(`
                <div class="p-4 text-muted text-center" style="font-size:12px;">
                    <i class="fas fa-box-open fa-2x text-secondary mb-2 d-block"></i>
                    No products found
                </div>
            `).show();
            return;
        }

        let html = `
            <div class="qb-dropdown-table-wrap">
                <table class="qb-dropdown-table">
                    <thead>
                        <tr>
                            <th class="col-qb-item-no" style="text-align: center; white-space: nowrap;">U-Code</th>
                            <th class="col-qb-serial-no" style="text-align: center; white-space: nowrap;">Item #</th>
                            <th class="col-qb-image" style="text-align: center; white-space: nowrap; width: 46px;">Image</th>
                            <th class="col-qb-item-name" style="text-align: left; white-space: nowrap;">Item Name</th>
                            <th class="col-qb-desc" style="text-align: left; white-space: nowrap;">Description</th>
                            <th class="col-qb-attr" style="text-align: center; white-space: nowrap;">Attribute</th>
                            <th class="col-qb-size" style="text-align: center; white-space: nowrap;">Size</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        const firstActiveIdx = 0;

        activeResults.forEach((item, index) => {
            const isActive = true;
            const parsed = (typeof window.parseItemDetailsClean === 'function') 
                ? window.parseItemDetailsClean(item) 
                : {
                    itemName: item.name || item.item_name || 'Item',
                    salesDesc: item.sales_desc || item.name || '',
                    attribute: item.attribute || item.color || '-',
                    size: item.size || '-'
                };

            const itemName = parsed.itemName || item.name || item.item_name || 'Item';
            let desc = (parsed.salesDesc || item.sales_desc || item.variant_name || item.name || item.text || '').trim();
            const attr = parsed.attribute || item.attribute || item.color || '-';
            const size = parsed.size || item.size || '-';

            // Strip product name prefix from description so only attributes show
            if (itemName && desc.toLowerCase().startsWith(itemName.toLowerCase())) {
                desc = desc.slice(itemName.length).trim();
            }
            if (desc.startsWith('(') && desc.endsWith(')')) {
                desc = desc.slice(1, -1).trim();
            }
            if (!desc) {
                desc = [attr, size].filter(v => v && v !== '-').join(' / ') || '-';
            }
            const sku = item.sku || item.item_code || item.serial_no || '';
            const itemNumber = item.item_number ? String(item.item_number).trim() : '';
            const serialNo = item.serial_no ? String(item.serial_no).trim() : '';

            // U-Code presentation (Only unique code, or '-' if none)
            let itemNoHtml = '<span style="color: #64748b; font-weight: 700; font-size: 17px;">-</span>';
            if (itemNumber) {
                itemNoHtml = `<span class="font-monospace" style="color: #1e3a8a !important; font-weight: 800; font-size: 17px;">${escapeHtml(itemNumber)}</span>`;
            }

            // Item # presentation (serial_no e.g. RTV-0005, or '-' if none)
            let serialNoHtml = '<span style="color: #64748b; font-weight: 700; font-size: 17px;">-</span>';
            if (serialNo) {
                serialNoHtml = `<span class="font-monospace" style="color: #1e3a8a !important; font-weight: 800; font-size: 17px;">${escapeHtml(serialNo)}</span>`;
            }

            // Small thumbnail image
            let itemImg = item.image || item.image_url || (item.raw && (item.raw.image || item.raw.image_url)) || '';
            if (itemImg && typeof itemImg === 'string' && !itemImg.startsWith('http') && !itemImg.startsWith('/') && !itemImg.startsWith('data:')) {
                itemImg = '/uploads/products/' + itemImg;
            }
            const imgHtml = itemImg
                ? `<img src="${escapeHtml(itemImg)}" alt="" class="qb-dropdown-thumb" style="cursor: zoom-in;" title="Click to view large image" onerror="this.outerHTML='<i class=\\'fas fa-image text-muted\\' style=\\'font-size:13px;opacity:0.4;\\'></i>'">`
                : `<i class="fas fa-image text-muted" style="font-size: 13px; opacity: 0.4;"></i>`;

            // Attribute (Plain text, no badge)
            const attrHtml = (attr && attr !== '-') 
                ? `<span style="color: #0f172a !important; font-size: 17px; font-weight: 700;">${escapeHtml(attr)}</span>` 
                : '<span style="color: #64748b; font-weight: 700; font-size: 17px;">-</span>';

            // Size (Plain text, no badge)
            const sizeHtml = (size && size !== '-') 
                ? `<span style="color: #0f172a !important; font-size: 17px; font-weight: 700;">${escapeHtml(size)}</span>` 
                : '<span style="color: #64748b; font-weight: 700; font-size: 17px;">-</span>';

            html += `
            <tr class="qb-autocomplete-item ${isActive ? 'qb-product-search-item' : 'qb-product-search-item-disabled text-muted'} ${index === firstActiveIdx ? 'selected' : ''}" data-index="${index}" ${isActive ? `data-json='${JSON.stringify(item).replace(/'/g, "&apos;")}'` : 'style="opacity: 0.5; background: #f1f5f9; cursor: not-allowed;" title="This variant is disabled"'}>
                <td style="text-align: center; vertical-align: middle; white-space: nowrap;">${itemNoHtml}</td>
                <td style="text-align: center; vertical-align: middle; white-space: nowrap;">${serialNoHtml}</td>
                <td style="text-align: center; vertical-align: middle; white-space: nowrap;">${imgHtml}</td>
                <td style="vertical-align: middle; white-space: nowrap;" title="${escapeHtml(itemName)}">
                    <strong style="font-size: 17px; font-weight: 800; color: ${isActive ? '#1e40af' : '#64748b'} !important;">${escapeHtml(itemName)}</strong>
                    ${!isActive ? '<span class="badge bg-danger ms-1" style="font-size: 10px; vertical-align: middle;">Disabled</span>' : ''}
                </td>
                <td style="vertical-align: middle; white-space: nowrap;" title="${escapeHtml(desc)}">
                    <span style="font-size: 17px; font-weight: 700; color: ${isActive ? '#0f172a' : '#64748b'} !important;">${escapeHtml(desc)}</span>
                </td>
                <td style="text-align: center; vertical-align: middle; white-space: nowrap;">${attrHtml}</td>
                <td style="text-align: center; vertical-align: middle; white-space: nowrap;">${sizeHtml}</td>
            </tr>`;
        });

        html += `
                    </tbody>
                </table>
            </div>
            <div class="qb-dropdown-footer px-2 py-1 bg-light border-top text-muted d-flex justify-content-between align-items-center" style="font-size: 10.5px; background: #f8fafc;">
                <span class="text-secondary"><i class="fas fa-info-circle me-1 text-info"></i> Total <strong>${activeResults.length}</strong> matching item(s)</span>
                <span class="text-secondary fst-italic">Press Enter or click row to select</span>
            </div>
        `;
        $itemResults.html(html).show();
        initResizableTableColumns($itemResults.find('.qb-dropdown-table')[0], 'qb_dropdown_col_widths');
    }

    /**
     * Enables drag-to-resize on table header columns and persists widths in localStorage.
     */
    function initResizableTableColumns(tableEl, storageKey) {
        if (!tableEl) return;
        const headers = tableEl.querySelectorAll('thead th');
        if (!headers.length) return;

        let savedWidths = {};
        try {
            savedWidths = JSON.parse(localStorage.getItem(storageKey) || '{}') || {};
        } catch (e) {
            savedWidths = {};
        }

        const colKeys = Object.keys(savedWidths).filter(k => k !== '_containerW');
        const hasSaved = colKeys.length > 0;
        const measuredWidths = [];
        const currentContainerW = tableEl.parentElement ? tableEl.parentElement.clientWidth : tableEl.getBoundingClientRect().width;
        const savedContainerW = Number(savedWidths._containerW) || 0;
        const scaleFactor = (savedContainerW > 0 && currentContainerW > 0) ? (currentContainerW / savedContainerW) : 1;

        if (hasSaved) {
            // Measure natural auto-layout widths before switching to fixed so unsaved 1% columns never collapse
            headers.forEach((th) => {
                const rawW = th.getBoundingClientRect().width;
                measuredWidths.push(rawW > 0 ? Math.max(48, Math.round(rawW)) : 0);
            });
            tableEl.style.setProperty('table-layout', 'fixed', 'important');
            if (scaleFactor !== 1) {
                colKeys.forEach(k => {
                    savedWidths[k] = Math.max(48, Math.round(savedWidths[k] * scaleFactor));
                });
                savedWidths._containerW = Math.round(currentContainerW);
            }
        }

        const getVisibleHeaders = () => Array.from(headers).filter(h => {
            const st = window.getComputedStyle(h);
            return st.display !== 'none' && h.offsetParent !== null;
        });

        const rebalanceLastColumn = () => {
            const vis = getVisibleHeaders();
            if (!vis.length) return;
            const lastTh = vis[vis.length - 1];
            const containerW = tableEl.parentElement ? tableEl.parentElement.clientWidth : tableEl.getBoundingClientRect().width;
            if (!containerW) return;
            let otherSum = 0;
            for (let i = 0; i < vis.length - 1; i++) {
                otherSum += vis[i].getBoundingClientRect().width;
            }
            const lastW = Math.max(48, Math.round(containerW - otherSum));
            lastTh.style.width = lastW + 'px';
            lastTh.style.minWidth = lastW + 'px';
            const lastKey = Array.from(lastTh.classList).find(c => c.startsWith('col-')) || ('col_' + Array.from(headers).indexOf(lastTh));
            savedWidths[lastKey] = lastW;
            savedWidths._containerW = Math.round(containerW);
        };

        headers.forEach((th, idx) => {
            const colKey = Array.from(th.classList).find(c => c.startsWith('col-')) || ('col_' + idx);
            if (hasSaved) {
                const targetWidth = savedWidths[colKey] ? Math.max(48, savedWidths[colKey]) : measuredWidths[idx];
                if (targetWidth) {
                    th.style.width = targetWidth + 'px';
                    th.style.minWidth = targetWidth + 'px';
                }
            }

            if (th.querySelector('.qb-col-resizer')) return;

            const resizer = document.createElement('div');
            resizer.className = 'qb-col-resizer';
            resizer.title = 'Drag to resize column';
            th.appendChild(resizer);

            resizer.addEventListener('mousedown', function(e) {
                e.preventDefault();
                e.stopPropagation();

                // Lock all current widths before switching to fixed layout so other columns don't jump
                headers.forEach((h) => {
                    const w = h.getBoundingClientRect().width;
                    h.style.width = w + 'px';
                    h.style.minWidth = w + 'px';
                });
                tableEl.style.setProperty('table-layout', 'fixed', 'important');
                tableEl.style.setProperty('width', '100%', 'important');

                const visibleHeaders = getVisibleHeaders();
                const lastTh = visibleHeaders.length ? visibleHeaders[visibleHeaders.length - 1] : null;
                const lastColKey = lastTh ? (Array.from(lastTh.classList).find(c => c.startsWith('col-')) || ('col_' + Array.from(headers).indexOf(lastTh))) : null;
                const containerW = tableEl.parentElement ? tableEl.parentElement.clientWidth : tableEl.getBoundingClientRect().width;

                let otherColsSum = 0;
                if (lastTh) {
                    visibleHeaders.forEach(vh => {
                        if (vh !== th && vh !== lastTh) {
                            otherColsSum += vh.getBoundingClientRect().width;
                        }
                    });
                }

                const startX = e.pageX;
                const startWidth = th.getBoundingClientRect().width;
                resizer.classList.add('resizing');

                function onMouseMove(ev) {
                    const newWidth = Math.max(40, Math.round(startWidth + (ev.pageX - startX)));
                    th.style.width = newWidth + 'px';
                    th.style.minWidth = newWidth + 'px';
                    savedWidths[colKey] = newWidth;

                    // Keep table filling 100% width: any freed space goes to lastTh,
                    // and widening th pulls space back from lastTh first.
                    if (lastTh && th !== lastTh && containerW > 0) {
                        const newLastWidth = Math.max(40, Math.round(containerW - otherColsSum - newWidth));
                        lastTh.style.width = newLastWidth + 'px';
                        lastTh.style.minWidth = newLastWidth + 'px';
                        if (lastColKey) {
                            savedWidths[lastColKey] = newLastWidth;
                        }
                    }
                }

                function onMouseUp() {
                    resizer.classList.remove('resizing');
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                    rebalanceLastColumn();
                    try {
                        localStorage.setItem(storageKey, JSON.stringify(savedWidths));
                    } catch (err) {}
                }

                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
            });
        });

        if (hasSaved) {
            tableEl.style.setProperty('width', '100%', 'important');
            rebalanceLastColumn();
        }

        if (!tableEl._qbResizeBound) {
            tableEl._qbResizeBound = true;
            let resizeTimer = null;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (tableEl.style.tableLayout === 'fixed') {
                        const newContainerW = tableEl.parentElement ? tableEl.parentElement.clientWidth : tableEl.getBoundingClientRect().width;
                        const prevW = Number(savedWidths._containerW) || 0;
                        if (prevW > 0 && newContainerW > 0 && Math.abs(newContainerW - prevW) > 4) {
                            const ratio = newContainerW / prevW;
                            getVisibleHeaders().forEach((h, i) => {
                                const k = Array.from(h.classList).find(c => c.startsWith('col-')) || ('col_' + i);
                                const curW = h.getBoundingClientRect().width;
                                const scaled = Math.max(48, Math.round(curW * ratio));
                                h.style.width = scaled + 'px';
                                h.style.minWidth = scaled + 'px';
                                savedWidths[k] = scaled;
                            });
                            rebalanceLastColumn();
                        }
                    }
                }, 120);
            });
        }
    }

    // Initialize resizable columns on main receipt grid
    $(function() {
        try {
            localStorage.removeItem('qb_main_grid_col_widths');
            localStorage.removeItem('qb_main_grid_col_widths_v2');
            localStorage.removeItem('qb_main_grid_col_widths_v3');
        } catch (e) {}
        initResizableTableColumns(document.getElementById('qbMainGridTable'), 'qb_main_grid_col_widths_v4');
    });

    function fetchAndShowItemDropdown(term = '') {
        $custResults.hide();
        $itemResults.html('<div class="p-3 text-center text-muted" style="font-size:11.5px;"><i class="fas fa-spinner fa-spin me-2 text-primary"></i> Loading products...</div>').show();

        $.ajax({
            url: '{{ route('products.ajax.search', [], false) }}',
            dataType: 'json',
            data: { term: term, for: 'sale' },
            success: function(data) {
                const results = data.results || [];
                renderItemDropdown(results);
            },
            error: function() {
                $itemResults.html('<div class="p-2 text-danger text-center" style="font-size:11.5px;">Failed to load products. Try again.</div>').show();
            }
        });
    }

    // Click on Item Input -> Open Dropdown immediately (even when empty)
    $itemInput.on('click', function(e) {
        e.stopPropagation();
        const val = $(this).val().trim();
        if (!$itemResults.is(':visible')) {
            fetchAndShowItemDropdown(val);
        }
    });

    // Caret toggle button for Item Input
    $(document).on('click', '#btnToggleItemDropdown', function(e) {
        e.stopPropagation();
        if ($itemResults.is(':visible')) {
            $itemResults.hide();
        } else {
            $itemInput.focus();
            fetchAndShowItemDropdown($itemInput.val().trim());
        }
    });

    // Typing in Item Input
    $itemInput.on('input', function() {
        clearTimeout(itemSearchTimeout);
        const term = $(this).val().trim();
        itemSearchTimeout = setTimeout(() => {
            fetchAndShowItemDropdown(term);
        }, 220);
    });

    // Keyboard navigation on Item Input
    $itemInput.on('keydown', function(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            navigateDropdown($itemResults, 1);
            return;
        }
        if (e.key === 'ArrowUp') {
            e.preventDefault();
            navigateDropdown($itemResults, -1);
            return;
        }
        if (e.key === 'Escape') {
            $itemResults.hide();
            return;
        }
        if (e.key === 'Enter') {
            e.preventDefault();
            const $selected = $itemResults.find('.qb-product-search-item.selected');
            if ($selected.length && $itemResults.is(':visible')) {
                $selected.trigger('click');
                return;
            }
            const term = $(this).val().trim();
            if (!term) return;

            // Immediate search & pick exact match
            $.ajax({
                url: '{{ route('products.ajax.search', [], false) }}',
                dataType: 'json',
                data: { term: term, for: 'sale' },
                success: function(data) {
                    const results = data.results || [];
                    const activeResults = results.filter(r => isVariantActive(r));
                    if (activeResults.length > 0) {
                        $itemInput.val('').focus();
                        $itemResults.hide().empty();
                        proceedToAddItem(activeResults[0]);
                    } else if (results.length > 0) {
                        Swal.fire('Variant Disabled', 'This variant is disabled and cannot be added to a sale.', 'warning');
                    }
                }
            });
        }
    });

    // Click on thumbnail inside Item Search Dropdown -> open enlarged image modal without selecting/adding row
    $(document).on('click', '#qbItemSearchResults .qb-dropdown-thumb', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const $tr = $(this).closest('tr.qb-product-search-item');
        const index = $tr.data('index');
        let item = (typeof index !== 'undefined' && window._qbCurrentItemResults && window._qbCurrentItemResults[index])
            ? window._qbCurrentItemResults[index]
            : $tr.data('json');
        const imgUrl = $(this).attr('src') || (item && (item.image || item.image_url)) || '';
        if (!imgUrl) return;

        const parsed = (item && typeof window.parseItemDetailsClean === 'function')
            ? window.parseItemDetailsClean(item)
            : {
                itemName: (item && (item.name || item.item_name)) || 'Item Preview',
                salesDesc: (item && (item.sales_desc || item.variant_name || item.name)) || '',
                attribute: (item && (item.attribute || item.color)) || '-',
                size: (item && item.size) || '-'
            };

        const itemNum = (item && item.item_number) ? String(item.item_number).trim() : '';
        const skyVal = (item && (item.sky_p_code || item.p_code)) || '---';
        const rotVal = (item && item.rot_p_code) || '---';
        const combVal = (item && item.combined_p_code) || (skyVal !== '---' && rotVal !== '---' ? `${skyVal}-${rotVal}` : (skyVal !== '---' ? skyVal : rotVal));
        const price = parseFloat((item && (item.retail_price ?? item.price)) || 0);
        const stockQty = (item && (item.stock_pieces ?? item.stock)) ?? 0;

        $('#itemPreviewModalTitle').text(parsed.itemName || 'Item Preview');
        $('#itemPreviewModalSubtitle').text((itemNum ? '#' + itemNum + ' • ' : '') + (parsed.salesDesc || parsed.itemName || ''));
        $('#itemPreviewName').text(parsed.itemName || '-');
        $('#itemPreviewSalesDesc').text(parsed.salesDesc || '-');
        $('#itemPreviewItemNo').text(itemNum || '-');
        $('#itemPreviewAttribute').text(parsed.attribute || '-');
        $('#itemPreviewSize').text(parsed.size || '-');
        $('#itemPreviewSkyVal').text(skyVal);
        $('#itemPreviewRotVal').text(rotVal);
        $('#itemPreviewCombinedVal').text(combVal || '---');
        $('#itemPreviewPCode').text(combVal || '---');
        $('#itemPreviewVendor').text((item && (item.brand || item.vendor_desc)) || '-');
        $('#itemPreviewPrice').text('Rs. ' + price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#itemPreviewUnitBadge').html(`<span class="badge bg-light text-primary border font-monospace px-2.5 py-1" style="font-size: 13px; font-weight: 700;">${escapeHtml((item && (item.unit_name || item.base_unit_name)) || 'Pcs')}</span>`);
        $('#itemPreviewStockVal').text(stockQty);

        $('#itemPreviewModalImg').attr('src', imgUrl).show();
        $('#itemPreviewModalNoImg').hide();
        $('#itemPreviewOpenNewTab').attr('href', imgUrl).css('display', 'inline-flex');
        $('#modalItemImagePreview').modal('show');
        setTimeout(function() {
            $('.modal-backdrop').last().css('z-index', 10040);
        }, 10);
    });

    // Click anywhere outside the preview image/card inside modalItemImagePreview -> close modal
    $(document).on('click', '#modalItemImagePreview', function(e) {
        if (!$(e.target).closest('.modal-content').length) {
            $('#modalItemImagePreview').modal('hide');
        }
    });

    // Click strictly on Item Result Entry (Never overlaps with Customer Selection)
    $(document).on('click', '#qbItemSearchResults .qb-product-search-item', function(e) {
        e.stopPropagation();
        const index = $(this).data('index');
        let item = null;
        if (typeof index !== 'undefined' && window._qbCurrentItemResults && window._qbCurrentItemResults[index]) {
            item = window._qbCurrentItemResults[index];
        } else {
            item = $(this).data('json');
        }
        if (item) {
            $itemInput.val('').focus();
            $itemResults.hide().empty();
            proceedToAddItem(item);
        }
    });

    // Mouse hover highlights row
    $(document).on('mouseenter', '#qbItemSearchResults .qb-product-search-item', function() {
        $('#qbItemSearchResults .qb-product-search-item').removeClass('selected');
        $(this).addClass('selected');
    });

    // Close autocompletes on click outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.qb-search-box-wrap').length) {
            $itemResults.hide();
            $custResults.hide();
        }
    });

    // ==============================================================
    // 3. CUSTOMER & PARTNER MANAGEMENT (ODOO POS STYLE)
    // ==============================================================
    function getInitials(name) {
        if (!name) return 'WK';
        const parts = name.trim().split(/\s+/);
        if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function getAvatarColor(name) {
        const colors = ['#2563eb', '#7c3aed', '#059669', '#d97706', '#dc2626', '#0891b2', '#4f46e5', '#be185d', '#0d9488'];
        let hash = 0;
        for (let i = 0; i < (name || '').length; i++) {
            hash = name.charCodeAt(i) + ((hash << 5) - hash);
        }
        return colors[Math.abs(hash) % colors.length];
    }

    let custSearchTimeout = null;
    const $custInput = $('#qbCustomerSearchInput');
    const $custResults = $('#qbCustomerSearchResults');

    function renderCustDropdown(customers) {
        if (!customers || !customers.length) {
            $custResults.html(`
                <div class="p-3 text-muted text-center" style="font-size:12px;">
                    <i class="fas fa-user-slash fa-2x text-secondary mb-2 d-block"></i>
                    No customers found.<br>
                    <button type="button" class="btn btn-xs btn-primary mt-2" onclick="openOdooCustomerPicker()"><i class="fas fa-plus me-1"></i> Add / Search Full Directory</button>
                </div>
            `).show();
            return;
        }

        let html = `
            <div class="px-2 py-2 bg-light border-bottom text-dark d-flex justify-content-between align-items-center" style="font-size: 13px; font-weight: 700;">
                <span><i class="fas fa-user-friends me-1 text-primary"></i> CUSTOMERS (${customers.length})</span>
                <a href="javascript:void(0)" onclick="openOdooCustomerPicker(); $custResults.hide();" class="text-primary text-decoration-none fw-bold"><i class="fas fa-external-link-alt me-1"></i> Full Directory (F2)</a>
            </div>
            <div style="max-height: 270px; overflow-y: auto;">
        `;

        customers.forEach((c, index) => {
            const initials = getInitials(c.customer_name);
            const bgCol = getAvatarColor(c.customer_name);
            const prev = parseFloat(c.previous_balance || 0);

            let balBadge = '';
            if (prev > 0) {
                balBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 13px; font-weight: 700;">Dues: Rs. ${prev.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
            } else if (prev < 0) {
                balBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 13px; font-weight: 700;">Adv: Rs. ${Math.abs(prev).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
            } else {
                balBadge = `<span class="badge bg-light text-dark border px-2 py-1" style="font-size: 13px; font-weight: 600;">Bal: Rs. 0.00</span>`;
            }

            html += `
            <div class="qb-autocomplete-item qb-customer-search-item ${index === 0 ? 'selected' : ''}" data-json='${JSON.stringify(c).replace(/'/g, "&apos;")}' style="font-size: 13px; padding: 8px 10px;">
                <div class="d-flex align-items-center gap-2" style="flex: 1; min-width: 0;">
                    <div style="width:32px; height:32px; border-radius:50%; background:${bgCol}; color:#fff; font-size:13px; font-weight:700; display:flex; align-items:center; justify-content:center; flex-shrink:0;">${initials}</div>
                    <div style="min-width: 0;">
                        <div class="text-truncate" style="font-size: 13px;">
                            <strong style="color: #0f172a; font-size: 13px; font-weight: 700;">${c.customer_name}</strong>
                            <span class="ms-1 font-monospace" style="color: #334155; font-size: 13px; font-weight: 600;">(${c.customer_id || ''})</span>
                        </div>
                        ${c.mobile ? '<div style="color: #1e293b; font-size: 13px; font-weight: 500;"><i class="fas fa-phone-alt me-1" style="font-size: 11px; color: #2563eb;"></i>' + c.mobile + '</div>' : ''}
                    </div>
                </div>
                <div class="text-end flex-shrink-0 ms-2">
                    ${balBadge}
                </div>
            </div>`;
        });

        html += `
            </div>
            <div class="p-2 border-top bg-light d-flex justify-content-between align-items-center" style="font-size:13px;">
                <a href="javascript:void(0)" onclick="openQuickWalkinModal(); $custResults.hide();" class="text-warning-emphasis fw-bold text-decoration-none">
                    <i class="fas fa-walking me-1"></i> Quick Walk-in (F3)
                </a>
                <a href="javascript:void(0)" onclick="openOdooCustomerPicker(); $custResults.hide();" class="text-primary fw-bold text-decoration-none">
                    <i class="fas fa-th me-1"></i> Odoo Cards Grid (F2)
                </a>
            </div>
        `;

        $custResults.html(html).show();
    }

    function fetchAndShowCustDropdown(term = '') {
        $itemResults.hide();
        $custResults.html('<div class="p-3 text-center text-muted" style="font-size:11.5px;"><i class="fas fa-spinner fa-spin me-2 text-primary"></i> Loading customers...</div>').show();

        $.ajax({
            url: '{{ route('salecustomers.index', [], false) }}',
            dataType: 'json',
            data: { type: 'all', search: term },
            success: function(data) {
                renderCustDropdown(data || []);
            },
            error: function() {
                $custResults.html('<div class="p-2 text-danger text-center" style="font-size:11.5px;">Failed to load customers. Try again.</div>').show();
            }
        });
    }

    // Click on Customer Input -> Open Dropdown immediately (even when empty)
    $custInput.on('click', function(e) {
        e.stopPropagation();
        const val = $(this).val().trim();
        if (!$custResults.is(':visible')) {
            fetchAndShowCustDropdown(val);
        }
    });

    // Caret toggle button for Customer Input
    $(document).on('click', '#btnToggleCustDropdown', function(e) {
        e.stopPropagation();
        if ($custResults.is(':visible')) {
            $custResults.hide();
        } else {
            $custInput.focus();
            fetchAndShowCustDropdown($custInput.val().trim());
        }
    });

    // Typing in Customer Input
    $custInput.on('input', function() {
        clearTimeout(custSearchTimeout);
        const term = $(this).val().trim();
        custSearchTimeout = setTimeout(() => {
            fetchAndShowCustDropdown(term);
        }, 220);
    });

    // Keyboard navigation on Customer Input
    $custInput.on('keydown', function(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            navigateDropdown($custResults, 1);
            return;
        }
        if (e.key === 'ArrowUp') {
            e.preventDefault();
            navigateDropdown($custResults, -1);
            return;
        }
        if (e.key === 'Escape') {
            $custResults.hide();
            return;
        }
        if (e.key === 'Enter') {
            e.preventDefault();
            const $selected = $custResults.find('.qb-customer-search-item.selected');
            const $target = $selected.length ? $selected : $custResults.find('.qb-customer-search-item').first();
            if ($target.length && $custResults.is(':visible')) {
                $target.trigger('click');
            } else {
                const term = $(this).val().trim();
                openOdooCustomerPicker(term);
            }
        }
    });

    // Click strictly on Customer Dropdown Item (Only sets customer, never calls proceedToAddItem)
    $(document).on('click', '#qbCustomerSearchResults .qb-customer-search-item', function(e) {
        e.stopPropagation();
        const c = $(this).data('json');
        if (c) {
            setCustomer(c);
            $custInput.val('');
            $custResults.hide().empty();
            $itemInput.focus();
        }
    });

    function setCustomer(c) {
        if (!c) return;
        $('#customerSelect').val(c.id);
        $('#is_walkin').val('0');
        $('#walkinNameInput').val(c.customer_name);
        $('#address').val(c.address || '');
        $('#tel').val(c.mobile || '');
        const prev = parseFloat(c.previous_balance || 0);
        $('#previousBalance').val(prev.toFixed(2));
        $('#rangeBalance').val(parseFloat(c.balance_range || 0).toFixed(2));

        const initials = getInitials(c.customer_name);
        const bgCol = getAvatarColor(c.customer_name);

        // Update Odoo-style customer banner
        $('#qbCustomerAvatarBadge').text(initials).css('background', bgCol).data('custCode', c.customer_id || '').show();
        $('#qbCustomerStatusLabel').html(`<span class="text-dark fw-bold">${c.customer_name}</span>`);

        let balBadge = '';
        if (prev > 0) {
            balBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1" style="font-size: 11px;">Ledger: Rs. ${prev.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})} (Dues)</span>`;
        } else if (prev < 0) {
            balBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 11px;">Ledger: Rs. ${Math.abs(prev).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})} (Advance)</span>`;
        } else {
            balBadge = `<span class="badge bg-light text-muted border ms-1" style="font-size: 11px;">Ledger: Rs. 0.00</span>`;
        }

        $('#qbCustomerDetailsText').html(`[Code: ${c.customer_id || '-'}] | Mobile: ${c.mobile || '-'} ${balBadge}`);
        $('#qbBtnResetCustomerBanner').html('<i class="fas fa-times me-1"></i> Walk-in').removeClass('btn-outline-warning text-dark').addClass('btn-outline-danger').show();

        if (c.sales_officer_id) {
            $('#salesOfficerId').val(c.sales_officer_id);
        }
        if (typeof saveCurrentOrderState === 'function') {
            saveCurrentOrderState();
        }
    }

    window.applyWalkinDetails = function(data) {
        data = data || {};
        const name = (data.name || '').trim() || 'Walk-in Customer';
        const phone = (data.phone || '').trim();
        const address = (data.address || '').trim();
        const cnic = (data.cnic || '').trim();

        $('#customerSelect').val('');
        $('#is_walkin').val('1');
        $('#walkinNameInput').val(name);
        $('#walkinPhoneInput').val(phone);
        $('#walkinAddressInput').val(address);
        $('#walkinCnicInput').val(cnic);
        $('#address').val(address);
        $('#tel').val(phone);
        if (data.remarks) {
            $('#remarks').val(data.remarks);
        }
        $('#previousBalance').val('0');
        $('#rangeBalance').val('0');

        const initials = getInitials(name);
        $('#qbCustomerAvatarBadge').text(initials).css('background', '#d97706').show();
        $('#qbCustomerStatusLabel').html(`<span class="text-dark fw-bold">${name === 'Walk-in Customer' ? 'Walk-in Customer' : 'Walk-in: ' + name}</span>`);

        let details = '<span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace" style="font-size: 11px;">Walk-in</span>';
        if (phone) details += ` <span class="text-secondary ms-1"><i class="fas fa-phone-alt me-1" style="font-size:9.5px;"></i>${phone}</span>`;
        if (address) details += ` <span class="text-secondary ms-1 text-truncate" style="max-width:180px;"><i class="fas fa-map-marker-alt me-1" style="font-size:9.5px;"></i>${address}</span>`;
        $('#qbCustomerDetailsText').html(details);

        $('#qbBtnResetCustomerBanner').html('<i class="fas fa-user-edit me-1"></i> Edit Walk-in').removeClass('btn-outline-danger').addClass('btn-outline-warning text-dark').show();

        // Walk-in customers cannot have unpaid Khata or be on Account
        if (typeof orderPaymentAllocation !== 'undefined') {
            if (orderPaymentAllocation.method === 'account' || orderPaymentAllocation.method === 'credit' || orderPaymentAllocation.khataAmount > 0.009) {
                const grandTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
                orderPaymentAllocation.method = 'cash';
                orderPaymentAllocation.cashAmount = grandTotal;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = 0;
                currentActivePaymentMethod = 'cash';
                $('.qb-pay-tab').removeClass('active');
                $('.qb-pay-tab[data-method="cash"]').addClass('active');
                $('#qbAmountDueVal').text('0.00');
                if (typeof syncPaymentAccounts === 'function') {
                    syncPaymentAccounts();
                }
            }
        }

        if (typeof saveCurrentOrderState === 'function') {
            saveCurrentOrderState();
        }
    };

    window.resetCustomerToWalkin = function() {
        applyWalkinDetails({ name: 'Walk-in Customer', phone: '', address: '', cnic: '' });
    };

    window.openQuickWalkinModal = function(prefillData) {
        prefillData = prefillData || {};
        $('#modalOdooCustomerPicker').modal('hide');

        const isCurrentWalkin = ($('#is_walkin').val() === '1');
        const currentName = prefillData.name || (isCurrentWalkin ? $('#walkinNameInput').val() : '') || 'Walk-in Customer';
        const currentPhone = prefillData.phone || (isCurrentWalkin ? ($('#walkinPhoneInput').val() || $('#tel').val()) : '') || '';
        const currentAddress = prefillData.address || (isCurrentWalkin ? ($('#walkinAddressInput').val() || $('#address').val()) : '') || '';
        const currentCnic = prefillData.cnic || (isCurrentWalkin ? $('#walkinCnicInput').val() : '') || '';
        const currentRemarks = prefillData.remarks || (isCurrentWalkin ? $('#remarks').val() : '') || '';

        $('#walkinModalName').val(currentName);
        $('#walkinModalPhone').val(currentPhone);
        $('#walkinModalAddress').val(currentAddress);
        $('#walkinModalCnic').val(currentCnic);
        $('#walkinModalRemarks').val(currentRemarks);

        // Clear any previous validation error
        $('#walkinModalName').removeClass('is-invalid').next('.invalid-feedback').remove();

        $('#modalQuickWalkinCustomer').modal('show');
        setTimeout(() => {
            $('#walkinModalName').focus().select();
        }, 300);
    };

    // Quick preset chips
    $(document).on('click', '.walkin-quick-preset', function() {
        const name = $(this).data('name');
        $('#walkinModalName').val(name).focus();
    });

    // Reset to Standard Default Walk-in
    $('#btnQuickResetStandardWalkin').on('click', function() {
        applyWalkinDetails({ name: 'Walk-in Customer', phone: '', address: '', cnic: '', remarks: '' });
        $('#modalQuickWalkinCustomer').modal('hide');
        $itemInput.focus();
        showAlert('success', 'Applied standard Walk-in Customer.');
    });

    // Submit Walk-in Details to Bill
    function submitWalkinModal() {
        const name = $('#walkinModalName').val().trim();

        // Name required check
        if (!name) {
            $('#walkinModalName').addClass('is-invalid').focus();
            if (!$('#walkinModalName').next('.invalid-feedback').length) {
                $('#walkinModalName').after('<div class="invalid-feedback">Customer ka naam zaroor daalen.</div>');
            }
            return;
        }
        $('#walkinModalName').removeClass('is-invalid').next('.invalid-feedback').remove();

        const phone = $('#walkinModalPhone').val().trim();
        const address = $('#walkinModalAddress').val().trim();
        const cnic = $('#walkinModalCnic').val().trim();
        const rem = $('#walkinModalRemarks').val().trim();

        applyWalkinDetails({
            name: name,
            phone: phone,
            address: address,
            cnic: cnic,
            remarks: rem
        });

        $('#modalQuickWalkinCustomer').modal('hide');
        $itemInput.focus();
        showAlert('success', 'Walk-in customer details applied to bill.');
    }

    $('#btnSaveWalkinModal').on('click', function() {
        submitWalkinModal();
    });

    $('#formQuickWalkinCustomer').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            submitWalkinModal();
        }
    });

    $(document).on('click', '#qbBtnResetCustomerBanner', function(e) {
        e.preventDefault();
        if ($('#is_walkin').val() === '0') {
            resetCustomerToWalkin();
            showAlert('info', 'Switched to Walk-in Customer.');
        } else {
            openQuickWalkinModal();
        }
    });

    $(document).on('click', '#qbBtnClearCustomer', function(e) {
        e.preventDefault();
        openQuickWalkinModal();
    });

    // ==============================================================
    // ODOO POS PARTNER SCREEN / MODAL LOGIC
    // ==============================================================
    let odooCachedCustomers = [];
    let odooActiveFilter = 'all';

    window.openOdooCustomerPicker = function(prefillSearch = '') {
        $('#odooModalCustSearch').val(prefillSearch);
        $('#modalOdooCustomerPicker').modal('show');
        loadOdooCustomers(prefillSearch);
    };

    function loadOdooCustomers(searchTerm = '') {
        $('#odooCustLoading').show();
        $('#odooCustCardsGrid').hide();
        $('#odooCustEmpty').hide();

        $.ajax({
            url: '{{ route('salecustomers.index', [], false) }}',
            dataType: 'json',
            data: {
                type: odooActiveFilter === 'dues' ? 'all' : odooActiveFilter,
                search: searchTerm
            },
            success: function(data) {
                odooCachedCustomers = data || [];
                renderOdooCustomerCards();
            },
            error: function() {
                $('#odooCustLoading').hide();
                $('#odooCustEmpty').show();
                $('#odooCustEmptyMsg').text('Error loading customers from server.');
            }
        });
    }

    function renderOdooCustomerCards() {
        $('#odooCustLoading').hide();
        const currentCustId = $('#customerSelect').val();
        let list = odooCachedCustomers;

        if (odooActiveFilter === 'dues') {
            list = list.filter(c => parseFloat(c.previous_balance || 0) > 0);
        }

        $('#odooCustHeaderCount').text(list.length + ' Customers');

        if (!list.length) {
            $('#odooCustCardsGrid').hide();
            $('#odooCustEmpty').show();
            $('#odooCustEmptyMsg').text('No customers found matching search/filter.');
            return;
        }

        $('#odooCustEmpty').hide();
        let html = '';
        list.forEach(c => {
            const isSelected = (currentCustId && currentCustId == c.id);
            const initials = getInitials(c.customer_name);
            const bgCol = getAvatarColor(c.customer_name);
            const prev = parseFloat(c.previous_balance || 0);

            let balBadge = '';
            if (prev > 0) {
                balBadge = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:12px;"><i class="fas fa-arrow-circle-up me-1"></i> Dues: Rs. ${prev.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
            } else if (prev < 0) {
                balBadge = `<span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:12px;"><i class="fas fa-arrow-circle-down me-1"></i> Adv: Rs. ${Math.abs(prev).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>`;
            } else {
                balBadge = `<span class="badge bg-light text-muted border" style="font-size:12px;">Bal: Rs. 0.00</span>`;
            }

            html += `
            <div class="odoo-customer-card ${isSelected ? 'is-active-customer' : ''}" data-cust='${JSON.stringify(c).replace(/'/g, "&apos;")}'>
                <div class="d-flex align-items-start gap-2 mb-2">
                    <div class="odoo-card-avatar" style="background:${bgCol};">${initials}</div>
                    <div style="flex:1; min-width:0;">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="odoo-card-name" title="${c.customer_name}">${c.customer_name}</span>
                            ${isSelected ? '<span class="badge bg-success text-white px-2 py-0" style="font-size:12px;"><i class="fas fa-check me-1"></i> Active</span>' : ''}
                        </div>
                        <div class="text-secondary small font-monospace mt-1">
                            <span class="badge bg-light text-dark border" style="font-size:12px;">${c.customer_id || 'ID: ' + c.id}</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size:12px;">${c.customer_type || 'Main Customer'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="odoo-card-meta">
                    <div><i class="fas fa-phone-alt me-1 text-muted" style="width:14px;"></i> ${c.mobile || '<span class="text-muted fst-italic">No Phone</span>'}</div>
                    <div class="text-truncate mt-1" title="${c.address || ''}"><i class="fas fa-map-marker-alt me-1 text-muted" style="width:14px;"></i> ${c.address || '<span class="text-muted fst-italic">No Address</span>'}</div>
                </div>

                <div class="odoo-card-footer">
                    <div>${balBadge}</div>
                    <button type="button" class="btn btn-sm ${isSelected ? 'btn-success' : 'btn-outline-primary'} py-0 px-2 fw-bold" style="font-size:12px;">
                        ${isSelected ? '<i class="fas fa-check me-1"></i> Selected' : 'Select'}
                    </button>
                </div>
            </div>`;
        });

        $('#odooCustCardsGrid').html(html).show();
    }

    // Modal Live Filter Search
    let odooModalSearchTimer = null;
    $('#odooModalCustSearch').on('input', function() {
        clearTimeout(odooModalSearchTimer);
        const q = $(this).val().trim();
        odooModalSearchTimer = setTimeout(() => {
            loadOdooCustomers(q);
        }, 220);
    });

    $('#btnOdooClearModalSearch').on('click', function() {
        $('#odooModalCustSearch').val('');
        loadOdooCustomers('');
    });

    // Filter Buttons (All, Main, Dues)
    $('.odoo-filter-btn').on('click', function() {
        $('.odoo-filter-btn').removeClass('active');
        $(this).addClass('active');
        odooActiveFilter = $(this).data('type');
        renderOdooCustomerCards();
    });

    // Click Customer Card in Odoo Modal
    $(document).on('click', '.odoo-customer-card', function() {
        const c = $(this).data('cust');
        if (c) {
            setCustomer(c);
            $('#modalOdooCustomerPicker').modal('hide');
            $itemInput.focus();
        }
    });

    // Set Walk-in from Odoo Modal (Opens Quick Walk-in Customer Modal)
    $('#btnOdooSetWalkin').on('click', function(e) {
        e.preventDefault();
        $('#modalOdooCustomerPicker').modal('hide');
        setTimeout(() => {
            openQuickWalkinModal();
        }, 220);
    });

    // Create Customer from Odoo Modal
    $('#btnOdooCreateNewCust, #btnOdooEmptyCreate').on('click', function() {
        const term = $('#odooModalCustSearch').val() || $custInput.val() || '';
        $('#ajaxAddCustomerForm')[0].reset();
        $('#modalCustomerName').val(term);
        $('#addCustomerModal').modal('show');
    });

    // ==============================================================
    // 3. GRID ROW MANAGEMENT: ADD, RENDER, RECALCULATE
    // ==============================================================
    function generateUid() {
        return 'row_' + Math.random().toString(36).substr(2, 9);
    }

    // Clean parsing of item name, attributes, and size so columns stay separated
    window.parseItemDetailsClean = function(rawItem) {
        let rawName = (rawItem.name || rawItem.item_name || rawItem.text || '').trim();
        let productBaseName = (rawItem.product_name || rawItem.product_item_name || '').trim();
        let attr = (rawItem.attribute || rawItem.color || '').trim();
        let size = (rawItem.size || '').trim();
        
        let vData = rawItem.variantData;
        if (!vData && rawItem.variant_data) {
            try {
                vData = JSON.parse(atob(rawItem.variant_data));
            } catch(e) {
                try { vData = typeof rawItem.variant_data === 'object' ? rawItem.variant_data : JSON.parse(rawItem.variant_data); } catch(e2) {}
            }
        }
        if (!vData && rawItem.colorJson) {
            try {
                vData = typeof rawItem.colorJson === 'object' ? rawItem.colorJson : JSON.parse(rawItem.colorJson);
            } catch(e) {}
        }
        if (vData) {
            if (!attr || attr === '-') attr = (vData.color || vData.attribute || '').trim();
            if (!size || size === '-') size = (vData.size || '').trim();
        }

        // If rawName contains parentheses: e.g. "3D Qabza (HG / Large) Large" or "3D Qabza (HG / Large)"
        const match = rawName.match(/^(.*?)\s*\(([^)]+)\)(.*)$/);
        if (match) {
            const basePart = match[1].trim();
            const parenContent = match[2].trim();
            
            if (!productBaseName && basePart) {
                productBaseName = basePart;
            }

            const parts = parenContent.split('/').map(p => p.trim()).filter(Boolean);
            if (parts.length >= 2) {
                if (!attr || attr === '-') attr = parts[0];
                if (!size || size === '-') size = parts[1];
            } else if (parts.length === 1) {
                const singleVal = parts[0];
                const isSizeLike = /^(small|medium|large|xlarge|xxl|\d+\s*(inch|mm|cm|ft|h|gm|kg|m))/i.test(singleVal);
                if (isSizeLike && (!size || size === '-')) {
                    size = singleVal;
                } else if (!attr || attr === '-') {
                    attr = singleVal;
                }
            }
        }

        // Check SKU if attr is still empty: e.g. "ITEM-0009-HG/Large"
        const sku = (rawItem.sku || rawItem.item_code || (vData && vData.sku) || '').trim();
        if ((!attr || attr === '-') && sku.includes('-')) {
            const skuSuffix = sku.substring(sku.lastIndexOf('-') + 1);
            const skuParts = skuSuffix.split('/').map(p => p.trim()).filter(Boolean);
            if (skuParts.length >= 1 && skuParts[0]) {
                attr = skuParts[0];
                if ((!size || size === '-') && skuParts.length >= 2) {
                    size = skuParts[1];
                }
            }
        }

        let cleanItemName = productBaseName || rawName;
        if (cleanItemName.includes('(')) {
            cleanItemName = cleanItemName.substring(0, cleanItemName.indexOf('(')).trim();
        }
        if (size && size !== '-' && cleanItemName.toLowerCase().endsWith(size.toLowerCase())) {
            cleanItemName = cleanItemName.slice(0, -size.length).trim();
        }

        if (!attr) attr = '-';
        if (!size) size = '-';

        // Full sales description
        let salesDesc = rawItem.sales_desc || rawItem.variant_name || '';
        if (!salesDesc || salesDesc === cleanItemName) {
            const descParts = [];
            if (attr !== '-') descParts.push(attr);
            if (size !== '-') descParts.push(size);
            salesDesc = cleanItemName + (descParts.length ? ` (${descParts.join(' / ')})` : '');
        }

        return {
            itemName: cleanItemName || 'Item',
            attribute: attr,
            size: size,
            salesDesc: salesDesc
        };
    };

    window.addItemToGrid = function(item, isReturn = false, origReceiptNo = '', origSaleItemId = null, origSaleId = null) {
        // Check if item contains variant info or base product
        let pId = item.is_manual ? null : (item.product_id || item.id);
        if (typeof pId === 'string' && pId.includes('|variant|')) {
            const parts = pId.split('|variant|');
            pId = parts[0];
        }

        const rawPrice = parseFloat(item.price || item.retail_price || item.sale_price_per_piece || 0);
        const itemNumber = item.sku || item.item_code || item.serial_no || (pId || '457');
        const uniqueCode = item.item_number ? String(item.item_number).trim() : '';
        const parsed = window.parseItemDetailsClean(item);
        const itemName = parsed.itemName;
        const vendorDesc = item.vendor_desc || item.category || item.brand || item.product_name || 'Khunty';
        const attribute = parsed.attribute;
        const size = parsed.size;

        let vData = null;
        if (item.variant_data) {
            try { vData = JSON.parse(atob(item.variant_data)); } catch(e) {
                try { vData = typeof item.variant_data === 'object' ? item.variant_data : JSON.parse(item.variant_data); } catch(e2) {}
            }
        }
        if (item.colorJson && !vData) {
            try { vData = typeof item.colorJson === 'object' ? item.colorJson : JSON.parse(item.colorJson); } catch(e) {}
        }
        if (item.variantData && !vData) {
            vData = (typeof item.variantData === 'object') ? item.variantData : null;
            if (!vData && typeof item.variantData === 'string') {
                try { vData = JSON.parse(item.variantData); } catch(e) {}
            }
        }

        let rootPrice = 0;
        if (item.rootPrice !== undefined && parseFloat(item.rootPrice) > 0) {
            rootPrice = parseFloat(item.rootPrice);
        } else if (item.wholesale_price !== undefined && parseFloat(item.wholesale_price) > 0) {
            rootPrice = parseFloat(item.wholesale_price);
        } else if (item.rot_price !== undefined && parseFloat(item.rot_price) > 0) {
            rootPrice = parseFloat(item.rot_price);
        } else if (vData) {
            if (vData.wholesale_price !== undefined && parseFloat(vData.wholesale_price) > 0) {
                rootPrice = parseFloat(vData.wholesale_price);
            } else if (vData.rot_price !== undefined && parseFloat(vData.rot_price) > 0) {
                rootPrice = parseFloat(vData.rot_price);
            }
        }

        let pCode = item.sky_p_code || item.p_code || item.pCode || (vData && (vData.sky_p_code || vData.p_code)) || '';
        if (!pCode && rawPrice > 0 && typeof window.encodeToPCode === 'function') {
            pCode = window.encodeToPCode(rawPrice);
        }
        let rotCode = item.rot_p_code || item.rotCode || (vData && vData.rot_p_code) || '';
        if (!rotCode && rootPrice > 0 && typeof window.encodeToPCode === 'function') {
            rotCode = window.encodeToPCode(rootPrice);
        }
        const salesDesc = parsed.salesDesc;
        const adminApproved = !!item.admin_approved;
        const approvedPrice = item.admin_approved ? rawPrice : null;

        let itemImg = item.image || item.image_url || (item.raw && (item.raw.image || item.raw.image_url)) || '';
        if (itemImg && typeof itemImg === 'string' && !itemImg.startsWith('http') && !itemImg.startsWith('/') && !itemImg.startsWith('data:')) {
            itemImg = '/uploads/products/' + itemImg;
        }
        if (!itemImg && pId && window.productImageCache && window.productImageCache[pId]) {
            itemImg = window.productImageCache[pId];
        }
        if (pId && itemImg) {
            window.productImageCache = window.productImageCache || {};
            window.productImageCache[pId] = itemImg;
        }

        const uid = generateUid();
        const rowData = {
            uid: uid,
            isReturn: isReturn,
            receiptNo: origReceiptNo,
            saleItemId: origSaleItemId,
            originalSaleId: origSaleId || item.original_sale_id || item.sale_id || null,
            isManual: !!item.is_manual,
            productId: pId,
            image: itemImg,
            itemNumber: itemNumber,
            uniqueCode: uniqueCode,
            itemName: itemName,
            vendorDesc: vendorDesc,
            attribute: attribute,
            size: size,
            qty: isReturn ? -Math.abs(parseFloat(item.returnQty || item.qty || 1)) : Math.abs(parseFloat(item.qty || 1)),
            price: rawPrice,
            basePrice: item.basePrice || rawPrice,
            rootPrice: rootPrice,
            baseRootPrice: item.baseRootPrice || rootPrice,
            adminApproved: adminApproved,
            approvedPrice: approvedPrice,
            approvalId: item.approval_id || null,
            discount: parseFloat(item.discount || 0),
            pCode: pCode,
            rotCode: rotCode,
            salesDesc: salesDesc,
            stock: (item.stock !== undefined ? parseFloat(item.stock) : (item.stock_pieces !== undefined ? parseFloat(item.stock_pieces) : 0)),
            colorJson: item.variantData ? (typeof item.variantData === 'string' ? item.variantData : JSON.stringify(item.variantData)) : '',
            uomUnits: item.uomUnits || item.uom_units || [],
            uomName: ((item.uom_sell_unit || item.uomSellUnit) && (!item.uomName || item.uomName === 'Pcs')) ? (item.uom_sell_unit || item.uomSellUnit) : (item.uomName || item.unit || 'Pcs'),
            uomRatio: parseFloat(item.uomRatio || 1) || 1
        };

        gridRows.push(rowData);
        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
            orders[activeOrderIndex].gridRows = gridRows;
        }
        renderGrid();
        selectRow(uid);

        // Auto-hide catalog slider once product is placed on the sales screen
        if (typeof window.closeCatalog === 'function') {
            window.closeCatalog();
        }
    };

    function renderGrid() {
        const $tbody = $('#salesTableBody');
        $tbody.empty();

        if (gridRows.length === 0) {
            $tbody.html(`
                <tr>
                    <td colspan="100" class="text-center py-5 text-muted" style="font-size: 13px;">
                        <i class="fas fa-barcode fs-2 mb-2 text-secondary d-block"></i>
                        Scan barcode or enter item name in the search box above to add to receipt.
                    </td>
                </tr>
            `);
            selectedRowUid = null;
            syncHiddenInputs();
            recomputeTotals();
            if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
                orders[activeOrderIndex].gridRows = gridRows;
            }
            if (typeof renderOrderTabs === 'function') {
                renderOrderTabs();
            }
            if (typeof window.updateHoldButtonState === 'function') {
                window.updateHoldButtonState();
            }
            if (typeof window.updateMarketSlipTabState === 'function') {
                window.updateMarketSlipTabState();
            }
            return;
        }

        // Ensure an active row is selected
        if (!selectedRowUid || !gridRows.find(r => r.uid === selectedRowUid)) {
            selectedRowUid = gridRows[gridRows.length - 1].uid;
        }

        gridRows.forEach((row, index) => {
            const extPrice = (row.qty * row.price) - ((row.qty * row.price) * (row.discount / 100));
            const isRet = row.isReturn || row.qty < 0;
            const isSelected = (row.uid === selectedRowUid);
            const stripeClass = (index % 2 === 1) ? 'qb-row-even ' : 'qb-row-odd ';
            const rowClass = stripeClass + (isRet ? 'qb-return-row ' : '') + (isSelected ? 'qb-active-row' : '');

            let rSky = row.pCode || (window.encodeToPCode && row.price > 0 ? window.encodeToPCode(row.price) : '');
            let rRot = row.rotCode || (window.encodeToPCode && row.rootPrice > 0 ? window.encodeToPCode(row.rootPrice) : '');
            const combinedPCode = window.formatCombinedPCode ? window.formatCombinedPCode(rSky, rRot) : (rSky && rRot ? `${rSky}-${rRot}` : (rSky || rRot || ''));
            const pCodeHtml = combinedPCode ? `<div class="qb-row-subtext qb-pcode-text">P-Code: ${escapeHtml(combinedPCode)}</div>` : '';
            const returnBadgeHtml = isRet ? `<div class="qb-row-subtext qb-return-badge">Return Item - Receipt# ${row.receiptNo || '1883'}</div>` : '';

            const trHtml = `
            <tr class="${rowClass}" data-uid="${row.uid}" style="cursor: pointer;">
                <td class="col-item-no">
                    <strong>${escapeHtml(row.uniqueCode || (row.raw && row.raw.item_number ? String(row.raw.item_number).trim() : '') || '-')}</strong>
                    ${returnBadgeHtml}
                </td>
                <td class="col-image text-center align-middle" style="padding: 2px 4px;">
                    ${row.image ? `
                        <img src="${row.image}" alt="${escapeHtml(row.itemName || 'Item')}" class="qb-row-thumb" onclick="openItemImageModal('${row.uid}', event)" title="Click to view large image &amp; details">
                    ` : `
                        <div class="qb-no-image-thumb" onclick="openItemImageModal('${row.uid}', event)" title="Click to view item details">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                    `}
                </td>
                <td class="col-item-name">
                    <strong>${row.itemName}</strong>
                    <div class="qb-row-subtext" style="font-size:11px;">
                        <span class="text-muted">Unit:</span> <select class="qb-uom-inline-select" data-uid="${row.uid}" title="Select Unit of Measure" style="height: 20px; padding: 0 4px; font-size: 11px; font-weight: 700; color: #2563eb; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer;">
                            ${(() => {
                                const currentUnit = row.uomName || row.unit || 'Pcs';
                                const unitNames = (row.uomUnits && row.uomUnits.length > 0)
                                    ? row.uomUnits.map(u => u.name).filter(Boolean)
                                    : (Array.isArray(window.qbAllUnitsList) && window.qbAllUnitsList.length ? window.qbAllUnitsList : ['Pcs']);
                                if (!unitNames.includes(currentUnit)) unitNames.unshift(currentUnit);
                                return unitNames.map(uName => `<option value="${escapeHtml(uName)}" ${uName === currentUnit ? 'selected' : ''}>${escapeHtml(uName)}</option>`).join('') + `<option value="__custom__">+ Custom...</option>`;
                            })()}
                        </select>
                        ${(row.uomRatio && Math.abs(parseFloat(row.uomRatio) - 1) > 0.0001) ? `<span class="badge bg-secondary-subtle text-secondary border font-monospace ms-1" style="font-size:9.5px;">1 ${row.uomName} = ${row.uomRatio} Base</span>` : ''}
                        ${(row.uomUnits && row.uomUnits.length > 1) ? `
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1 ms-1 btn-open-choose-uom-addsale" data-uid="${row.uid}" style="font-size: 10px; height: 18px; line-height: 16px;">
                                <i class="fas fa-layer-group me-1"></i>Units
                            </button>
                        ` : ''}
                    </div>
                </td>
                <td class="col-sales-desc" data-uid="${row.uid}" title="Click to edit sales description">
                    <input type="text" class="qb-sales-desc-inline-input" data-uid="${row.uid}" value="${escapeHtml(row.salesDesc || '')}" autocomplete="off">
                </td>
                <td class="col-vendor-desc">${row.vendorDesc}</td>
                <td class="col-attribute">${row.attribute}</td>
                <td class="col-size">${row.size}</td>
                <td class="col-qty text-end fw-bold" data-uid="${row.uid}" title="Click to edit quantity">
                    <div class="d-inline-flex align-items-center justify-content-end gap-1">
                        <input type="number" step="any" class="qb-qty-inline-input" data-uid="${row.uid}" value="${row.qty}" autocomplete="off">
                        <span class="text-muted fw-semibold" style="font-size: 0.85em;">${escapeHtml(row.uomName || row.unit || 'Pcs')}</span>
                    </div>
                </td>
                <td class="col-price text-end" data-uid="${row.uid}" title="Click to edit price">
                    <div class="qb-price-inline-wrap">
                        <input type="number" 
                               step="any" 
                               min="0" 
                               class="qb-price-inline-input ${(row.priceNeedsEntry || row.priceInvalid) ? 'qb-price-invalid' : ''}" 
                               data-uid="${row.uid}" 
                               value="${row.priceNeedsEntry ? '' : (row.price > 0 ? row.price.toFixed(2) : (row.priceInvalid ? '0.00' : row.price.toFixed(2)))}" 
                               placeholder="${row.priceNeedsEntry ? 'Enter price' : '0.00'}" 
                               autocomplete="off" 
                               title="${row.priceInvalid ? 'Price is below allowed minimum!' : 'Click to edit price'}">
                        ${row.adminApproved ? '<span class="badge bg-success-subtle text-success border border-success-subtle d-inline-block font-monospace flex-shrink-0" style="font-size: 8.5px; padding: 1px 3px;" title="Admin Authorized Below Root Price"><i class="fas fa-check-circle"></i> Auth</span>' : ''}
                    </div>
                </td>
                <td class="col-ext-price text-end fw-bold">
                    ${row.isManual
                        ? `<input type="number" min="0" step="0.01" class="qb-manual-total-input text-end fw-bold" data-uid="${row.uid}" value="${extPrice.toFixed(2)}" aria-label="Miscellaneous item total">`
                        : extPrice.toFixed(2)}
                </td>
            </tr>`;

            $tbody.append(trHtml);

            // If this is the active row, place the action toolbar directly under it (spanning 100% full width)
            if (isSelected) {
                const toolbarTr = `
                <tr class="qb-active-toolbar-tr" data-toolbar-uid="${row.uid}">
                    <td colspan="100" class="p-0 border-0">
                        <div class="qb-inrow-actionbar" style="background: #e2f4e4; border-bottom: 2px solid #a3d9a9; padding: 4px 10px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="qb-row-btn btn-row-edit" title="Edit row details"><i class="fas fa-edit"></i> Edit</button>
                                <button type="button" class="qb-row-btn btn-row-return-item" title="Toggle item as return"><i class="fas fa-undo"></i> Return Item</button>
                            </div>
                            ${combinedPCode ? `<div class="text-dark font-monospace text-center flex-grow-1" style="font-size: 14px; font-weight: 600;"><strong>${escapeHtml(combinedPCode)}</strong></div>` : ''}
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="qb-row-btn btn-row-qty-price-disc" title="Edit Qty / Price / Discount">Qty/Price/Discount</button>
                                <button type="button" class="qb-row-btn btn-row-qty-plus" style="background: linear-gradient(180deg, #10b981 0%, #059669 100%); border-color: #047857;" title="Increase Quantity (+1)"><i class="fas fa-plus"></i> Qty+</button>
                                <button type="button" class="qb-row-btn btn-row-qty-minus" style="background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%); border-color: #b45309;" title="Decrease Quantity (-1)"><i class="fas fa-minus"></i> Qty-</button>
                                <button type="button" class="qb-row-btn btn-row-remove" style="background: linear-gradient(180deg, #dc3545 0%, #b02a37 100%); border-color: #842029;" title="Remove Item"><i class="fas fa-trash-alt"></i> Remove</button>
                            </div>
                        </div>
                    </td>
                </tr>`;
                $tbody.append(toolbarTr);
            }
        });

        syncHiddenInputs();
        recomputeTotals();
        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
            orders[activeOrderIndex].gridRows = gridRows;
        }
        if (typeof renderOrderTabs === 'function') {
            renderOrderTabs();
        }
        if (typeof applySalesGridColVisibility === 'function') {
            applySalesGridColVisibility();
        }
        if (typeof window.updateHoldButtonState === 'function') {
            window.updateHoldButtonState();
        }
        if (typeof window.updateMarketSlipTabState === 'function') {
            window.updateMarketSlipTabState();
        }
    }

    window.getGridRowByUid = function(uid) {
        return gridRows.find(r => r.uid === uid);
    };

    // Row Click Selection (Clicking any row activates it and moves toolbar under it)
    $(document).on('click', '#salesTableBody tr[data-uid]', function(e) {
        if ($(e.target).closest('.qb-inrow-actionbar').length) return;
        if ($(e.target).closest('.col-price, .qb-price-inline-input, .qb-manual-total-input').length) return;
        const uid = $(this).data('uid');
        if (uid) {
            selectRow(uid);
        }
    });

    $(document).on('focus', '.qb-manual-total-input', function() {
        const uid = $(this).data('uid');
        if (uid) {
            activateRowLightweight(uid);
        }
    });

    function selectRow(uid) {
        selectedRowUid = uid;
        renderGrid();
    }

    function activateRowLightweight(uid) {
        if (!uid) return;
        selectedRowUid = uid;
        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
            orders[activeOrderIndex].selectedRowUid = selectedRowUid;
        }
        const $targetTr = $(`#salesTableBody tr[data-uid="${uid}"]`);
        if (!$targetTr.length) return;

        $('#salesTableBody tr.qb-active-row').removeClass('qb-active-row');
        $targetTr.addClass('qb-active-row');
        $('.qb-active-toolbar-tr').remove();

        const row = gridRows.find(r => r.uid === uid);
        let combinedPCode = '';
        if (row) {
            let rSky = row.pCode || '';
            let rRot = row.rotCode || '';
            if (!rSky && Array.isArray(row.uomUnits) && row.uomName) {
                const uLower = String(row.uomName).trim().toLowerCase();
                const matchedU = row.uomUnits.find(u => u && String(u.name || '').trim().toLowerCase() === uLower);
                if (matchedU && parseFloat(matchedU.price || 0) > 0 && typeof window.qbEncodePCode === 'function') {
                    rSky = window.qbEncodePCode(matchedU.price);
                }
                if (!rRot && matchedU && parseFloat(matchedU.wholesale || 0) > 0 && typeof window.qbEncodePCode === 'function') {
                    rRot = window.qbEncodePCode(matchedU.wholesale);
                }
            }
            if (!rSky && row.price > 0 && typeof window.qbEncodePCode === 'function') {
                rSky = window.qbEncodePCode(row.price);
            }
            if (!rRot && row.rootPrice > 0 && typeof window.qbEncodePCode === 'function') {
                rRot = window.qbEncodePCode(row.rootPrice);
            }
            combinedPCode = window.formatCombinedPCode
                ? window.formatCombinedPCode(rSky, rRot)
                : (rSky && rRot ? `${rSky}-${rRot}` : (rSky || rRot || ''));
        }

        const toolbarTr = `
        <tr class="qb-active-toolbar-tr" data-toolbar-uid="${uid}">
            <td colspan="100" class="p-0 border-0">
                <div class="qb-inrow-actionbar" style="background: #e2f4e4; border-bottom: 2px solid #a3d9a9; padding: 4px 10px; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="qb-row-btn btn-row-edit" title="Edit row details"><i class="fas fa-edit"></i> Edit</button>
                        <button type="button" class="qb-row-btn btn-row-return-item" title="Toggle item as return"><i class="fas fa-undo"></i> Return Item</button>
                    </div>
                    ${combinedPCode ? `<div class="text-dark font-monospace text-center flex-grow-1" style="font-size: 14px; font-weight: 600;"><strong>${escapeHtml(combinedPCode)}</strong></div>` : ''}
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="qb-row-btn btn-row-qty-price-disc" title="Edit Qty / Price / Discount">Qty/Price/Discount</button>
                        <button type="button" class="qb-row-btn btn-row-qty-plus" style="background: linear-gradient(180deg, #10b981 0%, #059669 100%); border-color: #047857;" title="Increase Quantity (+1)"><i class="fas fa-plus"></i> Qty+</button>
                        <button type="button" class="qb-row-btn btn-row-qty-minus" style="background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%); border-color: #b45309;" title="Decrease Quantity (-1)"><i class="fas fa-minus"></i> Qty-</button>
                        <button type="button" class="qb-row-btn btn-row-remove" style="background: linear-gradient(180deg, #dc3545 0%, #b02a37 100%); border-color: #842029;" title="Remove Item"><i class="fas fa-trash-alt"></i> Remove</button>
                    </div>
                </div>
            </td>
        </tr>`;
        $targetTr.after(toolbarTr);
    }

    // ==============================================================
    // INLINE PRICE EDITING HANDLERS
    // ==============================================================
    function commitInlinePriceChange($input) {
        const uid = $input.data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row) return;

        const valStr = String($input.val()).trim();
        const newPrice = parseFloat(valStr);
        const minAllowed = parseFloat(row.minAllowedPrice || row.rootPrice || 0) || 0;

        if (valStr === '' || isNaN(newPrice) || newPrice <= 0) {
            row.price = 0;
            row.priceNeedsEntry = true;
            row.priceInvalid = true;
            $input.addClass('qb-price-invalid');
            $input.closest('tr').find('.col-ext-price').text('0.00');
            syncHiddenInputs();
            recomputeTotals();
            return;
        }

        // Enforce minimum allowed price (selected unit price or root price) with red border + warning (blocks sale)
        if (minAllowed > 0 && newPrice < minAllowed && (!row.adminApproved || row.approvedPrice !== newPrice)) {
            row.price = newPrice;
            row.priceNeedsEntry = false;
            row.priceInvalid = true;
            $input.addClass('qb-price-invalid');
            const extPrice = (row.qty * row.price) - ((row.qty * row.price) * (row.discount / 100));
            $input.closest('tr').find('.col-ext-price').text(extPrice.toFixed(2));
            syncHiddenInputs();
            recomputeTotals();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: `Price cannot be lower than allowed minimum!`,
                    showConfirmButton: false,
                    timer: 2500
                });
            }
            return;
        }

        // Valid price entered
        row.priceNeedsEntry = false;
        row.priceInvalid = false;
        $input.removeClass('qb-price-invalid');

        // Check if price hasn't changed
        if (Math.abs(newPrice - row.price) < 0.0001) {
            $input.val(row.price.toFixed(2));
            return;
        }

        // Root price validation
        const rootPrice = row.rootPrice || 0;
        if (rootPrice > 0 && newPrice < rootPrice && (!row.adminApproved || row.approvedPrice !== newPrice)) {
            if (window.isUserAdmin) {
                // If user is Admin / Super Admin, show warning confirmation
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Below Root Price Warning!',
                        html: `Entered price <b class="text-danger font-monospace">Rs. ${newPrice.toFixed(2)}</b> is lower than the Root Price <b class="font-monospace">Rs. ${rootPrice.toFixed(2)}</b>.<br><br>As Admin, do you want to authorize and apply this price?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-check-circle me-1"></i> Authorize & Apply',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#16a34a',
                        cancelButtonColor: '#64748b'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            row.adminApproved = true;
                            row.approvedPrice = newPrice;
                            applyInlinePrice(row, newPrice, $input);
                        } else {
                            $input.val(row.price.toFixed(2));
                        }
                    });
                } else {
                    if (confirm(`Entered price Rs. ${newPrice.toFixed(2)} is lower than Root Price Rs. ${rootPrice.toFixed(2)}. Authorize and apply as Admin?`)) {
                        row.adminApproved = true;
                        row.approvedPrice = newPrice;
                        applyInlinePrice(row, newPrice, $input);
                    } else {
                        $input.val(row.price.toFixed(2));
                    }
                }
                return;
            }

            // If user is Staff (non-admin), require Admin Permission
            $input.val(row.price.toFixed(2));
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Need Admin Permission!',
                    html: `Entered price <b class="text-danger font-monospace">Rs. ${newPrice.toFixed(2)}</b> is lower than the Root Price <b class="font-monospace">Rs. ${rootPrice.toFixed(2)}</b>.<br><br><strong>Need admin permission to sell at this price.</strong><br>Do you want to send an approval request to Admin?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Yes, Request Admin',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#1e40af',
                    cancelButtonColor: '#64748b'
                }).then((result) => {
                    if (result.isConfirmed) {
                        sendPriceApprovalRequest({
                            gridRowUid: row.uid,
                            productId: row.productId,
                            sku: row.itemNumber,
                            name: row.itemName,
                            salesDesc: row.salesDesc,
                            unit: 'Pcs',
                            price: row.price,
                            rootPrice: rootPrice,
                            raw: {
                                product_id: row.productId,
                                sku: row.itemNumber,
                                name: row.itemName,
                                sales_desc: row.salesDesc,
                                price: newPrice,
                                retail_price: newPrice,
                                qty: Math.abs(row.qty),
                                wholesale_price: rootPrice
                            }
                        }, Math.abs(row.qty), newPrice, rootPrice);
                    }
                });
            } else {
                if (confirm(`Entered price Rs. ${newPrice.toFixed(2)} is lower than Root Price Rs. ${rootPrice.toFixed(2)}. Need admin permission. Request Admin Approval?`)) {
                    sendPriceApprovalRequest({
                        gridRowUid: row.uid,
                        productId: row.productId,
                        sku: row.itemNumber,
                        name: row.itemName,
                        salesDesc: row.salesDesc,
                        unit: 'Pcs',
                        price: row.price,
                        rootPrice: rootPrice,
                        raw: {
                            product_id: row.productId,
                            sku: row.itemNumber,
                            name: row.itemName,
                            sales_desc: row.salesDesc,
                            price: newPrice,
                            retail_price: newPrice,
                            qty: Math.abs(row.qty),
                            wholesale_price: rootPrice
                        }
                    }, Math.abs(row.qty), newPrice, rootPrice);
                }
            }
            return;
        }

        applyInlinePrice(row, newPrice, $input);
    }

    function updateManualTotal(row, rawValue) {
        const amount = Number(rawValue);
        const quantity = Math.abs(parseFloat(row.qty) || 0);
        const discountFactor = 1 - ((parseFloat(row.discount) || 0) / 100);

        if (!Number.isFinite(amount) || amount < 0 || quantity <= 0 || discountFactor < 0 || (discountFactor === 0 && amount > 0)) {
            return false;
        }

        row.price = discountFactor === 0 ? 0 : amount / (quantity * discountFactor);
        const $row = $(`#salesTableBody tr[data-uid="${row.uid}"]`);
        $row.find('.qb-price-inline-input').val(row.price.toFixed(2));
        syncHiddenInputs();
        recomputeTotals();

        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
            orders[activeOrderIndex].gridRows = gridRows;
        }
        if (typeof renderOrderTabs === 'function') {
            renderOrderTabs();
        }

        return true;
    }

    $(document).on('input change', '.qb-manual-total-input', function(e) {
        const row = gridRows.find(r => r.uid === $(this).data('uid'));
        if (!row) return;

        if (String($(this).val()).trim() === '' || !updateManualTotal(row, $(this).val())) {
            if (e.type === 'change') {
                const total = Math.abs(row.qty) * row.price * (1 - (row.discount / 100));
                $(this).val(total.toFixed(2));
            }
        }
    });

    function applyInlinePrice(row, newPrice, $input) {
        row.price = newPrice;
        $input.val(newPrice.toFixed(2));

        if (typeof window.encodeToPCode === 'function' && newPrice > 0) {
            row.pCode = window.encodeToPCode(newPrice);
        }

        const rootPrice = row.rootPrice || 0;
        if (rootPrice > 0 && newPrice >= rootPrice && row.adminApproved && row.approvedPrice !== newPrice) {
            row.adminApproved = false;
            row.approvedPrice = null;
            $input.closest('td').find('.badge').remove();
        } else if (row.adminApproved) {
            if (!$input.closest('td').find('.badge').length) {
                $input.after('<span class="badge bg-success-subtle text-success border border-success-subtle d-inline-block font-monospace flex-shrink-0" style="font-size: 8.5px; padding: 1px 3px;" title="Admin Authorized Below Root Price"><i class="fas fa-check-circle"></i> Auth</span>');
            }
        }

        // Update Ext Price in DOM
        const extPrice = (row.qty * row.price) - ((row.qty * row.price) * (row.discount / 100));
        const $tr = $(`#salesTableBody tr[data-uid="${row.uid}"]`);
        $tr.find('.col-ext-price').text(extPrice.toFixed(2));

        // Update P-Code in DOM if displayed
        let rSky = row.pCode || (window.encodeToPCode && row.price > 0 ? window.encodeToPCode(row.price) : '');
        let rRot = row.rotCode || (window.encodeToPCode && row.rootPrice > 0 ? window.encodeToPCode(row.rootPrice) : '');
        const combinedPCode = window.formatCombinedPCode ? window.formatCombinedPCode(rSky, rRot) : (rSky && rRot ? `${rSky}-${rRot}` : (rSky || rRot || ''));
        if (combinedPCode) {
            let $pcodeEl = $tr.find('.qb-pcode-text');
            if ($pcodeEl.length) {
                $pcodeEl.text('P-Code: ' + combinedPCode);
            } else {
                $tr.find('.col-size').append(`<div class="qb-row-subtext qb-pcode-text">P-Code: ${escapeHtml(combinedPCode)}</div>`);
            }
        }

        syncHiddenInputs();
        recomputeTotals();

        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
            orders[activeOrderIndex].gridRows = gridRows;
        }
        if (typeof renderOrderTabs === 'function') {
            renderOrderTabs();
        }
    }

    $(document).on('focus', '.qb-price-inline-input', function(e) {
        const uid = $(this).data('uid');
        if (uid) {
            activateRowLightweight(uid);
        }
        const self = this;
        setTimeout(() => {
            self.select();
        }, 15);
    });

    $(document).on('click', '.qb-price-inline-input', function(e) {
        e.stopPropagation();
    });

    $(document).on('click', '#salesTableBody td.col-price', function(e) {
        e.stopPropagation();
        const $input = $(this).find('.qb-price-inline-input');
        if ($input.length) {
            $input.focus();
        }
    });

    $(document).on('input', '.qb-price-inline-input', function() {
        const uid = $(this).data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row) return;
        const valStr = String($(this).val()).trim();
        const num = parseFloat(valStr);
        const minAllowed = parseFloat(row.minAllowedPrice || row.rootPrice || 0) || 0;
        if (valStr === '' || isNaN(num) || num <= 0 || (minAllowed > 0 && num < minAllowed)) {
            row.priceInvalid = true;
            $(this).addClass('qb-price-invalid');
        } else {
            row.priceInvalid = false;
            row.priceNeedsEntry = false;
            $(this).removeClass('qb-price-invalid');
        }
    });

    $(document).on('keydown', '.qb-price-inline-input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            commitInlinePriceChange($(this));
            $(this).blur();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            const uid = $(this).data('uid');
            const row = gridRows.find(r => r.uid === uid);
            if (row) {
                $(this).val(row.price.toFixed(2));
            }
            $(this).blur();
        }
    });

    $(document).on('blur', '.qb-price-inline-input', function(e) {
        commitInlinePriceChange($(this));
    });

    // Inline Qty Editing
    function commitInlineQtyChange($input) {
        const uid = $input.data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row) return;
        let newQty = parseFloat($input.val());
        if (isNaN(newQty) || newQty === 0) {
            $input.val(row.qty);
            return;
        }
        if (row.isReturn && newQty > 0) newQty = -Math.abs(newQty);
        if (newQty !== row.qty) {
            row.qty = newQty;
            const extPrice = (row.qty * row.price) - ((row.qty * row.price) * (row.discount / 100));
            $input.closest('tr').find('.col-ext-price').text(extPrice.toFixed(2));
            syncHiddenInputs();
            recomputeTotals();
            if (typeof saveCurrentOrderState === 'function') saveCurrentOrderState();
        }
    }
    $(document).on('focus', '.qb-qty-inline-input', function() {
        const uid = $(this).data('uid');
        if (uid) activateRowLightweight(uid);
        const self = this;
        setTimeout(() => self.select(), 15);
    });
    $(document).on('click', '.qb-qty-inline-input', function(e) { e.stopPropagation(); });
    $(document).on('keydown', '.qb-qty-inline-input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            commitInlineQtyChange($(this));
            $(this).blur();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            const row = gridRows.find(r => r.uid === $(this).data('uid'));
            if (row) $(this).val(row.qty);
            $(this).blur();
        }
    });
    $(document).on('blur', '.qb-qty-inline-input', function() {
        commitInlineQtyChange($(this));
    });

    // Inline Sales Description Editing
    function commitInlineSalesDescChange($input) {
        const uid = $input.data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row) return;
        const val = String($input.val() || '').trim();
        if (val !== row.salesDesc) {
            row.salesDesc = val;
            syncHiddenInputs();
            if (typeof saveCurrentOrderState === 'function') saveCurrentOrderState();
        }
    }
    $(document).on('focus', '.qb-sales-desc-inline-input', function() {
        const uid = $(this).data('uid');
        if (uid) activateRowLightweight(uid);
    });
    $(document).on('click', '.qb-sales-desc-inline-input', function(e) { e.stopPropagation(); });
    $(document).on('keydown', '.qb-sales-desc-inline-input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            commitInlineSalesDescChange($(this));
            $(this).blur();
        }
    });
    $(document).on('blur', '.qb-sales-desc-inline-input', function() {
        commitInlineSalesDescChange($(this));
    });

    // Inline Unit of Measure Dropdown Selection
    window.qbAllUnitsList = @json(\App\Models\Unit::orderBy('name')->pluck('name')->values()->all());

    $(document).on('click mousedown', '.qb-uom-inline-select', function(e) {
        e.stopPropagation();
    });

    $(document).on('focus', '.qb-uom-inline-select', function() {
        const uid = $(this).data('uid');
        if (uid) activateRowLightweight(uid);
    });

    window.qbPCodeMapping = @json(\App\Services\PCodeService::getMapping());

    window.qbEncodePCode = function(amount) {
        if (amount === null || amount === undefined || amount === '') return '';
        const cleaned = String(amount).replace(/[^\d.]/g, '');
        if (!cleaned) return '';
        const num = parseFloat(cleaned);
        if (!isFinite(num)) return '';
        const map = window.qbPCodeMapping || {};
        if (num === 0) return map['0'] || 'J';
        const str = Math.floor(num) === num
            ? String(Math.round(num))
            : num.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
        let out = '';
        for (let i = 0; i < str.length; i++) {
            const ch = str[i];
            out += Object.prototype.hasOwnProperty.call(map, ch) ? map[ch] : ch;
        }
        return out;
    };
    window.encodeToPCode = window.qbEncodePCode;

    if (typeof window.formatCombinedPCode !== 'function') {
        window.formatCombinedPCode = function(skyCode, rotCode) {
            let sky = String(skyCode || '').trim();
            let rot = String(rotCode || '').trim();
            if (sky === '---' || sky === '-') sky = '';
            if (rot === '---' || rot === '-') rot = '';
            if (sky && rot) {
                if (sky.includes('-') && (!rot || rot === sky)) return sky.replace(/\s*-\s*/g, '-');
                return `${sky}-${rot}`;
            }
            return sky || rot || '';
        };
    }

    function applyUomSelectionToRow(row, unitName, uRatio, uPrice, uRoot) {
        row.uomName = unitName;
        row.unit = unitName;
        row.uomRatio = parseFloat(uRatio || 1) || 1;

        const rawFallbackPrice = parseFloat((row.raw && (row.raw.retail_price || row.raw.price)) || 0) || 0;
        const resolvedPrice = (uPrice !== undefined && parseFloat(uPrice) > 0)
            ? parseFloat(uPrice)
            : (row.basePrice > 0 ? row.basePrice * row.uomRatio : (rawFallbackPrice > 0 ? rawFallbackPrice * row.uomRatio : 0));
        const resolvedRoot = (uRoot !== undefined && parseFloat(uRoot) > 0)
            ? parseFloat(uRoot)
            : (row.baseRootPrice > 0 ? row.baseRootPrice * row.uomRatio : (row.rootPrice || 0));

        row.rootPrice = resolvedRoot;
        row.minAllowedPrice = resolvedPrice > 0 ? resolvedPrice : resolvedRoot;

        // Update P-Code strip specifically for the selected Unit of Measure
        const newSky = resolvedPrice > 0 ? window.qbEncodePCode(resolvedPrice) : '';
        const newRot = resolvedRoot > 0 ? window.qbEncodePCode(resolvedRoot) : '';
        if (newSky) {
            row.pCode = newSky;
        }
        if (newRot) {
            row.rotCode = newRot;
        }

        // Do NOT auto-fill unit price — require user to enter amount manually
        row.price = 0;
        row.priceNeedsEntry = true;
        row.priceInvalid = true;
        row.adminApproved = false;
        row.approvedPrice = null;

        selectedRowUid = row.uid;
        renderGrid();
        if (typeof syncHiddenInputs === 'function') syncHiddenInputs();
        if (typeof recomputeTotals === 'function') recomputeTotals();
        if (typeof saveCurrentOrderState === 'function') saveCurrentOrderState();

        setTimeout(() => {
            const $priceInp = $(`#salesTableBody tr[data-uid="${row.uid}"] .qb-price-inline-input`);
            if ($priceInp.length) {
                $priceInp.addClass('qb-price-invalid').focus();
            }
        }, 30);
    }

    $(document).on('change', '.qb-uom-inline-select', function(e) {
        e.stopPropagation();
        const uid = $(this).data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row) return;
        let val = String($(this).val() || '').trim();
        if (val === '__custom__') {
            const customVal = prompt('Enter custom Unit of Measure:', row.uomName || row.unit || 'Pcs');
            if (!customVal || !customVal.trim()) {
                $(this).val(row.uomName || row.unit || 'Pcs');
                return;
            }
            val = customVal.trim();
        }
        if (!val) return;

        let uRatio = 1;
        let uPrice = 0;
        let uRoot = 0;
        if (Array.isArray(row.uomUnits)) {
            const valLower = val.toLowerCase();
            const matchedUnit = row.uomUnits.find(u => u && String(u.name || '').trim().toLowerCase() === valLower);
            if (matchedUnit) {
                uRatio = parseFloat(matchedUnit.ratio || 1) || 1;
                uPrice = parseFloat(matchedUnit.price || 0) || 0;
                uRoot = parseFloat(matchedUnit.wholesale || 0) || 0;
            }
        }
        applyUomSelectionToRow(row, val, uRatio, uPrice, uRoot);
    });

    // In-Row Actions: Qty+, Qty-, Remove, Edit, Return (Delegated Listeners)
    $(document).on('click', '.btn-row-qty-plus, #btnRowQtyPlus', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const row = gridRows.find(r => r.uid === selectedRowUid);
        if (row) {
            if (row.isReturn || row.qty < 0) {
                row.qty -= 1; // More negative for return
            } else {
                row.qty += 1;
            }
            renderGrid();
        }
    });

    $(document).on('click', '.btn-row-qty-minus, #btnRowQtyMinus', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const row = gridRows.find(r => r.uid === selectedRowUid);
        if (row) {
            if (row.isReturn || row.qty < 0) {
                row.qty += 1; // Less negative
                if (row.qty >= 0) row.qty = -1;
            } else {
                row.qty -= 1;
                if (row.qty <= 0) {
                    removeSelectedRow();
                    return;
                }
            }
            renderGrid();
        }
    });

    $(document).on('click', '.btn-row-remove, #btnRowRemove', function(e) {
        e.preventDefault();
        e.stopPropagation();
        removeSelectedRow();
    });

    function removeSelectedRow() {
        if (!selectedRowUid) return;
        gridRows = gridRows.filter(r => r.uid !== selectedRowUid);
        selectedRowUid = gridRows.length ? gridRows[gridRows.length - 1].uid : null;
        renderGrid();
    }

    $(document).on('click', '.btn-row-return-item, #btnRowReturnItem', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const row = gridRows.find(r => r.uid === selectedRowUid);
        if (row) {
            row.isReturn = !row.isReturn;
            row.qty = row.isReturn ? -Math.abs(row.qty) : Math.abs(row.qty);
            if (row.isReturn && !row.receiptNo) {
                row.receiptNo = '1883';
            }
            renderGrid();
        }
    });

    $(document).on('click', '.btn-row-edit, .btn-row-qty-price-disc, #btnRowEdit, #btnRowQtyPriceDisc', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const row = gridRows.find(r => r.uid === selectedRowUid);
        if (!row) return;

        $('#editRowUid').val(row.uid);
        $('#editRowItemName').val(row.itemName);
        $('#editRowQty').val(Math.abs(row.qty));
        $('#editRowPrice').val(row.price);
        $('#editRowDiscount').val(row.discount);
        $('#editRowAttribute').val(row.attribute);
        $('#editRowSize').val(row.size);
        $('#editRowDesc').val(row.salesDesc);

        $('#modalEditLineItem').modal('show');
    });

    $('#btnSaveLineEdit').on('click', function() {
        const uid = $('#editRowUid').val();
        const row = gridRows.find(r => r.uid === uid);
        if (row) {
            const rawQty = parseFloat($('#editRowQty').val()) || 1;
            const newPrice = parseFloat($('#editRowPrice').val()) || 0;
            const rootPrice = row.rootPrice || 0;

            if (rootPrice > 0 && newPrice < rootPrice && (!row.adminApproved || row.approvedPrice !== newPrice)) {
                if (window.isUserAdmin) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Below Root Price Warning!',
                            html: `Entered price <b class="text-danger font-monospace">Rs. ${newPrice.toFixed(2)}</b> is lower than the Root Price <b class="font-monospace">Rs. ${rootPrice.toFixed(2)}</b>.<br><br>As Admin, do you want to authorize and sell at this price?`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: '<i class="fas fa-check-circle me-1"></i> Authorize & Apply',
                            cancelButtonText: 'Cancel',
                            confirmButtonColor: '#16a34a',
                            cancelButtonColor: '#64748b'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                row.adminApproved = true;
                                row.approvedPrice = newPrice;
                                row.qty = (row.isReturn || row.qty < 0) ? -Math.abs(rawQty) : Math.abs(rawQty);
                                row.price = newPrice;
            if (typeof window.encodeToPCode === 'function' && newPrice > 0) {
                row.pCode = window.encodeToPCode(newPrice);
            }
                                if (typeof window.encodeToPCode === 'function' && newPrice > 0) {
                                    row.pCode = window.encodeToPCode(newPrice);
                                }
                                row.discount = parseFloat($('#editRowDiscount').val()) || 0;
                                row.attribute = $('#editRowAttribute').val() || '-';
                                row.size = $('#editRowSize').val() || '-';
                                row.salesDesc = $('#editRowDesc').val();
                                $('#modalEditLineItem').modal('hide');
                                renderGrid();
                            }
                        });
                    } else {
                        if (confirm(`Entered price Rs. ${newPrice.toFixed(2)} is lower than Root Price Rs. ${rootPrice.toFixed(2)}. Authorize and apply as Admin?`)) {
                            row.adminApproved = true;
                            row.approvedPrice = newPrice;
                            row.qty = (row.isReturn || row.qty < 0) ? -Math.abs(rawQty) : Math.abs(rawQty);
                            row.price = newPrice;
            if (typeof window.encodeToPCode === 'function' && newPrice > 0) {
                row.pCode = window.encodeToPCode(newPrice);
            }
                            row.discount = parseFloat($('#editRowDiscount').val()) || 0;
                            row.attribute = $('#editRowAttribute').val() || '-';
                            row.size = $('#editRowSize').val() || '-';
                            row.salesDesc = $('#editRowDesc').val();
                            $('#modalEditLineItem').modal('hide');
                            renderGrid();
                        }
                    }
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Need Admin Permission!',
                        html: `Entered price <b class="text-danger font-monospace">Rs. ${newPrice.toFixed(2)}</b> is lower than the Root Price <b class="font-monospace">Rs. ${rootPrice.toFixed(2)}</b>.<br><br><strong>Need admin permission to sell at this price.</strong><br>Do you want to send an approval request to Admin?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Yes, Request Admin',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#1e40af',
                        cancelButtonColor: '#64748b'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#modalEditLineItem').modal('hide');
                            sendPriceApprovalRequest({
                                gridRowUid: row.uid,
                                productId: row.productId,
                                sku: row.itemNumber,
                                name: row.itemName,
                                salesDesc: row.salesDesc,
                                unit: 'Pcs',
                                price: row.price,
                                rootPrice: rootPrice,
                                raw: {
                                    product_id: row.productId,
                                    sku: row.itemNumber,
                                    name: row.itemName,
                                    sales_desc: row.salesDesc,
                                    price: newPrice,
                                    retail_price: newPrice,
                                    qty: rawQty,
                                    wholesale_price: rootPrice
                                }
                            }, rawQty, newPrice, rootPrice);
                        }
                    });
                }
                return;
            }

            row.qty = (row.isReturn || row.qty < 0) ? -Math.abs(rawQty) : Math.abs(rawQty);
            row.price = newPrice;
            if (typeof window.encodeToPCode === 'function' && newPrice > 0) {
                row.pCode = window.encodeToPCode(newPrice);
            }
            row.discount = parseFloat($('#editRowDiscount').val()) || 0;
            row.attribute = $('#editRowAttribute').val() || '-';
            row.size = $('#editRowSize').val() || '-';
            row.salesDesc = $('#editRowDesc').val();
            $('#modalEditLineItem').modal('hide');
            renderGrid();
        }
    });

    // ==============================================================
    // 4. TOTALS RECOMPUTATION (SOLD VS RETURNED BREAKDOWN)
    // ==============================================================
    function recomputeTotals() {
        let itemsSold = 0;
        let qtySold = 0;
        let itemsReturned = 0;
        let qtyReturned = 0;
        let soldTotal = 0;
        let returnTotal = 0;

        gridRows.forEach(row => {
            const isRet = row.isReturn || row.qty < 0;
            const lineExt = (Math.abs(row.qty) * row.price) * (1 - (row.discount / 100));

            if (isRet) {
                itemsReturned += 1;
                qtyReturned += Math.abs(row.qty);
                returnTotal += lineExt;
            } else {
                itemsSold += 1;
                qtySold += Math.abs(row.qty);
                soldTotal += lineExt;
            }
        });

        // Net amount calculation: sold items minus returned items
        const rawNet = soldTotal - returnTotal;
        const isNetRefund = (rawNet < -0.009);
        const netRefundAmount = isNetRefund ? Math.abs(rawNet) : 0;

        // Overall discount applies only to positive sold portion
        let overallDisc = 0;
        const discVal = parseFloat($('#overallDiscountVal').val()) || 0;
        const discType = $('#overallDiscountType').val();
        if (!isNetRefund && soldTotal > 0) {
            const discBase = Math.max(0, soldTotal - returnTotal);
            if (discType === 'percent') {
                overallDisc = (discBase * discVal) / 100;
            } else {
                overallDisc = Math.min(discBase, discVal);
            }
        }

        const grandTotal = isNetRefund ? -netRefundAmount : Math.max(0, (soldTotal - returnTotal) - overallDisc);

        // Update statistics display
        $('#qbStatItemsSold').text(itemsSold);
        $('#qbStatQtySold').text(qtySold);
        $('#qbStatItemsReturned').text(itemsReturned);
        $('#qbStatQtyReturned').text(qtyReturned);

        // SubTotal display
        if (itemsSold === 0 && itemsReturned > 0) {
            $('#qbStatSubTotal').text((-returnTotal).toFixed(2));
        } else if (itemsReturned > 0) {
            $('#qbStatSubTotal').text((soldTotal - returnTotal).toFixed(2));
        } else {
            $('#qbStatSubTotal').text(soldTotal.toFixed(2));
        }

        // Return chip in summary strip
        if (returnTotal > 0) {
            if ($('#qbStatReturnValChip').length === 0) {
                $(`<div class="qb-stat-chip qb-chip-ret" id="qbStatReturnValChip" title="Total Return Amount">
                    <span class="qb-stat-lbl">Return Amt:</span>
                    <span class="qb-stat-num text-danger fw-bold" id="qbStatReturnTotal">-Rs. ${returnTotal.toFixed(2)}</span>
                </div>`).insertAfter($('.qb-stat-chip.qb-chip-ret').last());
            } else {
                $('#qbStatReturnTotal').text('-Rs. ' + returnTotal.toFixed(2));
                $('#qbStatReturnValChip').show();
            }
        } else {
            $('#qbStatReturnValChip').hide();
        }

        $('#qbStatDiscount').text(overallDisc.toFixed(2));
        $('#qbStatGrandTotal').text(grandTotal.toFixed(2));

        const isWalkin = ($('#is_walkin').val() === '1');

        if (isNetRefund) {
            // ==========================================
            // REFUND MODE (RETURN EXCEEDS SALES)
            // ==========================================
            // If Walk-in, customer cannot select khata / ledger credit
            if (isWalkin && (orderPaymentAllocation.method === 'account' || orderPaymentAllocation.method === 'credit' || orderPaymentAllocation.khataAmount > 0)) {
                orderPaymentAllocation.method = 'cash';
                orderPaymentAllocation.cashAmount = netRefundAmount;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = 0;
                currentActivePaymentMethod = 'cash';
                $('.qb-pay-tab').removeClass('active');
                $('.qb-pay-tab[data-method="cash"]').addClass('active');
            } else if (orderPaymentAllocation.method === 'cash') {
                orderPaymentAllocation.cashAmount = netRefundAmount;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'credit') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = netRefundAmount;
            } else if (orderPaymentAllocation.method === 'account' || orderPaymentAllocation.method === 'debit' || orderPaymentAllocation.method === 'check' || orderPaymentAllocation.method === 'gift') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = netRefundAmount;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'split') {
                const currentSum = orderPaymentAllocation.cashAmount + orderPaymentAllocation.bankAmount + orderPaymentAllocation.khataAmount;
                if (Math.abs(currentSum - netRefundAmount) > 0.01) {
                    orderPaymentAllocation.cashAmount = netRefundAmount;
                    orderPaymentAllocation.bankAmount = 0;
                    orderPaymentAllocation.khataAmount = 0;
                }
            }

            // Update UI Banner to REFUND DUE
            $('.qb-amount-due-banner').addClass('qb-banner-refund-mode');
            $('.qb-amount-due-banner .qb-due-label').html('<i class="fas fa-undo me-1"></i> Refund to Customer');
            $('#qbAmountDueVal').text('Rs. ' + netRefundAmount.toFixed(2));

        } else {
            // ==========================================
            // NORMAL / EXCHANGE SALE MODE
            // ==========================================
            $('.qb-amount-due-banner').removeClass('qb-banner-refund-mode');
            $('.qb-amount-due-banner .qb-due-label').text('Amount Due');

            // Payment allocation adjustment on total change
            if (isWalkin && (orderPaymentAllocation.method === 'credit' || orderPaymentAllocation.khataAmount > 0)) {
                orderPaymentAllocation.method = 'cash';
                orderPaymentAllocation.cashAmount = grandTotal;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = 0;
                currentActivePaymentMethod = 'cash';
                $('.qb-pay-tab').removeClass('active');
                $('.qb-pay-tab[data-method="cash"]').addClass('active');
            } else if (orderPaymentAllocation.method === 'cash') {
                orderPaymentAllocation.cashAmount = grandTotal;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'account') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = grandTotal;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'debit' || orderPaymentAllocation.method === 'check') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = grandTotal;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'gift') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = grandTotal;
                orderPaymentAllocation.khataAmount = 0;
            } else if (orderPaymentAllocation.method === 'credit') {
                orderPaymentAllocation.cashAmount = 0;
                orderPaymentAllocation.bankAmount = 0;
                orderPaymentAllocation.khataAmount = grandTotal;
            } else if (orderPaymentAllocation.method === 'split') {
                const upfront = orderPaymentAllocation.cashAmount + orderPaymentAllocation.bankAmount;
                orderPaymentAllocation.khataAmount = Math.max(0, grandTotal - upfront);
            }

            $('#qbAmountDueVal').text(orderPaymentAllocation.khataAmount.toFixed(2));
        }

        $('#inputCashReceived').val(orderPaymentAllocation.cashAmount.toFixed(2));
        $('#inputCardAmount').val(orderPaymentAllocation.bankAmount.toFixed(2));
        $('#inputPaymentMethod').val(orderPaymentAllocation.method);
        $('#totalBalance').val(grandTotal.toFixed(2));

        if (typeof syncPaymentAccounts === 'function') {
            syncPaymentAccounts();
        }
    }

    // ==============================================================
    // 5. HIDDEN INPUTS SYNC FOR SALECONTROLLER::PROCESSSALE
    // ==============================================================
    function syncHiddenInputs() {
        // Clear all previous item hidden inputs cleanly via container
        const $itemContainer = $('#dynamicSaleItemsContainer');
        $itemContainer.empty();

        // Also purge any legacy loose inputs directly inside #saleForm
        $('#saleForm > input[name="product_id[]"], #saleForm > input[name="qty[]"], #saleForm > input[name="price_per_piece[]"], #saleForm > input[name="total[]"], #saleForm > input[name="gross_amount[]"], #saleForm > input[name="carton_qty[]"], #saleForm > input[name="total_pieces[]"], #saleForm > input[name="item_disc[]"], #saleForm > input[name="color[]"], #saleForm > input[name="size_display[]"], #saleForm > input[name="p_code[]"], #saleForm > input[name="rot_p_code[]"], #saleForm > input[name="warehouse_id[]"], #saleForm > input[name="visible_price[]"], #saleForm > input[name="discount_type[]"], #saleForm > input[name="is_manual[]"], #saleForm > input[name="manual_product_name[]"], #saleForm > input[name="sales_description[]"]').remove();
        $('#saleForm > input[name="return_product_id[]"], #saleForm > input[name="return_qty[]"], #saleForm > input[name="return_price[]"], #saleForm > input[name="return_color[]"], #saleForm > input[name="return_is_manual[]"], #saleForm > input[name="return_sale_item_id[]"], #saleForm > input[name="original_sale_id"]').remove();

        let origSaleIdSet = false;

        gridRows.forEach(row => {
            const isRet = row.isReturn || row.qty < 0;
            const lineExt = (Math.abs(row.qty) * row.price) * (1 - (row.discount / 100));

            if (isRet) {
                // Return Item Fields
                const origSaleIdVal = row.originalSaleId || row.receiptNo || '';
                $itemContainer.append(`
                    <input type="hidden" name="return_product_id[]" value="${row.productId}">
                    <input type="hidden" name="return_qty[]" value="${Math.abs(row.qty)}">
                    <input type="hidden" name="return_price[]" value="${row.price}">
                    <input type="hidden" name="return_color[]" value="${row.colorJson || ''}">
                    <input type="hidden" name="return_is_manual[]" value="${row.isManual ? 1 : 0}">
                    <input type="hidden" name="return_sale_item_id[]" value="${row.saleItemId || ''}">
                    <input type="hidden" name="original_sale_id[]" value="${origSaleIdVal}">
                    <input type="hidden" name="return_uom_name[]" value="${row.uomName || ''}">
                    <input type="hidden" name="return_uom_ratio[]" value="${row.uomRatio || 1}">
                `);
            } else {
                // Normal Sale Item Fields
                const totalPiecesVal = (row.uomRatio && row.uomRatio > 0) ? (Math.abs(row.qty) * row.uomRatio) : Math.abs(row.qty);
                $itemContainer.append(`
                    <input type="hidden" name="product_id[]" value="${row.productId || ''}">
                    <input type="hidden" name="is_manual[]" value="${row.isManual ? 1 : 0}">
                    <input type="hidden" name="manual_product_name[]" value="${escapeHtml(row.isManual ? (row.salesDesc || row.itemName || 'Miscellaneous') : row.itemName)}">
                    <input type="hidden" name="sales_description[]" value="${escapeHtml(row.salesDesc || '')}">
                    <input type="hidden" name="qty[]" value="${Math.abs(row.qty)}">
                    <input type="hidden" name="carton_qty[]" value="${Math.abs(row.qty)}">
                    <input type="hidden" name="total_pieces[]" value="${totalPiecesVal}">
                    <input type="hidden" name="price_per_piece[]" value="${row.price}">
                    <input type="hidden" name="visible_price[]" value="${row.price}">
                    <input type="hidden" name="item_disc[]" value="${row.discount}">
                    <input type="hidden" name="discount_type[]" value="percent">
                    <input type="hidden" name="gross_amount[]" value="${(Math.abs(row.qty) * row.price).toFixed(2)}">
                    <input type="hidden" name="total[]" value="${lineExt.toFixed(2)}">
                    <input type="hidden" name="color[]" value="${row.colorJson || ''}">
                    <input type="hidden" name="size_display[]" value="${row.size}">
                    <input type="hidden" name="stock[]" value="${row.stock !== undefined ? row.stock : ''}">
                    <input type="hidden" name="p_code[]" value="${row.pCode || ''}">
                    <input type="hidden" name="rot_p_code[]" value="${row.rotCode || ''}">
                    <input type="hidden" name="warehouse_id[]" value="{{ auth()->user()->warehouse_id ?? 1 }}">
                    <input type="hidden" name="uom_name[]" value="${row.uomName || ''}">
                    <input type="hidden" name="uom_ratio[]" value="${row.uomRatio || 1}">
                `);
            }
        });

        // Sync Payment Voucher Accounts
        syncPaymentAccounts();
    }

    let selectedPaymentAccountId = null;

    function getExtraSplitTotals() {
        let extraCash = 0, extraBank = 0, extraTotal = 0;
        const splits = Array.isArray(orderPaymentAllocation.extraSplits) ? orderPaymentAllocation.extraSplits : [];
        const list = Array.isArray(window.qbModalAccountsList) ? window.qbModalAccountsList : [];
        splits.forEach(s => {
            const amt = parseFloat(s.amount) || 0;
            if (amt > 0.009 && s.accountId) {
                extraTotal += amt;
                const accMeta = list.find(a => String(a.id) === String(s.accountId));
                if (accMeta && accMeta.is_cash) {
                    extraCash += amt;
                } else {
                    extraBank += amt;
                }
            }
        });
        return { extraCash, extraBank, extraTotal, splits };
    }

    function renderExtraSplitRows(splits) {
        const $wrap = $('#qbExtraSplitRowsContainer').empty();
        const list = Array.isArray(window.qbModalAccountsList) ? window.qbModalAccountsList : [];
        (splits || []).forEach((row) => {
            let opts = '';
            list.forEach(a => {
                if (['accounts payable', 'sales revenue', 'accounts receivable'].includes((a.title || '').toLowerCase())) return;
                const sel = String(a.id) === String(row.accountId) ? 'selected' : '';
                opts += `<option value="${a.id}" data-is-cash="${a.is_cash ? 1 : 0}" ${sel}>${escapeHtml(a.title)} (${escapeHtml(a.head)})</option>`;
            });
            $wrap.append(`
                <div class="d-flex align-items-center gap-2 qb-extra-split-row">
                    <select class="form-select form-select-sm qb-extra-split-acc" style="flex: 1.4;">${opts}</select>
                    <div class="input-group input-group-sm" style="flex: 1;">
                        <span class="input-group-text">Rs.</span>
                        <input type="number" step="0.01" min="0" class="form-control qb-extra-split-amt text-end" value="${parseFloat(row.amount || 0) > 0 ? parseFloat(row.amount).toFixed(2) : ''}" placeholder="0.00">
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-danger qb-remove-extra-split" title="Remove row">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `);
        });
    }

    function readExtraSplitRowsFromModal() {
        const rows = [];
        const list = Array.isArray(window.qbModalAccountsList) ? window.qbModalAccountsList : [];
        $('#qbExtraSplitRowsContainer .qb-extra-split-row').each(function() {
            const accId = $(this).find('.qb-extra-split-acc').val();
            const amt = parseFloat($(this).find('.qb-extra-split-amt').val()) || 0;
            const accMeta = list.find(a => String(a.id) === String(accId));
            if (accId && amt > 0.009) {
                rows.push({
                    accountId: accId,
                    title: accMeta ? accMeta.title : $(this).find('.qb-extra-split-acc option:selected').text().trim(),
                    isCash: accMeta ? !!accMeta.is_cash : false,
                    amount: amt
                });
            }
        });
        return rows;
    }

    function syncPaymentAccounts() {
        const $payContainer = $('#paymentAccountsContainer').empty();
        const totalText = $('#qbStatGrandTotal').text();
        const grandTotal = parseFloat(totalText) || 0;
        const isNetRefund = (grandTotal < -0.009);

        const defaultCashId = "{{ $defaultCashAccountId ?? 2 }}";
        const defaultBankId = "{{ $defaultBankAccountId ?? 12 }}";

        const cashAccId = orderPaymentAllocation.cashAccountId || defaultCashId;
        const bankAccId = orderPaymentAllocation.bankAccountId || defaultBankId;
        const { extraCash, extraBank, extraTotal, splits } = getExtraSplitTotals();
        const combinedCashAmt = (parseFloat(orderPaymentAllocation.cashAmount) || 0) + extraCash;
        const combinedBankAmt = (parseFloat(orderPaymentAllocation.bankAmount) || 0) + extraBank;

        if (isNetRefund) {
            $payContainer.append(`
                <input type="hidden" name="is_refund" value="1">
                <input type="hidden" name="refund_method" value="${orderPaymentAllocation.method}">
                <input type="hidden" name="refund_cash_account_id" value="${cashAccId}">
                <input type="hidden" name="refund_cash_amount" value="${combinedCashAmt.toFixed(2)}">
                <input type="hidden" name="refund_bank_account_id" value="${bankAccId}">
                <input type="hidden" name="refund_bank_amount" value="${combinedBankAmt.toFixed(2)}">
                <input type="hidden" name="refund_khata_amount" value="${orderPaymentAllocation.khataAmount.toFixed(2)}">
            `);
        } else {
            if (orderPaymentAllocation.cashAmount > 0.009) {
                $payContainer.append(`
                    <input type="hidden" name="receipt_account_id[]" value="${cashAccId}">
                    <input type="hidden" name="receipt_amount[]" value="${orderPaymentAllocation.cashAmount.toFixed(2)}">
                `);
            }
            if (orderPaymentAllocation.bankAmount > 0.009) {
                $payContainer.append(`
                    <input type="hidden" name="receipt_account_id[]" value="${bankAccId}">
                    <input type="hidden" name="receipt_amount[]" value="${orderPaymentAllocation.bankAmount.toFixed(2)}">
                `);
            }
            splits.forEach(s => {
                if (parseFloat(s.amount) > 0.009 && s.accountId) {
                    $payContainer.append(`
                        <input type="hidden" name="receipt_account_id[]" value="${s.accountId}">
                        <input type="hidden" name="receipt_amount[]" value="${parseFloat(s.amount).toFixed(2)}">
                    `);
                }
            });
        }

        // Get Account Titles for Badge
        let bankTitle = $(`#qbSplitBankAccountId option[value="${bankAccId}"]`).text().trim();
        if (!bankTitle) bankTitle = 'Bank Account';
        bankTitle = bankTitle.split('(')[0].trim();

        let cashTitle = $(`#qbSplitCashAccountId option[value="${cashAccId}"]`).text().trim();
        if (!cashTitle) cashTitle = 'Cash Account';
        cashTitle = cashTitle.split('(')[0].trim();

        const isWalkin = ($('#is_walkin').val() === '1');
        const custName = $('#walkinNameInput').val() || 'Customer';

        let badgeHtml = '';
        if (isNetRefund) {
            if (orderPaymentAllocation.method === 'split') {
                badgeHtml = `<i class="fas fa-random text-primary me-1"></i> Refund Split: <strong>Cash Rs. ${combinedCashAmt.toFixed(0)} | Bank Rs. ${combinedBankAmt.toFixed(0)} | Ledger Rs. ${orderPaymentAllocation.khataAmount.toFixed(0)}</strong>`;
            } else if (orderPaymentAllocation.method === 'cash') {
                badgeHtml = `<i class="fas fa-hand-holding-usd text-success me-1"></i> Cash Refund: <strong>${cashTitle} (Rs. ${orderPaymentAllocation.cashAmount.toFixed(2)})</strong>`;
            } else if (orderPaymentAllocation.method === 'debit' || orderPaymentAllocation.method === 'check' || orderPaymentAllocation.method === 'gift') {
                badgeHtml = `<i class="fas fa-university text-primary me-1"></i> Bank Refund: <strong>${bankTitle} (Rs. ${orderPaymentAllocation.bankAmount.toFixed(2)})</strong>`;
            } else if (orderPaymentAllocation.method === 'credit') {
                badgeHtml = `<i class="fas fa-book text-warning me-1"></i> Credit to Ledger: <strong>${custName} Ledger (Rs. ${orderPaymentAllocation.khataAmount.toFixed(2)})</strong>`;
            } else if (orderPaymentAllocation.method === 'account') {
                const matchedAcc = (window.qbChartAccountsList || []).find(a => String(a.id) === String(bankAccId));
                const accTitle = orderPaymentAllocation.selectedAccountTitle || (matchedAcc ? matchedAcc.title : bankTitle);
                const accBal = matchedAcc ? parseFloat(matchedAcc.balance || 0) : parseFloat(orderPaymentAllocation.selectedAccountBalance || 0);
                badgeHtml = `<i class="fas fa-book text-primary me-1"></i> Account Refund: <strong>${escapeHtml(accTitle)} (Rs. ${orderPaymentAllocation.bankAmount.toFixed(2)})</strong> <span class="badge bg-light text-dark border ms-1">Bal: Rs. ${accBal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>`;
            }
        } else {
            if (orderPaymentAllocation.method === 'split') {
                const splitParts = [];
                if (orderPaymentAllocation.cashAmount > 0.009) splitParts.push(`${cashTitle} Rs. ${orderPaymentAllocation.cashAmount.toFixed(0)}`);
                if (orderPaymentAllocation.bankAmount > 0.009) splitParts.push(`${bankTitle} Rs. ${orderPaymentAllocation.bankAmount.toFixed(0)}`);
                splits.forEach(s => {
                    if (parseFloat(s.amount) > 0.009) splitParts.push(`${(s.title || 'Acc').split('(')[0].trim()} Rs. ${parseFloat(s.amount).toFixed(0)}`);
                });
                if (orderPaymentAllocation.khataAmount > 0.009) splitParts.push(`Due Rs. ${orderPaymentAllocation.khataAmount.toFixed(0)}`);
                badgeHtml = `<i class="fas fa-random text-primary me-1"></i> Split: <strong>${splitParts.join(' | ')}</strong>`;
            } else if (orderPaymentAllocation.method === 'cash') {
                badgeHtml = `<i class="fas fa-money-bill-wave text-success me-1"></i> Cash: <strong>${cashTitle} (Rs. ${orderPaymentAllocation.cashAmount.toFixed(2)})</strong>`;
            } else if (orderPaymentAllocation.method === 'debit' || orderPaymentAllocation.method === 'check') {
                badgeHtml = `<i class="fas fa-university text-primary me-1"></i> Bank: <strong>${bankTitle} (Rs. ${orderPaymentAllocation.bankAmount.toFixed(2)})</strong>`;
            } else if (orderPaymentAllocation.method === 'credit') {
                if (isWalkin) {
                    badgeHtml = `<i class="fas fa-file-invoice text-warning me-1"></i> Credit (Ledger): <strong>Select Customer (Rs. ${orderPaymentAllocation.khataAmount.toFixed(2)})</strong>`;
                } else {
                    badgeHtml = `<i class="fas fa-file-invoice text-warning me-1"></i> Credit: <strong>${custName} Ledger (Rs. ${orderPaymentAllocation.khataAmount.toFixed(2)})</strong>`;
                }
            } else if (orderPaymentAllocation.method === 'account') {
                const matchedAcc = (window.qbChartAccountsList || []).find(a => String(a.id) === String(bankAccId));
                const accTitle = orderPaymentAllocation.selectedAccountTitle || (matchedAcc ? matchedAcc.title : bankTitle);
                const accBal = matchedAcc ? parseFloat(matchedAcc.balance || 0) : parseFloat(orderPaymentAllocation.selectedAccountBalance || 0);
                badgeHtml = `<i class="fas fa-book text-primary me-1"></i> ${escapeHtml(accTitle)}: <strong>Rs. ${orderPaymentAllocation.bankAmount.toFixed(2)}</strong> <span class="badge bg-light text-dark border ms-1">Bal: Rs. ${accBal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</span>`;
            } else {
                badgeHtml = `<i class="fas fa-book text-secondary me-1"></i> Account: <strong>${cashTitle}</strong>`;
            }
        }

        $('#qbActiveAccountBadge').html(badgeHtml);
        $('#selectedPaymentAccountId').val(bankAccId);
        $('#inputCashReceived').val(combinedCashAmt.toFixed(2));
        $('#inputCardAmount').val(combinedBankAmt.toFixed(2));
        $('#inputPaymentMethod').val(orderPaymentAllocation.method);
    }

    // Modal Payment Account Selector
    window.openPaymentAccountSelectorModal = function(initialMode) {
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const isNetRefund = (rawTotal < -0.009);
        const grandTotal = isNetRefund ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const isWalkin = ($('#is_walkin').val() === '1');
        const custName = $('#walkinNameInput').val() || 'Walk-in Customer';
        const prevBal = parseFloat($('#previousBalance').val() || 0);

        $('#qbModalGrandTotalDisplay').text(grandTotal.toFixed(2));
        $('#qbModalCustName').text(custName);
        $('#qbModalCustPrevBal').text('Rs. ' + prevBal.toFixed(2));

        if (isNetRefund) {
            $('.qb-hero-lbl').html('<i class="fas fa-undo me-1 text-danger"></i> Total Net Refund to Customer');
            $('#qbModalCustKhataTarget').text(isWalkin ? '⚠️ No Ledger for Walk-in (Refund via Cash/Bank)' : (custName + ' Ledger (Credit Note)'));
            $('.qb-tender-title-wrap .qb-tender-title').eq(0).text('Cash Refund');
            $('.qb-tender-title-wrap .qb-tender-title').eq(1).text('Bank Refund');
            $('.qb-tender-title-wrap .qb-tender-title').eq(2).text('Credit to Ledger');
            $('.qb-tender-card-cash .qb-tender-field-lbl').eq(0).text('Refund from Cash:');
            $('.qb-tender-card-cash .qb-tender-field-lbl').eq(1).text('Cash Paid Out:');
            $('.qb-tender-card-bank .qb-tender-field-lbl').eq(0).text('Refund from Bank:');
            $('.qb-tender-card-bank .qb-tender-field-lbl').eq(1).text('Bank Transferred Out:');
            $('.qb-tender-card-khata .qb-tender-field-lbl').eq(1).text('Credit to Ledger:');
            $('.qb-preset-title').html('<i class="fas fa-undo text-warning me-1"></i> Refund Presets:');
            $('.qb-preset-cash').html('<i class="fas fa-money-bill-wave me-1"></i> 100% Cash Refund');
            $('.qb-preset-bank').html('<i class="fas fa-university me-1"></i> 100% Bank Refund');
            $('.qb-preset-khata').html('<i class="fas fa-book me-1"></i> 100% Ledger Credit');
            $('.qb-preset-split').html('<i class="fas fa-balance-scale me-1"></i> 50/50 Cash + Bank');
        } else {
            $('.qb-hero-lbl').html('<i class="fas fa-file-invoice-dollar me-1"></i> Net Invoice Payable');
            $('#qbModalCustKhataTarget').text(isWalkin ? '⚠️ No Ledger (Walk-in Customer)' : (custName + ' Ledger'));
            $('.qb-tender-title-wrap .qb-tender-title').eq(0).text('Cash Tender');
            $('.qb-tender-title-wrap .qb-tender-title').eq(1).text('Bank / Account');
            $('.qb-tender-title-wrap .qb-tender-title').eq(2).text('Ledger');
            $('.qb-tender-card-cash .qb-tender-field-lbl').eq(0).text('Deposit Account:');
            $('.qb-tender-card-cash .qb-tender-field-lbl').eq(1).text('Amount Received:');
            $('.qb-tender-card-bank .qb-tender-field-lbl').eq(0).text('Select Bank Account:');
            $('.qb-tender-card-bank .qb-tender-field-lbl').eq(1).text('Amount Paid:');
            $('.qb-tender-card-khata .qb-tender-field-lbl').eq(1).text('Due on Ledger:');
            $('.qb-preset-title').html('<i class="fas fa-bolt text-warning me-1"></i> Quick Presets:');
            $('.qb-preset-cash').html('<i class="fas fa-money-bill-wave me-1"></i> 100% Cash');
            $('.qb-preset-bank').html('<i class="fas fa-university me-1"></i> 100% Bank / Card');
            $('.qb-preset-khata').html('<i class="fas fa-book me-1"></i> 100% Ledger');
            $('.qb-preset-split').html('<i class="fas fa-balance-scale me-1"></i> 50/50 Cash + Bank');
        }

        // Show/Hide Khata card and preset button for walk-in customers
        if (isWalkin) {
            $('#qbKhataCardCol').hide();
            $('#qbPresetKhataBtn').hide();
            $('#qbSplitKhataInput').val('0.00');
        } else {
            $('#qbKhataCardCol').show();
            $('#qbPresetKhataBtn').show();
        }

        // Pre-select account dropdowns
        if (orderPaymentAllocation.cashAccountId) {
            $('#qbSplitCashAccountId').val(orderPaymentAllocation.cashAccountId);
        }
        if (orderPaymentAllocation.bankAccountId) {
            $('#qbSplitBankAccountId').val(orderPaymentAllocation.bankAccountId);
        }

        // Set inputs based on initialMode or current allocation
        if (initialMode === 'account') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val(grandTotal.toFixed(2));
        } else if (initialMode === 'credit') {
            if (isWalkin) {
                $('#qbSplitCashInput').val(grandTotal.toFixed(2));
                $('#qbSplitBankInput').val('0.00');
                $('#qbSplitKhataInput').val('0.00');
            } else {
                if (orderPaymentAllocation.khataAmount > 0.009 || orderPaymentAllocation.cashAmount > 0.009 || orderPaymentAllocation.bankAmount > 0.009) {
                    $('#qbSplitCashInput').val(orderPaymentAllocation.cashAmount.toFixed(2));
                    $('#qbSplitBankInput').val(orderPaymentAllocation.bankAmount.toFixed(2));
                    $('#qbSplitKhataInput').val(orderPaymentAllocation.khataAmount.toFixed(2));
                } else {
                    $('#qbSplitCashInput').val('0.00');
                    $('#qbSplitBankInput').val('0.00');
                    $('#qbSplitKhataInput').val(grandTotal.toFixed(2));
                }
            }
        } else if (initialMode === 'bank') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val(grandTotal.toFixed(2));
            $('#qbSplitKhataInput').val('0.00');
        } else if (orderPaymentAllocation.method === 'split') {
            $('#qbSplitCashInput').val(orderPaymentAllocation.cashAmount.toFixed(2));
            $('#qbSplitBankInput').val(orderPaymentAllocation.bankAmount.toFixed(2));
            $('#qbSplitKhataInput').val(orderPaymentAllocation.khataAmount.toFixed(2));
        } else if (orderPaymentAllocation.method === 'credit' || orderPaymentAllocation.method === 'account') {
            $('#qbSplitCashInput').val(orderPaymentAllocation.cashAmount.toFixed(2));
            $('#qbSplitBankInput').val(orderPaymentAllocation.bankAmount.toFixed(2));
            $('#qbSplitKhataInput').val(orderPaymentAllocation.khataAmount > 0.009 ? orderPaymentAllocation.khataAmount.toFixed(2) : grandTotal.toFixed(2));
        } else if (orderPaymentAllocation.method === 'debit' || orderPaymentAllocation.method === 'check') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val(grandTotal.toFixed(2));
            $('#qbSplitKhataInput').val('0.00');
        } else {
            // Default cash
            $('#qbSplitCashInput').val(grandTotal.toFixed(2));
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val('0.00');
        }

        renderExtraSplitRows(orderPaymentAllocation.extraSplits || []);
        reconcileModalAllocation();
        $('#modalSelectPaymentAccount').modal('show');
        setTimeout(() => {
            if (initialMode === 'credit') {
                $('#qbSplitKhataInput').focus().select();
            } else if (initialMode === 'bank') {
                $('#qbSplitBankInput').focus().select();
            } else {
                $('#qbSplitCashInput').focus().select();
            }
        }, 300);
    };

    function reconcileModalAllocation() {
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const isNetRefund = (rawTotal < -0.009);
        const totalBill = isNetRefund ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const cash = parseFloat($('#qbSplitCashInput').val()) || 0;
        const bank = parseFloat($('#qbSplitBankInput').val()) || 0;
        const khata = parseFloat($('#qbSplitKhataInput').val()) || 0;
        let extraSum = 0;
        $('#qbExtraSplitRowsContainer .qb-extra-split-amt').each(function() {
            extraSum += parseFloat($(this).val()) || 0;
        });
        const totalPaid = cash + bank + extraSum;
        const totalAllocated = totalPaid + khata;
        const diff = totalBill - totalAllocated;

        if (isNetRefund) {
            $('.qb-rec-lbl').eq(0).text('Total Net Refund');
            $('.qb-rec-lbl').eq(1).text('Cash + Bank Out');
            $('.qb-rec-lbl').eq(2).text('Credit to Ledger');
        } else {
            $('.qb-rec-lbl').eq(0).text('Total Net Bill');
            $('.qb-rec-lbl').eq(1).text('Paid Upfront');
            $('.qb-rec-lbl').eq(2).text('Due on Ledger');
        }

        $('#qbBalTotalBill').text('Rs. ' + totalBill.toFixed(2));
        $('#qbBalTotalPaid').text('Rs. ' + totalPaid.toFixed(2));
        $('#qbBalDueKhata').text('Rs. ' + khata.toFixed(2));

        const isWalkin = ($('#is_walkin').val() === '1');
        const hasKhataDue = (khata > 0.009);

        if (isWalkin && hasKhataDue) {
            $('#qbWalkinKhataWarning').removeClass('d-none');
            $('#btnApplySplitPayment').prop('disabled', true);
            $('#qbBalStatusBadge').html(`
                <span class="badge bg-danger text-white fw-bold px-2 py-1 shadow-sm" style="font-size: 11px;">
                    <i class="fas fa-times-circle me-1"></i> ${isNetRefund ? 'Walk-in cannot credit Ledger (Pay via Cash or Bank)' : 'Walk-in cannot have Ledger Due'}
                </span>
            `);
            return false;
        } else {
            $('#qbWalkinKhataWarning').addClass('d-none');
        }

        if (Math.abs(diff) < 0.01) {
            $('#btnApplySplitPayment').prop('disabled', false);
            $('#qbBalStatusBadge').html(`
                <span class="badge bg-success text-white fw-bold px-2 py-1 shadow-sm" style="font-size: 11px;">
                    <i class="fas fa-check-circle me-1"></i> Exact Match (100% Balanced ${isNetRefund ? 'Refund' : ''})
                </span>
            `);
            return true;
        } else if (diff > 0.009) {
            $('#btnApplySplitPayment').prop('disabled', false);
            let fillBtns = '';
            if (!isWalkin) {
                fillBtns += `<button type="button" class="btn btn-xs btn-outline-warning text-dark py-0 px-2 fw-bold" onclick="autoFillRemainder('khata')" title="Allocate remainder to Ledger">+ Ledger Rs. ${diff.toFixed(2)}</button>`;
            }
            fillBtns += `<button type="button" class="btn btn-xs btn-outline-success py-0 px-2 fw-bold ms-1" onclick="autoFillRemainder('cash')" title="Allocate remainder to Cash">+ Cash Rs. ${diff.toFixed(2)}</button>`;
            fillBtns += `<button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 fw-bold ms-1" onclick="autoFillRemainder('bank')" title="Allocate remainder to Bank">+ Bank Rs. ${diff.toFixed(2)}</button>`;

            $('#qbBalStatusBadge').html(`
                <div class="d-flex align-items-center flex-wrap gap-1">
                    <span class="badge bg-warning text-dark fw-bold px-2 py-1 shadow-sm" style="font-size: 11px;">
                        <i class="fas fa-exclamation-circle me-1"></i> Unallocated: Rs. ${diff.toFixed(2)}
                    </span>
                    ${fillBtns}
                </div>
            `);
            return true;
        } else {
            $('#btnApplySplitPayment').prop('disabled', false);
            const change = Math.abs(diff);
            $('#qbBalStatusBadge').html(`
                <span class="badge bg-info text-dark fw-bold px-2 py-1 shadow-sm" style="font-size: 11px;">
                    <i class="fas fa-info-circle me-1"></i> ${isNetRefund ? 'Over-allocated: Exceeds Refund by Rs. ' : 'Overpaid: Cash Change Rs. '}${change.toFixed(2)}
                </span>
            `);
            return true;
        }
    }

    // Modal Input Listeners - user types freely in any field without clobbering other fields!
    $('#qbSplitCashInput').on('input', function() {
        reconcileModalAllocation();
    });

    $('#qbSplitBankInput').on('input', function() {
        reconcileModalAllocation();
    });

    $('#qbSplitKhataInput').on('input', function() {
        reconcileModalAllocation();
    });

    $('#btnAddExtraSplitRow').on('click', function() {
        const list = Array.isArray(window.qbModalAccountsList) ? window.qbModalAccountsList : [];
        const defaultAcc = list.length ? list[0].id : '';
        const current = readExtraSplitRowsFromModal();
        current.push({ accountId: defaultAcc, amount: 0 });
        renderExtraSplitRows(current);
        const $last = $('#qbExtraSplitRowsContainer .qb-extra-split-amt').last();
        $last.focus();
        reconcileModalAllocation();
    });

    $(document).on('input change', '.qb-extra-split-amt, .qb-extra-split-acc', function() {
        reconcileModalAllocation();
    });

    $(document).on('click', '.qb-remove-extra-split', function() {
        $(this).closest('.qb-extra-split-row').remove();
        reconcileModalAllocation();
    });

    window.autoFillRemainder = function(target) {
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const totalBill = (rawTotal < -0.009) ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const cash = parseFloat($('#qbSplitCashInput').val()) || 0;
        const bank = parseFloat($('#qbSplitBankInput').val()) || 0;
        const khata = parseFloat($('#qbSplitKhataInput').val()) || 0;
        const isWalkin = ($('#is_walkin').val() === '1');

        if (target === 'khata') {
            if (isWalkin) {
                Swal.fire('Customer Required', 'Walk-in customers cannot have unpaid Ledger. Please select a registered customer first.', 'warning');
                return;
            }
            const rem = Math.max(0, totalBill - cash - bank);
            $('#qbSplitKhataInput').val(rem.toFixed(2));
        } else if (target === 'cash') {
            const rem = Math.max(0, totalBill - bank - khata);
            $('#qbSplitCashInput').val(rem.toFixed(2));
        } else if (target === 'bank') {
            const rem = Math.max(0, totalBill - cash - khata);
            $('#qbSplitBankInput').val(rem.toFixed(2));
        }
        reconcileModalAllocation();
    };

    // Quick 1-Click Presets
    $(document).on('click', '.qb-preset-btn', function() {
        const p = $(this).data('preset');
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const totalBill = (rawTotal < -0.009) ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const isWalkin = ($('#is_walkin').val() === '1');

        if (p === 'full_cash') {
            $('#qbSplitCashInput').val(totalBill.toFixed(2));
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val('0.00');
        } else if (p === 'full_bank') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val(totalBill.toFixed(2));
            $('#qbSplitKhataInput').val('0.00');
        } else if (p === 'full_khata') {
            if (isWalkin) {
                Swal.fire('Customer Required', 'Walk-in customers cannot have ledger balance. Please select a registered customer first.', 'warning');
                return;
            }
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val(totalBill.toFixed(2));
        } else if (p === 'split_cash_bank') {
            const half = (totalBill / 2).toFixed(2);
            const rem = (totalBill - parseFloat(half)).toFixed(2);
            $('#qbSplitCashInput').val(half);
            $('#qbSplitBankInput').val(rem);
            $('#qbSplitKhataInput').val('0.00');
        } else if (p === 'clear') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val('0.00');
        }
        renderExtraSplitRows([]);
        reconcileModalAllocation();
    });

    window.allocateFullTo = function(dest) {
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const totalBill = (rawTotal < -0.009) ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const isWalkin = ($('#is_walkin').val() === '1');
        if (dest === 'cash') {
            $('#qbSplitCashInput').val(totalBill.toFixed(2));
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val('0.00');
        } else if (dest === 'bank') {
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val(totalBill.toFixed(2));
            $('#qbSplitKhataInput').val('0.00');
        } else if (dest === 'khata') {
            if (isWalkin) {
                Swal.fire('Customer Required', 'Walk-in customers cannot have ledger balance. Please select a registered customer first.', 'warning');
                return;
            }
            $('#qbSplitCashInput').val('0.00');
            $('#qbSplitBankInput').val('0.00');
            $('#qbSplitKhataInput').val(totalBill.toFixed(2));
        }
        reconcileModalAllocation();
    };

    $('#btnApplySplitPayment').on('click', function() {
        const isWalkin = ($('#is_walkin').val() === '1');
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const isNetRefund = (rawTotal < -0.009);
        const cash = parseFloat($('#qbSplitCashInput').val()) || 0;
        const bank = parseFloat($('#qbSplitBankInput').val()) || 0;
        const khata = parseFloat($('#qbSplitKhataInput').val()) || 0;
        const cashAccId = $('#qbSplitCashAccountId').val();
        const bankAccId = $('#qbSplitBankAccountId').val();
        const extraSplits = readExtraSplitRowsFromModal();
        const extraSum = extraSplits.reduce((s, r) => s + (parseFloat(r.amount) || 0), 0);

        if (isWalkin && khata > 0.009) {
            Swal.fire('Customer Required', isNetRefund ? 'Walk-in customers cannot credit refund to Ledger. Please select a registered customer or refund via Cash/Bank.' : 'Walk-in customers cannot have unpaid Ledger. Please select a registered customer or pay 100% in Cash/Bank.', 'warning');
            return;
        }

        orderPaymentAllocation.cashAmount = cash;
        orderPaymentAllocation.bankAmount = bank;
        orderPaymentAllocation.khataAmount = khata;
        orderPaymentAllocation.cashAccountId = cashAccId;
        orderPaymentAllocation.bankAccountId = bankAccId;
        orderPaymentAllocation.extraSplits = extraSplits;

        if (extraSplits.length > 0) {
            orderPaymentAllocation.method = 'split';
        } else if (khata > 0.009 && (cash > 0.009 || bank > 0.009)) {
            orderPaymentAllocation.method = 'split';
        } else if (khata > 0.009) {
            orderPaymentAllocation.method = 'credit';
        } else if (bank > 0.009 && cash > 0.009) {
            orderPaymentAllocation.method = 'split';
        } else if (bank > 0.009) {
            orderPaymentAllocation.method = 'debit';
        } else {
            orderPaymentAllocation.method = 'cash';
        }

        currentActivePaymentMethod = orderPaymentAllocation.method;
        $('.qb-pay-tab').removeClass('active');
        $(`.qb-pay-tab[data-method="${currentActivePaymentMethod}"]`).addClass('active');

        syncPaymentAccounts();
        if (isNetRefund) {
            $('#qbAmountDueVal').text('Rs. ' + (cash + bank + extraSum + khata).toFixed(2));
        } else {
            $('#qbAmountDueVal').text(khata.toFixed(2));
        }

        if (typeof saveCurrentOrderState === 'function') {
            saveCurrentOrderState();
        }

        $('#modalSelectPaymentAccount').modal('hide');
    });

    // ==============================================================
    // 6. PAYMENT TABS INTERACTION
    // ==============================================================
    $(document).on('click', '.qb-pay-tab', function() {
        const m = $(this).data('method');
        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const isNetRefund = (rawTotal < -0.009);
        const grandTotal = isNetRefund ? Math.abs(rawTotal) : Math.max(0, rawTotal);
        const isWalkin = ($('#is_walkin').val() === '1');

        if (m === 'cash') {
            $('.qb-pay-tab').removeClass('active');
            $(this).addClass('active');
            currentActivePaymentMethod = 'cash';

            orderPaymentAllocation.method = 'cash';
            orderPaymentAllocation.cashAmount = grandTotal;
            orderPaymentAllocation.bankAmount = 0;
            orderPaymentAllocation.khataAmount = 0;

            if (isNetRefund) {
                $('#qbAmountDueVal').text('Rs. ' + grandTotal.toFixed(2));
            } else {
                $('#qbAmountDueVal').text('0.00');
            }
            $('#inputCashReceived').val(grandTotal.toFixed(2));
            $('#inputCardAmount').val('0.00');
            $('#inputPaymentMethod').val('cash');

            syncPaymentAccounts();
            if (typeof saveCurrentOrderState === 'function') {
                saveCurrentOrderState();
            }
            return;
        }

        if (m === 'account') {
            if (typeof window.openChartAccountPickerModal === 'function') {
                window.openChartAccountPickerModal();
            }
            return;
        }

        if (m === 'credit') {
            if (isWalkin) {
                Swal.fire({
                    title: 'Customer Required for Credit',
                    text: isNetRefund
                        ? 'Walk-in customers do not have a ledger. Please select Cash or Bank refund.'
                        : 'Credit / Ledger sale sirf registered / main customer ke liye hai. Walk-in customer ko pori payment karni hogi.',
                    icon: 'warning',
                    confirmButtonText: '<i class="fas fa-user-plus me-1"></i> Select Customer',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    $('#qbCustomerSearchInput').focus();
                });
                return;
            }

            openPaymentAccountSelectorModal('credit');
            return;
        }

        if (m === 'split') {
            openPaymentAccountSelectorModal('split');
            return;
        }

        $('.qb-pay-tab').removeClass('active');
        $(this).addClass('active');
        currentActivePaymentMethod = m;

        if (m === 'debit' || m === 'check') {
            orderPaymentAllocation.method = m;
            orderPaymentAllocation.cashAmount = 0;
            orderPaymentAllocation.bankAmount = grandTotal;
            orderPaymentAllocation.khataAmount = 0;
            orderPaymentAllocation.extraSplits = [];
        } else if (m === 'gift') {
            orderPaymentAllocation.method = 'gift';
            orderPaymentAllocation.cashAmount = 0;
            orderPaymentAllocation.bankAmount = grandTotal;
            orderPaymentAllocation.khataAmount = 0;
            orderPaymentAllocation.extraSplits = [];
        }

        if (isNetRefund) {
            $('#qbAmountDueVal').text('Rs. ' + grandTotal.toFixed(2));
        } else {
            $('#qbAmountDueVal').text('0.00');
        }
        $('#inputCashReceived').val(orderPaymentAllocation.cashAmount.toFixed(2));
        $('#inputCardAmount').val(orderPaymentAllocation.bankAmount.toFixed(2));
        $('#inputPaymentMethod').val(m);

        syncPaymentAccounts();
        if (typeof saveCurrentOrderState === 'function') {
            saveCurrentOrderState();
        }
    });

    // Chart of Accounts Picker Modal (Account button)
    window.renderChartAccountPickerRows = function(filterTerm = '') {
        const list = Array.isArray(window.qbChartAccountsList) ? window.qbChartAccountsList : [];
        const q = String(filterTerm || '').trim().toLowerCase();
        const filtered = q
            ? list.filter(a =>
                String(a.title || '').toLowerCase().includes(q) ||
                String(a.head || '').toLowerCase().includes(q) ||
                String(a.code || '').toLowerCase().includes(q)
            )
            : list;

        const $tbody = $('#qbChartAccountPickerBody');
        if (!filtered.length) {
            $tbody.html('<tr><td colspan="5" class="text-center text-muted py-4">No matching accounts found.</td></tr>');
            return;
        }

        const selectedId = String(orderPaymentAllocation.bankAccountId || '');
        let html = '';
        filtered.forEach(acc => {
            const bal = parseFloat(acc.balance || 0);
            const balFormatted = Math.abs(bal).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const balText = (bal < 0 ? '-' : '') + 'Rs. ' + balFormatted;
            const balClass = bal < 0 ? 'text-danger' : 'text-success';
            const isActive = (currentActivePaymentMethod === 'account' && String(acc.id) === selectedId);
            html += `
                <tr class="qb-chart-acc-row ${isActive ? 'table-primary' : ''}" data-acc-id="${acc.id}" style="cursor: pointer; font-size: 14px; color: #000000;">
                    <td class="fw-bold" style="color: #000000 !important; font-size: 14px !important;">${escapeHtml(acc.title)}</td>
                    <td style="font-size: 14px !important;"><span class="badge bg-light border" style="color: #000000 !important; font-size: 14px !important;">${escapeHtml(acc.head || 'Account')}</span></td>
                    <td class="font-monospace" style="color: #000000 !important; font-size: 14px !important;">${escapeHtml(acc.code || '-')}</td>
                    <td class="text-end font-monospace fw-bold ${balClass}" style="font-size: 14px !important;">${balText}</td>
                    <td class="text-center" style="font-size: 14px !important;">
                        <button type="button" class="btn btn-xs btn-primary px-2 py-0 btn-select-chart-acc" data-acc-id="${acc.id}" style="font-size: 14px !important;">
                            ${isActive ? 'Selected' : 'Select'}
                        </button>
                    </td>
                </tr>
            `;
        });
        $tbody.html(html);
    };

    window.openChartAccountPickerModal = function() {
        $('#qbChartAccountSearchInput').val('');
        window.renderChartAccountPickerRows('');
        $('#modalChartAccountPicker').modal('show');
        setTimeout(() => { $('#qbChartAccountSearchInput').focus(); }, 200);
    };

    $(document).on('input', '#qbChartAccountSearchInput', function() {
        window.renderChartAccountPickerRows($(this).val());
    });

    $(document).on('click', '.qb-chart-acc-row, .btn-select-chart-acc', function(e) {
        e.stopPropagation();
        const accId = $(this).data('acc-id');
        const acc = (window.qbChartAccountsList || []).find(a => String(a.id) === String(accId));
        if (!acc) return;

        const rawTotal = parseFloat($('#qbStatGrandTotal').text()) || 0;
        const isNetRefund = (rawTotal < -0.009);
        const grandTotal = isNetRefund ? Math.abs(rawTotal) : Math.max(0, rawTotal);

        $('.qb-pay-tab').removeClass('active');
        $('.qb-pay-tab[data-method="account"]').addClass('active');
        currentActivePaymentMethod = 'account';

        orderPaymentAllocation.method = 'account';
        orderPaymentAllocation.cashAmount = 0;
        orderPaymentAllocation.bankAmount = grandTotal;
        orderPaymentAllocation.khataAmount = 0;
        orderPaymentAllocation.bankAccountId = acc.id;
        orderPaymentAllocation.selectedAccountTitle = acc.title;
        orderPaymentAllocation.selectedAccountBalance = parseFloat(acc.balance || 0);
        orderPaymentAllocation.extraSplits = [];

        if (isNetRefund) {
            $('#qbAmountDueVal').text('Rs. ' + grandTotal.toFixed(2));
        } else {
            $('#qbAmountDueVal').text('0.00');
        }
        $('#inputCashReceived').val('0.00');
        $('#inputCardAmount').val(grandTotal.toFixed(2));
        $('#inputPaymentMethod').val('account');

        syncPaymentAccounts();
        if (typeof saveCurrentOrderState === 'function') {
            saveCurrentOrderState();
        }

        $('#modalChartAccountPicker').modal('hide');
    });

    // ==============================================================
    // 7. PRODUCT CATALOG SLIDER & CATEGORIES (IMAGE 1)
    // ==============================================================
    window.catalogCategoriesLoaded = false;
    let catalogProductsCache = [];
    let activeCatalogCategory = 'all';

    window.loadCatalogCategories = function() {
        $.ajax({
            url: '{{ route('get-categories', [], false) }}',
            type: 'GET',
            dataType: 'json',
            success: function(cats) {
                window.catalogCategoriesLoaded = true;
                let html = '<div class="qb-cat-tile all-tile active" data-cat-id="all"><span>All Items</span></div>';
                if (cats && cats.length) {
                    cats.forEach(c => {
                        html += `<div class="qb-cat-tile" data-cat-id="${c.id}" title="${c.name}"><span>${c.name}</span></div>`;
                    });
                }
                $('#qbCatTilesGrid').html(html);
            },
            error: function(xhr, status, err) {
                console.error('Failed to load categories:', status, err);
                $('#qbCatTilesGrid').html('<div class="qb-cat-tile all-tile active" data-cat-id="all"><span>All Items</span></div>');
            }
        });
    };

    window.loadCatalogProducts = function(catId) {
        activeCatalogCategory = catId || 'all';
        window.activeCatalogCategory = activeCatalogCategory;
        $('#qbCatalogProdGrid').html(`
            <div class="text-center text-muted py-5" style="grid-column: 1 / -1; font-size: 12px;">
                <i class="fas fa-spinner fa-spin me-2"></i> Loading items...
            </div>
        `);

        $.ajax({
            url: '{{ route('sale.products_by_category', [], false) }}',
            type: 'GET',
            data: { category_id: activeCatalogCategory },
            dataType: 'json',
            success: function(res) {
                window.catalogProductsLoaded = true;
                catalogProductsCache = res.products || [];
                renderCatalogProducts(catalogProductsCache);
            },
            error: function(xhr, status, err) {
                console.error('Failed to load catalog products:', status, err, xhr);
                window.catalogProductsLoaded = false;
                $('#qbCatalogProdGrid').html(`
                    <div class="text-center text-danger py-4" style="grid-column: 1 / -1; font-size: 12px;">
                        <i class="fas fa-exclamation-triangle fs-4 mb-2 d-block"></i>
                        Failed to load products.
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 d-block mx-auto" onclick="window.loadCatalogProducts('${activeCatalogCategory}')">
                            <i class="fas fa-redo me-1"></i> Retry
                        </button>
                    </div>
                `);
            }
        });
    };

    // Preload catalog categories & products in background
    setTimeout(function() {
        if (!window.catalogCategoriesLoaded) window.loadCatalogCategories();
        if (!window.catalogProductsLoaded) window.loadCatalogProducts('all');
    }, 200);

    function renderCatalogProducts(prods) {
        const $grid = $('#qbCatalogProdGrid').empty();
        $('#qbCatalogCountBadge').text(((prods ? prods.length : 0) + 1) + ' items');

        $grid.append(`
            <div class="qb-prod-card qb-miscellaneous-card" role="button" tabindex="0" aria-label="Add miscellaneous item">
                <div class="qb-prod-card-img-wrap"><i class="fas fa-box-open text-secondary" style="font-size: 26px; opacity: 0.55;"></i></div>
                <div class="qb-card-title text-center mt-2 mb-0">Miscellaneous</div>
                <div class="text-center text-muted" style="font-size: 10px;">Custom sale item</div>
            </div>
        `);

        if (!prods || !prods.length) {
            $grid.append(`
                <div class="text-center text-muted py-5" style="grid-column: 1 / -1; font-size: 12px;">
                    <i class="fas fa-box-open fs-3 mb-2 d-block text-secondary"></i>
                    No products found in this category.
                </div>
            `);
            return;
        }

        prods.forEach(p => {
            const hasVar = p.has_variants ? 1 : 0;
            const stockQty = parseFloat(p.stock || p.stock_pieces || 0);
            const isStock = stockQty > 0;
            const badgeClass = isStock ? 'in-stock' : 'out-stock';
            const badgeText = isStock ? `${stockQty} in stock` : 'Out of stock';
            const price = parseFloat(p.price || 0).toFixed(2);
            const varBadge = hasVar ? `<span class="badge" style="background:#f3e8ff; color:#714b67; border:1px solid #d8b4fe; font-size:1rem; font-weight:700;">▦ Matrix</span>` : '';
            const itemName = p.name || p.item_name || ('Item #' + p.id);
            const safeName = escapeHtml(itemName);
            const skuText = p.sku || p.item_code || ('#' + p.id);
            const safeSku = escapeHtml(skuText);
            const itemNum = (p.item_number && p.item_number !== '-' && p.item_number !== '') ? p.item_number : '';
            const skyP = (p.sky_p_code || p.p_code || (window.encodeToPCode ? window.encodeToPCode(p.sale_price_per_piece || p.price || 0) : '')).trim();
            const rotP = (p.rot_p_code || (window.encodeToPCode ? window.encodeToPCode(p.wholesale_price || 0) : '')).trim();
            const combP = window.formatCombinedPCode ? window.formatCombinedPCode(skyP, rotP) : (skyP && rotP ? `${skyP}-${rotP}` : (skyP || rotP));
            const pCodeBadge = combP ? `<span class="qb-card-pcode" title="P-Code: ${escapeHtml(combP)}">P: <strong>${escapeHtml(combP)}</strong></span>` : '';

            // Check if any variant number matched current search
            const currentQ = ($('#qbCatalogSearchInput').val() || '').toLowerCase().trim();
            let matchedVarBadge = '';
            if (currentQ && Array.isArray(p.variant_numbers)) {
                const matchedV = p.variant_numbers.find(vn => String(vn).toLowerCase().includes(currentQ));
                if (matchedV) {
                    matchedVarBadge = `<span class="badge" style="background: #1e3a8a; color: #fff; font-size: 1rem; font-weight: 700; padding: 2px 5px;" title="Matched Variant #${escapeHtml(matchedV)}">Var #${escapeHtml(matchedV)}</span>`;
                }
            }

            const imgUrl = (p.image && typeof p.image === 'string') ? escapeHtml(p.image) : '';
            const imgHtml = imgUrl
                ? `<div class="qb-prod-card-img-wrap"><img src="${imgUrl}" alt="${safeName}" loading="lazy" onerror="this.parentElement.innerHTML='<i class=\\'fas fa-box-open text-secondary\\' style=\\'font-size: 26px; opacity: 0.45;\\'></i>'"></div>`
                : `<div class="qb-prod-card-img-wrap"><i class="fas fa-box-open text-secondary" style="font-size: 26px; opacity: 0.45;"></i></div>`;

            const card = `
                <div class="qb-prod-card" data-product-id="${p.id}" data-has-variants="${hasVar}" data-json='${JSON.stringify(p).replace(/'/g, "&apos;")}'>
                    ${imgHtml}
                    <div class="qb-card-title text-center mt-2 mb-0" title="${safeName}">${safeName}</div>
                </div>
            `;
            $grid.append(card);
        });
    }

    // Price Visibility Toggle Switch Handler (Slide Switch)
    const $priceSwitch = $('#qbToggleCatalogPrice');
    const $catalogPanel = $('#qbCatalogPanel');

    function applyCatalogPriceVisibility(show) {
        if (show) {
            $catalogPanel.removeClass('hide-prices');
            $('#qbTogglePriceIcon').removeClass('fa-eye-slash text-secondary').addClass('fa-eye text-primary');
            $('#qbTogglePriceText').text('Show Prices');
            $priceSwitch.prop('checked', true);
            try { localStorage.setItem('qb_catalog_show_prices', 'true'); } catch (e) {}
        } else {
            $catalogPanel.addClass('hide-prices');
            $('#qbTogglePriceIcon').removeClass('fa-eye text-primary').addClass('fa-eye-slash text-secondary');
            $('#qbTogglePriceText').text('Prices Hidden');
            $priceSwitch.prop('checked', false);
            try { localStorage.setItem('qb_catalog_show_prices', 'false'); } catch (e) {}
        }
    }

    // Initialize state from localStorage (defaults to true)
    let savedPriceToggle = 'true';
    try { savedPriceToggle = localStorage.getItem('qb_catalog_show_prices') || 'true'; } catch (e) {}
    if (savedPriceToggle === 'false') {
        applyCatalogPriceVisibility(false);
    } else {
        applyCatalogPriceVisibility(true);
    }

    $priceSwitch.on('change', function() {
        applyCatalogPriceVisibility($(this).is(':checked'));
    });

    $('#qbTogglePriceLabel').on('click', function(e) {
        e.preventDefault();
        $priceSwitch.prop('checked', !$priceSwitch.is(':checked')).trigger('change');
    });

    // Category Tile Click Handler
    $(document).on('click', '.qb-cat-tile', function() {
        $('.qb-cat-tile').removeClass('active');
        $(this).addClass('active');
        const catId = $(this).data('cat-id');
        $('#qbCatalogSearchInput').val('');
        loadCatalogProducts(catId);
    });

    // Catalog Search Filter Handler with Variant & Server-side Support
    let qbCatalogSearchDebounce = null;
    $('#qbCatalogSearchInput').on('input', function() {
        const q = $(this).val().toLowerCase().trim();
        clearTimeout(qbCatalogSearchDebounce);

        if (!q) {
            renderCatalogProducts(catalogProductsCache);
            return;
        }

        // 1. Instant local filter against loaded cache
        const filtered = (catalogProductsCache || []).filter(p => {
            const name = (p.name || p.item_name || '').toLowerCase();
            const sku = (p.sku || p.item_code || '').toLowerCase();
            const itemNum = (p.item_number || '').toLowerCase();
            const skyP = (p.sky_p_code || p.p_code || '').toLowerCase();
            const rotP = (p.rot_p_code || '').toLowerCase();
            const combP = (window.formatCombinedPCode ? window.formatCombinedPCode(skyP, rotP) : `${skyP}-${rotP}`).toLowerCase();

            // Match base product fields
            if (name.includes(q) || sku.includes(q) || itemNum.includes(q) || skyP.includes(q) || rotP.includes(q) || combP.includes(q)) {
                return true;
            }

            // Match unique variant numbers!
            if (Array.isArray(p.variant_numbers)) {
                if (p.variant_numbers.some(vn => String(vn).toLowerCase().includes(q))) {
                    return true;
                }
            }

            // Match variant items
            if (Array.isArray(p.variant_items)) {
                if (p.variant_items.some(v => 
                    String(v.item_number || '').toLowerCase().includes(q) ||
                    String(v.serial_no || '').toLowerCase().includes(q) ||
                    String(v.color || '').toLowerCase().includes(q) ||
                    String(v.size || '').toLowerCase().includes(q)
                )) {
                    return true;
                }
            }

            // Fallback match in color JSON string
            if (p.color && typeof p.color === 'string' && p.color.toLowerCase().includes(q)) {
                return true;
            }

            return false;
        });

        // Priority sort: exact matches on variant number or item number come first
        filtered.sort((a, b) => {
            const aExactVar = Array.isArray(a.variant_numbers) && a.variant_numbers.some(vn => String(vn).toLowerCase() === q);
            const bExactVar = Array.isArray(b.variant_numbers) && b.variant_numbers.some(vn => String(vn).toLowerCase() === q);
            const aExactItem = (a.item_number || '').toLowerCase() === q;
            const bExactItem = (b.item_number || '').toLowerCase() === q;

            if ((aExactVar || aExactItem) && !(bExactVar || bExactItem)) return -1;
            if (!(aExactVar || aExactItem) && (bExactVar || bExactItem)) return 1;
            return 0;
        });

        renderCatalogProducts(filtered);

        // 2. Debounced server-side query to search across entire product database
        qbCatalogSearchDebounce = setTimeout(() => {
            const activeVal = $('#qbCatalogSearchInput').val().toLowerCase().trim();
            if (activeVal !== q) return;

            $.ajax({
                url: '{{ route('sale.products_by_category', [], false) }}',
                type: 'GET',
                data: { 
                    category_id: 'all', 
                    search: q 
                },
                dataType: 'json',
                success: function(res) {
                    if (res && res.products && $('#qbCatalogSearchInput').val().toLowerCase().trim() === q) {
                        const mergedMap = new Map();
                        // Priority to server results sorted by relevance
                        res.products.forEach(p => mergedMap.set(p.id, p));
                        filtered.forEach(p => {
                            if (!mergedMap.has(p.id)) mergedMap.set(p.id, p);
                        });
                        const merged = Array.from(mergedMap.values());
                        renderCatalogProducts(merged);
                    }
                }
            });
        }, 280);
    });

    // Catalog Product Card Click Handler
    $(document).on('click', '.qb-prod-card', function() {
        if ($(this).hasClass('qb-miscellaneous-card')) {
            addItemToGrid({
                is_manual: true,
                name: 'Miscellaneous',
                item_name: 'Miscellaneous',
                sales_desc: 'Miscellaneous',
                vendor_desc: 'Manual item',
                qty: 1,
                price: 0,
                unit: 'Pcs'
            });
            return;
        }

        const hasVariants = $(this).data('has-variants') == '1';
        const pId = $(this).data('product-id');
        const pJson = $(this).data('json');

        if (hasVariants) {
            openVariantMatrixPicker(pId, pJson);
        } else {
            // Load complete product details via ajax search and pass to pipeline
            $.ajax({
                url: '{{ route('products.ajax.search', [], false) }}',
                data: { product_id: pId, for: 'sale' },
                dataType: 'json',
                success: function(res) {
                    if (res && res.results && res.results.length) {
                        proceedToAddItem(res.results[0]);
                    } else {
                        proceedToAddItem(pJson);
                    }
                },
                error: function() {
                    proceedToAddItem(pJson);
                }
            });
        }
    });

    $(document).on('keydown', '.qb-miscellaneous-card', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
        }
    });

    // ==============================================================
    // 7b. VARIANT MATRIX PICKER MODAL (ODOO ENTERPRISE MATRIX VIEW)
    // ==============================================================
    let currentMatrixVariants = [];
    let currentMatrixProduct = null;
    let currentSelectedMatrixAttrs = {};
    let currentMatchedMatrixVariant = null;
    let currentPickerMode = 'matrix';
    let pickerPricesVisible = false;

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Mode Switcher: Matrix vs Table
    $(document).on('click', '#btnPickerModeMatrix', function() {
        currentPickerMode = 'matrix';
        $(this).addClass('active').css({ 'background': '#714b67', 'color': '#ffffff' });
        $('#btnPickerModeTable').removeClass('active').css({ 'background': 'transparent', 'color': '#64748b' });
        $('#pickerMatrixContainer').removeClass('d-none');
        $('#pickerTableContainer').addClass('d-none');
        $('#btnPickerAddMatrixVariant').removeClass('d-none');
        $('#pickerFooterKpiStrip').removeClass('d-none');
    });

    $(document).on('click', '#btnPickerModeTable', function() {
        currentPickerMode = 'table';
        $(this).addClass('active').css({ 'background': '#714b67', 'color': '#ffffff' });
        $('#btnPickerModeMatrix').removeClass('active').css({ 'background': 'transparent', 'color': '#64748b' });
        $('#pickerTableContainer').removeClass('d-none');
        $('#pickerMatrixContainer').addClass('d-none');
        $('#btnPickerAddMatrixVariant').addClass('d-none');
        $('#pickerFooterKpiStrip').addClass('d-none');
    });

    // Eye button to reveal/hide numeric prices
    $(document).on('click', '#btnTogglePickerMatrixPriceDigits', function() {
        pickerPricesVisible = !pickerPricesVisible;
        if (pickerPricesVisible) {
            $('.picker-matrix-numeric-price, .picker-matrix-numeric-divider').removeClass('d-none');
            $('#iconPickerMatrixPriceEye').removeClass('fa-eye-slash').addClass('fa-eye');
            $('#textPickerMatrixPriceToggle').text('Hide Prices');
        } else {
            $('.picker-matrix-numeric-price, .picker-matrix-numeric-divider').addClass('d-none');
            $('#iconPickerMatrixPriceEye').removeClass('fa-eye').addClass('fa-eye-slash');
            $('#textPickerMatrixPriceToggle').text('Show Prices');
        }
    });

    function openVariantMatrixPicker(productId, productBase) {
        currentMatrixProduct = null;
        currentMatrixVariants = [];
        currentSelectedMatrixAttrs = {};
        currentMatchedMatrixVariant = null;

        const prodTitle = (productBase && (productBase.name || productBase.item_name)) ? (productBase.name || productBase.item_name) : 'Select Product Variant';
        const prodSku = (productBase && (productBase.sku || productBase.item_code)) ? `#${productBase.sku || productBase.item_code}` : '';

        $('#pickerModalProductTitle').text(prodTitle);
        $('#pickerModalProductSubtitle').text(prodSku);

        $('#pickerLoadingSpinner').removeClass('d-none');
        $('#pickerMatrixContainer').addClass('d-none');
        $('#pickerTableContainer').addClass('d-none');
        $('#btnPickerAddMatrixVariant').prop('disabled', true).html('<i class="fas fa-check me-1"></i> Add Variant');
        $('#pickerSelectedVariantInfo').html('<span class="text-muted small"><i class="fas fa-info-circle me-1 text-primary"></i> Select options above to view availability</span>');
        
        const catSearchVal = ($('#qbCatalogSearchInput').val() || '').trim();
        if (catSearchVal) {
            $('#variantPickerSearchInput').val(catSearchVal);
            $('#btnPickerModeTable').trigger('click');
        } else {
            $('#variantPickerSearchInput').val('');
        }

        $('#modalVariantPicker').modal('show');

        // Fetch flattened variants and product details
        $.when(
            $.ajax({ url: '{{ route('products.ajax.search', [], false) }}', data: { product_id: productId, for: 'sale' }, dataType: 'json' }),
            $.ajax({ url: '{{ url('/productview') }}/' + productId, dataType: 'json' }).catch(function() { return null; })
        ).done(function(searchRes, prodRes) {
            $('#pickerLoadingSpinner').addClass('d-none');

            const results = (searchRes && searchRes[0] && searchRes[0].results) ? searchRes[0].results : (searchRes && searchRes.results ? searchRes.results : []);
            const fullProduct = (prodRes && prodRes[0] && prodRes[0].id) ? prodRes[0] : (productBase || {});

            currentMatrixVariants = results.filter(v => isVariantActive(v));
            currentMatrixProduct = fullProduct;

            // Normalize variants attributes
            currentMatrixVariants.forEach(v => {
                let vData = null;
                if (v.variant_data) {
                    try { vData = JSON.parse(atob(v.variant_data)); } catch(e) {
                        try { vData = typeof v.variant_data === 'object' ? v.variant_data : JSON.parse(v.variant_data); } catch(e2) {}
                    }
                }
                v._vData = vData;
                v.size = (vData && vData.size && vData.size !== '-') ? vData.size : (v.size || '-');
                v.color = (vData && vData.color && vData.color !== '-') ? vData.color : (v.color || '-');
                v.serial_no = v.serial_no || (vData && vData.serial_no) || '';
                v.location = v.location || (vData && vData.location) || '';
                v.sky_p_code = v.sky_p_code || v.p_code || (vData && (vData.sky_p_code || vData.p_code)) || '';
                v.rot_p_code = v.rot_p_code || (vData && vData.rot_p_code) || '';
                v.retail_price = v.retail_price !== undefined ? v.retail_price : (v.price || 0);
                v.wholesale_price = v.wholesale_price !== undefined ? v.wholesale_price : (vData && vData.wholesale_price ? vData.wholesale_price : 0);
                v.cost_price = v.purchase_price_per_piece !== undefined ? v.purchase_price_per_piece : (v.trade_price !== undefined ? v.trade_price : (vData && (vData.purch_price ?? vData.purchase_price) ? (vData.purch_price ?? vData.purchase_price) : 0));
                v.stock_pieces = parseFloat(v.stock_pieces !== undefined ? v.stock_pieces : (v.stock || 0));
            });

            // Render Table View (with filter if search query present)
            if (catSearchVal) {
                const qLower = catSearchVal.toLowerCase();
                const filtered = currentMatrixVariants.filter(v => {
                    const str = JSON.stringify(v).toLowerCase();
                    return str.includes(qLower);
                });
                renderVariantRows(filtered.length ? filtered : currentMatrixVariants, fullProduct);
            } else {
                renderVariantRows(currentMatrixVariants, fullProduct);
            }

            // Render Odoo Matrix View
            renderMatrixPickerView(fullProduct, currentMatrixVariants);

            if (currentPickerMode === 'matrix') {
                $('#pickerMatrixContainer').removeClass('d-none');
                $('#pickerTableContainer').addClass('d-none');
                $('#btnPickerAddMatrixVariant').removeClass('d-none');
            } else {
                $('#pickerTableContainer').removeClass('d-none');
                $('#pickerMatrixContainer').addClass('d-none');
                $('#btnPickerAddMatrixVariant').addClass('d-none');
            }
        }).fail(function() {
            $('#pickerLoadingSpinner').addClass('d-none');
            $('#pickerMatrixContainer').removeClass('d-none');
            $('#pickerMatrixAttributeGroups').html(`
                <div class="alert alert-danger py-3 text-center">
                    Failed to load product variants. Please try again.
                </div>
            `);
        });
    }

    function renderMatrixPickerView(product, variants) {
        let basePrice = product.size_mode === 'by_size' ? product.price_per_m2 : (product.sale_price_per_piece || product.sale_price_per_box || 0);
        let baseRotPrice = product.wholesale_price || 0;
        let baseCostPrice = product.size_mode === 'by_size' ? (product.purchase_price_per_m2 || product.purchase_price_per_piece || 0) : (product.purchase_price_per_piece || product.purchase_price_per_box || 0);
        let defaultSkyPCode = (window.encodeToPCode ? window.encodeToPCode(basePrice) : '') || product.p_code || '';
        let defaultRotPCode = (window.encodeToPCode ? window.encodeToPCode(baseRotPrice) : '') || product.rot_p_code || '';
        let defaultCombinedPCode = window.formatCombinedPCode
            ? window.formatCombinedPCode(defaultSkyPCode, defaultRotPCode)
            : (defaultSkyPCode && defaultRotPCode ? `${defaultSkyPCode}-${defaultRotPCode}` : (defaultSkyPCode || defaultRotPCode));
        $('#picker_matrix_item_combined_pcode').text(defaultCombinedPCode || '---');
        if ($('#picker_matrix_item_price').length) $('#picker_matrix_item_price').text('Rs. ' + parseFloat(basePrice).toFixed(2));
        if ($('#picker_matrix_item_rot_price').length) $('#picker_matrix_item_rot_price').text('Rs. ' + parseFloat(baseRotPrice).toFixed(2));
        if ($('#picker_matrix_item_cost').length) {
            $('#picker_matrix_item_cost').text('Rs. ' + (parseFloat(baseCostPrice) || 0).toFixed(2));
        }

        let totalStock = (product.warehouseStocks && Array.isArray(product.warehouseStocks))
            ? product.warehouseStocks.reduce((sum, ws) => sum + (parseFloat(ws.total_pieces) || 0), 0)
            : (parseFloat(product.stock || product.stock_pieces || 0));
        let baseUnit = product.unit ? product.unit.name : 'Units';
        $('#picker_matrix_stock_display').text(totalStock + ' ' + baseUnit);

        $('#picker_matrix_serial_badge_container').addClass('d-none');
        $('#picker_matrix_location_badge_wrap').addClass('d-none');
        $('#picker_matrix_location_text').text('---');
        $('#btnPickerAddMatrixVariant').prop('disabled', true);
        $('#pickerSelectedVariantInfo').html('<span class="text-muted small"><i class="fas fa-info-circle me-1 text-primary"></i> Select options above to view availability</span>');

        currentSelectedMatrixAttrs = {};
        currentMatchedMatrixVariant = null;

        const $attrGroups = $('#pickerMatrixAttributeGroups');
        $attrGroups.empty();

        if (!variants || variants.length === 0) {
            $attrGroups.html(`
                <div class="alert alert-light border text-center py-4">
                    <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">This product has no variants configured.</p>
                </div>
            `);
            return;
        }

        const attrMap = extractProductAttributesForPicker(product, variants);
        const attrKeys = Object.keys(attrMap);

        if (attrKeys.length === 0) {
            $attrGroups.html(`
                <div class="alert alert-light border text-center py-4">
                    <p class="text-muted mb-0">No distinct attributes found.</p>
                </div>
            `);
            return;
        }

        attrKeys.forEach((attrKey, aIdx) => {
            const values = attrMap[attrKey];
            let radioItemsHtml = '';

            values.forEach((val, vIdx) => {
                const radioId = `picker_radio_${aIdx}_${vIdx}`;
                radioItemsHtml += `
                    <label class="matrix-radio-pill" for="${radioId}">
                        <input type="radio" 
                               name="picker_attr_${aIdx}" 
                               id="${radioId}" 
                               value="${escapeHtml(val)}" 
                               data-attr="${escapeHtml(attrKey)}" 
                               class="matrix-attr-input" 
                               style="position: static !important; width: 16px; height: 16px; accent-color: #2563eb; cursor: pointer; margin: 0; vertical-align: middle;">
                        <span class="matrix-attr-val" style="font-size: 13px; color: #1e293b; font-weight: 600; margin-left: 7px; user-select: none;">
                            ${escapeHtml(val)}
                        </span>
                    </label>
                `;
            });

            const groupHtml = `
                <div class="matrix-attr-row mb-2" data-attr="${escapeHtml(attrKey)}">
                    <div class="fw-bold text-dark mb-1" style="font-size: 13px; letter-spacing: -0.2px;">
                        ${escapeHtml(attrKey)}
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 matrix-values-wrap">
                        ${radioItemsHtml}
                    </div>
                </div>
            `;
            $attrGroups.append(groupHtml);
        });

        // Pill change event handler
        $attrGroups.find('.matrix-attr-input').on('change', function() {
            const changedAttr = $(this).data('attr');
            const changedVal = $(this).val();
            currentSelectedMatrixAttrs[changedAttr] = changedVal;

            $(this).closest('.matrix-attr-row').find('.matrix-radio-pill').removeClass('selected-pill');
            $(this).closest('.matrix-radio-pill').addClass('selected-pill');

            updateMatrixPickerCombinations(product, variants, attrKeys);
        });

        // Apply initial disabled states for universally disabled/excluded attribute values
        updateMatrixPickerCombinations(product, variants, attrKeys);
    }

    function extractProductAttributesForPicker(product, variants) {
        let attrMap = {};
        const activeVariants = variants.filter(v => isVariantActive(v));

        // 1. Prefer structured attributes_data from product (or first variant)
        let rawAttrData = (product && product.attributes_data) || (activeVariants[0] && activeVariants[0].attributes_data) || null;
        if (typeof rawAttrData === 'string') {
            try { rawAttrData = JSON.parse(rawAttrData); } catch (e) { rawAttrData = null; }
        }

        if (Array.isArray(rawAttrData) && rawAttrData.length > 0) {
            const attrDefs = rawAttrData
                .map(a => ({
                    name: String(a.name || a.attribute_name || a.label || '').trim(),
                    values: Array.isArray(a.values) ? a.values.map(val => String(val).trim()).filter(Boolean) : []
                }))
                .filter(a => a.name !== '' && a.values.length > 0);

            if (attrDefs.length > 0) {
                activeVariants.forEach(v => {
                    v._attrs = {};
                    const vAttrsObj = (v.attributes && typeof v.attributes === 'object') ? v.attributes
                        : (v._vData && v._vData.attributes && typeof v._vData.attributes === 'object') ? v._vData.attributes
                        : (v._vData && v._vData.attribute_values && typeof v._vData.attribute_values === 'object') ? v._vData.attribute_values
                        : null;

                    let vName = v.variant_name || (v._vData && v._vData.name) || v.name || '';
                    let match = vName.match(/\((.*?)\)/);
                    let nameTokens = (match && match[1]) ? match[1].split(/\s+\/\s+/).map(s => s.trim()).filter(Boolean) : [];
                    let vColor = (v.color && v.color !== '-') ? String(v.color).trim() : '';
                    let vSize = (v.size && v.size !== '-') ? String(v.size).trim() : '';
                    let skuStr = String(v.sku || (v._vData && v._vData.sku) || '').trim();
                    let skuCompact = skuStr.includes('-') ? skuStr.substring(skuStr.lastIndexOf('-') + 1) : skuStr;

                    attrDefs.forEach((def, idx) => {
                        let resolvedVal = '';
                        if (vAttrsObj && vAttrsObj[def.name] !== undefined && vAttrsObj[def.name] !== '') {
                            resolvedVal = String(vAttrsObj[def.name]).trim();
                        } else {
                            // Match against nameTokens, vColor, or vSize
                            const candidates = [...nameTokens, vColor, vSize].filter(Boolean);
                            const matched = candidates.find(c => def.values.includes(c));
                            if (matched) {
                                resolvedVal = matched;
                            } else if (skuCompact) {
                                const skuMatched = def.values.find(val => {
                                    const compactVal = val.replace(/\s+/g, '');
                                    return compactVal && skuCompact.split('/').some(seg => seg === compactVal);
                                });
                                if (skuMatched) resolvedVal = skuMatched;
                            }
                            if (!resolvedVal && nameTokens[idx]) {
                                resolvedVal = nameTokens[idx];
                            }
                        }
                        if (resolvedVal) {
                            v._attrs[def.name] = resolvedVal;
                            if (!attrMap[def.name]) attrMap[def.name] = [];
                            if (!attrMap[def.name].includes(resolvedVal)) attrMap[def.name].push(resolvedVal);
                        }
                    });
                });

                // Preserve original order from attributes_data
                attrDefs.forEach(def => {
                    if (attrMap[def.name] && attrMap[def.name].length > 0) {
                        const ordered = def.values.filter(val => attrMap[def.name].includes(val));
                        const extras = attrMap[def.name].filter(val => !ordered.includes(val));
                        attrMap[def.name] = [...ordered, ...extras];
                    }
                });

                if (Object.keys(attrMap).length > 0) {
                    return attrMap;
                }
            }
        }

        // 2. Fallback: extract from variant name pattern "(Val1 / Val2)"
        let nameParts = [];
        let hasNamePattern = false;

        activeVariants.forEach(v => {
            let vName = v.variant_name || (v._vData && v._vData.name) || v.name || '';
            let match = vName.match(/\((.*?)\)/);
            if (match && match[1]) {
                let parts = match[1].split(/\s+\/\s+/).map(s => s.trim()).filter(Boolean);
                if (parts.length >= 2) {
                    hasNamePattern = true;
                    nameParts.push(parts);
                }
            }
        });

        if (hasNamePattern && nameParts.length === activeVariants.length) {
            let numParts = nameParts[0].length;
            let partDefs = [];

            for (let i = 0; i < numParts; i++) {
                let distinctVals = [...new Set(nameParts.map(p => p[i]))];
                let isFractionOrMeasurement = distinctVals.some(v => v.includes('/') || /\d+["']|\d+mm|\d+cm/i.test(v));
                let isAllNumbers = distinctVals.every(v => /^\d+(\.\d+)?$/.test(v));
                let matchesSize = variants.every((v, idx) => (v.size && v.size !== '-' && v.size === nameParts[idx][i]));
                let matchesColor = variants.every((v, idx) => (v.color && v.color !== '-' && v.color === nameParts[idx][i]));

                partDefs.push({
                    partIndex: i,
                    distinctVals: distinctVals,
                    isFractionOrMeasurement: isFractionOrMeasurement,
                    isAllNumbers: isAllNumbers,
                    matchesSize: matchesSize,
                    matchesColor: matchesColor,
                    count: distinctVals.length
                });
            }

            let pNameLower = (product.item_name || '').toLowerCase();
            let isScrewOrFastener = pNameLower.includes('screw') || pNameLower.includes('bolt') || pNameLower.includes('nut') || pNameLower.includes('nail');

            partDefs.forEach((pd, i) => {
                let label = '';
                if (pd.matchesSize || pd.isFractionOrMeasurement) {
                    label = isScrewOrFastener ? 'Length' : 'Size';
                } else if (pd.matchesColor || (isScrewOrFastener && pd.isAllNumbers)) {
                    label = isScrewOrFastener ? 'Gauge' : 'Color';
                } else {
                    label = `Option ${i + 1}`;
                }

                let finalLabel = label;
                let counter = 2;
                while (partDefs.some((other, oIdx) => oIdx < i && other.label === finalLabel)) {
                    finalLabel = `${label} ${counter++}`;
                }
                pd.label = finalLabel;
            });

            let varyingCount = partDefs.filter(p => p.count > 1).length;
            let activeDefs = varyingCount > 0 ? partDefs.filter(p => p.count > 1) : partDefs;

            activeDefs.sort((a, b) => {
                if (a.label === 'Gauge' && b.label === 'Length') return -1;
                if (a.label === 'Length' && b.label === 'Gauge') return 1;
                return 0;
            });

            activeDefs.forEach(pd => {
                attrMap[pd.label] = pd.distinctVals;
            });

            variants.forEach((v, vIdx) => {
                v._attrs = {};
                partDefs.forEach(pd => {
                    v._attrs[pd.label] = nameParts[vIdx][pd.partIndex];
                });
            });
        } else {
            let sizes = [...new Set(variants.map(v => v.size || v.variant_size).filter(s => s && s !== '-'))];
            let colors = [...new Set(variants.map(v => v.color || v.variant_color).filter(c => c && c !== '-'))];

            let pNameLower = (product.item_name || '').toLowerCase();
            let isScrewOrFastener = pNameLower.includes('screw') || pNameLower.includes('bolt') || pNameLower.includes('nut') || pNameLower.includes('nail');
            let sizeLabel = isScrewOrFastener ? 'Length' : 'Size';
            let colorLabel = isScrewOrFastener ? 'Gauge' : 'Color';

            if (colors.length > 0) attrMap[colorLabel] = colors;
            if (sizes.length > 0) attrMap[sizeLabel] = sizes;

            variants.filter(v => isVariantActive(v)).forEach(v => {
                v._attrs = {};
                if (colors.length > 0) v._attrs[colorLabel] = v.color || v.variant_color || '-';
                if (sizes.length > 0) v._attrs[sizeLabel] = v.size || v.variant_size || '-';
            });
        }

        return attrMap;
    }

    function updateMatrixPickerCombinations(product, variants, attrKeys) {
        attrKeys.forEach((attrKey) => {
            const $row = $(`.matrix-attr-row[data-attr="${attrKey}"]`);
            $row.find('.matrix-attr-input').each(function() {
                const $radio = $(this);
                const val = $radio.val();
                const $pill = $radio.closest('.matrix-radio-pill');

                const testAttrs = Object.assign({}, currentSelectedMatrixAttrs);
                testAttrs[attrKey] = val;

                const hasValidVariant = variants.some(v => {
                    return isVariantActive(v) && Object.entries(testAttrs).every(([k, vVal]) => {
                        return !vVal || v._attrs[k] === vVal;
                    });
                });

                if (hasValidVariant) {
                    $radio.prop('disabled', false);
                    $pill.removeClass('disabled-pill');
                } else {
                    $radio.prop('disabled', true);
                    if ($radio.is(':checked')) {
                        $radio.prop('checked', false);
                        delete currentSelectedMatrixAttrs[attrKey];
                        $pill.removeClass('selected-pill');
                    }
                    $pill.addClass('disabled-pill');
                }
            });
        });

        const allSelected = attrKeys.every(k => !!currentSelectedMatrixAttrs[k]);

        if (allSelected) {
            const matched = variants.find(v => {
                return attrKeys.every(k => v._attrs[k] === currentSelectedMatrixAttrs[k]);
            });

            if (matched && !isVariantActive(matched)) {
                currentMatchedMatrixVariant = null;
                $('#pickerSelectedVariantInfo').html('<span class="text-danger small"><i class="fas fa-ban me-1"></i> This variant is disabled</span>');
                $('#btnPickerAddMatrixVariant').prop('disabled', true).html('<i class="fas fa-ban me-1"></i> Disabled');
            } else if (matched) {
                currentMatchedMatrixVariant = matched;

                const salePrice = matched.retail_price !== undefined ? matched.retail_price : (matched.price !== undefined ? matched.price : (product.sale_price_per_piece || 0));
                const rotPrice = matched.wholesale_price !== undefined ? matched.wholesale_price : (product.wholesale_price || 0);
                const costPrice = matched.cost_price !== undefined ? matched.cost_price : (matched.purchase_price_per_piece ?? matched.trade_price ?? (product.purchase_price_per_piece || 0));

                if ($('#picker_matrix_item_price').length) $('#picker_matrix_item_price').text('Rs. ' + parseFloat(salePrice).toFixed(2));
                if ($('#picker_matrix_item_rot_price').length) $('#picker_matrix_item_rot_price').text('Rs. ' + parseFloat(rotPrice).toFixed(2));
                if ($('#picker_matrix_item_cost').length) {
                    $('#picker_matrix_item_cost').text('Rs. ' + (parseFloat(costPrice) || 0).toFixed(2));
                }

                const vSkyPCode = matched.sky_p_code || matched.p_code || (window.encodeToPCode ? window.encodeToPCode(salePrice) : '');
                const vRotPCode = matched.rot_p_code || (window.encodeToPCode ? window.encodeToPCode(rotPrice) : '');
                const vCombinedPCode = window.formatCombinedPCode
                    ? window.formatCombinedPCode(vSkyPCode, vRotPCode)
                    : (vSkyPCode && vRotPCode ? `${vSkyPCode}-${vRotPCode}` : (vSkyPCode || vRotPCode));
                $('#picker_matrix_item_combined_pcode').text(vCombinedPCode || '---');

                const stockQty = matched.stock_pieces !== undefined ? matched.stock_pieces : (matched.stock || 0);
                const unit = matched.unit || product.unit?.name || 'Units';
                $('#picker_matrix_stock_display').text(`${stockQty} ${unit}`);

                const vSerial = matched.serial_no ? matched.serial_no.trim() : '';
                const vLocation = matched.location ? matched.location.trim() : '';

                if (vSerial || vLocation) {
                    if (vSerial) {
                        $('#picker_matrix_serial_badge').text(vSerial).removeClass('d-none');
                    } else {
                        $('#picker_matrix_serial_badge').addClass('d-none');
                    }

                    if (vLocation) {
                        $('#picker_matrix_location_text').text(vLocation);
                        $('#picker_matrix_location_badge_wrap').removeClass('d-none');
                    } else {
                        $('#picker_matrix_location_badge_wrap').addClass('d-none');
                        $('#picker_matrix_location_text').text('---');
                    }
                    $('#picker_matrix_serial_badge_container').removeClass('d-none');
                } else {
                    $('#picker_matrix_serial_badge_container').addClass('d-none');
                    $('#picker_matrix_location_badge_wrap').addClass('d-none');
                    $('#picker_matrix_location_text').text('---');
                }

                const vImgRaw = (matched.image || product.image || '').trim();
                const $imgWrap = $('#pickerMatrixVariantImageWrap');
                if ($imgWrap.length) {
                    if (vImgRaw) {
                        const vImgSrc = (vImgRaw.startsWith('http') || vImgRaw.startsWith('/')) ? vImgRaw : (`/uploads/products/${vImgRaw}`);
                        $imgWrap.html(`<img src="${escapeHtml(vImgSrc)}" alt="Variant" style="width: 100px; height: 100px; object-fit: cover;">`);
                    } else {
                        $imgWrap.html('<i class="fas fa-image" style="font-size: 24px; opacity: 0.4;"></i><span style="font-size: 10px; margin-top: 4px;">No Image</span>');
                    }
                }

                $('#pickerSelectedVariantInfo').html(`
                    <span class="badge font-monospace" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 11px; padding: 3px 8px; border-radius: 4px; display: inline-flex; align-items: center;">
                        <i class="fas fa-check-circle" style="margin-right: 4px;"></i> Ready
                    </span>
                    <strong class="text-dark text-capitalize font-monospace" style="font-size: 12px; margin-left: 4px;">${escapeHtml(matched.name || product.item_name)}</strong>
                    ${vSerial ? `<span class="badge font-monospace" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; padding: 3px 7px; border-radius: 4px; margin-left: 4px;">[${escapeHtml(vSerial)}]</span>` : ''}
                    ${vLocation ? `<span class="badge font-monospace" style="background: #f8fafc; color: #334155; border: 1px solid #e2e8f0; font-size: 11px; padding: 3px 7px; border-radius: 4px; margin-left: 4px;"><i class="fas fa-map-marker-alt text-danger" style="margin-right: 4px;"></i>${escapeHtml(vLocation)}</span>` : ''}
                    <span class="badge font-monospace d-none" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 11px; padding: 3px 7px; border-radius: 4px; margin-left: 4px;">Sky: ${escapeHtml(vSkyPCode)}</span>
                    <span class="badge font-monospace d-none" style="background: #f0fdf4; color: #065f46; border: 1px solid #bbf7d0; font-size: 11px; padding: 3px 7px; border-radius: 4px; margin-left: 4px;">Rot: ${escapeHtml(vRotPCode)}</span>
                    <span class="text-muted small" style="margin-left: 6px;">(Stock: <strong>${stockQty}</strong> ${unit})</span>
                `);

                $('#btnPickerAddMatrixVariant').prop('disabled', false).html('<i class="fas fa-check me-1"></i> Add Variant');
            } else {
                currentMatchedMatrixVariant = null;
                $('#pickerSelectedVariantInfo').html('<span class="text-warning small"><i class="fas fa-exclamation-triangle me-1"></i> Combination not available in stock</span>');
                $('#btnPickerAddMatrixVariant').prop('disabled', true).html('<i class="fas fa-check me-1"></i> Add Variant');
            }
        } else {
            currentMatchedMatrixVariant = null;
            $('#pickerSelectedVariantInfo').html('<span class="text-muted small"><i class="fas fa-info-circle me-1 text-primary"></i> Select options above to view availability</span>');
            $('#btnPickerAddMatrixVariant').prop('disabled', true).html('<i class="fas fa-check me-1"></i> Add Variant');
        }
    }

    // Add variant button from Matrix view
    $(document).on('click', '#btnPickerAddMatrixVariant', function() {
        if (currentMatchedMatrixVariant) {
            $('#modalVariantPicker').modal('hide');
            proceedToAddItem(currentMatchedMatrixVariant);
        }
    });

    // Explicit Close Handlers for Variant Picker Modal (Header X & Footer Close)
    $(document).on('click', '#btnPickerModalCloseHeader, #btnPickerModalCloseFooter', function(e) {
        e.preventDefault();
        $('#modalVariantPicker').modal('hide');
    });

    function renderVariantRows(variants, productBase) {
        const $tbody = $('#variantPickerTableBody').empty();
        if (!variants || !variants.length) {
            $tbody.html(`
                <tr><td colspan="9" class="text-center py-4 text-muted">No variants available for this item.</td></tr>
            `);
            return;
        }

        variants.filter(v => isVariantActive(v)).forEach(v => {
            let vData = null;
            if (v.variant_data) {
                try {
                    vData = JSON.parse(atob(v.variant_data));
                } catch(e) {
                    try { vData = typeof v.variant_data === 'object' ? v.variant_data : JSON.parse(v.variant_data); } catch(e2) {}
                }
            }

            const itemNum = v.item_number || (vData && vData.item_number) || '';
            const size = (vData && vData.size) ? vData.size : (v.size || '-');
            const color = (vData && vData.color) ? vData.color : (v.color || '-');
            const serialNo = v.serial_no || (vData && vData.serial_no) || '-';
            const stockPieces = parseFloat(v.stock_pieces !== undefined ? v.stock_pieces : (v.stock || 0));
            const skyP = v.sky_p_code || v.p_code || (vData && (vData.sky_p_code || vData.p_code)) || '';
            const rotP = v.rot_p_code || (vData && vData.rot_p_code) || '';
            const combP = window.formatCombinedPCode ? window.formatCombinedPCode(skyP, rotP) : (skyP && rotP ? `${skyP}-${rotP}` : (skyP || rotP));
            const pCode = combP || '-';
            const price = parseFloat(v.retail_price !== undefined ? v.retail_price : (v.price || 0)).toFixed(2);
            const isStock = stockPieces > 0;
            const isActive = isVariantActive(v);

            const tr = `
                <tr class="${!isActive ? 'table-secondary' : ''}" ${!isActive ? 'style="opacity: 0.52;"' : ''}>
                    <td class="text-center font-monospace">${itemNum ? `<span class="badge" style="background:#1e3a8a; color:#fff; font-family:monospace; font-size:11px; padding:2px 6px;">#${escapeHtml(itemNum)}</span>` : '<span class="text-muted">-</span>'}</td>
                    <td class="text-center font-monospace">${escapeHtml(serialNo)}</td>
                    <td>
                        <strong>${escapeHtml(v.variant_name || v.name || (productBase ? productBase.item_name || productBase.name : 'Variant'))}</strong>
                        ${!isActive ? '<span class="badge bg-danger ms-1" style="font-size:9px;">Disabled</span>' : ''}
                    </td>
                    <td class="text-center">${escapeHtml(size)}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">${escapeHtml(color)}</span></td>
                    <td class="text-center">
                        <span class="badge ${isStock ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'}">
                            ${stockPieces}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle font-monospace" title="P-Code: ${escapeHtml(pCode)}">${escapeHtml(pCode)}</span>
                    </td>
                    <td class="text-end fw-bold text-dark">Rs. ${price}</td>
                    <td class="text-center">
                        ${isActive
                            ? `<button type="button" class="btn btn-sm btn-primary fw-bold px-2 py-1 btn-select-matrix-variant" data-variant='${JSON.stringify(v).replace(/'/g, "&apos;")}'><i class="fas fa-check me-1"></i> Select</button>`
                            : `<button type="button" class="btn btn-sm btn-secondary fw-bold px-2 py-1" disabled title="This variant is disabled"><i class="fas fa-ban me-1"></i> Disabled</button>`
                        }
                    </td>
                </tr>
            `;
            $tbody.append(tr);
        });
    }

    // Variant Filter Search
    $('#variantPickerSearchInput').on('input', function() {
        const q = $(this).val().toLowerCase().trim();
        if (!q) {
            renderVariantRows(currentMatrixVariants);
            return;
        }
        const filtered = currentMatrixVariants.filter(v => {
            const str = JSON.stringify(v).toLowerCase();
            return str.includes(q);
        });
        renderVariantRows(filtered);
    });

    // Variant Selection Trigger (from Table View)
    $(document).on('click', '.btn-select-matrix-variant', function() {
        const v = $(this).data('variant');
        $('#modalVariantPicker').modal('hide');
        proceedToAddItem(v);
    });

    // ==============================================================
    // 7c. ITEM ADDITION PIPELINE: ZERO PRICE (IMAGE 2) & QTY CHECK (IMAGE 3)
    // ==============================================================
    let pendingSaleItem = null;
    let userDontAskZeroPrice = false;
    let userDontWarnInsufficientQty = false;

    function extractItemMetadata(rawItem) {
        let vData = null;
        if (rawItem.variant_data) {
            try {
                vData = JSON.parse(atob(rawItem.variant_data));
            } catch(e) {
                try { vData = typeof rawItem.variant_data === 'object' ? rawItem.variant_data : JSON.parse(rawItem.variant_data); } catch(e2) {}
            }
        }
        if (rawItem.colorJson && !vData) {
            try { vData = typeof rawItem.colorJson === 'object' ? rawItem.colorJson : JSON.parse(rawItem.colorJson); } catch(e) {}
        }

        const parsed = (typeof window.parseItemDetailsClean === 'function') ? window.parseItemDetailsClean(rawItem) : {
            itemName: rawItem.name || rawItem.item_name || rawItem.text || 'Item',
            attribute: rawItem.attribute || rawItem.color || (vData && vData.color) || '-',
            size: rawItem.size || (vData && vData.size) || '-',
            salesDesc: rawItem.sales_desc || (vData && vData.sales_desc) || (rawItem.name || 'Item')
        };

        const itemName = parsed.itemName;
        const salesDesc = parsed.salesDesc;
        const dept = rawItem.dept || rawItem.category || (vData && vData.dept) || 'General';
        const vendor = rawItem.vendor_desc || rawItem.brand || (vData && vData.vendor) || 'Khunty';
        const attr = parsed.attribute;
        const size = parsed.size;
        const unit = rawItem.unit_name || rawItem.unit || (vData && vData.unit) || 'Pcs';
        const price = parseFloat(rawItem.price !== undefined ? rawItem.price : (rawItem.retail_price !== undefined ? rawItem.retail_price : (rawItem.sale_price_per_piece || 0)));
        const rootPrice = parseFloat(rawItem.wholesale_price !== undefined ? rawItem.wholesale_price : (rawItem.rot_price !== undefined ? rawItem.rot_price : ((vData && (vData.wholesale_price !== undefined ? vData.wholesale_price : vData.rot_price)) || 0)));
        const stock = parseFloat(rawItem.stock_pieces !== undefined ? rawItem.stock_pieces : (rawItem.stock || 0));
        let pCode = rawItem.sky_p_code || rawItem.p_code || (vData && (vData.sky_p_code || vData.p_code)) || '';
        if (!pCode && price > 0 && typeof window.encodeToPCode === 'function') {
            pCode = window.encodeToPCode(price);
        }

        let rotCode = rawItem.rot_p_code || (vData && vData.rot_p_code) || '';
        if (!rotCode && rootPrice > 0 && typeof window.encodeToPCode === 'function') {
            rotCode = window.encodeToPCode(rootPrice);
        }

        let pId = rawItem.product_id;
        if (!pId && rawItem.id) {
            if (typeof rawItem.id === 'string' && rawItem.id.indexOf('|') !== -1) {
                pId = parseInt(rawItem.id.split('|')[0], 10);
            } else if (!isNaN(parseInt(rawItem.id, 10))) {
                pId = parseInt(rawItem.id, 10);
            }
        }

        let uomUnits = rawItem.uom_units || (vData && vData.uom_units) || [];
        let uomSellUnit = rawItem.uom_sell_unit || (vData && vData.uom_sell_unit) || '';
        let baseUnitName = rawItem.base_unit_name || unit;
        let selectedUnit = baseUnitName;
        let uomRatio = 1;

        if (Array.isArray(uomUnits) && uomUnits.length > 0) {
            let defaultUnit = null;
            if (uomSellUnit) {
                defaultUnit = uomUnits.find(u => u.name && u.name.toLowerCase() === uomSellUnit.toLowerCase());
            }
            if (!defaultUnit) {
                defaultUnit = uomUnits.find(u => parseFloat(u.ratio) === 1) || uomUnits[0];
            }
            if (defaultUnit) {
                selectedUnit = defaultUnit.name;
                uomRatio = parseFloat(defaultUnit.ratio) || 1;
            }
        }

        let itemImg = rawItem.image || rawItem.image_url || (rawItem.raw && (rawItem.raw.image || rawItem.raw.image_url)) || '';
        if (itemImg && typeof itemImg === 'string' && !itemImg.startsWith('http') && !itemImg.startsWith('/') && !itemImg.startsWith('data:')) {
            itemImg = '/uploads/products/' + itemImg;
        }
        if (!itemImg && pId && window.productImageCache && window.productImageCache[pId]) {
            itemImg = window.productImageCache[pId];
        }
        if (pId && itemImg) {
            window.productImageCache = window.productImageCache || {};
            window.productImageCache[pId] = itemImg;
        }

        return {
            raw: rawItem,
            productId: pId || null,
            image: itemImg,
            sku: rawItem.sku || rawItem.item_code || rawItem.serial_no || '',
            name: itemName,
            salesDesc: salesDesc,
            dept: dept,
            vendor: vendor,
            attribute: attr,
            size: size,
            unit: selectedUnit,
            price: price,
            basePrice: price,
            rootPrice: rootPrice,
            baseRootPrice: rootPrice,
            baseUnitName: baseUnitName,
            stock: stock,
            pCode: pCode,
            rotCode: rotCode,
            variantData: vData || rawItem.variantData || null,
            qty: parseFloat(rawItem.qty || 1),
            uomUnits: uomUnits,
            uomSellUnit: uomSellUnit,
            uomName: selectedUnit,
            uomRatio: uomRatio
        };
    }

    window.proceedToAddItem = function(item) {
        if (!item) return;
        if (!isVariantActive(item)) {
            Swal.fire('Variant Disabled', 'This variant is disabled and cannot be added to a sale.', 'warning');
            return;
        }
        const meta = extractItemMetadata(item);
        pendingSaleItem = meta;

        // Step 0: Unit of Measurement Check (ERP QuickBooks / Odoo POS style)
        // If product has more than 1 unit of measurement configured, show UOM modal first!
        if (Array.isArray(meta.uomUnits) && meta.uomUnits.length > 1) {
            showChooseUomModal(meta);
        } else {
            // Only 1 unit exists -> proceed directly to Step 1: Price Entry Modal
            showZeroPriceModal(meta);
        }
    };

    function showZeroPriceModal(meta) {
        const rootPrice = parseFloat(meta.rootPrice) || 0;

        $('#zpModalTitle').text('Item Price');
        // Hide Image 3 price line completely as requested
        $('#zpPriceTitle').text('');
        $('#zpPriceTitleRow').hide();
        $('#zpDescText').text('Enter the price to be charged on the document.');

        // Empty field & cursor as requested ("new price ke field empty rakho cursor field ma ho. or price show nai ho.")
        $('#zpNewPriceInput').val('');
        $('#zpNewPriceInput').attr('placeholder', (meta.price > 0 ? meta.price.toFixed(2) : '0.00'));
        $('#chkUpdateSalePrice').prop('checked', false);

        $('#zpItemName').text(meta.name + (Math.abs((parseFloat(meta.uomRatio) || 1) - 1) > 0.0001 ? ' (' + meta.uomName + ')' : ''));
        $('#zpSalesDesc').text(meta.salesDesc || '-');
        $('#zpDept').text(meta.dept || '-');
        $('#zpVendor').text(meta.vendor || '-');
        $('#zpAttribute').text(meta.attribute || '-');
        $('#zpSize').text(meta.size || '-');
        if (Math.abs((parseFloat(meta.uomRatio) || 1) - 1) > 0.0001) {
            $('#zpUnit').html('<strong>' + escapeHtml(meta.unit) + '</strong> <span class="badge bg-primary text-white ms-1" style="font-size:10px;">1 ' + escapeHtml(meta.unit) + ' = ' + meta.uomRatio + ' Base</span>');
        } else {
            $('#zpUnit').text(meta.unit || '-');
        }
        // P-Code in Image 2 box table: Show Combined, Sky and Root P-Codes
        const zpComb = window.formatCombinedPCode ? window.formatCombinedPCode(meta.pCode, meta.rotCode) : (meta.pCode && meta.rotCode ? `${meta.pCode}-${meta.rotCode}` : (meta.pCode || meta.rotCode));
        $('#zpCombinedVal').text(zpComb || '-');
        $('#zpSkyVal').text(meta.pCode || '-');
        $('#zpRotVal').text(meta.rotCode || '-');

        // Root Price & ROT Code Info hidden from modal as requested
        $('#zpRootPriceInfo').hide();

        checkZpPriceBelowRootWarning();

        $('#modalZeroPriceItem').modal('show');
        $('#modalZeroPriceItem').one('shown.bs.modal', function() {
            $('#zpNewPriceInput').focus();
        });
        setTimeout(() => {
            $('#zpNewPriceInput').focus();
        }, 320);
    }

    function checkZpPriceBelowRootWarning() {
        if (!pendingSaleItem) return;
        const valStr = $('#zpNewPriceInput').val();
        if (!valStr || valStr.trim() === '') {
            $('#zpPriceBelowRootWarning').addClass('d-none');
            return;
        }
        const p = parseFloat(valStr);
        const root = pendingSaleItem.rootPrice || 0;
        if (!isNaN(p) && root > 0 && p < root) {
            $('#zpWarnEnteredPrice').text('Rs. ' + p.toFixed(2));
            $('#zpPriceBelowRootWarning').removeClass('d-none');
        } else {
            $('#zpPriceBelowRootWarning').addClass('d-none');
        }
    }

    $('#zpNewPriceInput').on('input change', function() {
        checkZpPriceBelowRootWarning();
    });

    $('#zpNewPriceInput').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#btnZPContinue').click();
        }
    });

    $('#btnZPContinue').on('click', function() {
        if (!pendingSaleItem) return;
        const inputVal = $('#zpNewPriceInput').val();
        const newPrice = parseFloat(inputVal);

        if (inputVal === '' || isNaN(newPrice) || newPrice < 0) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Price Required',
                    text: 'Please enter a valid price before continuing.',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                alert('Please enter a valid price.');
            }
            $('#zpNewPriceInput').focus();
            return;
        }

        pendingSaleItem.price = newPrice;
        pendingSaleItem.raw.price = newPrice;
        pendingSaleItem.raw.retail_price = newPrice;

        const shouldUpdateInventory = $('#chkUpdateSalePrice').is(':checked');
        pendingSaleItem.raw.update_sale_price = shouldUpdateInventory;

        const rootPrice = pendingSaleItem.rootPrice || 0;
        const selectedUomName = String(pendingSaleItem.uomName || pendingSaleItem.unit || '').trim();
        const selectedUomRatio = Math.max(0.0001, parseFloat(pendingSaleItem.uomRatio || 1) || 1);

        // Enforce Root Price boundary when updating regular sale price in inventory (even for Admin)
        if (shouldUpdateInventory && rootPrice > 0 && newPrice < rootPrice) {
            const msg = `Cannot update inventory regular sale price below Root Price (Rs. ${rootPrice.toFixed(2)}). Uncheck "Update my Regular Sales Price in inventory" for a one-time sale below Root Price.`;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Below Root Price',
                    text: msg
                });
            } else {
                alert(msg);
            }
            return;
        }

        function finalizeItemPriceAndProceed() {
            if (!shouldUpdateInventory) {
                transitionToQtyModal(pendingSaleItem);
                return;
            }

            const rawId = String(pendingSaleItem.productId || pendingSaleItem.raw?.product_id || pendingSaleItem.id || '');
            const numericProductId = parseInt(rawId.includes('|') ? rawId.split('|')[0] : rawId, 10);
            if (!numericProductId || isNaN(numericProductId)) {
                transitionToQtyModal(pendingSaleItem);
                return;
            }

            const $btn = $('#btnZPContinue');
            $btn.prop('disabled', true);

            fetch(@json(route('products.update_variant_sale_price', [], false)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_id: numericProductId,
                    new_price: newPrice,
                    variant_key: pendingSaleItem.raw?.variant_key || '',
                    variant_index: (pendingSaleItem.raw?.variant_index !== undefined && pendingSaleItem.raw?.variant_index !== null && pendingSaleItem.raw?.variant_index !== '') ? parseInt(pendingSaleItem.raw.variant_index, 10) : null,
                    variant_name: pendingSaleItem.raw?.variant_name || pendingSaleItem.salesDesc || '',
                    color: pendingSaleItem.raw?.color || pendingSaleItem.attribute || '',
                    size: pendingSaleItem.raw?.size || pendingSaleItem.size || '',
                    uom_name: selectedUomName,
                    uom_ratio: selectedUomRatio
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Could not update inventory price.');
                }
                if (data.sky_p_code) {
                    pendingSaleItem.raw.sky_p_code = data.sky_p_code;
                    pendingSaleItem.raw.p_code = data.sky_p_code;
                    pendingSaleItem.pCode = data.sky_p_code;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message || ('Inventory price updated (Rs. ' + newPrice.toFixed(2) + ')'),
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            })
            .catch(err => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Price Update Failed',
                        text: err.message || 'Could not update regular sale price in inventory.'
                    });
                } else {
                    alert(err.message || 'Could not update regular sale price in inventory.');
                }
            })
            .finally(() => {
                $btn.prop('disabled', false);
                transitionToQtyModal(pendingSaleItem);
            });
        }

        // Check if price is below root price
        if (rootPrice > 0 && newPrice < rootPrice) {
            // If already approved by admin for this price, proceed to Quantity Modal
            if (pendingSaleItem.approved_by_admin && pendingSaleItem.approved_price === newPrice) {
                finalizeItemPriceAndProceed();
                return;
            }

            // If user is Admin / Super Admin, allow price override directly -> proceed to Quantity Modal
            if (window.isUserAdmin) {
                finalizeItemPriceAndProceed();
                return;
            }

            // Otherwise, Staff requires Admin permission!
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Need Admin Permission!',
                    html: `Entered price <b class="text-danger font-monospace">Rs. ${newPrice.toFixed(2)}</b> is lower than the Root Price.<br><br><strong>Need admin permission to sell at this price.</strong><br>Do you want to send an approval request to Admin?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Yes, Request Admin',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#1e40af',
                    cancelButtonColor: '#64748b'
                }).then((result) => {
                    if (result.isConfirmed) {
                        sendPriceApprovalRequest(pendingSaleItem, pendingSaleItem.qty || 1, newPrice, rootPrice);
                    }
                });
            } else {
                if (confirm(`Entered price Rs. ${newPrice.toFixed(2)} is lower than Root Price. Need admin permission to sell at this price. Request Admin Approval?`)) {
                    sendPriceApprovalRequest(pendingSaleItem, pendingSaleItem.qty || 1, newPrice, rootPrice);
                }
            }
            return;
        }

        // Price is valid and >= root price -> Update inventory if checked & Proceed to Step 2 (Quantity Modal)
        finalizeItemPriceAndProceed();
    });

    function transitionToQtyModal(item) {
        let fired = false;
        function openQty() {
            if (fired) return;
            fired = true;
            showQuantityEntryModal(item);
        }

        $('#modalZeroPriceItem').one('hidden.bs.modal', function() {
            setTimeout(openQty, 40);
        });
        $('#modalZeroPriceItem').modal('hide');
        setTimeout(openQty, 220); // Fallback
    }

    $('#btnZPCancel, #btnZPHeaderClose').on('click', function() {
        $('#modalZeroPriceItem').modal('hide');
        pendingSaleItem = null;
        $itemInput.focus();
    });

    function showQuantityEntryModal(meta) {
        const avail = meta.stock;
        const reqQty = meta.qty || 1;

        $('#qeItemName').text(meta.name + (Math.abs((parseFloat(meta.uomRatio) || 1) - 1) > 0.0001 ? ' (' + meta.uomName + ')' : ''));
        $('#qeSalesDesc').text(meta.salesDesc || '-');
        $('#qeDept').text(meta.dept || '-');
        $('#qeVendor').text(meta.vendor || '-');
        $('#qeAttribute').text(meta.attribute || '-');
        $('#qeSize').text(meta.size || '-');
        if (Math.abs((parseFloat(meta.uomRatio) || 1) - 1) > 0.0001) {
            $('#qeUnit').html('<strong>' + escapeHtml(meta.unit) + '</strong> <span class="badge bg-primary text-white ms-1" style="font-size:10px;">1 ' + escapeHtml(meta.unit) + ' = ' + meta.uomRatio + ' Base</span>');
        } else {
            $('#qeUnit').text(meta.unit || '-');
        }
        // P-Code in Quantity Modal: Show Combined, Sky and Root P-Codes
        const qeComb = window.formatCombinedPCode ? window.formatCombinedPCode(meta.pCode, meta.rotCode) : (meta.pCode && meta.rotCode ? `${meta.pCode}-${meta.rotCode}` : (meta.pCode || meta.rotCode));
        $('#qeCombinedVal').text(qeComb || '-');
        $('#qeSkyVal').text(meta.pCode || '-');
        $('#qeRotVal').text(meta.rotCode || '-');

        const baseUnit = meta.baseUnitName || 'Pcs';
        if (Math.abs((parseFloat(meta.uomRatio) || 1) - 1) > 0.0001) {
            const availInUnits = (avail / (parseFloat(meta.uomRatio) || 1)).toFixed(2).replace(/\.?0+$/, '');
            $('#qeQtyOnHand').text(avail + ' ' + baseUnit + ' (' + availInUnits + ' ' + meta.unit + ')');
            $('#qeQtyAvail').text(avail + ' ' + baseUnit + ' (' + availInUnits + ' ' + meta.unit + ')');
        } else {
            $('#qeQtyOnHand').text(avail + ' ' + baseUnit);
            $('#qeQtyAvail').text(avail + ' ' + baseUnit);
        }
        $('#qeQtyInput').val(reqQty);

        // Display confirmed unit price from Step 1
        const priceToShow = (meta.price || 0).toFixed(2);
        $('#qeConfirmedPriceBadge').text('Rs. ' + priceToShow + ' / ' + meta.unit);

        const reqInBase = reqQty * (meta.uomRatio || 1);
        const isLow = (avail <= 0 || reqInBase > avail);
        updateQtyModalDisplay(isLow);

        $('#modalQtyEntry').modal('show');

        const focusAndSelectQty = function() {
            const el = document.getElementById('qeQtyInput');
            if (el) {
                el.focus();
                try { el.select(); } catch(e) {}
            }
        };

        focusAndSelectQty();
        setTimeout(focusAndSelectQty, 60);
        setTimeout(focusAndSelectQty, 180);
        setTimeout(focusAndSelectQty, 350);
        setTimeout(focusAndSelectQty, 550);
    }

    $('#modalQtyEntry').on('shown.bs.modal', function() {
        const el = document.getElementById('qeQtyInput');
        if (el) {
            el.focus();
            try { el.select(); } catch(e) {}
        }
        setTimeout(function() {
            if (el) {
                el.focus();
                try { el.select(); } catch(e) {}
            }
        }, 80);
    });

    function updateQtyModalDisplay(isLow) {
        if (isLow) {
            $('#qeModalHeader').removeClass('bg-primary').addClass('qb-insufficient-header');
            $('#qeModalTitle').text('Insufficient Quantity');
            $('#qeInsufficientAlert').show();
            $('#qeDontWarnRow').show();
            $('#btnQERemoveItem').show();
        } else {
            $('#qeModalHeader').removeClass('qb-insufficient-header').addClass('bg-primary');
            $('#qeModalTitle').text('Enter Item Quantity');
            $('#qeInsufficientAlert').hide();
            $('#qeDontWarnRow').hide();
            $('#btnQERemoveItem').hide();
        }
    }

    $('#qeQtyInput').on('input', function() {
        if (!pendingSaleItem) return;
        const q = parseFloat($(this).val()) || 0;
        const ratio = pendingSaleItem.uomRatio || 1;
        const avail = pendingSaleItem.stock;
        updateQtyModalDisplay(avail <= 0 || (q * ratio) > avail);
    });

    $('#qeQtyInput').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#btnQEContinue').click();
        }
    });

    $('#btnQEContinue').on('click', function() {
        if (!pendingSaleItem) return;
        const finalQty = parseFloat($('#qeQtyInput').val());

        if (isNaN(finalQty) || finalQty <= 0) {
            if (typeof Swal !== 'undefined') Swal.fire('Invalid Quantity', 'Please enter a valid quantity greater than 0.', 'error');
            return;
        }

        pendingSaleItem.qty = finalQty;
        pendingSaleItem.raw.qty = finalQty;

        commitAddItemToGrid();
    });

    function commitAddItemToGrid() {
        if (!pendingSaleItem) return;

        if ($('#chkDontWarnQty').is(':checked')) {
            userDontWarnInsufficientQty = true;
        }

        $('#modalQtyEntry').modal('hide');

        if (pendingSaleItem.raw) {
            if (pendingSaleItem.image) {
                pendingSaleItem.raw.image = pendingSaleItem.image;
            }
            pendingSaleItem.raw.p_code = pendingSaleItem.pCode;
            pendingSaleItem.raw.sky_p_code = pendingSaleItem.pCode;
            pendingSaleItem.raw.rot_p_code = pendingSaleItem.rotCode;
            pendingSaleItem.raw.pCode = pendingSaleItem.pCode;
            pendingSaleItem.raw.rotCode = pendingSaleItem.rotCode;
            pendingSaleItem.raw.rootPrice = pendingSaleItem.rootPrice;
            pendingSaleItem.raw.wholesale_price = pendingSaleItem.rootPrice;
            pendingSaleItem.raw.admin_approved = pendingSaleItem.admin_approved || pendingSaleItem.approved_by_admin || false;
            pendingSaleItem.raw.approval_id = pendingSaleItem.approval_id || null;
            pendingSaleItem.raw.price = pendingSaleItem.price;
            pendingSaleItem.raw.retail_price = pendingSaleItem.price;
            pendingSaleItem.raw.qty = pendingSaleItem.qty;
            pendingSaleItem.raw.uomName = pendingSaleItem.uomName;
            pendingSaleItem.raw.uomRatio = pendingSaleItem.uomRatio;
            pendingSaleItem.raw.unit = pendingSaleItem.unit;
            pendingSaleItem.raw.basePrice = pendingSaleItem.basePrice;
            pendingSaleItem.raw.baseRootPrice = pendingSaleItem.baseRootPrice;
            pendingSaleItem.raw.uomUnits = pendingSaleItem.uomUnits;
        }

        addItemToGrid(pendingSaleItem.raw);
        playBeep();
        pendingSaleItem = null;
        $itemInput.focus();
    }

    let staffApprovalPollingTimer = null;
    let currentWaitingRequestId = null;

    function sendPriceApprovalRequest(meta, qty, reqPrice, rootPrice) {
        $('#modalQtyEntry').modal('hide');

        $('#waitingReqIdBadge').text('Sending...');
        $('#waitingItemNameText').text(meta.name);
        $('#waitingItemDescText').text(meta.salesDesc || '');
        $('#waitingQtyText').text(qty + ' ' + (meta.unit || 'Pcs'));
        $('#waitingRootPriceText').text('Rs. ' + rootPrice.toFixed(2));
        $('#waitingReqPriceText').text('Rs. ' + reqPrice.toFixed(2));

        $('#modalStaffWaitingApproval').modal('show');

        let safeProductId = meta.productId;
        if (typeof safeProductId === 'string' && safeProductId.indexOf('|') !== -1) {
            safeProductId = parseInt(safeProductId.split('|')[0], 10);
        } else if (safeProductId) {
            safeProductId = parseInt(safeProductId, 10);
        }
        if (isNaN(safeProductId)) safeProductId = null;

        let safeVariantKey = meta.sku || (meta.variantData ? meta.variantData.serial_no : null);
        if (!safeVariantKey && meta.raw && typeof meta.raw.id === 'string' && meta.raw.id.indexOf('|variant|') !== -1) {
            safeVariantKey = meta.serial_no || meta.attribute || null;
        }

        $.ajax({
            url: "{{ route('price_approval.request') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                product_id: safeProductId,
                variant_key: safeVariantKey,
                item_name: meta.name,
                sales_desc: meta.salesDesc,
                qty: qty,
                regular_price: meta.raw.trade_price || meta.price || rootPrice,
                root_price: rootPrice,
                requested_price: reqPrice
            },
            dataType: "json",
            success: function(resp) {
                if (resp.success && resp.status === 'pending') {
                    currentWaitingRequestId = resp.request_id;
                    $('#waitingReqIdBadge').text('Req #' + resp.request_id);
                    startStaffApprovalPolling(resp.request_id, meta, qty, reqPrice);
                } else if (resp.success && resp.is_admin) {
                    $('#modalStaffWaitingApproval').modal('hide');
                    if (meta.gridRowUid) {
                        const existRow = gridRows.find(r => r.uid === meta.gridRowUid);
                        if (existRow) {
                            existRow.price = reqPrice;
                            existRow.adminApproved = true;
                            existRow.approvedPrice = reqPrice;
                            existRow.approvalId = resp.request_id || null;
                            renderGrid();
                            syncHiddenInputs();
                            recomputeTotals();
                            return;
                        }
                    }
                    meta.approved_by_admin = true;
                    meta.approved_price = reqPrice;
                    pendingSaleItem = meta;
                    showQuantityEntryModal(pendingSaleItem);
                } else {
                    $('#modalStaffWaitingApproval').modal('hide');
                    if (typeof Swal !== 'undefined') Swal.fire('Error', resp.message || 'Could not send request', 'error');
                }
            },
            error: function(xhr) {
                $('#modalStaffWaitingApproval').modal('hide');
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to connect to Admin approval service';
                if (typeof Swal !== 'undefined') Swal.fire('Error', msg, 'error');
            }
        });
    }

    function startStaffApprovalPolling(reqId, meta, qty, reqPrice) {
        if (staffApprovalPollingTimer) clearInterval(staffApprovalPollingTimer);

        staffApprovalPollingTimer = setInterval(function() {
            $.ajax({
                url: "/price-approval/check-status/" + reqId,
                type: "GET",
                dataType: "json",
                success: function(resp) {
                    if (!resp || !resp.success) return;

                    if (resp.status === 'approved') {
                        clearInterval(staffApprovalPollingTimer);
                        staffApprovalPollingTimer = null;
                        currentWaitingRequestId = null;
                        $('#modalStaffWaitingApproval').modal('hide');

                        playBeep();

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Admin Allowed!',
                                html: `Admin <b>${resp.approver_name || 'Super Admin'}</b> allowed selling <b>${meta.name}</b> at <b class="text-success font-monospace">Rs. ${parseFloat(reqPrice).toFixed(2)}</b>.`,
                                timer: 3000,
                                showConfirmButton: true
                            });
                        }

                        if (meta.gridRowUid) {
                            const existRow = gridRows.find(r => r.uid === meta.gridRowUid);
                            if (existRow) {
                                existRow.price = reqPrice;
                                existRow.adminApproved = true;
                                existRow.approvedPrice = reqPrice;
                                existRow.approvalId = reqId;
                                renderGrid();
                                syncHiddenInputs();
                                recomputeTotals();
                                return;
                            }
                        }

                        meta.approved_by_admin = true;
                        meta.approved_price = reqPrice;
                        meta.approval_id = reqId;
                        meta.price = reqPrice;
                        meta.raw.price = reqPrice;
                        meta.raw.retail_price = reqPrice;
                        meta.raw.qty = qty;
                        meta.raw.admin_approved = true;

                        pendingSaleItem = meta;
                        // Open Quantity Entry Modal (Step 2)
                        showQuantityEntryModal(pendingSaleItem);
                    } else if (resp.status === 'rejected') {
                        clearInterval(staffApprovalPollingTimer);
                        staffApprovalPollingTimer = null;
                        currentWaitingRequestId = null;
                        $('#modalStaffWaitingApproval').modal('hide');

                        const reasonText = resp.rejection_reason ? `<br><small class="text-muted">Reason: ${resp.rejection_reason}</small>` : '';

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Admin Rejected!',
                                html: `Admin <b>${resp.approver_name || 'Super Admin'}</b> rejected selling below root price.${reasonText}`,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc2626'
                            });
                        }

                        if (meta.gridRowUid) {
                            renderGrid();
                            return;
                        }

                        meta.price = meta.rootPrice;
                        meta.raw.price = meta.rootPrice;
                        meta.raw.retail_price = meta.rootPrice;
                        pendingSaleItem = meta;
                        // Re-open Price Modal (Step 1)
                        showZeroPriceModal(pendingSaleItem);
                    }
                }
            });
        }, 2000);
    }

    $('#btnCancelWaitingApproval').on('click', function() {
        if (staffApprovalPollingTimer) {
            clearInterval(staffApprovalPollingTimer);
            staffApprovalPollingTimer = null;
        }
        if (currentWaitingRequestId) {
            $.post("/price-approval/cancel/" + currentWaitingRequestId, { _token: "{{ csrf_token() }}" });
            currentWaitingRequestId = null;
        }
        $('#modalStaffWaitingApproval').modal('hide');
        $itemInput.focus();
    });

    $('#btnQERemoveItem, #btnQEHeaderClose').on('click', function() {
        $('#modalQtyEntry').modal('hide');
        pendingSaleItem = null;
        $itemInput.focus();
    });

    $('#btnQESeek').on('click', function() {
        $('#qeQtyInput').focus().select();
    });

    // ==============================================================
    // 8. LEFT SIDEBAR ACTIONS & MODALS TRIGGER
    // ==============================================================

    $('#btnAddNewItem').on('click', function() {
        // Focus search box or open customer quick add
        $itemInput.focus();
    });

    $('#btnGiveDiscount').on('click', function() {
        $('#modalGiveDiscount').modal('show');
    });

    $('#btnApplyOverallDiscount').on('click', function() {
        const type = $('#modalDiscountTypeSelect').val();
        const val = parseFloat($('#modalDiscountValueInput').val()) || 0;
        $('#overallDiscountType').val(type);
        $('#overallDiscountVal').val(val);
        $('#modalGiveDiscount').modal('hide');
        recomputeTotals();
    });

    $('#btnCashierAssociate, #menuCashier').on('click', function(e) {
        e.preventDefault();
        $('#modalCashierAssociate').modal('show');
    });

    $('#btnApplyAssociate').on('click', function() {
        const offId = $('#modalSalesOfficerSelect').val();
        $('#salesOfficerId').val(offId);
        $('#modalCashierAssociate').modal('hide');
        if (offId) {
            showAlert('success', 'Sales Associate selected.');
        }
    });

    $('#btnChangeDate, #menuChangeDate').on('click', function(e) {
        e.preventDefault();
        $('#modalSaleDateInput').val($('#displayDateInput').val());
        $('#modalCreditDaysInput').val($('#creditDaysInput').val());
        $('#modalRemarksInput').val($('#remarks').val());
        $('#modalChangeDate').modal('show');
    });

    $('#btnApplyChangeDate').on('click', function() {
        const d = $('#modalSaleDateInput').val();
        const cd = $('#modalCreditDaysInput').val();
        const rem = $('#modalRemarksInput').val();

        $('#displayDateInput').val(d);
        $('#creditDaysInput').val(cd);
        $('#remarks').val(rem);
        $('#qbDisplayDateText').text(d);
        $('#modalChangeDate').modal('hide');
    });

    $('#btnShowMessages').on('click', function() {
        Swal.fire({
            title: 'System Messages',
            html: '<div class="text-start" style="font-size:12.5px;"><i class="fas fa-info-circle text-primary me-2"></i> QuickBooks POS mode active. All entries are synced live to Inventory & Financial Ledgers.</div>',
            icon: 'info'
        });
    });

    $('#btnShipItems, #menuPrintDC').on('click', function(e) {
        e.preventDefault();
        const existing = $('#booking_id').val();
        if (existing) {
            window.open('{{ url('sales') }}/' + existing + '/dc-thermal', '_blank');
        } else {
            Swal.fire('Ship Items', 'Please save the sale receipt first to generate Delivery Challan.', 'info');
        }
    });

    // ==============================================================
    // 8. ACCEPT RETURN MODAL (PAST INVOICE SEARCH & INJECTION)
    // ==============================================================
    $('#btnAcceptReturn').on('click', function() {
        $('#modalAcceptReturn').modal('show');
        setTimeout(() => $('#returnSearchInvoiceNo').focus(), 300);
    });

    $('#returnSearchInvoiceNo').on('keydown', function(e) {
        if (e.which === 13 || e.keyCode === 13) {
            e.preventDefault();
            $('#btnSearchReturnReceipt').click();
        }
    });

    $('#btnSearchReturnReceipt').on('click', function() {
        const term = $('#returnSearchInvoiceNo').val().trim();
        if (!term) return;

        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Searching...');

        $.ajax({
            url: '{{ route('pos.search_invoice', [], false) }}',
            type: 'POST',
            data: { invoice_no: term },
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-search me-1"></i> Find Receipt');
                if (res.invoice_no) {
                    $('#returnSearchInvoiceNo').val(res.invoice_no);
                }
                window.lastSearchedReturnCustomer = res.customer || null;

                let metaHtml = `<strong>Invoice:</strong> #${res.invoice_no}`;
                if (res.customer && res.customer.id) {
                    const custBal = parseFloat(res.customer.previous_balance || 0);
                    const currentPosCustId = $('#customerSelect').val();
                    const isSameCustomer = (String(currentPosCustId) === String(res.customer.id));

                    metaHtml += ` | <strong>Customer:</strong> <span class="badge bg-primary-subtle text-primary border">${res.customer.customer_name}</span> (Ledger: Rs. ${custBal.toFixed(2)})`;
                    
                    if (!isSameCustomer) {
                        metaHtml += ` <button type="button" class="btn btn-xs btn-outline-success ms-2 py-0 px-2 fw-bold btn-adopt-return-customer" style="font-size: 11px;">
                            <i class="fas fa-user-check me-1"></i> Switch POS to this Customer
                        </button>`;
                    }
                } else {
                    metaHtml += ` | <strong>Customer:</strong> <span class="badge bg-warning-subtle text-dark border">Walk-in Customer</span>`;
                }
                metaHtml += ` | <strong>Items:</strong> ${res.items.length}`;
                $('#returnReceiptMeta').html(metaHtml);

                if (!res.items || !res.items.length) {
                    $('#returnItemsContainer').html('<div class="text-danger text-center py-3">No returnable items found in this invoice.</div>');
                    return;
                }

                let html = '';
                const hasComm = res.carpenter_commission_percent && parseFloat(res.carpenter_commission_percent) > 0;
                if (hasComm) {
                    html += `
                    <div class="alert alert-info py-2 px-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm" style="font-size:12px; border-left: 4px solid #0284c7; background-color: #f0f9ff; border-radius: 6px;">
                        <div>
                            <i class="fas fa-hammer text-primary me-1 fs-6"></i>
                            <strong class="text-dark">Carpenter Commission (${res.carpenter_commission_percent}%):</strong>
                            <span class="text-muted">Carpenter: <strong class="text-dark">${res.carpenter_name || 'Assigned'}</strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="text-muted small me-1">Policy:</span>
                            <div class="btn-group btn-group-sm" role="group">
                                <input type="radio" class="btn-check return-comm-mode" name="commRefundMode" id="modeClawback" value="clawback" checked>
                                <label class="btn btn-outline-primary py-1 px-2 fw-bold" for="modeClawback" style="font-size:11px;" title="Refund the full receipt rate to the customer and auto-deduct commission from the carpenter (ERP International Standard)">
                                    <i class="fas fa-check-circle me-1"></i> Full Refund (Deduct from Carpenter)
                                </label>

                                <input type="radio" class="btn-check return-comm-mode" name="commRefundMode" id="modeCustomerDeduct" value="cust_deduct">
                                <label class="btn btn-outline-secondary py-1 px-2" for="modeCustomerDeduct" style="font-size:11px;" title="Deduct commission from the customer and refund the net rate">
                                    Deduct from Customer
                                </label>
                            </div>
                        </div>
                    </div>`;
                }

                html += '<table class="table table-sm table-bordered bg-white align-middle" id="returnItemsTable" style="font-size:11.5px;">';
                html += '<thead class="table-light"><tr><th>Product</th><th>Sold Qty</th><th>Max Return</th><th>Refund Price</th><th>Return Qty</th><th>Action</th></tr></thead><tbody>';

                res.items.forEach(it => {
                    const fullPrice = parseFloat(it.raw_net_unit_price || it.price_sold || 0);
                    const netPrice = parseFloat(it.net_unit_price || it.price_sold || 0);
                    const deductAmt = parseFloat(it.commission_deduction_per_piece || 0);

                    html += `
                    <tr data-full-price="${fullPrice}" data-net-price="${netPrice}" data-deduct-amt="${deductAmt}">
                        <td>
                            <strong>${it.product_name}</strong>
                            <small class="text-muted d-block">${it.variant_data || ''}</small>
                        </td>
                        <td>${it.sold_qty}</td>
                        <td><span class="badge bg-success-subtle text-success border">${it.max_returnable}</span></td>
                        <td class="ret-price-col">
                            ${hasComm ? `
                                <strong class="text-primary ret-display-price">Rs. ${fullPrice.toFixed(2)}</strong>
                                <small class="text-success d-block ret-comm-note" style="font-size: 10px;"><i class="fas fa-shield-alt"></i> Carpenter se -Rs. ${deductAmt.toFixed(2)} katenge</small>
                            ` : `
                                <strong>Rs. ${netPrice.toFixed(2)}</strong>
                            `}
                        </td>
                        <td style="width: 80px;">
                            <input type="number" class="form-control form-control-sm text-center ret-qty-box" value="1" min="1" max="${it.max_returnable}">
                        </td>
                        <td style="width: 90px;">
                            <button type="button" class="btn btn-sm btn-danger fw-bold btn-add-ret-item"
                                    data-item='${JSON.stringify(it).replace(/'/g, "&apos;")}'
                                    data-receipt-no="${res.invoice_no}"
                                    data-sale-id="${res.sale_id}">
                                <i class="fas fa-undo"></i> Return
                            </button>
                        </td>
                    </tr>`;
                });
                html += '</tbody></table>';
                $('#returnItemsContainer').html(html);
            },
            error: function(err) {
                $btn.prop('disabled', false).html('<i class="fas fa-search me-1"></i> Find Receipt');
                const msg = err.responseJSON && err.responseJSON.error ? err.responseJSON.error : 'Failed to find sales receipt.';
                $('#returnItemsContainer').html(`<div class="text-danger text-center py-3">${msg}</div>`);
            }
        });
    });

    // Toggle between Full Refund (Deduct from Carpenter) vs Deduct from Customer
    $(document).on('change', '.return-comm-mode', function() {
        const mode = $(this).val();
        $('#returnItemsTable tbody tr').each(function() {
            const $row = $(this);
            const fullPrice = parseFloat($row.data('full-price')) || 0;
            const netPrice = parseFloat($row.data('net-price')) || 0;
            const deductAmt = parseFloat($row.data('deduct-amt')) || 0;

            if (mode === 'clawback') {
                $row.find('.ret-display-price').text('Rs. ' + fullPrice.toFixed(2)).removeClass('text-dark').addClass('text-primary');
                $row.find('.ret-comm-note').html('<i class="fas fa-shield-alt"></i> Carpenter se -Rs. ' + deductAmt.toFixed(2) + ' katenge').removeClass('text-danger').addClass('text-success');
            } else {
                $row.find('.ret-display-price').text('Rs. ' + netPrice.toFixed(2)).removeClass('text-primary').addClass('text-dark');
                $row.find('.ret-comm-note').html('<i class="fas fa-cut"></i> Customer se -Rs. ' + deductAmt.toFixed(2) + ' deducted').removeClass('text-success').addClass('text-danger');
            }
        });
    });

    $(document).on('click', '.btn-adopt-return-customer', function(e) {
        e.preventDefault();
        if (window.lastSearchedReturnCustomer) {
            setCustomer(window.lastSearchedReturnCustomer);
            if (typeof showAlert === 'function') {
                showAlert('success', `POS customer switched to ${window.lastSearchedReturnCustomer.customer_name}. Refund can now be credited to Ledger or refunded via Cash/Bank.`);
            }
            $(this).removeClass('btn-outline-success').addClass('btn-success disabled').html('<i class="fas fa-check me-1"></i> Switched');
        }
    });

    $(document).on('click', '.btn-add-ret-item', function() {
        const item = $(this).data('item');
        const receiptNo = $(this).data('receipt-no');
        const saleId = $(this).data('sale-id');
        const $tr = $(this).closest('tr');
        const qty = parseFloat($tr.find('.ret-qty-box').val()) || 1;
        const commMode = $('input[name="commRefundMode"]:checked').val() || 'clawback';

        // If current customer is Walk-in but original invoice was for a registered customer, automatically adopt that customer
        if (window.lastSearchedReturnCustomer && window.lastSearchedReturnCustomer.id) {
            const currentCustId = $('#customerSelect').val();
            if (!currentCustId || $('#is_walkin').val() === '1') {
                setCustomer(window.lastSearchedReturnCustomer);
            }
        }

        item.returnQty = qty;
        // If clawback mode, customer gets full price (raw_net_unit_price). If cust_deduct, customer gets net_unit_price.
        if (commMode === 'clawback' && item.raw_net_unit_price) {
            item.price = parseFloat(item.raw_net_unit_price);
        } else {
            item.price = parseFloat(item.net_unit_price || item.price || 0);
        }
        item.name = item.product_name;

        addItemToGrid(item, true, receiptNo, item.id, saleId);
        $('#modalAcceptReturn').modal('hide');
        showAlert('success', `Added return item for Receipt #${receiptNo}`);
    });

    // Direct Add from Quick Pick Catalog Modal
    $(document).on('click', '.btn-add-direct-catalog', function() {
        const pId = $(this).data('product-id');
        $.ajax({
            url: '{{ route('products.ajax.search', [], false) }}',
            dataType: 'json',
            data: { product_id: pId, for: 'sale' },
            success: function(data) {
                if (data.results && data.results.length) {
                    $('#modalQuickPickItems').modal('hide');
                    proceedToAddItem(data.results[0]);
                }
            }
        });
    });

    // Catalog Filter Search
    $('#quickPickCatalogSearch').on('input', function() {
        const q = $(this).val().toLowerCase().trim();
        $('.quick-pick-card-item').each(function() {
            const s = $(this).data('search');
            $(this).toggle(s.includes(q));
        });
    });

    // ==============================================================
    // 9. SUBMIT ACTIONS: PUT ON HOLD, SAVE ONLY, SAVE & PRINT
    // ==============================================================
    function processSubmission(actionType, callback) {
        // Commit any active inline price edit before validation/submitting
        $('.qb-price-inline-input:focus').each(function() {
            commitInlinePriceChange($(this));
        });

        if (gridRows.length === 0) {
            Swal.fire('Empty Receipt', 'Please add at least one item or return to the receipt before saving.', 'warning');
            return;
        }

        // Block sale if any row needs manual price entry or has price below allowed minimum
        const badPriceRow = gridRows.find(r => {
            if (r.isReturn || r.qty < 0) return false;
            const minAllowed = parseFloat(r.minAllowedPrice || r.rootPrice || 0) || 0;
            return !!(r.priceNeedsEntry || r.priceInvalid || r.price <= 0 || (minAllowed > 0 && r.price < minAllowed));
        });
        if (badPriceRow) {
            selectedRowUid = badPriceRow.uid;
            renderGrid();
            setTimeout(() => {
                const $badInp = $(`#salesTableBody tr[data-uid="${badPriceRow.uid}"] .qb-price-inline-input`);
                if ($badInp.length) $badInp.addClass('qb-price-invalid').focus();
            }, 30);
            Swal.fire({
                icon: 'error',
                title: 'Invalid Price',
                text: `Please enter a valid price for "${badPriceRow.itemName || 'Item'}" (${badPriceRow.uomName || badPriceRow.unit || 'Pcs'}). Sale cannot proceed below the allowed price.`
            });
            return;
        }

        // Validate credit / unpaid Ledger balance with walk-in customer
        const isWalkin = ($('#is_walkin').val() === '1');

        // Walk-in name required validation before submit
        if (isWalkin) {
            const walkinName = $('#walkinNameInput').val().trim();
            if (!walkinName) {
                Swal.fire({
                    title: 'Customer Name Required',
                    text: 'Walk-in customer name is required. Please enter the name via "Edit Walk-in" first.',
                    icon: 'warning',
                    confirmButtonText: '<i class="fas fa-user-edit me-1"></i> Enter Name',
                    confirmButtonColor: '#d97706'
                }).then(() => {
                    openQuickWalkinModal();
                });
                return;
            }
        }

        const unpaidKhata = (typeof orderPaymentAllocation !== 'undefined' && orderPaymentAllocation.khataAmount) ? orderPaymentAllocation.khataAmount : (currentActivePaymentMethod === 'credit' ? (parseFloat($('#qbStatGrandTotal').text()) || 0) : 0);
        if (actionType === 'sale' && isWalkin && unpaidKhata > 0.05) {
            Swal.fire({
                title: 'Customer Required',
                text: 'Account / Ledger sale is only for registered / main customers. Walk-in customer must pay in full. Please select a customer first.',
                icon: 'warning',
                confirmButtonText: '<i class="fas fa-user-plus me-1"></i> Select Customer',
                confirmButtonColor: '#2563eb'
            }).then(() => {
                $('#qbCustomerSearchInput').focus();
            });
            return;
        }

        $('#action').val(actionType);
        syncHiddenInputs();
        if (typeof syncPaymentAccounts === 'function') {
            syncPaymentAccounts();
        }

        const $btns = $('#btnSaveOnly, #btnSaveAndPrint, #btnPutOnHold');
        $btns.prop('disabled', true);

        $.ajax({
            url: '{{ route('sales.store', [], false) }}',
            type: 'POST',
            data: $('#saleForm').serialize(),
            success: function(res) {
                $btns.prop('disabled', false);
                $('#allow_insufficient_stock').val('0');
                if (res && (res.ok || res.success || res.booking_id || res.sale_id)) {
                    const savedId = res.sale_id || res.booking_id || $('#booking_id').val();
                    if (callback) {
                        callback(savedId, res);
                    } else {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Sales Receipt saved successfully.',
                            icon: 'success',
                            timer: 1400,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = "{{ route('sale.index', [], false) }}";
                        });
                    }
                } else {
                    Swal.fire('Notice', res.message || 'Saved successfully.', 'success').then(() => {
                        window.location.href = "{{ route('sale.index', [], false) }}";
                    });
                }
            },
            error: function(xhr) {
                $btns.prop('disabled', false);
                let msg = 'Failed to save sales receipt. Please review form entries.';
                let isInsufficientStock = false;

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    if (xhr.responseJSON.insufficient_stock || msg.toLowerCase().includes('insufficient stock')) {
                        isInsufficientStock = true;
                    }
                }

                if (isInsufficientStock) {
                    const hasOtherWh = msg.toLowerCase().includes('available in');
                    Swal.fire({
                        title: hasOtherWh ? 'Stock Available in Another Warehouse' : 'Insufficient Stock Warning',
                        html: `
                            <div class="text-center py-1">
                                <div class="alert ${hasOtherWh ? 'alert-info' : 'alert-warning'} py-2 px-3 text-dark fw-bold mb-3 text-start" style="font-size: 13px; border-radius: 6px;">
                                    <i class="fas ${hasOtherWh ? 'fa-warehouse text-primary' : 'fa-exclamation-triangle text-warning'} me-2"></i> ${msg}
                                </div>
                                <div style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 5px;">
                                    ${hasOtherWh ? 'Is warehouse mein stock nahi/kam hai, doosre warehouse mein maujood hai.' : 'Aapke paas inventory me stock mojood nahi hai.'}
                                </div>
                                <div style="font-size: 14px; font-weight: 700; color: ${hasOtherWh ? '#16a34a' : '#dc2626'};">
                                    ${hasOtherWh ? 'Kya aap wahan se sale karna chahte hain?' : 'Do you still want to sell?'}
                                </div>
                            </div>
                        `,
                        icon: hasOtherWh ? 'question' : 'warning',
                        showCancelButton: true,
                        confirmButtonText: hasOtherWh ? '<i class="fas fa-check-circle me-1"></i> Yes, Sell From There' : '<i class="fas fa-check-circle me-1"></i> Yes, Sell Anyway',
                        cancelButtonText: '<i class="fas fa-times-circle me-1"></i> No, Cancel',
                        confirmButtonColor: '#16a34a',
                        cancelButtonColor: '#64748b',
                        reverseButtons: true,
                        focusConfirm: true,
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#allow_insufficient_stock').val('1');
                            processSubmission(actionType, callback);
                        } else {
                            $('#allow_insufficient_stock').val('0');
                        }
                    });
                } else {
                    Swal.fire('Submission Error', msg, 'error');
                }
            }
        });
    }

    // ==============================================================
    // QUICKBOOKS POS STYLE: PUT ON HOLD & HELD RECEIPTS SYSTEM
    // ==============================================================
    const HELD_RECEIPTS_STORAGE_KEY = 'kent_qb_held_receipts_v1';
    let selectedHeldId = null;
    let showHeldDetailsPane = false;

    function getHeldReceipts() {
        try {
            const raw = localStorage.getItem(HELD_RECEIPTS_STORAGE_KEY);
            const list = raw ? JSON.parse(raw) : [];
            return Array.isArray(list) ? list : [];
        } catch (e) {
            return [];
        }
    }

    function saveHeldReceipts(list) {
        try {
            localStorage.setItem(HELD_RECEIPTS_STORAGE_KEY, JSON.stringify(list || []));
        } catch (e) {}
    }

    window.updateHoldButtonState = function() {
        const $btn = $('#btnPutOnHold');
        if (!$btn.length) return;
        const heldCount = getHeldReceipts().length;

        if (gridRows.length > 0) {
            $btn.html('Put on Hold').attr('title', 'Put current receipt on hold');
        } else if (heldCount > 0) {
            $btn.html(`Held Receipts <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">${heldCount}</span>`).attr('title', 'View & Unhold held receipts');
        } else {
            $btn.html('Put on Hold').attr('title', 'Add items to put receipt on hold');
        }
    };

    function formatHeldDateTime(isoStr) {
        const d = new Date(isoStr);
        if (isNaN(d.getTime())) return isoStr || '-';
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' +
               d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
    }

    function renderHeldReceiptDetails(rec) {
        const $pane = $('#heldDetailsPane');
        if (!showHeldDetailsPane || !rec) {
            $pane.addClass('d-none').removeClass('d-flex');
            return;
        }
        $pane.removeClass('d-none').addClass('d-flex');

        $('#heldDetailDate').text('Date ' + formatHeldDateTime(rec.heldAt));
        $('#heldDetailCashier').text(rec.cashier || 'Staff');
        $('#heldDetailCustomer').text(rec.customerDisplayName || 'Walk-in Customer');
        $('#heldDetailPaymentMethod').text((rec.paymentMethod || 'cash').toUpperCase());

        const $itemsBody = $('#heldDetailItemsBody').empty();
        (rec.gridRows || []).forEach(r => {
            const qty = parseFloat(r.qty || 0);
            const price = parseFloat(r.price || 0);
            $itemsBody.append(`
                <tr>
                    <td class="fw-semibold text-dark">${escapeHtml(r.itemName || 'Item')}</td>
                    <td class="text-secondary">${escapeHtml(r.attribute || '-')}</td>
                    <td class="text-secondary">${escapeHtml(r.size || '-')}</td>
                    <td class="text-end">${qty}</td>
                    <td class="text-end">${price.toFixed(2)}</td>
                </tr>
            `);
        });

        $('#heldDetailSubtotal').text('Rs. ' + parseFloat(rec.subTotal || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#heldDetailDiscount').text('Rs. ' + parseFloat(rec.discountAmount || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#heldDetailTotal').text('Rs. ' + parseFloat(rec.grandTotal || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    }

    function renderHeldReceiptsTable() {
        const allHeld = getHeldReceipts();
        const q = ($('#heldReceiptsSearch').val() || '').trim().toLowerCase();
        const daysFilter = $('#heldReceiptsDateFilter').val() || '30';
        const now = Date.now();

        const filtered = allHeld.filter(rec => {
            if (daysFilter !== 'all') {
                const days = parseInt(daysFilter, 10);
                const heldMs = new Date(rec.heldAt).getTime();
                if (!isNaN(heldMs)) {
                    if (days === 1) {
                        const todayStr = new Date().toDateString();
                        if (new Date(heldMs).toDateString() !== todayStr) return false;
                    } else if ((now - heldMs) > days * 86400000) {
                        return false;
                    }
                }
            }
            if (q) {
                const haystack = [
                    rec.customerDisplayName || '',
                    rec.cashier || '',
                    formatHeldDateTime(rec.heldAt),
                    ...(rec.gridRows || []).map(r => r.itemName || '')
                ].join(' ').toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            return true;
        });

        $('#heldReceiptsCountBadge').text(`${allHeld.length} Held`);
        const $tbody = $('#heldReceiptsTableBody').empty();

        if (!filtered.length) {
            selectedHeldId = null;
            $tbody.html(`
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block text-secondary"></i>
                        No held receipts found.
                    </td>
                </tr>
            `);
            $('#btnUnholdSelected, #btnDeleteHeldReceipt, #btnReprintHeld').prop('disabled', true);
            renderHeldReceiptDetails(null);
            return;
        }

        if (!selectedHeldId || !filtered.find(r => r.holdId === selectedHeldId)) {
            selectedHeldId = filtered[0].holdId;
        }

        let selectedRec = null;
        filtered.forEach(rec => {
            const isSel = (rec.holdId === selectedHeldId);
            if (isSel) selectedRec = rec;
            $tbody.append(`
                <tr class="held-receipt-row ${isSel ? 'qb-held-selected' : ''}" data-hold-id="${escapeHtml(rec.holdId)}" style="cursor: pointer;">
                    <td>${escapeHtml(formatHeldDateTime(rec.heldAt))}</td>
                    <td>Held</td>
                    <td>${escapeHtml(rec.receiptType || 'Regular Sales')}</td>
                    <td>${escapeHtml(rec.cashier || 'Staff')}</td>
                    <td>${escapeHtml(rec.customerDisplayName || 'Walk-in Customer')}</td>
                    <td class="text-end">${rec.itemCount || 0}</td>
                    <td class="text-end fw-semibold">${parseFloat(rec.grandTotal || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                    <td class="text-end">${rec.totalQty || 0}</td>
                    <td>${escapeHtml((rec.paymentMethod || 'None').toUpperCase())}</td>
                </tr>
            `);
        });

        $('#btnUnholdSelected, #btnDeleteHeldReceipt, #btnReprintHeld').prop('disabled', !selectedRec);
        renderHeldReceiptDetails(selectedRec);
    }

    function openHeldReceiptsModal() {
        selectedHeldId = null;
        $('#heldReceiptsSearch').val('');
        renderHeldReceiptsTable();
        $('#modalHeldReceipts').modal('show');
    }

    function unholdReceipt(holdId) {
        const list = getHeldReceipts();
        const idx = list.findIndex(r => r.holdId === holdId);
        if (idx === -1) return;

        const rec = list[idx];
        list.splice(idx, 1);
        saveHeldReceipts(list);

        if (!orders || !orders[activeOrderIndex]) {
            orders = [createEmptyOrder(1)];
            activeOrderIndex = 0;
        }

        orders[activeOrderIndex].gridRows = JSON.parse(JSON.stringify(rec.gridRows || []));
        orders[activeOrderIndex].selectedRowUid = (rec.gridRows && rec.gridRows.length) ? rec.gridRows[0].uid : null;
        orders[activeOrderIndex].paymentMethod = rec.paymentMethod || 'cash';
        if (rec.paymentAllocation) {
            orders[activeOrderIndex].paymentAllocation = JSON.parse(JSON.stringify(rec.paymentAllocation));
        }
        if (rec.customer) {
            orders[activeOrderIndex].customer = JSON.parse(JSON.stringify(rec.customer));
        }
        if (rec.carpenter) {
            orders[activeOrderIndex].carpenter = JSON.parse(JSON.stringify(rec.carpenter));
        }
        orders[activeOrderIndex].notes = rec.notes || '';

        loadOrderState(activeOrderIndex);
        updateHoldButtonState();
        $('#modalHeldReceipts').modal('hide');
        if (typeof showAlert === 'function') {
            showAlert('success', 'Receipt restored from hold.');
        }
    }

    function deleteHeldReceipt(holdId) {
        const list = getHeldReceipts();
        const next = list.filter(r => r.holdId !== holdId);
        saveHeldReceipts(next);
        selectedHeldId = null;
        renderHeldReceiptsTable();
        updateHoldButtonState();
    }

    // "Put on Hold" / "Held Receipts" Button Click
    $('#btnPutOnHold').on('click', function() {
        if (gridRows.length > 0) {
            saveCurrentOrderState();
            const currOrder = orders[activeOrderIndex] || {};
            let subTotal = 0;
            let rowDiscountTotal = 0;
            let totalQty = 0;

            gridRows.forEach(r => {
                const qty = parseFloat(r.qty || 0);
                const price = parseFloat(r.price || 0);
                const discPct = parseFloat(r.discount || 0);
                const gross = qty * price;
                const disc = gross * (discPct / 100);
                subTotal += gross;
                rowDiscountTotal += disc;
                totalQty += Math.abs(qty);
            });

            const billDisc = parseFloat($('#discountAmount').val() || 0) || 0;
            const totalDiscount = rowDiscountTotal + billDisc;
            const grandTotal = subTotal - totalDiscount;

            const cust = currOrder.customer || {};
            const custDisplay = (cust.is_walkin === '0' && cust.walkin_name)
                ? cust.walkin_name
                : (cust.walkin_name && cust.walkin_name !== 'Walk-in Customer' ? cust.walkin_name : 'Walk-in Customer');

            const heldSnapshot = {
                holdId: 'hold_' + Date.now() + '_' + Math.random().toString(36).substr(2, 5),
                heldAt: new Date().toISOString(),
                receiptType: grandTotal < 0 ? 'Return' : 'Regular Sales',
                cashier: window.currentUserName || 'Staff',
                customer: JSON.parse(JSON.stringify(cust)),
                customerDisplayName: custDisplay,
                gridRows: JSON.parse(JSON.stringify(gridRows)),
                paymentMethod: currentActivePaymentMethod || 'cash',
                paymentAllocation: JSON.parse(JSON.stringify(orderPaymentAllocation || {})),
                carpenter: JSON.parse(JSON.stringify(currOrder.carpenter || {})),
                notes: currOrder.notes || '',
                itemCount: gridRows.length,
                totalQty: totalQty,
                subTotal: subTotal,
                discountAmount: totalDiscount,
                grandTotal: grandTotal
            };

            const heldList = getHeldReceipts();
            heldList.unshift(heldSnapshot);
            saveHeldReceipts(heldList);

            // Clear active receipt immediately (QuickBooks POS style)
            if (orders.length > 1) {
                orders.splice(activeOrderIndex, 1);
                orders.forEach((o, i) => o.number = i + 1);
                if (activeOrderIndex >= orders.length) activeOrderIndex = orders.length - 1;
                loadOrderState(activeOrderIndex);
            } else {
                orders[0] = createEmptyOrder(1);
                loadOrderState(0);
                if (typeof refreshInvoiceNumber === 'function') refreshInvoiceNumber();
            }
            updateHoldButtonState();
            if (typeof showAlert === 'function') {
                showAlert('info', 'Receipt placed on hold.');
            }
        } else {
            const heldList = getHeldReceipts();
            if (heldList.length > 0) {
                openHeldReceiptsModal();
            } else if (typeof showAlert === 'function') {
                showAlert('warning', 'Please add items to put a receipt on hold.');
            }
        }
    });

    // Held Receipts Modal Interactions
    $(document).on('click', '.held-receipt-row', function() {
        selectedHeldId = $(this).data('hold-id');
        renderHeldReceiptsTable();
    });

    $(document).on('dblclick', '.held-receipt-row', function() {
        const id = $(this).data('hold-id');
        if (id) unholdReceipt(id);
    });

    $('#btnToggleHeldDetails').on('click', function() {
        showHeldDetailsPane = !showHeldDetailsPane;
        $(this).text(showHeldDetailsPane ? 'Hide Details' : 'Show Details');
        renderHeldReceiptsTable();
    });

    $('#btnUnholdSelected').on('click', function() {
        if (selectedHeldId) unholdReceipt(selectedHeldId);
    });

    $('#btnReprintHeld, #btnReprintHeldPane').on('click', function() {
        if (!selectedHeldId) return;
        const rec = getHeldReceipts().find(r => r.holdId === selectedHeldId);
        if (!rec) return;
        const companyName = @json(\App\Models\Setting::get('company_name', 'Kent Hardware'));
        const rowsHtml = (rec.gridRows || []).map((r, idx) => {
            const qty = parseFloat(r.qty || 0);
            const price = parseFloat(r.price || 0);
            const discPct = parseFloat(r.discount || 0);
            const lineTotal = (qty * price) * (1 - (discPct / 100));
            const metaParts = [r.attribute, r.size].filter(v => v && v !== '-').join(' / ');
            const unitTxt = r.unitName ? ` <span style="color:#64748b;font-size:11px;">${escapeHtml(r.unitName)}</span>` : '';
            return `
            <tr>
                <td style="text-align:center;color:#64748b;">${idx + 1}</td>
                <td>
                    <div style="font-weight:700;color:#0f172a;">${escapeHtml(r.itemName || 'Item')}</div>
                    ${metaParts ? `<div style="font-size:11px;color:#64748b;">${escapeHtml(metaParts)}</div>` : ''}
                </td>
                <td style="text-align:center;font-weight:600;">${qty}${unitTxt}</td>
                <td style="text-align:right;">${price.toFixed(2)}</td>
                <td style="text-align:center;color:#64748b;">${discPct > 0 ? discPct.toFixed(1) + '%' : '-'}</td>
                <td style="text-align:right;font-weight:700;color:#0f172a;">${lineTotal.toFixed(2)}</td>
            </tr>`;
        }).join('');
        const subTotal = parseFloat(rec.subTotal ?? rec.grandTotal ?? 0);
        const discAmt = parseFloat(rec.discountAmount || 0);
        const grandTotal = parseFloat(rec.grandTotal || 0);
        const holdRef = String(rec.holdId || '').replace(/^hold_/, 'HOLD-').slice(0, 18);
        const w = window.open('', '_blank', 'width=820,height=720');
        if (w) {
            w.document.write(`<!doctype html><html><head><title>Held Invoice - ${escapeHtml(holdRef)}</title>
            <style>
                * { box-sizing: border-box; }
                body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 13px; color: #1e293b; background: #f1f5f9; margin: 0; padding: 24px; }
                .inv-sheet { max-width: 760px; margin: 0 auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 26px 28px; box-shadow: 0 4px 16px rgba(15,23,42,0.08); }
                .inv-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1e3a8a; padding-bottom: 14px; margin-bottom: 18px; }
                .inv-brand { font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.3px; }
                .inv-sub { font-size: 11.5px; color: #64748b; margin-top: 2px; }
                .inv-title-box { text-align: right; }
                .inv-badge { display: inline-block; background: #1e3a8a; color: #ffffff; font-size: 12px; font-weight: 800; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 4px; }
                .inv-meta-grid { display: flex; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
                .inv-box { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 5px; padding: 10px 14px; font-size: 12.5px; line-height: 1.55; }
                .inv-box-title { font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: #475569; margin-bottom: 4px; }
                table.inv-table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
                table.inv-table thead th { background: #1e293b; color: #ffffff; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; padding: 8px 10px; border: 1px solid #1e293b; }
                table.inv-table tbody td { padding: 8px 10px; border: 1px solid #e2e8f0; vertical-align: middle; font-size: 12.5px; }
                table.inv-table tbody tr:nth-child(even) { background: #f8fafc; }
                .inv-summary-wrap { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; }
                .inv-notes { flex: 1; font-size: 12px; color: #475569; background: #fffbeb; border: 1px solid #fde68a; border-radius: 5px; padding: 8px 12px; }
                .inv-totals { width: 260px; border: 1px solid #cbd5e1; border-radius: 5px; overflow: hidden; }
                .inv-tot-row { display: flex; justify-content: space-between; padding: 7px 12px; border-bottom: 1px solid #e2e8f0; font-size: 12.5px; }
                .inv-tot-row.grand { background: #1e3a8a; color: #ffffff; font-weight: 800; font-size: 14.5px; border-bottom: none; }
                .inv-footer { margin-top: 22px; padding-top: 10px; border-top: 1px dashed #cbd5e1; text-align: center; font-size: 11px; color: #64748b; }
                @media print { body { background: #ffffff; padding: 0; } .inv-sheet { border: none; box-shadow: none; padding: 10px; max-width: 100%; } }
                /* ── Mobile Flutter / Android App UI (<= 767px) ── */
    @media (max-width: 767px) {
        body, .container-fluid {
            background: #f3f6fb !important;
            font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
            overflow-x: hidden !important;
        }
        .card, .erp-card, .qb-card {
            border-radius: 20px !important;
            border: 1px solid #e5eaf3 !important;
            box-shadow: 0 14px 30px -18px rgba(15, 23, 60, 0.35) !important;
        }
        .form-control, .form-select, .select2-selection--single {
            min-height: 42px !important;
            border-radius: 12px !important;
            font-size: 14px !important;
        }
        .btn {
            border-radius: 12px !important;
            min-height: 40px !important;
            font-weight: 600 !important;
        }
        /* Sale Grid Table -> Flutter Card List (No Horizontal Scroll) */
        .table-responsive {
            overflow-x: hidden !important;
            border: none !important;
            background: transparent !important;
        }
        .qb-grid-table,
        .qb-grid-table tbody {
            display: block !important;
            width: 100% !important;
            min-width: 0 !important;
        }
        .qb-grid-table thead {
            display: none !important;
        }
        .qb-grid-table tbody tr {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px 10px !important;
            background: #ffffff !important;
            border: 1px solid #e5eaf3 !important;
            border-top: 3px solid #2563eb !important;
            border-radius: 18px !important;
            padding: 14px !important;
            margin-bottom: 12px !important;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 60, 0.35) !important;
            width: 100% !important;
        }
        .qb-grid-table tbody tr td {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            padding: 2px 0 !important;
            border: none !important;
            white-space: normal !important;
        }
        .qb-grid-table tbody tr td:first-child,
        .qb-grid-table tbody tr td:nth-child(2),
        .qb-grid-table tbody tr td:last-child {
            grid-column: 1 / -1 !important;
        }
        .qb-grid-table tbody tr td:last-child {
            flex-direction: row !important;
            justify-content: flex-end !important;
            padding-top: 8px !important;
            border-top: 1px solid #e5eaf3 !important;
        }
        .modal-dialog {
            margin: 8px !important;
            max-width: calc(100vw - 16px) !important;
        }
        .modal-content {
            border-radius: 20px !important;
            overflow: hidden !important;
        }
        .modal-footer {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }
</style></head>
            <body>
                <div class="inv-sheet">
                    <div class="inv-header">
                        <div>
                            <div class="inv-brand">${escapeHtml(companyName)}</div>
                            <div class="inv-sub">Sales Receipt / Held Invoice Copy</div>
                        </div>
                        <div class="inv-title-box">
                            <span class="inv-badge">HELD INVOICE</span>
                            <div style="margin-top:6px;font-size:12px;color:#334155;"><strong>Ref:</strong> ${escapeHtml(holdRef)}</div>
                            <div style="font-size:11.5px;color:#64748b;">${escapeHtml(formatHeldDateTime(rec.heldAt))}</div>
                        </div>
                    </div>
                    <div class="inv-meta-grid">
                        <div class="inv-box">
                            <div class="inv-box-title">Bill To / Customer</div>
                            <div style="font-weight:700;font-size:13.5px;color:#0f172a;">${escapeHtml(rec.customerDisplayName || 'Walk-in Customer')}</div>
                            ${rec.customer && rec.customer.walkin_phone ? `<div style="color:#475569;">Phone: ${escapeHtml(rec.customer.walkin_phone)}</div>` : ''}
                        </div>
                        <div class="inv-box">
                            <div class="inv-box-title">Receipt Details</div>
                            <div><strong>Cashier:</strong> ${escapeHtml(rec.cashier || 'Staff')}</div>
                            <div><strong>Type:</strong> ${escapeHtml(rec.receiptType || 'Regular Sales')} &bull; <span style="color:#b45309;font-weight:700;">On Hold</span></div>
                        </div>
                    </div>
                    <table class="inv-table">
                        <thead>
                            <tr>
                                <th style="width:36px;text-align:center;">#</th>
                                <th style="text-align:left;">Item &amp; Description</th>
                                <th style="width:90px;text-align:center;">Qty</th>
                                <th style="width:95px;text-align:right;">Price</th>
                                <th style="width:70px;text-align:center;">Disc</th>
                                <th style="width:110px;text-align:right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>${rowsHtml}</tbody>
                    </table>
                    <div class="inv-summary-wrap">
                        <div style="flex:1;">
                            ${rec.notes ? `<div class="inv-notes"><strong>Notes:</strong> ${escapeHtml(rec.notes)}</div>` : ''}
                        </div>
                        <div class="inv-totals">
                            <div class="inv-tot-row"><span>Sub Total</span><span>Rs. ${subTotal.toFixed(2)}</span></div>
                            <div class="inv-tot-row"><span>Discount</span><span>Rs. ${discAmt.toFixed(2)}</span></div>
                            <div class="inv-tot-row grand"><span>Total</span><span>Rs. ${grandTotal.toFixed(2)}</span></div>
                        </div>
                    </div>
                    <div class="inv-footer">This is a held invoice copy. Resume this receipt from Held Receipts to complete payment.</div>
                </div>
                <script>window.onload=function(){window.print();};<\/script>
            </body></html>`);
            w.document.close();
        }
    });

    $('#btnDeleteHeldReceipt').on('click', function() {
        if (!selectedHeldId) return;
        const idToDelete = selectedHeldId;
        Swal.fire({
            title: 'Delete Held Receipt?',
            text: 'This held receipt will be permanently removed.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, Delete'
        }).then((res) => {
            if (res.isConfirmed) {
                deleteHeldReceipt(idToDelete);
            }
        });
    });

    $('#heldReceiptsSearch').on('input', renderHeldReceiptsTable);
    $('#heldReceiptsDateFilter').on('change', renderHeldReceiptsTable);

    // Initialize Hold / Held Receipts button state on page load
    updateHoldButtonState();

    // ==============================================================
    // PRE-SAVE MARKET SLIP PANEL (OUT-OF-STOCK / SHORTAGE ITEMS)
    // ==============================================================
    function getShortageItemsFromGrid() {
        const list = [];
        (gridRows || []).forEach(r => {
            if (r.isReturn || parseFloat(r.qty || 0) <= 0) return;
            const avail = parseFloat((r.raw && r.raw.stock_pieces !== undefined) ? r.raw.stock_pieces : (r.raw && r.raw.stock !== undefined ? r.raw.stock : (r.stock ?? 0))) || 0;
            const ratio = parseFloat(r.uomRatio || 1) || 1;
            const neededPieces = Math.abs(parseFloat(r.qty || 0)) * ratio;
            if (avail < neededPieces) {
                const shortagePieces = Math.max(0, neededPieces - avail);
                const shortageUnits = ratio > 1 ? +(shortagePieces / ratio).toFixed(2) : shortagePieces;
                list.push({
                    uid: r.uid,
                    name: r.itemName || 'Item',
                    attr: r.attribute && r.attribute !== '-' ? r.attribute : '',
                    size: r.size && r.size !== '-' ? r.size : '',
                    unit: r.uomName || r.unit || 'Pcs',
                    neededQty: parseFloat(r.qty || 0),
                    availStock: avail,
                    shortageQty: shortageUnits
                });
            }
        });
        return list;
    }

    window.updateMarketSlipTabState = function() {
        const tab = document.getElementById('qbFloatingMarketSlipTab');
        const badge = document.getElementById('qbMarketSlipCountBadge');
        if (!tab) return;
        const shortages = getShortageItemsFromGrid();
        if (shortages.length > 0) {
            tab.style.display = 'flex';
            if (badge) badge.textContent = shortages.length;
        } else {
            tab.style.display = 'none';
            window.closeMarketSlipPanel();
        }
    };

    window.openMarketSlipPanel = function(e) {
        if (e) e.stopPropagation();
        if (typeof processSubmission === 'function') {
            processSubmission('booking', function(savedId) {
                window.open(`{{ url('sales') }}/${savedId}/market-slip?from=pos`, '_blank');
                if (typeof refreshInvoiceNumber === 'function') refreshInvoiceNumber();
            });
        }
    };

    window.closeMarketSlipPanel = function() {
        const b = document.getElementById('qbMarketSlipBackdrop');
        const p = document.getElementById('qbMarketSlipPanel');
        if (b) b.style.display = 'none';
        if (p) p.style.right = '-480px';
    };

    window.printPreSaveMarketSlip = function() {
        const shortages = getShortageItemsFromGrid();
        const checked = [];
        document.querySelectorAll('.qb-ms-chk:checked').forEach(chk => {
            const it = shortages[parseInt(chk.dataset.idx, 10)];
            if (it) checked.push(it);
        });
        if (!checked.length) {
            alert('Please select at least one item to print.');
            return;
        }
        const invNo = ($('#qbInvoiceNoBadge').text() || 'DRAFT').trim();
        const rowsHtml = checked.map((it, i) => `
            <tr>
                <td style="padding:4px 2px;border-bottom:1px dashed #ccc;">${i + 1}</td>
                <td style="padding:4px 2px;border-bottom:1px dashed #ccc;">
                    <strong>${escapeHtml(it.name)}</strong>
                    ${(it.attr || it.size) ? `<div style="font-size:10px;color:#444;">${escapeHtml([it.attr, it.size].filter(Boolean).join(' / '))}</div>` : ''}
                </td>
                <td style="padding:4px 2px;border-bottom:1px dashed #ccc;text-align:right;font-weight:bold;">${it.shortageQty} ${escapeHtml(it.unit)}</td>
            </tr>
        `).join('');
        const w = window.open('', '_blank', 'width=360,height=600');
        if (w) {
            w.document.write(`<!doctype html><html><head><title>Market Slip</title></head><body style="font-family:Arial,sans-serif;font-size:12px;width:76mm;margin:0 auto;padding:8px;">
                <div style="text-align:center;font-weight:bold;border:1px solid #000;padding:4px;margin-bottom:6px;">LOCAL MARKET PURCHASE SLIP</div>
                <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:6px;">
                    <span><strong>Ref:</strong> ${escapeHtml(invNo)}</span>
                    <span><strong>Date:</strong> ${new Date().toLocaleDateString('en-GB')}</span>
                </div>
                <table style="width:100%;border-collapse:collapse;font-size:11.5px;">
                    <thead><tr><th style="text-align:left;border-bottom:1px solid #000;padding:3px 2px;">#</th><th style="text-align:left;border-bottom:1px solid #000;padding:3px 2px;">Item</th><th style="text-align:right;border-bottom:1px solid #000;padding:3px 2px;">Qty</th></tr></thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
                <div style="margin-top:8px;font-weight:bold;display:flex;justify-content:space-between;border-top:1px solid #000;padding-top:4px;">
                    <span>TOTAL ITEMS:</span><span>${checked.length}</span>
                </div>
                <script>window.onload=function(){window.print();};<\/script></body></html>`);
            w.document.close();
        }
    };

    updateMarketSlipTabState();

    // Universal Modal Dismiss Handler (Supports Bootstrap 4, Bootstrap 5, & direct jQuery)
    $(document).on('click', '[data-bs-dismiss="modal"], [data-dismiss="modal"], .btn-close', function(e) {
        const modal = $(this).closest('.modal');
        if (modal.length) {
            e.preventDefault();
            modal.modal('hide');
        }
    });

    // "Cancel" Receipt / Bill
    window.handleCancelReceipt = function(e) {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        if (e && typeof e.stopPropagation === 'function') e.stopPropagation();

        if (gridRows.length > 0) {
            Swal.fire({
                title: 'Cancel Receipt?',
                text: `Current bill has ${gridRows.length} item(s). What would you like to do?`,
                icon: 'warning',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonColor: '#dc2626',
                denyButtonColor: '#1e3a8a',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Discard / Clear Bill',
                denyButtonText: '<i class="fas fa-sign-out-alt me-1"></i> Exit to Sales List',
                cancelButtonText: 'Keep Bill'
            }).then((res) => {
                if (res.isConfirmed) {
                    if (typeof orders !== 'undefined' && orders.length > 1) {
                        orders.splice(activeOrderIndex, 1);
                        orders.forEach((o, i) => o.number = i + 1);
                        if (activeOrderIndex >= orders.length) activeOrderIndex = orders.length - 1;
                        loadOrderState(activeOrderIndex);
                    } else {
                        gridRows = [];
                        if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
                            orders[activeOrderIndex].gridRows = [];
                        }
                        renderGrid();
                        recomputeTotals();
                        resetCustomerToWalkin();
                    }
                    showAlert('success', 'Current receipt cleared.');
                } else if (res.isDenied) {
                    window.location.href = "{{ route('sale.index', [], false) }}";
                }
            });
        } else {
            if (typeof orders !== 'undefined' && orders.length > 1) {
                orders.splice(activeOrderIndex, 1);
                orders.forEach((o, i) => o.number = i + 1);
                if (activeOrderIndex >= orders.length) activeOrderIndex = orders.length - 1;
                loadOrderState(activeOrderIndex);
                showAlert('info', 'Empty order tab removed.');
            } else {
                Swal.fire({
                    title: 'Exit Sales Screen?',
                    text: 'Return to Sales List?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#1e3a8a',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, Exit',
                    cancelButtonText: 'Stay'
                }).then((res) => {
                    if (res.isConfirmed) {
                        window.location.href = "{{ route('sale.index', [], false) }}";
                    }
                });
            }
        }
    };

    $(document).on('click', '#btnCancelReceipt', function(e) {
        handleCancelReceipt(e);
    });

    // "Save Only"
    $('#btnSaveOnly').on('click', function() {
        processSubmission('sale', function(id, res) {
            const proceedNext = () => {
                if (orders.length > 1) {
                    orders.splice(activeOrderIndex, 1);
                    orders.forEach((o, i) => o.number = i + 1);
                    if (activeOrderIndex >= orders.length) activeOrderIndex = orders.length - 1;
                    loadOrderState(activeOrderIndex);
                } else {
                    orders[0] = createEmptyOrder(1);
                    loadOrderState(0);
                    refreshInvoiceNumber();
                }
            };

            if (res && res.has_market_items && res.market_slip_url) {
                Swal.fire({
                    title: 'Sale Saved!',
                    html: `
                        <div class="text-start">
                            <p class="mb-2 text-success"><i class="fas fa-check-circle me-1"></i> Sales receipt posted to ledger and inventory deducted.</p>
                            <div class="alert alert-warning py-2 px-3 mb-0" style="font-size: 13px;">
                                <i class="fas fa-shopping-basket me-1"></i> <strong>Local Market Items:</strong><br>
                                This sale has shortage / out-of-stock items that need to be sourced from the local market. Do you want to also print a <strong>Local Market Purchase Slip</strong>?
                            </div>
                        </div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-print me-1"></i> Print Market Slip',
                    cancelButtonText: '<i class="fas fa-times me-1"></i> Don\'t Print',
                    confirmButtonColor: '#0284c7',
                    cancelButtonColor: '#64748b'
                }).then((marketRes) => {
                    if (marketRes.isConfirmed) {
                        window.open(res.market_slip_url, '_blank');
                    }
                    proceedNext();
                });
            } else {
                Swal.fire({
                    title: 'Receipt Saved!',
                    text: 'Sales receipt posted to ledger and inventory deducted.',
                    icon: 'success',
                    timer: 1400,
                    showConfirmButton: false
                }).then(() => {
                    proceedNext();
                });
            }
        });
    });

    // "Save & Print"
    $('#btnSaveAndPrint').on('click', function() {
        processSubmission('sale', function(id, res) {
            const printUrl = (res && res.receipt_url) ? res.receipt_url : ('{{ url('sales') }}/' + id + '/recepit');
            window.open(printUrl, '_blank');

            const proceedNext = () => {
                if (orders.length > 1) {
                    orders.splice(activeOrderIndex, 1);
                    orders.forEach((o, i) => o.number = i + 1);
                    if (activeOrderIndex >= orders.length) activeOrderIndex = orders.length - 1;
                    loadOrderState(activeOrderIndex);
                } else {
                    orders[0] = createEmptyOrder(1);
                    loadOrderState(0);
                    refreshInvoiceNumber();
                }
            };

            if (res && res.has_market_items && res.market_slip_url) {
                setTimeout(() => {
                    Swal.fire({
                        title: 'Local Market Slip',
                        html: `
                            <div class="text-start">
                                <div class="alert alert-warning py-2 px-3 mb-0" style="font-size: 13px;">
                                    <i class="fas fa-shopping-basket me-1"></i> <strong>Local Market Items:</strong><br>
                                    This sale has shortage items. Do you also want to print a <strong>Local Market Purchase Slip</strong>?
                                </div>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-print me-1"></i> Print Market Slip',
                        cancelButtonText: '<i class="fas fa-times me-1"></i> Don\'t Print',
                        confirmButtonColor: '#0284c7',
                        cancelButtonColor: '#64748b'
                    }).then((marketRes) => {
                        if (marketRes.isConfirmed) {
                            window.open(res.market_slip_url, '_blank');
                        }
                        proceedNext();
                    });
                }, 500);
            } else {
                setTimeout(proceedNext, 600);
            }
        });
    });

    function refreshInvoiceNumber() {
        $.ajax({
            url: '{{ route('invoice_series.generate_no', [], false) }}',
            type: 'GET',
            data: { prefix: '{{ $activePrefix ?? "INV" }}' },
            success: function(res) {
                if (res && res.invoice_no) {
                    $('#qbInvoiceNoText').text(res.invoice_no);
                    $('#inputInvoiceNo').val(res.invoice_no);
                }
            }
        });
    }

    // Top Print Dropdowns
    $('#menuPrintA4').on('click', function(e) {
        e.preventDefault();
        processSubmission('sale', function(id) {
            window.open('{{ url('sales') }}/' + id + '/invoice', '_blank');
        });
    });

    $('#menuPrintThermal').on('click', function(e) {
        e.preventDefault();
        processSubmission('sale', function(id) {
            window.open('{{ url('sales') }}/' + id + '/recepit', '_blank');
        });
    });

    $('#menuQuotation').on('click', function(e) {
        e.preventDefault();
        processSubmission('quotation', function(id) {
            window.open('{{ url('sales') }}/' + id + '/invoice?type=quotation', '_blank');
        });
    });

    // ==============================================================
    // 10. QUICK CUSTOMER MODAL AJAX SUBMISSION & ODOO INTEGRATION
    // ==============================================================
    $('#menuQuickAddCustomer, #linkQuickCustModal').on('click', function(e) {
        e.preventDefault();
        openOdooCustomerPicker($custInput.val());
    });

    $('#btnSaveAjaxCustomer').on('click', function() {
        const form = $('#ajaxAddCustomerForm');
        if (!form[0].checkValidity()) {
            form[0].reportValidity();
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: '{{ route('customers.store', [], false) }}',
            type: 'POST',
            data: form.serialize(),
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Customer');
                if (res.success && res.customer) {
                    $('#addCustomerModal').modal('hide');
                    $('#modalOdooCustomerPicker').modal('hide');
                    setCustomer(res.customer);
                    showAlert('success', 'Customer added successfully!');
                } else {
                    showAlert('error', res.message || 'Failed to save customer.');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Customer');
                showAlert('error', 'Error adding customer.');
            }
        });
    });

    // ==============================================================
    // 11. INVOICE SERIES AJAX SUBMISSION
    // ==============================================================
    $('#menuAddSeries').on('click', function(e) {
        e.preventDefault();
        $('#modalAddInvoiceSeries').modal('show');
    });

    $('#formAddInvoiceSeries').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#btnSaveSeries');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            url: "{{ route('invoice_series.store', [], false) }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                $btn.prop('disabled', false).html('Save Series');
                if (res.success) {
                    $('#modalAddInvoiceSeries').modal('hide');
                    $('#inputInvoiceNo').val(res.invoice_no);
                    $('#qbInvoiceNoBadge').text(res.invoice_no);
                    showAlert('success', `Invoice series ${res.prefix} active.`);
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('Save Series');
                showAlert('error', 'Failed to save series.');
            }
        });
    });

    // Keyboard Shortcuts (F2 Odoo Customer Screen, F3 Quick Walk-in, F9 Save) - Note: F4 is handled globally
    $(document).on('keydown', function(e) {
        if (e.key === 'F2') {
            e.preventDefault();
            openOdooCustomerPicker();
        } else if (e.key === 'F3') {
            e.preventDefault();
            openQuickWalkinModal();
        } else if (e.key === 'F9') {
            e.preventDefault();
            $('#btnSaveOnly').trigger('click');
        }
    });

    function showAlert(type, msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type,
                title: type === 'success' ? 'Success' : 'Notice',
                text: msg,
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            alert(msg);
        }
    }

    // Toggle Fullscreen (hides top ERP navbar and maximizes screen real estate)
    $('#btnToggleFullscreen').on('click', function(e) {
        e.preventDefault();
        $('body').toggleClass('qb-fullscreen-mode');
        const isFs = $('body').hasClass('qb-fullscreen-mode');
        $(this).find('i').toggleClass('fa-expand', !isFs).toggleClass('fa-compress', isFs);
        $(this).attr('title', isFs ? 'Restore Window' : 'Toggle Fullscreen');
    });

    // Auto focus search box on start
    $itemInput.focus();

    // Check if initial sample row or existing sale items exist
    @if(isset($sale) && $sale->items && count($sale->items) > 0)
        // Edit mode pre-fill
        @foreach($sale->items as $it)
            @php
                $vData = [];
                if (!empty($it->color)) {
                    $b64 = base64_decode($it->color, true);
                    $vData = ($b64 !== false) ? json_decode($b64, true) : json_decode($it->color, true);
                }
                $itemImg = ($it->product && $it->product->image) ? asset('uploads/products/' . $it->product->image) : '';
            @endphp
            addItemToGrid({
                product_id: "{{ $it->product_id }}",
                image: "{{ $itemImg }}",
                sku: "{{ $it->product->item_code ?? $it->product_id }}",
                name: "{{ $it->product_name ?? ($it->product->item_name ?? 'Item') }}",
                vendor_desc: "{{ $it->product->brand->name ?? 'Khunty' }}",
                color: "{{ $vData['color'] ?? '-' }}",
                size: "{{ $it->size_display ?? ($vData['size'] ?? '-') }}",
                qty: {{ $it->qty ?? 1 }},
                price: {{ $it->price ?? 0 }},
                discount: {{ $it->discount_percent ?? 0 }},
                p_code: "{{ $it->p_code ?? '' }}",
                rot_p_code: "{{ $it->rot_p_code ?? ($it->product->rot_p_code ?? '') }}",
                rootPrice: {{ (float)($it->product->wholesale_price ?? 0) }},
                sales_desc: "{{ $it->product_name ?? 'Khunty' }}"
            });
        @endforeach
    @endif

    // Setup Column Visibility Modal Events
    $('#modalCustomizeSalesColumns').on('show.bs.modal shown.bs.modal', function() {
        if (typeof window.syncSalesColumnsModalCards === 'function') {
            window.syncSalesColumnsModalCards();
        }
    });

    $('#salesColSelectAll').on('click', function(e) {
        e.preventDefault();
        const prefs = {};
        window.SALES_GRID_COLUMNS.forEach(function(c) {
            prefs[c.key] = true;
            window.updateSalesCardUI(c.key, true);
        });
        window.saveSalesGridColPrefs(prefs);
        window.applySalesGridColVisibility(prefs);
    });

    $('#salesColResetDefault').on('click', function(e) {
        e.preventDefault();
        const prefs = {};
        window.SALES_GRID_COLUMNS.forEach(function(c) {
            prefs[c.key] = c.default;
            window.updateSalesCardUI(c.key, c.default);
        });
        window.saveSalesGridColPrefs(prefs);
        window.applySalesGridColVisibility(prefs);
    });

    // Right-click table header anytime to open customize columns modal
    $('#qbMainGridTable thead').on('contextmenu', function(e) {
        e.preventDefault();
        $('#modalCustomizeSalesColumns').modal('show');
    });

    // Menu link from I Want To dropdown
    $('#menuCustomizeColumns').on('click', function(e) {
        e.preventDefault();
        window.openCustomizeSalesColumnsModal(e);
    });

    // Button click in banner
    $(document).on('click', '#btnCustomizeSalesColumns', function(e) {
        e.preventDefault();
        e.stopPropagation();
        window.openCustomizeSalesColumnsModal(e);
    });

    // Initial sync of cards & column styles
    if (typeof window.syncSalesColumnsModalCards === 'function') {
        window.syncSalesColumnsModalCards();
    }
    if (typeof window.applySalesGridColVisibility === 'function') {
        window.applySalesGridColVisibility();
    }

    // ==============================================================
    // 14. CARPENTER COMMISSION MODAL & ACTIONS
    // ==============================================================
    window.openCarpenterModal = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        const currentCId = $('#carpenter_id').val() || '';
        const currentType = $('#carpenter_commission_type').val() || 'percentage';
        const currentRate = parseFloat($('#carpenter_commission_rate').val()) || 0;

        $('#modal_carpenter_id').val(currentCId);
        $('#modal_carpenter_comm_type').val(currentType);
        $('#modal_carpenter_comm_rate').val(currentRate);
        $('#modal_comm_unit_symbol').text(currentType === 'fixed' ? 'Rs.' : '%');

        updateCarpenterPreview();
        $('#modalCarpenterCommission').modal('show');
    };

    function updateCarpenterPreview() {
        let total = 0;
        if (typeof gridRows !== 'undefined' && Array.isArray(gridRows)) {
            total = gridRows.reduce((sum, r) => sum + (parseFloat(r.total) || 0), 0);
        } else {
            total = parseFloat($('#qbAmountDueVal').text().replace(/,/g, '')) || 0;
        }

        const type = $('#modal_carpenter_comm_type').val();
        const val = parseFloat($('#modal_carpenter_comm_rate').val()) || 0;

        let estComm = 0;
        if (type === 'percentage') {
            estComm = (total * val) / 100;
        } else {
            estComm = val;
        }

        $('#modal_carp_sale_total').text('Rs. ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
        $('#modal_carp_est_commission').text('Rs. ' + estComm.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    }

    $('#modal_carpenter_id').on('change', function() {
        const $opt = $(this).find('option:selected');
        if ($opt.val()) {
            const defType = $opt.data('type') || 'percentage';
            const defRate = parseFloat($opt.data('rate')) || 0;
            $('#modal_carpenter_comm_type').val(defType);
            $('#modal_carpenter_comm_rate').val(defRate);
            $('#modal_comm_unit_symbol').text(defType === 'fixed' ? 'Rs.' : '%');
        }
        updateCarpenterPreview();
    });

    $('#modal_carpenter_comm_type').on('change', function() {
        const type = $(this).val();
        $('#modal_comm_unit_symbol').text(type === 'fixed' ? 'Rs.' : '%');
        updateCarpenterPreview();
    });

    $('#modal_carpenter_comm_rate').on('input', function() {
        updateCarpenterPreview();
    });

    $('#btnApplyCarpenterCommission').on('click', function() {
        const cId = $('#modal_carpenter_id').val();
        const cType = $('#modal_carpenter_comm_type').val();
        const cRate = parseFloat($('#modal_carpenter_comm_rate').val()) || 0;
        const $opt = $('#modal_carpenter_id').find('option:selected');
        const cName = $opt.val() ? ($opt.data('name') || $opt.text().trim().split('(')[0].trim()) : '';

        let total = 0;
        if (typeof gridRows !== 'undefined' && Array.isArray(gridRows)) {
            total = gridRows.reduce((sum, r) => sum + (parseFloat(r.total) || 0), 0);
        } else {
            total = parseFloat($('#qbAmountDueVal').text().replace(/,/g, '')) || 0;
        }

        let cAmount = 0;
        if (cType === 'percentage') {
            cAmount = (total * cRate) / 100;
        } else {
            cAmount = cRate;
        }

        if (cId && parseInt(cId) > 0) {
            $('#carpenter_id').val(cId);
            $('#carpenter_commission_type').val(cType);
            $('#carpenter_commission_rate').val(cRate);
            $('#carpenter_commission_amount').val(cAmount.toFixed(2));

            // Update button UI
            $('#carpenterBtnText').text(cName.length > 10 ? cName.substring(0, 10) + '...' : cName);
            const badgeText = cType === 'fixed' ? ('Rs.' + cRate) : (cRate + '%');
            $('#carpenterActiveBadge').removeClass('d-none').text(badgeText);
            $('#btnCarpenterCommission').addClass('border-success text-success');

            // Save in active order tab state
            if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
                orders[activeOrderIndex].carpenter = {
                    id: cId,
                    type: cType,
                    rate: cRate,
                    amount: cAmount.toFixed(2),
                    name: cName
                };
            }

            showAlert('success', `Carpenter ${cName} commission set (${badgeText})`);
        } else {
            // Cleared
            $('#carpenter_id').val('');
            $('#carpenter_commission_type').val('percentage');
            $('#carpenter_commission_rate').val('0');
            $('#carpenter_commission_amount').val('0');

            $('#carpenterBtnText').text('Carpenter');
            $('#carpenterActiveBadge').addClass('d-none');
            $('#btnCarpenterCommission').removeClass('border-success text-success');

            if (typeof orders !== 'undefined' && orders[activeOrderIndex]) {
                orders[activeOrderIndex].carpenter = {
                    id: '',
                    type: 'percentage',
                    rate: '0',
                    amount: '0',
                    name: 'Carpenter'
                };
            }
        }

        $('#modalCarpenterCommission').modal('hide');
    });

    $('#btnClearCarpenterCommission').on('click', function() {
        $('#modal_carpenter_id').val('');
        $('#modal_carpenter_comm_rate').val('0');
        $('#btnApplyCarpenterCommission').trigger('click');
    });

    // Quick Add Carpenter Modal Handlers
    $('#btnOpenAddCarpenterModal').on('click', function() {
        $('#modalCarpenterCommission').modal('hide');
        $('#formQuickAddCarpenter')[0].reset();
        $('#modalQuickAddCarpenter').modal('show');
    });

    $('#btnCancelQuickCarpenter').on('click', function() {
        $('#modalQuickAddCarpenter').modal('hide');
        $('#modalCarpenterCommission').modal('show');
    });

    $('#btnSaveQuickCarpenter').on('click', function() {
        const name = $('#quick_carp_name').val().trim();
        if (!name) {
            Swal.fire('Required', 'Please enter Carpenter Name.', 'warning');
            return;
        }

        const phone = $('#quick_carp_phone').val().trim();
        const cnic = $('#quick_carp_cnic').val().trim();
        const type = $('#quick_carp_type').val();
        const rate = parseFloat($('#quick_carp_rate').val()) || 0;
        const address = $('#quick_carp_address').val().trim();

        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Saving...');

        $.ajax({
            url: "{{ route('carpenters.ajax_store') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                phone: phone,
                cnic: cnic,
                default_commission_type: type,
                default_commission_rate: rate,
                address: address
            },
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Carpenter');
                if (res.success && res.carpenter) {
                    const c = res.carpenter;
                    const phoneText = c.phone ? ` (${c.phone})` : '';
                    const newOpt = `<option value="${c.id}" data-type="${c.default_commission_type}" data-rate="${c.default_commission_rate}" data-name="${c.name}" data-phone="${c.phone || ''}" selected>${c.name}${phoneText}</option>`;
                    $('#modal_carpenter_id').append(newOpt);
                    $('#modal_carpenter_id').val(c.id).trigger('change');

                    $('#modalQuickAddCarpenter').modal('hide');
                    $('#modalCarpenterCommission').modal('show');
                    showAlert('success', `Carpenter ${c.name} added successfully!`);
                } else {
                    Swal.fire('Error', res.message || 'Failed to save carpenter.', 'error');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Save Carpenter');
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save carpenter.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    // ==============================================================
    // QUICKBOOKS POS & ODOO ERP: CHOOSE UNIT OF MEASURE MODAL (ADD SALE)
    // ==============================================================
    let activeUomAddSaleRowUid = null;
    let selectedAddSaleUomChoice = null;

    function buildQbUomCardHtml(u, idx, isSelected, ratioText, uRatio, uPrice, uWholesale, isDefaultSell, stockInUnit) {
        return `
            <div class="qb-uom-card-item ${isSelected ? 'active' : ''}" 
                 data-unit-name="${escapeHtml(u.name)}" 
                 data-ratio="${uRatio}" 
                 data-price="${uPrice}" 
                 data-wholesale="${uWholesale}" 
                 data-cost="${parseFloat(u.cost || 0)}" 
                 data-barcode="${escapeHtml(u.barcode || u.upc || '')}" 
                 data-index="${idx}">
                <div class="qb-uom-left-zone">
                    <div class="qb-uom-radio-wrap">
                        <i class="${isSelected ? 'fas fa-check-circle text-primary' : 'far fa-circle text-muted'} qb-uom-check-icon"></i>
                    </div>
                    <div class="qb-uom-info-wrap">
                        <div class="qb-uom-name-badge-row">
                            <span class="qb-uom-unit-name">${escapeHtml(u.name)}</span>
                            <span class="qb-uom-ratio-badge ${isSelected ? 'active' : ''}">
                                ${ratioText}
                            </span>
                            ${isDefaultSell ? '<span class="qb-uom-default-badge">Default Sell</span>' : ''}
                        </div>
                        ${u.barcode ? `
                            <div class="qb-uom-barcode-row">
                                <i class="fas fa-barcode"></i>
                                <span>${escapeHtml(u.barcode)}</span>
                            </div>
                        ` : ''}
                    </div>
                </div>
                <div class="qb-uom-price-col">
                    ${(stockInUnit !== undefined && stockInUnit !== null) ? `
                        <div class="qb-uom-stock-hint">
                            <i class="fas fa-boxes"></i> Avail: <b>${stockInUnit}</b> ${escapeHtml(u.name)}
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }

    // Open UoM Modal during Item Addition Pipeline (Step 0)
    function showChooseUomModal(meta) {
        activeUomAddSaleRowUid = null; // New item pipeline mode
        selectedAddSaleUomChoice = null;

        $('#qbAddSaleModalProductName').text(meta.name || 'Item');
        $('#qbAddSaleModalProductSku').text(meta.sku || '-');

        let varText = [];
        if (meta.attribute && meta.attribute !== '-') varText.push(meta.attribute);
        if (meta.size && meta.size !== '-') varText.push(meta.size);
        $('#qbAddSaleModalProductVariant').text(varText.length ? varText.join(' / ') : 'Standard');

        const baseUnit = meta.baseUnitName || meta.unit || 'Pcs';
        const totalPieces = meta.stock || 0;
        $('#qbAddSaleModalProductStock').text(totalPieces + ' ' + baseUnit);

        const $container = $('#qbAddSaleModalUnitsContainer').empty();

        let defaultUnitChoice = null;

        meta.uomUnits.forEach((u, idx) => {
            const uRatio = parseFloat(u.ratio) || 1;
            const isBase = (uRatio === 1) || (u.is_base === true);
            const ratioText = isBase ? 'Base Unit (1.0)' : `1 ${u.name} = ${uRatio} ${baseUnit}`;

            // Determine unit price
            let uPrice = 0;
            if (u.price && parseFloat(u.price) > 0) {
                uPrice = parseFloat(u.price);
            } else {
                const baseP = (meta.basePrice !== undefined && meta.basePrice > 0) ? meta.basePrice : (meta.price || 0);
                uPrice = baseP * uRatio;
            }

            // Determine unit root price (wholesale floor - never purchase cost)
            let uWholesale = 0;
            if (u.wholesale && parseFloat(u.wholesale) > 0) {
                uWholesale = parseFloat(u.wholesale);
            } else {
                const baseR = (meta.baseRootPrice !== undefined && meta.baseRootPrice > 0) ? meta.baseRootPrice : (meta.rootPrice || 0);
                uWholesale = baseR * uRatio;
            }

            const stockInUnit = (totalPieces > 0 && uRatio > 0) 
                ? (isBase ? totalPieces : (totalPieces / uRatio).toFixed(2).replace(/\.?0+$/, '')) 
                : 0;

            const isDefaultSell = (meta.uomSellUnit && meta.uomSellUnit.toLowerCase() === u.name.toLowerCase());
            let isSelected = false;
            if (meta.uomName && meta.uomName.toLowerCase() === u.name.toLowerCase()) {
                isSelected = true;
            } else if (!meta.uomName && isDefaultSell) {
                isSelected = true;
            } else if (!meta.uomName && !defaultUnitChoice && isBase) {
                isSelected = true;
            }

            if (isSelected) {
                defaultUnitChoice = {
                    name: u.name,
                    ratio: uRatio,
                    price: uPrice,
                    wholesale: uWholesale,
                    barcode: u.barcode || u.upc || '',
                    stockInUnit: stockInUnit
                };
            }

            const cardHtml = buildQbUomCardHtml(u, idx, isSelected, ratioText, uRatio, uPrice, uWholesale, isDefaultSell, stockInUnit);
            $container.append(cardHtml);
        });

        if (!defaultUnitChoice && meta.uomUnits.length > 0) {
            const firstCard = $container.find('.qb-uom-card-item').first();
            firstCard.addClass('active');
            firstCard.find('.qb-uom-check-icon').removeClass('far fa-circle text-muted').addClass('fas fa-check-circle text-primary');
            firstCard.find('.qb-uom-ratio-badge').addClass('active');
            defaultUnitChoice = {
                name: firstCard.data('unit-name'),
                ratio: parseFloat(firstCard.data('ratio')) || 1,
                price: parseFloat(firstCard.data('price')) || 0,
                wholesale: parseFloat(firstCard.data('wholesale')) || 0,
                barcode: firstCard.data('barcode') || ''
            };
        }

        selectedAddSaleUomChoice = defaultUnitChoice;

        $('#btnConfirmQbAddSaleUomChoice').html('<i class="fas fa-arrow-right" style="margin-right: 6px;"></i> Continue to Price');
        $('#qbChooseUomModalAddSale').modal('show');
        $('#qbChooseUomModalAddSale').one('shown.bs.modal', function() {
            $('#btnConfirmQbAddSaleUomChoice').focus();
        });
    }

    // Open UoM Modal when changing unit on an existing row in Grid Table
    $(document).on('click', '.btn-open-choose-uom-addsale', function(e) {
        e.stopPropagation();
        const uid = $(this).data('uid');
        const row = gridRows.find(r => r.uid === uid);
        if (!row || !row.uomUnits || row.uomUnits.length === 0) return;

        activeUomAddSaleRowUid = uid;
        selectedAddSaleUomChoice = null;

        $('#qbAddSaleModalProductName').text(row.itemName);
        $('#qbAddSaleModalProductSku').text(row.itemNumber || '-');

        let varText = [];
        if (row.attribute && row.attribute !== '-') varText.push(row.attribute);
        if (row.size && row.size !== '-') varText.push(row.size);
        $('#qbAddSaleModalProductVariant').text(varText.length ? varText.join(' / ') : 'Standard');
        $('#qbAddSaleModalProductStock').text(row.stock + ' Pcs');

        const $container = $('#qbAddSaleModalUnitsContainer').empty();

        row.uomUnits.forEach((u, idx) => {
            const isSelected = (row.uomName && row.uomName.toLowerCase() === u.name.toLowerCase());
            const uRatio = parseFloat(u.ratio) || 1;
            const isBase = (uRatio === 1) || (u.is_base === true);
            const ratioText = isBase ? 'Base Unit (1.0)' : `1 ${u.name} = ${uRatio} Base`;

            let uPrice = 0;
            if (u.price && parseFloat(u.price) > 0) {
                uPrice = parseFloat(u.price);
            } else if (row.basePrice > 0) {
                uPrice = row.basePrice * uRatio;
            } else {
                uPrice = row.price;
            }

            let uWholesale = 0;
            if (u.wholesale && parseFloat(u.wholesale) > 0) {
                uWholesale = parseFloat(u.wholesale);
            } else if (row.baseRootPrice > 0) {
                uWholesale = row.baseRootPrice * uRatio;
            } else {
                uWholesale = row.rootPrice;
            }

            if (isSelected) {
                selectedAddSaleUomChoice = {
                    name: u.name,
                    ratio: uRatio,
                    price: uPrice,
                    wholesale: uWholesale,
                    barcode: u.barcode || u.upc || ''
                };
            }

            const cardHtml = buildQbUomCardHtml(u, idx, isSelected, ratioText, uRatio, uPrice, uWholesale, false, null);
            $container.append(cardHtml);
        });

        $('#btnConfirmQbAddSaleUomChoice').html('<i class="fas fa-check" style="margin-right: 6px;"></i> Apply Unit Change');
        $('#qbChooseUomModalAddSale').modal('show');
    });

    // Card selection click
    $(document).on('click', '.qb-uom-card-item', function() {
        $('#qbAddSaleModalUnitsContainer .qb-uom-card-item').removeClass('active');
        $('#qbAddSaleModalUnitsContainer .qb-uom-check-icon')
            .removeClass('fas fa-check-circle text-primary')
            .addClass('far fa-circle text-muted');
        $('#qbAddSaleModalUnitsContainer .qb-uom-ratio-badge').removeClass('active');

        $(this).addClass('active');
        $(this).find('.qb-uom-check-icon')
            .removeClass('far fa-circle text-muted')
            .addClass('fas fa-check-circle text-primary');
        $(this).find('.qb-uom-ratio-badge').addClass('active');

        selectedAddSaleUomChoice = {
            name: $(this).data('unit-name'),
            ratio: parseFloat($(this).data('ratio')) || 1,
            price: parseFloat($(this).data('price')) || 0,
            wholesale: parseFloat($(this).data('wholesale')) || 0,
            barcode: $(this).data('barcode') || ''
        };
    });

    // Double click on card: instant confirm & proceed
    $(document).on('dblclick', '.qb-uom-card-item', function(e) {
        e.preventDefault();
        $(this).trigger('click');
        confirmUomChoiceAndProceed();
    });

    // Confirm button click
    $('#btnConfirmQbAddSaleUomChoice').on('click', function() {
        confirmUomChoiceAndProceed();
    });

    // Cancel / Close buttons
    $('#btnCancelQbAddSaleUom, #btnUomModalClose').on('click', function() {
        $('#qbChooseUomModalAddSale').modal('hide');
        pendingSaleItem = null;
        activeUomAddSaleRowUid = null;
        selectedAddSaleUomChoice = null;
        $itemInput.focus();
    });

    // Keyboard navigation in UoM Modal
    $(document).on('keydown', function(e) {
        if (!$('#qbChooseUomModalAddSale').is(':visible')) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const $cards = $('#qbAddSaleModalUnitsContainer .qb-uom-card-item');
            if (!$cards.length) return;
            const curIdx = $cards.index($cards.filter('.active'));
            const nextIdx = (curIdx + 1) % $cards.length;
            $cards.eq(nextIdx).trigger('click');
            if ($cards.eq(nextIdx)[0]) {
                $cards.eq(nextIdx)[0].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            const $cards = $('#qbAddSaleModalUnitsContainer .qb-uom-card-item');
            if (!$cards.length) return;
            const curIdx = $cards.index($cards.filter('.active'));
            const prevIdx = (curIdx - 1 + $cards.length) % $cards.length;
            $cards.eq(prevIdx).trigger('click');
            if ($cards.eq(prevIdx)[0]) {
                $cards.eq(prevIdx)[0].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            confirmUomChoiceAndProceed();
        } else if (e.key === 'Escape') {
            e.preventDefault();
            $('#btnCancelQbAddSaleUom').click();
        }
    });

    function confirmUomChoiceAndProceed() {
        if (!selectedAddSaleUomChoice) {
            if (typeof Swal !== 'undefined') Swal.fire('Select Unit', 'Please select a unit of measure.', 'warning');
            return;
        }

        if (activeUomAddSaleRowUid) {
            // Updating an existing row in the grid table
            const row = gridRows.find(r => r.uid === activeUomAddSaleRowUid);
            if (row) {
                applyUomSelectionToRow(
                    row,
                    selectedAddSaleUomChoice.name,
                    selectedAddSaleUomChoice.ratio,
                    selectedAddSaleUomChoice.price,
                    selectedAddSaleUomChoice.wholesale
                );
            }
            $('#qbChooseUomModalAddSale').modal('hide');
            activeUomAddSaleRowUid = null;
            selectedAddSaleUomChoice = null;
            return;
        }

        // New item addition pipeline!
        if (!pendingSaleItem) {
            $('#qbChooseUomModalAddSale').modal('hide');
            return;
        }

        // Apply chosen unit to pendingSaleItem
        pendingSaleItem.uomName = selectedAddSaleUomChoice.name;
        pendingSaleItem.uomRatio = selectedAddSaleUomChoice.ratio;
        pendingSaleItem.unit = selectedAddSaleUomChoice.name;

        // Determine price for this unit
        let unitPrice = 0;
        if (selectedAddSaleUomChoice.price > 0) {
            unitPrice = selectedAddSaleUomChoice.price;
        } else {
            const baseP = (pendingSaleItem.basePrice !== undefined && pendingSaleItem.basePrice > 0) 
                ? pendingSaleItem.basePrice 
                : (pendingSaleItem.price || 0);
            unitPrice = baseP * selectedAddSaleUomChoice.ratio;
        }

        // Determine root price (wholesale floor for this unit)
        let unitRootPrice = 0;
        if (selectedAddSaleUomChoice.wholesale > 0) {
            unitRootPrice = selectedAddSaleUomChoice.wholesale;
        } else {
            const baseR = (pendingSaleItem.baseRootPrice !== undefined && pendingSaleItem.baseRootPrice > 0) 
                ? pendingSaleItem.baseRootPrice 
                : (pendingSaleItem.rootPrice || 0);
            unitRootPrice = baseR * selectedAddSaleUomChoice.ratio;
        }

        pendingSaleItem.price = unitPrice;
        pendingSaleItem.rootPrice = unitRootPrice;
        if (selectedAddSaleUomChoice.barcode) {
            pendingSaleItem.unitUpc = selectedAddSaleUomChoice.barcode;
        }

        // Recalculate pCode and rotCode for this unit price
        if (typeof window.encodeToPCode === 'function') {
            if (unitPrice > 0) pendingSaleItem.pCode = window.encodeToPCode(unitPrice);
            if (unitRootPrice > 0) pendingSaleItem.rotCode = window.encodeToPCode(unitRootPrice);
        }

        // Hide UoM modal and transition smoothly to Step 1 (Price Modal)
        let fired = false;
        function openPriceModal() {
            if (fired) return;
            fired = true;
            showZeroPriceModal(pendingSaleItem);
        }

        $('#qbChooseUomModalAddSale').one('hidden.bs.modal', function() {
            setTimeout(openPriceModal, 40);
        });
        $('#qbChooseUomModalAddSale').modal('hide');
        setTimeout(openPriceModal, 220); // Fallback
    }

    // Initial render of Odoo POS order tabs
    renderOrderTabs();

    // Auto-open Accept Return modal if ?return_invoice=xxx is in URL
    const urlParams = new URLSearchParams(window.location.search);
    const retInv = urlParams.get('return_invoice');
    if (retInv) {
        setTimeout(() => {
            $('#returnSearchInvoiceNo').val(retInv);
            $('#modalAcceptReturn').modal('show');
            setTimeout(() => {
                $('#btnSearchReturnReceipt').click();
            }, 300);
        }, 500);
    }
});
</script>
@endsection
