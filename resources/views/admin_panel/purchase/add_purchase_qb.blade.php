@extends('admin_panel.layout.app')

@section('content')
<script>document.body.classList.add('qb-fullscreen-mode');</script>
<style>
    /* ==========================================================
       QUICKBOOKS POS STYLE — PURCHASE INVOICE & PURCHASE ORDER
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

    body.qb-fullscreen-mode .rt_nav_header {
        display: none !important;
    }
    body.qb-fullscreen-mode .app-page-body {
        height: 100vh !important;
        max-height: 100vh !important;
    }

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
        overflow: hidden !important;
    }

    /* 1. Top Navy Title Bar */
    .qb-pur-title-bar {
        height: 36px !important;
        min-height: 36px !important;
        flex: 0 0 36px !important;
        background: linear-gradient(180deg, #1b4273 0%, #123055 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 10px 0 12px;
        user-select: none;
        border-bottom: 1px solid #0a192b;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }

    .qb-pur-title-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .qb-pur-title-text {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        color: #ffffff;
        white-space: nowrap;
    }

    .qb-pur-mode-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        background: rgba(56, 189, 248, 0.22);
        border: 1px solid rgba(125, 211, 252, 0.5);
        color: #e0f2fe;
        white-space: nowrap;
    }
    .qb-pur-mode-badge.is-draft {
        background: rgba(245, 158, 11, 0.28);
        border-color: rgba(252, 211, 77, 0.6);
        color: #fef3c7;
    }

    .qb-pur-inv-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 800;
        background: #ffffff;
        color: #0f2744;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .qb-win-tool-btn {
        width: 22px;
        height: 20px;
        background: #234d7c;
        border: 1px solid #123257;
        border-radius: 2px;
        color: #ffffff;
        font-size: 11px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
        padding: 0;
    }
    .qb-win-tool-btn:hover {
        background: #3970b1;
        color: #ffffff;
    }

    .qb-win-close-btn {
        width: 22px;
        height: 20px;
        background: #c34343;
        border: 1px solid #7a1e1e;
        border-radius: 2px;
        color: #ffffff;
        font-size: 13px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
    }
    .qb-win-close-btn:hover {
        background: #e02424;
        color: #ffffff;
    }

    /* 2. Steel-Blue Toolbar */
    .qb-pur-toolbar {
        min-height: 40px !important;
        flex: 0 0 auto !important;
        background: linear-gradient(180deg, #dce5f1 0%, #cbd8e8 100%);
        border-bottom: 1px solid #9cb1ca;
        display: flex;
        align-items: center;
        padding: 5px 10px;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .qb-btn-iwantto {
        background: linear-gradient(180deg, #5cb85c 0%, #398439 100%);
        border: 1px solid #2b672b;
        border-radius: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.2);
        color: #ffffff;
        font-weight: 700;
        font-size: 13.5px;
        padding: 4px 11px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        height: 29px;
    }
    .qb-btn-iwantto:hover {
        filter: brightness(1.07);
        color: #ffffff;
    }

    .qb-iwantto-menu {
        position: relative;
        flex-shrink: 0;
    }
    .qb-iwantto-dropdown {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        min-width: 220px;
        background: #ffffff;
        border: 1px solid #7c98b9;
        border-radius: 4px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.24);
        z-index: 2600;
        display: none;
        padding: 4px 0;
    }
    .qb-iwantto-dropdown.show {
        display: block;
    }
    .qb-iwantto-dropdown a,
    .qb-iwantto-dropdown button {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 6px 12px;
        border: none;
        background: transparent;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }
    .qb-iwantto-dropdown a:hover,
    .qb-iwantto-dropdown button:hover {
        background: #dbeafe;
        color: #0f2744;
    }
    .qb-iwantto-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 3px 0;
    }

    .qb-search-wrap {
        position: relative;
        flex: 1 1 320px;
        min-width: 200px;
    }
    .qb-search-input {
        width: 100%;
        height: 29px;
        padding: 2px 30px 2px 9px;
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
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }
    .qb-search-input::placeholder {
        color: #64748b;
        font-style: italic;
        font-size: 12.5px;
    }
    .qb-search-icon {
        position: absolute;
        right: 9px;
        top: 50%;
        transform: translateY(-50%);
        color: #4b78aa;
        font-size: 12px;
        pointer-events: none;
    }

    .qb-toolbar-select-group {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }
    .qb-toolbar-label {
        font-size: 12px;
        font-weight: 700;
        color: #193452;
        white-space: nowrap;
        margin: 0;
    }
    .qb-toolbar-select {
        height: 29px;
        padding: 2px 8px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #8ca4c3;
        border-radius: 3px;
        min-width: 170px;
        max-width: 240px;
        outline: none;
    }
    .qb-toolbar-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }

    /* Product Search Autocomplete Dropdown */
    .qb-pur-search-dropdown {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        width: calc(100vw - 140px);
        max-width: 1120px;
        min-width: 680px;
        max-height: 410px;
        background: #ffffff;
        border: 1.5px solid #64748b;
        border-radius: 4px;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.32);
        z-index: 2500;
        display: none;
        overflow: hidden;
    }
    .qb-pur-search-scroll {
        max-height: 375px;
        overflow-y: auto;
        overflow-x: auto;
    }
    .qb-pur-dd-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
        margin: 0;
    }
    .qb-pur-dd-table thead th {
        background: linear-gradient(180deg, #edf2f7 0%, #cbd5e1 100%);
        border-bottom: 2px solid #64748b;
        border-right: 1px solid #94a3b8;
        color: #0f172a;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        height: 26px;
        text-align: left;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 5;
    }
    .qb-pur-dd-table tbody tr {
        cursor: pointer;
    }
    .qb-pur-dd-table tbody tr:nth-child(odd) td {
        background: #ffffff;
    }
    .qb-pur-dd-table tbody tr:nth-child(even) td {
        background: #edf4fc;
    }
    .qb-pur-dd-table tbody tr:hover td,
    .qb-pur-dd-table tbody tr.selected td {
        background: #bfdbfe !important;
    }
    .qb-pur-dd-table tbody td {
        padding: 4px 8px;
        border-bottom: 1px solid #cbd5e1;
        border-right: 1px solid #e2e8f0;
        font-size: 13.5px;
        color: #0f172a;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* 3. Vendor Status Banner */
    .qb-vendor-banner {
        min-height: 36px !important;
        flex: 0 0 auto !important;
        background: #fbfdff;
        border-bottom: 1px solid #cbd7e6;
        padding: 3px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qb-vendor-info {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }
    .qb-vendor-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1b4273 0%, #2566b0 100%);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        text-transform: uppercase;
    }
    .qb-vendor-name {
        font-size: 15px;
        font-weight: 800;
        color: #0f2744;
        text-transform: capitalize;
        line-height: 1.15;
    }
    .qb-vendor-meta {
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        line-height: 1.15;
    }
    .qb-banner-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .qb-banner-field {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 700;
        color: #1e3a5f;
    }
    .qb-banner-input {
        height: 26px;
        padding: 2px 7px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0f172a;
        background: #ffffff;
        border: 1px solid #9cb1ca;
        border-radius: 3px;
        outline: none;
    }
    .qb-banner-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
    }

    /* Form Wrapper */
    #purchaseQbForm {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
    }

    /* 4. Main Split: Sidebar & Grid */
    .qb-main-split {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        display: flex !important;
        overflow: hidden !important;
        background: #ffffff;
    }

    .qb-pur-sidebar {
        width: clamp(146px, 11.5vw, 178px) !important;
        flex: 0 0 clamp(146px, 11.5vw, 178px) !important;
        background: linear-gradient(180deg, #dce5f1 0%, #cbd8e8 100%);
        border-right: 1px solid #9cb1ca;
        padding: 8px 6px;
        display: flex;
        flex-direction: column;
        gap: 7px;
        overflow-y: auto;
    }

    .qb-side-btn {
        background: linear-gradient(180deg, #4f96e2 0%, #2566b0 100%);
        border: 1px solid #1a4d87;
        border-radius: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 2px 3px rgba(0, 0, 0, 0.2);
        color: #ffffff !important;
        font-weight: 700;
        font-size: clamp(12px, 0.85vw, 13.5px) !important;
        text-align: center;
        padding: 8px 6px;
        cursor: pointer;
        user-select: none;
        line-height: 1.25;
        text-decoration: none;
        display: block;
        width: 100%;
    }
    .qb-side-btn:hover {
        filter: brightness(1.09);
        text-decoration: none;
    }
    .qb-side-btn:active {
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.35);
    }

    .qb-side-btn.qb-side-btn-danger {
        background: linear-gradient(180deg, #d9534f 0%, #b52b27 100%);
        border-color: #8b1e1b;
    }

    .qb-side-spacer {
        flex: 1 1 auto;
    }

    .qb-side-tip {
        background: rgba(255, 255, 255, 0.65);
        border: 1px solid #9cb1ca;
        border-radius: 4px;
        padding: 7px;
        font-size: 11px;
        color: #1e3a5f;
        line-height: 1.35;
    }

    /* Table Pane */
    .qb-table-pane {
        flex: 1 1 0% !important;
        min-width: 0 !important;
        min-height: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        background: #ffffff;
    }

    .qb-table-scroll {
        flex: 1 1 0% !important;
        min-height: 0 !important;
        overflow-y: auto !important;
        overflow-x: auto !important;
        background: #ffffff;
    }

    .qb-pur-table {
        width: 100% !important;
        min-width: 780px;
        border-collapse: collapse !important;
        table-layout: auto !important;
    }

    .qb-pur-table thead th {
        background: linear-gradient(180deg, #f7f9fc 0%, #e2eaf3 100%);
        border-bottom: 1px solid #aebfd4;
        border-right: 1px solid #c9d7e5;
        color: #193452;
        font-size: 1rem;
        font-weight: 700;
        height: 28px !important;
        padding: 2px 7px !important;
        line-height: 1.1 !important;
        text-align: left;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .qb-pur-table thead th.text-end {
        text-align: right !important;
    }

    .qb-pur-table tbody td {
        padding: 3px 7px !important;
        line-height: 1.2 !important;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #edf2f7;
        font-size: 1rem;
        color: #1a202c;
        vertical-align: middle;
        white-space: nowrap;
    }

    .qb-pur-table tbody tr.qb-row-odd td {
        background-color: #ffffff;
    }
    .qb-pur-table tbody tr.qb-row-even td {
        background-color: #dce8f8;
    }
    .qb-pur-table tbody tr[data-uid]:hover td {
        background-color: #dbeafe;
    }
    .qb-pur-table tbody tr.qb-active-row td {
        background-color: #d5eed7 !important;
        color: #111827 !important;
    }

    .qb-pur-table th.col-item-no, .qb-pur-table td.col-item-no { width: 110px; min-width: 90px; }
    .qb-pur-table th.col-prod-name, .qb-pur-table td.col-prod-name { min-width: 240px; font-weight: 700; white-space: normal; }
    .qb-pur-table th.col-unit, .qb-pur-table td.col-unit { width: 115px; min-width: 100px; }
    .qb-pur-table th.col-qty, .qb-pur-table td.col-qty { width: 95px; min-width: 85px; text-align: right; }
    .qb-pur-table th.col-cost, .qb-pur-table td.col-cost { width: 120px; min-width: 105px; text-align: right; }
    .qb-pur-table th.col-disc, .qb-pur-table td.col-disc { width: 90px; min-width: 80px; text-align: right; }
    .qb-pur-table th.col-ext, .qb-pur-table td.col-ext { width: 125px; min-width: 110px; text-align: right; font-weight: 800; }

    .qb-inline-input,
    .qb-inline-select {
        width: 100%;
        height: 26px;
        padding: 1px 5px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #0f172a;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid transparent;
        border-radius: 3px;
        outline: none;
    }
    .qb-inline-input:hover,
    .qb-inline-select:hover {
        border-color: #94a3b8;
        background: #ffffff;
    }
    .qb-inline-input:focus,
    .qb-inline-select:focus {
        border-color: #2563eb;
        background: #ffffff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.22);
    }
    .qb-inline-num {
        text-align: right;
    }

    /* In-row action bar */
    .qb-inrow-actionbar {
        background: #d5eed7;
        padding: 4px 8px;
        border-bottom: 1px solid #b7dcbb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .qb-row-btn {
        background: linear-gradient(180deg, #5398e0 0%, #266cb7 100%);
        border: 1px solid #1b508d;
        border-radius: 3px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 11.5px;
        padding: 2px 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 1px 2px rgba(0, 0, 0, 0.15);
    }
    .qb-row-btn:hover {
        filter: brightness(1.1);
    }
    .qb-row-btn.qb-row-btn-del {
        background: linear-gradient(180deg, #e05d5d 0%, #b91c1c 100%);
        border-color: #7f1d1d;
    }

    .qb-empty-state td {
        padding: 48px 16px !important;
        text-align: center;
        color: #64748b !important;
        background: #ffffff !important;
        font-size: 14px !important;
        border-right: none !important;
    }

    /* 5. Totals Ribbon */
    .qb-pay-strip {
        flex: 0 0 auto !important;
        padding: 6px 12px;
        background: #eef2ff;
        border-top: 1px solid #c7d2fe;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qb-pay-modes {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }
    .qb-pay-btn {
        height: 28px;
        padding: 0 11px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 5px;
        border: 1px solid #94a3b8;
        background: #ffffff;
        color: #1e293b;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.12s ease;
    }
    .qb-pay-btn:hover { background: #f1f5f9; }
    .qb-pay-btn.is-active[data-paymode="credit"] {
        background: #dc2626;
        border-color: #b91c1c;
        color: #ffffff;
    }
    .qb-pay-btn.is-active[data-paymode="full"] {
        background: #16a34a;
        border-color: #15803d;
        color: #ffffff;
    }
    .qb-pay-btn.is-active[data-paymode="partial"] {
        background: #2563eb;
        border-color: #1d4ed8;
        color: #ffffff;
    }
    .qb-pay-fields {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qb-pay-select {
        height: 28px;
        min-width: 155px;
        padding: 2px 8px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #9cb1ca;
        border-radius: 4px;
        background: #ffffff;
        color: #0f172a;
    }
    .qb-pay-due-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 28px;
        padding: 0 10px;
        border-radius: 4px;
        font-size: 12.5px;
        font-weight: 700;
        background: #fee2e2;
        border: 1px solid #fca5a5;
        color: #991b1b;
        white-space: nowrap;
    }
    .qb-pay-due-badge.is-paid {
        background: #dcfce7;
        border-color: #86efac;
        color: #166534;
    }

    .qb-totals-ribbon {
        flex: 0 0 auto !important;
        padding: 6px 12px;
        background: #f8fafc;
        border-top: 1px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .qb-note-wrap {
        display: flex;
        align-items: center;
        gap: 7px;
        flex: 1 1 260px;
        max-width: 480px;
    }
    .qb-note-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }
    .qb-note-input {
        flex: 1;
        height: 28px;
        padding: 2px 8px;
        font-size: 13px;
        border: 1px solid #9cb1ca;
        border-radius: 3px;
        background: #ffffff;
        color: #0f172a;
        outline: none;
    }
    .qb-note-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
    }

    .qb-fin-strip {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .qb-fin-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
        color: #334155;
    }
    .qb-fin-lbl {
        font-weight: 700;
        color: #475569;
    }
    .qb-fin-val {
        font-weight: 800;
        color: #0f172a;
    }
    .qb-fin-input {
        width: 90px;
        height: 27px;
        padding: 2px 6px;
        text-align: right;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #9cb1ca;
        border-radius: 3px;
        background: #ffffff;
        color: #0f172a;
        outline: none;
    }
    .qb-fin-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
    }
    .qb-net-total-box {
        display: inline-flex;
        align-items: baseline;
        gap: 6px;
        background: #eff6ff;
        border: 1px solid #93c5fd;
        border-radius: 4px;
        padding: 2px 10px;
    }
    .qb-net-total-lbl {
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e3a8a;
    }
    .qb-net-total-val {
        font-size: 1.2rem;
        font-weight: 900;
        color: #0f2744;
    }

    /* 6. Bottom Navy Command Bar */
    .qb-command-bar {
        min-height: 46px !important;
        flex: 0 0 auto !important;
        background: linear-gradient(180deg, #2a4668 0%, #172b42 100%);
        border-top: 1px solid #0f2035;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 12px;
        gap: 10px;
        flex-wrap: wrap;
    }
    .qb-cmd-chips {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }
    .qb-stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 4px;
        padding: 3px 9px;
        font-size: 12px;
        color: #cbd5e1;
    }
    .qb-stat-chip strong {
        color: #ffffff;
        font-weight: 800;
    }

    .qb-cmd-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }
    .qb-cmd-btn-dark {
        background: linear-gradient(180deg, #3f5d7f 0%, #273d57 100%);
        border: 1px solid #1a2a3e;
        border-radius: 4px;
        color: #e2eaf4 !important;
        font-weight: 700;
        font-size: 13px;
        padding: 6px 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18), 0 1px 2px rgba(0, 0, 0, 0.25);
    }
    .qb-cmd-btn-dark:hover {
        filter: brightness(1.12);
        color: #ffffff !important;
    }
    .qb-cmd-btn-amber {
        background: linear-gradient(180deg, #f59e0b 0%, #d97706 100%);
        border: 1px solid #92400e;
        border-radius: 4px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 6px 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 1px 2px rgba(0, 0, 0, 0.25);
    }
    .qb-cmd-btn-amber:hover {
        filter: brightness(1.08);
    }
    .qb-cmd-btn-blue {
        background: linear-gradient(180deg, #5398e0 0%, #256bb6 100%);
        border: 1px solid #194f8b;
        border-radius: 4px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 6px 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.38), 0 1px 2px rgba(0, 0, 0, 0.25);
    }
    .qb-cmd-btn-blue:hover {
        filter: brightness(1.08);
    }
    .qb-cmd-btn-green {
        background: linear-gradient(180deg, #5cb85c 0%, #398439 100%);
        border: 1px solid #2b672b;
        border-radius: 4px;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 6px 15px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.38), 0 1px 2px rgba(0, 0, 0, 0.25);
    }
    .qb-cmd-btn-green:hover {
        filter: brightness(1.08);
    }
    .qb-cmd-btn-dark:disabled,
    .qb-cmd-btn-amber:disabled,
    .qb-cmd-btn-blue:disabled,
    .qb-cmd-btn-green:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    @media (max-width: 992px) {
        .qb-pur-toolbar {
            flex-wrap: wrap;
        }
        .qb-pur-search-dropdown {
            min-width: 300px;
            width: calc(100vw - 24px);
        }
    }
</style>

<div class="qb-window">
    {{-- 1. Top Navy Title Bar --}}
    <div class="qb-pur-title-bar">
        <div class="qb-pur-title-left">
            <i class="fas fa-file-invoice-dollar text-info"></i>
            <span class="qb-pur-title-text">Purchase Invoice / Order</span>
            <span class="qb-pur-mode-badge" id="qbPurModeBadge">
                <i class="fas fa-check-circle"></i> Purchase Invoice (Post)
            </span>
            <span class="qb-pur-inv-badge" id="qbPurInvoiceBadge">{{ $nextInvoice }}</span>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="qb-win-tool-btn" id="btnToggleFullscreen" title="Toggle ERP Header">
                <i class="fas fa-expand-arrows-alt"></i>
            </button>
            <a href="{{ route('Purchase.home') }}" class="qb-win-close-btn" title="Back to Purchase List">&times;</a>
        </div>
    </div>

    <form id="purchaseQbForm" action="{{ route('store.Purchase') }}" method="POST" autocomplete="off">
        @csrf
        <input type="hidden" name="action" id="qbPurActionInput" value="post">

        {{-- 2. Steel-Blue Toolbar --}}
        <div class="qb-pur-toolbar">
            <div class="qb-iwantto-menu" id="qbIWantToWrap">
                <button type="button" class="qb-btn-iwantto" id="btnIWantTo">
                    <i class="fas fa-bolt"></i> I Want to... <i class="fas fa-caret-down"></i>
                </button>
                <div class="qb-iwantto-dropdown" id="qbIWantToDropdown">
                    <a href="{{ route('Purchase.home') }}"><i class="fas fa-list text-primary"></i> Purchase List</a>
                    <a href="{{ route('purchase.return.index') }}"><i class="fas fa-undo text-danger"></i> Purchase Returns</a>
                    <div class="qb-iwantto-divider"></div>
                    <button type="button" data-trigger-save="save_only"><i class="fas fa-clipboard-list text-warning"></i> Save Purchase Order (Draft)</button>
                    <button type="button" data-trigger-save="post"><i class="fas fa-file-invoice text-primary"></i> Save Purchase Invoice</button>
                    <button type="button" data-trigger-save="post_print"><i class="fas fa-print text-success"></i> Save &amp; Print Invoice</button>
                    <div class="qb-iwantto-divider"></div>
                    <button type="button" id="menuBtnClearBill"><i class="fas fa-trash-alt text-danger"></i> Clear Bill</button>
                </div>
            </div>

            <div class="qb-search-wrap">
                <input type="text"
                       id="qbPurSearchInput"
                       class="qb-search-input"
                       placeholder="Search product by name, U-Code, SKU, attribute, size... (F2)"
                       autocomplete="off">
                <i class="fas fa-search qb-search-icon"></i>
                <div class="qb-pur-search-dropdown" id="qbPurSearchDropdown">
                    <div class="qb-pur-search-scroll">
                        <table class="qb-pur-dd-table">
                            <thead>
                                <tr>
                                    <th>U-Code</th>
                                    <th>Product Name</th>
                                    <th>Attribute</th>
                                    <th>Size</th>
                                    <th class="text-end">Cost</th>
                                    <th class="text-end">Stock</th>
                                </tr>
                            </thead>
                            <tbody id="qbPurSearchResultsBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="qb-toolbar-select-group">
                <label class="qb-toolbar-label" for="qbPurVendor"><i class="fas fa-truck"></i> Vendor</label>
                <select name="vendor_id" id="qbPurVendor" class="qb-toolbar-select" required>
                    <option value="">-- Select Vendor --</option>
                    @foreach($Vendor as $v)
                        <option value="{{ $v->id }}"
                                data-name="{{ $v->name }}"
                                data-phone="{{ $v->phone ?? '' }}"
                                data-email="{{ $v->email ?? '' }}"
                                data-opening="{{ $v->opening_balance ?? 0 }}">
                            {{ $v->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="warehouse_id" id="qbPurWarehouse" value="{{ optional($Warehouse->first())->id }}">
        </div>

        {{-- 3. Vendor Status Banner --}}
        <div class="qb-vendor-banner">
            <div class="qb-vendor-info">
                <span class="qb-vendor-avatar" id="qbVendorAvatar">V</span>
                <div>
                    <div class="qb-vendor-name" id="qbVendorNameLabel">Select a Vendor</div>
                    <div class="qb-vendor-meta" id="qbVendorMetaLabel">Choose vendor, then search items to add</div>
                </div>
            </div>
            <div class="qb-banner-controls">
                <label class="qb-banner-field mb-0" for="qbPurInvoiceNo">
                    Bill #:
                    <input type="text" name="invoice_no" id="qbPurInvoiceNo" class="qb-banner-input" style="width:120px;" value="{{ $nextInvoice }}">
                </label>
                <label class="qb-banner-field mb-0" for="qbPurDate">
                    Date:
                    <input type="date" name="purchase_date" id="qbPurDate" class="qb-banner-input" value="{{ date('Y-m-d') }}">
                </label>
            </div>
        </div>

        {{-- 4. Main Split: Left Sidebar & Grid Table --}}
        <div class="qb-main-split">
            <aside class="qb-pur-sidebar">
                <a href="{{ route('Purchase.home') }}" class="qb-side-btn">
                    <i class="fas fa-list me-1"></i> Purchase List
                </a>
                <a href="{{ route('purchase.return.index') }}" class="qb-side-btn">
                    <i class="fas fa-undo-alt me-1"></i> Purchase Returns
                </a>
                <button type="button" class="qb-side-btn qb-side-btn-danger" id="btnClearBill">
                    <i class="fas fa-broom me-1"></i> Clear Bill
                </button>
                <div class="qb-side-spacer"></div>
                <div class="qb-side-tip">
                    <strong>Shortcuts</strong><br>
                    <code>F2</code> Search Item<br>
                    <code>&uarr;/&darr;</code> Navigate List<br>
                    <code>Enter</code> Add Item<br>
                    <code>Esc</code> Close List
                </div>
            </aside>

            <section class="qb-table-pane">
                <div class="qb-table-scroll">
                    <table class="qb-pur-table">
                        <thead>
                            <tr>
                                <th class="col-item-no">Item #</th>
                                <th class="col-prod-name">Product Name</th>
                                <th class="col-unit">Unit</th>
                                <th class="col-qty text-end">Qty</th>
                                <th class="col-cost text-end">Cost Price</th>
                                <th class="col-disc text-end">Disc %</th>
                                <th class="col-ext text-end">Ext Cost</th>
                            </tr>
                        </thead>
                        <tbody id="qbPurGridBody">
                            <tr class="qb-empty-state">
                                <td colspan="7">
                                    <i class="fas fa-box-open fa-lg mb-2 d-block text-muted"></i>
                                    No items added yet. Use the search box above (<strong>F2</strong>) to add products to this purchase bill or order.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- 5. Totals Ribbon --}}
        <div class="qb-totals-ribbon">
            <div class="qb-note-wrap">
                <label class="qb-note-label mb-0" for="qbPurNote"><i class="fas fa-sticky-note text-muted"></i> Note:</label>
                <input type="text" name="note" id="qbPurNote" class="qb-note-input" placeholder="Optional PO reference, bill remarks, or delivery note...">
            </div>

            <div class="qb-fin-strip">
                <div class="qb-fin-item">
                    <span class="qb-fin-lbl">SubTotal:</span>
                    <span class="qb-fin-val" id="qbPurSubtotalDisplay">Rs. 0.00</span>
                </div>
                <div class="qb-fin-item">
                    <label class="qb-fin-lbl mb-0" for="qbPurDiscount">Discount:</label>
                    <input type="number" name="discount" id="qbPurDiscount" class="qb-fin-input" min="0" step="any" value="0">
                </div>
                <div class="qb-fin-item">
                    <label class="qb-fin-lbl mb-0" for="qbPurExtraCost">Extra Cost:</label>
                    <input type="number" name="extra_cost" id="qbPurExtraCost" class="qb-fin-input" min="0" step="any" value="0">
                </div>
                <div class="qb-net-total-box">
                    <span class="qb-net-total-lbl">Net Total:</span>
                    <span class="qb-net-total-val" id="qbPurNetTotalDisplay">Rs. 0.00</span>
                </div>
            </div>
        </div>

        {{-- 5b. Payment Mode Strip (Credit/Ledger | Pay Full | Partial) --}}
        <div class="qb-pay-strip" id="qbPurPaymentStrip">
            <div class="qb-pay-modes">
                <span class="qb-fin-lbl me-1"><i class="fas fa-wallet text-primary me-1"></i>Payment:</span>
                <button type="button" class="qb-pay-btn is-active" id="btnPurPayCredit" data-paymode="credit" title="Unpaid — full amount goes to Vendor Ledger">
                    <i class="fas fa-book"></i> Credit (Unpaid)
                </button>
                <button type="button" class="qb-pay-btn" id="btnPurPayFull" data-paymode="full" title="Pay full invoice amount now">
                    <i class="fas fa-check-circle"></i> Pay Full
                </button>
                <button type="button" class="qb-pay-btn" id="btnPurPayPartial" data-paymode="partial" title="Enter partial amount paid now">
                    <i class="fas fa-coins"></i> Partial
                </button>
            </div>

            <div class="qb-pay-fields align-items-end">
                <input type="hidden" name="payment_account_id[]" id="qbPurPayAccountId" value="{{ $cashAccounts->first()->id ?? ($bankAccounts->first()->id ?? '') }}">
                <div class="qb-fin-item align-items-end">
                    <label class="qb-fin-lbl mb-1" for="qbPurPayType">Account:</label>
                    <div class="d-flex flex-column align-items-start gap-1">
                        <span id="qbPurCashBalBadge" class="badge bg-light text-dark border" style="font-size: 11px; font-weight: 700;">
                            Bal: Rs. 0.00
                        </span>
                        <select id="qbPurPayType" class="qb-pay-select">
                            @foreach($cashAccounts as $acc)
                                <option value="cash_{{ $acc->id }}" data-id="{{ $acc->id }}" data-balance="{{ number_format($acc->current_balance ?? 0, 2, '.', '') }}">{{ $acc->title }}</option>
                            @endforeach
                            @if($bankAccounts->count() > 0)
                                <option value="bank">Bank Account</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="qb-fin-item flex-column align-items-start gap-1 d-none" id="qbPurBankWrap">
                    <span id="qbPurAccBalBadge" class="badge bg-light text-dark border" style="font-size: 11px; font-weight: 700;">
                        Bal: Rs. 0.00
                    </span>
                    <select id="qbPurBankSelect" class="qb-pay-select" style="min-width: 170px;">
                        @foreach($bankAccounts as $bAcc)
                            <option value="{{ $bAcc->id }}" data-balance="{{ number_format($bAcc->current_balance ?? 0, 2, '.', '') }}">{{ $bAcc->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="qb-fin-item">
                    <label class="qb-fin-lbl mb-0" for="qbPurPaidAmount">Paid:</label>
                    <input type="number" name="payment_amount[]" id="qbPurPaidAmount" class="qb-fin-input" style="width: 110px;" min="0" step="any" value="0">
                </div>
                <div class="qb-pay-due-badge" id="qbPurDueBadge">
                    Due (Ledger): <strong id="qbPurDueDisplay">Rs. 0.00</strong>
                </div>
            </div>
        </div>

        {{-- 6. Bottom Navy Command Bar --}}
        <div class="qb-command-bar">
            <div class="qb-cmd-chips">
                <span class="qb-stat-chip">No. of Items: <strong id="qbPurItemCount">0</strong></span>
                <span class="qb-stat-chip">Total Qty: <strong id="qbPurTotalQty">0</strong></span>
            </div>

            <div class="qb-cmd-actions">
                <a href="{{ route('Purchase.home') }}" class="qb-cmd-btn-dark">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="button" class="qb-cmd-btn-amber" id="btnSaveDraftPO" data-action="save_only">
                    <i class="fas fa-clipboard-list"></i> Save Purchase Order (Draft)
                </button>
                <button type="button" class="qb-cmd-btn-blue" id="btnSaveInvoice" data-action="post">
                    <i class="fas fa-check-circle"></i> Save Purchase Invoice
                </button>
                <button type="button" class="qb-cmd-btn-green" id="btnSaveAndPrint" data-action="post_print">
                    <i class="fas fa-print"></i> Save &amp; Print
                </button>
            </div>
        </div>
    </form>
</div>

<script>
(function() {
    'use strict';

    const SEARCH_URL = @json(route('products.ajax.search', [], false));
    const STORE_URL = @json(route('store.Purchase'));
    const PURCHASE_LIST_URL = @json(route('Purchase.home'));
    const CSRF_TOKEN = @json(csrf_token());

    let purRows = [];
    let selectedUid = null;
    let uidCounter = 1;
    const CHUNK_LIMIT = 10;
    let searchResults = [];
    let searchActiveIdx = -1;
    let searchTimer = null;
    let searchXhr = null;
    let searchOffset = 0;
    let searchHasMore = false;
    let searchLoading = false;
    let lastSearchTerm = null;
    let suppressNextFocusOpen = false;
    let isSubmitting = false;

    const $searchInput = document.getElementById('qbPurSearchInput');
    const $searchDropdown = document.getElementById('qbPurSearchDropdown');
    const $searchScroll = document.querySelector('.qb-pur-search-scroll');
    const $searchResultsBody = document.getElementById('qbPurSearchResultsBody');
    const $gridBody = document.getElementById('qbPurGridBody');
    const $vendorSelect = document.getElementById('qbPurVendor');
    const $warehouseSelect = document.getElementById('qbPurWarehouse');
    const $vendorAvatar = document.getElementById('qbVendorAvatar');
    const $vendorName = document.getElementById('qbVendorNameLabel');
    const $vendorMeta = document.getElementById('qbVendorMetaLabel');
    const $discountInput = document.getElementById('qbPurDiscount');
    const $extraCostInput = document.getElementById('qbPurExtraCost');
    const $subtotalDisp = document.getElementById('qbPurSubtotalDisplay');
    const $netTotalDisp = document.getElementById('qbPurNetTotalDisplay');
    const $itemCountDisp = document.getElementById('qbPurItemCount');
    const $totalQtyDisp = document.getElementById('qbPurTotalQty');
    const $modeBadge = document.getElementById('qbPurModeBadge');
    const $actionInput = document.getElementById('qbPurActionInput');
    const $invoiceNoInput = document.getElementById('qbPurInvoiceNo');
    const $invoiceBadge = document.getElementById('qbPurInvoiceBadge');
    const $form = document.getElementById('purchaseQbForm');

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fmtNum(n) {
        const num = parseFloat(n);
        if (!isFinite(num)) return '0.00';
        return num.toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function notify(type, title, text) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            return window.Swal.fire({ icon: type, title: title, text: text });
        }
        alert((title ? title + '\n' : '') + (text || ''));
        return Promise.resolve();
    }

    // Toggle ERP navbar
    const $btnFullscreen = document.getElementById('btnToggleFullscreen');
    if ($btnFullscreen) {
        $btnFullscreen.addEventListener('click', function() {
            document.body.classList.toggle('qb-fullscreen-mode');
        });
    }

    // Invoice badge sync
    if ($invoiceNoInput && $invoiceBadge) {
        $invoiceNoInput.addEventListener('input', function() {
            $invoiceBadge.textContent = this.value.trim() || 'NEW';
        });
    }

    // I Want to... menu
    const $btnIWantTo = document.getElementById('btnIWantTo');
    const $iWantToDropdown = document.getElementById('qbIWantToDropdown');
    if ($btnIWantTo && $iWantToDropdown) {
        $btnIWantTo.addEventListener('click', function(e) {
            e.stopPropagation();
            $iWantToDropdown.classList.toggle('show');
        });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#qbIWantToWrap')) {
                $iWantToDropdown.classList.remove('show');
            }
        });
        $iWantToDropdown.querySelectorAll('[data-trigger-save]').forEach(btn => {
            btn.addEventListener('click', function() {
                $iWantToDropdown.classList.remove('show');
                submitPurchase(this.dataset.triggerSave);
            });
        });
    }

    // Vendor banner update
    function updateVendorBanner() {
        const opt = $vendorSelect.options[$vendorSelect.selectedIndex];
        if (!opt || !opt.value) {
            $vendorAvatar.textContent = 'V';
            $vendorName.textContent = 'Select a Vendor';
            $vendorMeta.textContent = 'Choose vendor, then search items to add';
            return;
        }
        const name = opt.dataset.name || opt.textContent.trim();
        const phone = opt.dataset.phone || '';
        const email = opt.dataset.email || '';
        const opening = parseFloat(opt.dataset.opening || 0) || 0;
        $vendorAvatar.textContent = name.charAt(0).toUpperCase() || 'V';
        $vendorName.textContent = name;
        const metaParts = [];
        if (phone) metaParts.push('Ph: ' + phone);
        if (email) metaParts.push(email);
        metaParts.push('Opening Bal: Rs. ' + fmtNum(opening));
        $vendorMeta.textContent = metaParts.join('  •  ');
    }
    $vendorSelect.addEventListener('change', updateVendorBanner);
    updateVendorBanner();

    // Product Search (AJAX — Click-to-open + 10-variant infinite scroll)
    function closeSearchDropdown() {
        $searchDropdown.style.display = 'none';
        searchActiveIdx = -1;
    }

    function formatItemSerial(item) {
        const itemNum = String(item.item_number ?? '').trim();
        const serialNo = String(item.serial_no ?? '').trim();
        const parts = [];
        if (itemNum) parts.push(itemNum);
        if (serialNo && serialNo !== itemNum) parts.push(serialNo);
        return parts.length ? parts.join(' / ') : '-';
    }

    function buildSearchRowHtml(item, idx, isSelected) {
        const uCode = formatItemSerial(item);
        const title = item.sales_desc || item.variant_name || item.name || item.item_name || '';
        const attr = item.attribute || item.color || '-';
        const size = item.size || '-';
        const cost = parseFloat(item.purchase_price_per_piece ?? item.trade_price ?? 0) || 0;
        const stock = item.stock ?? 0;
        return `<tr data-idx="${idx}" class="${isSelected ? 'selected' : ''}">
            <td><strong>${escapeHtml(uCode)}</strong></td>
            <td>${escapeHtml(title)}</td>
            <td>${escapeHtml(attr)}</td>
            <td>${escapeHtml(size)}</td>
            <td class="text-end">${fmtNum(cost)}</td>
            <td class="text-end">${escapeHtml(stock)}</td>
        </tr>`;
    }

    function updateSearchStatusRow(text, isError) {
        const oldStatus = $searchResultsBody.querySelector('tr.qb-pur-dd-status');
        if (oldStatus) oldStatus.remove();
        if (!text) return;
        const color = isError ? '#b91c1c' : '#64748b';
        const tr = document.createElement('tr');
        tr.className = 'qb-pur-dd-status';
        tr.innerHTML = `<td colspan="6" style="text-align:center; padding:8px 10px; font-size:12px; font-weight:600; color:${color}; background:#f8fafc;">${escapeHtml(text)}</td>`;
        $searchResultsBody.appendChild(tr);
    }

    function renderSearchDropdown(items, append) {
        const list = Array.isArray(items) ? items : [];
        const oldStatus = $searchResultsBody.querySelector('tr.qb-pur-dd-status');
        if (oldStatus) oldStatus.remove();

        if (!append) {
            searchResults = list.slice();
            searchActiveIdx = searchResults.length ? 0 : -1;

            if (!searchResults.length) {
                $searchResultsBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:14px; color:#64748b;">No purchasable products found.</td></tr>';
                $searchDropdown.style.display = 'block';
                return;
            }

            $searchResultsBody.innerHTML = searchResults
                .map((item, idx) => buildSearchRowHtml(item, idx, idx === 0))
                .join('');
            if ($searchScroll) $searchScroll.scrollTop = 0;
        } else if (list.length > 0) {
            const startIdx = searchResults.length;
            searchResults = searchResults.concat(list);
            const frag = list
                .map((item, i) => buildSearchRowHtml(item, startIdx + i, false))
                .join('');
            $searchResultsBody.insertAdjacentHTML('beforeend', frag);
        }

        if (searchHasMore) {
            updateSearchStatusRow('Scroll for more...', false);
        }

        $searchDropdown.style.display = 'block';
    }

    function performSearch(term, append) {
        const clean = (term || '').trim();
        const isAppend = !!append;

        if (!isAppend) {
            searchOffset = 0;
            searchHasMore = false;
            lastSearchTerm = clean;
            if (searchXhr && typeof searchXhr.abort === 'function') {
                searchXhr.abort();
            }
            $searchResultsBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:12px; color:#64748b;"><i class="fas fa-spinner fa-spin me-1"></i> Loading products...</td></tr>';
            $searchDropdown.style.display = 'block';
            if ($searchScroll) $searchScroll.scrollTop = 0;
        } else {
            if (searchLoading || !searchHasMore) return;
            updateSearchStatusRow('Loading more...', false);
        }

        const reqOffset = isAppend ? searchOffset : 0;
        const controller = new AbortController();
        searchXhr = controller;
        searchLoading = true;

        const url = `${SEARCH_URL}?term=${encodeURIComponent(clean)}&for=purchase&chunk_variants=1&limit=${CHUNK_LIMIT}&offset=${reqOffset}`;

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            signal: controller.signal
        })
        .then(r => r.json())
        .then(data => {
            const items = Array.isArray(data.results) ? data.results : [];
            searchOffset = (typeof data.next_offset === 'number') ? data.next_offset : (reqOffset + items.length);
            searchHasMore = !!(data.pagination && data.pagination.more);
            renderSearchDropdown(items, isAppend);
        })
        .catch(err => {
            if (err && err.name === 'AbortError') return;
            if (isAppend) {
                updateSearchStatusRow('Failed to load more items. Scroll to retry.', true);
            } else {
                $searchResultsBody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:12px; color:#b91c1c;">Error searching products.</td></tr>';
                $searchDropdown.style.display = 'block';
            }
        })
        .finally(() => {
            if (searchXhr === controller) {
                searchLoading = false;
            }
        });
    }

    function openSearchOnInteract() {
        if (suppressNextFocusOpen) {
            suppressNextFocusOpen = false;
            return;
        }
        const clean = ($searchInput.value || '').trim();
        if ($searchDropdown.style.display === 'block' && lastSearchTerm === clean) {
            return;
        }
        if (lastSearchTerm === clean && searchResults.length > 0) {
            $searchDropdown.style.display = 'block';
            return;
        }
        performSearch(clean, false);
    }

    $searchInput.addEventListener('click', openSearchOnInteract);

    $searchInput.addEventListener('input', function() {
        const val = this.value;
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => performSearch(val, false), 180);
    });

    if ($searchScroll) {
        $searchScroll.addEventListener('scroll', function() {
            if (!searchHasMore || searchLoading) return;
            if ($searchScroll.scrollTop + $searchScroll.clientHeight >= $searchScroll.scrollHeight - 40) {
                performSearch(lastSearchTerm, true);
            }
        });
    }

    $searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSearchDropdown();
            return;
        }
        if ($searchDropdown.style.display !== 'block' || !searchResults.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            searchActiveIdx = Math.min(searchResults.length - 1, searchActiveIdx + 1);
            highlightSearchRow();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            searchActiveIdx = Math.max(0, searchActiveIdx - 1);
            highlightSearchRow();
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (searchActiveIdx >= 0 && searchResults[searchActiveIdx]) {
                suppressNextFocusOpen = true;
                addItemToGrid(searchResults[searchActiveIdx]);
                closeSearchDropdown();
                $searchInput.value = '';
                $searchInput.blur();
            }
        }
    });

    function highlightSearchRow() {
        const rows = $searchResultsBody.querySelectorAll('tr[data-idx]');
        rows.forEach((tr, i) => {
            tr.classList.toggle('selected', i === searchActiveIdx);
            if (i === searchActiveIdx) {
                tr.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    $searchResultsBody.addEventListener('click', function(e) {
        const tr = e.target.closest('tr[data-idx]');
        if (!tr) return;
        const idx = parseInt(tr.dataset.idx, 10);
        if (!isNaN(idx) && searchResults[idx]) {
            suppressNextFocusOpen = true;
            addItemToGrid(searchResults[idx]);
            closeSearchDropdown();
            $searchInput.value = '';
            setTimeout(() => { suppressNextFocusOpen = false; }, 100);
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.qb-search-wrap')) {
            closeSearchDropdown();
        }
    });

    // Global F2 shortcut
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F2') {
            e.preventDefault();
            $searchInput.focus();
            $searchInput.select();
        }
    });

    // Add item to grid
    function resolveNumericProductId(item) {
        if (item.product_id) return parseInt(item.product_id, 10);
        const raw = String(item.id || '');
        if (raw.includes('|')) {
            return parseInt(raw.split('|')[0], 10);
        }
        return parseInt(raw, 10);
    }

    function addItemToGrid(item) {
        const productId = resolveNumericProductId(item);
        if (!productId || isNaN(productId)) {
            notify('error', 'Invalid Item', 'Could not resolve product ID for this item.');
            return;
        }
        const variantData = item.variant_data || '';
        const itemNumber = String(item.item_number || '').trim();
        const serialNo = String(item.serial_no || '').trim();
        const displayCode = formatItemSerial(item);
        const existing = purRows.find(r => r.productId === productId && r.variantData === variantData);
        if (existing) {
            existing.qty = +(parseFloat(existing.qty || 0) + 1).toFixed(4);
            selectedUid = existing.uid;
            renderGrid();
            return;
        }

        const unitName = item.unit_name || item.base_unit_name || 'Pcs';
        const uomList = Array.isArray(item.uom_units) && item.uom_units.length ? item.uom_units : [];
        const costPrice = parseFloat(item.purchase_price_per_piece ?? item.trade_price ?? 0) || 0;
        const displayName = item.sales_desc || item.variant_name || item.name || item.item_name || 'Item';
        const attr = item.attribute && item.attribute !== '-' ? item.attribute : '';
        const size = item.size && item.size !== '-' ? item.size : '';

        const row = {
            uid: uidCounter++,
            productId: productId,
            itemNumber: itemNumber || serialNo,
            displayCode: displayCode,
            displayName: displayName,
            attr: attr,
            size: size,
            variantData: variantData,
            stock: item.stock ?? 0,
            unit: unitName,
            uomRatio: 1,
            uomList: uomList,
            qty: 1,
            cost: costPrice,
            discPercent: 0
        };
        purRows.push(row);
        selectedUid = row.uid;
        renderGrid();
    }

    function calcLineTotal(row) {
        const qty = parseFloat(row.qty) || 0;
        const cost = parseFloat(row.cost) || 0;
        const disc = parseFloat(row.discPercent) || 0;
        const gross = qty * cost;
        const discAmt = gross * (disc / 100);
        return Math.max(0, gross - discAmt);
    }

    const $payTypeSelect = document.getElementById('qbPurPayType');
    const $bankWrap = document.getElementById('qbPurBankWrap');
    const $bankSelect = document.getElementById('qbPurBankSelect');
    const $payAccountIdHidden = document.getElementById('qbPurPayAccountId');
    const $cashBalBadge = document.getElementById('qbPurCashBalBadge');
    const $accBalBadge = document.getElementById('qbPurAccBalBadge');

    function styleBalBadge(el, bal) {
        if (!el) return;
        el.textContent = 'Bal: Rs. ' + fmtNum(bal);
        el.classList.toggle('text-danger', bal < 0);
        el.classList.toggle('text-success', bal > 0);
        el.classList.toggle('text-dark', bal === 0);
    }

    function syncSelectedPayAccount() {
        if (!$payTypeSelect || !$payAccountIdHidden) return;
        let selectedId = '';
        let bal = 0;
        if ($payTypeSelect.value === 'bank') {
            if ($bankWrap) $bankWrap.classList.remove('d-none');
            if ($cashBalBadge) $cashBalBadge.classList.add('d-none');
            if ($accBalBadge) $accBalBadge.classList.remove('d-none');
            const bOpt = $bankSelect ? $bankSelect.options[$bankSelect.selectedIndex] : null;
            selectedId = bOpt ? bOpt.value : '';
            bal = bOpt ? (parseFloat(bOpt.dataset.balance || '0') || 0) : 0;
            styleBalBadge($accBalBadge, bal);
        } else {
            if ($bankWrap) $bankWrap.classList.add('d-none');
            if ($cashBalBadge) $cashBalBadge.classList.remove('d-none');
            if ($accBalBadge) $accBalBadge.classList.add('d-none');
            const cOpt = $payTypeSelect.options[$payTypeSelect.selectedIndex];
            selectedId = cOpt ? (cOpt.dataset.id || '') : '';
            bal = cOpt ? (parseFloat(cOpt.dataset.balance || '0') || 0) : 0;
            styleBalBadge($cashBalBadge, bal);
        }
        $payAccountIdHidden.value = selectedId;
    }
    if ($payTypeSelect) $payTypeSelect.addEventListener('change', syncSelectedPayAccount);
    if ($bankSelect) $bankSelect.addEventListener('change', syncSelectedPayAccount);
    syncSelectedPayAccount();

    const $paidAmountInput = document.getElementById('qbPurPaidAmount');
    const $dueDisplay = document.getElementById('qbPurDueDisplay');
    const $dueBadge = document.getElementById('qbPurDueBadge');
    const $btnPayCredit = document.getElementById('btnPurPayCredit');
    const $btnPayFull = document.getElementById('btnPurPayFull');
    const $btnPayPartial = document.getElementById('btnPurPayPartial');
    let payMode = 'credit'; // 'credit' | 'full' | 'partial'
    let currentNetTotal = 0;

    function syncPayModeButtons() {
        [$btnPayCredit, $btnPayFull, $btnPayPartial].forEach(btn => {
            if (!btn) return;
            btn.classList.toggle('is-active', btn.dataset.paymode === payMode);
        });
    }

    function updateDueDisplay() {
        if (!$paidAmountInput || !$dueDisplay) return;
        const paid = Math.max(0, parseFloat($paidAmountInput.value) || 0);
        const due = Math.max(0, currentNetTotal - paid);
        $dueDisplay.textContent = 'Rs. ' + fmtNum(due);
        if ($dueBadge) {
            $dueBadge.classList.toggle('is-paid', currentNetTotal > 0 && due <= 0.009);
        }
    }

    if ($btnPayCredit) {
        $btnPayCredit.addEventListener('click', () => {
            payMode = 'credit';
            if ($paidAmountInput) $paidAmountInput.value = '0';
            syncPayModeButtons();
            updateDueDisplay();
        });
    }
    if ($btnPayFull) {
        $btnPayFull.addEventListener('click', () => {
            payMode = 'full';
            if ($paidAmountInput) $paidAmountInput.value = currentNetTotal > 0 ? currentNetTotal.toFixed(2) : '0';
            syncPayModeButtons();
            updateDueDisplay();
        });
    }
    if ($btnPayPartial) {
        $btnPayPartial.addEventListener('click', () => {
            payMode = 'partial';
            syncPayModeButtons();
            if ($paidAmountInput) {
                $paidAmountInput.focus();
                $paidAmountInput.select();
            }
            updateDueDisplay();
        });
    }
    if ($paidAmountInput) {
        $paidAmountInput.addEventListener('input', () => {
            const val = parseFloat($paidAmountInput.value) || 0;
            if (val <= 0) {
                payMode = 'credit';
            } else if (currentNetTotal > 0 && Math.abs(val - currentNetTotal) < 0.01) {
                payMode = 'full';
            } else {
                payMode = 'partial';
            }
            syncPayModeButtons();
            updateDueDisplay();
        });
    }

    function updateTotals() {
        let subtotal = 0;
        let totalQty = 0;
        purRows.forEach(r => {
            subtotal += calcLineTotal(r);
            totalQty += parseFloat(r.qty) || 0;
        });
        const discount = parseFloat($discountInput.value) || 0;
        const extraCost = parseFloat($extraCostInput.value) || 0;
        const netTotal = (subtotal - discount) + extraCost;
        currentNetTotal = Math.max(0, netTotal);

        $subtotalDisp.textContent = 'Rs. ' + fmtNum(subtotal);
        $netTotalDisp.textContent = 'Rs. ' + fmtNum(netTotal);
        $itemCountDisp.textContent = purRows.length;
        $totalQtyDisp.textContent = Number.isInteger(totalQty) ? totalQty : totalQty.toFixed(2);

        if (payMode === 'full' && $paidAmountInput) {
            $paidAmountInput.value = currentNetTotal > 0 ? currentNetTotal.toFixed(2) : '0';
        }
        updateDueDisplay();
    }

    function renderGrid() {
        if (!purRows.length) {
            $gridBody.innerHTML = `<tr class="qb-empty-state">
                <td colspan="7">
                    <i class="fas fa-box-open fa-lg mb-2 d-block text-muted"></i>
                    No items added yet. Use the search box above (<strong>F2</strong>) to add products to this purchase bill or order.
                </td>
            </tr>`;
            updateTotals();
            return;
        }

        const html = [];
        purRows.forEach((r, idx) => {
            const isSelected = r.uid === selectedUid;
            const stripe = idx % 2 === 0 ? 'qb-row-odd' : 'qb-row-even';
            const lineTotal = calcLineTotal(r);

            let unitControl = '';
            if (r.uomList && r.uomList.length > 0) {
                const hasCurrent = r.uomList.some(u => (u.name || u.unit) === r.unit);
                let opts = '';
                if (!hasCurrent) {
                    opts += `<option value="${escapeHtml(r.unit)}" data-ratio="1" data-cost="${r.cost}" selected>${escapeHtml(r.unit)}</option>`;
                }
                r.uomList.forEach(u => {
                    const uName = u.name || u.unit || 'Pcs';
                    const uRatio = parseFloat(u.ratio ?? u.factor ?? 1) || 1;
                    const uCost = parseFloat(u.cost ?? u.purchase_price ?? r.cost) || r.cost;
                    const sel = uName === r.unit ? 'selected' : '';
                    opts += `<option value="${escapeHtml(uName)}" data-ratio="${uRatio}" data-cost="${uCost}" ${sel}>${escapeHtml(uName)}</option>`;
                });
                unitControl = `<select class="qb-inline-select qb-row-unit-select" data-uid="${r.uid}">${opts}</select>`;
            } else {
                unitControl = `<input type="text" class="qb-inline-input qb-row-unit-input" data-uid="${r.uid}" value="${escapeHtml(r.unit)}">`;
            }

            html.push(`<tr data-uid="${r.uid}" class="${stripe} ${isSelected ? 'qb-active-row' : ''}">
                <td class="col-item-no">
                    ${escapeHtml(r.displayCode || '-')}
                    <input type="hidden" name="product_id[]" value="${r.productId}">
                    <input type="hidden" name="item_number[]" value="${escapeHtml(r.itemNumber || '')}">
                    <input type="hidden" name="color[]" value="${escapeHtml(r.variantData)}">
                    <input type="hidden" name="uom_name[]" class="hid-uom-name" value="${escapeHtml(r.unit)}">
                    <input type="hidden" name="uom_ratio[]" class="hid-uom-ratio" value="${r.uomRatio}">
                    <input type="hidden" name="unit[]" class="hid-unit" value="${escapeHtml(r.unit)}">
                </td>
                <td class="col-prod-name">${escapeHtml(r.displayName)}</td>
                <td class="col-unit">${unitControl}</td>
                <td class="col-qty">
                    <input type="number" name="qty[]" class="qb-inline-input qb-inline-num qb-row-qty" data-uid="${r.uid}" min="0.01" step="any" value="${r.qty}">
                </td>
                <td class="col-cost">
                    <input type="number" name="price[]" class="qb-inline-input qb-inline-num qb-row-cost" data-uid="${r.uid}" min="0" step="any" value="${r.cost}">
                </td>
                <td class="col-disc">
                    <input type="number" name="item_discount[]" class="qb-inline-input qb-inline-num qb-row-disc" data-uid="${r.uid}" min="0" max="100" step="any" value="${r.discPercent}">
                </td>
                <td class="col-ext"><span class="qb-row-ext-val">${fmtNum(lineTotal)}</span></td>
            </tr>`);

            if (isSelected) {
                const meta = [
                    r.attr ? `Attr: ${escapeHtml(r.attr)}` : '',
                    r.size ? `Size: ${escapeHtml(r.size)}` : '',
                    `Stock: ${escapeHtml(r.stock)}`
                ].filter(Boolean).join('  |  ');
                html.push(`<tr class="qb-actionbar-row" data-parent-uid="${r.uid}">
                    <td colspan="7" style="padding:0 !important; border-right:none;">
                        <div class="qb-inrow-actionbar">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="qb-row-btn" data-row-action="inc" data-uid="${r.uid}">
                                    <i class="fas fa-plus"></i> Qty+
                                </button>
                                <button type="button" class="qb-row-btn" data-row-action="dec" data-uid="${r.uid}">
                                    <i class="fas fa-minus"></i> Qty-
                                </button>
                                <button type="button" class="qb-row-btn qb-row-btn-del" data-row-action="remove" data-uid="${r.uid}">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                            <span style="font-size:12px; font-weight:700; color:#1e3a5f;">${meta}</span>
                        </div>
                    </td>
                </tr>`);
            }
        });

        $gridBody.innerHTML = html.join('');
        updateTotals();
    }

    // Grid event delegation
    $gridBody.addEventListener('click', function(e) {
        const actionBtn = e.target.closest('[data-row-action]');
        if (actionBtn) {
            e.stopPropagation();
            const uid = parseInt(actionBtn.dataset.uid, 10);
            const row = purRows.find(r => r.uid === uid);
            if (!row) return;
            const act = actionBtn.dataset.rowAction;
            if (act === 'inc') {
                row.qty = +(parseFloat(row.qty || 0) + 1).toFixed(4);
            } else if (act === 'dec') {
                row.qty = Math.max(0.01, +(parseFloat(row.qty || 0) - 1).toFixed(4));
            } else if (act === 'remove') {
                purRows = purRows.filter(r => r.uid !== uid);
                selectedUid = purRows.length ? purRows[purRows.length - 1].uid : null;
            }
            renderGrid();
            return;
        }

        const tr = e.target.closest('tr[data-uid]');
        if (tr) {
            const uid = parseInt(tr.dataset.uid, 10);
            if (uid !== selectedUid) {
                selectedUid = uid;
                // Keep focus on input if user clicked directly into an input
                const targetTag = e.target.tagName;
                if (targetTag === 'INPUT' || targetTag === 'SELECT') {
                    return;
                }
                renderGrid();
            }
        }
    });

    $gridBody.addEventListener('input', function(e) {
        const uid = parseInt(e.target.dataset.uid, 10);
        const row = purRows.find(r => r.uid === uid);
        if (!row) return;

        if (e.target.classList.contains('qb-row-qty')) {
            row.qty = e.target.value;
        } else if (e.target.classList.contains('qb-row-cost')) {
            row.cost = e.target.value;
        } else if (e.target.classList.contains('qb-row-disc')) {
            row.discPercent = e.target.value;
        } else if (e.target.classList.contains('qb-row-unit-input')) {
            row.unit = e.target.value;
            const tr = e.target.closest('tr[data-uid]');
            if (tr) {
                const hidUnit = tr.querySelector('.hid-unit');
                const hidName = tr.querySelector('.hid-uom-name');
                if (hidUnit) hidUnit.value = row.unit;
                if (hidName) hidName.value = row.unit;
            }
            return;
        } else {
            return;
        }

        const tr = e.target.closest('tr[data-uid]');
        if (tr) {
            const extEl = tr.querySelector('.qb-row-ext-val');
            if (extEl) extEl.textContent = fmtNum(calcLineTotal(row));
        }
        updateTotals();
    });

    $gridBody.addEventListener('change', function(e) {
        if (!e.target.classList.contains('qb-row-unit-select')) return;
        const uid = parseInt(e.target.dataset.uid, 10);
        const row = purRows.find(r => r.uid === uid);
        if (!row) return;
        const opt = e.target.options[e.target.selectedIndex];
        row.unit = opt.value;
        row.uomRatio = parseFloat(opt.dataset.ratio || 1) || 1;
        const suggestedCost = parseFloat(opt.dataset.cost);
        if (isFinite(suggestedCost) && suggestedCost > 0) {
            row.cost = suggestedCost;
        }
        renderGrid();
    });

    // Vertical Tab navigation inside same column
    $gridBody.addEventListener('keydown', function(e) {
        if (e.key !== 'Tab') return;
        const clsList = ['qb-row-qty', 'qb-row-cost', 'qb-row-disc', 'qb-row-unit-input', 'qb-row-unit-select'];
        const matched = clsList.find(c => e.target.classList.contains(c));
        if (!matched) return;
        const all = Array.from($gridBody.querySelectorAll('.' + matched));
        const pos = all.indexOf(e.target);
        if (pos === -1) return;
        const nextPos = e.shiftKey ? pos - 1 : pos + 1;
        if (nextPos >= 0 && nextPos < all.length) {
            e.preventDefault();
            all[nextPos].focus();
            if (typeof all[nextPos].select === 'function') all[nextPos].select();
        }
    });

    $discountInput.addEventListener('input', updateTotals);
    $extraCostInput.addEventListener('input', updateTotals);

    // Clear bill
    function clearBill(askConfirm) {
        if (askConfirm && purRows.length > 0) {
            if (!confirm('Clear all items from this purchase bill?')) return;
        }
        purRows = [];
        selectedUid = null;
        $discountInput.value = 0;
        $extraCostInput.value = 0;
        payMode = 'credit';
        if ($paidAmountInput) $paidAmountInput.value = '0';
        syncPayModeButtons();
        const noteEl = document.getElementById('qbPurNote');
        if (noteEl) noteEl.value = '';
        renderGrid();
        $searchInput.focus();
    }
    document.getElementById('btnClearBill').addEventListener('click', () => clearBill(true));
    const $menuBtnClear = document.getElementById('menuBtnClearBill');
    if ($menuBtnClear) {
        $menuBtnClear.addEventListener('click', () => {
            if ($iWantToDropdown) $iWantToDropdown.classList.remove('show');
            clearBill(true);
        });
    }

    // Submit Purchase (Draft PO / Post Invoice / Post & Print)
    function setButtonsDisabled(disabled) {
        ['btnSaveDraftPO', 'btnSaveInvoice', 'btnSaveAndPrint'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = disabled;
        });
    }

    function updateModeBadge(isDraft) {
        if (!$modeBadge) return;
        if (isDraft) {
            $modeBadge.classList.add('is-draft');
            $modeBadge.innerHTML = '<i class="fas fa-clipboard-list"></i> Purchase Order (Draft)';
        } else {
            $modeBadge.classList.remove('is-draft');
            $modeBadge.innerHTML = '<i class="fas fa-check-circle"></i> Purchase Invoice (Post)';
        }
    }

    function submitPurchase(mode) {
        if (isSubmitting) return;

        const isDraft = mode === 'save_only';
        const doPrint = mode === 'post_print';
        const backendAction = isDraft ? 'save_only' : 'post';

        if (!$vendorSelect.value) {
            notify('warning', 'Vendor Required', 'Please select a vendor before saving.');
            $vendorSelect.focus();
            return;
        }
        if (!$warehouseSelect.value) {
            notify('warning', 'Warehouse Required', 'Please select a warehouse before saving.');
            $warehouseSelect.focus();
            return;
        }
        if (!purRows.length) {
            notify('warning', 'No Items', 'Please add at least one product to the bill.');
            $searchInput.focus();
            return;
        }
        const badQty = purRows.find(r => (parseFloat(r.qty) || 0) <= 0);
        if (badQty) {
            notify('warning', 'Invalid Quantity', `Quantity must be greater than 0 for "${badQty.displayName}".`);
            return;
        }

        $actionInput.value = backendAction;
        updateModeBadge(isDraft);

        const formData = new FormData($form);
        isSubmitting = true;
        setButtonsDisabled(true);

        fetch(STORE_URL, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            const payload = await res.json().catch(() => ({}));
            if (!res.ok || payload.success === false) {
                let msg = payload.message || 'Could not save purchase.';
                if (payload.errors && typeof payload.errors === 'object') {
                    const firstErr = Object.values(payload.errors).flat()[0];
                    if (firstErr) msg = firstErr;
                }
                throw new Error(msg);
            }
            return payload;
        })
        .then(data => {
            const invUrl = data.invoice_url || '';
            const redirectUrl = data.redirect_url || PURCHASE_LIST_URL;

            if (doPrint && invUrl) {
                window.open(invUrl, '_blank');
            }

            if (window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    icon: 'success',
                    title: isDraft ? 'Purchase Order Saved!' : 'Purchase Invoice Saved!',
                    text: data.message || 'Purchase saved successfully.',
                    showCancelButton: true,
                    showDenyButton: !!invUrl && !doPrint,
                    confirmButtonText: 'New Purchase',
                    denyButtonText: 'Print Invoice',
                    cancelButtonText: 'Purchase List'
                }).then(result => {
                    if (result.isDenied && invUrl) {
                        window.open(invUrl, '_blank');
                        window.location.reload();
                    } else if (result.isConfirmed) {
                        window.location.reload();
                    } else {
                        window.location.href = redirectUrl;
                    }
                });
            } else {
                alert(data.message || 'Purchase saved successfully.');
                window.location.href = redirectUrl;
            }
        })
        .catch(err => {
            notify('error', 'Save Failed', err.message || 'Unexpected error occurred.');
        })
        .finally(() => {
            isSubmitting = false;
            setButtonsDisabled(false);
        });
    }

    ['btnSaveDraftPO', 'btnSaveInvoice', 'btnSaveAndPrint'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('click', function() {
            submitPurchase(this.dataset.action);
        });
    });

    $form.addEventListener('submit', function(e) {
        e.preventDefault();
        submitPurchase('post');
    });

    // Focus search box on load
    $searchInput.focus();
})();
</script>
@endsection
